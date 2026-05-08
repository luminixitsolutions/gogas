<?php
/**
 * Save Client Visit API
 * POST /api/save_client_visit.php
 * 
 * Handles check-in and check-out for client visits
 * Saves visit data including user_id, latitude, longitude, time, date, and details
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
    
    if (!$data) {
        sendJsonResponse('error', 'Invalid JSON data');
    }
    
    $action = isset($data['action']) ? $data['action'] : 'check_in';
    
    // Get database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }
    
    if ($action === 'check_in') {
        // Validate check-in data
        if (!isset($data['user_id']) || !isset($data['latitude']) || !isset($data['longitude']) || !isset($data['details'])) {
            sendJsonResponse('error', 'Missing required fields: user_id, latitude, longitude, details');
        }
        
        $userId = intval($data['user_id']);
        $latitude = floatval($data['latitude']);
        $longitude = floatval($data['longitude']);
        $locationName = isset($data['location_name']) ? $data['location_name'] : '';
        $details = $data['details'];
        
        // Validate coordinates
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            sendJsonResponse('error', 'Invalid coordinates');
        }
        
        // Check if user already has an active visit
        $checkQuery = "SELECT id FROM client_visits 
                       WHERE user_id = :user_id AND check_out_time IS NULL 
                       ORDER BY check_in_time DESC LIMIT 1";
        $checkStmt = $db->prepare($checkQuery);
        $checkStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $checkStmt->execute();
        
        if ($checkStmt->rowCount() > 0) {
            sendJsonResponse('error', 'You already have an active visit. Please check out first.');
        }
        
        // Check if location is same as last visit (within 50 meters)
        $lastVisitQuery = "SELECT latitude, longitude FROM client_visits 
                          WHERE user_id = :user_id 
                          ORDER BY check_in_time DESC LIMIT 1";
        $lastVisitStmt = $db->prepare($lastVisitQuery);
        $lastVisitStmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $lastVisitStmt->execute();
        
        if ($lastVisitStmt->rowCount() > 0) {
            $lastVisit = $lastVisitStmt->fetch(PDO::FETCH_ASSOC);
            $lastLat = floatval($lastVisit['latitude']);
            $lastLng = floatval($lastVisit['longitude']);
            
            // Calculate distance in meters using Haversine formula
            $earthRadius = 6371000; // meters
            $dLat = deg2rad($latitude - $lastLat);
            $dLng = deg2rad($longitude - $lastLng);
            $a = sin($dLat / 2) * sin($dLat / 2) +
                 cos(deg2rad($lastLat)) * cos(deg2rad($latitude)) *
                 sin($dLng / 2) * sin($dLng / 2);
            $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
            $distance = $earthRadius * $c;
            
            if ($distance < 50) {
                sendJsonResponse('error', 'You are at the same location as your last visit. Location not updated.');
            }
        }
        
        // Insert check-in record
        $query = "INSERT INTO client_visits 
                  (user_id, latitude, longitude, location_name, details, check_in_time, created_at) 
                  VALUES (:user_id, :latitude, :longitude, :location_name, :details, NOW(), NOW())";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindParam(':latitude', $latitude, PDO::PARAM_STR);
        $stmt->bindParam(':longitude', $longitude, PDO::PARAM_STR);
        $stmt->bindParam(':location_name', $locationName, PDO::PARAM_STR);
        $stmt->bindParam(':details', $details, PDO::PARAM_STR);
        
        if ($stmt->execute()) {
            $visitId = $db->lastInsertId();
            sendJsonResponse('success', 'Visit checked in successfully', [
                'visit_id' => $visitId,
                'check_in_time' => date('Y-m-d H:i:s'),
            ]);
        } else {
            sendJsonResponse('error', 'Failed to save visit');
        }
        
    } else if ($action === 'check_out') {
        // Validate check-out data
        if (!isset($data['visit_id']) || !isset($data['latitude']) || !isset($data['longitude'])) {
            sendJsonResponse('error', 'Missing required fields: visit_id, latitude, longitude');
        }
        
        $visitId = intval($data['visit_id']);
        $latitude = floatval($data['latitude']);
        $longitude = floatval($data['longitude']);
        
        // Validate coordinates
        if ($latitude < -90 || $latitude > 90 || $longitude < -180 || $longitude > 180) {
            sendJsonResponse('error', 'Invalid coordinates');
        }
        
        // Update check-out time and location
        $query = "UPDATE client_visits 
                  SET check_out_latitude = :latitude, 
                      check_out_longitude = :longitude,
                      check_out_time = NOW(),
                      updated_at = NOW()
                  WHERE id = :visit_id AND check_out_time IS NULL";
        
        $stmt = $db->prepare($query);
        $stmt->bindParam(':visit_id', $visitId, PDO::PARAM_INT);
        $stmt->bindParam(':latitude', $latitude, PDO::PARAM_STR);
        $stmt->bindParam(':longitude', $longitude, PDO::PARAM_STR);
        
        if ($stmt->execute() && $stmt->rowCount() > 0) {
            // Calculate meeting duration
            $durationQuery = "SELECT TIMESTAMPDIFF(MINUTE, check_in_time, check_out_time) as duration_minutes
                              FROM client_visits WHERE id = :visit_id";
            $durationStmt = $db->prepare($durationQuery);
            $durationStmt->bindParam(':visit_id', $visitId, PDO::PARAM_INT);
            $durationStmt->execute();
            $duration = $durationStmt->fetch(PDO::FETCH_ASSOC);
            
            sendJsonResponse('success', 'Visit checked out successfully', [
                'visit_id' => $visitId,
                'check_out_time' => date('Y-m-d H:i:s'),
                'duration_minutes' => $duration['duration_minutes'] ?? 0,
            ]);
        } else {
            sendJsonResponse('error', 'Visit not found or already checked out');
        }
    } else {
        sendJsonResponse('error', 'Invalid action. Use "check_in" or "check_out"');
    }
    
} catch (PDOException $e) {
    error_log("Database error in save_client_visit.php: " . $e->getMessage());
    sendJsonResponse('error', 'Database error occurred');
} catch (Exception $e) {
    error_log("Error in save_client_visit.php: " . $e->getMessage());
    sendJsonResponse('error', 'An error occurred: ' . $e->getMessage());
}
?>
