<?php
/**
 * Get Current Visit API
 * GET /api/get_current_visit.php?user_id=xxx
 * 
 * Returns the current active visit (checked in but not checked out) for a user
 */

require_once 'database.php';

// Set CORS headers
setCorsHeaders();

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse('error', 'Only GET method is allowed');
}

try {
    // Get user_id from query parameters
    if (!isset($_GET['user_id'])) {
        sendJsonResponse('error', 'Missing required parameter: user_id');
    }
    
    $userId = intval($_GET['user_id']);
    
    if ($userId <= 0) {
        sendJsonResponse('error', 'Invalid user_id');
    }
    
    // Get database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }
    
    // Get current active visit
    $query = "SELECT id, user_id, latitude, longitude, location_name, details, 
                     check_in_time, DATE_FORMAT(check_in_time, '%h:%i %p') as check_in_time_formatted
              FROM client_visits 
              WHERE user_id = :user_id AND check_out_time IS NULL 
              ORDER BY check_in_time DESC LIMIT 1";
    
    $stmt = $db->prepare($query);
    $stmt->bindParam(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    
    if ($stmt->rowCount() > 0) {
        $visit = $stmt->fetch(PDO::FETCH_ASSOC);
        sendJsonResponse('success', 'Active visit found', [
            'has_active_visit' => true,
            'visit_id' => $visit['id'],
            'check_in_time' => $visit['check_in_time_formatted'],
            'location_name' => $visit['location_name'],
        ]);
    } else {
        sendJsonResponse('success', 'No active visit', [
            'has_active_visit' => false,
        ]);
    }
    
} catch (PDOException $e) {
    error_log("Database error in get_current_visit.php: " . $e->getMessage());
    sendJsonResponse('error', 'Database error occurred');
} catch (Exception $e) {
    error_log("Error in get_current_visit.php: " . $e->getMessage());
    sendJsonResponse('error', 'An error occurred: ' . $e->getMessage());
}
?>
