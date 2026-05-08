<?php
include_once 'config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

// ---------- INPUTS ----------
$type      = $_GET['type'] ?? '';
$action    = $_GET['action'] ?? ''; 
$today     = date('Y-m-d');
$monthStart = date('Y-m-01');
$monthEnd   = date('Y-m-t');
$from      = $_GET['from'] ?? $today;
$to        = $_GET['to'] ?? $today;
$calendar  = $_GET['calendar'] ?? '';

$page      = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$perPage   = isset($_GET['per_page']) ? intval($_GET['per_page']) : 10;
$offset    = ($page - 1) * $perPage;

$title = "Sales Records";
$where = "";
$joinProduct = false;

// ---------- DATE LOGIC ----------
$dateFilterInvoice = " AND ci.InvoiceDate BETWEEN '$from' AND '$to' ";
$dateFilterDetails = " AND tc.CreatedDate BETWEEN '$from' AND '$to' ";

if (!empty($calendar)) {
    switch ($calendar) {
        case 'yesterday':
            $yesterday = date('Y-m-d', strtotime("-1 day"));
            $dateFilterInvoice = " AND ci.InvoiceDate = '$yesterday' ";
            $dateFilterDetails = " AND tc.CreatedDate = '$yesterday' ";
            $from = $to = $yesterday;
            break;
        case 'week':
            $weekStart = date('Y-m-d', strtotime('monday this week'));
            $dateFilterInvoice = " AND ci.InvoiceDate BETWEEN '$weekStart' AND '$today' ";
            $dateFilterDetails = " AND tc.CreatedDate BETWEEN '$weekStart' AND '$today' ";
            $from = $weekStart; 
            $to = $today;
            break;
        case 'month':
            $dateFilterInvoice = " AND ci.InvoiceDate BETWEEN '$monthStart' AND '$monthEnd' ";
            $dateFilterDetails = " AND tc.CreatedDate BETWEEN '$monthStart' AND '$monthEnd' ";
            $from = $monthStart; 
            $to = $monthEnd;
            break;
        case 'custom':
            if (!empty($_GET['from']) && !empty($_GET['to'])) {
                $from = $_GET['from'];
                $to   = $_GET['to'];
                $dateFilterInvoice = " AND ci.InvoiceDate BETWEEN '$from' AND '$to' ";
                $dateFilterDetails = " AND tc.CreatedDate BETWEEN '$from' AND '$to' ";
            }
            break;
        default:
            $dateFilterInvoice = " AND ci.InvoiceDate = '$today' ";
            $dateFilterDetails = " AND tc.CreatedDate = '$today' ";
            $from = $to = $today;
    }
}

// ---------- TYPE FILTERS ----------
switch ($type) {
    case 'cash':
        $where = " AND ci.PayType='Cash'";
        $title = "Cash Sales Records";
        break;
    case 'upi':
        $where = " AND ci.PayType IN ('Online','UPI','Paytm','Phone Pay','Website online')";
        $title = "UPI / Online Sales Records";
        break;
    case 'credit':
        $where = " AND ci.PayType='Borrowing'";
        $title = "Credit Sales Records";
        break;
    case 'zomato':
        $where = " AND ci.PayType IN ('Swiggy','Zomato')";
        $title = "Swiggy / Zomato Sales Records";
        break;
    case 'discount':
        $where = " AND ci.Discount>0";
        $title = "Discounted Bills";
        break;

    // PRODUCT TYPE SALES
    case 'qsr':
        $joinProduct = true;
        $where = " AND tp.ProdType2=2 AND tp.ProdType=0 AND tp.CrossSell!=1";
        $title = "QSR Product Sales Records";
        break;
    case 'packfood':
        $joinProduct = true;
        $where = " AND tp.ProdType2=1 AND tp.ProdType=0 AND tp.CrossSell!=1";
        $title = "Pack Food Product Sales Records";
        break;
    case 'crosssale':
        $joinProduct = true;
        $where = " AND tp.CrossSell=1";
        $title = "Cross Sale Product Records";
        break;
    default:
        $where = " AND 1";
        $title = "All Sales Records";
}

