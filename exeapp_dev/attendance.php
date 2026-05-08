<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Attendance";
$UserId = $_SESSION['User']['id'];
$sql11 = "SELECT * FROM tbl_users WHERE id='$UserId'";
$row11 = getRecord($sql11);
$Name = $row11['Fname']." ".$row11['Lname'];
$Phone = $row11['Phone'];
$EmailId = $row11['EmailId']; 
$Latitude = $row11['Lattitude']; 
$Longitude = $row11['Longitude']; 
$WorkingHrs = $row11['WorkingHrs']; 
$HoEmp = $row11['MainBrEmp']; 
$AssignFranchiseAttendance = $row11['AssignFranchiseAttendance'];


$sql22 = "SELECT Lattitude,Longitude FROM tbl_users WHERE id='".$row11['UnderFrId']."'";
$row22 = getRecord($sql22);
$FrLattitude = $row22['Lattitude'];
$FrLongitude = $row22['Longitude'];

$sql331 = "SELECT HandoverAmt FROM tbl_attendance WHERE HandoverUserId='$UserId' AND CreatedDate='".date('Y-m-d')."' LIMIT 1";
$rncnt331 = getRow($sql331);
$row331 = getRecord($sql331);
$ReceivedAmt = $row33['HandoverAmt'];

$CurrDate   = date('Y-m-d');
$TodayDay  = date('l'); // Monday, Tuesday...

$canMarkAttendance = true;
$attendanceMsg = "";

/* ============================
   CHECK WEEK OFF
============================ */
$sqlWeekOff = "SELECT WeekOffDay FROM tbl_users2 WHERE UserId='$UserId' LIMIT 1";
$rowWeekOff = getRecord($sqlWeekOff);

if (!empty($rowWeekOff['WeekOffDay'])) {
    // Example stored value: Sunday OR Monday,Tuesday
    $weekOffDays = array_map('trim', explode(',', $rowWeekOff['WeekOffDay']));

    if (in_array($TodayDay, $weekOffDays)) {
        $canMarkAttendance = false;
        $attendanceMsg = "Today is your week off";
    }
}

/* ============================
   CHECK HOLIDAY (ONLY DATE)
============================ */
if ($canMarkAttendance) {
    $sqlHoliday = "SELECT holiday_name, holiday_type 
                   FROM tbl_holiday_calendar 
                   WHERE holiday_date='$CurrDate' 
                   LIMIT 1";
    $rowHoliday = getRecord($sqlHoliday);

    if (!empty($rowHoliday)) {
        $canMarkAttendance = false;
        $attendanceMsg = "Today is Holiday : ".$rowHoliday['holiday_name'];
    }
}

$attendanceBannerType = ""; // success | warning | danger
$attendanceBannerIcon = "";
$attendanceBannerText = "";

if (!$canMarkAttendance) {
    if (stripos($attendanceMsg, 'week off') !== false) {
        $attendanceBannerType = "warning";
        $attendanceBannerIcon = "weekend";
        $attendanceBannerText = "Today is your weekly off. Enjoy your rest day 🌿";
    } else {
        $attendanceBannerType = "danger";
        $attendanceBannerIcon = "celebration";
        $attendanceBannerText = $attendanceMsg . " 🎉";
    }
}
?>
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
      <link rel="stylesheet" href="example/css/slim.min.css">
      
</head>

<style>
    .custom-control {
  line-height: 24px;
  padding-top: 5px;
}
/* ============================================
   BASE DESIGN – ELEGANT SOFT GLASS UI
============================================ */
body {
    background: linear-gradient(145deg, #eef0f7 0%, #dce0ed 100%);
    font-family: 'Roboto', sans-serif;
}

/* Main Glass Card */
.glass {
    background: rgba(255, 255, 255, 0.55);
    backdrop-filter: blur(12px);
    -webkit-backdrop-filter: blur(12px);
    border-radius: 18px;
    border: 1px solid rgba(255, 255, 255, 0.35);
    box-shadow: 0 8px 25px rgba(0,0,0,0.08);
    padding: 16px;
}

/* Header Card */
.glass-header {
    background: rgba(255,255,255,0.65);
    backdrop-filter: blur(14px);
    -webkit-backdrop-filter: blur(14px);
    border-radius: 18px;
    padding: 18px;
    box-shadow: 0 6px 18px rgba(0,0,0,0.12);
}

.page-title {
    font-size: 18px;
    font-weight: 700;
    color: #333;
}

.muted {
    color: #7c7f8c;
    font-size: 13px;
}

/* BUTTON ROW OUTSIDE CARD */
.button-row {
    display: flex;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 18px;
    padding: 0 4px;
}

/* START BUTTON */
.btn-start {
    flex: 1;
    background: #d0e8ff;
    color: #1d4fa5 !important;
    border: none;
    padding: 12px 0;
    font-size: 15px;
    font-weight: 700;
    border-radius: 12px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.08);
}

