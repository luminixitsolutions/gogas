<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "HO-Admin-Expenses";
$Page = "HO-Admin-Peding-Expense-Request";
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



<?php
if($_REQUEST["action"]=="delete")
{
  $id = $_REQUEST["id"];
  $sql11 = "DELETE FROM tbl_expense_request WHERE id = '$id'";
  $conn->query($sql11);
  $sql = "DELETE FROM wallet WHERE ExpId='$id'";
  $conn->query($sql);
  ?>
    <script type="text/javascript">
      alert("Deleted Successfully!");
      window.location.href="expense-request.php";
    </script>
<?php } 

?>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">All Pending Expense Request
  
</h4>

<div class="card" style="padding: 10px;">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Expense Id</th>
                 <th>Manager Status</th>
                  <!--<th>Account Status</th>-->
                  <th>Admin Status</th>
                
                   <th>Expense Date</th>
                     <th>Created Date</th>
               <th>Photo</th>
                <th>Employee Name</th>
                 <!--<th>Category</th>-->
                 <!--<th>Franchise</th>
                 <th>Locations</th>-->
                <!--<th>Vendor Mobile No</th>-->
                <th>Amount</th>
                <!--<th>PaymentMode</th>-->
                <th>Narration</th>
                <!-- <th>Receipt</th>-->
                <!-- <th>Payment Receipt</th>-->
                <!--<th>Status</th>-->
               
               
                
               
            </tr>
        </thead>
        <tbody>
            <?php 
            
                /*$sql = "SELECT te.*,tu.Fname,tu.Lname,tu.Photo AS Uphoto,tu2.Fname AS MgrName,tu3.Fname AS AccName,tec.Name As ExpCatName,tub.ShopName,tl.Name AS ExpLocation, 
       tu4.Fname AS AccountName FROM tbl_expense_request te 
                INNER JOIN tbl_users tu ON tu.id=te.UserId 
                LEFT JOIN tbl_users tu2 ON tu2.id=te.MrgBy 
                LEFT JOIN tbl_users tu3 ON tu3.id=te.AccBy 
                LEFT JOIN tbl_users tu4 ON tu4.id = te.AccountBy 
                LEFT JOIN tbl_expenses_category tec ON tec.id=te.ExpCatId 
                LEFT JOIN tbl_users_bill tub ON tub.id=te.FrId 
                LEFT JOIN tbl_locations tl ON tl.id=te.Locations WHERE te.AdminStatus = 0 
  AND (
        (te.ManagerStatus != 2 AND te.Gst = 'No') 
     OR (te.ManagerStatus != 2 AND te.AccountStatus != 2 AND te.Gst = 'Yes') 
      )
GROUP BY te.id"; */
               
               $sql = "SELECT te.*,tu.Fname,tu.Lname,tu.Photo AS Uphoto,tu2.Fname AS MgrName,tu3.Fname AS AccName,tec.Name As ExpCatName,tub.ShopName,tl.Name AS ExpLocation, 
       tu4.Fname AS AccountName FROM tbl_expense_request te 
                INNER JOIN tbl_users tu ON tu.id=te.UserId 
                LEFT JOIN tbl_users tu2 ON tu2.id=te.MrgBy 
                LEFT JOIN tbl_users tu3 ON tu3.id=te.AccBy 
                LEFT JOIN tbl_users tu4 ON tu4.id = te.AccountBy 
                LEFT JOIN tbl_expenses_category tec ON tec.id=te.ExpCatId 
                LEFT JOIN tbl_users_bill tub ON tub.id=te.FrId 
                LEFT JOIN tbl_locations tl ON tl.id=te.Locations WHERE te.AdminStatus = 0 
  AND (te.ManagerStatus != 2)