// ---------- QUERY BUILD ----------
if ($joinProduct) {
    // Base query for COUNT
    $countSql = "
        SELECT COUNT(*) AS total
        FROM tbl_customer_invoice_details_2025 tc
        INNER JOIN tbl_cust_products_2025 tp ON tc.ProdId = tp.id
        INNER JOIN tbl_customer_invoice_2025 ci ON tc.ServerInvId = ci.Unqid
        WHERE 1 $where $dateFilterDetails
    ";

    // Data query
    $sql = "
        SELECT 
            tc.id,
            ci.InvoiceNo,
            ci.InvoiceDate,
            ci.CustName,
            ci.CellNo,
            ci.PayType,
            tp.ProductName,
            tc.Qty,
            tc.Total AS Amount
        FROM tbl_customer_invoice_details_2025 tc
        INNER JOIN tbl_cust_products_2025 tp ON tc.ProdId = tp.id
        INNER JOIN tbl_customer_invoice_2025 ci ON tc.ServerInvId = ci.Unqid
        WHERE 1 $where $dateFilterDetails
        ORDER BY ci.InvoiceDate DESC, tc.id DESC
        LIMIT $offset, $perPage
    ";
} else {
    // Base query for COUNT
    $countSql = "
        SELECT COUNT(*) AS total FROM (
            SELECT id FROM tbl_customer_invoice_2025 ci WHERE 1 $where $dateFilterInvoice
            UNION ALL
            SELECT id FROM tbl_customer_invoice ci WHERE 1 $where $dateFilterInvoice
        ) x
    ";

    // Data query
    $sql = "
        SELECT 
            id, InvoiceNo, InvoiceDate, CustName, CellNo, NetAmount, PayType, Discount, DiscPer
        FROM (
            SELECT id, InvoiceNo, InvoiceDate, CustName, CellNo, NetAmount, PayType, Discount, DiscPer
            FROM tbl_customer_invoice_2025 ci
            WHERE 1 $where $dateFilterInvoice
            UNION ALL
            SELECT id, InvoiceNo, InvoiceDate, CustName, CellNo, NetAmount, PayType, Discount, DiscPer
            FROM tbl_customer_invoice ci
            WHERE 1 $where $dateFilterInvoice
        ) AS combined
        ORDER BY InvoiceDate DESC, id DESC
        LIMIT $offset, $perPage
    ";
}

// ---------- GET TOTAL ----------
$total = 0;
$rc = $conn->query($countSql);
if ($rc && $row = $rc->fetch_assoc()) {
    $total = intval($row['total']);
}
$totalPages = ceil($total / $perPage);

// ---------- EXECUTE DATA QUERY ----------
$res = $conn->query($sql);
$data = [];
if ($res && $res->num_rows > 0) {
    while ($r = $res->fetch_assoc()) {
        $data[] = $r;
    }
}

// ---------- EXCEL EXPORT ----------
if ($action === 'excel') {
    header_remove();
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="Sales_Records_' . $type . '_' . date('Ymd_His') . '.csv"');
    $output = fopen("php://output", "w");

    if ($joinProduct) {
        fputcsv($output, ['#', 'Invoice No', 'Date', 'Product', 'Qty', 'Amount (₹)', 'Customer', 'Phone', 'Pay Type']);
        $i = 1;
        foreach ($data as $row) {
            fputcsv($output, [
                $i++,
                $row['InvoiceNo'],
                $row['InvoiceDate'],
                $row['ProductName'],
                $row['Qty'],
                number_format($row['Amount'], 2),
                $row['CustName'],
                $row['CellNo'],
                $row['PayType']
            ]);
        }
    } elseif ($type == 'discount') {
        fputcsv($output, ['#', 'Invoice No', 'Date', 'Customer', 'Phone', 'Amount (₹)', 'Discount %', 'Discount Amt (₹)', 'Pay Type']);
        $i = 1;
        foreach ($data as $row) {
            fputcsv($output, [
                $i++,
                $row['InvoiceNo'],
                $row['InvoiceDate'],
                $row['CustName'],
                $row['CellNo'],
                number_format($row['NetAmount'], 2),
                number_format($row['DiscPer'], 2),
                number_format($row['Discount'], 2),
                $row['PayType']
            ]);
        }
    } else {
        fputcsv($output, ['#', 'Invoice No', 'Date', 'Customer', 'Phone', 'Amount (₹)', 'Pay Type']);
        $i = 1;
        foreach ($data as $row) {
            fputcsv($output, [
                $i++,
                $row['InvoiceNo'],
                $row['InvoiceDate'],
                $row['CustName'],
                $row['CellNo'],
                number_format($row['NetAmount'], 2),
                $row['PayType']
            ]);
        }
    }
    fclose($output);
    exit;
}

// ---------- JSON OUTPUT ----------
echo json_encode([
    'title' => $title . " ($from → $to)",
    'page' => $page,
    'per_page' => $perPage,
    'total_records' => $total,
    'total_pages' => $totalPages,
    'rows' => $data
]);
?>
