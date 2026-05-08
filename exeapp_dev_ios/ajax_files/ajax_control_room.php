<?php
session_start();
include_once '../config.php';

$user_id = $_SESSION['User']['id'];

if($_POST['action']=='SaveLead'){

    $id = $_POST['id'];
    $FrId = addslashes(trim($_POST['FrId']));
    $Details = addslashes(trim($_POST['Details']));
    $CreatedDate = date('Y-m-d H:i:s');

    // ================= INSERT OR UPDATE CONTROL ROOM =================
    if($id == ''){
        $sql = "INSERT INTO tbl_control_room SET 
                FrId='$FrId',
                Details='$Details',
                CreatedBy='$user_id',
                CreatedDate='$CreatedDate'";
        $conn->query($sql);

        $control_room_id = $conn->insert_id; // NEW ID
    }
    else{
        $sql = "UPDATE tbl_control_room SET 
                FrId='$FrId',
                Details='$Details'
                WHERE id='$id'";
        $conn->query($sql);

        $control_room_id = $id; // EXISTING ID
    }

    // ================= HANDLE MULTIPLE IMAGE UPLOAD =================
    if(!empty($_FILES['Photos']['name'][0])){

        $uploadDir = "../../uploads/control_room/";

        // Create folder if not exists
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        foreach($_FILES['Photos']['name'] as $key => $imageName){

            $tmpName = $_FILES['Photos']['tmp_name'][$key];
            $fileSize = $_FILES['Photos']['size'][$key];
            $fileError = $_FILES['Photos']['error'][$key];

            if($fileError == 0){

                $ext = pathinfo($imageName, PATHINFO_EXTENSION);
                $newFileName = 'CR_' . time() . '_' . rand(1000,9999) . '.' . $ext;

                $targetFilePath = $uploadDir . $newFileName;

                if(move_uploaded_file($tmpName, $targetFilePath)){

                    // Save photo in DB
                    $sqlPhoto = "INSERT INTO tbl_control_room_photos 
                                 (control_room_id, photo) 
                                 VALUES ('$control_room_id', '$newFileName')";
                    $conn->query($sqlPhoto);
                }
            }
        }
    }

    echo 1;
}
?>
