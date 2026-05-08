<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Attendance-Manager-Expenses";
$Page = "Manager-Approve-Attendance-Request";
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
<h4 class="font-weight-bold py-3 mb-0">Manager Approve Attendance Request
  
</h4>

<div class="card" style="padding: 10px;">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                
                 <th>Request Id</th>
                    <th>Request Date</th>
                     <th>State Head Approve</th>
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
          
         
               $sql = "SELECT te.*,tu.Fname,tu.Lname,tu.Photo AS Uphoto,tu2.ShopName AS MgrName,tu3.ShopName AS HrName FROM tbl_attendance_request te 
                INNER JOIN tbl_users tu ON tu.id=te.UserId 
                LEFT JOIN tbl_users tu2 ON tu2.id=te.MrgBy 
                LEFT JOIN tbl_users tu3 ON tu3.id=te.HrBy 
                WHERE te.ManagerStatus='1' AND te.UserId!=0 AND te.MrgBy='$user_id'"; 
            
            $sql.=" ORDER BY te.ReqDate DESC";
            //echo $sql;
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
                    $MgrName = $row['MgrName'];
                     $HrName = $row['HrName'];
                     $UserId = $row['UserId'];
                    /*$sql2 = "SELECT UnderByUser FROM tbl_users WHERE id='$UserId'";
                    $row2 = getRecord($sql2);
                    $UnderByUser = $row2['UnderByUser'];
                    if($UnderByUser == $user_id){*/
               
             ?>
            <tr>
                

<td><?php echo $row['id'];?></td>
  <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['ReqDate']))); ?></td>
 <td id="showstatus<?php echo $row['id']; ?>"><?php if($row['ManagerStatus']=='1'){ echo "<span style='color:green;'>Approved<br>By $MgrName </span>";} else if($row['ManagerStatus']=='2'){ echo "<span style='color:red;'>Rejected <br> By $MgrName</span>";} else {?>
 <span style='color:orange;'>Pending By State Head</span><?php } ?><br>
  </td>
  
                <td><?php if($row['BdmStatus']=='1'){ echo "<span style='color:green;'>Approved<br>By $HrName </span>";} else if($row['BdmStatus']=='2'){ echo "<span style='color:red;'>Rejected <br> By $HrName</span>";} else {?>
                 <span style='color:orange;'>Pending By HR</span><?php } ?></td>
               
               
 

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
        order: [[0, 'asc']]
    });
});
</script>
</body>
</html>
