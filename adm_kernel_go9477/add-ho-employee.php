<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$sql_chk = "SELECT Options2 FROM tbl_users WHERE id='$user_id'";
$row_chk = getRecord($sql_chk);
$Options = (isset($row_chk['Options2']) && $row_chk['Options2'] !== null && $row_chk['Options2'] !== '') ? explode(',', (string)$row_chk['Options2']) : array();
if (!in_array('173', $Options)) {
    header('Location: dashboard.php');
    exit;
}
$MainPage = "Employee";
$Page = "Add-HO-Employee";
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
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 255, 255, 0.7);
        text-align: center;
        padding-top: 20%;
        font-size: 24px;
        font-weight: bold;
        color: #333;
    }

    .card-body .form-row {
        align-items: flex-end;
        margin-bottom: 0.5rem;
    }

    .card-body .form-row .form-group {
        margin-bottom: 0;
    }
    fieldset h6.text-muted {
        font-size: 0.85rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid #e9ecef;
        padding-bottom: 6px;
    }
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

$selectedZoneIds = array();
$zoneSource = !empty($row7['zone']) ? $row7['zone'] : $row7['ZoneId'];
$zoneList = is_array($zoneSource) ? $zoneSource : explode(',', (string)$zoneSource);
foreach ($zoneList as $zid) {
    $zid = (int)trim((string)$zid);
    if ($zid > 0) {
        $selectedZoneIds[] = (string)$zid;
    }
}

$selectedSubZoneIds = array();
$subZoneSource = !empty($row71['cpsubzones']) ? $row71['cpsubzones'] : $row7['SubZoneId'];
$subZoneList = is_array($subZoneSource) ? $subZoneSource : explode(',', (string)$subZoneSource);
foreach ($subZoneList as $szid) {
    $szid = (int)trim((string)$szid);
    if ($szid > 0) {
        $selectedSubZoneIds[] = (string)$szid;
    }
}
//print_r($selectedSubZoneIds);
// Load state access for HO employee (when editing)
$employee_state_ids = array();
if (!empty($id) && is_numeric($id)) {
    $sql_esa = "SELECT state_id FROM tbl_employee_state_access WHERE employee_id='" . $conn->real_escape_string($id) . "'";
    $resa = $conn->query($sql_esa);
    if ($resa) {
        while ($ra = $resa->fetch_assoc()) {
            $employee_state_ids[] = $ra['state_id'];
        }
    }
}
?>

                <div class="layout-content"> 

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0"><?php if($_GET['id']) {?>Edit <?php } else{?> Add
                            <?php } ?> Employee Account</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <div id="alert_message"></div>
                                <form id="validation-form" method="post" autocomplete="off"
                                    action="" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
                                    <input type="hidden" name="action" value="Save" id="action">
                                    <input type="hidden" name="ho_emp" value="1">
                                    <input type="hidden" id="ref_id">
                                    <input type="hidden" id="ReferId" name="ReferId" value="<?php echo $row7["ReferId"]; ?>">

                                    <fieldset>
                                        <legend>Employee Details</legend>

                                      
                                        <div class="form-row">
                                            
                                            <div class="form-group col-md-2">
    <label class="form-label">Prefix <span class="text-danger">*</span></label>
    <select class="form-control" name="Prefix" id="Prefix" required>
        <option value="">Select</option>
        <option <?php if($row7["Prefix"] == "Mr.") echo "selected"; ?> value="Mr.">Mr.</option>
        <option <?php if($row7["Prefix"] == "Ms.") echo "selected"; ?> value="Ms.">Ms.</option>
        <option <?php if($row7["Prefix"] == "Mrs.") echo "selected"; ?> value="Mrs.">Mrs.</option>
        <option <?php if($row7["Prefix"] == "Miss") echo "selected"; ?> value="Miss">Miss</option>
        <option <?php if($row7["Prefix"] == "Dr.") echo "selected"; ?> value="Dr.">Dr.</option>
        <option <?php if($row7["Prefix"] == "Er.") echo "selected"; ?> value="Er.">Er.</option>
        <option <?php if($row7["Prefix"] == "CA") echo "selected"; ?> value="CA">CA</option>
        <option <?php if($row7["Prefix"] == "Adv.") echo "selected"; ?> value="Adv.">Adv.</option>
        <option <?php if($row7["Prefix"] == "Shri") echo "selected"; ?> value="Shri">Shri</option>
        <option <?php if($row7["Prefix"] == "Smt.") echo "selected"; ?> value="Smt.">Smt.</option>
        <option <?php if($row7["Prefix"] == "Kum.") echo "selected"; ?> value="Kum.">Kum.</option>
    </select>
