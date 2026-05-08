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
  <title>Stock Dashboard</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    body{background:#f8fafc;font-family:'Inter',sans-serif;}
    .card{border:0;border-radius:1rem;box-shadow:0 6px 14px rgba(0,0,0,.08);}
    .section-header{background:linear-gradient(135deg,#10b981,#3b82f6);color:#fff;
      padding:.6rem 1rem;border-radius:.8rem .8rem 0 0;font-weight:600;
      display:flex;align-items:center;gap:.5rem;}
    .list-group-item{border:0;padding:.6rem .2rem;
      display:flex;justify-content:space-between;align-items:center;font-size:.95rem;}
    .count-badge{font-weight:700;color:#111827;}
    .chart-card{padding:20px;}
  </style>
</head>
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
  <span class="subtle text-muted">Stock • Analytics</span>
</div>

     
      <!-- Filters -->
      <div class="d-flex align-items-center gap-3">

        <!-- 🔍 Search Filter -->
        <div class="input-group" style="width:250px;">
          <span class="input-group-text"><i class="fa-solid fa-search"></i></span>
          <input type="text" id="searchBox" class="form-control" placeholder="Search...">
        </div>

       <form method="POST" class="d-flex align-items-center gap-2">
      <div class="input-group">
        <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
        <input type="date" class="form-control" name="FromDate" id="fromDate" value="<?= $_REQUEST['FromDate'] ?? date('Y-m-d') ?>">
        <span class="input-group-text">to</span>
        <input type="date" class="form-control" name="ToDate" id="toDate" value="<?= $_REQUEST['ToDate'] ?? date('Y-m-d') ?>">
        <button type="submit" name="calendar" value="custom" class="btn btn-primary">
          <i class="fa-solid fa-filter"></i> Apply
        </button>
      </div>

      <div class="dropdown">
        <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">Quick Range</button>
        <ul class="dropdown-menu dropdown-menu-end">
          <li><button class="dropdown-item" type="submit" name="calendar" value="today">Today</button></li>
          <li><button class="dropdown-item" type="submit" name="calendar" value="yesterday">Yesterday</button></li>
          <li><button class="dropdown-item" type="submit" name="calendar" value="week">Last 7 Days</button></li>
          <li><button class="dropdown-item" type="submit" name="calendar" value="month">This Month</button></li>
        </ul>
      </div>
    </form>
      </div>
    </div>
  </nav>
  
  <?php 
  // ---------- DATE FILTER ----------
$dateFilter = "";
$godownDateFilter = "";
$transferDateFilter = "";

if (isset($_POST['calendar'])) {
    if ($_POST['calendar'] == "Today") {
        // Up to today
        $dateFilter       = " AND DATE(p.CreatedDate) <= CURDATE() ";
        $godownDateFilter = " AND DATE(g.StockDate) <= CURDATE() ";
        // Transfer only today
        $transferDateFilter = " AND DATE(StockDate) = CURDATE() ";
    }
    elseif ($_POST['calendar'] == "yesterday") {
        // Up to yesterday
        $dateFilter       = " AND DATE(p.CreatedDate) <= CURDATE() - INTERVAL 1 DAY ";
        $godownDateFilter = " AND DATE(g.StockDate) <= CURDATE() - INTERVAL 1 DAY ";
        // Transfer only yesterday
        $transferDateFilter = " AND DATE(StockDate) = CURDATE() - INTERVAL 1 DAY ";
    }
    elseif ($_POST['calendar'] == "week") {
        // Up to today (week cumulative)
        $dateFilter       = " AND DATE(p.CreatedDate) <= CURDATE() ";
        $godownDateFilter = " AND DATE(g.StockDate) <= CURDATE() ";
        // Transfer only current week
        $transferDateFilter = " AND YEARWEEK(StockDate,1) = YEARWEEK(CURDATE(),1) ";
    }
    elseif ($_POST['calendar'] == "month") {
        // Up to today (month cumulative)
        $dateFilter       = " AND DATE(p.CreatedDate) <= CURDATE() ";
        $godownDateFilter = " AND DATE(g.StockDate) <= CURDATE() ";
        // Transfer only current month
        $transferDateFilter = " AND DATE_FORMAT(StockDate,'%Y-%m') = DATE_FORMAT(CURDATE(),'%Y-%m') ";
    }
    elseif ($_POST['calendar'] == "custom") {
        if (!empty($_POST['FromDate']) && !empty($_POST['ToDate'])) {
            $from = $_POST['FromDate'];
            $to   = $_POST['ToDate'];
            // Up to custom end date
            $dateFilter       = " AND DATE(p.CreatedDate) <= '$to' ";
            $godownDateFilter = " AND DATE(g.StockDate) <= '$to' ";
            // Transfer only between custom range
            $transferDateFilter = " AND DATE(StockDate) BETWEEN '$from' AND '$to' ";
        }
    }
}




// ---------- STOCK QUERIES ----------
$filterApplied = (
    (isset($_POST['ZoneId']) && $_POST['ZoneId'] != "all") || 
    (isset($_POST['SubZoneId']) && $_POST['SubZoneId'] != "all") || 
    (isset($_POST['FrId']) && $_POST['FrId'] != "all") || 
    (isset($_POST['GodownId']) && $_POST['GodownId'] != "all")
);

if ($filterApplied) {
    // Use franchise products table with joins
    $join = " INNER JOIN tbl_users u ON u.id = p.CreatedBy WHERE p.Status=1 AND p.checkstatus=1";

    if ($_POST['ZoneId'] != "all") {
        $zoneId = $_POST['ZoneId'];
        $join .= " AND u.ZoneId='$zoneId' ";
    }
    if ($_POST['SubZoneId'] != "all") {
        $subZoneId = $_POST['SubZoneId'];
        $join .= " AND u.SubZoneId='$subZoneId' ";
    }
    if ($_POST['FrId'] != "all") {
        $frId = $_POST['FrId'];
        $join .= " AND p.CreatedBy='$frId' ";
    }
    if ($_POST['GodownId'] != "all") {
        $godownId = $_POST['GodownId'];
        $join .= " AND u.id='$godownId' ";
        $godownFilter = " AND GodownId='$godownId' ";
    } else {
        $godownFilter = "";
    }

    $totalProducts = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join $dateFilter")['c'];
    $mrpProducts     = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=0 AND p.ProdType2=1")['c'];
    $makingProd      = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=0 AND p.ProdType2=2")['c'];
    $godownProd      = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=0 AND p.ProdType2=3")['c'];
    $rawProd         = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=1")['c'];
    $crossSaleProd   = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND p.ProdType=0 AND p.CrossSell=1")['c'];

   $totalGodownStock = getRecord("
    SELECT 
        COALESCE(SUM(CASE WHEN g.Status='Cr' THEN g.Qty ELSE 0 END),0) -
        COALESCE(SUM(CASE WHEN g.Status='Dr' THEN g.Qty ELSE 0 END),0) AS qty
    FROM tbl_godown_raw_prod_stock_2025 g
    INNER JOIN tbl_cust_products2 p ON g.ProdId = p.id
    WHERE 1=1 $godownFilter $godownDateFilter
      AND p.ProdType = 0 
      AND p.ProdType2 IN (3)
")['qty'];

/*$totalGodownStock = getRecord("
    SELECT 
        COALESCE(SUM(CASE WHEN g.Status='Cr' THEN g.Qty ELSE 0 END),0) AS qty
    FROM tbl_godown_raw_prod_stock_2025 g
    INNER JOIN tbl_cust_products2 p ON g.ProdId = p.id
    WHERE 1=1 $godownFilter $godownDateFilter
      AND p.ProdType = 0 
      AND p.ProdType2 = 3
")['qty'];
*/


    // Transfer stock Godown → Franchise from same table
    $transferStock = getRecord("
    SELECT COALESCE(SUM(TotQty),0) AS qty 
    FROM tbl_transfer_godown_raw_prod_stock_2025 
    WHERE 1=1 $godownFilter $transferDateFilter
")['qty'];
    
    $availableStock   = getRecord("SELECT COALESCE(SUM(p.StockQty),0) AS qty FROM tbl_cust_products_2025 p $join")['qty'];
    $outOfStock       = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products_2025 p $join AND (p.StockQty=0 OR p.StockQty IS NULL)")['c'];

} else {
    // Default on page load → Master table
    $totalProducts   = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE Status=1")['c'];
    $mrpProducts     = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=0 AND ProdType2=1 AND Status=1")['c'];
    $makingProd      = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=0 AND ProdType2=2 AND Status=1")['c'];
    $godownProd      = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=0 AND ProdType2=3 AND Status=1")['c'];
    $rawProd         = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=1 AND Status=1 AND OldNew=1")['c'];
    $crossSaleProd   = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE ProdType=0 AND CrossSell=1 AND Status=1")['c'];

     // Godown stock (all godowns)
 $totalGodownStock = getRecord("
    SELECT 
        COALESCE(SUM(CASE WHEN g.Status='Cr' THEN g.Qty ELSE 0 END),0) -
        COALESCE(SUM(CASE WHEN g.Status='Dr' THEN g.Qty ELSE 0 END),0) AS qty
    FROM tbl_godown_raw_prod_stock_2025 g
    INNER JOIN tbl_cust_products2 p ON g.ProdId = p.id
    WHERE 1=1 $godownFilter $godownDateFilter
      AND p.ProdType = 0 
      AND p.ProdType2 IN (3)
")['qty'];

$totalavailblestock = getRecord("SELECT SUM(Balance) AS TotalAvailableStock FROM ( SELECT s.ProdId, (SUM(CASE WHEN s.Status='Cr' THEN s.Qty ELSE 0 END) - SUM(CASE WHEN s.Status='Dr' THEN s.Qty ELSE 0 END)) AS Balance FROM tbl_cust_prod_stock_2025 s INNER JOIN tbl_cust_products_2025 tc ON s.ProdId = tc.id WHERE tc.ProdType = 0 AND tc.ProdType2 = 1 GROUP BY s.ProdId ) AS stock_summary
")['TotalAvailableStock'];

/*$totalhighconsumption = getRecord("SELECT 
  s.ProdId,
  p.ProdName,
  SUM(CASE WHEN s.Status='Dr' THEN s.Qty ELSE 0 END) AS TotalConsumed
FROM tbl_cust_prod_stock_2025 s
INNER JOIN tbl_cust_products_2025 p 
  ON s.ProdId = p.id
WHERE p.ProdType = 0
  AND p.ProdType2 = 1
GROUP BY s.ProdId
ORDER BY TotalConsumed DESC
LIMIT 5
")['TotalConsumed'];

$totallowconsumption = getRecord("SELECT 
  s.ProdId,
  p.ProdName,
  SUM(CASE WHEN s.Status='Dr' THEN s.Qty ELSE 0 END) AS TotalConsumed
FROM tbl_cust_prod_stock_2025 s
INNER JOIN tbl_cust_products_2025 p 
  ON s.ProdId = p.id
WHERE p.ProdType = 0
  AND p.ProdType2 = 1
GROUP BY s.ProdId
ORDER BY TotalConsumed ASC
LIMIT 5
")['TotalConsumed'];*/

/*$totalPurchase = getRecord("
  SELECT SUM(Qty) AS TotalPurchaseQty
  FROM tbl_godown_raw_prod_stock_2025
  WHERE Status = 'Cr'
")['TotalPurchaseQty'];

$totalTransfer = getRecord("
  SELECT SUM(Qty) AS TotalTransferQty
  FROM tbl_godown_raw_prod_stock_2025
  WHERE Status = 'Dr'
")['TotalTransferQty'];*/

$totalgodownstock = getRecord("SELECT SUM(TotalCr) AS TotalCr, SUM(TotalDr) AS TotalDr,SUM(BalQty) AS TotalBalQty FROM (SELECT p.id AS ProdId, p.ProductName, p.BarcodeNo, p.CreatedBy AS FrId, tcc.Name AS CatName, COALESCE(p.MinQty, 0) AS MinQty, p.PurchasePrice, p.MinPrice, COALESCE(SUM(CASE WHEN s.Status='Cr' THEN s.Qty ELSE 0 END), 0) AS TotalCr, COALESCE(SUM(CASE WHEN s.Status='Dr' THEN s.Qty ELSE 0 END), 0) AS TotalDr, (COALESCE(SUM(CASE WHEN s.Status='Cr' THEN s.Qty ELSE 0 END), 0) - COALESCE(SUM(CASE WHEN s.Status='Dr' THEN s.Qty ELSE 0 END), 0)) AS BalQty FROM tbl_cust_products2 p INNER JOIN tbl_cust_category_2025 tcc ON p.CatId = tcc.id INNER JOIN tbl_godown_raw_prod_stock_2025 s ON s.ProdId = p.id WHERE p.ProdType = 0 AND p.ProdType2 = 3 GROUP BY p.id HAVING BalQty > 0 ORDER BY p.ProductName ASC) as a");
$totalsellqty = getRecord("SELECT SUM(TotalSoldQty) AS TotalSoldQty FROM(SELECT p.id AS ProdId, p.ProductName, SUM(i.Qty) AS TotalSoldQty FROM tbl_cust_products2 p INNER JOIN tbl_godown_raw_prod_stock_2025 g ON p.id = g.ProdId INNER JOIN tbl_customer_invoice_details_2025 i ON i.ProdId = p.id WHERE p.ProdType = 0 AND p.ProdType2 IN (1,3) GROUP BY p.id ORDER BY TotalSoldQty DESC) as a")['TotalSoldQty'];
$totalfrtofr = getRecord("SELECT 
  SUM(Qty) AS TotalTransferredQty
FROM tbl_transfer_franchise_prod_stock_items_2025;
")['TotalTransferredQty'];
    // Transfer stock Godown → Franchise
   $transferStock = getRecord("
    SELECT COALESCE(SUM(TotQty),0) AS qty 
    FROM tbl_transfer_godown_raw_prod_stock_2025 
    WHERE 1=1 $godownFilter $transferDateFilter
")['qty'];
    
    $availableStock   = getRecord("SELECT COALESCE(SUM(StockQty),0) AS qty FROM tbl_cust_products2 WHERE Status=1")['qty'];
    $outOfStock       = getRecord("SELECT COUNT(*) AS c FROM tbl_cust_products2 WHERE Status=1 AND (StockQty=0 OR StockQty IS NULL)")['c'];
}


?>

<!-- Products & Stocks -->
<div class="row g-4 mb-3">
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-boxes-stacked"></i> Products</div>
      <div class="p-3">
        <ul class="list-group">
             <a href="stockdashboard/total-products.php"
   onclick="return openFilteredPopup(this);" 
   class="text-decoration-none text-dark">
  <li class="list-group-item">
    <span><i class="fa-solid fa-list text-primary me-2"></i> Total</span>
    <span class="count-badge"><?= $mrpProducts+$makingProd+$rawProd+$godownProd; ?></span>
  </li>
</a>


         
          <li class="list-group-item"><span><i class="fa-solid fa-indian-rupee-sign text-success me-2"></i> MRP</span><span class="count-badge"><?= $mrpProducts; ?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-industry text-warning me-2"></i> Making</span><span class="count-badge"><?= $makingProd; ?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-box-open text-info me-2"></i> Raw</span><span class="count-badge"><?= $rawProd; ?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-ellipsis text-secondary me-2"></i> Others</span><span class="count-badge"><?= $godownProd; ?></span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-cubes"></i> Stocks</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-box text-primary me-2"></i> Total MRP Stocks</span><span class="count-badge"><?= $totalavailblestock;?></span></li>
          <!--<li class="list-group-item"><span><i class="fa-solid fa-chart-line text-success me-2"></i> One Month Mileage</span><span class="count-badge">25%</span></li>-->
          <!--<li class="list-group-item"><span><i class="fa-solid fa-filter text-warning me-2"></i> Category Stock </span><span class="count-badge">10</span></li>-->
          <li class="list-group-item"><span><i class="fa-solid fa-arrow-trend-up text-danger me-2"></i> High Consumption Top 5</span><span class="count-badge">5</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-arrow-trend-down text-secondary me-2"></i> Low Consumption Top 5</span><span class="count-badge">5</span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-truck-ramp-box"></i> Purchase & Sales</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-cart-shopping text-primary me-2"></i> Total Purchase</span><span class="count-badge"><?= $totalgodownstock['TotalCr'];?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-right-left text-info me-2"></i> Total Transfer</span><span class="count-badge"><?= $totalgodownstock['TotalDr'];?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-sack-dollar text-success me-2"></i> Total Sales</span><span class="count-badge"><?= $totalsellqty;?></span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-people-carry-box text-warning me-2"></i> FR to FR Transfer</span><span class="count-badge"><?= $totalfrtofr;?></span></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Audit, Dump, Assets, Wastage -->
<div class="row g-4 mb-3">
  <div class="col-lg-3">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-clipboard-check"></i> Stock Audit</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-scale-unbalanced text-danger me-2"></i> Stock Difference</span><span class="count-badge">₹25k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-hourglass-half text-warning me-2"></i> Pending Audit</span><span class="count-badge">8</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-exclamation-circle text-primary me-2"></i> Actionable</span><span class="count-badge">3</span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-trash"></i> Dump Stock</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-chart-pie text-success me-2"></i> One Month Mileage</span><span class="count-badge">12%</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-boxes-packing text-danger me-2"></i> Sales Qty</span><span class="count-badge">230</span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-warehouse"></i> Assets</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-building-columns text-primary me-2"></i> Total Assets Value</span><span class="count-badge">₹2.5M</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-magnifying-glass-minus text-danger me-2"></i> Missing Assets</span><span class="count-badge">6</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-truck text-info me-2"></i> Transfer</span><span class="count-badge">15</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-trash-can text-warning me-2"></i> Dump Assets</span><span class="count-badge">3</span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-3">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-percent"></i> Wastage & Variance</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-circle-exclamation text-danger me-2"></i> Wastage %</span><span class="count-badge">3.5%</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-tag text-success me-2"></i> Discount %</span><span class="count-badge">5%</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-utensils text-warning me-2"></i> Staff Food %</span><span class="count-badge">2%</span></li>
        </ul>
      </div>
    </div>
  </div>
</div>


  <!-- Graphs Section -->
  <div class="row g-4">
    <div class="col-lg-6">
        <div class="row g-4">
            <div class="col-lg-12">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-chart-line text-primary me-2"></i> Sales vs Purchase</h6>
        <canvas id="salesChart" height="200"></canvas>
      </div>
    </div>
     <div class="col-lg-12">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-industry text-warning me-2"></i> Wastage Trend</h6>
        <canvas id="wastageChart" height="200"></canvas>
      </div>
    </div>
    <div class="col-lg-12">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-box text-danger me-2"></i> High vs Low Consumption</h6>
        <canvas id="consumptionChart" height="200"></canvas>
      </div>
    </div>
    </div>
    </div>
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-chart-pie text-success me-2"></i> Stock Category Split</h6>
        <canvas id="stockChart" height="200"></canvas>
      </div>
    </div>
  </div>

  

</div>
<!-- Bootstrap JS + Popper.js (required for dropdowns) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>

<script>
function setCalendar(value) {
  document.getElementById('SelectedCalendar').value = value;
}

function formatDateLocal(date) {
  const year = date.getFullYear();
  const month = String(date.getMonth() + 1).padStart(2, '0');
  const day = String(date.getDate()).padStart(2, '0');
  return `${year}-${month}-${day}`;
}

function openFilteredPopup(link) {
  const calendar = document.getElementById('SelectedCalendar')?.value || 'custom';
  let fromDate, toDate;
  const today = new Date();

  switch (calendar) {
    case 'today':
      fromDate = toDate = formatDateLocal(today);
      break;
    case 'yesterday':
      const y = new Date();
      y.setDate(today.getDate() - 1);
      fromDate = toDate = formatDateLocal(y);
      break;
    case 'week':
      const weekAgo = new Date();
      weekAgo.setDate(today.getDate() - 6);
      fromDate = formatDateLocal(weekAgo);
      toDate = formatDateLocal(today);
      break;
    case 'month':
      const firstDay = new Date(today.getFullYear(), today.getMonth(), 1);
      const lastDay = new Date(today.getFullYear(), today.getMonth() + 1, 0);
      fromDate = formatDateLocal(firstDay);
      toDate = formatDateLocal(lastDay);
      break;
    default:
      fromDate = document.getElementById('fromDate')?.value || '';
      toDate = document.getElementById('toDate')?.value || '';
      break;
  }

  const url = `${link.getAttribute('href')}?FromDate=${encodeURIComponent(fromDate)}&ToDate=${encodeURIComponent(toDate)}&calendar=${encodeURIComponent(calendar)}`;

  // ✅ Must return false to prevent default, but ensure window.open executes immediately
  window.open(url, '_blank', 'width=1200,height=600,left=50,top=50,scrollbars=yes,resizable=yes');
  return false;
}

  // Sales vs Purchase Line Chart
  new Chart(document.getElementById("salesChart"), {
    type:"line",
    data:{ labels:["Jan","Feb","Mar","Apr","May","Jun"], 
      datasets:[
        {label:"Purchase",data:[120,150,130,160,180,200],borderColor:"#3b82f6",fill:false},
        {label:"Sales",data:[100,140,120,150,170,190],borderColor:"#10b981",fill:false}
      ] }
  });

  // Stock Category Pie Chart
  new Chart(document.getElementById("stockChart"), {
    type:"doughnut",
    data:{ labels:["MRP","Raw","Making","Others"], 
      datasets:[{data:[400,300,200,100],backgroundColor:["#3b82f6","#f59e0b","#10b981","#ef4444"]}] },
    options:{ cutout:"70%" }
  });

  // Wastage Bar Chart
  new Chart(document.getElementById("wastageChart"), {
    type:"bar",
    data:{ labels:["Wastage","Discount","Staff Food"], 
      datasets:[{label:"%",data:[3.5,5,2],backgroundColor:["#ef4444","#3b82f6","#10b981"]}] },
    options:{scales:{y:{beginAtZero:true,max:10}}}
  });

  // High vs Low Consumption Chart
  new Chart(document.getElementById("consumptionChart"), {
    type:"bar",
    data:{ labels:["High Top 5","Low Top 5"], 
      datasets:[{label:"Consumption",data:[500,200],backgroundColor:["#6366f1","#f97316"]}] },
    options:{scales:{y:{beginAtZero:true}}}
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
</body>
</html>