GROUP BY te.id"; 

             $sql.=" ORDER BY te.CreatedDate DESC";  
            //echo $sql;
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
                 // Dates
                $mgrDate = !empty($row['ApproveDate']) ? date("d/m/Y", strtotime($row['ApproveDate'])) : '';
                $accDate = !empty($row['AccountApproveDate']) ? date("d/m/Y", strtotime($row['AccountApproveDate'])) : '';
                $adminDate = !empty($row['AdminApproveDate']) ? date("d/m/Y", strtotime($row['AdminApproveDate'])) : '';

                // Names
                $mgrName = $row['MgrName'] ?? '';
                $accName = $row['AccName'] ?? '';
                $accountName = $row['AccountName'] ?? '';
                
                 $UserId = $row['UserId'];
                    $sql2 = "SELECT UnderByUser FROM tbl_users WHERE id='$UserId'";
                    $row2 = getRecord($sql2);
                    $UnderByUser = $row2['UnderByUser'];
                    
                    
             ?>
            <tr>
                <td><?php echo $row['id'];?></td>
              
              <?php 
              if($UnderByUser == 5 || $UnderByUser == 384 || $UnderByUser == 415){?>
                    <td style="color:red;">No manager assigned</td>
                    <?php } else {?>
               <td>
                        <?php
                        if ($row['ManagerStatus'] == 1) {
                            echo "<span style='color:green;'>Approved<br>By $mgrName | $mgrDate</span>";
                        } elseif ($row['ManagerStatus'] == 2) {
                            echo "<span style='color:red;'>Rejected<br>By $mgrName | $mgrDate</span>";
                        } else {
                            echo "<span style='color:orange;'>Pending By Manager</span>";
                        }
                        ?>
                    </td>
<?php } ?>
                    <!-- Account Status -->
                   <!-- <?php if($row['Gst'] == 'Yes'){?>
                    <td>
                        <?php
                        if ($row['AccountStatus'] == 1) {
                            echo "<span style='color:green;'>Approved<br>By $accountName | $accDate</span>";
                        } elseif ($row['AccountStatus'] == 2) {
                            echo "<span style='color:red;'>Rejected<br>By $accountName | $accDate</span>";
                        } else {
                            echo "<span style='color:orange;'>Pending By Accountant</span>";
                        }
                        ?>
                    </td>
                    <?php } else {?>
                        <td>NA</td>
                    <?php } ?>-->

                    <!-- Admin Status -->
                    <td>
                        <a href="approve-expense-by-account.php?id=<?= $row['id'] ?>&page=ho">
                            <?php
                            if ($row['AdminStatus'] == 1) {
                                echo "<span style='color:green;'>Approved<br>By $accName | $adminDate</span>";
                            } elseif ($row['AdminStatus'] == 2) {
                                echo "<span style='color:red;'>Rejected<br>By $accName | $adminDate</span>";
                            } else {
                                echo "<span style='color:orange;'>Pending By Admin</span>";
                            }
                            ?>
                        </a>
                    </td>
 
   <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['ExpenseDate']))); ?></td>
   <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['CreatedDate']))); ?></td>
               <td> <?php if($row["Uphoto"] == '') {?>
                  <img src="user_icon.jpg" class="d-block ui-w-40 rounded-circle"  style="width: 40px;height: 40px;"> 
                 <?php } else if(file_exists('../uploads/'.$row["Uphoto"])){?>
                 <img src="../uploads/<?php echo $row["Uphoto"];?>" class="d-block ui-w-40 rounded-circle" alt="" style="width: 40px;height: 40px;">
                  <?php }  else{?>
                 <img src="user_icon.jpg" class="d-block ui-w-40 rounded-circle" style="width: 40px;height: 40px;"> 
             <?php } ?></td>
               <td><a href="employee-hierarchy.php?id=<?php echo $row['UserId'];?>" target="_blank"><?php echo $row['Fname']." ".$row['Lname']; ?></a></td>
               <!--<td><?php echo $row['ExpCatName'];?></td>-->
               <!--<td><?php echo $row['ShopName'];?></td>
               <td><?php echo $row['ExpLocation'];?></td>-->
              <!--<td><?php echo $row['VedPhone']; ?></td>-->
                
                <td><?php echo $row['Amount']; ?></td>
               <!--<td><?php echo $row['PaymentMode']; ?></td>-->
                  <td><?php echo $row['Narration']; ?></td>
             <!-- <td><?php if($row["Photo"] == '') {?>
                  <span style="color:red;">No Receipt Found</span>
                 <?php } else if(file_exists('../uploads/'.$row["Photo"])){?>
                 <a href="../uploads/<?php echo $row["Photo"];?>" target="_blank">View Receipt</a>
                  <?php }  else{?>
                <span style="color:red;">No Receipt Found</span>
             <?php } ?></td>
             
             <td><?php if($row["Photo2"] == '') {?>
                  <span style="color:red;">No Receipt Found</span>
                 <?php } else if(file_exists('../uploads/'.$row["Photo2"])){?>
                 <a href="../uploads/<?php echo $row["Photo2"];?>" target="_blank">View Receipt</a>
                  <?php }  else{?>
                <span style="color:red;">No Receipt Found</span>
             <?php } ?></td>
                     
                 <td><?php if($row['Status']=='1'){echo "<span style='color:green;'>Approved</span>";} else { echo "<span style='color:red;'>Pending</span>";} ?></td>
              -->
           
           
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
        order: [[0, 'asc']],
        buttons: [
            {
                extend: 'excelHtml5',
                title: null,   // remove default auto-title
                filename: 'pending_employee_expenses',
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];

                    var downrows = 6;
                    var clRow = $('row', sheet);

                    // shift all rows
                    clRow.each(function() {
                        var attr = $(this).attr('r');
                        var ind = parseInt(attr);
                        ind = ind + downrows;
                        $(this).attr("r", ind);
                    });

                    $('row c', sheet).each(function() {
                        var attr = $(this).attr('r');
                        var pre = attr.substring(0, 1);
                        var ind = parseInt(attr.substring(1));
                        ind = ind + downrows;
                        $(this).attr("r", pre + ind);
                    });

                    // helper to insert new rows
                    function AddRow(index, data) {
                        var row = '<row r="' + index + '">';
                        for (var i = 0; i < data.length; i++) {
                            row += '<c t="inlineStr" r="' + data[i].cell + index + '" s="2">';
                            row += '<is><t>' + data[i].text + '</t></is>';
                            row += '</c>';
                        }
                        row += '</row>';
                        return row;
                    }

                    // custom headers for employee expenses
                    var title1   = AddRow(1, [{ cell: 'A', text: 'Maha Chai Pvt. Ltd.' }]);
                    var title2   = AddRow(2, [{ cell: 'A', text: 'Pending Employee Expenses Report' }]);
                    var period   = AddRow(3, [{ cell: 'A', text: 'As on Date: <?php echo date("d/m/Y"); ?>' }]);
                    var user     = AddRow(4, [{ cell: 'A', text: 'Generated by: <?php echo $_SESSION["Admin"]["name"]; ?>' }]);
                    var datetime = AddRow(5, [{ cell: 'A', text: 'Generated on: <?php echo date("d/m/Y h:i A"); ?>' }]);
                    var blankRow = AddRow(6, [{ cell: 'A', text: '' }]);

                    // prepend rows
                    sheet.childNodes[0].childNodes[1].innerHTML =
                        title1 + title2 + period + user + datetime + blankRow + sheet.childNodes[0].childNodes[1].innerHTML;
                }
            }
        ]
    });
});

</script>
</body>
</html>
