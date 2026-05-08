<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";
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
if (isset($_REQUEST['UserId']) && $_REQUEST['UserId'] !== '' && $_REQUEST['UserId'] !== 'all') {
    if (!isPumpIdInDivisionScope((int)$_REQUEST['UserId'], $allowedZoneIds, $allowedSubZoneIds)) {
        $_REQUEST['UserId'] = 'all';
        $_POST['UserId'] = 'all';
    }
}
if (isset($_REQUEST['EmpId']) && $_REQUEST['EmpId'] !== '' && $_REQUEST['EmpId'] !== 'all') {
    if (!isTblUsersIdInDivisionScope((int)$_REQUEST['EmpId'], $allowedZoneIds, $allowedSubZoneIds)) {
        $_REQUEST['EmpId'] = 'all';
        $_POST['EmpId'] = 'all';
    }
}

// // Zone sync: run only when explicitly requested (e.g. view-employee.php?sync_zones=1) to avoid slow page load
// if (!empty($_GET['sync_zones']) && $_GET['sync_zones'] === '1') {
// $sql = "SELECT UnderFrId,id FROM `tbl_users` WHERE Roll NOT IN(1,5,55,9,22,23,63,3) ";
// $row = getList($sql);
// foreach($row as $result){
//     $UnderFrId = $result['UnderFrId'];
//     if (empty($UnderFrId)) continue;
//     $sql55 = "SELECT ZoneId,SubZoneId FROM tbl_users WHERE id='".$conn->real_escape_string($UnderFrId)."'";
//     $row55 = getRecord($sql55);
//     if (empty($row55)) continue;
//     $ZoneId = $row55['ZoneId'] ?? null;
//     $SubZoneId = $row55['SubZoneId'] ?? null;
//     // Use SQL NULL for null/empty integer columns (avoids #1366 incorrect integer value '')
//     $zoneIdVal = ($ZoneId === null || $ZoneId === '') ? 'NULL' : "'".$conn->real_escape_string($ZoneId)."'";
//     $subZoneIdVal = ($SubZoneId === null || $SubZoneId === '') ? 'NULL' : "'".$conn->real_escape_string($SubZoneId)."'";
//     $sql = "UPDATE tbl_users SET ZoneId=$zoneIdVal, SubZoneId=$subZoneIdVal WHERE id='".$conn->real_escape_string($result['id'])."'";
//     $conn->query($sql);
// }
// }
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
                window.location.href = "view-employee.php";
                </script>
                <?php } ?>

                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0">View Employee Account List
                            <?php if(in_array("123", $Options)) {?>
                            <span style="float: right;">
                                <a href="add-employee.php" class="btn btn-secondary btn-round"><i
                                        class="ion ion-md-add mr-2"></i> Add New</a></span><?php } ?>
                        </h4>

                        <div class="card" style="padding: 10px;">
                            <div id="accordion2">
                                <div class="card mb-2">

                                    <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                        <div class="" style="padding:5px;">
                                            <form id="validation-form" method="post" enctype="multipart/form-data"
                                                action="">
                                                <div class="form-row">

                                                    <div class="form-group col-md-2">
                                                        <label class="form-label">Division </label>
                                                        <select class="select2-demo form-control" id="ZoneId" name="ZoneId"
                                                            required="">
                                                            <option selected="" value="all">All</option>
                                                            <?php $sql = "SELECT * FROM tbl_zone WHERE Status=1" . buildZoneDropdownSqlWhere($allowedZoneIds);
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                            <option value="<?php echo $result['id'];?>"
                                                                <?php if($_POST["ZoneId"]==$result['id']) {?> selected
                                                                <?php } ?>><?php echo $result['Name'];?></option>
                                                            <?php } ?>

                                                        </select>
                                                        <div class="clearfix"></div>
                                                    </div>
                                                    
                                                     <div class="form-group col-md-2">
                                                        <label class="form-label">Sub Division </label>
                                                        <select class="select2-demo form-control" id="SubZoneId" name="SubZoneId"
                                                            required="">
                                                            <option selected="" value="all">All</option>
                                                            <?php $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1" . buildSubZoneDropdownSqlWhere($allowedZoneIds, $allowedSubZoneIds);
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                            <option value="<?php echo $result['id'];?>"
                                                                <?php if($_POST["SubZoneId"]==$result['id']) {?> selected
                                                                <?php } ?>><?php echo $result['Name'];?></option>
                                                            <?php } ?>

                                                        </select>
                                                        <div class="clearfix"></div>
                                                    </div>
                                                    
                                                     <div class="form-group col-md-2">
                                                        <label class="form-label">Designation </label>
                                                        <select class="select2-demo form-control" id="Roll" name="Roll"
                                                            required="">
                                                            <option selected="" value="all">All</option>
                                                            <?php $sql = "SELECT * FROM tbl_user_type WHERE Status=1";
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                            <option value="<?php echo $result['id'];?>"
                                                                <?php if($_POST["Roll"]==$result['id']) {?> selected
                                                                <?php } ?>><?php echo $result['Name'];?></option>
                                                            <?php } ?>

                                                        </select>
                                                        <div class="clearfix"></div>
                                                    </div>

                                                    <div class="form-group col-md-3">
                                                        <label class="form-label">Pump/Locations</label>
                                                        <select class="select2-demo form-control" name="UserId"
                                                            id="UserId">
                                                            <option selected="" value="all">All</option>
                                                            <?php 
  $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!=''";
  $sql12 .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                            <option <?php if($_REQUEST['UserId']==$result['id']){ ?>
                                                                selected <?php } ?>
                                                                value="<?php echo $result['id']; ?>">
                                                                <?php echo $result['ShopName']; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>


                                                    <div class="form-group col-md-3">
                                                        <label class="form-label">Employee</label>
                                                        <select class="select2-demo form-control" name="EmpId"
                                                            id="EmpId">
                                                            <option selected="" value="all">All</option>
                                                            <?php 
  $sql121 = "SELECT id,ShopName,CustomerId FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1";
  $sql121 .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
  $row121 = getList($sql121);
  foreach($row121 as $result121){
     ?>
                                                            <option <?php if($_REQUEST['EmpId']==$result121['id']){ ?>
                                                                selected <?php } ?>
                                                                value="<?php echo $result121['id']; ?>">
                                                                <?php echo $result121['ShopName']." (".$result121['CustomerId'].")"; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>

                                                    <input type="hidden" name="Search" value="Search">
                                                    <div class="form-group col-md-1" style="padding-top:30px;">
                                                        <button type="submit" name="submit"
                                                            class="btn btn-primary btn-finish">Search</button>
                                                    </div>
                                                    <?php if(isset($_POST['Search'])) {?>
                                                    <div class="col-md-1">
                                                        <label class="form-label d-none d-md-block">&nbsp;</label>
                                                        <a href="<?php echo $_SERVER['PHP_SELF']; ?>"
                                                            class="btn btn-info btn-block" data-toggle="tooltip"
                                                            data-placement="top"
                                                            data-original-title="Clear Filter">X</a>
                                                    </div>
                                                    <?php } ?>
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
                                         
                                            <th>Action</th>
                                         

                                            <th>Modified By</th>

                                           
                                         <th>Photo</th>

                                            <th>Employee ID</th>
                                            <th>Employee Name</th>
                                            <th>Wallet Balance</th>
                                            <th>Division</th>
                                          <th>Sub Division</th>
                                            <th>Joining Date</th>
                                            <th>Since Joining</th>
                                          
                                            <th>Gender</th>
                                            <th>Contact No</th>
                                            <th>Another Contact No</th>
                                            <th>Status</th>
                                            <th>Password</th>
                                            <th>Pump Id</th>
                                            <th>Under By Pump</th>
                                            <th>Pump Mobile No</th>
                                            <th>Under By Employee/Supervisor</th>
                                            <th>Designation</th>
                                            <th>Reporting Manager/Supervisor</th>
                                            <th>Under By Reporting Manager/Supervisor</th>
                                            <th>Email Id</th>
                                            <th>Address</th>
                                            <th>Petty Cash Limit</th>
                                            <th>City</th>
                                            <th>Date Of Birth</th>
                                            <th>Marriage Anniversary</th>
                                            <th>Aadhar Card No</th>
                                            <th>PAN Card No</th>
                                            <th>Bank Holder Name</th>
                                            <th>Bank Name</th>
                                            <th>Account No</th>
                                            <th>Branch</th>
                                            <th>IFSC Code</th>
                                            <th>UPI ID</th>
                                           <!-- <th>Referal Code</th>
                                            <th>Referral Name</th>
                                            <th>Reference Mobile No</th>
                                            <th>Reference Mobile No 2</th>
                                            <th>Reference Email Id</th>-->
                                            <th>Monthly Salary</th>
                                            <th>Lattitude</th>
                                            <th>Longitude</th>
                                            <th>Track Location</th>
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
    $(document).ready(function() {
        var empTable = $('#example').DataTable({
            processing: true,
            serverSide: true,
            pageLength: 50,
            lengthMenu: [[50, 100, 250, 500], [50, 100, 250, 500]],
            scrollX: true,
            dom: 'Bfrtip',
            ajax: {
                url: 'view-employee-data.php',
                type: 'POST',
                data: function(d) {
                    d.ZoneId = $('#ZoneId').val();
                    d.SubZoneId = $('#SubZoneId').val();
                    d.Roll = $('#Roll').val();
                    d.UserId = $('#UserId').val();
                    d.EmpId = $('#EmpId').val();
                }
            },
            buttons: [{
                extend: 'excelHtml5',
                text: 'Excel (all)',
                action: function(e, dt, button, config) {
                    var form = $('<form>', {method: 'POST', action: 'view-employee-data.php', target: '_blank'});
                    form.append($('<input>', {type: 'hidden', name: 'export', value: 'csv'}));
                    ['ZoneId', 'SubZoneId', 'Roll', 'UserId', 'EmpId'].forEach(function(name) {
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
            empTable.ajax.reload();
        });

        $(document).on('click', '.js-delete-employee', function(e) {
            e.preventDefault();
            var url = $(this).data('delete-href');
            swal({
                title: 'Delete this user account?',
                text: 'This will delete all records related to this user.',
                type: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, delete',
                cancelButtonText: 'Cancel',
                confirmButtonClass: 'btn btn-danger btn-lg',
                cancelButtonClass: 'btn btn-default btn-lg',
                closeOnConfirm: true,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    window.location.href = url;
                }
            });
        });
    });
    </script>
</body>

</html>