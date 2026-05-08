<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Accounts Dashboard</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    body { background:#f8fafc; font-family:'Inter',sans-serif; }
    .card { border:0; border-radius:1rem; box-shadow:0 6px 14px rgba(0,0,0,.08);}
    .section-header { background:linear-gradient(135deg,#2563eb,#10b981);color:#fff;
      padding:.6rem 1rem;border-radius:.8rem .8rem 0 0;font-weight:600;display:flex;align-items:center;gap:.5rem;}
    .list-group-item { border:0;padding:.6rem .2rem;display:flex;justify-content:space-between;align-items:center;font-size:.95rem;}
    .count-badge { font-weight:700;color:#111827;}
    .chart-card { padding:20px; }
    
    /* Loader overlay */
#global-page-loader {
  position: fixed;
  inset: 0; /* top:0; right:0; bottom:0; left:0 */
  background: rgba(255,255,255,0.95); /* light overlay, change alpha to taste */
  display: flex;
  align-items: center;
  justify-content: center;
  z-index: 99999;
  transition: opacity 300ms ease, visibility 300ms ease;
  visibility: visible;
  opacity: 1;
  pointer-events: all;
}

/* Hidden state */
#global-page-loader.hidden {
  opacity: 0;
  visibility: hidden;
  pointer-events: none;
}

/* Loader content box */
#global-page-loader .loader-box {
  text-align: center;
  transform: translateY(-10px);
}

/* Spinner (simple, performant) */
.loader-spinner {
  width: 72px;
  height: 72px;
  border-radius: 50%;
  border: 8px solid rgba(0,0,0,0.08);
  border-top-color: rgba(0,0,0,0.65);
  animation: spin 1s linear infinite;
  margin: 0 auto 12px;
  box-sizing: border-box;
}

/* Subtle brand text */
.loader-text {
  font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  font-size: 14px;
  color: #222;
  letter-spacing: 0.2px;
}

/* Fade/slide for loader box during hide */
#global-page-loader.hidden .loader-box {
  transform: translateY(0);
  transition: transform 250ms ease;
}

/* Keyframes */
@keyframes spin {
  to { transform: rotate(360deg); }
}

/* Accessibility: reduce motion */
@media (prefers-reduced-motion: reduce) {
  .loader-spinner { animation: none; }
}
  </style>
</head>
<div id="global-page-loader" role="status" aria-live="polite" aria-label="Loading page">
  <div class="loader-box">
    <div class="loader-spinner" aria-hidden="true"></div>
    <div class="loader-text">Loading — please wait...</div>
  </div>
</div>
<body>
<div class="container my-4">
 <!-- Top Navigation -->
  <nav class="sticky-toolbar navbar py-3 px-3 bg-white shadow-sm mb-4">
    <div class="container-fluid">
      <!-- Brand -->
       <div class="d-flex align-items-center gap-2">
  <div class="brand-gradient px-3 py-2 rounded-3 fw-bold bg-primary text-white d-flex align-items-center gap-2">
    <a href="dashboard.php" class="text-white text-decoration-none">
      <i class="fa-solid fa-house me-1"></i>
    
    <span>Dashboard</span></a>
  </div>
  <span class="subtle text-muted">Account • Analytics</span>
</div>


      <!-- Filters -->
      <div class="d-flex align-items-center gap-3">

        <!-- 🔍 Search Filter -->
       <!-- <div class="input-group" style="width:250px;">
          <span class="input-group-text"><i class="fa-solid fa-search"></i></span>
          <input type="text" id="searchBox" class="form-control" placeholder="Search...">
        </div>-->

       <form method="POST" class="d-flex align-items-center gap-2" id="dateFilterForm">
  <div class="input-group">
    <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
    <input type="date" class="form-control" name="FromDate" id="fromDate"
           value="<?= $_REQUEST['FromDate'] ?? date('Y-m-d') ?>">
    <span class="input-group-text">to</span>
    <input type="date" class="form-control" name="ToDate" id="toDate"
           value="<?= $_REQUEST['ToDate'] ?? date('Y-m-d') ?>">
    <button type="submit" name="calendar" value="custom" class="btn btn-primary">
      <i class="fa-solid fa-filter"></i> Apply
    </button>
  </div>

  <div class="dropdown">
    <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
      Quick Range
    </button>
    <ul class="dropdown-menu dropdown-menu-end">
      <li><button class="dropdown-item quick-range" data-range="today" type="button">Today</button></li>
      <li><button class="dropdown-item quick-range" data-range="yesterday" type="button">Yesterday</button></li>
      <li><button class="dropdown-item quick-range" data-range="week" type="button">Last 7 Days</button></li>
      <li><button class="dropdown-item quick-range" data-range="month" type="button">This Month</button></li>
    </ul>
  </div>
