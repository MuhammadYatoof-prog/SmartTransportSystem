<?php
// Debug monthly report endpoint step by step
echo "<h2>Monthly Report Debug</h2>";

// Test 1: Check if we can access the controller method
try {
    // Simulate the exact same logic as the controller
    $busId = 1; // From URL parameter
    $year = 2026; // From query string
    $month = 2; // From query string
    
    echo "<h3>Parameters:</h3>";
    echo "<p>Bus ID: $busId</p>";
    echo "<p>Year: $year</p>";
    echo "<p>Month: $month</p>";
    
    // Test database connection
    $db = \Config\Database::connect();
    echo "<h3>Database Connection: " . ($db ? "Success" : "Failed") . "</h3>";
    
    // Test if table exists
    try {
        $tables = $db->query("SHOW TABLES LIKE 'tblFuelEntries'")->getResultArray();
        echo "<h3>Table Check:</h3>";
        echo "<pre>" . print_r($tables, true) . "</pre>";
    } catch (Exception $e) {
        echo "<h3>Table Check Error:</h3>";
        echo "<p>" . $e->getMessage() . "</p>";
    }
    
    // Test the exact query
    try {
        $query = $db->query("
            SELECT 
                SUM(quantity) as total_quantity,
                SUM(cost) as total_cost,
                AVG(efficiency) as avg_efficiency,
                COUNT(*) as total_entries,
                MIN(date) as first_entry,
                MAX(date) as last_entry
            FROM tblFuelEntries
            WHERE bus_id = $busId
            AND YEAR(date) = $year
            AND MONTH(date) = $month
        ")->getResultArray();
        
        echo "<h3>Query Result:</h3>";
        echo "<pre>" . print_r($query, true) . "</pre>";
        
    } catch (Exception $e) {
        echo "<h3>Query Error:</h3>";
        echo "<p>" . $e->getMessage() . "</p>";
        echo "<pre>" . $e->getTraceAsString() . "</pre>";
    }
    
} catch (Exception $e) {
    echo "<h3>General Error:</h3>";
    echo "<p>" . $e->getMessage() . "</p>";
    echo "<pre>" . $e->getTraceAsString() . "</pre>";
}

echo "<h3>Debug Complete</h3>";
?>
