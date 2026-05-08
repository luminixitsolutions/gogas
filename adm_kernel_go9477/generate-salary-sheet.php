<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Employee";
$Page = "View-Employee";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title>Employee_Salary_Sheet</title> 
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



<style>
    
</style>

<div class="layout-content">

<div class="container-fluid flex-grow-1 container-p-y">
<h4 class="font-weight-bold py-3 mb-0">Salary Excel Sheet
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
                                                <?php 
                                                if (empty($_REQUEST["ZoneId"]) || $_REQUEST["ZoneId"] == "all") {
                                                   $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1 AND id!=12 ORDER BY Name"; 
                                                }
                                                else{
                                                $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1 AND id!=12 AND CatId='".$_REQUEST["ZoneId"]."' ORDER BY Name";
                                                }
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
                                                if (empty($_REQUEST["SubZoneId"]) || $_REQUEST["SubZoneId"] == "all") {
                                                    $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!='' AND id!=8757 AND OwnFranchise NOT IN(2,4) ORDER BY ShopName";
                                                }
                                                else{
  $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll IN(5) AND ShopName!='' AND id!=8757 AND SubZoneId='".$_REQUEST["SubZoneId"]."' AND OwnFranchise NOT IN(2,4) ORDER BY ShopName";
                                                }
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
                                                <option <?php if($_REQUEST['FrId']==$result['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $result['id']; ?>"><?php echo $result['ShopName']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
 
  <div class="form-group col-md-4">
                                            <label class="form-label">Employee</label>
                                            <select class="select2-demo form-control" name="ExeId" id="ExeId">
                                                <option selected="" value="all">All</option>
                                                <?php 
                                                if (empty($_REQUEST["FrId"]) || $_REQUEST["FrId"] == "all") {
                                                    $sql12 = "SELECT id,ShopName,CustomerId FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3)  ORDER BY ShopName";
                                                }
                                                else{
  $sql12 = "SELECT id,ShopName,CustomerId FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND UnderFrId='".$_REQUEST["FrId"]."'  ORDER BY ShopName";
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
<label class="form-label">Month</label>
<select class="form-control" style="width: 100%" name="month" id="month" required>
<option <?php if($_REQUEST['month'] == '01'){?> selected <?php } ?> value="01">Jan</option>
<option <?php if($_REQUEST['month'] == '02'){?> selected <?php } ?> value="02">Feb</option>
<option <?php if($_REQUEST['month'] == '03'){?> selected <?php } ?> value="03">Mar</option>
<option <?php if($_REQUEST['month'] == '04'){?> selected <?php } ?> value="04">Apr</option>
<option <?php if($_REQUEST['month'] == '05'){?> selected <?php } ?> value="05">May</option>
<option <?php if($_REQUEST['month'] == '06'){?> selected <?php } ?> value="06">Jun</option>
<option <?php if($_REQUEST['month'] == '07'){?> selected <?php } ?> value="07">Jul</option>
<option <?php if($_REQUEST['month'] == '08'){?> selected <?php } ?> value="08">Aug</option>
<option <?php if($_REQUEST['month'] == '09'){?> selected <?php } ?> value="09">Sep</option>
<option <?php if($_REQUEST['month'] == '10'){?> selected <?php } ?> value="10">Oct</option>
<option <?php if($_REQUEST['month'] == '11'){?> selected <?php } ?> value="11">Nov</option>
<option <?php if($_REQUEST['month'] == '12'){?> selected <?php } ?> value="12">Dec</option>
  </select>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-2">
<label class="form-label">Year</label>
<select class="form-control" style="width: 100%" name="year" id="year" required>
     <option <?php if($_REQUEST['year'] == '2026'){?> selected <?php } ?> value="2026">2026</option>
     <option <?php if($_REQUEST['year'] == '2025'){?> selected <?php } ?> value="2025">2025</option>
    <option <?php if($_REQUEST['year'] == '2024'){?> selected <?php } ?> value="2024">2024</option>
  </select>
<div class="clearfix"></div>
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
   <?php if(isset($_REQUEST['Search'])) {?>
<div class="card-datatable table-responsive">
<table id="example" class="table table-striped table-bordered" style="width:100%">
        <thead>
            <tr>
              <th>SR No</th>
            <th>Emp Code</th>
            <th>Name of the Employee</th>
            <th>UAN Number</th>
            <th>Insurance Number</th>
            <th>Employee Location</th>
            <th>Zone</th>
            <th>Sub Zone</th>
            <!--<th>BDM</th>-->
            <th>Gender</th>
            <th>Monthly Salary</th>
            <th>Pay Day</th>
            <th>As Per Go Gas Attendence records</th>
            <th>Actual Salary</th>
            <th>Deduction</th>
            <th>Salary Payable</th>
            <th>Basic Salary</th>
            <th>HRA</th>
            <th>Conveyance Allowance</th>
            <th>Medical Allowance</th>
            <th>Special Allowance</th>
            <th>Amount Consider for Dedcution of EPF</th>
            <th>Employer PF Contribution</th>
            <th>Admin Charges @1%</th>
            <th>ESIC Employer</th>
            <th>Employee PF</th>
            <th>Employee ESIC</th>
            <th>Professional Tax</th>
            <th>Advance Salary</th>
            <th>Referral</th>
            <th>Arriars</th>
            <th>TDS</th>
             <th>Salary Payable</th>
            <th>Status</th>
            <th>Account Number</th>
            <th>IFSC Code</th>
            <th>Bank Holder Name</th>
            <th>Bank Name</th>
            <th>Remarks</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $i=1;
            $month = $_REQUEST['month'] ?? date("m");
$year  = $_REQUEST['year'] ?? date("Y");

// First day of the month
$fromdate = date("Y-m-01", strtotime("$year-$month-01"));
// Last day of the month
$todate = date("Y-m-t", strtotime("$year-$month-01"));
// Total days in month
$total_days = date("t", strtotime("$year-$month-01"));

            $sql = "SELECT tu.id,tu.CustomerId,tu.Fname,tu.UanNo,tu.EsicNo,tu2.ShopName,tz.Name AS ZoneName,tsz.Name AS SubZoneName,tu3.Fname AS BdmName,tu.MonthlySalary,tu.Gender,tu.Status,tu.AccountNo,tu.IfscCode,tu.AccountName,tu.BankName FROM tbl_users tu 
                    LEFT JOIN tbl_users tu2 ON tu2.id=tu.UnderFrId 
                    LEFT JOIN tbl_zone tz ON tz.id=tu.ZoneId 
                    LEFT JOIN tbl_sub_zone tsz ON tsz.id=tu.SubZoneId 
                    LEFT JOIN tbl_users tu3 ON tu3.id=tu.UnderByBdm
                    WHERE tu.Roll NOT IN(1,5,55,9,22,23,63,3) AND tu.Status=1 AND tu.MonthlySalary>0 ";
            if($_REQUEST['ExeId'] && $_REQUEST['ExeId'] != 'all'){
        $sql .= " AND tu.id='".$_REQUEST['ExeId']."'";
    }
    if($_REQUEST['ZoneId'] && $_REQUEST['ZoneId'] != 'all'){
        $sql .= " AND tu.ZoneId='".$_REQUEST['ZoneId']."'";
    }
    if($_REQUEST['SubZoneId'] && $_REQUEST['SubZoneId'] != 'all'){
        $sql .= " AND tu.SubZoneId='".$_REQUEST['SubZoneId']."'";
    }
    if($_REQUEST['FrId'] && $_REQUEST['FrId'] != 'all'){
        $sql .= " AND tu.UnderFrId='".$_REQUEST['FrId']."'";
    }
            $row = getList($sql); 
            foreach($row as $result){
                $UanNo = $result['UanNo'];
                $EsicNo = $result['EsicNo'];
                $UserId = $result['id'];
                
                 $sql4 = "SELECT COUNT(DISTINCT w.punch_date) AS TotalWeekOff 
FROM tbl_week_off_punch w
WHERE w.user_id = '$UserId'
AND w.punch_date >= '$fromdate'
AND w.punch_date <= '$todate'
AND NOT EXISTS (
    SELECT 1 FROM tbl_attendance a
    WHERE a.UserId = w.user_id
    AND a.CreatedDate = w.punch_date
    AND a.Type = 2)";
                $row4 = getRecord($sql4);
                $TotalWeekOff = $row4['TotalWeekOff'];
                $sql3 = "SELECT COUNT(DISTINCT CreatedDate) AS PresentDay FROM `tbl_attendance` WHERE UserId='$UserId' AND CreatedDate>='$fromdate' AND CreatedDate<='$todate' AND Type=2";
                $row3 = getRecord($sql3);
                $PresentDay = $row3['PresentDay']+$TotalWeekOff;
                
                $actual_salary = round(($result['MonthlySalary']/$total_days)*$PresentDay);
                $deducation = 0;
                $payable_salary = round($actual_salary-$deducation);
                $basic_salary = round(($payable_salary*40)/100);
                $hra = round(($basic_salary*50)/100);
                $conveyance_alloance = 800;
                $medical_alloance = 1200;
                // EPF Deduction Limit
                if ($basic_salary >= 15000) {
                    $epf_deduction = 15000;
                } else {
                    $epf_deduction = $basic_salary;
                }
                
                // PF Contribution Calculation
                if (empty($UanNo)) {
                    // No PF if UAN not available
                    $pf_contribution = 0;
                } else {
                    // If deduction reaches the cap
                    if ($epf_deduction >= 15000) {
                        $pf_contribution = 1800; // 12% of 15000
                    } else {
                        $pf_contribution = round(($epf_deduction * 12) / 100);
                    }
                }
                
                // Admin Charges
                if (empty($UanNo)) {
                    // No PF if UAN not available
                    $admin_charges = 0;
                } else {
                    // If deduction reaches the cap
                    if ($epf_deduction >= 15000) {
                        $admin_charges = 150; // 12% of 15000
                    } else if ($epf_deduction < 15000) {
                        $admin_charges = round(($epf_deduction * 1) / 100);
                        
                    }
                }
                
                // Employeer ESIC
                if (empty($EsicNo)) {
                    // No PF if UAN not available
                    $emp_esic = 0;
                } else if ($epf_deduction <= 21000) {
                    $emp_esic = round(($actual_salary*3.25)/100);
                }
                
                 // Employeer ESIC
                if (empty($EsicNo)) {
                    // No PF if UAN not available
                    $emp_esic2 = 0;
                } else if ($epf_deduction <= 21000) {
                    $emp_esic2 = round(($actual_salary*0.75)/100);
                }
                
                $professional_tax = 200;
                
                $sql2 = "SELECT IFNULL(SUM(AdvanceSalary), 0) AS AdvanceSalary 
                        FROM tbl_advance_salary 
                        WHERE UserId='$UserId' 
                        AND HrStatus = 1 
                        AND AdvanceDate >= '$fromdate' 
                        AND AdvanceDate <= '$todate'";
                $row2 = getRecord($sql2);
                $advance_salary = $row2['AdvanceSalary'];
                
                
             ?>
            <tr>
            <td><?php echo $i;?></td>
            <td><?php echo $result['CustomerId']; ?></td>
            <td><?php echo $result['Fname']; ?></td>
            <td><?php echo $result['UanNo']; ?></td>
            <td><?php echo $result['EsicNo']; ?></td>    
            <td><?php echo $result['ShopName']; ?></td>    
            <td><?php echo $result['ZoneName']; ?></td>    
            <td><?php echo $result['SubZoneName'];?></td>
            <!--<td><?php echo $result['BdmName']; ?></td>    -->
            <td><?php echo $result['Gender']; ?></td>    
            <td><?php echo $result['MonthlySalary']; ?></td>    
            <td><?php echo $total_days;?></td>
            <td><?php echo $PresentDay;?></td>
            <td><?php echo $actual_salary; ?></td>    
            <td><?php echo $deducation; ?></td>
            <td><?php echo $payable_salary;?></td>
            <td><?php echo $basic_salary;?></td>
            <td><?php echo $hra;?></td>
            <td><?php echo $conveyance_alloance;?></td>
            <td><?php echo $medical_alloance;?></td>
            <td><?php echo $payable_salary-$basic_salary-$hra-$conveyance_alloance-$medical_alloance-$pf_contribution;?></td>
            <td><?php echo $epf_deduction;?> </td>
            <td><?php echo $pf_contribution;?></td>
            <td><?php echo $admin_charges;?></td>
            <td><?php echo $emp_esic;?></td>
           <td><?php echo $pf_contribution;?> </td>
           <td><?php echo $emp_esic2;?></td>
           <td><?php echo $professional_tax;?></td>
           <td><?php echo $advance_salary;?></td>
           <td>0</td>
           <td>0</td>
           <td>0</td>
           <td><?php echo $payable_salary-$pf_contribution-$pf_contribution-$emp_esic2-$professional_tax-$advance_salary;?></td>
            <td><?php if($result['Status']=='1'){echo "<span style='color:green;'>Active</span>";} else { echo "<span style='color:red;'>In Active</span>";} ?></td>
            <td>'<?php echo $result['AccountNo']; ?></td>    
            <td><?php echo $result['IfscCode']; ?></td>    
            <td><?php echo $result['AccountName']; ?></td>    
            <td><?php echo $result['BankName']; ?></td>
            <td>-</td>
            
    
              
            </tr>
           <?php $i++;} ?>
        </tbody>
    </table>
</div>
<?php } ?>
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
        buttons: [
            'excelHtml5'
        ],
        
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
