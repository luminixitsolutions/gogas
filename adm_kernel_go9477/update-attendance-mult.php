<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$optStr = '';
if (!empty($_SESSION['Admin']['Options2'])) {
    $optStr = (string)$_SESSION['Admin']['Options2'];
} elseif (!empty($_SESSION['Admin']['Options'])) {
    $optStr = (string)$_SESSION['Admin']['Options'];
}
$pageOptions = array();
foreach (explode(',', $optStr) as $op) {
    $op = trim($op);
    if ($op !== '') {
        $pageOptions[] = $op;
    }
}
if (!in_array('115', $pageOptions)) {
    header('Location: dashboard.php');
    exit;
}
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
  $sql12 = "SELECT id,ShopName,CustomerId FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63,3) AND OtherEmp=0  ORDER BY Fname";
  $row12 = getList($sql12);
  foreach($row12 as $result){
     ?>
  <option <?php if($_POST["UserId"] == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>">
    <?php echo $result['ShopName']." (".$result['CustomerId'].")"; ?></option>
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

$start_date = "$year-$month-01";
$total_days = date('t', strtotime($start_date));
$first_day  = date('N', strtotime($start_date));
$day = 1;

/* ===== FETCH ATTENDANCE ===== */
$attendance = [];
$weekoff_dates = [];
$modification_info = [];

// Fetch attendance records
$sqlAtt = "
SELECT CreatedDate,
MAX(CASE WHEN Type=1 THEN CreatedTime END) AS InTime,
MAX(CASE WHEN Type=2 THEN CreatedTime END) AS OutTime,
MAX(ModifiedBy) AS ModifiedBy,
MAX(ModifiedDate) AS ModifiedDate
FROM tbl_attendance
WHERE UserId='$UserId'
AND CreatedDate BETWEEN '$start_date' AND '".date('Y-m-t',strtotime($start_date))."'
GROUP BY CreatedDate
";

$res = getList($sqlAtt);

$attendance_data = [];
foreach($res as $r){
    if($r['InTime'] && $r['OutTime']){
        $date_key = $r['CreatedDate'];
        $attendance[$date_key] = array(
            'type' => 'working',
            'display' => 'In: '.date('h:i A',strtotime($r['InTime'])).
                         '<br>Out: '.date('h:i A',strtotime($r['OutTime']))
        );
        
        // Store modification info temporarily (will be overridden by attendance_log if available)
        if($r['ModifiedBy'] && $r['ModifiedDate']){
            $attendance_data[$date_key] = array(
                'modified_by' => $r['ModifiedBy'],
                'modified_date' => $r['ModifiedDate']
            );
        }
    }
}

// Fetch week off punches
$sqlWeekOff = "SELECT punch_date 
               FROM tbl_week_off_punch 
               WHERE user_id='$UserId' 
               AND punch_date BETWEEN '$start_date' AND '".date('Y-m-t',strtotime($start_date))."'";
$resWeekOff = getList($sqlWeekOff);

foreach($resWeekOff as $wo){
    $weekoff_dates[] = $wo['punch_date'];
    if(!isset($attendance[$wo['punch_date']])){
        $attendance[$wo['punch_date']] = array(
            'type' => 'weekoff-punch',
            'display' => '<b>W</b>'
        );
    }
}

// Fetch attendance log to get who modified records and when (PRIMARY SOURCE)
$sqlLog = "
SELECT 
    l.AttDate,
    l.modifieddate,
    l.modifiedby,
    u.Fname AS modified_by_name,
    l.action
FROM tbl_attendance_log l
LEFT JOIN tbl_users u ON u.id = l.modifiedby
WHERE l.userid = '$UserId'
  AND MONTH(l.AttDate) = '$month'
  AND YEAR(l.AttDate) = '$year'
ORDER BY l.id DESC
";

$logRows = getList($sqlLog);

// Get latest modification for each date (attendance_log is the primary source)
foreach ($logRows as $row) {
    // Use attendance_log as primary source, override any existing info
    $modification_info[$row['AttDate']] = array(
        'modified_by' => $row['modifiedby'],
        'modified_by_name' => $row['modified_by_name'] ? $row['modified_by_name'] : 'Unknown',
        'modified_date' => $row['modifieddate'],
        'action' => $row['action']
    );
}

// If no attendance_log entry, use ModifiedBy/ModifiedDate from tbl_attendance
foreach($attendance_data as $date_key => $att_data){
    if(!isset($modification_info[$date_key]) && isset($att_data['modified_by']) && isset($att_data['modified_date'])){
        $modification_info[$date_key] = array(
            'modified_by' => $att_data['modified_by'],
            'modified_date' => $att_data['modified_date']
        );
    }
}

// Get modifier names for all modified dates that don't have names yet
$all_modifier_ids = [];
foreach($modification_info as $info){
    if(isset($info['modified_by']) && !isset($info['modified_by_name'])){
        $all_modifier_ids[] = $info['modified_by'];
    }
}

if(count($all_modifier_ids) > 0){
    $modifier_ids_str = implode(',', array_unique($all_modifier_ids));
    $sqlModifiers = "SELECT id, Fname FROM tbl_users WHERE id IN ($modifier_ids_str)";
    $resModifiers = getList($sqlModifiers);
    $modifier_names = [];
    foreach($resModifiers as $mod){
        $modifier_names[$mod['id']] = $mod['Fname'];
    }
    
    // Add modifier names to modification info
    foreach($modification_info as $date => &$info){
        if(isset($info['modified_by']) && !isset($info['modified_by_name'])){
            if(isset($modifier_names[$info['modified_by']])){
                $info['modified_by_name'] = $modifier_names[$info['modified_by']];
            } else {
                $info['modified_by_name'] = 'Unknown';
            }
        }
    }
}
?>

<style>
.date-cell{
    min-height:110px;
    padding:6px;
    cursor:pointer;
    position:relative;
}
.date-cell.selected{
    border:2px solid #ff9800;
    box-shadow:0 0 6px rgba(0,0,0,.3);
}
.date-cell.absent{background:#f8d7da;}
.date-cell.working{background:#e2f5f7;}
.date-cell .mod-info{
    font-size:9px;
    margin-top:3px;
    color:#666;
    border-top:1px dashed #ccc;
    padding-top:2px;
    line-height:1.2;
}
.date-cell .mod-info strong{
    color:#007b8f;
}
</style>

<br>

<div class="calendar-container">
    <h3 style="text-align:center;color:#007b8f;font-weight:700;">
        Attendance Calendar - <?php echo date('F Y', strtotime($start_date)); ?>
    </h3>

    <table class="table table-bordered text-center">
<thead>
<tr>
<th>Mon</th><th>Tue</th><th>Wed</th>
<th>Thu</th><th>Fri</th><th>Sat</th><th>Sun</th>
</tr>
</thead>
<tbody>

<tr>
<?php for($i=1;$i<$first_day;$i++) echo "<td></td>"; ?>

<?php
for($i=$first_day;$i<=7;$i++){
    $date_str = sprintf('%04d-%02d-%02d',$year,$month,$day);

    if(isset($attendance[$date_str])){
        $class = $attendance[$date_str]['type'];
        $display = $attendance[$date_str]['display'];
    }else{
        $class = "absent";
        $display = "A";
    }
    
    // Get modification info if available
    $mod_info_html = "";
    if(isset($modification_info[$date_str])){
        $mod = $modification_info[$date_str];
        $mod_by_name = isset($mod['modified_by_name']) ? htmlspecialchars($mod['modified_by_name']) : 'Unknown';
        $mod_date = '';
        if(isset($mod['modified_date']) && $mod['modified_date'] && $mod['modified_date'] != '0000-00-00'){
            try {
                $mod_date = date('d/m/Y', strtotime($mod['modified_date']));
            } catch(Exception $e){
                $mod_date = '';
            }
        }
        if($mod_date || $mod_by_name != 'Unknown'){
            $mod_info_html = "<div class='mod-info'>
                                <strong>Modified:</strong><br>
                                By: $mod_by_name".($mod_date ? "<br>Date: $mod_date" : "")."
                              </div>";
        }
    }

    echo "<td>
    <div class='date-cell $class'
         data-date='$date_str'
         onclick='toggleDateSelection(this)'>
        <small>".date('d M',strtotime($date_str))."</small><br>
        $display
        $mod_info_html
    </div>
    </td>";
    $day++;
}
echo "</tr>";

/* ===== REMAINING ROWS ===== */
while($day <= $total_days){
    echo "<tr>";
    for($i=1;$i<=7;$i++){
        if($day > $total_days){
            echo "<td></td>";
        }else{
            $date_str = sprintf('%04d-%02d-%02d',$year,$month,$day);

            if(isset($attendance[$date_str])){
                $class = $attendance[$date_str]['type'];
                $display = $attendance[$date_str]['display'];
            }else{
                $class = "absent";
                $display = "A";
            }
            
            // Get modification info if available
            $mod_info_html = "";
            if(isset($modification_info[$date_str])){
                $mod = $modification_info[$date_str];
                $mod_by_name = isset($mod['modified_by_name']) ? htmlspecialchars($mod['modified_by_name']) : 'Unknown';
                $mod_date = '';
                if(isset($mod['modified_date']) && $mod['modified_date'] && $mod['modified_date'] != '0000-00-00'){
                    try {
                        $mod_date = date('d/m/Y', strtotime($mod['modified_date']));
                    } catch(Exception $e){
                        $mod_date = '';
                    }
                }
                if($mod_date || $mod_by_name != 'Unknown'){
                    $mod_info_html = "<div class='mod-info'>
                                        <strong>Modified:</strong><br>
                                        By: $mod_by_name".($mod_date ? "<br>Date: $mod_date" : "")."
                                      </div>";
                }
            }

            echo "<td>
            <div class='date-cell $class'
                 data-date='$date_str'
                 onclick='toggleDateSelection(this)'>
                <small>".date('d M',strtotime($date_str))."</small><br>
                $display
                $mod_info_html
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
<!-- SELECTED COUNT -->
<div class="text-center mt-2">
    <span id="selectedCount" style="display:none; color:#007b8f; font-weight:bold; font-size:14px;"></span>
</div>

<!-- ACTION BUTTONS -->
<div class="text-center mt-3">
    <button type="button" class="btn btn-secondary mr-2" onclick="clearSelections()">
        Clear Selection
    </button>
    <button class="btn btn-success" onclick="openAttendanceModal()">
        Submit Attendance (<span id="selectedCountBtn">0</span>)
    </button>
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
            <label class="form-label">Selected Dates</label>
            <textarea id="show_date" class="form-control" rows="3" readonly></textarea>
            <small class="text-muted">You can mark attendance for multiple dates at once</small>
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
// Store selected dates
let selectedDates = [];

// Toggle date selection
function toggleDateSelection(element) {
    const date = $(element).data('date');
    const index = selectedDates.indexOf(date);
    
    if (index > -1) {
        // Deselect
        selectedDates.splice(index, 1);
        $(element).removeClass('selected');
    } else {
        // Select
        selectedDates.push(date);
        $(element).addClass('selected');
    }
    
    // Update selected count display
    updateSelectedCount();
}

// Update selected count display
function updateSelectedCount() {
    const count = selectedDates.length;
    if (count > 0) {
        $('#selectedCount').text(count + ' date(s) selected').show();
        $('#selectedCountBtn').text(count);
    } else {
        $('#selectedCount').hide();
        $('#selectedCountBtn').text('0');
    }
}

// Clear all selections
function clearSelections() {
    selectedDates = [];
    $('.date-cell').removeClass('selected');
    updateSelectedCount();
}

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
                // Clear selections when calendar reloads
                clearSelections();
            }
        });
    }
}

// Auto reload calendar on change
$('#UserId, #month, #year').on('change', function(){
    loadCalendar();
    clearSelections();
});

function openAttendanceModal(){
    // Get employee info
    const userId = $('#UserId').val();
    const month = $('#month').val();
    const year = $('#year').val();
    
    if (!userId) {
        alert('Please select an employee first');
        return;
    }
    
    if (selectedDates.length === 0) {
        alert('Please select at least one date from the calendar');
        return;
    }
    
    // Get employee name
    const empName = $('#UserId option:selected').text();
    
    // Format dates for display
    const formattedDates = selectedDates.map(date => {
        const d = new Date(date);
        return d.toLocaleDateString('en-GB', { day: '2-digit', month: 'short', year: 'numeric' });
    }).join('\n');
    
    // Set form values
    $('#emp_id').val(userId);
    $('#emp_name').val(empName);
    $('#show_date').val(formattedDates);
    
    // Show modal
    $('#attendanceModal').modal('show');
}

 $(document).ready(function() {
    $("#attendanceForm").submit(function (e) {
        e.preventDefault();
        
        let att_type = $('#att_type').val();
        if(att_type == ''){
            alert("Please Select Mark Type");
            return false;
        }
        
        if(selectedDates.length === 0){
            alert("Please select at least one date from the calendar");
            return false;
        }
        
        // Prepare form data
        let formData = new FormData(this);
        formData.append('dates', JSON.stringify(selectedDates));
        
        // Show loading
        const submitBtn = $(this).find('button[type="submit"]');
        const originalText = submitBtn.text();
        submitBtn.prop('disabled', true).text('Saving...');
        
        $.ajax({
            url: "save-mult-attendance.php",
            type: "POST",
            data: formData,
            contentType: false,
            processData: false,
            success: function (response) {
                console.log(response);
                
                try {
                    const result = JSON.parse(response);
                    
                    if(result.status === 'success'){
                        // Store a copy of selected dates before clearing
                        const datesToUpdate = [...selectedDates];
                        
                        // Update all selected date cells
                        datesToUpdate.forEach(function(date) {
                            const dateCell = $('.date-cell[data-date="' + date + '"]');
                            const dayText = new Date(date).toLocaleDateString('en-GB', {
                                day: '2-digit',
                                month: 'short'
                            });
                            
                            let in_time = $('input[name="in_time"]').val();
                            let out_time = $('input[name="out_time"]').val();
                            
                            // TYPE = 1 → PRESENT
                            if(att_type == "1"){
                                dateCell
                                    .removeClass('absent weekoff-punch selected')
                                    .addClass('working')
                                    .css("background", "#e2f5f7");
                                
                                dateCell.html(`
                                    <small>${dayText}</small><br>
                                    In: ${in_time}<br>
                                    Out: ${out_time}
                                `);
                            }
                            // TYPE = 2 → WEEK OFF
                            else if(att_type == "2"){
                                dateCell
                                    .removeClass('absent working selected')
                                    .addClass('weekoff-punch')
                                    .css("background", "#fff3cd");
                                
                                dateCell.html(`
                                    <small>${dayText}</small><br>
                                    <b>W</b>
                                `);
                            }
                            // TYPE = 3 → ABSENT
                            else if(att_type == "3"){
                                dateCell
                                    .removeClass('working weekoff-punch selected')
                                    .addClass('absent')
                                    .css("background", "#f8d7da");
                                
                                dateCell.html(`
                                    <small>${dayText}</small><br>
                                    A
                                `);
                            }
                        });
                        
                        // Store count before clearing
                        const savedCount = selectedDates.length;
                        
                        // Clear selections after successful save
                        clearSelections();
                        
                        alert("Attendance saved successfully for " + savedCount + " date(s)!");
                    } else {
                        alert("Error: " + (result.message || "Failed to save attendance"));
                    }
                } catch(e) {
                    console.error("Error parsing response:", e);
                    // If response is not JSON, assume success
                    alert("Attendance saved successfully!");
                }
                
                $('#attendanceModal').modal('hide');
                submitBtn.prop('disabled', false).text(originalText);
            },
            error: function(xhr, status, error) {
                console.error("AJAX Error:", error);
                alert("Error saving attendance. Please try again.");
                submitBtn.prop('disabled', false).text(originalText);
            }
        });
    });
 });
</script>

</body>

</html>