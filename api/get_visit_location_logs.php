<?php
/**
 * Get Visit Location Logs API
 * GET /api/get_visit_location_logs.php?employee_id=xxx&start_time=xxx&end_time=xxx
 * 
 * Returns location logs from employee_location_logs table for a specific time range
 * Used to show the actual path an employee took during a visit
 */

require_once 'database.php';

// Set CORS headers
setCorsHeaders();

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse('error', 'Only GET method is allowed');
}

try {
    // Get parameters
    $employeeId = isset($_GET['employee_id']) ? intval($_GET['employee_id']) : null;
    $startTime = isset($_GET['start_time']) ? $_GET['start_time'] : null;
    $endTime = isset($_GET['end_time']) ? $_GET['end_time'] : null;
    
    if (!$employeeId || $employeeId <= 0) {
        sendJsonResponse('error', 'Missing or invalid employee_id');
    }
    
    if (!$startTime || !$endTime) {
        sendJsonResponse('error', 'Missing required parameters: start_time and end_time');
    }
    
    // Get database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }
    
    // Query location logs between start_time and end_time for the employee
    $query = "SELECT latitude, longitude, speed, created_at 
              FROM employee_location_logs 
              WHERE employee_id = :employee_id 
                AND created_at >= :start_time 
                AND created_at <= :end_time
              ORDER BY created_at ASC";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':employee_id', $employeeId, PDO::PARAM_INT);
    $stmt->bindParam(':start_time', $startTime, PDO::PARAM_STR);
    $stmt->bindParam(':end_time', $endTime, PDO::PARAM_STR);
    $stmt->execute();
    
    $locationLogs = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Format the response
    $data = [];
    foreach ($locationLogs as $log) {
        $data[] = [
            'latitude' => floatval($log['latitude']),
            'longitude' => floatval($log['longitude']),
            'speed' => $log['speed'] !== null ? floatval($log['speed']) : null,
            'created_at' => $log['created_at']
        ];
    }
    
    sendJsonResponse('success', 'Location logs retrieved', [
        'logs' => $data,
        'count' => count($data)
    ]);
    
} catch (PDOException $e) {
    error_log("Database error in get_visit_location_logs.php: " . $e->getMessage());
    sendJsonResponse('error', 'Database error: ' . $e->getMessage());
} catch (Exception $e) {
    error_log("Error in get_visit_location_logs.php: " . $e->getMessage());
    sendJsonResponse('error', 'Error: ' . $e->getMessage());
}
