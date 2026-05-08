<?php
include 'config.php';
date_default_timezone_set("Asia/Kolkata");

// ---------------- FILTER ----------------
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');

// ---------------- STATS ----------------

// Total Attendance Days
$total = $conn->query("
    SELECT COUNT(*) total FROM (
        SELECT UserId, CreatedDate 
        FROM tbl_attendance 
        WHERE CreatedDate BETWEEN '$from' AND '$to'
        GROUP BY UserId, CreatedDate
    ) t
")->fetch_assoc()['total'];

// Punch In
$present = $conn->query("
    SELECT COUNT(DISTINCT UserId, CreatedDate) total 
    FROM tbl_attendance 
    WHERE Type=1 AND CreatedDate BETWEEN '$from' AND '$to'
")->fetch_assoc()['total'];

// Completed
$completed = $conn->query("
    SELECT COUNT(*) total FROM (
        SELECT UserId, CreatedDate 
        FROM tbl_attendance 
        WHERE CreatedDate BETWEEN '$from' AND '$to'
        GROUP BY UserId, CreatedDate 
        HAVING COUNT(DISTINCT Type)=2
    ) t
")->fetch_assoc()['total'];

// Half Day
$halfday = $conn->query("
    SELECT COUNT(*) total FROM (
        SELECT UserId, CreatedDate 
        FROM tbl_attendance 
        WHERE CreatedDate BETWEEN '$from' AND '$to'
        GROUP BY UserId, CreatedDate 
        HAVING COUNT(Type)=1
    ) t
")->fetch_assoc()['total'];

// Shift Data
$morning = $conn->query("
    SELECT COUNT(*) t FROM tbl_attendance 
    WHERE Type=1 AND CreatedDate BETWEEN '$from' AND '$to'
")->fetch_assoc()['t'];

$evening = $conn->query("
    SELECT COUNT(*) t FROM tbl_attendance 
    WHERE Type=2 AND CreatedDate BETWEEN '$from' AND '$to'
")->fetch_assoc()['t'];

// Chart Data
$monthData = [];
$res = $conn->query("
    SELECT DATE_FORMAT(CreatedDate,'%d') day, COUNT(DISTINCT UserId) total
    FROM tbl_attendance
    WHERE CreatedDate BETWEEN '$from' AND '$to'
    GROUP BY CreatedDate
    ORDER BY CreatedDate
");
while($r = $res->fetch_assoc()){
    $monthData[$r['day']] = $r['total'];
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Attendance Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
body{background:#f4f6f9;font-family:Inter,system-ui;}

.card{
    border-radius:18px;
    box-shadow:0 12px 30px rgba(0,0,0,.1);
    color:#fff;
}

.gradient-dark{background:linear-gradient(135deg,#2b2b2b,#434343);}
.gradient-green{background:linear-gradient(135deg,#20bf55,#01baef);}
.gradient-yellow{background:linear-gradient(135deg,#f7971e,#ffd200);}
.gradient-red{background:linear-gradient(135deg,#cb2d3e,#ef473a);}

.stat{font-size:36px;font-weight:700;}
.icon{font-size:32px;opacity:.85;}

.top-header{
    background:#f8fafc;
    padding:20px 24px;
    border-radius:20px;
    display:flex;
    justify-content:space-between;
    align-items:center;
    box-shadow:0 12px 30px rgba(0,0,0,.08);
    margin-bottom:25px;
}

.left{
    display:flex;
    align-items:center;
    gap:18px;
}

.home-btn{
    display:flex;
    align-items:center;
    gap:8px;
    background:#0b5d3b;
    color:#fff;
    padding:10px 18px;
    border-radius:12px;
    font-weight:600;
    text-decoration:none;
}

.title{
    display:flex;
    align-items:center;
    gap:12px;
}

.title i{font-size:28px;color:#2563eb;}

.title h2{
    margin:0;
    font-size:26px;
    font-weight:700;
    color:#2563eb;
}

.title small{color:#6b7280;}

.filter-form{
    display:flex;
    align-items:center;
    gap:10px;
    background:#fff;
    padding:12px 16px;
    border-radius:14px;
}

.filter-form input{
    padding:6px 10px;
    border:1px solid #ddd;
    border-radius:8px;
}

.btn-apply{
    background:#0b5d3b;
    color:#fff;
    border:none;
    padding:8px 16px;
    border-radius:10px;
    font-weight:600;
}

.btn-reset{
    border:1px solid #0b5d3b;
    padding:7px 14px;
    border-radius:10px;
    text-decoration:none;
    color:#0b5d3b;
}

.dropdown{position:relative;}

.btn-quick{
    background:#111827;
    color:#fff;
    padding:8px 14px;
    border-radius:10px;
    border:none;
}

.dropdown-menu{
    position:absolute;
    top:45px;
    right:0;
    background:#fff;
    box-shadow:0 10px 30px rgba(0,0,0,.15);
    border-radius:12px;
    display:none;
    min-width:170px;
    z-index:999;
}

.dropdown-menu a{
    display:block;
    padding:10px 14px;
    cursor:pointer;
}

.dropdown-menu a:hover{background:#f3f4f6;}
</style>
</head>

<body>
<div class="container-fluid p-4">

<!-- HEADER -->
<div class="top-header">
    <div class="left">
        <a href="dashboard.php" class="home-btn">
            <i class="bi bi-house-door-fill"></i> Home
        </a>

        <div class="title">
            <i class="bi bi-cup-hot-fill"></i>
            <div>
                <h2>Attendance Dashboard</h2>
                <small>Analytics • Attendance • Workforce</small>
            </div>
        </div>
    </div>

    <form class="filter-form">
        <label>From</label>
        <input type="date" name="from" value="<?=$from?>">
        <label>To</label>
        <input type="date" name="to" value="<?=$to?>">
        <button class="btn-apply">Apply</button>
        <a href="attendance-dashboard.php" class="btn-reset">Reset</a>

        <div class="dropdown">
            <button type="button" class="btn-quick" onclick="toggleQuickMenu(event)">
                Quick Range ▾
            </button>
            <div class="dropdown-menu" id="quickMenu">
                <a onclick="quickRange('today')">Today</a>
                <a onclick="quickRange('yesterday')">Yesterday</a>
                <a onclick="quickRange('7')">Last 7 Days</a>
                <a onclick="quickRange('month')">This Month</a>
            </div>
        </div>
    </form>
</div>

<!-- STATS -->
<div class="row g-4">
    <div class="col-md-3">
        <div class="card gradient-dark p-4">
            <div class="d-flex justify-content-between">
                <div><div class="stat"><?=$total?></div><small>Total Days</small></div>
                <i class="bi bi-calendar-check icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card gradient-green p-4">
            <div class="d-flex justify-content-between">
                <div><div class="stat"><?=$present?></div><small>Punch In</small></div>
                <i class="bi bi-box-arrow-in-right icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card gradient-yellow p-4">
            <div class="d-flex justify-content-between">
                <div><div class="stat"><?=$completed?></div><small>Completed</small></div>
                <i class="bi bi-check-circle icon"></i>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card gradient-red p-4">
            <div class="d-flex justify-content-between">
                <div><div class="stat"><?=$halfday?></div><small>Half Day</small></div>
                <i class="bi bi-clock-history icon"></i>
            </div>
        </div>
    </div>
</div>

<!-- CHARTS -->
<div class="row mt-4">
    <div class="col-md-6">
        <div class="card p-4 text-dark">
            <h6>Morning vs Evening</h6>
            <canvas id="shiftChart"></canvas>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card p-4 text-dark">
            <h6>Attendance Trend</h6>
            <canvas id="monthChart"></canvas>
        </div>
    </div>
</div>

</div>

<script>
function toggleQuickMenu(e){
    e.stopPropagation();
    const m=document.getElementById('quickMenu');
    m.style.display = m.style.display==='block'?'none':'block';
}

document.addEventListener('click',()=>{
    const m=document.getElementById('quickMenu');
    if(m) m.style.display='none';
});

function quickRange(v){
    let f=new Date(),t=new Date();
    if(v==='yesterday'){f.setDate(f.getDate()-1);t=f;}
    if(v==='7'){f.setDate(f.getDate()-6);}
    if(v==='month'){f=new Date(f.getFullYear(),f.getMonth(),1);}
    location.href=`?from=${f.toISOString().slice(0,10)}&to=${t.toISOString().slice(0,10)}`;
}

new Chart(shiftChart,{
    type:'doughnut',
    data:{labels:['Punch In','Punch Out'],
    datasets:[{data:[<?=$morning?>,<?=$evening?>],backgroundColor:['#0d6efd','#198754']}]}
});

new Chart(monthChart,{
    type:'bar',
    data:{labels:<?=json_encode(array_keys($monthData))?>,
    datasets:[{label:'Employees',data:<?=json_encode(array_values($monthData))?>,backgroundColor:'#0dcaf0'}]}
});
</script>
</body>
</html>