/* END BUTTON */
.btn-end {
    flex: 1;
    background: #4C8FFB;
    color: #ffffff !important;
    border: none;
    padding: 12px 0;
    font-size: 15px;
    font-weight: 700;
    border-radius: 12px;
    box-shadow: 0 3px 10px rgba(0,0,0,0.12);
}

.btn-start:disabled,
.btn-end:disabled {
    opacity: 0.45;
    box-shadow: none;
}

/* Attendance Cards */
.att-card { margin-bottom: 12px; }

.att-inner {
    padding: 14px;
    border-radius: 14px;
    background: #ffffff;
    border: 1px solid #ebeef5;
    box-shadow: 0 4px 15px rgba(0,0,0,0.06);
}

.glass-success {
    background: #e6f9ef;
    border: 1px solid #b6f1cf;
}

.glass-danger {
    background: #fdecec;
    border: 1px solid #f7c4c4;
}

.att-time {
    font-size: 15px;
    font-weight: 700;
    color: #333;
}

.att-empty {
    font-size: 14px;
    color: #888;
}

/* Avatar */
.avatar-80 {
    width: 64px;
    height: 64px;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #fff;
    box-shadow: 0 4px 12px rgba(0,0,0,0.15);
}

.avatar-80 img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

/* Responsive */
@media (max-width: 600px) {
    .att-grid { display: block !important; }
}

/* ============================================
   MODAL FIX – CLEAR WHITE UI
============================================ */
.modal-backdrop.show {
    opacity: 0.6 !important;
    background: rgba(0,0,0,0.65) !important;
}

.modal-dialog {
    margin: 20px !important;
}

.modal-content {
    background: #ffffff !important;
    border-radius: 18px !important;
    border: none !important;
    box-shadow: 0 10px 40px rgba(0,0,0,0.25) !important;
    padding: 0 !important;
}

.modal-header {
    border-bottom: none !important;
    padding: 18px !important;
}

.modal-title {
    font-size: 18px;
    font-weight: 700;
    color: #222;
}

.modal-body {
    padding: 20px !important;
}

.modal-footer {
    border-top: none !important;
    justify-content: center !important;
    padding-bottom: 20px !important;
}

/* Inputs */
.modal-content input,
.modal-content select,
.modal-content textarea {
    background: #f7f9fc !important;
    border: 1px solid #dce1eb !important;
    border-radius: 12px !important;
    padding: 10px 14px !important;
    font-size: 15px !important;
    color: #333 !important;
}

.modal-content input:focus,
.modal-content select:focus,
.modal-content textarea:focus {
    border-color: #4C8FFB !important;
    box-shadow: 0 0 8px rgba(76,143,251,0.35) !important;
    outline: none !important;
}

/* Label Fix — no more hiding */
.modal-content label {
    font-size: 14px !important;
    font-weight: 600 !important;
    color: #444 !important;
    background: #ffffff !important;
    padding: 0 3px;
    position: relative;
    z-index: 20 !important;
}

/* Inputs always stay above everything */
.modal-content input,
.modal-content select {
    position: relative;
    z-index: 30 !important;
}

/* Close */
.modal-header .close {
    font-size: 32px !important;
    opacity: 1 !important;
    color: #333 !important;
}

