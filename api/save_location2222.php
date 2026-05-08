<?php
/**
 * Save Live Location API
 * POST /api/save_location.php
 * 
 * Saves employee GPS location to database
 * Called every 5 seconds from Flutter app background location tracking
 * 
 * Security: Only users with roll = 161 in tbl_users can send location data
 * Distance Filter: Only saves location if employee moved more than 20 meters
 *                  from last saved location (accounts for GPS accuracy drift)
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
    
    // Check last location for this employee
    $lastLocationQuery = "SELECT latitude, longitude 
                          FROM employee_location_logs 
                          WHERE employee_id = :employee_id 
                          ORDER BY created_at DESC 
                          LIMIT 1";
    
    $lastLocationStmt = $db->prepare($lastLocationQuery);
    $lastLocationStmt->bindParam(':employee_id', $employeeId, PDO::PARAM_INT);
    $lastLocationStmt->execute();
    
    $lastLocation = $lastLocationStmt->fetch(PDO::FETCH_ASSOC);
    
    // If last location exists, calculate distance
    if ($lastLocation) {
        $lastLat = floatval($lastLocation['latitude']);
        $lastLng = floatval($lastLocation['longitude']);
        
        // Calculate distance using Haversine formula (returns distance in meters)
        $distance = calculateDistance($lastLat, $lastLng, $latitude, $longitude);
        
        // Only insert if distance is more than 20 meters
        // GPS accuracy drift can be 10-20 meters when stationary, so we use 20m threshold
        if ($distance <= 20) {
            sendJsonResponse('success', 'Location not saved - distance too small (' . round($distance, 2) . 'm)', [
                'skipped' => true,
                'distance' => round($distance, 2),
                'threshold' => 20
            ]);
            return;
        }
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
        $distanceInfo = isset($distance) ? ['distance' => round($distance, 2)] : [];
        sendJsonResponse('success', 'Location saved', $distanceInfo);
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

/**
 * Calculate distance between two coordinates using Haversine formula
 * Returns distance in meters
 */
function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371000; // Earth's radius in meters
    
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    
    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon / 2) * sin($dLon / 2);
    
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    
    return $earthRadius * $c; // Distance in meters
}
?>
