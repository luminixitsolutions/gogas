<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1"/>
  <title>Project Dashboard</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- FontAwesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
  <!-- Chart.js -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

  <style>
    body { background:#f9fafb; font-family:'Inter',sans-serif;}
    .card { border:0; border-radius:1rem; box-shadow:0 6px 14px rgba(0,0,0,.08);}
    .section-header { background:linear-gradient(135deg,#4f46e5,#06b6d4);color:#fff;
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
        <span class="subtle text-muted">Projects • Analytics</span>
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
<!-- Project Tracking -->
<div class="row g-4 mb-3">
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-diagram-project"></i> Project Tracking</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-building-circle-check text-primary me-2"></i> Total Sites</span><span class="count-badge">120</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-circle-exclamation text-danger me-2"></i> Delayed Sites</span><span class="count-badge text-danger">18</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-clock text-success me-2"></i> Timeline On Track</span><span class="count-badge text-success">82%</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-scale-balanced text-warning me-2"></i> Budget vs Actual</span><span class="count-badge">95%</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-list-check text-info me-2"></i> Status</span><span class="count-badge">On Track / Delay / Completed</span></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Maintenance -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-screwdriver-wrench"></i> Maintenance</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-bolt text-warning me-2"></i> Electrical Maintenance</span><span class="count-badge">12</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-cogs text-info me-2"></i> Machinery Maintenance</span><span class="count-badge">8</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-store text-success me-2"></i> Outlet Maintenance</span><span class="count-badge">6</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-ellipsis text-secondary me-2"></i> Others</span><span class="count-badge">4</span></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Project Pipeline Snapshot -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-layer-group"></i> Project Pipeline Snapshot</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-hourglass-half text-warning me-2"></i> Pending & Time Study</span><span class="count-badge">10</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-magnifying-glass-chart text-info me-2"></i> Feasibility Study</span><span class="count-badge">6</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-check-circle text-success me-2"></i> Finalized Sites</span><span class="count-badge">15</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-hammer text-danger me-2"></i> Under Construction</span><span class="count-badge">20</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-flag-checkered text-primary me-2"></i> Completed</span><span class="count-badge text-success">30</span></li>
        </ul>
      </div>
    </div>
  </div>
</div>

<!-- Vendor & Resource, Approvals, Risk -->
<div class="row g-4 mb-3">
  <!-- Vendor & Resource -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-people-carry-box"></i> Resource & Vendor Management</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-ban text-danger me-2"></i> Blacklisted Vendors</span><span class="count-badge text-danger">3</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-hard-hat text-warning me-2"></i> Civil Contractors</span><span class="count-badge">8</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-truck-ramp-box text-info me-2"></i> Equipment Suppliers</span><span class="count-badge">5</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-industry text-primary me-2"></i> Machinery</span><span class="count-badge">12</span></li>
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
          <li class="list-group-item"><span><i class="fa-solid fa-credit-card text-success me-2"></i> Payment Approvals</span><span class="count-badge">12</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-signature text-primary me-2"></i> Agreement Sign</span><span class="count-badge">18</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-landmark text-warning me-2"></i> Government Approvals</span><span class="count-badge">5</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-ellipsis text-secondary me-2"></i> Others</span><span class="count-badge">7</span></li>
        </ul>
      </div>
    </div>
  </div>

  <!-- Risk & Issue / Law -->
  <div class="col-lg-4">
    <div class="card h-100">
      <div class="section-header"><i class="fa-solid fa-triangle-exclamation"></i> Risk & Issue / Law</div>
      <div class="p-3">
        <ul class="list-group">
          <li class="list-group-item"><span><i class="fa-solid fa-truck-moving text-danger me-2"></i> Delay Material Supply</span><span class="count-badge text-danger">6</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-file-contract text-warning me-2"></i> License Pending</span><span class="count-badge">4</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-box-open text-info me-2"></i> Procurement Issues</span><span class="count-badge">5</span></li>
          <li class="list-group-item"><span><i class="fa-solid fa-scale-unbalanced text-danger me-2"></i> Legal Risks</span><span class="count-badge">3</span></li>
        </ul>
      </div>
    </div>
  </div>
</div>


 
  <!-- Charts -->
  <div class="row g-4">
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-chart-bar text-primary me-2"></i> Project Status Overview</h6>
        <canvas id="statusChart" height="200"></canvas>
      </div>
    </div>
    <div class="col-lg-6">
      <div class="card chart-card">
        <h6><i class="fa-solid fa-chart-pie text-success me-2"></i> Budget Allocation</h6>
        <canvas id="budgetChart" height="200"></canvas>
      </div>
    </div>
  </div>

</div>

<script>
  // Project Status Chart
  new Chart(document.getElementById("statusChart"), {
    type:"bar",
    data:{
      labels:["On Track","Delayed","Completed"],
      datasets:[{
        label:"Projects",
        data:[82,18,30],
        backgroundColor:["#10b981","#ef4444","#3b82f6"]
      }]
    }
  });

  // Budget Pie Chart
  new Chart(document.getElementById("budgetChart"), {
    type:"doughnut",
    data:{
      labels:["Spent","Remaining"],
      datasets:[{
        data:[65,35],
        backgroundColor:["#6366f1","#e5e7eb"]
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