/* Submit button */
.modal-footer button,
.modal-footer .btn {
    background: #4C8FFB !important;
    color: #fff !important;
    padding: 10px 24px !important;
    font-size: 15px;
    font-weight: 700;
    border-radius: 12px !important;
    border: none !important;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.modal-footer .btn:disabled {
    opacity: 0.45;
    box-shadow: none;
}

</style>
<!-- jQuery and Bootstrap JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <!-- Fixed navbar -->
        <?php include_once 'back-header.php'; ?> 
        
<?php 
$id = $_GET['id'];
$CurrDate = date('Y-m-d');

$sql8 = "SELECT ta.*,tu.Fname FROM tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId=tu.id WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate' AND ta.Type=1";
$rncnt8 = getRow($sql8);
$row8 = getRecord($sql8);

$sql9 = "SELECT ta.*,tu.Fname FROM tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId=tu.id WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate' AND ta.Type=2";
$rncnt9 = getRow($sql9);
$row9 = getRecord($sql9);
     
$sql7 = "SELECT ta.*,tu.Fname FROM tbl_attendance ta INNER JOIN tbl_users tu ON ta.UserId=tu.id WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate'  GROUP BY ta.CreatedDate ORDER BY ta.CreatedDate DESC LIMIT 1";
$rncnt7 = getRow($sql7);
$row7 = getRecord($sql7);

/*function distance($lat1, $lon1, $lat2, $lon2, $unit) {
  if (($lat1 == $lat2) && ($lon1 == $lon2)) {
    return 0;
  }
  else {
    $theta = $lon1 - $lon2;
    $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) +  cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
    $dist = acos($dist);
    $dist = rad2deg($dist);
    $miles = $dist * 60 * 1.1515;
    $unit = strtoupper($unit);

    if ($unit == "K") {
      return ($miles * 1.609344);
    } else if ($unit == "N") {
      return ($miles * 0.8684);
    } else {
      return $miles;
    }
  }
}

$tot_dist = round(distance($Latitude, $Longitude, $FrLattitude, $FrLongitude, "K"),1); */


if (!empty($AssignFranchiseAttendance)) {

    // clean comma list
    $AssignFranchiseAttendance = trim($AssignFranchiseAttendance, ', ');

    $sql44 = "
        SELECT id, Lattitude, Longitude 
        FROM tbl_users 
        WHERE id IN ($AssignFranchiseAttendance)
    ";

    $row44 = getList($sql44);

    $nearest_distance = null;
    $nearest_franchise_id = null;

    if ($row44 && count($row44) > 0) {

        foreach ($row44 as $result44) {

            $FrLattitude2  = $result44['Lattitude'];
            $FrLongitude2 = $result44['Longitude'];

            // skip invalid coordinates
            if (empty($FrLattitude2) || empty($FrLongitude2)) {
                continue;
            }

            $current_distance = round(
                distance($Latitude, $Longitude, $FrLattitude2, $FrLongitude2, "K"),
                2
            );

            if ($nearest_distance === null || $current_distance < $nearest_distance) {
                $nearest_distance = $current_distance;
                $nearest_franchise_id = $result44['id'];
            }
        }
    }

    // Final values
    $tot_dist   = $nearest_distance ?? 0;
    $nearest_id = $nearest_franchise_id;

} else {

    // fallback main franchise
    if (!empty($FrLattitude) && !empty($FrLongitude)) {
        $tot_dist = round(
            distance($Latitude, $Longitude, $FrLattitude, $FrLongitude, "K"),
            2
        );
    } else {
        $tot_dist = 0;
    }

    $nearest_id = null;
}


function distance($lat1, $lon1, $lat2, $lon2, $unit) {
    if (($lat1 == $lat2) && ($lon1 == $lon2)) {
        return 0;
    } else {
        $theta = $lon1 - $lon2;
        $dist = sin(deg2rad($lat1)) * sin(deg2rad($lat2)) 
              + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * cos(deg2rad($theta));
        $dist = acos($dist);
        $dist = rad2deg($dist);
        $miles = $dist * 60 * 1.1515;

        if ($unit == "K") {
            return ($miles * 1.609344); // KM
        } else if ($unit == "N") {
            return ($miles * 0.8684); // Nautical
        } else {
            return $miles; // Miles
        }
    }
}

//echo $tot_dist;
/*echo $tot_dist."<br>";
echo $nearest_id;*/

$workedHours = 0;
if ($rncnt8 > 0) { // if start time exists
    $startTime = strtotime($row8['CreatedTime']);
    $currentTime = time(); // until now
    $workedSeconds = $currentTime - $startTime;
    $workedHours = round($workedSeconds / 3600, 2); // in hours with 2 decimals
}
?>
<input type="hidden" id="workedHours" value="<?php echo $workedHours; ?>">
<input type="hidden" id="requiredHours" value="<?php echo $WorkingHrs; ?>">

<style>
    #map {height: 100%;}
    html, body {
      height: 100%;
      margin: 0;
      padding: 0;
    }
    #floating-panel {
      position: absolute;
      top: 10px;
      right: 1%;
      z-index: 5;
      background-color: #fff;
      border: 1px solid #999;
      text-align: center;
    }
    </style>
         <div class="main-container">
            <div class="container">

              <!-- CARD HEADER (No Buttons Inside) -->
