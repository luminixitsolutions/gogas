<?php
/**
 * Get Employees for Tracking Dropdown
 * GET /api/get_employees_for_tracking.php
 * 
 * Returns simplified employee list for dropdown selection
 */

require_once 'database.php';

// Set CORS headers
setCorsHeaders();

// Only accept GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    sendJsonResponse('error', 'Only GET method is allowed');
}

try {
    // Get database connection
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        sendJsonResponse('error', 'Database connection failed');
    }
    
    // Get all employees from tbl_users with their latest location timestamp
    // tbl_users structure: id, Fname, Lname, Phone, ShopName, etc.
    // employee_location_logs uses INT for employee_id, which matches tbl_users.id
    $query = "SELECT DISTINCT 
                u.id,
                u.id as employee_id,
                CONCAT(COALESCE(u.Fname, ''), ' ', COALESCE(u.Lname, '')) as name,
                u.Phone as phone,
                u.ShopName as shop_name,
                (SELECT MAX(created_at) 
                 FROM employee_location_logs 
                 WHERE employee_id = u.id) as last_location_time
              FROM tbl_users u
              WHERE u.id IS NOT NULL
              ORDER BY u.Fname ASC, u.Lname ASC";
    
    try {
        $stmt = $db->prepare($query);
        $stmt->execute();
        $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // Fallback: simpler query without subquery
        error_log("Primary query failed, trying fallback: " . $e->getMessage());
        $query_fallback = "SELECT DISTINCT 
                            u.id,
                            u.id as employee_id,
                            CONCAT(COALESCE(u.Fname, ''), ' ', COALESCE(u.Lname, '')) as name,
                            u.Phone as phone,
                            u.ShopName as shop_name,
                            NULL as last_location_time
                          FROM tbl_users u
                          WHERE u.id IS NOT NULL
                          ORDER BY u.Fname ASC, u.Lname ASC";
        $stmt = $db->prepare($query_fallback);
        $stmt->execute();
        $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    
    // Format response
    $data = [];
    foreach ($employees as $emp) {
        // Clean up name (remove extra spaces)
        $name = trim($emp['name']);
        if (empty($name)) {
            $name = 'Employee #' . $emp['id'];
        }
        
        $data[] = [
            'id' => intval($emp['id']),
            'employee_id' => intval($emp['employee_id']),
            'name' => $name,
            'phone' => $emp['phone'] ?? '',
            'shop_name' => $emp['shop_name'] ?? '',
            'last_location_time' => $emp['last_location_time'] ?? null
        ];
    }
    
    sendJsonResponse('success', 'Employees retrieved successfully', $data);
    
} catch (PDOException $e) {
    error_log("Database error in get_employees_for_tracking.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    sendJsonResponse('error', 'Database error occurred: ' . $e->getMessage());
} catch (Exception $e) {
    error_log("Error in get_employees_for_tracking.php: " . $e->getMessage());
    error_log("Stack trace: " . $e->getTraceAsString());
    sendJsonResponse('error', 'An error occurred while retrieving employees: ' . $e->getMessage());
}
?>
