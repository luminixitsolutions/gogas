<?php
include_once '../config.php';

$ticket_id = intval($_GET['ticket_id']);
$file      = basename($_GET['file']); // sanitize filename
$uploadDir = "../../ticketfiles/";

// get current attachments
$sql = "SELECT attachments FROM tbl_tickets WHERE id='$ticket_id'";
$row = getRecord($sql);

if ($row && !empty($row['attachments'])) {
    $files = explode(',', $row['attachments']);

    if (in_array($file, $files)) {
        // remove file from array
        $newFiles = array_diff($files, [$file]);
        $updated  = implode(',', $newFiles);

        // update DB
        $sqlUpdate = "UPDATE tbl_tickets SET attachments='$updated' WHERE id='$ticket_id'";
        if ($conn->query($sqlUpdate)) {
            // delete file from server
            $filePath = $uploadDir.$file;
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            echo "<script>alert('Attachment deleted successfully');window.history.back();</script>";
        } else {
            echo "Error updating DB: ".$conn->error;
        }
    } else {
        echo "File not found in DB.";
    }
} else {
    echo "No attachments found.";
}
?>
