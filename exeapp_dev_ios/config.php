<?php
error_reporting(0);
$servername = "localhost";
$username = "kwickbill_gogas";
$password = "lR6PmS5pIL57FcXv";
$dbname = "kwickbill_gogas";

/// Create connection
$conn = mysqli_connect($servername, $username, $password, $dbname);
if($conn->connect_error) {
    die("connection failed : " . $conn->connect_error);
} else {
     //echo "Successfully Connected";
}
$Proj_Title = "Maha Chai";
$SiteUrl = "https://kwickfoods.in/exeapp_dev";
$Uploadurl = "https://kwickfoods.in";
date_default_timezone_set("Asia/Kolkata");

function getList($sql){
  global $conn;
    $row3 = array();
    $res2 = $conn->query($sql);
    if (!$res2) {
        return $row3;
    }
    while ($row2 = $res2->fetch_assoc()) {
        $row3[] = $row2;
    }
    return $row3;
}

function getRecord($sql){
  global $conn;
    $res2 = $conn->query($sql);
    if (!$res2) {
        return null;
    }
    $row2 = $res2->fetch_assoc();
    return $row2;
}

function getRow($sql){
  global $conn;
    $res2 = $conn->query($sql);
    if (!$res2) {
        return 0;
    }
    $row2 = mysqli_num_rows($res2);
    return $row2;
}
?>