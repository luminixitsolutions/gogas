<?php
session_start();
include_once '../config.php';
include_once 'auth.php';

$MainPage = "Tickets";
$Page = "Department Tickets";

$type = $_GET['type'] ?? '';
$deptName = $_GET['dept'] ?? '';

$filterTitle = "All Tickets";
$where = " WHERE 1 ";
$today = date("Y-m-d");
// BY TYPE
if ($type == "raised") {
    $filterTitle = "Total Raised Tickets";
    // All tickets raised (no filter)
}

if ($type == "pending") {
    $filterTitle = "Pending Tickets";
    $where .= " AND (t.status IN ('open') OR ts.status IN ('open'))";
}

if ($type == "inprogress") {
    $filterTitle = "In Progress Tickets";
    $where .= " AND ts.status IN ('in_progress') ";
}

if ($type == "approved") {
    $filterTitle = "Solved Tickets";
    $where .= " AND t.status IN ('resolved') ";
}

if ($type == "rejected") {
    $filterTitle = "Rejected Tickets";
    $where .= " AND t.status IN ('closed') ";
}

if ($type == "today_raised") {
    $filterTitle = "Today Raised Tickets";
    $where .= " AND DATE(t.created_at) = '$today' ";
}

if ($type == "today_solved") {
    $filterTitle = "Today Solved Tickets";
    $where .= " AND DATE(t.created_at) = '$today' AND t.status IN ('resolved') ";
}

if ($type == "today_pending") {
    $filterTitle = "Today Pending Tickets";
    $where .= " AND DATE(t.created_at) = '$today' AND t.status IN ('open') ";
}

if ($type == "today_in_progress") {
    $filterTitle = "Today In Progress Tickets";
    $where .= " AND DATE(t.created_at) = '$today' AND t.status IN ('in_progress') ";
}

if ($type == "today_rejected") {
    $filterTitle = "Today Reject Tickets";
    $where .= " AND DATE(t.created_at) = '$today' AND t.status IN ('closed') ";
}


// BY DEPARTMENT (from bar click)
if (!empty($deptName)) {
    $filterTitle = "Tickets - Department: " . $deptName;
    $where .= " AND d.Name = '$deptName' ";
}

?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | <?php echo $filterTitle; ?></title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php include_once 'header_script.php'; ?>
</head>
<body>

<div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

<?php include_once 'top_header.php'; include_once 'ticket-sidebar.php'; ?>

<div class="layout-container">
<div class="layout-content">
<div class="container-fluid flex-grow-1 container-p-y">

<h4 class="font-weight-bold py-3 mb-0"><?php echo $filterTitle; ?>
    <span style="float:right;">
        <a href="dashboard.php" class="btn btn-dark btn-round">Back</a>
    </span>
</h4>

<div class="card" style="padding:10px;">
<div class="card-datatable table-responsive">
<table id="tickets" class="table table-striped table-bordered">
<thead>
<tr>
    <th>#</th>
    <th>Ticket No</th>
    <th>Subject</th>
    <th>Department</th>
    <th>Priority</th>
    <th>Created By</th>
    <th>Created Date</th>
    <th>Status</th>
    <th>Action</th>
</tr>
</thead>
<tbody>

<?php
$i=1;
$sql = "
SELECT 
    t.*,
    u.Fname AS CreatedByName,
    d.Name AS DeptName
FROM tbl_tickets t 
INNER JOIN tbl_ticket_actions ts ON ts.ticket_id=t.id 
LEFT JOIN tbl_users u ON u.id = t.created_by 
LEFT JOIN tbl_departments d ON d.id = t.department_id 
$where
ORDER BY t.created_at DESC
";

$rows = getList($sql);

foreach ($rows as $ticket) {
?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $ticket['ticket_no']; ?></td>
    <td><?php echo $ticket['subject']; ?></td>
    <td><?php echo $ticket['DeptName']; ?></td>
    <td><?php echo ucfirst($ticket['priority']); ?></td>
    <td><?php echo $ticket['CreatedByName']; ?></td>
    <td><?php echo date("d-m-Y", strtotime($ticket['created_at'])); ?></td>
    <td><?php echo ucfirst($ticket['status']); ?></td>
    <td>
        <a href="take-ticket-action.php?id=<?php echo $ticket['id']; ?>" class="btn btn-primary btn-sm">Open</a>
    </td>
</tr>
<?php } ?>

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
$(document).ready(function(){

    let pageTitle = $('title').text().trim();   // Get page title dynamically

    $('#tickets').DataTable({
        scrollX: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                title: pageTitle,               // Excel sheet title
                filename: pageTitle.replace(/[^a-z0-9]/gi, '_').toLowerCase(), // Safe filename
            }
        ]
    });

});
</script>


</body>
</html>
