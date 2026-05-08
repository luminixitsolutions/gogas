<?php
/**
 * Get Employee Visits Report API
 * GET /api/get_employee_visits_report.php?user_id=xxx&employee_id=xxx&start_date=xxx&end_date=xxx
 * 
 * Returns comprehensive report of employee visits including:
 * - Where employee went and at what time
 * - Total kilometers traveled per day
 * - Number of visits
 * - Time spent in meetings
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
    $userId = isset($_GET['user_id']) ? intval($_GET['user_id']) : null;
    $employeeId = isset($_GET['employee_id']) ? intval($_GET['employee_id']) : null;
    $startDate = isset($_GET['start_date']) ? $_GET['start_date'] : date('Y-m-d');
    $endDate = isset($_GET['end_date']) ? $_GET['end_date'] : date('Y-m-d');
    $startTime = isset($_GET['start_time']) ? $_GET['start_time'] : null;
    $endTime = isset($_GET['end_time']) ? $_GET['end_time'] : null;
    
    // Get database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }
    
    // Build query
    $whereConditions = [];
    $params = [];
    
    if ($userId !== null && $userId > 0) {
        $whereConditions[] = "cv.user_id = :user_id";
        $params[':user_id'] = $userId;
    }
    
    if ($employeeId !== null && $employeeId > 0) {
        $whereConditions[] = "cv.user_id = :employee_id";
        $params[':employee_id'] = $employeeId;
    }
    
    $whereConditions[] = "DATE(cv.check_in_time) BETWEEN :start_date AND :end_date";
    $params[':start_date'] = $startDate;
    $params[':end_date'] = $endDate;
    
    // Add time filtering if provided
    if ($startTime !== null && $startTime !== '') {
        $whereConditions[] = "TIME(cv.check_in_time) >= :start_time";
        $params[':start_time'] = $startTime;
    }
    
    if ($endTime !== null && $endTime !== '') {
        $whereConditions[] = "TIME(cv.check_in_time) <= :end_time";
        $params[':end_time'] = $endTime;
    }
    
    $whereClause = !empty($whereConditions) ? "WHERE " . implode(" AND ", $whereConditions) : "";
    
    // Get all visits with details
    $query = "SELECT 
                cv.id,
                cv.user_id,
                cv.latitude,
                cv.longitude,
                cv.check_out_latitude,
                cv.check_out_longitude,
                cv.location_name,
                cv.details,
                cv.check_in_time,
                cv.check_out_time,
                TIMESTAMPDIFF(MINUTE, cv.check_in_time, cv.check_out_time) as duration_minutes,
                DATE(cv.check_in_time) as visit_date
              FROM client_visits cv
              $whereClause
              ORDER BY cv.check_in_time DESC";
    
    $stmt = $db->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue($key, $value);
    }
    $stmt->execute();
    
    $visits = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Calculate statistics
    $dailyStats = [];
    $totalVisits = 0;
    $totalKilometers = 0;
    $totalMeetingMinutes = 0;
    
    foreach ($visits as $visit) {
        if ($visit['check_out_time'] === null) {
            continue; // Skip incomplete visits
        }
        
        $visitDate = $visit['visit_date'];
        
        if (!isset($dailyStats[$visitDate])) {
            $dailyStats[$visitDate] = [
                'date' => $visitDate,
                'visits' => 0,
                'kilometers' => 0,
                'meeting_minutes' => 0,
                'visit_details' => [],
            ];
        }
        
        $dailyStats[$visitDate]['visits']++;
        $totalVisits++;
        
        // Calculate distance if check-out location exists
        if ($visit['check_out_latitude'] !== null && $visit['check_out_longitude'] !== null) {
            $distance = calculateDistance(
                floatval($visit['latitude']),
                floatval($visit['longitude']),
                floatval($visit['check_out_latitude']),
                floatval($visit['check_out_longitude'])
            );
            $kilometers = $distance / 1000; // Convert meters to kilometers
            $dailyStats[$visitDate]['kilometers'] += $kilometers;
            $totalKilometers += $kilometers;
        }
        
        // Add meeting duration
        $durationMinutes = intval($visit['duration_minutes'] ?? 0);
        $dailyStats[$visitDate]['meeting_minutes'] += $durationMinutes;
        $totalMeetingMinutes += $durationMinutes;
        
        // Calculate check-in to check-out distance
        $checkInOutDistance = 0;
        if ($visit['check_out_latitude'] !== null && $visit['check_out_longitude'] !== null) {
            $checkInOutDistance = calculateDistance(
                floatval($visit['latitude']),
                floatval($visit['longitude']),
                floatval($visit['check_out_latitude']),
                floatval($visit['check_out_longitude'])
            ) / 1000; // Convert to kilometers
        }
        
        // Add visit details
        $dailyStats[$visitDate]['visit_details'][] = [
            'id' => $visit['id'],
            'user_id' => $visit['user_id'], // Add user_id for location logs
            'location_name' => $visit['location_name'],
            'check_in_time' => $visit['check_in_time'],
            'check_out_time' => $visit['check_out_time'],
            'duration_minutes' => $durationMinutes,
            'details' => $visit['details'],
            'latitude' => $visit['latitude'],
            'longitude' => $visit['longitude'],
            'check_out_latitude' => $visit['check_out_latitude'],
            'check_out_longitude' => $visit['check_out_longitude'],
            'check_in_out_distance_km' => round($checkInOutDistance, 3),
        ];
    }
    
    // Convert daily stats to array
    $dailyStatsArray = array_values($dailyStats);
    
    // Create flat visits array (all visits sorted by check-in time)
    $flatVisits = [];
    foreach ($visits as $visit) {
        if ($visit['check_out_time'] !== null) { // Only include completed visits
            // Calculate check-in to check-out distance
            $checkInOutDistance = 0;
            if ($visit['check_out_latitude'] !== null && $visit['check_out_longitude'] !== null) {
                $checkInOutDistance = calculateDistance(
                    floatval($visit['latitude']),
                    floatval($visit['longitude']),
                    floatval($visit['check_out_latitude']),
                    floatval($visit['check_out_longitude'])
                ) / 1000; // Convert to kilometers
            }
            
            $flatVisits[] = [
                'id' => $visit['id'],
                'user_id' => $visit['user_id'], // Add user_id for location logs
                'location_name' => $visit['location_name'],
                'check_in_time' => $visit['check_in_time'],
                'check_out_time' => $visit['check_out_time'],
                'duration_minutes' => intval($visit['duration_minutes'] ?? 0),
                'details' => $visit['details'],
                'latitude' => $visit['latitude'],
                'longitude' => $visit['longitude'],
                'check_out_latitude' => $visit['check_out_latitude'],
                'check_out_longitude' => $visit['check_out_longitude'],
                'check_in_out_distance_km' => round($checkInOutDistance, 3),
            ];
        }
    }
    
    // Sort by check-in time
    usort($flatVisits, function($a, $b) {
        return strtotime($a['check_in_time']) - strtotime($b['check_in_time']);
    });
    
    sendJsonResponse('success', 'Report generated successfully', [
        'summary' => [
            'total_visits' => $totalVisits,
            'total_kilometers' => round($totalKilometers, 2),
            'total_meeting_hours' => round($totalMeetingMinutes / 60, 2),
            'total_meeting_minutes' => $totalMeetingMinutes,
        ],
        'daily_stats' => $dailyStatsArray,
        'visits' => $flatVisits, // Flat array for easier consumption
        'period' => [
            'start_date' => $startDate,
            'end_date' => $endDate,
        ],
    ]);
    
} catch (PDOException $e) {
    error_log("Database error in get_employee_visits_report.php: " . $e->getMessage());
    sendJsonResponse('error', 'Database error occurred');
} catch (Exception $e) {
    error_log("Error in get_employee_visits_report.php: " . $e->getMessage());
    sendJsonResponse('error', 'An error occurred: ' . $e->getMessage());
}

/**
 * Calculate distance between two coordinates using Haversine formula
 * Returns distance in meters
 */
function calculateDistance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371000; // meters
    
    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);
    
    $a = sin($dLat / 2) * sin($dLat / 2) +
         cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
         sin($dLon / 2) * sin($dLon / 2);
    
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));
    
    return $earthRadius * $c;
}
?>
