<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$MainPage = "Franchise Sales";
$Page = "Franchise Sales Dashboard";

$user_id = $_SESSION['Admin']['id'];
$sql77 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row77 = getRecord($sql77);

$today = date('Y-m-d');
$monthStart = date('Y-m-01');
$monthEnd = date('Y-m-t');

/** ---------- BUILD FILTERS ---------- */
$dateFilter = " AND ci.InvoiceDate='$today' ";
$prodDateFilter = " AND tc.CreatedDate='$today' ";
$extraJoin = " INNER JOIN tbl_users tu ON ci.FrId = tu.id ";
$extraJoin2 = " INNER JOIN tbl_users tu ON tc.FrId = tu.id ";
$extraFilter = "";
$extraFilter2 = "";

if (isset($_POST['Search'])) {
    $reportType = $_POST['calendar'];

    if ($reportType == 'yesterday') {
        $yesterday = date('Y-m-d', strtotime("-1 day"));
        $dateFilter = " AND ci.InvoiceDate='$yesterday' ";
        $prodDateFilter = " AND tc.CreatedDate='$yesterday' ";
    }
    elseif ($reportType == 'week') {
        $weekStart = date('Y-m-d', strtotime('monday this week'));
        $dateFilter = " AND ci.InvoiceDate BETWEEN '$weekStart' AND '$today' ";
        $prodDateFilter = " AND tc.CreatedDate BETWEEN '$weekStart' AND '$today' ";
    }
    elseif ($reportType == 'month') {
        $dateFilter = " AND ci.InvoiceDate BETWEEN '$monthStart' AND '$monthEnd' ";
        $prodDateFilter = " AND tc.CreatedDate BETWEEN '$monthStart' AND '$monthEnd' ";
    }
    elseif ($reportType == 'custom' && !empty($_POST['FromDate']) && !empty($_POST['ToDate'])) {
        $from = $_POST['FromDate'];
        $to = $_POST['ToDate'];
        $dateFilter = " AND ci.InvoiceDate BETWEEN '$from' AND '$to' ";
        $prodDateFilter = " AND tc.CreatedDate BETWEEN '$from' AND '$to' ";
    }

    // Zone/SubZone/Franchise
    if ($_POST['ZoneId'] != "all") {
        $zoneId = $_POST['ZoneId'];
        $extraFilter .= " AND tu.ZoneId='$zoneId' ";
        $extraFilter2 .= " AND tu.ZoneId='$zoneId' ";
    }
    if ($_POST['SubZoneId'] != "all") {
        $subZoneId = $_POST['SubZoneId'];
        $extraFilter .= " AND tu.SubZoneId='$subZoneId' ";
        $extraFilter2 .= " AND tu.SubZoneId='$subZoneId' ";
    }
    if ($_POST['FrId'] != "all") {
        $frId = $_POST['FrId'];
        $extraFilter .= " AND ci.FrId='$frId' ";
        $extraFilter2 .= " AND tc.FrId='$frId' ";
    }
}



/** ---------- DASHBOARD QUERIES ---------- */
$sqlToday = "
    SELECT 
        COALESCE(SUM(ci.NetAmount),0) AS Sales,
        COALESCE(SUM(ci.Discount),0) AS Discount,
        COUNT(ci.Unqid) AS Invoices
    FROM tbl_customer_invoice_2025 ci
    $extraJoin
    WHERE 1=1 $dateFilter $extraFilter
    UNION ALL
    SELECT 
        COALESCE(SUM(ci.NetAmount),0),
        COALESCE(SUM(ci.Discount),0),
        COUNT(ci.Unqid)
    FROM tbl_customer_invoice ci
    $extraJoin
    WHERE 1=1 $dateFilter $extraFilter
";
//echo $sqlToday;exit();
$rowToday = getRecord($sqlToday);

