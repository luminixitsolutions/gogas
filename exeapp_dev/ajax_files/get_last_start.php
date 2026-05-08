<?php
include '../config.php';

$userid = $_POST['userid'];

$sql = "SELECT CreatedDate,CreatedTime 
        FROM tbl_attendance 
        WHERE UserId='$userid' AND Type=1
        ORDER BY id DESC LIMIT 1";

$row = getRecord($sql);

if($row){
    echo json_encode([
        "found"=>1,
        "date"=>$row['CreatedDate'],
        "time"=>$row['CreatedTime']
    ]);
} else {
    echo json_encode(["found"=>0]);
}
?>
