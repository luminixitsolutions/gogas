<?php
/**
 * exeapp_dev_ios employee screens: DB from this folder's config.php (same as home.php),
 * division/validation helpers from inc_employee_helpers.php — no adm_kernel require.
 */
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once __DIR__ . DIRECTORY_SEPARATOR . 'config.php';
require_once __DIR__ . DIRECTORY_SEPARATOR . 'inc_employee_helpers.php';

/**
 * @param bool $isAjax If true, failed auth returns 403 + "0" (for ajax_employee.php).
 */
function ios_employee_require_user($isAjax = false)
{
    global $conn;
    $u = isset($_SESSION['User']) ? $_SESSION['User'] : null;
    if (empty($u['id']) || (string) ($u['Status'] ?? '') !== '1') {
        if ($isAjax) {
            header('Content-Type: text/plain; charset=UTF-8');
            http_response_code(403);
            echo '0';
            exit;
        }
        header('Location: index.php');
        exit;
    }
    $uid = (int) $u['id'];
    $rowU = getRecord("SELECT * FROM tbl_users WHERE id='" . $conn->real_escape_string((string) $uid) . "'");
    if (!empty($rowU)) {
        $_SESSION['User'] = $rowU;
    }
}
