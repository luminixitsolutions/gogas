<?php
session_start();
include_once __DIR__ . '/config.php';

$lifetime = 9 * 60 * 60;
ini_set('session.gc_maxlifetime', $lifetime);
session_set_cookie_params($lifetime);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$username = isset($_POST['Username']) ? trim((string) $_POST['Username']) : '';
$password = isset($_POST['Password']) ? (string) $_POST['Password'] : '';

if ($username === '' || $password === '') {
    header('Location: login.php?err=1');
    exit;
}

$escUser = $conn->real_escape_string($username);
$escPass = $conn->real_escape_string($password);

$sql = "SELECT * FROM tbl_users WHERE Phone='" . $escUser . "' AND Password='" . $escPass . "' AND Roll=5 AND Status=1 LIMIT 1";
$row = getRecord($sql);

if (empty($row)) {
    $sql2 = "SELECT * FROM tbl_users WHERE EmailId='" . $escUser . "' AND Password='" . $escPass . "' AND Roll=5 AND Status=1 LIMIT 1";
    $row = getRecord($sql2);
}

if (empty($row)) {
    header('Location: login.php?err=1');
    exit;
}

$_SESSION['FieldUser'] = $row;
$_SESSION['login_time'] = time();

header('Location: dashboard.php');
exit;
