<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$MainPage = "HR Management";
$Page = "HR Dashboard";

$user_id = $_SESSION['Admin']['id'];
$row77 = getRecord("SELECT * FROM tbl_users WHERE id='$user_id'");

$today = date('Y-m-d');
$monthStart = date('Y-m-01');
$monthEnd = date('Y-m-t');

/** ----------- Build Filters ----------- */
$dateFilter = " AND a.CreatedDate='$today' "; // for attendance
$userDateFilter = ""; // for hires/resigns
//$extraJoin = " INNER JOIN tbl_users ub ON u.FrId = ub.id ";
$extraFilter = " WHERE u.Roll NOT IN(1,5,55,9,22,23,63,3) AND u.Status=1 ";

if (isset($_POST['Search'])) {
    $reportType = $_POST['calendar'];

    if ($reportType == 'yesterday') {
        $yesterday = date('Y-m-d', strtotime("-1 day"));
        $dateFilter = " AND a.CreatedDate='$yesterday' ";
        $userDateFilter = " AND u.JoinDate='$yesterday' ";
    }
    elseif ($reportType == 'week') {
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $dateFilter = " AND a.CreatedDate BETWEEN '$weekStart' AND '$today' ";
        $userDateFilter = " AND u.JoinDate BETWEEN '$weekStart' AND '$today' ";
    }
    elseif ($reportType == 'month') {
        $dateFilter = " AND a.CreatedDate BETWEEN '$monthStart' AND '$monthEnd' ";
        $userDateFilter = " AND u.JoinDate BETWEEN '$monthStart' AND '$today' ";
    }
    elseif ($reportType == 'custom' && !empty($_POST['FromDate']) && !empty($_POST['ToDate'])) {
        $from = $_POST['FromDate'];
        $to = $_POST['ToDate'];
        $dateFilter = " AND a.CreatedDate BETWEEN '$from' AND '$to' ";
        $userDateFilter = " AND u.JoinDate BETWEEN '$from' AND '$to' ";
    }

    // Zone/SubZone/Franchise filters
    if ($_POST['ZoneId'] != "all") {
        $zoneId = $_POST['ZoneId'];
        $extraFilter .= " AND u.ZoneId='$zoneId' ";
    }
    if ($_POST['SubZoneId'] != "all") {
        $subZoneId = $_POST['SubZoneId'];
        $extraFilter .= " AND u.SubZoneId='$subZoneId' ";
    }
    if ($_POST['FrId'] != "all") {
        $frId = $_POST['FrId'];
        $extraFilter .= " AND u.UnderFrId='$frId' ";
    }
}

/** ----------- HR Metrics ----------- */
$totalEmp = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u 
    $extraJoin 
    $extraFilter
")['c'];

