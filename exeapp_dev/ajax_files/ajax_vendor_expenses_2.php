<?php
session_start();
include_once '../config.php';

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$user_id = $_SESSION['User']['id'];

/* ---------------- IMAGE UPLOAD ---------------- */
function uploadImage($filename, $filesize, $tempfile)
{
    if (!$filename) return '';

    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $allowed = ['png','jpg','jpeg'];
    if (!in_array($ext, $allowed)) return '';

    $new_name = md5(uniqid()) . '.' . $ext;
    $path = '../../uploads/vendor_expense/' . $new_name;

    list($w, $h) = getimagesize($tempfile);
    $src = ($ext == 'png') ? imagecreatefrompng($tempfile) : imagecreatefromjpeg($tempfile);

    $nw = 500;
    $nh = ($h/$w)*500;

    $tmp = imagecreatetruecolor($nw, $nh);
    imagecopyresampled($tmp, $src, 0, 0, 0, 0, $nw, $nh, $w, $h);
    imagejpeg($tmp, $path, 90);

    imagedestroy($src);
    imagedestroy($tmp);

    return $new_name;
}

/* ---------------- MAIN ---------------- */
if ($_POST['action'] == 'saveExpenses') {

    try {

        $conn->begin_transaction();

        /* -------- INPUTS -------- */
        $id             = $_POST['id'] ?? '';
        $VedId          = addslashes(trim($_POST["VedId"]));
        $Narration      = addslashes(trim($_POST["Narration"]));
        $Amount         = addslashes(trim($_POST["Amount"]));
        $PaymentMode    = addslashes(trim($_POST["PaymentMode"]));
        $ExpenseDate    = addslashes(trim($_POST["ExpenseDate"]));
        $Gst            = addslashes(trim($_POST["Gst"]));
        $VedPhone       = addslashes(trim($_POST["VedPhone"]));
        $TempPrdId      = $_POST['TempPrdId'];
        $TempPrdId2     = $_POST['TempPrdId2'];
        $FrId           = addslashes(trim($_POST["Locations"]));
        $InvoiceNo      = addslashes(trim($_POST["InvoiceNo"]));
        $TradeName      = addslashes(trim($_POST["TradeName"]));
        $TypeOfVendor   = addslashes(trim($_POST["TypeOfVendor"]));
        $PoNo           = addslashes(trim($_POST["PoNo"]));
        $Locations      = addslashes(trim($_POST["Locations"]));
        $AdvAmount      = addslashes(trim($_POST["AdvAmount"]));
        $InvType        = addslashes(trim($_POST["InvType"]));
        $Transportation = addslashes(trim($_POST["Transportation"]));
        $DuePaymentDate = addslashes(trim($_POST["DuePaymentDate"]));
        $Product        = addslashes(trim($_POST["Product"]));

        $CreatedDate = date('Y-m-d');
        $StockDate   = $ExpenseDate;

        /* -------- PHOTO 1 -------- */
        $Photo = $_POST['OldPhoto'] ?? '';
        if (!empty($_FILES['Photo']['name'])) {
            $Photo = uploadImage($_FILES['Photo']['name'], $_FILES['Photo']['size'], $_FILES['Photo']['tmp_name']);
        }

        /* -------- PHOTO 2 / PDF -------- */
        $Photo2 = $_POST['OldPhoto2'] ?? '';
        if (!empty($_FILES['Photo2']['name'])) {

            $ext2 = strtolower(pathinfo($_FILES['Photo2']['name'], PATHINFO_EXTENSION));

            if ($ext2 == 'pdf') {
                $rand = rand(100,999);
                $name = str_replace(' ','_',pathinfo($_FILES['Photo2']['name'], PATHINFO_FILENAME));
                $Photo2 = $rand . "_" . $name . ".pdf";
                move_uploaded_file($_FILES['Photo2']['tmp_name'], '../../uploads/vendor_expense/'.$Photo2);
            } else {
                $Photo2 = uploadImage($_FILES['Photo2']['name'], $_FILES['Photo2']['size'], $_FILES['Photo2']['tmp_name']);
            }
        }

        /* =====================================================
           UPDATE EXPENSE
        ===================================================== */
        if ($id != '') {

            $conn->query("UPDATE tbl_vendor_expenses SET
                DuePaymentDate='$DuePaymentDate',
                Transportation='$Transportation',
                Product='$Product',
                InvType='$InvType',
                TradeName='$TradeName',
                TypeOfVendor='$TypeOfVendor',
                PoNo='$PoNo',
                Locations='$Locations',
                AdvAmount='$AdvAmount',
                VedId='$VedId',
                UserId='$user_id',
                Status='0',
                Narration='$Narration',
                Amount='$Amount',
                PaymentMode='$PaymentMode',
                ExpenseDate='$ExpenseDate',
                ModifiedDate='$CreatedDate',
                ModifiedBy='$user_id',
                Gst='$Gst',
                TempPrdId='$TempPrdId',
                TempPrdId2='$TempPrdId2',
                VedPhone='$VedPhone',
                FrId='$FrId',
                Photo='$Photo',
                Photo2='$Photo2',
                InvoiceNo='$InvoiceNo',
                BdmStatus=0,
                PurchaseStatus=0,
                ManagerStatus=0,
                AdminStatus=0
                WHERE id='$id'
            ");

            $SaveInvId = $id;

            $conn->query("DELETE FROM tbl_ved_expense_items WHERE ExpId='$id'");
            $conn->query("DELETE FROM tbl_cust_prod_stock_2025 WHERE VedExpId='$id' AND VedExpItem='Yes' AND Status='Cr'");
        }
        /* =====================================================
           INSERT NEW EXPENSE
        ===================================================== */
        else {

            $dup = getRow("SELECT id FROM tbl_vendor_expenses 
                           WHERE VedId='$VedId' AND Amount='$Amount' AND InvoiceNo='$InvoiceNo'
                           AND (BdmStatus!='2' AND PurchaseStatus!='2' AND ManagerStatus!='2' AND AdminStatus!='2')");

            if ($dup > 0) {
                $conn->rollback();
                echo 0;
                exit;
            }

            $conn->query("INSERT INTO tbl_vendor_expenses SET
                DuePaymentDate='$DuePaymentDate',
                Transportation='$Transportation',
                Product='$Product',
                InvType='$InvType',
                TradeName='$TradeName',
                TypeOfVendor='$TypeOfVendor',
                PoNo='$PoNo',
                Locations='$Locations',
                AdvAmount='$AdvAmount',
                VedId='$VedId',
                UserId='$user_id',
                Status='0',
                Narration='$Narration',
                Amount='$Amount',
                PaymentMode='$PaymentMode',
                ExpenseDate='$ExpenseDate',
                CreatedDate='$CreatedDate',
                CreatedBy='$user_id',
                Gst='$Gst',
                TempPrdId='$TempPrdId',
                TempPrdId2='$TempPrdId2',
                VedPhone='$VedPhone',
                FrId='$FrId',
                Photo='$Photo',
                Photo2='$Photo2',
                InvoiceNo='$InvoiceNo',NewProd='Yes'
            ");

            $SaveInvId = $conn->insert_id;
        }

        /* =====================================================
           ITEMS + STOCK + BACKUP
        ===================================================== */
        foreach ($_SESSION['cart_item1'] as $p) {

            $ProdId   = $p['id'];
            $Qty      = $p['Qty'];
            $Unit2    = $p['Unit'];
            $ProdType = $p['ProdType'];

            $unitRow = getRecord("SELECT Name FROM tbl_units WHERE Name2='$Unit2'");
            $Unit = $unitRow['Name'];

            $row = getRecord("SELECT ProdId FROM tbl_cust_products_2025 WHERE id='$ProdId' AND CreatedBy='$FrId'");
            $MainProdId = $row['ProdId'];

            $Qty2 = ($Unit2 == 'Pieces') ? $Qty : ($Qty * 1000);

            $PurchasePrice = $p['PurchasePrice'];
            $SellPrice     = $p['SellPrice'];

            $conn->query("INSERT INTO tbl_ved_expense_items SET
                MainProdId='$MainProdId', ProdId='$ProdId', Qty='$Qty2', Unit='$Unit',
                Qty2='$Qty', Unit2='$Unit2', ProdType='$ProdType', VedId='$VedId',
                ExpId='$SaveInvId', InvId='$SaveInvId', CreatedBy='$user_id',
                StockDate='$StockDate', Narration='$Narration', Status='Cr',
                UserId='$FrId', CreatedDate='$CreatedDate', FrId='$FrId',
                PurchasePrice='$PurchasePrice', SellPrice='$SellPrice'
            ");

            $conn->query("INSERT INTO tbl_cust_prod_stock_2025 SET
                MainProdId='$MainProdId', ProdId='$ProdId', Qty='$Qty2', Unit='$Unit',
                Qty2='$Qty', Unit2='$Unit2', ProdType='$ProdType', VedExpItem='Yes',
                VedExpId='$SaveInvId', VedInvId='$SaveInvId', CreatedBy='$user_id',
                StockDate='$StockDate', Narration='$Narration', Status='Cr',
                UserId='$FrId', CreatedDate='$CreatedDate', FrId='$FrId',
                PurchasePrice='$PurchasePrice', SellPrice='$SellPrice'
            ");

            $InvId = $conn->insert_id;

            $conn->query("INSERT INTO tbl_cust_prod_stock_2025_backup SET
                MainProdId='$MainProdId', ProdId='$ProdId', Qty='$Qty2', Unit='$Unit',
                Qty2='$Qty', Unit2='$Unit2', ProdType='$ProdType', VedExpItem='Yes',
                VedExpId='$SaveInvId', VedInvId='$SaveInvId', CreatedBy='$user_id',
                StockDate='$StockDate', Narration='$Narration', Status='Cr',
                UserId='$FrId', CreatedDate='$CreatedDate', FrId='$FrId',
                PurchasePrice='$PurchasePrice', SellPrice='$SellPrice',
                orgstockid='$InvId'
            ");

            $conn->query("UPDATE tbl_cust_products_2025 SET PurchasePrice='$PurchasePrice' WHERE id='$ProdId'");
        }

        unset($_SESSION['cart_item1']);

        /* -------- SMS ONLY FOR NEW -------- */
        if ($id == '') {
            $row = getRecord("SELECT Fname,Phone FROM tbl_users WHERE id='$VedId'");
            $smstxt = "Dear ".$row['Fname'].", We are pleased to inform you that the Bills has been formally submitted. Thank you. - Mahachai";
            $Phone = $row['Phone'];
            $dltentityid = "1501701120000037351";
            $dlttempid = "1707169838793992439";
            include '../../incsmsapi.php';
        }

        $conn->commit();
        echo 1;

    } catch (Exception $e) {

        $conn->rollback();
        error_log($e->getMessage());
        echo 0;
    }
}
?>
