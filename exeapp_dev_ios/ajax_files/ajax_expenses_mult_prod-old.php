<?php
session_start();
include_once '../config.php';
require_once("../dbcontroller.php");
$db_handle = new DBController();
$user_id = $_SESSION['User']['id'];
$sql110 = "SELECT Roll FROM tbl_users WHERE id='$user_id'";
$row110 = getRecord($sql110);
$Roll = $row110['Roll'];

function uploadImage($filename, $filesize, $tempfile)
{
    $name = $filename;
    $size = $filesize;
    $ext = end(explode(".", $name));
    $allowed_ext = array("png", "jpg", "jpeg");
    if (in_array($ext, $allowed_ext)) {
        $new_image = '';
        $new_name = md5(rand()) . '.' . $ext;
        $path = '../../uploads/employee_expenses/' . $new_name;
        list($width, $height) = getimagesize($tempfile);
        if ($ext == 'png') {
            $new_image = imagecreatefrompng($tempfile);
        }
        if ($ext == 'jpg' || $ext == 'jpeg') {
            $new_image = imagecreatefromjpeg($tempfile);
        }
        $new_width = 500;
        $new_height = ($height / $width) * 500;
        $tmp_image = imagecreatetruecolor($new_width, $new_height);
        imagecopyresampled($tmp_image, $new_image, 0, 0, 0, 0, $new_width, $new_height, $width, $height);
        imagejpeg($tmp_image, $path, 100);
        imagedestroy($new_image);
        imagedestroy($tmp_image);
        return  $new_name;
    }
}

