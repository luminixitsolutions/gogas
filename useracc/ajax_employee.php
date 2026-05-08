<?php
/**
 * Field portal copy: employee save / AJAX (standalone under useracc/).
 * Paths are relative to this file — not adm_kernel_go9477/ajax_files/.
 */
session_start();
include_once __DIR__ . '/config.php';
if (is_file(__DIR__ . '/../libs/phpqrcode/qrlib.php')) {
    include_once __DIR__ . '/../libs/phpqrcode/qrlib.php';
}

// Field portal: login only sets $_SESSION['FieldUser']. Kernel code uses $_SESSION['Admin']['id'] for CreatedBy.
// Without syncing, CreatedBy can be 0/wrong and my-added-employees.php (WHERE CreatedBy = current user) shows nothing.
$fu = isset($_SESSION['FieldUser']) ? $_SESSION['FieldUser'] : null;
if (empty($fu) || (int) $fu['Roll'] !== 5 || (string) $fu['Status'] !== '1') {
    if (isset($_POST['action'])) {
        header('Content-Type: text/plain; charset=UTF-8');
        http_response_code(403);
        echo '0';
        exit;
    }
    header('Location: login.php');
    exit;
}
$_SESSION['Admin'] = $fu;
$uidRefresh = (int) $fu['id'];
$rowU = getRecord("SELECT * FROM tbl_users WHERE id='" . $conn->real_escape_string((string) $uidRefresh) . "'");
if (!empty($rowU)) {
    $_SESSION['Admin'] = $rowU;
}
$user_id = (int) ($_SESSION['Admin']['id'] ?? 0);
if ($user_id <= 0) {
    if (isset($_POST['action'])) {
        echo '0';
        exit;
    }
    header('Location: login.php');
    exit;
}

/**
 * Whether tbl_users has a column (cached per request).
 */
function tbl_users_has_column($conn, $name) {
    static $cols = null;
    if ($cols === null) {
        $cols = array();
        $q = @$conn->query('SHOW COLUMNS FROM tbl_users');
        if ($q) {
            while ($row = $q->fetch_assoc()) {
                $cols[$row['Field']] = true;
            }
        }
    }
    return !empty($cols[$name]);
}

/**
 * Function to log employee changes
 */
function logEmployeeAction($EmpId, $ActionType, $LogMessage, $OldData = null, $NewData = null) {
    global $conn, $user_id;
    
    $old_data_json = $OldData ? json_encode($OldData, JSON_UNESCAPED_UNICODE) : null;
    $new_data_json = $NewData ? json_encode($NewData, JSON_UNESCAPED_UNICODE) : null;
    $ip_address = $_SERVER['REMOTE_ADDR'] ?? null;
    $created_date = date('Y-m-d H:i:s');
    
    $sql = "INSERT INTO tbl_employee_log SET 
            EmpId='$EmpId', 
            ActionType='$ActionType', 
            LogMessage=" . ($LogMessage ? "'" . mysqli_real_escape_string($conn, $LogMessage) . "'" : "NULL") . ", 
            OldData=" . ($old_data_json ? "'" . mysqli_real_escape_string($conn, $old_data_json) . "'" : "NULL") . ", 
            NewData=" . ($new_data_json ? "'" . mysqli_real_escape_string($conn, $new_data_json) . "'" : "NULL") . ", 
            CreatedBy='$user_id', 
            CreatedIP=" . ($ip_address ? "'" . mysqli_real_escape_string($conn, $ip_address) . "'" : "NULL") . ", 
            CreatedDate='$created_date'";
    
    if (!$conn->query($sql)) {
        error_log("Error logging employee action: " . $conn->error);
        return false;
    }
    return true;
}

