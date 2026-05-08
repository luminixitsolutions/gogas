<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

/* =======================
   Validate Input
======================= */
$user_id  = $_REQUEST['user_id'] ?? '';
$password = $_REQUEST['password'] ?? '';

if (empty($user_id) || empty($password)) {
    echo json_encode([
        "status"  => false,
        "message" => "User ID and Password are required"
    ]);
    exit;
}

/* =======================
   Sanitize
======================= */
$user_id  = intval($user_id);
$password = mysqli_real_escape_string($conn, $password); // prevent SQL injection

/* =======================
   Update Password
======================= */
$sql = "UPDATE tbl_users SET Password = '$password' WHERE id = '$user_id'";

$result = $conn->query($sql); // your existing function for update

/* =======================
   Response
======================= */
if ($result) {
    echo json_encode([
        "status"  => true,
        "message" => "Password updated successfully"
    ]);
} else {
    echo json_encode([
        "status"  => false,
        "message" => "Failed to update password"
    ]);
}
?>
