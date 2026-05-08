<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");
include_once 'config.php';

$user_id    = $_REQUEST['user_id'] ?? '';

if (empty($user_id)) {
    echo json_encode([
        "status"  => false,
        "message" => "User ID are required"
    ]);
    exit;
}


$sqlUser = "SELECT Notifications 
            FROM tbl_pump_notifications 
            WHERE FrId = '$user_id' 
            LIMIT 1";

$user = getRecord($sqlUser);

if (!$user) {
    echo json_encode([
        "status"  => false,
        "message" => "Record not found"
    ]);
    exit;
}

$response = [
    "status"  => true,
    "message" => "Notification fetched successfully",
    "data"    => [
        "Notification"        => $user['Notifications']
    ]
];

echo json_encode($response);