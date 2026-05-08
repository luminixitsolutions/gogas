<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once 'config.php';

$upload_dir = '../uploads/attendance/';
$max_file_size = 5 * 1024 * 1024; // 5MB
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];

if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// --------------------
// Get Parameters
// --------------------
$EmpId   = $_REQUEST['empid'] ?? '';
$EmpName  = $_REQUEST['EmpName'] ?? '';
$PumpId  = $_REQUEST['PumpId'] ?? '';
$attDate = $_REQUEST['att_date'] ?? date('Y-m-d');
$attTime = $_REQUEST['att_time'] ?? date('H:i:s');
$lat     = $_REQUEST['lat'] ?? '';
$lng     = $_REQUEST['lng'] ?? '';
$address = $_REQUEST['address'] ?? '';
$attType = strtoupper($_REQUEST['att_type'] ?? '');

// --------------------
// Basic Validation
// --------------------
if ($EmpId == '' || $attDate == '' || $attTime == '') {
    echo json_encode(["status"=>false,"saveStatus"=>0,"message"=>"Required parameters missing"]);
    exit;
}

// --------------------
// PHOTO IS MANDATORY
// --------------------
if (!isset($_FILES['attendance_photo']) || $_FILES['attendance_photo']['error'] !== UPLOAD_ERR_OK) {
    echo json_encode(["status"=>false,"saveStatus"=>0,"message"=>"Attendance photo is required"]);
    exit;
}

$attendance_photo = $_FILES['attendance_photo'];
$file_type = $attendance_photo['type'];

if (!in_array($file_type, $allowed_types)) {
    echo json_encode(["status"=>false,"saveStatus"=>0,"message"=>"Only JPG and PNG images allowed"]);
    exit;
}

if ($attendance_photo['size'] > $max_file_size) {
    echo json_encode(["status"=>false,"saveStatus"=>0,"message"=>"Photo exceeds 5MB limit"]);
    exit;
}

$file_extension = pathinfo($attendance_photo['name'], PATHINFO_EXTENSION);
if (!$file_extension) $file_extension = ($file_type == 'image/png') ? 'png' : 'jpg';

$photo_filename = 'attendance_' . $EmpId . '_' . time() . '_' . rand(1000,9999) . '.' . $file_extension;
$photo_full_path = $upload_dir . $photo_filename;

if (!move_uploaded_file($attendance_photo['tmp_name'], $photo_full_path)) {
    echo json_encode(["status"=>false,"saveStatus"=>0,"message"=>"Failed to save photo"]);
    exit;
}

$photo_path_db = 'uploads/attendance/' . $photo_filename;

// --------------------
// Get UserId
// --------------------
$sql = "SELECT id FROM tbl_users WHERE CustomerId='$EmpId'";
$row = getRecord($sql);
$UserId = $row ? $row['id'] : 0;

// --------------------
// Map Attendance Type
// --------------------
if (in_array($attType, ['CHECK_OUT','OUT','BREAK_OUT'])) {
    $Type = 2;
    $attendanceTypeValue = $attType;
} else {
    $Type = 1;
    $attendanceTypeValue = $attType ?: 'CHECK_IN';
}

// --------------------
// PREVENT DUPLICATE ENTRY (within 60 sec)
// --------------------
$dupSql = "SELECT id FROM tbl_attendance 
           WHERE UserId='$UserId' 
           AND CreatedDate='$attDate'
           AND attendance_type='$attendanceTypeValue'
           AND ABS(TIMESTAMPDIFF(SECOND, CONCAT(CreatedDate,' ',CreatedTime), NOW())) < 60";

$dupRes = $conn->query($dupSql);
if ($dupRes && $dupRes->num_rows > 0) {
    unlink($photo_full_path);
    echo json_encode(["status"=>false,"saveStatus"=>0,"message"=>"Attendance already marked"]);
    exit;
}

// --------------------
// Insert Attendance
// --------------------
$sql = "INSERT INTO tbl_attendance SET
    UserId='$UserId',
    CreatedDate='$attDate',
    CreatedTime='$attTime',
    Status=1,
    Latitude='$lat',
    Longitude='$lng',
    Address='$address',
    Latemark=0,
    HalfDay=0,
    Photo='".mysqli_real_escape_string($conn,$photo_path_db)."',
    Salary=0,
    Type='$Type',
    attendance_type='$attendanceTypeValue',
    TempPrdId=0,
    AttRoll=0,
    ApproveStatus=0,
    ApproveBy=0,
    ApproveDate=NULL,
    ApproveTime=NULL,
    ApproveLine=NULL,
    EndEveDateTime=NULL,
    HandoverAmt='0',
    HandoverUserId=0,
    MultAtt=0,
    ModifiedBy=0,
    comment=NULL,
    CreatedBy='$UserId',
    CreatedOn=NOW(),
    EmpId='$EmpId',EmpName='$EmpName',PumpId='$PumpId',
    att_regul=0";

if ($conn->query($sql)) {
    echo json_encode([
        "status"=>true,
        "saveStatus"=>1,
        "message"=>($Type==1?"Check-in successful":"Check-out successful"),
        "data"=>[
            "UserId"=>$UserId,
            "Date"=>$attDate,
            "Time"=>$attTime,
            "Type"=>$Type,
            "attendance_type"=>$attendanceTypeValue,
            "Latitude"=>$lat,
            "Longitude"=>$lng,
            "Photo"=>$photo_path_db
        ]
    ]);
} else {
    unlink($photo_full_path);
    echo json_encode(["status"=>false,"saveStatus"=>0,"message"=>"Failed to save attendance","error"=>$conn->error]);
}
?>
