<?php
session_start();
include_once 'config.php';
include_once 'auth.php';
$MainPage = "Dashboard";
$Page = "Dashboard";
$user_id = $_SESSION['Admin']['id'];
list($dashZoneIds, $dashSubZoneIds) = getLoggedUserDivisionAccess($user_id);
$dashScopeTu = getDivisionScopeWhereSql($dashZoneIds, $dashSubZoneIds, 'tu.ZoneId', 'tu.SubZoneId');
$dashScopeUsers = getDivisionScopeWhereSql($dashZoneIds, $dashSubZoneIds, 'ZoneId', 'SubZoneId');
// GET parameters
$uid  = $_GET['user_id'] ?? '';
$lat  = $_GET['lat'] ?? '';
$long = $_GET['lng'] ?? '';

/* ==============================
   USER FETCH LOGIC (single query)
============================== */

$fetchUserId = ($uid !== '') ? $uid : $user_id;
$row77 = array();
if ($fetchUserId !== '') {
    $sqlUser = "SELECT * FROM tbl_users WHERE id='" . $conn->real_escape_string((string)$fetchUserId) . "' LIMIT 1";
    $row77 = getRecord($sqlUser);
    if (!empty($row77)) {
        $_SESSION['Admin'] = $row77;
    }
}
$Roll = isset($row77['Roll']) ? $row77['Roll'] : '';
$UserCat = isset($row77['CatId']) ? $row77['CatId'] : '';
$optSource = !empty($row77['Options2']) ? $row77['Options2'] : $row77['Options'];
$Options = array();
foreach (explode(',', (string)$optSource) as $op) {
    $op = trim($op);
    if ($op !== '') {
        $Options[] = $op;
    }
}