<div class="glass glass-header mb-3">
  
    <?php if (!$canMarkAttendance) { ?>
        <div class="mt-3"
             style="
                background: <?php echo ($attendanceBannerType=='warning') ? '#fff7e6' : '#fdecec'; ?>;
                border: 1px solid <?php echo ($attendanceBannerType=='warning') ? '#ffd591' : '#f7c4c4'; ?>;
                border-radius: 14px;
                padding: 14px;
                display: flex;
                align-items: center;
                gap: 12px;
             ">
            <i class="material-icons"
               style="
                    font-size: 28px;
                    color: <?php echo ($attendanceBannerType=='warning') ? '#fa8c16' : '#d32f2f'; ?>;
               ">
                <?php echo $attendanceBannerIcon; ?>
            </i>

            <div>
                <div style="font-weight:700; font-size:15px; color:#333;">
                    Attendance Disabled
                </div>
                <div style="font-size:13px; color:#666; margin-top:2px;">
                    <?php echo $attendanceBannerText; ?>
                </div>
            </div>
        </div>
    <?php } else{?>
      <div class="page-title">
        <i class="material-icons" style="vertical-align: middle; margin-right:8px;">
            calendar_today
        </i>
        Today Attendance

        <div class="muted" style="font-size:12px; font-weight:500; margin-top:3px;">
            Welcome, <?php echo htmlspecialchars($Name); ?>
        </div>

        <div class="muted" style="font-size:13px; margin-top:4px;">
            Worked: <strong><?php echo $workedHours; ?>h</strong>
        </div>
    </div>

<?php } ?>
</div>

