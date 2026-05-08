<?php
session_start();
require_once '../config.php';
require_once '../auth.php';

header('Content-Type: application/json');

$login_id = isset($_SESSION['User']['id']) ? (int)$_SESSION['User']['id'] : 0;
if (!$login_id) {
    echo json_encode(['ok' => 0, 'error' => 'Not logged in']);
    exit;
}

$emp_id = isset($_POST['emp_id']) ? (int)$_POST['emp_id'] : 0;
if (!$emp_id) {
    echo json_encode(['ok' => 0, 'error' => 'Employee required']);
    exit;
}

// Allow only self or employees under logged-in user (UnderUser)
$chk = "SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string($emp_id) . "' AND Status='1' AND (id='" . $conn->real_escape_string($login_id) . "' OR UnderUser='" . $conn->real_escape_string($login_id) . "')";
$r = @$conn->query($chk);
if (!$r || $r->num_rows === 0) {
    echo json_encode(['ok' => 0, 'error' => 'You can apply leave only for yourself or employees under you']);
    exit;
}

$uid = $conn->real_escape_string($emp_id);
$currentYear = date('Y');

/* Safe fetch: avoid fatal if query fails (missing table etc) so we always return JSON */
function safeRecord($conn, $sql) {
    $res = @$conn->query($sql);
    if (!$res) return null;
    $row = $res->fetch_assoc();
    return $row ?: null;
}

/**
 * Leave balance per user: tbl_users2 has Cl (Casual) and El (Earned/Privilege) per UserId.
 * If user has no row in tbl_users2, entitlement is 0. Used days from tbl_leave_request are subtracted.
 */
function getAvailableLeaveAjax($conn, $UserId, $LeaveType) {
    $currentYear = date('Y');
    $uid = $conn->real_escape_string($UserId);

    /* Per-user entitlement from tbl_users2 (Cl, El); MySQL may return keys as lowercase */
    $ml = safeRecord($conn, "SELECT Cl, El FROM tbl_users2 WHERE UserId='$uid'");
    $monthlyCL = (float)($ml['Cl'] ?? $ml['cl'] ?? 0);
    $monthlyEL = (float)($ml['El'] ?? $ml['el'] ?? 0);

    /* CL = entitlement (Cl) − used CL days this year (ManagerStatus 1 or 3 = approved) */
    if ($LeaveType == 'CL') {
        $used = safeRecord($conn, "SELECT IFNULL(SUM(TotDays),0) AS used FROM tbl_leave_request WHERE UserId='$uid' AND LeaveType='CL' AND ManagerStatus IN (1,3) AND YEAR(FromDate)='$currentYear'");
        $usedVal = (float)($used['used'] ?? $used['Used'] ?? 0);
        return max(0, round($monthlyCL - $usedVal, 2));
    }

    /* PL/EL = entitlement (El) − used PL/EL days this year */
    if ($LeaveType == 'PL' || $LeaveType == 'EL') {
        $used = safeRecord($conn, "SELECT IFNULL(SUM(TotDays),0) AS used FROM tbl_leave_request WHERE UserId='$uid' AND LeaveType IN ('PL','EL') AND ManagerStatus IN (1,3) AND YEAR(FromDate)='$currentYear'");
        $usedVal = (float)($used['used'] ?? $used['Used'] ?? 0);
        return max(0, round($monthlyEL - $usedVal, 2));
    }

    if ($LeaveType == 'MAT') {
        $u = safeRecord($conn, "SELECT Gender FROM tbl_users WHERE id='$uid'");
        if (empty($u) || strtolower($u['Gender'] ?? $u['gender'] ?? '') != 'female') return 0;
        $lv = safeRecord($conn, "SELECT max_days FROM tbl_leave_values WHERE leave_code='MAT'");
        $maxDays = (float)($lv['max_days'] ?? $lv['max_days'] ?? 0);
        $used = safeRecord($conn, "SELECT IFNULL(SUM(TotDays),0) AS used FROM tbl_leave_request WHERE UserId='$uid' AND LeaveType='MAT' AND ManagerStatus IN (1,3)");
        $usedVal = (float)($used['used'] ?? $used['Used'] ?? 0);
        return max(0, $maxDays - $usedVal);
    }

    return 0;
}

try {
    $CL  = getAvailableLeaveAjax($conn, $emp_id, 'CL');
    $PL  = getAvailableLeaveAjax($conn, $emp_id, 'PL');
    $MAT = getAvailableLeaveAjax($conn, $emp_id, 'MAT');
    echo json_encode(['ok' => 1, 'CL' => $CL, 'PL' => $PL, 'MAT' => $MAT]);
} catch (Throwable $e) {
    echo json_encode(['ok' => 1, 'CL' => 0, 'PL' => 0, 'MAT' => 0]);
}
