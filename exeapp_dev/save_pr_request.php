<?php
header('Content-Type: application/json; charset=utf-8');
error_reporting(E_ALL);
ini_set('display_errors', 0);
session_start();

$out = ['ok' => false, 'msg' => '', 'pr_id' => 0];

try {
    if (!file_exists(__DIR__ . '/config.php')) {
        throw new Exception('Config file not found.');
    }
    require_once __DIR__ . '/config.php';
    if (!isset($conn) || !$conn) {
        throw new Exception('Database connection not available');
    }
} catch (Throwable $e) {
    $out['msg'] = 'Setup: ' . $e->getMessage();
    echo json_encode($out);
    exit;
}

$FrId = isset($_POST['FrId']) ? (int)$_POST['FrId'] : 0;
$Locations = isset($_POST['Locations']) ? (int)$_POST['Locations'] : 0;
$dates = isset($_POST['date']) ? (array)$_POST['date'] : [];
$ProdIds = isset($_POST['ProdId']) ? (array)$_POST['ProdId'] : [];
$material_types = isset($_POST['material_type']) ? (array)$_POST['material_type'] : [];
$material_names = isset($_POST['material_name']) ? (array)$_POST['material_name'] : [];
$qtys = isset($_POST['qty']) ? (array)$_POST['qty'] : [];
$rates = isset($_POST['rate']) ? (array)$_POST['rate'] : [];
$uoms = isset($_POST['uom']) ? (array)$_POST['uom'] : [];
$VedIds = isset($_POST['VedId']) ? (array)$_POST['VedId'] : [];
$vendor_names = isset($_POST['vendor_name']) ? (array)$_POST['vendor_name'] : [];
$vendor_contacts = isset($_POST['vendor_contact']) ? (array)$_POST['vendor_contact'] : [];
$vendor_addresses = isset($_POST['vendor_address']) ? (array)$_POST['vendor_address'] : [];

$n = count($dates);
if ($n === 0 || $n !== count($material_names)) {
    $out['msg'] = 'No valid rows to save';
    echo json_encode($out);
    exit;
}

function normalizeDate($d) {
    $d = trim($d);
    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $d)) return $d;
    if (preg_match('/^(\d{1,2})[-\/](\d{1,2})[-\/](\d{4})$/', $d, $m)) {
        return $m[3] . '-' . str_pad($m[2], 2, '0', STR_PAD_LEFT) . '-' . str_pad($m[1], 2, '0', STR_PAD_LEFT);
    }
    return date('Y-m-d');
}

$conn->query("CREATE TABLE IF NOT EXISTS tbl_pr_request (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  FrId INT UNSIGNED NOT NULL DEFAULT 0,
  Locations INT UNSIGNED NOT NULL DEFAULT 0,
  request_date DATE NOT NULL,
  narration VARCHAR(255) DEFAULT 'Purchase Request',
  QuotationFile VARCHAR(255) DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  Status TINYINT NOT NULL DEFAULT 1,
  PRIMARY KEY (id),
  KEY FrId (FrId),
  KEY Locations (Locations)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
@$conn->query("ALTER TABLE tbl_pr_request ADD COLUMN Locations INT UNSIGNED NOT NULL DEFAULT 0 AFTER FrId");
@$conn->query("ALTER TABLE tbl_pr_request ADD COLUMN QuotationFile VARCHAR(255) DEFAULT NULL AFTER narration");

$quotationFilename = '';
if (!empty($_FILES['QuotationFile']['name']) && $_FILES['QuotationFile']['error'] === UPLOAD_ERR_OK) {
    $allowed = ['pdf', 'doc', 'docx', 'png', 'jpg', 'jpeg'];
    $ext = strtolower(pathinfo($_FILES['QuotationFile']['name'], PATHINFO_EXTENSION));
    if (in_array($ext, $allowed) && $_FILES['QuotationFile']['size'] <= 5 * 1024 * 1024) {
        $uploadDir = __DIR__ . '/uploads/pr_quotation/';
        if (!is_dir($uploadDir)) {
            @mkdir($uploadDir, 0755, true);
        }
        $safeName = date('YmdHis') . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '', basename($_FILES['QuotationFile']['name']));
        if (move_uploaded_file($_FILES['QuotationFile']['tmp_name'], $uploadDir . $safeName)) {
            $quotationFilename = $safeName;
        }
    }
}

