<?php 
// Database connection
include_once 'config.php';

// Source folder (where files currently exist)
$sourceDir = __DIR__ . "/../uploads/";  

// Destination base folder
$destBaseDir = __DIR__ . "/../employee_files2/";  

// Fetch all files for all users
$sql = "SELECT * FROM tbl_user_files2";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $UserId   = $row['UserId'];
        $fileName = $row['Files']; // adjust if column name is different

        // Create user folder if not exists
        $userFolder = $destBaseDir . $UserId . "/";
        if (!is_dir($userFolder)) {
            mkdir($userFolder, 0777, true);
        }

        $oldPath = $sourceDir . $fileName;
        $newPath = $userFolder . $fileName;

        if (file_exists($oldPath)) {
            if (copy($oldPath, $newPath)) {
                echo "Copied: $fileName to User $UserId <br>";
                // Optional DB update:
                // $updateSql = "UPDATE tbl_user_files 
                //               SET FilePath='$UserId/$fileName' 
                //               WHERE id=" . $row['id'];
                // $conn->query($updateSql);
            } else {
                echo "❌ Failed to copy: $fileName for User $UserId <br>";
            }
        } else {
            echo "⚠️ File not found: $fileName for User $UserId <br>";
        }
    }
} else {
    echo "No files found in tbl_user_files";
}
?>