</form>

<script>
document.querySelectorAll('.quick-range').forEach(btn => {
  btn.addEventListener('click', function (e) {
    e.preventDefault();

    const range = this.getAttribute('data-range');
    const today = new Date();
    let from, to;

    if (range === 'today') {
      from = to = today;
    } else if (range === 'yesterday') {
      const y = new Date(today);
      y.setDate(today.getDate() - 1);
      from = to = y;
    } else if (range === 'week') {
      const last7 = new Date(today);
      last7.setDate(today.getDate() - 6);
      from = last7;
      to = today;
    } else if (range === 'month') {
      from = new Date(today.getFullYear(), today.getMonth(), 1);
      to = new Date(today.getFullYear(), today.getMonth() + 1, 0);
    }

    // Format date YYYY-MM-DD
    const fmt = d => d.toISOString().split('T')[0];
    document.getElementById('fromDate').value = fmt(from);
    document.getElementById('toDate').value = fmt(to);

    // Always submit as "custom"
    const form = document.getElementById('dateFilterForm');
    let hidden = form.querySelector('input[name="calendar"]');
    if (!hidden) {
      hidden = document.createElement('input');
      hidden.type = 'hidden';
      hidden.name = 'calendar';
      form.appendChild(hidden);
    }
    hidden.value = 'custom'; // ✅ force custom mode

    form.submit();
  });
});
</script>


      </div>
    </div>
  </nav>
  
  <?php
// ---------- DB Helpers (unchanged) ----------
function getValue($sql) {
    global $conn;
    $res = $conn->query($sql);
    if ($res && $res->num_rows > 0) {
        $row = $res->fetch_assoc();
        return floatval(array_values($row)[0]);
    }
    return 0;
}

// ---------- Unified Invoice Table Helper (unchanged) ----------
function unifiedInvoiceSQL($select, $where = '') {
    return "
        (
            SELECT $select FROM tbl_customer_invoice_2025 ci WHERE 1=1 $where
        )
        UNION ALL
        (
            SELECT $select FROM tbl_customer_invoice ci WHERE 1=1 $where
        )
    ";
}

// ---------- Date Defaults & Normalized date variables ----------
$today       = date('Y-m-d');
$monthStart  = date('Y-m-01');
$monthEnd    = date('Y-m-t');

$FromDate = $today;
$ToDate   = $today;

// default filters (we will build date-range filters used consistently)
$invoiceDateCond = "InvoiceDate = '$today'";
$dateCond        = "ExpenseDate = '$today'";
$walletDateCond  = "w.CreatedDate = '$today'";
$paydateCond     = "PaymentDate = '$today'";

// ---------- Calendar Filter (single place to change all date conditions) ----------
if (!empty($_POST['calendar'])) {
    $reportType = $_POST['calendar'];

    switch ($reportType) {
        case 'yesterday':
            $FromDate = $ToDate = date('Y-m-d', strtotime("-1 day"));
            break;

        case 'week':
            $FromDate = date('Y-m-d', strtotime('monday this week'));
            $ToDate   = $today;
            break;

        case 'month':
            $FromDate = $monthStart;
            $ToDate   = $monthEnd;
            break;

        case 'custom':
            if (!empty($_POST['FromDate']) && !empty($_POST['ToDate'])) {
                $FromDate = $_POST['FromDate'];
                $ToDate   = $_POST['ToDate'];
            }
            break;

        default:
            $FromDate = $ToDate = $today;
            break;
    }

    // rebuild standardized conditions once
    $invoiceDateCond = "InvoiceDate BETWEEN '$FromDate' AND '$ToDate'";
    $dateCond        = "ExpenseDate BETWEEN '$FromDate' AND '$ToDate'";
    $walletDateCond  = "w.CreatedDate BETWEEN '$FromDate' AND '$ToDate'";
    $paydateCond     = "PaymentDate BETWEEN '$FromDate' AND '$ToDate'";
} else {
    // keep default equality
    $invoiceDateCond = "InvoiceDate = '$today'";
    $dateCond        = "ExpenseDate = '$today'";
    $walletDateCond  = "w.CreatedDate = '$today'";
    $paydateCond     = "PaymentDate = '$today'";
}