$conn->query("CREATE TABLE IF NOT EXISTS tbl_pr_request_items (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  pr_id INT UNSIGNED NOT NULL,
  PrDate DATE NOT NULL,
  ProdId INT UNSIGNED NOT NULL DEFAULT 0,
  MaterialType VARCHAR(50) DEFAULT NULL,
  MaterialName VARCHAR(255) NOT NULL,
  Qty DECIMAL(12,2) NOT NULL DEFAULT 0,
  QuotationRate DECIMAL(12,2) NOT NULL DEFAULT 0,
  UOM VARCHAR(50) DEFAULT NULL,
  VedId INT UNSIGNED NOT NULL DEFAULT 0,
  VendorName VARCHAR(255) DEFAULT NULL,
  VendorContact VARCHAR(100) DEFAULT NULL,
  VendorAddress TEXT DEFAULT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  KEY pr_id (pr_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");

$first_date = normalizeDate(isset($dates[0]) ? $dates[0] : '');

if (method_exists($conn, 'begin_transaction')) {
    $conn->begin_transaction();
} else {
    $conn->autocommit(false);
}
try {
    $first_date_esc = $conn->real_escape_string($first_date);
    $FrId = (int)$FrId;
    $Locations = (int)$Locations;
    $quotation_esc = $quotationFilename ? "'" . $conn->real_escape_string($quotationFilename) . "'" : 'NULL';
    $q1 = "INSERT INTO tbl_pr_request (FrId, Locations, request_date, narration, QuotationFile, Status) VALUES ($FrId, $Locations, '$first_date_esc', 'Purchase Request', $quotation_esc, 1)";
    if (!$conn->query($q1)) {
        throw new Exception('Insert header failed: ' . $conn->error);
    }
    $pr_id = (int)$conn->insert_id;

    for ($i = 0; $i < $n; $i++) {
        $date = normalizeDate(isset($dates[$i]) ? $dates[$i] : '');
        $prodId = isset($ProdIds[$i]) ? (int)$ProdIds[$i] : 0;
        $matType = isset($material_types[$i]) ? $conn->real_escape_string($material_types[$i]) : '';
        $matName = isset($material_names[$i]) ? $conn->real_escape_string(trim($material_names[$i])) : '';
        $qty = isset($qtys[$i]) ? (float)str_replace(',', '.', $qtys[$i]) : 0;
        $rate = isset($rates[$i]) ? (float)str_replace(',', '.', $rates[$i]) : 0;
        $uom = isset($uoms[$i]) ? $conn->real_escape_string($uoms[$i]) : '';
        $vedId = isset($VedIds[$i]) ? (int)$VedIds[$i] : 0;
        $vName = isset($vendor_names[$i]) ? $conn->real_escape_string($vendor_names[$i]) : '';
        $vContact = isset($vendor_contacts[$i]) ? $conn->real_escape_string($vendor_contacts[$i]) : '';
        $vAddr = isset($vendor_addresses[$i]) ? $conn->real_escape_string($vendor_addresses[$i]) : '';

        if ($matName === '') continue;

        $date_esc = $conn->real_escape_string($date);
        $q2 = "INSERT INTO tbl_pr_request_items (pr_id, PrDate, ProdId, MaterialType, MaterialName, Qty, QuotationRate, UOM, VedId, VendorName, VendorContact, VendorAddress) VALUES ($pr_id, '$date_esc', $prodId, '$matType', '$matName', $qty, $rate, '$uom', $vedId, '$vName', '$vContact', '$vAddr')";
        if (!$conn->query($q2)) {
            throw new Exception('Insert item failed: ' . $conn->error);
        }
    }
    $conn->commit();
    if (!method_exists($conn, 'begin_transaction')) {
        $conn->autocommit(true);
    }

    $out['ok'] = true;
    $out['msg'] = 'PR Request saved successfully';
    $out['pr_id'] = $pr_id;
} catch (Throwable $e) {
    $conn->rollback();
    if (!method_exists($conn, 'begin_transaction')) {
        $conn->autocommit(true);
    }
    $out['msg'] = 'Error: ' . $e->getMessage();
}

echo json_encode($out);
