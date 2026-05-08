<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>HR Dashboard</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    :root{
      --kb-primary:#0F5A4A;
      --kb-accent:#e1a04a;
    }

    body { background:#f7f9fc; font-family:'Inter',sans-serif; }

    .card {
      border:0;
      border-radius:1rem;
      box-shadow:0 6px 16px rgba(0,0,0,0.08);
    }

    .section-header {
      background:linear-gradient(135deg,#0F5A4A,#0F5A4A);
      color:#fff;
      padding:.7rem 1rem;
      border-radius:.8rem .8rem 0 0;
      font-weight:600;
      display:flex;
      align-items:center;
      gap:.5rem;
      font-size:1rem;
    }

    .list-group-item{
      border:0;
      padding:.6rem .5rem;
      display:flex;
      justify-content:space-between;
      align-items:center;
      font-size:.95rem;
    }

    .list-group-item:hover{
      background:rgba(15,90,74,0.07);
      border-radius:6px;
    }

    .count-badge{
      font-weight:700;
      color:#0F5A4A;
    }

    .chart-card{ padding:20px; }

    hr{ margin:.3rem 0; opacity:.3; }

    nav{ border-radius:.7rem; }

    .brand-gradient{
      background:linear-gradient(135deg,#0F5A4A,#0F5A4A);
      color:#fff;
    }

    .bg-primary,
    .btn-primary,
    .progress-bar{
      background-color:#0F5A4A !important;
      border-color:#0F5A4A !important;
    }

    .text-primary{ color:#0F5A4A !important; }

    .text-warning{ color:#e1a04a !important; }

    .btn-outline-primary{
      border-color:#0F5A4A !important;
      color:#0F5A4A !important;
    }

    .btn-outline-primary:hover{
      background:#0F5A4A !important;
      color:#fff !important;
    }
  </style>
</head>
<body>
<div class="container my-4">

<?php 
$today = date('Y-m-d');
$monthStart = date('Y-m-01');
$monthEnd = date('Y-m-t');

function getValue($sql) {
    global $conn;
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        return floatval(array_values($row)[0]);
    }
    return 0;
}

// ---------- Unified Invoice Table Helper ----------
function unifiedInvoiceSQL($select, $where = '') {
    return "
        (
            SELECT $select FROM tbl_customer_invoice_2025 ci WHERE 1 $where
        )
        UNION ALL
        (
            SELECT $select FROM tbl_customer_invoice ci WHERE 1 $where
        )
    ";
}

/** ----------- Default Filters (Today) ----------- */
$dateFilter     = " AND a.CreatedDate='$today' "; // Attendance default
$userDateFilter = " AND u.JoinDate='$today' ";   // Hires default
$userresignFilter = " AND u.ResignDate='$today'";
$extraFilter    = " WHERE u.Roll NOT IN(1,5,55,9,22,23,63,3) AND u.Status=1 ";
$invoiceFilter = " AND ci.InvoiceDate = '$today' ";
$advancefilter = "AND AdvanceDate= '$today'";
$leavefilter = "AND ReqDate= '$today'";

/** ----------- Detect Search ----------- */
if (isset($_POST['calendar'])) {
    $reportType = $_POST['calendar'];

    if ($reportType == 'yesterday') {
        $yesterday = date('Y-m-d', strtotime("-1 day"));
        $dateFilter = " AND a.CreatedDate='$yesterday' ";
        $userDateFilter = " AND u.JoinDate='$yesterday' ";
        $userresignFilter = " AND u.ResignDate='$yesterday'";
        $invoiceFilter = " AND ci.InvoiceDate = '$yesterday' ";
        $advancefilter = "AND AdvanceDate= '$yesterday'";
        $leavefilter = "AND ReqDate= '$yesterday'";
    }
    elseif ($reportType == 'week') {
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $dateFilter = " AND a.CreatedDate BETWEEN '$weekStart' AND '$today' ";
        $userDateFilter = " AND u.JoinDate BETWEEN '$weekStart' AND '$today' ";
        $userresignFilter = " AND u.ResignDate BETWEEN '$weekStart' AND '$today'";
        $invoiceFilter = " AND ci.InvoiceDate BETWEEN '$weekStart' AND '$today' ";
        $advancefilter = "AND AdvanceDate BETWEEN '$weekStart' AND '$today'";
        $leavefilter = "AND ReqDate BETWEEN '$weekStart' AND '$today'";
    }
    elseif ($reportType == 'month') {
        $dateFilter = " AND a.CreatedDate BETWEEN '$monthStart' AND '$monthEnd' ";
        $userDateFilter = " AND u.JoinDate BETWEEN '$monthStart' AND '$today' ";
        $userresignFilter = " AND u.ResignDate BETWEEN '$monthStart' AND '$today'";
         $invoiceFilter = " AND ci.InvoiceDate BETWEEN '$monthStart' AND '$monthEnd' ";
         $advancefilter = "AND AdvanceDate BETWEEN '$monthStart' AND '$monthEnd'";
         $leavefilter = "AND ReqDate BETWEEN '$monthStart' AND '$monthEnd'";
    }
    elseif ($reportType == 'custom' && !empty($_POST['FromDate']) && !empty($_POST['ToDate'])) {
        $from = $_POST['FromDate'];
        $to   = $_POST['ToDate'];
        $dateFilter = " AND a.CreatedDate BETWEEN '$from' AND '$to' ";
        $userDateFilter = " AND u.JoinDate BETWEEN '$from' AND '$to' ";
        $userresignFilter = " AND u.ResignDate BETWEEN '$from' AND '$to'";
        $invoiceFilter = " AND ci.InvoiceDate BETWEEN '$from' AND '$to' ";
        $advancefilter = "AND AdvanceDate BETWEEN '$from' AND '$to'";
        $leavefilter = "AND ReqDate BETWEEN '$from' AND '$to'";
    }

    // ---------- Zone/SubZone/Franchise filters ----------
    if (!empty($_POST['ZoneId']) && $_POST['ZoneId'] != "all") {
        $zoneId = $_POST['ZoneId'];
        $extraFilter .= " AND u.ZoneId='$zoneId' ";
    }
    if (!empty($_POST['SubZoneId']) && $_POST['SubZoneId'] != "all") {
        $subZoneId = $_POST['SubZoneId'];
        $extraFilter .= " AND u.SubZoneId='$subZoneId' ";
    }
    if (!empty($_POST['FrId']) && $_POST['FrId'] != "all") {
        $frId = $_POST['FrId'];
        $extraFilter .= " AND u.UnderFrId='$frId' ";
    }
}

/** ----------- HR Metrics ----------- */
$totalEmp = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u 
    $extraFilter
")['c'];

$present = getRecord("
    SELECT COUNT(DISTINCT a.UserId) AS c 
    FROM tbl_attendance a
    INNER JOIN tbl_users u ON a.UserId=u.id
    $extraFilter
    $dateFilter
    AND a.Type=1 AND a.Status=1
")['c'];

$onLeave = $totalEmp - $present;
//echo "SELECT COUNT(*) AS c FROM tbl_users u WHERE u.UanNo='' $extraFilter";

$pending_advance = getRecord("SELECT COUNT(*) AS c FROM tbl_advance_salary WHERE HrStatus=0 $advancefilter")['c'];
$pending_leave = getRecord("SELECT COUNT(*) AS c FROM tbl_leave_request WHERE HrStatus=0 $leavefilter")['c'];
$pending_attendance = getRecord("SELECT COUNT(*) AS c FROM tbl_attendance_request WHERE HrStatus=0 $leavefilter")['c'];
$pending_resign = getRecord("SELECT COUNT(*) AS c FROM tbl_resign_request WHERE HrStatus=0 $leavefilter")['c'];


$pending_pfno = getRecord("SELECT COUNT(*) AS c FROM tbl_users u $extraFilter AND u.UanNo=''")['c'];
$pending_esicno = getRecord("SELECT COUNT(*) AS c FROM tbl_users u $extraFilter AND u.EsicNo=''")['c'];
$pf_pending_percent = ($totalEmp > 0) ? round(($pending_pfno / $totalEmp) * 100, 2) : 0;
$esic_pending_percent = ($totalEmp > 0) ? round(($pending_esicno / $totalEmp) * 100, 2) : 0;

$avgsalary = getRecord("SELECT 
        SUM(u.MonthlySalary) AS TotalSalary,
        ROUND(AVG(u.MonthlySalary)) AS AvgSalary
    FROM tbl_users u
    $extraFilter AND u.MonthlySalary>0");
$TotalSalary = $avgsalary['TotalSalary'];
$AvgSalary = $avgsalary['AvgSalary'];
$avgSalaryPercentOfSalary = ($TotalSalary > 0) ? round(($AvgSalary / $TotalSalary) * 100, 2) : 0;



$sqlSaleTotal = "SELECT COALESCE(SUM(NetAmount),0) FROM (" . unifiedInvoiceSQL("NetAmount", $invoiceFilter) . ") AS combined";
$totalSales     = getValue($sqlSaleTotal);

$total_Salary = getRecord("SELECT 
        SUM(u.MonthlySalary) AS TotalSalary
    FROM tbl_users u
    $extraFilter AND u.MonthlySalary>0");
    $totalSalary = $total_Salary['TotalSalary'];
    
$salaryrange = getRecord("SELECT 
        MIN(u.MonthlySalary) AS MinSalary,
        MAX(u.MonthlySalary) AS MaxSalary
    FROM tbl_users u
    $extraFilter AND u.MonthlySalary>0");


$newHires = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u
    $extraFilter
    $userDateFilter
")['c'];

$resToday = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u
    $extraFilter
    $userresignFilter
")['c'];

$resMonth = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u
    $extraFilter
    AND u.ResignDate BETWEEN '$monthStart' AND '$today'
")['c'];

$resYear = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u
    $extraFilter
    AND YEAR(u.ResignDate)=YEAR(CURDATE())
")['c'];

$exp = getRecord("
    SELECT 
     SUM(CASE WHEN TIMESTAMPDIFF(MONTH,u.JoinDate,CURDATE())<6 THEN 1 ELSE 0 END) AS Below6,
     SUM(CASE WHEN TIMESTAMPDIFF(MONTH,u.JoinDate,CURDATE()) BETWEEN 6 AND 12 THEN 1 ELSE 0 END) AS SixToOneYear,
     SUM(CASE WHEN TIMESTAMPDIFF(MONTH,u.JoinDate,CURDATE())>12 THEN 1 ELSE 0 END) AS Above1Year
     FROM tbl_users u
     $extraFilter
");

/** ----------- Default Values for Form ----------- */
$zoneId    = $_POST['ZoneId']    ?? 'all';
$subZoneId = $_POST['SubZoneId'] ?? 'all';
$frId      = $_POST['FrId']      ?? 'all';
$calendar  = $_POST['calendar']  ?? 'today';
$fromDate  = $_POST['FromDate']  ?? '';
$toDate    = $_POST['ToDate']    ?? '';
$search    = $_POST['Search']    ?? 'Search';

$filterParams = "&ZoneId=" . urlencode($zoneId) .
                "&SubZoneId=" . urlencode($subZoneId) .
                "&FrId=" . urlencode($frId) .
                "&calendar=" . urlencode($calendar) .
                "&FromDate=" . urlencode($fromDate) .
                "&ToDate=" . urlencode($toDate) .
                "&Search=" . urlencode($search);
?>

  <!-- Top Navigation -->
  <nav class="sticky-toolbar navbar py-3 px-3 bg-white shadow-sm mb-4">
    <div class="container-fluid">
      <!-- Brand -->
      <div class="d-flex align-items-center gap-2">
  <div class="brand-gradient px-3 py-2 rounded-3 fw-bold bg-primary text-white d-flex align-items-center gap-2">
    <a href="dashboard.php" class="text-white text-decoration-none">
      <i class="fa-solid fa-house me-1"></i>
    
    <span>Dashboard</span></a>
  </div>
  <span class="subtle text-muted">HR • Analytics</span>
</div>

      <!-- Filters -->
      <div class="d-flex align-items-center gap-3">

        <!-- 🔍 Search Filter -->
        <div class="input-group" style="width:250px;">
          <span class="input-group-text"><i class="fa-solid fa-search"></i></span>
          <input type="text" id="searchBox" class="form-control" placeholder="Search...">
        </div>

      <form method="POST" class="d-flex align-items-center gap-2" id="filterForm">
  <input type="hidden" name="SelectedCalendar" id="SelectedCalendar" value="<?= $_REQUEST['calendar'] ?? 'custom' ?>">

  <div class="input-group">
    <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
    <input type="date" class="form-control" name="FromDate" id="fromDate" value="<?= $_REQUEST['FromDate'] ?? date('Y-m-d') ?>">
    <span class="input-group-text">to</span>
    <input type="date" class="form-control" name="ToDate" id="toDate" value="<?= $_REQUEST['ToDate'] ?? date('Y-m-d') ?>">
    <button type="submit" name="calendar" value="custom" class="btn btn-primary">
      <i class="fa-solid fa-filter"></i> Apply
    </button>
  </div>

  <div class="dropdown">
    <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Quick Range</button>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><button class="dropdown-item" type="submit" name="calendar" value="today" onclick="setCalendar('today')">Today</button></li>
      <li><button class="dropdown-item" type="submit" name="calendar" value="yesterday" onclick="setCalendar('yesterday')">Yesterday</button></li>
      <li><button class="dropdown-item" type="submit" name="calendar" value="week" onclick="setCalendar('week')">Last 7 Days</button></li>
      <li><button class="dropdown-item" type="submit" name="calendar" value="month" onclick="setCalendar('month')">This Month</button></li>
    </ul>
  </div>
</form>


      </div>
    </div>
  </nav>

  <!-- Hiring & Resignation -->
  <div class="row g-4 mb-3">
    <div class="col-lg-4">
      <div class="card h-100">
        <div class="section-header"><i class="fa-solid fa-user-plus"></i> Hiring & Resignation</div>
        <div class="p-3">
          <ul class="list-group list-group-flush">
              <a href="hrdashboard/new-hire.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-user-plus text-success me-2"></i> New Hire</span>
    <span class="fw-bold"><?= $newHires; ?></span>
  </li>
</a>
<hr class="my-1">


 <a href="hrdashboard/resignation.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-user-minus text-danger me-2"></i> Resignation</span>
    <span class="fw-bold"><?= $resToday; ?></span>
  </li>
</a>
<hr class="my-1">

            
            <li class="list-group-item"><span><i class="fa-solid fa-chart-line text-warning me-2"></i> Attrition</span><span class="count-badge"><?= ($totalEmp>0)?number_format(($resToday/$totalEmp)*100,2):0; ?>%</span></li>
          </ul>
        </div>
      </div>
    </div>

   <!-- Man Power & Staff Cost -->
<div class="col-lg-4">
  <div class="card h-100">
    <div class="section-header"><i class="fa-solid fa-sack-dollar"></i> Man Power & Staff Cost</div>
    <div class="p-3">
      <ul class="list-group list-group-flush">
           <a href="hrdashboard/salary-range.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-indian-rupee-sign text-primary me-2"></i> Salary Range</span>
    <span class="fw-bold"><?php 
              $minK = round($salaryrange['MinSalary'] / 1000);
    $maxK = round($salaryrange['MaxSalary'] / 1000);
   echo $salaryRange = "₹{$minK}k - ₹{$maxK}k";
    ?></span>
  </li>
</a>
<hr class="my-1">
        
        <li class="list-group-item">
          <span><i class="fa-solid fa-scale-balanced text-success me-2"></i> Budget vs Cost</span>
          <span class="count-badge">90%</span>
        </li><hr>
        
         <a href="hrdashboard/category-staff.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-users text-info me-2"></i> Category Wise Staff</span>
          <span class="count-badge"><?= $totalEmp;?></span>
  </li>
</a>
<hr class="my-1">
        
        <li class="list-group-item">
          <span><i class="fa-solid fa-chart-pie text-warning me-2"></i> Salary cost vs Sales</span>
          <span class="count-badge"><?php echo $salaryPercent = ($totalSales > 0) ? round(($totalSalary / $totalSales) * 100, 2) : 0;?>%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-building-user text-danger me-2"></i> Company Avg Salary</span>
          <span class="count-badge">₹<?php echo round($AvgSalary/1000);?>k</span>
        </li>
      </ul>
    </div>
  </div>
</div>

    <!-- Pending Approvals -->
   <div class="col-lg-4">
  <div class="card h-100">
    <div class="section-header"><i class="fa-solid fa-file-circle-check"></i> Pending Approvals</div>
    <div class="p-3">
      <ul class="list-group list-group-flush">
          
          <a href="hrdashboard/pending-attendance.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-user-check text-primary me-2"></i> Attendance</span>
          <span class="count-badge"><?= $pending_attendance;?></span>
  </li>
</a>
<hr class="my-1">

      <a href="hrdashboard/pending-leave.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-regular fa-calendar-days text-success me-2"></i> Leave</span>
          <span class="count-badge"><?= $pending_leave;?></span>
  </li>
</a>
<hr class="my-1">
        
        <a href="hrdashboard/pending-advance.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-hand-holding-dollar text-warning me-2"></i> Advance</span>
          <span class="count-badge"><?= $pending_advance;?></span>
  </li>
</a>
<hr class="my-1">

     <a href="hrdashboard/pending-resignation.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-user-minus text-danger me-2"></i> Resignation</span>
          <span class="count-badge"><?= $pending_resign;?></span>
  </li>
</a>

    
      </ul>
    </div>
  </div>
</div>

  </div>

  <!-- Data & Training -->
  <div class="row g-4 mb-3">
    <div class="col-lg-6">
  <div class="card h-100">
    <div class="section-header"><i class="fa-solid fa-database"></i> Data & Documentation</div>
    <div class="p-3">
      <ul class="list-group list-group-flush">
        <li class="list-group-item">
          <span><i class="fa-solid fa-spinner text-warning me-2"></i> Data Pending</span>
          <span class="count-badge">15</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-file-lines text-primary me-2"></i> Documentation</span>
          <span class="count-badge">24</span>
        </li><hr>
        
        <a href="hrdashboard/pending-pf-no.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-id-card-clip text-success me-2"></i> PF No</span>
          <span class="count-badge"><?= $pf_pending_percent;?>%</span>
  </li>
</a>
<hr class="my-1">
       
       <a href="hrdashboard/pending-esi-no.php" 
   onclick="openFilteredPopup(this); return false;" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-hospital-user text-danger me-2"></i> ESI No</span>
          <span class="count-badge"><?= $esic_pending_percent ;?>%</span>
  </li>
</a>


       
      </ul>
    </div>
  </div>
</div>

<div class="col-lg-6">
  <div class="card h-100">
    <div class="section-header"><i class="fa-solid fa-chalkboard-user"></i> Training & Development</div>
    <div class="p-3">
      <ul class="list-group list-group-flush">
        <li class="list-group-item">
          <span><i class="fa-solid fa-user-graduate text-primary me-2"></i> Employee Induction</span>
          <span class="count-badge">92%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-utensils text-success me-2"></i> Food Safety Training</span>
          <span class="count-badge">78%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-headset text-info me-2"></i> Customer Service Training</span>
          <span class="count-badge">65%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-computer text-warning me-2"></i> IT Training</span>
          <span class="count-badge">55%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-coins text-danger me-2"></i> Finance Training</span>
          <span class="count-badge">60%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-clipboard-check text-primary me-2"></i> Employee Survey</span>
          <span class="count-badge">82%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-face-smile text-success me-2"></i> Satisfaction Level</span>
          <span class="count-badge">74%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-people-group text-warning me-2"></i> Engagement Activity</span>
          <span class="count-badge">68%</span>
        </li><hr>
        <li class="list-group-item">
          <span><i class="fa-solid fa-arrow-up-right-dots text-danger me-2"></i> Internal Promotion</span>
          <span class="count-badge">12%</span>
        </li>
      </ul>
    </div>
  </div>
</div>

  </div>

<?php
// Example: Attrition data for last 6 months
$attritionData = [];
$months = [];

// Loop for last 6 months
for ($i = 5; $i >= 0; $i--) {
    $month = date('Y-m', strtotime("-$i months"));
    $monthLabel = date('M', strtotime($month));
    $months[] = $monthLabel;

    // Count resigns in that month
    $resigned = getRecord("
        SELECT COUNT(*) AS c 
        FROM tbl_users u
        $extraFilter
        AND DATE_FORMAT(u.ResignDate, '%Y-%m') = '$month'
    ")['c'];

    // Count employees that month (approx)
    $totalEmpMonth = getRecord("
        SELECT COUNT(*) AS c 
        FROM tbl_users u
        $extraFilter
        AND u.JoinDate <= LAST_DAY('$month-01')
    ")['c'];

    $attrition = ($totalEmpMonth > 0) ? round(($resigned / $totalEmpMonth) * 100, 2) : 0;
    $attritionData[] = $attrition;
}

// Salary distribution per department/category
$salaryData = [];
$salaryLabels = [];
$result = $conn->query("
    SELECT ut.Name AS Category, SUM(u.MonthlySalary) AS TotalSalary
    FROM tbl_users u
    INNER JOIN tbl_user_type ut ON ut.id = u.Roll
    $extraFilter
    AND u.MonthlySalary > 0
    GROUP BY ut.Name LIMIT 5
");
while($r = $result->fetch_assoc()){
    $salaryLabels[] = $r['Category'];
    $salaryData[] = round($r['TotalSalary']/1000,2); // in ₹K
}

// Approvals data
$approvalLabels = ['Attendance','Leave','Advance','Resignation'];
$approvalData = [
    $pending_attendance,
    $pending_leave,
    $pending_advance,
    $pending_resign
];
?>
  <!-- Graph Section -->
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6 class="fw-bold"><i class="fa-solid fa-chart-line me-2 text-primary"></i> Attrition Trend</h6>
        <hr>
        <canvas id="attritionChart" height="200"></canvas>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6 class="fw-bold"><i class="fa-solid fa-sack-dollar me-2 text-success"></i> Salary Distribution</h6>
        <hr>
        <canvas id="salaryChart" height="200"></canvas>
      </div>
    </div>
  </div>

  <div class="row g-4 mt-1">
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6 class="fw-bold"><i class="fa-solid fa-file-circle-check me-2 text-warning"></i> Approvals</h6>
        <hr>
        <canvas id="approvalChart" height="200"></canvas>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6 class="fw-bold"><i class="fa-solid fa-chalkboard-user me-2 text-info"></i> Training Progress</h6>
        <hr>
        <canvas id="trainingChart" height="200"></canvas>
      </div>
    </div>
  </div>

</div>


<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
function setCalendar(value) {
  document.getElementById('SelectedCalendar').value = value;
}

// Format date in local timezone (not UTC)
function formatDateLocal(date) {
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const day = String(date.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
}

function openFilteredPopup(link) {
  const calendar = document.getElementById('SelectedCalendar').value || 'custom';

  let fromDate, toDate;
  const today = new Date();

  switch (calendar) {
    case 'today':
      fromDate = toDate = formatDateLocal(today);
      break;

    case 'yesterday':
      const y = new Date();
      y.setDate(today.getDate() - 1);
      fromDate = toDate = formatDateLocal(y);
      break;

    case 'week':
      const weekAgo = new Date();
      weekAgo.setDate(today.getDate() - 6);
      fromDate = formatDateLocal(weekAgo);
      toDate = formatDateLocal(today);
      break;

    case 'month':
      const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
      const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
      fromDate = formatDateLocal(firstDay);
      toDate = formatDateLocal(lastDay);
      break;

    default:
      fromDate = document.getElementById('fromDate').value;
      toDate = document.getElementById('toDate').value;
      break;
  }

  const url = `${link.getAttribute('href')}?FromDate=${encodeURIComponent(fromDate)}&ToDate=${encodeURIComponent(toDate)}&calendar=${encodeURIComponent(calendar)}`;
  
  window.open(url, 'popupWindow', 'width=1200,height=600,left=50,top=50,scrollbars=yes,resizable=yes');
}

  Chart.defaults.font.family = "'Inter', sans-serif";

// --- Attrition Trend (Dynamic) ---
new Chart(document.getElementById("attritionChart"), {
  type:"line",
  data:{
    labels: <?php echo json_encode($months); ?>,
    datasets:[{
      label:"Attrition %",
      data: <?php echo json_encode($attritionData); ?>,
      borderColor:"#0F5A4A", // ✅ updated
      fill:true,
      backgroundColor:"rgba(15,90,74,.15)" // ✅ updated
    }]
  }
});

// --- Salary Distribution (Dynamic) ---
new Chart(document.getElementById("salaryChart"), {
  type:"bar",
  data:{
    labels: <?php echo json_encode($salaryLabels); ?>,
    datasets:[{
      label:"Salary Cost (₹K)",
      data: <?php echo json_encode($salaryData); ?>,
      backgroundColor:[
        "#0F5A4A", // ✅ updated
        "#e1a04a", // ✅ updated
        "#0F5A4A", // ✅ updated
        "#e1a04a", // ✅ updated
        "#0F5A4A", // ✅ updated
        "#e1a04a"  // ✅ updated
      ]
    }]
  }
});

// --- Approvals (Dynamic) ---
new Chart(document.getElementById("approvalChart"), {
  type:"doughnut",
  data:{
    labels: <?php echo json_encode($approvalLabels); ?>,
    datasets:[{
      data: <?php echo json_encode($approvalData); ?>,
      backgroundColor:[
        "#0F5A4A", // ✅ updated
        "#e1a04a", // ✅ updated
        "#0F5A4A", // ✅ updated
        "#e1a04a"  // ✅ updated
      ]
    }]
  },
  options:{ cutout:"70%" }
});

new Chart(document.getElementById("trainingChart"), {
  type:"bar",
  data:{
    labels:["Induction","Food Safety","Customer Service","IT","Finance"],
    datasets:[{
      label:"Completion %",
      data:[92,78,65,55,60],
      backgroundColor:"#e1a04a" // ✅ updated
    }]
  },
  options:{ scales:{y:{max:100,beginAtZero:true}} }
});


// Simple search filter (example: filter list items/cards by text)
document.getElementById("searchBox").addEventListener("keyup", function() {
  let search = this.value.toLowerCase();
  document.querySelectorAll(".list-group-item").forEach(item => {
    item.style.display = item.textContent.toLowerCase().includes(search) ? "" : "none";
  });
});

// Date filter apply (example only - integrate with backend/data)
document.getElementById("applyFilter").addEventListener("click", function() {
  let from = document.getElementById("fromDate").value;
  let to = document.getElementById("toDate").value;
  alert(`Filter applied from ${from} to ${to}`);
});

// Quick Range (example logic)
document.querySelectorAll(".range").forEach(el=>{
  el.addEventListener("click", function(){
    let range = this.dataset.range;
    alert("Quick Range Selected: "+range);
  });
});
</script>

</body>
</html>
