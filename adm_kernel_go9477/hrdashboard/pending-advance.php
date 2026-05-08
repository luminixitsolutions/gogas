<?php 
session_start();
include_once '../config.php';
include_once '../auth.php';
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
<link rel="icon" type="image/x-icon" href="assets/img/favicon.ico">
<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700" rel="stylesheet">
<link rel="stylesheet" href="../assets/fonts/fontawesome.css">
<link rel="stylesheet" href="../assets/fonts/ionicons.css">
<link rel="stylesheet" href="../assets/fonts/linearicons.css">
<link rel="stylesheet" href="../assets/fonts/open-iconic.css">
<link rel="stylesheet" href="../assets/fonts/pe-icon-7-stroke.css">
<link rel="stylesheet" href="../assets/fonts/feather.css">
<link rel="stylesheet" href="../assets/css/bootstrap-material.css">
<link rel="stylesheet" href="../assets/css/shreerang-material.css">
<link rel="stylesheet" href="../assets/css/uikit.css">
<link rel="stylesheet" href="../assets/libs/datatables/datatables.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.2.3/css/responsive.bootstrap.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/1.6.2/css/buttons.dataTables.min.css">
<link rel="stylesheet" href="../assets/libs/select2/select2.css">
<link rel="stylesheet" href="../assets/libs/bootstrap-multiselect/bootstrap-multiselect.css">
<link rel="stylesheet" href="../assets/libs/bootstrap-select/bootstrap-select.css">
</head>
<body>

 <div class="layout-wrapper layout-1 layout-without-sidenav">
<div class="layout-inner">

 <?php //include_once 'top_header.php'; include_once 'sidebar.php'; ?>


<div class="layout-container">



<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">HR Pending Advance Request Lists
</h4>

<div class="card" style="padding: 10px;">
    <div id="accordion2">
<div class="card mb-2">
                                        
                                        <div id="accordion2-2" class="collapse show" data-parent="#accordion2">
                                            <div class="" style="padding:5px;">
                                                <form id="validation-form" method="post" enctype="multipart/form-data" action="">
<div class="form-row">

  <div class="form-group col-md-2">
                                            <label class="form-label">Zone </label>
                                            <select class="form-control" id="ZoneId" name="ZoneId" required="">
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
                                            <select class="form-control" id="SubZoneId" name="SubZoneId" required="">
                                                <option selected=""  value="all">All</option>
                                                <?php $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1";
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
                                            <select class="select2-demo form-control" name="UserId" id="UserId">
                                                <option selected="" value="all">All</option>
                                                <?php 
  $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!=''";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($_REQUEST['UserId']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['ShopName']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>


