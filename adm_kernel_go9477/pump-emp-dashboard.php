<?php 
session_start();
include_once 'config.php';
//include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Customers";
$Page = "View-Customers";

/*$sql = "SELECT * FROM `tbl_users` WHERE Roll IN(5) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "F".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}*/

?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | View Customer Account List</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

 <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


<div class="layout-container">



<?php
$frId = $_GET['id'] ?? 0;
$today = date('Y-m-d');

/* ================= EMPLOYEE COUNTS ================= */

// Total Employees
$sqlTotalEmp = "SELECT COUNT(*) as cnt FROM tbl_users 
WHERE Roll NOT IN(1,5,55,9,22,23,63,3) 
AND OtherEmp=0 AND Status=1 AND UnderFrId='$frId'";
$totalEmp = getRecord($sqlTotalEmp)['cnt'] ?? 0;

// Pump Employees
$sqlPumpEmp = "SELECT COUNT(*) as cnt FROM tbl_users 
WHERE Status=1 AND UnderFrId='$frId'";
$pumpEmp = getRecord($sqlPumpEmp)['cnt'] ?? 0;

// Contract Employees (from attendance table)
$sqlContractEmp = "SELECT COUNT(DISTINCT EmpId) as cnt 
FROM tbl_attendance 
WHERE UserId = 0 
AND PumpId = '$frId'
AND EmpId IS NOT NULL 
AND EmpId != ''";

$contractEmp = getRecord($sqlContractEmp)['cnt'] ?? 0;


/* ================= TODAY ATTENDANCE ================= */

// Today Check In
$sqlCheckIn = "SELECT COUNT(*) as cnt FROM tbl_attendance 
WHERE CreatedDate='$today' AND attendance_type='CHECK_IN' AND PumpId='$frId'";
$todayCheckIn = getRecord($sqlCheckIn)['cnt'] ?? 0;

// Today Break In
$sqlBreakIn = "SELECT COUNT(*) as cnt FROM tbl_attendance 
WHERE CreatedDate='$today' AND attendance_type='BREAK_IN' AND PumpId='$frId'";
$todayBreakIn = getRecord($sqlBreakIn)['cnt'] ?? 0;

// Today Break Out
$sqlBreakOut = "SELECT COUNT(*) as cnt FROM tbl_attendance 
WHERE CreatedDate='$today' AND attendance_type='BREAK_OUT' AND PumpId='$frId'";
$todayBreakOut = getRecord($sqlBreakOut)['cnt'] ?? 0;

// Today Check Out
$sqlCheckOut = "SELECT COUNT(*) as cnt FROM tbl_attendance 
WHERE CreatedDate='$today' AND attendance_type='CHECK_OUT' AND PumpId='$frId'";
$todayCheckOut = getRecord($sqlCheckOut)['cnt'] ?? 0;
?>

