<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Vendors";
$Page = "Add-Vendors";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - <?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Vendor Account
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
    </style>
     <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

             <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


            <div class="layout-container">

                

              <?php 
$id = $_GET['id'] ?? 0;
$row7 = [];

if ($id > 0) {
    // Edit Mode – Fetch existing salary slip
    $sql7 = "SELECT * FROM tbl_salary_slip WHERE id='$id'";
    $row7 = getRecord($sql7);
    $isEdit = true;
} else {
    $isEdit = false;
}
?>

<div class="layout-content">
  <div class="container-fluid flex-grow-1 container-p-y">
    <h4 class="font-weight-bold py-3 mb-0">
      <?php echo $isEdit ? 'Edit Salary Slip' : 'Create Salary Slip'; ?>
    </h4>

    <div class="card mb-4">
      <div class="card-body">
        <div id="alert_message"></div>

        <form id="validation-form" method="post" autocomplete="off"
          action="ajax_files/ajax_salary_slip.php" enctype="multipart/form-data">

          <input type="hidden" name="id" value="<?php echo $id; ?>" id="record_id">
          <input type="hidden" name="action" value="<?php echo $isEdit ? 'Update' : 'Save'; ?>" id="action">

          <fieldset>
            <legend>Employee Detail</legend>

            <!-- ===================== Row 1: Select Employee ===================== -->
            <div class="row">
              <div class="col-md-5 mb-3">
                <label class="form-label">Employee <span class="text-danger">*</span></label>
                <select class="select2-demo form-control" name="UserId" id="UserId"
                  required onchange="getEmpDetails(this.value)" <?php echo $isEdit ? 'disabled' : ''; ?>>
                  <option value="">Select</option>
                  <?php 
                  $sql12 = "SELECT id,ShopName,CustomerId,MainBrEmp FROM tbl_users WHERE Roll NOT IN(1,5,55,9,22,23,63,3) AND Status=1 AND cofofr=0 ORDER BY Fname";
                  $row12 = getList($sql12);
                  foreach($row12 as $result){
                        if($result['MainBrEmp'] == 1){
                            $Type = "HO";
                        }
                        else{
                            $Type = "Outlet";
                        }
                  ?>
                  <option value="<?php echo $result['id'];?>"
                    <?php if ($isEdit && $row7['UserId'] == $result['id']) echo 'selected'; ?>>
                    <?php echo ucwords(strtolower($result['ShopName']))." (".$result['CustomerId'].") - ".$Type; ?>
                  </option>
                  <?php } ?>
                </select>
              </div>

              <div class="col-md-3 mb-3">
                <label class="form-label">Employee ID</label>
                <input type="text" name="EmpId" id="EmpId" class="form-control"
                  value="<?php echo $row7['EmpId'] ?? ''; ?>" readonly>
              </div>

              <div class="col-md-4 mb-3">
                <label class="form-label">Employee Name</label>
                <input type="text" name="EmpName" id="EmpName" class="form-control"
                  value="<?php echo $row7['EmpName'] ?? ''; ?>" readonly>
              </div>
            </div>

            <!-- ===================== Row 2: Department, Designation, Joining ===================== -->
            <div class="row">
              <div class="col-md-3 mb-3">
                <label class="form-label">Mobile No</label>
                <input type="text" name="MobileNo" id="MobileNo" class="form-control"
                  value="<?php echo $row7['MobileNo'] ?? ''; ?>" readonly>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Department</label>
                <input type="text" name="Department" id="Department" class="form-control"
                  value="<?php echo $row7['Department'] ?? ''; ?>" readonly>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Designation</label>
                <input type="text" name="Designation" id="Designation" class="form-control"
                  value="<?php echo $row7['Designation'] ?? ''; ?>" readonly>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Date of Joining</label>
                <input type="text" name="JoinDate" id="JoinDate" class="form-control"
                  value="<?php echo $row7['JoinDate'] ?? ''; ?>" readonly>
              </div>
            </div>

            <!-- ===================== Row 3: Attendance Summary ===================== -->
            <div class="row">
              <div class="col-md-1 mb-3">
                <label class="form-label">Month</label>
                <select class="form-control" name="month" id="month"
                  onchange="calAttendance(this.value, document.getElementById('year').value)" required>
                  <option value="" disabled>Select</option>
                  <?php
                  $months = [
                    "01" => "Jan", "02" => "Feb", "03" => "Mar", "04" => "Apr", "05" => "May", "06" => "Jun",
                    "07" => "Jul", "08" => "Aug", "09" => "Sep", "10" => "Oct", "11" => "Nov", "12" => "Dec"
                  ];
                  foreach($months as $key => $val) {
                    $selected = ($isEdit && $row7['Month'] == $key) ? 'selected' : '';
                    echo "<option value='$key' $selected>$val</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="col-md-1 mb-3">
                <label class="form-label">Year</label>
                <select class="form-control" name="year" id="year"
                  onchange="calAttendance(document.getElementById('month').value, this.value)" required>
                  <?php
                  $currentYear = (int) date('Y');
                  $years = range($currentYear, $currentYear - 2);
                  foreach($years as $y){
                    $sel = ($isEdit && $row7['Year'] == $y) ? 'selected' : '';
                    echo "<option value='$y' $sel>$y</option>";
                  }
                  ?>
                </select>
              </div>

              <div class="col-md-2 mb-3">
                <label class="form-label">No. of Days</label>
                <input type="text" name="TotalDays" id="TotalDays" class="form-control"
                  value="<?php echo $row7['TotalDays'] ?? ''; ?>" required>
              </div>

              <div class="col-md-2 mb-3">
                <label class="form-label">Present Days</label>
                <input type="text" name="PresentDays" id="PresentDays" class="form-control"
                  value="<?php echo $row7['PresentDays'] ?? ''; ?>" required>
              </div>

              <div class="col-md-2 mb-3">
                <label class="form-label">Absent Days</label>
                <input type="text" name="AbsentDays" id="AbsentDays" class="form-control"
                  value="<?php echo $row7['AbsentDays'] ?? ''; ?>" required>
              </div>

              <div class="col-md-2 mb-3">
                <label class="form-label">Total Leaves</label>
                <input type="text" name="Leaves" id="Leaves" class="form-control"
                  value="<?php echo $row7['Leaves'] ?? ''; ?>" required>
              </div>

              <div class="col-md-2 mb-3">
                <label class="form-label">Total Week Off</label>
                <input type="text" name="WeekOff" id="WeekOff" class="form-control"
                  value="<?php echo $row7['WeekOff'] ?? ''; ?>" required>
              </div>
            </div>

            <!-- ===================== Row 4: Salary Details ===================== -->
            <div class="row">
              <div class="col-md-3 mb-3">
                <label class="form-label">Gross Salary</label>
                <input type="text" name="GrossSalary" id="GrossSalary" class="form-control"
                  value="<?php echo $row7['GrossSalary'] ?? ''; ?>" readonly>
              </div>
              <div class="col-md-2 mb-3">
                <label class="form-label">Basic Salary</label>
                <input type="text" name="BasicSalary" id="BasicSalary" class="form-control"
                  value="<?php echo $row7['BasicSalary'] ?? ''; ?>" required>
              </div>
              <div class="col-md-2 mb-3">
                <label class="form-label">HRA</label>
                <input type="text" name="Hra" id="Hra" class="form-control"
                  value="<?php echo $row7['Hra'] ?? ''; ?>">
              </div>
              <div class="col-md-2 mb-3">
                <label class="form-label">DA</label>
                <input type="text" name="Da" id="Da" class="form-control"
                  value="<?php echo $row7['Da'] ?? ''; ?>">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Conveyance</label>
                <input type="text" name="Conveyance" id="Conveyance" class="form-control"
                  value="<?php echo $row7['Conveyance'] ?? ''; ?>">
              </div>
            </div>

            <!-- ===================== Row 5: Deductions ===================== -->
            <div class="row">
              <?php 
              $deductions = [
                'PT' => 'Professional Tax',
                'PF' => 'PF',
                'Esic' => 'ESIC',
                'TDS' => 'TDS',
                'AdvanceSalary' => 'Advance Salary',
                'OtherDeduction' => 'Other Deduction'
              ];
              foreach($deductions as $key => $label){ ?>
              <div class="col-md-2 mb-3">
                <label class="form-label"><?php echo $label; ?></label>
                <input type="text" name="<?php echo $key; ?>" id="<?php echo $key; ?>" class="form-control"
                  value="<?php echo $row7[$key] ?? ''; ?>">
              </div>
              <?php } ?>
            </div>

            <!-- ===================== Row 6: Account + Final Salary ===================== -->
            <div class="row">
              <div class="col-md-3 mb-3">
                <label class="form-label">UAN No</label>
                <input type="text" name="PFNo" id="PFNo" class="form-control"
                  value="<?php echo $row7['PFNo'] ?? ''; ?>">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">ESIC No</label>
                <input type="text" name="ESICNo" id="ESICNo" class="form-control"
                  value="<?php echo $row7['ESICNo'] ?? ''; ?>">
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Salary Arrears</label>
                <input type="text" name="Arrears" id="Arrears" class="form-control"
                  value="<?php echo $row7['Arrears'] ?? ''; ?>" required>
              </div>
              <div class="col-md-3 mb-3">
                <label class="form-label">Final Net Salary</label>
                <input type="text" name="NetSalary" id="NetSalary" class="form-control"
                  value="<?php echo $row7['NetSalary'] ?? ''; ?>" readonly>
              </div>
            </div>

          </fieldset>

          <div class="text-end mt-3">
            <button type="submit" class="btn btn-primary" id="submit">
              <?php echo $isEdit ? 'Update' : 'Save'; ?>
            </button>
            <?php if($isEdit){?>
            <a href="print-salary-slip.php?id=<?php echo $_GET['id'];?>" target="_blank" class="btn btn-success">
              Print Salary Slip
            </a>
            <a href="add-salary-slip.php" class="btn btn-danger">
              Add New
            </a>
            <?php } ?>
          </div>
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

  <script>
function calAttendance(month, year) {
  var UserId = $('#UserId').val();
  if (!UserId || !month || !year) return;

  $('#loader').show(); // ✅ show loader before calling server

  $.ajax({
    url: "ajax_files/ajax_employee.php",
    method: "POST",
    data: {
      action: "calAttendance",
      UserId: UserId,
      month: month,
      year: year
    },
    success: function (data) {
      console.log("Attendance Data:", data);
      var res = JSON.parse(data);

      $('#TotalDays').val(res.total_days);
      $('#PresentDays').val(res.total_present);
      $('#AbsentDays').val(res.total_absent);
      $('#Leaves').val(res.total_leavs);
      $('#WeekOff').val(res.total_weekoff);
      $('#AdvanceSalary').val(res.total_advance);

      calSalary();

      // ✅ After attendance done, check if salary slip exists
      checkExistingSalarySlip(false); // false = don’t call calAttendance again
    },
    complete: function () {
      $('#loader').hide(); // ✅ hide loader after response completes
    }
  });
}

function checkExistingSalarySlip(triggerAttendance = true) {
  var UserId = $('#UserId').val();
  var month = $('#month').val();
  var year = $('#year').val();

  if (UserId && month && year) {
    $('#loader').show(); // ✅ show loader while checking

    $.ajax({
      url: "ajax_files/ajax_employee.php",
      method: "POST",
      dataType: "text",
      data: {
        action: "checkExistingSlip",
        UserId: UserId,
        month: month,
        year: year
      },
      success: function (data) {
        console.log("Salary Slip Check Response:", data);

        if (data != 0) {
          // Existing slip found
          if (confirm("Salary slip already exists. Do you want to open it for editing?")) {
            window.location.href = "add-salary-slip.php?id=" + data;
          }
        } else if (triggerAttendance) {
          // No record — calculate attendance only if not already done
          console.log("No existing record. Proceed to new entry.");
          calAttendance(month, year);
        }
      },
      complete: function () {
        $('#loader').hide(); // ✅ hide loader after check
      },
      error: function () {
        $('#loader').hide();
        alert("Error checking salary slip. Please try again.");
      }
    });
  }
}

function getEmpDetails(id) {
  var action = "getEmpDetails";
  var month = $('#month').val();
  var year = $('#year').val();

  if (!id) return;

  $('#loader').show(); // ✅ show loader while fetching employee

  $.ajax({
    url: "ajax_files/ajax_employee.php",
    method: "POST",
    data: { action: action, id: id },
    dataType: "json",
    success: function (data) {
      console.log("Employee Data:", data);

      $('#EmpId').val(data.CustomerId);
      $('#EmpName').val(data.Fname);
      $('#Designation').val(data.Designation);
      $('#Department').val(data.Department);
      $('#GrossSalary').val(data.MonthlySalary);
      $('#MobileNo').val(data.Phone);
      $('#JoinDate').val(data.JoinDate);
      $('#PFNo').val(data.UanNo);
      $('#ESIC').val(data.EsicNo);

      // ✅ Check for existing slip first before attendance
      checkExistingSalarySlip(true);
    },
    complete: function () {
      $('#loader').hide(); // ✅ hide loader after done
    }
  });
}

function calSalary() {
  var MonthlySalary = $('#GrossSalary').val();
  var BasicSalary = Number(MonthlySalary) * 0.5;
  $('#BasicSalary').val(BasicSalary);
  var Hra = Number(MonthlySalary) * 0.30;
  $('#Hra').val(Hra);
  var Da = Number(MonthlySalary) * 0.20;
  $('#Da').val(Da);
  $('#PT').val(Number(MonthlySalary) <= 10000 ? 175 : 200);
}

$(document).ready(function () {
  // Auto-calculation of net salary
  $('#GrossSalary, #BasicSalary, #Hra,#Arrears, #Da, #Conveyance, #PT, #PF, #Esic, #TDS, #AdvanceSalary, #OtherDeduction')
    .on('input', calculateNetSalary);

  function calculateNetSalary() {
    var hra = parseFloat($('#Hra').val()) || 0;
    var da = parseFloat($('#Da').val()) || 0;
    var convey = parseFloat($('#Conveyance').val()) || 0;
    var basic = parseFloat($('#BasicSalary').val()) || 0;
    var pt = parseFloat($('#PT').val()) || 0;
    var pf = parseFloat($('#PF').val()) || 0;
    var esic = parseFloat($('#Esic').val()) || 0;
    var tds = parseFloat($('#TDS').val()) || 0;
    var adv = parseFloat($('#AdvanceSalary').val()) || 0;
    var other = parseFloat($('#OtherDeduction').val()) || 0;
    var arrears = parseFloat($('#Arrears').val()) || 0;

    var totalEarnings = hra + da + convey + basic + arrears;
    var totalDeductions = pt + pf + esic + tds + adv + other;
    var netSalary = totalEarnings - totalDeductions;

    $('#NetSalary').val(netSalary.toFixed(2));
  }

  calculateNetSalary();

  // Form submission
  $('#validation-form').on('submit', function (e) {
    e.preventDefault();
    $('#loader').show();

    $.ajax({
      url: $(this).attr('action'),
      method: 'POST',
      data: new FormData(this),
      processData: false,
      contentType: false,
      success: function (response) {
        $('#loader').hide();
        var res = typeof response === 'string' ? JSON.parse(response) : response;

        if (res.status === 'success') {
          alert(res.message);
          window.open('print-salary-slip.php?id=' + res.insert_id, '_blank', 'width=900,height=700');
        } else if (res.status === 'exists') {
          if (confirm("Salary slip for this employee already exists. Do you want to open it for editing?")) {
            window.location.href = 'add-salary-slip.php?id=' + res.existing_id;
          }
        } else {
          alert('Error: ' + res.message);
        }
      },
      error: function () {
        $('#loader').hide();
        alert('Something went wrong. Try again.');
      }
    });
  });
});
</script>

</body>

</html>