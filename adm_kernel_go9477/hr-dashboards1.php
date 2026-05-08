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

// --- HR Metrics ---
$totalEmp   = getRecord("SELECT COUNT(*) AS c FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND Status=1")['c'];
$present    = getRecord("SELECT COUNT(DISTINCT UserId) AS c FROM tbl_attendance WHERE CreatedDate='$today' AND Type=1 AND Status=1")['c'];
$onLeave    = $totalEmp - $present;
$newHires   = getRecord("SELECT COUNT(*) AS c FROM tbl_users WHERE JoinDate BETWEEN '$monthStart' AND '$today' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND Status=1")['c'];
$resToday   = getRecord("SELECT COUNT(*) AS c FROM tbl_users WHERE ResignDate='$today'")['c'];
$resMonth   = getRecord("SELECT COUNT(*) AS c FROM tbl_users WHERE ResignDate BETWEEN '$monthStart' AND '$today'")['c'];
$resYear    = getRecord("SELECT COUNT(*) AS c FROM tbl_users WHERE YEAR(ResignDate)=YEAR(CURDATE())")['c'];

$exp = getRecord("SELECT 
 SUM(CASE WHEN TIMESTAMPDIFF(MONTH,JoinDate,CURDATE())<6 THEN 1 ELSE 0 END) AS Below6,
 SUM(CASE WHEN TIMESTAMPDIFF(MONTH,JoinDate,CURDATE()) BETWEEN 6 AND 12 THEN 1 ELSE 0 END) AS SixToOneYear,
 SUM(CASE WHEN TIMESTAMPDIFF(MONTH,JoinDate,CURDATE())>12 THEN 1 ELSE 0 END) AS Above1Year
 FROM tbl_users
 WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND Status=1");

$zoneData = getList("
 SELECT z.id,z.Name,
 COUNT(u.id) AS TotalEmp,
 SUM(CASE WHEN a.CreatedDate='$today' AND a.Type=1 THEN 1 ELSE 0 END) AS PresentToday,
 SUM(u.MonthlySalary) AS TotalSalary
 FROM tbl_zone z
 LEFT JOIN tbl_users u ON u.ZoneId=z.id AND u.Roll NOT IN(1,5,55,9,22,23,63,3) AND u.Status=1
 LEFT JOIN tbl_attendance a ON a.UserId=u.id
 WHERE z.Status=1
 GROUP BY z.id,z.Name
");
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> - HR Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include_once 'header_script.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        .dashboard-title {
            font-size: 15px;
            font-weight: 600;
            color: #555;
        }
        .dashboard-value {
            font-size: 22px;
            font-weight: bold;
            margin-top: 10px;
        }
        .material-icons {font-size:30px;display:block;margin:0 auto 6px;}
        .page-title {font-weight:700;margin-bottom:30px;font-size:24px;color:#222;}
        .zone-card {
  border-left: 6px solid #007bff;
  background: #fff;
  padding: 18px;
  margin-bottom: 20px;
  border-radius: 10px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.08);
  transition: all 0.2s ease-in-out;
}
.zone-card:hover {
  transform: translateY(-4px);
}
.zone-header {
  font-size: 14px;
  font-weight: 600;
  color: #444;
  margin-bottom: 12px;
}
.zone-body {
  display: flex;
  justify-content: space-around;
  margin-bottom: 10px;
}
.zone-body div {
  text-align: center;
}
.zone-body span {
  font-size: 20px;
  font-weight: 700;
  display: block;
}
.zone-footer {
  text-align: center;
  font-size: 15px;
  color: #666;
}

    </style>
</head>
<body>
<div class="layout-wrapper layout-1 layout-without-sidenav">
    <div class="layout-inner">
        <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>

        <div class="layout-container">
            <div class="layout-content">
                <div class="container-fluid flex-grow-1 container-p-y">
<br>
                    <h4 class="page-title">HR Dashboard</h4>

                    <!-- Global Summary -->
                    <div class="row">
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-primary">groups</span><div class="dashboard-title">Total Employees</div><div class="dashboard-value"><?= $totalEmp; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-success">how_to_reg</span><div class="dashboard-title">Present Today</div><div class="dashboard-value"><?= $present; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-warning">beach_access</span><div class="dashboard-title">On Leave</div><div class="dashboard-value"><?= $onLeave; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-info">person_add</span><div class="dashboard-title">New Hires (Month)</div><div class="dashboard-value"><?= $newHires; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-danger">logout</span><div class="dashboard-title">Resigned Today</div><div class="dashboard-value"><?= $resToday; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-danger">event_busy</span><div class="dashboard-title">Resigned (Month)</div><div class="dashboard-value"><?= $resMonth; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-danger">highlight_off</span><div class="dashboard-title">Resigned (Year)</div><div class="dashboard-value"><?= $resYear; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-danger">percent</span><div class="dashboard-title">Attrition %</div><div class="dashboard-value"><?= number_format(($resYear/$totalEmp)*100,2); ?>%</div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-secondary">timer</span><div class="dashboard-title">Below 6 Months</div><div class="dashboard-value"><?= $exp['Below6']; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-secondary">timelapse</span><div class="dashboard-title">6M - 1Y</div><div class="dashboard-value"><?= $exp['SixToOneYear']; ?></div></div></div>
                        <div class="col-md-2"><div class="dashboard-card"><span class="material-icons text-secondary">schedule</span><div class="dashboard-title">Above 1 Year</div><div class="dashboard-value"><?= $exp['Above1Year']; ?></div></div></div>
                    </div>

                    <!-- Zone wise -->
                    <h5>🌐 Zone-wise Employee Stats</h5>
<div class="row">
<?php foreach($zoneData as $z){ ?>
  <div class="col-md-3">
    <div class="zone-card">
      <div class="zone-header">
        <span class="material-icons">business</span>
        <span class="zone-name"><?= $z['Name']; ?></span>
      </div>
      <div class="zone-body">
        <div class="zone-metric">
          <span class="material-icons text-purple">groups</span>
          <span><?= $z['TotalEmp']; ?></span>
        </div>
        <div class="zone-metric">
          <span class="material-icons text-success">check_circle</span>
          <span><?= $z['PresentToday']; ?></span>
        </div>
      </div>
      <div class="zone-footer">
        <span class="material-icons text-warning">paid</span>
        <span>₹<?= number_format($z['TotalSalary'],2); ?></span>
      </div>
    </div>
  </div>
<?php } ?>
</div>


                </div>
                <?php include_once 'footer.php'; ?>
            </div>
        </div>
    </div>
</div>
<?php include_once 'footer_script.php'; ?>
</body>
</html>
