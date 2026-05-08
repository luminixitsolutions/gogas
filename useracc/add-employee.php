<?php
session_start();
include_once __DIR__ . '/config.php';
include_once __DIR__ . '/auth_check.php';
$_SESSION['Admin'] = $_SESSION['FieldUser'];
$user_id = (int) $_SESSION['Admin']['id'];
$refresh = getRecord("SELECT * FROM tbl_users WHERE id='" . $conn->real_escape_string((string) $user_id) . "'");
if (!empty($refresh)) {
    $_SESSION['Admin'] = $refresh;
    $user_id = (int) $_SESSION['Admin']['id'];
}
$MainPage = 'Employee';
$Page = 'Add-Employee';
list($allowedZoneIds, $allowedSubZoneIds) = getLoggedUserDivisionAccess($user_id);

$id = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
$idEsc = $id !== '' ? $conn->real_escape_string($id) : '';
$sql7 = "SELECT * FROM tbl_users WHERE id='" . $idEsc . "'";
$row7 = getRecord($sql7);
if (!is_array($row7)) {
    $row7 = array();
}
if ($id !== '' && !empty($row7['id'])) {
    $createdBy = isset($row7['CreatedBy']) ? (int) $row7['CreatedBy'] : 0;
    if ($createdBy > 0 && $createdBy !== $user_id) {
        header('Location: dashboard.php');
        exit;
    }
}
foreach (array('Options2', 'ExpCatId', 'CocoFranchiseAccess', 'AssignFranchiseAttendance', 'AssignFranchiseVedExp', 'AssignFranchiseBdm', 'AssignFranchiseNsoVedExp', 'zone', 'UnderFrId', 'vedzones', 'nsovedzones', 'vedSubzones', 'nsovedSubzones') as $_k) {
    if (!array_key_exists($_k, $row7)) {
        $row7[$_k] = '';
    }
}
$row7['Options'] = explode(',', (string) $row7['Options2']);
$row7['ExpCatId'] = explode(',', (string) $row7['ExpCatId']);
$row7['CocoFranchiseAccess'] = explode(',', (string) $row7['CocoFranchiseAccess']);
$row7['AssignFranchiseAttendance'] = explode(',', (string) $row7['AssignFranchiseAttendance']);
$row7['AssignFranchiseVedExp'] = explode(',', (string) $row7['AssignFranchiseVedExp']);
$row7['AssignFranchiseBdm'] = explode(',', (string) $row7['AssignFranchiseBdm']);
$row7['AssignFranchiseNsoVedExp'] = explode(',', (string) $row7['AssignFranchiseNsoVedExp']);
$row7['zone'] = explode(',', (string) $row7['zone']);
$row7['UnderFrId'] = explode(',', (string) $row7['UnderFrId']);
$row7['vedzones'] = explode(',', (string) $row7['vedzones']);
$row7['nsovedzones'] = explode(',', (string) $row7['nsovedzones']);
$row7['vedSubzones'] = explode(',', (string) $row7['vedSubzones']);
$row7['nsovedSubzones'] = explode(',', (string) $row7['nsovedSubzones']);

$sql71 = "SELECT * FROM tbl_users2 WHERE UserId='" . $idEsc . "'";
$row71 = getRecord($sql71);
if (!is_array($row71)) {
    $row71 = array();
}
foreach (array('cpsubzones', 'cpzones', 'cpfranchise') as $_k) {
    if (!array_key_exists($_k, $row71)) {
        $row71[$_k] = '';
    }
}
$row71['cpsubzones'] = explode(',', (string) $row71['cpsubzones']);
$row71['cpzones'] = explode(',', (string) $row71['cpzones']);
$row71['cpfranchise'] = explode(',', (string) $row71['cpfranchise']);
$row71['EmployeeShiftId'] = (isset($row71['EmployeeShiftId']) && $row71['EmployeeShiftId'] !== '' && $row71['EmployeeShiftId'] !== null) ? explode(',', $row71['EmployeeShiftId']) : array();
$row71 += array('WeekOffDay' => '');

function ua_tbl_users_has_column($conn, $name) {
    static $cache = null;
    if ($cache === null) {
        $cache = array();
        $r = @$conn->query('SHOW COLUMNS FROM tbl_users');
        if ($r) {
            while ($row = $r->fetch_assoc()) {
                $cache[$row['Field']] = true;
            }
        }
    }
    return !empty($cache[$name]);
}
$ua_has_refer_relation = ua_tbl_users_has_column($conn, 'ReferRelation');
$ua_has_ref_aadhar = ua_tbl_users_has_column($conn, 'RefAadharCard');
$ua_has_edu_cert = ua_tbl_users_has_column($conn, 'EducationCertificate');

