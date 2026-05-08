<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Employee";
$Page = "Add-Employee";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - <?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Employee Account
    </title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="" />

    <?php include_once 'header_script.php'; ?>
    <script src="ckeditor/ckeditor.js"></script>
</head>

<body>
   <style type="text/css">
    .password-tog-info {
        display: inline-block;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        position: absolute;
        right: 50px;
        top: 30px;
        text-transform: uppercase;
        z-index: 2;
    }

    fieldset legend {
        background: inherit;
        font-family: "Lato", sans-serif;
        color: #650812;
        font-size: 15px;
        left: 10px;
        padding: 0 10px;
        position: absolute;
        top: -12px;
        font-weight: 400;
        width: auto !important;
        border: none !important;
    }

    fieldset {
        background: #ffffff;
        border: 1px solid #4FAFB8;
        border-radius: 5px;
        margin: 20px 0 1px 0;
        padding: 20px;
        position: relative;
    }
    #loader {
    display: none;
    position: fixed;
    z-index: 9999;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(255, 255, 255, 0.7);
    text-align: center;
    padding-top: 20%;
    font-size: 24px;
    font-weight: bold;
    color: #333;
}
    .card-body .form-row { align-items: flex-end; margin-bottom: 0.5rem; }
    .card-body .form-row .form-group { margin-bottom: 0; }
    </style>
     <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

             <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


            <div class="layout-container">

                

                <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_users WHERE id='$id'";
$row7 = getRecord($sql7);
$row7['Options'] = explode(',', $row7['Options2']);
$row7['ExpCatId'] = explode(',', $row7['ExpCatId']);
$row7['CocoFranchiseAccess'] = explode(',', $row7['CocoFranchiseAccess']);
$row7['AssignFranchiseAttendance'] = explode(',', $row7['AssignFranchiseAttendance']);
$row7['AssignFranchiseVedExp'] = explode(',', $row7['AssignFranchiseVedExp']);
$row7['AssignFranchiseBdm'] = explode(',', $row7['AssignFranchiseBdm']);
$row7['AssignFranchiseNsoVedExp'] = explode(',',$row7['AssignFranchiseNsoVedExp']);
$row7['zone'] = explode(',', $row7['zone']);


$row7['vedzones'] = explode(',', $row7['vedzones']);
$row7['nsovedzones'] = explode(',', $row7['nsovedzones']);
$row7['vedSubzones'] = explode(',', $row7['vedSubzones']);
$row7['nsovedSubzones'] = explode(',', $row7['nsovedSubzones']);

$sql71 = "SELECT * FROM tbl_users2 WHERE UserId='$id'";
$row71 = getRecord($sql71);
$row71['cpsubzones'] = explode(',', $row71['cpsubzones']);
$row71['cpzones'] = explode(',', $row71['cpzones']);
$row71['cpfranchise'] = explode(',', $row71['cpfranchise']);
$row71['EmployeeShiftId'] = (isset($row71['EmployeeShiftId']) && $row71['EmployeeShiftId'] !== '' && $row71['EmployeeShiftId'] !== null) ? explode(',', $row71['EmployeeShiftId']) : array();
?>

                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0"><?php if($_GET['id']) {?>Edit <?php } else{?> Add
                            <?php } ?> Employee Account</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <div id="alert_message"></div>
                                <form id="validation-form" method="post" autocomplete="off" action="ajax_files/ajax_employee.php" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
                                    <input type="hidden" name="action" value="Save" id="action">
                                     <fieldset>
 <legend>Personal Detail</legend>
                                    <div class="form-row">
                                       
                                        <div class="form-group col-md-4">
    <label class="form-label">Aadhar Card No</label>
    <input type="text" name="AadharNo" class="form-control" id="AadharNo"
        placeholder="Enter 12-digit Aadhar No" maxlength="12" value="<?php echo $row7["AadharNo"]; ?>"
        oninput="checkAadharLength(this.value)">
    <div class="clearfix"></div>
</div>

<input type="hidden" id="ref_id">

<div class="form-group col-md-4">
    <label class="form-label">Aadhar Card OTP</label>
    <input type="text" name="AadharOtp" class="form-control" id="AadharOtp"
        placeholder="Enter 6-digit OTP" maxlength="6"
        oninput="checkOtpLength(this.value)">
    <div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
    <label class="form-label">PAN Card No</label>
    <input type="text" name="PanNo" class="form-control" id="PanCardNo"
        placeholder="Enter Pan Card No" value="<?php echo $row7["PanNo"]; ?>" oninput="checkPanCardLength(this.value)">
    <div class="clearfix"></div>
</div>
</div>
<div class="form-row">
                                       <div class="form-group col-md-4">
                                            <label class="form-label">Employee Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="Fname" id="Fname" class="form-control"
                                                placeholder="" value="<?php echo $row7["Fname"]; ?>"
                                                autocomplete="off">
                                        </div>

                                         <div class="form-group col-md-3">
                                            <label class="form-label">Education</label>
                                            <input type="text" name="Education" id="Education" class="form-control"
                                                placeholder="" value="<?php echo $row7["Education"]; ?>"
                                                autocomplete="off">
                                        </div>

                                         <div class="form-group col-md-2">
                                            <label class="form-label">UAN No </label>
                                            <input type="text" name="UanNo" id="UanNo" class="form-control"
                                                placeholder="" value="<?php echo $row7["UanNo"]; ?>"
                                                autocomplete="off">
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">ESIC No </label>
                                            <input type="text" name="EsicNo" id="EsicNo" class="form-control"
                                                placeholder="" value="<?php echo $row7["EsicNo"]; ?>"
                                                autocomplete="off">
                                        </div>
</div>
<div class="form-row">
                                        <div class="form-group col-md-3">
    <label class="form-label">Gender <span class="text-danger">*</span></label>
    <select class="form-control" name="Gender" id="Gender" required="">
<option selected="" disabled="">Select Gender</option>
  
      <option <?php if('Male'==$row7['Gender']){ ?> selected <?php } ?> value="Male">Male</option>
    <option <?php if('Female'==$row7['Gender']){ ?> selected <?php } ?> value="Female">Female</option>
    <option <?php if('Transgender'==$row7['Gender']){ ?> selected <?php } ?> value="Transgender">Transgender</option>
    
</select>
  </div>
  
                                         <div class="form-group col-md-3">
    <label class="form-label">Country <span class="text-danger">*</span></label>
    <select class="form-control" name="CountryId" id="CountryId" required="">
