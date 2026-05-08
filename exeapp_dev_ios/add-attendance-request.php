<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Attendance Request";
$UserId = $_SESSION['User']['id'];
$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$row7 = null;
if ($id !== '') {
    $sql7 = "SELECT * FROM tbl_attendance_request WHERE id='" . $conn->real_escape_string($id) . "'";
    $res7 = $conn->query($sql7);
    if ($res7 && $res7->num_rows > 0) $row7 = $res7->fetch_assoc();
}
$CurrDate = date('Y-m-d');
$JoinDate = !empty($_SESSION['User']['JoinDate']) ? $_SESSION['User']['JoinDate'] : $CurrDate;
$start_date = strtotime($JoinDate);
$end_date = strtotime($CurrDate);
$interval = ($end_date - $start_date)/60/60/24;
$noticeperiod = ($interval > 180) ? "1 Month" : "15 Days";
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
    <style>
    body{ background: #f5f7fb; font-family: 'Roboto', sans-serif; }
    .app-card{ background: #ffffff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-top: 20px; }
    .app-title{ font-size: 18px; font-weight: 600; margin-bottom: 20px; text-align: center; }
    .app-input-group{ margin-bottom: 18px; }
    .app-input, .app-card .form-control{
        width: 100% !important; border-radius: 12px; border: 2px solid #016bb5 !important; padding: 14px 15px !important; font-size: 16px !important;
        background: #f9fafc !important; transition: 0.3s; color: #1a1a1a !important; min-height: 50px !important;
        -webkit-appearance: none !important; appearance: none !important; box-sizing: border-box !important;
        display: block !important; line-height: 1.5 !important;
    }
    .app-card .form-control:focus{ border-color: #016bb5 !important; background: #ffffff !important; box-shadow: 0 0 0 3px rgba(1,107,181,0.2) !important; outline: none !important; }
    .app-label, .app-card .form-label, .app-card .form-control-label{ font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block; color: #666; }
    .app-submit{ width: 100%; padding: 14px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#6366f1); color: white; font-weight: 600; font-size: 16px; margin-top: 10px; transition: 0.3s; }
    .app-submit:hover{ opacity: 0.9; }
    .limit-box{ background: linear-gradient(135deg,#e0e7ff,#eef2ff); padding: 12px; border-radius: 12px; margin-bottom: 15px; font-size: 14px; }
    .limit-box span{ font-weight: 600; color: #016bb5; }
    .error-text{ font-size: 13px; color: red; margin-top: 5px; }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <?php include_once 'back-header.php'; ?>

        <div class="main-container">
            <div class="container">
                <div class="app-card">
                    <div class="app-title">📋 Attendance Request</div>
                    <form id="validation-form" method="post" enctype="multipart/form-data">
                        <div class="card-body p-0">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>" id="reqid">
                                    <input type="hidden" name="UserId" id="UserId" value="<?php echo (int)($row7['UserId'] ?? $UserId); ?>">
                                    <input type="hidden" name="action" value="saveRequest" id="action">
                                 
                                    <div class="form-group col-md-2">
                                            <label class="form-control-label">Choose Employee <span class="text-danger">*</span></label>
                                            <select id="employee_select" class="form-control mt-2" required>
                                                <option value="">Select employee (self or under you)</option>
                                                <?php
                                                $emp_list_sql = "SELECT id, Fname, Lname, Phone, CustomerId FROM tbl_users 
                                                    WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) 
                                                    AND (id='" . $conn->real_escape_string($UserId) . "' OR UnderFrId='" . $conn->real_escape_string($UserId) . "') 
                                                    ORDER BY Fname, Lname";
                                                $emp_list = getList($emp_list_sql);
                                                if (!is_array($emp_list)) $emp_list = array();
                                                $selected_uid = (int)($row7['UserId'] ?? $UserId);
                                                if (!empty($emp_list) && is_array($emp_list)) {
                                                    foreach ($emp_list as $emp) {
                                                        $label = trim(($emp['Fname'] ?? '') . ' ' . ($emp['Lname'] ?? '')) . ' (' . ($emp['Phone'] ?? '') . ')' . (isset($emp['id']) && $emp['id'] == $UserId ? ' — Me' : '');
                                                        $eid = isset($emp['id']) ? (int)$emp['id'] : 0;
                                                        $phone = isset($emp['Phone']) ? htmlspecialchars($emp['Phone']) : '';
                                                ?>
                                                <option value="<?php echo $eid; ?>" data-phone="<?php echo $phone; ?>" data-label="<?php echo htmlspecialchars($label); ?>" <?php if ($eid && $eid == $selected_uid) echo ' selected'; ?>><?php echo htmlspecialchars($label); ?></option>
                                                <?php
                                                    }
                                                }
                                                ?>
                                            </select>
                                            <div id="employee_filter_list" class="mt-2" style="max-height:220px;overflow-y:auto;display:none;border:1px solid #ddd;border-radius:4px;background:#fff;"></div>
                                        </div>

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

 

<option value="0" <?php if(($row7["AttRoll"] ?? 0) == 0) {?> selected <?php } ?>>
   Day</option>
   <option value="1" <?php if(($row7["AttRoll"] ?? 0) == 1) {?> selected <?php } ?>>
   Night</option>

</select>
                               
                            </div>
                           <?php
// Get CreatedDate safely
$baseDate = !empty($row7["CreatedDate"] ?? null) ? date('Y-m-d', strtotime($row7["CreatedDate"])) : date('Y-m-d');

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
                                                placeholder="" value="<?php echo htmlspecialchars($row7["FromTime"] ?? date('H:i')); ?>"
                                                autocomplete="off" required>
                                            <div class="clearfix"></div>
                                        </div>
                                       
                                        <input type="hidden" name="ToDate" id="ToDate" class="form-control"
                                                placeholder="" value="<?php echo htmlspecialchars($row7["CreatedDate"] ?? date('Y-m-d')); ?>"
                                                autocomplete="off" required>
                                                
                                        <!--<div class="form-group col-md-2">
                                            <label class="form-label">Out Date <span class="text-danger">*</span> </label>
                                            <input type="date" name="ToDate" id="ToDate" class="form-control"
                                                placeholder="" value="<?php echo htmlspecialchars($row7["CreatedDate"] ?? date('Y-m-d')); ?>"
                                                autocomplete="off" required>
                                            <div class="clearfix"></div>
                                        </div>-->
                                        
                                         <div class="form-group col-md-2">
                                            <label class="form-label">Out Time <span class="text-danger">*</span> </label>
                                            <input type="time" name="ToTime" id="ToTime" class="form-control"
                                                placeholder="" value="<?php echo htmlspecialchars($row7["ToTime"] ?? date('H:i')); ?>"
                                                autocomplete="off" required>
                                            <div class="clearfix"></div>
                                        </div>
                                        
                                        <div class="form-group col-md-12">
                                             <label class="form-label">Comment </label>
                                             <input type="text" class="form-control" name="Comment" id="Comment" value="<?php echo htmlspecialchars($row7["Narration"] ?? ''); ?>">
                                            <div class="clearfix"></div>
                                        </div>
                                            
                        


                   

                       
                        
                        
                                    
                                    <input type="hidden" id="Status" name="Status" value="0">
                                  

<div class="card-footer px-0 pb-0 pt-3">
                        <button class="app-submit" type="submit" name="submit" id="submit">Submit</button>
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
        var loginUserId = <?php echo (int)$UserId; ?>;
        $('#employee_select').on('change', function() {
            var selVal = $(this).val();
            $('#UserId').val(selVal ? selVal : loginUserId);
        });
        var selVal = $('#employee_select').val();
        if (selVal) $('#UserId').val(selVal); else $('#UserId').val(loginUserId);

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
                    $('#submit').text('Submit');
                }  
           })
     });

            
        });
    </script>
   
</body>

</html>