$uaDefaults = array(
    'ReferId' => '', 'Prefix' => '', 'Fname' => '', 'Mname' => '', 'Lname' => '', 'ShopName' => '', 'CustomerId' => '', 'EmailId' => '', 'Phone' => '', 'Phone2' => '', 'Password' => '', 'JoinDate' => '', 'Dob' => '', 'Age' => '', 'Gender' => '', 'AnniversaryDate' => '', 'ZoneId' => '', 'SubZoneId' => '', 'PayrollSeries' => '', 'MainBrEmp' => '0', 'ReportingMgr' => '0', 'UnderUser' => '', 'PumpMgr' => '0', 'UnderByPumpMgr' => '', 'Designation' => '', 'Roll' => '', 'CompId' => '0', 'SubCompId' => '', 'Photo' => '', 'StateId' => '', 'CityId' => '', 'Pincode' => '', 'Address' => '', 'StateId2' => '', 'CityId2' => '', 'Pincode2' => '', 'Address2' => '', 'AadharNo' => '', 'AadharOtp' => '', 'PanNo' => '', 'AadharCard' => '', 'AadharCard2' => '', 'PanCard' => '', 'SalaryType' => '2', 'MonthlySalary' => '', 'YearlyWeekOff' => '', 'MonthlyWeekOff' => '',     'PettyCash' => 'No', 'PettyAmount' => '', 'Status' => '0', 'emp_appr_tm_level1' => '', 'emp_appr_state_head_l2' => '', 'emp_appr_finance' => '', 'emp_appr_hr' => '', 'OpenTime' => '', 'CloseTime' => '', 'TotalHours' => '', 'WorkingHrs' => '', 'AccountNo' => '', 'IfscCode' => '', 'AccountName' => '', 'BankName' => '', 'Branch' => '', 'UpiNo' => '', 'BankAcProof' => '', 'WeekOffDay' => '',
);
$row7 = $row7 + $uaDefaults;

$uaAjaxBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/../adm_kernel_go9477/ajax_files/';
// Employee save/delete/refer — same host, under useracc/ (see useracc/ajax_employee.php)
$uaEmployeeAjax = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/ajax_employee.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?php echo htmlspecialchars($Proj_Title); ?> — <?php echo isset($_GET['id']) && $_GET['id'] !== '' ? 'Edit' : 'Add'; ?> employee</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" crossorigin="anonymous">
    <style>
        body.ua-page { min-height: 100vh; background: #f8f9fa; font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif; }
        .navbar.ua-nav { background: #1a1d21 !important; }
        .navbar.ua-nav .navbar-brand { font-weight: 600; letter-spacing: .02em; }
        .ua-hero {
            background: linear-gradient(135deg, #122630 0%, #1a3a4a 100%);
            color: #fff;
            border-radius: 12px;
            padding: 1.25rem 1.5rem;
        }
        .ua-hero h1 { font-size: 1.15rem; font-weight: 600; margin: 0 0 .35rem; }
        .ua-hero p { margin: 0; opacity: .85; font-size: .9rem; }
        .ua-section {
            background: #fff;
            border-radius: 12px;
            box-shadow: 0 2px 12px rgba(0,0,0,.06);
            margin-bottom: 1.25rem;
            overflow: hidden;
        }
        .ua-section h2, .ua-section h3.ua-sec-title {
            font-size: .8rem;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: .06em;
            color: #6c757d;
            border-bottom: 1px solid #e9ecef;
            padding: 1rem 1.25rem .75rem;
            margin: 0;
            background: #fafbfc;
        }
        .ua-section .ua-section-body { padding: 1rem 1.25rem 1.25rem; }
        #loader {
            display: none;
            position: fixed;
            z-index: 1080;
            inset: 0;
            background: rgba(248,249,250,.92);
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: #495057;
        }
        #loader.ua-show { display: flex; }
        .form-label { font-size: .875rem; color: #495057; }
        .form-control, .form-select { border-radius: 8px; }
        .btn-primary { border-radius: 8px; font-weight: 500; }
        .select2-container { width: 100% !important; }
        .custom-file-label, .custom-file { width: 100%; }
        input[type="file"].form-control { padding: .4rem .6rem; }
        /* Tighter vertical rhythm between fields */
        .ua-section-body { padding: 0.6rem 1rem 0.9rem !important; }
        .ua-section-body .row.g-3 { --bs-gutter-y: 0.3rem; --bs-gutter-x: 0.65rem; }
        .ua-section-body .form-label { margin-bottom: 0.15rem; }
        .ua-section-body [class*="mb-3"] { margin-bottom: 0.4rem !important; }
        .ua-section-body h6.text-muted { margin-top: 0.85rem !important; margin-bottom: 0.4rem !important; }
    </style>
</head>

<body class="ua-page">
    <nav class="navbar navbar-dark ua-nav navbar-expand shadow-sm">
        <div class="container-fluid px-3">
            <span class="navbar-brand mb-0"><?php echo htmlspecialchars($Proj_Title); ?></span>
            <div class="d-flex align-items-center gap-2 ms-auto">
                <a class="btn btn-sm btn-outline-light" href="dashboard.php">Back</a>
                <a class="nav-link text-white-50 py-0 small" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>

    <main class="container-fluid px-3 px-md-4 py-3 pb-5" style="max-width: 920px;">
        <div class="ua-hero mb-3">
            <h1><?php echo isset($_GET['id']) && $_GET['id'] !== '' ? 'Edit employee' : 'Add employee'; ?></h1>
            <p>Complete all required fields. Scroll sections on mobile — the form is optimised for small screens.</p>
        </div>

        <div id="alert_message"></div>
                                <form id="validation-form" method="post" autocomplete="off"
                                    action="<?php echo htmlspecialchars($uaEmployeeAjax, ENT_QUOTES, 'UTF-8'); ?>" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo isset($_GET['id']) ? htmlspecialchars((string) $_GET['id'], ENT_QUOTES, 'UTF-8') : ''; ?>" id="userid">
                                    <input type="hidden" name="action" value="Save" id="action">
                                    <input type="hidden" id="ref_id">
                                    <input type="hidden" id="ReferId" name="ReferId" value="<?php echo $row7["ReferId"]; ?>">
                                    <input type="hidden" name="CustomerId" id="CustomerId" value="<?php echo htmlspecialchars((string) $row7['CustomerId'], ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="CountryId" value="1">
                                    <input type="hidden" name="CatId" value="0">
                                    <input type="hidden" name="GstNo" value="">
                                    <input type="hidden" name="Details" value="">
                                    <input type="hidden" name="FatherPhone" value="">
                                    <input type="hidden" name="BloodGroup" value="">
                                    <input type="hidden" name="EmailId2" value="">
                                    <input type="hidden" name="Dob" value="1990-01-01">
                                    <input type="hidden" name="Age" value="30">
                                    <input type="hidden" name="AnniversaryDate" value="">
                                    <input type="hidden" name="Status" value="0">
                                    <input type="hidden" name="EmpAddRequest" value="1">
                                    <input type="hidden" name="PayrollSeries" value="0">
                                    <input type="hidden" name="MainBrEmp" value="0">
                                    <input type="hidden" name="ReportingMgr" value="0">
                                    <input type="hidden" name="UnderUser" value="0">
                                    <input type="hidden" name="PumpMgr" value="0">
                                    <input type="hidden" name="UnderByPumpMgr" value="0">
                                    <input type="hidden" name="CompId" value="0">
                                    <input type="hidden" name="SubCompId" value="0">
                                    <input type="hidden" name="SalaryType" value="2">
                                    <input type="hidden" name="MonthlySalary" value="">
                                    <input type="hidden" name="PerDaySalary" value="">
                                    <input type="hidden" name="YearlyWeekOff" value="">
                                    <input type="hidden" name="MonthlyWeekOff" value="">
                                    <input type="hidden" name="WeekOffDay" value="0">
                                    <input type="hidden" name="PettyCash" value="No">
                                    <input type="hidden" name="PettyAmount" value="0">
                                    <input type="hidden" name="BranchId" value="0">
                                    <input type="hidden" name="pageval" value="">
                                    <input type="hidden" name="ResignStatus" value="0">
                                    <input type="hidden" name="ResignDate" value="">
                                    <input type="hidden" name="ResignComment" value="">
                                    <input type="hidden" name="CreditSalaryStatus" value="0">
                                    <input type="hidden" name="UnderByUser" value="0">
                                    <input type="hidden" name="NomineeName" value="">
                                    <input type="hidden" name="NomineeRelation" value="">
                                    <input type="hidden" name="NomineePhone" value="">
                                    <input type="hidden" name="NomineeAadharNo" value="">
                                    <input type="hidden" name="MgrCheckpoint" value="0">
                                    <input type="hidden" name="OtherEmp" value="0">
                                    <input type="hidden" name="InternshipEmp" value="0">
                                    <input type="hidden" name="NoticePeriod" value="">
                                    <input type="hidden" name="UanNo" value="">
                                    <input type="hidden" name="NsoVedPay" value="0">
                                    <input type="hidden" name="ReJoinDate" value="">
                                    <input type="hidden" name="ApproveBy" value="0">
                                    <input type="hidden" name="UnderByBdm" value="0">
                                    <input type="hidden" name="Increment" value="0">
                                    <input type="hidden" name="IncrementPer" value="0">
                                    <input type="hidden" name="MarkAttendance" value="0">
                                    <input type="hidden" name="VendorExpSecOpt" value="0">
                                    <input type="hidden" name="EmpStatus" value="0">
                                    <input type="hidden" name="EmpScheme" value="0">
                                    <input type="hidden" name="EsicNo" value="">
                                    <input type="hidden" name="BdmCheckpoint" value="0">
                                    <input type="hidden" name="EmpAppDashboard" value="0">
                                    <input type="hidden" name="CashHandover" value="0">
                                    <input type="hidden" name="DisabledAttPhoto" value="0">
                                    <input type="hidden" name="cofofr" value="0">
                                    <input type="hidden" name="Grade" value="">
                                    <input type="hidden" name="Cl" value="">
                                    <input type="hidden" name="El" value="">
                                    <input type="hidden" name="cpzones" value="">
                                    <input type="hidden" name="cpsubzones" value="">
                                    <input type="hidden" name="cpfranchise" value="">
                                    <input type="hidden" name="vedfranchiseCheck" value="0">
                                    <input type="hidden" name="nsovedfranchiseCheck" value="0">
                                    <input type="hidden" name="OldAadharCard" value="<?php echo htmlspecialchars($row7['AadharCard'] ?? ''); ?>">
                                    <input type="hidden" name="OldAadharCard2" value="<?php echo htmlspecialchars($row7['AadharCard2'] ?? ''); ?>">
                                    <input type="hidden" name="OldPanCard" value="<?php echo htmlspecialchars($row7['PanCard'] ?? ''); ?>">
                                    <input type="hidden" name="OldRefAadharCard" id="OldRefAadharCard" value="<?php echo htmlspecialchars($row7['RefAadharCard'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                    <input type="hidden" name="OldEducationCertificate" id="OldEducationCertificate" value="<?php echo htmlspecialchars($row7['EducationCertificate'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">

                                    <section class="ua-section">
                                        <h2 class="ua-sec-title mb-0">Employee details</h2>
                                        <div class="ua-section-body">
                                        <div class="row g-3">
                                            
                                            <div class="col-12 col-md-6 col-lg-2 mb-3">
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
                                            <div class="col-12 col-md-6 col-lg-2 mb-3">
                                                <label class="form-label">First Name <span class="text-danger">*</span></label>
                                                <input type="text" name="Fname" id="Fname" class="form-control" placeholder="" value="<?php echo $row7["Fname"]; ?>" autocomplete="off" required>
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-2 mb-3">
                                                <label class="form-label">Middle Name </label>
                                                <input type="text" name="Mname" id="Mname" class="form-control" placeholder="" value="<?php echo $row7["Mname"]; ?>" autocomplete="off">
                                            </div>
                                            <div class="col-12 col-md-6 col-lg-2 mb-3">
                                                <label class="form-label">Last Name <span class="text-danger">*</span></label>
                                                <input type="text" name="Lname" id="Lname" class="form-control" placeholder="" value="<?php echo $row7["Lname"]; ?>" autocomplete="off" required>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Employee Name <span class="text-danger">*</span></label>
                                                <input type="text" name="ShopName" id="ShopName" class="form-control" placeholder="" value="<?php echo $row7["ShopName"]; ?>" autocomplete="off" required>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Offical Email Id</label>
                                                <input type="email" name="EmailId" id="EmailId" class="form-control" placeholder="Email Id" value="<?php echo $row7["EmailId"]; ?>" autocomplete="off">
                                            </div>
                                               <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Mobile No <span class="text-danger">*</span></label>
                                                <input type="number" name="Phone" id="Phone" class="form-control" placeholder="Mobile No" value="<?php echo $row7["Phone"]; ?>" required>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Another Mobile No</label>
                                                <input type="text" name="Phone2" class="form-control" placeholder="Another Mobile No" value="<?php echo $row7["Phone2"]; ?>">
                                            </div>
                                            
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Password <span class="text-danger">*</span></label>
                                                <input type="password" name="Password" id="Password" class="form-control" placeholder="Password" value="<?php echo $row7["Password"]; ?>" required>
                                            </div>
                                              <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Date Of Joining <span class="text-danger">*</span></label>
                                                <input type="date" name="JoinDate" class="form-control" placeholder="" value="<?php echo $row7["JoinDate"]; ?>" required>
                                            </div>
                                             <div class="col-12 col-md-6 col-lg-2 mb-3">
                                                <label class="form-label">Gender <span class="text-danger">*</span></label>
                                                <select class="form-control" name="Gender" id="Gender" required="">
                                                    <option selected="" disabled="">Select Gender</option>
                                                    <option <?php if('Male'==$row7['Gender']){ ?> selected <?php } ?> value="Male">Male</option>
                                                    <option <?php if('Female'==$row7['Gender']){ ?> selected <?php } ?> value="Female">Female</option>
                                                    <option <?php if('Transgender'==$row7['Gender']){ ?> selected <?php } ?> value="Transgender">Transgender</option>
                                                </select>
                                            </div>
                                            
                                             <div class="col-12 col-md-6 col-lg-3 mb-3">
                                                <label class="form-label">Division <span class="text-danger">*</span></label>
                                                <select class="select2-demo form-control" name="ZoneId" id="ZoneId" onchange="getSubZone(this.value)" required>
                                                <option selected="" value="0">Select Division</option>    
                                                <?php $sql12 = "SELECT * FROM tbl_zone WHERE Status=1" . buildZoneDropdownSqlWhere($allowedZoneIds); $row12 = getList($sql12); foreach($row12 as $result){ ?>
                                                    <option <?php if($result["id"]==$row7['ZoneId']) { ?> selected <?php } ?> value="<?php echo $result['id'];?>"><?php echo $result['Name'];?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                           <div class="col-12 col-md-6 mb-3">
                                            <label class="form-label">Sub Division <span class="text-danger">*</span></label>
                                            <select class="select2-demo form-control" id="SubZoneId" name="SubZoneId" required="" onchange="loadWorkLocationPumps();">
                                                <option selected="" disabled="" value="">Select</option>
                                                <?php 
                                                    $zoneIdEsc = isset($row7["ZoneId"]) ? $conn->real_escape_string((string)$row7["ZoneId"]) : '0';
                                                    $sql = "SELECT * FROM tbl_sub_zone WHERE Status=1 AND CatId='" . $zoneIdEsc . "'" . buildSubZoneDropdownSqlWhere($allowedZoneIds, $allowedSubZoneIds);
                                                    $row = getList($sql);
                                                    foreach($row as $result){?>
                                                <option value="<?php echo $result['id'];?>" <?php if($row7["SubZoneId"]==$result['id']) {?> selected
                                                    <?php } ?>><?php echo $result['Name'];?></option>
                                                <?php } ?>
                                                  
                                            </select>
                                            <div class="clearfix"></div>
                                        </div>
                                            
                                             <div class="col-12 mb-3">
                                                <label class="form-label">Work Location(pump/plant name) <span class="text-danger">*</span></label>
                                                <select class="select2-demo form-control" name="UnderFrId[]" id="UnderFrId" required multiple>
                                                    <?php
                                                    $pumpSql = "SELECT id, ShopName, Phone FROM tbl_users WHERE Status='1' AND Roll=5";
                                                    $pumpSql .= getDivisionScopeWhereSql($allowedZoneIds, $allowedSubZoneIds, 'ZoneId', 'SubZoneId');
                                                    if (!empty($row7['ZoneId']) && (int)$row7['ZoneId'] > 0) {
                                                        $pumpSql .= " AND ZoneId='" . $conn->real_escape_string((string)$row7['ZoneId']) . "'";
                                                    }
                                                    if (!empty($row7['SubZoneId']) && (int)$row7['SubZoneId'] > 0) {
                                                        $pumpSql .= " AND SubZoneId='" . $conn->real_escape_string((string)$row7['SubZoneId']) . "'";
                                                    }
                                                    $pumpSql .= " ORDER BY ShopName";
                                                    $row12 = getList($pumpSql);
                                                    foreach($row12 as $result){ ?>
                                                    <option <?php if (in_array($result["id"], $row7['UnderFrId'])) echo 'selected="selected"'; ?> value="<?php echo $result['id'];?>"><?php echo $result['ShopName']." (".$result['Phone'].")"; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Department <span class="text-danger">*</span></label>
                                                <select class="form-control" name="Designation" id="Designation" required>
                                                    <option selected="" disabled="">Select Department</option>
                                                    <?php $q = "select * from tbl_departments WHERE Status=1 ORDER BY Name"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['Designation']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Designation <span class="text-danger">*</span></label>
                                                <select class="form-control" name="Roll" id="Roll" required>
                                                    <option selected="" disabled="">Select Designation</option>
                                                    <?php $q = "select * from tbl_user_type WHERE Status=1 AND id!=1 ORDER BY Name"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['Roll']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Photo <span class="text-danger">*</span></label>
                                                <label class="custom-file">
                                                    <input type="file" class="custom-file-input" name="Photo" id="EmployeePhotoInput"
                                                        accept="image/*,.pdf" style="opacity: 1;">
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

                                        <h6 class="text-muted mb-3 mt-4">Reference details</h6>
                                        <p class="small text-muted mb-2">Reference person for verification (optional unless your process requires it).</p>
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">1. Name of Reference</label>
                                                <input type="text" name="ReferName" id="ReferName" class="form-control" placeholder="Full name" value="<?php echo htmlspecialchars($row7['ReferName'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
                                            </div>
                                            <?php if ($ua_has_refer_relation) { ?>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">2. Relation with Reference</label>
                                                <input type="text" name="ReferRelation" id="ReferRelation" class="form-control" placeholder="e.g. Friend, Relative" value="<?php echo htmlspecialchars($row7['ReferRelation'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
                                            </div>
                                            <?php } ?>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">3. Contact No. of Reference</label>
                                                <input type="text" name="RefPhone" id="RefPhone" class="form-control" placeholder="10 digit mobile" maxlength="15" inputmode="numeric" value="<?php echo htmlspecialchars($row7['RefPhone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Alternate reference contact</label>
                                                <input type="text" name="RefPhone2" id="RefPhone2" class="form-control" placeholder="Optional" maxlength="15" inputmode="numeric" value="<?php echo htmlspecialchars($row7['RefPhone2'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
                                            </div>
                                            <?php if ($ua_has_ref_aadhar) { ?>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">4. Aadhaar Card of Reference <span class="text-muted small">(Attachment)</span></label>
                                                <input type="file" class="form-control" name="RefAadharCard" accept="image/*,.pdf">
                                                <?php if (!empty($row7['RefAadharCard'])) { ?>
                                                <div class="mt-2"><a href="../uploads/<?php echo htmlspecialchars($row7['RefAadharCard'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">View uploaded file</a></div>
                                                <?php } ?>
                                            </div>
                                            <?php } ?>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Reference email</label>
                                                <input type="email" name="RefEmailId" id="RefEmailId" class="form-control" placeholder="Email" value="<?php echo htmlspecialchars($row7['RefEmailId'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Referral code <span class="text-muted small">(optional lookup)</span></label>
                                                <input type="text" name="ReferCode" id="ReferCode" class="form-control" placeholder="Customer / referral code" value="<?php echo htmlspecialchars($row7['ReferCode'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off" oninput="checkReferDetails(this.value)">
                                            </div>
                                        </div>
                                            
                                        </div>

                                      

                                       
                                        <!-- 5. Address -->
                                        <h6 class="text-muted mb-3 mt-4">Address details</h6>
                                        <div class="row g-3">
                                            <!--<div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Country <span class="text-danger">*</span></label>
                                                <select class="form-control" name="CountryId" id="CountryId" required="">
                                                    <option selected="" disabled="">Select Country</option>
                                                    <?php $q = "select * from tbl_country"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if(1==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>-->
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Present State </label>
                                                <select class="form-control" id="StateId" name="StateId">
                                                    <option selected="" disabled="">Select State</option>
                                                    <?php $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['StateId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Present City</label>
                                                <select class="form-control" id="CityId" name="CityId">
                                                    <option selected="" disabled="">Select City</option>
                                                    <?php $StateId = $row7['StateId']; $q = "select * from tbl_city WHERE StateId='$StateId' ORDER BY Name ASC"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['CityId']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Present Pincode</label>
                                                <input type="text" name="Pincode" class="form-control" id="Pincode" placeholder="" value="<?php echo $row7["Pincode"]; ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Present Address</label>
                                                <textarea name="Address" class="form-control" placeholder="Enter full address" autocomplete="off"><?php echo $row7["Address"]; ?></textarea>
                                            </div>
                                            
                                            
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Permanent State </label>
                                                <select class="form-control" id="StateId2" name="StateId2" >
                                                    <option selected="" disabled="">Select State</option>
                                                    <?php $q = "select * from tbl_state WHERE CountryId='1' ORDER BY Name ASC"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['StateId2']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Permanent City</label>
                                                <select class="form-control" id="CityId2" name="CityId2">
                                                    <option selected="" disabled="">Select City</option>
                                                    <?php $StateId = $row7['StateId2']; $q = "select * from tbl_city WHERE StateId='$StateId' ORDER BY Name ASC"; $r = $conn->query($q); while($rw = $r->fetch_assoc()){ ?>
                                                    <option <?php if($row7['CityId2']==$rw['id']){ ?> selected <?php } ?> value="<?php echo $rw['id']; ?>"><?php echo $rw['Name']; ?></option>
                                                    <?php } ?>
                                                </select>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Permanent Pincode</label>
                                                <input type="text" name="Pincode2" class="form-control" id="Pincode" placeholder="" value="<?php echo $row7["Pincode2"]; ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Permanent Address</label>
                                                <textarea name="Address2" class="form-control" placeholder="Enter full address" autocomplete="off"><?php echo $row7["Address2"]; ?></textarea>
                                            </div>
                                            
                                        </div>

                                        <!-- 6. Identity Documents -->
                                        <h6 class="text-muted mb-3 mt-4">Identity Documents</h6>
                                        <p class="small text-muted">Attach as applicable: Aadhaar, PAN, bank proof (Bank section), photo above, education certificate. Items marked <span class="text-danger">*</span> are required.</p>
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Aadhar Card No <span class="text-danger">*</span></label>
                                                <input type="text" name="AadharNo" required class="form-control" id="AadharNo" placeholder="Enter 12-digit Aadhar No" maxlength="12" value="<?php echo $row7["AadharNo"]; ?>" oninput="checkAadharLength(this.value)">
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Aadhar Card OTP</label>
                                                <input type="text" name="AadharOtp" class="form-control" id="AadharOtp" placeholder="Enter 6-digit OTP" maxlength="6" oninput="checkOtpLength(this.value)">
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">PAN Card No</label>
                                                <input type="text" name="PanNo" class="form-control" id="PanNo" placeholder="Enter PAN (10 characters)" maxlength="10" value="<?php echo htmlspecialchars($row7['PanNo'] ?? '', ENT_QUOTES, 'UTF-8'); ?>">
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">Highest education (course / degree)</label>
                                                <input type="text" name="Education" id="Education" class="form-control" placeholder="e.g. B.Com, Diploma" value="<?php echo htmlspecialchars($row7['Education'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" autocomplete="off">
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">1. Aadhaar Card (Front)</label>
                                                <input type="file" class="form-control" name="AadharCard" accept="image/*,.pdf">
                                                <?php if (!empty($row7['AadharCard'])) { ?>
                                                <div class="mt-2"><a href="../uploads/<?php echo htmlspecialchars($row7['AadharCard'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Current file</a></div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">2. Aadhaar Card (Back)</label>
                                                <input type="file" class="form-control" name="AadharCard2" accept="image/*,.pdf">
                                                <?php if (!empty($row7['AadharCard2'])) { ?>
                                                <div class="mt-2"><a href="../uploads/<?php echo htmlspecialchars($row7['AadharCard2'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Current file</a></div>
                                                <?php } ?>
                                            </div>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">3. PAN Card</label>
                                                <input type="file" class="form-control" name="PanCard" accept="image/*,.pdf">
                                                <?php if (!empty($row7['PanCard'])) { ?>
                                                <div class="mt-2"><a href="../uploads/<?php echo htmlspecialchars($row7['PanCard'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Current file</a></div>
                                                <?php } ?>
                                            </div>
                                            <?php if ($ua_has_edu_cert) { ?>
                                            <div class="col-12 mb-3">
                                                <label class="form-label">5. Highest Education Certificate</label>
                                                <input type="file" class="form-control" name="EducationCertificate" accept="image/*,.pdf">
                                                <?php if (!empty($row7['EducationCertificate'])) { ?>
                                                <div class="mt-2"><a href="../uploads/<?php echo htmlspecialchars($row7['EducationCertificate'], ENT_QUOTES, 'UTF-8'); ?>" target="_blank" class="btn btn-sm btn-outline-secondary">Current file</a></div>
                                                <?php } ?>
                                            </div>
                                            <?php } ?>
                                        </div>

                                        <!-- 10. Work Schedule -->
                                        <h6 class="text-muted mb-3 mt-4">Work Schedule</h6>
                                        <div class="row g-3">
                                            <div class="col-12 mb-3">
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

                                            <div class="col-12 col-md-6 col-lg-2 mb-3">
                                                <label class="form-label">In Time</label>
                                                <input type="time" id="InTime" name="OpenTime" class="form-control"
                                                    value="<?php echo $row7["OpenTime"]; ?>">
                                            </div>

                                            <div class="col-12 col-md-6 col-lg-2 mb-3">
                                                <label class="form-label">Out Time</label>
                                                <input type="time" id="OutTime" name="CloseTime" class="form-control"
                                                    value="<?php echo $row7["CloseTime"]; ?>">
                                            </div>

                                            <div class="col-12 col-md-6 col-lg-2 mb-3">
                                                <label class="form-label">Total Hours</label>
                                                <input type="text" id="TotalHours" name="TotalHours"
                                                    value="<?php echo $row7["TotalHours"]; ?>" class="form-control"
                                                    readonly>
                                            </div>


                                            <div class="col-12 col-md-6 col-lg-2 mb-3">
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

                                     
                                    </div></div></section>


                                    <section class="ua-section">
                                        <h2 class="ua-sec-title mb-0">Bank account detail</h2>
                                        <div class="ua-section-body">
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Account No</label>
                                                <input type="text" name="AccountNo" id="AccountNo" class="form-control"
                                                    placeholder="" value="<?php echo $row7["AccountNo"]; ?>"
                                                    oninput="getBankDetails()" >
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">IFSC Code</label>
                                                <input type="text" name="IfscCode" id="IfscCode" class="form-control"
                                                    placeholder="" value="<?php echo $row7["IfscCode"]; ?>"
                                                    oninput="getBankDetails()" >
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Bank Holder Name</label>
                                                <input type="text" name="AccountName" id="AccountName" class="form-control"
                                                    placeholder="" value="<?php echo $row7["AccountName"]; ?>" >
                                            </div>
                                        </div>
                                        <div class="row g-3">
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Bank Name</label>
                                                <input type="text" name="BankName" id="BankName" class="form-control"
                                                    placeholder="" value="<?php echo $row7["BankName"]; ?>" >
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">Branch</label>
                                                <input type="text" name="Branch" id="Branch" class="form-control"
                                                    placeholder="" value="<?php echo $row7["Branch"]; ?>">
                                            </div>
                                            <div class="col-12 col-md-6 mb-3">
                                                <label class="form-label">UPI ID</label>
                                                <input type="text" name="UpiNo" id="UpiNo" class="form-control"
                                                    placeholder="" value="<?php echo $row7["UpiNo"]; ?>">
                                            </div>
                                        </div>
  <div class="row g-3">
                                            <div class="col-12 mb-3">
                                                <label class="form-label">4. Bank Account Proof (Passbook copy or cancelled cheque) <span class="text-danger">*</span></label>
                                                <label class="custom-file">
                                                    <input type="file" class="custom-file-input" name="BankAcProof"
                                                        accept=".pdf,.jpg,.jpeg,.png,image/*" style="opacity: 1;">
                                                    <input type="hidden" name="OldBankAcProof"
                                                        value="<?php echo isset($row7['BankAcProof']) ? $row7['BankAcProof'] : ''; ?>" id="OldBankAcProof">
                                                    <span class="custom-file-label"></span>
                                                </label>
                                                <?php $bankProof = isset($row7['BankAcProof']) ? $row7['BankAcProof'] : ''; if($bankProof != ''){ ?>
                                                <div class="mt-2">
                                                    <a href="../uploads/<?php echo htmlspecialchars($bankProof); ?>" target="_blank" class="btn btn-sm btn-outline-primary mr-2">View document</a>
                                                    <span class="text-muted small"><?php echo htmlspecialchars($bankProof); ?></span>
                                                </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                   

                                    </div></div></section>

                            <div class="d-grid gap-2 mt-3 mb-5">
                            <button type="submit" class="btn btn-primary btn-lg btn-finish py-3" id="submit">Save employee</button>
                            </div>
                            </form>






    </main>

    <div id="loader">Please wait…</div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/jquery-validation@1.19.5/dist/jquery.validate.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script type="text/javascript">
    var UA_AJAX = <?php echo json_encode($uaAjaxBase); ?>;
    var UA_EMPLOYEE_AJAX = <?php echo json_encode($uaEmployeeAjax); ?>;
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
    function getSubZone(zoneid){
        var action = "getSubZone";
        var zid = zoneid;
        if (zid === undefined || zid === null || zid === '') {
            zid = $('#ZoneId').val();
        }
        if (!zid || zid === '0') {
            var $empty = $('#SubZoneId');
            if ($empty.data('select2')) {
                $empty.select2('destroy');
            }
            $empty.html('<option selected="" disabled="" value="">Select</option>');
            $empty.select2();
            loadWorkLocationPumps();
            return;
        }
    $.ajax({
    url: UA_AJAX + "ajax_dropdown.php",
    method:"POST",
    data : {action:action,id:zid},
    success:function(data)
    {
      var $sub = $('#SubZoneId');
      if ($sub.data('select2')) {
        $sub.select2('destroy');
      }
      $sub.html(data);
      var vals = [];
      $sub.find('option').each(function() {
        var v = $(this).val();
        if (v !== undefined && v !== null && String(v) !== '' && !$(this).prop('disabled')) {
          vals.push(String(v));
        }
      });
      if (vals.length) {
        if ($sub.prop('multiple')) {
          $sub.val(vals);
        } else {
          $sub.val(vals[0]);
        }
      }
      $sub.select2();
      $sub.trigger('change');
      loadWorkLocationPumps();
    }
    });

    }

    function loadWorkLocationPumps(){
        var z = $('#ZoneId').val() || '0';
        var s = $('#SubZoneId').val() || '';
        $.ajax({
            url: UA_AJAX + 'ajax_dropdown.php',
            method: 'POST',
            data: { action: 'getWorkLocationPumps', zoneId: z, subZoneId: s },
            success: function(data) {
                var $el = $('#UnderFrId');
                if ($el.data('select2')) {
                    $el.select2('destroy');
                }
                $el.html(data);
                $el.select2();
            }
        });
    }
    
    $(document).ready(function() {
        if ($.fn.select2) {
            $('.select2-demo').select2({ theme: 'bootstrap-5', width: '100%', dropdownParent: $('body') });
        }
        if ($.fn.validate) {
            $('#validation-form').validate({
                errorElement: 'div',
                errorClass: 'invalid-feedback d-block small text-danger',
                highlight: function(el) { $(el).addClass('is-invalid'); },
                unhighlight: function(el) { $(el).removeClass('is-invalid'); }
            });
        }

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
                var empUserId = $('#userid').val();
                var isNewEmpForm = !empUserId || empUserId === '';
                if (isNewEmpForm) {
                    function uaMissingFile(inputName, oldSelector) {
                        var inp = document.querySelector('input[type=file][name="' + inputName + '"]');
                        var hasNew = inp && inp.files && inp.files.length > 0;
                        var oldVal = oldSelector ? (($(oldSelector).val() || '').trim()) : '';
                        return !hasNew && oldVal === '';
                    }
                    if (uaMissingFile('Photo', '#OldPhoto')) {
                        alert('Please attach Photo.');
                        return false;
                    }
                    if (uaMissingFile('BankAcProof', '#OldBankAcProof')) {
                        alert('Please attach Bank Account Proof (passbook copy or cancelled cheque).');
                        return false;
                    }
                }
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
                    url: UA_EMPLOYEE_AJAX,
                    method: "POST",
                    data: new FormData(this),
                    dataType: 'text',
                    contentType: false,
                    processData: false,
                    beforeSend: function() {
                        $('#submit').attr('disabled', 'disabled');
                        $('#submit').text('Please Wait...');
                    },
                    success: function(data, textStatus, xhr) {
                        $('#submit').attr('disabled', false);
                        $('#submit').text('Save employee');
                        var raw = (data === null || data === undefined) ? '' : String(data);
                        var t = raw.trim();
                        console.log('[Save employee] HTTP', xhr.status, textStatus);
                        console.log('[Save employee] Raw response:', raw);

                        if (t === '1') {
                            success_toast();
                            window.location.href = 'my-added-employees.php';
                            return;
                        }
                        if (t === 'PHONE_EXISTS') {
                            console.error('[Save employee] Duplicate phone number.');
                            alert('This phone number is already registered.');
                            return;
                        }
                        if (t.indexOf('ERR:') === 0) {
                            console.error('[Save employee] Server error:', t);
                            alert(t);
                            return;
                        }
                        if (t === '0' || t === '') {
                            console.error('[Save employee] Server returned 0 or empty (auth failed, validation, or DB error).');
                            error_toast();
                            return;
                        }
                        console.error('[Save employee] Unexpected response — not saved. Full body above.');
                        alert('Could not save. Open DevTools (F12) → Console for the server response.\n\nFirst 800 chars:\n' + raw.substring(0, 800));
                    },
                    error: function(xhr, status, err) {
                        $('#submit').attr('disabled', false);
                        $('#submit').text('Save employee');
                        console.error('[Save employee] AJAX transport error:', status, err);
                        console.error('[Save employee] Status code:', xhr.status);
                        console.error('[Save employee] Response body:', xhr.responseText);
                        alert('Request failed (' + status + '). See browser Console (F12) for details.');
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
                    url: UA_EMPLOYEE_AJAX,
                    method: "POST",
                    data: {
                        action: action,
                        id: id,
                        Photo: Photo
                    },
                    success: function(data) {

                        $('#show_photo').hide();
                        alert(data);

                    }
                });
            }

        });
        $(document).on("change", "#StateId", function(event) {
            var val = this.value;
            var action = "getCity";
            $.ajax({
                url: UA_AJAX + "ajax_dropdown.php",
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
        
         $(document).on("change", "#StateId2", function(event) {
            var val = this.value;
            var action = "getCity";
            $.ajax({
                url: UA_AJAX + "ajax_dropdown.php",
                method: "POST",
                data: {
                    action: action,
                    id: val
                },
                success: function(data) {
                    $('#CityId2').html(data);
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
        var el = document.getElementById('loader');
        if (el) { el.style.display = 'flex'; }
    }

    function hideLoader() {
        var el = document.getElementById('loader');
        if (el) { el.style.display = 'none'; }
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

    function getBankDetails() {
        showLoader();
        var AccountNo = $('#AccountNo').val();
        var IfscCode = $('#IfscCode').val();
        var action = "BankAccountVerify";
        $.ajax({
            url: UA_AJAX + "ajax_api.php",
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

    function sentOtp() {
        var AadharNo = $('#AadharNo').val();
        var action = "sentAadharOtp";
        if (AadharNo.length !== 12) {
            alert("Aadhar number must be 12 digits");
            hideLoader();
            return;
        } else {
            $.ajax({
                url: UA_AJAX + "ajax_api.php",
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
                url: UA_AJAX + "ajax_api.php",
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
        if (ReferCode === undefined || ReferCode === null || String(ReferCode).trim() === '') {
            ReferCode = $('#ReferCode').val();
        }
        if (!ReferCode || ReferCode === '0') {
            return;
        }
        var action = "getReferDetails";

        $.ajax({
            url: UA_EMPLOYEE_AJAX,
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
        alert('Phone number already exists or could not save. Please check and try again.');
    }

    function success_toast() {
        alert('Your request has been submitted. The employee will stay inactive until an admin verifies and sets them active.');
    }
    </script>
</body>

</html>