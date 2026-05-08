<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Report";
$Page = "Attendance-Report";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> | Attendance Report</title>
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




<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Attendance Report</h4>

<div class="card" style="padding: 10px;">
     <div id="accordion2">
<div class="card mb-2">
                                        
                                        <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                            <div class="" style="padding:5px;">
                                                <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">

    <div class="form-group col-md-2">
                                            <label class="form-label">Zone </label>
                                            <select class="form-control" id="ZoneId" name="ZoneId" required="" onchange="getSubZone(this.value)">
                                                <option selected=""  value="all">All</option>
                                                <?php $sql = "SELECT * FROM tbl_zone WHERE Status=1";
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if($_REQUEST["ZoneId"]==$result['id']) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Sub Zone </label>
                                            <select class="form-control" id="SubZoneId" name="SubZoneId" required="" onchange="getFranchises(this.value)">
                                                <option selected=""  value="all">All</option>
                                                <?php $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1 AND id!=12 AND CatId='".$_REQUEST["SubZoneId"]."' ORDER BY Name";
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if($_REQUEST["SubZoneId"]==$result['id']) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <div class="form-group col-md-4">
                                            <label class="form-label">Franchise</label>
                                            <select class="select2-demo form-control" name="FrId" id="FrId" onchange="getEmployee(this.value)">
                                                <option selected="" value="all">All</option>
                                                <?php 
                                                 if(empty($_REQUEST["SubZoneId"])){
                                                    $sql12 = "SELECT id,CustomerId,ShopName FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!='' AND id!=8757 AND OwnFranchise NOT IN(2,4) ORDER BY ShopName";
                                                }
                                                else{
  $sql12 = "SELECT id,CustomerId,ShopName FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!='' AND id!=8757 AND SubZoneId='".$_REQUEST["SubZoneId"]."' AND OwnFranchise NOT IN(2,4) ORDER BY ShopName";
                                                }
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($_REQUEST['FrId']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['ShopName']." (".$result['CustomerId'].")"; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
 
  <div class="form-group col-md-4">
                                            <label class="form-label">Employee</label>
                                            <select class="select2-demo form-control" name="ExeId" id="ExeId">
                                                <option selected="" value="all">All</option>
                                                <?php 
                                                if (empty($_REQUEST["FrId"]) || $_REQUEST["FrId"] == "all") {
                                                    $sql12 = "SELECT id,CustomerId,ShopName FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3)  ORDER BY Fname";
                                                }
                                                else{
  $sql12 = "SELECT id,CustomerId,ShopName FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND UnderFrId='".$_REQUEST["FrId"]."'  ORDER BY Fname";
                                                }
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($_REQUEST['ExeId']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['ShopName']." (".$result['CustomerId'].")"; ?></option>
                                                <?php } ?>
                                            </select>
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
<div class="form-group col-md-1" style="padding-top:30px;">
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
<?php if(isset($_POST['Search'])) {?>
<div class="col-md-1">
<label class="form-label d-none d-md-block">&nbsp;</label>
<a href="<?php echo $_SERVER['PHP_SELF']; ?>" class="btn btn-info btn-block" data-toggle="tooltip" data-placement="top" data-original-title="Clear Filter">X</a>
</div>
<?php } ?>
</div>

</form>
                                            </div>
                                        </div>
                                    </div>
   </div>
  <?php if(isset($_POST['Search'])) {

    // Build date range array
    $fromDate = $_POST['FromDate'];
    $toDate = $_POST['ToDate'];

    $dates = [];
    $start = strtotime($fromDate);
    $end = strtotime($toDate);
    while ($start <= $end) {
        $dates[] = date('Y-m-d', $start);
        $start = strtotime("+1 day", $start);
    }

    // Get all employees (executives)
    $emp_sql = "SELECT tu.id, tu.Fname, tu.CustomerId, tu.UnderFrId, tu.UnderByBdm, tu.ZoneId, tu.SubZoneId, tu.UnderByUser,tu.MonthlySalary,tu.MainBrEmp 
                FROM tbl_users tu 
                WHERE tu.Status=1 AND tu.Roll NOT IN (1,5,55,9,22,23,63,3) ";
    if($_POST['ExeId'] && $_POST['ExeId'] != 'all'){
        $emp_sql .= " AND tu.id='".$_POST['ExeId']."'";
    }
    if($_POST['ZoneId'] && $_POST['ZoneId'] != 'all'){
        $emp_sql .= " AND tu.ZoneId='".$_POST['ZoneId']."'";
    }
    if($_POST['SubZoneId'] && $_POST['SubZoneId'] != 'all'){
        $emp_sql .= " AND tu.SubZoneId='".$_POST['SubZoneId']."'";
    }
    if($_POST['FrId'] && $_POST['FrId'] != 'all'){
        $emp_sql .= " AND tu.UnderFrId='".$_POST['FrId']."'";
    }
    
    $emp_sql .= " ORDER BY tu.Fname"; 
    $emp_res = $conn->query($emp_sql);
?>
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
<thead>
<tr>
    <th>Emp ID</th>
    <th>Employee Name</th>
    <th>Outlet Name</th>
    <th>Zone</th>
    <th>Sub Zone</th>
    <th>Manager</th>
     <th>Monthly Salary</th>
<?php foreach($dates as $d){ ?>
    <th><?php echo date('d/m', strtotime($d)); ?></th>
<?php } ?>
    <th>Total Days</th>
    <th>Present</th>
    <th>Week Off</th>
    <th>Absent</th>
</tr>
</thead>
<tbody>
<?php
while($emp = $emp_res->fetch_assoc()){
    $UnderFrId = $emp['UnderFrId'];
    $UnderByUser = $emp['UnderByUser'];
    $ZoneId = $emp['ZoneId'];
    $SubZoneId = $emp['SubZoneId'];

    // Get supporting info
    $fr = getRecord("SELECT ShopName FROM tbl_users WHERE id='$UnderFrId'");
    $mgr = getRecord("SELECT Fname FROM tbl_users WHERE id='$UnderByUser'");
    $zone = getRecord("SELECT Name FROM tbl_zone WHERE id='$ZoneId'");
    $subzone = getRecord("SELECT Name FROM tbl_sub_zone WHERE id='$SubZoneId'");

    // Main Branch Employee flag
    $MainBrEmp = $emp['MainBrEmp']; // assuming 1 = main branch employee

    $totalDays = count($dates);
    $presentCount = 0;
    $absentCount = 0;
    $weekoffCount = 0;

    echo "<tr>";
    echo "<td>".$emp['CustomerId']."</td>"; 
    echo "<td>".$emp['Fname']."</td>";
    echo "<td>".$fr['ShopName']."</td>";
    echo "<td>".$zone['Name']."</td>";
    echo "<td>".$subzone['Name']."</td>";
    echo "<td>".$mgr['Fname']."</td>";
    echo "<td>".$emp['MonthlySalary']."</td>";

    // Loop through all dates in range
    foreach($dates as $dt){
    $dayName = date('D', strtotime($dt)); // Sun, Mon...

    // === NORMAL ATTENDANCE CHECK ===
    $att_sql = "SELECT COUNT(*) AS cnt FROM tbl_attendance 
                WHERE UserId='".$emp['id']."' 
                AND CreatedDate='$dt' 
                AND Type=2";
    $att_row = getRecord($att_sql);
    $hasNormalAttendance = $att_row['cnt'] > 0;

    // === WEEK OFF PUNCH CHECK ===
    $weekoff_sql = "SELECT COUNT(*) AS cnt FROM tbl_week_off_punch 
                    WHERE user_id='".$emp['id']."' 
                    AND punch_date='$dt' 
                    AND status='active'";
    $weekoff_row = getRecord($weekoff_sql);
    $hasWeekOffPunch = $weekoff_row['cnt'] > 0;


    // =========================
    // RULE A: NORMAL ATTENDANCE
    // =========================
    if ($hasNormalAttendance) {
        echo "<td style='background:#b0ffb0;text-align:center;'>P</td>";
        $presentCount++;
        continue;
    }


    // ===========================
    // RULE B: WEEK OFF PUNCH → W
    // Applies to MAIN + NON-MAIN
    // ===========================
    if ($hasWeekOffPunch) {
        echo "<td style='background:#cce5ff;text-align:center;'>W</td>";
        $weekoffCount++;
        continue;
    }


    // ===========================
    // RULE C: SUNDAY (NO ATTENDANCE + NO W-PUNCH)
    // ===========================
    if ($dayName == 'Sun') {

        if ($MainBrEmp == 1) {
            // Main Branch Employee → Week Off
            echo "<td style='background:#cce5ff;text-align:center;'>W</td>";
            $weekoffCount++;
        } else {
            // Normal Employee → Absent
            echo "<td style='background:#ffb0b0;text-align:center;' 
          id='cell_".$emp['id']."_".$dt."'>
          <a href='javascript:void(0)' onclick=\"openAttendanceModal('".$emp['id']."','".$emp['Fname']."','".$dt."')\">A</a>
          </td>";
            $absentCount++;
        }

        continue;
    }


    // ===========================
    // RULE D: NORMAL DAY WITH NO ATTENDANCE
    // ===========================
    echo "<td style='background:#ffb0b0;text-align:center;' 
          id='cell_".$emp['id']."_".$dt."'>
          <a href='javascript:void(0)' onclick=\"openAttendanceModal('".$emp['id']."','".$emp['Fname']."','".$dt."')\">A</a>
          </td>";
    $absentCount++;
}



    echo "<td style='background:#e3e3e3;text-align:center;font-weight:bold;'>".$totalDays."</td>";
    echo "<td style='background:#d4edda;text-align:center;font-weight:bold;'>".$presentCount."</td>";
    echo "<td style='background:#cce5ff;text-align:center;font-weight:bold;'>".$weekoffCount."</td>";
    echo "<td style='background:#f8d7da;text-align:center;font-weight:bold;'>".$absentCount."</td>";
    echo "</tr>";
}
?>
</tbody>

</table>
</div>
<?php } ?>

<!-- Attendance Modal -->
<!--<div class="modal fade" id="attendanceModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title">Mark Attendance</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>

      </div>

     <form id="attendanceForm">

        <div class="modal-body">

          <input type="hidden" name="emp_id" id="emp_id">
          <input type="hidden" name="att_date" id="att_date">
            
             <div class="mb-3">
            <label class="form-label">Type</label>
            <select class="form-control" id="att_type" name="att_type" required>
                <option selected value="">Select Type</option>
                <option value="1">Mark Attendance</option>
                <option value="2">Week Off</option>
            </select>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Employee</label>
            <input type="text" id="emp_name" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="text" id="show_date" class="form-control" readonly>
          </div>

          <div class="mb-3">
    <label class="form-label">In Time</label>
    <input type="time" name="in_time" class="form-control" required value="10:30">
</div>

<div class="mb-3">
    <label class="form-label">Out Time</label>
    <input type="time" name="out_time" class="form-control" required value="19:30">
</div>


          <div class="mb-3">
            <label class="form-label">Reason</label>
            <textarea name="comment" class="form-control" rows="2" required> </textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save Attendance</button>
        </div>

      </form>

    </div>
  </div>
</div>-->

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
function openAttendanceModal(empId, empName, date) {

    // Store cell id globally
    window.clickedCellId = "cell_" + empId + "_" + date;
    
    $("#emp_id").val(empId);
    $("#att_date").val(date);
    $("#emp_name").val(empName);
    $("#show_date").val(date);

    $('#attendanceModal').modal('show');
}


    $(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        order: [[2, 'asc']],
        dom: 'Bfrtip',
        buttons: [
            'excelHtml5'
        ]
    });
    
    
    $("#attendanceForm").submit(function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        let att_type = $('#att_type').val();
        if(att_type == ''){
            alert("Please Select Mark Type");
        }
        else{
        $.ajax({
            url: "save-attendance.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,

            success: function (response) {
                console.log(response);

    // Close modal
    $('#attendanceModal').modal('hide');

    // Update the clicked cell from A → P
    let cell = $("#" + window.clickedCellId);

    cell.css("background", "#b0ffb0"); // green
    cell.css("text-align", "center");
    cell.html("P"); // replace A with P

    alert("Attendance Saved Successfully!");
            }
        });
        }
    });

 
});

function getSubZone(id){
            var action = "getSubZone2";
            $.ajax({
                url: "ajax_files/ajax_dropdown.php",
                method: "POST",
                data: {
                    action: action,
                    id: id
                },
                success: function(data) {
                    $('#SubZoneId').html(data);
                }
            });
}

function getFranchises(id){
            var action = "getFranchises";
            $.ajax({
                url: "ajax_files/ajax_dropdown.php",
                method: "POST",
                data: {
                    action: action,
                    id: id
                },
                success: function(data) {
                    $('#FrId').html(data);
                }
            });
}

function getEmployee(id){
    var action = "getEmployee";
            $.ajax({
                url: "ajax_files/ajax_dropdown.php",
                method: "POST",
                data: {
                    action: action,
                    id: id
                },
                success: function(data) {
                    $('#ExeId').html(data);
                }
            });
}
</script>
</body>
</html>
