<?php
session_start();
include_once 'config.php';
include_once 'auth.php';

$MainPage = "Accounts & Finance";
$Page = "Finance Dashboard";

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
    <title><?php echo $Proj_Title; ?> - Finance Dashboard</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php include_once 'header_script.php'; ?>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- ✅ Chart.js DataLabels plugin -->
    <script src="https://cdn.jsdelivr.net/npm/chartjs-plugin-datalabels"></script>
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
    </style>
</head>
<body>
<div class="layout-wrapper layout-1 layout-without-sidenav">
    <div class="layout-inner">

        <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>

<?php
// --- Get total income (sum of NetAmount from invoices) ---
$sqlIncome = "SELECT IFNULL(SUM(NetAmount),0) AS TotalIncome 
              FROM tbl_customer_invoice_2025 
              WHERE Status=1";
$rowIncome = getRecord($sqlIncome);
$TotalIncome = $rowIncome['TotalIncome'];

// --- Get total expenses (if you have vendor expenses table) ---
$sqlExp = "
    SELECT IFNULL(SUM(AccAmount),0) AS TotalExpenses
    FROM (
        SELECT AccAmount 
        FROM tbl_vendor_expenses 
        WHERE AdminStatus=1
        
        UNION ALL
        
        SELECT AccAmount 
        FROM tbl_nso_vendor_expenses 
        WHERE AdminStatus=1
        
        UNION ALL
        
        SELECT AccAmount 
        FROM tbl_expense_request 
        WHERE AdminStatus=1
    ) AS all_exp
";
$rowExp = getRecord($sqlExp);
$TotalExpenses = $rowExp['TotalExpenses'];

// --- Net Profit ---
$NetProfit = $TotalIncome - $TotalExpenses;

// --- This Month income ---
$sqlMonth = "SELECT IFNULL(SUM(NetAmount),0) AS ThisMonth 
             FROM tbl_customer_invoice_2025 
             WHERE Status=1 
             AND MONTH(InvoiceDate) = MONTH(CURDATE()) 
             AND YEAR(InvoiceDate) = YEAR(CURDATE())";
$rowMonth = getRecord($sqlMonth);
$ThisMonth = $rowMonth['ThisMonth'];
?>

        <div class="layout-container">
            <div class="layout-content">
                <div class="container-fluid flex-grow-1 container-p-y">

                    <h4 class="page-title">Accounts & Finance Dashboard</h4>

                    <!-- Top Summary -->
                    <div class="row">
    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="dashboard-title">Total Income</div>
            <div class="dashboard-value text-success">
                ₹<?php echo number_format($TotalIncome,2); ?>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="dashboard-title">Total Expenses</div>
            <div class="dashboard-value text-danger">
                ₹<?php echo number_format($TotalExpenses,2); ?>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="dashboard-title">Net Profit</div>
            <div class="dashboard-value text-primary">
                ₹<?php echo number_format($NetProfit,2); ?>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dashboard-card">
            <div class="dashboard-title">This Month</div>
            <div class="dashboard-value">
                ₹<?php echo number_format($ThisMonth,2); ?>
            </div>
        </div>
    </div>
</div>


                    <!-- Charts -->
                    <div class="row">
                        <div class="col-lg-8 mb-4">
                            <div class="card">
                                <div class="card-header"><b>Month-wise Income vs Expenses</b></div>
                                <div class="card-body">
                                    <canvas id="lineChart"></canvas>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4 mb-4">
                            <div class="card">
                                <div class="card-header"><b>Income vs Expenses</b></div>
                                <div class="card-body">
                                    <canvas id="pieChart"></canvas>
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
const labels = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
const incomeData = [10000,12000,15000,13000,16000,18000,20000,19000,22000,21000,24000,25000];
const expenseData = [8000,10000,9000,11000,12000,14000,15000,13000,16000,17000,18000,19000];

// ✅ Disable zoom plugin globally if loaded
if (Chart.registry.plugins.get('zoom')) {
    Chart.unregister(Chart.registry.plugins.get('zoom'));
}

// Line Chart
new Chart(document.getElementById('lineChart'), {
    type: 'line',
    data: {
        labels: labels,
        datasets: [
            {
                label: 'Income',
                data: incomeData,
                borderColor: '#28a745',
                backgroundColor: 'rgba(40,167,69,0.1)',
                tension: 0.3,
                fill: true
            },
            {
                label: 'Expenses',
                data: expenseData,
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220,53,69,0.1)',
                tension: 0.3,
                fill: true
            }
        ]
    },
    options: {
        responsive: true,
        interaction: { mode: 'nearest', intersect: false },
        plugins: {
            legend: { position: 'top' },
            datalabels: {
                color: '#333',
                anchor: 'end',
                align: 'top',
                formatter: (val) => '₹' + val.toLocaleString()
            }
        },
        zoom: { pan: { enabled: false }, zoom: { enabled: false } }
    },
    plugins: [ChartDataLabels]
});

// Pie Chart
new Chart(document.getElementById('pieChart'), {
    type: 'doughnut',
    data: {
        labels: ['Income','Expenses'],
        datasets: [{
            data: [120000, 80000],
            backgroundColor: ['#28a745','#dc3545']
        }]
    },
    options: {
        plugins: {
            legend: { position: 'bottom' },
            datalabels: {
                color: '#fff',
                formatter: (val, ctx) => {
                    let total = ctx.chart._metasets[0].total;
                    let percentage = ((val / total) * 100).toFixed(1) + '%';
                    return '₹' + val.toLocaleString() + '\n' + percentage;
                }
            }
        },
        zoom: { pan: { enabled: false }, zoom: { enabled: false } }
    },
    plugins: [ChartDataLabels]
});

// ✅ Block wheel & pinch zoom events on both charts
['lineChart','pieChart'].forEach(id => {
    const el = document.getElementById(id);
    el.addEventListener('wheel', e => e.preventDefault(), { passive: false });
    el.addEventListener('gesturestart', e => e.preventDefault(), { passive: false });
});
</script>

</body>
</html>
