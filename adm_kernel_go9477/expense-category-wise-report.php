<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "HO-Admin-Expenses";
$Page = "HO-Admin-Approve-Expense-Request";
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
<h4 class="font-weight-bold py-3 mb-0">Expenses Catgeory Wise Report
  
</h4>

<div class="card" style="padding: 10px;">
     <div id="accordion2">
<div class="card mb-2">
                                        
                                        <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                            <div class="" style="padding:5px;">
                                                 <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">

 <div class="form-group col-md-4">
                                                    <label class="form-label">Employee</label>
                                                    <select class="select2-demo form-control" name="UserId">
                                                        <option selected="" value="all">All</option>


                                                        <?php
                                                        $sql33 = "SELECT * FROM `tbl_users` WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1";
                                                        $row33 = getList($sql33);
                                                        foreach ($row33 as $result) {
                                                        ?>
                                                            <option value="<?php echo $result['id']; ?>" <?php if ($_POST["UserId"] == $result['id']) { ?> selected <?php } ?>>
                                                                <?php echo $result['Fname']; ?></option>
                                                        <?php } ?>
                                                    </select>

                                                </div>
                                                
 <div class="form-group col-md-4">
                                                    <label class="form-label">Expense Category</label>
                                                    <select class="select2-demo form-control" name="ExpCatId">
                                                        <option selected="" value="all">All</option>


                                                        <?php
                                                        $sql33 = "SELECT * FROM `tbl_expenses_category` WHERE Status=1";
                                                        $row33 = getList($sql33);
                                                        foreach ($row33 as $result) {
                                                        ?>
                                                            <option value="<?php echo $result['id']; ?>" <?php if ($_POST["ExpCatId"] == $result['id']) { ?> selected <?php } ?>>
                                                                <?php echo $result['Name']; ?></option>
                                                        <?php } ?>
                                                    </select>

                                                </div>
<div class="form-group col-md-3">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_POST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-3">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_POST['ToDate'] ?>" autocomplete="off">
</div>
<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-1" style="padding-top: 30px;">
    <label class="form-label">&nbsp;</label>
<button type="submit" class="btn btn-primary btn-finish">Search</button>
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
  
  <!--<div class="form-group col-md-1" style="padding-top: 30px;">
    <button type="submit" name="Export" value="1" class="btn btn-success">
        Export Excel
    </button>
</div>
-->
<?php
if (isset($_POST['Export'])) {
    include_once 'export_expenses_excel.php';
    exit;
}

?>
  <div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
    <thead>
        <tr>
            <th>Expense Id</th>
            <th>Expense Date</th>
            <th>Employee Id</th>
            <th>Employee Name</th>
            <th>Franchsie Id</th>
            <th>Franchsie Name</th>
            <th>Category</th>
            <th>Amount</th>
            <th>PaymentMode</th>
            <th>Vendor Mobile No</th>
            <th>Narration</th>
            <th>GST</th>
            <th>Receipt</th>
            <th>Payment Receipt</th>
            <th>PDF</th>
            <th>Product Image</th>
        </tr>
    </thead>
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
$(document).ready(function () {
    <?php if(isset($_POST['Search'])) {?>
    $('#example').DataTable({
        processing: true,
        serverSide: true,
        scrollX: true,
        pageLength: 20000,
        order: [[0, 'desc']],
        ajax: {
            url: "ajax_files/get_expenses_server.php",
            type: "POST",
            data: {
                UserId: $('select[name="UserId"]').val(),
                ExpCatId: $('select[name="ExpCatId"]').val(),
                FromDate: $('#FromDate').val(),
                ToDate: $('#ToDate').val()
            }
        },
        dom: 'Bfrtip',
        buttons: [
            'excelHtml5'
        ]
    });
    <?php } ?>
});

</script>
</body>
</html>