<!-- BUTTON ROW OUTSIDE THE CARD -->
<div class="button-row">
<?php if ($canMarkAttendance) { ?>
    <!-- START ATTENDANCE BUTTON -->
    <button type="button"
        class="btn-start"
        data-toggle="modal" 
        data-target="#myModal"
        <?php 
            $currentTime = date("H:i"); 
            if($HoEmp == 1){
                if($rncnt8 > 0){ echo "disabled"; }
            } else {
                if($rncnt8 > 0){ echo "disabled"; }
            }
        ?>>
        Start Attendance
    </button>

    <!-- END ATTENDANCE BUTTON -->
    <button type="button"
        id="endAttendanceBtn"
        class="btn-end"
        data-toggle="modal" 
        data-target="#myModal2"
        <?php 
            $currentTime = date("H:i"); 
            if($HoEmp == 1){
                if($rncnt9 > 0 || $rncnt8 == 0){ echo "disabled"; }
            } else {
                if($rncnt8 == 0){ echo "disabled"; }
            }
        ?>>
        End Attendance 
    </button>
<?php } ?>
</div>


                <?php include 'start-attendance.php';include 'end-attendance.php';?>

                <form id="validation-form" method="post" autocomplete="off">
                    <div class="att-grid row text-center mt-3" style="margin-top: 0 !important;">
                            <?php 
                                $i=1;
                                $row77 = getList($sql7);
                                foreach($row77 as $result){

                                        if($result['Type'] == 1){
                                            $Name = "Start";
                                        }
                                        else{
                                            $Name = "End";
                                        }

                                        $sql33 = "SELECT * FROM tbl_attendance WHERE CreatedDate='".$result['CreatedDate']."' AND UserId='$UserId' AND Type=1";
                                        $rncnt33 = getRow($sql33);
                                        $row33 = getRecord($sql33);

                                        $sql34 = "SELECT * FROM tbl_attendance WHERE CreatedDate='".$result['CreatedDate']."' AND UserId='$UserId' AND Type=2";
                                        $rncnt34 = getRow($sql34);
                                        $row34 = getRecord($sql34);

                                        if($rncnt33 > 0){
                                            $bgcolor = "background-color: #acf3ac;";
                                            $st_time = date("h:i a", strtotime(str_replace('-', '/',$row33['CreatedTime'])));
                                        }
                                        else{
                                            $bgcolor = "background-color: #f55d5d;";
                                            $st_time = "";
                                        }

                                        if($rncnt34 > 0){
                                            $bgcolor2 = "background-color: #acf3ac;";
                                            $ed_time = date("h:i a", strtotime(str_replace('-', '/',$row34['CreatedTime'])));
                                        }
                                        else{
                                            $bgcolor2 = "background-color: #f55d5d;";
                                            $ed_time = "";
                                        }
                            ?>
                                <!-- Date Card -->
                                <div class="col-12 col-sm-6 col-md-4 att-card">
                                    <div class="glass att-inner">
                                        <div style="display:flex; align-items:center; justify-content:space-between;">
                                            <div>
                                                <div class="att-date"><?php echo date("d/m/Y", strtotime(str_replace('-', '/',$result['CreatedDate']))); ?></div>
                                                <div class="muted" style="margin-top:4px;"><?php echo htmlspecialchars($result['Fname']); ?></div>
                                            </div>
                                            <div class="avatar-80">
                                                <!-- optional small icon -->
                                                <img src="logo33.png" alt="date">
                                            </div>
                                        </div>

                                        <hr style="border:0; border-top:1px solid rgba(255,255,255,0.04); margin:12px 0;">

                                        <div style="display:flex; gap:10px; align-items:center; justify-content:space-between;">
                                            <!-- Start Time -->
                                            <div style="flex:1;">
                                                <div class="<?php echo ($rncnt33>0)?'glass-success':'glass-danger'; ?> att-inner" style="padding:10px;">
                                                    <div class="att-time"><?php echo ($st_time!='')? $st_time : '<span class="att-empty">Not Marked</span>'; ?></div>
                                                    <div class="muted" style="font-size:12px; margin-top:6px;">Start</div>
                                                </div>
                                                <?php if($row33['Photo']!=''){?>
                                                <div style="margin-top:8px;">
                                                    <div class="avatar-80" style="cursor:pointer;" data-toggle="modal" data-target="#imageModal<?php echo $row33['id']; ?>">
                                                        <img src="../attendanceimages/<?php echo $row33['Photo']; ?>" alt="">
                                                    </div>
                                                    <!-- Image Modal -->
                                                    <div class="modal fade" id="imageModal<?php echo $row33['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel" aria-hidden="true">
                                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                          <div class="image-modal-body">
                                                            <div class="modal-close-btn" data-dismiss="modal" aria-label="Close">&times;</div>
                                                            <img src="../attendanceimages/<?php echo $row33['Photo']; ?>" alt="Full Image">
                                                          </div>
                                                        </div>
                                                      </div>
                                                    </div>
                                                </div>
                                                <?php } ?>
                                            </div>

                                            <!-- End Time -->
                                            <div style="flex:1;">
                                                <div class="<?php echo ($rncnt34>0)?'glass-success':'glass-danger'; ?> att-inner" style="padding:10px;">
                                                    <div class="att-time"><?php echo ($ed_time!='')? $ed_time : '<span class="att-empty">Not Marked</span>'; ?></div>
                                                    <div class="muted" style="font-size:12px; margin-top:6px;">End</div>
                                                </div>
                                                <?php if($row34['Photo']!=''){?>
                                                <div style="margin-top:8px;">
                                                    <div class="avatar-80" style="cursor:pointer;" data-toggle="modal" data-target="#imageModal2<?php echo $row34['id']; ?>">
                                                        <img src="../attendanceimages/<?php echo $row34['Photo']; ?>" alt="">
                                                    </div>
                                                    <!-- Image Modal -->
                                                    <div class="modal fade" id="imageModal2<?php echo $row34['id']; ?>" tabindex="-1" role="dialog" aria-labelledby="imageModalLabel2" aria-hidden="true">
                                                      <div class="modal-dialog modal-dialog-centered" role="document">
                                                        <div class="modal-content">
                                                          <div class="image-modal-body">
                                                            <div class="modal-close-btn" data-dismiss="modal" aria-label="Close">&times;</div>
                                                            <img src="../attendanceimages/<?php echo $row34['Photo']; ?>" alt="Full Image">
                                                          </div>
                                                        </div>
                                                      </div>
                                                    </div>
                                                </div>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            <?php $i++; } ?>
                            </div>
                       

                    <input type="hidden" id="srno" value="<?php echo $i;?>">
                    <input type="hidden" id="CurrDate" value="<?php echo date('Y-m-d');?>">
                    <input type="hidden" id="userid" value="<?php echo $UserId;?>">

                    <input type="hidden" id="SourceLat" name="SourceLat" value="<?php echo $Latitude;?>">
                    <input type="hidden" id="SourceLong" name="SourceLong" value="<?php echo $Longitude;?>">
                    <input type="hidden" id="SourceAddress" name="SourceAddress" value="">
                </form>
            </div>
        </div>
    </main>

    <!-- footer-->
    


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
    
     <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADZAncocVsQMiK8ebIDhli29nk5GWWydk&amp;callback=initMap"></script>
<script async defer src="https://maps.googleapis.com/maps/api/js?key=AIzaSyADZAncocVsQMiK8ebIDhli29nk5GWWydk&callback=init&libraries=places&v=weekly&channel=2"></script> 

<script type="text/javascript">
    var markers = [
        
        {
            "title": 'Your Location',
            "latitude": '<?php echo $Latitude;?>',
            "longitude": '<?php echo $Longitude;?>',
            "description": 'Your Location'
        },
        
        {
            "title": 'Franchise',
            "latitude": '<?php echo $FrLattitude;?>',
            "longitude": '<?php echo $FrLongitude;?>',
            "description": 'Franchise'
        },

        
    ];
    window.onload = function () {
        var mapOptions = {
            center: new google.maps.LatLng(markers[0].latitude, markers[0].longitude),
            zoom: 10,
            mapTypeId: google.maps.MapTypeId.ROADMAP
        };
        var map = new google.maps.Map(document.getElementById("dvMap"), mapOptions);
        var infoWindow = new google.maps.InfoWindow();
        var lat_lng = new Array();
        var latlngbounds = new google.maps.LatLngBounds();
        for (i = 0; i < markers.length; i++) {
            var data = markers[i]
            var myLatlng = new google.maps.LatLng(data.latitude, data.longitude);
            lat_lng.push(myLatlng);
            var marker = new google.maps.Marker({
                position: myLatlng,
                map: map,
                title: data.title
            });

            latlngbounds.extend(marker.position);
            (function (marker, data) {
                google.maps.event.addListener(marker, "click", function (e) {
                    infoWindow.setContent(data.title);
                    infoWindow.open(map, marker);
                });
            })(marker, data);
        }
        map.setCenter(latlngbounds.getCenter());
        map.fitBounds(latlngbounds);

        var service = new google.maps.DirectionsService();

        for (var i = 0; i < lat_lng.length; i++) {
            if ((i + 1) < lat_lng.length) {
                var src = lat_lng[i];
                var des = lat_lng[i + 1];

                service.route({
                    origin: src,
                    destination: des,
                    travelMode: google.maps.DirectionsTravelMode.WALKING
                }, function (result, status) {
                    if (status == google.maps.DirectionsStatus.OK) {
                        var path = new google.maps.MVCArray();
                        var poly = new google.maps.Polyline({
                            map: map,
                            strokeColor: '#4986E7'
                        });
                        poly.setPath(path);
                        for (var i = 0, len = result.routes[0].overview_path.length; i < len; i++) {
                            path.push(result.routes[0].overview_path[i]);
                        }
                    }
                });
            }
        }
    }
    
    
    
</script>



<script>
function checkLocKm(){
    var totdist = $('#totdist').val();
    if (Number(totdist) > 0.6) {   // 0.1 km = 100 meters
        $('#submit').attr('disabled',true);
        $('#errmsg').show();
    }
    else{
        $('#submit').attr('disabled',false);
        $('#errmsg').hide();
    }
}

/*function checkHoEmp(){
    var action = 'checkHoEmp';
    var  userid = $('#userid').val();
     $.ajax({
                url: "ajax_files/ajax_attendance.php",
                method: "POST",
                data: {
                    action: action,
                    userid:userid
                },
                success: function(data) {
                    //alert(data);
                    if(data == 1){
                     $('#submit').attr('disabled',false);
                     $('#errmsg').hide();
                    }
                    else{
                        if(userid==10503 || userid==10029 || userid==7941 || userid == 9952 || userid == 9180 || userid == 9615 || userid == 8671 || userid == 5967 || userid == 7458 || userid == 3287 || userid == 6017 || userid == 4954 || userid == 2941 || userid == 7869){
                            $('#submit').attr('disabled',false);
                            $('#errmsg').hide();
                        }
                        else{
                       checkLocKm(); 
                        }
                    }
                }  
           })
}*/

function checkHoEmp() {
    const userid = $('#userid').val();
    const $submit = $('#submit');
    const $errmsg = $('#errmsg');
    //const hoEmpIds = [2562,2748,2711,4088,10582,10663,1520,10503, 10029, 7941, 9952, 9180, 9615, 8671, 5967, 7458, 3287, 6017, 4954, 2941, 7869];

    $.post("ajax_files/ajax_attendance.php", { action: 'checkHoEmp', userid }, function (data) {
        // if (data == 1 || hoEmpIds.includes(parseInt(userid))) {
        if (data == 1) {
           /* $submit.prop('disabled', false);
            $errmsg.hide();*/
            checkLocKm();
        } 
        else if(data == 2){
            $submit.prop('disabled', false);
            $errmsg.hide();
        }
        else {
            checkLocKm();
        }
    });
}
function uploadImageSingle(prdid){
    //alert(prdid);
    var action = "save";
    var pageval = "attendance";
    Android.uploadImageSingle(''+prdid+'',''+action+'',''+pageval+'');
}

 $(document).ready(function() {
     
     $("#endAttendanceBtn").on("click", function(e){
        var worked = parseFloat($("#workedHours").val());
        var required = parseFloat($("#requiredHours").val());
        var hoemp = <?php echo $HoEmp;?>;
        if(hoemp == 1){}
        else{
        if(worked < required){
            e.stopImmediatePropagation(); // stop opening modal
            toastr.error("Your working hours are not completed yet! (" + worked + " / " + required + " hrs)", "Error", {timeOut: 5000});
            return false;
        }
        }
    });
    
     checkHoEmp();
     $('#validation-form').on('submit', function(e){
      e.preventDefault();  
      var userid = $('#userid').val();
      /*if(userid == 475){
          toastr.error('You Cant Mark Attendance. Contact HR Department...', 'Error', {timeOut: 5000});  
      }
      else{*/
     $.ajax({  
                url :"ajax_files/ajax_attendance.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                  //console.log(data);exit();
                 // alert(data);exit();
                     if(data == 0){
                         toastr.error('Please Fill Manager Checkpoint First', 'Error', {timeOut: 5000});  
                     }
                     else if(data == 2){
                         toastr.error('Please Fill BDM Checkpoint First', 'Error', {timeOut: 5000}); 
                          setTimeout(function(){ 
                           
                                        window.location.href="add-bdm-checklist.php";
                                        }, 3000);
                     }
                     else if(data == 1){
                         // Android.saveProductClick();
                    toastr.success('Attendance Successfully!', 'Success', {timeOut: 5000}); 
                        setTimeout(function(){ 
                           
                                        window.location.href="attendance.php";
                                        }, 3000);
                     }
                     else{
                        toastr.error('Please Upload Selfi/Photo', 'Error', {timeOut: 5000});  
                     }
                     
                  
                     
                      $('#submit').attr('disabled',false);
                    $('#submit').text('Update');
                }  
           })
     /* }*/
      });

     $('#validation-form2').on('submit', function(e){
      e.preventDefault();    
     $.ajax({  
                url :"ajax_files/ajax_attendance.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit2').attr('disabled','disabled');
     $('#submit2').text('Please Wait...');
    },
                success:function(data){ 
                  //console.log(data);exit();
                     
                    if(data == 1){
                        // Android.saveProductClick();
                    toastr.success('Attendance Successfully!', 'Success', {timeOut: 5000}); 
                        setTimeout(function(){ 
                                        window.location.href="attendance.php";
                                        }, 3000);
                     }
                     else{
                        toastr.error('Please Upload Selfi/Photo', 'Error', {timeOut: 5000});  
                     }
                    
                     
                      $('#submit2').attr('disabled',false);
                    $('#submit2').text('Update');
                }  
           })
      });
 });
