<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";

/*$sql = "SELECT * FROM `tbl_users` WHERE Roll NOT IN(1,5,55,9,22,23,63) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "E".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}*/

/*$sql = "SELECT UnderFrId,id FROM `tbl_users` WHERE Roll NOT IN(1,5,55,9,22,23,63,3) ";
$row = getList($sql);
foreach($row as $result){
    $UnderFrId = $result['UnderFrId'];
    $sql55 = "SELECT ZoneId,SubZoneId FROM tbl_users WHERE id='$UnderFrId'";
    $row55 = getRecord($sql55);
    $ZoneId = $row55['ZoneId'];
    $SubZoneId = $row55['SubZoneId'];
    $sql = "UPDATE tbl_users SET ZoneId='$ZoneId',SubZoneId='$SubZoneId' WHERE id='".$result['id']."'";
    $conn->query($sql);
}*/
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | View Employee Account List</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

 <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


<div class="layout-container">




<style>
.attendance-cell {
    min-width: 160px;
    max-width: 220px;
}

.badge-group {
    display: flex;
    flex-wrap: wrap;      /* 👈 THIS MAKES IT COMPACT */
    gap: 6px;
}

.badge-group .badge {
    font-size: 11px;
    padding: 4px 6px;
    border-radius: 6px;
    white-space: nowrap;
}
</style>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">
Contract Employees
<?php if($frId){ ?>
<span class="badge badge-info ml-2">Pump ID: <?php echo $frId; ?></span>
<?php } ?>
</h4>
 <?php
$from = $_GET['from'] ?? date('Y-m-d');
$to   = $_GET['to'] ?? date('Y-m-d');
$frId = $_GET['frId'] ?? '';
?>
<div class="card" style="padding: 10px;">
   <div class="card mb-3" style="padding:15px;">
<form method="GET">
  <div class="form-row align-items-end">

    <div class="col-md-3">
      <label><b>From Date</b></label>
      <input type="date" name="from" value="<?php echo $from; ?>" class="form-control" required>
    </div>

    <div class="col-md-3">
      <label><b>To Date</b></label>
      <input type="date" name="to" value="<?php echo $to; ?>" class="form-control" required>
    </div>

    <div class="col-md-3">
      <label><b>Pump</b></label>
      <select name="frId" class="select2-demo form-control">
        <option value="">All Pumps</option>
        <?php
        $pumpList = getList("SELECT id,ShopName FROM tbl_users WHERE Roll=5 AND Status=1");
        foreach($pumpList as $pump){
        ?>
        <option value="<?php echo $pump['id']; ?>" <?php if($frId==$pump['id']) echo 'selected'; ?>>
          <?php echo $pump['ShopName']; ?>
        </option>
        <?php } ?>
      </select>
    </div>

    <div class="col-md-2">
      <button type="submit" class="btn btn-primary btn-block">
        <i class="fa fa-filter"></i> Filter
      </button>
    </div>

    <div class="col-md-1">
      <a href="attendance_list.php" class="btn btn-secondary btn-block">Reset</a>
    </div>

  </div>
</form>
</div>


<div class="card-datatable table-responsive">
   

<div class="card p-3">
<div class="table-responsive">
<table id="example" class="table table-bordered table-striped">
<thead class="thead-dark">
<tr>
    <th>Emp ID</th>
    <th>Employee Name</th>
    <th>Date</th>
    <th>Check-In</th>
    <th>Break-In</th>
    <th>Break-Out</th>
    <th>Check-Out</th>
</tr>
</thead>
<tbody>
<?php

$sql = "SELECT * FROM tbl_attendance 
        WHERE CreatedDate BETWEEN '$from' AND '$to'";

if($frId){
    $sql .= " AND PumpId='$frId'";
}

$sql .= " ORDER BY UserId, CreatedDate, CreatedTime";
//echo $sql;
$res = $conn->query($sql);

$data = [];

while($row = $res->fetch_assoc()){
    $emp = $row['EmpId'] ?: $row['UserId'];

    // Name handling
    if(!empty($row['EmpName'])){
        $name = $row['EmpName'];
    } else {
        $user = getRecord("SELECT ShopName,Lname FROM tbl_users WHERE id='".$row['UserId']."'");
        $name = $user['ShopName'];
    }

    $date = $row['CreatedDate'];
    $type = strtoupper(trim($row['attendance_type']));
    $time = date("h:i A", strtotime($row['CreatedTime']));

    $data[$emp][$date]['name'] = $name;
    $data[$emp][$date][$type][] = [
    'time'  => $time,
    'photo' => '../' . $row['Photo']
];
}

foreach($data as $empId => $dates){
    foreach($dates as $date => $att){

        echo "<tr>";
        echo "<td><b>$empId</b></td>";
        echo "<td>{$att['name']}</td>";
        echo "<td>".date('d M Y', strtotime($date))."</td>";

        $types = ['CHECK_IN','BREAK_IN','BREAK_OUT','CHECK_OUT'];

        foreach($types as $t){
    echo "<td class='attendance-cell'>";

    if(!empty($att[$t])){
        echo "<div class='badge-group'>";
       foreach($att[$t] as $entry){
    $time  = $entry['time'];
    $photo = $entry['photo'];

    if(!empty($photo)){
        echo "<span class='badge badge-success attendance-badge' 
                data-photo='$photo' 
                style='cursor:pointer;'>$time</span>";
    } else {
        echo "<span class='badge badge-secondary'>$time</span>";
    }
}
        echo "</div>";
    } else {
        echo "<span class='text-muted'>-</span>";
    }

    echo "</td>";
}


        echo "</tr>";
    }
}
?>
</tbody>
</table>
</div>
</div>

<!-- Attendance Photo Modal -->
<div class="modal fade" id="attendancePhotoModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered modal-md">
    <div class="modal-content text-center">
      <div class="modal-header">
        <h5 class="modal-title">Attendance Photo</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <div class="modal-body">
        <img id="attendancePhotoPreview" src="" class="img-fluid rounded shadow" />
      </div>
    </div>
  </div>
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
<script>
document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".attendance-badge").forEach(function(badge) {
        badge.addEventListener("click", function () {
            var photo = this.getAttribute("data-photo");
            document.getElementById("attendancePhotoPreview").src = photo;
            $('#attendancePhotoModal').modal('show');
        });
    });
});
</script>

<script type="text/javascript">
 
    $(document).ready(function() {
    $('#example').DataTable({
        dom: 'Bfrtip',
        buttons: ['excelHtml5'],
        order: [[2,'desc']]
    });
});
</script>
</body>
</html>