if($_POST['action'] == 'Save'){
// Validate text/textarea fields: reject JavaScript, HTML, or code
$text_fields = array('Fname','Mname','Lname','Address','Details','Designation','ResignComment','ReferName','ReferCode','ReferRelation','Education','NomineeName','NomineeRelation','AccountName','BankName','IfscCode','Branch','UpiNo','ReportingMgr','AadharNo','PanNo','GstNo','CustomerId');
foreach ($text_fields as $f) {
    if (!empty($_POST[$f]) && is_string($_POST[$f]) && !isValidTextInput($_POST[$f])) {
        echo 0;
        exit;
    }
}
$id = $_POST['id'] ?? '';
$Prefix = addslashes(trim($_POST['Prefix']));
$Fname = addslashes(trim($_POST['Fname'] ?? ''));
$Mname = addslashes(trim($_POST['Mname']));
$Lname = addslashes(trim($_POST['Lname']));
$ShopName = addslashes(trim($_POST['ShopName']));
$Phone = $_POST['Phone'];
$EmailId = $_POST['EmailId'];
$Phone2 = $_POST['Phone2'];
$Password = addslashes($_POST['Password']);
$CountryId = addslashes($_POST['CountryId']);
$StateId = addslashes($_POST['StateId']);
$CityId = addslashes($_POST['CityId']);
$Address = addslashes(trim($_POST['Address']));
$GstNo = addslashes(trim($_POST['GstNo']));
$Pincode = trim($_POST['Pincode']);
$Details = addslashes(trim($_POST['Details']));

$FatherPhone = addslashes(trim($_POST['FatherPhone']));
$Designation = addslashes(trim($_POST['Designation']));
$Dob = addslashes(trim($_POST['Dob']));
$Age = addslashes(trim($_POST['Age']));
$AadharNo = addslashes(trim($_POST['AadharNo']));
$BloodGroup = addslashes(trim($_POST['BloodGroup']));
$JoinDate = addslashes(trim($_POST['JoinDate']));
$EmailId2 = addslashes(trim($_POST['EmailId2']));
$PerDaySalary = addslashes(trim($_POST['PerDaySalary']));
$CustomerId = addslashes(trim($_POST['CustomerId']));
$DivisionId = '0';
$DivisionIdCsv = '0';
if (isset($_POST['ZoneId'])) {
    $postedZone = $_POST['ZoneId'];
    if (!is_array($postedZone)) {
        $postedZone = explode(',', (string)$postedZone);
    }
    $cleanZone = array();
    foreach ($postedZone as $zid) {
        $zid = (int)$zid;
        if ($zid > 0) {
            $cleanZone[] = $zid;
        }
    }
    if (!empty($cleanZone)) {
        $DivisionIdCsv = implode(',', $cleanZone);
        $DivisionId = (string)$cleanZone[0];
    }
}
$SubZoneId = '0';
$SubZoneIdCsv = '0';
if (isset($_POST['SubZoneId'])) {
    $postedSubZone = $_POST['SubZoneId'];
    if (!is_array($postedSubZone)) {
        $postedSubZone = explode(',', (string)$postedSubZone);
    }
    $cleanSubZone = array();
    foreach ($postedSubZone as $szid) {
        $szid = (int)$szid;
        if ($szid > 0) {
            $cleanSubZone[] = $szid;
        }
    }
    if (!empty($cleanSubZone)) {
        $SubZoneIdCsv = implode(',', $cleanSubZone);
        $SubZoneId = (string)$cleanSubZone[0];
    }
}
$PumpMgr = addslashes(trim($_POST['PumpMgr']));
$UnderByPumpMgr = addslashes(trim($_POST['UnderByPumpMgr']));
if ($PumpMgr === '' || !is_numeric($PumpMgr)) {
    $PumpMgr = '0';
}
if ($UnderByPumpMgr === '' || !is_numeric($UnderByPumpMgr)) {
    $UnderByPumpMgr = '0';
}
$Status = $_POST['Status'];
$CatId = $_POST['CatId'];
$Roll = $_POST['Roll'];
$ho_emp = isset($_POST['ho_emp']) ? (int)$_POST['ho_emp'] : 0;
/*if($_POST['Options']!=''){
$Options = implode(",", $_POST['Options']);
}
else{
   $Options = 0; 
}*/


if(!empty($_POST['Options'])){
$Options2 = implode(",", $_POST['Options']);
}
else{
   $Options2 = '0'; 
}

if(!empty($_POST['ExpCatId'])){
$ExpCatId = implode(",", $_POST['ExpCatId']);
}
else{
   $ExpCatId = '0'; 
}

/*if($_POST['CocoFranchiseAccess']!=''){
$CocoFranchiseAccess = implode(",", $_POST['CocoFranchiseAccess']);
}
else{
   $CocoFranchiseAccess = 0; 
}*/

if(!empty($_POST['AssignFranchiseAttendance'])){
$AssignFranchiseAttendance = implode(",", $_POST['AssignFranchiseAttendance']);
}
else{
   $AssignFranchiseAttendance = '0'; 
}


if(!empty($_POST['AssignFranchiseBdm'])){
$AssignFranchiseBdm = implode(",", $_POST['AssignFranchiseBdm']);
}
else{
   $AssignFranchiseBdm = '0'; 
}

if(!empty($_POST['UnderFrId'])){
$UnderFrId = implode(",", $_POST['UnderFrId']);
}
else{
   $UnderFrId = '0'; 
}



if(!empty($_POST['zone']) && is_array($_POST['zone'])){
$zone = implode(",", $_POST['zone']);
if ($zone !== '') {
    $sql = "SELECT frids FROM tbl_assign_fr_to_zone WHERE zone IN($zone)";
    $row = getRecord($sql);
    $CocoFranchiseAccess = $row['frids'] ?? '0';
} else {
    $zone = '0';
    $CocoFranchiseAccess = '0';
}
}
else{
   $zone = '0'; 
   $CocoFranchiseAccess = '0'; 
}
if ($zone === '0' && $DivisionIdCsv !== '0') {
    $zone = $DivisionIdCsv;
}

if($_POST['cpzones']!=''){
$cpzones = implode(",", $_POST['cpzones']);
}
else{
   $cpzones = 0; 
}

if($_POST['cpsubzones']!=''){
$cpsubzones = implode(",", $_POST['cpsubzones']);
}
else{
   $cpsubzones = 0; 
}
if ((string)$cpsubzones === '0' && $SubZoneIdCsv !== '0') {
    $cpsubzones = $SubZoneIdCsv;
}

if($_POST['cpfranchise']!=''){
$cpfranchise = implode(",", $_POST['cpfranchise']);
}
else{
   $cpfranchise = 0; 
}

if(!empty($_POST['EmployeeShiftId'])){
    $EmployeeShiftId = implode(",", $_POST['EmployeeShiftId']);
}
else{
    $EmployeeShiftId = '';
}

if(!empty($_POST['vedzones'])){
    $vedzones = implode(",", $_POST['vedzones']);
} else {
    $vedzones = 0;
}

if(!empty($_POST['nsovedzones'])){
    $nsovedzones = implode(",", $_POST['nsovedzones']);
} else {
    $nsovedzones = 0;
}


if(!empty($_POST['vedSubzones'])){
    $vedSubzones = implode(",", $_POST['vedSubzones']);
} else {
    $vedSubzones = 0;
}

if(!empty($_POST['nsovedSubzones'])){
    $nsovedSubzones = implode(",", $_POST['nsovedSubzones']);
} else {
    $nsovedSubzones = 0;
}

$vedfranchiseCheck = $_POST['vedfranchiseCheck'] ?? '0';
$nsovedfranchiseCheck = $_POST['nsovedfranchiseCheck'] ?? '0';

// Increase concat length to avoid truncation
$conn->query("SET SESSION group_concat_max_len = 1000000");

// VED Franchise Logic
/*if($vedfranchiseCheck == 1){
    $AssignFranchiseVedExp = !empty($_POST['AssignFranchiseVedExp']) 
        ? implode(",", $_POST['AssignFranchiseVedExp']) 
        : 0;
} else {
    $sqlVed = "SELECT GROUP_CONCAT(id) AS FrId 
               FROM tbl_users 
               WHERE SubZoneId IN ($vedSubzones) AND Status=1";
    $rowVed = getRecord($sqlVed);
    $AssignFranchiseVedExp = $rowVed['FrId'];
}*/

// NSO VED Franchise Logic
/*if($nsovedfranchiseCheck == 1){
    $AssignFranchiseNsoVedExp = !empty($_POST['AssignFranchiseNsoVedExp'])
        ? implode(",", $_POST['AssignFranchiseNsoVedExp'])
        : 0;
} else {
    $sqlNso = "SELECT GROUP_CONCAT(id) AS FrId 
               FROM tbl_users 
               WHERE SubZoneId IN ($nsovedSubzones) AND Status=1";
    $rowNso = getRecord($sqlNso);
    $AssignFranchiseNsoVedExp = $rowNso['FrId'];
}*/


$PanNo = addslashes(trim($_POST['PanNo']));
$CompId = addslashes(trim($_POST['CompId']));
$SubCompId = addslashes(trim($_POST['SubCompId']));
$BranchId = addslashes(trim($_POST['BranchId']));
$CreatedDate = date('Y-m-d');
$pageval = addslashes(trim($_POST['pageval']));

$AccountName = addslashes(trim($_POST['AccountName']));
$BankName = addslashes(trim($_POST['BankName']));
$AccountNo = addslashes(trim($_POST['AccountNo']));
$IfscCode = addslashes(trim($_POST['IfscCode']));
$Branch = addslashes(trim($_POST['Branch']));
$UpiNo = addslashes(trim($_POST['UpiNo']));
$UnderUser = addslashes(trim($_POST['UnderUser']));
$ReportingMgr = addslashes(trim($_POST['ReportingMgr']));
$ResignStatus = addslashes(trim($_POST['ResignStatus']));
$ResignDate = addslashes(trim($_POST['ResignDate']));
$ResignComment = addslashes(trim($_POST['ResignComment']));
$SalaryType = addslashes(trim($_POST['SalaryType']));
$CreditSalaryStatus = addslashes(trim($_POST['CreditSalaryStatus']));

$MainBrEmp = addslashes(trim($_POST['MainBrEmp']));
$UnderByUser = addslashes(trim($_POST['UnderByUser']));

$RefPhone = addslashes(trim($_POST['RefPhone']));
$RefPhone2 = addslashes(trim($_POST['RefPhone2']));
$RefEmailId = addslashes(trim($_POST['RefEmailId']));

$NomineeName = addslashes(trim($_POST['NomineeName']));
$NomineeRelation = addslashes(trim($_POST['NomineeRelation']));
$NomineePhone = addslashes(trim($_POST['NomineePhone']));
$NomineeAadharNo = addslashes(trim($_POST['NomineeAadharNo']));
$MonthlySalary = addslashes(trim($_POST['MonthlySalary']));
$MgrCheckpoint = addslashes(trim($_POST['MgrCheckpoint']));
$OtherEmp = addslashes(trim($_POST['OtherEmp']));
$InternshipEmp = addslashes(trim($_POST['InternshipEmp']));
$NoticePeriod = addslashes(trim($_POST['NoticePeriod']));
$ReferCode = addslashes(trim($_POST['ReferCode']));
$ReferName = addslashes(trim($_POST['ReferName']));
$ReferId = addslashes(trim($_POST['ReferId']));

$Education = addslashes(trim($_POST['Education']));
$UanNo = addslashes(trim($_POST['UanNo']));
$NsoVedPay = addslashes(trim($_POST['NsoVedPay']));
$ReJoinDate = addslashes(trim($_POST['ReJoinDate']));
$ApproveBy = addslashes(trim($_POST['ApproveBy']));
$UnderByBdm = addslashes(trim($_POST['UnderByBdm']));
$AnniversaryDate = addslashes(trim($_POST['AnniversaryDate']));
$Increment = addslashes(trim($_POST['Increment']));
$IncrementPer = addslashes(trim($_POST['IncrementPer']));

$PettyCash = addslashes(trim($_POST['PettyCash']));
$PettyAmount = addslashes(trim($_POST['PettyAmount']));
$MarkAttendance = addslashes(trim($_POST['MarkAttendance']));
$VendorExpSecOpt = addslashes(trim($_POST['VendorExpSecOpt']));
$EmpStatus = addslashes(trim($_POST['EmpStatus']));
$EmpScheme = addslashes(trim($_POST['EmpScheme']));
$EsicNo = addslashes(trim($_POST['EsicNo']));
$BdmCheckpoint = addslashes(trim($_POST['BdmCheckpoint']));
$EmpAppDashboard = addslashes(trim($_POST['EmpAppDashboard']));
$CashHandover = addslashes(trim($_POST['CashHandover']));
$WorkingHrs = addslashes(trim($_POST['WorkingHrs']));
$TotalHours = addslashes(trim($_POST['TotalHours']));
$DisabledAttPhoto = addslashes(trim($_POST['DisabledAttPhoto']));
$cofofr = addslashes(trim($_POST['cofofr']));
$Gender = addslashes(trim($_POST['Gender']));

// Normalize optional numeric fields to avoid MySQL "Incorrect integer value: ''"
$toIntOrZero = function ($val) {
    $val = trim((string)$val);
    return ($val !== '' && is_numeric($val)) ? (string)((int)$val) : '0';
};
$toNumOrZero = function ($val) {
    $val = trim((string)$val);
    return ($val !== '' && is_numeric($val)) ? (string)(0 + $val) : '0';
};
$Status = $toIntOrZero($Status);
$Roll = $toIntOrZero($Roll);
$CatId = $toIntOrZero($CatId);
$CompId = $toIntOrZero($CompId);
$SubCompId = $toIntOrZero($SubCompId);
$UnderUser = $toIntOrZero($UnderUser);
$ReportingMgr = $toIntOrZero($ReportingMgr);
$MainBrEmp = $toIntOrZero($MainBrEmp);
$PettyAmount = $toIntOrZero($PettyAmount);
$cofofr = $toIntOrZero($cofofr);
$InternshipEmp = $toIntOrZero($InternshipEmp);
$EmpAppDashboard = $toIntOrZero($EmpAppDashboard);
$CashHandover = $toIntOrZero($CashHandover);
$BdmCheckpoint = $toIntOrZero($BdmCheckpoint);
$EmpScheme = $toIntOrZero($EmpScheme);
$EmpStatus = $toIntOrZero($EmpStatus);
$VendorExpSecOpt = $toIntOrZero($VendorExpSecOpt);
$MarkAttendance = $toIntOrZero($MarkAttendance);
$DisabledAttPhoto = $toIntOrZero($DisabledAttPhoto);
$SalaryType = $toIntOrZero($SalaryType);
$CreditSalaryStatus = $toIntOrZero($CreditSalaryStatus);
$NsoVedPay = $toIntOrZero($NsoVedPay);
$UnderByBdm = $toIntOrZero($UnderByBdm);
$IncrementPer = $toIntOrZero($IncrementPer);
// ApproveBy (text) and Increment (varchar, e.g. "No") must not be passed through $toIntOrZero — breaks NOT NULL / strict SQL.
$OtherEmp = $toIntOrZero($OtherEmp);
$MgrCheckpoint = $toIntOrZero($MgrCheckpoint);
$NomineePhone = $toIntOrZero($NomineePhone);
$PerDaySalary = $toNumOrZero($PerDaySalary);
$MonthlySalary = $toNumOrZero($MonthlySalary);
$ResignStatus = $toIntOrZero($ResignStatus);
$UnderByUser = $toIntOrZero($UnderByUser);
$Age = $toIntOrZero($Age);
$WorkingHrs = $toIntOrZero($WorkingHrs);
$ReferId = $toIntOrZero($ReferId);
$ywoRaw = isset($_POST['YearlyWeekOff']) ? trim((string)$_POST['YearlyWeekOff']) : '';
$mwoRaw = isset($_POST['MonthlyWeekOff']) ? trim((string)$_POST['MonthlyWeekOff']) : '';
$YearlyWeekOff = ($ywoRaw === '') ? '60' : $toIntOrZero($ywoRaw);
$MonthlyWeekOff = ($mwoRaw === '') ? '5' : $toIntOrZero($mwoRaw);

$WeekOffDay = addslashes(trim($_POST['WeekOffDay']));
$Grade = addslashes(trim($_POST['Grade']));
$Cl = addslashes(trim($_POST['Cl']));
$El = addslashes(trim($_POST['El']));

$OpenTime = addslashes(trim($_POST['OpenTime']));
$CloseTime = addslashes(trim($_POST['CloseTime']));

$OpenTime24  = date("H:i", strtotime($OpenTime));   // 14:30
$CloseTime24 = date("H:i", strtotime($CloseTime));  // 23:15


$StateId2 = addslashes($_POST['StateId2']);
$CityId2 = addslashes($_POST['CityId2']);
if ($StateId2 === '' || !is_numeric($StateId2)) {
    $StateId2 = '0';
}
if ($CityId2 === '' || !is_numeric($CityId2)) {
    $CityId2 = '0';
}
$Address2 = addslashes(trim($_POST['Address2']));
$Pincode2 = trim($_POST['Pincode2']);
$PayrollSeries = addslashes(trim($_POST['PayrollSeries']));
if ($PayrollSeries === '' || !is_numeric($PayrollSeries)) {
    $PayrollSeries = '0';
}

$Barcode = isset($_POST['Barcode']) ? addslashes(trim((string) $_POST['Barcode'])) : '';

$randno = rand(1,100);
$src = $_FILES['Photo']['tmp_name'];
$fnm = substr($_FILES["Photo"]["name"], 0,strrpos($_FILES["Photo"]["name"],'.')); 
$fnm = str_replace(" ","_",$fnm);
$ext = substr($_FILES["Photo"]["name"],strpos($_FILES["Photo"]["name"],"."));
$dest = __DIR__ . '/../uploads/'. $randno . "_".$fnm . $ext;
$imagepath =  $randno . "_".$fnm . $ext;
if(move_uploaded_file($src, $dest))
{
$Photo = $imagepath ;
} 
else{
	$Photo = $_POST['OldPhoto'];
}

$randno2 = rand(1,100);
$src2 = $_FILES['AadharCard']['tmp_name'];
$fnm2 = substr($_FILES["AadharCard"]["name"], 0,strrpos($_FILES["AadharCard"]["name"],'.')); 
$fnm2 = str_replace(" ","_",$fnm2);
$ext2 = substr($_FILES["AadharCard"]["name"],strpos($_FILES["AadharCard"]["name"],"."));
$dest2 = __DIR__ . '/../uploads/'. $randno2 . "_".$fnm2 . $ext2;
$imagepath2 =  $randno2 . "_".$fnm2 . $ext2;
if(move_uploaded_file($src2, $dest2))
{
$AadharCard = $imagepath2 ;
} 
else{
  $AadharCard = $_POST['OldAadharCard'];
}


$randno3 = rand(1,100);
$src3 = $_FILES['AadharCard2']['tmp_name'];
$fnm3 = substr($_FILES["AadharCard2"]["name"], 0,strrpos($_FILES["AadharCard2"]["name"],'.')); 
$fnm3 = str_replace(" ","_",$fnm3);
$ext3 = substr($_FILES["AadharCard2"]["name"],strpos($_FILES["AadharCard2"]["name"],"."));
$dest3 = __DIR__ . '/../uploads/'. $randno3 . "_".$fnm3 . $ext3;
$imagepath3 =  $randno3 . "_".$fnm3 . $ext3;
if(move_uploaded_file($src3, $dest3))
{
$AadharCard2 = $imagepath3 ;
} 
else{
  $AadharCard2 = $_POST['OldAadharCard2'];
}

$randno4 = rand(1,100);
$src4 = $_FILES['PanCard']['tmp_name'];
$fnm4 = substr($_FILES["PanCard"]["name"], 0,strrpos($_FILES["PanCard"]["name"],'.')); 
$fnm4 = str_replace(" ","_",$fnm4);
$ext4 = substr($_FILES["PanCard"]["name"],strpos($_FILES["PanCard"]["name"],"."));
$dest4 = __DIR__ . '/../uploads/'. $randno4 . "_".$fnm4 . $ext4;
$imagepath4 =  $randno4 . "_".$fnm4 . $ext4;
if(move_uploaded_file($src4, $dest4))
{
$PanCard = $imagepath4 ;
} 
else{
	$PanCard = $_POST['OldPanCard'];
}

$randno5 = rand(1,100);
$src5 = $_FILES['DeclarationPhoto']['tmp_name'];
$fnm5 = substr($_FILES["DeclarationPhoto"]["name"], 0,strrpos($_FILES["DeclarationPhoto"]["name"],'.')); 
$fnm5 = str_replace(" ","_",$fnm5);
$ext5 = substr($_FILES["DeclarationPhoto"]["name"],strpos($_FILES["DeclarationPhoto"]["name"],"."));
$dest5 = __DIR__ . '/../uploads/'. $randno5 . "_".$fnm5 . $ext5;
$imagepath5 =  $randno5 . "_".$fnm5 . $ext5;
if(move_uploaded_file($src5, $dest5))
{
$DeclarationPhoto = $imagepath5 ;
} 
else{
	$DeclarationPhoto = $_POST['OldDeclarationPhoto'];
}

$BankAcProof = isset($_POST['OldBankAcProof']) ? addslashes(trim($_POST['OldBankAcProof'])) : '';
if (!empty($_FILES['BankAcProof']['tmp_name']) && is_uploaded_file($_FILES['BankAcProof']['tmp_name'])) {
    $randno6 = rand(1,100);
    $fnm6 = substr($_FILES["BankAcProof"]["name"], 0, strrpos($_FILES["BankAcProof"]["name"], '.'));
    $fnm6 = str_replace(" ", "_", $fnm6);
    $ext6 = substr($_FILES["BankAcProof"]["name"], strpos($_FILES["BankAcProof"]["name"], "."));
    $dest6 = __DIR__ . '/../uploads/' . $randno6 . "_" . $fnm6 . $ext6;
    $imagepath6 = $randno6 . "_" . $fnm6 . $ext6;
    if (move_uploaded_file($_FILES['BankAcProof']['tmp_name'], $dest6)) {
        $BankAcProof = $imagepath6;
    }
}

$RefAadharCard = isset($_POST['OldRefAadharCard']) ? trim((string)$_POST['OldRefAadharCard']) : '';
if (tbl_users_has_column($conn, 'RefAadharCard') && !empty($_FILES['RefAadharCard']['tmp_name']) && is_uploaded_file($_FILES['RefAadharCard']['tmp_name'])) {
    $rn = rand(1, 100);
    $fnmR = substr($_FILES['RefAadharCard']['name'], 0, strrpos($_FILES['RefAadharCard']['name'], '.'));
    $fnmR = str_replace(' ', '_', $fnmR);
    $extR = substr($_FILES['RefAadharCard']['name'], strpos($_FILES['RefAadharCard']['name'], '.'));
    $destR = __DIR__ . '/../uploads/' . $rn . '_' . $fnmR . $extR;
    $pathR = $rn . '_' . $fnmR . $extR;
    if (move_uploaded_file($_FILES['RefAadharCard']['tmp_name'], $destR)) {
        $RefAadharCard = $pathR;
    }
}

$EducationCertificate = isset($_POST['OldEducationCertificate']) ? trim((string)$_POST['OldEducationCertificate']) : '';
if (tbl_users_has_column($conn, 'EducationCertificate') && !empty($_FILES['EducationCertificate']['tmp_name']) && is_uploaded_file($_FILES['EducationCertificate']['tmp_name'])) {
    $rn2 = rand(1, 100);
    $fnmE = substr($_FILES['EducationCertificate']['name'], 0, strrpos($_FILES['EducationCertificate']['name'], '.'));
    $fnmE = str_replace(' ', '_', $fnmE);
    $extE = substr($_FILES['EducationCertificate']['name'], strpos($_FILES['EducationCertificate']['name'], '.'));
    $destE = __DIR__ . '/../uploads/' . $rn2 . '_' . $fnmE . $extE;
    $pathE = $rn2 . '_' . $fnmE . $extE;
    if (move_uploaded_file($_FILES['EducationCertificate']['tmp_name'], $destE)) {
        $EducationCertificate = $pathE;
    }
}

$tblUsersOptionalSql = '';
if (tbl_users_has_column($conn, 'ReferRelation')) {
    $ReferRelationEsc = mysqli_real_escape_string($conn, trim($_POST['ReferRelation'] ?? ''));
    $tblUsersOptionalSql .= ",ReferRelation='$ReferRelationEsc'";
}
if (tbl_users_has_column($conn, 'RefAadharCard')) {
    $RefAadharCardEsc = mysqli_real_escape_string($conn, $RefAadharCard);
    $tblUsersOptionalSql .= ",RefAadharCard='$RefAadharCardEsc'";
}
if (tbl_users_has_column($conn, 'EducationCertificate')) {
    $EducationCertificateEsc = mysqli_real_escape_string($conn, $EducationCertificate);
    $tblUsersOptionalSql .= ",EducationCertificate='$EducationCertificateEsc'";
}

$paymentData = [];

for ($i = 1; $i <= 6; $i++) {
    $paymentData[$i] = [
        'FamilyName'   => addslashes(trim($_POST["FamilyName$i"] ?? '')),
        'FamilyMobile'  => addslashes(trim($_POST["FamilyMobile$i"] ?? '')),
        'EmpRelation'   => addslashes(trim($_POST["EmpRelation$i"] ?? '')),
        'FamilyDob'  => addslashes(trim($_POST["FamilyDob$i"] ?? '')),
        'FamilyResident'     => addslashes(trim($_POST["FamilyResident$i"] ?? '')),
        'FamilyCity'     => addslashes(trim($_POST["FamilyCity$i"] ?? '')),
        'FamilyState'     => addslashes(trim($_POST["FamilyState$i"] ?? '')),
    ];
}

$updateFields = [];

foreach ($paymentData as $i => $data) {
    $updateFields[] = "FamilyName$i='{$data['FamilyName']}'";
    $updateFields[] = "FamilyMobile$i='{$data['FamilyMobile']}'";
    $updateFields[] = "EmpRelation$i='{$data['EmpRelation']}'";
    $familyDobSql = ($data['FamilyDob'] !== '' && $data['FamilyDob'] !== '0000-00-00') ? "'" . $data['FamilyDob'] . "'" : "NULL";
    $updateFields[] = "FamilyDob$i=$familyDobSql";
    $updateFields[] = "FamilyResident$i='{$data['FamilyResident']}'";
    $updateFields[] = "FamilyCity$i='{$data['FamilyCity']}'";
    $updateFields[] = "FamilyState$i='{$data['FamilyState']}'";
}

$emp_appr_tm_level1 = isset($_POST['emp_appr_tm_level1']) ? addslashes(trim((string) $_POST['emp_appr_tm_level1'])) : '0';
if (!in_array($emp_appr_tm_level1, ['0', '1'], true)) {
    $emp_appr_tm_level1 = '0';
}
$emp_appr_state_head_l2 = isset($_POST['emp_appr_state_head_l2']) ? addslashes(trim((string) $_POST['emp_appr_state_head_l2'])) : '0';
if (!in_array($emp_appr_state_head_l2, ['0', '1'], true)) {
    $emp_appr_state_head_l2 = '0';
}
$emp_appr_finance = isset($_POST['emp_appr_finance']) ? addslashes(trim((string) $_POST['emp_appr_finance'])) : '0';
if (!in_array($emp_appr_finance, ['0', '1'], true)) {
    $emp_appr_finance = '0';
}
$emp_appr_hr = isset($_POST['emp_appr_hr']) ? addslashes(trim((string) $_POST['emp_appr_hr'])) : '0';
if (!in_array($emp_appr_hr, ['0', '1'], true)) {
    $emp_appr_hr = '0';
}
$updateFields[] = "emp_appr_tm_level1='$emp_appr_tm_level1'";
$updateFields[] = "emp_appr_state_head_l2='$emp_appr_state_head_l2'";
$updateFields[] = "emp_appr_finance='$emp_appr_finance'";
$updateFields[] = "emp_appr_hr='$emp_appr_hr'";

 $updateString = implode(', ', $updateFields);
 
/*$UnderFrId = addslashes(trim($_POST['UnderFrId'] ?? '0'));
$UnderFrId = ($UnderFrId === '' || $UnderFrId === null) ? 0 : $UnderFrId;*/
$ZoneId = 0;
/*$DivisionId = 0;
if ($UnderFrId > 0) {
    $sql55 = "SELECT ZoneId FROM tbl_users WHERE id='$UnderFrId'";
    $row55 = getRecord($sql55);
    if ($row55 && isset($row55['ZoneId'])) {
        $ZoneId = $row55['ZoneId'];
        $DivisionId = $row55['ZoneId'];
    }
}
if (isset($_POST['ZoneId']) && $_POST['ZoneId'] !== '' && $_POST['ZoneId'] !== 'all') {
    $DivisionId = addslashes(trim($_POST['ZoneId']));
}*/

// Defaults for NOT NULL columns and optional POST vars (form may not send all)
if (empty($CountryId)) $CountryId = 1;
if (empty($StateId)) $StateId = 1;
if (empty($CityId)) $CityId = 1;
if (!isset($CatId) || $CatId === '') $CatId = '0';
if (!isset($Options2)) $Options2 = '0';
if (!isset($ExpCatId)) $ExpCatId = '0';
if (!isset($vedfranchiseCheck)) $vedfranchiseCheck = '0';
if (!isset($nsovedfranchiseCheck)) $nsovedfranchiseCheck = '0';
if (!isset($DisabledAttPhoto)) $DisabledAttPhoto = '0';
if (!isset($CreditSalaryStatus)) $CreditSalaryStatus = '0';
if (!isset($DeclarationPhoto)) $DeclarationPhoto = '';
if (!isset($DeclarationPdf)) $DeclarationPdf = '';
if (!isset($BankAcProof)) $BankAcProof = '';
if (!isset($NomineePhone)) $NomineePhone = '0';
if (!isset($IncrementPer)) $IncrementPer = '0';
if (!isset($UnderByBdm)) $UnderByBdm = '0';
if (!isset($NsoVedPay)) $NsoVedPay = '0';
if (!isset($ReferId)) $ReferId = '0';
if (!isset($CompId)) $CompId = '0';
if (!isset($SubCompId)) $SubCompId = '0';
if (!isset($ResignStatus)) $ResignStatus = '0';
if (!isset($MgrCheckpoint)) $MgrCheckpoint = '0';
if (!isset($InternshipEmp)) $InternshipEmp = '0';
if (!isset($EmpAppDashboard)) $EmpAppDashboard = '0';
if (!isset($CashHandover)) $CashHandover = '0';
if (!isset($BdmCheckpoint)) $BdmCheckpoint = '0';
if (!isset($EsicNo)) $EsicNo = '';
if (!isset($Pincode)) $Pincode = '';
if (!isset($GstNo)) $GstNo = '';
if (!isset($Details)) $Details = '';
if (!isset($BranchId)) $BranchId = '';
if (!isset($FatherPhone)) $FatherPhone = '';
if (!isset($BloodGroup)) $BloodGroup = '';
if (!isset($EmailId2)) $EmailId2 = '';
if (!isset($PerDaySalary)) $PerDaySalary = '0';
if (!isset($ResignDate)) $ResignDate = '';
if (!isset($ResignComment)) $ResignComment = '';
if (!isset($NomineeName)) $NomineeName = '';
if (!isset($NomineeRelation)) $NomineeRelation = '';
if (!isset($NomineeAadharNo)) $NomineeAadharNo = '';
if (!isset($OpenTime)) $OpenTime = '';
if (!isset($CloseTime)) $CloseTime = '';
if (empty($OpenTime)) $OpenTime24 = null; else $OpenTime24 = date("H:i", strtotime($OpenTime));
if (empty($CloseTime)) $CloseTime24 = null; else $CloseTime24 = date("H:i", strtotime($CloseTime));

$ModifiedDate = $CreatedDate;
$modified_time = date('Y-m-d H:i:s');

$AnniversaryDateSql = ($AnniversaryDate !== '' && $AnniversaryDate !== '0000-00-00') ? "'" . $AnniversaryDate . "'" : "NULL";
$ReJoinDateSql = ($ReJoinDate !== '' && $ReJoinDate !== '0000-00-00') ? "'" . $ReJoinDate . "'" : "NULL";
$ResignDateSql = ($ResignDate !== '' && $ResignDate !== '0000-00-00') ? "'" . $ResignDate . "'" : "NULL";
$DobSql = ($Dob !== '' && $Dob !== '0000-00-00') ? "'" . $Dob . "'" : "NULL";
$JoinDateSql = ($JoinDate !== '' && $JoinDate !== '0000-00-00') ? "'" . $JoinDate . "'" : "NULL";

$fromFieldEmpRequest = isset($_POST['EmpAddRequest']) && (string) $_POST['EmpAddRequest'] === '1';
$EmpAddRequestVal = '0';

if ($fromFieldEmpRequest && ($id === '' || $id === null)) {
    // New employee from field portal: inactive until admin approves
    $Status = '0';
    $EmpAddRequestVal = '1';
} elseif ($fromFieldEmpRequest && $id !== '' && (string) $id !== '') {
    // Field portal edit: keep approved+active employees from being reset to pending
    $rowPrev = getRecord("SELECT tu.Status, COALESCE(tu2.EmpAddRequest,0) AS EmpAddRequest FROM tbl_users tu LEFT JOIN tbl_users2 tu2 ON tu2.UserId = tu.id WHERE tu.id='" . $conn->real_escape_string((string) $id) . "'");
    $prevEmpReq = isset($rowPrev['EmpAddRequest']) ? (int) $rowPrev['EmpAddRequest'] : 0;
    $prevSt = isset($rowPrev['Status']) ? (int) $rowPrev['Status'] : 0;
    $alreadyApproved = ($prevEmpReq === 0 && $prevSt === 1);
    if ($alreadyApproved) {
        $Status = '1';
        $EmpAddRequestVal = '0';
    } else {
        $Status = '0';
        $EmpAddRequestVal = '1';
    }
} elseif ($id !== '' && (string) $id !== '') {
    if ((int) $Status === 1) {
        $EmpAddRequestVal = '0';
    } else {
        $rowPrev = getRecord("SELECT COALESCE(tu2.EmpAddRequest,0) AS EmpAddRequest FROM tbl_users tu LEFT JOIN tbl_users2 tu2 ON tu2.UserId = tu.id WHERE tu.id='" . $conn->real_escape_string((string) $id) . "'");
        $EmpAddRequestVal = (isset($rowPrev['EmpAddRequest']) && $rowPrev['EmpAddRequest'] !== null && $rowPrev['EmpAddRequest'] !== '') ? (string) (int) $rowPrev['EmpAddRequest'] : '0';
    }
}

$tempDir = __DIR__ . '/../barcodes/'; 

if($id == ''){
    try {
        // Begin transaction
        $conn->begin_transaction();
        
        // Check if phone already exists
         $sql2 = "SELECT * FROM tbl_users WHERE Phone='$Phone' AND Roll NOT IN(1,5,55,9,22,23,63)";
        $rncnt2 = getRow($sql2);
        if($rncnt2 > 0){
            $conn->rollback();
            echo "PHONE_EXISTS";
            exit;
        }
        
        // Prepare new data for logging
        $new_data = array(
            'Fname' => $Fname,
            'Mname' => $Mname,
            'Lname' => $Lname,
            'Phone' => $Phone,
            'EmailId' => $EmailId,
            'Roll' => $Roll,
            'Status' => $Status,
            'Designation' => $Designation,
            'JoinDate' => $JoinDate
        );
        
        $OpenTime24Val = (!empty($OpenTime) && strtotime($OpenTime)) ? "'".date("H:i", strtotime($OpenTime))."'" : "NULL";
$CloseTime24Val = (!empty($CloseTime) && strtotime($CloseTime)) ? "'".date("H:i", strtotime($CloseTime))."'" : "NULL";

 $sql = "INSERT INTO tbl_users SET 
PayrollSeries='$PayrollSeries',StateId2='$StateId2',CityId2='$CityId2',Address2='$Address2',Pincode2='$Pincode2',AadharCard='$AadharCard',AadharCard2='$AadharCard2',PanCard='$PanCard',PumpMgr='$PumpMgr',UnderByPumpMgr='$UnderByPumpMgr',Age='$Age',Prefix='$Prefix',ShopName='$ShopName',CustomerId='$CustomerId',Gender='$Gender',cofofr='$cofofr',vedSubzones='$vedSubzones',nsovedSubzones='$nsovedSubzones',DisabledAttPhoto='$DisabledAttPhoto',vedfranchiseCheck='$vedfranchiseCheck',nsovedfranchiseCheck='$nsovedfranchiseCheck',vedzones='$vedzones',nsovedzones='$nsovedzones',cpzones='$cpzones',AssignFranchiseNsoVedExp='$AssignFranchiseNsoVedExp',TotalHours='$TotalHours',OpenTime='$OpenTime',CloseTime='$CloseTime',OpenTime24=$OpenTime24Val,CloseTime24=$CloseTime24Val,WorkingHrs='$WorkingHrs',CashHandover='$CashHandover',InternshipEmp='$InternshipEmp',EmpAppDashboard='$EmpAppDashboard',AssignFranchiseBdm='$AssignFranchiseBdm',BdmCheckpoint='$BdmCheckpoint',EsicNo='$EsicNo',EmpScheme='$EmpScheme',EmpStatus='$EmpStatus',VendorExpSecOpt='$VendorExpSecOpt',MarkAttendance='$MarkAttendance',PettyCash='$PettyCash',PettyAmount='$PettyAmount',ReferId='$ReferId',IncrementPer='$IncrementPer',Increment='$Increment',AnniversaryDate=$AnniversaryDateSql,UnderByBdm='$UnderByBdm',ApproveBy='$ApproveBy',ReJoinDate=$ReJoinDateSql,YearlyWeekOff='$YearlyWeekOff',MonthlyWeekOff='$MonthlyWeekOff',NsoVedPay='$NsoVedPay',AssignFranchiseVedExp='$AssignFranchiseVedExp',AssignFranchiseAttendance='$AssignFranchiseAttendance',Education='$Education',UanNo='$UanNo',ReferName='$ReferName',ReferCode='$ReferCode',NoticePeriod='$NoticePeriod',OtherEmp='$OtherEmp',MgrCheckpoint='$MgrCheckpoint',DeclarationPhoto='$DeclarationPhoto',ZoneId='$DivisionId',MonthlySalary='$MonthlySalary',DeclarationPdf='$DeclarationPdf',NomineeName='$NomineeName',NomineeRelation='$NomineeRelation',NomineePhone='$NomineePhone',NomineeAadharNo='$NomineeAadharNo',RefPhone='$RefPhone',RefPhone2='$RefPhone2',RefEmailId='$RefEmailId'".$tblUsersOptionalSql.",zone='$zone',CocoFranchiseAccess='$CocoFranchiseAccess',SalaryType='$SalaryType',CreditSalaryStatus='$CreditSalaryStatus',
ModifiedBy='$user_id',ModifiedDate='$ModifiedDate',modified_time='$modified_time',UserType=0,SurveyDetails=0,SchemeId=0,CustType=0,BoreDia='',KycStatus=0,ExeId=0,UnderFr=0,BillSoftFrId=0,PkgId=0,PkgAmt=0,PkgDate='$CreatedDate',Prime=0,OwnFranchise=0,IdStatus=0,push_flag=0,delete_flag=0,ExpApproval=0,DeliveryPerson=0,TypeOfVendor=0,SubZoneId='$SubZoneId',logincnt=0,PayPeriod=0,ModelType=0,PayAccess=0,MainZoneId=0,ExpYears=0,ExpMonths=0,PumpType=0,
Fname='$Fname',Mname='$Mname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Status='$Status',Photo='$Photo',ho_emp='$ho_emp',Roll='$Roll',CreatedDate='$CreatedDate',CreatedBy='$user_id',GstNo='$GstNo',Details='$Details',CatId='$CatId',PanNo='$PanNo',Options2='$Options2',CompId='$CompId',SubCompId='$SubCompId',BranchId='$BranchId',FatherPhone='$FatherPhone',Designation='$Designation',Dob=$DobSql,AadharNo='$AadharNo',BloodGroup='$BloodGroup',JoinDate=$JoinDateSql,EmailId2='$EmailId2',PerDaySalary='$PerDaySalary',AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',UpiNo='$UpiNo',BankAcProof='$BankAcProof',UnderUser='$UnderUser',ReportingMgr='$ReportingMgr',ResignStatus='$ResignStatus',ResignDate=$ResignDateSql,ResignComment='$ResignComment',UnderFrId='$UnderFrId',UnderFrIds='$UnderFrId',ExpCatId='$ExpCatId',MainBrEmp='$MainBrEmp',UnderByUser='$UnderByUser',$updateString";
        
        if (!$conn->query($sql)) {
            throw new Exception("Error inserting employee: " . $conn->error);
        }
        $EmpId = mysqli_insert_id($conn);

        if (trim((string) $CustomerId) === '') {
            $CustomerId = 'MH' . $EmpId;
            if (!$conn->query("UPDATE tbl_users SET CustomerId='" . $conn->real_escape_string($CustomerId) . "' WHERE id='" . (int) $EmpId . "'")) {
                throw new Exception("Error setting CustomerId: " . $conn->error);
            }
        }

        // Insert week off day (+ EmpAddRequest lives on tbl_users2)
         $sql = "INSERT INTO tbl_users2 (UserId, WeekOffDay,cpzones,cpsubzones,cpfranchise,Grade,Cl,El,EmployeeShiftId,EmpAddRequest)
                VALUES ('$EmpId', '$WeekOffDay','$cpzones','$cpsubzones','$cpfranchise','$Grade','$Cl','$El','$EmployeeShiftId','$EmpAddRequestVal')
                ON DUPLICATE KEY UPDATE 
                WeekOffDay='$WeekOffDay',cpsubzones='$cpsubzones',cpzones='$cpzones',cpfranchise='$cpfranchise',Grade='$Grade',Cl='$Cl',El='$El',EmployeeShiftId='$EmployeeShiftId',EmpAddRequest='$EmpAddRequestVal'";
        
        if (!$conn->query($sql)) {
            throw new Exception("Error inserting week off day: " . $conn->error);
        }
      
        // Insert bank details
        $sql2 = "INSERT INTO tbl_bank_details SET AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',Status='1',CreatedBy='$user_id',CreatedDate='$CreatedDate',ModifiedBy='$user_id',ModifiedDate='$CreatedDate',userid='$EmpId',type=1";
        if (!$conn->query($sql2)) {
            throw new Exception("Error inserting bank details: " . $conn->error);
        }
        
        // Log bank details creation
        if (!empty($AccountNo)) {
            logEmployeeAction($EmpId, 'BANK_UPDATE', "Bank details created (A/C: $AccountNo, Bank: $BankName)", null, array('AccountNo' => $AccountNo, 'BankName' => $BankName, 'IfscCode' => $IfscCode));
        }

        // Handle file uploads
        if (isset($_FILES['Files']) && !empty($_FILES['Files']['name'][0])) {
            $desired_dir = __DIR__ . "/../employee_files/" . $EmpId . "/";
            
            // Ensure base folder exists
            if (!is_dir(__DIR__ . "/../employee_files/")) {
                mkdir(__DIR__ . "/../employee_files/", 0777, true);
            }
            
            // Ensure employee folder exists
            if (!is_dir($desired_dir)) {
                mkdir($desired_dir, 0777, true);
            }
            
            $uploaded_files = array();
            foreach ($_FILES['Files']['tmp_name'] as $key => $tmp_name) {
                $file_name = $_FILES['Files']['name'][$key];
                $file_size = $_FILES['Files']['size'][$key];
                $file_tmp  = $_FILES['Files']['tmp_name'][$key];
                
                if (!empty($file_name) && $file_size > 0) {
                    $query = "INSERT INTO tbl_user_files SET UserId='$EmpId', Files='$file_name', FileName='$file_name'";
                    
                    $target_path = $desired_dir . $file_name;
                    
                    // Move file
                    if (!file_exists($target_path)) {
                        move_uploaded_file($file_tmp, $target_path);
                    } else {
                        $new_file = $desired_dir . time() . "_" . $file_name;
                        move_uploaded_file($file_tmp, $new_file);
                    }
                    
                    if (!$conn->query($query)) {
                        throw new Exception("Error uploading file: " . $conn->error);
                    }
                    $uploaded_files[] = $file_name;
                }
            }
            
            // Log file upload
            if (!empty($uploaded_files)) {
                $log_message = "Files uploaded: " . implode(", ", $uploaded_files);
                logEmployeeAction($EmpId, 'FILE_UPLOAD', $log_message, null, array('Files' => $uploaded_files));
            }
        }



        // Handle Files2 uploads
        if (isset($_FILES['Files2']) && !empty($_FILES['Files2']['name'][0])) {
            $desired_dir = __DIR__ . "/../employee_files2/" . $EmpId . "/";
            
            // Ensure base folder exists
            if (!is_dir(__DIR__ . "/../employee_files2/")) {
                mkdir(__DIR__ . "/../employee_files2/", 0777, true);
            }
            
            // Ensure employee folder exists
            if (!is_dir($desired_dir)) {
                mkdir($desired_dir, 0777, true);
            }
            
            $uploaded_files2 = array();
            foreach ($_FILES['Files2']['tmp_name'] as $key => $tmp_name) {
                $file_name = $_FILES['Files2']['name'][$key];
                $file_size = $_FILES['Files2']['size'][$key];
                $file_tmp  = $_FILES['Files2']['tmp_name'][$key];
                
                if (!empty($file_name) && $file_size > 0) {
                    $query = "INSERT INTO tbl_user_files2 SET UserId='$EmpId', Files='$file_name', FileName='$file_name'";
                    
                    $target_path = $desired_dir . $file_name;
                    
                    if (!file_exists($target_path)) {
                        move_uploaded_file($file_tmp, $target_path);
                    } else {
                        $new_file = $desired_dir . time() . "_" . $file_name;
                        move_uploaded_file($file_tmp, $new_file);
                    }
                    
                    if (!$conn->query($query)) {
                        throw new Exception("Error uploading file2: " . $conn->error);
                    }
                    $uploaded_files2[] = $file_name;
                }
            }
            
            // Log file upload
            if (!empty($uploaded_files2)) {
                $log_message = "Files2 uploaded: " . implode(", ", $uploaded_files2);
                logEmployeeAction($EmpId, 'FILE_UPLOAD', $log_message, null, array('Files' => $uploaded_files2));
            }
        }






        // Insert customer address
        $AreaId = isset($_POST['AreaId']) ? addslashes(trim($_POST['AreaId'])) : '';
        if ($AreaId === '' || !is_numeric($AreaId)) {
            $AreaId = '0';
        }
        $sql3 = "INSERT INTO customer_address SET UserId='$EmpId',Fname='$Fname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',AreaId='$AreaId',Address='$Address',Pincode='$Pincode',Status='1',CreatedDate='$CreatedDate',ModifiedDate=0";
        if (!$conn->query($sql3)) {
            throw new Exception("Error inserting customer address: " . $conn->error);
        }
        
        // Generate QR Code
        /*$filename = $EmpId.".png";
        $codeContents = $Phone;
        QRcode::png($codeContents, $tempDir.''.$filename, QR_ECLEVEL_L, 5);
        $Barcode = $filename;*/
        
        // Log employee creation
        $new_data['id'] = $EmpId;
        $new_data['CustomerId'] = $CustomerId;
        $full_name = trim("$Fname $Mname $Lname");
        $log_message = "Employee created: $full_name (Phone: $Phone, Roll: $Roll)";
           
        logEmployeeAction($EmpId, 'CREATE', $log_message, null, $new_data);
  
        // HO Employee: save state access (tbl_employee_state_access)
        if (!empty($ho_emp) && isset($_POST['state_ids']) && is_array($_POST['state_ids'])) {
            $conn->query("DELETE FROM tbl_employee_state_access WHERE employee_id='" . $conn->real_escape_string($EmpId) . "'");
            $created_at = date('Y-m-d H:i:s');
            foreach ($_POST['state_ids'] as $sid) {
                $sid = (int)$sid;
                if ($sid > 0) {
                    $conn->query("INSERT INTO tbl_employee_state_access (employee_id, state_id, created_at) VALUES ('" . $conn->real_escape_string($EmpId) . "','" . $conn->real_escape_string($sid) . "','" . $conn->real_escape_string($created_at) . "')");
                }
            }
        }
        
        // Commit transaction
        $conn->commit();
        echo "1";

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        error_log("Error creating employee: " . $e->getMessage());
        echo "ERR: " . $e->getMessage();
    }
} else {
    try {
        // Begin transaction
        $conn->begin_transaction();
        
        // Get old data before update for logging
        $sql_old = "SELECT * FROM tbl_users WHERE id='$id'";
        $old_record = getRecord($sql_old);
        $old_data = $old_record ? $old_record : null;
        
        // Generate QR Code
        /*$filename = $id.".png";
        $codeContents = $Phone;
        QRcode::png($codeContents, $tempDir.''.$filename, QR_ECLEVEL_L, 5);
        $Barcode = $filename;*/

        // Build UPDATE query
        $sql = "UPDATE tbl_users SET PayrollSeries='$PayrollSeries',StateId2='$StateId2',CityId2='$CityId2',Address2='$Address2',Pincode2='$Pincode2',AadharCard='$AadharCard',AadharCard2='$AadharCard2',PanCard='$PanCard',PumpMgr='$PumpMgr',UnderByPumpMgr='$UnderByPumpMgr',Age='$Age',Prefix='$Prefix',ShopName='$ShopName',SubZoneId='$SubZoneId',CustomerId='$CustomerId',Gender='$Gender',cofofr='$cofofr',cpzones='$cpzones',AssignFranchiseNsoVedExp='$AssignFranchiseNsoVedExp',TotalHours='$TotalHours',OpenTime='$OpenTime',CloseTime='$CloseTime',OpenTime24='$OpenTime24',CloseTime24='$CloseTime24',WorkingHrs='$WorkingHrs',InternshipEmp='$InternshipEmp',AssignFranchiseBdm='$AssignFranchiseBdm',BdmCheckpoint='$BdmCheckpoint',EsicNo='$EsicNo',EmpScheme='$EmpScheme',ReferId='$ReferId',IncrementPer='$IncrementPer',Increment='$Increment',AnniversaryDate=$AnniversaryDateSql,UnderByBdm='$UnderByBdm',ApproveBy='$ApproveBy',ReJoinDate=$ReJoinDateSql,YearlyWeekOff='$YearlyWeekOff',MonthlyWeekOff='$MonthlyWeekOff',NsoVedPay='$NsoVedPay',AssignFranchiseVedExp='$AssignFranchiseVedExp',AssignFranchiseAttendance='$AssignFranchiseAttendance',Education='$Education',UanNo='$UanNo',ReferName='$ReferName',ReferCode='$ReferCode',NoticePeriod='$NoticePeriod',OtherEmp='$OtherEmp',MgrCheckpoint='$MgrCheckpoint',DeclarationPhoto='$DeclarationPhoto',ZoneId='$DivisionId',MonthlySalary='$MonthlySalary',DeclarationPdf='$DeclarationPdf',NomineeName='$NomineeName',NomineeRelation='$NomineeRelation',NomineePhone='$NomineePhone',NomineeAadharNo='$NomineeAadharNo',RefPhone='$RefPhone',RefPhone2='$RefPhone2',RefEmailId='$RefEmailId'".$tblUsersOptionalSql.",zone='$zone',CocoFranchiseAccess='$CocoFranchiseAccess',SalaryType='$SalaryType',CreditSalaryStatus='$CreditSalaryStatus',Barcode='$Barcode',Fname='$Fname',Mname='$Mname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',Password='$Password',Phone2='$Phone2',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',Address='$Address',Pincode='$Pincode',Status='$Status',Photo='$Photo',Roll='$Roll',ModifiedDate='$CreatedDate',ModifiedBy='$user_id',GstNo='$GstNo',Details='$Details',CatId='$CatId',PanNo='$PanNo',CompId='$CompId',BranchId='$BranchId',FatherPhone='$FatherPhone',Designation='$Designation',Dob=$DobSql,AadharNo='$AadharNo',BloodGroup='$BloodGroup',JoinDate=$JoinDateSql,EmailId2='$EmailId2',PerDaySalary='$PerDaySalary',AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',UpiNo='$UpiNo',BankAcProof='$BankAcProof',UnderUser='$UnderUser',ReportingMgr='$ReportingMgr',ResignStatus='$ResignStatus',ResignDate=$ResignDateSql,ResignComment='$ResignComment',UnderFrId='$UnderFrId',UnderFrIds='$UnderFrId',ExpCatId='$ExpCatId',MainBrEmp='$MainBrEmp',UnderByUser='$UnderByUser',$updateString";
        
        
            $sql.=",PettyCash='$PettyCash',PettyAmount='$PettyAmount',Options2='$Options2'";
        
$sql.=",vedSubzones='$vedSubzones',nsovedSubzones='$nsovedSubzones',DisabledAttPhoto='$DisabledAttPhoto',vedfranchiseCheck='$vedfranchiseCheck',nsovedfranchiseCheck='$nsovedfranchiseCheck',vedzones='$vedzones',nsovedzones='$nsovedzones',CashHandover='$CashHandover',EmpAppDashboard='$EmpAppDashboard',EmpStatus='$EmpStatus',VendorExpSecOpt='$VendorExpSecOpt',MarkAttendance='$MarkAttendance',ho_emp='$ho_emp'";

        $sql.=" WHERE id='$id'";
        
        if (!$conn->query($sql)) {
            throw new Exception("Error updating employee: " . $conn->error);
        }

        // HO Employee: update state access (delete existing, insert selected)
        if (!empty($ho_emp) && isset($_POST['state_ids']) && is_array($_POST['state_ids'])) {
            $conn->query("DELETE FROM tbl_employee_state_access WHERE employee_id='" . $conn->real_escape_string($id) . "'");
            $created_at = date('Y-m-d H:i:s');
            foreach ($_POST['state_ids'] as $sid) {
                $sid = (int)$sid;
                if ($sid > 0) {
                    $conn->query("INSERT INTO tbl_employee_state_access (employee_id, state_id, created_at) VALUES ('" . $conn->real_escape_string($id) . "','" . $conn->real_escape_string($sid) . "','" . $conn->real_escape_string($created_at) . "')");
                }
            }
        }

                
        // Update week off day (+ EmpAddRequest on tbl_users2)
         $sql = "INSERT INTO tbl_users2 (UserId, WeekOffDay,cpzones,cpsubzones,cpfranchise,Grade,Cl,El,EmployeeShiftId,EmpAddRequest)
                VALUES ('$id', '$WeekOffDay','$cpzones','$cpsubzones','$cpfranchise','$Grade','$Cl','$El','$EmployeeShiftId','$EmpAddRequestVal')
                ON DUPLICATE KEY UPDATE 
                WeekOffDay='$WeekOffDay',cpsubzones='$cpsubzones',cpzones='$cpzones',cpfranchise='$cpfranchise',Grade='$Grade',Cl='$Cl',El='$El',EmployeeShiftId='$EmployeeShiftId',EmpAddRequest='$EmpAddRequestVal'";
        if (!$conn->query($sql)) {
            throw new Exception("Error updating week off day: " . $conn->error);
        }
        
        // Update customer address
        $AreaId = isset($_POST['AreaId']) ? addslashes(trim($_POST['AreaId'])) : '';
        if ($AreaId === '' || !is_numeric($AreaId)) {
            $AreaId = '0';
        }
        $sql3 = "UPDATE customer_address SET Fname='$Fname',Lname='$Lname',Phone='$Phone',EmailId='$EmailId',CountryId='$CountryId',StateId='$StateId',CityId='$CityId',AreaId='$AreaId',Address='$Address',Pincode='$Pincode',Status='1',CreatedDate='$CreatedDate' WHERE UserId='$id'";
        if (!$conn->query($sql3)) {
            throw new Exception("Error updating customer address: " . $conn->error);
        }

        // Handle file uploads for update
        if (isset($_FILES['Files']) && !empty($_FILES['Files']['name'][0])) {
            $EmpId = $id;  
            $desired_dir = __DIR__ . "/../employee_files/" . $EmpId . "/";
            
            // Ensure base folder exists
            if (!is_dir(__DIR__ . "/../employee_files/")) {
                mkdir(__DIR__ . "/../employee_files/", 0777, true);
            }
            
            // Ensure employee folder exists
            if (!is_dir($desired_dir)) {
                mkdir($desired_dir, 0777, true);
            }
            
            $uploaded_files = array();
            foreach ($_FILES['Files']['tmp_name'] as $key => $tmp_name) {
                //echo $_FILES['Files']['name'][$key];exit();
                $file_name = $_FILES['Files']['name'][$key];
                $file_tmp  = $_FILES['Files']['tmp_name'][$key];
                $file_size = $_FILES['Files']['size'][$key];
                
                if (!empty($file_name) && $file_size > 0) {
                   $query = "INSERT INTO tbl_user_files SET UserId='$EmpId', Files='$file_name', FileName='$file_name'";
                    
                    $target_path = $desired_dir . $file_name;
                    
                    // Move file
                    if (!file_exists($target_path)) {
                        move_uploaded_file($file_tmp, $target_path);
                    } else {
                        $new_file = $desired_dir . time() . "_" . $file_name;
                        move_uploaded_file($file_tmp, $new_file);
                    }
                    
                    if (!$conn->query($query)) {
                        throw new Exception("Error uploading file: " . $conn->error);
                    }
                    $uploaded_files[] = $file_name;
                }
            }
            
            // Log file upload
            if (!empty($uploaded_files)) {
                $log_message = "Files uploaded: " . implode(", ", $uploaded_files);
                logEmployeeAction($EmpId, 'FILE_UPLOAD', $log_message, null, array('Files' => $uploaded_files));
            }
        }



        // Handle Files2 uploads for update
        if (isset($_FILES['Files2']) && !empty($_FILES['Files2']['name'][0])) {
            $EmpId = $id;  
            $desired_dir = __DIR__ . "/../employee_files2/" . $EmpId . "/";
            
            // Ensure base folder exists
            if (!is_dir(__DIR__ . "/../employee_files2/")) {
                mkdir(__DIR__ . "/../employee_files2/", 0777, true);
            }
            
            // Ensure employee folder exists
            if (!is_dir($desired_dir)) {
                mkdir($desired_dir, 0777, true);
            }
            
            $uploaded_files2 = array();
            foreach ($_FILES['Files2']['tmp_name'] as $key => $tmp_name) {
                $file_name = $_FILES['Files2']['name'][$key];
                $file_tmp  = $_FILES['Files2']['tmp_name'][$key];
                $file_size = $_FILES['Files2']['size'][$key];
                
                if (!empty($file_name) && $file_size > 0) {
                    $query = "INSERT INTO tbl_user_files2 SET UserId='$EmpId', Files='$file_name', FileName='$file_name'";
                    
                    $target_path = $desired_dir . $file_name;
                    
                    // Move file
                    if (!file_exists($target_path)) {
                        move_uploaded_file($file_tmp, $target_path);
                    } else {
                        $new_file = $desired_dir . time() . "_" . $file_name;
                        move_uploaded_file($file_tmp, $new_file);
                    }
                    
                    if (!$conn->query($query)) {
                        throw new Exception("Error uploading file2: " . $conn->error);
                    }
                    $uploaded_files2[] = $file_name;
                }
            }
            
            // Log file upload
            if (!empty($uploaded_files2)) {
                $log_message = "Files2 uploaded: " . implode(", ", $uploaded_files2);
                logEmployeeAction($EmpId, 'FILE_UPLOAD', $log_message, null, array('Files' => $uploaded_files2));
            }
        }


        // Handle bank details update/insert
        $sql3 = "SELECT * FROM tbl_bank_details WHERE AccountNo='$AccountNo' AND IfscCode='$IfscCode' AND type=1 AND userid='$id'";
        $rncnt3 = getRow($sql3);
        $old_bank_data = null;
        if($rncnt3 > 0){
            $old_bank_record = getRecord($sql3);
            $old_bank_data = $old_bank_record ? $old_bank_record : null;
            
            $sql2 = "UPDATE tbl_bank_details SET AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',Status='1',ModifiedBy='$user_id',ModifiedDate='$CreatedDate' WHERE userid='$id' AND type=1";
            if (!$conn->query($sql2)) {
                throw new Exception("Error updating bank details: " . $conn->error);
            }
            
            // Log bank update
            if (!empty($AccountNo) && $old_bank_data) {
                logEmployeeAction($id, 'BANK_UPDATE', "Bank details updated (A/C: $AccountNo, Bank: $BankName)", $old_bank_data, array('AccountNo' => $AccountNo, 'BankName' => $BankName, 'IfscCode' => $IfscCode));
            }
        }
        else{
            $sql2 = "INSERT INTO tbl_bank_details SET AccountName='$AccountName',BankName='$BankName',AccountNo='$AccountNo',IfscCode='$IfscCode',Branch='$Branch',Status='1',CreatedBy='$user_id',CreatedDate='$CreatedDate',ModifiedBy='$user_id',ModifiedDate='$CreatedDate',userid='$id',type=1";
            if (!$conn->query($sql2)) {
                throw new Exception("Error inserting bank details: " . $conn->error);
            }
            
            // Log bank creation
            if (!empty($AccountNo)) {
                logEmployeeAction($id, 'BANK_UPDATE', "Bank details created (A/C: $AccountNo, Bank: $BankName)", null, array('AccountNo' => $AccountNo, 'BankName' => $BankName, 'IfscCode' => $IfscCode));
            }
        }
        
        // Get new data after update for logging
        $sql_new = "SELECT * FROM tbl_users WHERE id='$id'";
        $new_record = getRecord($sql_new);
        $new_data = $new_record ? $new_record : null;
        
        // Log employee update with old and new data
        if ($old_data && $new_data) {
            $full_name = trim("$Fname $Mname $Lname");
            $status_change = "";
            if (isset($old_data['Status']) && isset($new_data['Status']) && $old_data['Status'] != $new_data['Status']) {
                $status_change = " (Status: " . ($old_data['Status'] == 1 ? 'Active' : 'Inactive') . " → " . ($new_data['Status'] == 1 ? 'Active' : 'Inactive') . ")";
                logEmployeeAction($id, 'STATUS', "Employee status changed: $full_name (Phone: $Phone)" . $status_change, array('Status' => $old_data['Status']), array('Status' => $new_data['Status']));
            }
            
            $log_message = "Employee updated: $full_name (Phone: $Phone, Roll: $Roll)";
            logEmployeeAction($id, 'UPDATE', $log_message, $old_data, $new_data);
        }
        
        // Commit transaction
        $conn->commit();
        echo "1";

    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        error_log("Error updating employee: " . $e->getMessage());
        echo "ERR: " . $e->getMessage();
    }
}
}