$present = getRecord("
    SELECT COUNT(DISTINCT a.UserId) AS c 
    FROM tbl_attendance a
    INNER JOIN tbl_users u ON a.UserId=u.id
    $extraJoin
    $extraFilter
    $dateFilter
    AND a.Type=1 AND a.Status=1
")['c'];

$onLeave = $totalEmp - $present;

$newHires = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u
    $extraJoin
    $extraFilter
    $userDateFilter
")['c'];

$resToday = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u
    $extraJoin
    $extraFilter
    AND u.ResignDate='$today'
")['c'];

$resMonth = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u
    $extraJoin
    $extraFilter
    AND u.ResignDate BETWEEN '$monthStart' AND '$today'
")['c'];

$resYear = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_users u
    $extraJoin
    $extraFilter
    AND YEAR(u.ResignDate)=YEAR(CURDATE())
")['c'];

$exp = getRecord("
    SELECT 
     SUM(CASE WHEN TIMESTAMPDIFF(MONTH,u.JoinDate,CURDATE())<6 THEN 1 ELSE 0 END) AS Below6,
     SUM(CASE WHEN TIMESTAMPDIFF(MONTH,u.JoinDate,CURDATE()) BETWEEN 6 AND 12 THEN 1 ELSE 0 END) AS SixToOneYear,
     SUM(CASE WHEN TIMESTAMPDIFF(MONTH,u.JoinDate,CURDATE())>12 THEN 1 ELSE 0 END) AS Above1Year
     FROM tbl_users u
     $extraJoin
     $extraFilter
");


// Always have defaults (so even if not searched, "Today" etc. gets passed)
$zoneId    = $_POST['ZoneId']    ?? 'all';
$subZoneId = $_POST['SubZoneId'] ?? 'all';
$frId      = $_POST['FrId']      ?? 'all';
$calendar  = $_POST['calendar']  ?? 'Today';
$fromDate  = $_POST['FromDate']  ?? '';
$toDate    = $_POST['ToDate']    ?? '';
$search    = $_POST['Search']    ?? 'Search';

$filterParams = "&ZoneId=" . urlencode($zoneId) .
                "&SubZoneId=" . urlencode($subZoneId) .
                "&FrId=" . urlencode($frId) .
                "&calendar=" . urlencode($calendar) .
                "&FromDate=" . urlencode($fromDate) .
                "&ToDate=" . urlencode($toDate).
                "&Search=" . urlencode($search);
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> - HR Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include_once 'header_script.php'; ?>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .dashboard-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            padding: 20px;
            text-align: center;
            margin-bottom: 25px;
        }
        .dashboard-title {font-size: 15px;font-weight: 600;color: #555;}
        .dashboard-value {font-size: 22px;font-weight: bold;margin-top: 10px;}
        .material-icons {font-size:30px;display:block;margin:0 auto 6px;}
        .page-title {font-weight:700;margin-bottom:30px;font-size:24px;color:#222;}
    </style>
</head>
<body>
<div class="layout-wrapper layout-1 layout-without-sidenav">
    <div class="layout-inner">
        <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>
        <div class="layout-container">
            <div class="layout-content">
                <div class="container-fluid flex-grow-1 container-p-y"><br>
                    <h4 class="page-title">HR Dashboard</h4>

                    <!-- Filter Form -->
                    <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">
    <div class="form-group col-md-2">
        <label class="form-label">Zone </label>
        <select class="form-control" id="ZoneId" name="ZoneId">
            <option value="all">All</option>
            <?php $sql = "SELECT * FROM tbl_zone WHERE Status=1";
                $row = getList($sql);
                foreach($row as $result){?>
            <option value="<?php echo $result['id'];?>" <?php if($_POST["ZoneId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['Name'];?></option>
            <?php } ?>
        </select>
    </div>
                                        
    <div class="form-group col-md-2">
        <label class="form-label">Sub Zone </label>
        <select class="form-control" id="SubZoneId" name="SubZoneId">
            <option value="all">All</option>
            <?php $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1";
                $row = getList($sql);
                foreach($row as $result){?>
            <option value="<?php echo $result['id'];?>" <?php if($_POST["SubZoneId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['Name'];?></option>
            <?php } ?>
        </select>
    </div>
                           
    <div class="form-group col-md-4">
        <label class="form-label">Franchise </label>
        <select class="select2-demo form-control" id="FrId" name="FrId">
            <option value="all">All</option>
            <?php $sql = "SELECT id,ShopName FROM tbl_users_bill WHERE Roll = 5 AND Status = 1";
                $row = getList($sql);
                foreach($row as $result){?>
            <option value="<?php echo $result['id'];?>" <?php if($_POST["FrId"]==$result['id']) {?> selected <?php } ?>><?php echo $result['ShopName'];?></option>
            <?php } ?>
        </select>
    </div>  

    <div class="form-group col-lg-2">
        <label class="form-label">Select Report</label>
        <select class="form-control" id="ReportType" name="calendar" onchange="showdate(this.value)">
            <option value="Today" <?php if ($_POST['calendar'] == 'Today') { ?> selected <?php } ?>>Today</option>
            <option value="yesterday" <?php if ($_POST['calendar'] == 'yesterday') { ?> selected <?php } ?>>Yesterday</option>
            <option value="week" <?php if ($_POST['calendar'] == 'week') { ?> selected <?php } ?>>This Week</option>
            <option value="month" <?php if ($_POST['calendar'] == 'month') { ?> selected <?php } ?>>This Month</option>
            <option value="custom" <?php if ($_POST['calendar'] == 'custom') { ?> selected <?php } ?>>Custom</option>
        </select>
    </div>

    <div class="form-group col-md-2 customfmdt" <?php if ($_POST['calendar'] == 'custom') { ?> style="display:block;" <?php } else {?> style="display:none;" <?php } ?>>
        <label class="form-label">From Date </label>
        <input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_POST['FromDate'] ?>" autocomplete="off">
    </div>
    <div class="form-group col-md-2 customtodt" <?php if ($_POST['calendar'] == 'custom') { ?> style="display:block;" <?php } else {?> style="display:none;" <?php } ?>>
        <label class="form-label">To Date</label>
        <input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_POST['ToDate'] ?>" autocomplete="off">
    </div>

    <input type="hidden" name="Search" value="Search">
    <div class="form-group col-md-1" style="padding-top: 20px;">
        <button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
    </div>
    <?php if(isset($_POST['Search'])) {?>
    <div class="form-group col-md-1" style="padding-top: 20px;">
        <a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block" title="Clear Filter">X</a>
    </div>
    <?php } ?>
</div>
</form><br>

                    <!-- Global Summary -->
                    <div class="row">
    <div class="col-md-2">
        <a href="hr-records.php?type=total<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-primary">groups</span>
                <div class="dashboard-title">Total Employees</div>
                <div class="dashboard-value"><?= $totalEmp; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=present<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-success">how_to_reg</span>
                <div class="dashboard-title">Present Today</div>
                <div class="dashboard-value"><?= $present; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=leave<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-warning">beach_access</span>
                <div class="dashboard-title">On Leave</div>
                <div class="dashboard-value"><?= $onLeave; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=new_hires<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-info">person_add</span>
                <div class="dashboard-title">New Hires</div>
                <div class="dashboard-value"><?= $newHires; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=res_today<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-danger">logout</span>
                <div class="dashboard-title">Resigned Today</div>
                <div class="dashboard-value"><?= $resToday; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=res_month<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-danger">event_busy</span>
                <div class="dashboard-title">Resigned (Month)</div>
                <div class="dashboard-value"><?= $resMonth; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=res_year<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-danger">highlight_off</span>
                <div class="dashboard-title">Resigned (Year)</div>
                <div class="dashboard-value"><?= $resYear; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=attrition<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-danger">percent</span>
                <div class="dashboard-title">Attrition %</div>
                <div class="dashboard-value"><?= ($totalEmp>0)?number_format(($resYear/$totalEmp)*100,2):0; ?>%</div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=below6<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-secondary">timer</span>
                <div class="dashboard-title">Below 6 Months</div>
                <div class="dashboard-value"><?= $exp['Below6']; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=six_to_one<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-secondary">timelapse</span>
                <div class="dashboard-title">6M - 1Y</div>
                <div class="dashboard-value"><?= $exp['SixToOneYear']; ?></div>
            </div>
        </a>
    </div>

    <div class="col-md-2">
        <a href="hr-records.php?type=above1<?= $filterParams ?>" class="text-decoration-none">
            <div class="dashboard-card">
                <span class="material-icons text-secondary">schedule</span>
                <div class="dashboard-title">Above 1 Year</div>
                <div class="dashboard-value"><?= $exp['Above1Year']; ?></div>
            </div>
        </a>
    </div>
</div>

                </div>
                <?php include_once 'footer.php'; ?>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer_script.php'; ?>
<script>
    function showdate(val){
        if(val == 'custom'){
            $('.customfmdt').show();
            $('.customtodt').show();
        }
        else{
            $('.customfmdt').hide();
            $('.customtodt').hide();
            $('#FromDate').val('');
            $('#ToDate').val('');
        }
    }
</script>
</body>
</html>
