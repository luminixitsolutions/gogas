<?php
session_start();
if (!empty($_SESSION['FieldUser']) && (int) $_SESSION['FieldUser']['Roll'] === 5 && (string) $_SESSION['FieldUser']['Status'] === '1') {
    header('Location: dashboard.php');
    exit;
}
header('Location: login.php');
exit;
