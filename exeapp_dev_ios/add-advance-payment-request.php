<?php
session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Advance Request";
$UserId = $_SESSION['User']['id'];

$sql55 = "SELECT * FROM tbl_company_emails WHERE id=1";
$row55 = getRecord($sql55);

$emp_list_sql = "SELECT id, Fname, Lname, Phone, CustomerId FROM tbl_users 
    WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) 
    AND (id='" . $conn->real_escape_string($UserId) . "' OR UnderFrId='" . $conn->real_escape_string($UserId) . "') 
    ORDER BY Fname, Lname";
$emp_list = getList($emp_list_sql);
if (!is_array($emp_list)) {
    $emp_list = array();
}

if (isset($_POST['submit'])) {
    $AdvanceDate = isset($_POST['AdvanceDate']) ? $_POST['AdvanceDate'] : '';
    $TotalDays = isset($_POST['TotalDays']) ? $_POST['TotalDays'] : '';
    $PresentDay = isset($_POST['PresentDay']) ? $_POST['PresentDay'] : '';
    $AbsentDay = isset($_POST['AbsentDay']) ? $_POST['AbsentDay'] : '';
    $AdvanceSalary = isset($_POST['AdvanceSalary']) ? $_POST['AdvanceSalary'] : '';
    $TotalSalary = isset($_POST['TotalSalary']) ? $_POST['TotalSalary'] : '';
    $Narration = trim($_POST['Narration'] ?? '');
    $EmpCode = trim($_POST['EmpCode'] ?? '');
    $OutletName = trim($_POST['OutletName'] ?? '');
    $BankAccNo = trim($_POST['BankAccNo'] ?? '');
    $IfscCode = trim($_POST['IfscCode'] ?? '');
    $CreatedDate = date('Y-m-d H:i:s');
    $LoginUserId = $_SESSION['User']['id'];
    $AdvanceUserId = isset($_POST['UserId']) ? (int)$_POST['UserId'] : (int)$LoginUserId;

    $allow = ($AdvanceUserId === (int)$LoginUserId);
    if (!$allow && $AdvanceUserId) {
        $sub = getRecord(
            "SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string($AdvanceUserId) . "' AND Status='1' 
            AND (UnderFrId='" . $conn->real_escape_string($LoginUserId) . "' OR UnderUser='" . $conn->real_escape_string($LoginUserId) . "')"
        );
        $allow = !empty($sub);
    }
    if (!$allow || !$AdvanceUserId) {
        echo '<script>alert("Invalid employee selection.");</script>';
    } else {
        $currentMonth = date('n');
        $mrgRow = getRecord("SELECT UnderUser FROM tbl_users WHERE id='" . $conn->real_escape_string($AdvanceUserId) . "' LIMIT 1");
        $MrgBy = (!empty($mrgRow['UnderUser'])) ? (int)$mrgRow['UnderUser'] : 0;

        $sql = "SELECT * FROM tbl_advance_salary 
            WHERE UserId='" . $conn->real_escape_string($AdvanceUserId) . "' 
            AND MONTH(AdvanceDate) = '$currentMonth'
            AND NOT (ManagerStatus=2 OR HrStatus=2)";
        $rncnt = getRow($sql);
        if ($rncnt > 0) { ?>
    <script type="text/javascript">
    setTimeout(function () {
        swal({
            title: "Error",
            text: "You already have an advance request this month. You cannot raise another one.",
            type: "error",
            confirmButtonText: "OK"
        });
    });
    </script>
<?php
        } else {
            $qx = "INSERT INTO tbl_advance_salary SET 
                EmpCode='" . $conn->real_escape_string($EmpCode) . "',
                OutletName='" . $conn->real_escape_string($OutletName) . "',
                BankAccNo='" . $conn->real_escape_string($BankAccNo) . "',
                IfscCode='" . $conn->real_escape_string($IfscCode) . "',
                UserId='" . $conn->real_escape_string($AdvanceUserId) . "',
                AdvanceDate='" . $conn->real_escape_string($AdvanceDate) . "',
                TotalDays='" . $conn->real_escape_string($TotalDays) . "',
                PresentDay='" . $conn->real_escape_string($PresentDay) . "',
                AbsentDay='" . $conn->real_escape_string($AbsentDay) . "',
                AdvanceSalary='" . $conn->real_escape_string($AdvanceSalary) . "',
                TotalSalary='" . $conn->real_escape_string($TotalSalary) . "',
                Narration='" . $conn->real_escape_string($Narration) . "',
                CreatedDate='" . $conn->real_escape_string($CreatedDate) . "',
                CreatedBy='" . $conn->real_escape_string($LoginUserId) . "',
                MrgBy='" . $conn->real_escape_string($MrgBy) . "',
                ManagerStatus='0',HrStatus='0',HrBy='0',AccBy='0',AccPaidStatus='0'";
            $insertOk = $conn->query($qx);
            ?>
    <script type="text/javascript">
        setTimeout(function () {
            swal({
                title: "<?php echo $insertOk ? 'Thank you' : 'Error'; ?>",
                text: "<?php echo $insertOk ? 'Your advance request was submitted.' : 'Could not save. Please try again.'; ?>",
                type: "<?php echo $insertOk ? 'success' : 'error'; ?>",
                confirmButtonText: "OK"
            },
            function (isConfirm) {
                if (isConfirm) {
                    window.location.href = "view-advance-payment-request.php";
                }
            });
        });
    </script>
<?php
        }
    }
}

