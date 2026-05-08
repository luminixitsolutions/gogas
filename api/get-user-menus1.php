<?php
/**
 * Get User Menus API
 * Returns list of menu keys visible to all users (global config).
 * user_id is not checked for now.
 * Response: { "status": true, "menus": ["view_employees", "register_employee", ...] }
 *
 * Menu keys (must match app): view_employees, register_employee, today_attendance,
 * other_options, client_visit, visit_reports, menu_settings, update_password, logout
 *
 * Database: user_menus table (id, user_id, menu_key, is_visible).
 *   is_visible = 1 → show menu to all users
 *   is_visible = 0 → hide menu from all users
 *   Reads from user_menus WHERE is_visible = 1 (uses distinct menu_key).
 */

header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Max-Age: 3600");
header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// All valid menu keys (must match home_screen.dart)
$ALL_MENU_KEYS = [
    'view_employees',
    //'register_employee',
    'today_attendance',
    'other_options',
    //'client_visit',
    //'visit_reports',
    'menu_settings',
    'update_password',
    'logout',
];

try {
    $menus = [];

    $config_path = __DIR__ . 'database.php';
    if (file_exists($config_path)) {
        require_once $config_path;
        $database = new Database();
        $db = $database->getConnection();

        if ($db) {
            $table = 'user_menus';
            $stmt = $db->query("SELECT DISTINCT menu_key FROM {$table} WHERE is_visible = 1 ORDER BY menu_key");
            if ($stmt) {
                $rows = $stmt->fetchAll(PDO::FETCH_COLUMN);
                if (!empty($rows)) {
                    $menus = array_values(array_intersect($rows, $ALL_MENU_KEYS));
                }
            }
        }
    }

    // If no DB or no rows with is_visible=1, show all menus (default)
    if (empty($menus)) {
        $menus = $ALL_MENU_KEYS;
    }

    echo json_encode([
        'status' => true,
        'menus' => array_values($menus),
    ]);
    exit;

} catch (Exception $e) {
    echo json_encode([
        'status' => true,
        'menus' => $ALL_MENU_KEYS,
    ]);
    exit;
}
?>