<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$MainPage = "Growth";
$Page = "Company Growth Dashboard";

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
    <title><?php echo $Proj_Title; ?> - Company Growth Dashboard</title>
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
            font-size: 24px;
            font-weight: bold;
            margin-top: 10px;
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

                    <h4 class="page-title">Company Growth Dashboard</h4>

                    <!-- Summary Cards -->
                    <div class="row">
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <div class="dashboard-title">Revenue Growth</div>
                                <div class="dashboard-value text-success">+25%</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <div class="dashboard-title">Customer Growth</div>
                                <div class="dashboard-value text-primary">+18%</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <div class="dashboard-title">Franchise Outlets</div>
                                <div class="dashboard-value text-info">85</div>
                            </div>
                        </div>
                        <div class="col-md-6 col-xl-3">
                            <div class="dashboard-card">
                                <div class="dashboard-title">COCO Stores</div>
                                <div class="dashboard-value text-warning">15</div>
                            </div>
                        </div>
                    </div>

                    <!-- Charts -->
                    <div class="row">
                        <div class="col-lg-6 mb-4">
                            <div class="card">
                                <div class="card-header"><b>Revenue Growth (Monthly)</b></div>
                                <div class="card-body">
                                    <canvas id="revenueChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6 mb-4">
                            <div class="card">
                                <div class="card-header"><b>Customer Acquisition vs Retention</b></div>
                                <div class="card-body">
                                    <canvas id="customerChart"></canvas>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Revenue Split -->
                        <div class="col-lg-6 mb-4">
                            <div class="card">
                                <div class="card-header"><b>Franchise vs COCO Revenue</b></div>
                                <div class="card-body">
                                    <canvas id="franchiseCocoChart"></canvas>
                                </div>
                            </div>
                        </div>

                        <!-- Milestones -->
                        <div class="col-lg-6 mb-4">
                            <div class="card">
                                <div class="card-header"><b>Recent Milestones</b></div>
                                <div class="card-body">
                                    <table>
                                        <thead>
                                            <tr>
                                                <th>Date</th>
                                                <th>Milestone</th>
                                                <th>Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>01-Jul-2025</td>
                                                <td>Opened 10 New Franchise Stores</td>
                                                <td>✅ Completed</td>
                                            </tr>
                                            <tr>
                                                <td>15-Jul-2025</td>
                                                <td>Added 2 New COCO Stores</td>
                                                <td>✅ Completed</td>
                                            </tr>
                                            <tr>
                                                <td>01-Aug-2025</td>
                                                <td>Franchise Sales Crossed ₹10 Cr</td>
                                                <td>✅ Completed</td>
                                            </tr>
                                            <tr>
                                                <td>05-Sep-2025</td>
                                                <td>Target 100 Outlets Nationwide</td>
                                                <td>⏳ In Progress</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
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
// Revenue Growth (Line)
new Chart(document.getElementById('revenueChart'), {
    type: 'line',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep'],
        datasets: [{
            label: 'Revenue',
            data: [120, 140, 160, 150, 180, 200, 220, 240, 260],
            borderColor: '#28a745',
            backgroundColor: 'rgba(40,167,69,0.1)',
            tension: 0.3,
            fill: true
        }]
    }
});

// Customer Acquisition vs Retention (Bar)
new Chart(document.getElementById('customerChart'), {
    type: 'bar',
    data: {
        labels: ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep'],
        datasets: [
            { label: 'Acquisition', data: [50,60,55,70,65,80,75,90,85], backgroundColor: '#007bff' },
            { label: 'Retention', data: [40,45,50,55,60,65,70,75,80], backgroundColor: '#ffc107' }
        ]
    },
    options: { responsive: true, plugins: { legend: { position: 'bottom' } } }
});

// Franchise vs COCO Revenue (Doughnut)
new Chart(document.getElementById('franchiseCocoChart'), {
    type: 'doughnut',
    data: {
        labels: ['Franchise Revenue','COCO Revenue'],
        datasets: [{
            data: [75, 25],
            backgroundColor: ['#17a2b8','#6f42c1']
        }]
    },
    options: { plugins: { legend: { position: 'bottom' } } }
});
</script>
</body>
</html>
