<?php
// Simple Database Connection Test
echo "<h2>Database Connection Test</h2>";

// Test SQLSRV extension
if (!extension_loaded('sqlsrv')) {
    echo "<div style='color: red;'>❌ SQLSRV extension not loaded</div>";
    echo "<p>Please install Microsoft SQL Server drivers for PHP</p>";
    exit;
}

echo "<div style='color: green;'>✅ SQLSRV extension is loaded</div>";

// Database connection parameters
$serverName = "10.1.2.21,42233";
$connectionOptions = array(
    "Database" => "UOGIS",
    "Uid" => "transport",
    "PWD" => "ZohaiB@786@786@$123@"
);

// Attempt connection
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    echo "<div style='color: red;'>❌ Database connection failed</div>";
    echo "<pre>";
    print_r(sqlsrv_errors());
    echo "</pre>";
} else {
    echo "<div style='color: green;'>✅ Database connection successful!</div>";
    
    // Test query
    $sql = "SELECT TOP 3 Id, RouteName FROM tblTransportRoutes";
    $stmt = sqlsrv_query($conn, $sql);
    
    if ($stmt === false) {
        echo "<div style='color: orange;'>⚠️ Query failed</div>";
        echo "<pre>";
        print_r(sqlsrv_errors());
        echo "</pre>";
    } else {
        echo "<h3>Sample Data:</h3>";
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>Route Name</th></tr>";
        
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['RouteName']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        sqlsrv_free_stmt($stmt);
    }
    
    sqlsrv_close($conn);
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; margin: 10px 0; }
th, td { padding: 8px; border: 1px solid #ddd; }
th { background-color: #f2f2f2; }
</style>
