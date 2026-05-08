<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Franchise Dashboard</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    body { background:#f8fafc; font-family:'Inter',sans-serif;}
    .card { border:0; border-radius:1rem; box-shadow:0 6px 14px rgba(0,0,0,.08);}
    .section-header { background:linear-gradient(135deg,#2563eb,#10b981);color:#fff;
      padding:.6rem 1rem;border-radius:.8rem .8rem 0 0;font-weight:600;display:flex;align-items:center;gap:.5rem;}
    .list-group-item { border:0;padding:.6rem .2rem;display:flex;justify-content:space-between;align-items:center;font-size:.95rem;}
    .count-badge { font-weight:700;color:#111827;}
    .chart-card { padding:20px;}
  </style>
</head>
<body>
<div class="container my-4">
<!-- Top Navigation -->
  <nav class="sticky-toolbar navbar py-3 px-3 bg-white shadow-sm mb-4">
    <div class="container-fluid">
      <!-- Brand -->
      <div class="d-flex align-items-center gap-2">
        <div class="brand-gradient px-3 py-2 rounded-3 fw-bold bg-primary text-white">Dashboard</div>
        <span class="subtle text-muted">Franchise • Analytics</span>
      </div>

      <!-- Filters -->
      <div class="d-flex align-items-center gap-3">

        <!-- 🔍 Search Filter -->
        <div class="input-group" style="width:250px;">
          <span class="input-group-text"><i class="fa-solid fa-search"></i></span>
          <input type="text" id="searchBox" class="form-control" placeholder="Search...">
        </div>

        <!-- 📅 Date Range Filter -->
        <div class="input-group">
          <span class="input-group-text"><i class="fa-regular fa-calendar"></i></span>
          <input type="date" class="form-control" id="fromDate">
          <span class="input-group-text">to</span>
          <input type="date" class="form-control" id="toDate">
          <button class="btn btn-primary" id="applyFilter">
            <i class="fa-solid fa-filter"></i> Apply
          </button>
        </div>

        <!-- ⚡ Quick Range Dropdown -->
        <div class="dropdown">
          <button class="btn btn-outline-secondary dropdown-toggle" data-bs-toggle="dropdown">
            Quick Range
          </button>
          <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item range" data-range="today" href="#">Today</a></li>
            <li><a class="dropdown-item range" data-range="yesterday" href="#">Yesterday</a></li>
            <li><a class="dropdown-item range" data-range="week" href="#">Last 7 Days</a></li>
            <li><a class="dropdown-item range" data-range="month" href="#">This Month</a></li>
          </ul>
        </div>
      </div>
    </div>
  </nav>
<!-- Total Sells -->
<div class="row g-4 mb-3">
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-store"></i> Total Sells (FOFO / COCO / COFO / FICO)</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-crown text-primary me-2"></i> FOFO</span><span class="count-badge">₹1.2M</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-store text-success me-2"></i> COCO Locations</span><span class="count-badge">₹900k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-building text-warning me-2"></i> COFO</span><span class="count-badge">₹650k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-landmark text-danger me-2"></i> FICO</span><span class="count-badge">₹420k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-handshake text-info me-2"></i> Business Partners</span><span class="count-badge">₹300k</span></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Payments & Agreements -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-file-contract"></i> Payments & Agreements</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-receipt text-success me-2"></i> Royalty Collection</span><span class="count-badge">₹180k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-invoice-dollar text-warning me-2"></i> Franchise Payment</span><span class="count-badge">₹120k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-hand-holding-dollar text-info me-2"></i> Commission Pass On</span><span class="count-badge">₹60k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-scale-balanced text-danger me-2"></i> Profit & Loss</span><span class="count-badge">₹90k</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-contract text-primary me-2"></i> Rents & Agreements</span><span class="count-badge">20 Active</span></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Approvals -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-circle-check"></i> Approvals</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-shield-halved text-warning me-2"></i> Compliance Approval</span><span class="count-badge">12 Pending</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-user-tie text-success me-2"></i> Business Partner Approval</span><span class="count-badge">8 Approved</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-diagram-project text-info me-2"></i> Model Approval</span><span class="count-badge">5 Pending</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-tags text-danger me-2"></i> Discount Approval</span><span class="count-badge">3 Rejected</span></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Franchise Satisfaction -->
<div class="row g-4 mb-3">
  <div class="col-lg-6">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-network-wired"></i> Network Planning</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-map-location-dot text-primary me-2"></i> Region Wise Planning</span><span class="count-badge">5 Regions</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-layer-group text-success me-2"></i> Segment Wise Planning</span><span class="count-badge">12 Segments</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-funnel-dollar text-warning me-2"></i> Pipeline Status</span><span class="count-badge">15 Leads</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-list-check text-info me-2"></i> Execution Status</span><span class="count-badge">70% Complete</span></li>
        </ul>
      </div>
    </div>
  </div>

  <div class="col-lg-6">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-face-smile"></i> Franchise Satisfaction</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-circle-exclamation text-danger me-2"></i> Complaints</span><span class="count-badge">18</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-lightbulb text-warning me-2"></i> Suggestions</span><span class="count-badge">25</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-poll text-success me-2"></i> Surveys</span><span class="count-badge">72% Positive</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-stopwatch text-info me-2"></i> Avg Resolution Time</span><span class="count-badge">48 hrs</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-ticket text-primary me-2"></i> Tickets Raised</span><span class="count-badge">35</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-check-double text-success me-2"></i> Tickets Closed</span><span class="count-badge">30</span></li>
        </ul>
      </div>
    </div>
  </div>
</div>


  <!-- Charts -->
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-chart-bar text-primary me-2"></i> Franchise Sales Comparison</h6>
        <canvas id="salesChart" height="200"></canvas>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-chart-pie text-success me-2"></i> Complaints vs Suggestions</h6>
        <canvas id="complaintsChart" height="200"></canvas>
      </div>
    </div>
  </div>

</div>

<script>
  // Sales Bar
  new Chart(document.getElementById("salesChart"), {
    type:"bar",
    data:{
      labels:["FOFO","COCO","COFO","FICO","Partners"],
      datasets:[{
        label:"Sales (₹)",
        data:[1200,900,650,420,300],
        backgroundColor:["#2563eb","#10b981","#f59e0b","#f43f5e","#8b5cf6"]
      }]
    }
  });

  // Complaints Pie
  new Chart(document.getElementById("complaintsChart"), {
    type:"doughnut",
    data:{
      labels:["Complaints","Suggestions","Surveys"],
      datasets:[{
        data:[18,25,57],
        backgroundColor:["#ef4444","#3b82f6","#10b981"]
      }]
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
</body>
</html>