if($_POST['action'] == 'deletePhoto'){
    try {
        $id = $_POST['id'];
        $Photo = $_POST['Photo'];
        
        // Get old data for logging
        $sql_old = "SELECT * FROM tbl_users WHERE id='$id'";
        $old_record = getRecord($sql_old);
        
        $q = "UPDATE tbl_users SET Photo='' WHERE id=$id";
        if (!$conn->query($q)) {
            throw new Exception("Error deleting photo: " . $conn->error);
        }
        
        // Log the change
        $new_data = $old_record;
        $new_data['Photo'] = '';
        if ($old_record) {
            $full_name = trim($old_record['Fname'] . " " . $old_record['Mname'] . " " . $old_record['Lname']);
            logEmployeeAction($id, 'FILE_UPLOAD', "Photo deleted for employee: $full_name (ID: $id)", $old_record, $new_data);
        }
        
        echo "File Deleted Successfully";
    } catch (Exception $e) {
        error_log("Error deleting photo: " . $e->getMessage());
        echo "Error: " . $e->getMessage();
    }
}

if($_POST['action'] == 'getUserDetails'){
$id = $_POST['id'];
$sql = "SELECT tu.*,tu2.Fname AS AgentName FROM tbl_users tu LEFT JOIN tbl_users tu2 ON tu.UnderUser=tu2.id WHERE tu.id='$id'";
$row = getRecord($sql);
echo json_encode($row);
}

