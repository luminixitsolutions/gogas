<?php
require_once 'config.php';
session_start();

$ExpItemId = $_POST['ExpItemId'];

$uploadDir = "../uploads/employee_expenses/";
$pdfDir    = "../uploads/";

$data = [];

/* Upload Image */
function uploadFile($file, $dir) {
    if ($file['name'] == '') return '';
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $name = uniqid().".".$ext;
    move_uploaded_file($file['tmp_name'], $dir.$name);
    return $name;
}

/*if(!empty($_FILES['Photo']['name'])) {
    $data[] = "Photo='".uploadFile($_FILES['Photo'], $uploadDir)."'";
}*/

if(!empty($_FILES['Photo3']['name'])) {
    $data[] = "Photo3='".uploadFile($_FILES['Photo3'], $uploadDir)."'";
}

if (!empty($_POST['PdfLink'])) {
    $pdf = basename($_POST['PdfLink']);
    $data[] = "PdfLink='$pdf'";
}

if(count($data) > 0){
    $sql = "UPDATE tbl_expense_request_items 
            SET ".implode(",", $data)."
            WHERE id='$ExpItemId'";
    $conn->query($sql);
}

/* ALERT + REDIRECT */
echo "<script>
        alert('Expense details saved successfully!');
        window.location.href = '".$_SERVER['HTTP_REFERER']."';
      </script>";
exit;