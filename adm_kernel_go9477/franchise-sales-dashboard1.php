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

/** ---------- HELPER ---------- */
function getSales($where, $dateFilter = '') {
    $sql = "
        SELECT 
            COALESCE(SUM(tc.Total),0) AS NetAmount,
            COALESCE(SUM(tc.Qty),0) AS TotSell
        FROM tbl_customer_invoice_details_2025 tc
        INNER JOIN tbl_cust_products_2025 tp ON tc.ProdId = tp.id
        WHERE $where $dateFilter
    ";
    return getRecord($sql);
}

/** ---------- TODAY SALES ---------- */
$sqlToday = "
    SELECT 
        COALESCE(SUM(NetAmount),0) AS Sales,
        COALESCE(SUM(Discount),0) AS Discount,
        COUNT(Unqid) AS Invoices
    FROM tbl_customer_invoice_2025
    WHERE InvoiceDate='$today'
    UNION ALL
    SELECT 
        COALESCE(SUM(NetAmount),0),
        COALESCE(SUM(Discount),0),
        COUNT(Unqid)
    FROM tbl_customer_invoice
    WHERE InvoiceDate='$today'
";
$rowToday = getRecord($sqlToday);

$todayCash = getRecord("SELECT COALESCE(SUM(NetAmount),0) AS Amt FROM tbl_customer_invoice_2025 WHERE PayType='Cash' AND InvoiceDate='$today'");
$todayUPI  = getRecord("SELECT COALESCE(SUM(NetAmount),0) AS Amt FROM tbl_customer_invoice_2025 WHERE PayType IN ('Online','UPI','Paytm','Phone Pay','Website online') AND InvoiceDate='$today'");

$qsrToday   = getSales("tp.ProdType2=2 AND tp.ProdType=0 AND tp.CrossSell!=1"," AND tc.CreatedDate='$today'");
$packToday  = getSales("tp.ProdType2=1 AND tp.ProdType=0 AND tp.CrossSell!=1"," AND tc.CreatedDate='$today'");
$crossToday = getSales("tp.CrossSell=1"," AND tc.CreatedDate='$today'");

/** ---------- MONTH SALES ---------- */
$sqlMonth = "
    SELECT 
        COALESCE(SUM(NetAmount),0) AS Sales,
        COALESCE(SUM(Discount),0) AS Discount,
        COUNT(Unqid) AS Invoices
    FROM tbl_customer_invoice_2025
    WHERE InvoiceDate BETWEEN '$monthStart' AND '$monthEnd'
    UNION ALL
    SELECT 
        COALESCE(SUM(NetAmount),0),
        COALESCE(SUM(Discount),0),
        COUNT(Unqid)
    FROM tbl_customer_invoice
    WHERE InvoiceDate BETWEEN '$monthStart' AND '$monthEnd'
";
$rowMonth = getRecord($sqlMonth);

$monthCash = getRecord("SELECT COALESCE(SUM(NetAmount),0) AS Amt FROM tbl_customer_invoice_2025 WHERE PayType='Cash' AND InvoiceDate BETWEEN '$monthStart' AND '$monthEnd'");
$monthUPI  = getRecord("SELECT COALESCE(SUM(NetAmount),0) AS Amt FROM tbl_customer_invoice_2025 WHERE PayType IN ('Online','UPI','Paytm','Phone Pay','Website online') AND InvoiceDate BETWEEN '$monthStart' AND '$monthEnd'");

$qsrMonth   = getSales("tp.ProdType2=2 AND tp.ProdType=0 AND tp.CrossSell!=1"," AND tc.CreatedDate BETWEEN '$monthStart' AND '$monthEnd'");
$packMonth  = getSales("tp.ProdType2=1 AND tp.ProdType=0 AND tp.CrossSell!=1"," AND tc.CreatedDate BETWEEN '$monthStart' AND '$monthEnd'");
$crossMonth = getSales("tp.CrossSell=1"," AND tc.CreatedDate BETWEEN '$monthStart' AND '$monthEnd'");

