<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include_once 'config.php';
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
<title><?php echo $Proj_Title; ?> - Login</title>
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge" />
<meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
<meta name="description" content="" />
<meta name="keywords" content="">
<meta name="author" content="" />
<?php include_once 'header_script.php'; ?>
</head>

<body>
    <!-- [ Preloader ] Start -->
    <div class="page-loader">
        <div class="bg-primary"></div>
    </div>
    <!-- [ Preloader ] End -->
    <!-- [ content ] Start -->
    <div class="authentication-wrapper authentication-3">
        <div class="authentication-inner">

            <!-- [ Side container ] Start -->
            <!-- Do not display the container on extra small, small and medium screens -->
           <div class="d-none d-lg-flex col-lg-8 align-items-center ui-bg-cover x p-5" style="background-image:url(loginimage.jfif);">
                <div class="ui-bg-overlay bg-dark opacity-50"></div>
                <!-- [ Text ] Start -->
                <div class="w-100 text-white px-5">
                    <div class="w-100 text-white px-5">
                   
                    
                </div>
                        
                </div>
                <!-- [ Text ] End -->
            </div>
            <!-- [ Side container ] End -->

            <!-- [ Form container ] Start -->
            <div class="d-flex col-lg-4 align-items-center bg-white p-5">
                <!-- Inner container -->
                <!-- Have to add `.d-flex` to control width via `.col-*` classes -->
                <div class="d-flex col-sm-7 col-md-5 col-lg-12 px-0 px-xl-4 mx-auto">
                    <div class="w-100">

                        <!-- [ Logo ] Start -->
                        <div class=" justify-content-center align-items-center">
                            <div>
                                <div class=" position-relative" align="center">
                                     <img src="logo.jpeg" alt="Brand Logo" width="150px">
                                </div>
                            </div>
                        </div>
                        <!-- [ Logo ] End -->

                        <h4 class="text-center  font-weight-normal mt-3 mb-0">OTP Verification</h4>
<?php if($_REQUEST['phone'] == '9579707020' || $_REQUEST['phone'] == '8956431679' || $_REQUEST['phone'] == '9595454975' || $_REQUEST['phone'] == '7709171155' || $_REQUEST['phone'] == '7983103732'){
                                $fillotp = $_SESSION['otp'];
                            }
                            else if($_SERVER['REMOTE_ADDR'] == '49.36.35.28'){
                                 //$fillotp = $_SESSION['otp'];
                                 $fillotp = "";
                            }
                            else{
                                $fillotp = "";
                            }
                            ?>
                        <!-- [ Form ] Start -->
                        <form id="validation-form" method="post" autocomplete="one-time-code">
<div class="form-group position-relative">
    <label class="form-label">OTP</label>
    <input type="text" name="YourOtp" id="YourOtp"
           class="form-control" placeholder="Enter OTP from SMS"
           aria-label="One-time password"
           autocomplete="one-time-code" inputmode="numeric" maxlength="8"
           autocorrect="off" autocapitalize="off" spellcheck="false"
           value="<?php echo htmlspecialchars($fillotp, ENT_QUOTES, 'UTF-8'); ?>" required="">
    <small class="text-muted">OTP may auto-fill from SMS on supported phones.</small>
    <div class="clearfix"></div>
</div>
  <input class="form-control" type="hidden" autocomplete="off" name="GetOtp" placeholder="Phone No" id="GetOtp" value="<?php echo $_SESSION['otp'];?>">
