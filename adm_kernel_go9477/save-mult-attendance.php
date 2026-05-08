<?php
session_start();
include_once 'config.php';

global $conn;

try {
    // Begin transaction
    $conn->begin_transaction();
    
    $user_id   = $_SESSION['Admin']['id'];
    $emp_id    = isset($_POST['emp_id']) ? intval($_POST['emp_id']) : 0;
    
    if($emp_id == 0){
        throw new Exception("Employee ID is required");
    }
    
    $dates_json = isset($_POST['dates']) ? $_POST['dates'] : '[]';
    $dates      = json_decode($dates_json, true);
    $in_time    = isset($_POST['in_time']) ? addslashes(trim($_POST['in_time'])) : '10:30';
    $out_time   = isset($_POST['out_time']) ? addslashes(trim($_POST['out_time'])) : '19:30';
    $comment    = isset($_POST['comment']) ? addslashes(trim($_POST['comment'])) : '';
    $att_type   = isset($_POST['att_type']) ? intval($_POST['att_type']) : 0;
    
    $modifieddate = date('Y-m-d');
    
    if(!$dates || !is_array($dates) || count($dates) == 0){
        throw new Exception("No dates selected");
    }
    
    if($att_type == 0){
        throw new Exception("Attendance type is required");
    }
    
    $success_count = 0;
    $error_count = 0;
    
    foreach($dates as $date){

        // VERY IMPORTANT — FIX DATE FORMAT
        $date = date("Y-m-d", strtotime($date));
        
        if(!$date || $date == '1970-01-01'){
            $error_count++;
            continue; // Skip invalid dates
        }

        /*************** PRESENT ***************/
        if($att_type == 1){

            // Log
            $log_sql = "INSERT INTO tbl_attendance_log 
                        SET AttDate='$date', userid='$emp_id',
                        modifiedby='$user_id', modifieddate='$modifieddate',
                        action='Mark AS Present'";
            if (!$conn->query($log_sql)) {
                throw new Exception("Error logging attendance: " . $conn->error);
            }

            // Remove week off
            $delete_weekoff = "DELETE FROM tbl_week_off_punch 
                              WHERE user_id='$emp_id' AND punch_date='$date'";
            if (!$conn->query($delete_weekoff)) {
                throw new Exception("Error deleting week off: " . $conn->error);
            }

            // -------- IN TIME --------
            $res_in = $conn->query("
            SELECT id FROM tbl_attendance
            WHERE UserId='$emp_id' AND CreatedDate='$date' AND Type=1
            ");

            if($res_in && $res_in->num_rows > 0){
                $row = $res_in->fetch_assoc();
                $update_in = "UPDATE tbl_attendance 
                              SET CreatedTime='$in_time', Comment='$comment',
                                  ModifiedBy='$user_id', ModifiedDate=NOW()
                              WHERE id='{$row['id']}'";
                if (!$conn->query($update_in)) {
                    throw new Exception("Error updating in time: " . $conn->error);
                }
            }
            else{
                $insert_in = "INSERT INTO tbl_attendance 
                              (UserId,CreatedDate,CreatedTime,Comment,Type,Status,CreatedBy,CreatedOn)
                              VALUES ('$emp_id','$date','$in_time','$comment',1,1,'$user_id',NOW())";
                if (!$conn->query($insert_in)) {
                    throw new Exception("Error inserting in time: " . $conn->error);
                }
            }

            // -------- OUT TIME --------
            $res_out = $conn->query("
            SELECT id FROM tbl_attendance
            WHERE UserId='$emp_id' AND CreatedDate='$date' AND Type=2
            ");

            if($res_out && $res_out->num_rows > 0){
                $row2 = $res_out->fetch_assoc();
                $update_out = "UPDATE tbl_attendance 
                               SET CreatedTime='$out_time', Comment='$comment',
                                   ModifiedBy='$user_id', ModifiedDate=NOW()
                               WHERE id='{$row2['id']}'";
                if (!$conn->query($update_out)) {
                    throw new Exception("Error updating out time: " . $conn->error);
                }
            }
            else{
                $insert_out = "INSERT INTO tbl_attendance 
                               (UserId,CreatedDate,CreatedTime,Comment,Type,Status,CreatedBy,CreatedOn)
                               VALUES ('$emp_id','$date','$out_time','$comment',2,1,'$user_id',NOW())";
                if (!$conn->query($insert_out)) {
                    throw new Exception("Error inserting out time: " . $conn->error);
                }
            }
            
            $success_count++;
        }

        /*************** ABSENT ***************/
        else if($att_type == 3){

            $log_sql = "INSERT INTO tbl_attendance_log 
                        SET AttDate='$date', userid='$emp_id',
                        modifiedby='$user_id', modifieddate='$modifieddate',
                        action='Mark AS Absent'";
            if (!$conn->query($log_sql)) {
                throw new Exception("Error logging attendance: " . $conn->error);
            }

            $delete_weekoff = "DELETE FROM tbl_week_off_punch 
                              WHERE user_id='$emp_id' AND punch_date='$date'";
            if (!$conn->query($delete_weekoff)) {
                throw new Exception("Error deleting week off: " . $conn->error);
            }

            $delete_att = "DELETE FROM tbl_attendance 
                          WHERE UserId='$emp_id' AND CreatedDate='$date'";
            if (!$conn->query($delete_att)) {
                throw new Exception("Error deleting attendance: " . $conn->error);
            }
            
            $success_count++;
        }

        /*************** WEEK OFF ***************/
        else if($att_type == 2){

            $log_sql = "INSERT INTO tbl_attendance_log 
                        SET AttDate='$date', userid='$emp_id',
                        modifiedby='$user_id', modifieddate='$modifieddate',
                        action='Mark AS Week Off'";
            if (!$conn->query($log_sql)) {
                throw new Exception("Error logging attendance: " . $conn->error);
            }

            $delete_att = "DELETE FROM tbl_attendance 
                          WHERE UserId='$emp_id' AND CreatedDate='$date'";
            if (!$conn->query($delete_att)) {
                throw new Exception("Error deleting attendance: " . $conn->error);
            }

            $delete_weekoff = "DELETE FROM tbl_week_off_punch 
                              WHERE user_id='$emp_id' AND punch_date='$date'";
            if (!$conn->query($delete_weekoff)) {
                throw new Exception("Error deleting week off: " . $conn->error);
            }

            $insert_weekoff = "INSERT INTO tbl_week_off_punch
                               SET user_id='$emp_id', punch_date='$date',
                                   punch_time='$in_time', reason='$comment',
                                   status='active'";
            if (!$conn->query($insert_weekoff)) {
                throw new Exception("Error inserting week off: " . $conn->error);
            }
            
            $success_count++;
        }
    }
    
    // Commit transaction
    $conn->commit();
    
    echo json_encode([
        "status" => "success",
        "message" => "Attendance saved successfully for " . $success_count . " date(s)"
    ]);
    
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    error_log("Error saving attendance: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
