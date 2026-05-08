<?php session_start();
require_once 'config.php';
require_once 'auth.php';
//include_once '../mail/sendmail.php';
$PageName = "Leave/Week Off Request";
$UserId = $_SESSION['User']['id']; ?>
<!doctype html>
<html lang="en" class="h-100">


<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="generator" content="">
    <title><?php echo $Proj_Title; ?></title>

    <!-- manifest meta -->
    <meta name="apple-mobile-web-app-capable" content="yes">

    <!-- Favicons -->
    <link rel="apple-touch-icon" href="img/favicon180.png" sizes="180x180">
    <link rel="icon" href="img/favicon32.png" sizes="32x32" type="image/png">
    <link rel="icon" href="img/favicon16.png" sizes="16x16" type="image/png">

    <!-- Material icons-->
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons" rel="stylesheet">

    <!-- Google fonts-->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500&amp;display=swap" rel="stylesheet">

    <!-- swiper CSS -->
    <link href="vendor/swiper/css/swiper.min.css" rel="stylesheet">

    <!-- Custom styles for this template -->
    <link href="css/style.css" rel="stylesheet" id="style">
    <link href="css/toastr.min.css" rel="stylesheet">
      <script src="js/jquery.min3.5.1.js" type="text/javascript"></script>
    <script type="text/javascript" src="js/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert-dev.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/sweetalert/1.1.3/sweetalert.css">
  <style>
  body{ background: #f5f7fb; font-family: 'Roboto', sans-serif; }
  .app-card{ background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-top: 20px; }
  .app-title{ font-size: 18px; font-weight: 600; margin-bottom: 20px; text-align: center; }
  .app-card .form-control{ border-radius: 12px; border: 2px solid #016bb5 !important; background: #f9fafc !important; padding: 14px 15px !important; color: #1a1a1a !important; }
  .app-card .form-control:focus{ border-color: #016bb5 !important; background: #fff !important; box-shadow: 0 0 0 3px rgba(1,107,181,0.2) !important; outline: none !important; }
  .app-card .form-label, .app-card .form-control-label{ font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block; color: #666; }
  .employee-select-wrap{ position:relative; }
  .employee-select-wrap #employee_select{ color:transparent !important; }
  .employee-select-wrap #employee_select option{ color:#1a1a1a; }
  .employee-select-display{ position:absolute; top:0;left:0;right:36px;bottom:0; pointer-events:none; display:flex; align-items:center; padding:14px 15px; color:#1a1a1a; font-size:1rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
  .select-display-wrap{ position:relative; }
  .select-display-wrap select{ color:transparent !important; }
  .select-display-wrap select option{ color:#1a1a1a; }
  .select-display-wrap .select-display{ position:absolute; top:0;left:0;right:36px;bottom:0; pointer-events:none; display:flex; align-items:center; padding:14px 15px; color:#1a1a1a; font-size:1rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; }
  .app-submit, .btn-pretty{ padding: 12px 20px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: #fff !important; font-weight: 600; font-size: 14px; transition: 0.3s; text-decoration: none; display: inline-block; }
  .app-submit{ width: 100%; font-size: 16px; margin-top: 10px; }
  .app-submit:hover, .btn-pretty:hover{ opacity: 0.9; color: #fff !important; }
  </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <!-- Fixed navbar -->
        <?php include_once 'back-header.php'; ?> 
        
     <?php 


$id = $_GET['id'] ?? 0;

/* =============================
   FETCH LEAVE REQUEST (IF EDIT)
============================= */
$row7 = [];
if ($id > 0) {
    $sql7 = "SELECT * FROM tbl_leave_request WHERE id='" . $conn->real_escape_string($id) . "'";
    $res7 = $conn->query($sql7);
    if ($res7 && $res7->num_rows) $row7 = $res7->fetch_assoc();
    if (!is_array($row7)) $row7 = [];
}

/* =============================
   COMMON DATES
============================= */
$today = date('Y-m-d');

/* =============================
   LAST YEAR UNUSED PL
============================= */
function getMonthlyLeaveSetting($UserId){
    return getRecord("
        SELECT Cl, El
        FROM tbl_users2
        WHERE UserId='$UserId'
    ");
}

function getAvailableLeave($UserId, $LeaveType){
    global $conn;
    $uid = $conn->real_escape_string($UserId);
    $currentYear = date('Y');
    /* Safe fetch: avoid fatal if query fails (e.g. missing table) */
    $safeRecord = function($sql) use ($conn) {
        $res = @$conn->query($sql);
        if (!$res) return null;
        $row = $res->fetch_assoc();
        return $row ?: null;
    };

    /* ---------- MONTHLY SETTINGS FROM tbl_users2 ---------- */
    $ml = $safeRecord("SELECT Cl, El FROM tbl_users2 WHERE UserId='$uid'");
    $monthlyCL = (float)($ml['Cl'] ?? $ml['cl'] ?? 0);
    $monthlyEL = (float)($ml['El'] ?? $ml['el'] ?? 0);

    /* =============================
       CL � CASUAL LEAVE (Monthly Credit)
    ============================== */
    if ($LeaveType == 'CL') {
        $used = $safeRecord("SELECT IFNULL(SUM(TotDays),0) AS used FROM tbl_leave_request WHERE UserId='$uid' AND LeaveType='CL' AND ManagerStatus IN (1,3) AND YEAR(FromDate)='$currentYear'");
        $usedVal = (float)($used['used'] ?? $used['Used'] ?? 0);
        return max(0, round($monthlyCL - $usedVal, 2));
    }

    /* =============================
       EL / PL � EARNED LEAVE (Monthly Credit)
    ============================== */
    if ($LeaveType == 'PL' || $LeaveType == 'EL') {
        $used = $safeRecord("SELECT IFNULL(SUM(TotDays),0) AS used FROM tbl_leave_request WHERE UserId='$uid' AND LeaveType IN ('PL','EL') AND ManagerStatus IN (1,3) AND YEAR(FromDate)='$currentYear'");
        $usedVal = (float)($used['used'] ?? $used['Used'] ?? 0);
        return max(0, round($monthlyEL - $usedVal, 2));
    }

    /* =============================
       MATERNITY (Fixed Limit)
    ============================== */
    if ($LeaveType == 'MAT') {
        $u = $safeRecord("SELECT Gender FROM tbl_users WHERE id='$uid'");
        if (!$u || strtolower($u['Gender'] ?? $u['gender'] ?? '') != 'female') return 0;
        $lv = $safeRecord("SELECT max_days FROM tbl_leave_values WHERE leave_code='MAT'");
        $maxDays = (float)($lv['max_days'] ?? 0);
        $used = $safeRecord("SELECT IFNULL(SUM(TotDays),0) AS used FROM tbl_leave_request WHERE UserId='$uid' AND LeaveType='MAT' AND ManagerStatus IN (1,3)");
        $usedVal = (float)($used['used'] ?? $used['Used'] ?? 0);
        return max(0, $maxDays - $usedVal);
    }

    return 0;
}


/* Leave balance: use safe defaults if getAvailableLeave fails (e.g. missing tbl_users2) */
$availableCL  = 0;
$availablePL  = 0;
$availableMAT = 0;
try {
    $availableCL  = getAvailableLeave($UserId, 'CL');
    $availablePL  = getAvailableLeave($UserId, 'PL');
    $availableMAT = getAvailableLeave($UserId, 'MAT');
} catch (Throwable $e) {
    // Tables may not exist or query failed; keep 0 so page still loads
}
$pendingleave = $availableCL; // default display for AvailLeave

// Employees under logged-in user (self + subordinates) for leave selection
$emp_list = array();
/*$emp_list_sql = "SELECT id, Fname, Lname, Phone FROM tbl_users 
    WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) 
    AND (id='" . $conn->real_escape_string($UserId) . "' OR UnderUser='" . $conn->real_escape_string($UserId) . "') 
    ORDER BY Fname, Lname";*/
     $emp_list_sql = "SELECT id, Fname, Lname, Phone, CustomerId FROM tbl_users 
    WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) 
    AND (id='" . $conn->real_escape_string($UserId) . "' OR UnderFrId='" . $conn->real_escape_string($UserId) . "') 
    ORDER BY Fname, Lname";
$emp_res = @$conn->query($emp_list_sql);
if ($emp_res) {
    while ($row = $emp_res->fetch_assoc()) $emp_list[] = $row;
}

?>


<style>
    input {
    appearance: none;
}
.day-type-box {
    display: flex;
    gap: 12px;
}

.day-option {
    flex: 1;
    border: 2px solid #ddd;
    border-radius: 12px;
    padding: 12px;
    text-align: center;
    cursor: pointer;
    font-weight: 500;
}

.day-option input {
    display: none;
}

.day-option span {
    display: block;
}

.day-option input:checked + span {
    color: #fff;
    background: #0d6efd;
    border-radius: 10px;
    padding: 6px 0;
}
input[type="radio"] {
    display: inline-block !important;
    appearance: auto !important;
    -webkit-appearance: radio !important;
}

</style>
        <div class="main-container">
            <div class="container">
                <div class="app-card">
                    <div class="app-title">📅 Leave / Week Off Request</div>
                    <form id="validation-form" method="post" enctype="multipart/form-data">
                        <div class="card-body p-0">

<input type="hidden" name="action" value="saveRequest" id="action">
<!--<input type="hidden" name="UserId" id="UserId" value="<?php echo (int)($row7['UserId'] ?? $UserId); ?>">-->
<input type="hidden" id="Status" name="Status" value="0">



<!-- Pending leaves for selected employee (hidden, not removed) -->
<!--<div class="form-group col-md-12 mb-3 p-3 border rounded bg-light d-none" id="pending-leave-block">
    <label class="form-label font-weight-bold">Pending Leave Balance (Selected Employee)</label>
    <div class="row small">
        <div class="col-4 text-center">
            <span class="text-muted d-block">CL</span>
            <span id="pending_cl" class="font-weight-bold"><?php echo $availableCL; ?></span>
        </div>
        <div class="col-4 text-center">
            <span class="text-muted d-block">PL</span>
            <span id="pending_pl" class="font-weight-bold"><?php echo $availablePL; ?></span>
        </div>
        <div class="col-4 text-center">
            <span class="text-muted d-block">MAT</span>
            <span id="pending_mat" class="font-weight-bold"><?php echo $availableMAT; ?></span>
        </div>
    </div>
</div>-->

<div class="row">
<!-- Employee (self or under you) -->
<div class="form-group col-md-12 mb-3">
    <label class="form-label">Employee <span class="text-danger">*</span></label>
    <div class="employee-select-wrap">
    <select id="employee_select" class="form-control" required name="UserId" id="UserId">
        <option value="">Select employee (self or under you)</option>
        <?php
        $selected_uid = (int)($row7['UserId'] ?? $UserId);
        if (!empty($emp_list) && is_array($emp_list)) {
            foreach ($emp_list as $emp) {
                $label = trim(($emp['Fname'] ?? '') . ' ' . ($emp['Lname'] ?? '')) . ' (' . ($emp['Phone'] ?? '') . ')' . (isset($emp['id']) && $emp['id'] == $UserId ? ' — Me' : '');
                $eid = isset($emp['id']) ? (int)$emp['id'] : 0;
                ?>
                <option value="<?php echo $eid; ?>" <?php if ($eid && $eid == $selected_uid) echo ' selected'; ?>><?php echo htmlspecialchars($label); ?></option>
                <?php
            }
        }
        ?>
    </select>
    <div id="employee_select_display" class="employee-select-display">Select employee (self or under you)</div>
    </div>
</div>
<!-- Request Date -->
<div class="form-group col-md-2">
<label class="form-label">Request Date *</label>
<input type="date" name="ReqDate" class="form-control"
value="<?php echo date('Y-m-d'); ?>" readonly>
</div>


<!-- Day Type -->
<!-- Leave Duration -->
<div class="form-group col-md-2">
    <label class="form-label">Leave Duration *</label>

    <div class="day-type-box">
        <label class="day-option">
            <input type="radio" name="DayType" value="FULL" checked>
            <span>Full Day</span>
        </label>

        <label class="day-option">
            <input type="radio" name="DayType" value="HALF">
            <span>Half Day (4.5 Hrs)</span>
        </label>
    </div>
</div>

<!-- Leave Type -->
<div class="form-group col-md-2">
<label class="form-label">Leave Type *</label>
<div class="select-display-wrap">
<span class="select-display" id="LeaveTypeDisplay">Select</span>
<select class="form-control" name="LeaveType" id="LeaveType" required>
<option value="">Select</option>
<option value="CL">Casual cum Sick Leave</option>
<option value="PL">Privilege Leave</option>
<option value="MAT">Maternity Leave</option>
</select>
</div>
</div>


<!-- Available Leave (hidden, not removed) -->
<div class="form-group col-md-2 d-none" id="avail-leave-block">
<label class="form-label">Available Leave *</label>
<input type="number" id="AvailLeave" class="form-control"
value="<?php echo $pendingleave;?>" readonly>
</div>

<div class="form-group col-md-2 d-none" id="HalfTypeDiv">
<label class="form-label">Half Day Session *</label>
<div class="select-display-wrap">
<span class="select-display" id="HalfTypeDisplay">1st Half (10:00 – 2:30)</span>
<select class="form-control" name="HalfType" id="HalfType">
<option value="FIRST">1st Half (10:00 – 2:30)</option>
<option value="SECOND">2nd Half (2:30 – 7:00)</option>
</select>
</div>
</div>


<!-- From Date -->
<div class="form-group col-md-2">
<label class="form-label">From Date *</label>
<input type="date" name="FromDate" id="FromDate" class="form-control"
required>
</div>

<!-- To Date -->
<div class="form-group col-md-2" id="ToDateDiv">
<label class="form-label">To Date *</label>
<input type="date" name="ToDate" id="ToDate" class="form-control"
required>
</div>

<!-- Total Days -->
<div class="form-group col-md-2">
<label class="form-label">Leave Days *</label>
<input type="number" name="TotDays" id="TotDays" class="form-control" readonly>
</div>

<!-- Reason -->
<div class="form-group col-md-12">
<label class="form-label">Leave Reason *</label>
<textarea class="form-control" name="Narration" required></textarea>
</div>

</div>

<div class="card-footer px-0 pb-0 pt-3">
<button class="app-submit" type="submit" id="submit">Submit</button>
<span style="color:red;display:none;" id="errormsg">You Can't Apply Leave Request.</span>
</div>

</div>
</form>

                </div>
            </div>
        </div>
    </main>
<br><br><br><br>
    <!-- footer-->
    
<?php include 'footer.php';?>

    <!-- Required jquery and libraries -->
    <script src="js/jquery-3.3.1.min.js"></script>
    <script src="js/popper.min.js"></script>
    <script src="vendor/bootstrap/js/bootstrap.min.js"></script>

    <!-- cookie js -->
    <script src="js/jquery.cookie.js"></script>

    <!-- Swiper slider  js-->
    <script src="vendor/swiper/js/swiper.min.js"></script>

    <!-- Customized jquery file  -->
    <script src="js/main.js"></script>
    <script src="js/color-scheme-demo.js"></script>


    <!-- page level custom script -->
    <script src="js/app.js"></script>
   <script>
$(document).ready(function () {

    var loginUserId = <?php echo (int)$UserId; ?>;
    var leaveBalances = { CL: <?php echo (float)$availableCL; ?>, PL: <?php echo (float)$availablePL; ?>, MAT: <?php echo (float)$availableMAT; ?> };
    console.log('[Leave] page load loginUserId:', loginUserId, 'leaveBalances:', leaveBalances);

    function updateEmployeeSelectDisplay() {
        var txt = $('#employee_select').find('option:selected').text();
        $('#employee_select_display').text(txt || 'Select employee (self or under you)');
    }
    function updateLeaveTypeDisplay() {
        var txt = $('#LeaveType').find('option:selected').text();
        $('#LeaveTypeDisplay').text(txt || 'Select');
    }
    function updateHalfTypeDisplay() {
        var txt = $('#HalfType').find('option:selected').text();
        $('#HalfTypeDisplay').text(txt || '');
    }
    updateEmployeeSelectDisplay();
    updateLeaveTypeDisplay();
    updateHalfTypeDisplay();

    function setAvailLeaveFromType() {
        var type = $('#LeaveType').val();
        var balance = 0;
        if (type === 'CL')  balance = leaveBalances.CL;
        if (type === 'PL')  balance = leaveBalances.PL;
        if (type === 'MAT') balance = leaveBalances.MAT;
        $('#AvailLeave').val(balance);
    }

    function updatePendingLeaves(cl, pl, mat) {
        leaveBalances.CL = cl;
        leaveBalances.PL = pl;
        leaveBalances.MAT = mat;
        $('#pending_cl').text(cl);
        $('#pending_pl').text(pl);
        $('#pending_mat').text(mat);
        setAvailLeaveFromType();
    }

    $('#employee_select').on('change', function () {
        updateEmployeeSelectDisplay();
        var empId = $(this).val();
        console.log('[Leave] employee_select changed, empId:', empId, 'loginUserId:', loginUserId);
        $('#UserId').val(empId || loginUserId);
        if (!empId) {
            console.log('[Leave] no empId, skipping AJAX');
            return;
        }
        var url = 'ajax_files/ajax_leave_employee_data.php';
        var postData = { emp_id: empId };
        console.log('[Leave] AJAX request:', url, postData);
        $.ajax({
            url: url,
            type: 'POST',
            data: postData,
            dataType: 'json',
            success: function (r) {
                console.log('[Leave] AJAX success, response:', r);
                if (r && r.ok === 1) {
                    updatePendingLeaves(r.CL, r.PL, r.MAT);
                    console.log('[Leave] balances updated CL:', r.CL, 'PL:', r.PL, 'MAT:', r.MAT);
                } else {
                    updatePendingLeaves(0, 0, 0);
                    console.log('[Leave] ok!==1 or no r, error:', r && r.error ? r.error : 'unknown');
                }
            },
            error: function (xhr, status, err) {
                console.log('[Leave] AJAX error status:', status, 'xhr.status:', xhr.status, 'responseText:', xhr.responseText);
                updatePendingLeaves(0, 0, 0);
            }
        });
    });

    $('#validation-form').on('submit', function () {
        var selVal = $('#employee_select').val();
        $('#UserId').val(selVal || loginUserId);
    });

    /* =============================
       CALCULATE LEAVE DAYS
    ============================== */
    function calculateDays() {

        let dayType = $('input[name="DayType"]:checked').val();
        let fromVal = $('#FromDate').val();
        let toVal   = $('#ToDate').val();

        // HALF DAY
        if (dayType === 'HALF') {
            $('#TotDays').val(0.5);
            return;
        }

        // FULL DAY
        if (fromVal && toVal) {
            let from = new Date(fromVal);
            let to   = new Date(toVal);

            let diff = Math.floor((to - from) / (1000 * 60 * 60 * 24)) + 1;
            $('#TotDays').val(diff > 0 ? diff : '');
        } else {
            $('#TotDays').val('');
        }
    }

    /* =============================
       DAY TYPE TOGGLE
    ============================== */
    $('input[name="DayType"]').on('change', function () {

        if (this.value === 'HALF') {
            $('#HalfTypeDiv').removeClass('d-none');
            $('#ToDateDiv').addClass('d-none');

            // Half day always = 0.5
            $('#TotDays').val(0.5);

            // Force same date
            $('#ToDate').val($('#FromDate').val());

        } else {
            $('#HalfTypeDiv').addClass('d-none');
            $('#ToDateDiv').removeClass('d-none');

            // 🔥 recalc when switching back
            calculateDays();
        }
    });

    /* =============================
       DATE CHANGE EVENTS
    ============================== */
    $('#FromDate, #ToDate').on('change', function () {
        calculateDays();
    });

    /* =============================
       LEAVE TYPE CHANGE
    ============================== */
    $('#LeaveType').on('change', function () {
        updateLeaveTypeDisplay();
        setAvailLeaveFromType();

        // MAT cannot be half day
        if (this.value === 'MAT' && $('input[name="DayType"]:checked').val() === 'HALF') {
            swal("Not Allowed", "Maternity Leave cannot be applied as Half Day.", "warning");
            $('input[name="DayType"][value="FULL"]').prop('checked', true).trigger('change');
        }
    });
    $('#HalfType').on('change', function () {
        updateHalfTypeDisplay();
    });

    /* =============================
       FORM SUBMIT
    ============================== */
    $('#validation-form').on('submit', function (e) {
        e.preventDefault();

        // Balance validation
        $.ajax({
            url: "ajax_files/ajax_leave_request.php",
            type: "POST",
            data: new FormData(this),
            contentType: false,
            processData: false,

            beforeSend: function () {
                $('#submit').prop('disabled', true).text('Please Wait...');
            },

            success: function (data) {
                console.log(data);
                data = data.trim();

                if (data === "1") {
                    swal({
                        title: "Thank you",
                        text: "Your leave request successfully submitted.",
                        type: "success"
                    }, function () {
                        window.location.href = "view-leave-request.php";
                    });
                }
                else if (data === "SESSION_EXPIRED") {
                    swal("Session Expired", "Please login again.", "warning");
                    setTimeout(() => window.location.href = "login.php", 1500);
                }
                else if (data === "ALREADY_APPLIED") {
                    swal("Already Applied", "You have already applied leave for this date.", "error");
                }
                else if (data === "INVALID_INPUT") {
                    swal("Invalid Input", "Please fill all required fields.", "error");
                }
                else if (data === "DB_ERROR") {
                    swal("Error", "Database error occurred.", "error");
                }
                else {
                    swal("Error", data, "error");
                }

                $('#submit').prop('disabled', false).text('Submit');
            },

            error: function () {
                swal("Network Error", "Please check your internet connection.", "error");
                $('#submit').prop('disabled', false).text('Submit');
            }
        });
    });

});
</script>

   
</body>

</html>
