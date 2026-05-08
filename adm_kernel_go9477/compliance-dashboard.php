<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$MainPage = "Compliance";
$Page = "Compliance Dashboard";

$user_id = $_SESSION['Admin']['id'];
$sql77 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row77 = getRecord($sql77);
$Roll = $row77['Roll'];
$UserCat = $row77['CatId'];
$Options = explode(',', $row77['Options']);
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> - Compliance Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include_once 'header_script.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
            margin-top: 8px;
        }
        .page-title {
            font-weight: 700;
            margin-bottom: 30px;
            font-size: 24px;
            color: #222;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table th, table td {
            padding: 10px;
            border: 1px solid #ddd;
            font-size: 14px;
        }
        table th {
            background: #f8f9fa;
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

                    <h4 class="page-title">Compliance Dashboard</h4>

                    <!-- Summary Cards -->
                    <div class="row">
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <div class="dashboard-title">Total Compliances</div>
                                <div class="dashboard-value text-primary">120</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <div class="dashboard-title">Completed</div>
                                <div class="dashboard-value text-success">95</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <div class="dashboard-title">Pending</div>
                                <div class="dashboard-value text-warning">15</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <div class="dashboard-title">Overdue</div>
                                <div class="dashboard-value text-danger">10</div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts -->
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <div class="card">
                                <div class="card-header"><b>Status Overview</b></div>
                                <div class="card-body">
                                    <canvas id="statusChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="card">
                                <div class="card-header"><b>Compliance Types</b></div>
                                <div class="card-body">
                                    <canvas id="typeChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Deadlines -->
                    <div class="card">
                        <div class="card-header"><b>Upcoming Compliance Deadlines</b></div>
                        <div class="card-body">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Compliance Name</th>
                                        <th>Type</th>
                                        <th>Due Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>GST Filing</td>
                                        <td>Tax</td>
                                        <td>10-Sep-2025</td>
                                        <td><span style="color:orange;">Pending</span></td>
                                    </tr>
                                    <tr>
                                        <td>PF Contribution</td>
                                        <td>HR</td>
                                        <td>15-Sep-2025</td>
                                        <td><span style="color:green;">Completed</span></td>
                                    </tr>
                                    <tr>
                                        <td>Fire Safety Audit</td>
                                        <td>Legal</td>
                                        <td>20-Sep-2025</td>
                                        <td><span style="color:red;">Overdue</span></td>
                                    </tr>
                                    <tr>
                                        <td>Company Annual Return</td>
                                        <td>ROC</td>
                                        <td>30-Sep-2025</td>
                                        <td><span style="color:orange;">Pending</span></td>
                                    </tr>
                                </tbody>
                            </table>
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
// Status Overview (Pie)
new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: ['Completed','Pending','Overdue'],
        datasets: [{
            data: [95, 15, 10],
            backgroundColor: ['#28a745','#ffc107','#dc3545']
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});

// Compliance Types (Bar)
new Chart(document.getElementById('typeChart'), {
    type: 'bar',
    data: {
        labels: ['Tax','HR','Legal','ROC','Others'],
        datasets: [{
            label: 'Compliances',
            data: [40, 25, 20, 15, 20],
            backgroundColor: ['#007bff','#28a745','#fd7e14','#6f42c1','#20c997']
        }]
    },
    options: { responsive: true, plugins: { legend: { display: false } } }
});
</script>
</body>
</html>
