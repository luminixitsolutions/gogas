<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Account-Expenses";
$Page = "Account-Peding-Expense-Request".$_GET['val'].$_GET['amount'].$_GET['days'];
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
<h4 class="font-weight-bold py-3 mb-0">Finance Pending Expense Request
  
</h4>

<div class="card" style="padding: 10px;">
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                <th>Expense Id</th>
                 <th>State Head Approve</th>
                  <th>Finance Approve</th>
                 
                   <th>Expense Date</th>
             
                <th>Employee Name</th>
                 <th>Category</th>
                 
                <th>Vendor Mobile No</th>
                <th>Amount</th>
                <th>PaymentMode</th>
                <th>Narration</th>
                 <th>Receipt</th>
                 <th>Payment Receipt</th>
              
               
               
                
               
            </tr>
        </thead>
        <tbody>
            <?php 
            
                $sql = "SELECT te.*,tu.ShopName AS EmpName,tu.Lname,tu.Photo AS Uphoto,tu2.ShopName AS MgrName,tu3.ShopName AS AccName,tec.Name As ExpCatName,tub.ShopName,tl.Name AS ExpLocation FROM tbl_expense_request te 
                INNER JOIN tbl_users tu ON tu.id=te.UserId 
                LEFT JOIN tbl_users tu2 ON tu2.id=te.MrgBy 
                LEFT JOIN tbl_users tu3 ON tu3.id=te.AccBy 
                LEFT JOIN tbl_expenses_category tec ON tec.id=te.ExpCatId 
                LEFT JOIN tbl_users_bill tub ON tub.id=te.FrId 
                LEFT JOIN tbl_locations tl ON tl.id=te.Locations WHERE te.AdminStatus=0 AND te.ManagerStatus IN (1) AND te.UserId!=0"; 
                
             
             $sql.=" ORDER BY te.CreatedDate DESC";  
            //echo $sql;
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
                 $MgrName = $row['MgrName'];
                 $AccName = $row['AccName'];
                 
             ?>
            <tr>
                <td><?php echo $row['id'];?></td>
                
                <td><?php if($row['ManagerStatus']=='1'){ echo "<span style='color:green;'>Approved<br>By $MgrName </span>";} else if($row['ManagerStatus']=='2'){ echo "<span style='color:red;'>Rejected <br> By $MgrName</span>";} else {?>
                 <a href="approve-expense-by-manager.php?id=<?php echo $row['id']; ?>"><span style='color:orange;'>Pending By State Head</span><?php } ?></a></td>
                
                
  <td id="showstatus<?php echo $row['id']; ?>"><?php if($row['AdminStatus']=='1'){ echo "<span style='color:green;'>Approved<br>By $AccName </span>";} else if($row['AdminStatus']=='2'){ echo "<span style='color:red;'>Rejected <br> By $AccName </span>";} else {?>
<a href="approve-expense-by-account.php?id=<?php echo $row['id']; ?>"  style='color:orange;'>Pending By Fianance</a><br>
 <?php } ?>
 
 </td>
  <?php if($Roll == 1){?>
  <td><a href="edit-expenses.php?id=<?php echo $row['id']; ?>" data-toggle="tooltip" data-placement="top" title="" data-original-title="Edit"><i class="lnr lnr-pencil mr-2"></i></a>&nbsp;&nbsp;
  <a onClick="return confirm('Are you sure you want delete this expense');" href="<?php echo $_SERVER['PHP_SELF']; ?>?id=<?php echo $row['id']; ?>&action=delete" data-toggle="tooltip" data-placement="top" title="" data-original-title="Delete"><i class="lnr lnr-trash text-danger"></i></a></td>
  <?php } ?>
   <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['ExpenseDate']))); ?></td>
              
               <td><?php echo $row['EmpName']; ?></td>
               <td><?php echo $row['ExpCatName'];?></td>
               <!--<td><?php echo $row['ShopName'];?></td>
               <td><?php echo $row['ExpLocation'];?></td>-->
              <td><?php echo $row['VedPhone']; ?></td>
                
                <td><?php echo $row['Amount']; ?></td>
               <td><?php echo $row['PaymentMode']; ?></td>
                  <td><?php echo $row['Narration']; ?></td>
              <td><?php if($row["Photo"] == '') {?>
                  <span style="color:red;">No Receipt Found</span>
                 <?php } else if(file_exists('../uploads/employee_expenses/'.$row["Photo"])){?>
                 <a href="../uploads/employee_expenses/<?php echo $row["Photo"];?>" target="_blank">View Receipt</a>
                  <?php }  else{?>
                <span style="color:red;">No Receipt Found</span>
             <?php } ?></td>
             
             <td><?php if($row["Photo2"] == '') {?>
                  <span style="color:red;">No Receipt Found</span>
                 <?php } else if(file_exists('../uploads/employee_expenses/'.$row["Photo2"])){?>
                 <a href="../uploads/employee_expenses/<?php echo $row["Photo2"];?>" target="_blank">View Receipt</a>
                  <?php }  else{?>
                <span style="color:red;">No Receipt Found</span>
             <?php } ?></td>
                     
               
              
           
           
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
function getExpenseVal(id){
     $('#add_button'+id).text('Please Wait...');
    var action = "fetch_expense_details";
 $.ajax({  
                url:"ajax_files/ajax_expense_details.php",  
                method:"POST",  
                data:{action:action,id:id},  
                success:function(data){  
                    var res = JSON.parse(data);
                    var rowdata = res.rowdata;
                    var walletamt = res.walletamt;
                    $('#EmplName').val(rowdata.Fname);  
                    $('#Wallet').val(walletamt); 
                    $('#ExpenseAmt').val(rowdata.Amount); 
                    $('#MgrAmount').val(rowdata.MgrAmount); 
                     $('#AccAmount').val(rowdata.MgrAmount); 
                    $('#ExpenseDate').val(rowdata.ExpenseDate); 
                    $('#ExpenseFor').val(rowdata.Narration); 
                       $('#id').val(id);  
                       $('#EmpId').val(rowdata.UserId);  
                      setTimeout(function(){  
            $('.insert_frm').modal('show');
             $('#add_button'+id).text('Approve By Popup');
        }, 1000);
                     
                }  
           });
}
 function changeStatus(id,val){
     window.location.href='expense-request.php?action=changestatus&id='+id+'&status='+val;
 }
 
   function error_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.error({
      title:    'Error',
      message:  'Record Not Saved',
      location: isRtl ? 'tl' : 'tr'
    });
  }
 
    function success_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  'Approved Successfully!',
      location: isRtl ? 'tl' : 'tr'
    });
  }
    $(document).ready(function() {
     $('#example').DataTable({
        scrollX: true,
        dom: 'Bfrtip',
        buttons: [
            {
                extend: 'excelHtml5',
                title: 'Export Data',
                text: 'Export Excel'
            }
        ],
        order: [
            [0, 'asc']
        ],
        pageLength: 25,
       
    });
    $('#validation-form').on('submit', function(e){
      e.preventDefault();    
      var action = $('#action').val();
    if ($('#validation-form').valid()){ 
         $.ajax({  
                url :"ajax_files/ajax_expense_details.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                    console.log(data);
               var res = JSON.parse(data);
               var response = res.response;
               var id = res.id;
               var status = res.status;
                    if(response == 1){
                        $('#showstatus'+id).html(status);
                      success_toast();
                      $('#EmplName').val('');  
                    $('#Wallet').val('');
                    $('#ExpenseAmt').val('');
                    $('#MgrAmount').val('');
                    $('#MgrAmount').val('');
                    $('#ExpenseDate').val('');
                    $('#AccAmount').val('');
                    $('#ExpenseFor').val('');
                    $('#MannagerComment').val('');
                      $('.insert_frm').modal('hide'); 
                      
                    }
                    else{
                      error_toast();
                      $('.insert_frm').modal('show'); 
                    }
                      $('#submit').attr('disabled',false);
                       $('#submit').text('Submit');
                        $('#action').val("Save");  
                }  
           })  

  }
else{
    return false;
}
  });
});
</script>
</body>
</html>
