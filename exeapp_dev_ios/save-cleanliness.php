<?php
session_start();
require_once 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-cleanliness.php?msg=invalid');
    exit;
}

$pump_name = isset($_POST['pump_name']) ? trim($_POST['pump_name']) : '';
$inspection_date = isset($_POST['inspection_date']) ? trim($_POST['inspection_date']) : '';
if ($pump_name === '') $errors[] = 'Pump name is required.';
if ($inspection_date === '') $errors[] = 'Inspection date is required.';

if (!empty($errors)) {
    $_SESSION['cleanliness_errors'] = $errors;
    $_SESSION['cleanliness_old'] = $_POST;
    header('Location: add-cleanliness.php?msg=validation');
    exit;
}

$washroom_condition = isset($_POST['washroom_condition']) ? trim($_POST['washroom_condition']) : null;
$handwash_available = isset($_POST['handwash_available']) ? 1 : 0;
$drinking_water_clean = isset($_POST['drinking_water_clean']) ? 1 : 0;
$staff_uniform_clean = isset($_POST['staff_uniform_clean']) ? 1 : 0;
$dustbin_covered = isset($_POST['dustbin_covered']) ? 1 : 0;
$remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : null;

$sql = "INSERT INTO tbl_cleanliness (pump_name, inspection_date, washroom_condition, handwash_available, drinking_water_clean, staff_uniform_clean, dustbin_covered, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    $_SESSION['cleanliness_errors'] = ['Database error.'];
    header('Location: add-cleanliness.php?msg=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 'sssiiiss', $pump_name, $inspection_date, $washroom_condition, $handwash_available, $drinking_water_clean, $staff_uniform_clean, $dustbin_covered, $remarks);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    unset($_SESSION['cleanliness_errors'], $_SESSION['cleanliness_old']);
    header('Location: view-cleanliness.php?msg=success');
} else {
    mysqli_stmt_close($stmt);
    $_SESSION['cleanliness_errors'] = ['Failed to save.'];
    header('Location: add-cleanliness.php?msg=error');
}
exit;
