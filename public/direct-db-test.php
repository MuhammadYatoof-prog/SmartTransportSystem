<?php
// Direct Database Connection Test (No CodeIgniter)
header('Content-Type: application/json');
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<h2>🔌 Direct Database Connection Test</h2>";

// Check if SQLSRV extension is loaded
if (!extension_loaded('sqlsrv')) {
    echo "<div style='color: red;'>❌ SQLSRV extension not loaded</div>";
    echo "<p><strong>Solution:</strong> You need to install Microsoft SQL Server drivers for PHP</p>";
    
    echo "<h3>📥 Download Links:</h3>";
    echo "<ul>";
    echo "<li><a href='https://docs.microsoft.com/en-us/sql/connect/php/download-drivers-php-sql-server' target='_blank'>Microsoft SQL Server Drivers for PHP</a></li>";
    echo "<li>Download the version matching your PHP version: " . PHP_VERSION . "</li>";
    echo "</ul>";
    
    echo "<h3>🔧 Installation Steps:</h3>";
    echo "<ol>";
    echo "<li>Download the appropriate driver for PHP " . PHP_VERSION . "</li>";
    echo "<li>Extract and copy .dll files to your PHP ext directory</li>";
    echo "<li>Add these lines to php.ini:</li>";
    echo "<pre>";
    echo "extension=php_sqlsrv_" . substr(PHP_VERSION, 0, 2) . "_ts.dll\n";
    echo "extension=php_pdo_sqlsrv_" . substr(PHP_VERSION, 0, 2) . "_ts.dll";
    echo "</pre>";
    echo "<li>Restart your web server</li>";
    echo "</ol>";
    
    // Try alternative connection methods
    echo "<h3>🔄 Alternative: Try ODBC Connection</h3>";
    
    if (extension_loaded('odbc')) {
        echo "<div style='color: green;'>✅ ODBC extension is available</div>";
        
        try {
            $connectionString = "Driver={ODBC Driver 17 for SQL Server};Server=10.1.2.21,42233;Database=UOGIS;Uid=transport;Pwd=ZohaiB@786@786@\$123@;";
            $connection = odbc_connect($connectionString, '', '');
            
            if ($connection) {
                echo "<div style='color: green;'>✅ ODBC connection successful!</div>";
                
                // Test query
                $query = "SELECT TOP 3 Id, RouteName FROM tblTransportRoutes";
                $result = odbc_exec($connection, $query);
                
                if ($result) {
                    echo "<h4>📊 Sample Routes Data:</h4>";
                    echo "<table border='1' style='border-collapse: collapse;'>";
                    echo "<tr><th>ID</th><th>Route Name</th></tr>";
                    
                    while (odbc_fetch_row($result)) {
                        $id = odbc_result($result, 1);
                        $routeName = odbc_result($result, 2);
                        echo "<tr><td>$id</td><td>$routeName</td></tr>";
                    }
                    echo "</table>";
                    
                    odbc_free_result($result);
                } else {
                    echo "<div style='color: orange;'>⚠️ Query failed: " . odbc_errormsg() . "</div>";
                }
                
                odbc_close($connection);
            } else {
                echo "<div style='color: red;'>❌ ODBC connection failed: " . odbc_errormsg() . "</div>";
            }
        } catch (Exception $e) {
            echo "<div style='color: red;'>❌ ODBC Error: " . $e->getMessage() . "</div>";
        }
    } else {
        echo "<div style='color: orange;'>⚠️ ODBC extension not available either</div>";
    }
    
    exit;
}

echo "<div style='color: green;'>✅ SQLSRV extension is loaded</div>";

// Database connection parameters
$serverName = "10.1.2.21,42233";
$connectionOptions = array(
    "Database" => "UOGIS",
    "Uid" => "transport",
    "PWD" => "ZohaiB@786@786@$123@",
    "CharacterSet" => "UTF-8"
);

echo "<h3>🔗 Attempting SQL Server Connection...</h3>";
echo "<p><strong>Server:</strong> $serverName</p>";
echo "<p><strong>Database:</strong> UOGIS</p>";
echo "<p><strong>Username:</strong> transport</p>";

// Attempt connection
$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    echo "<div style='color: red;'>❌ Database connection failed</div>";
    echo "<h4>Error Details:</h4>";
    echo "<pre>";
    print_r(sqlsrv_errors());
    echo "</pre>";
} else {
    echo "<div style='color: green;'>✅ Database connection successful!</div>";
    
    // Test Routes table
    echo "<h3>📊 Testing Routes Table:</h3>";
    $sql = "SELECT TOP 5 Id, RouteName, VehicleId, TimeSlotId, Status FROM tblTransportRoutes";
    $stmt = sqlsrv_query($conn, $sql);
    
    if ($stmt === false) {
        echo "<div style='color: red;'>❌ Routes query failed</div>";
        echo "<pre>";
        print_r(sqlsrv_errors());
        echo "</pre>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Route Name</th><th>Vehicle ID</th><th>Time Slot ID</th><th>Status</th></tr>";
        
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['RouteName'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['VehicleId'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['TimeSlotId'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['Status']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        sqlsrv_free_stmt($stmt);
    }
    
    // Test Vehicles table
    echo "<h3>🚌 Testing Vehicles Table:</h3>";
    $sql = "SELECT TOP 5 Id, VehicleName, VehicleNo, Capacity, Status FROM tblTransportVehicles";
    $stmt = sqlsrv_query($conn, $sql);
    
    if ($stmt === false) {
        echo "<div style='color: red;'>❌ Vehicles query failed</div>";
        echo "<pre>";
        print_r(sqlsrv_errors());
        echo "</pre>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Vehicle Name</th><th>Vehicle No</th><th>Capacity</th><th>Status</th></tr>";
        
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['VehicleName'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['VehicleNo'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['Capacity'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['Status']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        sqlsrv_free_stmt($stmt);
    }
    
    // Test Stations table
    echo "<h3>🚏 Testing Stations Table:</h3>";
    $sql = "SELECT TOP 5 Id, StationName, Description, Status FROM tblTransportStations";
    $stmt = sqlsrv_query($conn, $sql);
    
    if ($stmt === false) {
        echo "<div style='color: red;'>❌ Stations query failed</div>";
        echo "<pre>";
        print_r(sqlsrv_errors());
        echo "</pre>";
    } else {
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Station Name</th><th>Description</th><th>Status</th></tr>";
        
        while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['Id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['StationName'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['Description'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($row['Status']) . "</td>";
            echo "</tr>";
        }
        echo "</table>";
        
        sqlsrv_free_stmt($stmt);
    }
    
    sqlsrv_close($conn);
    
    echo "<hr>";
    echo "<div style='color: green; padding: 10px; background-color: #d4edda; border: 1px solid #c3e6cb;'>";
    echo "<strong>✅ SUCCESS!</strong> Database connection is working. You can now use the real APIs.";
    echo "</div>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; margin: 10px 0; }
th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
th { background-color: #f2f2f2; }
pre { background-color: #f8f9fa; padding: 10px; border: 1px solid #dee2e6; }
</style>
