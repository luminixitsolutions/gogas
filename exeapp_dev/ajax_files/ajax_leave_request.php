<?php
session_start();
include_once '../config.php';

if (!isset($_SESSION['User']['id'])) {
    echo "SESSION_EXPIRED";
    exit;
}

$user_id = $_SESSION['User']['id'];

/* =========================
   LEAVE FOR: self or selected employee under login
========================= */
$leave_user_id = isset($_POST['UserId']) ? (int)$_POST['UserId'] : $user_id;
$allow = ($leave_user_id == $user_id);
if (!$allow && $leave_user_id) {
    $c = getRecord("SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string($leave_user_id) . "' AND UnderUser='" . $conn->real_escape_string($user_id) . "' AND Status='1'");
    $allow = !empty($c);
}
if (!$allow || !$leave_user_id) {
    $leave_user_id = $user_id;
}

$row = null;
$res_row = @$conn->query("SELECT tu.Fname,tu2.EmailId AS ManagerEmailId,tu2.Fname AS ManagerName FROM tbl_users tu INNER JOIN tbl_users tu2 ON tu2.id=tu.UnderUser WHERE tu.id='" . $conn->real_escape_string($leave_user_id) . "'");
if ($res_row && $res_row->num_rows) $row = $res_row->fetch_assoc();
$employeeName = $row['Fname'] ?? '';
$ManagerEmailId = $row['ManagerEmailId'] ?? '';
$ManagerName = $row['ManagerName'] ?? '';

/* =========================
   USER MASTER DATA (login user for Lat/Long)
========================= */
$u = null;
$res_u = @$conn->query("SELECT Lattitude, Longitude FROM tbl_users WHERE id='" . $conn->real_escape_string($user_id) . "'");
if ($res_u && $res_u->num_rows) $u = $res_u->fetch_assoc();
$Latitude  = $u['Lattitude'] ?? '';
$Longitude = $u['Longitude'] ?? '';

if ($_POST['action'] == 'saveRequest') {

    /* =========================
       FORM INPUTS (SAFE)
    ========================= */
    $LeaveType = trim($_POST['LeaveType'] ?? '');
    $HalfType  = trim($_POST['HalfType'] ?? '');
    $FromDate  = trim($_POST['FromDate'] ?? '');
    $ToDate    = trim($_POST['ToDate'] ?? $FromDate);
    $Narration = addslashes(trim($_POST['Narration'] ?? ''));

    if ($LeaveType == '' || $FromDate == '') {
        echo "INVALID_INPUT";
        exit;
    }

    $CreatedDate = date('Y-m-d');
    $CreatedTime = date('H:i:s');

    /* =========================
       TIME & DAY LOGIC (DayType = Full/Half, LeaveType = CL/PL/MAT)
    ========================= */
    $DayType = trim($_POST['DayType'] ?? 'FULL');
    if ($DayType === 'HALF') {
        $TotDays = 0.5;
        $ToDate  = $FromDate;
        if ($HalfType === 'FIRST') {
            $FromTime = '10:00:00';
            $ToTime   = '14:30:00';
        } else {
            $FromTime = '14:30:00';
            $ToTime   = '19:00:00';
        }
    } else {
        $TotDays  = (float)($_POST['TotDays'] ?? 0);
        $FromTime = '10:00:00';
        $ToTime   = '19:00:00';
    }

    /* =========================
       DUPLICATE CHECK (for the employee the leave is for)
    ========================= */
    $lid = $conn->real_escape_string($leave_user_id);
    $chk = "
    SELECT id
    FROM tbl_leave_request
    WHERE UserId = '$lid'
    AND '$FromDate' BETWEEN FromDate AND ToDate
    AND ManagerStatus != 2
    AND HrStatus != 2
    AND (
        ManagerStatus IN (0,1)
        OR HrStatus IN (0,1)
    )
";

    $res_chk = @$conn->query($chk);
    if ($res_chk && $res_chk->num_rows > 0) {
        echo "ALREADY_APPLIED";
        exit;
    }

    /* =========================
       INSERT LEAVE REQUEST (include LeaveType, HalfType)
    ========================= */
    $TotDaysInt = (int) round((float)$TotDays);
    if ($TotDaysInt < 1) $TotDaysInt = 1;
    $ModifedBy = (int)$user_id;
    $ModifedDate = $CreatedDate;
    $Latitude = $conn->real_escape_string($Latitude);
    $Longitude = $conn->real_escape_string($Longitude);
    $Narration = $conn->real_escape_string($Narration);
    $LeaveTypeEsc = $conn->real_escape_string($LeaveType);
    $HalfTypeEsc = $conn->real_escape_string($HalfType);

    $sql = "
        INSERT INTO tbl_leave_request SET
        UserId='$lid',
        ReqDate='$CreatedDate',
        Narration='$Narration',
        Status=0,
        CreatedBy='$user_id',
        CreatedDate='$CreatedDate',
        ModifedBy='$ModifedBy',
        ModifedDate='$ModifedDate',
        MrgBy=0,
        ManagerStatus=0,
        HrBy=0,
        HrStatus=0,
        AttRoll=0,
        FromDate='$FromDate',
        FromTime='$FromTime',
        ToDate='$ToDate',
        ToTime='$ToTime',
        Latitude='$Latitude',
        Longitude='$Longitude',
        TotDays='$TotDaysInt',
        AvailLeave=0,
        LeaveType=" . ($LeaveTypeEsc !== '' ? "'$LeaveTypeEsc'" : "NULL") . ",
        HalfType=" . ($HalfTypeEsc !== '' ? "'$HalfTypeEsc'" : "NULL") . "
    ";

    $ok = @$conn->query($sql);
    if ($ok) {
        $leaveDays = $TotDays;
        $from = date("d M Y", strtotime($FromDate));
        $to   = date("d M Y", strtotime($ToDate));
        if (ob_get_level()) ob_end_clean();
        ob_start();
        @include 'inc-leave-mail.php';
        @include '../../mail/sendmail.php';
        ob_end_clean();
        echo "1";
        exit;
    }
    echo "DB_ERROR";
    exit;
}
?>
