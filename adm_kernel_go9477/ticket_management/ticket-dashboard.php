<?php
session_start();
include_once '../config.php';
include_once 'auth.php';

$MainPage = "Dashboard";
$Page = "Ticket Dashboard";

$user_id = $_SESSION['Admin']['id'];
$sql77 = "SELECT * FROM tbl_users WHERE id='$user_id'";
$row77 = getRecord($sql77);
$Roll = $row77['Roll'];
$UserCat = $row77['CatId'];
$Options = explode(',', $row77['Options']);

/* ============================================================
   OVERALL COUNTS
============================================================ */

// total tickets (open)
$totals = getRecord("SELECT COUNT(*) AS c FROM tbl_tickets")['c'];

// Pending (open)
$pending = getRecord("SELECT COUNT(*) AS c FROM tbl_tickets WHERE status='open'")['c'];

// In Progress
$inprogress = getRecord("SELECT COUNT(*) AS c FROM tbl_tickets WHERE status='in_progress'")['c'];

// Approved (resolved)
$approved = getRecord("SELECT COUNT(*) AS c FROM tbl_tickets WHERE status='resolved'")['c'];

// Rejected (closed)
$rejected = getRecord("SELECT COUNT(*) AS c FROM tbl_tickets WHERE status='closed'")['c'];

/* ============================================================
   TODAY STATS
============================================================ */

$today = date("Y-m-d");

// Today Raised
$todayRaised = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_tickets 
    WHERE DATE(created_at) = '$today'
")['c'];

// Today Solved
$todaySolved = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_tickets 
    WHERE (status='resolved')
    AND DATE(updated_at) = '$today'
")['c'];

// Today Pending
$todayPending = getRecord("
    SELECT COUNT(*) AS c 
    FROM tbl_tickets 
    WHERE (status='open')
    AND DATE(created_at) = '$today'
")['c'];

/* ============================================================
   DEPARTMENT WISE — Raised / Pending / Solved
============================================================ */

$deptNames = [];
$deptRaised = [];
$deptPending = [];
$deptSolved = [];

$queryDept = mysqli_query($conn, "
    SELECT 
        d.Name AS dept_name,

        COUNT(t.id) AS total_raised,

        SUM(CASE WHEN t.status IN ('open','in_progress') THEN 1 ELSE 0 END) AS total_pending,

        SUM(CASE WHEN t.status IN ('resolved','closed') THEN 1 ELSE 0 END) AS total_solved

    FROM tbl_departments d
    LEFT JOIN tbl_tickets t ON t.department_id = d.id
    GROUP BY d.id
    ORDER BY d.Name ASC
");

while ($r = mysqli_fetch_assoc($queryDept)) {
    $deptNames[]   = $r['dept_name'];
    $deptRaised[]  = (int)$r['total_raised'];
    $deptPending[] = (int)$r['total_pending'];
    $deptSolved[]  = (int)$r['total_solved'];
}

$deptLabels   = json_encode($deptNames);
$deptRaisedC  = json_encode($deptRaised);
$deptPendingC = json_encode($deptPending);
$deptSolvedC  = json_encode($deptSolved);

?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - Ticket Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include_once 'header_script.php'; ?>

    <style>
        .dashboard-card {
            border-radius: 12px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.08);
            transition: all 0.3s ease-in-out;
        }
        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        .dashboard-card .card-body {
            text-align: center;
            padding: 20px;
        }
        .dashboard-card .count {
            font-size: 28px;
            font-weight: 700;
        }
    </style>
</head>

<body>
<div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

<?php include_once 'top_header.php'; ?>
<?php include_once 'ticket-sidebar.php'; ?>

<div class="layout-container">
<div class="layout-content">
<div class="container-fluid mt-4">

    <h5 class="mb-4">⭐ Ticket Management Dashboard</h5>

    <div class="row">

<!-- Total Raised -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=raised" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Total Tickets</h6>
                    <div class="count text-warning"><?php echo $totals; ?></div>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Pending -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=pending" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Pending Tickets</h6>
                    <div class="count text-warning"><?php echo $pending; ?></div>
                </div>
            </div>
        </a>
    </div>

    <!-- In Progress -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=inprogress" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>In Progress</h6>
                    <div class="count text-primary"><?php echo $inprogress; ?></div>
                </div>
            </div>
        </a>
    </div>

    <!-- Approved -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=approved" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Solved</h6>
                    <div class="count text-success"><?php echo $approved; ?></div>
                </div>
            </div>
        </a>
    </div>

    <!-- Rejected -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=rejected" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Rejected</h6>
                    <div class="count text-danger"><?php echo $rejected; ?></div>
                </div>
            </div>
        </a>
    </div>

    <!-- Today Raised -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=today_raised" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Today Raised</h6>
                    <div class="count text-info"><?php echo $todayRaised; ?></div>
                </div>
            </div>
        </a>
    </div>

<!-- Today Pending -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=today_pending" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Today Pending</h6>
                    <div class="count text-warning"><?php echo $todayPending; ?></div>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Today Pending -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=today_in_progress" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Today In Progress</h6>
                    <div class="count text-warning"><?php echo $todayPending; ?></div>
                </div>
            </div>
        </a>
    </div>
    <!-- Today Solved -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=today_solved" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Today Solved</h6>
                    <div class="count text-success"><?php echo $todaySolved; ?></div>
                </div>
            </div>
        </a>
    </div>
    
    <!-- Rejected -->
    <div class="col-sm-6 col-xl-3">
        <a href="tickets-dept.php?type=today_rejected" style="text-decoration:none;">
            <div class="dashboard-card card mb-4">
                <div class="card-body">
                    <h6>Today Rejected</h6>
                    <div class="count text-danger"><?php echo $rejected; ?></div>
                </div>
            </div>
        </a>
    </div>


    

</div>


    <!-- DEPARTMENT-WISE CHART -->
    <div class="row mt-4">
        <div class="col-md-12">
            <div class="card p-3">
                <h6 class="mb-3">Department-wise Ticket Status</h6>
                <canvas id="deptChart" height="150"></canvas>
            </div>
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
var ctx = document.getElementById("deptChart").getContext("2d");

var deptChart = new Chart(ctx, {
    type: 'bar',
    data: {
        labels: <?php echo $deptLabels; ?>,
        datasets: [
            {
                label: 'Total Raised',
                data: <?php echo $deptRaisedC; ?>,
                backgroundColor: '#007bff'
            },
            {
                label: 'Pending',
                data: <?php echo $deptPendingC; ?>,
                backgroundColor: '#ffc107'
            },
            {
                label: 'Solved',
                data: <?php echo $deptSolvedC; ?>,
                backgroundColor: '#28a745'
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: true }
        }
    }
});
</script>

</body>
</html>
