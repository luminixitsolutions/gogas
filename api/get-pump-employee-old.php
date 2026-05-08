<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST");
header("Access-Control-Allow-Headers: Content-Type");
header("Content-Type: application/json; charset=UTF-8");

include_once 'config.php';

/* =======================
   Validate Input
======================= */
$user_id = $_REQUEST['user_id'] ?? '';

if (empty($user_id)) {
    echo json_encode([
        "status"  => false,
        "message" => "User ID is required"
    ]);
    exit;
}

/* =======================
   Fetch Employee List
======================= */
$sql = "
SELECT 
    id,
    ShopName AS Fname,
    PumpId,UnderFrId AS PumpUnqId,
    CustomerId AS EmpId,Status
FROM tbl_users
WHERE Roll NOT IN (1,5,55,9,22,23,63,3)
  AND OtherEmp = 0
  AND Status = 1
  AND UnderFrId = '".intval($user_id)."'
ORDER BY Fname ASC
";

$employees = getList($sql);

/* =======================
   Response
======================= */
if (!empty($employees)) {
    echo json_encode([
        "status"    => true,
        "message"   => "Employee list fetched successfully",
        "count"     => count($employees),
        "employees" => $employees
    ]);
} else {
    echo json_encode([
        "status"    => false,
        "message"   => "No employees found",
        "count"     => 0,
        "employees" => []
    ]);
}
?>