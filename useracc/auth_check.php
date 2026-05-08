<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$fu = isset($_SESSION['FieldUser']) ? $_SESSION['FieldUser'] : null;
if (empty($fu) || (int) $fu['Roll'] !== 5 || (string) $fu['Status'] !== '1') {
    header('Location: login.php');
    exit;
}