<style>
body {
    background: linear-gradient(135deg, #f8fbff, #eef4ff, #fdfbff);
    font-family: 'Segoe UI', sans-serif;
}
.dashboard-card {
    border-radius: 18px;
    border: none;
    background: linear-gradient(145deg, #ffffff, #f4f7ff);
    box-shadow: 0 8px 20px rgba(0,0,0,0.05);
    transition: 0.3s ease;
}
.dashboard-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(0,0,0,0.08);
}
.stat-number {
    font-size: 32px;
    font-weight: 700;
}
.stat-title {
    font-size: 14px;
    color: #6c757d;
    letter-spacing: .5px;
}
.icon-circle {
    width: 50px;
    height: 50px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto 10px;
    font-size: 22px;
    color: white;
}
.bg-blue { background: linear-gradient(135deg,#5b8cff,#7aa8ff); }
.bg-green { background: linear-gradient(135deg,#1cc88a,#5dd8a6); }
.bg-orange { background: linear-gradient(135deg,#f6c23e,#ffd76b); }
.bg-purple { background: linear-gradient(135deg,#8e44ad,#b784e6); }
.bg-red { background: linear-gradient(135deg,#e74a3b,#ff7b6b); }
.bg-teal { background: linear-gradient(135deg,#36b9cc,#6dd5ed); }

.chart-card {
    border-radius: 20px;
    border: none;
    background: linear-gradient(145deg, #ffffff, #f4f7ff);
    box-shadow: 0 10px 25px rgba(0,0,0,0.05);
    padding: 20px;
}
.dashboard-card {
    cursor: pointer;
}
.dashboard-card:hover {
    transform: translateY(-5px);
}
a.text-decoration-none { color: inherit; }

</style>


<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Pump Employee Dashboard

</h4>

<div class="card" style="padding: 10px;">

<div class="row">

  <div class="col-md-3 mb-4">
    <a href="employee_list.php?type=all&frId=<?php echo $frId; ?>" class="text-decoration-none">
      <div class="dashboard-card p-4 text-center">
        <div class="icon-circle bg-blue"><i class="fas fa-users"></i></div>
        <div class="stat-title">Total Employees</div>
        <div class="stat-number text-primary"><?php echo $totalEmp; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3 mb-4">
    <a href="employee_list.php?type=pump&frId=<?php echo $frId; ?>" class="text-decoration-none">
      <div class="dashboard-card p-4 text-center">
        <div class="icon-circle bg-green"><i class="fas fa-user-tie"></i></div>
        <div class="stat-title">Pump Employees</div>
        <div class="stat-number text-success"><?php echo $pumpEmp; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3 mb-4">
    <a href="contract_emp_list.php?frId=<?php echo $frId; ?>" class="text-decoration-none">
      <div class="dashboard-card p-4 text-center">
        <div class="icon-circle bg-orange"><i class="fas fa-user-hard-hat"></i></div>
        <div class="stat-title">Contract Employees</div>
        <div class="stat-number text-warning"><?php echo $contractEmp; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-3 mb-4">
    <a href="attendance_list.php?date=<?php echo date('Y-m-d'); ?>&type=CHECK_IN&frId=<?php echo $frId; ?>" class="text-decoration-none">
      <div class="dashboard-card p-4 text-center">
        <div class="icon-circle bg-purple"><i class="fas fa-sign-in-alt"></i></div>
        <div class="stat-title">Today Check-In</div>
        <div class="stat-number text-info"><?php echo $todayCheckIn; ?></div>
      </div>
    </a>
  </div>

</div>

<div class="row">

  <div class="col-md-4 mb-4">
    <a href="attendance_list.php?date=<?php echo date('Y-m-d'); ?>&type=BREAK_IN&frId=<?php echo $frId; ?>" class="text-decoration-none">
      <div class="dashboard-card p-4 text-center">
        <div class="icon-circle bg-teal"><i class="fas fa-coffee"></i></div>
        <div class="stat-title">Today Break-In</div>
        <div class="stat-number"><?php echo $todayBreakIn; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-4 mb-4">
    <a href="attendance_list.php?date=<?php echo date('Y-m-d'); ?>&type=BREAK_OUT&frId=<?php echo $frId; ?>" class="text-decoration-none">
      <div class="dashboard-card p-4 text-center">
        <div class="icon-circle bg-red"><i class="fas fa-sign-out-alt"></i></div>
        <div class="stat-title">Today Break-Out</div>
        <div class="stat-number text-danger"><?php echo $todayBreakOut; ?></div>
      </div>
    </a>
  </div>

  <div class="col-md-4 mb-4">
    <a href="attendance_list.php?date=<?php echo date('Y-m-d'); ?>&type=CHECK_OUT&frId=<?php echo $frId; ?>" class="text-decoration-none">
      <div class="dashboard-card p-4 text-center">
        <div class="icon-circle bg-blue"><i class="fas fa-door-open"></i></div>
        <div class="stat-title">Today Check-Out</div>
        <div class="stat-number text-secondary"><?php echo $todayCheckOut; ?></div>
      </div>
    </a>
  </div>

</div>





</div>

<div class="card shadow-sm border-0" style="border-radius:15px;">
  <div class="card-body">
    <h5 class="mb-3">Today's Attendance Activity</h5>
    <canvas id="attendanceChart" height="100"></canvas>
  </div>
</div>


</div>


<?php include_once 'footer.php'; ?>

</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<?php include_once 'footer_script.php'; ?>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const ctx = document.getElementById('attendanceChart');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: ['Check-In', 'Break-In', 'Break-Out', 'Check-Out'],
        datasets: [{
            label: 'Employee Count',
            data: [
                <?php echo $todayCheckIn; ?>,
                <?php echo $todayBreakIn; ?>,
                <?php echo $todayBreakOut; ?>,
                <?php echo $todayCheckOut; ?>
            ],
            borderRadius: 8,
            backgroundColor: [
                '#4e73df',
                '#1cc88a',
                '#f6c23e',
                '#e74a3b'
            ]
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { precision: 0 }
            }
        }
    }
});
</script>


</body>
</html>
