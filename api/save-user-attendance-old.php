<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

include_once 'config.php';

// --------------------
// Configuration for file uploads
// --------------------
$upload_dir = '../uploads/attendance/';
$max_file_size = 5 * 1024 * 1024; // 5MB
$allowed_types = ['image/jpeg', 'image/jpg', 'image/png', 'image/png'];

// Create upload directory if it doesn't exist
if (!file_exists($upload_dir)) {
    mkdir($upload_dir, 0755, true);
}

// --------------------
// Get Parameters
// --------------------
$EmpId   = $_REQUEST['empid'] ?? '';
$attDate = $_REQUEST['att_date'] ?? date('Y-m-d');
$attTime = $_REQUEST['att_time'] ?? date('H:i:s');
$lat     = $_REQUEST['lat'] ?? '';
$lng     = $_REQUEST['lng'] ?? '';
$address = $_REQUEST['address'] ?? '';
$attType = $_REQUEST['att_type'] ?? ''; // CHECK_IN, CHECK_OUT, BREAK_IN, BREAK_OUT, IN, OUT

// --------------------
// Validation
// --------------------
if ($EmpId == '' || $attDate == '' || $attTime == '') {
    echo json_encode([
        "status" => false,
        "saveStatus"=>0,
        "message" => "Required parameters missing"
    ]);
    exit;
}

// --------------------
// Handle Attendance Photo Upload (Optional)
// --------------------
$photo_path = '';
$photo_filename = '';

if (isset($_FILES['attendance_photo']) && $_FILES['attendance_photo']['error'] === UPLOAD_ERR_OK) {
    $attendance_photo = $_FILES['attendance_photo'];
    
    // Validate file type
    $file_type = $attendance_photo['type'];
    if (!in_array($file_type, $allowed_types)) {
        echo json_encode([
            "status" => false,
            "saveStatus"=>0,
            "message" => "Invalid file type. Only JPEG and PNG images are allowed."
        ]);
        exit;
    }
    
    // Validate file size
    if ($attendance_photo['size'] > $max_file_size) {
        echo json_encode([
            "status" => false,
            "saveStatus"=>0,
            "message" => "File size exceeds maximum limit of 5MB"
        ]);
        exit;
    }
    
    // Generate unique filename
    $file_extension = pathinfo($attendance_photo['name'], PATHINFO_EXTENSION);
    if (empty($file_extension)) {
        // If no extension, try to determine from MIME type
        if ($file_type == 'image/jpeg' || $file_type == 'image/jpg') {
            $file_extension = 'jpg';
        } elseif ($file_type == 'image/png') {
            $file_extension = 'png';
        } else {
            $file_extension = 'jpg'; // Default
        }
    }
    
    $photo_filename = 'attendance_' . $EmpId . '_' . time() . '_' . rand(1000, 9999) . '.' . $file_extension;
    $photo_path = $upload_dir . $photo_filename;
    
    // Move uploaded file
    if (!move_uploaded_file($attendance_photo['tmp_name'], $photo_path)) {
        echo json_encode([
            "status" => false,
            "saveStatus"=>0,
            "message" => "Failed to save attendance photo file"
        ]);
        exit;
    }
    
    // Store relative path for database (without ../)
    $photo_path = 'uploads/attendance/' . $photo_filename;
}

// --------------------
// Get UserId
// --------------------
$sql = "SELECT id FROM tbl_users WHERE CustomerId='$EmpId'";
$row = getRecord($sql);

/*if (!$row) {
   
    if (!empty($photo_filename) && file_exists($upload_dir . $photo_filename)) {
        unlink($upload_dir . $photo_filename);
    }
    
    echo json_encode([
        "status" => false,
        "saveStatus"=>0,
        "message" => "Invalid Employee"
    ]);
    exit;
}*/
if (!$row) {
    $UserId = 0;
}
else{
$UserId = $row['id'];
}
// --------------------
// Check Existing Attendance
// --------------------
$checkSql = "
    SELECT Type 
    FROM tbl_attendance 
    WHERE UserId='$UserId' 
    AND CreatedDate='$attDate'
";
$result = $conn->query($checkSql);

$hasType1 = false;
$hasType2 = false;

while ($r = $result->fetch_assoc()) {
    if ($r['Type'] == 1) $hasType1 = true;
    if ($r['Type'] == 2) $hasType2 = true;
}

// --------------------
// Decide Type Automatically (if not provided)
// --------------------
if (empty($attType)) {
    if (!$hasType1) {
        $Type = 1; // First punch (Check-in)
    } elseif ($hasType1 && !$hasType2) {
        $Type = 2; // Second punch (Check-out)
    } else {
        // Clean up uploaded file if attendance already completed
        if (!empty($photo_filename) && file_exists($upload_dir . $photo_filename)) {
            unlink($upload_dir . $photo_filename);
        }
        
        echo json_encode([
            "status" => false,
            "saveStatus"=>0,
            "message" => "Attendance already completed for today"
        ]);
        exit;
    }
} else {
    // Map attendance type from string to number
    $attTypeUpper = strtoupper($attType);
    if ($attTypeUpper == 'CHECK_IN' || $attTypeUpper == 'IN' || $attTypeUpper == 'BREAK_IN') {
        $Type = 1;
    } elseif ($attTypeUpper == 'CHECK_OUT' || $attTypeUpper == 'OUT' || $attTypeUpper == 'BREAK_OUT') {
        $Type = 2;
    } else {
        // Default to type 1 if unknown
        $Type = 1;
    }
}

// --------------------
// Insert Attendance
// --------------------
// Store the original attendance_type string (CHECK_IN, CHECK_OUT, BREAK_IN, BREAK_OUT)
$attendanceTypeValue = !empty($attType) ? mysqli_real_escape_string($conn, strtoupper($attType)) : ($Type == 1 ? 'CHECK_IN' : 'CHECK_OUT');

$sql = "
INSERT INTO tbl_attendance SET
    UserId='$UserId',
    CreatedDate='$attDate',
    CreatedTime='$attTime',
    Status=1,
    Latitude='$lat',
    Longitude='$lng',
    Address='$address',
    Latemark=0,
    HalfDay=0,
    Photo='" . mysqli_real_escape_string($conn, $photo_path) . "',
    Salary=0,
    Type='$Type',
    attendance_type='" . $attendanceTypeValue . "',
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
    att_regul=0
";

if ($conn->query($sql)) {
    echo json_encode([
        "status" => true,
        "message" => ($Type == 1 ? "Check-in successful" : "Check-out successful"),
        "saveStatus"=>1,
        "data" => [
            "UserId" => $UserId,
            "Date" => $attDate,
            "Time" => $attTime,
            "Type" => $Type,
            "attendance_type" => $attendanceTypeValue,
            "Latitude" => $lat,
            "Longitude" => $lng,
            "Photo" => $photo_path
        ]
    ]);
} else {
    // Clean up uploaded file if database insert fails
    if (!empty($photo_filename) && file_exists($upload_dir . $photo_filename)) {
        unlink($upload_dir . $photo_filename);
    }
    
    echo json_encode([
        "status" => false,
        "saveStatus"=>0,
        "message" => "Failed to save attendance",
        "error" => $conn->error
    ]);
}
?>