/** Fast COUNT(*) — avoid getRow(SELECT 1...) which transfers every matching row to PHP. */
function dash_count($conn, $sql) {
    $res = @$conn->query($sql);
    if (!$res || !($row = $res->fetch_assoc())) {
        return 0;
    }
    return (int)($row['c'] ?? 0);
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - Dashboard</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="" />
    <?php include_once 'header_script.php'; ?>
</head>

<body>
    
    <div id="pageLoader">
    <div class="loader-box">
        <!-- ✅ Put your own logo here -->
        <img src="logo.jpeg" class="loader-img" alt="Loading...">
    </div>
</div>
    <style type="text/css">
        .mr_5 {
            margin-right: 3rem !important;
        }

        h6,
        .h6 {
            font-size: 12px;
        }
    </style>
    
    <style>
.dashboard-card {
    
  background: #fff;
  border-radius: 10px;
  box-shadow: 0 4px 6px rgba(0,0,0,0.1);
  transition: transform 0.2s, box-shadow 0.2s;
  text-decoration: none;
  display: block;
}
.dashboard-card:hover {
  transform: translateY(-3px);
  box-shadow: 0 8px 16px rgba(0,0,0,0.2);
}
.dashboard-card .card-body {
  padding: 20px;
}
.dashboard-card h6 {
  color: #333;
  font-weight: 600;
  margin-bottom: 5px;
}
.dashboard-card .count {
  font-size: 24px;
  font-weight: bold;
  color: #016bb5;
}
.dash-section {
  background: linear-gradient(145deg, #f8fafc 0%, #fff 100%);
  border-radius: 12px;
  padding: 1rem 1.25rem;
  margin-bottom: 1.5rem;
  border: 1px solid #e2e8f0;
  box-shadow: 0 1px 3px rgba(0,0,0,0.06);
}
.dash-section-title {
  font-size: 0.75rem;
  font-weight: 700;
  text-transform: uppercase;
  letter-spacing: 0.05em;
  color: #64748b;
  margin-bottom: 0.75rem;
  padding-bottom: 0.35rem;
  border-bottom: 2px solid #016bb5;
  display: inline-block;
}
.dashboard-card.card-pending .count { color: #f59e0b; }
.dashboard-card.card-approve .count { color: #059669; }
.dashboard-card.card-reject .count { color: #dc2626; }
.dashboard-card.card-info .count { color: #016bb5; }
.dash-total-row { background: linear-gradient(135deg, #016bb5 0%, #0c4a6e 100%); color: #fff; border-radius: 10px; padding: 1rem; margin-bottom: 1rem; }
.dash-total-row .count { color: #fff !important; font-size: 1.5rem; }
.dash-total-row a { color: #fff; text-decoration: none; }
.dash-total-row h6 { color: rgba(255,255,255,0.95); margin-bottom: 0.25rem; }

/* Page alignment: remove right-side white border, full width */
html, body { overflow-x: hidden; width: 100%; max-width: 100vw; margin: 0; padding: 0; box-sizing: border-box; }
body .layout-wrapper.layout-without-sidenav { width: 100%; max-width: 100%; }
body .layout-wrapper.layout-without-sidenav .layout-inner,
body .layout-wrapper.layout-without-sidenav .layout-container,
body .layout-wrapper.layout-without-sidenav .layout-content { width: 100% !important; max-width: 100% !important; min-width: 0; flex: 1 1 100%; }
body .layout-wrapper.layout-without-sidenav .container-fluid.flex-grow-1.container-p-y { width: 100%; max-width: 100%; box-sizing: border-box; }
body .layout-wrapper.layout-without-sidenav .dashboard-sections { width: 100%; max-width: 100%; box-sizing: border-box; }

/* ✅ FULL PAGE LOADER */
/* ✅ FULL PAGE LOADER */
#pageLoader{
    position: fixed;
    width: 100%;
    height: 100%;

    /* ✅ BACKGROUND COLOR ADDED */
    background: linear-gradient(135deg, #016bb5, #016bb5);

    z-index: 999999;
    top: 0;
    left: 0;
    display: flex;
    align-items: center;
    justify-content: center;
}

/* Loader box */
.loader-box{
    text-align: center;
}

/* Loader image */
.loader-img{
    width: 90px;
    height: auto;
    margin-bottom: 12px;
    background: #ffffff;
    padding: 12px;
    border-radius: 12px;
}

/* Loading text */
.loader-text{
    font-weight: 600;
    font-size: 15px;
    color: #ffffff;
    letter-spacing: 1px;
}


</style>
    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

            <?php include_once 'top_header.php';
            include_once 'sidebar.php'; ?>


            <div class="layout-container">




                <div class="layout-content">
                    <div class="container-fluid flex-grow-1 container-p-y">
                        <div class="text-muted small mt-0 mb-4 d-block breadcrumb">
                        </div>

                        <div class="row mb-2">
                            <div class="col-12">
                                <h5 class="mb-0"><?php echo $Roll == 1 ? 'Admin ' : ''; ?>Dashboard</h5>
                                <p class="text-muted small mb-0">Overview based on your access</p>
                            </div>
                        </div>

                        <?php if($Roll != 1 && (in_array("17", $Options) || in_array("18", $Options) || in_array("28", $Options) || in_array("47", $Options) || in_array("48", $Options))){ ?>
                            <?php include 'inc-nso-dashboard.php'; ?>
                        <?php } ?>

                        <div class="dashboard-sections">
                        <?php
                        $show_masters  = in_array("131", $Options) || in_array("132", $Options) || in_array("133", $Options) || in_array("134", $Options) || in_array("135", $Options) || in_array("136", $Options) || in_array("137", $Options) || in_array("138", $Options) || in_array("139", $Options) || in_array("52", $Options) || in_array("53", $Options) || in_array("145", $Options) || in_array("146", $Options);
                        $show_assets   = in_array("130", $Options);
                        $show_outlets = in_array("54", $Options) || in_array("55", $Options) || in_array("144", $Options) || in_array("172", $Options) || in_array("176", $Options) || in_array("178", $Options);
                        $show_people  = in_array("56", $Options) || in_array("57", $Options) || in_array("59", $Options) || in_array("115", $Options) || in_array("141", $Options) || in_array("142", $Options) || in_array("143", $Options) || in_array("170", $Options) || in_array("114", $Options) || in_array("173", $Options) || in_array("174", $Options);
                        $show_pending = in_array("4", $Options) || in_array("5", $Options) || in_array("8", $Options);
                        $show_cashbook = in_array("19", $Options) || in_array("87", $Options) || in_array("168", $Options) || in_array("147", $Options) || in_array("150", $Options) || in_array("151", $Options);
                        $show_hr_resign = in_array("64", $Options);
                        $show_hr_advance = in_array("65", $Options);
                        $show_hr_att = in_array("66", $Options);
                        $show_hr_leave = in_array("67", $Options);
                        $show_fin_expense = in_array("160", $Options) || in_array("4", $Options) || in_array("89", $Options);
                        $show_fin_petty = in_array("161", $Options) || in_array("5", $Options) || in_array("90", $Options);
                        $show_state_att = in_array("154", $Options);
                        $show_state_leave = in_array("155", $Options);
                        $show_state_advance = in_array("156", $Options);
                        $show_state_resign = in_array("157", $Options);
                        $show_state_expense = in_array("158", $Options);
                        $show_state_petty = in_array("159", $Options);
                        $show_approved_att = in_array("93", $Options);
                        $today_dt = date('Y-m-d');
                        $dashZoneList = getList("SELECT id, Name FROM tbl_zone WHERE Status=1" . buildZoneDropdownSqlWhere($dashZoneIds) . " ORDER BY Name");
                        $dashAttByZone = array();
                        $dashEmpByZone = array();
                        if (!empty($dashZoneList) && (in_array("56", $Options) || in_array("115", $Options))) {
                            $tdEsc = $conn->real_escape_string($today_dt);
                            $qAttZones = @$conn->query("SELECT tu.ZoneId, COUNT(DISTINCT ta.UserId) AS c FROM tbl_attendance ta INNER JOIN tbl_users tu ON tu.id=ta.PumpId WHERE ta.CreatedDate='$tdEsc' AND ta.attendance_type='CHECK_IN'" . $dashScopeTu . " GROUP BY tu.ZoneId");
                            if ($qAttZones) {
                                while ($zr = $qAttZones->fetch_assoc()) {
                                    $dashAttByZone[(int)($zr['ZoneId'] ?? 0)] = (int)$zr['c'];
                                }
                            }
                            $qEmpZones = @$conn->query("SELECT ZoneId, COUNT(*) AS c FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1" . $dashScopeUsers . " GROUP BY ZoneId");
                            if ($qEmpZones) {
                                while ($zr = $qEmpZones->fetch_assoc()) {
                                    $dashEmpByZone[(int)($zr['ZoneId'] ?? 0)] = (int)$zr['c'];
                                }
                            }
                        }
                        $has_any_widget = $show_masters || $show_assets || $show_outlets || $show_people || $show_pending || $show_cashbook || $show_hr_resign || $show_hr_advance || $show_hr_att || $show_hr_leave || $show_fin_expense || $show_fin_petty || $show_state_att || $show_state_leave || $show_state_advance || $show_state_resign || $show_state_expense || $show_state_petty || $show_approved_att;
                        ?>

                        <?php if($show_masters){ ?>
                        <div class="dash-section">
                            <div class="dash-section-title">Setup &amp; Masters</div>
                            <div class="row">
                                <?php if(in_array("131", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="country.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Country</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_country WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("132", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="state.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">State</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_state WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("133", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="city.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">City</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_city WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("135", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="departments.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Departments</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_departments WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("134", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="user-type.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Designations</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_user_type WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("136", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="employee-shift.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Employee Shift</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_employee_shift WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("137", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="payroll-series.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Payroll Series</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_payroll_series WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("138", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="company.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Company</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_company WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("139", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="sub-company.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Sub Company</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_sub_company WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("52", $Options) || in_array("145", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="zones.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Divisions</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_zone WHERE 1"); ?></div></div></div></a></div><?php } ?>
                                <?php if(in_array("53", $Options) || in_array("146", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="sub-zones.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Sub Divisions</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_sub_zone WHERE 1"); ?></div></div></div></a></div><?php } ?>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if($show_outlets){ ?>
                        <div class="dash-section">
                            <div class="dash-section-title">Pumps</div>
                            <div class="row">
                            <?php if(in_array("54", $Options) || in_array("55", $Options) || in_array("144", $Options) || in_array("172", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="view-customers.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Pumps</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users tu WHERE tu.pump_office=1 AND tu.Roll=5" . $dashScopeTu); ?></div></div></div></a></div><?php } ?>
                            <?php if(in_array("176", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="view-offices.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Offices</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users tu WHERE tu.pump_office=0 AND tu.Roll=5" . $dashScopeTu); ?></div></div></div></a></div><?php } ?>
                            <?php if(in_array("178", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="view-plants.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Plants</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users tu WHERE (tu.pump_office=2 OR (tu.Roll=7 AND (tu.pump_office IS NULL OR tu.pump_office=2)))" . $dashScopeTu); ?></div></div></div></a></div><?php } ?>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if($show_people){ ?>
                        <div class="dash-section">
                            <div class="dash-section-title">People &amp; Attendance</div>
                            <div class="row">
                            <?php if(in_array("56", $Options) || in_array("115", $Options)){ ?>
                            <div class="col-6 col-md-4 col-lg-2 mb-2">
                                <a href="today-attendance.php?from=<?php echo $today_dt; ?>&to=<?php echo $today_dt; ?>" class="dashboard-card card-info">
                                    <div class="card mb-0"><div class="card-body py-3">
                                        <h6 class="mb-0">Today Attendance</h6>
                                        <div class="count"><?php echo dash_count($conn, "SELECT COUNT(DISTINCT ta.UserId) AS c FROM tbl_attendance ta INNER JOIN tbl_users tu ON tu.id=ta.PumpId WHERE ta.CreatedDate='" . $conn->real_escape_string($today_dt) . "' AND ta.attendance_type='CHECK_IN'" . $dashScopeTu); ?></div>
                                    </div></div>
                                </a>
                            </div>
                            <?php } ?>
                            <?php if(in_array("56", $Options)){?>
                            <div class="col-6 col-md-4 col-lg-2 mb-2"><a href="view-employee.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Employees</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0 AND Status=1" . $dashScopeUsers); ?></div></div></div></a></div>
                            <div class="col-6 col-md-4 col-lg-2 mb-2"><a href="other-employee.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Other Employees</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=1 AND Status=1"); ?></div></div></div></a></div>
                            <?php } ?>
                            <?php if(in_array("142", $Options) && !in_array("56", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="other-employee.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Other Employees</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=1 AND Status=1"); ?></div></div></div></a></div><?php } ?>
                            <?php if(in_array("143", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="internship-employee.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Internship Employees</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND Status=1 AND InternshipEmp=1"); ?></div></div></div></a></div><?php } ?>
                           
                            <?php if(in_array("141", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="view-inactive-employee.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Inactive Employees</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND Status=0"); ?></div></div></div></a></div><?php } ?>
                            <?php if(in_array("173", $Options) || in_array("174", $Options)){ ?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="view-ho-employee.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">HO Employees</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users WHERE ho_emp=1 AND Roll NOT IN(1,5,55,9,22,23,63,3)"); ?></div></div></div></a></div><?php } ?>
                            <?php if(in_array("57", $Options)){?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="view-vendors.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Vendors</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users WHERE Roll=3"); ?></div></div></div></a></div><?php } ?>
                            <?php if(in_array("59", $Options)){?><div class="col-6 col-md-4 col-lg-2 mb-2"><a href="view-freelancer.php" class="dashboard-card card-info"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Freelancer / Partner</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_users WHERE Roll IN(9,22,23)"); ?></div></div></div></a></div><?php } ?>
                            </div>
                            <?php if ((in_array("56", $Options) || in_array("115", $Options)) && !empty($dashZoneList)) { ?>
                            <div class="row mt-2">
                                <div class="col-12">
                                    <span class="small font-weight-bold text-muted d-block mb-2">Today by division</span>
                                    <div class="table-responsive">
                                        <table class="table table-sm table-bordered mb-0">
                                            <thead class="thead-light"><tr><th>Division</th><th>Today attendance</th><th>Active employees</th></tr></thead>
                                            <tbody>
                                            <?php foreach ($dashZoneList as $dz) {
                                                $zid = (int)$dz['id'];
                                                $ac = isset($dashAttByZone[$zid]) ? $dashAttByZone[$zid] : 0;
                                                $ec = isset($dashEmpByZone[$zid]) ? $dashEmpByZone[$zid] : 0;
                                            ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($dz['Name'], ENT_QUOTES, 'UTF-8'); ?></td>
                                                <td><?php echo $ac; ?></td>
                                                <td><?php echo $ec; ?></td>
                                            </tr>
                                            <?php } ?>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                            <?php } ?>
                        </div>
                        <?php } ?>

                        <?php
                        $show_hr_group = $show_hr_resign || $show_hr_att || $show_hr_leave;
                        $show_fin_group = $show_hr_advance || $show_fin_expense || $show_fin_petty || $show_pending || $show_approved_att;
                        $show_state_group = $show_state_att || $show_state_leave || $show_state_advance || $show_state_resign || $show_state_expense || $show_state_petty;
                        $adv_from = date('Y-m-01'); $adv_to = date('Y-m-t');
                        $lv_from = date('Y-m-01'); $lv_to = date('Y-m-t');
                        ?>

                        <?php if($show_hr_group){ ?>
                        <div class="dash-section">
                            <div class="dash-section-title">HR Request</div>
                            <div class="row">
                                <?php if($show_hr_resign){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Resignation Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="hr-pending-resign-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_resign_request te WHERE te.ManagerStatus='1' AND te.UserId!=0 AND te.HrStatus=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-approve-resign-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_resign_request te WHERE te.UserId!=0 AND te.HrStatus=1"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-reject-resign-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_resign_request te WHERE te.UserId!=0 AND te.HrStatus=2"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_hr_att){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Attendance Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="hr-pending-attendance-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_attendance_request te WHERE te.ManagerStatus='1' AND te.HrStatus=0 AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-approve-attendance-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_attendance_request te WHERE te.UserId!=0 AND te.HrStatus=1"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-reject-attendance-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_attendance_request te WHERE te.UserId!=0 AND te.HrStatus=2"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_hr_leave){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Leave Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="hr-pending-leave-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_leave_request te WHERE te.ManagerStatus='1' AND te.UserId!=0 AND te.HrStatus=0 AND ((te.FromDate BETWEEN '$lv_from' AND '$lv_to') OR (te.ToDate BETWEEN '$lv_from' AND '$lv_to'))"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-approve-leave-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_leave_request te WHERE te.UserId!=0 AND te.HrStatus=1"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-reject-leave-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_leave_request te WHERE te.UserId!=0 AND te.HrStatus=2"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if($show_fin_group){ ?>
                        <div class="dash-section">
                            <div class="dash-section-title">Finance Request</div>
                            <div class="row">
                                <?php if($show_hr_advance){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Advance Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="hr-pending-advance-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_advance_salary te WHERE te.ManagerStatus='1' AND te.UserId!=0 AND te.HrStatus=0 AND te.AdvanceDate>='$adv_from' AND te.AdvanceDate<='$adv_to'"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-approve-advance-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_advance_salary te WHERE te.UserId!=0 AND te.HrStatus=1"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-reject-advance-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_advance_salary te WHERE te.UserId!=0 AND te.HrStatus=2"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_fin_expense){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Expense Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="all-pending-expenses.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_expense_request te WHERE te.AdminStatus=0 AND te.ManagerStatus != 2"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="all-approve-expenses.php?FromDate=<?php echo $today_dt; ?>&ToDate=<?php echo $today_dt; ?>&Search=Search" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_expense_request te WHERE te.AdminStatus=1"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="hr-reject-expense-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_expense_request te WHERE te.AdminStatus=2"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_fin_petty){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Petty Cash Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="all-pending-pretty-cash-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_prettycash_request te WHERE te.UserId != 0 AND (te.ManagerStatus='0' OR te.AdminStatus=0 OR te.AccStatus=0) AND te.ManagerStatus != '2' AND te.AccStatus != '2' AND te.AdminStatus != 2"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="all-approve-pretty-cash-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_prettycash_request te WHERE te.UserId!=0 AND te.AdminStatus=1 AND te.AccStatus=1"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="ho-reject-pretty-cash-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_prettycash_request te WHERE te.UserId!=0 AND (te.AdminStatus=2 OR te.AccStatus=2)"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if(in_array("8", $Options) || in_array("93", $Options)){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Attendance Request (Admin)</span>
                                    <div class="row">
                                        <?php if(in_array("8", $Options)){ ?><div class="col-4 mb-2"><a href="all-pending-attendance-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_attendance_request te WHERE te.ManagerStatus='0' AND te.UserId!=0"); ?></div></div></div></a></div><?php } ?>
                                        <?php if(in_array("93", $Options)){ ?><div class="col-4 mb-2"><a href="all-approve-attendance-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_attendance_request te WHERE te.UserId!=0 AND te.HrStatus=1"); ?></div></div></div></a></div><?php } ?>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if($show_state_group){ ?>
                        <div class="dash-section">
                            <div class="dash-section-title">State Head Request</div>
                            <div class="row">
                                <?php if($show_state_att){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Attendance Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="manager-pending-attendance-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_attendance_request te WHERE te.ManagerStatus='0' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-approve-attendance-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_attendance_request te WHERE te.ManagerStatus='1' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-reject-attendance-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_attendance_request te WHERE te.ManagerStatus='2' AND te.UserId!=0"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_state_leave){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Leave Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="manager-pending-leave-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_leave_request te WHERE te.ManagerStatus='0' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-approve-leave-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_leave_request te WHERE te.ManagerStatus='1' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-reject-leave-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_leave_request te WHERE te.ManagerStatus='2' AND te.UserId!=0"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_state_advance){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Advance Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="manager-pending-advance-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_advance_salary te WHERE te.ManagerStatus='0' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-approve-advance-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_advance_salary te WHERE te.ManagerStatus='1' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-reject-advance-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_advance_salary te WHERE te.ManagerStatus='2' AND te.UserId!=0"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_state_resign){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Resignation Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="manager-pending-resign-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_resign_request te WHERE te.ManagerStatus='0' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-approve-resign-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_resign_request te WHERE te.ManagerStatus='1' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-reject-resign-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_resign_request te WHERE te.ManagerStatus='2' AND te.UserId!=0"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_state_expense){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Expense Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="manager-pending-expense-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_expense_request te WHERE te.ManagerStatus='0' AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-approve-expense-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_expense_request te WHERE te.ManagerStatus=1 AND te.UserId!=0"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-reject-expense-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_expense_request te WHERE te.ManagerStatus='2' AND te.UserId!=0"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                                <?php if($show_state_petty){ ?>
                                <div class="col-6 mb-3">
                                    <span class="small font-weight-bold text-muted d-block mb-1">Petty Cash Request</span>
                                    <div class="row">
                                        <div class="col-4 mb-2"><a href="manager-pending-pretty-cash-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_prettycash_request te WHERE te.UserId!=0 AND te.ManagerStatus='0'"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-approve-pretty-cash-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_prettycash_request te WHERE te.UserId!=0 AND te.ManagerStatus='1'"); ?></div></div></div></a></div>
                                        <div class="col-4 mb-2"><a href="manager-reject-pretty-cash-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-2"><h6 class="mb-0 small">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_prettycash_request te WHERE te.UserId!=0 AND te.ManagerStatus='2'"); ?></div></div></div></a></div>
                                    </div>
                                </div>
                                <?php } ?>
                            </div>
                        </div>
                        <?php } ?>

                        <?php
                        $tot_pending = 0;
                        $tot_approve = 0;
                        $tot_reject = 0;
                        $rqSum = @$conn->query("SELECT
                            (SELECT COUNT(*) FROM tbl_expense_request WHERE AdminStatus=0 AND ManagerStatus != 2) AS e,
                            (SELECT COUNT(*) FROM tbl_prettycash_request WHERE UserId!=0 AND (ManagerStatus='0' OR AdminStatus=0 OR AccStatus=0) AND ManagerStatus != '2' AND AccStatus != '2' AND AdminStatus != 2) AS p,
                            (SELECT COUNT(*) FROM tbl_attendance_request WHERE ManagerStatus='0' AND UserId!=0) AS a,
                            (SELECT COUNT(*) FROM tbl_leave_request WHERE ManagerStatus='1' AND UserId!=0 AND HrStatus=0) AS l,
                            (SELECT COUNT(*) FROM tbl_resign_request WHERE ManagerStatus='1' AND UserId!=0 AND HrStatus=0) AS r");
                        if ($rqSum && ($rs = $rqSum->fetch_assoc())) {
                            $tot_pending = (int)$rs['e'] + (int)$rs['p'] + (int)$rs['a'] + (int)$rs['l'] + (int)$rs['r'];
                        }
                        $rqApp = @$conn->query("SELECT
                            (SELECT COUNT(*) FROM tbl_expense_request WHERE AdminStatus=1) AS e,
                            (SELECT COUNT(*) FROM tbl_prettycash_request WHERE UserId!=0 AND AdminStatus=1 AND AccStatus=1) AS p,
                            (SELECT COUNT(*) FROM tbl_attendance_request WHERE UserId!=0 AND HrStatus=1) AS a,
                            (SELECT COUNT(*) FROM tbl_leave_request WHERE UserId!=0 AND HrStatus=1) AS l,
                            (SELECT COUNT(*) FROM tbl_resign_request WHERE UserId!=0 AND HrStatus=1) AS r");
                        if ($rqApp && ($rs = $rqApp->fetch_assoc())) {
                            $tot_approve = (int)$rs['e'] + (int)$rs['p'] + (int)$rs['a'] + (int)$rs['l'] + (int)$rs['r'];
                        }
                        $rqRej = @$conn->query("SELECT
                            (SELECT COUNT(*) FROM tbl_expense_request WHERE AdminStatus=2) AS e,
                            (SELECT COUNT(*) FROM tbl_prettycash_request WHERE UserId!=0 AND (AdminStatus=2 OR AccStatus=2)) AS p,
                            (SELECT COUNT(*) FROM tbl_attendance_request WHERE UserId!=0 AND HrStatus=2) AS a,
                            (SELECT COUNT(*) FROM tbl_leave_request WHERE UserId!=0 AND HrStatus=2) AS l,
                            (SELECT COUNT(*) FROM tbl_resign_request WHERE UserId!=0 AND HrStatus=2) AS r");
                        if ($rqRej && ($rs = $rqRej->fetch_assoc())) {
                            $tot_reject = (int)$rs['e'] + (int)$rs['p'] + (int)$rs['a'] + (int)$rs['l'] + (int)$rs['r'];
                        }
                        if($show_hr_resign || $show_hr_leave || $show_fin_expense || $show_fin_petty || $show_pending || $show_hr_att || $show_state_att || $show_state_leave || $show_state_advance || $show_state_resign || $show_state_expense || $show_state_petty){ ?>
                        <div class="dash-section">
                            <div class="dash-section-title">Total Requests Summary</div>
                            <div class="row">
                            <div class="col-md-4 mb-2"><div class="dash-total-row"><a href="javascript:"><h6 class="mb-0">Total Pending</h6><div class="count"><?php echo $tot_pending; ?></div><small>Expense / Petty Cash / Attendance / Leave / Resignation</small></a></div></div>
                            <div class="col-md-4 mb-2"><div class="dash-total-row"><a href="javascript:"><h6 class="mb-0">Total Approved</h6><div class="count"><?php echo $tot_approve; ?></div><small>Expense / Petty Cash / Attendance / Leave / Resignation</small></a></div></div>
                            <div class="col-md-4 mb-2"><div class="dash-total-row"><a href="javascript:"><h6 class="mb-0">Total Rejected</h6><div class="count"><?php echo $tot_reject; ?></div><small>Expense / Petty Cash / Attendance / Leave / Resignation</small></a></div></div>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if($show_cashbook){ ?>
                        <div class="dash-section">
                            <div class="dash-section-title">Cash Book Requests</div>
                            <div class="row">
                            <div class="col-6 col-md-4 col-lg-2 mb-2"><a href="pending-cash-book-request.php" class="dashboard-card card-pending"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Pending</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_cash_book tcb WHERE tcb.ApproveStatus=0"); ?></div></div></div></a></div>
                            <div class="col-6 col-md-4 col-lg-2 mb-2"><a href="approve-cash-book-request.php" class="dashboard-card card-approve"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Approved</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_cash_book tcb WHERE tcb.ApproveStatus=1"); ?></div></div></div></a></div>
                            <div class="col-6 col-md-4 col-lg-2 mb-2"><a href="reject-cash-book-request.php" class="dashboard-card card-reject"><div class="card mb-0"><div class="card-body py-3"><h6 class="mb-0">Rejected</h6><div class="count"><?php echo dash_count($conn, "SELECT COUNT(*) AS c FROM tbl_cash_book tcb WHERE tcb.ApproveStatus=2"); ?></div></div></div></a></div>
                            </div>
                        </div>
                        <?php } ?>

                        <?php if(!$has_any_widget && $Roll != 1 && !(in_array("17", $Options) || in_array("18", $Options) || in_array("28", $Options) || in_array("47", $Options) || in_array("48", $Options))){ ?>
                        <div class="row">
                            <div class="col-12">
                                <p class="text-muted">No dashboard widgets available for your access. Use the menu to navigate.</p>
                            </div>
                        </div>
                        <?php } ?>

                        </div><!-- .dashboard-sections -->

                        </div><!-- .container-fluid -->



                    </div><!-- .layout-content -->





                    <?php //include_once 'footer.php'; ?>

                </div>

            </div>

        </div>

        <div class="layout-overlay layout-sidenav-toggle"></div>
    </div>


    <?php include_once 'footer_script.php'; ?>
<script>
window.addEventListener("load", function(){
    setTimeout(function(){
        var el = document.getElementById("pageLoader");
        if (el) el.style.display = "none";
    }, 120);
});
</script>
    
</body>

</html>