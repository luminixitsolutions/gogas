<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';

$user_id = $_SESSION['Admin']['id'];
$MainPage = "Vendors";
$Page = "Add-Vendors";
$UserId = $_SESSION['Admin']['id'];

// Fetch user info
$sql11 = "SELECT * FROM tbl_users WHERE id='$UserId'";
$row11 = getRecord($sql11);

$Name = $row11['Fname'] . " " . $row11['Lname'];
$Phone = $row11['Phone'];
$EmailId = $row11['EmailId']; 
$Latitude = $row11['Lattitude']; 
$Longitude = $row11['Longitude']; 
$WorkingHrs = $row11['WorkingHrs']; 
$HoEmp = $row11['MainBrEmp']; 
$AssignFranchiseAttendance = $row11['AssignFranchiseAttendance'];

// Franchise coordinates
$sql22 = "SELECT Lattitude, Longitude FROM tbl_users WHERE id='" . $row11['UnderFrId'] . "'";
$row22 = getRecord($sql22);
$FrLattitude = $row22['Lattitude'];
$FrLongitude = $row22['Longitude'];

// Cash Handover data
$sql331 = "SELECT HandoverAmt FROM tbl_attendance WHERE HandoverUserId='$UserId' AND CreatedDate='" . date('Y-m-d') . "' LIMIT 1";
$rncnt331 = getRow($sql331);
$row331 = getRecord($sql331);
$ReceivedAmt = $row331['HandoverAmt'];

// Attendance records for today
$id = $_GET['id'] ?? 0;
$CurrDate = date('Y-m-d');

$sql8 = "SELECT ta.*, tu.Fname FROM tbl_attendance ta 
         INNER JOIN tbl_users tu ON ta.UserId=tu.id 
         WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate' AND ta.Type=1";
$rncnt8 = getRow($sql8);
$row8 = getRecord($sql8);

$sql9 = "SELECT ta.*, tu.Fname FROM tbl_attendance ta 
         INNER JOIN tbl_users tu ON ta.UserId=tu.id 
         WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate' AND ta.Type=2";
$rncnt9 = getRow($sql9);
$row9 = getRecord($sql9);

$sql7 = "SELECT ta.*, tu.Fname FROM tbl_attendance ta 
         INNER JOIN tbl_users tu ON ta.UserId=tu.id 
         WHERE ta.UserId='$UserId' AND ta.CreatedDate='$CurrDate'  
         GROUP BY ta.CreatedDate ORDER BY ta.CreatedDate DESC LIMIT 1";
$rncnt7 = getRow($sql7);
$row7 = getRecord($sql7);

/* Distance Calculation */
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
        } elseif ($unit == "N") {
            return ($miles * 0.8684); // Nautical
        } else {
            return $miles; // Miles
        }
    }
}

// Handle Assigned Franchise Attendance (multiple)
if ($AssignFranchiseAttendance != 0) {
    $sql44 = "SELECT id, Lattitude, Longitude 
              FROM tbl_users 
              WHERE id IN ($AssignFranchiseAttendance)";
    $row44 = getList($sql44);

    $nearest_distance = null; 
    $nearest_franchise_id = null;

    foreach ($row44 as $result44) {
        $FrLattitude2 = $result44['Lattitude'];
        $FrLongitude2 = $result44['Longitude'];

        $current_distance = round(distance($Latitude, $Longitude, $FrLattitude2, $FrLongitude2, "K"), 2);

        if ($nearest_distance === null || $current_distance < $nearest_distance) {
            $nearest_distance = $current_distance;
            $nearest_franchise_id = $result44['id'];
        }
    }

    $tot_dist = $nearest_distance;
    $nearest_id = $nearest_franchise_id;
} else {
    $FrLattitude2 = $FrLattitude; 
    $FrLongitude2 = $FrLongitude; 
    $tot_dist = round(distance($Latitude, $Longitude, $FrLattitude2, $FrLongitude2, "K"), 2); 
    $nearest_id = null; 
}

// Work hours
$workedHours = 0;
if ($rncnt8 > 0) {
    $startTime = strtotime($row8['CreatedTime']);
    $currentTime = time();
    $workedSeconds = $currentTime - $startTime;
    $workedHours = round($workedSeconds / 3600, 2);
}
?>

<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?></title>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">

    <meta name="description" content="">
    <meta name="keywords" content="">
    <meta name="author" content="">

    <?php include_once 'header_script.php'; ?>
    <script src="ckeditor/ckeditor.js"></script>
</head>

