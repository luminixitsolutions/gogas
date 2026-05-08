<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$MainPage = "Dashboard";
$Page = "Dashboard";

$user_id = $_SESSION['Admin']['id'];
$sql77 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row77 = getRecord($sql77);
$Roll = $row77['Roll'];
$UserCat = $row77['CatId'];
$Options = explode(',', $row77['Options']);
?>
<!DOCTYPE html>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> - Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include_once 'header_script.php'; ?>
    <style>
        .dashboard-card {
            background: #fff;
            border-radius: 14px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease;
            text-decoration: none;
            display: block;
            height: 100%;
            
        }
        .dashboard-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 24px rgba(0,0,0,0.18);
        }
        .dashboard-card .card-body {
            padding: 28px 20px;
            text-align: center;
        }
        /* Circle icon background */
        .dashboard-icon {
            font-size: 28px;
            color: #fff;
            width: 70px;
            height: 70px;
            line-height: 70px;
            border-radius: 50%;
            display: inline-block;
            margin-bottom: 14px;
        }
        /* Different color circles */
        .bg-blue { background: #007bff; }
        .bg-green { background: #28a745; }
        .bg-orange { background: #fd7e14; }
        .bg-purple { background: #6f42c1; }
        .bg-red { background: #dc3545; }
        .bg-teal { background: #20c997; }
        .bg-pink { background: #e83e8c; }
        .bg-indigo { background: #6610f2; }
        .bg-cyan { background: #17a2b8; }

        .dashboard-title {
            font-size: 15px;
            font-weight: 600;
            color: #333;
        }
        .page-title {
            font-weight: 700;
            margin-bottom: 30px;
            font-size: 24px;
            color: #222;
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
                    
                    <h4 class="page-title">Admin Dashboard</h4>

                    <div class="row">
                        <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="franchise-sales-dashboard.php" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-cyan"><i class="fas fa-store"></i></div>
                                    <div class="dashboard-title">Franchise Sales</div>
                                </div>
                            </a>
                        </div>
                        <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="hr-dashboards.php" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-green"><i class="fas fa-users"></i></div>
                                    <div class="dashboard-title">HR Management</div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="stock-inventory-dashboard.php" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-purple"><i class="fas fa-boxes"></i></div>
                                    <div class="dashboard-title">Stock / Inventory</div>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="account-and-finance.php" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-blue"><i class="fas fa-coins"></i></div>
                                    <div class="dashboard-title">Accounts & Finance</div>
                                </div>
                            </a>
                        </div>

                        

                        <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="company-growth-dashboard.php" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-orange"><i class="fas fa-chart-line"></i></div>
                                    <div class="dashboard-title">Growth</div>
                                </div>
                            </a>
                        </div>

                        

                       <!-- <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="compliance-dashboard.php" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-red"><i class="fas fa-balance-scale"></i></div>
                                    <div class="dashboard-title">Compliance</div>
                                </div>
                            </a>
                        </div>-->

                        <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="#" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-teal"><i class="fas fa-tasks"></i></div>
                                    <div class="dashboard-title">Projects</div>
                                </div>
                            </a>
                        </div>

                       <!-- <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="#" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-pink"><i class="fas fa-chalkboard-teacher"></i></div>
                                    <div class="dashboard-title">Training</div>
                                </div>
                            </a>
                        </div>

                        <div class="col-sm-6 col-xl-2" style="padding-bottom:20px;">
                            <a href="#" class="dashboard-card">
                                <div class="card-body">
                                    <div class="dashboard-icon bg-indigo"><i class="fas fa-bullhorn"></i></div>
                                    <div class="dashboard-title">Media Plan</div>
                                </div>
                            </a>
                        </div>-->

                        
                    </div>

                </div>
                <?php include_once 'footer.php'; ?>
            </div>
        </div>
    </div>
    <div class="layout-overlay layout-sidenav-toggle"></div>
</div>
<?php include_once 'footer_script.php'; ?>
</body>
</html>