// ---------- MAIN KPI QUERIES (optimized) ----------

// 1) Total Sales (using unifiedInvoiceSQL) - single aggregated fetch
$sqlTotal = "
    SELECT COALESCE(SUM(NetAmount), 0) AS TotalSales
    FROM (
        " . unifiedInvoiceSQL("NetAmount", "AND $invoiceDateCond") . "
    ) AS combined
";
$totalSales = getValue($sqlTotal);

// 2) Sales (combined old + 2025) - net amount (kept for backward compatibility)
$sql5 = "
    SELECT COALESCE(SUM(NetAmount), 0) AS NetAmount 
    FROM (
        SELECT SUM(NetAmount) AS NetAmount 
        FROM tbl_customer_invoice 
        WHERE $invoiceDateCond
        UNION ALL
        SELECT SUM(NetAmount) AS NetAmount 
        FROM tbl_customer_invoice_2025 
        WHERE $invoiceDateCond
    ) AS a
";
$row5 = getRecord($sql5);

// 3) Cash / Digital / Total sales in single query (reduces 3 queries -> 1)
$sqlSalesPaymentModes = "
    SELECT
        COALESCE(SUM(CASE WHEN PayType = 'Cash' THEN NetAmount ELSE 0 END), 0) AS CashSales,
        COALESCE(SUM(CASE WHEN PayType IN ('Online','UPI','Paytm','Phone Pay','Website online') THEN NetAmount ELSE 0 END), 0) AS DigitalSales,
        COALESCE(SUM(NetAmount), 0) AS TotalSalesAll
    FROM (
        SELECT PayType, NetAmount FROM tbl_customer_invoice WHERE $invoiceDateCond
        UNION ALL
        SELECT PayType, NetAmount FROM tbl_customer_invoice_2025 WHERE $invoiceDateCond
    ) AS a
";
$salesModes = getRecord($sqlSalesPaymentModes);
$cashSales   = $salesModes['CashSales'] ?? 0;
$digitalSales= $salesModes['DigitalSales'] ?? 0;
$totalsales  = $salesModes['TotalSalesAll'] ?? ($cashSales + $digitalSales); // fallback