<body>

    <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

            <?php include_once 'top_header.php'; ?>
            <?php include_once 'sidebar.php'; ?>

            <div class="layout-container">

                <div class="layout-content">
                    <div class="container-fluid flex-grow-1 container-p-y">

                        <h4 class="font-weight-bold py-3 mb-0">Day Attendance</h4>

                        <div class="card mb-4">
                            <div class="card-body">

                                <!-- ✅ Attendance Form & Display -->
                                <div class="container">

                                    <?php if ($rncnt8 <= 0) { ?>
                                        <!-- Optionally show “Take Attendance” button -->
                                        <!-- <div style="float:right;">
                                            <a href="javascript:void(0)" class="btn btn-sm btn-default rounded" data-toggle="modal" data-target="#myModal">Take Today Attendance</a>
                                        </div><br><br> -->
                                    <?php } ?>

                                    <!-- Include Start & End Attendance Modals -->
                                    <?php 
                                        include 'start-desk-attendance.php';
                                        include 'end-desk-attendance.php';
                                    ?>

                                    <!-- Include Main Attendance Table -->
                                   <!-- attendance-form.php -->

<form id="validation-form" method="post" autocomplete="off">

  <!-- Start & End Attendance Buttons -->
  <div class="card mb-4">
    <div class="card-header">
      <h6 class="mb-0" style="color:#e74623;">Mark Today’s Attendance</h6>
    </div>

    <div class="card-body">
      <div class="row justify-content-center text-center">

        <!-- Start Attendance Button -->
        <div class="col-lg-3 col-md-4 col-6 mb-2">
          <button type="button" 
                  class="btn btn-block btn-default rounded"
                  data-toggle="modal" 
                  data-target="#myModal"
                  <?php 
                      $currentTime = date("H:i"); 
                      if ($HoEmp == 1) {
                          if ($rncnt8 > 0 || $currentTime > "10:31") echo "disabled";
                      } else {
                          if ($rncnt8 > 0) echo "disabled";
                      }
                  ?>>
            <i class="fas fa-play-circle mr-1"></i> Start Attendance
          </button>
        </div>

        <!-- End Attendance Button -->
        <div class="col-lg-3 col-md-4 col-6 mb-2">
          <button type="button" 
                  id="endAttendanceBtn"
                  class="btn btn-block btn-default rounded"
                  data-toggle="modal"
                  data-target="#myModal2"
                  <?php 
                      $currentTime = date("H:i"); 
                      if ($HoEmp == 1) {
                          if ($rncnt9 > 0 || $rncnt8 == 0 || $currentTime < "19:30") echo "disabled";
                      } else {
                          if ($rncnt8 == 0) echo "disabled";
                      }
                  ?>>
            <i class="fas fa-stop-circle mr-1"></i> End Attendance
          </button>
        </div>

      </div>
    </div>
  </div>

  <!-- Attendance Records List -->
  <div class="card mb-4">
    <div class="card-header">
      <h6 class="mb-0" style="color:#e74623;">Today’s Attendance Summary</h6>
    </div>

    <div class="card-body">
      <div class="row text-center font-weight-bold mt-2">
        <div class="col-4 col-md-3">Date</div>
        <div class="col-4 col-md-3">Start Time</div>
        <div class="col-4 col-md-3">End Time</div>
      </div>
      <hr>

      <?php 
      $i = 1;
      $row77 = getList($sql7);
      foreach ($row77 as $result) {
          // Fetch start & end records
          $sqlStart = "SELECT * FROM tbl_attendance WHERE CreatedDate='" . $result['CreatedDate'] . "' AND UserId='$UserId' AND Type=1";
          $rncntStart = getRow($sqlStart);
          $rowStart = getRecord($sqlStart);

          $sqlEnd = "SELECT * FROM tbl_attendance WHERE CreatedDate='" . $result['CreatedDate'] . "' AND UserId='$UserId' AND Type=2";
          $rncntEnd = getRow($sqlEnd);
          $rowEnd = getRecord($sqlEnd);

          // Format values
          $st_time = ($rncntStart > 0) ? date("h:i a", strtotime($rowStart['CreatedTime'])) : "-";
          $ed_time = ($rncntEnd > 0) ? date("h:i a", strtotime($rowEnd['CreatedTime'])) : "-";

          $bgcolorStart = ($rncntStart > 0) ? "background-color: #b8f5b8;" : "background-color: #f6b2b2;";
          $bgcolorEnd = ($rncntEnd > 0) ? "background-color: #b8f5b8;" : "background-color: #f6b2b2;";
      ?>

      <div class="row text-center align-items-center mb-3">
        <!-- Date -->
        <div class="col-4 col-md-3">
          <div class="card border-0 shadow-sm">
            <div class="card-body py-2">
              <span class="font-weight-medium"><?php echo date("d/m/Y", strtotime($result['CreatedDate'])); ?></span>
            </div>
          </div>
        </div>

        <!-- Start Time -->
        <div class="col-4 col-md-3">
          <div class="card border-0 shadow-sm" style="<?php echo $bgcolorStart; ?>">
            <div class="card-body py-2">
              <span class="font-weight-medium"><?php echo $st_time; ?></span>
            </div>
          </div>

          <?php if (!empty($rowStart['Photo'])) { ?>
          <!-- Start Image Thumbnail -->
          <div class="avatar avatar-70 mt-2 rounded" style="cursor:pointer;" data-toggle="modal" data-target="#imgModal<?php echo $rowStart['id']; ?>">
            <img src="../attendanceimages/<?php echo $rowStart['Photo']; ?>" alt="Start Selfie" class="img-fluid rounded">
          </div>

          <!-- Modal for Start Image -->
          <div class="modal fade" id="imgModal<?php echo $rowStart['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 position-relative text-center">
                  <button type="button" class="close position-absolute" style="
                    top: 10px; right: 15px; z-index: 10;
                    background: rgba(0,0,0,0.7); color:#fff; font-size:2rem;
                    border:none; border-radius:50%; width:40px; height:40px;
                    line-height:36px; box-shadow:0 0 5px #000;"
                    data-dismiss="modal">&times;</button>
                  <img src="../attendanceimages/<?php echo $rowStart['Photo']; ?>" alt="Start Image" class="img-fluid rounded">
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>

        <!-- End Time -->
        <div class="col-4 col-md-3">
          <div class="card border-0 shadow-sm" style="<?php echo $bgcolorEnd; ?>">
            <div class="card-body py-2">
              <span class="font-weight-medium"><?php echo $ed_time; ?></span>
            </div>
          </div>

          <?php if (!empty($rowEnd['Photo'])) { ?>
          <!-- End Image Thumbnail -->
          <div class="avatar avatar-70 mt-2 rounded" style="cursor:pointer;" data-toggle="modal" data-target="#imgModal<?php echo $rowEnd['id']; ?>">
            <img src="../attendanceimages/<?php echo $rowEnd['Photo']; ?>" alt="End Selfie" class="img-fluid rounded">
          </div>

          <!-- Modal for End Image -->
          <div class="modal fade" id="imgModal<?php echo $rowEnd['id']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
              <div class="modal-content bg-transparent border-0">
                <div class="modal-body p-0 position-relative text-center">
                  <button type="button" class="close position-absolute" style="
                    top: 10px; right: 15px; z-index: 10;
                    background: rgba(0,0,0,0.7); color:#fff; font-size:2rem;
                    border:none; border-radius:50%; width:40px; height:40px;
                    line-height:36px; box-shadow:0 0 5px #000;"
                    data-dismiss="modal">&times;</button>
                  <img src="../attendanceimages/<?php echo $rowEnd['Photo']; ?>" alt="End Image" class="img-fluid rounded">
                </div>
              </div>
            </div>
          </div>
          <?php } ?>
        </div>
      </div>

      <?php $i++; } ?>

    </div>
  </div>

  <!-- Hidden Inputs -->
  <input type="hidden" id="srno" value="<?php echo $i; ?>">
  <input type="hidden" id="CurrDate" value="<?php echo date('Y-m-d'); ?>">
  <input type="hidden" id="userid" value="<?php echo $UserId; ?>">
  <input type="hidden" id="SourceLat" name="SourceLat" value="<?php echo $Latitude; ?>">
  <input type="hidden" id="SourceLong" name="SourceLong" value="<?php echo $Longitude; ?>">
  <input type="hidden" id="SourceAddress" name="SourceAddress" value="">

</form>


                                </div>
                                <!-- ✅ End Attendance Form & Display -->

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
    if (Number(totdist) > 0.5) {   // 0.1 km = 100 meters
        $('#submit').attr('disabled',false);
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
                url: "ajax_files/ajax_day_attendance.php",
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

    $.post("ajax_files/ajax_day_attendance.php", { action: 'checkHoEmp', userid }, function (data) {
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

        if(worked < required){
            e.stopImmediatePropagation(); // stop opening modal
            toastr.error("Your working hours are not completed yet! (" + worked + " / " + required + " hrs)", "Error", {timeOut: 5000});
            return false;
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
                url :"ajax_files/ajax_day_attendance.php",  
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
                url :"ajax_files/ajax_day_attendance.php",  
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
                url: "ajax_files/ajax_day_attendance.php",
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
                url: "ajax_files/ajax_day_attendance.php",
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
