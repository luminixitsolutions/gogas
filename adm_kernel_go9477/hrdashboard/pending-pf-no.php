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
<title><?php echo $Proj_Title; ?> | View Employee Account List</title>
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
<h4 class="font-weight-bold py-3 mb-0">Pending PF No Employee List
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
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Department <span
                                                    class="text-danger">*</span></label>
                                            
                                             <select class="form-control" name="Designation" id="Designation">
                                               <option selected="" value="all">All</option>
                                                <?php 
                                        $q = "select * from tbl_departments WHERE Status=1 ORDER BY Name";
                                        $r = $conn->query($q);
                                        while($rw = $r->fetch_assoc())
                                    {
                                ?>
                                                <option <?php if($_REQUEST['Designation']==$rw['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                <?php } ?>
                                            </select>
                                            
                                          
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Designation <span class="text-danger">*</span></label>
                                            <select class="form-control" name="Roll" id="Roll">
                                                <option selected="" value="all">All</option>
                                                <?php 
                                        $q = "select * from tbl_user_type WHERE Status=1 ORDER BY Name";
                                        $r = $conn->query($q);
                                        while($rw = $r->fetch_assoc())
                                    {
                                ?>
                                                <option <?php if($_REQUEST['Roll']==$rw['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
                                        <!--<div class="form-group col-md-2">
<label class="form-label">From Date </label>
<input type="date" name="FromDate" id="FromDate" class="form-control" value="<?php echo $_REQUEST['FromDate'] ?>" autocomplete="off">
</div>
<div class="form-group col-md-2">
<label class="form-label">To Date</label>
<input type="date" name="ToDate" id="ToDate" class="form-control" value="<?php echo $_REQUEST['ToDate'] ?>" autocomplete="off">
</div>-->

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
            <th>Photo</th>
            <th>Employee ID</th>
            <th>Employee Name</th>
            <th>UAN/PF No</th>
            <th>ESIC No</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Wallet Balance</th>
            <th>Monthly Salary</th>
            <th>Zone</th>
            <th>Joining Date</th>
            <th>Since Joining</th>
            <th>Contact No</th>
            <th>Another Contact No</th>
            <th>Status</th>
            <th>Under By Employee</th>
            <th>Under Franchises</th>
            
            <th>Reporting Manager</th>
            <th>Under By Reporting Manager</th>
            <th>Under By BDM</th>
            <th>Email Id</th>
            <th>Address</th>
            <th>Date of Join</th>
            
            <th>Register Date</th>
            <th>City</th>
            <th>Date Of Birth</th>
            <th>Aadhar Card No</th>
            <th>Blood Group</th>
            <th>Bank Holder Name</th>
            <th>Bank Name</th>
            <th>Account No</th>
            <th>Branch</th>
            <th>IFSC Code</th>
            <th>UPI ID</th>
            <th>Referral Code</th>
            <th>Referral Name</th>
            <th>Reference Mobile No</th>
            <th>Reference Mobile No 2</th>
            <th>Reference Email Id</th>
            <th>Nominee Name</th>
            <th>Nominee Relation</th>
            <th>Nominee Contact No</th>
            <th>Nominee Aadhar Card No</th>
            
            <th>Resignation Date</th>
            <th>Rejoin Date</th>
            <th>Approve By</th>
            
            <th>Latitude</th>
            <th>Longitude</th>
            <th>Track Location</th>
            <th>Excel</th>
        </tr>
    </thead>

    <tbody>
        <?php 
        $today = date('Y-m-d');

        // Base SQL
        $sql = "
            SELECT 
                tu.*, tut.Name,
                tu2.Fname AS UnderName,
                tu3.ShopName AS UnderFrName,
                tu4.Fname AS UserByEmpName,
                tu5.Fname AS ModifiedName,
                tu6.Fname AS UserByBdmName,
                tc.Name AS CityName,
                td.Name AS Designation_Name
            FROM tbl_users tu
            LEFT JOIN tbl_user_type tut ON tut.id = tu.Roll
            LEFT JOIN tbl_users tu2 ON tu.UnderUser = tu2.id
            LEFT JOIN tbl_users tu3 ON tu3.id = tu.UnderFrId
            LEFT JOIN tbl_users tu4 ON tu4.id = tu.UnderByUser
            LEFT JOIN tbl_users tu5 ON tu5.id = tu.ModifiedBy
            LEFT JOIN tbl_users tu6 ON tu6.id = tu.UnderByBdm
            LEFT JOIN tbl_city tc ON tc.id = tu.CityId 
            LEFT JOIN tbl_departments td ON td.id = tu.Designation 
            WHERE tu.Roll NOT IN (1,5,55,9,22,23,63,3)
            AND tu.Status = 1 AND tu.UanNo=''
        ";

        // Filters
        if (!empty($_REQUEST['UserId']) && $_REQUEST['UserId'] != 'all') {
            $sql .= " AND tu.UnderFrId = '{$_REQUEST['UserId']}'";
        }

        if (!empty($_REQUEST['EmpId']) && $_REQUEST['EmpId'] != 'all') {
            $sql .= " AND tu.id = '{$_REQUEST['EmpId']}'";
        }

        if (!empty($_REQUEST['ZoneId']) && $_REQUEST['ZoneId'] != 'all') {
            $sql .= " AND tu.ZoneId = '{$_REQUEST['ZoneId']}'";
        }
        if (!empty($_REQUEST['SubZoneId']) && $_REQUEST['SubZoneId'] != 'all') {
            $sql .= " AND tu.SubZoneId = '{$_REQUEST['SubZoneId']}'";
        }
        if (!empty($_REQUEST['Roll']) && $_REQUEST['Roll'] != 'all') {
            $sql .= " AND tu.Roll = '{$_REQUEST['Roll']}'";
        }
        if (!empty($_REQUEST['Designation']) && $_REQUEST['Designation'] != 'all') {
            $sql .= " AND tu.Designation = '{$_REQUEST['Designation']}'";
        }
        

/*if($_REQUEST['FromDate']){
                $FromDate = $_REQUEST['FromDate'];
                $sql.= " AND tu.ResignDate>='$FromDate'";
                }
                if($_REQUEST['ToDate']){
                    $ToDate = $_REQUEST['ToDate'];
                    $sql.= " AND tu.ResignDate<='$ToDate'";
                }*/
                
        $sql .= " ORDER BY tu.CreatedDate DESC";
        $res = $conn->query($sql);

        while ($row = $res->fetch_assoc()) {
            $UnderUserName = ($row['UnderUser'] == 0) ? "NA" : $row['UnderName'];

            // Zone Name
            $row2 = getRecord("SELECT * FROM tbl_zone WHERE id = '".$row['ZoneId']."'");

            // Calculate duration since joining
            $sql_user = "SELECT JoinDate FROM tbl_users WHERE id = '".$row['id']."' AND DATE(JoinDate) <= '$today'";
            $res_user = mysqli_query($conn, $sql_user);
            $duration = "0 days";

            if ($row22 = mysqli_fetch_assoc($res_user)) {
                $joinDate = $row22['JoinDate'];
                $date1 = new DateTime($joinDate);
                $date2 = new DateTime($today);
                $interval = $date1->diff($date2);
                $years = $interval->y;
                $months = $interval->m;
                $days = $interval->d;
                $duration = trim(($years ? "$years year(s) " : "") . ($months ? "$months month(s) " : "") . ($days ? "$days day(s)" : ""));
            }

            // Wallet Balance
            $sql11x = "
                SELECT SUM(debit) AS debit, SUM(credit) AS credit 
                FROM (
                    SELECT 
                        CASE WHEN Status = 'Cr' THEN SUM(Amount) ELSE 0 END AS credit,
                        CASE WHEN Status = 'Dr' THEN SUM(Amount) ELSE 0 END AS debit
                    FROM wallet
                    WHERE UserId = '".$row['id']."'
                    GROUP BY Status
                ) AS a";
            $row11x = getRecord($sql11x);
            $walletBalance = round($row11x['credit'] - $row11x['debit']);
        ?>

        <tr>
            <!-- Photo -->
            <td>
                <?php
                $photoPath = "../../uploads/" . $row["Photo"];
                if (empty($row["Photo"]) || !file_exists($photoPath)) {
                    echo '<img src="../user_icon.jpg" class="rounded-circle" style="width:40px; height:40px;">';
                } else {
                    echo '<img src="'.$photoPath.'" class="rounded-circle" style="width:40px; height:40px;">';
                }
                ?>
            </td>

            <td><?= $row['CustomerId']; ?></td>
            <td><a href="../customer-profile.php?id=<?= $row['id']; ?>" target="_blank"><?= $row['Fname'].' '.$row['Lname']; ?></a></td>
            <td><?= $row['UanNo']; ?></td>
            <td><?= $row['EsicNo']; ?></td>
            <td><?= $row['Designation_Name'];?></td>
             <td><?= $row['Name']; ?></td>
             
            <td><?= $walletBalance; ?></td>
            <td><?= $row['MonthlySalary']; ?></td>
            <td><?= $row2['Name']; ?></td>
            <td><?= date("d/m/Y", strtotime($row['JoinDate'])); ?></td>
            <td><?= $duration; ?></td>
            <td><?= $row['Phone']; ?></td>
            <td><?= $row['Phone2']; ?></td>
            <td><?= ($row['Status']=='1') ? "<span style='color:green;'>Active</span>" : "<span style='color:red;'>Inactive</span>"; ?></td>
            <td><?= $row['UserByEmpName']; ?></td>
            <td><?= $row['UnderFrName']; ?></td>
           
            <td><?= ($row['ReportingMgr']=='1') ? "<span style='color:green;'>Yes</span>" : "<span style='color:red;'>No</span>"; ?></td>
            <td><?= $UnderUserName; ?></td>
            <td><?= $row['UserByBdmName']; ?></td>
            <td><?= $row['EmailId']; ?></td>
            <td><?= $row['Address']; ?></td>
            <td><?= date("d/m/Y", strtotime($row['JoinDate'])); ?></td>
           
            <td><?= date("d/m/Y", strtotime($row['CreatedDate'])); ?></td>
            <td><?= $row['CityName']; ?></td>
            <td><?= (!empty($row['Dob']) && $row['Dob'] != '0000-00-00') ? date("d/m/Y", strtotime($row['Dob'])) : ''; ?></td>
            <td><?= $row['AadharNo']; ?></td>
            <td><?= $row['BloodGroup']; ?></td>
            <td><?= $row['AccountName']; ?></td>
            <td><?= $row['BankName']; ?></td>
            <td><?= $row['AccountNo']; ?></td>
            <td><?= $row['Branch']; ?></td>
            <td><?= $row['IfscCode']; ?></td>
            <td><?= $row['UpiNo']; ?></td>
            <td><?= $row['ReferCode']; ?></td>
            <td><?= $row['ReferName']; ?></td>
            <td><?= $row['RefPhone']; ?></td>
            <td><?= $row['RefPhone2']; ?></td>
            <td><?= $row['RefEmailId']; ?></td>
            <td><?= $row['NomineeName']; ?></td>
            <td><?= $row['NomineeRelation']; ?></td>
            <td><?= $row['NomineePhone']; ?></td>
            <td><?= $row['NomineeAadharNo']; ?></td>
            
            <td><?= (!empty($row['ResignDate']) && $row['ResignDate'] != '0000-00-00') ? date("d/m/Y", strtotime($row['ResignDate'])) : ''; ?></td>
            <td><?= (!empty($row['ReJoinDate']) && $row['ReJoinDate'] != '0000-00-00') ? date("d/m/Y", strtotime($row['ReJoinDate'])) : ''; ?></td>
            <td><?= $row['ApproveBy']; ?></td>
            
            <td><?= $row['Lattitude']; ?></td>
            <td><?= $row['Longitude']; ?></td>
            <td><a href="track-emp-location.php?id=<?= $row['id']; ?>" target="_blank">Track Location</a></td>
            <td><a href="export-to-fr-excel.php?id=<?= $row['id']; ?>" target="_blank">Export To Excel</a></td>
        </tr>

        <?php } ?>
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
        order: [[2, 'asc']],
        buttons: [
            {
                extend: 'excelHtml5',
                title: null, // disable default export title
                filename: 'pending_pf_no_employee_list',
                customize: function(xlsx) {
                    var sheet = xlsx.xl.worksheets['sheet1.xml'];
                    var downrows = 5;

                    // Shift existing data rows down to make room for custom header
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

                    // Function to create new rows in the Excel sheet
                    function AddRow(index, data) {
                        var row = '<row r="' + index + '">';
                        for (var i = 0; i < data.length; i++) {
                            row += '<c t="inlineStr" r="' + data[i].cell + index + '" s="2">';
                            row += '<is><t>' + data[i].text + '</t></is></c>';
                        }
                        row += '</row>';
                        return row;
                    }

                    // Dynamic or static PHP values for report metadata
                    var companyName = '<?php echo isset($companyName) ? $companyName : "Maha Chai Pvt. Ltd."; ?>';
                    var reportTitle = '<?php echo isset($reportTitle) ? $reportTitle : "Pending PF No Employee List"; ?>';
                    var period = '<?php echo isset($period) ? $period : "As on " . date("d M Y"); ?>';
                    var generated = '<?php echo isset($generated) ? $generated : "Generated on: " . date("d M Y h:i A"); ?>';

                    // Define the header rows
                    var title1   = AddRow(1, [{ cell: 'A', text: companyName }]);
                    var title2   = AddRow(2, [{ cell: 'A', text: reportTitle }]);
                    var periodR  = AddRow(3, [{ cell: 'A', text: period }]);
                    var genRow   = AddRow(4, [{ cell: 'A', text: generated }]);
                    var blankRow = AddRow(5, [{ cell: 'A', text: '' }]);

                    // Insert new rows into the sheet (above the existing data)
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