/** ---------- OVERALL SALES ---------- */
$sqlOverall = "
    SELECT 
        COALESCE(SUM(NetAmount),0) AS Sales,
        COALESCE(SUM(Discount),0) AS Discount,
        COUNT(Unqid) AS Invoices
    FROM tbl_customer_invoice_2025
    UNION ALL
    SELECT 
        COALESCE(SUM(NetAmount),0),
        COALESCE(SUM(Discount),0),
        COUNT(Unqid)
    FROM tbl_customer_invoice
";
$rowOverall = getRecord($sqlOverall);

$overallCash = getRecord("SELECT COALESCE(SUM(NetAmount),0) AS Amt FROM tbl_customer_invoice_2025 WHERE PayType='Cash'");
$overallUPI  = getRecord("SELECT COALESCE(SUM(NetAmount),0) AS Amt FROM tbl_customer_invoice_2025 WHERE PayType IN ('Online','UPI','Paytm','Phone Pay','Website online')");

$qsrOverall   = getSales("tp.ProdType2=2 AND tp.ProdType=0 AND tp.CrossSell!=1");
$packOverall  = getSales("tp.ProdType2=1 AND tp.ProdType=0 AND tp.CrossSell!=1");
$crossOverall = getSales("tp.CrossSell=1");


// ---------- ZONE WISE ----------
$sqlZoneToday = "
    SELECT z.id, z.Name, COALESCE(SUM(c.NetAmount),0) AS TotalAmt
    FROM tbl_zone z
    LEFT JOIN tbl_users u ON u.ZoneId=z.id AND u.Roll=5
    LEFT JOIN tbl_customer_invoice_2025 c 
        ON c.FrId=u.id AND c.InvoiceDate=CURDATE()
    WHERE z.Status=1
    GROUP BY z.id, z.Name";
$zoneToday = getList($sqlZoneToday);

$sqlZoneMonth = "
    SELECT z.id, z.Name, COALESCE(SUM(c.NetAmount),0) AS TotalAmt
    FROM tbl_zone z
    LEFT JOIN tbl_users u ON u.ZoneId=z.id AND u.Roll=5
    LEFT JOIN tbl_customer_invoice_2025 c 
        ON c.FrId=u.id 
        AND c.InvoiceDate BETWEEN '$monthStart' AND '$monthEnd'
    WHERE z.Status=1
    GROUP BY z.id, z.Name";
$zoneMonth = getList($sqlZoneMonth);

$sqlZoneOverall = "
    SELECT z.id, z.Name, COALESCE(SUM(c.NetAmount),0) AS TotalAmt
    FROM tbl_zone z
    LEFT JOIN tbl_users u ON u.ZoneId=z.id AND u.Roll=5
    LEFT JOIN tbl_customer_invoice_2025 c ON c.FrId=u.id
    WHERE z.Status=1
    GROUP BY z.id, z.Name";
$zoneOverall = getList($sqlZoneOverall);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Franchise Sales Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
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

