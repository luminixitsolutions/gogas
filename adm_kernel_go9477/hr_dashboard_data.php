<?php
include_once 'config.php';
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json; charset=utf-8');

/* ---------------------------
   DATE & FILTER SETUP
--------------------------- */
$today      = date('Y-m-d');
$monthStart = date('Y-m-01');
$monthEnd   = date('Y-m-t');
$yearStart  = date('Y-01-01');
$yearEnd    = date('Y-12-31');

$dateFilter     = "AND u.CreatedDate='$today'";
$userDateFilter = "";
$extraFilter    = "WHERE u.Roll NOT IN(1,5,55,9,22,23,63,3) AND u.Status=1";

/* ---------------------------
   INPUT PARAMETERS
--------------------------- */
$reportType = $_POST['calendar']  ?? 'today';
$fromDate   = $_POST['FromDate']  ?? '';
$toDate     = $_POST['ToDate']    ?? '';
$zoneId     = $_POST['ZoneId']    ?? 'all';
$subZoneId  = $_POST['SubZoneId'] ?? 'all';
$frId       = $_POST['FrId']      ?? 'all';

/* ---------------------------
   DATE FILTERS LOGIC
--------------------------- */
if ($reportType == 'yesterday') {
    $yesterday = date('Y-m-d', strtotime("-1 day"));
    $dateFilter     = "AND u.CreatedDate='$yesterday'";
    $userDateFilter = "AND u.JoinDate='$yesterday'";
} elseif ($reportType == 'week') {
    $weekStart      = date('Y-m-d', strtotime('monday this week'));
    $dateFilter     = "AND u.CreatedDate BETWEEN '$weekStart' AND '$today'";
    $userDateFilter = "AND u.JoinDate BETWEEN '$weekStart' AND '$today'";
} elseif ($reportType == 'month') {
    $dateFilter     = "AND u.CreatedDate BETWEEN '$monthStart' AND '$monthEnd'";
    $userDateFilter = "AND u.JoinDate BETWEEN '$monthStart' AND '$today'";
} elseif ($reportType == 'custom' && !empty($fromDate) && !empty($toDate)) {
    $dateFilter     = "AND u.CreatedDate BETWEEN '$fromDate' AND '$toDate'";
    $userDateFilter = "AND u.JoinDate BETWEEN '$fromDate' AND '$toDate'";
} else {
    $dateFilter     = "AND u.CreatedDate='$today'";
    $userDateFilter = "AND u.JoinDate='$today'";
}

/* ---------------------------
   ZONE / SUBZONE FILTERS
--------------------------- */
if ($zoneId != "all") {
    $extraFilter .= " AND u.ZoneId='$zoneId'";
}
if ($subZoneId != "all") {
    $extraFilter .= " AND u.SubZoneId='$subZoneId'";
}
if ($frId != "all") {
    $extraFilter .= " AND u.UnderFrId='$frId'";
}

/* ---------------------------
   HELPER FUNCTIONS
--------------------------- */
function getValue($sql) {
    global $conn;
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        return floatval(array_values($row)[0]);
    }
    return 0;
}

function getRecord($sql) {
    global $conn;
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) return $res->fetch_assoc();
    return [];
}

/* ---------------------------
   HR METRICS
--------------------------- */

// Total Employees
$totalEmp = getValue("SELECT COUNT(*) FROM tbl_users u $extraFilter");

// New Hires
$newHires = getValue("SELECT COUNT(*) FROM tbl_users u $extraFilter $userDateFilter");

// Resignations
$resToday = getValue("SELECT COUNT(*) FROM tbl_users u $extraFilter AND u.ResignDate='$today'");
$resMonth = getValue("SELECT COUNT(*) FROM tbl_users u $extraFilter AND u.ResignDate BETWEEN '$monthStart' AND '$today'");
$resYear  = getValue("SELECT COUNT(*) FROM tbl_users u $extraFilter AND u.ResignDate BETWEEN '$yearStart' AND '$yearEnd'");

// Attrition %
$attritionPercent = ($totalEmp > 0) ? round(($resMonth / $totalEmp) * 100, 2) : 0;

