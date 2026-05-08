<?php 
session_start();
include_once 'config.php';
//include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Customers";
$Page = "View-Customers";
list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);

// Support ZoneId from URL (e.g. from sidebar zone links)
if (isset($_GET['ZoneId']) && $_GET['ZoneId'] !== '' && $_GET['ZoneId'] !== 'all' && !isset($_POST['Search'])) {
    $_POST['ZoneId'] = $_GET['ZoneId'];
}
list($_POST['ZoneId'], $_POST['SubZoneId']) = sanitizeDivisionFilterSelection(
    isset($_POST['ZoneId']) ? $_POST['ZoneId'] : 'all',
    isset($_POST['SubZoneId']) ? $_POST['SubZoneId'] : 'all',
    $allowedZoneIds,
    $allowedSubZoneIds
);

/*$sql = "SELECT * FROM `tbl_users` WHERE Roll IN(5) AND IdStatus=0";
$row = getList($sql);
foreach($row as $result){
    $Phone = substr($result['Phone'],0,5);
    $CustomerId = "F".$Phone."".$result['id'];
    $sql = "UPDATE tbl_users SET CustomerId='$CustomerId',IdStatus=1 WHERE id='".$result['id']."'";
    $conn->query($sql);
}*/

?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | View Customer Account List</title>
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
  $sql11 = "DELETE FROM tbl_users WHERE id = '$id' AND (pump_office=1 OR (Roll=5 AND (pump_office IS NULL OR pump_office=1)))";
  $conn->query($sql11);
  $sql11 = "DELETE FROM tbl_users_bill WHERE id = '$id' AND (pump_office=1 OR (Roll=5 AND (pump_office IS NULL OR pump_office=1)))";
  $conn->query($sql11);
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
      window.location.href="view-customers.php";
    </script>
<?php } ?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">View ALDS Pump 
     <?php if(in_array("14", $Options)) {?>   
<span style="float: right;">
<a href="add-customer.php" class="btn btn-secondary btn-round"><i class="ion ion-md-add mr-2"></i> Add New</a></span><?php } ?>
</h4>

<div class="card" style="padding: 10px;">

       <div id="accordion2">
<div class="card mb-2">
                                        
                                        <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                            <div class="" style="padding:5px;">
                                                <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">

       

<div class="form-group col-md-3">
                                            <label class="form-label">Pump Type <span class="text-danger">*</span></label>
                                            <select class="form-control" id="OwnFranchise" name="OwnFranchise" required="">
                                                <option selected=""  value="all">All</option>
                                                <?php 
    $sql66 = "SELECT * FROM tbl_fr_model WHERE Status=1";
    $row66 = getList($sql66);
    foreach($row66 as $result){ ?>
        <option value="<?php echo $result['id']; ?>"
            <?php if(!empty($row7['PumpType']) && $row7['PumpType']==$result['id']) echo 'selected'; ?>>
            <?php echo $result['Name']; ?>
        </option>
    <?php } ?>
                                                     
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>

<div class="form-group col-md-2">
                                            <label class="form-label">Division </label>
                                            <select class="form-control" id="ZoneId" name="ZoneId" required="">
                                                <option selected=""  value="all">All</option>
                                                <?php $sql = "SELECT * FROM tbl_zone WHERE Status=1" . buildZoneDropdownSqlWhere($allowedZoneIds);
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if($_POST["ZoneId"]==$result['id']) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
<div class="form-group col-md-2">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_POST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_POST['ToDate'] ?>" autocomplete="off">
</div>
<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-1" style="padding-top:20px;">
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
<?php if(isset($_POST['Search'])) {?>
<div class="form-group col-md-1">
<label class="form-label">&nbsp;</label>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block" data-toggle="tooltip" data-placement="top" data-original-title="Clear Filter">X</a>
</div>
<?php } ?>
</div>

</form>
                                            </div>
                                        </div>
                                    </div>
   </div>

<style>

  .nowrap { white-space: nowrap; }
  .badge-pill { border-radius: 50rem; padding: .35rem .6rem; font-weight: 600; }
 
</style>

<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
  <thead class="thead-light">
    <tr>
         <?php if(in_array("10", $Options) || in_array("11", $Options)) { ?>
        <th class="min-col">Action</th>
      <?php } ?>
      <th class="min-col">Employees</th>
      <th class="min-col">Pump ID</th>
      <th>Zone</th>
       <th>Region</th>
      <th>Sub Zone</th>
      <th>State</th>
      <th>City</th>
       <th class="min-col">Under By State Head</th>
      <th>Pump Name</th>
     <!-- <th>Shop Name</th>-->
    <!--  <th class="min-col">Monthly Rent</th>-->
      <th class="min-col">Pump Type</th>

      <th class="min-col">Contact No</th>
      <th>Password</th>
      <th>Address</th>
      <th>Pincode</th>
      <th class="min-col">Status</th>
      <th class="min-col">Opening Date</th>
       <th class="min-col">Opening Time</th>
      <th class="min-col">Closing Time</th>
       <th class="min-col">Station Supervisor</th>
     
      <th class="min-col">Latitude</th>
      <th class="min-col">Longitude</th>
    <!--  <th class="min-col">Zomato/Swiggy</th>-->
     
    </tr>
  </thead>
  <tbody>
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
 function chageSurveyDetails(val,id){
   var action = "chageSurveyDetails";
            $.ajax({
                url: "ajax_files/ajax_customer_account.php",
                method: "POST",
                data: {
                    action: action,
                    id: id,
                    val:val
                },
                success: function(data) {
                    alert("Survey Details Changed.");
                  
                }
            });
 }
    $(document).ready(function() {
        var pumpTable = $('#example').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 50,
            lengthMenu: [[50, 100, 250, 500], [50, 100, 250, 500]],
            scrollX: true,
            dom: 'Bfrtip',
            ajax: {
                url: 'view-alds-pumps-data.php',
                type: 'POST',
                data: function(d) {
                    d.OwnFranchise = $('#OwnFranchise').val();
                    d.ZoneId = $('#ZoneId').length ? $('#ZoneId').val() : 'all';
                    d.SubZoneId = $('#SubZoneId').length ? $('#SubZoneId').val() : 'all';
                    d.FromDate = $('#FromDate').val();
                    d.ToDate = $('#ToDate').val();
                }
            },
            buttons: [{
                extend: 'excelHtml5',
                text: 'Excel (all)',
                action: function(e, dt, button, config) {
                    var form = $('<form>', {method: 'POST', action: 'view-alds-pumps-data.php', target: '_blank'});
                    form.append($('<input>', {type: 'hidden', name: 'export', value: 'csv'}));
                    ['OwnFranchise', 'ZoneId', 'SubZoneId', 'FromDate', 'ToDate'].forEach(function(name) {
                        var $el = $('#' + name);
                        if ($el.length) {
                            form.append($('<input>', {type: 'hidden', name: name, value: $el.val()}));
                        }
                    });
                    form.append($('<input>', {type: 'hidden', name: 'search', value: dt.search()}));
                    $('body').append(form);
                    form.trigger('submit');
                    form.remove();
                }
            }]
        });
        $('#validation-form').on('submit', function(e) {
            e.preventDefault();
            pumpTable.ajax.reload();
        });
    });
</script>
</body>
</html>
