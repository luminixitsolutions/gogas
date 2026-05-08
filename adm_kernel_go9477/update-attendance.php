<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage="Day-Attendance";
$Page = "Day-Attendance";
?> 
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title>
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
    </style>
     <style>
  body {
    font-family: 'Segoe UI', Arial, sans-serif;
    background: #fff;
    margin: 0;
    padding: 0;
  }

  .slip-container {
    max-width: 900px;
    margin: 0 auto;
    background: #fff;
    padding: 30px 40px;
    position: relative;
  }

  /* Header */
  .header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    border-bottom: 2px solid #007b8f;
    padding-bottom: 10px;
    margin-bottom: 20px;
  }

  .header-left {
    display: flex;
    align-items: center;
    gap: 15px;
  }

  .header-left img {
    width: 70px;
    height: 70px;
    object-fit: contain;
  }

  .company-info h2 {
    margin: 0;
    font-size: 22px;
    color: #007b8f;
    font-weight: 700;
  }

  .company-info p {
    margin: 3px 0;
    font-size: 13px;
    color: #333;
  }

  /* Info Section */
  .info-row {
    display: flex;
    justify-content: space-between;
    flex-wrap: wrap;
    margin-bottom: 20px;
  }

  .employee-info {
    width: 55%;
  }

  .employee-info p {
    margin: 4px 0;
    font-size: 14px;
  }

  .attendance-summary {
    width: 40%;
    border: 1px solid #007b8f;
    border-radius: 4px;
    font-size: 14px;
    background: #f9fcfc;
  }

  .attendance-summary table {
    width: 100%;
    border-collapse: collapse;
  }

  .attendance-summary th,
  .attendance-summary td {
    border: 1px solid #007b8f;
    padding: 6px 10px;
    text-align: right;
    font-size: 13px;
  }

  .attendance-summary th {
    background: #e2f5f7;
    text-align: left;
    font-weight: bold;
    color: #007b8f;
  }

  /* Salary Table */
  table.salary-table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 10px;
  }

  .salary-table th,
  .salary-table td {
    border: 1px solid #ccc;
    padding: 8px 12px;
    font-size: 14px;
  }

  .salary-table th {
    background: #e2f5f7;
    color: #007b8f;
    font-weight: bold;
  }

  .salary-table .section-title {
    background: #007b8f;
    color: #fff;
    font-weight: bold;
  }

  .salary-table .right {
    text-align: right;
  }

  /* Calendar Styles */
  .calendar-container {
    margin-top: 30px;
    page-break-before: always;
  }

  .calendar {
    width: 100%;
    border-collapse: collapse;
    text-align: center;
  }

  .calendar th {
    background: #0F5A4A;
    color: #fff;
    padding: 8px;
  }

  .calendar td {
    border: 1px solid #ccc;
    width: 14.2%;
    vertical-align: top;
    height: 0px;
    padding: 6px;
    font-size: 13px;
  }

  .date-cell {
    background: #f9fcfc;
    border-radius: 6px;
    padding: 6px;
    color: #333;
    line-height: 1.4em;
  }

  .date-cell small {
    font-weight: bold;
    color: #007b8f;
  }

  .date-cell.working { background: #e2f5f7; color: #007b8f; }
  .date-cell.off { background: #ffe6e6; }
  .date-cell.absent { background: #f8d7da; color: #721c24; }

  /* Footer on all pages */
  @page {
    size: A4;
    margin: 15mm;
    @bottom-center {
      content: element(footer);
    }
  }

  .footer-note {
    position: running(footer);
    font-size: 12px;
    color: #555;
    border-top: 1px dashed #ccc;
    text-align: center;
    padding-top: 5px;
    margin-top: 10px;
  }

  /* Print Optimization */
  @media print {
    html, body {
      background: #fff !important;
      margin: 0 !important;
      padding: 0 !important;
      overflow: visible !important;
      -webkit-print-color-adjust: exact !important;
      color-adjust: exact !important;
    }

    * {
      box-shadow: none !important;
      text-shadow: none !important;
      filter: none !important;
      transition: none !important;
      animation: none !important;
    }

    .slip-container {
      border: none !important;
      box-shadow: none !important;
      margin: 0 !important;
      padding: 15mm !important;
    }

    table, tr, td, th {
      page-break-inside: avoid !important;
      border-collapse: collapse !important;
    }

    .calendar-container {
      page-break-before: always !important;
    }

    .footer-note {
      border-top: none !important;
      font-size: 11px !important;
      color: #666 !important;
      position: fixed;
      bottom: 0;
      left: 0;
      right: 0;
    }

    .print-button {
      display: none !important;
    }
  }

  .print-button {
    margin-top: 20px;
    text-align: right;
  }

  .print-button button {
    background: #007b8f;
    color: #fff;
    padding: 8px 16px;
    border: none;
    border-radius: 4px;
    cursor: pointer;
    font-size: 14px;
  }

  .print-button button:hover {
    background: #005f6b;
  }
  
  .absent-click {
    display: inline-block;
    padding: 4px 10px;
    border-radius: 4px;
    background: #dc3545;
    color: #fff;
    font-weight: bold;
    cursor: pointer;        /* âœ… SHOW HAND POINTER */
    transition: all 0.2s ease-in-out;
}

.absent-click:hover {
    background: #b02a37;
    transform: scale(1.08);
    box-shadow: 0 3px 8px rgba(0,0,0,0.25);
}
.date-cell.weekoff-punch {
    background: #fff3cd;
    color: #856404;
    font-weight: bold;
}
.date-cell.weekoff-punch::after {
    content: "Week Off Punch";
    display: none;
    position: absolute;
    background: #333;
    color: #fff;
    font-size: 11px;
    padding: 4px 6px;
    border-radius: 4px;
}

.date-cell.weekoff-punch:hover::after {
    display: block;
}

.date-cell.working { background: #e2f5f7; color: #007b8f; }
.date-cell.weekoff-punch { background: #fff3cd; color: #856404; }
.date-cell.absent { background: #f8d7da; color: #721c24; }
.date-cell.weekoff-punch b {
    font-size: 16px;
}
.present-click,
.weekoff-click,
.off-click,
.absent-click {
    cursor: pointer;
    font-weight: bold;
}

</style>
     <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

             <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


            <div class="layout-container">

                

              <?php 
$showCalendar = false;

if(isset($_POST['submit'])){
    $UserId = $_POST['UserId'];
    $month  = $_POST['month'];
    $year   = $_POST['year'];
    $showCalendar = true;
}
?>
                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0">Update Attendance</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                <form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">
                                    <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
                                    <input type="hidden" name="action" value="Save" id="action">
                                    <div class="form-row">
                                       
                                       
  <div class="form-group col-md-5">
<label class="form-label"> Employee<span class="text-danger">*</span></label>
 <select class="select2-demo form-control" name="UserId" id="UserId" required>
<option selected="" value="">Select Employee</option>
 <?php 
  $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0  ORDER BY Fname";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
  <option <?php if($_POST["UserId"] == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['Fname']." (".$result['Phone'].")"; ?></option>
<?php } ?>
</select>
<div class="clearfix"></div>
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

<div class="form-group col-md-3" style="padding-top: 30px;">
                                    <button type="submit" class="btn btn-primary btn-finish" name="submit"> Show Calendar</button>
                                    </div>
                                    </div>
                                    <!-- <button id="growl-default" class="btn btn-default">Default</button> -->
                                    
                                </form>
                                
                             <?php if($showCalendar){ 
//echo $UserId;

// âœ… Employee Name (Safe)
$empRow  = getRecord("SELECT Fname FROM tbl_users WHERE id='$UserId'");
$EmpName = $empRow['Fname'] ?? 'Employee';

// âœ… Attendance Display Array
$attendance_display = [];

$start_date = "$year-$month-01";
$end_date   = date("Y-m-t", strtotime($start_date));

// âœ… Fetch In / Out Together
$sqlAtt = "
SELECT CreatedDate,
       MAX(CASE WHEN Type=1 THEN CreatedTime END) AS InTime,
       MAX(CASE WHEN Type=2 THEN CreatedTime END) AS OutTime
FROM tbl_attendance
WHERE UserId='$UserId'
AND CreatedDate BETWEEN '$start_date' AND '$end_date'
GROUP BY CreatedDate
";
$resAtt = getList($sqlAtt);

foreach($resAtt as $row){
    $in  = trim($row['InTime'] ?? '');
    $out = trim($row['OutTime'] ?? '');

    if($in != '' && $out != ''){
        $in12  = date("h:i A", strtotime($in));
        $out12 = date("h:i A", strtotime($out));

        $attendance_display[$row['CreatedDate']] =
            "In: $in12<br>Out: $out12";
    }
}
?>

<br>

<div class="calendar-container">
    <h3 style="text-align:center;color:#007b8f;font-weight:700;">
        Attendance Calendar - <?php echo date('F Y', strtotime($start_date)); ?>
    </h3>

    <table class="calendar">
        <thead>
            <tr>
                <th>Mon</th><th>Tue</th><th>Wed</th>
                <th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th>
            </tr>
        </thead>
        <tbody>

<?php
$first_day  = date('N', strtotime($start_date)); 
$total_days = date('t', strtotime($start_date));
$day = 1;

/* ==================================================
   LOAD ATTENDANCE LOG (USE AttDate)
================================================== */
$logData = [];

$sqlLog = "
SELECT 
    l.AttDate,l.modifieddate,
    u.Fname AS modified_by,
    l.action
FROM tbl_attendance_log l
LEFT JOIN tbl_users u ON u.id = l.modifiedby
WHERE l.userid = '$UserId'
  AND MONTH(l.AttDate) = '$month'
  AND YEAR(l.AttDate) = '$year'
ORDER BY l.id DESC
";

$logRows = getList($sqlLog);

/* If multiple edits on same date → take latest */
foreach ($logRows as $row) {
    if (!isset($logData[$row['AttDate']])) {
        $logData[$row['AttDate']] = [
            'name'   => $row['modified_by'],
            'action' => $row['action'],
            'date'   => $row['modifieddate'],
        ];
    }
}
?>

<style>
.date-cell{
    min-height:90px;
    padding:8px;
}
.updated-by{
    font-size:11px;
    color:#c0392b; /* red like your screenshot */
    margin-top:6px;
    font-style: italic;
}
.updated-by .upd-date{
    font-size:10px;
    color:#888;
}
</style>

<?php
/* ==================================================
   FIRST ROW
================================================== */
echo "<tr>";
for($i=1; $i<$first_day; $i++) echo "<td></td>";

for($i=$first_day; $i<=7; $i++){
    $date_str = sprintf('%04d-%02d-%02d',$year,$month,$day);
    $day_name = date('D', strtotime($date_str));

    $weekoff_row = getRecord("SELECT COUNT(*) AS cnt 
        FROM tbl_week_off_punch 
        WHERE user_id='$UserId' 
        AND punch_date='$date_str' 
        AND status='active'");
    $hasWeekOffPunch = $weekoff_row['cnt'] > 0;

    $cellId = "cell_" . $date_str;

    if(isset($attendance_display[$date_str])){
        $display = "<span class='present-click' id='{$cellId}'
            onclick=\"openAttendanceModal('$UserId','$EmpName','$date_str','$cellId')\">
            {$attendance_display[$date_str]}</span>";
        $class = "working";
    }
    else if($hasWeekOffPunch){
        $display = "<span class='weekoff-click' id='{$cellId}'
            onclick=\"openAttendanceModal('$UserId','$EmpName','$date_str','$cellId')\">W</span>";
        $class = "weekoff-punch";
    }
    else if($MainBrEmp == 1 && $day_name == 'Sun'){
        $display = "<span class='off-click' id='{$cellId}'
            onclick=\"openAttendanceModal('$UserId','$EmpName','$date_str','$cellId')\">Weekly Off</span>";
        $class = "off";
    }
    else{
        $display = "<span class='absent-click' id='{$cellId}'
            onclick=\"openAttendanceModal('$UserId','$EmpName','$date_str','$cellId')\">A</span>";
        $class = "absent";
    }

    /* UPDATED BY INFO */
    $updatedHtml = '';
    if(isset($logData[$date_str])){
        $updatedHtml = "
            <div class='updated-by'>
                By: {$logData[$date_str]['name']}
            </div>";
    }

    echo "<td>
        <div class='date-cell $class'>
            <small>".date('d M',strtotime($date_str))."</small><br>
            $display
            $updatedHtml
        </div>
    </td>";
    $day++;
}
echo "</tr>";

/* ==================================================
   REMAINING ROWS
================================================== */
while($day <= $total_days){
    echo "<tr>";
    for($i=1; $i<=7; $i++){
        if($day > $total_days){
            echo "<td></td>";
        } else {

            $date_str = sprintf('%04d-%02d-%02d',$year,$month,$day);
            $day_name = date('D', strtotime($date_str));

            $weekoff_row = getRecord("SELECT COUNT(*) AS cnt 
                FROM tbl_week_off_punch 
                WHERE user_id='$UserId' 
                AND punch_date='$date_str' 
                AND status='active'");
            $hasWeekOffPunch = $weekoff_row['cnt'] > 0;

            $cellId = "cell_" . $date_str;

            if(isset($attendance_display[$date_str])){
                $display = "<span class='present-click' id='{$cellId}'
                    onclick=\"openAttendanceModal('$UserId','$EmpName','$date_str','$cellId')\">
                    {$attendance_display[$date_str]}</span>";
                $class = "working";
            }
            else if($hasWeekOffPunch){
                $display = "<span class='weekoff-click' id='{$cellId}'
                    onclick=\"openAttendanceModal('$UserId','$EmpName','$date_str','$cellId')\">W</span>";
                $class = "weekoff-punch";
            }
            else if($MainBrEmp == 1 && $day_name == 'Sun'){
                $display = "<span class='off-click' id='{$cellId}'
                    onclick=\"openAttendanceModal('$UserId','$EmpName','$date_str','$cellId')\">Weekly Off</span>";
                $class = "off";
            }
            else{
                $display = "<span class='absent-click' id='{$cellId}'
                    onclick=\"openAttendanceModal('$UserId','$EmpName','$date_str','$cellId')\">A</span>";
                $class = "absent";
            }

            $updatedHtml = '';
if(isset($logData[$date_str])){
    $updName = $logData[$date_str]['name'];
    $updDate = $logData[$date_str]['date']; // modifieddate

    $updatedHtml = "
        <div class='updated-by'>
            By: {$updName}<br>
            <span class='upd-date'>".date('d M Y', strtotime($updDate))."</span>
        </div>";
}


            echo "<td>
                <div class='date-cell $class'>
                    <small>".date('d M',strtotime($date_str))."</small><br>
                    $display
                    $updatedHtml
                </div>
            </td>";
            $day++;
        }
    }
    echo "</tr>";
}
?>

        </tbody>
    </table>
</div>

<?php } ?>




                            </div>
                        </div>




<div class="modal fade" id="attendanceModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      
      <div class="modal-header">
        <h5 class="modal-title">Mark Attendance</h5>
        <button type="button" class="close" data-dismiss="modal">&times;</button>

      </div>

     <form id="attendanceForm">

        <div class="modal-body">

          <input type="hidden" name="emp_id" id="emp_id">
          <input type="hidden" name="att_date" id="att_date">
            
             <div class="mb-3">
            <label class="form-label">Type</label>
            <select class="form-control" id="att_type" name="att_type" required>
                <option selected value="">Select Type</option>
                <option value="1">Present Attendance</option>
                <option value="3">Abscent Attendance</option>
                <option value="2">Week Off</option>
            </select>
          </div>
          
          <div class="mb-3">
            <label class="form-label">Employee</label>
            <input type="text" id="emp_name" class="form-control" readonly>
          </div>

          <div class="mb-3">
            <label class="form-label">Date</label>
            <input type="text" id="show_date" class="form-control" readonly>
          </div>

          <div class="mb-3">
    <label class="form-label">In Time</label>
    <input type="time" name="in_time" class="form-control" required value="10:30">
</div>

<div class="mb-3">
    <label class="form-label">Out Time</label>
    <input type="time" name="out_time" class="form-control" required value="19:30">
</div>


          <div class="mb-3">
            <label class="form-label">Reason</label>
            <textarea name="comment" class="form-control" rows="2" required> </textarea>
          </div>

        </div>

        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Save Attendance</button>
        </div>

      </form>

    </div>
  </div>
</div>

                    </div>


                    <?php include_once 'footer.php'; ?>
                </div>

            </div>

        </div>

        <div class="layout-overlay layout-sidenav-toggle"></div>
    </div>


    <?php include_once 'footer_script.php'; ?>

    <script>
function loadCalendar() {
    let userId = $('#UserId').val();
    let month  = $('#month').val();
    let year   = $('#year').val();

    if(userId && month && year){
        $.ajax({
            url: 'ajax-load-attendance-calendar.php',
            type: 'POST',
            data: { userId:userId, month:month, year:year },
            success:function(data){
                $('#calendar_container').html(data);
            }
        });
    }
}

// Auto reload calendar on change
$('#UserId, #month, #year').on('change', function(){
    loadCalendar();
});

window.clickedCellId = "";

function openAttendanceModal(empId, empName, date, cellId){
    window.clickedCellId = cellId;

    $('#emp_id').val(empId);
    $('#att_date').val(date);
    $('#emp_name').val(empName);
    $('#show_date').val(date);

    $('#attendanceModal').modal('show');
}

 $(document).ready(function() {
$("#attendanceForm").submit(function (e) {
        e.preventDefault();
        let formData = new FormData(this);
        let att_type = $('#att_type').val();
        if(att_type == ''){
            alert("Please Select Mark Type");
        }
        else{
        $.ajax({
            url: "save-attendance.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
        success: function (response) {
        console.log(response);

    $('#attendanceModal').modal('hide');

    let cellSpan = $("#" + window.clickedCellId);
    let cellBox  = cellSpan.closest('.date-cell');

    let att_type = $('#att_type').val();
    let in_time  = $('input[name="in_time"]').val();
    let out_time = $('input[name="out_time"]').val();

    // âœ… Get date from hidden field
    let showDate = $('#show_date').val();
    let dayText  = new Date(showDate).toLocaleDateString('en-GB', {
        day: '2-digit',
        month: 'short'
    });

    // âœ… TYPE = 1 â†’ PRESENT (SHOW IN/OUT BLOCK)
    if(att_type == "1"){

        cellBox
            .removeClass('absent weekoff-punch')
            .addClass('working')
            .css("background", "#e2f5f7");

        cellBox.html(`
            <small>${dayText}</small><br>
            In: ${in_time}<br>
            Out: ${out_time}
        `);
    }

    // âœ… TYPE = 2 â†’ WEEK OFF (SHOW W BLOCK)
    else if(att_type == "2"){

        cellBox
            .removeClass('absent working')
            .addClass('weekoff-punch')
            .css("background", "#fff3cd");

        cellBox.html(`
            <small>${dayText}</small><br>
            <b>W</b>
        `);
    }

    //alert("Attendance Saved Successfully!");
}

            

        });
        }
    });
 });
</script>

</body>

</html>