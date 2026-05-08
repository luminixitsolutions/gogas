<?php
session_start();
require_once 'config.php';

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;
if ($id < 1) {
    header('Location: view-maintenance.php?msg=invalid');
    exit;
}

$stmt = mysqli_prepare($conn, 'DELETE FROM tbl_maintenance WHERE id = ?');
if (!$stmt) {
    header('Location: view-maintenance.php?msg=error');
    exit;
}
mysqli_stmt_bind_param($stmt, 'i', $id);
if (mysqli_stmt_execute($stmt)) {
    mysqli_stmt_close($stmt);
    header('Location: view-maintenance.php?msg=deleted');
} else {
    mysqli_stmt_close($stmt);
    header('Location: view-maintenance.php?msg=error');
}
exit;
