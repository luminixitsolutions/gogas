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

// List employees: self + those under logged-in user (for dropdown)
if (isset($_POST['action']) && $_POST['action'] === 'list_employees') {
    $q = "SELECT id, Fname, Lname, Phone, CustomerId FROM tbl_users 
          WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) 
          AND (id='" . $conn->real_escape_string($login_id) . "' OR UnderUser='" . $conn->real_escape_string($login_id) . "') 
          ORDER BY Fname, Lname";
    $res = $conn->query($q);
    $list = [];
    if ($res) {
        while ($rw = $res->fetch_assoc()) {
            $list[] = ['id' => $rw['id'], 'name' => trim($rw['Fname'] . ' ' . ($rw['Lname'] ?? '')), 'phone' => $rw['Phone'], 'CustomerId' => $rw['CustomerId'] ?? ''];
        }
    }
    echo json_encode(['ok' => 1, 'employees' => $list]);
    exit;
}

$emp_id = isset($_POST['emp_id']) ? (int)$_POST['emp_id'] : 0;
if (!$emp_id) {
    echo json_encode(['ok' => 0, 'error' => 'Employee required']);
    exit;
}

// Allow only self or employees under logged-in user (UnderFrId = login_id)
$chk = "SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string($emp_id) . "' AND Status='1' AND (id='" . $conn->real_escape_string($login_id) . "' OR UnderFrId='" . $conn->real_escape_string($login_id) . "')";
$r = $conn->query($chk);
if (!$r || $r->num_rows === 0) {
    echo json_encode(['ok' => 0, 'error' => 'You can raise advance only for yourself or employees under you']);
    exit;
}

$month = date('m');
$year = date('Y');
$totdays = cal_days_in_month(CAL_GREGORIAN, (int)$month, (int)$year);

$sql2 = "SELECT tu.SalaryType,tu.PerDaySalary,tu.MonthlySalary,tu.CustomerId,tu.AccountNo,tu.IfscCode,tub.ShopName 
         FROM tbl_users tu 
         LEFT JOIN tbl_users_bill tub ON tu.UnderFrId=tub.id 
         WHERE tu.id='" . $conn->real_escape_string($emp_id) . "'";
$row2 = getRecord($sql2);
if (!$row2) {
    echo json_encode(['ok' => 0, 'error' => 'Employee not found']);
    exit;
}

$SalaryType = $row2['SalaryType'];
$monthlySalaryCol = (float)($row2['MonthlySalary'] ?? 0);
$perDayStored = (float)($row2['PerDaySalary'] ?? 0);
if ((string)$SalaryType === '1' || $SalaryType === 1) {
    $PerDaySalary = $perDayStored;
} else {
    $monthTotal = $monthlySalaryCol > 0 ? $monthlySalaryCol : $perDayStored;
    $PerDaySalary = $totdays > 0 ? ($monthTotal / $totdays) : 0;
}

$StartDate = date('Y-m') . '-01';
$EndDate = date('Y-m-d');
$start_date = strtotime($StartDate);
$end_date = strtotime($EndDate);
$interval = (int)(($end_date - $start_date) / 60 / 60 / 24);

$sql = "SELECT COUNT(*) AS c FROM tbl_attendance WHERE UserId='" . $conn->real_escape_string($emp_id) . "' AND Type=2 AND MONTH(CreatedDate) = MONTH(CURRENT_DATE()) AND YEAR(CreatedDate) = YEAR(CURRENT_DATE())";
$res = $conn->query($sql);
$presentday = $res ? (int)$res->fetch_assoc()['c'] : 0;
$absentday = $interval - $presentday;
$totalsalary = $PerDaySalary * $presentday;
$advancesalary = $totalsalary * (40 / 100);

echo json_encode([
    'ok' => 1,
    'CustomerId' => $row2['CustomerId'] ?? '',
    'ShopName' => $row2['ShopName'] ?? '',
    'AccountNo' => $row2['AccountNo'] ?? '',
    'IfscCode' => $row2['IfscCode'] ?? '',
    'TotalDays' => $interval,
    'PresentDay' => $presentday,
    'AbsentDay' => $absentday,
    'TotalSalary' => round($totalsalary),
    'AdvanceSalary' => round($advancesalary)
]);
