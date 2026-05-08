<?php
session_start();
include 'config.php';
date_default_timezone_set("Asia/Kolkata");

// ---------------- FILTER ----------------
$from = $_GET['from'] ?? date('Y-m-01');
$to   = $_GET['to'] ?? date('Y-m-d');
$frId = $_GET['id'] ?? 0;  // pump/division id for drill-down (like pump-emp-dashboard)
$today = date('Y-m-d');

// ---------------- TOP STATS: Total Pump | Total Emp | Division-wise emp ----------------

// Total Pump (franchise/pump accounts - Roll 9,22,23)
$totalPump = 0;
$r = $conn->query("SELECT COUNT(*) as cnt FROM tbl_users WHERE Roll IN(9,22,23) AND Status=1");
if ($r) $totalPump = (int)($r->fetch_assoc()['cnt'] ?? 0);

// Total Employees (all divisions)
$totalEmp = 0;
$sqlTotalEmp = "SELECT COUNT(*) as cnt FROM tbl_users 
WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1";
$totalEmp = (int)(getRecord($sqlTotalEmp)['cnt'] ?? 0);

// Division-wise employee count: division from tbl_zone (zone = division)
$divisionWiseEmp = [];
$sqlDiv = "SELECT u.ZoneId, p.Name as division_name, COUNT(u.id) as cnt 
FROM tbl_users u 
LEFT JOIN tbl_zone p ON p.id = u.ZoneId 
WHERE u.Roll NOT IN(1,5,55,9,22,23,63,3) AND u.OtherEmp=0 AND u.Status=1 
AND u.ZoneId IS NOT NULL AND u.ZoneId != '' AND u.ZoneId != '0' 
GROUP BY u.ZoneId, p.Name ORDER BY p.Name";
$resDiv = $conn->query($sqlDiv);
if ($resDiv) {
    while ($row = $resDiv->fetch_assoc()) {
        $divisionWiseEmp[] = [
            'name' => trim($row['division_name'] ?? '') ?: ('Zone #' . $row['ZoneId']),
            'id' => $row['ZoneId'],
            'count' => (int)$row['cnt']
        ];
    }
}

// ---------------- PUMP-EMP DASHBOARD VALUES (by pump when id set, else all) ----------------
$pumpFilter = $frId ? " AND UnderFrId='$frId' " : "";
$pumpFilterAtt = $frId ? " AND PumpId='$frId' " : "";

// Total Employees (for selected pump or all)
$sqlTotalEmpPump = "SELECT COUNT(*) as cnt FROM tbl_users 
WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1 $pumpFilter";
$totalEmpCard = (int)(getRecord($sqlTotalEmpPump)['cnt'] ?? 0);

// Pump Employees
$sqlPumpEmp = "SELECT COUNT(*) as cnt FROM tbl_users WHERE Status=1 $pumpFilter";
$pumpEmp = (int)(getRecord($sqlPumpEmp)['cnt'] ?? 0);

// Contract Employees
$sqlContractEmp = "SELECT COUNT(DISTINCT EmpId) as cnt FROM tbl_attendance 
WHERE UserId = 0 AND EmpId IS NOT NULL AND EmpId != '' $pumpFilterAtt";
$contractEmp = (int)(getRecord($sqlContractEmp)['cnt'] ?? 0);

// Today Check In / Break In / Break Out / Check Out (support attendance_type if column exists)
$todayCheckIn = $todayBreakIn = $todayBreakOut = $todayCheckOut = 0;
$checkCol = $conn->query("SHOW COLUMNS FROM tbl_attendance LIKE 'attendance_type'");
if ($checkCol && $checkCol->num_rows > 0) {
    $sqlCheckIn = "SELECT COUNT(*) as cnt FROM tbl_attendance WHERE CreatedDate='$today' AND attendance_type='CHECK_IN' $pumpFilterAtt";
    $sqlBreakIn = "SELECT COUNT(*) as cnt FROM tbl_attendance WHERE CreatedDate='$today' AND attendance_type='BREAK_IN' $pumpFilterAtt";
    $sqlBreakOut = "SELECT COUNT(*) as cnt FROM tbl_attendance WHERE CreatedDate='$today' AND attendance_type='BREAK_OUT' $pumpFilterAtt";
    $sqlCheckOut = "SELECT COUNT(*) as cnt FROM tbl_attendance WHERE CreatedDate='$today' AND attendance_type='CHECK_OUT' $pumpFilterAtt";
    $todayCheckIn = (int)(getRecord($sqlCheckIn)['cnt'] ?? 0);
    $todayBreakIn = (int)(getRecord($sqlBreakIn)['cnt'] ?? 0);
    $todayBreakOut = (int)(getRecord($sqlBreakOut)['cnt'] ?? 0);
    $todayCheckOut = (int)(getRecord($sqlCheckOut)['cnt'] ?? 0);
}

