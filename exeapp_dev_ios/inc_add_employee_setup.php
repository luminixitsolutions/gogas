<?php
/**
 * Data + URLs for add-employee.php (keeps the view file short).
 */
require_once __DIR__ . '/inc_employee_app_bootstrap.php';
ios_employee_require_user(false);
$user_id = (int) ($_SESSION['User']['id'] ?? 0);
$refresh = getRecord("SELECT * FROM tbl_users WHERE id='" . $conn->real_escape_string((string) $user_id) . "'");
if (!empty($refresh)) {
    $_SESSION['User'] = $refresh;
    $user_id = (int) ($_SESSION['User']['id'] ?? 0);
}
$MainPage = 'Employee';
$Page = 'Add-Employee';
$PageName = (isset($_GET['id']) && $_GET['id'] !== '') ? 'Edit employee' : 'Add employee';
$pageval = '';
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
        header('Location: home.php');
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

if (!function_exists('ua_tbl_users_has_column')) {
    function ua_tbl_users_has_column($conn, $name)
    {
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
}
$ua_has_refer_relation = ua_tbl_users_has_column($conn, 'ReferRelation');
$ua_has_ref_aadhar = ua_tbl_users_has_column($conn, 'RefAadharCard');
$ua_has_edu_cert = ua_tbl_users_has_column($conn, 'EducationCertificate');

$uaDefaults = array(
    'ReferId' => '', 'Prefix' => '', 'Fname' => '', 'Mname' => '', 'Lname' => '', 'ShopName' => '', 'CustomerId' => '', 'EmailId' => '', 'Phone' => '', 'Phone2' => '', 'Password' => '', 'JoinDate' => '', 'Dob' => '', 'Age' => '', 'Gender' => '', 'AnniversaryDate' => '', 'ZoneId' => '', 'SubZoneId' => '', 'PayrollSeries' => '', 'MainBrEmp' => '0', 'ReportingMgr' => '0', 'UnderUser' => '', 'PumpMgr' => '0', 'UnderByPumpMgr' => '', 'Designation' => '', 'Roll' => '', 'CompId' => '0', 'SubCompId' => '', 'Photo' => '', 'StateId' => '', 'CityId' => '', 'Pincode' => '', 'Address' => '', 'StateId2' => '', 'CityId2' => '', 'Pincode2' => '', 'Address2' => '', 'AadharNo' => '', 'AadharOtp' => '', 'PanNo' => '', 'AadharCard' => '', 'AadharCard2' => '', 'PanCard' => '', 'SalaryType' => '2', 'MonthlySalary' => '', 'YearlyWeekOff' => '', 'MonthlyWeekOff' => '',     'PettyCash' => 'No', 'PettyAmount' => '', 'Status' => '0', 'emp_appr_tm_level1' => '', 'emp_appr_state_head_l2' => '', 'emp_appr_finance' => '', 'emp_appr_hr' => '', 'OpenTime' => '', 'CloseTime' => '', 'TotalHours' => '', 'WorkingHrs' => '', 'AccountNo' => '', 'IfscCode' => '', 'AccountName' => '', 'BankName' => '', 'Branch' => '', 'UpiNo' => '', 'BankAcProof' => '', 'WeekOffDay' => '',
);
$row7 = $row7 + $uaDefaults;

$uaAjaxBase = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/ajax_files/';
$uaEmployeeAjax = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/') . '/ajax_employee.php';