<div class="form-group col-md-4">
                                            <label class="form-label">Employee</label>
                                            <select class="select2-demo form-control" name="EmpId" id="EmpId">
                                                <option selected="" value="all">All</option>
                                                <?php 
  $sql121 = "SELECT id,Fname FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1";
  $row121 = getList($sql121);
  foreach($row121 as $result121){
     ?>
                                                <option <?php if($_REQUEST['EmpId']==$result121['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result121['id']; ?>"><?php echo $result121['Fname']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <div class="form-group col-md-2">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_REQUEST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_REQUEST['ToDate'] ?>" autocomplete="off">
</div>

<input type="hidden" name="Search" value="Search">
<div class="form-group col-md-1" style="padding-top:30px;">
<button type="submit" name="submit" class="btn btn-primary btn-finish">Search</button>
</div>
<?php if(isset($_REQUEST['Search'])) {?>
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
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
                
                <th>Request Id</th>
                    <th>Request Date</th>
                    <th>Manager Approve</th>
                    <th>HR Approve</th>
                   
                 
               <th>Photo</th>
               <th>Employee code</th>
                <th>Employee Name</th>
                <th>Location</th>
               <th>Advance Salary</th>
                <th>Narration</th>
             <th>Bank Holder Name</th>
                <th>Bank Name</th>
                <th>Account No</th>
                <th>Branch</th>
                <th>IFSC Code</th>
                <th>UPI ID</th>
                
               
                
               
            </tr>
        </thead>
        <tbody>
            <?php 
            $i=1;
          
         
              $sql = "SELECT te.*,tc.Name AS CityName,tu.CustomerId,tu.Fname,tu.Lname,tu.Photo AS Uphoto,tu2.Fname AS MgrName,tu.AccountName,tu.BankName,tu.AccountNo,tu.Branch,tu.IfscCode,tu.UpiNo FROM tbl_advance_salary te 
                INNER JOIN tbl_users tu ON tu.id=te.UserId 
                LEFT JOIN tbl_users tu2 ON tu2.id=te.MrgBy 
                LEFT JOIN tbl_city tc ON tc.id=tu.CityId 
                WHERE te.UserId!=0 AND te.HrStatus=0 "; 
            
             // Filters
        if (!empty($_REQUEST['UserId']) && $_REQUEST['UserId'] != 'all') {
            $sql .= " AND tu.UnderFrId = '{$_REQUEST['UserId']}'";
        }

        if (!empty($_REQUEST['EmpId']) && $_REQUEST['EmpId'] != 'all') {
            $sql .= " AND te.UserId = '{$_REQUEST['EmpId']}'";
        }

        if (!empty($_REQUEST['ZoneId']) && $_REQUEST['ZoneId'] != 'all') {
            $sql .= " AND tu.ZoneId = '{$_REQUEST['ZoneId']}'";
        }
        if (!empty($_REQUEST['SubZoneId']) && $_REQUEST['SubZoneId'] != 'all') {
            $sql .= " AND tu.SubZoneId = '{$_REQUEST['SubZoneId']}'";
        }

if($_REQUEST['FromDate']){
                $FromDate = $_REQUEST['FromDate'];
                $sql.= " AND te.AdvanceDate>='$FromDate'";
                }
                if($_REQUEST['ToDate']){
                    $ToDate = $_REQUEST['ToDate'];
                    $sql.= " AND te.AdvanceDate<='$ToDate'";
                }
                
            $sql.=" ORDER BY te.AdvanceDate DESC";
            //echo $sql;
            $res = $conn->query($sql);
            while($row = $res->fetch_assoc())
            {
                    $MgrName = $row['MgrName'];
                     
             $bdmdate = date("d/m/Y", strtotime(str_replace('-', '/',$row['MannagerApproveDate'])));
               
             ?>
          <tr>
                

<td><?php echo $row['id'];?></td>
  <td><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$row['AdvanceDate']))); ?></td>
  
  <td id="showstatus<?php echo $row['id']; ?>"><?php if($row['ManagerStatus']=='1'){ echo "<span style='color:green;'>Approved<br>By $MgrName | $bdmdate </span>";} else if($row['ManagerStatus']=='2'){ echo "<span style='color:red;'>Rejected <br> By $MgrName | $bdmdate</span>";} else {?>
 <span style='color:orange;'>Pending By Manager</span><?php } ?><br>
  </td>
  
                <td><?php if($row['HrStatus']=='1'){ echo "<span style='color:green;'>Approved<br>By HR </span>";} else if($row['HrStatus']=='2'){ echo "<span style='color:red;'>Rejected <br> By HR</span>";} else {?>
                 <span style='color:orange;'>Pending By HR</span><?php } ?></td>
               
 

               <td> <?php if($row["Uphoto"] == '') {?>
                  <img src="../user_icon.jpg" class="d-block ui-w-40 rounded-circle"  style="width: 40px;height: 40px;"> 
                 <?php } else if(file_exists('../../uploads/'.$row["Uphoto"])){?>
                 <img src="../../uploads/<?php echo $row["Uphoto"];?>" class="d-block ui-w-40 rounded-circle" alt="" style="width: 40px;height: 40px;">
                  <?php }  else{?>
                 <img src="../user_icon.jpg" class="d-block ui-w-40 rounded-circle" style="width: 40px;height: 40px;"> 
             <?php } ?></td>
              <td><?php echo $row['CustomerId']; ?></td>
               <td><?php echo $row['Fname']." ".$row['Lname']; ?></td>
               
               <td><?php echo $row['CityName']; ?></td>
                  <td><?php echo $row['AdvanceSalary']; ?></td>
                   <td><?php echo $row['Narration']; ?></td>
             
                <td><?php echo $row['AccountName']; ?></td>
            <td><?php echo $row['BankName']; ?></td>
            <td><?php echo $row['AccountNo']; ?></td>
            <td><?php echo $row['Branch']; ?></td>
            <td><?php echo $row['IfscCode']; ?></td>
            <td><?php echo $row['UpiNo']; ?></td>
              
           
           
            </tr>
           <?php $i++;}  ?>
        </tbody>
    </table>

</div>
</div>
</div>


<?php include_once '../footer.php'; ?>

</div>

</div>

</div>

<div class="layout-overlay layout-sidenav-toggle"></div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="../assets/js/pace.js"></script>
<script src="../assets/libs/popper/popper.js"></script>
<script src="../assets/js/bootstrap.js"></script>
<script src="../assets/js/sidenav.js"></script>
<script src="../assets/js/layout-helpers.js"></script>
<script src="../assets/js/material-ripple.js"></script>
<script src="../assets/libs/datatables/datatables.js"></script>
<script src="../assets/js/pages/tables_datatables.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/dataTables.buttons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/1.6.2/js/buttons.html5.min.js"></script>
<script src="../assets/libs/bootstrap-select/bootstrap-select.js"></script>
<script src="../assets/libs/bootstrap-multiselect/bootstrap-multiselect.js"></script>
<script src="../assets/js/pages/forms_selects.js"></script>
<script src="../assets/libs/select2/select2.js"></script>

<script type="text/javascript">
 
    $(document).ready(function() {
    $('#example').DataTable({
        "scrollX": true,
        dom: 'Bfrtip',
        order: [[2 'asc']],
        buttons: [
            {
                extend: 'excelHtml5',
                title: null, // Disable default Excel header title
                filename: 'hr_pending_advance_request_list',
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    var downrows = 5;

                    // Shift existing rows to make space for custom header rows
                    var clRow = $('row', sheet);
                    clRow.each(function() {
                        var ind = parseInt($(this).attr('r'));
                        $(this).attr("r", ind + downrows);
                    });

                    $('row c', sheet).each(function() {
                        var pre = $(this).attr('r').substring(0, 1);
                        var ind = parseInt($(this).attr('r').substring(1));
                        $(this).attr("r", pre + (ind + downrows));
                    });

                    // Helper function to add a row
                    function AddRow(index, data) {
                        var row = '<row r="' + index + '">';
                        for (var i = 0; i < data.length; i++) {
                            row += '<c t="inlineStr" r="' + data[i].cell + index + '" s="2">';
                            row += '<is><t>' + data[i].text + '</t></is></c>';
                        }
                        row += '</row>';
                        return row;
                    }

                    // PHP variables or static text
                    var companyName = '<?php echo isset($companyName) ? $companyName : "Maha Chai Pvt. Ltd."; ?>';
                    var reportTitle = '<?php echo isset($reportTitle) ? $reportTitle : "HR Pending Advance Request List"; ?>';
                    var period = '<?php echo isset($period) ? $period : "As on " . date("d M Y"); ?>';
                    var generated = '<?php echo isset($generated) ? $generated : "Generated on: " . date("d M Y h:i A"); ?>';

                    // Custom header rows
                    var title1   = AddRow(1, [{ cell: 'A', text: companyName }]);
                    var title2   = AddRow(2, [{ cell: 'A', text: reportTitle }]);
                    var periodR  = AddRow(3, [{ cell: 'A', text: period }]);
                    var genRow   = AddRow(4, [{ cell: 'A', text: generated }]);
                    var blankRow = AddRow(5, [{ cell: 'A', text: '' }]);

                    // Insert header before actual table data
                    sheet.childNodes[0].childNodes[1].innerHTML =
                        title1 + title2 + periodR + genRow + blankRow + sheet.childNodes[0].childNodes[1].innerHTML;
                }
            }
        ]
    });
});

</script>
</body>
</html>
