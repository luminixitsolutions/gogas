<?php session_start();
require_once 'config.php';
require_once 'auth.php';
$PageName = "Pretty Cash Request";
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
    .app-card{ background: #ffffff; border-radius: 18px; padding: 20px; box-shadow: 0 8px 25px rgba(0,0,0,0.05); margin-top: 20px; }
    .app-title{ font-size: 18px; font-weight: 600; margin-bottom: 20px; text-align: center; }
    .app-input-group{ margin-bottom: 18px; }
    .app-input{
        width: 100% !important; border-radius: 12px; border: 2px solid #016bb5 !important; padding: 14px 15px !important; font-size: 16px !important;
        background: #f9fafc !important; transition: 0.3s; color: #1a1a1a !important; min-height: 50px !important;
        -webkit-appearance: none !important; appearance: none !important; box-sizing: border-box !important;
        display: block !important; visibility: visible !important; opacity: 1 !important; line-height: 1.5 !important;
    }
    input.app-input, textarea.app-input{ color: #1a1a1a !important; }
    .app-input::placeholder{ color: #888 !important; opacity: 1; }
    textarea.app-input{ min-height: 80px; }
    .app-input:focus{ border-color: #016bb5 !important; background: #ffffff !important; box-shadow: 0 0 0 3px rgba(1,107,181,0.2) !important; outline: none !important; color: #1a1a1a !important; }
    /* Force input boxes visible in WebView */
    #Amount, #ExpenseDate { display: block !important; width: 100% !important; height: 50px !important; min-height: 50px !important; padding: 14px !important; border: 2px solid #016bb5 !important; background: #f9fafc !important; color: #1a1a1a !important; font-size: 16px !important; border-radius: 12px !important; -webkit-appearance: none !important; appearance: none !important; opacity: 1 !important; visibility: visible !important; box-sizing: border-box !important; }
    .app-label{ font-size: 13px; font-weight: 500; margin-bottom: 6px; display: block; color: #666; }
    .app-readonly{ background: #eef1f6; font-weight: 500; }
    .app-submit{ width: 100%; padding: 14px; border-radius: 14px; border: none; background: linear-gradient(135deg,#016bb5,#0280d4); color: white; font-weight: 600; font-size: 16px; margin-top: 10px; transition: 0.3s; }
    .app-submit:hover{ opacity: 0.9; }
    .limit-box{ background: linear-gradient(135deg,#e0e7ff,#eef2ff); padding: 12px; border-radius: 12px; margin-bottom: 15px; font-size: 14px; }
    .limit-box span{ font-weight: 600; color: #016bb5; }
    .error-text{ font-size: 13px; color: red; margin-top: 5px; }
    /* Progress overlay */
    .pretty-progress-overlay { display: none; position: fixed; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.92); z-index: 99999; justify-content: center; align-items: center; flex-direction: column; }
    .pretty-progress-overlay.show { display: flex !important; }
    .pretty-progress-overlay .progress-box { width: 85%; max-width: 320px; background: #fff; border-radius: 16px; padding: 24px; box-shadow: 0 10px 40px rgba(0,0,0,0.12); }
    .pretty-progress-overlay .progress-title { font-size: 16px; font-weight: 600; color: #333; margin-bottom: 16px; text-align: center; }
    .pretty-progress-overlay .progress-bar-wrap { height: 12px; background: #e0e7ff; border-radius: 10px; overflow: hidden; margin-bottom: 10px; }
    .pretty-progress-overlay .progress-bar-fill { height: 100%; width: 0%; background: linear-gradient(90deg,#016bb5,#0280d4); border-radius: 10px; transition: width 0.2s ease; }
    .pretty-progress-overlay .progress-pct { font-size: 18px; font-weight: 700; color: #016bb5; text-align: center; }
    </style>
</head>

<body class="body-scroll d-flex flex-column h-100 menu-overlay">

    <div id="pretty-progress-overlay" class="pretty-progress-overlay">
        <div class="progress-box">
            <div class="progress-title">Data saving...</div>
            <div class="progress-bar-wrap"><div id="pretty-progress-fill" class="progress-bar-fill"></div></div>
            <div id="pretty-progress-pct" class="progress-pct">0%</div>
        </div>
    </div>
   


    <!-- Begin page content -->
    <main class="flex-shrink-0 main">
        <!-- Fixed navbar -->
        <?php include_once 'back-header.php'; ?> 
        
        <?php 
        
        $sql55 = "SELECT * FROM tbl_company_emails WHERE id=1";
        $row55 = getRecord($sql55);
        
$id = isset($_GET['id']) ? trim($_GET['id']) : '';
$row7 = null;
if ($id !== '') {
    $sql7 = "SELECT * FROM tbl_prettycash_request WHERE id='" . $conn->real_escape_string($id) . "'";
    $res7 = $conn->query($sql7);
    if ($res7 && $res7->num_rows > 0) $row7 = $res7->fetch_assoc();
}
?>

<?php 
  if (isset($_POST['submit']) || (isset($_POST['is_ajax']) && isset($_POST['Amount']) && isset($_POST['ExpenseDate']))) {
$ExpenseDate = isset($_POST['ExpenseDate']) ? $_POST['ExpenseDate'] : '';
    $Amount = isset($_POST['Amount']) ? $_POST['Amount'] : '';
    $Narration = addslashes(trim(isset($_POST['Narration']) ? $_POST['Narration'] : ''));
    $CreatedDate = date('Y-m-d H:i:s');
    $idPost = isset($_POST['id']) ? trim($_POST['id']) : '';

if ($idPost === '' && (isset($_GET['id']) ? $_GET['id'] : '') === ''){
     $qx = "INSERT INTO tbl_prettycash_request SET UserId='$UserId',ExpenseDate='$ExpenseDate',Amount='$Amount',Narration='$Narration',CreatedDate='$CreatedDate',CreatedBy='$UserId'";
  $conn->query($qx);
  if (!empty($_POST['is_ajax'])) {
    header('Content-Type: application/json');
    echo '{"success":1}';
    exit;
  }
?>
  <script type="text/javascript">
        setTimeout(function () { 
swal({
  title: "Thank you",
  text: "Your Pretty cash request successfully submitted.",
  type: "success",
  confirmButtonText: "OK"
}, 
function(isConfirm){
  if (isConfirm) {
          window.location.href="view-pretty-cash-request.php";
  }
}); });</script>
<?php 
}
else{
    $editId = ($id !== '') ? $id : $idPost;
    $editId = $conn->real_escape_string($editId);
    $ModifiedDate = date('Y-m-d H:i:s');
    $query2 = "UPDATE tbl_prettycash_request SET Narration = '$Narration',Amount='$Amount',ExpenseDate='$ExpenseDate',ModifiedDate='$ModifiedDate',ModifiedBy='$UserId' WHERE id = '$editId'";
  $conn->query($query2);
  if (!empty($_POST['is_ajax'])) {
    header('Content-Type: application/json');
    echo '{"success":1}';
    exit;
  }
  ?>
  <script type="text/javascript">
        setTimeout(function () { 
swal({
  title: "Thank you",
  text: "Your advance request successfully updated.",
  type: "success",
  confirmButtonText: "OK"
},
function(isConfirm){
  if (isConfirm) {
          window.location.href="view-pretty-cash-request.php";
  }
}); });</script>
<?php 

}
    //header('Location:courses.php'); 

  }

    $sql = "SELECT SUM(Amount) AS PendingAmt FROM tbl_prettycash_request WHERE UserId = '$UserId' AND (ManagerStatus = 0 OR AdminStatus = 0 OR AccStatus = 0) AND ManagerStatus != 2 AND AdminStatus != 2 AND AccStatus != 2  AND ExpenseDate>='2025-06-28' AND NOT (AdminStatus = 1 AND AccStatus = 1)";
    $row = getRecord($sql);
    $PendingAmt = $row['PendingAmt'];
    //$mybalance = 4000;
    if ($mybalance >= $PettyAmount) {
    // Wallet has enough or more than needed; no request allowed
    $limit = 0;
}
elseif ($mybalance > 0 && $mybalance < $PettyAmount) {
    // Wallet has some balance; request only the difference
    $limit = $PettyAmount - $mybalance;
} else {
    // Wallet is empty; full petty limit can be requested
    $limit = $PettyAmount - $PendingAmt;
}
 ?>
 
        <div class="main-container">
            <div class="container">
                <div class="app-card">
                    <div class="app-title">💰 Pretty Cash Request</div>
                    <form id="validation-form" method="post" autocomplete="off">
                        <input type="hidden" name="is_ajax" id="is_ajax" value="1">
                        <input type="hidden" name="id" id="id" value="<?php echo htmlspecialchars($id); ?>">
                        <input type="hidden" name="PettyLimit" id="PettyLimit" value="<?php echo htmlspecialchars($PettyAmount ?? ''); ?>">
                        <input type="hidden" id="WalletBal" value="<?php echo htmlspecialchars($mybalance ?? ''); ?>">
                        <input type="hidden" id="PettyCashLimit" value="<?php echo htmlspecialchars($limit ?? ''); ?>">

                        <div class="limit-box">
                            Wallet Balance: <span>₹<?php echo htmlspecialchars($mybalance ?? '0'); ?></span><br>
                            Available Request Limit: <span>₹<?php echo htmlspecialchars($limit ?? '0'); ?></span>
                        </div>

                        <div class="app-input-group">
                            <label class="app-label">Amount</label>
                            <input type="text" name="Amount" id="Amount" class="app-input" inputmode="decimal" placeholder="Enter amount (e.g. 500)" required oninput="checkReqAmt(); this.value=this.value.replace(/[^0-9.]/g,'');" value="<?php echo htmlspecialchars($row7['Amount'] ?? ''); ?>"
                             style="display:block;width:100%;height:50px;padding:14px;border:2px solid #016bb5;background:#f9fafc;color:#1a1a1a;font-size:16px;border-radius:12px;">
                        </div>

                        <div class="app-input-group">
                            <label class="app-label">Date</label>
                            <input type="text" name="ExpenseDate" id="ExpenseDate" value="<?php echo date('Y-m-d'); ?>" class="app-input app-readonly" placeholder="YYYY-MM-DD" readonly required
                             style="display:block;width:100%;height:50px;padding:14px;border:2px solid #016bb5;background:#eef1f6;color:#1a1a1a;font-size:16px;border-radius:12px;">
                        </div>

                        <div class="app-input-group">
                            <label class="app-label">Narration</label>
                            <textarea name="Narration" id="Narration" class="app-input" rows="3"><?php echo htmlspecialchars($row7['Narration'] ?? ''); ?></textarea>
                        </div>

                        <div class="error-text" id="error_msg"></div>

                        <button type="submit" name="submit" id="submit" class="app-submit">Submit Request</button>
                    </form>
                </div>
            </div>
        </div>
    </main>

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
   function checkReqAmt(){
       var PettyLimit = $('#PettyCashLimit').val();
       var Amount = $('#Amount').val();
       if(Number(Amount) > Number(PettyLimit)){
               $('#submit').attr("disabled",true);
               $('#error_msg').html('You cannot request more than the permitted limit');
           }
           else{
               $('#submit').attr("disabled",false);
               $('#error_msg').html('');
           }
   }
       function checkBalamt(){
           var WalletBal = $('#WalletBal').val();
           var PettyLimit = $('#PettyLimit').val();
           if(Number(WalletBal) >= Number(PettyLimit)){
               $('#submit').attr("disabled",true);
               $('#error_msg').html('You cannot apply for a petty cash request because you have sufficient wallet balance.');
           }
           else{
               $('#submit').attr("disabled",false);
               $('#error_msg').html('');
           }
       }

       $(document).ready(function() {
           checkBalamt();

           $('#validation-form').on('submit', function(e) {
               e.preventDefault();
               if ($('#submit').attr('disabled')) return;
               var $form = $(this);
               var $overlay = $('#pretty-progress-overlay');
               var $fill = $('#pretty-progress-fill');
               var $pct = $('#pretty-progress-pct');
               $overlay.addClass('show');
               $fill.css('width', '0%');
               $pct.text('0%');

               var pct = 0;
               var progressInterval = setInterval(function() {
                   pct += Math.random() * 12 + 4;
                   if (pct >= 90) pct = 90;
                   $fill.css('width', pct + '%');
                   $pct.text(Math.round(pct) + '%');
               }, 180);

               var formData = new FormData(this);
               formData.append('submit', '1');

               $.ajax({
                   url: '',
                   type: 'POST',
                   data: formData,
                   processData: false,
                   contentType: false,
                   success: function(res) {
                       clearInterval(progressInterval);
                       $fill.css('width', '100%');
                       $pct.text('100%');
                       setTimeout(function() {
                           var data = typeof res === 'string' ? (function(){ try { return JSON.parse(res); } catch(e) { return {}; } })() : (res || {});
                           if (data.success === 1) {
                               $overlay.removeClass('show');
                               swal({
                                   title: "Thank you",
                                   text: "Your Pretty cash request successfully submitted.",
                                   type: "success",
                                   confirmButtonText: "OK"
                               }, function() {
                                   window.location.href = "view-pretty-cash-request.php";
                               });
                           } else {
                               $overlay.removeClass('show');
                               swal({ title: "Done", text: "Request submitted.", type: "success", confirmButtonText: "OK" }, function() { window.location.href = "view-pretty-cash-request.php"; });
                           }
                       }, 300);
                   },
                   error: function() {
                       clearInterval(progressInterval);
                       $overlay.removeClass('show');
                       swal({ title: "Error", text: "Something went wrong. Please try again.", type: "error", confirmButtonText: "OK" });
                   }
               });
           });
       });
   </script>
</body>

</html>
