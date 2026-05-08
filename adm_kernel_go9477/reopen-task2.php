<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Task";
$Page = "Reopen-Task";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: view-task2.php');
    exit;
}
$sql7 = "SELECT tp.*, tu.Fname AS ExecutiveName FROM tbl_task_new tp LEFT JOIN tbl_users tu ON tu.id=tp.UserId WHERE tp.id='$id'";
$row7 = getRecord($sql7);
if (!$row7 || empty($row7['id'])) {
    header('Location: view-task2.php');
    exit;
}

if (isset($_POST['submit'])) {
    $task_id = (int)$_POST['id'];
    $message = trim($_POST['ReopenMessage']);
    if ($message === '') $message = 'Task reopened';
    $message = $conn->real_escape_string($message);
    $today = date('Y-m-d');
    $uid = (int)$user_id;

    $conn->query("UPDATE tbl_task_new SET ClainStatus='In Progress' WHERE id=".$task_id);
    $ins = "INSERT INTO tbl_task_details (CompId, ClainStatus, Message, CreatedBy, CreatedDate, ModifiedBy, ModifiedDate, NextDate, NextTime, DoneBy) 
            VALUES (".$task_id.", 'Reopened', '".$message."', ".$uid.", '".$today."', ".$uid.", '".$today."', NULL, '', '')";
    $conn->query($ins);

    echo "<script>alert('Task reopened successfully!');window.location.href='view-task2.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> - Reopen Task</title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <?php include_once 'header_script.php'; ?>
</head>
<body>
<div class="layout-wrapper layout-1 layout-without-sidenav">
    <div class="layout-inner">
        <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>
        <div class="layout-container">
            <div class="layout-content">
                <div class="container-fluid flex-grow-1 container-p-y">
                    <h4 class="font-weight-bold py-3 mb-0">Reopen Task <a href="view-task2.php" class="btn btn-secondary btn-sm ml-2">Back to List</a></h4>
                    <div class="card mb-4">
                        <div class="card-body">
                            <p class="text-muted mb-3">Task: <strong><?php echo htmlspecialchars($row7['TaskName']); ?></strong> (Executive: <?php echo htmlspecialchars($row7['ExecutiveName'] ?? '-'); ?>)</p>
                            <form method="post">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <div class="form-group">
                                    <label class="form-label">Message for reopen <span class="text-muted">(optional)</span></label>
                                    <textarea name="ReopenMessage" class="form-control" rows="4" placeholder="Add a message for this reopen...">Task reopened</textarea>
                                </div>
                                <div class="form-group">
                                    <button type="submit" name="submit" class="btn btn-warning">Reopen Task</button>
                                    <a href="view-task2.php" class="btn btn-secondary">Cancel</a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <?php include_once 'footer.php'; ?>
            </div>
        </div>
    </div>
    <div class="layout-overlay layout-sidenav-toggle"></div>
</div>
<?php include_once 'footer_script.php'; ?>
</body>
</html>
