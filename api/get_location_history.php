<?php
require_once 'database.php';

// Set CORS headers
setCorsHeaders();

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse('error', 'Only GET method is allowed');
}

try {
    // Get parameters from query string
    if (!isset($_GET['employee_id'])) {
        sendJsonResponse('error', 'Missing required parameter: employee_id');
    }
    
    if (!isset($_GET['date'])) {
        sendJsonResponse('error', 'Missing required parameter: date');
    }
    
    $employeeId = intval($_GET['employee_id']);
    $date = $_GET['date'];
    
    // Validate employee_id
    if ($employeeId <= 0) {
        sendJsonResponse('error', 'Invalid employee_id');
    }
    
    // Validate date format (YYYY-MM-DD)
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
        sendJsonResponse('error', 'Invalid date format. Use YYYY-MM-DD');
    }
    
    // Validate date is valid
    $dateParts = explode('-', $date);
    if (!checkdate($dateParts[1], $dateParts[2], $dateParts[0])) {
        sendJsonResponse('error', 'Invalid date');
    }
    
    // Get database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }
    
    // Prepare select statement - get all locations for the date
    $query = "SELECT latitude, longitude, speed, TIME(created_at) as created_at 
              FROM employee_location_logs 
              WHERE employee_id = :employee_id 
              AND DATE(created_at) = :date 
              ORDER BY created_at ASC";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':employee_id', $employeeId, PDO::PARAM_INT);
    $stmt->bindParam(':date', $date, PDO::PARAM_STR);
    $stmt->execute();
    
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format the response
    $data = [];
    foreach ($results as $row) {
        $data[] = [
            'latitude' => floatval($row['latitude']),
            'longitude' => floatval($row['longitude']),
            'speed' => $row['speed'] !== null ? floatval($row['speed']) : null,
            'created_at' => $row['created_at'] // Time only (HH:MM:SS)
        ];
    }
    
    sendJsonResponse('success', 'Location history retrieved', $data);
    
} catch (PDOException $e) {
    error_log("Database error in get_location_history.php: " . $e->getMessage());
    sendJsonResponse('error', 'Database error occurred');
} catch (Exception $e) {
    error_log("Error in get_location_history.php: " . $e->getMessage());
    sendJsonResponse('error', 'An error occurred while retrieving location history');
}
?>
