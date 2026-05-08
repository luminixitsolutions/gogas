<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

/* ==========================
   Response Function
========================== */
function sendResponse($status, $message, $dataKey = null, $data = [])
{
    $response = [
        "status"  => $status,
        "message" => $message,
        "count"   => is_array($data) ? count($data) : 0
    ];

    if ($dataKey !== null && is_array($data)) {
        $response[$dataKey] = $data;
    }

    echo json_encode($response);
    exit;
}

/* ==========================
   Validate Request Method
========================== */
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendResponse(false, "Invalid request method");
}

/* ==========================
   Validate Input
========================== */
$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;

if ($user_id <= 0) {
    sendResponse(false, "Valid User ID is required");
}

/* ==========================
   Get Logged-in User Info
========================== */
$userSql = "
SELECT Roll, id
FROM tbl_users
WHERE id = $user_id
LIMIT 1
";

$user = getRecord($userSql);

if (empty($user)) {
    sendResponse(false, "User not found");
}

$Roll = $user['Roll'];

/* ==========================
   Employee Query
========================== */
if ($Roll == 161) {

    $empSql = "
    SELECT 
        id,
        ShopName AS Fname,
        PumpId,
        UnderFrId AS PumpUnqId,
        CustomerId AS EmpId,
        Status
    FROM tbl_users
    WHERE Roll = 161
      AND OtherEmp = 0
      AND Status = 1
      AND id = $user_id
    ORDER BY Fname ASC
    LIMIT 1
    ";

} else {

    $empSql = "
    SELECT 
        id,
        ShopName AS Fname,
        PumpId,
        UnderFrId AS PumpUnqId,
        CustomerId AS EmpId,
        Status
    FROM tbl_users
    WHERE Roll NOT IN (1,5,55,9,22,23,63,3,161)
      AND OtherEmp = 0
      AND Status = 1
      AND UnderFrId = $user_id
    ORDER BY Fname ASC
    ";
}

$employees = getList($empSql);

/* ==========================
   Final Response
========================== */
if (!empty($employees)) {
    sendResponse(true, "Employee list fetched successfully", "employees", $employees);
} else {
    sendResponse(false, "No employees found", "employees", []);
}
?>