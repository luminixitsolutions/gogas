<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Resign Request";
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
  .employee-select-wrap select{ color:transparent !important; -webkit-appearance:none !important; appearance:none !important; position:relative; z-index:1; }
  .employee-select-wrap select option{ color:#1a1a1a; }
  .employee-select-display{ position:absolute; top:0;left:0;right:0;bottom:0; pointer-events:none; display:flex; align-items:center; padding:14px 15px; color:#1a1a1a; font-size:1rem; overflow:hidden; text-overflow:ellipsis; white-space:nowrap; background:#f9fafc; border-radius:12px; z-index:2; }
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
$id = isset($_GET['id']) ? $conn->real_escape_string($_GET['id']) : '';
$row7 = array();
if ($id) {
    $res7 = @$conn->query("SELECT * FROM tbl_resign_request WHERE id='$id'");
    if ($res7 && $res7->num_rows) $row7 = $res7->fetch_assoc();
    if (!is_array($row7)) $row7 = array();
}
$CurrDate = date('Y-m-d');
$noticeperiod = "1 Month";

$emp_list = array();
//$emp_res = @$conn->query("SELECT id, Fname, Lname, Phone FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) AND (id='" . $conn->real_escape_string($UserId) . "' OR UnderUser='" . $conn->real_escape_string($UserId) . "') ORDER BY Fname, Lname");
     $emp_res = @$conn->query("SELECT id, Fname, Lname, Phone, CustomerId FROM tbl_users 
    WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) 
    AND (id='" . $conn->real_escape_string($UserId) . "' OR UnderFrId='" . $conn->real_escape_string($UserId) . "') 
    ORDER BY Fname, Lname");
if ($emp_res) { while ($row = $emp_res->fetch_assoc()) $emp_list[] = $row; }
?>


        <div class="main-container">
            <div class="container">
               
                <div class="app-card">
                    <div class="app-title">📤 Resign Request</div>
                    <form id="validation-form" method="post" enctype="multipart/form-data">
                        <div class="card-body p-0">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>" id="userid">
                                   <!-- <input type="hidden" name="UserId" id="UserId" value="<?php echo (int)($row7['UserId'] ?? $UserId); ?>">-->
                                    <input type="hidden" name="action" value="saveResignRequest" id="action">

                                    <div class="form-group">
                                        <label class="form-control-label">Employee <span class="text-danger">*</span></label>
                                        <div class="employee-select-wrap">
                                        <select id="employee_select" class="form-control" required name="UserId" id="UserId">
                                            <option value="">Select employee (self or under you)</option>
                                            <?php 
                                            $selected_uid = (int)($row7['UserId'] ?? $UserId);
                                            foreach ($emp_list as $emp) {
                                                $label = trim(($emp['Fname'] ?? '') . ' ' . ($emp['Lname'] ?? '')) . ' (' . ($emp['Phone'] ?? '') . ')' . (isset($emp['id']) && $emp['id'] == $UserId ? ' — Me' : '');
                                                $eid = isset($emp['id']) ? (int)$emp['id'] : 0;
                                            ?>
                                            <option value="<?php echo $eid; ?>" <?php if ($eid && $eid == $selected_uid) echo ' selected'; ?>><?php echo htmlspecialchars($label); ?></option>
                                            <?php } ?>
                                        </select>
                                        <div id="employee_select_display" class="employee-select-display">Select employee (self or under you)</div>
                                        </div>
                                    </div>
                        
                                    <div class="form-group float-label active">
                            <textarea class="form-control" id="Narration" name="Narration" ></textarea>
                            <label class="form-control-label">Why you Resign? Please Mension</label>                            
                        </div>

                      
                        <!-- <div class="form-group float-label active">
                            <input type="text" class="form-control" name="NoticePeriod" id="NoticePeriod" value="<?php echo $noticeperiod; ?>" readonly>
                            <label class="form-control-label">Notice Period</label>                            
                        </div>-->
                        
                        <div class="form-group float-label active">
                            <div class="employee-select-wrap">
                                <select class="form-control" id="NoticePeriod" name="NoticePeriod" required="">
                                    <option value="1 Month" selected>1 Month</option>
                                    <option value="15 Days">15 Days</option>
                                </select>
                                <div id="NoticePeriodDisplay" class="employee-select-display">1 Month</div>
                            </div>
                            <label class="form-control-label">Notice Period</label>                            
                        </div>
                        
                        <div class="form-group float-label active">
                            <input type="date" class="form-control" name="LastWorkingDay" id="LastWorkingDay" value="" required>
                            <label class="form-control-label">Last Working Day</label>                            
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
      $(document).ready(function() {
        var loginUserId = <?php echo (int)$UserId; ?>;
        function updateEmployeeSelectDisplay() {
            var txt = $('#employee_select').find('option:selected').text();
            $('#employee_select_display').text(txt || 'Select employee (self or under you)');
        }
        function updateNoticePeriodDisplay() {
            var txt = $('#NoticePeriod').find('option:selected').text();
            $('#NoticePeriodDisplay').text(txt || '');
        }
        updateEmployeeSelectDisplay();
        updateNoticePeriodDisplay();
        $('#employee_select').on('change', function() {
            updateEmployeeSelectDisplay();
            var v = $(this).val();
            $('#UserId').val(v || loginUserId);
        });
        $('#NoticePeriod').on('change', function() {
            updateNoticePeriodDisplay();
        });
        $('#validation-form').on('submit', function(e){
            e.preventDefault();
            var selVal = $('#employee_select').val();
            $('#UserId').val(selVal || loginUserId);
     
     $.ajax({  
                url :"ajax_files/ajax_resign_request.php",  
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
  text: "Your resign request successfully submitted.",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="view-resign-request.php";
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
