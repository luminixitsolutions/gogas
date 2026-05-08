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
$emp_res = @$conn->query("SELECT id, Fname, Lname, Phone FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) AND (id='" . $conn->real_escape_string($UserId) . "' OR UnderUser='" . $conn->real_escape_string($UserId) . "') ORDER BY Fname, Lname");
if ($emp_res) { while ($row = $emp_res->fetch_assoc()) $emp_list[] = $row; }
?>


        <div class="main-container">
            <div class="container">
               
                <div class="card">
                  <form id="validation-form" method="post" enctype="multipart/form-data">
   <div class="card-body">
                                    <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>" id="userid">
                                    <input type="hidden" name="UserId" id="UserId" value="<?php echo (int)$UserId; ?>">
                                    <input type="hidden" name="action" value="saveResignRequest" id="action">

                                    <div class="form-group float-label active">
                                        <label class="form-control-label">Employee <span class="text-danger">*</span></label>
                                        <select id="employee_select" class="form-control" required>
                                            <option value="">Select employee (self or under you)</option>
                                            <?php foreach ($emp_list as $emp) {
                                                $label = trim(($emp['Fname'] ?? '') . ' ' . ($emp['Lname'] ?? '')) . ' (' . ($emp['Phone'] ?? '') . ')' . (isset($emp['id']) && $emp['id'] == $UserId ? ' — Me' : '');
                                                $eid = isset($emp['id']) ? (int)$emp['id'] : 0;
                                            ?>
                                            <option value="<?php echo $eid; ?>" <?php if ($eid && $eid == $UserId) echo ' selected'; ?>><?php echo htmlspecialchars($label); ?></option>
                                            <?php } ?>
                                        </select>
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
                            <select class="form-control" id="NoticePeriod" name="NoticePeriod" required="">
                                                <!--<option selected="" disabled="" value="">Select Status</option>-->
                                                <option value="1 Month">1 Month</option>
                                                <option value="15 Days">15 Days</option>
                                            </select>
                            <label class="form-control-label">Notice Period</label>                            
                        </div>
                        
                        <div class="form-group float-label active">
                            <input type="date" class="form-control" name="LastWorkingDay" id="LastWorkingDay" value="" required>
                            <label class="form-control-label">Last Working Day</label>                            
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
      $(document).ready(function() {
        var loginUserId = <?php echo (int)$UserId; ?>;
        $('#employee_select').on('change', function() {
            var v = $(this).val();
            $('#UserId').val(v || loginUserId);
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
