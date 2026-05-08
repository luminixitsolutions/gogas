<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "HR-Attendance";
$Page = "Hr-Pending-Attendance-Request";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> </title>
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
<h4 class="font-weight-bold py-3 mb-0">HR Pending Attendance Request (Current Month)
  
</h4>
<?php
if (isset($_POST['save_selected'])) {

    if (!isset($_POST['req_ids']) || count($_POST['req_ids']) == 0) {
        echo "<script>alert('Please select at least one request');</script>";
        exit;
    }

    foreach ($_POST['req_ids'] as $id) {

        $id = intval($id);

        // ================= FETCH REQUEST =================
        $sql7 = "SELECT te.*,tu.Fname,tu.Lname,tu.Photo AS Uphoto 
                 FROM tbl_attendance_request te 
                 LEFT JOIN tbl_users tu ON tu.id=te.UserId 
                 WHERE te.id='$id'";
        $row7 = getRecord($sql7);
        if (!$row7) continue;

        $EmpId     = $row7['UserId'];
        $AttRoll   = $row7['AttRoll'];
        $Latitude  = $row7['Latitude'];
        $Longitude = $row7['Longitude'];
        $FromDate  = $row7['FromDate'];
        $FromTime  = $row7['FromTime'];
        $ToDate    = $row7['ToDate'];
        $ToTime    = $row7['ToTime'];

        // ================= EMP SALARY =================
        $row = getRecord("SELECT PerDaySalary,SalaryType,CreditSalaryStatus 
                          FROM tbl_users WHERE id='$EmpId'");
        $PerDaySalary = $row['PerDaySalary'];

        // ================= LATE / HALF DAY =================
        $Latemark  = ($FromTime > '10:10:00') ? 1 : 0;
        $HalfDay   = ($FromTime > '14:00:00') ? 1 : 0;
        $Latemark2 = ($ToTime   > '10:10:00') ? 1 : 0;

        // ================= APPROVE REQUEST =================
        $Today = date('Y-m-d');

        $conn->query("
            UPDATE tbl_attendance_request 
            SET HrStatus='1',
                HrApproveDate='$Today',
                HrBy='$user_id'
            WHERE id='$id'
        ");

        // ================= INSERT ATTENDANCE =================
        if ($AttRoll == 0) {

            // DAY SHIFT IN
            $conn->query("
                INSERT INTO tbl_attendance SET
                att_regul=1,Salary='$PerDaySalary',
                Status='1',
                UserId='$EmpId',
                CreatedDate='$FromDate',
                CreatedTime='$FromTime',
                Latitude='$Latitude',
                Longitude='$Longitude',
                Latemark='$Latemark',
                HalfDay='$HalfDay',
                Type=1
            ");

            // DAY SHIFT OUT
            $conn->query("
                INSERT INTO tbl_attendance SET
                att_regul=1,Salary='$PerDaySalary',
                Status='1',
                UserId='$EmpId',
                CreatedDate='$ToDate',
                CreatedTime='$ToTime',
                Latitude='$Latitude',
                Longitude='$Longitude',
                Latemark='$Latemark2',
                HalfDay='0',
                Type=2
            ");

        } else {

            // NIGHT SHIFT IN
            $conn->query("
                INSERT INTO tbl_attendance SET
                att_regul=1,AttRoll=1,
                Salary='$PerDaySalary',
                Status='1',
                UserId='$EmpId',
                CreatedDate='$FromDate',
                CreatedTime='$FromTime',
                Latitude='$Latitude',
                Longitude='$Longitude',
                Latemark='0',
                HalfDay='0',
                Type=1
            ");

            // NIGHT SHIFT OUT
            $conn->query("
                INSERT INTO tbl_attendance SET
                att_regul=1,AttRoll=1,
                Salary='$PerDaySalary',
                Status='1',
                UserId='$EmpId',
                CreatedDate='$ToDate',
                CreatedTime='$ToTime',
                Latitude='$Latitude',
                Longitude='$Longitude',
                Latemark='0',
                HalfDay='0',
                Type=2
            ");
        }

    } // end foreach

    echo "<script>
        alert('Selected attendance requests approved successfully');
        window.location.href='hr-pending-attendance-request.php';
    </script>";
    exit;
}
?>


<div class="card" style="padding: 10px;">
<div class="card-datatable table-responsive">
    <form method="post">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>
    <input type="checkbox" id="select_all">
</th>
                 <th>Request Id</th>
                    <th>Request Date</th>
                     <th>Manager Approve</th>
                    <th>HR Approve</th>
                  
                 
               <th>Photo</th>
                <th>Employee Name</th>
               
                <th>Attendace Type</th>
             <th>In Date</th>
              <th>In Time</th>
               <th>Out Date</th>
              <th>Out Time</th>
               
                
               
            </tr>
        </thead>
        <tbody>
            <?php 
            $i=1;
          
               $FromDate = date('Y-m-01', strtotime('first day of previous month'));
$ToDate   = date('Y-m-t'); // Current month last date
               $sql = "SELECT te.*,tu.Fname,tu.Lname,tu.Photo AS Uphoto,tu2.Fname AS MgrName FROM tbl_attendance_request te 
                INNER JOIN tbl_users tu ON tu.id=te.UserId 
                LEFT JOIN tbl_users tu2 ON tu2.id=te.MrgBy 
                WHERE te.ManagerStatus='1' AND te.UserId!=0 AND te.HrStatus=0 AND te.FromDate>='$FromDate' AND te.FromDate<='$ToDate'"; 
            
            $sql.=" ORDER BY te.ReqDate DESC";
            //echo $sql;
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
                    $MgrName = $row['MgrName'];
                     
             $bdmdate = date("d/m/Y", strtotime(str_replace('-', '/',$row['MannagerApproveDate'])));
               
             ?>
            <tr>
                
<td>
   <input type="checkbox"
          class="row_chk"
          name="req_ids[]"
          value="<?php echo $row['id']; ?>">
</td>
<td><?php echo $row['id'];?></td>
  <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['ReqDate']))); ?></td>
  <td id="showstatus<?php echo $row['id']; ?>"><?php if($row['ManagerStatus']=='1'){ echo "<span style='color:green;'>Approved<br>By $MgrName | $bdmdate </span>";} else if($row['ManagerStatus']=='2'){ echo "<span style='color:red;'>Rejected <br> By $MgrName | $bdmdate</span>";} else {?>
 Approve By Manager<?php } ?><br>
  </td>
                <td><a href="approve-attendance-by-hr.php?id=<?php echo $row['id']; ?>"><?php if($row['HrStatus']=='1'){ echo "<span style='color:green;'>Approved<br>By HR </span>";} else if($row['HrStatus']=='2'){ echo "<span style='color:red;'>Rejected <br> By HR</span>";} else {?>
                 <span style='color:orange;'>Pending By HR</span><?php } ?></a></td>
               
 

               <td> <?php if($row["Uphoto"] == '') {?>
                  <img src="user_icon.jpg" class="d-block ui-w-40 rounded-circle"  style="width: 40px;height: 40px;"> 
                 <?php } else if(file_exists('../uploads/'.$row["Uphoto"])){?>
                 <img src="../uploads/<?php echo $row["Uphoto"];?>" class="d-block ui-w-40 rounded-circle" alt="" style="width: 40px;height: 40px;">
                  <?php }  else{?>
                 <img src="user_icon.jpg" class="d-block ui-w-40 rounded-circle" style="width: 40px;height: 40px;"> 
             <?php } ?></td>
               <td><?php echo $row['Fname']." ".$row['Lname']; ?></td>
               
               <td><?php if($row['AttRoll']=='0'){ echo "<span style='color:green;'>DAY</span>";} else { echo "<span style='color:red;'>NIGHT</span>";} ?></td>
                 
                  <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['FromDate']))); ?></td>
                   <td><?php echo date("h:i a", strtotime(str_replace('-', '/',$row['FromTime']))); ?></td>
                   <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['ToDate']))); ?></td>
                   <td><?php echo date("h:i a", strtotime(str_replace('-', '/',$row['ToTime']))); ?></td>
             
                
              
           
           
            </tr>
           <?php $i++;}  ?>
        </tbody>
    </table>
    <button type="submit"
        name="save_selected"
        id="saveBtn"
        class="btn btn-success mt-3"
        disabled>
    Save / Approve Selected
</button>
</form>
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

    var table = $('#example').DataTable({
        scrollX: true,
        dom: 'Bfrtip',
        buttons: ['excelHtml5'],
        order: [[1, 'desc']]
    });

    // SELECT ALL
    $('#select_all').on('click', function () {
        var rows = table.rows({ search: 'applied' }).nodes();
        $('input.row_chk', rows).prop('checked', this.checked);
        toggleSaveBtn();
    });

    // INDIVIDUAL CHECK
    $(document).on('change', '.row_chk', function () {
        toggleSaveBtn();
    });

    function toggleSaveBtn() {
        $('#saveBtn').prop(
            'disabled',
            $('.row_chk:checked').length === 0
        );
    }

});
</script>

</body>
</html>
