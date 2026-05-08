<?php
/**
 * Database Configuration for Face Recognition Attendance System
 */

class Database {
    public $conn;

    /**
     * Get database connection
     */
    public function getConnection() {
        $this->conn = null;

        $host = getenv('DB_HOST') ?: 'localhost';
        $db_name = getenv('DB_NAME') ?: 'kwickbill_gogas';
        $username = getenv('DB_USER') ?: 'kwickbill_gogas';
        $password = getenv('DB_PASSWORD') ?: '';

        try {
            $this->conn = new PDO("mysql:host=" . $host . ";dbname=" . $db_name,
                                 $username, $password);
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }

        return $this->conn;
    }
}

/**
 * Configuration constants
 */
define('UPLOAD_DIR', '../uploads/');
define('EMPLOYEE_PHOTOS_DIR', UPLOAD_DIR . 'employees/');
define('ATTENDANCE_PHOTOS_DIR', UPLOAD_DIR . 'attendance/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_IMAGE_TYPES', ['image/jpeg', 'image/jpg', 'image/png']);
define('FACE_RECOGNITION_THRESHOLD', 0.75);
define('MAX_ATTENDANCE_DISTANCE', 100); // meters

// OpenAI API Configuration
define('OPENAI_API_KEY', getenv('OPENAI_API_KEY') ?: '');
define('USE_OPENAI_FACE_RECOGNITION', true); // Set to true to use OpenAI, false for traditional method

/**
 * Create upload directories if they don't exist
 */
function createUploadDirectories() {
    $directories = [
        EMPLOYEE_PHOTOS_DIR,
        ATTENDANCE_PHOTOS_DIR
    ];
    
    foreach ($directories as $dir) {
        if (!file_exists($dir)) {
            mkdir($dir, 0755, true);
        }
    }
}

/**
 * Set CORS headers for API responses
 */
function setCorsHeaders() {
    header("Access-Control-Allow-Origin: *");
    header("Content-Type: application/json; charset=UTF-8");
    header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
    header("Access-Control-Max-Age: 3600");
    header("Access-Control-Allow-Headers: Content-Type, Access-Control-Allow-Headers, Authorization, X-Requested-With");
    
    // Handle preflight OPTIONS request
    if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
        http_response_code(200);
        exit();
    }
}

/**
 * Send JSON response
 */
function sendJsonResponse($status, $message, $data = null) {
    $response = [
        'status' => $status,
        'message' => $message,
        'timestamp' => date('Y-m-d H:i:s')
    ];
    
    if ($data !== null) {
        $response['data'] = $data;
    }
    
    echo json_encode($response);
    exit();
}

/**
 * Log API requests for debugging
 */
function logApiRequest($endpoint, $data = null) {
    $log_entry = [
        'timestamp' => date('Y-m-d H:i:s'),
        'endpoint' => $endpoint,
        'method' => $_SERVER['REQUEST_METHOD'],
        'ip' => $_SERVER['REMOTE_ADDR'] ?? 'unknown',
        'data' => $data
    ];
    
    $log_file = '../logs/api_' . date('Y-m-d') . '.log';
    $log_dir = dirname($log_file);
    
    if (!file_exists($log_dir)) {
        mkdir($log_dir, 0755, true);
    }
    
    file_put_contents($log_file, json_encode($log_entry) . PHP_EOL, FILE_APPEND | LOCK_EX);
}
?>