if ($_POST['action'] == 'saveExpenses') {
   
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

                        // Handle file uploads
                        if (isset($_FILES['Photo']['name'][$i]) && $_FILES['Photo']['name'][$i] != ''){
                            $FileName1 = $_FILES["Photo"]["name"][$i];
                            $FileSize1 = $_FILES["Photo"]["size"][$i];
                            $TempFile1 = $_FILES["Photo"]["tmp_name"][$i];
                            $ext = strtolower(pathinfo($FileName1, PATHINFO_EXTENSION));

                            if ($ext === 'pdf') {
                                $randno = rand(1, 100);
                                $baseName = str_replace(" ", "_", pathinfo($FileName1, PATHINFO_FILENAME));
                                $newFileName = $randno . "_" . $baseName . "." . $ext;
                                $dest = '../../uploads/employee_expenses/' . $newFileName;

                                if (move_uploaded_file($TempFile1, $dest)) {
                                    $Photo = $newFileName;
                                }
                            } else {
                                $Photo = uploadImage($FileName1, $FileSize1, $TempFile1);
                            }
                        } else {
                            $Photo = isset($_POST['OldPhoto'][$i]) ? $_POST['OldPhoto'][$i] : '';
                        }

                       if (isset($_FILES['Photo2']['name'][$i]) && $_FILES['Photo2']['name'][$i] != ''){
                            $FileName2 = $_FILES["Photo2"]["name"][$i];
                            $FileSize2 = $_FILES["Photo2"]["size"][$i];
                            $TempFile2 = $_FILES["Photo2"]["tmp_name"][$i];
                            $ext2 = strtolower(pathinfo($FileName2, PATHINFO_EXTENSION));

                            if ($ext2 === 'pdf') {
                                $randno2 = rand(1, 100);
                                $baseName2 = str_replace(" ", "_", pathinfo($FileName2, PATHINFO_FILENAME));
                                $newFileName2 = $randno2 . "_" . $baseName2 . "." . $ext2;
                                $dest2 = '../../uploads/employee_expenses/' . $newFileName2;

                                if (move_uploaded_file($TempFile2, $dest2)) {
                                    $Photo2 = $newFileName2;
                                }
                            } else {
                                $Photo2 = uploadImage($FileName2, $FileSize2, $TempFile2);
                            }
                        } else {
                            $Photo2 = isset($_POST['OldPhoto2'][$i]) ? $_POST['OldPhoto2'][$i] : '';
                        }

                        if (isset($_FILES['Photo3']['name'][$i]) && $_FILES['Photo3']['name'][$i] != ''){
                            $FileName3 = $_FILES["Photo3"]["name"][$i];
                            $FileSize3 = $_FILES["Photo3"]["size"][$i];
                            $TempFile3 = $_FILES["Photo3"]["tmp_name"][$i];
                            $ext3 = strtolower(pathinfo($FileName3, PATHINFO_EXTENSION));

                            if ($ext3 === 'pdf') {
                                $randno3 = rand(1, 100);
                                $baseName3 = str_replace(" ", "_", pathinfo($FileName3, PATHINFO_FILENAME));
                                $newFileName3 = $randno3 . "_" . $baseName3 . "." . $ext3;
                                $dest3 = '../../uploads/employee_expenses/' . $newFileName3;

                                if (move_uploaded_file($TempFile3, $dest3)) {
                                    $Photo3 = $newFileName3;
                                }
                            } else {
                                $Photo3 = uploadImage($FileName3, $FileSize3, $TempFile3);
                            }
                        } else {
                            $Photo3 = isset($_POST['OldPhoto3'][$i]) ? $_POST['OldPhoto3'][$i] : '';
                        }

                        if (isset($_FILES['Photo4']['name'][$i]) && $_FILES['Photo4']['name'][$i] != ''){
                            $FileName4 = $_FILES["Photo4"]["name"][$i];
                            $FileSize4 = $_FILES["Photo4"]["size"][$i];
                            $TempFile4 = $_FILES["Photo4"]["tmp_name"][$i];
                            $ext4 = strtolower(pathinfo($FileName4, PATHINFO_EXTENSION));

                            if ($ext4 === 'pdf') {
                                $randno4 = rand(1, 100);
                                $baseName4 = str_replace(" ", "_", pathinfo($FileName4, PATHINFO_FILENAME));
                                $newFileName4 = $randno4 . "_" . $baseName4 . "." . $ext4;
                                $dest4 = '../../uploads/employee_expenses/' . $newFileName4;

                                if (move_uploaded_file($TempFile4, $dest4)) {
                                    $Photo4 = $newFileName4;
                                }
                            } else {
                                $Photo4 = uploadImage($FileName4, $FileSize4, $TempFile4);
                            }
                        } else {
                            $Photo4 = isset($_POST['OldPhoto4'][$i]) ? $_POST['OldPhoto4'][$i] : '';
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

                if (isset($_FILES['Photo']['name'][$i]) && $_FILES['Photo']['name'][$i] != ''){
                    $FileName1 = $_FILES["Photo"]["name"][$i];
                    $FileSize1 = $_FILES["Photo"]["size"][$i];
                    $TempFile1 = $_FILES["Photo"]["tmp_name"][$i];
                    $ext = strtolower(pathinfo($FileName1, PATHINFO_EXTENSION));

                    if ($ext === 'pdf') {
                        $randno = rand(1, 100);
                        $baseName = str_replace(" ", "_", pathinfo($FileName1, PATHINFO_FILENAME));
                        $newFileName = $randno . "_" . $baseName . "." . $ext;
                        $dest = '../../uploads/employee_expenses/' . $newFileName;

                        if (move_uploaded_file($TempFile1, $dest)) {
                            $Photo = $newFileName;
                        }
                    } else {
                        $Photo = uploadImage($FileName1, $FileSize1, $TempFile1); // make sure this function handles indexed uploads
                    }
                        } else {
                            $Photo = isset($_POST['OldPhoto'][$i]) ? $_POST['OldPhoto'][$i] : '';
                        }


               if (isset($_FILES['Photo2']['name'][$i]) && $_FILES['Photo2']['name'][$i] != ''){
                    $FileName2 = $_FILES["Photo2"]["name"][$i];
                    $FileSize2 = $_FILES["Photo2"]["size"][$i];
                    $TempFile2 = $_FILES["Photo2"]["tmp_name"][$i];
                    $ext2 = strtolower(pathinfo($FileName2, PATHINFO_EXTENSION));

                    if ($ext2 === 'pdf') {
                        $randno2 = rand(1, 100);
                        $baseName2 = str_replace(" ", "_", pathinfo($FileName2, PATHINFO_FILENAME));
                        $newFileName2 = $randno2 . "_" . $baseName2 . "." . $ext2;
                        $dest2 = '../../uploads/employee_expenses/' . $newFileName2;

                        if (move_uploaded_file($TempFile2, $dest2)) {
                            $Photo2 = $newFileName2;
                        }
                    } else {
                        $Photo2 = uploadImage($FileName2, $FileSize2, $TempFile2); // make sure this function handles indexed uploads
                    }
                        } else {
                            $Photo2 = isset($_POST['OldPhoto2'][$i]) ? $_POST['OldPhoto2'][$i] : '';
                        }

                if (isset($_FILES['Photo3']['name'][$i]) && $_FILES['Photo3']['name'][$i] != ''){
                    $FileName3 = $_FILES["Photo3"]["name"][$i];
                    $FileSize3 = $_FILES["Photo3"]["size"][$i];
                    $TempFile3 = $_FILES["Photo3"]["tmp_name"][$i];
                    $ext3 = strtolower(pathinfo($FileName3, PATHINFO_EXTENSION));

                    if ($ext3 === 'pdf') {
                        $randno3 = rand(1, 100);
                        $baseName3 = str_replace(" ", "_", pathinfo($FileName3, PATHINFO_FILENAME));
                        $newFileName3 = $randno3 . "_" . $baseName3 . "." . $ext3;
                        $dest3 = '../../uploads/employee_expenses/' . $newFileName3;

                        if (move_uploaded_file($TempFile3, $dest3)) {
                            $Photo3 = $newFileName3;
                        }
                    } else {
                        $Photo3 = uploadImage($FileName3, $FileSize3, $TempFile3); // make sure this function handles indexed uploads
                    }
                        } else {
                            $Photo3 = isset($_POST['OldPhoto3'][$i]) ? $_POST['OldPhoto3'][$i] : '';
                        }


                if (isset($_FILES['Photo4']['name'][$i]) && $_FILES['Photo4']['name'][$i] != ''){
                    $FileName4 = $_FILES["Photo4"]["name"][$i];
                    $FileSize4 = $_FILES["Photo4"]["size"][$i];
                    $TempFile4 = $_FILES["Photo4"]["tmp_name"][$i];
                    $ext4 = strtolower(pathinfo($FileName4, PATHINFO_EXTENSION));

                    if ($ext4 === 'pdf') {
                        $randno4 = rand(1, 100);
                        $baseName4 = str_replace(" ", "_", pathinfo($FileName4, PATHINFO_FILENAME));
                        $newFileName4 = $randno4 . "_" . $baseName4 . "." . $ext4;
                        $dest4 = '../../uploads/employee_expenses/' . $newFileName4;

                        if (move_uploaded_file($TempFile4, $dest4)) {
                            $Photo4 = $newFileName4;
                        }
                    } else {
                        $Photo4 = uploadImage($FileName4, $FileSize4, $TempFile4); // make sure this function handles indexed uploads
                    }
                        } else {
                            $Photo4 = isset($_POST['OldPhoto4'][$i]) ? $_POST['OldPhoto4'][$i] : '';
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
    $i = $_POST['id']; ?>
    <div class="form-row expense-block" style="padding-left: 20px;border: 1px solid;padding-top: 10px;margin-top: 10px;" id="row<?php echo $i; ?>">
        <input type="hidden" name="srno[]" id="srno<?php echo $i; ?>" class="srno" value="<?php echo $i; ?>">

<div class="form-group float-label active col-12">
    <input type="text" 
           class="form-control" 
           autocomplete="off" 
           name="FrLocations" 
           id="FrLocations<?php echo $i;?>"
           onkeyup="getFrLocations(<?php echo $i;?>)" 
           placeholder="search Franchise..." 
           value="<?php echo $FrLocations; ?>" 
           required 
           onclick="this.select();">

    <!-- UNIQUE autocomplete list for each row -->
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
           value="<?php echo $UnderFrId; ?>" 
           readonly>
    <label class="form-control-label">Location ID <span class="text-danger">*</span></label>
</div>

        <div class="form-group float-label active">
            <select class="form-control" name="ExpCatId[]" id="ExpCatId<?php echo $i; ?>" onchange="checkExpCatId(this.value,<?php echo $i;?>)">
                <option selected="" value="" disabled>Select Expense Category</option>


                <?php
                $sql33 = "SELECT * FROM `tbl_expenses_category` WHERE Status=1";
                $row33 = getList($sql33);
                foreach ($row33 as $result) {
                ?>
                    <option value="<?php echo $result['id']; ?>" <?php if ($row7["ExpCatId"] == $result['id']) { ?> selected <?php } ?>>
                        <?php echo $result['Name']; ?></option>
                <?php } ?>
            </select>
            <label class="form-control-label">Expense Category</label>
        </div>

        <div class="form-group float-label active col-6">
            <input type="text" class="form-control txt" name="Amount[]" id="Amount<?php echo $i; ?>" value="<?php echo $row7['Amount']; ?>" autofocus required oninput="calTotAmt()">
            <label class="form-control-label">Amount</label>
        </div>

        <div class="form-group float-label active col-6">
            <input type="date" class="form-control" name="ExpenseDate[]" id="ExpenseDate<?php echo $i; ?>" value="<?php echo $row7['ExpenseDate']; ?>" required>
            <label class="form-control-label">Expense Date</label>
        </div>


        <div class="form-group float-label active col-6">
            <select class="form-control" name="PaymentMode[]" id="PaymentMode<?php echo $i; ?>" required>
                <option selected="" value="" disabled>Select Payment Type</option>
                <option value="Cash" <?php if ($row7["PaymentMode"] == 'Cash') { ?> selected <?php } ?>>
                    By Cash</option>
                <option value="Online" <?php if ($row7["PaymentMode"] == 'Online') { ?> selected <?php } ?>>
                    By Online</option>
            </select>
            <label class="form-control-label">Payment Type</label>
        </div>

        <div class="form-group float-label active col-6">
            <input type="number" class="form-control" name="VedPhone[]" id="VedPhone<?php echo $i; ?>" value="<?php echo $row7['VedPhone']; ?>">
            <label class="form-control-label">Vendor Mobile No</label>
        </div>
        
        <div class="form-group float-label active col-12">
                                        <input type="text" class="form-control" name="InvoiceNo[]" id="InvoiceNo<?php echo $i;?>" value="" required>
                                        <label class="form-control-label">Invoice No</label>
                                    </div>


        <div class="form-group float-label active col-12">
            <input type="text" class="form-control" id="Narration<?php echo $i; ?>" name="Narration[]" value="<?php echo $row7['Narration']; ?>" required>
            <label class="form-control-label">Narration</label>
        </div>
<?php if($user_id == 59){?>
        <div class="form-group col-12 file-upload-block">
            <label class="upload-label">Upload Receipt</label>
            <label for="Photo<?php echo $i; ?>" class="custom-file-upload" id="PhotoPreviewBox<?php echo $i; ?>">
                <div class="upload-box-content">
                    <i class="fas fa-cloud-upload-alt"></i>
                    <span>Click or Drag file here to upload (.png)</span>
                </div>
            </label>
            <input type="file" id="Photo<?php echo $i; ?>" name="Photo[]" accept=".png">
            
        </div>


        <!-- Upload Payment Receipt -->
       <div class="form-group col-12 file-upload-block">
            <label class="upload-label">Upload Payment Receipt</label>
            <label for="Photo2<?php echo $i; ?>" class="custom-file-upload" id="Photo2PreviewBox<?php echo $i; ?>">
                <div class="upload-box-content">
                    <i class="fas fa-file-image"></i>
                    <span>Click to upload (.png)</span>
                </div>
            </label>
            <input type="file" id="Photo2<?php echo $i; ?>" name="Photo2[]" accept=".png">
          
        </div>
        
        <?php } ?>

        <!-- Upload PDF -->
        <div class="form-group col-12 file-upload-block">
            <label class="upload-label">Upload PDF</label>
            <label for="Photo3<?php echo $i; ?>" class="custom-file-upload" id="Photo3PreviewBox<?php echo $i; ?>">
                <div class="upload-box-content">
                    <i class="fas fa-file-pdf"></i>
                    <span>Click to upload (.pdf)</span>
                </div>
            </label>
            <input type="file" id="Photo3<?php echo $i; ?>" name="Photo3[]" accept=".pdf">
           
        </div>


        <!-- Upload Product Image -->
        <!--<div class="form-group col-12 file-upload-block">
            <label class="upload-label">Upload Product Image</label>
            <label for="Photo4<?php echo $i; ?>" class="custom-file-upload" id="Photo4PreviewBox<?php echo $i; ?>">
                <div class="upload-box-content">
                    <i class="fas fa-box-open"></i>
                    <span>Click to upload (.png)</span>
                </div>
            </label>
            <input type="file" id="Photo4<?php echo $i; ?>" name="Photo4[]" accept=".png">
           
        </div> -->

<!--<div class="form-group float-label active col-12">
                                    <input type="file" class="form-control" id="Photo5<?php echo $i;?>" name="Photo5_<?php echo $i; ?>[]" accept=".png" multiple>
                                    <label class="form-control-label">Upload Multiple Receipt</label>
                                </div>-->
                               
<div class="form-group float-label active col-12">
                                    <input type="file" class="form-control" id="Photo5<?php echo $i;?>" accept=".png" multiple  onchange="convertToPDF(<?php echo $i;?>)">
                                    <label class="form-control-label">Upload your photos to create a PDF</label>
                                    </div>
                                     <input type="hidden" class="form-control" name="PdfLink[]" id="PdfLink<?php echo $i;?>" value="" autofocus readonly>
                                  
                                   <!-- <div style="padding-top:5px;">
                                    <button type="button" class="btn btn-info btn-sm" onclick="convertToPDF(<?php echo $i;?>)" id="makepdf<?php echo $i; ?>">Make Pdf Link</button>
                                    </div>-->
                                
                                
 

<!-- <div class="form-group float-label active col-12">
                                    <input type="text" class="form-control" name="PdfLink[]" id="PdfLink<?php echo $i;?>" value="" autofocus readonly>
                                    <label class="form-control-label">PDF LInk</label>
                                </div>-->
                                

        <div class="form-group float-label active col-12">
            <select class="form-control" name="Gst[]" id="Gst<?php echo $i; ?>" required>
                <!--<option selected="" value="" disabled>GST</option>-->
                <option value="No" >
                    No</option>
                <option value="Yes" >
                    Yes</option>

            </select>
            <label class="form-control-label">GST</label>
        </div>

        <!-- <div class="form-group float-label active col-10">
            <select class="form-control product-select" name="Product[]" id="Product<?php echo $i; ?>" required onchange="showAddButton(<?php echo $i; ?>,this.value)">
              
                <option value="Yes" >
                    Yes</option>
                <option value="No" >
                    No</option>
                

            </select>
            <label class="form-control-label" style="font-size: 10px;font-weight: 500;">Did You Purchase Inventory Product?</label>
        </div>


        <div class="form-group float-label active col-2 showbutton" id="showbutton<?php echo $i; ?>" style="display:block;">
            <button type="button" class="btn btn-info openmodal" onclick="openModal(<?php echo $i; ?>)">+</button>
        </div> -->

        <div class="col-lg-12 showcart" id="showcart2<?php echo $i; ?>">


        </div>
<input type="hidden" id="TotalAmt<?php echo $i;?>" class="form-control">
        <div class="btn-group-container" style="display: flex; gap: 10px; justify-content: flex-start; padding: 10px 20px;">
            <button type="button" class="btn btn-success" onclick="addExpenseRow()">+ Add</button>
            <button type="button" class="btn btn-danger remove-btn" onclick="this.closest('.expense-block').remove();">&times; Remove</button>
        </div>


    </div>
<?php
}

?>