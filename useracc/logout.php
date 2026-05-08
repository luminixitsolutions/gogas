<?php
session_start();
unset($_SESSION['FieldUser'], $_SESSION['login_time']);
session_destroy();
header('Location: login.php');
exit;