$CurrDate = date('Y-m-d');
$month = date('m');
$year = date('Y');
$totdays = cal_days_in_month(CAL_GREGORIAN, $month, $year);
$sql2 = "SELECT tu.SalaryType,tu.PerDaySalary,tu.MonthlySalary,tu.CustomerId,tu.AccountNo,tu.IfscCode,tub.ShopName FROM tbl_users tu LEFT JOIN tbl_users_bill tub ON tu.UnderFrId=tub.id WHERE tu.id='" . $conn->real_escape_string($UserId) . "'";
$row2 = getRecord($sql2);
$SalaryType = $row2['SalaryType'] ?? null;
$CustomerId = $row2['CustomerId'] ?? '';
$ShopName = $row2['ShopName'] ?? '';
$AccountNo = $row2['AccountNo'] ?? '';
$IfscCode = $row2['IfscCode'] ?? '';

// SalaryType 1 = daily rate in PerDaySalary. Fixed (2) stores monthly amount in MonthlySalary (see admin add-employee).
$monthlySalaryCol = (float)($row2['MonthlySalary'] ?? 0);
$perDayStored = (float)($row2['PerDaySalary'] ?? 0);
if ((string)$SalaryType === '1' || $SalaryType === 1) {
    $PerDaySalary = $perDayStored;
} else {
    $monthTotal = $monthlySalaryCol > 0 ? $monthlySalaryCol : $perDayStored;
    $PerDaySalary = $totdays > 0 ? ($monthTotal / $totdays) : 0;
}

$StartDate = date('Y-m') . "-01";
$EndDate = date('Y-m-d');
$start_date = strtotime($StartDate);
$end_date = strtotime($EndDate);
$interval = (int)(($end_date - $start_date) / 86400);

