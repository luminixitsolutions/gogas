<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";

?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?></title>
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

    // Fetch old data before deleting
    $oldDataSql = "SELECT * FROM tbl_laptop_handover WHERE id='$id'";
    $oldData = getRecord($oldDataSql);
    $jsonOldData = addslashes(json_encode($oldData));

    $DeletedDate = date("d-M-Y H:i:s");
    $DeletedBy = $user_id; // your logged in admin user id

    // Save into log table
    $logSql = "INSERT INTO tbl_delete_log SET 
                TableName='tbl_laptop_handover',
                RecordID='$id',
                DeletedBy='$DeletedBy',
                DeletedDate='$DeletedDate',
                OldData='$jsonOldData'";
    $conn->query($logSql);

    // Now delete the record
    $sql11 = "DELETE FROM tbl_laptop_handover WHERE id = '$id'";
    $conn->query($sql11);
?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
      window.location.href="view-laptop-handover.php";
    </script>
<?php 
} 
?>


<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">

<h4 class="font-weight-bold py-3 mb-0">
    View Laptop Handover Records
    
    <?php if(in_array("14", $Options)) { ?>   
        <span style="float: right;">
            <a href="add-laptop-handover-details.php" class="btn btn-secondary btn-round">
                <i class="ion ion-md-add mr-2"></i> Add New
            </a>
        </span>
    <?php } ?>
</h4>

<div class="card" style="padding: 10px;">

<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <tr>

            <?php if(in_array("10", $Options) || in_array("11", $Options)) { ?>
                <th>Action</th>
            <?php } ?>

            <th>Employee</th>
            <th>Laptop</th>
            <th>Accessories</th>
            <th>Condition</th>
            <th>Photos</th>
            <th>Status</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        $sql = "SELECT * FROM tbl_laptop_handover ORDER BY id DESC";
        $rows = getList($sql);

        foreach($rows as $r){
        ?>

        <tr>

            <!-- ACTION BUTTONS -->
            <?php if(in_array("10", $Options) || in_array("11", $Options)) { ?>
            <td>
                <?php if(in_array("10", $Options)) { ?>
                    <a href="add-laptop-handover-details.php?id=<?php echo $r['id']; ?>">
                        <i class="lnr lnr-pencil mr-2"></i>
                    </a>
                <?php } ?>

                <?php if(in_array("11", $Options)) { ?>
                    <a onClick="return confirm('Are you sure you want delete this record?');"
                       href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $r['id']; ?>&action=delete">
                       <i class="lnr lnr-trash text-danger"></i>
                    </a>
                <?php } ?>
            </td>
            <?php } ?>

            <!-- EMPLOYEE DETAILS -->
            <td>
                <b><?php echo $r['EmployeeName']; ?></b><br>
                ID: <?php echo $r['EmployeeID']; ?><br>
                Dept: <?php echo $r['Department']; ?><br>
                Desg: <?php echo $r['Designation']; ?><br>
                Joining Date: <?php echo date("d/m/Y", strtotime(str_replace('-', '/',$r['JoinDate'])));?><br>
                <span class="text-muted">Ph: <?php echo $r['ContactNumber']; ?></span>
            </td>

            <!-- LAPTOP DETAILS -->
            <td>
                <b><?php echo $r['BrandModel']; ?></b><br>
                Serial: <?php echo $r['SerialNumber']; ?><br>
                Asset: <?php echo $r['AssetTag']; ?><br>
                OS: <?php echo $r['OperatingSystem']; ?>
            </td>

            <!-- ACCESSORIES -->
            <td style="white-space: normal;">
                Charger: <?php echo $r['ChargerQty']." (".$r['ChargerCondition'].")"; ?><br>
                Bag: <?php echo $r['BagQty']." (".$r['BagCondition'].")"; ?><br>
                Mouse: <?php echo $r['MouseQty']." (".$r['MouseCondition'].")"; ?><br>
                Other:
                <?php 
                if($r['OtherQty'] > 0){
                    echo $r['OtherSpec']." (".$r['OtherCondition'].")";
                } else {
                    echo "—";
                }
                ?>
            </td>

            <!-- CONDITION -->
            <td style="white-space: normal;">
                Condition: <b><?php echo $r['PhysicalCondition']; ?></b><br>
                <small class="text-muted"><?php echo nl2br($r['Comments']); ?></small>
            </td>

            <!-- PHOTOS -->
            <td>
                <?php 
                if($r['Photos'] != ""){
                    $imgs = explode(",", $r['Photos']);
                    foreach($imgs as $img){
                ?>
                    <a href="../handover_photos/<?php echo $img; ?>" target="_blank">
                        <img src="../handover_photos/<?php echo $img; ?>" 
                             style="width:50px;height:50px;object-fit:cover;border-radius:4px;margin:2px;">
                    </a>
                <?php }} else { echo "No Image"; } ?>
            </td>

            <!-- STATUS -->
            <td>
                <?php 
                if($r['Status'] == '1'){
                    echo "<span style='color:green;'>Active</span>";
                } else {
                    echo "<span style='color:red;'>Inactive</span>";
                }
                ?>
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

<script type="text/javascript">
 
    $(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        buttons: [
            'excelHtml5'
        ]
    });
});
</script>
</body>
</html>