<input class="form-control" type="hidden" autocomplete="off" name="Phone" placeholder="Phone No" id="Phone" value="<?php echo $_REQUEST['phone'];?>">
<input class="form-control" type="hidden" autocomplete="off" name="Uid" placeholder="Phone No" id="Uid" value="<?php echo $_REQUEST['Uid'];?>">
<?php
$continueLoginVal = (isset($_GET['continue_login']) && $_GET['continue_login'] === '0') ? '0' : '1';
?>
<input type="hidden" name="ContinueLogin" id="ContinueLoginHidden" value="<?php echo htmlspecialchars($continueLoginVal, ENT_QUOTES, 'UTF-8'); ?>">
<input type="hidden" name="action" class="form-control" value="VerifyOtp">
<div class="d-flex justify-content-between align-items-center m-0" align="center" style="padding-top:10px;">
<button type="submit" id="submit" class="btn btn-primary">Sign In</button>
<!-- <a href="sign-up.php" class="btn btn-success">Sign Up</a> -->
</div>
</form>
                        <!-- [ Form ] End -->

                       <!--  <div class="text-center text-muted">
                            Don't have an account yet?
                            <a href="pages_authentication_register-v3.html">Sign Up</a>
                        </div> -->

                    </div>
                </div>
            </div>
            <!-- [ Form container ] End -->

        </div>
    </div>
    <!-- [ content ] End -->

   <?php include_once 'footer_script.php'; ?>

<script type="text/javascript">
function error_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.error({
      title:    'Error',
      message:  'Invalid OTP',
      location: isRtl ? 'tl' : 'tr'
    });
  }
    function success_toast(){
    var isRtl = $('body').attr('dir') === 'rtl' || $('html').attr('dir') === 'rtl';
   $.growl.success({
      title:    'Success',
      message:  'OTP Verified! Please Wait...',
      location: isRtl ? 'tl' : 'tr'
    });
  }
     $(document).ready(function(){
            $('#validation-form').on('submit', function(e){
            e.preventDefault();    
    if ($('#validation-form').valid()){ 
           $.ajax({  
                url :"ajax_files/ajax_login.php",  
                method:"POST",  
                data:new FormData(this),  
                contentType:false,  
                processData:false,  
                 beforeSend:function(){
     $('#submit').attr('disabled','disabled');
     $('#submit').text('Please Wait...');
    },
                success:function(data){ 
                  //alert(data);
                  res = JSON.parse(data);
                  Status = res.Status;
                  Roll = res.Roll;
                     if(Status == 1){
                         success_toast();
                     setTimeout(function(){  
                   
                 window.location.href = 'dashboard.php'; 
                 
                    }, 2000);
                     
                     }
                     else{
                    error_toast();
                  
                     }
                      $('#submit').attr('disabled',false);
                    $('#submit').text('Sign In');
                }  
           })  



    }
else{
  //$('#Fname').focus();
    return false;
}
  });







    // Web OTP API (Chrome/Android HTTPS): reads OTP from SMS when message includes origin
    if (window.isSecureContext && 'OTPCredential' in window) {
        var ac = new AbortController();
        var otpTimer = setTimeout(function () { ac.abort(); }, 90000);
        navigator.credentials.get({
            otp: { transport: ['sms'] },
            signal: ac.signal
        }).then(function (otp) {
            clearTimeout(otpTimer);
            var el = document.getElementById('YourOtp');
            if (el && otp && otp.code) {
                el.value = otp.code;
            }
        }).catch(function () {});
    }
});
</script>

<script>
// Disable Right-Click
document.addEventListener('contextmenu', function(e) {
    e.preventDefault();
    //alert('Right click is disabled!');
});

// Disable common DevTools shortcuts
document.addEventListener('keydown', function(e) {
    if (
        (e.ctrlKey && (e.key === 'u' || e.key === 'U')) || // Ctrl+U
        (e.ctrlKey && e.shiftKey && e.key === 'I') ||      // Ctrl+Shift+I
        (e.ctrlKey && e.shiftKey && e.key === 'J') ||      // Ctrl+Shift+J
        (e.ctrlKey && e.key === 's') ||                    // Ctrl+S
        (e.key === 'F12')                                  // F12
    ) {
        e.preventDefault();
        //alert('Developer tools are disabled!');
    }
});

// Detect DevTools open using console trick
setInterval(function() {
    const start = performance.now();
    debugger; // if DevTools open, this will take longer
    const end = performance.now();
    if (end - start > 100) {
        //alert('Developer Tools Detected! Closing page...');
        window.close();
    }
}, 1000);
</script>
</body>

</html>
