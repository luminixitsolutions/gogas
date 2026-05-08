<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Attendance Request";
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
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <!-- Fixed navbar -->
        <?php include_once 'back-header.php'; ?> 
        
      <?php 
        
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_attendance_request WHERE id='$id'";
$res7 = $conn->query($sql7);
$row7 = $res7->fetch_assoc();
$CurrDate = date('Y-m-d');
$start_date = strtotime($JoinDate);
$end_date = strtotime($CurrDate);
$interval = ($end_date - $start_date)/60/60/24;
if($interval > 180){
    $noticeperiod = "1 Month";
}
else{
   $noticeperiod = "15 Days"; 
}
?>


        <div class="main-container">
            <div class="container">
               
                <div class="card">
                  <form id="validation-form" method="post" enctype="multipart/form-data">
   <div class="card-body">
                                    <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
                                    <input type="hidden" name="action" value="saveRequest" id="action">
                                 
                                        <div class="form-group col-md-2">
                                            <label class="form-label">Request Date <span class="text-danger">*</span> </label>
                                            <input type="date" name="ReqDate" id="ReqDate" class="form-control"
                                                placeholder="" value="<?php echo date('Y-m-d'); ?>"
                                                autocomplete="off" readonly>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                          <div class="form-group col-md-2">
                                            <label class="form-label">Type <span class="text-danger">*</span> </label>
                               <select class="form-control" name="AttRoll" id="AttRoll" required onchange="updateOutDate(this.value,document.getElementById('FromDate').value)">

 

<option value="0" <?php if($row7["AttRoll"] == 0) {?> selected <?php } ?>>
   Day</option>
   <option value="1" <?php if($row7["AttRoll"] == 1) {?> selected <?php } ?>>
   Night</option>

</select>
                               
                            </div>
                           <?php
// Get CreatedDate safely
$baseDate = !empty($row7["CreatedDate"]) ? date('Y-m-d', strtotime($row7["CreatedDate"])) : date('Y-m-d');

// First day of previous month based on CreatedDate
$prevMonthStart = date('Y-m-01', strtotime('-1 month', strtotime($baseDate)));

// Last day of current month based on CreatedDate
$currentMonthEnd = date('Y-m-t', strtotime($baseDate));

// Safety: if base date is outside allowed range, reset to today
if ($baseDate < $prevMonthStart || $baseDate > $currentMonthEnd) {
    $baseDate = date('Y-m-d');
}
?>
                                        <div class="form-group col-md-2">
                                            <label class="form-label">In Date <span class="text-danger">*</span> </label>
                                           <input type="date"
       name="FromDate"
       id="FromDate"
       class="form-control"
       value="<?php echo $baseDate; ?>"
       min="<?php echo $prevMonthStart; ?>"
       max="<?php echo $currentMonthEnd; ?>"
       autocomplete="off"
       required
       onchange="updateOutDate(document.getElementById('AttRoll').value,this.value); checkWeekOffConflict(this.value);">
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                         <div class="form-group col-md-2">
                                            <label class="form-label">In Time <span class="text-danger">*</span> </label>
                                            <input type="time" name="FromTime" id="FromTime" class="form-control"
                                                placeholder="" value="<?php echo $row7["FromTime"]; ?>"
                                                autocomplete="off" required>
                                            <div class="clearfix"></div>
                                        </div>
                                       
                                        <input type="hidden" name="ToDate" id="ToDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["CreatedDate"]; ?>"
                                                autocomplete="off" required>
                                                
                                        <!--<div class="form-group col-md-2">
                                            <label class="form-label">Out Date <span class="text-danger">*</span> </label>
                                            <input type="date" name="ToDate" id="ToDate" class="form-control"
                                                placeholder="" value="<?php echo $row7["CreatedDate"]; ?>"
                                                autocomplete="off" required>
                                            <div class="clearfix"></div>
                                        </div>-->
                                        
                                         <div class="form-group col-md-2">
                                            <label class="form-label">Out Time <span class="text-danger">*</span> </label>
                                            <input type="time" name="ToTime" id="ToTime" class="form-control"
                                                placeholder="" value="<?php echo $row7["FromTime"]; ?>"
                                                autocomplete="off" required>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-12">
                                             <label class="form-label">Comment </label>
                                             <input type="text" class="form-control" name="Comment" id="Comment" value="">
                                            <div class="clearfix"></div>
                                        </div>
                                            
                        


                   

                       
                        
                        
                                    
                                    <input type="hidden" id="Status" name="Status" value="0">
                                  

<div class="card-footer">
                        <button class="btn btn-block btn-default rounded" type="submit" name="submit" id="submit">Submit</button>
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
    function updateOutDate(type,outdate){
        if(type == 0){
           $('#ToDate').val(outdate).attr("readonly", true);
        }
        else{
            $('#ToDate').val(outdate).attr("readonly",false);
        }
    }
    
    // Function to check for week-off conflicts
    function checkWeekOffConflict(selectedDate) {
        if(selectedDate) {
            $.ajax({
                url: "../punch_week_off.php",
                method: "GET",
                data: {
                    action: 'check_conflict',
                    check_date: selectedDate
                },
                success: function(response) {
                    try {
                        var data = JSON.parse(response);
                        if(data.conflict) {
                            swal({
                                title: "Week Off Conflict!",
                                text: "You have already punched in for week off on " + selectedDate + ". Please select a different date.",
                                type: "warning",
                                confirmButtonText: "OK"
                            });
                            // Optionally clear the date field
                            // $('#FromDate').val('');
                        }
                    } catch(e) {
                        console.log('Error parsing response:', e);
                    }
                },
                error: function() {
                    console.log('Error checking week-off conflict');
                }
            });
        }
    }
      $(document).ready(function() {
     $('#validation-form').on('submit', function(e){
      e.preventDefault();    
     
     $.ajax({  
                url :"ajax_files/ajax_attendance_request.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                    //alert(data);exit();
                // console.log(data);exit();
                     
                    if(data == 1){
                    setTimeout(function () { 
swal({
  title: "Thank you",
  text: "Your attendance request successfully submitted.",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="view-attendance-request.php";
  }
}); });
                        
                     }
                     else if(data == 0){
                          setTimeout(function () { 
swal({
  title: "Error",
  text: "You have already submitted 5 or more requests this month.",
  type: "error",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="view-attendance-request.php";
  }
}); });
                     }
                     else if(data == 2){
                          setTimeout(function () { 
swal({
  title: "Week Off Conflict",
  text: "Cannot submit attendance request. You have already punched in for week off on this date.",
  type: "warning",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="view-attendance-request.php";
  }
}); });
                     }
                    
                    
                     
                      $('#submit').attr('disabled',false);
                    $('#submit').text('Update');
                }  
           })
     });

            
        });
    </script>
   
</body>

</html>
