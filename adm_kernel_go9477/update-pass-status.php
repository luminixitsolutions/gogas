<?php
session_start();
include "config.php";

$passno = $_POST['passno'];
$oldStatus = $_POST['oldStatus'];
$newStatus = $_POST['newStatus'];
$adminId = $_SESSION['Admin']['id'] ?? 0;

$response = ["status"=>false];

if($passno!=""){

    // Update chai pass table
    $sql = "UPDATE tbl_chai_pass 
            SET Status='$newStatus' 
            WHERE PassNo='$passno'";

    if(mysqli_query($conn,$sql)){

        // Insert log
        $log = "INSERT INTO tbl_chai_pass_status_log
                (PassNo,OldStatus,NewStatus,ChangedBy,ChangedOn)
                VALUES
                ('$passno','$oldStatus','$newStatus','$adminId',NOW())";

        mysqli_query($conn,$log);

        $response["status"] = true;
    }
}

echo json_encode($response);
?>