$todayCash = getRecord("
    SELECT COALESCE(SUM(ci.NetAmount),0) AS Amt 
    FROM tbl_customer_invoice_2025 ci
    $extraJoin
    WHERE ci.PayType='Cash' $dateFilter $extraFilter
");

$todayUPI  = getRecord("
    SELECT COALESCE(SUM(ci.NetAmount),0) AS Amt 
    FROM tbl_customer_invoice_2025 ci
    $extraJoin
    WHERE ci.PayType IN ('Online','UPI','Paytm','Phone Pay','Website online') $dateFilter $extraFilter
");


/** ---------- HELPER ---------- */
function getSales($where, $dateFilter = '', $extraFilter = '') {
    $sql = "
        SELECT 
            COALESCE(SUM(tc.Total),0) AS NetAmount,
            COALESCE(SUM(tc.Qty),0) AS TotSell
        FROM tbl_customer_invoice_details_2025 tc
        INNER JOIN tbl_cust_products_2025 tp ON tc.ProdId = tp.id 
        INNER JOIN tbl_users tu ON tc.FrId = tu.id
        WHERE $where $dateFilter $extraFilter
    ";
    return getRecord($sql);
}
$qsrToday   = getSales("tp.ProdType2=2 AND tp.ProdType=0 AND tp.CrossSell!=1",$prodDateFilter,$extraFilter2);
$packToday  = getSales("tp.ProdType2=1 AND tp.ProdType=0 AND tp.CrossSell!=1",$prodDateFilter,$extraFilter2);
$crossToday = getSales("tp.CrossSell=1",$prodDateFilter,$extraFilter2);

// set default values
$zoneId    = $_POST['ZoneId']    ?? 'all';
$subZoneId = $_POST['SubZoneId'] ?? 'all';
$frId      = $_POST['FrId']      ?? 'all';
$calendar  = $_POST['calendar']  ?? 'Today';
$fromDate  = $_POST['FromDate']  ?? '';
$toDate    = $_POST['ToDate']    ?? '';
$search    = $_POST['Search']    ?? 'Search';

// always build filterParams (even if not searched)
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
    <title>Franchise Sales Dashboard</title>
    <meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<?php include_once 'header_script.php'; ?>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <style>
        .dashboard-card {background:#fff;border-radius:14px;box-shadow:0 4px 10px rgba(0,0,0,0.08);padding:20px;text-align:center;margin-bottom:20px;}
        .dashboard-title {font-size:14px;font-weight:600;color:#555;margin-top:8px;}
        .dashboard-value {font-size:20px;font-weight:700;margin-top:6px;}
        .material-icons {font-size:32px;display:block;margin:0 auto;color:#007bff;}
        .page-title {font-weight:700;font-size:22px;margin:20px 0;color:#222;}
    </style>
</head>
<body>
<div class="layout-wrapper layout-1 layout-without-sidenav"> 
<div class="layout-inner"> <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?> 
<div class="layout-container"> <div class="layout-content"> 
<div class="container-fluid flex-grow-1 container-p-y"> <br>
<h4 class="page-title">Franchise Sales Dashboard</h4>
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

<!-- Dashboard Cards -->
<div class="row">
  <div class="col-md-3">
    <a href="franchise-sales-record.php?type=sales<?= $filterParams ?>" class="text-decoration-none">
      <div class="dashboard-card">
        <span class="material-icons">today</span>
        <div class="dashboard-title">Sales</div>
        <div class="dashboard-value text-primary">₹<?= number_format($rowToday['Sales'],2); ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3">
    <a href="franchise-sales-record.php?type=discount<?= $filterParams ?>" class="text-decoration-none">
      <div class="dashboard-card">
        <span class="material-icons">local_offer</span>
        <div class="dashboard-title">Discount</div>
        <div class="dashboard-value text-danger">₹<?= number_format($rowToday['Discount'],2); ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3">
    <a href="franchise-sales-record.php?type=invoices<?= $filterParams ?>" class="text-decoration-none">
      <div class="dashboard-card">
        <span class="material-icons">receipt</span>
        <div class="dashboard-title">Invoices</div>
        <div class="dashboard-value"><?= $rowToday['Invoices']; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3">
    <a href="franchise-sales-record.php?type=qsr<?= $filterParams ?>" class="text-decoration-none">
      <div class="dashboard-card">
        <span class="material-icons">restaurant</span>
        <div class="dashboard-title">QSR Sales</div>
        <div class="dashboard-value text-success"><?= $qsrToday['TotSell']; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3">
    <a href="franchise-sales-record.php?type=pack<?= $filterParams ?>" class="text-decoration-none">
      <div class="dashboard-card">
        <span class="material-icons">lunch_dining</span>
        <div class="dashboard-title">Pack Food Sales</div>
        <div class="dashboard-value text-info"><?= $packToday['TotSell']; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3">
    <a href="franchise-sales-record.php?type=cross<?= $filterParams ?>" class="text-decoration-none">
      <div class="dashboard-card">
        <span class="material-icons">swap_horiz</span>
        <div class="dashboard-title">Cross Sales</div>
        <div class="dashboard-value text-warning"><?= $crossToday['TotSell']; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3">
    <a href="franchise-sales-record.php?type=cash<?= $filterParams ?>" class="text-decoration-none">
      <div class="dashboard-card">
        <span class="material-icons">payments</span>
        <div class="dashboard-title">Cash</div>
        <div class="dashboard-value">₹<?= number_format($todayCash['Amt'],2); ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3">
    <a href="franchise-sales-record.php?type=upi<?= $filterParams ?>" class="text-decoration-none">
      <div class="dashboard-card">
        <span class="material-icons">qr_code_scanner</span>
        <div class="dashboard-title">UPI/Online</div>
        <div class="dashboard-value">₹<?= number_format($todayUPI['Amt'],2); ?></div>
      </div>
    </a>
  </div>
</div>



</div>
<?php include_once 'footer.php'; ?> </div> </div> </div> </div> <?php include_once 'footer_script.php'; ?>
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