function checkToday(){
    var CurrDate = $('#CurrDate').val();
    var srno = $('#srno').val();
    var userid = $('#userid').val();
    var action = "checkToday";
            $.ajax({
                url: "ajax_files/ajax_attendance.php",
                method: "POST",
                data: {
                    action: action,
                    date: CurrDate,
                    userid:userid
                },
                success: function(data) {
                    //alert(data);
                    if(data == 1){
                    $('#Attendance'+srno).prop("checked",true);
                    $('#Attendance'+srno).attr("disabled",true);
                    }
                    else{
                     $('#Attendance'+srno).prop("checked",false);   
                     $('#Attendance'+srno).attr("disabled",false);
                    }
                    
                }
            });
}
    function takeAttendance(date,userid,id){
         if($('#Attendance'+id).prop('checked') == true) {
            $('#Attendance'+id).val(1);
        }
        else{
           $('#Attendance'+id).val(0);
            }
            var status = $('#Attendance'+id).val();
            var SourceLat = $('#SourceLat').val();
            var SourceLong = $('#SourceLong').val();
            var SourceAddress = $('#SourceAddress').val();
        var action = "takeAttendance";
            $.ajax({
                url: "ajax_files/ajax_attendance.php",
                method: "POST",
                data: {
                    action: action,
                    date: date,
                    userid:userid,
                    status:status,
                    SourceLat:SourceLat,
                    SourceLong:SourceLong,
                    SourceAddress:SourceAddress
                },
                success: function(data) {
                    //console.log(data);exit();
                    if(status == 1){
                    $('#Attendance'+id).prop("checked",true);
                    $('#Attendance'+id).attr("disabled",true);
                    }
                    else{
                     $('#Attendance'+id).prop("checked",false);   
                     $('#Attendance'+id).attr("disabled",false);
                    }
                    
                }
            });

       
    }
    
    
    
    var map;
