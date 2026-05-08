<?php 
session_start();
include_once 'config.php';
include_once 'auth.php';
$user_id = $_SESSION['Admin']['id'];
$MainPage = "Task";
$Page = "Add-Task";
?>
<!DOCTYPE html>
<html lang="en" class="default-style">

<head>
    <title><?php echo $Proj_Title; ?> - <?php if($_GET['id']) {?>Edit <?php } else{?> Add <?php } ?> Raw Stock
    </title>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui">
    <meta name="description" content="" />
    <meta name="keywords" content="">
    <meta name="author" content="" />

    <?php include_once 'header_script.php'; ?>
    <script src="ckeditor/ckeditor.js"></script>
</head>

<body>
    <style type="text/css">
    .password-tog-info {
        display: inline-block;
        cursor: pointer;
        font-size: 12px;
        font-weight: 600;
        position: absolute;
        right: 50px;
        top: 30px;
        text-transform: uppercase;
        z-index: 2;
    }
    </style>
     <div class="layout-wrapper layout-1 layout-without-sidenav">
        <div class="layout-inner">

             <?php include_once 'top_header.php'; include_once 'sidebar.php'; ?>


            <div class="layout-container">

                

               <?php 
$id = $_GET['id'];
$sql7 = "SELECT * FROM tbl_tasks WHERE id='$id'";
$row7 = getRecord($sql7);

