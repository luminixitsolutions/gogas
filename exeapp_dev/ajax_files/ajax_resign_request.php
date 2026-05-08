<?php
session_start();
include_once '../config.php';
$user_id = $_SESSION['User']['id'];

/* Resign for: self or selected employee under login (UnderUser) */
$resign_user_id = isset($_POST['UserId']) ? (int)$_POST['UserId'] : $user_id;
$allow = ($resign_user_id == $user_id);
if (!$allow && $resign_user_id) {
    $c = getRecord("SELECT id FROM tbl_users WHERE id='" . $conn->real_escape_string($resign_user_id) . "' AND UnderUser='" . $conn->real_escape_string($user_id) . "' AND Status='1'");
    $allow = !empty($c);
}
if (!$allow || !$resign_user_id) {
    $resign_user_id = $user_id;
}

if ($_POST['action'] == 'saveResignRequest') {
    $Narration = addslashes(trim($_POST["Narration"]));
    $NoticePeriod = addslashes(trim($_POST["NoticePeriod"]));
    $LastWorkingDay = addslashes(trim($_POST["LastWorkingDay"]));
    $CreatedDate = date('Y-m-d');
    $CreatedTime = date('h:i a');
    $rid = $conn->real_escape_string($resign_user_id);

    $sql = "SELECT id FROM tbl_resign_request WHERE UserId = '$rid' AND ReqDate='$CreatedDate'";
    $res_chk = @$conn->query($sql);
    if ($res_chk && $res_chk->num_rows > 0) {
        echo 0;
        exit;
    }

    $NarrationEsc = $conn->real_escape_string($Narration);
    $NoticePeriodEsc = $conn->real_escape_string($NoticePeriod);
    $LastWorkingDayEsc = $conn->real_escape_string($LastWorkingDay);
    $ModifedBy = (int)$user_id;
    $ModifedDate = $CreatedDate;
    $qx = "INSERT INTO tbl_resign_request SET
        UserId='$rid',
        ReqDate='$CreatedDate',
        Narration='$NarrationEsc',
        Status=0,
        CreatedBy='$user_id',
        CreatedDate='$CreatedDate',
        ModifedBy='$ModifedBy',
        ModifedDate='$ModifedDate',
        MrgBy=0,
        ManagerStatus=0,
        HrBy=0,
        HrStatus=0,
        NoticePeriod='$NoticePeriodEsc',
        LastWorkingDay='$LastWorkingDayEsc'";
    if ($conn->query($qx)) {
        echo 1;
    } else {
        echo 0;
    }
    exit;
}

if($_POST['action'] == 'updateExpenses'){
    $id = $_POST['id']; 
    $Narration = addslashes(trim($_POST["Narration"]));
$Amount = addslashes(trim($_POST["Amount"]));
$PaymentMode = addslashes(trim($_POST["PaymentMode"]));
$ExpenseDate = addslashes(trim($_POST["ExpenseDate"]));
$Gst = addslashes(trim($_POST["Gst"]));
$VedPhone = addslashes(trim($_POST["VedPhone"]));
$TempPrdId = $_POST['TempPrdId'];
$TempPrdId2 = $_POST['TempPrdId2'];
$FrId = addslashes(trim($_POST["FrId"]));
$ExpCatId = addslashes(trim($_POST["ExpCatId"]));
$Locations = addslashes(trim($_POST["Locations"]));
$CreatedDate = date('Y-m-d');
$ModifiedDate = date('Y-m-d');

if (isset($_FILES['Photo'])) {
$FileName1 = $_FILES["Photo"]["name"];
$FileSize1 = $_FILES["Photo"]["size"];
$TempFile1 = $_FILES["Photo"]["tmp_name"];
$Photo = uploadImage($FileName1,$FileSize1,$TempFile1);
}
else{
   $Photo = $_POST['OldPhoto']; 
}

if (isset($_FILES['Photo2'])) {
$FileName2 = $_FILES["Photo2"]["name"];
$FileSize2 = $_FILES["Photo2"]["size"];
$TempFile2 = $_FILES["Photo2"]["tmp_name"];
$Photo2 = uploadImage($FileName2,$FileSize2,$TempFile2);
}
else{
   $Photo2 = $_POST['OldPhoto2']; 
}

$date1=date_create($ExpenseDate);
$date2=date_create($CreatedDate);
$diff=date_diff($date1,$date2);
if($ExpenseDate<$CreatedDate){
$TotDays = $diff->format("%a");
}
else{
    $TotDays = 0;
}

 $qx = "UPDATE tbl_expense_request SET UserId = '$user_id',Status='0',Narration = '$Narration',Amount='$Amount',PaymentMode = '$PaymentMode',ExpenseDate='$ExpenseDate',CreatedDate='$CreatedDate',CreatedBy='$user_id',Gst='$Gst',TempPrdId='$TempPrdId',TempPrdId2='$TempPrdId2',VedPhone='$VedPhone',FrId='$FrId',Photo='$Photo',Photo2='$Photo2',ExpCatId='$ExpCatId',ManagerStatus=0,AdminStatus=0,TotDays='$TotDays',Locations='$Locations' WHERE id='$id'";

  $conn->query($qx); 
  
  echo 1;
    
}
?>