var directionsDisplay;
var geocoder = new google.maps.Geocoder();
var infowindow = new google.maps.InfoWindow();
var marker;
var marker2;
function initMap() {
currentLocation();
}
    
    function init() {
initMap();
}
    
    function currentLocation(){
     var SourceLat = $('#SourceLat').val();
    var SourceLong = $('#SourceLong').val();

    var latlng = new google.maps.LatLng(SourceLat, SourceLong);
    // This is making the Geocode request
    var geocoder = new google.maps.Geocoder();
    geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
        if (status !== google.maps.GeocoderStatus.OK) {
           // alert(status);
        }
        // This is checking to see if the Geoeode Status is OK before proceeding
        if (status == google.maps.GeocoderStatus.OK) {
            console.log(results);
            var address = (results[0].formatted_address);
            $('#SourceAddress').val(address);
        }
    });

     if (marker)
        marker.setMap(null);
var myLatlng = new google.maps.LatLng(SourceLat,SourceLong);
var mapOptions = {
zoom: 18,
center: myLatlng,
mapTypeId: google.maps.MapTypeId.ROADMAP,
disableDefaultUI: true,
};

 map = new google.maps.Map(document.getElementById("map"), mapOptions);

var iconBase = 'icons/Webp.net-gifmaker(14).gif';
marker = new google.maps.Marker({
map: map,
 icon: {
   url: iconBase,
   size: new google.maps.Size(20, 80),
   scaledSize: new google.maps.Size(20, 80),
   anchor: new google.maps.Point(0, 50)
  },
position: myLatlng,
animation: google.maps.Animation.DROP,
draggable: true 
}); 


