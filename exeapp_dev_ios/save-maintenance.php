<?php
session_start();
require_once 'config.php';

$errors = [];
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-maintenance.php?msg=invalid');
    exit;
}

$pump_name = isset($_POST['pump_name']) ? trim($_POST['pump_name']) : '';
$inspection_date = isset($_POST['inspection_date']) ? trim($_POST['inspection_date']) : '';
if ($pump_name === '') $errors[] = 'Pump name is required.';
if ($inspection_date === '') $errors[] = 'Inspection date is required.';

$status_fields = ['dispensing_unit_status', 'air_machine_status', 'generator_status', 'fire_extinguisher_status', 'electrical_status', 'cctv_status', 'lighting_status'];
foreach ($status_fields as $f) {
    $v = isset($_POST[$f]) ? trim($_POST[$f]) : '';
    if ($v === '') {
        $errors[] = ucfirst(str_replace('_', ' ', $f)) . ' is required.';
    }
}

if (!empty($errors)) {
    $_SESSION['maintenance_errors'] = $errors;
    $_SESSION['maintenance_old'] = $_POST;
    header('Location: add-maintenance.php?msg=validation');
    exit;
}

$dispensing_unit_status = trim($_POST['dispensing_unit_status']);
$air_machine_status = trim($_POST['air_machine_status']);
$generator_status = trim($_POST['generator_status']);
$fire_extinguisher_status = trim($_POST['fire_extinguisher_status']);
$electrical_status = trim($_POST['electrical_status']);
$cctv_status = trim($_POST['cctv_status']);
$lighting_status = trim($_POST['lighting_status']);
$remarks = isset($_POST['remarks']) ? trim($_POST['remarks']) : null;

$sql = "INSERT INTO tbl_maintenance (pump_name, inspection_date, dispensing_unit_status, air_machine_status, generator_status, fire_extinguisher_status, electrical_status, cctv_status, lighting_status, remarks) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    $_SESSION['maintenance_errors'] = ['Database error.'];
    header('Location: add-maintenance.php?msg=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssssssssss', $pump_name, $inspection_date, $dispensing_unit_status, $air_machine_status, $generator_status, $fire_extinguisher_status, $electrical_status, $cctv_status, $lighting_status, $remarks);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    unset($_SESSION['maintenance_errors'], $_SESSION['maintenance_old']);
    header('Location: view-maintenance.php?msg=success');
} else {
    mysqli_stmt_close($stmt);
    $_SESSION['maintenance_errors'] = ['Failed to save.'];
    header('Location: add-maintenance.php?msg=error');
}
exit;