if($_POST['action'] == 'getUserDetails2'){
$CellNo = $_POST['CellNo'];
$sql = "SELECT tu.*,tu2.Fname AS AgentName FROM tbl_users tu LEFT JOIN tbl_users tu2 ON tu.UnderUser=tu2.id WHERE tu.Phone='$CellNo'";
$row = getRecord($sql);
echo json_encode($row);
}

if($_POST['action'] == 'getReferDetails'){
$ReferCode = $_POST['ReferCode'];
$sql = "SELECT id,Fname,Phone,Phone2,EmailId FROM tbl_users WHERE CustomerId='$ReferCode'";
$row = getRecord($sql);
echo json_encode(array('id'=>$row['id'],'Fname'=>$row['Fname'],'Phone'=>$row['Phone'],'Phone2'=>$row['Phone2'],'EmailId'=>$row['EmailId']));
}


if($_POST['action'] == 'getEmpDetails'){
    $id = $_POST['id'];
    $sql = "SELECT tu.id,tu.Fname,tu.CustomerId,tu.MonthlySalary,tu.Phone,tu.JoinDate,tut.Name AS Designation,td.Name AS Department,tu.UanNo,tu.EsicNo FROM tbl_users tu 
            LEFT JOIN tbl_user_type tut ON tut.id=tu.Roll 
            LEFT JOIN tbl_departments td ON td.id=tu.Designation WHERE tu.id='$id'";
    $row = getRecord($sql);
    echo json_encode($row); 
}