if(isset($_POST['submit'])){

    $tasks     = isset($_POST["Task"]) ? $_POST["Task"] : array();
    $taskDates = isset($_POST["TaskDate"]) ? $_POST["TaskDate"] : array();
    $taskTypes = isset($_POST["TaskType"]) ? $_POST["TaskType"] : array();
    $dueDates  = isset($_POST["DueDate"]) ? $_POST["DueDate"] : array();
    $priorities= isset($_POST["Priority"]) ? $_POST["Priority"] : array();
    $date      = date('Y-m-d H:i:s');

    // Get Logged-in User Name (Sender Name for Template)
    $sqlUser = "SELECT Fname FROM tbl_users WHERE id='$user_id'";
    $rowUser = getRecord($sqlUser);
    $LoginUserName = $rowUser['Fname'] ?? 'Admin';

    /* ===== PER-TASK PHOTO UPLOAD ===== */
    $taskPhotos = array();
    $numPhotoInputs = !empty($_FILES['TaskPhoto']['name']) && is_array($_FILES['TaskPhoto']['name']) ? count($_FILES['TaskPhoto']['name']) : 0;
    $oldPhotos = isset($_POST['OldTaskPhoto']) && is_array($_POST['OldTaskPhoto']) ? $_POST['OldTaskPhoto'] : array();
    for ($p = 0; $p < $numPhotoInputs; $p++) {
        $photoPath = '';
        if (!empty($_FILES['TaskPhoto']['name'][$p]) && $_FILES['TaskPhoto']['error'][$p] === UPLOAD_ERR_OK) {
            $randno = rand(1, 9999) . '_' . $p . '_' . time();
            $fnm = substr($_FILES['TaskPhoto']['name'][$p], 0, strrpos($_FILES['TaskPhoto']['name'][$p], '.'));
            $fnm = str_replace(" ", "_", $fnm);
            $ext = substr($_FILES['TaskPhoto']['name'][$p], strpos($_FILES['TaskPhoto']['name'][$p], "."));
            $dest = '../taskfiles/' . $randno . "_" . $fnm . $ext;
            $imagepath = $randno . "_" . $fnm . $ext;
            if (move_uploaded_file($_FILES['TaskPhoto']['tmp_name'][$p], $dest)) {
                $photoPath = $imagepath;
            }
        }
        $taskPhotos[$p] = !empty($photoPath) ? $photoPath : (isset($oldPhotos[$p]) ? $conn->real_escape_string(trim($oldPhotos[$p])) : '');
    }

    /* ===== TASK LOOP (per-task: exec, date, type, due date, priority, photo) ===== */
    if(count($tasks) > 0){
        $exeIdsByTask = isset($_POST['ExeId']) && is_array($_POST['ExeId']) ? $_POST['ExeId'] : array();
        $saveError    = '';
        for ($i = 0; $i < count($tasks); $i++) {

            if (trim($tasks[$i]) == '') continue;

            $Task     = $conn->real_escape_string(trim($tasks[$i]));
            $TaskDate = isset($taskDates[$i]) ? $conn->real_escape_string(trim($taskDates[$i])) : date('Y-m-d');
            $TaskType = isset($taskTypes[$i]) ? $conn->real_escape_string(trim($taskTypes[$i])) : 'one_time';
            // Recurring: no completion date (continues until task is completed)
            $DueDate  = ($TaskType === 'recurring') ? null : (isset($dueDates[$i]) && $dueDates[$i] !== '' ? $conn->real_escape_string(trim($dueDates[$i])) : $TaskDate);
            $Priority = isset($priorities[$i]) ? $conn->real_escape_string(trim($priorities[$i])) : 'medium';
            $Photo    = isset($taskPhotos[$i]) ? $conn->real_escape_string(trim($taskPhotos[$i])) : '';

            $raw = isset($exeIdsByTask[$i]) ? $exeIdsByTask[$i] : null;
            $execs = is_array($raw) ? $raw : (strlen(trim((string)$raw)) ? array($raw) : array());
            $execs = array_filter(array_map('intval', $execs)); // ensure integers, remove 0
            if (empty($execs)) {
                $saveError = 'Please select at least one Executive for Task ' . ($i + 1) . ' ("' . trim($tasks[$i]) . '").';
                break;
            }
            foreach ($execs as $ExeId) {
                $ExeId = (int)$ExeId;
                if ($ExeId <= 0) continue;

                $sql2 = "SELECT Fname,Phone FROM tbl_users WHERE id=" . $ExeId;
                $row2 = getRecord($sql2);
                $VedName  = $row2['Fname'] ?? 'User';
                $VedPhone = $row2['Phone'] ?? '';

                $dueVal = ($DueDate === null) ? 'NULL' : "'$DueDate'";
                $sql = "INSERT INTO tbl_task_new 
                        SET UserId='$ExeId',
                            TaskDate='$TaskDate',
                            DueDate=$dueVal,
                            TaskType='$TaskType',
                            TaskName='$Task',
                            CreatedBy='$user_id',
                            CreatedDate='$date',
                            Status='0',
                            Photo='$Photo',
                            Priority='$Priority'";
                $conn->query($sql);

                $Phone = $VedPhone;
                $template_id = "task_reminder_2";
                $VedName        = $VedName ?: 'User';
                $LoginUserName  = $LoginUserName ?: 'Admin';
                $Task           = $Task ?: 'New Task Assigned';
                $DueDateFmt = ($DueDate !== null && $DueDate !== '') ? date('d/m/Y', strtotime($DueDate)) : date('d/m/Y');
                $DueDate = $DueDateFmt;
                include '../inc-whatsapp-sms.php';
            }
        }
        if ($saveError !== '') {
            echo "<script>alert('" . addslashes($saveError) . "');</script>";
        } else {
            echo "<script>alert('Task Allocated Successfully!');window.location.href='add-task2.php';</script>";
        }
    }
}
?>


                <div class="layout-content">

                    <div class="container-fluid flex-grow-1 container-p-y">
                        <h4 class="font-weight-bold py-3 mb-0"><?php if($_GET['id']) {?>Edit <?php } else{?> Add
                            <?php } ?> Task</h4>

                        <div class="card mb-4">
                            <div class="card-body">
                                 <form id="validation-form" method="post" autocomplete="off" enctype="multipart/form-data">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div id="alert_message"></div>
                                        <input type="hidden" name="id" value="<?php echo $_GET['id']; ?>" id="userid">
                                        <input type="hidden" name="action" value="Save" id="action">

                                        <div id="task_blocks">
                                            <!-- Task 1 -->
                                            <div class="task-block card card-bordered mb-3" id="task_block_0" data-index="0">
                                                <div class="card-header d-flex justify-content-between align-items-center py-2">
                                                    <strong class="mb-0">Task 1</strong>
                                                </div>
                                                <div class="card-body">
                                                    <div class="form-group mb-2">
                                                        <label class="form-label">Executive<span class="text-danger">*</span></label>
                                                        <select id="exe_select_0" class="form-control exe-select" name="ExeId[][]" required data-placeholder="Select Executive">
                                                            <option value="">Select Executive</option>
                                                            <?php 
                                                            $sql12 = "SELECT id,ShopName,CustomerId FROM tbl_users WHERE Status='1' AND Roll NOT IN(1,5,55,9,22,23,63) AND Fname!='' ORDER BY Fname";
                                                            $row12 = getList($sql12);
                                                            foreach($row12 as $result){
                                                            ?>
                                                            <option <?php if($row7["ExeId"] == $result['id']) {?> selected <?php } ?> value="<?php echo $result['id'];?>">
                                                                <?php echo $result['ShopName']." (".$result['CustomerId'].")"; ?></option>
                                                            <?php } ?>
                                                        </select>
                                                    </div>
                                                    <div class="row">
                                                        <div class="form-group col-md-3">
                                                            <label class="form-label">Task Date<span class="text-danger">*</span></label>
                                                            <input type="date" name="TaskDate[]" class="form-control task-date" value="<?php echo $row7["TaskDate"]; ?>" required>
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label class="form-label">Task Type<span class="text-danger">*</span></label>
                                                            <select name="TaskType[]" class="form-control task-type" required>
                                                                <option value="one_time" <?php echo (!isset($row7['TaskType']) || $row7['TaskType']=='one_time') ? 'selected' : ''; ?>>One time task</option>
                                                                <option value="recurring" <?php echo (isset($row7['TaskType']) && $row7['TaskType']=='recurring') ? 'selected' : ''; ?>>Recurring task</option>
                                                            </select>
                                                        </div>
                                                        <div class="form-group col-md-3 due-date-col">
                                                            <label class="form-label">Task Completion Date<span class="text-danger">*</span></label>
                                                            <input type="date" name="DueDate[]" class="form-control task-due-date" value="<?php echo $row7["DueDate"]; ?>">
                                                        </div>
                                                        <div class="form-group col-md-3">
                                                            <label class="form-label">Priority</label>
                                                            <select name="Priority[]" class="form-control task-priority">
                                                                <option value="low" <?php echo (isset($row7['Priority']) && $row7['Priority']=='low') ? 'selected' : ''; ?>>Low</option>
                                                                <option value="medium" <?php echo (!isset($row7['Priority']) || $row7['Priority']=='medium') ? 'selected' : ''; ?>>Medium</option>
                                                                <option value="high" <?php echo (isset($row7['Priority']) && $row7['Priority']=='high') ? 'selected' : ''; ?>>High</option>
                                                            </select>
                                                        </div>
                                                    </div>
                                                    <div class="form-group">
                                                        <label class="form-label">Task Name<span class="text-danger">*</span></label>
                                                        <input type="text" name="Task[]" class="form-control" placeholder="Enter task name" required>
                                                    </div>
                                                    <div class="form-group mb-0">
                                                        <label class="form-label">Attach Photo/File</label>
                                                        <label class="custom-file">
                                                            <input type="file" class="custom-file-input task-photo-input" name="TaskPhoto[]" style="opacity: 1;">
                                                            <input type="hidden" name="OldTaskPhoto[]" value="<?php echo $row7['Photo'];?>">
                                                            <span class="custom-file-label">Choose file</span>
                                                        </label>
                                                        <?php if(!empty($row7['Photo'])){ ?>
                                                        <div class="mt-2 show-task-photo">
                                                            <img src="../taskfiles/<?php echo $row7['Photo'];?>" alt="" class="img-fluid" style="max-width: 64px; height: 64px;">
                                                        </div>
                                                        <?php } ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <button type="button" class="btn btn-success add_task_block">+ Add more task</button>
                                        </div>

                                        <div class="form-group">
                                            <button type="submit" name="submit" class="btn btn-primary btn-finish" id="submit">Submit</button>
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
      $(document).ready(function() {
        var taskBlockIndex = 1;

        // Store Executive options HTML once (before Select2) so Task 3,4,5... get same options and display works
        var exeSelectOptionsHtml = $('#task_blocks .task-block:first .exe-select').html() || '';

        // Toggle Task Completion Date per block based on Task Type
        function toggleDueDateInBlock($block) {
            var $col = $block.find('.due-date-col');
            var $input = $block.find('.task-due-date');
            var taskType = $block.find('.task-type').val();
            if (taskType === 'recurring') {
                $col.hide();
                $input.removeAttr('required').val('');
            } else {
                $col.show();
                $input.attr('required', 'required');
            }
        }

        $(document).on('change', '.task-type', function() {
            var $block = $(this).closest('.task-block');
            toggleDueDateInBlock($block);
        });

        // Run on load for first block
        toggleDueDateInBlock($('#task_block_0'));

        // Init Executive as single-select with placeholder (so selection shows in Task 1 and Task 2)
        function initExeSelect2($el) {
            if (!$el || !$el.length || typeof $el.select2 !== 'function') return;
            if ($el.data('select2')) try { $el.select2('destroy'); } catch (e) {}
            $el.select2({
                placeholder: 'Select Executive',
                allowClear: true,
                width: '100%',
                theme: 'default'
            });
        }
        // Delay init so our config wins over any theme init on .select2-demo
        setTimeout(function() { initExeSelect2($('.exe-select')); }, 50);

        // Populate "Copy executives from" dropdown in each task block (list other tasks only)
        function updateCopyExeDropdowns() {
            $('#task_blocks .task-block').each(function(idx) {
                var $block = $(this);
                var $sel = $block.find('.copy-exe-from');
                $sel.empty().append('<option value="">— Select task —</option>');
                $('#task_blocks .task-block').each(function(i) {
                    if (i !== idx) $sel.append('<option value="' + i + '">Task ' + (i + 1) + '</option>');
                });
            });
        }
        updateCopyExeDropdowns();

        // Copy executives from another task
        $(document).on('click', '.copy-exe-btn', function() {
            var $row = $(this).closest('.copy-exe-row');
            var $block = $row.closest('.task-block');
            var fromIdx = $row.find('.copy-exe-from').val();
            if (fromIdx === '' || fromIdx === undefined) {
                alert('Please select a task to copy from.');
                return;
            }
            var $sourceBlock = $('#task_blocks .task-block').eq(parseInt(fromIdx, 10));
            var $sourceSelect = $sourceBlock.find('.exe-select');
            var $targetSelect = $block.find('.exe-select');
            var vals = $sourceSelect.val();
            var val = (vals && (Array.isArray(vals) ? vals.length : vals)) ? (Array.isArray(vals) ? vals[0] : vals) : null;
            if (!val) {
                alert('Task ' + (parseInt(fromIdx, 10) + 1) + ' has no executive selected.');
                return;
            }
            $targetSelect.val(val).trigger('change');
        });

        // Update "Choose file" label when user selects a file (all task blocks)
        $(document).on('change', '.task-photo-input', function() {
            var f = $(this).val().replace(/.*[\\\/]/, '');
            $(this).siblings('.custom-file-label').text(f || 'Choose file');
        });

        // Add more task block
        $('.add_task_block').on('click', function() {
            var blockNum = taskBlockIndex + 1;
            var html = '<div class="task-block card card-bordered mb-3" id="task_block_' + taskBlockIndex + '" data-index="' + taskBlockIndex + '">';
            html += '<div class="card-header d-flex justify-content-between align-items-center py-2">';
            html += '<strong class="mb-0">Task ' + blockNum + '</strong>';
            html += '<button type="button" class="btn btn-sm btn-danger remove_task_block">Remove this task</button>';
            html += '</div>';
            html += '<div class="card-body">';
            html += '<div class="form-group mb-2"><label class="form-label">Executive<span class="text-danger">*</span></label>';
            html += '<select id="exe_select_' + taskBlockIndex + '" class="form-control exe-select" name="ExeId[][]" required data-placeholder="Select Executive">' + exeSelectOptionsHtml + '</select></div>';
            html += '<div class="row">';
            html += '<div class="form-group col-md-3"><label class="form-label">Task Date<span class="text-danger">*</span></label>';
            html += '<input type="date" name="TaskDate[]" class="form-control task-date" required></div>';
            html += '<div class="form-group col-md-3"><label class="form-label">Task Type<span class="text-danger">*</span></label>';
            html += '<select name="TaskType[]" class="form-control task-type" required>';
            html += '<option value="one_time">One time task</option><option value="recurring">Recurring task</option></select></div>';
            html += '<div class="form-group col-md-3 due-date-col"><label class="form-label">Task Completion Date<span class="text-danger">*</span></label>';
            html += '<input type="date" name="DueDate[]" class="form-control task-due-date"></div>';
            html += '<div class="form-group col-md-3"><label class="form-label">Priority</label>';
            html += '<select name="Priority[]" class="form-control task-priority">';
            html += '<option value="low">Low</option><option value="medium" selected>Medium</option><option value="high">High</option></select></div>';
            html += '</div>';
            html += '<div class="form-group"><label class="form-label">Task Name<span class="text-danger">*</span></label>';
            html += '<input type="text" name="Task[]" class="form-control" placeholder="Enter task name" required></div>';
            html += '<div class="form-group mb-0"><label class="form-label">Attach Photo/File</label>';
            html += '<label class="custom-file"><input type="file" class="custom-file-input task-photo-input" name="TaskPhoto[]" style="opacity: 1;">';
            html += '<input type="hidden" name="OldTaskPhoto[]" value=""><span class="custom-file-label">Choose file</span></label></div>';
            html += '</div></div>';
            $('#task_blocks').append(html);
            toggleDueDateInBlock($('#task_block_' + taskBlockIndex));
            taskBlockIndex++;
            // Renumber task titles, Executive select ids, and update Copy-from dropdowns
            $('#task_blocks .task-block').each(function(idx) {
                $(this).attr('id', 'task_block_' + idx).attr('data-index', idx);
                $(this).find('.card-header strong').first().text('Task ' + (idx + 1));
                $(this).find('.exe-select').attr('id', 'exe_select_' + idx);
            });
            updateCopyExeDropdowns();
            // Init Executive select for the NEW block only (last one) so selection shows in Task 3,4,5...
            setTimeout(function() {
                var $newExe = $('#task_blocks .task-block:last .exe-select');
                if ($newExe.length && !$newExe.data('select2')) initExeSelect2($newExe);
            }, 150);
        });

        $(document).on('click', '.remove_task_block', function() {
            if ($('#task_blocks .task-block').length <= 1) {
                alert('At least one task is required.');
                return;
            }
            if (confirm('Remove this task?')) {
                $(this).closest('.task-block').remove();
                $('#task_blocks .task-block').each(function(idx) {
                    $(this).attr('id', 'task_block_' + idx).attr('data-index', idx);
                    $(this).find('.card-header strong').first().text('Task ' + (idx + 1));
                    $(this).find('.exe-select').attr('id', 'exe_select_' + idx);
                });
                taskBlockIndex = $('#task_blocks .task-block').length;
                updateCopyExeDropdowns();
            }
        });
      }); 
 </script>
</body>

</html>