</div>
                                            <div class="form-group col-md-2">
                                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                                <input type="text" name="Fname" id="Fname" class="form-control" placeholder="" value="<?php echo $row7["Fname"]; ?>" autocomplete="off" required>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="form-label">Middle Name </label>
                                                <input type="text" name="Mname" id="Mname" class="form-control" placeholder="" value="<?php echo $row7["Mname"]; ?>" autocomplete="off">
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                                <input type="text" name="Lname" id="Lname" class="form-control" placeholder="" value="<?php echo $row7["Lname"]; ?>" autocomplete="off" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Employee Name <span class="text-danger">*</span></label>
                                                <input type="text" name="ShopName" id="ShopName" class="form-control" placeholder="" value="<?php echo $row7["ShopName"]; ?>" autocomplete="off" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Employee ID <span class="text-danger">*</span></label>
                                                <input type="text" name="CustomerId" id="CustomerId" class="form-control" placeholder="" value="<?php echo $row7["CustomerId"]; ?>" autocomplete="off" required>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Offical Email Id</label>
                                                <input type="email" name="EmailId" id="EmailId" class="form-control" placeholder="Email Id" value="<?php echo $row7["EmailId"]; ?>" autocomplete="off">
                                            </div>
                                               <div class="form-group col-md-4">
                                                <label class="form-label">Mobile No <span class="text-danger">*</span></label>
                                                <input type="number" name="Phone" id="Phone" class="form-control" placeholder="Mobile No" value="<?php echo $row7["Phone"]; ?>" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Another Mobile No</label>
                                                <input type="text" name="Phone2" class="form-control" placeholder="Another Mobile No" value="<?php echo $row7["Phone2"]; ?>">
                                            </div>
                                            
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                                <input type="password" name="Password" id="Password" class="form-control" placeholder="Password" value="<?php echo $row7["Password"]; ?>" required>
                                            </div>
                                              <div class="form-group col-md-3">
                                                <label class="form-label">Date Of Joining <span class="text-danger">*</span></label>
                                                <input type="date" name="JoinDate" class="form-control" placeholder="" value="<?php echo $row7["JoinDate"]; ?>" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Date Of Birth <span class="text-danger">*</span></label>
                                                <input type="date" id="Dob" name="Dob" class="form-control" placeholder="" value="<?php echo $row7["Dob"]; ?>" required>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="form-label">Age <span class="text-danger">*</span></label>
                                                <input type="text" id="Age" name="Age" class="form-control" placeholder="" value="<?php echo $row7["Age"]; ?>" required readonly>
                                            </div>
                                             <div class="form-group col-md-2">
                                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                                <select class="form-control" name="Gender" id="Gender" required="">
                                                    <option selected="" disabled="">Select Gender</option>
                                                    <option <?php if('Male'==$row7['Gender']){ ?> selected <?php } ?> value="Male">Male</option>
                                                    <option <?php if('Female'==$row7['Gender']){ ?> selected <?php } ?> value="Female">Female</option>
                                                    <option <?php if('Transgender'==$row7['Gender']){ ?> selected <?php } ?> value="Transgender">Transgender</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-2">
                                                <label class="form-label">Marriage Anniversary</label>
                                                <input type="date" name="AnniversaryDate" class="form-control" placeholder="" value="<?php echo $row7["AnniversaryDate"]; ?>">
                                            </div>
                                            
                                             
                                         <div class="form-group col-md-3">
                                                <label class="form-label">Payroll Series </label>
                                                <select class="form-control" name="PayrollSeries" id="PayrollSeries">
                                                    <option selected="" disabled="">Select Payroll Series</option>
                                                    <?php $q = "select * from tbl_payroll_series WHERE Status=1 ORDER BY Name"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['PayrollSeries']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            
                                            
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Head Office Employee </label>
                                                <select class="form-control" id="MainBrEmp" name="MainBrEmp"
                                                    >
                                                    <option value="0" <?php if($row7["MainBrEmp"]=='0') {?> selected
                                                        <?php } ?>>No
                                                    </option>
                                                    <option value="1" <?php if($row7["MainBrEmp"]=='1') {?> selected
                                                        <?php } ?>>Yes
                                                    </option>
                                                    
                                                </select>
                                                <div class="clearfix"></div>
                                            </div>


                                            <div class="form-group col-lg-6">
                                                <label class="form-label">Division <span class="text-danger">*</span></label>
                                                <select class="select2-demo form-control" name="ZoneId[]" id="ZoneId" onchange="getSubZone()" multiple required>
                                                <?php $sql12 = "SELECT * FROM tbl_zone"; $row12 = getList($sql12); foreach($row12 as $result){ ?>
                                                    <option <?php if(in_array((string)$result["id"], $selectedZoneIds)) { ?> selected <?php } ?> value="<?php echo $result['id'];?>"><?php echo $result['Name'];?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                           <div class="form-group col-md-6">
                                            <label class="form-label">Sub Division </label>
                                            <select class="select2-demo form-control" id="SubZoneId" name="SubZoneId[]" multiple>
                                                <?php
                                                    $zoneFilter = !empty($selectedZoneIds) ? implode(',', array_map('intval', $selectedZoneIds)) : '0';
                                                    $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1 AND CatId IN(".$zoneFilter.")";
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if(in_array((string)$result["id"], $selectedSubZoneIds)) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>

                                            <div class="form-group col-md-3">
                                                <label class="form-label">Reporting Manager </label>
                                                <select class="form-control" id="ReportingMgr" name="ReportingMgr"
                                                    required="">
                                                   
                                                    <option value="0" <?php if($row7["ReportingMgr"]=='0') {?> selected
                                                        <?php } ?>>
                                                        No</option>
                                                    <option value="1" <?php if($row7["ReportingMgr"]=='1') {?> selected
                                                        <?php } ?>>
                                                        Yes</option>

                                                </select>
                                                <div class="clearfix"></div>
                                            </div>
                                            
                                            <div class="form-group col-md-3">
                                                <label class="form-label">

                                                    Under By Reporting Manager</label>

                                           

                                                <select class="select2-demo form-control" name="UnderUser"
                                                    id="UnderUser">
                                                    <option selected="" value="0">No Reporting Manager</option>
                                                  
                                                    <optgroup label="Reporting Manager">
                                                        <?php 
      $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND ReportingMgr=1";
      $row12 = getList($sql12);
      foreach($row12 as $result){
      ?>
                                                        <option <?php if($row7["UnderUser"] == $result['id']) {?>
                                                            selected <?php } ?> value="<?php echo $result['id'];?>">
                                                            <?php echo $result['Fname']." (".$result['Phone'].")"; ?>
                                                        </option>
                                                        <?php } ?>
                                                    </optgroup>
                                                </select>
                                                <div class="clearfix"></div>
                                            </div>


                                           <div class="form-group col-md-3">
                                                <label class="form-label">Work Location(pump/plant name) <span class="text-danger">*</span></label>
                                                <select class="select2-demo form-control" name="UnderFrId" id="UnderFrId" required>
                                                    <option selected="" value="0">Select Pump</option>
                                                    <?php $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll=5"; $row12 = getList($sql12); foreach($row12 as $result){ ?>
                                                    <option <?php if($row7["UnderFrId"] == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>"><?php echo $result['ShopName']." (".$result['Phone'].")"; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                                <select class="form-control" name="Designation" id="Designation" required>
                                                    <option selected="" disabled="">Select Department</option>
                                                    <?php $q = "select * from tbl_departments WHERE Status=1 ORDER BY Name"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['Designation']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Designation <span class="text-danger">*</span></label>
                                                <select class="form-control" name="Roll" id="Roll" required>
                                                    <option selected="" disabled="">Select Designation</option>
                                                    <?php $q = "select * from tbl_user_type WHERE Status=1 AND id!=1 ORDER BY Name"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['Roll']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            
                                            <div class="form-group col-lg-3">
                                                <label class="form-label">Company</label>
                                                <select class="select2-demo form-control" name="CompId" id="CompId" onchange="getSubCompany(this.value)">
                                                <option selected="" value="0">Select Company</option>    
                                                <?php $sql12 = "SELECT * FROM tbl_company"; $row12 = getList($sql12); foreach($row12 as $result){ ?>
                                                    <option <?php if($result["id"]==$row7['CompId']) { ?> selected <?php } ?> value="<?php echo $result['id'];?>"><?php echo $result['Name'];?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                           <div class="form-group col-md-4">
                                            <label class="form-label">Sub Company</label>
                                            <select class="select2-demo form-control" id="SubCompId" name="SubCompId" >
                                                <option selected="" disabled="" value="">Select</option>
                                                <?php $sql = "SELECT * FROM tbl_sub_company WHERE Status=1 AND CatId='".$row7["CompId"]."'";
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if($row7["SubCompId"]==$result['id']) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                         
                                            
                                            
                                           
                                            
                                            
                                            <div class="form-group col-md-12">
                                                <label class="form-label">Employee Photo</label>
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
                                                            style="width: 64px;height: 64px;">
                                                    </div>
                                                </span>
                                                <?php } ?>
                                            </div>
                                            
                                        </div>

                                      

                                       
                                        <!-- 5. Address -->
                                        <h6 class="text-muted mb-3 mt-4">Address details</h6>
                                        <div class="form-row">
                                            <!--<div class="form-group col-md-4">
                                                <label class="form-label">Country <span class="text-danger">*</span></label>
                                                <select class="form-control" name="CountryId" id="CountryId" required="">
                                                    <option selected="" disabled="">Select Country</option>
                                                    <?php $q = "select * from tbl_country"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if(1==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>-->
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Present State </label>
                                                <select class="form-control" id="StateId" name="StateId">
                                                    <option selected="" disabled="">Select State</option>
                                                    <?php $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['StateId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Present City</label>
                                                <select class="form-control" id="CityId" name="CityId">
                                                    <option selected="" disabled="">Select City</option>
                                                    <?php $StateId = $row7['StateId']; $q = "select * from tbl_city WHERE StateId='$StateId' ORDER BY Name ASC"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['CityId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Present Pincode</label>
                                                <input type="text" name="Pincode" class="form-control" id="Pincode" placeholder="" value="<?php echo $row7["Pincode"]; ?>">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label class="form-label">Present Address</label>
                                                <textarea name="Address" class="form-control" placeholder="Enter full address" autocomplete="off"><?php echo $row7["Address"]; ?></textarea>
                                            </div>
                                            
                                            
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Permanent State </label>
                                                <select class="form-control" id="StateId2" name="StateId2" >
                                                    <option selected="" disabled="">Select State</option>
                                                    <?php $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['StateId2']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Permanent City</label>
                                                <select class="form-control" id="CityId2" name="CityId2">
                                                    <option selected="" disabled="">Select City</option>
                                                    <?php $StateId = $row7['StateId2']; $q = "select * from tbl_city WHERE StateId='$StateId' ORDER BY Name ASC"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['CityId2']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Permanent Pincode</label>
                                                <input type="text" name="Pincode2" class="form-control" id="Pincode" placeholder="" value="<?php echo $row7["Pincode2"]; ?>">
                                            </div>
                                            <div class="form-group col-md-12">
                                                <label class="form-label">Permanent Address</label>
                                                <textarea name="Address2" class="form-control" placeholder="Enter full address" autocomplete="off"><?php echo $row7["Address2"]; ?></textarea>
                                            </div>
                                            
                                        </div>

                                        <!-- State Access (HO Employee - Multiple States) -->
                                        <h6 class="text-muted mb-3 mt-4">State Access (Multiple Select)</h6>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="form-label">Allowed States</label>
                                                <select name="state_ids[]" multiple class="form-control select2-demo" style="min-height: 120px;">
                                                    <?php
                                                    $q_state = "SELECT id, Name FROM tbl_state WHERE CountryId='1' ORDER BY Name ASC";
                                                    $r_state = $conn->query($q_state);
                                                    if ($r_state) {
                                                        while ($rw_state = $r_state->fetch_assoc()) {
                                                            $sid = (int)$rw_state['id'];
                                                            $sel = in_array($sid, $employee_state_ids) ? ' selected' : '';
                                                            echo '<option value="' . $sid . '"' . $sel . '>' . htmlspecialchars($rw_state['Name']) . '</option>';
                                                        }
                                                    }
                                                    ?>
                                                </select>
                                                <small class="form-text text-muted">Hold Ctrl/Cmd to select multiple states. Employee will see only data from selected states after login.</small>
                                            </div>
                                        </div>

                                        <!-- 6. Identity Documents -->
                                        <h6 class="text-muted mb-3 mt-4">Identity Documents</h6>
                                        <div class="form-row">
                                             <div class="form-group col-md-4">
                                                <label class="form-label">Aadhar Card No</label>
                                                <input type="text" name="AadharNo" class="form-control" id="AadharNo" placeholder="Enter 12-digit Aadhar No" maxlength="12" value="<?php echo $row7["AadharNo"]; ?>" oninput="checkAadharLength(this.value)">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Aadhar Card OTP</label>
                                                <input type="text" name="AadharOtp" class="form-control" id="AadharOtp" placeholder="Enter 6-digit OTP" maxlength="6" oninput="checkOtpLength(this.value)">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">PAN Card No</label>
                                                <input type="text" name="PanNo" class="form-control" id="PanCardNo" placeholder="Enter Pan Card No" value="<?php echo $row7["PanNo"]; ?>" oninput="checkPanCardLength(this.value)">
                                            </div>
                                         
                                            <div class="form-group col-md-6">
                                                <label class="form-label">Aadhar Photo (Front Side)</label>
                                                <label class="custom-file">
                                                    <input type="file" class="custom-file-input" name="AadharCard"
                                                        style="opacity: 1;">
                                                    <input type="hidden" name="OldAadharCard"
                                                        value="<?php echo $row7['AadharCard'];?>" id="OldAadharCard">
                                                    <span class="custom-file-label"></span>
                                                </label>
                                                <?php if($row7['AadharCard']=='') {} else{?>
                                                <span id="show_photo">
                                                    <div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a
                                                            href="javascript:void(0)"
                                                            class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white"
                                                            id="delete_photo"></a><img
                                                            src="../uploads/<?php echo $row7['AadharCard'];?>" alt=""
                                                            class="img-fluid ticket-file-img"
                                                            style="width: 64px;height: 64px;">
                                                    </div>
                                                </span>
                                                <?php } ?>
                                            </div>
                                            <div class="form-group col-md-6">
                                                <label class="form-label">Aadhar Photo (Back Side)</label>
                                                <label class="custom-file">
                                                    <input type="file" class="custom-file-input" name="AadharCard2"
                                                        style="opacity: 1;">
                                                    <input type="hidden" name="OldAadharCard2"
                                                        value="<?php echo $row7['AadharCard2'];?>" id="OldAadharCard2">
                                                    <span class="custom-file-label"></span>
                                                </label>
                                                <?php if($row7['AadharCard2']=='') {} else{?>
                                                <span id="show_photo">
                                                    <div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a
                                                            href="javascript:void(0)"
                                                            class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white"
                                                            id="delete_photo"></a><img
                                                            src="../uploads/<?php echo $row7['AadharCard2'];?>" alt=""
                                                            class="img-fluid ticket-file-img"
                                                            style="width: 64px;height: 64px;">
                                                    </div>
                                                </span>
                                                <?php } ?>
                                            </div>
                                            
                                             <div class="form-group col-md-12">
                                                <label class="form-label">PAN Card Photo</label>
                                                <label class="custom-file">
                                                    <input type="file" class="custom-file-input" name="PanCard"
                                                        style="opacity: 1;">
                                                    <input type="hidden" name="OldPanCard"
                                                        value="<?php echo $row7['PanCard'];?>" id="OldPanCard">
                                                    <span class="custom-file-label"></span>
                                                </label>
                                                <?php if($row7['PanCard']=='') {} else{?>
                                                <span id="show_photo">
                                                    <div class="ui-feed-icon-container float-left pt-2 mr-3 mb-3"><a
                                                            href="javascript:void(0)"
                                                            class="ui-icon ui-feed-icon ion ion-md-close bg-secondary text-white"
                                                            id="delete_photo"></a><img
                                                            src="../uploads/<?php echo $row7['PanCard'];?>" alt=""
                                                            class="img-fluid ticket-file-img"
                                                            style="width: 64px;height: 64px;">
                                                    </div>
                                                </span>
                                                <?php } ?>
                                            </div>

                                        
                                        </div>

                                       

                                      
                                        <!-- 8. Salary & Week Off -->
                                        <h6 class="text-muted mb-3 mt-4">Salary & Week Off</h6>
                                        <div class="form-row">
                                            <div class="form-group col-md-2">
                                                <label class="form-label">Salary Type </label>
                                                <select class="form-control" id="SalaryType" name="SalaryType"
                                                    
                                                    onchange="getMonthSal(this.value,document.getElementById('PerDaySalary').value)">
                                                    <!--<option selected="" disabled="" value="">Select</option>
                                                <option value="1" <?php if($row7["SalaryType"]=='1') {?> selected
                                                    <?php } ?>>Daily Basis</option>-->
                                                    <option value="2" <?php if($row7["SalaryType"]=='2') {?> selected
                                                        <?php } ?>>
                                                        Fixed</option>

                                                </select>
                                                <div class="clearfix"></div>
                                            </div>


                                            <div class="form-group col-md-2">
                                                <label class="form-label">Monthly Salary</label>
                                                <input type="text" name="MonthlySalary" id="MonthlySalary"
                                                    class="form-control" placeholder=""
                                                    value="<?php echo $row7["MonthlySalary"]; ?>" autocomplete="off"
                                                    >
                                                <div class="clearfix"></div>
                                            </div>

                                            <div class="form-group col-md-2">
                                                <label class="form-label">Yearly Week Off </label>
                                                <input type="text" name="YearlyWeekOff" id="YearlyWeekOff"
                                                    class="form-control" placeholder=""
                                                    value="<?php echo $row7["YearlyWeekOff"]; ?>"
                                                    oninput="getMonthWeekOff(document.getElementById('YearlyWeekOff').value)"
                                                    autocomplete="off">
                                                <div class="clearfix"></div>
                                            </div>

                                            <div class="form-group col-md-3">
                                                <label class="form-label">Monthly Week Off</label>
                                                <input type="text" name="MonthlyWeekOff" id="MonthlyWeekOff"
                                                    class="form-control" placeholder=""
                                                    value="<?php echo $row7["MonthlyWeekOff"]; ?>" autocomplete="off">
                                                <div class="clearfix"></div>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Week Off Day</label>
                                                <select class="form-control" id="WeekOffDay" name="WeekOffDay">
                                                    <option value="0" selected>No Week Off</option>
                                                    <option value="Monday" <?php if($row71["WeekOffDay"]=="Monday") echo "selected"; ?>>Monday</option>
                                                    <option value="Tuesday" <?php if($row71["WeekOffDay"]=="Tuesday") echo "selected"; ?>>Tuesday</option>
                                                    <option value="Wednesday" <?php if($row71["WeekOffDay"]=="Wednesday") echo "selected"; ?>>Wednesday</option>
                                                    <option value="Thursday" <?php if($row71["WeekOffDay"]=="Thursday") echo "selected"; ?>>Thursday</option>
                                                    <option value="Friday" <?php if($row71["WeekOffDay"]=="Friday") echo "selected"; ?>>Friday</option>
                                                    <option value="Saturday" <?php if($row71["WeekOffDay"]=="Saturday") echo "selected"; ?>>Saturday</option>
                                                    <option value="Sunday" <?php if($row71["WeekOffDay"]=="Sunday") echo "selected"; ?>>Sunday</option>
                                                </select>
                                                <div class="clearfix"></div>
                                            </div>
                                        </div>

                                        <!-- 9. Status & Reporting -->
                                        <h6 class="text-muted mb-3 mt-4">Petty Cash</h6>
                                        <div class="form-row">
                                            

                                            

                                            <div class="form-group col-md-3">
                                                <label class="form-label">Petty Cash </label>
                                                <select class="form-control" id="PettyCash" name="PettyCash"
                                                   >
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

                                            <div class="form-group col-md-2">
                                                <label class="form-label">Status <span
                                                        class="text-danger">*</span></label>
                                                <select class="form-control" id="Status" name="Status" required>
                                                    <option selected disabled value="">Select Status</option>
                                                    <option value="1"
                                                        <?php if ($row7["Status"] == '1') echo 'selected'; ?>>Active
                                                    </option>
                                                    <option value="0"
                                                        <?php if ($row7["Status"] == '0') echo 'selected'; ?>>Inactive
                                                    </option>
                                                </select>
                                                <div class="clearfix"></div>
                                            </div>
                                        </div>

                                        <!-- 10. Work Schedule -->
                                        <h6 class="text-muted mb-3 mt-4">Work Schedule</h6>
                                        <div class="form-row">
                                            <div class="form-group col-md-12">
                                                <label class="form-label">Employee Shift</label>
                                                <select class="select2-demo form-control" name="EmployeeShiftId[]"
                                                    id="EmployeeShiftId" multiple placeholder="Select Shift(s)">
                                                    <?php
        $qshift = "SELECT * FROM tbl_employee_shift WHERE Status=1 ORDER BY ShiftName";
        $rshift = $conn->query($qshift);
        while ($rwshift = $rshift->fetch_assoc()) {
            $sid = $rwshift['id'];
            $sel = (is_array($row71['EmployeeShiftId']) && in_array($sid, $row71['EmployeeShiftId'])) ? ' selected' : '';
        ?>
                                                    <option value="<?php echo $sid; ?>" <?php echo $sel; ?>>
                                                        <?php echo htmlspecialchars($rwshift['ShiftName']); ?>
                                                        (<?php echo date('h:i A', strtotime($rwshift['StartTime'])); ?>
                                                        -
                                                        <?php echo date('h:i A', strtotime($rwshift['EndTime'])); ?>)
                                                    </option>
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
                                                <input type="text" id="TotalHours" name="TotalHours"
                                                    value="<?php echo $row7["TotalHours"]; ?>" class="form-control"
                                                    readonly>
                                            </div>


                                            <div class="form-group col-md-2">
                                                <label class="form-label">Total Working Hrs </label>
                                                <select class="form-control" id="WorkingHrs" name="WorkingHrs" >
    <option value="" disabled selected>Select</option>

    <?php
    $workingHoursList = ['5', '6.5', '7', '7.5', '8', '9', '10', '12', '24'];

    foreach ($workingHoursList as $hrs) {
        $selected = ($row7["WorkingHrs"] == $hrs) ? 'selected' : '';
        echo "<option value='{$hrs}' {$selected}>{$hrs} Hrs</option>";
    }
    ?>
</select>
                                                <div class="clearfix"></div>
                                            </div>

                                        </div>

                                     
                                    </fieldset>
<?php 
$menuGroups = [
    "Dashboards" => [108,109,110,111,112,113,169],
    "Setup & Masters" => [131,132,133,134,135,136,137,138,139,52,53,145,146],
    "Assets Management" => [130,166,167],
    "Attendance" => [115,183],
    "Employees" => [56,94,140,141,142,143,170,171],
    "Pumps & Outlets" => [54,55,144,172,176,178,181,182],
    "State Head Requests" => [154,155,156,157,158,159,179],
    "HR Requests" => [64,65,66,67],
    "Finance Expense" => [160,161,180],
    "Pending Requests" => [4,5,8],
    "Approved Requests" => [89,90,93],
    "Cash Book" => [85,87,147,148,149,150,151,168],
    "Reports" => [77,80,81,82,83,96,97,98,102,120,26,27,152],
    "Pump Reports" => [162,163,164,165],
   
    "Tasks" => [14,153],
    "Actions" => [10,11],
];
// "Financial Management" => [36,63,74,75,114],
?>
 <fieldset>
<legend>Menu Access</legend>

<?php
foreach($menuGroups as $menuTitle => $ids) {
?>

<div class="form-row mt-3">
    <div class="form-group col-md-12">
        <label class="form-label font-weight-bold">
            <?php echo $menuTitle; ?>
        </label>
    </div>

<?php
    $idList = implode(',', $ids);
    $sql = "SELECT * FROM tbl_option_cp WHERE id IN ($idList)";
    $options = getList($sql);

    foreach ($options as $opt) {
?>
    <div class="form-group col-md-4">
        <label class="custom-control custom-checkbox">
            <input type="checkbox"
                   class="custom-control-input"
                   name="Options[]"
                   value="<?php echo $opt['id']; ?>"
                   <?php if(in_array($opt['id'], $row7['Options'])) echo 'checked'; ?>>
            <span class="custom-control-label">
                <?php echo $opt['Name']; ?>
            </span>
        </label>
    </div>
<?php } ?>

</div>

<?php } ?>

</fieldset>


                                    <fieldset>
                                        <legend>Bank Account Detail</legend>
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Account No</label>
                                                <input type="text" name="AccountNo" id="AccountNo" class="form-control"
                                                    placeholder="" value="<?php echo $row7["AccountNo"]; ?>"
                                                    oninput="getBankDetails()" >
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">IFSC Code</label>
                                                <input type="text" name="IfscCode" id="IfscCode" class="form-control"
                                                    placeholder="" value="<?php echo $row7["IfscCode"]; ?>"
                                                    oninput="getBankDetails()" >
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Bank Holder Name</label>
                                                <input type="text" name="AccountName" id="AccountName" class="form-control"
                                                    placeholder="" value="<?php echo $row7["AccountName"]; ?>" >
                                            </div>
                                        </div>
                                        <div class="form-row">
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Bank Name</label>
                                                <input type="text" name="BankName" id="BankName" class="form-control"
                                                    placeholder="" value="<?php echo $row7["BankName"]; ?>" >
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">Branch</label>
                                                <input type="text" name="Branch" id="Branch" class="form-control"
                                                    placeholder="" value="<?php echo $row7["Branch"]; ?>">
                                            </div>
                                            <div class="form-group col-md-4">
                                                <label class="form-label">UPI ID</label>
                                                <input type="text" name="UpiNo" id="UpiNo" class="form-control"
                                                    placeholder="" value="<?php echo $row7["UpiNo"]; ?>">
                                            </div>
                                        </div>

                                   

                                    </fieldset>

                                   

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
    function calculateAge() {
    var dob = document.getElementById("Dob").value;
    if (dob === "") return;

    var birthDate = new Date(dob);
    var today = new Date();

    var age = today.getFullYear() - birthDate.getFullYear();
    var monthDiff = today.getMonth() - birthDate.getMonth();

    // Adjust if birthday not yet reached this year
    if (monthDiff < 0 || (monthDiff === 0 && today.getDate() < birthDate.getDate())) {
        age--;
    }

    document.getElementById("Age").value = age;
}

// Trigger when DOB changes
document.getElementById("Dob").addEventListener("change", calculateAge);

    function capitalizeWords(str) {
    return str.toLowerCase().replace(/\b\w/g, function(letter) {
        return letter.toUpperCase();
    });
}

function updateFullName() {
    var prefix = document.getElementById("Prefix").value;
    var fname  = document.getElementById("Fname").value;
    var mname  = document.getElementById("Mname").value;
    var lname  = document.getElementById("Lname").value;

    // Auto capitalize while typing
    fname = capitalizeWords(fname);
    mname = capitalizeWords(mname);
    lname = capitalizeWords(lname);

    document.getElementById("Fname").value = fname;
    document.getElementById("Mname").value = mname;
    document.getElementById("Lname").value = lname;

    var fullName = "";

    if (prefix !== "") fullName += prefix + " ";
    if (fname !== "")  fullName += fname + " ";
    if (mname !== "")  fullName += mname + " ";
    if (lname !== "")  fullName += lname;

    fullName = fullName.replace(/\s+/g, " ").trim();

    document.getElementById("ShopName").value = fullName;
}

// Events
document.getElementById("Prefix").addEventListener("change", updateFullName);
document.getElementById("Fname").addEventListener("keyup", updateFullName);
document.getElementById("Mname").addEventListener("keyup", updateFullName);
document.getElementById("Lname").addEventListener("keyup", updateFullName);
    function getSubZone(selectedSubzones){
        var zoneid = $('#ZoneId').val();
        if (!zoneid || zoneid.length === 0) {
            var $empty = $('#SubZoneId');
            if ($empty.data('select2')) {
                $empty.select2('destroy');
            }
            $empty.html('');
            $empty.select2();
            return;
        }
        var action = "getSubZone";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:zoneid},
    success:function(data)
    {
      var $sub = $('#SubZoneId');
      if ($sub.data('select2')) {
        $sub.select2('destroy');
      }
      $sub.html(data);
      var vals = [];
      if (selectedSubzones && selectedSubzones.length) {
        vals = selectedSubzones;
      } else {
        $sub.find('option').each(function() {
          var v = $(this).val();
          if (v !== undefined && v !== null && String(v) !== '' && !$(this).prop('disabled')) {
            vals.push(String(v));
          }
        });
      }
      if (vals.length) {
        if ($sub.prop('multiple')) {
          $sub.val(vals);
        } else {
          $sub.val(vals[0]);
        }
      }
      $sub.select2();
      $sub.trigger('change');
    }
    });

    }
    
    function getSubCompany(zoneid){
        var action = "getSubCompany";
    $.ajax({
    url:"ajax_files/ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:zoneid},
    success:function(data)
    {
      $('#SubCompId').html(data);
    }
    });

    }
    
    
    
    $(document).ready(function() {

        //$(document).on("click", ".btn-finish", function(event){
        function isValidTextInput(val) {
            if (!val || val.trim() === '') return true;
            var patterns = [/<script\b/i, /<\/script\b/i, /on\w+\s*=/i, /javascript\s*:/i, /<\?php/i, /<\?=/i, /<%[\s=]?/i, /<\s*\w+[\s>\/]/i, /<\s*\/\s*\w+/i, /\beval\s*\(/i, /\bdocument\./i, /\bwindow\./i, /\balert\s*\(/i, /\bfunction\s*\(/i, /\bsetTimeout\s*\(/i];
            for (var i = 0; i < patterns.length; i++) {
                if (patterns[i].test(val)) return false;
            }
            return true;
        }
        $('#validation-form').on('submit', function(e) {
            e.preventDefault();
            if ($('#validation-form').valid()) {
                var invalidField = null;
                $('#validation-form input[type="text"], #validation-form textarea').each(function() {
                    if (!isValidTextInput($(this).val())) {
                        invalidField = this;
                        return false; // break
                    }
                });
                if (invalidField) {
                    $(invalidField).addClass('is-invalid').focus();
                    alert('Text fields cannot contain JavaScript, HTML tags, or code. Please remove invalid characters.');
                    return false;
                }
                $('#validation-form .is-invalid').removeClass('is-invalid');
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
 console.log("Response:", data);$('#submit').attr('disabled', false);
                        $('#submit').text('Save');
                        var resp = $.trim(data);
                        if (resp === '1') {
                            success_toast();
                            setTimeout(function() {
                                window.location.href = 'view-ho-employee.php';
                            }, 2000);
                        } else if (resp === 'PHONE_EXISTS') {
                            error_toast('Phone No Already Exists');
                        } else if (resp.indexOf('ERR:') === 0) {
                            error_toast(resp);
                        } else {
                            error_toast('Unable to save record. Please check required fields.');

                        }
                        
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

        $('#ZoneId').on('change', function() {
            getSubZone();
        });

        $('#vedzones').change(function() {
            let zoneIds = $(this).val(); // selected multiple zone IDs
            let action = "getSubZones";
            $.ajax({
                url: 'ajax_files/ajax_dropdown.php',
                type: 'POST',
                data: {
                    zoneIds: zoneIds,
                    action: action
                },
                success: function(data) {
                    $('#vedSubzones').html(data); // Load subzones
                }
            });
        });

        $('#nsovedzones').change(function() {
            let zoneIds = $(this).val(); // selected multiple zone IDs
            let action = "getSubZones";
            $.ajax({
                url: 'ajax_files/ajax_dropdown.php',
                type: 'POST',
                data: {
                    zoneIds: zoneIds,
                    action: action
                },
                success: function(data) {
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
            let end = new Date("1970-01-01T" + outTime + ":00");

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

    function getBankDetails() {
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
                IfscCode: IfscCode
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
        } else {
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
                dataType: "json", // ✅ Expect JSON
                success: function(data) {
                    console.log(data); // ✅ Shows the parsed object
                    hideLoader();
                    $('#sent_aadhar_otp_verify').attr('disabled', false);
                    $('#sent_aadhar_otp_verify').text('SENT OTP');
                    if (data.status === 'SUCCESS') {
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
        } else {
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
                        if (data.name) $('#Fname').val(data.name);
                        if (data.address) $('#Address').val(data.address);
                        if (data.email) $('#EmailId').val(data.email);
                        if (data.dob) {
                            var parts = data.dob.split('-');
                            if (parts.length === 3) {
                                var formatted = parts[2] + '-' + parts[1] + '-' + parts[0];
                                $('#Dob').val(formatted);
                            }
                        }
                        if (data.care_of) $('#NomineeName').val(data.care_of);
                        alert("✅ Aadhaar verified successfully! Details filled.");
                    } else if (data.status === "ERROR") {
                        alert("❌ Verification failed: " + (data.message || "Unknown error"));
                    } else {
                        alert("⚠ Unexpected response. Please try again.");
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

    function getMonthWeekOff(val) {
        var MonthlyWeekOff = Number(val) / 12;
        $('#MonthlyWeekOff').val(Math.round(MonthlyWeekOff));
    }

    function getMonthSal(saltype, salary) {
        if (saltype == 1) {
            var MonthlySalary = Number(salary) * 30;
            $('#MonthlySalary').val(MonthlySalary);
        } else {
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

    function error_toast(msg) {
        var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
        $.growl.error({
            title: 'Error',
            message: msg || 'Unable to save record',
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
    CKEDITOR.replace('editor1');
    </script>
</body>

</html>