<?php
/**
 * Shared bootstrap for employee-app AJAX under exeapp_dev_ios/ajax_files/.
 * Uses same DB + helpers as add-employee.php (exeapp_dev_ios config + inc_employee_helpers).
 */
require_once dirname(__DIR__) . '/inc_employee_app_bootstrap.php';
ios_employee_require_user(true);
$user_id = (int) ($_SESSION['User']['id'] ?? 0);