google.maps.event.addListener(marker, 'dragend', function (event) {
    var lat = this.getPosition().lat();
     var lang = this.getPosition().lng();

     var latlng = new google.maps.LatLng(lat, lang);
    // This is making the Geocode request
    var geocoder = new google.maps.Geocoder();
    geocoder.geocode({ 'latLng': latlng },  (results, status) =>{
        if (status !== google.maps.GeocoderStatus.OK) {
            //alert(status);
        }
        // This is checking to see if the Geoeode Status is OK before proceeding
        if (status == google.maps.GeocoderStatus.OK) {
            //console.log(results);
            var address = (results[0].formatted_address);
             //alert(address);
             $('#origin-input2').val(address);
        }
    });
    
     $('#SourceLat').val(parseFloat(lat).toFixed(7));
        $('#SourceLong').val(parseFloat(lang).toFixed(7));
});
 marker.addListener("click", toggleBounce);
}
</script>

<script>
    // load this code when the document has loaded

    document.addEventListener('DOMContentLoaded', function() {

        // get a reference to the remove button

        var button = document.querySelector('#remove-button');

        // listen to clicks on the remove button

        button.addEventListener('click', function() {

            // get the element with id 'my-cropper'

            var element = document.querySelector('#my-cropper');

            // find the cropper attached to the element

            var cropper = Slim.find(element);

            // call the remove method on the cropper

            cropper.remove();

        });

    });

    </script>

  <script>

    function handleImageRemoval(data) {

        // can't continue without server file name

        if (!data.server) { return; }

        // setup request and send

        var name = data.server.file;

        var url = 'example/async-remove.php';

        var xhr = new XMLHttpRequest();

        xhr.open('GET', url + (url.indexOf('?')===-1?'?':':') + 'name=' + name, true);

        xhr.send();

    }

    </script>
<script src="example/js/slim.kickstart.min.js"></script>
</body>

</html>