// 4) Employee expenses: kept your AdminStatus=1 filter
$emp = getRecord("
    SELECT COALESCE(SUM(AccAmount),0) AS TotalExp 
    FROM tbl_expense_request 
    WHERE IFNULL(AdminStatus,0) = 1
    AND $dateCond
");

// 5) Vendor expenses
$vendor = getRecord("
    SELECT COALESCE(SUM(AccAmount),0) AS TotalVedExp 
    FROM tbl_vendor_expenses 
    WHERE PaymentStatus = 1
    AND $dateCond
");

// 6) NSO vendor expenses
$nso = getRecord("
    SELECT COALESCE(SUM(AccAmount),0) AS TotalNsoVedExp 
    FROM tbl_nso_vendor_expenses 
    WHERE PaymentStatus = 1
    AND $dateCond
");

// 7) Petty Cash (simplified: single SUM removing GROUP BY to avoid per-user grouping)
$row2 = getRecord("
    SELECT COALESCE(SUM(w.Amount), 0) AS TotPetty
    FROM wallet w
    LEFT JOIN tbl_users tu ON tu.id = w.UserId
    LEFT JOIN tbl_users_bill tub ON tub.id = tu.UnderFrId
    WHERE w.Status = 'Cr'
    AND $walletDateCond
    AND (w.Narration LIKE '%Pretty Cash%' OR w.Narration LIKE '%Petty Cash%')
");

// 8) Salary (prorated) - compute TotalSalary across Roll & SalaryType condition
$row3 = getRecord("
    SELECT 
        COALESCE(SUM(
            (tu.MonthlySalary / DAY(LAST_DAY('$FromDate'))) * (DATEDIFF('$ToDate', '$FromDate') + 1)
        ), 0) AS MonthlySalary
    FROM tbl_users tu
    WHERE tu.Status = 1 AND tu.SalaryType = 1
");

// 9) Rent (pro-rated)
$row4 = getRecord("
    SELECT COALESCE(SUM(
        (MonthlyRent / DAY(LAST_DAY('$FromDate'))) * (DATEDIFF('$ToDate', '$FromDate') + 1)
    ), 0) AS MonthlyRent
    FROM tbl_users
    WHERE Roll = 5
");

// 10) Food Cost % (kept almost same but restricted date range same as your FromDate/ToDate)
$food = getRecord("
    SELECT 
        ROUND(SUM(
            (CASE 
                WHEN tvi.ProdType = 1 THEN CAST(tvi.Qty2 AS DECIMAL(10,3))
                ELSE CAST(tvi.Qty AS DECIMAL(10,3))
            END) * CAST(tvi.PurchasePrice AS DECIMAL(10,2))
        ), 2) AS TotalFoodCost,
        ROUND(SUM(tv.Amount), 2) AS TotalExpense,
        ROUND(
            (SUM(
                (CASE 
                    WHEN tvi.ProdType = 1 THEN CAST(tvi.Qty2 AS DECIMAL(10,3))
                    ELSE CAST(tvi.Qty AS DECIMAL(10,3))
                END) * CAST(tvi.PurchasePrice AS DECIMAL(10,2))
            ) / NULLIF(SUM(tv.Amount),0)) * 100, 
            2
        ) AS FoodCostPercent
    FROM tbl_vendor_expenses tv
    INNER JOIN tbl_ved_expense_items tvi 
        ON tv.id = tvi.ExpId
    WHERE tv.ExpenseDate BETWEEN '$FromDate' AND '$ToDate'
");

// 11) Vendor Payment / NSO Vendor Payment / Petty cash pay / Credit Receive (kept same, minor simplification)
$sqlVendorPay = "
    SELECT COALESCE(SUM(PayAmount),0) AS VendorPayment  
    FROM tbl_vendor_expenses 
    WHERE PaymentStatus = 1 
    AND $paydateCond
";
$vendorPay = getValue($sqlVendorPay);

$sqlNsoVendorPay = "
    SELECT COALESCE(SUM(PayAmount),0) AS NsoVendorPayment 
    FROM tbl_nso_vendor_expenses 
    WHERE PaymentStatus = 1
    AND $paydateCond
";
$nsoVendorPay = getValue($sqlNsoVendorPay);

$sqlPettyCashPay = "
    SELECT COALESCE(SUM(AccAmount),0) AS PettyCashPayment 
    FROM tbl_prettycash_request 
    WHERE AccStatus = 1
    AND $dateCond
";
$PettyCashPay = getValue($sqlPettyCashPay);

$sqlCreditReceive = "
    SELECT COALESCE(SUM(Amount),0) AS CreditPayment
    FROM tbl_cust_general_ledger
    WHERE CrDr = 'dr'
    AND $paydateCond
";
$creditReceive = getValue($sqlCreditReceive);

// 12) HO and Outlet Salary in one query (fewer DB calls)
$sqlHoOutlet = "
SELECT 
    COALESCE(SUM((MonthlySalary / DAY(LAST_DAY('$FromDate'))) * (DATEDIFF('$ToDate', '$FromDate') + 1) * (CASE WHEN MainBrEmp = '1' THEN 1 ELSE 0 END)), 0) AS HoSalary,
    COALESCE(SUM((MonthlySalary / DAY(LAST_DAY('$FromDate'))) * (DATEDIFF('$ToDate', '$FromDate') + 1) * (CASE WHEN MainBrEmp = '0' THEN 1 ELSE 0 END)), 0) AS OutletSalary
FROM tbl_users
WHERE Status = 1
  AND Roll NOT IN (0,1,5,55,9,22,23,63,3)
";
$hoOutletRow = getRecord($sqlHoOutlet);
$hoSalary     = $hoOutletRow['HoSalary'] ?? 0;
$outletSalary = $hoOutletRow['OutletSalary'] ?? 0;

// 13) Pending Vendor Payment > 30 (fixed logic: use ExpenseDate age)
$sqlPendingVedPay = "
    SELECT COUNT(DISTINCT VedId) AS PendingVendorCountOver30Days
    FROM tbl_vendor_expenses
    WHERE AdminStatus = 1
      AND PaymentStatus = 0
      AND DATEDIFF(CURDATE(), ExpenseDate) > 30
      AND $dateCond
";
$PendingVedPay = getValue($sqlPendingVedPay);

// 14) High Expense stores (left as-is but formatted)
$sqlHighExpsense = "
WITH all_expenses AS (
    SELECT FrId, SUM(AccAmount) AS TotalExpense FROM tbl_vendor_expenses WHERE AdminStatus = 1 AND $dateCond GROUP BY FrId
    UNION ALL
    SELECT FrId, SUM(AccAmount) FROM tbl_nso_vendor_expenses WHERE AdminStatus = 1 AND $dateCond GROUP BY FrId
    UNION ALL
    SELECT FrId, SUM(AccAmount) FROM tbl_expense_request WHERE AdminStatus = 1 AND $dateCond GROUP BY FrId
),
combined AS (
    SELECT FrId, SUM(TotalExpense) AS StoreExpense FROM all_expenses GROUP BY FrId
),
total AS (
    SELECT SUM(StoreExpense) AS TotalExpense FROM combined
)
SELECT c.FrId, c.StoreExpense,
       ROUND((c.StoreExpense / NULLIF(t.TotalExpense,0)) * 100, 2) AS ExpensePercent
FROM combined c
CROSS JOIN total t
WHERE (c.StoreExpense / NULLIF(t.TotalExpense,1)) * 100 > 50
  AND FrId != 0
ORDER BY c.StoreExpense DESC
";
$HighExpsense = getRecord($sqlHighExpsense);

// 15) Avg Expense last 3 months (kept but optimized date calculation)
$sqllast3monthavgexp = "
WITH all_expenses AS (
    SELECT ExpenseDate, SUM(AccAmount) AS TotalExpense
    FROM tbl_vendor_expenses
    WHERE AdminStatus = 1
      AND ExpenseDate BETWEEN DATE_SUB('$FromDate', INTERVAL 3 MONTH) AND DATE_SUB('$FromDate', INTERVAL 1 DAY)
    GROUP BY YEAR(ExpenseDate), MONTH(ExpenseDate)

    UNION ALL

    SELECT ExpenseDate, SUM(AccAmount)
    FROM tbl_nso_vendor_expenses
    WHERE AdminStatus = 1
      AND ExpenseDate BETWEEN DATE_SUB('$FromDate', INTERVAL 3 MONTH) AND DATE_SUB('$FromDate', INTERVAL 1 DAY)
    GROUP BY YEAR(ExpenseDate), MONTH(ExpenseDate)

    UNION ALL

    SELECT ExpenseDate, SUM(AccAmount)
    FROM tbl_expense_request
    WHERE AdminStatus = 1
      AND ExpenseDate BETWEEN DATE_SUB('$FromDate', INTERVAL 3 MONTH) AND DATE_SUB('$FromDate', INTERVAL 1 DAY)
    GROUP BY YEAR(ExpenseDate), MONTH(ExpenseDate)
),
monthly_totals AS (
    SELECT YEAR(ExpenseDate) AS YearVal, MONTH(ExpenseDate) AS MonthVal, SUM(TotalExpense) AS MonthlyExpense
    FROM all_expenses
    GROUP BY YEAR(ExpenseDate), MONTH(ExpenseDate)
)
SELECT ROUND(SUM(MonthlyExpense) / 3, 2) AS AvgExpenseLast3Months
FROM monthly_totals
";
$avgexp = getRecord($sqllast3monthavgexp);

// ---------- Calculations (same as before) ----------
$months = max(1, (int)ceil((strtotime($ToDate) - strtotime($FromDate)) / (30 * 24 * 60 * 60)));
$netAmount = $row5['NetAmount'];
$invsharecost = ($netAmount * 12) / 100;
$gstcost = ($netAmount * 5) / 100;
$hocost = ($netAmount * 5) / 100;

$totalSalary = $row3['MonthlySalary'];
$empExp = $emp['TotalExp'];

// ---------- Percentages ----------
$salaryCostPercent = ($netAmount > 0) ? round(($totalSalary / $netAmount) * 100, 2) : 0;
$employeeExpPercent = ($netAmount > 0) ? round(($empExp / $netAmount) * 100, 2) : 0;

// ---------- Net Profit Calculation ----------
$totalExpenses = 
    $empExp +
    $vendor['TotalVedExp'] +
    $nso['TotalNsoVedExp'] +
    $totalSalary +
    $row4['MonthlyRent'] +
    $row2['TotPetty'] +
    $invsharecost +
    $gstcost +
    $hocost;

$netProfit = $netAmount - $totalExpenses;
$profitLossStatus = ($netProfit >= 0) ? 'Profit' : 'Loss';
$profitMarginPercent = ($netAmount > 0) ? round(($netProfit / $netAmount) * 100, 2) : 0;
?>

<!-- Financial Snapshot & Cash Flow -->
<div class="row g-4 mb-3">
  <div class="col-lg-3">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-sack-dollar"></i> Financial Snapshot</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-chart-line text-success me-2"></i> Total Sales</span><span class="count-badge">₹<?= number_format($totalSales,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-scale-balanced text-warning me-2"></i> Profit & Loss</span><span class="count-badge">₹<?= number_format($netProfit,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-burger text-danger me-2"></i> Food Cost %</span><span class="count-badge"><?= number_format($food['FoodCostPercent'],2);?>%</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-user-tie text-info me-2"></i> Salary Cost %</span><span class="count-badge"><?= number_format($salaryCostPercent,2);?>%</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-users text-primary me-2"></i> Employee Expenses %</span><span class="count-badge"><?= number_format($employeeExpPercent,2);?>%</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-coins text-success me-2"></i> Net Profit</span><span class="count-badge">₹<?= number_format($netProfit,2);?></span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-money-bill-trend-up"></i> Cash Flow Summary</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-cash-register text-success me-2"></i> Sale Cash + Digital</span><span class="count-badge">₹<?= number_format($totalsales,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-hand-holding-dollar text-danger me-2"></i> Vendor Payment</span><span class="count-badge">₹<?= number_format($vendorPay,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-store text-warning me-2"></i> NSO Payment</span><span class="count-badge">₹<?= number_format($nsoVendorPay,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-store text-warning me-2"></i> Petty Cash</span><span class="count-badge">₹<?= number_format($PettyCashPay,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-building-user text-info me-2"></i> HO Salary</span><span class="count-badge">₹<?= number_format($hoSalary,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-user-group text-primary me-2"></i> Outlet Salary</span><span class="count-badge">₹<?= number_format($outletSalary,2);?></span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-receipt"></i> Receivable & Payable</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-arrow-up-right-from-square text-danger me-2"></i> Vendor Payable</span><span class="count-badge">₹<?= number_format($vendorPay,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-arrow-down-short-wide text-success me-2"></i> Credit Customer Receivable</span><span class="count-badge">₹<?= number_format($creditReceive,2);?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-handshake text-warning me-2"></i> Partner Payable</span><span class="count-badge">₹0k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-hand-holding-hand text-info me-2"></i> Partner Receivable</span><span class="count-badge">₹0k</span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-handshake"></i> Franchise Payout</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-building-columns text-primary me-2"></i> COFO</span><span class="count-badge">₹0k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-landmark text-success me-2"></i> FICO</span><span class="count-badge">₹0k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-contract text-warning me-2"></i> Franchise Fees</span><span class="count-badge">₹0k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-crown text-danger me-2"></i> FOFO Royalty Fees</span><span class="count-badge">₹0k</span></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Compliance & Projection -->
<div class="row g-4 mb-3">
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-bell"></i> Compliances & Alerts</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-triangle-exclamation text-danger me-2"></i> Pending Vendor Payments >30 Days</span><span class="count-badge"><?= $PendingVedPay;?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-store-slash text-warning me-2"></i> High Expense Stores >50%</span><span class="count-badge"><?php if (!empty($HighExpsense) && isset($HighExpsense[0]['ExpensePercent'])) {
    echo $HighExpsense[0]['ExpensePercent'];
} else {
    echo 0;
}?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-clock text-success me-2"></i> Cash Deposit On Time</span><span class="count-badge">Yes</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-invoice text-info me-2"></i> GST </span><span class="count-badge">Filed</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-invoice text-info me-2"></i> TDS </span><span class="count-badge">Filed</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-invoice text-info me-2"></i> PF </span><span class="count-badge">Filed</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-invoice text-info me-2"></i> PT</span><span class="count-badge">Filed</span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-chart-column"></i> Sales vs Expenses Projection</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-calendar-days text-primary me-2"></i> Last 3 Months Avg Expense</span><span class="count-badge">₹<?php if (!empty($avgexp)) {
    echo isset($avgexp['AvgExpenseLast3Months'])
        ? number_format($avgexp['AvgExpenseLast3Months'],2)
        : 0;
} else {
    echo 0;
}?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-chart-bar text-success me-2"></i> Budget vs Actual %</span><span class="count-badge">92%</span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-building"></i> CAPAX (Capital Expenditure)</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-building-wheat text-primary me-2"></i> Assets</span><span class="count-badge">₹1.2M</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-server text-success me-2"></i> IT Infra</span><span class="count-badge">₹450k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-chalkboard-user text-warning me-2"></i> Training</span><span class="count-badge">₹80k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-user-plus text-info me-2"></i> NSO Employee</span><span class="count-badge">15</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-truck-moving text-danger me-2"></i> Transportation & Handling</span><span class="count-badge">₹95k</span></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<?php 
// --------------------- Fetch Monthly Sales & Profit ---------------------
$monthlyData = [];
$sqlMonthly = "
SELECT 
    DATE_FORMAT(InvoiceDate, '%b') AS MonthName,
    YEAR(InvoiceDate) AS YearVal,
    COALESCE(SUM(NetAmount), 0) AS TotalSales
FROM (
    SELECT InvoiceDate, NetAmount FROM tbl_customer_invoice
    UNION ALL
    SELECT InvoiceDate, NetAmount FROM tbl_customer_invoice_2025
) AS combined
WHERE YEAR(InvoiceDate) = YEAR(CURDATE())
GROUP BY YEAR(InvoiceDate), MONTH(InvoiceDate)
ORDER BY MONTH(InvoiceDate);
";

$res = $conn->query($sqlMonthly);
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) {
        $month = $row['MonthName'];
        $year  = $row['YearVal'];
        $sales = $row['TotalSales'];

        // 🧮 Calculate Profit (Sales - Total Expenses)
        $sqlProfit = "
            SELECT 
                COALESCE(SUM(NetAmount),0) - COALESCE((
                    SELECT SUM(AccAmount)
                    FROM (
                        SELECT AccAmount, ExpenseDate FROM tbl_vendor_expenses WHERE MONTH(ExpenseDate)=MONTH(STR_TO_DATE('$month', '%b')) AND YEAR(ExpenseDate)=$year
                        UNION ALL
                        SELECT AccAmount, ExpenseDate FROM tbl_nso_vendor_expenses WHERE MONTH(ExpenseDate)=MONTH(STR_TO_DATE('$month', '%b')) AND YEAR(ExpenseDate)=$year
                        UNION ALL
                        SELECT AccAmount, ExpenseDate FROM tbl_expense_request WHERE MONTH(ExpenseDate)=MONTH(STR_TO_DATE('$month', '%b')) AND YEAR(ExpenseDate)=$year
                    ) AS all_exp
                ),0) AS NetProfit
            FROM (
                SELECT InvoiceDate, NetAmount FROM tbl_customer_invoice
                UNION ALL
                SELECT InvoiceDate, NetAmount FROM tbl_customer_invoice_2025
            ) AS inv
            WHERE MONTH(InvoiceDate)=MONTH(STR_TO_DATE('$month', '%b')) AND YEAR(InvoiceDate)=$year
        ";
        $profit = getValue($sqlProfit);

        $monthlyData[] = [
            'month' => $month,
            'sales' => round($sales, 2),
            'profit' => round($profit, 2)
        ];
    }
}
?>
  <!-- Graphs -->
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-chart-line text-primary me-2"></i> Sales vs Profit</h6>
        <canvas id="salesProfitChart" height="200"></canvas>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-chart-pie text-success me-2"></i> Expense Breakdown</h6>
        <canvas id="expenseChart" height="200"></canvas>
      </div>
    </div>
  </div>

</div>
<!-- Bootstrap JS + Popper.js (required for dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

<script>
  // Sales vs Profit Line
  const chartData = <?php echo json_encode($monthlyData); ?>;

const labels = chartData.map(d => d.month);
const salesData = chartData.map(d => d.sales);
const profitData = chartData.map(d => d.profit);

new Chart(document.getElementById("salesProfitChart"), {
  type: "line",
  data: {
    labels: labels,
    datasets: [
      {
        label: "Sales",
        data: salesData,
        borderColor: "#2563eb",
        fill: false,
        tension: 0.3,
        borderWidth: 2
      },
      {
        label: "Profit",
        data: profitData,
        // Use red for losses, green for profit (per point)
        segment: {
          borderColor: ctx => ctx.p1.parsed.y < 0 ? "#ef4444" : "#10b981",
        },
        pointBackgroundColor: profitData.map(v => v < 0 ? "#ef4444" : "#10b981"),
        pointRadius: 4,
        fill: {
          target: 'origin', // Fill above/below 0 line differently
          below: 'rgba(239, 68, 68, 0.15)',  // red shade for negative
          above: 'rgba(16, 185, 129, 0.15)'  // green shade for positive
        },
        tension: 0.3,
        borderWidth: 2
      }
    ]
  },
  options: {
    responsive: true,
    interaction: {
      intersect: false,
      mode: 'index'
    },
    plugins: {
      legend: { position: 'top' },
      title: { display: true, text: 'Sales vs Profit (Current Year)' },
      tooltip: {
        callbacks: {
          label: ctx => `₹${ctx.formattedValue}`
        }
      }
    },
    scales: {
      y: {
        beginAtZero: false,
        title: { display: true, text: 'Amount (₹)' },
        ticks: {
          callback: value => '₹' + value.toLocaleString()
        },
        grid: { color: value => value.tick.value === 0 ? '#000' : '#ddd' }
      },
      x: {
        grid: { display: false }
      }
    }
  }
});

  // Expense Pie
  new Chart(document.getElementById("expenseChart"), {
    type:"doughnut",
    data:{
      labels:["Food","Salary","Rent","Marketing","Other"],
      datasets:[{data:[32,18,12,8,30],backgroundColor:["#f43f5e","#3b82f6","#f59e0b","#10b981","#8b5cf6"]}]
    },
    options:{cutout:"70%"}
  });
  
   // Simple search filter (example: filter list items/cards by text)
  document.getElementById("searchBox").addEventListener("keyup", function() {
    let search = this.value.toLowerCase();
    document.querySelectorAll(".list-group-item").forEach(item => {
      item.style.display = item.textContent.toLowerCase().includes(search) ? "" : "none";
    });
  });

  // Date filter apply (example only - integrate with backend/data)
  document.getElementById("applyFilter").addEventListener("click", function() {
    let from = document.getElementById("fromDate").value;
    let to = document.getElementById("toDate").value;
    alert(`Filter applied from ${from} to ${to}`);
  });

  // Quick Range (example logic)
  document.querySelectorAll(".range").forEach(el=>{
    el.addEventListener("click", function(){
      let range = this.dataset.range;
      alert("Quick Range Selected: "+range);
    });
  });
</script>
<!-- 3) Put this JS before </body> (or in your main JS file) -->
<script>
(function(){
  const loader = document.getElementById('global-page-loader');

  // Hide loader after window load (all resources loaded)
  function hideOnLoad() {
    // small delay so user sees smooth fade
    setTimeout(() => {
      loader.classList.add('hidden');
      // optional: remove from DOM after animation to free memory
      setTimeout(() => {
        if (loader && loader.parentNode) loader.parentNode.removeChild(loader);
      }, 400);
    }, 120); // 120ms short delay for visual polish
  }

  if (document.readyState === 'complete') {
    // already loaded
    hideOnLoad();
  } else {
    // wait for full page load (images, css, fonts)
    window.addEventListener('load', hideOnLoad, { once: true });
  }

  // EXPORT helper functions to show/hide loader manually (useful for AJAX)
  window.showLoader = function() {
    // if loader removed earlier, recreate minimal overlay
    let el = document.getElementById('global-page-loader');
    if (!el) {
      el = document.createElement('div');
      el.id = 'global-page-loader';
      el.innerHTML = '<div class="loader-box"><div class="loader-spinner" aria-hidden="true"></div><div class="loader-text">Loading — please wait...</div></div>';
      document.body.appendChild(el);
    } else {
      el.classList.remove('hidden');
    }
  };

  window.hideLoader = function() {
    const el = document.getElementById('global-page-loader');
    if (el) {
      el.classList.add('hidden');
      setTimeout(() => { if (el.parentNode) el.parentNode.removeChild(el); }, 400);
    }
  };

  // Optional: if you want loader to hide earlier after X ms (fallback)
  // setTimeout(hideOnLoad, 10000); // hide after 10s in case 'load' never fires
})();
</script>

</body>
</html>