$sql = "SELECT COUNT(*) AS c FROM `tbl_attendance` WHERE UserId='" . $conn->real_escape_string($UserId) . "' AND Type=2 AND MONTH(CreatedDate) = MONTH(CURRENT_DATE()) AND YEAR(CreatedDate) = YEAR(CURRENT_DATE())";
$resAtt = $conn->query($sql);
$presentday = ($resAtt && ($rw = $resAtt->fetch_assoc())) ? (int)$rw['c'] : 0;
$absentday = $interval - $presentday;
$totalsalary = $PerDaySalary * $presentday;
$advancesalary = $totalsalary * (40 / 100);
?>
<!doctype html>
<html lang="en" class="h-100">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <title><?php echo $Proj_Title; ?></title>

    <meta name="apple-mobile-web-app-capable" content="yes">

    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">
    <link href="css/style.css" rel="stylesheet" id="style">
    <link href="css/toastr.min.css" rel="stylesheet">

    <script src="js/jquery.min3.5.1.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
    <style>
        body { background: #f5f7fb; font-family: 'Roboto', sans-serif; }
        .app-card { background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-top: 16px; }
        .app-title { font-size: 18px; font-weight: 600; margin-bottom: 8px; text-align: center; color: #1a1a1a; }
        .app-sub { font-size: 13px; color: #6b7280; text-align: center; margin-bottom: 20px; }
        .section-label { font-size: 12px; font-weight: 600; color: #016bb5; text-transform: uppercase; letter-spacing: 0.5px; margin: 18px 0 10px; }
        .app-card .form-control { border-radius: 12px; border: 2px solid #e5e7eb; background: #f9fafc; padding: 12px 14px; color: #1a1a1a; }
        .app-card .form-control:focus { border-color: #016bb5; background: #fff; box-shadow: 0 0 0 3px rgba(1,107,181,0.15); outline: none; }
        .app-card .form-control[readonly] { background: #f3f4f6; color: #374151; }
        .app-card .form-label, .app-card .form-control-label { font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block; color: #4b5563; }
        .employee-select-wrap { position: relative; }
        .employee-select-wrap #employee_select { color: transparent !important; }
        .employee-select-wrap #employee_select option { color: #1a1a1a; }
        .employee-select-display { position: absolute; top: 0; left: 0; right: 36px; bottom: 0; pointer-events: none; display: flex; align-items: center; padding: 12px 14px; color: #1a1a1a; font-size: 1rem; overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
        .app-submit { width: 100%; padding: 14px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff !important; font-weight: 600; font-size: 16px; margin-top: 8px; }
        .app-submit:hover { opacity: 0.95; color: #fff !important; }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <div class="main-container">
            <div class="container pb-5">
                <div class="app-card">
                    <div class="app-title">Advance salary request</div>
                    <p class="app-sub">Calculated from attendance (40% of earned salary this month). Add a short reason below.</p>

                    <form id="advance-form" method="post" autocomplete="off">
                        <input type="hidden" name="UserId" id="UserId" value="<?php echo (int)$UserId; ?>">
                        <input type="hidden" name="OutletName" id="OutletName" value="<?php echo htmlspecialchars($ShopName); ?>">

                        <label class="form-control-label">Employee <span class="text-danger">*</span></label>
                        <div class="employee-select-wrap mt-1 mb-3">
                            <select id="employee_select" class="form-control" required>
                                <option value="">Select (you or team)</option>
                                <?php
                                if (!empty($emp_list)) {
                                    foreach ($emp_list as $emp) {
                                        $label = trim(($emp['Fname'] ?? '') . ' ' . ($emp['Lname'] ?? '')) . ' (' . ($emp['Phone'] ?? '') . ')' . (isset($emp['id']) && (int)$emp['id'] === (int)$UserId ? ' — Me' : '');
                                        $eid = isset($emp['id']) ? (int)$emp['id'] : 0;
                                        $phone = isset($emp['Phone']) ? htmlspecialchars($emp['Phone']) : '';
                                        $sel = ($eid === (int)$UserId) ? ' selected' : '';
                                        ?>
                                <option value="<?php echo $eid; ?>" data-phone="<?php echo $phone; ?>" data-label="<?php echo htmlspecialchars($label); ?>"<?php echo $sel; ?>><?php echo htmlspecialchars($label); ?></option>
                                        <?php
                                    }
                                }
                                ?>
                            </select>
                            <div id="employee_select_display" class="employee-select-display">Select (you or team)</div>
                        </div>

                        <div class="section-label">Summary (read-only)</div>

                        <div class="form-group float-label active">
                            <input type="date" name="AdvanceDate" id="AdvanceDate" class="form-control" value="<?php echo htmlspecialchars($CurrDate); ?>" readonly>
                            <label class="form-control-label">Request date</label>
                        </div>

                        <div class="form-group float-label active">
                            <input type="text" name="TotalDays" id="TotalDays" class="form-control" value="<?php echo (int)$interval; ?>" readonly>
                            <label class="form-control-label">Days in month so far</label>
                        </div>

                        <div class="form-group float-label active">
                            <input type="text" name="PresentDay" id="PresentDay" class="form-control" value="<?php echo (int)$presentday; ?>" readonly>
                            <label class="form-control-label">Present days</label>
                        </div>

                        <div class="form-group float-label active">
                            <input type="text" name="AbsentDay" id="AbsentDay" class="form-control" value="<?php echo (int)$absentday; ?>" readonly>
                            <label class="form-control-label">Absent days</label>
                        </div>

                        <div class="form-group float-label active">
                            <input type="text" name="TotalSalary" id="TotalSalary" class="form-control" value="<?php echo round($totalsalary); ?>" readonly>
                            <label class="form-control-label">Earned salary (₹)</label>
                        </div>

                        <div class="form-group float-label active">
                            <input type="text" name="AdvanceSalary" id="AdvanceSalary" class="form-control" value="<?php echo round($advancesalary); ?>" readonly>
                            <label class="form-control-label">Advance amount (40%) (₹)</label>
                        </div>

                        <div class="section-label">Bank details</div>

                        <div class="form-group float-label active">
                            <input type="text" name="EmpCode" id="EmpCode" class="form-control" value="<?php echo htmlspecialchars($CustomerId); ?>" readonly>
                            <label class="form-control-label">Employee code</label>
                        </div>

                        <div class="form-group float-label active">
                            <input type="text" name="BankAccNo" id="BankAccNo" class="form-control" value="<?php echo htmlspecialchars($AccountNo); ?>" readonly>
                            <label class="form-control-label">Bank account no.</label>
                        </div>

                        <div class="form-group float-label active">
                            <input type="text" name="IfscCode" id="IfscCode" class="form-control" value="<?php echo htmlspecialchars($IfscCode); ?>" readonly>
                            <label class="form-control-label">IFSC</label>
                        </div>

                        <div class="form-group float-label active">
                            <input type="text" class="form-control" id="Narration" name="Narration" maxlength="500" placeholder="Reason for advance" value="">
                            <label class="form-control-label">Reason / remarks</label>
                        </div>

                        <div class="pt-2">
                            <button class="app-submit" type="submit" name="submit" id="submit">Submit request</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </main>
    <br><br><br><br>

    <?php include 'footer.php'; ?>

    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>
    <script src="js/jquery.cookie.js"></script>
    <script src="vendor/swiper/js/swiper.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>
    <script src="js/app.js"></script>
    <script>
    (function () {
        var loginUserId = <?php echo (int)$UserId; ?>;

        function updateEmployeeSelectDisplay() {
            var $sel = $('#employee_select');
            var txt = $sel.find('option:selected').text();
            $('#employee_select_display').text(txt || 'Select (you or team)');
        }

        function loadEmployeeAdvanceData(empId) {
            if (!empId) return;
            $.ajax({
                url: 'ajax_files/ajax_advance_employee_data.php',
                type: 'POST',
                data: { emp_id: empId },
                dataType: 'json',
                success: function (r) {
                    if (r.ok === 1) {
                        $('#EmpCode').val(r.CustomerId || '');
                        $('#OutletName').val(r.ShopName || '');
                        $('#BankAccNo').val(r.AccountNo || '');
                        $('#IfscCode').val(r.IfscCode || '');
                        $('#TotalDays').val(r.TotalDays || '');
                        $('#PresentDay').val(r.PresentDay || '');
                        $('#AbsentDay').val(r.AbsentDay || '');
                        $('#TotalSalary').val(r.TotalSalary !== undefined ? Math.round(r.TotalSalary) : '');
                        $('#AdvanceSalary').val(r.AdvanceSalary !== undefined ? Math.round(r.AdvanceSalary) : '');
                    } else if (r.error) {
                        alert(r.error);
                    }
                },
                error: function () {
                    alert('Could not load employee data.');
                }
            });
        }

        $(document).ready(function () {
            updateEmployeeSelectDisplay();
            var selectedEmpId = $('#employee_select').val();
            if (selectedEmpId && parseInt(selectedEmpId, 10) !== loginUserId) {
                loadEmployeeAdvanceData(selectedEmpId);
            }
        });

        $('#advance-form').on('submit', function () {
            var selVal = $('#employee_select').val();
            $('#UserId').val(selVal || loginUserId);
        });

        $('#employee_select').on('change', function () {
            updateEmployeeSelectDisplay();
            var empId = $(this).val();
            $('#UserId').val(empId || loginUserId);
            if (!empId) {
                $('#TotalDays, #PresentDay, #AbsentDay, #TotalSalary, #AdvanceSalary, #EmpCode, #OutletName, #BankAccNo, #IfscCode').val('');
                return;
            }
            if (parseInt(empId, 10) === loginUserId) {
                window.location.reload();
                return;
            }
            loadEmployeeAdvanceData(empId);
        });
    })();
    </script>
</body>
</html>
