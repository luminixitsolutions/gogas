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

$sql = "UPDATE tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId = tu.id SET ta.PumpId = tu.UnderFrId";
$conn->query($sql);
/**
 * Compress image to max target_bytes (default 10 KB). Always saves as JPEG.
 * Resizes and lowers quality until file size is under target.
 * @param string $file_path Full path to the image file
 * @param int $target_bytes Max file size in bytes (default 10 * 1024 = 10 KB)
 * @return string|false New filename (e.g. .jpg) on success, false on failure
 */
function compress_attendance_image($file_path, $target_bytes = 10240) {
    if (!file_exists($file_path)) return false;
    $info = @getimagesize($file_path);
    if ($info === false) return false;
    $mime = $info['mime'];
    $w = $info[0];
    $h = $info[1];
    if ($w < 1 || $h < 1) return false;

    if ($mime === 'image/jpeg' || $mime === 'image/jpg') {
        $img = @imagecreatefromjpeg($file_path);
    } elseif ($mime === 'image/png') {
        $img = @imagecreatefrompng($file_path);
    } else {
        return false;
    }
    if (!$img) return false;

    $dir = dirname($file_path);
    $base = pathinfo($file_path, PATHINFO_FILENAME);
    $out_path = $dir . '/' . $base . '.jpg';

    $max_sides = [320, 280, 240, 200];
    $qualities = [40, 35, 30, 25];

    foreach ($max_sides as $max_dim) {
        $ow = $w;
        $oh = $h;
        $max_side = max($ow, $oh);
        if ($max_side > $max_dim) {
            $scale = $max_dim / $max_side;
            $nw = (int) round($ow * $scale);
            $nh = (int) round($oh * $scale);
            $resized = imagecreatetruecolor($nw, $nh);
            if (!$resized) continue;
            imagecopyresampled($resized, $img, 0, 0, 0, 0, $nw, $nh, $ow, $oh);
            imagedestroy($img);
            $img = $resized;
            $w = $nw;
            $h = $nh;
        }

        foreach ($qualities as $q) {
            if (!imagejpeg($img, $out_path, $q)) continue;
            if (filesize($out_path) <= $target_bytes) {
                imagedestroy($img);
                if ($out_path !== $file_path && file_exists($file_path)) {
                    unlink($file_path);
                }
                return $base . '.jpg';
            }
        }
    }

    imagedestroy($img);
    if (file_exists($out_path)) {
        if ($out_path !== $file_path && file_exists($file_path)) unlink($file_path);
        return $base . '.jpg';
    }
    return false;
}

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
$user_id = $_REQUEST['user_id'] ?? '';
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
    $physical_path = $upload_dir . $photo_filename;
    
    // Move uploaded file
    if (!move_uploaded_file($attendance_photo['tmp_name'], $physical_path)) {
        echo json_encode([
            "status" => false,
            "saveStatus"=>0,
            "message" => "Failed to save attendance photo file"
        ]);
        exit;
    }
    
    // Compress image to max 10 KB (resize + low JPEG quality)
    if (function_exists('imagecreatefromjpeg')) {
        $new_filename = compress_attendance_image($physical_path, 10 * 1024);
        if ($new_filename !== false) {
            $photo_filename = $new_filename;
        }
    }
    
    // Store relative path for database (without ../)
    $photo_path = 'uploads/attendance/' . $photo_filename;
}

// --------------------
// Get UserId
// --------------------
$sql = "SELECT id,UnderFrId FROM tbl_users WHERE CustomerId='$EmpId'";
$row = getRecord($sql);

if (!$row) {
    // Clean up uploaded file if user not found
    if (!empty($photo_filename) && file_exists($upload_dir . $photo_filename)) {
        unlink($upload_dir . $photo_filename);
    }
    
    echo json_encode([
        "status" => false,
        "saveStatus"=>0,
        "message" => "Invalid Employee"
    ]);
    exit;
}

$UserId = $row['id'];
$UnderFrId = $row['UnderFrId'];
$sql = "UPDATE tbl_attendance SET PumpId='$UnderFrId' WHERE UserId='$UserId'";
$conn->query($sql);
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
// Allow multiple entries - no restrictions
// --------------------
if (empty($attType)) {
    // If no type specified, default to CHECK_IN (allows multiple check-ins)
    $Type = 1; // Default to Check-in
} else {
    // Map attendance type from string to number
    // Allow multiple entries of any type - no restrictions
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

// Photo must not be empty
if (empty($photo_path)) {
    echo json_encode([
        "status" => false,
        "saveStatus" => 0,
        "message" => "Attendance photo is required"
    ]);
    exit;
}

$sql = "
INSERT INTO tbl_attendance SET
    UserId='$UserId',PumpId='$user_id',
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
    $sql = "UPDATE tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId = tu.id SET ta.PumpId = tu.UnderFrId";
$conn->query($sql);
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
