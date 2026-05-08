<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

/* =======================
   Validate Input
======================= */
$user_id      = $_REQUEST['user_id'] ?? '';
$old_password = $_REQUEST['old_password'] ?? '';
$new_password = $_REQUEST['new_password'] ?? '';

if (empty($user_id) || empty($old_password) || empty($new_password)) {
    echo json_encode([
        "status"  => false,
        "message" => "User ID, Old Password and New Password are required"
    ]);
    exit;
}

/* =======================
   Sanitize
======================= */
$user_id      = intval($user_id);
$old_password = mysqli_real_escape_string($conn, $old_password);
$new_password = mysqli_real_escape_string($conn, $new_password);

/* =======================
   Check Old Password
======================= */
$checkSql = "SELECT Password FROM tbl_users WHERE id = '$user_id' LIMIT 1";
$checkRes = $conn->query($checkSql);

if ($checkRes && $checkRes->num_rows > 0) {
    $row = $checkRes->fetch_assoc();
    $db_password = $row['Password'];

    // Match old password
    if ($old_password !== $db_password) {
        echo json_encode([
            "status"  => false,
            "message" => "Old password is incorrect"
        ]);
        exit;
    }

    /* =======================
       Update New Password
    ======================= */
    $updateSql = "UPDATE tbl_users SET Password = '$new_password' WHERE id = '$user_id'";
    $updateRes = $conn->query($updateSql);

    if ($updateRes) {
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

} else {
    echo json_encode([
        "status"  => false,
        "message" => "User not found"
    ]);
}
?>
