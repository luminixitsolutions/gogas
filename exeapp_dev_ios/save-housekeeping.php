<?php
session_start();
require_once 'config.php';

$errors = [];
$required = ['pump_name', 'inspection_date', 'inspection_time', 'shift', 'inspector_name', 'designation'];

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: add-housekeeping.php?msg=invalid');
    exit;
}

foreach ($required as $key) {
    $val = isset($_POST[$key]) ? trim($_POST[$key]) : '';
    if ($val === '') {
        $errors[] = ucfirst(str_replace('_', ' ', $key)) . ' is required.';
    }
}

if (!empty($errors)) {
    $_SESSION['housekeeping_errors'] = $errors;
    $_SESSION['housekeeping_old'] = $_POST;
    header('Location: add-housekeeping.php?msg=validation');
    exit;
}

$pump_name = trim($_POST['pump_name']);
$location = $pump_name;
$pump_code = '';
$inspection_date = trim($_POST['inspection_date']);
$inspection_time = trim($_POST['inspection_time']);
$shift = trim($_POST['shift']);
$inspector_name = trim($_POST['inspector_name']);
$designation = trim($_POST['designation']);

$forecourt_clean = isset($_POST['forecourt_clean']) ? 1 : 0;
$pump_clean = isset($_POST['pump_clean']) ? 1 : 0;
$no_oil_spillage = isset($_POST['no_oil_spillage']) ? 1 : 0;
$drainage_clear = isset($_POST['drainage_clear']) ? 1 : 0;
$garbage_bins_available = isset($_POST['garbage_bins_available']) ? 1 : 0;
$garbage_disposed = isset($_POST['garbage_disposed']) ? 1 : 0;
$waiting_area_clean = isset($_POST['waiting_area_clean']) ? 1 : 0;
$office_clean = isset($_POST['office_clean']) ? 1 : 0;

$sql = "INSERT INTO tbl_housekeeping (pump_name, location, pump_code, inspection_date, inspection_time, shift, inspector_name, designation, forecourt_clean, pump_clean, no_oil_spillage, drainage_clear, garbage_bins_available, garbage_disposed, waiting_area_clean, office_clean) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
if (!$stmt) {
    $_SESSION['housekeeping_errors'] = ['Database error.'];
    header('Location: add-housekeeping.php?msg=error');
    exit;
}

mysqli_stmt_bind_param($stmt, 'ssssssssiiiiiiii', $pump_name, $location, $pump_code, $inspection_date, $inspection_time, $shift, $inspector_name, $designation, $forecourt_clean, $pump_clean, $no_oil_spillage, $drainage_clear, $garbage_bins_available, $garbage_disposed, $waiting_area_clean, $office_clean);

if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    unset($_SESSION['housekeeping_errors'], $_SESSION['housekeeping_old']);
    header('Location: view-housekeeping.php?msg=success');
} else {
    mysqli_stmt_close($stmt);
    $_SESSION['housekeeping_errors'] = ['Failed to save.'];
    header('Location: add-housekeeping.php?msg=error');
}
exit;
