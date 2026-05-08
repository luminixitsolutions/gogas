<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Housekeeping-Report";
$Page = "View-Housekeeping";

$sql_base = "SELECT id, pump_name, inspection_date, inspection_time, shift, inspector_name, designation, forecourt_clean, pump_clean, no_oil_spillage, drainage_clear, garbage_bins_available, garbage_disposed, waiting_area_clean, office_clean, created_at FROM tbl_housekeeping WHERE 1=1";
if (!empty($_POST['PumpName']) && $_POST['PumpName'] !== 'all') {
    $pump = $conn->real_escape_string($_POST['PumpName']);
    $sql_base .= " AND pump_name='$pump'";
}
if (!empty($_POST['FromDate'])) {
    $fd = $conn->real_escape_string($_POST['FromDate']);
    $sql_base .= " AND inspection_date>='$fd'";
}
if (!empty($_POST['ToDate'])) {
    $td = $conn->real_escape_string($_POST['ToDate']);
    $sql_base .= " AND inspection_date<='$td'";
}
$sql_base .= " ORDER BY created_at DESC";
$list = [];
$res = @$conn->query($sql_base);
if ($res && $res->num_rows > 0) {
    while ($row = $res->fetch_assoc()) $list[] = $row;
}

$pump_opts = [];
$pr = @$conn->query("SELECT DISTINCT pump_name FROM tbl_housekeeping WHERE pump_name!='' ORDER BY pump_name");
if ($pr && $pr->num_rows > 0) {
    while ($r = $pr->fetch_assoc()) $pump_opts[] = $r['pump_name'];
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> - View Housekeeping</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<?php include_once 'header_script.php'; ?>
</head>
<body>
<div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">
<?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>
<div class="layout-container flex-grow-1">
<div class="layout-content flex-grow-1">
<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">View Housekeeping Records</h4>
<div class="card" style="padding: 10px;">
<div id="accordion2">
<div class="card mb-2">
<div id="accordion2-2" class="collapse show" data-parent="#accordion2">
<div style="padding:5px;">
<form method="post" action="">
<div class="form-row">
<div class="form-group col-md-4">
<label class="form-label">Pump Name</label>
<select class="form-control" name="PumpName">
<option value="all">All</option>
<?php foreach ($pump_opts as $pn): ?>
<option <?php echo (isset($_POST['PumpName']) && $_POST['PumpName'] === $pn) ? 'selected' : ''; ?> value="<?php echo htmlspecialchars($pn); ?>"><?php echo htmlspecialchars($pn); ?></option>
<?php endforeach; ?>
</select>
</div>
<div class="form-group col-md-3">
<label class="form-label">From Date</label>
<input type="date" name="FromDate" class="form-control" value="<?php echo htmlspecialchars($_POST['FromDate'] ?? ''); ?>" autocomplete="off">
</div>
<div class="form-group col-md-3">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" class="form-control" value="<?php echo htmlspecialchars($_POST['ToDate'] ?? ''); ?>" autocomplete="off">
</div>
<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-1">
<label class="form-label">&nbsp;</label>
<button type="submit" class="btn btn-primary btn-block">Search</button>
</div>
<?php if (isset($_POST['Search'])): ?>
<div class="form-group col-md-1">
<label class="form-label">&nbsp;</label>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block" title="Clear Filter">X</a>
</div>
<?php endif; ?>
</div>
</form>
</div>
</div>
</div>
</div>
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
<th>Sr No</th>
<th>Pump Name</th>
<th>Inspection Date</th>
<th>Time</th>
<th>Shift</th>
<th>Inspector</th>
<th>Designation</th>
<th>Forecourt</th>
<th>Pump</th>
<th>No Spillage</th>
<th>Drainage</th>
<th>Garbage Bins</th>
<th>Garbage Disposed</th>
<th>Waiting Area</th>
<th>Office</th>
<th>Created</th>
</tr>
</thead>
<tbody>
<?php 
$i = 1;
foreach ($list as $row):
?>
<tr>
<td><?php echo $i++; ?></td>
<td><?php echo htmlspecialchars($row['pump_name'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($row['inspection_date'] ?? ''); ?></td>
<td><?php echo htmlspecialchars($row['inspection_time'] ?? '-'); ?></td>
<td><?php echo htmlspecialchars($row['shift'] ?? '-'); ?></td>
<td><?php echo htmlspecialchars($row['inspector_name'] ?? '-'); ?></td>
<td><?php echo htmlspecialchars($row['designation'] ?? '-'); ?></td>
<td><?php echo (!empty($row['forecourt_clean'])) ? 'Yes' : 'No'; ?></td>
<td><?php echo (!empty($row['pump_clean'])) ? 'Yes' : 'No'; ?></td>
<td><?php echo (!empty($row['no_oil_spillage'])) ? 'Yes' : 'No'; ?></td>
<td><?php echo (!empty($row['drainage_clear'])) ? 'Yes' : 'No'; ?></td>
<td><?php echo (!empty($row['garbage_bins_available'])) ? 'Yes' : 'No'; ?></td>
<td><?php echo (!empty($row['garbage_disposed'])) ? 'Yes' : 'No'; ?></td>
<td><?php echo (!empty($row['waiting_area_clean'])) ? 'Yes' : 'No'; ?></td>
<td><?php echo (!empty($row['office_clean'])) ? 'Yes' : 'No'; ?></td>
<td><?php echo htmlspecialchars($row['created_at'] ?? ''); ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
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
<script>
$(document).ready(function() {
    $('#example').DataTable({ scrollX: true, dom: 'Bfrtip', buttons: ['excelHtml5'] });
});
</script>
</body>
</html>
