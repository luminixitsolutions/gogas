<?php
session_start();
// Allow Flutter/native app requests (same as all_type_file_upload). Adjust or remove if not needed.
if (isset($_SERVER['HTTP_ORIGIN'])) {
    header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
    header('Access-Control-Allow-Credentials: true');
}
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

include_once '../config.php';
require_once("../dbcontroller.php");
$db_handle = new DBController();
$user_id = $_SESSION['User']['id'];
$sql110 = "SELECT Roll FROM tbl_users WHERE id='$user_id'";
$row110 = getRecord($sql110);
$Roll = $row110['Roll'];

// --- File upload config: save to project root uploads (matches view-expense-details ../uploads/employee_expenses) ---
$baseDir = dirname(__DIR__); // exeapp_dev_ios
$uploadBase = dirname($baseDir) . DIRECTORY_SEPARATOR . 'uploads' . DIRECTORY_SEPARATOR . 'employee_expenses' . DIRECTORY_SEPARATOR;
define('UPLOAD_EXPENSE_DIR', $uploadBase);
define('MAX_EXPENSE_FILE_SIZE', 20 * 1024 * 1024);   // 20 MB per file
define('MAX_EXPENSE_TOTAL_SIZE', 100 * 1024 * 1024); // 100 MB total per request

$allowed_image_ext = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp'];
$allowed_pdf_ext   = ['pdf'];
$allowed_image_mimes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp', 'image/bmp'];
$allowed_pdf_mimes   = ['application/pdf'];

if (!is_dir(UPLOAD_EXPENSE_DIR)) {
    @mkdir(UPLOAD_EXPENSE_DIR, 0755, true);
}

/**
 * Validate and save one expense file (image or PDF). Returns saved filename or null on error.
 * Uses same validation approach as all_type_file_upload.php (extension + MIME + size).
 */
function validateAndSaveExpenseFile($file, $type, &$totalSize) {
    global $allowed_image_ext, $allowed_pdf_ext, $allowed_image_mimes, $allowed_pdf_mimes;
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > MAX_EXPENSE_FILE_SIZE) {
        return null;
    }
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    $allowed_ext = ($type === 'pdf') ? $allowed_pdf_ext : $allowed_image_ext;
    $allowed_mimes = ($type === 'pdf') ? $allowed_pdf_mimes : $allowed_image_mimes;
    if (!in_array($ext, $allowed_ext)) {
        return null;
    }
    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime = finfo_file($finfo, $file['tmp_name']);
    finfo_close($finfo);
    $mimeOk = in_array($mime, $allowed_mimes);
    if (!$mimeOk && in_array($ext, $allowed_ext)) {
        if (in_array($mime, ['application/octet-stream', 'text/plain'])) {
            $mimeOk = true;
        }
        if ($type === 'pdf' && $ext === 'pdf' && $mime === 'application/octet-stream') {
            $mimeOk = true;
        }
    }
    if (!$mimeOk) {
        return null;
    }
    $totalSize += (int) $file['size'];
    if ($totalSize > MAX_EXPENSE_TOTAL_SIZE) {
        return null;
    }
    if ($type === 'pdf') {
        $safeName = preg_replace('/[^a-zA-Z0-9._-]/', '_', $file['name']);
        $safeName = pathinfo($safeName, PATHINFO_FILENAME) . '.' . $ext;
        $newFileName = rand(1, 99999) . '_' . $safeName;
        $dest = UPLOAD_EXPENSE_DIR . $newFileName;
        if (is_uploaded_file($file['tmp_name']) && move_uploaded_file($file['tmp_name'], $dest)) {
            return $newFileName;
        }
        return null;
    }
    return uploadImage($file['name'], $file['size'], $file['tmp_name']);
}

