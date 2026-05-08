<?php
header("Content-Type: application/json");
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");

// 🔹 You can later fetch these from database if needed
$app_enabled = true;        // true or false
$attendance_time = 20;      // in minutes

$response = [
    "status" => "success",
    "app_enabled" => $app_enabled,
    "attendance_time" => $attendance_time
];

echo json_encode($response, JSON_PRETTY_PRINT);
exit;
?>
