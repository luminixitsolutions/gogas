<?php
/**
 * Test endpoint to debug employee API issues
 * Access: /api/test_employees_api.php
 */

require_once 'database.php';

// Set CORS headers
setCorsHeaders();

header('Content-Type: text/html; charset=UTF-8');

echo "<h1>Employee API Test</h1>";
echo "<pre>";

try {
    echo "1. Testing database connection...\n";
    $database = new Database();
    $db = $database->getConnection();
    
    if ($db === null) {
        die("❌ Database connection failed!\n");
    }
    echo "✅ Database connection successful!\n\n";
    
    echo "2. Testing table existence...\n";
    $tables_query = "SHOW TABLES LIKE 'tbl_users'";
    $tables_stmt = $db->query($tables_query);
    $table_exists = $tables_stmt->rowCount() > 0;
    
    if (!$table_exists) {
        die("❌ Table 'tbl_users' does not exist!\n");
    }
    echo "✅ Table 'tbl_users' exists!\n\n";
    
    echo "3. Checking employee count...\n";
    $count_query = "SELECT COUNT(*) as total FROM tbl_users WHERE id IS NOT NULL";
    $count_stmt = $db->query($count_query);
    $count_result = $count_stmt->fetch(PDO::FETCH_ASSOC);
    echo "Total employees: " . $count_result['total'] . "\n\n";
    
    echo "4. Testing employee query...\n";
    $query = "SELECT DISTINCT 
                u.id,
                CONCAT(COALESCE(u.Fname, ''), ' ', COALESCE(u.Lname, '')) as name,
                u.Phone as phone,
                u.ShopName as shop_name
              FROM tbl_users u
              WHERE u.id IS NOT NULL
              ORDER BY u.Fname ASC, u.Lname ASC
              LIMIT 5";
    
    $stmt = $db->prepare($query);
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "Found " . count($employees) . " employees:\n";
    foreach ($employees as $emp) {
        $name = trim($emp['name']);
        if (empty($name)) {
            $name = 'Employee #' . $emp['id'];
        }
        echo "  - ID: {$emp['id']}, Name: {$name}, Phone: " . ($emp['phone'] ?? 'N/A') . ", Shop: " . ($emp['shop_name'] ?? 'N/A') . "\n";
    }
    echo "\n";
    
    echo "5. Testing location logs matching...\n";
    $location_match_query = "SELECT COUNT(DISTINCT u.id) as total 
                             FROM tbl_users u
                             INNER JOIN employee_location_logs ell ON ell.employee_id = u.id
                             WHERE u.id IS NOT NULL";
    try {
        $location_match_stmt = $db->query($location_match_query);
        $location_match_result = $location_match_stmt->fetch(PDO::FETCH_ASSOC);
        echo "Employees with location data: " . $location_match_result['total'] . "\n\n";
    } catch (Exception $e) {
        echo "⚠️ Location matching query failed: " . $e->getMessage() . "\n\n";
    }
    
    echo "6. Testing location logs table...\n";
    $location_tables_query = "SHOW TABLES LIKE 'employee_location_logs'";
    $location_tables_stmt = $db->query($location_tables_query);
    $location_table_exists = $location_tables_stmt->rowCount() > 0;
    
    if ($location_table_exists) {
        echo "✅ Table 'employee_location_logs' exists!\n";
        $location_count_query = "SELECT COUNT(*) as total FROM employee_location_logs";
        $location_count_stmt = $db->query($location_count_query);
        $location_count_result = $location_count_stmt->fetch(PDO::FETCH_ASSOC);
        echo "Total location records: " . $location_count_result['total'] . "\n";
    } else {
        echo "⚠️ Table 'employee_location_logs' does not exist!\n";
    }
    
    echo "\n✅ All tests completed!\n";
    
} catch (PDOException $e) {
    echo "\n❌ Database Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
} catch (Exception $e) {
    echo "\n❌ Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}

echo "</pre>";
echo "<hr>";
echo "<h2>Test API Endpoint</h2>";
echo "<p><a href='get_employees_for_tracking.php' target='_blank'>Click here to test get_employees_for_tracking.php</a></p>";
?>
