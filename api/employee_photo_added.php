<?php


require_once 'database.php';

setCorsHeaders();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse('error', 'Only POST method allowed');
}

// Accept both form-urlencoded and JSON body
$employee_id = '';
$employee_name = '';
$user_id = '';
if (!empty($_POST['employee_id'])) {
    $employee_id = trim($_POST['employee_id']);
    $employee_name = isset($_POST['employee_name']) ? trim($_POST['employee_name']) : '';
    $user_id = isset($_POST['user_id']) ? trim($_POST['user_id']) : '';
} else {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);
    if (is_array($data)) {
        $employee_id = isset($data['employee_id']) ? trim((string) $data['employee_id']) : '';
        $employee_name = isset($data['employee_name']) ? trim((string) $data['employee_name']) : '';
        $user_id = isset($data['user_id']) ? trim((string) $data['user_id']) : '';
    }
}

logApiRequest('employee_photo_added', [
    'employee_id' => $employee_id,
    'employee_name' => $employee_name,
    'user_id' => $user_id,
]);

try {
    if ($employee_id === '' || $user_id === '') {
        sendJsonResponse('error', 'employee_id and user_id are required');
    }

    if ($employee_name === '') {
        $employee_name = 'Employee ' . $employee_id;
    }

    $database = new Database();
    $db = $database->getConnection();

    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }

    // Create table if not exists (ignore failure; table may already exist or use employee_photo_added_log.sql)
    try {
        $createTable = "CREATE TABLE IF NOT EXISTS employee_photo_added_log (
            id INT AUTO_INCREMENT PRIMARY KEY,
            employee_id VARCHAR(64) NOT NULL,
            employee_name VARCHAR(255) NOT NULL,
            user_id VARCHAR(64) NOT NULL,
            created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
            INDEX idx_employee_id (employee_id),
            INDEX idx_user_id (user_id),
            INDEX idx_created_at (created_at)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
        $db->exec($createTable);
    } catch (Exception $e) {
        // Table might already exist or DB user cannot CREATE; try insert anyway
    }

    $stmt = $db->prepare("INSERT INTO employee_photo_added_log (employee_id, employee_name, user_id) VALUES (?, ?, ?)");
    $stmt->execute([$employee_id, $employee_name, $user_id]);

    sendJsonResponse('success', 'Photo added confirmation recorded', [
        'employee_id' => $employee_id,
        'employee_name' => $employee_name,
        'user_id' => $user_id,
    ]);
} catch (Exception $e) {
    logApiRequest('employee_photo_added', ['error' => $e->getMessage()]);
    sendJsonResponse('error', 'Server error: ' . $e->getMessage());
}
