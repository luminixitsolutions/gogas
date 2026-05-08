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



<?php
if($_REQUEST["action"]=="delete")
{
  $id = $_REQUEST["id"];
  $sql11 = "DELETE FROM tbl_users WHERE id = '$id'";
  $conn->query($sql11);
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
      window.location.href="view-employee.php";
    </script>
<?php } ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">
Contract Employees
<?php if($frId){ ?>
<span class="badge badge-info ml-2">Pump ID: <?php echo $frId; ?></span>
<?php } ?>
</h4>

<div class="card" style="padding: 10px;">
   
<div class="card-datatable table-responsive">
    <?php
$sql = "SELECT 
            EmpId,
            EmpName,
            PumpId,
            MAX(CreatedDate) as last_seen
        FROM tbl_attendance
        WHERE UserId = 0";

if($frId){
    $sql .= " AND PumpId = '$frId'";
}

$sql .= " AND EmpId IS NOT NULL AND EmpId != '' 
          GROUP BY EmpId, EmpName, PumpId 
          ORDER BY EmpName ASC";

$res = $conn->query($sql);
$i = 1;
?>

<table id="example" class="table table-striped table-bordered">
<thead>
<tr>
    <th>#</th>
    <th>Emp ID</th>
    <th>Employee Name</th>
    <th>Pump ID</th>
    <th>Last Seen Date</th>
</tr>
</thead>
<tbody>

<?php while($row = $res->fetch_assoc()){ ?>
<tr>
    <td><?php echo $i++; ?></td>
    <td><?php echo $row['EmpId']; ?></td>
    <td><?php echo $row['EmpName']; ?></td>
    <td><?php echo $row['PumpId']; ?></td>
    <td><?php echo date("d M Y", strtotime($row['last_seen'])); ?></td>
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

<script type="text/javascript">
 
    $(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
         order: [[5, 'asc']] ,
        buttons: [
            'excelHtml5'
        ]
    });
});
</script>
</body>
</html>
