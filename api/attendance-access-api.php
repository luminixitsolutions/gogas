<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

/* =======================
   Validate Input
======================= */
$user_id    = $_REQUEST['user_id'] ?? '';
$underFrId  = $_REQUEST['user_id'] ?? '';

if (empty($user_id)) {
    echo json_encode([
        "status"  => false,
        "message" => "User ID are required"
    ]);
    exit;
}

/* =======================
   Fetch User Permissions
======================= */
$sqlUser = "SELECT id, attedit, attdelete 
            FROM tbl_users 
            WHERE id = '$user_id' 
            LIMIT 1";

$user = getRecord($sqlUser);

if (!$user) {
    echo json_encode([
        "status"  => false,
        "message" => "User not found"
    ]);
    exit;
}

/* =======================
   Employee Count
======================= */
$sqlCount = "
    SELECT COUNT(*) AS total_employee
    FROM tbl_users
    WHERE Roll NOT IN (1,5,55,9,22,23,63,3)
      AND OtherEmp = 0
      AND Status = 1
      AND UnderFrId = '$underFrId'
";

$countRow = getRecord($sqlCount);

/* =======================
   Response
======================= */
$response = [
    "status"  => true,
    "message" => "Attendance permissions & employee count fetched successfully",
    "data"    => [
        "user_id"        => (int)$user['id'],
        "attedit"        => $user['attedit'] == 1,
        "attdelete"      => $user['attdelete'] == 1,
        "total_employee" => 50
        //"total_employee" => (int)$countRow['total_employee']
    ]
];

echo json_encode($response);
