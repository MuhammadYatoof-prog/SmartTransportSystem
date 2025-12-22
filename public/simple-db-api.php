<?php
// Simple Database API Test
header('Content-Type: text/html');

echo "<h2>🔌 Database Connection Status</h2>";

// Check extensions
echo "<h3>📋 PHP Extensions Check:</h3>";
echo "<ul>";
echo "<li>SQLSRV: " . (extension_loaded('sqlsrv') ? '✅ Loaded' : '❌ Not loaded') . "</li>";
echo "<li>PDO_SQLSRV: " . (extension_loaded('pdo_sqlsrv') ? '✅ Loaded' : '❌ Not loaded') . "</li>";
echo "<li>ODBC: " . (extension_loaded('odbc') ? '✅ Loaded' : '❌ Not loaded') . "</li>";
echo "<li>INTL: " . (extension_loaded('intl') ? '✅ Loaded' : '❌ Not loaded') . "</li>";
echo "<li>MBSTRING: " . (extension_loaded('mbstring') ? '✅ Loaded' : '❌ Not loaded') . "</li>";
echo "</ul>";

echo "<h3>🔧 PHP Configuration:</h3>";
echo "<p><strong>PHP Version:</strong> " . PHP_VERSION . "</p>";
echo "<p><strong>PHP SAPI:</strong> " . php_sapi_name() . "</p>";

// Try to connect using different methods
if (extension_loaded('sqlsrv')) {
    echo "<h3>🔗 Testing SQLSRV Connection:</h3>";
    
    $serverName = "10.1.2.21,42233";
    $connectionOptions = array(
        "Database" => "UOGIS",
        "Uid" => "transport",
        "PWD" => "ZohaiB@786@786@$123@"
    );
    
    $conn = sqlsrv_connect($serverName, $connectionOptions);
    
    if ($conn === false) {
        echo "<div style='color: red;'>❌ SQLSRV connection failed</div>";
        echo "<pre>";
        print_r(sqlsrv_errors());
        echo "</pre>";
    } else {
        echo "<div style='color: green;'>✅ SQLSRV connection successful!</div>";
        
        // Test query
        $sql = "SELECT TOP 3 Id, RouteName FROM tblTransportRoutes";
        $stmt = sqlsrv_query($conn, $sql);
        
        if ($stmt) {
            echo "<h4>Sample Data:</h4>";
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Route Name</th></tr>";
            
            while ($row = sqlsrv_fetch_array($stmt, SQLSRV_FETCH_ASSOC)) {
                echo "<tr><td>" . $row['Id'] . "</td><td>" . $row['RouteName'] . "</td></tr>";
            }
            echo "</table>";
            
            sqlsrv_free_stmt($stmt);
        }
        
        sqlsrv_close($conn);
    }
} elseif (extension_loaded('odbc')) {
    echo "<h3>🔗 Testing ODBC Connection:</h3>";
    
    $dsn = "Driver={ODBC Driver 17 for SQL Server};Server=10.1.2.21,42233;Database=UOGIS;Uid=transport;Pwd=ZohaiB@786@786@\$123@;";
    
    $conn = odbc_connect($dsn, '', '');
    
    if (!$conn) {
        echo "<div style='color: red;'>❌ ODBC connection failed: " . odbc_errormsg() . "</div>";
    } else {
        echo "<div style='color: green;'>✅ ODBC connection successful!</div>";
        
        $sql = "SELECT TOP 3 Id, RouteName FROM tblTransportRoutes";
        $result = odbc_exec($conn, $sql);
        
        if ($result) {
            echo "<h4>Sample Data:</h4>";
            echo "<table border='1'>";
            echo "<tr><th>ID</th><th>Route Name</th></tr>";
            
            while (odbc_fetch_row($result)) {
                $id = odbc_result($result, 1);
                $routeName = odbc_result($result, 2);
                echo "<tr><td>$id</td><td>$routeName</td></tr>";
            }
            echo "</table>";
            
            odbc_free_result($result);
        }
        
        odbc_close($conn);
    }
} else {
    echo "<div style='color: red;'>❌ No SQL Server extensions available</div>";
    echo "<h3>📥 Required Extensions:</h3>";
    echo "<p>You need to install one of these:</p>";
    echo "<ul>";
    echo "<li><strong>Microsoft SQL Server Drivers for PHP</strong> (recommended)</li>";
    echo "<li><strong>ODBC Driver 17 for SQL Server</strong> (alternative)</li>";
    echo "</ul>";
    
    echo "<h3>🔧 Installation Instructions:</h3>";
    echo "<ol>";
    echo "<li>Download Microsoft SQL Server drivers for PHP from Microsoft</li>";
    echo "<li>Extract the appropriate .dll files for your PHP version (" . PHP_VERSION . ")</li>";
    echo "<li>Copy them to your PHP extensions directory</li>";
    echo "<li>Add these lines to php.ini:</li>";
    echo "<pre>";
    echo "extension=php_sqlsrv_" . substr(PHP_VERSION, 0, 2) . "_ts.dll\n";
    echo "extension=php_pdo_sqlsrv_" . substr(PHP_VERSION, 0, 2) . "_ts.dll\n";
    echo "extension=intl\n";
    echo "extension=mbstring";
    echo "</pre>";
    echo "<li>Restart your web server</li>";
    echo "</ol>";
}

echo "<hr>";
echo "<h3>🌐 Test URLs:</h3>";
echo "<ul>";
echo "<li><a href='/real-api.php/api/dashboard/stats'>Dashboard Stats API</a></li>";
echo "<li><a href='/real-api.php/api/routes'>Routes API</a></li>";
echo "<li><a href='/real-api.php/api/vehicles'>Vehicles API</a></li>";
echo "</ul>";
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; margin: 10px 0; }
th, td { padding: 8px; border: 1px solid #ddd; }
th { background-color: #f2f2f2; }
pre { background-color: #f8f9fa; padding: 10px; border: 1px solid #dee2e6; }
</style>
