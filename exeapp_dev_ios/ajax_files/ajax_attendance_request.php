<?php  
session_start();
include_once '../config.php';
$user_id = $_SESSION['User']['id'];
$sql110 = "SELECT Roll,Lattitude,Longitude FROM tbl_users WHERE id='" . $conn->real_escape_string($user_id) . "'";
$row110 = getRecord($sql110);
$Roll = $row110['Roll'] ?? '';
$Latitude = $row110['Lattitude'] ?? '';
$Longitude = $row110['Longitude'] ?? '';

if($_POST['action'] == 'saveRequest'){
$AttRoll = addslashes(trim($_POST["AttRoll"]));
$FromDate = addslashes(trim($_POST["FromDate"]));
$FromTime = addslashes(trim($_POST["FromTime"]));
$ToDate = addslashes(trim($_POST["ToDate"]));
$ToTime = addslashes(trim($_POST["ToTime"]));
$Narration = addslashes(trim($_POST["Comment"]));
$CreatedDate = date('Y-m-d');
$CreatedTime = date('h:i a');

// Request is for this employee (self or under current user)
$posted_uid = isset($_POST['UserId']) ? (int)$_POST['UserId'] : 0;
$request_user_id = $user_id;
if ($posted_uid > 0) {
    $allow = ($posted_uid == $user_id);
    if (!$allow) {
        $chk = getRecord("SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string($posted_uid) . "' AND (id='" . $conn->real_escape_string($user_id) . "' OR UnderFrId='" . $conn->real_escape_string($user_id) . "') AND Status='1'");
        if (!empty($chk['id'])) $request_user_id = $posted_uid;
    } else {
        $request_user_id = $posted_uid;
    }
}
$req_uid_esc = $conn->real_escape_string($request_user_id);
$FromDate_esc = $conn->real_escape_string($FromDate);

// Check if request user has week-off punch record for the requested date
$weekoff_check_sql = "SELECT id FROM tbl_week_off_punch WHERE user_id = '$req_uid_esc' AND punch_date = '$FromDate_esc' AND status = 'active'";
$weekoff_result = $conn->query($weekoff_check_sql);

if($weekoff_result && $weekoff_result->num_rows > 0){
    echo 2; // Week-off punch found, cannot add attendance request
    exit;
}

$sql = "SELECT COUNT(*) as total 
    FROM tbl_attendance_request 
    WHERE UserId = '$req_uid_esc'
    AND MONTH(FromDate) = MONTH('$FromDate_esc')
    AND YEAR(FromDate) = YEAR('$FromDate_esc')";
$row = getRow($sql);
$rncnt = isset($row['total']) ? (int)$row['total'] : 0;

if ($rncnt >= 5) {
    echo 0; // Monthly limit exceeded
    exit;
}

$NoticePeriod = ''; // optional; set if your table has this column
$qx = "INSERT INTO tbl_attendance_request SET Latitude='" . $conn->real_escape_string($Latitude) . "',Longitude='" . $conn->real_escape_string($Longitude) . "',AttRoll='$AttRoll',FromDate='$FromDate_esc',FromTime='" . $conn->real_escape_string($FromTime) . "',ToDate='" . $conn->real_escape_string($ToDate) . "',ToTime='" . $conn->real_escape_string($ToTime) . "',UserId='$req_uid_esc',Status='0',Narration='" . $conn->real_escape_string($Narration) . "',ReqDate='" . $conn->real_escape_string($CreatedDate) . "',NoticePeriod='" . $conn->real_escape_string($NoticePeriod) . "',CreatedDate='" . $conn->real_escape_string($CreatedDate) . "',CreatedBy='" . $conn->real_escape_string($user_id) . "'";
$conn->query($qx); 
echo 1; // Success
exit;
}
?>