<?php
/**
 * Save Live Location API
 * POST /api/save_location.php
 * 
 * Saves employee GPS location to database
 * Called every 5 seconds from Flutter app background location tracking
 * 
 * Security: Only users with roll = 161 in tbl_users can send location data
 * Behavior: Every location ping is stored, even if employee is stationary
 */

require_once 'database.php';

// Set CORS headers
setCorsHeaders();

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendJsonResponse('error', 'Only POST method is allowed');
}

try {
    // Get JSON input
    $input = file_get_contents('php://input');
    $data = json_decode($input, true);
    
    // Validate input
    if (!isset($data['employee_id']) || !isset($data['latitude']) || !isset($data['longitude'])) {
        sendJsonResponse('error', 'Missing required fields: employee_id, latitude, longitude');
    }
    
    $employeeId = intval($data['employee_id']);
    $latitude = floatval($data['latitude']);
    $longitude = floatval($data['longitude']);
    $speed = isset($data['speed']) ? floatval($data['speed']) : null;
    
    // Validate employee_id
    if ($employeeId <= 0) {
        sendJsonResponse('error', 'Invalid employee_id');
    }
    
    // Validate latitude (-90 to 90)
    if ($latitude < -90 || $latitude > 90) {
        sendJsonResponse('error', 'Invalid latitude. Must be between -90 and 90');
    }
    
    // Validate longitude (-180 to 180)
    if ($longitude < -180 || $longitude > 180) {
        sendJsonResponse('error', 'Invalid longitude. Must be between -180 and 180');
    }
    
    // Validate speed (optional, must be >= 0 if provided)
    if ($speed !== null && $speed < 0) {
        sendJsonResponse('error', 'Invalid speed. Must be >= 0');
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
        http_response_code(401);
        sendJsonResponse('error', 'Unauthorized: Employee not found or does not have permission to send location data');
        return;
    }
    
    // Prepare insert statement
    $query = "INSERT INTO employee_location_logs (employee_id, latitude, longitude, speed, created_at) 
              VALUES (:employee_id, :latitude, :longitude, :speed, NOW())";
    
    $stmt = $db->prepare($query);
    
    // Bind parameters
    $stmt->bindParam(':employee_id', $employeeId, PDO::PARAM_INT);
    $stmt->bindParam(':latitude', $latitude, PDO::PARAM_STR);
    $stmt->bindParam(':longitude', $longitude, PDO::PARAM_STR);
    
    if ($speed !== null) {
        $stmt->bindParam(':speed', $speed, PDO::PARAM_STR);
    } else {
        $stmt->bindValue(':speed', null, PDO::PARAM_NULL);
    }
    
    // Execute query
    if ($stmt->execute()) {
        sendJsonResponse('success', 'Location saved');
    } else {
        sendJsonResponse('error', 'Failed to save location');
    }
    
} catch (PDOException $e) {
    error_log("Database error in save_location.php: " . $e->getMessage());
    sendJsonResponse('error', 'Database error occurred');
} catch (Exception $e) {
    error_log("Error in save_location.php: " . $e->getMessage());
    sendJsonResponse('error', 'An error occurred while saving location');
}
?>