if ($_POST['action'] == 'calAttendance') {
    $UserId = intval($_POST['UserId']);
    $month  = intval($_POST['month']);
    $year   = intval($_POST['year']);
    
    // Calculate first and last day of the month
    $startDate = date("Y-m-01", strtotime("$year-$month-01"));
    $endDate   = date("Y-m-t", strtotime("$year-$month-01"));

    // Total days in selected month
    $totalDays = date("t", strtotime("$year-$month-01"));
    
    $sql2 = "SELECT MainBrEmp FROM tbl_users WHERE id='$UserId'";
    $row2 = getRecord($sql2);
    $MainBrEmp = intval($row2['MainBrEmp']);

    // Get total present days
    $sqlPresent = "SELECT COUNT(*) as present 
                   FROM tbl_attendance 
                   WHERE CreatedDate >= '$startDate' 
                     AND CreatedDate <= '$endDate' 
                     AND UserId = '$UserId' 
                     AND Type = 2";
    $rowPresent = getRecord($sqlPresent);
    $totalPresent = $rowPresent['present'];

    // Calculate absent days
    $totalAbsent = $totalDays - $totalPresent;
    
    $sql2 = "SELECT COUNT(*) AS LeaveReq FROM `tbl_leave_request` WHERE FromDate>='$startDate' AND ToDate<='$endDate' AND HrStatus=1 AND UserId='$UserId'";
    $row2 = getRecord($sql2);
    
    $sql3 = "SELECT COUNT(*) AS WeekOff FROM tbl_week_off_punch WHERE punch_date>='$startDate' AND punch_date<='$endDate' AND user_id='$UserId'";
    $row3 = getRecord($sql3);
    
    $sql4 = "SELECT IFNULL(SUM(AdvanceSalary), 0) AS AdvanceSalary FROM `tbl_advance_salary` WHERE HrStatus=1 AND AdvanceDate>='$startDate' AND AdvanceDate<='$endDate' AND UserId='$UserId'";
    $row4 = getRecord($sql4);
    // Prepare response
    $response = [
        "total_days"    => $totalDays,
        "total_present" => $totalPresent,
        "total_absent"  => $totalAbsent,
        "total_leavs"   => $row2['LeaveReq'],
        "total_weekoff"   => $row3['WeekOff'],
        "total_advance"   => $row4['AdvanceSalary']
    ];

    echo json_encode($response);
}

if($_POST['action'] == 'checkExistingSlip'){
    $UserId = $_POST['UserId'];
    $month = $_POST['month'];
    $year = $_POST['year'];

    $sql = "SELECT id FROM tbl_salary_slip WHERE UserId='$UserId' AND Month='$month' AND Year='$year'";
    $rncnt = getRow($sql);
    
    if($rncnt > 0){
        $row = getRecord($sql);
        echo $row['id'];
    } else {
        echo 0;
    }
    exit;
}
?>