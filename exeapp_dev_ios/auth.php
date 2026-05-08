<?php 
$user_id = $_SESSION['User']['id'];
$uid = $_REQUEST['user_id']; 
$lat = $_REQUEST['lat']; 
$long = $_REQUEST['lng']; 
if($_REQUEST['user_id'] == ''){
$sql11 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row = getRecord($sql11);
$_SESSION['User'] = $row;
}   
else{
$sql11 = "SELECT * FROM tbl_users WHERE id='$uid'";
$row = getRecord($sql11);
$_SESSION['User'] = $row;
}
$user_id = $_SESSION['User']['id'];
?>