// Salary Stats
$salaryStats = getRecord("SELECT 
    MIN(MonthlySalary) AS min_sal, 
    MAX(MonthlySalary) AS max_sal, 
    ROUND(AVG(MonthlySalary),0) AS avg_sal 
    FROM tbl_users u $extraFilter
");

// Category Wise Staff
$catWiseStaff = getValue("SELECT COUNT(*) FROM tbl_users u $extraFilter");

// PF & ESI Coverage
$pfPercent = getValue("SELECT ROUND((COUNT(*)/(SELECT COUNT(*) FROM tbl_users WHERE Status=1))*100,2)
                       FROM tbl_users WHERE UanNo!=''");
$esiPercent = getValue("SELECT ROUND((COUNT(*)/(SELECT COUNT(*) FROM tbl_users WHERE Status=1))*100,2)
                        FROM tbl_users WHERE EsicNo!=''");

// Documentation
$dataPending   = getValue("SELECT COUNT(*) FROM tbl_users WHERE KycStatus=0");
$documentation = getValue("SELECT COUNT(*) FROM tbl_users WHERE KycStatus=1");

// Experience
$exp = getRecord("SELECT 
    SUM(CASE WHEN TIMESTAMPDIFF(MONTH,JoinDate,CURDATE())<6 THEN 1 ELSE 0 END) AS Below6,
    SUM(CASE WHEN TIMESTAMPDIFF(MONTH,JoinDate,CURDATE()) BETWEEN 6 AND 12 THEN 1 ELSE 0 END) AS SixToOneYear,
    SUM(CASE WHEN TIMESTAMPDIFF(MONTH,JoinDate,CURDATE())>12 THEN 1 ELSE 0 END) AS Above1Year
    FROM tbl_users u $extraFilter
");

// Attrition Trend (Last 6 Months)
$attritionTrend = [];
$res = $conn->query("
    SELECT DATE_FORMAT(ResignDate,'%b') AS month, COUNT(*) AS c
    FROM tbl_users u $extraFilter 
    AND ResignDate BETWEEN DATE_SUB(CURDATE(), INTERVAL 6 MONTH) AND CURDATE()
    GROUP BY MONTH(ResignDate)
");
while ($row = $res->fetch_assoc()) $attritionTrend[] = $row;

// Salary Distribution (By Designation)
$salaryDist = [];
$res = $conn->query("
    SELECT COALESCE(Designation,'Other') AS dept, ROUND(AVG(MonthlySalary)/1000,0) AS salary_k
    FROM tbl_users u $extraFilter GROUP BY Designation
");
while ($row = $res->fetch_assoc()) $salaryDist[] = $row;

// Static training data (you can later fetch from tbl_training)
$training = [
    ['name' => 'Employee Induction', 'value' => 92],
    ['name' => 'Food Safety Training', 'value' => 78],
    ['name' => 'Customer Service', 'value' => 65],
    ['name' => 'IT Training', 'value' => 55],
    ['name' => 'Finance Training', 'value' => 60],
];

// Pending Approvals (replace with actual table counts when available)
$approvals = [
    'attendance'  => 4,
    'leave'       => 7,
    'advance'     => 3,
    'resignation' => 2
];

/* ---------------------------
   JSON OUTPUT
--------------------------- */
echo json_encode([
    'summary' => [
        'totalEmployees'    => $totalEmp,
        'newHires'          => $newHires,
        'resignationsToday' => $resToday,
        'resignationsMonth' => $resMonth,
        'attritionPercent'  => $attritionPercent,
        'salaryRange'       => "₹" . number_format($salaryStats['min_sal']) . " - ₹" . number_format($salaryStats['max_sal']),
        'avgSalary'         => "₹" . number_format($salaryStats['avg_sal']),
        'categoryWiseStaff' => $catWiseStaff,
        'pfPercent'         => $pfPercent,
        'esiPercent'        => $esiPercent,
        'dataPending'       => $dataPending,
        'documentation'     => $documentation
    ],
    'experience'         => $exp,
    'attritionTrend'     => $attritionTrend,
    'salaryDistribution' => $salaryDist,
    'training'           => $training,
    'approvals'          => $approvals
], JSON_PRETTY_PRINT);

?>
