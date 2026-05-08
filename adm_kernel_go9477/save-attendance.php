<?php
session_start();
include_once 'config.php';

$user_id   = $_SESSION['Admin']['id'];
$emp_id    = $_POST['emp_id'];
$date      = $_POST['att_date'];
$in_time   = $_POST['in_time'];
$out_time  = $_POST['out_time'];
$comment   = $_POST['comment'];
$att_type = $_POST['att_type'];
$modifieddate = date('Y-m-d');
/*********************
  SAVE TYPE = 1 (IN)
*********************/

if($att_type == 1){
    $sql = "INSERT INTO tbl_attendance_log SET AttDate='$date',userid='$emp_id',modifiedby='$user_id',modifieddate='$modifieddate',action='Mark AS Present'";
    $conn->query($sql);
     $sql = "DELETE FROM tbl_week_off_punch WHERE user_id='$emp_id' AND punch_date='$date'";
    $conn->query($sql);
$check_in = "SELECT id FROM tbl_attendance 
             WHERE UserId='$emp_id' AND CreatedDate='$date' AND Type=1";
$res_in = $conn->query($check_in);

if ($res_in->num_rows > 0) {
    // UPDATE IN TIME
    $row = $res_in->fetch_assoc();
    $id  = $row['id'];

    $update_in = "UPDATE tbl_attendance 
                  SET CreatedTime='$in_time',
                      Comment='$comment',
                      ModifiedBy='$user_id',
                      ModifiedDate=NOW()
                  WHERE id='$id'";

    $conn->query($update_in);

} else {
    // INSERT IN TIME
    $insert_in = "INSERT INTO tbl_attendance 
                  (UserId, CreatedDate, CreatedTime, Comment, Type, Status, CreatedBy, CreatedOn)
                  VALUES 
                  ('$emp_id', '$date', '$in_time', '$comment', 1, 1, '$user_id', NOW())";

    $conn->query($insert_in);
}



/*********************
  SAVE TYPE = 2 (OUT)
*********************/

$check_out = "SELECT id FROM tbl_attendance 
              WHERE UserId='$emp_id' AND CreatedDate='$date' AND Type=2";
$res_out = $conn->query($check_out);

if ($res_out->num_rows > 0) {
    // UPDATE OUT TIME
    $row2 = $res_out->fetch_assoc();
    $id2  = $row2['id'];

    $update_out = "UPDATE tbl_attendance 
                   SET CreatedTime='$out_time',
                       Comment='$comment',
                       ModifiedBy='$user_id',
                       ModifiedDate=NOW()
                   WHERE id='$id2'";

    $conn->query($update_out);

} else {
    // INSERT OUT TIME
    $insert_out = "INSERT INTO tbl_attendance 
                   (UserId, CreatedDate, CreatedTime, Comment, Type, Status, CreatedBy, CreatedOn)
                   VALUES 
                   ('$emp_id', '$date', '$out_time', '$comment', 2, 1, '$user_id', NOW())";

    $conn->query($insert_out);
}

/*********************
   FINAL RESPONSE
*********************/
}
else if($att_type == 3){
    $sql = "INSERT INTO tbl_attendance_log SET AttDate='$date',userid='$emp_id',modifiedby='$user_id',modifieddate='$modifieddate',action='Mark AS Absent'";
    $conn->query($sql);
    $sql = "DELETE FROM tbl_week_off_punch WHERE user_id='$emp_id' AND punch_date='$date'";
    $conn->query($sql);
    $sql = "DELETE FROM tbl_attendance WHERE UserId='$emp_id' AND CreatedDate='$date'";
    $conn->query($sql);
}
else{
     $sql = "INSERT INTO tbl_attendance_log SET AttDate='$date',userid='$emp_id',modifiedby='$user_id',modifieddate='$modifieddate',action='Mark AS Week Off'";
    $conn->query($sql);
    $sql = "DELETE FROM tbl_attendance WHERE UserId='$emp_id' AND CreatedDate='$date'";
    $conn->query($sql);
    $sql = "INSERT INTO tbl_week_off_punch SET user_id='$emp_id',punch_date='$date',punch_time='$in_time',reason='$comment',status='active'";
    $conn->query($sql);
}
echo json_encode([
    "status" => "success",
    "message" => "Attendance Saved (Type 1 & Type 2)"
]);
?>
