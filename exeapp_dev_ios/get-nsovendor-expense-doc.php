<?php
include_once 'config.php';

$id = $_POST['id'];

$row = getRecord("SELECT Photo, Photo2 FROM tbl_nso_vendor_expenses WHERE id='$id'");

echo json_encode([
    'Photo'  => $row['Photo'] ?? '',
    'Photo2'=> $row['Photo2'] ?? ''
]);
