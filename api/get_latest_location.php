<?php
/**
 * Get Latest Location API
 * GET /api/get_latest_location.php?employee_id=5
 * 
 * Returns the most recent location record for an employee
 * Only returns location for employees with roll = 161 (authorized for location tracking)
 */

require_once 'database.php';

// Set CORS headers
setCorsHeaders();

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse('error', 'Only GET method is allowed');
}

try {
    // Get employee_id from query parameter
    if (!isset($_GET['employee_id'])) {
        sendJsonResponse('error', 'Missing required parameter: employee_id');
    }
    
    $employeeId = intval($_GET['employee_id']);
    
    // Validate employee_id
    if ($employeeId <= 0) {
        sendJsonResponse('error', 'Invalid employee_id');
    }
    
    // Get database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }
    
    // Security check: Verify employee exists and has roll = 161
    $roleCheckQuery = "SELECT id FROM tbl_users WHERE id = :employee_id AND roll = 161 LIMIT 1";
    $roleCheckStmt = $db->prepare($roleCheckQuery);
    $roleCheckStmt->bindParam(':employee_id', $employeeId, PDO::PARAM_INT);
    $roleCheckStmt->execute();
    
    $authorizedUser = $roleCheckStmt->fetch(PDO::FETCH_ASSOC);
    
    if (!$authorizedUser) {
        sendJsonResponse('error', 'Employee not found or does not have permission for location tracking');
    }
    
    // Prepare select statement - get most recent location
    $query = "SELECT latitude, longitude, speed, created_at 
              FROM employee_location_logs 
              WHERE employee_id = :employee_id 
              ORDER BY created_at DESC 
              LIMIT 1";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':employee_id', $employeeId, PDO::PARAM_INT);
    $stmt->execute();
    
    $result = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($result) {
        // Format the response
        $data = [
            'latitude' => floatval($result['latitude']),
            'longitude' => floatval($result['longitude']),
            'speed' => $result['speed'] !== null ? floatval($result['speed']) : null,
            'created_at' => $result['created_at']
        ];
        
        sendJsonResponse('success', 'Latest location retrieved', $data);
    } else {
        sendJsonResponse('error', 'No location found for this employee');
    }
    
} catch (PDOException $e) {
    error_log("Database error in get_latest_location.php: " . $e->getMessage());
    sendJsonResponse('error', 'Database error occurred');
} catch (Exception $e) {
    error_log("Error in get_latest_location.php: " . $e->getMessage());
    sendJsonResponse('error', 'An error occurred while retrieving location');
}
?>
