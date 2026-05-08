<?php
// feedback_dashboard.php
// Requires: config.php with $conn (mysqli connection)
// Create folder "uploads" writable by webserver for image upload
session_start();
include 'config.php';
include 'auth.php';
header('Content-Type: text/html; charset=utf-8');

// --- Handle image upload from filter form (optional) ---
$uploadedImage = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['filterImage']) && $_FILES['filterImage']['error'] === UPLOAD_ERR_OK) {
    $uploaddir = __DIR__ . '/uploads/';
    if (!is_dir($uploaddir)) mkdir($uploaddir, 0755, true);
    $f = $_FILES['filterImage'];
    $ext = strtolower(pathinfo($f['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg','jpeg','png','gif','webp'];
    if (in_array($ext, $allowed)) {
        $newName = 'filter_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . $ext;
        $dest = $uploaddir . $newName;
        if (move_uploaded_file($f['tmp_name'], $dest)) {
            // Relative path for use in HTML
            $uploadedImage = 'uploads/' . $newName;
        }
    }
}

// --- Date filter defaults (GET preferred) ---
$defaultFrom = "2025-04-01";
$today       = date("Y-m-d");

// If query string contains from & to → use them
$from_s = isset($_GET['from']) && !empty($_GET['from']) ? $_GET['from'] : $defaultFrom;
$to_s   = isset($_GET['to'])   && !empty($_GET['to'])   ? $_GET['to']   : $today;

// Build date condition (assuming CreatedDate stored as 'YYYY-MM-DD')
$dateWhere = " AND (f.CreatedDate BETWEEN '".mysqli_real_escape_string($conn, $from_s)."' AND '".mysqli_real_escape_string($conn, $to_s)."') ";

// --- Summary Stats (with date filter) ---
$total_q = "SELECT COUNT(*) AS c FROM tbl_customer_feedback f WHERE 1=1 $dateWhere";
$total = mysqli_fetch_assoc(mysqli_query($conn, $total_q))['c'] ?? 0;

$avg_q   = "SELECT ROUND(AVG(CAST(f.Experience AS DECIMAL(4,2))),1) AS a 
            FROM tbl_customer_feedback f WHERE f.Experience != '' $dateWhere";
$avg = mysqli_fetch_assoc(mysqli_query($conn, $avg_q))['a'] ?? 0;

$happy_q = "SELECT COUNT(*) AS c FROM tbl_customer_feedback f WHERE f.Experience >= 4 $dateWhere";
$happy = mysqli_fetch_assoc(mysqli_query($conn, $happy_q))['c'] ?? 0;

$outlets_q = "SELECT COUNT(DISTINCT f.FrId) AS c FROM tbl_customer_feedback f WHERE f.FrId!='' $dateWhere";
$outlets = mysqli_fetch_assoc(mysqli_query($conn, $outlets_q))['c'] ?? 0;

// --- Experience counts for chart (1..5) ---
$expCounts = [];
for ($i=1; $i<=5; $i++){
    $q = "SELECT COUNT(*) AS c 
          FROM tbl_customer_feedback f 
          WHERE f.Experience='$i' $dateWhere";
    $expCounts[] = (int)(mysqli_fetch_assoc(mysqli_query($conn, $q))['c'] ?? 0);
}

// --- Recent Feedback (Top 10) ---
$feedbacks_q = "SELECT f.*, u.ShopName
                FROM tbl_customer_feedback f
                LEFT JOIN tbl_users u ON f.FrId = u.id
                WHERE 1=1 $dateWhere
                ORDER BY f.id DESC
                ";
$feedbacks = mysqli_query($conn, $feedbacks_q);

// --- Top 10 outlets (FrId join tbl_users) ---
$topOutlets_q = "SELECT f.FrId, u.ShopName,
        ROUND(AVG(CAST(f.Experience AS DECIMAL(4,2))),2) AS avgExp,
        COUNT(*) AS total
        FROM tbl_customer_feedback f
        LEFT JOIN tbl_users u ON f.FrId = u.id
        WHERE f.FrId != ''  $dateWhere
        GROUP BY f.FrId
        HAVING total > 0
        ORDER BY avgExp DESC, total DESC
        ";
$topOutlets = mysqli_query($conn, $topOutlets_q);

// --- Bottom 10 outlets ---
$bottomOutlets_q = "SELECT f.FrId, u.ShopName,
        ROUND(AVG(CAST(f.Experience AS DECIMAL(4,2))),2) AS avgExp,
        COUNT(*) AS total
        FROM tbl_customer_feedback f
        LEFT JOIN tbl_users u ON f.FrId = u.id
        WHERE f.FrId != ''  $dateWhere
        GROUP BY f.FrId
        HAVING total > 0
        ORDER BY avgExp ASC, total DESC
        ";
$bottomOutlets = mysqli_query($conn, $bottomOutlets_q);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>Customer Feedback Dashboard</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.umd.js"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- DataTables Main -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">

<!-- DataTables Buttons -->
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.1/css/buttons.dataTables.min.css">

<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jszip@3.10.1/dist/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>



  <style>
    /* --- Modern analytics style --- */
    /* --- Modern analytics style --- */
:root{
  --accent: #0F5A4A;     /* Logo Green */
  --gold: #e1a04a;       /* Logo Gold */
  --muted: #6b7280;
  --card-bg: #ffffff;
  --soft: rgba(15,90,74,0.08);
  --radius: 14px;
}

body{
  font-family: "Poppins", system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
  background: linear-gradient(180deg,#f6f9ff 0%, #fbfdff 100%);
  color:#223;
  padding:18px 12px;
}

.topbar {
  display:flex; gap:12px; align-items:center; justify-content:space-between; margin-bottom:14px;
}

.table>:not(caption)>*>* { padding: 0px; }

/* ✅ Home button updated */
.home-btn {
  background: linear-gradient(90deg,#0F5A4A,#0F5A4A);
  color:#fff; border:none; padding:8px 14px;
  border-radius:10px;
  box-shadow:0 6px 18px rgba(15,90,74,0.18);
}
.home-btn i{ margin-right:8px; }

.filter-card {
  background:var(--card-bg);
  border-radius:12px;
  padding:12px;
  box-shadow:0 8px 30px rgba(18,38,63,0.04);
  display:flex; gap:10px; align-items:center;
}

.metrics {
  display:grid;
  grid-template-columns: repeat(4,1fr);
  gap:18px;
  margin-top:18px;
}

.metric-card{
  background:var(--card-bg);
  border-radius:var(--radius);
  padding:20px;
  box-shadow:0 8px 20px rgba(18,38,63,0.04);
}

.metric-value{
  font-size:20px;
  font-weight:700;
  margin-top:8px;
  color:#0F5A4A; /* ✅ updated */
}

.metric-sub{ color:var(--muted); font-size:13px; margin-top:6px; }

.chart-container {
  background:var(--card-bg);
  border-radius:var(--radius);
  padding:18px;
  box-shadow:0 8px 20px rgba(18,38,63,0.04);
}

/* ✅ Table header colors updated */
.table thead th {
  background: linear-gradient(90deg,#ecf7f4,#ffffff);
  color: #0F5A4A;
  border-bottom: 2px solid rgba(15,90,74,0.15);
}

.badge-small { font-size:13px; padding:6px 8px; border-radius:8px; }

.upload-preview {
  max-height:64px;
  border-radius:8px;
  object-fit:cover;
  box-shadow:0 6px 18px rgba(15,23,42,0.05);
}

@media (max-width:980px){
  .metrics{ grid-template-columns: repeat(2,1fr); }
}
@media (max-width:520px){
  .metrics{ grid-template-columns: 1fr; }
}

.card-title-badge { display:flex; gap:10px; align-items:center; margin-bottom:8px; }

/* ✅ Apply button updated */
.apply-btn {
  background: linear-gradient(90deg,#0F5A4A,#0F5A4A);
  color:#fff; border:none; padding:8px 12px; border-radius:10px;
}

.small-muted { color:#7b8aa3; font-size:13px; }

.section-row {
  margin-top:18px;
  display:grid;
  grid-template-columns: 1fr 1fr;
  gap:18px;
}
@media (max-width:980px){ .section-row { grid-template-columns: 1fr; } }

/* Beautiful Table Style */
.custom-table {
  width: 100%;
  border-collapse: separate;
  border-spacing: 0 8px;
}

.custom-table thead th {
  background: linear-gradient(90deg, #ecf7f4, #ffffff);
  color: #0F5A4A;
  padding: 12px;
  font-weight: 700;
  text-transform: uppercase;
  font-size: 13px;
  border-bottom: 2px solid rgba(15,90,74,0.18);
}

.custom-table tbody tr {
  background: #ffffff;
  box-shadow: 0 4px 12px rgba(0,0,0,0.04);
  border-radius: 12px;
  transition: 0.25s ease;
}

.custom-table tbody tr:hover {
  transform: scale(1.01);
  box-shadow: 0 6px 16px rgba(0,0,0,0.08);
}

.custom-table tbody td {
  padding: 12px 14px;
  font-size: 14px;
  border-top: none;
}

/* ✅ Badges updated */
.badge-rating-green {
  background: #0F5A4A;
  color: #fff;
  padding: 6px 10px;
  border-radius: 8px;
  font-weight: 600;
}

.badge-rating-red {
  background: #e1a04a;
  color: #000;
  padding: 6px 10px;
  border-radius: 8px;
  font-weight: 600;
}

.badge-count {
  background: #0F5A4A;
  color: white;
  padding: 5px 8px;
  border-radius: 8px;
  font-weight: 600;
}

/* ✅ Section title boxes updated */
.section-title-box {
  background: #f8fafc;
  padding: 12px 18px;
  border-radius: 12px;
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 10px;
  border-left: 4px solid #0F5A4A;
}
.section-title-box.red {
  border-left: 4px solid #e1a04a;
}

.section-title {
  font-weight: 700;
  font-size: 17px;
  color: #0F5A4A;
}

.metric-link {
  text-decoration: none !important;
  color: inherit !important;
}

/* ✅ Excel buttons updated */
.excel-btn {
  background: #0F5A4A;
  border: none;
  padding: 6px 12px;
  border-radius: 8px;
  color: white;
  font-size: 16px;
  cursor: pointer;
  transition: 0.2s;
}
.excel-btn:hover { background: #0b463a; }

/* ✅ Pagination updated */
.dataTables_wrapper .dataTables_paginate .paginate_button.current {
  background: #0F5A4A !important;
  color: #fff !important;
  border: none !important;
}

.dataTables_wrapper .dataTables_paginate .paginate_button:hover {
  background: #ecf7f4 !important;
  color: #000 !important;
}

/* ✅ DataTable export buttons */
.dt-button {
  background: #0F5A4A !important;
  color: #fff !important;
  font-size: 13px !important;
  padding: 6px 12px !important;
  border-radius: 8px !important;
  border: none !important;
  margin-bottom: 8px;
}


.dt-top-container {
    width: 100%;
    padding-bottom: 8px;
}

.dt-buttons {
    margin-left: auto !important;  /* Move buttons to RIGHT */
}

.dataTables_filter {
    display: none !important;   /* Remove search */
}

.dataTables_info {
    display: none !important;   /* Remove info */
}

  </style>
</head>
<body>

<div class="container-fluid">

  <!-- TOP BAR: Home + Title + Date Filters -->
  <div class="topbar">
    <div style="display:flex; gap:12px; align-items:center;">
      <button class="home-btn" onclick="history.back();"><i class="fa-solid fa-house"></i> Home</button>
      <div>
        <h4 style="margin:0; font-weight:700; color:#0b5ed7;"><i class="fa-solid fa-chart-line"></i> Customer Feedback Dashboard</h4>
        <div class="small-muted">Sales • Analytics</div>
      </div>
    </div>

    <!-- Filter area (form GET for date filter) -->
    <form id="filterForm" class="filter-card" method="get" enctype="multipart/form-data" action="">
      <div style="display:flex; gap:10px; align-items:center;">
        <label class="small-muted" style="font-weight:600;">From</label>
        <input type="date" name="from" value="<?= htmlspecialchars($from_s) ?>" class="form-control form-control-sm" />
      </div>

      <div style="display:flex; gap:10px; align-items:center;">
        <label class="small-muted" style="font-weight:600;">To</label>
        <input type="date" name="to" value="<?= htmlspecialchars($to_s) ?>" class="form-control form-control-sm" />
      </div>
      
      
<!--
      <div style="display:flex; gap:10px; align-items:center;">
        <label class="small-muted" style="font-weight:600;">Attach Image</label>
        <input type="file" name="filterImage" accept="image/*" class="form-control form-control-sm" />
      </div>-->

      <div style="display:flex; gap:8px; align-items:center;">
        <button type="submit" class="apply-btn">Apply</button>
        <a href="?from=2025-04-01&to=<?= date('Y-m-d') ?>"  class="btn btn-outline-secondary btn-sm">Reset</a>
      </div>
      
      <!-- ADD QUICK RANGE DROPDOWN -->
    <div class="dropdown ms-2">
        <button class="btn btn-dark dropdown-toggle btn-sm" type="button" id="quickRangeBtn"
                data-bs-toggle="dropdown" aria-expanded="false">
            Quick Range
        </button>
        <ul class="dropdown-menu" aria-labelledby="quickRangeBtn">
            <li><a class="dropdown-item quickRange" data-range="today">Today</a></li>
            <li><a class="dropdown-item quickRange" data-range="yesterday">Yesterday</a></li>
            <li><a class="dropdown-item quickRange" data-range="7days">Last 7 Days</a></li>
            <li><a class="dropdown-item quickRange" data-range="month">This Month</a></li>
        </ul>
    </div>
    
  
    </form>
  </div>

  <!-- If user uploaded image show preview -->
  <?php if ($uploadedImage): ?>
    <div style="margin-top:12px;">
      <div class="chart-container d-flex align-items-center gap-3">
        <div>
          <strong>Uploaded Image Preview</strong>
          <div class="small-muted">This image was uploaded using the filter panel (saved to uploads/)</div>
        </div>
        <img src="<?= htmlspecialchars($uploadedImage) ?>" class="upload-preview" alt="Uploaded preview">
      </div>
    </div>
  <?php endif; ?>

  <!-- Metrics -->
  <div class="metrics mt-3">

    <a href="#" class="metric-link" onclick="openFeedbackPopup('total'); return false;">
        <div class="metric-card">
          <div class="small-muted">Total Feedback</div>
          <div class="metric-value" id="countTotal"><?= $total ?></div>
          <div class="metric-sub">Total records in selected period</div>
        </div>
    </a>

    <a href="#" class="metric-link" onclick="openFeedbackPopup('happy'); return false;">
        <div class="metric-card">
          <div class="small-muted">Happy Customers (≥4)</div>
          <div class="metric-value" id="countHappy"><?= $happy ?></div>
          <div class="metric-sub">Happy customers count</div>
        </div>
    </a>

    <a href="#" class="metric-link" onclick="openFeedbackPopup('avg'); return false;">
        <div class="metric-card">
          <div class="small-muted">Avg Experience</div>
          <div class="metric-value" id="countAvg"><?= $avg ?></div>
          <div class="metric-sub">Average experience rating</div>
        </div>
    </a>

    <a href="#" class="metric-link" onclick="openFeedbackPopup('outlets'); return false;">
        <div class="metric-card">
          <div class="small-muted">Outlets Covered</div>
          <div class="metric-value" id="countOutlet"><?= $outlets ?></div>
          <div class="metric-sub">Distinct outlets in period</div>
        </div>
    </a>

</div>


  <!-- Chart + Recent Feedback -->
  <div class="section-row">
    <div class="chart-container">
      <div class="card-title-badge">
        <h6 style="margin:0; font-weight:700;">Experience Distribution</h6>
        <div class="small-muted">Selected period: <?= htmlspecialchars($from_s) ?> → <?= htmlspecialchars($to_s) ?></div>
      </div>
      <canvas id="expChart" style="max-height:300px"></canvas>
    </div>

    <div class="chart-container">
      <div class="card-title-badge d-flex justify-content-between align-items-center">
    
    <h6 style="margin:0; font-weight:700;">Recent Feedback (Top 10)</h6>

    <!--<button class="excel-btn ms-auto" onclick="exportTableToExcel('recentTable','Recent_Feedback')">
        <i class="fa-solid fa-file-excel"></i>
    </button>-->

</div>


     <div class="table-responsive mt-2">
          <table id="recentTable" class="table full-border-table">
   
        <thead>
            <tr>
                <th>#</th>
                <th>Name</th>
                <th>Outlet</th>
                <th>Rate</th>
                <th>Date</th>
                <th>Feedback</th>
            </tr>
        </thead>
        <tbody>
            <?php $i=1; foreach($feedbacks as $f): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td nowrap><?= htmlspecialchars($f['Name'] ?: 'Guest') ?></td>
                <td nowrap><?= htmlspecialchars($f['ShopName']) ?></td>
                <td nowrap><span class="badge bg-primary"><?= $f['Experience'] ?></span></td>
                <td nowrap><?= $f['CreatedDate'] ?> <?= $f['CreatedTime'] ?></td>
                <td nowrap><?= htmlspecialchars($f['Recommendation']) ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>


    </div>
  </div>

  <!-- Top & Bottom Outlets -->
  <div class="section-row" style="margin-top:18px;">
    <!-- Top 10 -->
    <div class="chart-container">
        
        
      <div class="card-title-badge d-flex justify-content-between align-items-center">

    <div style="display:flex; justify-content:space-between; align-items:center; width:100%;">

    <div style="display:flex; align-items:center; gap:10px;">
        <h6 style="margin:0; font-weight:700; color:#0f5132; display:flex; align-items:center; gap:6px;">
            <i class="fa-solid fa-ranking-star"></i> Top 10 Outlets
        </h6>

        <!-- Subtitle on SAME line -->
        <div class="small-muted" style="margin-top:4px;">
            Highest Average Rating
        </div>
    </div>
</div>

    <!-- Excel Download Button -->
    <!--<button class="excel-btn ms-auto" onclick="exportTableToExcel('topOutletTable','Top_10_Outlets')">
        <i class="fa-solid fa-file-excel"></i>
    </button>-->

</div>

      <div class="table-responsive">
       <table id="topOutletTable" class="table full-border-table">

          <thead>
            <tr>
              <th>#</th>
              <th>Shop Name</th> 
              <th>Avg Rating</th>
              <th>Feedback Count</th>
            </tr>
          </thead>
          <tbody>
            <?php $j=1; while($o = mysqli_fetch_assoc($topOutlets)): ?>
              <tr>
                <td><?= $j++ ?></td>
                <td>
    <a href="#" class="metric-link" 
       onclick="openFeedbackPopup('franchise', <?= $o['FrId'] ?>); return false;">
       <?= htmlspecialchars($o['ShopName'] ?: ('Outlet #' . $o['FrId'])) ?>
    </a>
</td>

                <td><span class="badge bg-success badge-small"><?= $o['avgExp'] ?></span></td>
                <td><?= $o['total'] ?></td>
              </tr>
            <?php endwhile; ?>
            <?php if ($j === 1): ?>
              <tr><td colspan="4" class="text-center small-muted">No outlets available.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Bottom 10 -->
    <div class="chart-container">
     <div class="card-title-badge d-flex justify-content-between align-items-center">

<div style="display:flex; justify-content:space-between; align-items:center; width:100%;">

    <div style="display:flex; align-items:center; gap:10px;">
        <h6 style="margin:0; font-weight:700; color:#7f1d1d; display:flex; align-items:center; gap:6px;">
            <i class="fa-solid fa-triangle-exclamation"></i>  Bottom 10 Outlets
        </h6>

        <!-- Subtitle on SAME line -->
        <div class="small-muted" style="margin-top:4px;">
            Lowest Average Rating
        </div>
    </div>
</div>

   

    <!-- Excel Download Button -->
    <!--<button class="excel-btn ms-auto" onclick="exportTableToExcel('bottomOutletTable','Bottom_10_Outlets')">
        <i class="fa-solid fa-file-excel"></i>
    </button>-->

</div>

      <div class="table-responsive">
       <table id="bottomOutletTable" class="table full-border-table">

          <thead>
            <tr>
              <th>#</th>
              <th>Shop Name</th>
              <th>Avg Rating</th>
              <th>Feedback Count</th>
            </tr>
          </thead>
          <tbody>
            <?php $k=1; while($o = mysqli_fetch_assoc($bottomOutlets)): ?>
              <tr>
                <td><?= $k++ ?></td>
                <td>
    <a href="#" class="metric-link" 
       onclick="openFeedbackPopup('franchise', <?= $o['FrId'] ?>); return false;">
       <?= htmlspecialchars($o['ShopName'] ?: ('Outlet #' . $o['FrId'])) ?>
    </a>
</td>
                <td><span class="badge bg-danger badge-small"><?= $o['avgExp'] ?></span></td>
                <td><?= $o['total'] ?></td>
              </tr>
            <?php endwhile; ?>
            <?php if ($k === 1): ?>
              <tr><td colspan="4" class="text-center small-muted">No outlets available.</td></tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Footer small note -->
  <div style="margin-top:18px; text-align:center;" class="small-muted">
    Showing data for <strong><?= htmlspecialchars($from_s) ?></strong> to <strong><?= htmlspecialchars($to_s) ?></strong>.
    &nbsp; | &nbsp; Total feedback: <strong><?= intval($total) ?></strong>
  </div>

</div> <!-- container -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
$(document).ready(function () {

    let topTable = $('#topOutletTable').DataTable({
        dom: '<"dt-top-container d-flex justify-content-between align-items-center"Bf>rt<"bottom"ip>',
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Top_10_Outlets',
                className: 'btn btn-success btn-sm',
                text: '<i class="fa-solid fa-file-excel"></i> Export',
            }
        ],
        searching: false,
        info: false,
        paging: true,
        lengthChange: true
    });

    let bottomTable = $('#bottomOutletTable').DataTable({
        dom: '<"dt-top-container d-flex justify-content-between align-items-center"Bf>rt<"bottom"ip>',
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Bottom_10_Outlets',
                className: 'btn btn-success btn-sm',
                text: '<i class="fa-solid fa-file-excel"></i> Export',
            }
        ],
        searching: false,
        info: false,
        paging: true,
        lengthChange: true
    });
    
    let recentTable = $('#recentTable').DataTable({
        dom: '<"dt-top-container d-flex justify-content-between align-items-center"Bf>rt<"bottom"ip>',
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Recent Feedback',
                className: 'btn btn-success btn-sm',
                text: '<i class="fa-solid fa-file-excel"></i> Export',
            }
        ],
        searching: false,
        info: false,
        paging: true,
        lengthChange: true
    });


});
function exportTableToExcel(tableId, filename) {

    // Get the HTML table
    var table = document.getElementById(tableId);

    if (!table) {
        alert("Table not found!");
        return;
    }

    // Convert table → SheetJS workbook
    var workbook = XLSX.utils.table_to_book(table, { sheet: "Sheet1" });

    // Generate and download file
    XLSX.writeFile(workbook, filename + ".xlsx");
}
function openFeedbackPopup(type, userId = '') {

    let from = document.querySelector("input[name='from']").value;
    let to   = document.querySelector("input[name='to']").value;

    let url = "feedbackdashboard/feedback_list.php"
            + "?type=" + type
            + "&FromDate=" + encodeURIComponent(from)
            + "&ToDate=" + encodeURIComponent(to);

    // If franchise clicked → pass UserId
    if (userId !== '') {
        url += "&UserId=" + userId;
    }

    window.open(url, "popup", "width=1200,height=700");
}


$(".quickRange").click(function () {
    var range = $(this).data("range");
    var today = new Date();
    var from, to;

    if (range === "today") {
        from = to = today;
    }

    if (range === "yesterday") {
        let y = new Date();
        y.setDate(today.getDate() - 1);
        from = to = y;
    }

    if (range === "7days") {
        let f = new Date();
        f.setDate(today.getDate() - 6);
        from = f;
        to = today;
    }

    if (range === "month") {
        from = new Date(today.getFullYear(), today.getMonth(), 1);
        to   = today;
    }

    // format YYYY-MM-DD
    const fmt = d => d.toISOString().split("T")[0];

    // set values in input boxes
    $("input[name='from']").val(fmt(from));
    $("input[name='to']").val(fmt(to));

    // auto-apply filter
    $("#filterForm").submit();
});
  // Animate counts with CountUp
  window.onload = function(){
    const opt = { duration: 1.6 };
    new countUp.CountUp('countTotal', <?= (int)$total ?>, opt).start();
    new countUp.CountUp('countAvg', <?= (float)$avg ?>, opt).start();
    new countUp.CountUp('countHappy', <?= (int)$happy ?>, opt).start();
    new countUp.CountUp('countOutlet', <?= (int)$outlets ?>, opt).start();

    // Doughnut Chart: Experience distribution
    const ctx = document.getElementById('expChart').getContext('2d');
    const expChart = new Chart(ctx, {
      type: 'doughnut',
      data: {
        labels: ['1 Star','2 Stars','3 Stars','4 Stars','5 Stars'],
        datasets: [{
          data: [<?= implode(',', $expCounts) ?>],
          backgroundColor: ['#ff6b6b','#ffb86b','#ffd66b','#8be38b','#6bb1ff'],
          borderColor: '#fff',
          borderWidth: 2,
        }]
      },
      options: {
        responsive: true,
        plugins: {
          legend: { position: 'bottom' }
        }
      }
    });
  };
</script>

</body>
</html>
