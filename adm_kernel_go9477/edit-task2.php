<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Task";
$Page = "Edit-Task";

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    header('Location: view-task2.php');
    exit;
}
$sql7 = "SELECT * FROM tbl_task_new WHERE id='$id'";
$row7 = getRecord($sql7);
if (!$row7 || empty($row7['id'])) {
    header('Location: view-task2.php');
    exit;
}

if (isset($_POST['submit'])) {
    $UserId   = (int)$_POST['UserId'];
    $TaskDate = $conn->real_escape_string(trim($_POST['TaskDate']));
    $TaskType = $conn->real_escape_string(trim($_POST['TaskType']));
    $DueDate  = ($TaskType === 'recurring') ? 'NULL' : "'".$conn->real_escape_string(trim($_POST['DueDate']))."'";
    $Priority = $conn->real_escape_string(trim($_POST['Priority']));
    $TaskName = $conn->real_escape_string(trim($_POST['TaskName']));
    
    $Photo = $row7['Photo'];
    if (!empty($_FILES['Photo']['name']) && $_FILES['Photo']['error'] === UPLOAD_ERR_OK) {
        $randno = rand(1, 9999) . '_' . time();
        $fnm = pathinfo($_FILES['Photo']['name'], PATHINFO_FILENAME);
        $fnm = str_replace(" ", "_", $fnm);
        $ext = pathinfo($_FILES['Photo']['name'], PATHINFO_EXTENSION);
        $dest = '../taskfiles/' . $randno . "_" . $fnm . '.' . $ext;
        if (move_uploaded_file($_FILES['Photo']['tmp_name'], $dest)) {
            $Photo = $randno . "_" . $fnm . '.' . $ext;
        }
    } elseif (!empty($_POST['OldPhoto'])) {
        $Photo = $conn->real_escape_string($_POST['OldPhoto']);
    }
    $Photo = $conn->real_escape_string($Photo);

    $conn->query("UPDATE tbl_task_new SET 
        UserId='$UserId',
        TaskDate='$TaskDate',
        DueDate=$DueDate,
        TaskType='$TaskType',
        TaskName='$TaskName',
        Priority='$Priority',
        Photo='$Photo'
        WHERE id=".$id);

    $today = date('Y-m-d');
    $now = date('d/m/Y h:i A');
    $sqlU = "SELECT Fname FROM tbl_users WHERE id='$user_id'";
    $ru = getRecord($sqlU);
    $editByName = $ru['Fname'] ?? 'Admin';
    $msg = "Task edited by " . $editByName . " on " . $now;
    $uid = (int)$user_id;
    $ins = "INSERT INTO tbl_task_details (CompId, ClainStatus, Message, CreatedBy, CreatedDate, ModifiedBy, ModifiedDate, NextDate, NextTime, DoneBy) 
            VALUES (".$id.", 'Edited', '".$conn->real_escape_string($msg)."', ".$uid.", '".$today."', ".$uid.", '".$today."', NULL, '', '')";
    $conn->query($ins);

    echo "<script>alert('Task updated successfully!');window.location.href='view-task2.php';</script>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="en" class="default-style">
<head>
    <title><?php echo $Proj_Title; ?> - Edit Task</title>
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
                    <h4 class="font-weight-bold py-3 mb-0">Edit Task <a href="view-task2.php" class="btn btn-secondary btn-sm ml-2">Back to List</a></h4>
                    <div class="card mb-4">
                        <div class="card-body">
                            <form method="post" enctype="multipart/form-data">
                                <input type="hidden" name="id" value="<?php echo $id; ?>">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="form-group">
                                            <label class="form-label">Executive<span class="text-danger">*</span></label>
                                            <select name="UserId" class="form-control select2-demo" required>
                                                <option value="">Select Executive</option>
                                                <?php 
                                                $sql12 = "SELECT * FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) AND Fname!='' ORDER BY Fname";
                                                $row12 = getList($sql12);
                                                foreach($row12 as $r){
                                                ?>
                                                <option <?php echo ($row7['UserId'] == $r['id']) ? 'selected' : ''; ?> value="<?php echo $r['id'];?>"><?php echo $r['Fname']." (".$r['Phone'].")"; ?></option>
                                                <?php } ?>
                                            </select>
                                        </div>
                                        <div class="row">
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Task Date<span class="text-danger">*</span></label>
                                                <input type="date" name="TaskDate" class="form-control" value="<?php echo $row7['TaskDate']; ?>" required>
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Task Type<span class="text-danger">*</span></label>
                                                <select name="TaskType" class="form-control" id="TaskType" required>
                                                    <option value="one_time" <?php echo (empty($row7['TaskType']) || $row7['TaskType']=='one_time') ? 'selected' : ''; ?>>One time task</option>
                                                    <option value="recurring" <?php echo (!empty($row7['TaskType']) && $row7['TaskType']=='recurring') ? 'selected' : ''; ?>>Recurring task</option>
                                                </select>
                                            </div>
                                            <div class="form-group col-md-3" id="DueDateCol">
                                                <label class="form-label">Task Completion Date</label>
                                                <input type="date" name="DueDate" class="form-control" id="DueDate" value="<?php echo !empty($row7['DueDate']) && $row7['DueDate'] !== '0000-00-00' ? $row7['DueDate'] : ''; ?>">
                                            </div>
                                            <div class="form-group col-md-3">
                                                <label class="form-label">Priority</label>
                                                <select name="Priority" class="form-control">
                                                    <option value="low" <?php echo ($row7['Priority'] ?? '')=='low' ? 'selected' : ''; ?>>Low</option>
                                                    <option value="medium" <?php echo (empty($row7['Priority']) || $row7['Priority']=='medium') ? 'selected' : ''; ?>>Medium</option>
                                                    <option value="high" <?php echo ($row7['Priority'] ?? '')=='high' ? 'selected' : ''; ?>>High</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Task Name<span class="text-danger">*</span></label>
                                            <input type="text" name="TaskName" class="form-control" value="<?php echo htmlspecialchars($row7['TaskName']); ?>" required>
                                        </div>
                                        <div class="form-group">
                                            <label class="form-label">Attach Photo/File</label>
                                            <label class="custom-file">
                                                <input type="file" class="custom-file-input" name="Photo" style="opacity:1">
                                                <input type="hidden" name="OldPhoto" value="<?php echo htmlspecialchars($row7['Photo'] ?? ''); ?>">
                                                <span class="custom-file-label">Choose file</span>
                                            </label>
                                            <?php if(!empty($row7['Photo'])){ ?>
                                            <div class="mt-2"><img src="../taskfiles/<?php echo htmlspecialchars($row7['Photo']); ?>" alt="" style="max-width:64px;height:64px;"></div>
                                            <?php } ?>
                                        </div>
                                        <div class="form-group">
                                            <button type="submit" name="submit" class="btn btn-primary">Update Task</button>
                                            <a href="view-task2.php" class="btn btn-secondary">Cancel</a>
                                        </div>
                                    </div>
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
<script>
$(document).ready(function(){
    function toggleDueDate(){
        if ($('#TaskType').val() === 'recurring') { $('#DueDateCol').hide(); $('#DueDate').removeAttr('required').val(''); }
        else { $('#DueDateCol').show(); $('#DueDate').attr('required','required'); }
    }
    $('#TaskType').on('change', toggleDueDate);
    toggleDueDate();
});
</script>
</body>
</html>