<option selected="" disabled="">Select Country</option>
    <?php 
      $q = "select * from tbl_country";
      $r = $conn->query($q);
      while($rw = $r->fetch_assoc())
      {
    ?>
      <option <?php if(1==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
    <?php } ?>
</select>
  </div>
  <div class="form-group col-md-3">
    <label class="form-label">State <span class="text-danger">*</span></label>
<select class="form-control" id="StateId" name="StateId" required="">
<option selected="" disabled="">Select State</option>
 <?php 
        $CountryId = $row7['CountryId'];
        $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if($row7['StateId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
  </div>
  <div class="form-group col-md-3">
      <label class="form-label">City/District </label>
<select class="form-control" id="CityId" name="CityId">
<option selected="" disabled="">Select City/District</option>
  <?php 
 $StateId = $row7['StateId'];
        $q = "select * from tbl_city WHERE StateId='$StateId' ORDER BY Name ASC";
        $r = $conn->query($q);
        while($rw = $r->fetch_assoc())
    {
?>
                <option <?php if($row7['CityId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
              <?php } ?>
</select>
  </div>
</div>
<div class="form-row">
 <div class="form-group col-md-12">
                                            <label class="form-label">Permanent Address </label>
                                            <textarea name="Address" class="form-control" placeholder="Address"
                                                autocomplete="off"><?php echo $row7["Address"]; ?></textarea>
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                    <div class="form-group col-md-3">
                                            <label class="form-label">Password <span
                                                    class="text-danger">*</span></label>
                                            <input type="password" name="Password" id="Password" class="form-control"
                                                placeholder="Password" value="<?php echo $row7["Password"]; ?>" required>
                                            <div class="clearfix"></div>
                                        </div>
                                       <!-- <input type="hidden" name="Password" id="Password" class="form-control"
                                                placeholder="Password" value="12345">-->
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Mobile No <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" name="Phone" id="Phone" class="form-control"
                                                placeholder="Mobile No" value="<?php echo $row7["Phone"]; ?>" required>
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Another Mobile No</label>
                                            <input type="text" name="Phone2" class="form-control"
                                                placeholder="Another Mobile No" value="<?php echo $row7["Phone2"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                         <div class="form-group col-md-3">
                                            <label class="form-label">Email Id </label>
                                            <input type="email" name="EmailId" id="EmailId" class="form-control"
                                                placeholder="Email Id" value="<?php echo $row7["EmailId"]; ?>"
                                                autocomplete="off">
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                        <!--<div class="form-group col-md-2">
                                            <label class="form-label">Referral code </label>
                                            <input type="text" name="ReferCode" id="ReferCode" class="form-control"
                                                placeholder="" value="<?php echo $row7["ReferCode"]; ?>" oninput="checkReferDetails()">
                                            <div class="clearfix"></div>
                                        </div>-->
                                        
                                        <div class="form-group col-md-3">
<label class="form-label"> Referral code</label>
 <select class="select2-demo form-control" name="ReferCode" id="ReferCode" onchange="checkReferDetails(this.value)">
<option selected="" value="0">No Refer</option>

<optgroup label="Referral User">
 <?php 
  $sql12 = "SELECT id,Fname,CustomerId FROM tbl_users WHERE Status='1' AND CustomerId!='' AND Roll NOT IN(1,5,55,9,22,23,63,3)";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
  <option <?php if($row7["ReferCode"] == $result['CustomerId']) {?> selected <?php } ?> value="<?php echo $result['CustomerId'];?>">
    <?php echo $result['Fname']." (".$result['CustomerId'].")"; ?></option>
<?php } ?>
</optgroup>
</select>
<div class="clearfix"></div>
</div>
                                        
                                       
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Referral Name </label>
                                            <input type="text" name="ReferName" id="ReferName" class="form-control"
                                                placeholder="" value="<?php echo $row7["ReferName"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Reference Mobile No </label>
                                            <input type="text" name="RefPhone" id="RefPhone" class="form-control"
                                                placeholder="Mobile No" value="<?php echo $row7["RefPhone"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Reference Mobile No 2</label>
                                            <input type="text" name="RefPhone2" id="RefPhone2" class="form-control"
                                                placeholder="Another Mobile No" value="<?php echo $row7["RefPhone2"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        <input type="hidden" id="ReferId" name="ReferId" value="<?php echo $row7["ReferId"]; ?>">
                                        
                                       <!-- <div class="form-group col-md-3">
                                            <label class="form-label"> Father/Mother Contact No</label>
                                            <input type="text" name="FatherPhone" class="form-control"
                                                placeholder="" value="<?php echo $row7["FatherPhone"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>-->
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Reference Email Id </label>
                                            <input type="email" name="RefEmailId" id="RefEmailId" class="form-control"
                                                placeholder="Email Id" value="<?php echo $row7["RefEmailId"]; ?>"
                                                autocomplete="off">
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                        <!--<div class="form-group col-md-6">
                                            <label class="form-label">Defclartion Form Pdf</label>
                                            <label class="custom-file">
                                                <input type="file" class="custom-file-input" name="DeclarationPdf"
                                                    style="opacity: 1;">
                                                <input type="hidden" name="OldDeclarationPdf"
                                                    value="<?php echo $row7['DeclarationPdf'];?>" id="OldDeclarationPdf">
                                                <span class="custom-file-label"></span>
                                            </label>
                                            <?php if($row7['DeclarationPdf']=='') {} else{?>
                                            <span id="show_photo">
                                                <div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a
                                                        href="javascript:void(0)"
                                                        class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white"
                                                        id="delete_photo"></a><a href="../uploads/<?php echo $row7['DeclarationPdf'];?>"><?php echo $row7['DeclarationPdf'];?></a></div>
                                            </span>
                                            <?php } ?>
                                        </div>
                                        
                                         <div class="form-group col-md-6">
                                            <label class="form-label">Defclartion Form Photo </label>
                                            <label class="custom-file">
                                                <input type="file" class="custom-file-input" name="DeclarationPhoto"
                                                    style="opacity: 1;">
                                                <input type="hidden" name="OldDeclarationPhoto"
                                                    value="<?php echo $row7['DeclarationPhoto'];?>" id="OldDeclarationPhoto">
                                                <span class="custom-file-label"></span>
                                            </label>
                                            <?php if($row7['DeclarationPhoto']=='') {} else{?>
                                            <span id="show_photo">
                                                <div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a
                                                        href="javascript:void(0)"
                                                        class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white"
                                                        id="delete_photo"></a><img
                                                        src="../uploads/<?php echo $row7['DeclarationPhoto'];?>" alt=""
                                                        class="img-fluid ticket-file-img"
                                                        style="width: 64px;height: 64px;"></div>
                                            </span>
                                            <?php } ?>
                                        </div>-->
                                        
                                                                               
                                        
                                         <div class="form-group col-md-3">
                                            <label class="form-label">Nominee Name </label>
                                            <input type="text" name="NomineeName" id="NomineeName" class="form-control"
                                                placeholder="Nominee Name" value="<?php echo $row7["NomineeName"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Nominee Relation</label>
                                            <input type="text" name="NomineeRelation" class="form-control"
                                                placeholder="Nominee Relation" value="<?php echo $row7["NomineeRelation"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                       <div class="form-group col-md-3">
                                            <label class="form-label"> Nominee Contact No</label>
                                            <input type="number" name="NomineePhone" class="form-control"
                                                placeholder="" value="<?php echo $row7["NomineePhone"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Nominee Aadhar Card No </label>
                                            <input type="text" name="NomineeAadharNo" id="NomineeAadharNo" class="form-control"
                                                placeholder="" value="<?php echo $row7["NomineeAadharNo"]; ?>"
                                                autocomplete="off">
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                         <div class="form-group col-md-3">
                                            <label class="form-label">Department <span
                                                    class="text-danger">*</span></label>
                                            
                                             <select class="form-control" name="Designation" id="Designation" required>
                                                <option selected="" disabled="">Select Department</option>
                                                <?php 
                                        $q = "select * from tbl_departments WHERE Status=1 ORDER BY Name";
                                        $r = $conn->query($q);
                                        while($rw = $r->fetch_assoc())
                                    {
                                ?>
                                                <option <?php if($row7['Designation']==$rw['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                <?php } ?>
                                            </select>
                                            
                                          
                                            <div class="clearfix"></div>
                                        </div>

                                        <div class="form-group col-md-3">
                                            <label class="form-label">Designation <span class="text-danger">*</span></label>
                                            <select class="form-control" name="Roll" id="Roll" required>
                                                <option selected="" disabled="">Select Designation</option>
                                                <?php 
                                        $q = "select * from tbl_user_type WHERE Status=1 AND id!=1 ORDER BY Name";
                                        $r = $conn->query($q);
                                        while($rw = $r->fetch_assoc())
                                    {
                                ?>
                                                <option <?php if($row7['Roll']==$rw['id']){ ?> selected <?php } ?>
                                                    value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        
                                       <div class="form-group col-md-2">
                                            <label class="form-label">Date Of Birth</label>
                                            <input type="date" id="Dob" name="Dob" class="form-control"
                                                placeholder="" value="<?php echo $row7["Dob"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Marriage Anniversary</label>
                                            <input type="date" name="AnniversaryDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["AnniversaryDate"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Blood Group</label>
                                            <input type="text" name="BloodGroup" class="form-control"
                                                placeholder="" value="<?php echo $row7["BloodGroup"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                        <!--<div class="form-group col-md-3">
                                            <label class="form-label">Aadhar Card No</label>
                                            <input type="text" name="AadharNo" class="form-control"
                                                placeholder="" value="<?php echo $row7["AadharNo"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>-->
                                        
                                        

                                            <div class="form-group col-md-3">
                                            <label class="form-label">Date Of Joining</label>
                                            <input type="date" name="JoinDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["JoinDate"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                         <div class="form-group col-md-2">
                                            <label class="form-label">Salary Type <span class="text-danger">*</span></label>
                                            <select class="form-control" id="SalaryType" name="SalaryType" required="" onchange="getMonthSal(this.value,document.getElementById('PerDaySalary').value)">
                                                <!--<option selected="" disabled="" value="">Select</option>
                                                <option value="1" <?php if($row7["SalaryType"]=='1') {?> selected
                                                    <?php } ?>>Daily Basis</option>-->
                                                <option value="2" <?php if($row7["SalaryType"]=='2') {?> selected
                                                    <?php } ?>>Fixed</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <!--<div class="form-group col-md-2">
                                            <label class="form-label">Per Day Salary <span class="text-danger">*</span></label>
                                            <input type="text" name="PerDaySalary" id="PerDaySalary" class="form-control"
                                                placeholder="" value="<?php echo $row7["PerDaySalary"]; ?>" oninput="getMonthSal(document.getElementById('SalaryType').value,document.getElementById('PerDaySalary').value)"
                                                autocomplete="off" required>
                                            <div class="clearfix"></div>
                                        </div>-->
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Monthly Salary <span class="text-danger">*</span></label>
                                            <input type="text" name="MonthlySalary" id="MonthlySalary" class="form-control"
                                                placeholder="" value="<?php echo $row7["MonthlySalary"]; ?>" 
                                                autocomplete="off" required>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <!--<div class="form-group col-md-3">
                                            <label class="form-label">Credit Salary Status <span class="text-danger">*</span></label>
                                            <select class="form-control" id="CreditSalaryStatus" name="CreditSalaryStatus" required="">
                                               <option selected="" disabled="" value="">Select Status</option>
                                                <option value="1" <?php if($row7["CreditSalaryStatus"]=='1') {?> selected
                                                    <?php } ?>>Active</option>
                                                <option value="0" <?php if($row7["CreditSalaryStatus"]=='0') {?> selected
                                                    <?php } ?>>Inactive</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        -->
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Yearly Week Off </label>
                                            <input type="text" name="YearlyWeekOff" id="YearlyWeekOff" class="form-control"
                                                placeholder="" value="<?php echo $row7["YearlyWeekOff"]; ?>" oninput="getMonthWeekOff(document.getElementById('YearlyWeekOff').value)"
                                                autocomplete="off">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Monthly Week Off </label>
                                            <input type="text" name="MonthlyWeekOff" id="MonthlyWeekOff" class="form-control"
                                                placeholder="" value="<?php echo $row7["MonthlyWeekOff"]; ?>" 
                                                autocomplete="off">
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                        <div class="form-group col-md-2">
    <label class="form-label">Week Off Day</label>
    <select class="form-control" id="WeekOffDay" name="WeekOffDay" required>
        <option value="0" selected>No Week Off</option>

        <option value="Monday"    <?php if($row71["WeekOffDay"]=="Monday") echo "selected"; ?>>Monday</option>
        <option value="Tuesday"   <?php if($row71["WeekOffDay"]=="Tuesday") echo "selected"; ?>>Tuesday</option>
        <option value="Wednesday" <?php if($row71["WeekOffDay"]=="Wednesday") echo "selected"; ?>>Wednesday</option>
        <option value="Thursday"  <?php if($row71["WeekOffDay"]=="Thursday") echo "selected"; ?>>Thursday</option>
        <option value="Friday"    <?php if($row71["WeekOffDay"]=="Friday") echo "selected"; ?>>Friday</option>
        <option value="Saturday"  <?php if($row71["WeekOffDay"]=="Saturday") echo "selected"; ?>>Saturday</option>
        <option value="Sunday"    <?php if($row71["WeekOffDay"]=="Sunday") echo "selected"; ?>>Sunday</option>

    </select>
    <div class="clearfix"></div>
</div>

<?php 
if ($_GET['id'] == '') { 
?>
    <div class="form-group col-md-2">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select class="form-control" id="Status" name="Status" required>
            <option value="1" <?php if ($row7["Status"] == '1') echo 'selected'; ?>>Active</option>
        </select>
        <div class="clearfix"></div>
    </div>
<?php 
} else { 
    if ($EmpStatus == 1) { 
?>
    <div class="form-group col-md-2">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select class="form-control" id="Status" name="Status" required>
            <option selected disabled value="">Select Status</option>
            <option value="1" <?php if ($row7["Status"] == '1') echo 'selected'; ?>>Active</option>
            <option value="0" <?php if ($row7["Status"] == '0') echo 'selected'; ?>>Inactive</option>
        </select>
        <div class="clearfix"></div>
    </div>
<?php 
    } else { 
?>
    <div class="form-group col-md-2">
        <label class="form-label">Status <span class="text-danger">*</span></label>
        <select class="form-control" id="Status" name="Status" required>
            <?php if ($row7["Status"] == '1') { ?>
                <option value="1" selected>Active</option>
            <?php } else { ?>
                <option value="0" selected>Inactive</option>
            <?php } ?>
        </select>
        <div class="clearfix"></div>
    </div>
<?php 
    } 
} 
?>

                                        
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Date Of Re-Joining</label>
                                            <input type="date" name="ReJoinDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["ReJoinDate"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-4">
                                            <label class="form-label">Approve By</label>
                                            <input type="text" name="ApproveBy" class="form-control"
                                                placeholder="" value="<?php echo $row7["ApproveBy"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                         <div class="form-group col-md-3">
                                            <label class="form-label">Head Office Employee <span class="text-danger">*</span></label>
                                            <select class="form-control" id="MainBrEmp" name="MainBrEmp" required="">
                                                <option selected="" disabled="" value="">Select</option>
                                                <option value="1" <?php if($row7["MainBrEmp"]=='1') {?> selected
                                                    <?php } ?>>Yes</option>
                                                <option value="0" <?php if($row7["MainBrEmp"]=='0') {?> selected
                                                    <?php } ?>>No</option>
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                       

                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Station Supervisor <span class="text-danger">*</span></label>
                                            <select class="form-control" id="ReportingMgr" name="ReportingMgr" required="">
                                               <!-- <option selected="" disabled="" value="">Select Status</option>-->
                                                <option value="0" <?php if($row7["ReportingMgr"]=='0') {?> selected
                                                    <?php } ?>>No</option>
                                                <option value="1" <?php if($row7["ReportingMgr"]=='1') {?> selected
                                                    <?php } ?>>Yes</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>


                                         <!--<div class="form-group col-md-4">
                                            <label class="custom-control custom-checkbox">
                                    <input type="checkbox" class="custom-control-input" name="ReportingMgr" value="1" <?php if(in_array($result["id"],$row7['Options'])) { ?>

                        checked="checked" <?php } ?>>
                                    <span class="custom-control-label">Reporting Manager</span>
                                </label>
                                        </div>-->

                                    
                                    
                                    
                                    <div class="form-group col-md-3">
  <label class="form-label"> 
  
  Under By Reporting Manager</label>

  <!-- Added checkbox -->
  

  <select class="select2-demo form-control" name="UnderUser" id="UnderUser">
    <option selected="" value="0">No Reporting Manager</option>
   <!-- <option value="5" <?php if($row7["UnderByUser"] == 5) {?> selected <?php } ?>>Pradeep Kulkarni (Admin)</option>-->
    <optgroup label="Reporting Manager">
      <?php 
      $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND ReportingMgr=1";
      $row12 = getList($sql12);
      foreach($row12 as $result){
      ?>
        <option <?php if($row7["UnderUser"] == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>">
          <?php echo $result['Fname']." (".$result['Phone'].")"; ?>
        </option>
      <?php } ?>
    </optgroup>
  </select>
  <div class="clearfix"></div>
</div>




 
                                    <!-- <div class="form-group col-md-3">
<label class="form-label"> Under By BDM</label>
 <select class="select2-demo form-control" name="UnderByBdm" id="UnderByBdm">
<option selected="" value="0">No BDM</option>
<optgroup label="BDM">
 <?php 
//   $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll IN (134,145,181,183)";
//   $row12 = getList($sql12);
//   foreach($row12 as $result){
     ?>
  <option <?php if($row7["UnderByBdm"] == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['Fname']." (".$result['Phone'].")"; ?></option>
<?php //} ?>
</optgroup>
</select>
<div class="clearfix"></div>
</div> -->

<div class="form-group col-md-4">
<label class="form-label"> Under By Pump</label>
 <select class="select2-demo form-control" name="UnderFrId" id="UnderFrId">
<option selected="" value="0">Select Pump</option>

 <?php 
  $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll=5";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
  <option <?php if($row7["UnderFrId"] == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['ShopName']." (".$result['Phone'].")"; ?></option>
<?php } ?>

</select>
<div class="clearfix"></div>
</div>
</div>
<div class="form-row">
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Resign </label>
                                            <select class="form-control" id="ResignStatus" name="ResignStatus" required="">
                                               <!-- <option selected="" disabled="" value="">Select Status</option>-->
                                                <option value="0" <?php if($row7["ResignStatus"]=='0') {?> selected
                                                    <?php } ?>>No</option>
                                                <option value="1" <?php if($row7["ResignStatus"]=='1') {?> selected
                                                    <?php } ?>>Yes</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                          <div class="form-group col-md-2">
                                            <label class="form-label">Resign Date</label>
                                            <input type="date" name="ResignDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["ResignDate"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-8">
                                            <label class="form-label">Resign Comment</label>
                                            <input type="text" name="ResignComment" class="form-control"
                                                placeholder="" value="<?php echo $row7["ResignComment"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Notice Period</label>
                                            <input type="text" name="NoticePeriod" class="form-control"
                                                placeholder="e.g. 15 Days" value="<?php echo $row7["NoticePeriod"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Increment </label>
                                            <select class="form-control" id="Increment" name="Increment" required="">
                                               <!-- <option selected="" disabled="" value="">Select Status</option>-->
                                                <option value="0" <?php if($row7["Increment"]=='0') {?> selected
                                                    <?php } ?>>No</option>
                                                <option value="1" <?php if($row7["Increment"]=='1') {?> selected
                                                    <?php } ?>>Yes</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Increment % </label>
                                            <select class="form-control" id="IncrementPer" name="IncrementPer" required="">
                                               <!-- <option selected="" disabled="" value="">Select Status</option>-->
                                               <option value="0" <?php if($row7["IncrementPer"]=='0') {?> selected
                                                    <?php } ?>>0%</option>
                                                <option value="10" <?php if($row7["IncrementPer"]=='10') {?> selected
                                                    <?php } ?>>10%</option>
                                                    <option value="12" <?php if($row7["IncrementPer"]=='12') {?> selected
                                                    <?php } ?>>12%</option>
                                                <option value="15" <?php if($row7["IncrementPer"]=='15') {?> selected
                                                    <?php } ?>>15%</option>
                                                    
                                                <option value="20" <?php if($row7["IncrementPer"]=='20') {?> selected
                                                    <?php } ?>>20%</option>
                                                <option value="25" <?php if($row7["IncrementPer"]=='25') {?> selected
                                                    <?php } ?>>25%</option>
                                                <option value="33" <?php if($row7["IncrementPer"]=='33') {?> selected
                                                    <?php } ?>>33%</option>
                                                <option value="45" <?php if($row7["IncrementPer"]=='45') {?> selected
                                                    <?php } ?>>45%</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                      
                                        <div class="form-group col-md-3">
                                            <label class="form-label">Petty Cash </label>
                                            <select class="form-control" id="PettyCash" name="PettyCash" required="">
                                               <!-- <option selected="" disabled="" value="">Select Status</option>-->
                                                <option value="No" <?php if($row7["PettyCash"]=='No') {?> selected
                                                    <?php } ?>>No</option>
                                                <option value="Yes" <?php if($row7["PettyCash"]=='Yes') {?> selected
                                                    <?php } ?>>Yes</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <div class="form-group col-md-2">
                                            <label class="form-label">Petty Cash Amount</label>
                                            <input type="number" name="PettyAmount" class="form-control"
                                                placeholder="e.g. 5000" value="<?php echo $row7["PettyAmount"]; ?>">
                                            <div class="clearfix"></div>
                                        </div>
</div>
<div class="form-row">
                                        <div class="form-group col-md-1">
    <label class="form-label">CL <span class="text-danger">*</span></label>
    <input type="number" id="Cl" name="Cl" class="form-control"
           value="<?php echo $row71["Cl"]; ?>" required>
</div>

<div class="form-group col-md-1">
    <label class="form-label">EL <span class="text-danger">*</span></label>
    <input type="number" id="El" name="El" value="<?php echo $row71["El"]; ?>" class="form-control" required>
</div>

<div class="form-group col-md-2">
                                            <label class="form-label">Grade <span class="text-danger">*</span> </label>
                                            <select class="form-control" id="Grade" name="Grade" required="">
                                               <option selected="" disabled="" value="">Select</option>
                                                <option value="A1" <?php if($row71["Grade"]=='A1') {?> selected
                                                    <?php } ?>>A1</option>
                                                <option value="A2" <?php if($row71["Grade"]=='A2') {?> selected
                                                    <?php } ?>>A2</option>
                                                     <option value="B1" <?php if($row71["Grade"]=='B1') {?> selected
                                                    <?php } ?>>B1</option>
                                                <option value="B2" <?php if($row71["Grade"]=='B2') {?> selected
                                                    <?php } ?>>B2</option>
                                                     <option value="C1" <?php if($row71["Grade"]=='C1') {?> selected
                                                    <?php } ?>>C1</option>
                                                <option value="C2" <?php if($row71["Grade"]=='C2') {?> selected
                                                    <?php } ?>>C2</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <!--<div class="form-group col-md-12">
                                            <label class="form-label">Details </label>
                                            <textarea name="Details" class="form-control" placeholder="Details"
                                                autocomplete="off"><?php echo $row7["Details"]; ?></textarea>
                                            <div class="clearfix"></div>
                                        </div>-->
                                        
                                        
                                        
                                       <div class="form-group col-md-6">
    <label class="form-label">Employee Shift</label>
    <select class="select2-demo form-control" name="EmployeeShiftId[]" id="EmployeeShiftId" multiple placeholder="Select Shift(s)">
        <?php
        $qshift = "SELECT * FROM tbl_employee_shift WHERE Status=1 ORDER BY ShiftName";
        $rshift = $conn->query($qshift);
        while ($rwshift = $rshift->fetch_assoc()) {
            $sid = $rwshift['id'];
            $sel = (is_array($row71['EmployeeShiftId']) && in_array($sid, $row71['EmployeeShiftId'])) ? ' selected' : '';
        ?>
        <option value="<?php echo $sid; ?>"<?php echo $sel; ?>><?php echo htmlspecialchars($rwshift['ShiftName']); ?> (<?php echo date('h:i A', strtotime($rwshift['StartTime'])); ?> - <?php echo date('h:i A', strtotime($rwshift['EndTime'])); ?>)</option>
        <?php } ?>
    </select>
    <div class="clearfix"></div>
</div>

<div class="form-group col-md-2">
    <label class="form-label">In Time</label>
    <input type="time" id="InTime" name="OpenTime" class="form-control"
           value="<?php echo $row7["OpenTime"]; ?>">
</div>

<div class="form-group col-md-2">
    <label class="form-label">Out Time</label>
    <input type="time" id="OutTime" name="CloseTime" class="form-control"
           value="<?php echo $row7["CloseTime"]; ?>">
</div>

<div class="form-group col-md-2">
    <label class="form-label">Total Hours</label>
    <input type="text" id="TotalHours" name="TotalHours" value="<?php echo $row7["TotalHours"]; ?>" class="form-control" readonly>
</div>


<div class="form-group col-md-2">
                                            <label class="form-label">Total Working Hrs </label>
                                            <select class="form-control" id="WorkingHrs" name="WorkingHrs" required="">
                                               <option selected="" disabled="" value="">Select</option>
                                                <option value="9" <?php if($row7["WorkingHrs"]=='9') {?> selected
                                                    <?php } ?>>9 Hrs</option>
                                                    <option value="10" <?php if($row7["WorkingHrs"]=='10') {?> selected
                                                    <?php } ?>>10 Hrs</option>
                                                <option value="12" <?php if($row7["WorkingHrs"]=='12') {?> selected
                                                    <?php } ?>>12 Hrs</option>
                                               
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
</div>
                                    <br>
<div class="form-row">
 <div class="form-group col-md-4">
        <label class="custom-control custom-checkbox">
            <input type="checkbox" class="custom-control-input" name="InternshipEmp" value="1" <?php if ($row7['InternshipEmp'] == 1) echo 'checked="checked"'; ?>>
            <span class="custom-control-label">Internship Employee</span>
        </label>
    </div>
        <div class="form-group col-md-8">
                                            <label class="form-label">Photo </label>
                                            <label class="custom-file">
                                                <input type="file" class="custom-file-input" name="Photo"
                                                    style="opacity: 1;">
                                                <input type="hidden" name="OldPhoto"
                                                    value="<?php echo $row7['Photo'];?>" id="OldPhoto">
                                                <span class="custom-file-label"></span>
                                            </label>
                                            <?php if($row7['Photo']=='') {} else{?>
                                            <span id="show_photo">
                                                <div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a
                                                        href="javascript:void(0)"
                                                        class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white"
                                                        id="delete_photo"></a><img
                                                        src="../uploads/<?php echo $row7['Photo'];?>" alt=""
                                                        class="img-fluid ticket-file-img"
                                                        style="width: 64px;height: 64px;"></div>
                                            </span>
                                            <?php } ?>
                                        </div>



<div class="form-group col-md-12">
   <label class="form-label">Image/Files (Multiple)</label>
<label class="custom-file">
<input type="file" class="custom-file-input" id="Photo2" name="Files[]" style="opacity: 1;" multiple="">
<span class="custom-file-label"></span>
</label>
 <span id="show_photo2">
<?php 
  $id = $_GET['id'];
  if($id!=''){
  $sql2 = "SELECT * FROM tbl_user_files WHERE UserId='$id'";
  $res2 = $conn->query($sql2);
  $rncnt = mysqli_num_rows($res2);
  if($rncnt > 0){
    while($row2 = $res2->fetch_assoc()){?>
    <input type="hidden" name="OldMulImage" id="OldMulImage<?php echo $row2["id"]; ?>" value="<?php echo $row2["Files"]; ?>">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" onclick="delete_photo2(<?php echo $row2["id"]; ?>,<?php echo $_GET["id"]; ?>)"></a><a href="../employee_files/<?php echo $_GET["id"]; ?>/<?php echo $row2['Files'];?>" target="_blank"><?php echo $row2['Files'];?></a></div>
<?php }}} ?>
</span>
</div>

<div class="form-group col-md-12">
   <label class="form-label">Attach Files (Multiple) <span class="text-danger">(File size must be less than 2 MB)</span></label>
<label class="custom-file">
<input type="file" class="custom-file-input" id="Files2" name="Files2[]" style="opacity: 1;" multiple="">
<span class="custom-file-label"></span>
</label>
 <span id="show_photo2">
<?php 
  $id = $_GET['id'];
  if($id!=''){
  $sql2 = "SELECT * FROM tbl_user_files2 WHERE UserId='$id'";
  $res2 = $conn->query($sql2);
  $rncnt = mysqli_num_rows($res2);
  if($rncnt > 0){
    while($row2 = $res2->fetch_assoc()){?>
    <input type="hidden" name="OldMulImage" id="OldMulImage<?php echo $row2["id"]; ?>" value="<?php echo $row2["Files"]; ?>">
<div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a href="javascript:void(0)" class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white" onclick="delete_photo2(<?php echo $row2["id"]; ?>,<?php echo $_GET["id"]; ?>)"></a>
<a href="../employee_files2/<?php echo $_GET["id"]; ?>/<?php echo $row2['Files'];?>">View File</a></div>
<?php }}} ?>
</span>
</div>
</div>


                                    
                                    
                                 
                                    
                                      </fieldset>
                                      
                                       <fieldset>
 <legend>Assign Zone/Sub Zone/Franchise</legend>
<div class="form-row">               
<div class="form-group col-lg-12">
<label class="form-label">Zone </label>
<select class="select2-demo form-control" name="cpzones[]" id="cpzones" multiple>


 <?php 
  $sql12 = "SELECT * FROM tbl_zone";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
  <option <?php if(in_array($result["id"],$row71['cpzones'])) { ?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['Name'];?></option>
<?php } ?>
</select>
<div class="clearfix"></div>
</div>


<div class="form-group col-lg-12">
<label class="form-label">Sub Zone </label>
<select class="select2-demo form-control" name="cpsubzones[]" id="cpsubzones" multiple>


 <?php 
  $sql12 = "SELECT * FROM tbl_sub_zone";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
  <option <?php if(in_array($result["id"],$row71['cpsubzones'])) { ?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['Name'];?></option>
<?php } ?>
</select>
<div class="clearfix"></div>
</div>

<div class="form-group col-lg-12">
    <label class="form-label">Franchise </label>
                                     <select class="select2-demo form-control" name="cpfranchise[]" id="cpfranchise" multiple>
 <?php  
                                        $sql33 = "SELECT * FROM  tbl_users WHERE Roll=5 AND Status=1";
                                        $row33 = getList($sql33);
                                        foreach($row33 as $result){
                                        ?>
  <option <?php if(in_array($result["id"],$row71['cpfranchise'])) { ?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['ShopName']; ?></option>
<?php } ?>
</optgroup>
</select>
</div>

                            </div>  
                                     </fieldset>        
                                     <fieldset>
 <legend>Assign Franchise For Attendace</legend>
<div class="form-row">               
                                    <div class="form-group col-lg-12">
                                     <select class="select2-demo form-control" name="AssignFranchiseAttendance[]" id="AssignFranchiseAttendance[]" multiple>
 <?php  
                                        $sql33 = "SELECT * FROM  tbl_users_bill WHERE Roll=5 AND Status=1 AND OwnFranchise!=2";
                                        $row33 = getList($sql33);
                                        foreach($row33 as $result){
                                        ?>
  <option <?php if(in_array($result["id"],$row7['AssignFranchiseAttendance'])) { ?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['ShopName']; ?></option>
<?php } ?>
</optgroup>
</select>
</div>
</div>
</fieldset>




        
        
                                    
                                    
                    
                                    
<fieldset>
 <legend>Bank Account Detail</legend>
<div class="form-row">             
<div class="form-group col-md-3">
<label class="form-label">Account No </label>
<input type="text" name="AccountNo" id="AccountNo" class="form-control" placeholder="" value="<?php echo $row7["AccountNo"]; ?>" oninput="getBankDetails()" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-3">
<label class="form-label">IFSC Code </label>
<input type="text" name="IfscCode" id="IfscCode" class="form-control" placeholder="" value="<?php echo $row7["IfscCode"]; ?>" oninput="getBankDetails()" required>
<div class="clearfix"></div>
</div>


                                    
                                       <div class="form-group col-md-6">
<label class="form-label">Bank Holder Name </label>
<input type="text" name="AccountName" id="AccountName" class="form-control" placeholder="" value="<?php echo $row7["AccountName"]; ?>" required>
<div class="clearfix"></div>
</div>

<div class="form-group col-md-4">
<label class="form-label">Bank Name </label>
<input type="text" name="BankName" id="BankName" class="form-control" placeholder="" value="<?php echo $row7["BankName"]; ?>" required>
<div class="clearfix"></div>
</div>



<div class="form-group col-md-4">
<label class="form-label">Branch </label>
<input type="text" name="Branch" id="Branch" class="form-control" placeholder="" value="<?php echo $row7["Branch"]; ?>">
<div class="clearfix"></div>
</div>



<div class="form-group col-md-4">
<label class="form-label">UPI ID </label>
<input type="text" name="UpiNo" id="UpiNo" class="form-control" placeholder="" value="<?php echo $row7["UpiNo"]; ?>">
<div class="clearfix"></div>
</div>


<!--<div class="form-group col-md-6">
                                            <label class="form-label">Other Employee <span class="text-danger">*</span></label>
                                            <select class="form-control" id="OtherEmp" name="OtherEmp" required="">
                                                
                                                <option value="0" <?php if($row7["OtherEmp"]=='0') {?> selected
                                                    <?php } ?>>No</option>
                                                <option value="1" <?php if($row7["OtherEmp"]=='1') {?> selected
                                                    <?php } ?>>Yes</option>
                                                
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>-->
 


                                    </div> 
                                     </fieldset>
                                     
                                     
                                   <!-- <fieldset>
    <legend>ESIC coverage</legend>
    <?php for ($i = 1; $i <= 6; $i++) { ?>
        <div class="form-row">
            <div class="form-group col-md-6">
                <label class="form-label">Name Of the Family Member</label>
                <input type="text" name="FamilyName<?php echo $i;?>" class="form-control" value="<?php echo $row7['FamilyName'.$i]; ?>">
            </div>

            <div class="form-group col-md-6">
                <label class="form-label">Mobile Of the Family Member</label>
                <input type="text" name="FamilyMobile<?php echo $i;?>" class="form-control" value="<?php echo $row7['FamilyMobile'.$i]; ?>">
            </div>

            <div class="form-group col-md-4">
                <label class="form-label">Relation With the Employee</label>
                <input type="text" name="EmpRelation<?php echo $i;?>" class="form-control" value="<?php echo $row7['EmpRelation'.$i]; ?>">
            </div>

            <div class="form-group col-md-4">
                <label class="form-label">DOB</label>
                <input type="date" name="FamilyDob<?php echo $i;?>" class="form-control" value="<?php echo $row7['FamilyDob'.$i]; ?>">
            </div>

            <div class="form-group col-md-4">
                <label class="form-label">Whether Resident With Him/Her</label>
                <input type="text" name="FamilyResident<?php echo $i;?>" class="form-control" value="<?php echo $row7['FamilyResident'.$i]; ?>">
            </div>

            <div class="form-group col-md-6">
                <label class="form-label">City</label>
                <input type="text" name="FamilyCity<?php echo $i;?>" class="form-control" value="<?php echo $row7['FamilyCity'.$i]; ?>">
            </div>

            <div class="form-group col-md-6">
                <label class="form-label">State</label>
                <input type="text" name="FamilyState<?php echo $i;?>" class="form-control" value="<?php echo $row7['FamilyState'.$i]; ?>">
            </div>
        </div>

        <?php if ($i < 6) { ?>
            <hr style="border-top: 1px solid #999; margin: 20px 0;">
        <?php } ?>
    <?php } ?>
</fieldset>-->

                                     
                                    <!-- <button id="growl-default" class="btn btn-default">Default</button> -->
                                    <button type="submit" class="btn btn-primary btn-finish" id="submit">Save</button>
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
<div id="loader">Please wait...</div>

    <?php include_once 'footer_script.php'; ?>

    <script type="text/javascript">
    
     $(document).ready(function() {
       
        //$(document).on("click", ".btn-finish", function(event){
        $('#validation-form').on('submit', function(e) {
            exit();
            e.preventDefault();
            if ($('#validation-form').valid()) {

                $.ajax({
                    url: "ajax_files/ajax_employee.php",
                    method: "POST",
                    data: new FormData(this),
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#submit').attr('disabled', 'disabled');
                        $('#submit').text('Please Wait...');
                    },
                    success: function(data) {

                        if (data == 0) {
                            error_toast();

                        } else {
                            success_toast();
                            setTimeout(function() {
                                window.location.href = 'view-employee.php';
                            }, 2000);
                        }
                        $('#submit').attr('disabled', false);
                        $('#submit').text('Save');
                    }
                })



            } else {
                //$('#Fname').focus();
                return false;
            }
        });

        $(document).on("click", "#delete_photo", function(event) {
            event.preventDefault();
            if (confirm("Are you sure you want to delete Profile Photo?")) {
                var action = "deletePhoto";
                var id = $('#userid').val();
                var Photo = $('#OldPhoto').val();
                $.ajax({
                    url: "ajax_files/ajax_employee.php",
                    method: "POST",
                    data: {
                        action: action,
                        id: id,
                        Photo: Photo
                    },
                    success: function(data) {

                        $('#show_photo').hide();
                        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr(
                            'dir') === 'rtl';
                        $.growl.success({
                            title: 'Success',
                            message: data,
                            location: isRtl ? 'tl' : 'tr'
                        });

                    }
                });
            }

        });
        $(document).on("change", "#CountryId", function(event) {
            var val = this.value;
            var action = "getState";
            $.ajax({
                url: "ajax_files/ajax_dropdown.php",
                method: "POST",
                data: {
                    action: action,
                    id: val
                },
                success: function(data) {
                    $('#StateId').html(data);
                }
            });

        });

        $(document).on("change", "#StateId", function(event) {
            var val = this.value;
            var action = "getCity";
            $.ajax({
                url: "ajax_files/ajax_dropdown.php",
                method: "POST",
                data: {
                    action: action,
                    id: val
                },
                success: function(data) {
                    $('#CityId').html(data);
                }
            });

        });
        
         $('#vedzones').change(function () {
    let zoneIds = $(this).val(); // selected multiple zone IDs
    let action = "getSubZones";
    $.ajax({
        url: 'ajax_files/ajax_dropdown.php',
        type: 'POST',
        data: { zoneIds: zoneIds,action:action },
        success: function (data) {
            $('#vedSubzones').html(data); // Load subzones
        }
    });
});

$('#nsovedzones').change(function () {
    let zoneIds = $(this).val(); // selected multiple zone IDs
    let action = "getSubZones";
    $.ajax({
        url: 'ajax_files/ajax_dropdown.php',
        type: 'POST',
        data: { zoneIds: zoneIds,action:action },
        success: function (data) {
            $('#nsovedSubzones').html(data); // Load subzones
        }
    });
});
    });
    
    function calculateHours() {
    let inTime = document.getElementById("InTime").value;
    let outTime = document.getElementById("OutTime").value;

    if (inTime && outTime) {
        let start = new Date("1970-01-01T" + inTime + ":00");
        let end   = new Date("1970-01-01T" + outTime + ":00");

        // Handle overnight shift (e.g., 22:00 to 06:00)
        if (end < start) {
            end.setDate(end.getDate() + 1);
        }

        let diffMs = end - start;
        let diffHrs = Math.floor(diffMs / (1000 * 60 * 60));
        let diffMins = Math.floor((diffMs % (1000 * 60 * 60)) / (1000 * 60));

        document.getElementById("TotalHours").value =
            diffHrs + " hrs " + diffMins + " mins";
    } else {
        document.getElementById("TotalHours").value = "";
    }
}

// Run calculation live while typing/selecting
document.getElementById("InTime").addEventListener("input", calculateHours);
document.getElementById("OutTime").addEventListener("input", calculateHours);

    function showLoader() {
    document.getElementById('loader').style.display = 'block';
}

function hideLoader() {
    document.getElementById('loader').style.display = 'none';
}

    function checkAadharLength(value) {
    if (value.length === 12) {
        showLoader();
        sentOtp();
    }
}

function checkOtpLength(value) {
    if (value.length === 6) {
        showLoader();
        otpVerify();
    }
}

function checkPanCardLength(value) {
    if (value.length === 10) {
        showLoader();
        sentPanOtp();
    }
}

function getBankDetails(){
     showLoader();
  var AccountNo = $('#AccountNo').val();
  var IfscCode = $('#IfscCode').val();
   var action = "BankAccountVerify";
   $.ajax({
        url: "ajax_files/ajax_api.php",
        method: "POST",
        data: {
            action: action,
            AccountNo: AccountNo,
            IfscCode:IfscCode
        },
        dataType: "json",
        success: function(data) {
            console.log("Response:", data); 
           hideLoader();
            
            if (data.account_status === 'VALID') {
                 $('#BankName').val(data.bank_name);
                 $('#AccountName').val(data.name_at_bank);
                 $('#Branch').val(data.branch);
                
            } else {
                // alert("Failed to send OTP: " + (data.message || "Unknown error"));
            }
        },
        error: function(xhr, status, error) {
            hideLoader();
            console.error("AJAX Error:", error);
            alert("An error occurred while sending OTP. Please try again.");
        }
    });
}

function sentPanOtp() {
    var PanCardNo = $('#PanCardNo').val();
    var action = "panOtpVerify";

    if (PanCardNo.length !== 10) {
        alert("PAN number must be 10 digits");
        hideLoader();
        return;
    }

    $.ajax({
        url: "ajax_files/ajax_api.php",
        method: "POST",
        data: {
            action: action,
            PanCardNo: PanCardNo
        },
        dataType: "json",
        success: function(data) {
            console.log("Response:", data);
            hideLoader();
            
            if (data.type != 'validation_error') {
                if (data.registered_name) {
                    $('#Fname').val(data.registered_name);
                } else {
                    alert("PAN verified, but no registered name found.");
                }
            } else {
                alert("Failed to send OTP: " + (data.message || "Unknown error"));
            }
        },
        error: function(xhr, status, error) {
            hideLoader();
            console.error("AJAX Error:", error);
            alert("An error occurred while sending OTP. Please try again.");
        }
    });
}


    function sentOtp() {
    var AadharNo = $('#AadharNo').val();
    var action = "sentAadharOtp";
if (AadharNo.length !== 12) {
        alert("Aadhar number must be 12 digits");
        hideLoader();
        return;
    }
    else{
    $.ajax({
        url: "ajax_files/ajax_api.php",
        method: "POST",
        data: {
            action: action,
            AadharNo: AadharNo
        },
         beforeSend: function() {
                        $('#sent_aadhar_otp_verify').attr('disabled', 'disabled');
                        $('#sent_aadhar_otp_verify').text('Please Wait...');
                    },
        dataType: "json",  // ✅ Expect JSON
        success: function(data) {
            console.log(data);  // ✅ Shows the parsed object
            hideLoader();
 $('#sent_aadhar_otp_verify').attr('disabled', false);
                        $('#sent_aadhar_otp_verify').text('SENT OTP');
            if(data.status === 'SUCCESS') {
                $('#ref_id').val(data.ref_id);
                //alert("OTP sent! Ref ID: " + data.ref_id);
            } else {
                alert("Failed to send OTP: " + data.message);
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
        }
    });
    }
}

 function otpVerify() {
    var AadharOtp = $('#AadharOtp').val();
    var ref_id = $('#ref_id').val();
    var action = "aadharOtpVerify";
 if (AadharOtp.length !== 6) {
        alert("OTP must be 6 digits");
        hideLoader();
        return;
    }
    else{
    $.ajax({
        url: "ajax_files/ajax_api.php",
        method: "POST",
        data: {
            action: action,
            AadharOtp: AadharOtp,
            ref_id: ref_id
        },
         beforeSend: function() {
                        $('#aadhar_otp_verify').attr('disabled', 'disabled');
                        $('#aadhar_otp_verify').text('Please Wait...');
                    },
        dataType: "json",
        success: function(data) {
            console.log("Response:", data);
            hideLoader();
 $('#aadhar_otp_verify').attr('disabled', false);
                        $('#aadhar_otp_verify').text('OTP Verify');
            if (data.status === "SUCCESS") {
                alert("✅ OTP verified successfully!\nRef ID: " + data.ref_id);
                // You can redirect or update UI here if needed
            } else if (data.status === "ERROR") {
                alert("❌ Verification failed: " + data.message);
            } else {
                $('#Address').val(data.address)
                $('#Fname').val(data.name);
                $('#EmailId').val(data.email);
                if (data.dob) {
    var parts = data.dob.split('-');
    if (parts.length === 3) {
        var formatted = parts[2] + '-' + parts[1] + '-' + parts[0];
        $('#Dob').val(formatted);
    }
}
                $('#NomineeName').val(data.care_of);
                //$('#').val(split_address.pincode);
                //alert("⚠ Unexpected response: " + JSON.stringify(data));
            }
        },
        error: function(xhr, status, error) {
            console.error("AJAX Error:", error);
            alert("❌ AJAX error: " + error);
        }
    });
    }
}
   function checkReferDetails(ReferCode) {
    //var ReferCode = $('#ReferCode').val();
    var action = "getReferDetails";

    $.ajax({
        url: "ajax_files/ajax_employee.php",
        method: "POST",
        data: {
            action: action,
            ReferCode: ReferCode
        },
        success: function(data) {
            var res = JSON.parse(data);
            $('#ReferId').val(res.id);
            $('#ReferName').val(res.Fname);
            $('#RefPhone').val(res.Phone);
            $('#RefPhone2').val(res.Phone2);
            $('#RefEmailId').val(res.EmailId);
        }
    });
}
    
    function getMonthWeekOff(val){
        var MonthlyWeekOff = Number(val)/12;
        $('#MonthlyWeekOff').val(Math.round(MonthlyWeekOff));
    }
    function getMonthSal(saltype,salary){
        if(saltype == 1){
            var MonthlySalary = Number(salary)*30;
            $('#MonthlySalary').val(MonthlySalary);
        }
        else{
            $('#MonthlySalary').val(salary);
        }
    }
    function myFunction2() {

        var x = document.getElementById("Password");
        if (x.type === "password") {
            x.type = "text";
            $('.show2').html('<i class="fa fa-eye-slash" aria-hidden="true"></i>');
        } else {
            x.type = "password";
            $('.show2').html('<i class="fa fa-eye" aria-hidden="true"></i>');
        }
    }

    function error_toast() {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.error({
            title: 'Error',
            message: 'Email Id / Phone No Already Exists',
            location: isRtl ? 'tl' : 'tr'
        });
    }

    function success_toast() {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.success({
            title: 'Success',
            message: 'Saved Successfully...',
            location: isRtl ? 'tl' : 'tr'
        });
    }
   
  


    </script>
     <script>
        CKEDITOR.replace( 'editor1');
</script>
</body>

</html>