function uploadImage($filename, $filesize, $tempfile)
{
    $allowed_ext = array("png", "jpg", "jpeg", "gif", "webp", "bmp");
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    if (!in_array($ext, $allowed_ext)) {
        return '';
    }
    if ($filesize > MAX_EXPENSE_FILE_SIZE) {
        return '';
    }
    $new_name = md5(rand()) . '.jpg';
    $path = UPLOAD_EXPENSE_DIR . $new_name;
    $dim = @getimagesize($tempfile);
    if ($dim === false) {
        return '';
    }
    list($width, $height) = $dim;
    $new_image = false;
    if ($ext == 'png') {
        $new_image = @imagecreatefrompng($tempfile);
    } elseif ($ext == 'jpg' || $ext == 'jpeg') {
        $new_image = @imagecreatefromjpeg($tempfile);
    } elseif ($ext == 'gif') {
        $new_image = @imagecreatefromgif($tempfile);
    } elseif ($ext == 'webp' && function_exists('imagecreatefromwebp')) {
        $new_image = @imagecreatefromwebp($tempfile);
    } elseif ($ext == 'bmp' && function_exists('imagecreatefrombmp')) {
        $new_image = @imagecreatefrombmp($tempfile);
    }
    if ($new_image === false) {
        return '';
    }
    $new_width = 500;
    $new_height = ($width > 0) ? (int) (($height / $width) * 500) : 500;
    $tmp_image = imagecreatetruecolor($new_width, $new_height);
    if ($tmp_image) {
        imagecopyresampled($tmp_image, $new_image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        imagejpeg($tmp_image, $path, 100);
        imagedestroy($tmp_image);
    }
    imagedestroy($new_image);
    return file_exists($path) ? $new_name : '';
}

if ($_POST['action'] == 'saveExpenses') {

    // Debug: return JSON with $_FILES and $_POST (for Flutter / client debugging). Remove in production.
    if (!empty($_GET['debug']) || !empty($_POST['debug'])) {
        header('Content-Type: application/json; charset=utf-8');
        $files_debug = [];
        if (!empty($_FILES)) {
            foreach ($_FILES as $key => $arr) {
                $files_debug[$key] = [
                    'name' => $arr['name'],
                    'type' => isset($arr['type']) ? $arr['type'] : null,
                    'error' => isset($arr['error']) ? $arr['error'] : null,
                    'size' => isset($arr['size']) ? $arr['size'] : null,
                    'is_array' => is_array($arr['name']),
                ];
            }
        }
        echo json_encode(['POST_keys' => array_keys($_POST), 'FILES' => $files_debug, 'FILES_raw' => $_FILES]);
        exit;
    }

    /**
     * PHP may expose file inputs as "Photo[]" in $_FILES when form uses name="Photo[]".
     * Normalize so we always have Photo, Photo2, Photo3, Photo4 (without brackets).
     */
    $bracketKeys = ['Photo' => 'Photo[]', 'Photo2' => 'Photo2[]', 'Photo3' => 'Photo3[]', 'Photo4' => 'Photo4[]'];
    foreach ($bracketKeys as $base => $withBrackets) {
        if (empty($_FILES[$base]) && !empty($_FILES[$withBrackets])) {
            $_FILES[$base] = $_FILES[$withBrackets];
        }
    }

    /**
     * Flutter may send single file under alternate names (e.g. photo_camera, file_pdf).
     * Map to Photo / Photo3 for first row so upload still works.
     */
    if (!empty($_FILES['photo_camera']) && empty($_FILES['Photo'])) {
        $_FILES['Photo'] = $_FILES['photo_camera'];
    }
    if (!empty($_FILES['file_pdf']) && empty($_FILES['Photo3'])) {
        $_FILES['Photo3'] = $_FILES['file_pdf'];
    }

    /**
     * Normalize $_FILES for Flutter/single-file uploads.
     * Browser sends Photo[] with multiple indices; Flutter may send "Photo" or "Photo[]" with one file,
     * so PHP gives $_FILES['Photo']['name'] as string. Convert to array format so existing loop works.
     */
    $fileKeys = ['Photo', 'Photo2', 'Photo3', 'Photo4'];
    foreach ($fileKeys as $key) {
        if (empty($_FILES[$key])) continue;
        if (!is_array($_FILES[$key]['name'])) {
            $_FILES[$key]['name'] = [$_FILES[$key]['name']];
            $_FILES[$key]['type'] = [$_FILES[$key]['type']];
            $_FILES[$key]['tmp_name'] = [$_FILES[$key]['tmp_name']];
            $_FILES[$key]['error'] = [isset($_FILES[$key]['error']) ? $_FILES[$key]['error'] : UPLOAD_ERR_OK];
            $_FILES[$key]['size'] = [isset($_FILES[$key]['size']) ? $_FILES[$key]['size'] : 0];
        }
    }

    try { 
        // Initialize default values
        $PaymentMode = isset($_POST['PaymentMode']) ? addslashes(trim($_POST['PaymentMode'][0])) : '';
        $Gst = isset($_POST['Gst']) ? addslashes(trim($_POST['Gst'][0])) : 'No';
        $VedPhone = isset($_POST['VedPhone']) ? addslashes(trim($_POST['VedPhone'][0])) : '';
        $Photo = '';
        $Photo2 = '';
        $Photo3 = '';
        $Photo4 = '';
        $ExpCatId = isset($_POST['ExpCatId']) ? addslashes(trim($_POST['ExpCatId'][0])) : '';
             
        $id = isset($_POST['id']) ? $_POST['id'] : '';
        
        $Remark = addslashes(trim($_POST["Remark"]));
        $ExpenseDate = addslashes(trim($_POST["ExpDate"]));
        $StockDate = addslashes(trim($_POST["ExpDate"]));
        $TempPrdId = isset($_POST['TempPrdId']) ? $_POST['TempPrdId'] : '';
        $TempPrdId2 = isset($_POST['TempPrdId2']) ? $_POST['TempPrdId2'] : '';
        $FrId = addslashes(trim($_POST["Fr_Id"]));
        // Locations is int NOT NULL: use Fr_Id (location id) or 0 when empty
        $Locations = (isset($_POST["Locations"]) && $_POST["Locations"] !== '') ? (int)$_POST["Locations"] : ((isset($_POST["Fr_Id"]) && $_POST["Fr_Id"] !== '') ? (int)$_POST["Fr_Id"] : 0);
        // Claims is tinyint NOT NULL: use int or 0 when empty
        $Claims = (isset($_POST["Claims"]) && $_POST["Claims"] !== '') ? (int)$_POST["Claims"] : 0;
        $SendToApproval = addslashes(trim($_POST["SendToApproval"]));
        $CreatedDate = date('Y-m-d');
        $ModifiedDate = date('Y-m-d');
        $CreatedTime = date('h:i a');

        $date1 = date_create($ExpenseDate);
        $date2 = date_create($CreatedDate);
        $diff = date_diff($date1, $date2);
   
        if ($ExpenseDate < $CreatedDate) {
            $TotDays = $diff->format("%a");
        } else {
            $TotDays = 0;
        }

        $TotAmt = $_POST['TotAmt'];

        // Begin transaction
        $conn->begin_transaction();

        if ($id == '') {
            /*$sql = "SELECT * FROM tbl_expense_request WHERE ExpenseDate='$ExpenseDate' AND UserId = '$user_id' AND Amount='$TotAmt'";
            $rncnt = getRow($sql);
            if($rncnt > 0){
                $conn->rollback();
                echo 0;
                exit;
            }*/
            
            if ($Roll == 1 || $Roll == 7) {
                $qx = "INSERT INTO tbl_expense_request SET SendToApproval='$SendToApproval',mult='2',UserId = '$user_id',Status='0',Narration = '$Remark',Amount='$TotAmt',PaymentMode = '$PaymentMode',ExpenseDate='$ExpenseDate',CreatedDate='$CreatedDate',CreatedBy='$user_id',ModifedBy='$user_id',ModifedDate='$CreatedDate',Gst='$Gst',TempPrdId='$TempPrdId',TempPrdId2='$TempPrdId2',VedPhone='$VedPhone',FrId='$FrId',Photo='$Photo',Photo2='$Photo2',Photo3='$Photo3',Photo4='$Photo4',ExpCatId='$ExpCatId',TotDays='$TotDays',Locations='$Locations',TempUpdate=0,AdminStatus=1,ManagerStatus=0,MrgBy=0,AccBy='$user_id',AdminApproveDate='$CreatedDate',Claims='$Claims',AccountStatus=0,AccountBy=0,FinalAccountStatus=0,FinalAccountBy=0";
                if (!$conn->query($qx)) {
                    throw new Exception("Error inserting expense request: " . $conn->error);
                }
                $ExpId = mysqli_insert_id($conn);

                $sql = "DELETE FROM wallet WHERE UserId='$user_id' AND ExpId='$ExpId'";
                if (!$conn->query($sql)) {
                    throw new Exception("Error deleting wallet: " . $conn->error);
                }
                $Narration = "Amount Deduct against Expense " . $Remark;
                $sql = "INSERT INTO wallet SET UserId='$user_id',Amount='$TotAmt',Narration='$Remark',Status='Dr',CreatedDate='$CreatedDate',CreatedTime='$CreatedTime',ExpId='$ExpId'";
                if (!$conn->query($sql)) {
                    throw new Exception("Error inserting wallet: " . $conn->error);
                }
            } else {
                $qx = "INSERT INTO tbl_expense_request SET AdminStatus=0,ManagerStatus=0,SendToApproval='$SendToApproval',mult='2',UserId = '$user_id',Status='0',Narration = '$Remark',Amount='$TotAmt',PaymentMode = '$PaymentMode',ExpenseDate='$ExpenseDate',CreatedDate='$CreatedDate',CreatedBy='$user_id',ModifedBy='$user_id',ModifedDate='$CreatedDate',Gst='$Gst',TempPrdId='$TempPrdId',TempPrdId2='$TempPrdId2',VedPhone='$VedPhone',FrId='$FrId',Photo='$Photo',Photo2='$Photo2',Photo3='$Photo3',Photo4='$Photo4',ExpCatId='$ExpCatId',TotDays='$TotDays',Locations='$Locations',TempUpdate=0,Claims='$Claims',MrgBy=0,AccBy=0,AccountStatus=0,AccountBy=0,FinalAccountStatus=0,FinalAccountBy=0";
                if (!$conn->query($qx)) {
                    throw new Exception("Error inserting expense request: " . $conn->error);
                }
                $ExpId = mysqli_insert_id($conn);
            }         
            
            $number = count($_POST["Amount"]);
            $totalUploadSize = 0;

            if ($number > 0) {
                for ($i = 0; $i < $number; $i++) {
                    if (trim($_POST["Amount"][$i] != '')) {
                        $Amount = addslashes(trim($_POST["Amount"][$i]));
                        $PaymentMode = addslashes(trim($_POST["PaymentMode"][$i]));
                        $ExpenseDate = addslashes(trim($_POST["ExpenseDate"][$i]));
                        $Gst = addslashes(trim($_POST["Gst"][$i]));
                        $VedPhone = addslashes(trim($_POST["VedPhone"][$i]));
                        $Narration = addslashes(trim($_POST["Narration"][$i]));
                        $ExpCatId = addslashes(trim($_POST["ExpCatId"][$i]));
                        $srno = addslashes(trim($_POST["srno"][$i]));
                        $Product = addslashes(trim($_POST["Product"][$i]));
                        $PdfLink = isset($_POST["PdfLink"][$i]) ? addslashes(trim($_POST["PdfLink"][$i])) : '';
                        $InvoiceNo = addslashes(trim($_POST["InvoiceNo"][$i]));
                        //$Fr_Id = addslashes(trim($_POST["FrId"][$i]));
                        $Fr_Id = $FrId;
                        // Handle file uploads (validation + save): only process when file exists and upload OK
                        $Photo = isset($_POST['OldPhoto'][$i]) ? $_POST['OldPhoto'][$i] : '';
                        if (!empty($_FILES['Photo']['name'][$i]) && isset($_FILES['Photo']['error'][$i]) && (int)$_FILES['Photo']['error'][$i] === UPLOAD_ERR_OK) {
                            $file1 = ['name' => $_FILES['Photo']['name'][$i], 'type' => $_FILES['Photo']['type'][$i], 'tmp_name' => $_FILES['Photo']['tmp_name'][$i], 'error' => (int)$_FILES['Photo']['error'][$i], 'size' => (int)$_FILES['Photo']['size'][$i]];
                            $ext1 = strtolower(pathinfo($file1['name'], PATHINFO_EXTENSION));
                            $saved1 = validateAndSaveExpenseFile($file1, $ext1 === 'pdf' ? 'pdf' : 'image', $totalUploadSize);
                            if ($saved1 !== null && $saved1 !== '') $Photo = $saved1;
                        }

                        $Photo2 = isset($_POST['OldPhoto2'][$i]) ? $_POST['OldPhoto2'][$i] : '';
                        if (!empty($_FILES['Photo2']['name'][$i]) && isset($_FILES['Photo2']['error'][$i]) && (int)$_FILES['Photo2']['error'][$i] === UPLOAD_ERR_OK) {
                            $file2 = ['name' => $_FILES['Photo2']['name'][$i], 'type' => $_FILES['Photo2']['type'][$i], 'tmp_name' => $_FILES['Photo2']['tmp_name'][$i], 'error' => (int)$_FILES['Photo2']['error'][$i], 'size' => (int)$_FILES['Photo2']['size'][$i]];
                            $ext2 = strtolower(pathinfo($file2['name'], PATHINFO_EXTENSION));
                            $saved2 = validateAndSaveExpenseFile($file2, $ext2 === 'pdf' ? 'pdf' : 'image', $totalUploadSize);
                            if ($saved2 !== null && $saved2 !== '') $Photo2 = $saved2;
                        }

                        $Photo3 = isset($_POST['OldPhoto3'][$i]) ? $_POST['OldPhoto3'][$i] : '';
                        if (!empty($_FILES['Photo3']['name'][$i]) && isset($_FILES['Photo3']['error'][$i]) && (int)$_FILES['Photo3']['error'][$i] === UPLOAD_ERR_OK) {
                            $file3 = ['name' => $_FILES['Photo3']['name'][$i], 'type' => $_FILES['Photo3']['type'][$i], 'tmp_name' => $_FILES['Photo3']['tmp_name'][$i], 'error' => (int)$_FILES['Photo3']['error'][$i], 'size' => (int)$_FILES['Photo3']['size'][$i]];
                            $ext3 = strtolower(pathinfo($file3['name'], PATHINFO_EXTENSION));
                            $saved3 = validateAndSaveExpenseFile($file3, $ext3 === 'pdf' ? 'pdf' : 'image', $totalUploadSize);
                            if ($saved3 !== null && $saved3 !== '') $Photo3 = $saved3;
                        }

                        $Photo4 = isset($_POST['OldPhoto4'][$i]) ? $_POST['OldPhoto4'][$i] : '';
                        if (!empty($_FILES['Photo4']['name'][$i]) && isset($_FILES['Photo4']['error'][$i]) && (int)$_FILES['Photo4']['error'][$i] === UPLOAD_ERR_OK) {
                            $file4 = ['name' => $_FILES['Photo4']['name'][$i], 'type' => $_FILES['Photo4']['type'][$i], 'tmp_name' => $_FILES['Photo4']['tmp_name'][$i], 'error' => (int)$_FILES['Photo4']['error'][$i], 'size' => (int)$_FILES['Photo4']['size'][$i]];
                            $ext4 = strtolower(pathinfo($file4['name'], PATHINFO_EXTENSION));
                            $saved4 = validateAndSaveExpenseFile($file4, $ext4 === 'pdf' ? 'pdf' : 'image', $totalUploadSize);
                            if ($saved4 !== null && $saved4 !== '') $Photo4 = $saved4;
                        }

                        // Locations is int NOT NULL: use item's Fr_Id or 0
                        $LocationsItem = ($Fr_Id !== '' && $Fr_Id !== null) ? (int)$Fr_Id : 0;
                        // Insert expense request item
                        $sql22 = "INSERT INTO tbl_expense_request_items SET InvoiceNo='$InvoiceNo',PdfLink='$PdfLink',srno='$srno',Product='$Product',ExpCatId='$ExpCatId',Narration='$Narration',Claims='$Claims',Locations='$LocationsItem',FrId='$Fr_Id',ExpId='$ExpId',Amount='$Amount',PaymentMode='$PaymentMode',ExpenseDate='$ExpenseDate',Gst='$Gst',
                                  VedPhone='$VedPhone',Photo='$Photo',Photo2='$Photo2',Photo3='$Photo3',Photo4='$Photo4',MgrStatus=0,AdminStatus=0";
                        if (!$conn->query($sql22)) {
                            throw new Exception("Error inserting expense request item: " . $conn->error);
                        }
                        $ExpItemId = mysqli_insert_id($conn);
                        
                        // Process cart items for this expense item
                        if (isset($_SESSION["cart_item$srno"]) && is_array($_SESSION["cart_item$srno"])) {
                            foreach ($_SESSION["cart_item$srno"] as $product) {
                                $ProdId = $product['id'];
                                $Prod_Type  = $product['ProdType'];
                                $Unit2  = $product['Unit'];
                                $Qty = addslashes(trim($product['Qty']));
                                $sql2 = "SELECT * FROM tbl_units WHERE Name2='$Unit2'";
                                $row2 = getRecord($sql2);
                                $Unit = isset($row2['Name']) ? $row2['Name'] : '';
                                
                                $sql = "SELECT ProdId FROM tbl_cust_products_2025 WHERE id='$ProdId' AND CreatedBy='$Fr_Id'";
                                $row = getRecord($sql);
                                $MainProdId = isset($row['ProdId']) ? $row['ProdId'] : '';
                                
                                if($Prod_Type == 1){
                                    if($Unit2 == 'Pieces'){
                                        $Qty2 = addslashes(trim($product['Qty']));
                                    } else {
                                        $Qty2 = $product['Qty']*1000;
                                    }
                                } else {
                                    $Qty2 = addslashes(trim($product['Qty']));
                                }
                                
                                $PurchasePrice = addslashes(trim($product['PurchasePrice']));
                                $SellPrice = addslashes(trim($product['SellPrice']));

                                // Insert into expense product items
                                $qx = "INSERT INTO tbl_emp_expense_prod_items SET MainProdId='$MainProdId',ProdId='$ProdId',Qty='$Qty2',Unit='$Unit',Qty2='$Qty',Unit2='$Unit2',ProdType='$Prod_Type',srno='$srno',EmpId='$user_id',ExpId='$ExpId',ExpItemId='$ExpItemId',CreatedBy='$user_id',StockDate='$StockDate',Narration='$Narration',Status='Cr',UserId='$Fr_Id',CreatedDate='$CreatedDate',FrId='$Fr_Id',PurchasePrice='$PurchasePrice',SellPrice='$SellPrice'";
                                if (!$conn->query($qx)) {
                                    throw new Exception("Error inserting expense product item: " . $conn->error);
                                }

                                // Insert into stock table
                                $qx = "INSERT INTO tbl_cust_prod_stock_2025 SET MainProdId='$MainProdId',ProdId='$ProdId',Qty='$Qty2',Unit='$Unit',Qty2='$Qty',Unit2='$Unit2',ProdType='$Prod_Type',EmpExpItem='Yes',EmpExpId='$ExpId',ExpItemId='$ExpItemId',CreatedBy='$user_id',StockDate='$StockDate',Narration='$Narration',Status='Cr',UserId='$Fr_Id',CreatedDate='$CreatedDate',FrId='$Fr_Id',PurchasePrice='$PurchasePrice',SellPrice='$SellPrice'";
                                if (!$conn->query($qx)) {
                                    throw new Exception("Error inserting stock: " . $conn->error);
                                }
                                $InvId = mysqli_insert_id($conn);
                                
                                // Insert into backup table
                                $backup_q = "INSERT INTO tbl_cust_prod_stock_2025_backup 
                                            (MainProdId, ProdId, Qty, Unit, Qty2, Unit2, ProdType, EmpExpItem, EmpExpId, ExpItemId, CreatedBy, StockDate, Narration, Status, UserId, CreatedDate, FrId, PurchasePrice, SellPrice, orgstockid) 
                                        VALUES 
                                            ('$MainProdId', '$ProdId', '$Qty2', '$Unit', '$Qty', '$Unit2', '$Prod_Type', 'Yes', '$ExpId', '$ExpItemId', '$user_id', '$StockDate', '$Narration', 'Cr', '$Fr_Id', '$CreatedDate', '$Fr_Id', '$PurchasePrice', '$SellPrice', '$InvId')";
                                if (!$conn->query($backup_q)) {
                                    throw new Exception("Error inserting backup stock: " . $conn->error);
                                }

                                // Update product purchase price
                                $sql = "UPDATE tbl_cust_products_2025 SET PurchasePrice='$PurchasePrice' WHERE id='$ProdId'";
                                if (!$conn->query($sql)) {
                                    throw new Exception("Error updating product price: " . $conn->error);
                                }

                                unset($_SESSION["cart_item$srno"]);
                            }
                        }
                    }
                }
            }
            
            // Update GST status
            $sql55 = "SELECT * FROM `tbl_expense_request_items` WHERE Gst='Yes' AND ExpId='$ExpId'";
            $rncnt55 = getRow($sql55);
            if($rncnt55 > 0){
                $sql55 = "UPDATE tbl_expense_request SET Gst='Yes' WHERE id='$ExpId'";
            } else {
                $sql55 = "UPDATE tbl_expense_request SET Gst='No' WHERE id='$ExpId'";
            }
            if (!$conn->query($sql55)) {
                throw new Exception("Error updating GST status: " . $conn->error);
            }
            
            // Commit transaction for insert
            $conn->commit();
            echo 1;
            
        } else {
        try {
            // Begin transaction for update
            $conn->begin_transaction();
            
            // Initialize default values for update
            $Gst = isset($_POST['Gst']) ? addslashes(trim($_POST['Gst'][0])) : 'No';
            $ExpCatId = isset($_POST['ExpCatId']) ? addslashes(trim($_POST['ExpCatId'][0])) : '';
            
            $qx = "UPDATE tbl_expense_request SET AdminStatus=0,ManagerStatus=0,SendToApproval='$SendToApproval',Narration = '$Remark',Amount='$TotAmt',ExpenseDate='$ExpenseDate',ModifedDate='$CreatedDate',ModifedBy='$user_id',Gst='$Gst',
            FrId='$FrId',ExpCatId='$ExpCatId',TotDays='$TotDays',Claims='$Claims' WHERE id='$id'";
            if (!$conn->query($qx)) {
                throw new Exception("Error updating expense request: " . $conn->error);
            }
            $ExpId = $id;
            
            if ($Roll == 1 || $Roll == 7) {
                $sql = "DELETE FROM wallet WHERE UserId='$user_id' AND ExpId='$ExpId'";
                if (!$conn->query($sql)) {
                    throw new Exception("Error deleting wallet: " . $conn->error);
                }
                $Narration = "Amount Deduct against Expense " . $Remark;
                $sql = "INSERT INTO wallet SET UserId='$user_id',Amount='$TotAmt',Narration='$Remark',Status='Dr',CreatedDate='$CreatedDate',CreatedTime='$CreatedTime',ExpId='$ExpId'";
                if (!$conn->query($sql)) {
                    throw new Exception("Error inserting wallet: " . $conn->error);
                }
            }
            
            // Delete existing items marked for deletion
            if (!empty($ExpId) && is_numeric($ExpId)) {
                $sql = "DELETE FROM tbl_expense_request_items WHERE ExpId='$ExpId' AND AdminStatus=2";
                if (!$conn->query($sql)) {
                    throw new Exception("Error deleting expense items: " . $conn->error);
                }
                
                // Delete expense product items
                $sql = "DELETE tp FROM tbl_emp_expense_prod_items tp INNER JOIN tbl_expense_request_items te ON te.id=tp.ExpItemId WHERE tp.ExpId='$ExpId' AND te.AdminStatus=2";
                if (!$conn->query($sql)) {
                    throw new Exception("Error deleting expense product items: " . $conn->error);
                }
                
                // Delete stock records
                $sql = "DELETE FROM tbl_cust_prod_stock_2025 WHERE EmpExpId='$ExpId' AND EmpExpItem='Yes' AND Status='Cr'";
                if (!$conn->query($sql)) {
                    throw new Exception("Error deleting stock records: " . $conn->error);
                }
            }

            $number = count($_POST["Amount"]);
            $totalUploadSize = 0;
            if ($number > 0) {
                for ($i = 0; $i < $number; $i++) {
                    if (trim($_POST["Amount"][$i] != '')) {
                        $Amount = addslashes(trim($_POST["Amount"][$i]));
                        $PaymentMode = addslashes(trim($_POST["PaymentMode"][$i]));
                        $ExpenseDate = addslashes(trim($_POST["ExpenseDate"][$i]));
                        $Gst = addslashes(trim($_POST["Gst"][$i]));
                        $VedPhone = addslashes(trim($_POST["VedPhone"][$i]));
                        $Narration = addslashes(trim($_POST["Narration"][$i]));
                        $ExpCatId = addslashes(trim($_POST["ExpCatId"][$i]));
                        $srno = addslashes(trim($_POST["srno"][$i]));
                        $Product = addslashes(trim($_POST["Product"][$i]));
                        $PdfLink = isset($_POST["PdfLink"][$i]) ? addslashes(trim($_POST["PdfLink"][$i])) : '';
                        $InvoiceNo = addslashes(trim($_POST["InvoiceNo"][$i]));
                        $Fr_Id = addslashes(trim($_POST["FrId"][$i]));

                        $Photo = isset($_POST['OldPhoto'][$i]) ? $_POST['OldPhoto'][$i] : '';
                        if (!empty($_FILES['Photo']['name'][$i])) {
                            $file1 = ['name' => $_FILES['Photo']['name'][$i], 'type' => $_FILES['Photo']['type'][$i], 'tmp_name' => $_FILES['Photo']['tmp_name'][$i], 'error' => $_FILES['Photo']['error'][$i], 'size' => $_FILES['Photo']['size'][$i]];
                            $ext1 = strtolower(pathinfo($file1['name'], PATHINFO_EXTENSION));
                            $saved1 = validateAndSaveExpenseFile($file1, $ext1 === 'pdf' ? 'pdf' : 'image', $totalUploadSize);
                            if ($saved1 !== null && $saved1 !== '') $Photo = $saved1;
                        }

                        $Photo2 = isset($_POST['OldPhoto2'][$i]) ? $_POST['OldPhoto2'][$i] : '';
                        if (!empty($_FILES['Photo2']['name'][$i])) {
                            $file2 = ['name' => $_FILES['Photo2']['name'][$i], 'type' => $_FILES['Photo2']['type'][$i], 'tmp_name' => $_FILES['Photo2']['tmp_name'][$i], 'error' => $_FILES['Photo2']['error'][$i], 'size' => $_FILES['Photo2']['size'][$i]];
                            $ext2 = strtolower(pathinfo($file2['name'], PATHINFO_EXTENSION));
                            $saved2 = validateAndSaveExpenseFile($file2, $ext2 === 'pdf' ? 'pdf' : 'image', $totalUploadSize);
                            if ($saved2 !== null && $saved2 !== '') $Photo2 = $saved2;
                        }

                        $Photo3 = isset($_POST['OldPhoto3'][$i]) ? $_POST['OldPhoto3'][$i] : '';
                        if (!empty($_FILES['Photo3']['name'][$i])) {
                            $file3 = ['name' => $_FILES['Photo3']['name'][$i], 'type' => $_FILES['Photo3']['type'][$i], 'tmp_name' => $_FILES['Photo3']['tmp_name'][$i], 'error' => $_FILES['Photo3']['error'][$i], 'size' => $_FILES['Photo3']['size'][$i]];
                            $ext3 = strtolower(pathinfo($file3['name'], PATHINFO_EXTENSION));
                            $saved3 = validateAndSaveExpenseFile($file3, $ext3 === 'pdf' ? 'pdf' : 'image', $totalUploadSize);
                            if ($saved3 !== null && $saved3 !== '') $Photo3 = $saved3;
                        }

                        $Photo4 = isset($_POST['OldPhoto4'][$i]) ? $_POST['OldPhoto4'][$i] : '';
                        if (!empty($_FILES['Photo4']['name'][$i])) {
                            $file4 = ['name' => $_FILES['Photo4']['name'][$i], 'type' => $_FILES['Photo4']['type'][$i], 'tmp_name' => $_FILES['Photo4']['tmp_name'][$i], 'error' => $_FILES['Photo4']['error'][$i], 'size' => $_FILES['Photo4']['size'][$i]];
                            $ext4 = strtolower(pathinfo($file4['name'], PATHINFO_EXTENSION));
                            $saved4 = validateAndSaveExpenseFile($file4, $ext4 === 'pdf' ? 'pdf' : 'image', $totalUploadSize);
                            if ($saved4 !== null && $saved4 !== '') $Photo4 = $saved4;
                        }

                        $LocationsItem = ($Fr_Id !== '' && $Fr_Id !== null) ? (int)$Fr_Id : 0;
                        $sql22 = "INSERT INTO tbl_expense_request_items SET InvoiceNo='$InvoiceNo',PdfLink='$PdfLink',srno='$srno',Product='$Product',ExpCatId='$ExpCatId',Narration='$Narration',Claims='$Claims',Locations='$LocationsItem',FrId='$Fr_Id',ExpId='$ExpId',Amount='$Amount',PaymentMode='$PaymentMode',ExpenseDate='$ExpenseDate',Gst='$Gst',
                                  VedPhone='$VedPhone',Photo='$Photo',Photo2='$Photo2',Photo3='$Photo3',Photo4='$Photo4',MgrStatus=0,AdminStatus=0";
                        if (!$conn->query($sql22)) {
                            throw new Exception("Error inserting expense request item: " . $conn->error);
                        }
                        $ExpItemId = mysqli_insert_id($conn);
                
                
                
        
        

                        // Process cart items for this expense item
                        if (isset($_SESSION["cart_item$srno"]) && is_array($_SESSION["cart_item$srno"])) {
                            foreach ($_SESSION["cart_item$srno"] as $product) {
                                $ProdId = $product['id'];
                                $Prod_Type  = $product['ProdType'];
                                $Unit2  = $product['Unit'];
                                $Qty = addslashes(trim($product['Qty']));
                                $sql2 = "SELECT * FROM tbl_units WHERE Name2='$Unit2'";
                                $row2 = getRecord($sql2);
                                $Unit = isset($row2['Name']) ? $row2['Name'] : '';
                                
                                $sql = "SELECT ProdId FROM tbl_cust_products_2025 WHERE id='$ProdId' AND CreatedBy='$Fr_Id'";
                                $row = getRecord($sql);
                                $MainProdId = isset($row['ProdId']) ? $row['ProdId'] : '';
                                
                                if($Prod_Type == 1){
                                    if($Unit2 == 'Pieces'){
                                        $Qty2 = addslashes(trim($product['Qty']));
                                    } else {
                                        $Qty2 = $product['Qty']*1000;
                                    }
                                } else {
                                    $Qty2 = addslashes(trim($product['Qty']));
                                }
                                
                                $PurchasePrice = addslashes(trim($product['PurchasePrice']));
                                $SellPrice = addslashes(trim($product['SellPrice']));

                                // Insert into expense product items
                                $qx = "INSERT INTO tbl_emp_expense_prod_items SET MainProdId='$MainProdId',ProdId='$ProdId',Qty='$Qty2',Unit='$Unit',Qty2='$Qty',Unit2='$Unit2',ProdType='$Prod_Type',srno='$srno',EmpId='$user_id',ExpId='$ExpId',ExpItemId='$ExpItemId',CreatedBy='$user_id',StockDate='$StockDate',Narration='$Narration',Status='Cr',UserId='$Fr_Id',CreatedDate='$CreatedDate',FrId='$Fr_Id',PurchasePrice='$PurchasePrice',SellPrice='$SellPrice'";
                                if (!$conn->query($qx)) {
                                    throw new Exception("Error inserting expense product item: " . $conn->error);
                                }

                                // Insert into stock table
                                $qx = "INSERT INTO tbl_cust_prod_stock_2025 SET MainProdId='$MainProdId',ProdId='$ProdId',Qty='$Qty2',Unit='$Unit',Qty2='$Qty',Unit2='$Unit2',ProdType='$Prod_Type',EmpExpItem='Yes',EmpExpId='$ExpId',ExpItemId='$ExpItemId',CreatedBy='$user_id',StockDate='$StockDate',Narration='$Narration',Status='Cr',UserId='$Fr_Id',CreatedDate='$CreatedDate',FrId='$Fr_Id',PurchasePrice='$PurchasePrice',SellPrice='$SellPrice'";
                                if (!$conn->query($qx)) {
                                    throw new Exception("Error inserting stock: " . $conn->error);
                                }
                                $InvId = mysqli_insert_id($conn);
                                
                                // Insert into backup table
                                $backup_q = "INSERT INTO tbl_cust_prod_stock_2025_backup 
                                            (MainProdId, ProdId, Qty, Unit, Qty2, Unit2, ProdType, EmpExpItem, EmpExpId, ExpItemId, CreatedBy, StockDate, Narration, Status, UserId, CreatedDate, FrId, PurchasePrice, SellPrice, orgstockid) 
                                        VALUES 
                                            ('$MainProdId', '$ProdId', '$Qty2', '$Unit', '$Qty', '$Unit2', '$Prod_Type', 'Yes', '$ExpId', '$ExpItemId', '$user_id', '$StockDate', '$Narration', 'Cr', '$Fr_Id', '$CreatedDate', '$Fr_Id', '$PurchasePrice', '$SellPrice', '$InvId')";
                                if (!$conn->query($backup_q)) {
                                    throw new Exception("Error inserting backup stock: " . $conn->error);
                                }

                                // Update product purchase price
                                $sql = "UPDATE tbl_cust_products_2025 SET PurchasePrice='$PurchasePrice' WHERE id='$ProdId'";
                                if (!$conn->query($sql)) {
                                    throw new Exception("Error updating product price: " . $conn->error);
                                }

                                unset($_SESSION["cart_item$srno"]);
                            }
                        }
            }
        }
    }
            
            // Update GST status
            $sql55 = "SELECT * FROM `tbl_expense_request_items` WHERE Gst='Yes' AND ExpId='$ExpId'";
            $rncnt55 = getRow($sql55);
            if($rncnt55 > 0){
                $sql55 = "UPDATE tbl_expense_request SET Gst='Yes' WHERE id='$ExpId'";
            } else {
                $sql55 = "UPDATE tbl_expense_request SET Gst='No' WHERE id='$ExpId'";
            }
            if (!$conn->query($sql55)) {
                throw new Exception("Error updating GST status: " . $conn->error);
            }
            
            // Commit transaction
            $conn->commit();
            echo 1;
            
        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            error_log("Expense update error: " . $e->getMessage());
            echo $e->getMessage();
        }
    }
    
    } catch (Exception $e) {
        // Rollback transaction on error (outer catch for entire saveExpenses action)
        $conn->rollback();
        error_log("Expense save error: " . $e->getMessage());
       // echo 0;
        echo $e->getMessage();
    }
}


if ($_POST['action'] == 'getExpenseRow') {
    $i = $_POST['id'];
    $sql33_cat = "SELECT * FROM `tbl_expenses_category` WHERE Status=1";
    $row33_cat = getList($sql33_cat);
?>
    <div class="form-row expense-block" style="padding-left: 20px;border: 1px solid;padding-top: 10px;margin-top: 10px;" id="row<?php echo $i; ?>">
        <input type="hidden" name="srno[]" class="srno" id="srno<?php echo $i; ?>" value="<?php echo $i; ?>">

<div class="form-group float-label active col-12">
    <input type="text" 
           class="form-control" 
           autocomplete="off" 
           name="FrLocations" 
           id="FrLocations<?php echo $i;?>"
           onkeyup="getFrLocations(<?php echo $i;?>)" 
           placeholder="search Franchise..." 
           value="" 
           required 
           onclick="this.select();">

    <div id="autocomplete-list2-<?php echo $i;?>" 
         class="autocomplete-list" 
         style="display:none; position:absolute; z-index:9999;">
    </div>

    <label class="form-control-label">
        Franchise <span class="text-danger">*</span>
    </label>
</div>

<div class="form-group float-label active col-12">
    <input type="text" class="form-control"
           name="FrId[]" 
           id="FrId<?php echo $i;?>"
           value="" 
           readonly>
    <label class="form-control-label">Location ID <span class="text-danger">*</span></label>
</div>

<div class="form-group float-label active">
    <select class="form-control" name="ExpCatId[]" id="ExpCatId<?php echo $i;?>" onchange="checkExpCatId(this.value,<?php echo $i;?>)" required>
        <option selected="" value="" disabled>Select Expense Category</option>
        <?php foreach ($row33_cat as $result) { ?>
            <option value="<?php echo $result['id']; ?>"><?php echo htmlspecialchars($result['Name']); ?></option>
        <?php } ?>
    </select>
    <label class="form-control-label">Expense Category</label>
</div>

<div class="form-group float-label active col-6">
    <input type="text" class="form-control txt" name="Amount[]" id="Amount<?php echo $i;?>" value="" autofocus required oninput="calTotAmt()">
    <label class="form-control-label">Amount</label>
</div>

<div class="form-group float-label active col-6">
    <input type="date" class="form-control" name="ExpenseDate[]" id="ExpenseDate<?php echo $i;?>" value="" required onchange="checkDate(this.value,<?php echo $i;?>)">
    <label class="form-control-label">Expense Date</label>
</div>

<div class="form-group float-label active col-6">
    <select class="form-control" name="PaymentMode[]" id="PaymentMode<?php echo $i;?>" required>
        <option selected="" value="" disabled>Select Payment Type</option>
        <option value="Cash">By Cash</option>
        <option value="Online">By Online</option>
    </select>
    <label class="form-control-label">Payment Type</label>
</div>

<div class="form-group float-label active col-6">
    <input type="number" class="form-control" name="VedPhone[]" id="VedPhone<?php echo $i;?>" value="">
    <label class="form-control-label">Vendor Mobile No</label>
</div>

<div class="form-group float-label active col-12">
    <input type="text" class="form-control" name="InvoiceNo[]" id="InvoiceNo<?php echo $i;?>" value="" required>
    <label class="form-control-label">Invoice No</label>
</div>

<div class="form-group float-label active col-12">
    <input type="text" class="form-control" id="Narration<?php echo $i;?>" name="Narration[]" value="" required>
    <label class="form-control-label">Narration</label>
</div>

<div class="card upload-card">
    <h2>Photo from camera</h2>
    <label for="Photo<?php echo $i;?>" class="file-label">Take photo</label>
    <input type="file" id="Photo<?php echo $i;?>" name="Photo[]" accept="image/jpeg,.jpg,.jpeg">
    <p class="hint">Opens camera directly (JPG).</p>
</div>

<div class="card upload-card">
    <h2>PDF document</h2>
    <label for="Photo3<?php echo $i;?>" class="file-label">Choose PDF</label>
    <input type="file" id="Photo3<?php echo $i;?>" name="Photo3[]" accept=".pdf,application/pdf">
    <p class="hint">PDF only.</p>
</div>

<input type="hidden" class="form-control" name="PdfLink[]" id="PdfLink<?php echo $i;?>" value="" readonly>

<div class="form-group float-label active col-12">
    <select class="form-control" name="Gst[]" id="Gst<?php echo $i;?>" required>
        <option value="No">No</option>
        <option value="Yes">Yes</option>
    </select>
    <label class="form-control-label">GST</label>
</div>

<div class="col-lg-12 showcart" id="showcart2<?php echo $i;?>" style="overflow-x: auto; width: 100%;">
</div>

<input type="hidden" id="TotalAmt<?php echo $i;?>" class="form-control">
<div class="btn-group-container" style="display: flex; gap: 10px; justify-content: flex-start; padding: 10px 20px;">
    <button type="button" class="btn btn-success" onclick="addExpenseRow()">+ Add</button>
    <button type="button" class="btn btn-danger remove-btn" onclick="var b=this.closest('.expense-block'); b.remove(); var n=document.querySelectorAll('#expenseContainer .expense-block').length; $('#rncnt').val(n);">&times; Remove</button>
</div>

    </div>
<?php
}

?>