// ---------------- LEGACY ATTENDANCE STATS (date range) ----------------
$total = $present = $completed = $halfday = $morning = $evening = 0;
$monthData = [];
$hasType = $conn->query("SHOW COLUMNS FROM tbl_attendance LIKE 'Type'");
if ($hasType && $hasType->num_rows > 0) {
    $total = (int)($conn->query("
        SELECT COUNT(*) total FROM (
            SELECT UserId, CreatedDate FROM tbl_attendance 
            WHERE CreatedDate BETWEEN '$from' AND '$to'
            GROUP BY UserId, CreatedDate
        ) t
    ")->fetch_assoc()['total'] ?? 0);
    $present = (int)($conn->query("
        SELECT COUNT(DISTINCT UserId, CreatedDate) total FROM tbl_attendance 
        WHERE Type=1 AND CreatedDate BETWEEN '$from' AND '$to'
    ")->fetch_assoc()['total'] ?? 0);
    $completed = (int)($conn->query("
        SELECT COUNT(*) total FROM (
            SELECT UserId, CreatedDate FROM tbl_attendance 
            WHERE CreatedDate BETWEEN '$from' AND '$to'
            GROUP BY UserId, CreatedDate HAVING COUNT(DISTINCT Type)=2
        ) t
    ")->fetch_assoc()['total'] ?? 0);
    $halfday = (int)($conn->query("
        SELECT COUNT(*) total FROM (
            SELECT UserId, CreatedDate FROM tbl_attendance 
            WHERE CreatedDate BETWEEN '$from' AND '$to'
            GROUP BY UserId, CreatedDate HAVING COUNT(Type)=1
        ) t
    ")->fetch_assoc()['total'] ?? 0);
    $morning = (int)($conn->query("SELECT COUNT(*) t FROM tbl_attendance WHERE Type=1 AND CreatedDate BETWEEN '$from' AND '$to'")->fetch_assoc()['t'] ?? 0);
    $evening = (int)($conn->query("SELECT COUNT(*) t FROM tbl_attendance WHERE Type=2 AND CreatedDate BETWEEN '$from' AND '$to'")->fetch_assoc()['t'] ?? 0);
    $res = $conn->query("
        SELECT DATE_FORMAT(CreatedDate,'%d') day, COUNT(DISTINCT UserId) total
        FROM tbl_attendance WHERE CreatedDate BETWEEN '$from' AND '$to'
        GROUP BY CreatedDate ORDER BY CreatedDate
    ");
    if ($res) while ($r = $res->fetch_assoc()) { $monthData[$r['day']] = $r['total']; }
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

<!-- TOP STATS: Total Pump | Total Emp | Division-wise blocks (same row) -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card gradient-dark p-4">
            <div class="d-flex justify-content-between">
                <div><div class="stat"><?= $totalPump ?></div><small>Total Pump</small></div>
                <i class="bi bi-building icon"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card gradient-green p-4">
            <div class="d-flex justify-content-between">
                <div><div class="stat"><?= $totalEmp ?></div><small>Total Emp</small></div>
                <i class="bi bi-people icon"></i>
            </div>
        </div>
    </div>
    <?php
    $divGradients = ['gradient-dark', 'gradient-green', 'gradient-yellow', 'gradient-red'];
    $divI = 0;
    foreach ($divisionWiseEmp as $d):
        $gClass = $divGradients[$divI % count($divGradients)];
        $divI++;
    ?>
    <div class="col-6 col-md-4 col-lg-3">
        <a href="attendance-dashboard.php?zone_id=<?= (int)$d['id'] ?>&from=<?= htmlspecialchars($from) ?>&to=<?= htmlspecialchars($to) ?>" class="text-decoration-none">
            <div class="card <?= $gClass ?> p-4">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat"><?= (int)$d['count'] ?></div>
                        <small class="text-white-50"><?= htmlspecialchars($d['name']) ?></small>
                    </div>
                    <i class="bi bi-diagram-3 icon"></i>
                </div>
            </div>
        </a>
    </div>
    <?php endforeach; ?>
    <?php if (empty($divisionWiseEmp)): ?>
    <div class="col-12">
        <div class="card p-4 text-muted" style="border-radius:18px; border:1px dashed #dee2e6;">No divisions</div>
    </div>
    <?php endif; ?>
</div>

<!-- Pump selector: view values for a specific pump (like pump-emp-dashboard) -->
<?php
$pumpList = [];
$r = $conn->query("SELECT id, ShopName FROM tbl_users WHERE Roll IN(5) AND Status=1 ORDER BY ShopName");
if ($r) while ($row = $r->fetch_assoc()) { $pumpList[] = $row; }
?>
<div class="mb-3 d-flex align-items-center gap-2 flex-wrap">
    <label class="mb-0 fw-bold">View by Pump:</label>
    <input type="text" id="pumpSearch" class="form-control form-control-sm" placeholder="Search pump..." style="width:180px;" autocomplete="off">
    <select id="pumpSelect" class="form-select form-select-sm" style="width:auto; max-width:280px;" onchange="if(this.value) location.href='attendance-dashboard.php?id='+this.value+'&from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>';">
        <option value="">All Pumps</option>
        <?php foreach ($pumpList as $p): ?>
        <option value="<?= (int)$p['id'] ?>" <?= ($frId && $frId == $p['id']) ? 'selected' : '' ?>><?= htmlspecialchars($p['ShopName']) ?> (<?= $p['id'] ?>)</option>
        <?php endforeach; ?>
    </select>
    <?php if ($frId): ?>
    <a href="attendance-dashboard.php?from=<?= urlencode($from) ?>&to=<?= urlencode($to) ?>" class="btn btn-sm btn-outline-secondary">Clear pump filter</a>
    <?php endif; ?>
</div>
<script>
(function(){
    var search = document.getElementById('pumpSearch');
    var select = document.getElementById('pumpSelect');
    if (!search || !select) return;
    var opts = select.querySelectorAll('option');
    search.addEventListener('input', function(){
        var q = (this.value || '').trim().toLowerCase();
        opts.forEach(function(opt){
            if (opt.value === '') { opt.style.display = ''; return; }
            opt.style.display = (q === '' || (opt.textContent || '').toLowerCase().indexOf(q) !== -1) ? '' : 'none';
        });
    });
})();
</script>

<!-- PUMP-EMP DASHBOARD CARDS (same as pump-emp-dashboard.php) -->
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <a href="<?= $frId ? 'employee_list.php?type=all&frId='.$frId : '#' ?>" class="text-decoration-none text-dark">
            <div class="card dashboard-card p-4 text-center" style="border-radius:18px; box-shadow:0 8px 20px rgba(0,0,0,.08);">
                <div class="icon-circle bg-blue mb-2" style="width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;background:linear-gradient(135deg,#5b8cff,#7aa8ff);color:#fff;"><i class="bi bi-people"></i></div>
                <div class="stat-title text-muted">Total Employees</div>
                <div class="stat-number text-primary"><?= $totalEmpCard ?></div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= $frId ? 'employee_list.php?type=pump&frId='.$frId : '#' ?>" class="text-decoration-none text-dark">
            <div class="card dashboard-card p-4 text-center" style="border-radius:18px; box-shadow:0 8px 20px rgba(0,0,0,.08);">
                <div class="icon-circle bg-green mb-2" style="width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;background:linear-gradient(135deg,#1cc88a,#5dd8a6);color:#fff;"><i class="bi bi-person-badge"></i></div>
                <div class="stat-title text-muted">Pump Employees</div>
                <div class="stat-number text-success"><?= $pumpEmp ?></div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= $frId ? 'contract_emp_list.php?frId='.$frId : '#' ?>" class="text-decoration-none text-dark">
            <div class="card dashboard-card p-4 text-center" style="border-radius:18px; box-shadow:0 8px 20px rgba(0,0,0,.08);">
                <div class="icon-circle bg-orange mb-2" style="width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;background:linear-gradient(135deg,#f6c23e,#ffd76b);color:#fff;"><i class="bi bi-person-gear"></i></div>
                <div class="stat-title text-muted">Contract Employees</div>
                <div class="stat-number text-warning"><?= $contractEmp ?></div>
            </div>
        </a>
    </div>
    <div class="col-md-3">
        <a href="<?= $frId ? 'attendance_list.php?date='.date('Y-m-d').'&type=CHECK_IN&frId='.$frId : '#' ?>" class="text-decoration-none text-dark">
            <div class="card dashboard-card p-4 text-center" style="border-radius:18px; box-shadow:0 8px 20px rgba(0,0,0,.08);">
                <div class="icon-circle bg-purple mb-2" style="width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;background:linear-gradient(135deg,#8e44ad,#b784e6);color:#fff;"><i class="bi bi-box-arrow-in-right"></i></div>
                <div class="stat-title text-muted">Today Check-In</div>
                <div class="stat-number text-info"><?= $todayCheckIn ?></div>
            </div>
        </a>
    </div>
</div>
<div class="row g-4 mb-4">
    <div class="col-md-4">
        <a href="<?= $frId ? 'attendance_list.php?date='.date('Y-m-d').'&type=BREAK_IN&frId='.$frId : '#' ?>" class="text-decoration-none text-dark">
            <div class="card dashboard-card p-4 text-center" style="border-radius:18px; box-shadow:0 8px 20px rgba(0,0,0,.08);">
                <div class="icon-circle bg-teal mb-2" style="width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;background:linear-gradient(135deg,#36b9cc,#6dd5ed);color:#fff;"><i class="bi bi-cup-hot"></i></div>
                <div class="stat-title text-muted">Today Break-In</div>
                <div class="stat-number"><?= $todayBreakIn ?></div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?= $frId ? 'attendance_list.php?date='.date('Y-m-d').'&type=BREAK_OUT&frId='.$frId : '#' ?>" class="text-decoration-none text-dark">
            <div class="card dashboard-card p-4 text-center" style="border-radius:18px; box-shadow:0 8px 20px rgba(0,0,0,.08);">
                <div class="icon-circle bg-red mb-2" style="width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;background:linear-gradient(135deg,#e74a3b,#ff7b6b);color:#fff;"><i class="bi bi-box-arrow-right"></i></div>
                <div class="stat-title text-muted">Today Break-Out</div>
                <div class="stat-number text-danger"><?= $todayBreakOut ?></div>
            </div>
        </a>
    </div>
    <div class="col-md-4">
        <a href="<?= $frId ? 'attendance_list.php?date='.date('Y-m-d').'&type=CHECK_OUT&frId='.$frId : '#' ?>" class="text-decoration-none text-dark">
            <div class="card dashboard-card p-4 text-center" style="border-radius:18px; box-shadow:0 8px 20px rgba(0,0,0,.08);">
                <div class="icon-circle bg-blue mb-2" style="width:50px;height:50px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto;background:linear-gradient(135deg,#5b8cff,#7aa8ff);color:#fff;"><i class="bi bi-box-arrow-left"></i></div>
                <div class="stat-title text-muted">Today Check-Out</div>
                <div class="stat-number text-secondary"><?= $todayCheckOut ?></div>
            </div>
        </a>
    </div>
</div>

<!-- Today's Attendance Activity Chart (same as pump-emp-dashboard) -->
<div class="card p-4 text-dark mb-4" style="border-radius:18px; box-shadow:0 12px 30px rgba(0,0,0,.1);">
    <h6 class="mb-3">Today's Attendance Activity</h6>
    <canvas id="attendanceChart" height="100"></canvas>
</div>

<!-- LEGACY STATS (date range) -->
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

// Today's Attendance Activity (same as pump-emp-dashboard)
const attendanceChartEl = document.getElementById('attendanceChart');
if (attendanceChartEl) {
    new Chart(attendanceChartEl, {
        type: 'bar',
        data: {
            labels: ['Check-In', 'Break-In', 'Break-Out', 'Check-Out'],
            datasets: [{
                label: 'Employee Count',
                data: [<?= $todayCheckIn ?>, <?= $todayBreakIn ?>, <?= $todayBreakOut ?>, <?= $todayCheckOut ?>],
                borderRadius: 8,
                backgroundColor: ['#4e73df', '#1cc88a', '#f6c23e', '#e74a3b']
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { precision: 0 } }
            }
        }
    });
}
</script>
</body>
</html>