<!-- TODAY -->
<h5>📅 Today's Sales Dashboard</h5>
<div class="row">
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">today</span><div class="dashboard-title">Sales</div><div class="dashboard-value text-primary">₹<?= number_format($rowToday['Sales'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">local_offer</span><div class="dashboard-title">Discount</div><div class="dashboard-value text-danger">₹<?= number_format($rowToday['Discount'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">receipt</span><div class="dashboard-title">Invoices</div><div class="dashboard-value"><?= $rowToday['Invoices']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">restaurant</span><div class="dashboard-title">QSR Sales</div><div class="dashboard-value text-success"><?= $qsrToday['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">lunch_dining</span><div class="dashboard-title">Pack Food Sales</div><div class="dashboard-value text-info"><?= $packToday['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">swap_horiz</span><div class="dashboard-title">Cross Sales</div><div class="dashboard-value text-warning"><?= $crossToday['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">payments</span><div class="dashboard-title">Cash</div><div class="dashboard-value">₹<?= number_format($todayCash['Amt'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">qr_code_scanner</span><div class="dashboard-title">UPI/Online</div><div class="dashboard-value">₹<?= number_format($todayUPI['Amt'],2); ?></div></div></div>
</div>
<h6>🌐 Zone-wise (Today)</h6>
<div class="row">
<?php foreach($zoneToday as $z){ 
if($z['TotalAmt'] > 500){?>
  <div class="col-md-3">
    <div class="dashboard-card">
      <span class="material-icons">location_city</span>
      <div class="dashboard-title"><?= $z['Name']; ?></div>
      <div class="dashboard-value text-primary">₹<?= number_format($z['TotalAmt'],2); ?></div>
    </div>
  </div>
<?php } } ?>
</div>

<!-- MONTH -->
<h5>📊 Current Month Sales Dashboard</h5>
<div class="row">
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">calendar_month</span><div class="dashboard-title">Sales</div><div class="dashboard-value text-primary">₹<?= number_format($rowMonth['Sales'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">local_offer</span><div class="dashboard-title">Discount</div><div class="dashboard-value text-danger">₹<?= number_format($rowMonth['Discount'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">receipt_long</span><div class="dashboard-title">Invoices</div><div class="dashboard-value"><?= $rowMonth['Invoices']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">restaurant</span><div class="dashboard-title">QSR Sales</div><div class="dashboard-value text-success"><?= $qsrMonth['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">lunch_dining</span><div class="dashboard-title">Pack Food Sales</div><div class="dashboard-value text-info"><?= $packMonth['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">swap_horiz</span><div class="dashboard-title">Cross Sales</div><div class="dashboard-value text-warning"><?= $crossMonth['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">payments</span><div class="dashboard-title">Cash</div><div class="dashboard-value">₹<?= number_format($monthCash['Amt'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">qr_code_scanner</span><div class="dashboard-title">UPI/Online</div><div class="dashboard-value">₹<?= number_format($monthUPI['Amt'],2); ?></div></div></div>
</div>
<h6>🌐 Zone-wise (Month)</h6>
<div class="row">
<?php foreach($zoneMonth as $z){
    if($z['TotalAmt'] > 500){
?>
  <div class="col-md-3">
    <div class="dashboard-card">
      <span class="material-icons">apartment</span>
      <div class="dashboard-title"><?= $z['Name']; ?></div>
      <div class="dashboard-value text-success">₹<?= number_format($z['TotalAmt'],2); ?></div>
    </div>
  </div>
<?php } } ?>
</div>

<!-- OVERALL -->
<h5>🌍 Overall Sales Dashboard</h5>
<div class="row">
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">bar_chart</span><div class="dashboard-title">Total Sales</div><div class="dashboard-value text-primary">₹<?= number_format($rowOverall['Sales'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">local_offer</span><div class="dashboard-title">Total Discount</div><div class="dashboard-value text-danger">₹<?= number_format($rowOverall['Discount'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">receipt</span><div class="dashboard-title">Total Invoices</div><div class="dashboard-value"><?= $rowOverall['Invoices']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">restaurant</span><div class="dashboard-title">QSR Sales</div><div class="dashboard-value text-success"><?= $qsrOverall['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">lunch_dining</span><div class="dashboard-title">Pack Food Sales</div><div class="dashboard-value text-info"><?= $packOverall['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">swap_horiz</span><div class="dashboard-title">Cross Sales</div><div class="dashboard-value text-warning"><?= $crossOverall['TotSell']; ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">payments</span><div class="dashboard-title">Cash</div><div class="dashboard-value">₹<?= number_format($overallCash['Amt'],2); ?></div></div></div>
  <div class="col-md-3"><div class="dashboard-card"><span class="material-icons">qr_code_scanner</span><div class="dashboard-title">UPI/Online</div><div class="dashboard-value">₹<?= number_format($overallUPI['Amt'],2); ?></div></div></div>
</div>
<h6>🌐 Zone-wise (Overall)</h6>
<div class="row">
<?php foreach($zoneOverall as $z){
if($z['TotalAmt'] > 500){
?>
  <div class="col-md-3">
    <div class="dashboard-card">
      <span class="material-icons">domain</span>
      <div class="dashboard-title"><?= $z['Name']; ?></div>
      <div class="dashboard-value text-info">₹<?= number_format($z['TotalAmt'],2); ?></div>
    </div>
  </div>
<?php } } ?>
</div>

</div>
<?php include_once 'footer.php'; ?> </div> </div> </div> </div> <?php include_once 'footer_script.php'; ?>
</body>
</html>
