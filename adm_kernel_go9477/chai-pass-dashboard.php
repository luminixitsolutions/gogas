<?php
include 'config.php';

/* ================= DATE FILTER ================= */
$fromDate = $_GET['from'] ?? date('Y-01-01');
$toDate   = $_GET['to']   ?? date('Y-m-d');

$dateCond = " BETWEEN '$fromDate' AND '$toDate' ";

/* ================= KPI ================= */
$totalPass = $conn->query("SELECT COUNT(*) t FROM tbl_chai_pass")->fetch_assoc()['t'];
$active    = $conn->query("SELECT COUNT(*) t FROM tbl_chai_pass WHERE Status='Active'")->fetch_assoc()['t'];
$pending   = $conn->query("SELECT COUNT(*) t FROM tbl_chai_pass WHERE Status='Pending'")->fetch_assoc()['t'];
$expired   = $conn->query("SELECT COUNT(*) t FROM tbl_chai_pass WHERE Status='Expired'")->fetch_assoc()['t'];

$totalOrders = $conn->query("
    SELECT COUNT(*) t 
    FROM tbl_chai_pass_orders 
    WHERE OrderDate $dateCond
")->fetch_assoc()['t'];

/* ================= DAILY USAGE + ACTIVE PASSES ================= */
/*$lineL = [];
$orderV = [];
$activeV = [];

$r = $conn->query("
SELECT d.dt,
       IFNULL(o.orders,0) orders,
       IFNULL(a.active,0) active
FROM (
    SELECT DISTINCT OrderDate dt
    FROM tbl_chai_pass_orders
    WHERE OrderDate $dateCond
) d
LEFT JOIN (
    SELECT OrderDate, COUNT(*) orders
    FROM tbl_chai_pass_orders
    WHERE OrderDate $dateCond
    GROUP BY OrderDate
) o ON o.OrderDate = d.dt
LEFT JOIN (
    SELECT DATE(CreatedAt) dt, COUNT(*) active
    FROM tbl_chai_pass
    WHERE Status='Active'
    GROUP BY DATE(CreatedAt)
) a ON a.dt = d.dt
ORDER BY d.dt
");

while ($x = $r->fetch_assoc()) {
    $lineL[]   = $x['dt'];
    $orderV[]  = (int)$x['orders'];
    $activeV[] = (int)$x['active'];
}

if (!$lineL) {
    $lineL   = [date('Y-m-d')];
    $orderV  = [0];
    $activeV = [0];
}*/


/* ================= DAILY CHAI ORDERS ================= */
$orderLabels = [];
$orderValues = [];

$r = $conn->query("
    SELECT OrderDate, COUNT(*) c
    FROM tbl_chai_pass_orders
    WHERE OrderDate $dateCond
    GROUP BY OrderDate
    ORDER BY OrderDate
");

while ($x = $r->fetch_assoc()) {
    $orderLabels[] = $x['OrderDate'];
    $orderValues[] = (int)$x['c'];
}

if (!$orderLabels) {
    $orderLabels = [date('Y-m-d')];
    $orderValues = [0];
}

/* ================= DAILY ACTIVE PASSES ================= */
$activeLabels = [];
$activeValues = [];

$r = $conn->query("
    SELECT DATE(CreatedAt) d, COUNT(*) c
    FROM tbl_chai_pass
    WHERE Status='Active'
      AND DATE(CreatedAt) $dateCond
    GROUP BY DATE(CreatedAt)
    ORDER BY d
");

while ($x = $r->fetch_assoc()) {
    $activeLabels[] = $x['d'];
    $activeValues[] = (int)$x['c'];
}

if (!$activeLabels) {
    $activeLabels = [date('Y-m-d')];
    $activeValues = [0];
}


/* ================= PASS STATUS ================= */
$pieL = $pieV = [];
$r = $conn->query("SELECT Status, COUNT(*) c FROM tbl_chai_pass GROUP BY Status");
while ($x = $r->fetch_assoc()) {
    $pieL[] = $x['Status'];
    $pieV[] = (int)$x['c'];
}

/* ================= TOP 10 FRANCHISE ================= */
$frL = $frV = [];
$r = $conn->query("
    SELECT FrId, COUNT(*) c
    FROM tbl_chai_pass_orders
    WHERE OrderDate $dateCond
    GROUP BY FrId
    ORDER BY c DESC
    LIMIT 10
");
while ($x = $r->fetch_assoc()) {
    $frL[] = 'Fr-' . $x['FrId'];
    $frV[] = (int)$x['c'];
}

/* ================= MONTHLY REVENUE (CURRENT YEAR) ================= */
$monthL = $monthV = [];

$r = $conn->query("
SELECT 
    DATE_FORMAT(m.month,'%b') m,
    IFNULL(COUNT(o.id)*20,0) amt
FROM
(
    SELECT DATE_ADD(DATE_FORMAT(CURDATE(),'%Y-01-01'), INTERVAL n MONTH) month
    FROM (
        SELECT 0 n UNION SELECT 1 UNION SELECT 2 UNION SELECT 3 UNION SELECT 4 UNION SELECT 5
        UNION SELECT 6 UNION SELECT 7 UNION SELECT 8 UNION SELECT 9 UNION SELECT 10 UNION SELECT 11
    ) t
) m
LEFT JOIN tbl_chai_pass_orders o
    ON DATE_FORMAT(o.OrderDate,'%Y-%m') = DATE_FORMAT(m.month,'%Y-%m')
    AND o.OrderDate $dateCond
GROUP BY m.month
ORDER BY m.month
");

while ($x = $r->fetch_assoc()) {
    $monthL[] = $x['m'];
    $monthV[] = (int)$x['amt'];
}

/* ================= EXPIRING PASSES ================= */
$expiring = $conn->query("
    SELECT Name, PassNo, EndDate
    FROM tbl_chai_pass
    WHERE Status='Active'
    AND EndDate BETWEEN CURDATE() AND DATE_ADD(CURDATE(), INTERVAL 7 DAY)
");

/* ================= MAP USERS ================= */
$mapUsers = $conn->query("
    SELECT Name, latitude, longitude, Status
    FROM tbl_chai_pass
    WHERE latitude IS NOT NULL AND latitude!=''
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Chai Pass Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&display=swap" rel="stylesheet">

<style>
:root{
    --chai:#6F4E37;
    --dark:#1f2937;
}

body{
    background:linear-gradient(135deg,#eef2ff,#f8fafc);
    font-family:Inter;
}

.card{
    border-radius:22px;
    border:none;
    box-shadow:0 15px 40px rgba(0,0,0,.08);
    transition:.35s;
}

.card:hover{
    transform:translateY(-6px);
    box-shadow:0 25px 60px rgba(0,0,0,.12);
}

/* KPI */
.kpi{
    color:#fff;
    padding:26px;
    min-height:135px;
    position:relative;
    overflow:hidden;
}

.kpi i{
    position:absolute;
    right:20px;
    bottom:15px;
    font-size:52px;
    opacity:.25;
}

.kpi h6{
    font-weight:600;
    opacity:.9;
}

.kpi h2{
    font-size:36px;
    font-weight:800;
}

/* Gradients */
.bg-dark{background:linear-gradient(135deg,#232526,#414345)!important}
.bg-success{background:linear-gradient(135deg,#11998e,#38ef7d)!important}
.bg-warning{background:linear-gradient(135deg,#f7971e,#ffd200)!important}
.bg-danger{background:linear-gradient(135deg,#cb2d3e,#ef473a)!important}
.bg-primary{background:linear-gradient(135deg,#396afc,#2948ff)!important}

/* Section headers */
.section-title{
    font-weight:800;
    letter-spacing:.3px;
    color:#111827;
    margin-bottom:12px;
}

/* Table */
.table{
    border-radius:16px;
    overflow:hidden;
}

.table thead{
    background:#f1f5f9;
}

.table td,.table th{
    vertical-align:middle;
}

.warning-row{
    background:#fff7ed;
}

/* Chart canvas spacing */
.chart-box{
    height:420px;
}

.dashboard-header{
    background:#f8fbff;
    padding:20px 24px;
    border-radius:20px;
    box-shadow:0 10px 30px rgba(0,0,0,.06);
    margin-bottom:24px;
}

.dashboard-title{
    font-size:28px;
    font-weight:800;
    color:#0d5efd;
    display:flex;
    align-items:center;
    gap:10px;
}

.dashboard-subtitle{
    color:#6b7280;
    font-size:14px;
    margin-left:38px;
}

.home-btn{
    background:#0b5d3b;
    color:#fff;
    border-radius:12px;
    padding:10px 16px;
    display:flex;
    align-items:center;
    gap:8px;
    font-weight:600;
    text-decoration:none;
}

.filter-box{
    background:#fff;
    padding:14px 16px;
    border-radius:14px;
    display:flex;
    align-items:center;
    gap:12px;
    box-shadow:0 8px 25px rgba(0,0,0,.08);
}

.filter-box input{
    border:1px solid #e5e7eb;
    border-radius:8px;
    padding:6px 10px;
}

.btn-apply{
    background:#0b5d3b;
    color:#fff;
    border-radius:8px;
    padding:6px 14px;
    border:none;
    font-weight:600;
}

.btn-reset{
    background:#fff;
    border:1px solid #6b7280;
    color:#6b7280;
    border-radius:8px;
    padding:6px 14px;
}

.quick-range{
    position:relative;
}

.quick-range-menu{
    position:absolute;
    top:42px;
    right:0;
    background:#fff;
    border-radius:12px;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
    display:none;
    min-width:160px;
    z-index:10;
}

.quick-range-menu a{
    display:block;
    padding:10px 14px;
    text-decoration:none;
    color:#111827;
}

.quick-range-menu a:hover{
    background:#f3f4f6;
}

</style>

</head>

<body class="p-4">

<!-- HEADER -->
<div class="dashboard-header d-flex justify-content-between align-items-center flex-wrap gap-3">

<div class="d-flex align-items-center gap-3">
    <a href="dashboard.php" class="home-btn">
        <i class="bi bi-house-fill"></i> Home
    </a>
    <div>
        <div class="dashboard-title">
            <i class="bi bi-cup-hot-fill"></i> Chai Pass Dashboard
        </div>
        <div class="dashboard-subtitle">Analytics • Usage • Revenue</div>
    </div>
</div>

<form method="get" class="filter-box">
    <label>From</label>
    <input type="date" name="from" value="<?= $fromDate ?>">

    <label>To</label>
    <input type="date" name="to" value="<?= $toDate ?>">

    <button class="btn-apply" type="submit">Apply</button>
    <a href="dashboard.php" class="btn-reset">Reset</a>

    <div class="quick-range">
        <button type="button" class="btn btn-dark btn-sm" onclick="toggleRange()">Quick Range ▾</button>
        <div class="quick-range-menu" id="rangeMenu">
            <a onclick="setRange('today')">Today</a>
            <a onclick="setRange('yesterday')">Yesterday</a>
            <a onclick="setRange('7days')">Last 7 Days</a>
            <a onclick="setRange('month')">This Month</a>
        </div>
    </div>
</form>
</div>

<!-- REST OF YOUR HTML (KPI / Charts / Map) REMAINS SAME -->
<!-- JS BELOW -->

<script>
function toggleRange(){
    document.getElementById('rangeMenu').style.display =
        document.getElementById('rangeMenu').style.display === 'block' ? 'none' : 'block';
}

function setRange(type){
    let f=document.querySelector('[name=from]');
    let t=document.querySelector('[name=to]');
    let d=new Date();

    if(type==='today'){
        f.value=t.value=d.toISOString().split('T')[0];
    }
    if(type==='yesterday'){
        d.setDate(d.getDate()-1);
        f.value=t.value=d.toISOString().split('T')[0];
    }
    if(type==='7days'){
        let d2=new Date(); d2.setDate(d2.getDate()-6);
        f.value=d2.toISOString().split('T')[0];
        t.value=new Date().toISOString().split('T')[0];
    }
    if(type==='month'){
        f.value=new Date(d.getFullYear(),d.getMonth(),1).toISOString().split('T')[0];
        t.value=new Date().toISOString().split('T')[0];
    }
    document.querySelector('.filter-box').submit();
}
</script>

<div class="container-fluid">

<!-- KPI -->
<div class="row g-4">
<div class="col-md-2">
<div class="card kpi bg-dark">
<i class="bi bi-ticket-perforated"></i>
<h6>Total Pass</h6><h2><?= $totalPass ?></h2>
</div>
</div>

<div class="col-md-2">
<div class="card kpi bg-success">
<i class="bi bi-check-circle"></i>
<h6>Active</h6><h2><?= $active ?></h2>
</div>
</div>

<div class="col-md-2">
<div class="card kpi bg-warning">
<i class="bi bi-hourglass-split"></i>
<h6>Pending</h6><h2><?= $pending ?></h2>
</div>
</div>

<div class="col-md-2">
<div class="card kpi bg-danger">
<i class="bi bi-x-circle"></i>
<h6>Expired</h6><h2><?= $expired ?></h2>
</div>
</div>

<div class="col-md-2">
<div class="card kpi bg-primary">
<i class="bi bi-cup-hot"></i>
<h6>Total Orders</h6><h2><?= $totalOrders ?></h2>
</div>
</div>
</div>

<div class="row mt-4">

<!-- DAILY ORDERS -->
<div class="col-md-6">
<div class="card p-4 h-100">
<h5 class="section-title">☕ Daily Chai Orders</h5>
<div class="chart-box">
<canvas id="dailyOrdersChart"></canvas>
</div>
</div>
</div>

<!-- DAILY ACTIVE PASSES -->
<div class="col-md-6">
<div class="card p-4 h-100">
<h5 class="section-title">🟢 Daily Active Chai Passes</h5>
<div class="chart-box">
<canvas id="dailyActiveChart"></canvas>
</div>
</div>
</div>

</div>


<!-- DAILY + STATUS -->
<div class="row mt-4">
<!--<div class="col-md-8">
<div class="card p-4 h-100">
<h5 class="section-title">☕ Daily Chai Usage</h5>
<div class="chart-box">
<canvas id="lineChart"></canvas>
</div>
</div>
</div>-->


<div class="col-md-4">
<div class="card p-4 h-100">
<h5 class="section-title">📊 Pass Status</h5>
<canvas id="pieChart"></canvas>
</div>
</div>

<div class="col-md-4">
<div class="card p-4">
<h5 class="section-title">🏪 Top 10 Franchise Orders</h5>
<canvas id="barChart"></canvas>
</div>
</div>


<div class="col-md-4">
<div class="card p-4">
<h5 class="section-title">💰 Monthly Revenue (₹)</h5>
<canvas id="monthChart"></canvas>
</div>
</div>

</div>

<!-- FRANCHISE + REVENUE -->
<div class="row mt-4">


</div>

<!-- EXPIRY -->
<div class="card mt-4 p-4">
<h5 class="section-title">⚠ Expiring in Next 7 Days</h5>
<table class="table table-hover">
<thead>
<tr><th>Name</th><th>Pass No</th><th>End Date</th></tr>
</thead>
<tbody>
<?php while($x=$expiring->fetch_assoc()){ ?>
<tr class="warning-row">
<td><?= $x['Name'] ?></td>
<td><?= $x['PassNo'] ?></td>
<td><strong><?= $x['EndDate'] ?></strong></td>
</tr>
<?php } ?>
</tbody>
</table>
</div>


<!-- MAP -->
<div class="card mt-4 p-4">
<h5 class="section-title">📍 Chai Pass Users Map</h5>
<div id="map" style="height:420px;border-radius:18px;"></div>
</div>


</div>

<script>
function toggleRange(){
    let menu = document.getElementById('rangeMenu');
    menu.style.display = (menu.style.display === 'block') ? 'none' : 'block';
}
/* DAILY CHAI ORDERS */
new Chart(document.getElementById('dailyOrdersChart'),{
type:'line',
data:{
    labels:<?=json_encode($orderLabels)?>,
    datasets:[{
        label:'Orders',
        data:<?=json_encode($orderValues)?>,
        borderColor:'#6F4E37',
        backgroundColor:'rgba(111,78,55,.25)',
        fill:true,
        tension:.4,
        pointRadius:4
    }]
},
options:{
    maintainAspectRatio:false,
    plugins:{legend:{display:false}},
    scales:{y:{beginAtZero:true}}
}
});

/* DAILY ACTIVE PASSES */
new Chart(document.getElementById('dailyActiveChart'),{
type:'line',
data:{
    labels:<?=json_encode($activeLabels)?>,
    datasets:[{
        label:'Active Passes',
        data:<?=json_encode($activeValues)?>,
        borderColor:'#16a34a',
        backgroundColor:'rgba(22,163,74,.2)',
        fill:true,
        tension:.4,
        pointRadius:4
    }]
},
options:{
    maintainAspectRatio:false,
    plugins:{legend:{display:false}},
    scales:{y:{beginAtZero:true}}
}
});

new Chart(document.getElementById('pieChart'),{
type:'doughnut',
data:{labels:<?=json_encode($pieL)?>,datasets:[{data:<?=json_encode($pieV)?>}]}
});

new Chart(document.getElementById('barChart'),{
type:'bar',
data:{labels:<?=json_encode($frL)?>,datasets:[{data:<?=json_encode($frV)?>,backgroundColor:'#396afc',borderRadius:8,barThickness:30}]},
options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
});

new Chart(document.getElementById('monthChart'),{
type:'bar',
data:{labels:<?=json_encode($monthL)?>,datasets:[{data:<?=json_encode($monthV)?>,backgroundColor:'#1d976c'}]},
options:{plugins:{legend:{display:false}},scales:{y:{beginAtZero:true}}}
});
</script>

<script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADZAncocVsQMiK8ebIDhli29nk5GWWydk"></script>
<script>
var gmap=new google.maps.Map(document.getElementById('map'),{zoom:5,center:{lat:20.5937,lng:78.9629}});
<?php while($m=$mapUsers->fetch_assoc()){ ?>
new google.maps.Marker({
position:{lat:<?= $m['latitude'] ?>,lng:<?= $m['longitude'] ?>},
map:gmap,
title:"<?= $m['Name'] ?> (<?= $m['Status'] ?>)"
});
<?php } ?>
</script>

</body>
</html>
