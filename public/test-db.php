<?php
// Database Connection Test Script
echo "<h2>🔌 Database Connection Test</h2>";

// Include CodeIgniter bootstrap
require_once '../app/Config/Paths.php';
$paths = new Config\Paths();
require_once $paths->systemDirectory . '/bootstrap.php';

try {
    // Get database instance
    $db = \Config\Database::connect();
    
    echo "<div style='color: green;'>✅ <strong>Database connection successful!</strong></div><br>";
    
    // Test basic query
    echo "<h3>📊 Testing Database Queries:</h3>";
    
    // Test Routes table
    try {
        $query = $db->query("SELECT TOP 5 Id, RouteName, Status FROM tblTransportRoutes");
        $routes = $query->getResultArray();
        
        echo "<div style='color: green;'>✅ Routes table accessible</div>";
        echo "<strong>Sample Routes:</strong><br>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Route Name</th><th>Status</th></tr>";
        
        foreach ($routes as $route) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($route['Id']) . "</td>";
            echo "<td>" . htmlspecialchars($route['RouteName'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($route['Status']) . "</td>";
            echo "</tr>";
        }
        echo "</table><br>";
        
    } catch (Exception $e) {
        echo "<div style='color: orange;'>⚠️ Routes table: " . $e->getMessage() . "</div><br>";
    }
    
    // Test Vehicles table
    try {
        $query = $db->query("SELECT TOP 5 Id, VehicleName, VehicleNo, Capacity, Status FROM tblTransportVehicles");
        $vehicles = $query->getResultArray();
        
        echo "<div style='color: green;'>✅ Vehicles table accessible</div>";
        echo "<strong>Sample Vehicles:</strong><br>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Vehicle Name</th><th>Vehicle No</th><th>Capacity</th><th>Status</th></tr>";
        
        foreach ($vehicles as $vehicle) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($vehicle['Id']) . "</td>";
            echo "<td>" . htmlspecialchars($vehicle['VehicleName'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($vehicle['VehicleNo'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($vehicle['Capacity'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($vehicle['Status']) . "</td>";
            echo "</tr>";
        }
        echo "</table><br>";
        
    } catch (Exception $e) {
        echo "<div style='color: orange;'>⚠️ Vehicles table: " . $e->getMessage() . "</div><br>";
    }
    
    // Test Stations table
    try {
        $query = $db->query("SELECT TOP 5 Id, StationName, Description, Status FROM tblTransportStations");
        $stations = $query->getResultArray();
        
        echo "<div style='color: green;'>✅ Stations table accessible</div>";
        echo "<strong>Sample Stations:</strong><br>";
        echo "<table border='1' style='border-collapse: collapse; margin: 10px 0;'>";
        echo "<tr><th>ID</th><th>Station Name</th><th>Description</th><th>Status</th></tr>";
        
        foreach ($stations as $station) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($station['Id']) . "</td>";
            echo "<td>" . htmlspecialchars($station['StationName'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($station['Description'] ?? 'N/A') . "</td>";
            echo "<td>" . htmlspecialchars($station['Status']) . "</td>";
            echo "</tr>";
        }
        echo "</table><br>";
        
    } catch (Exception $e) {
        echo "<div style='color: orange;'>⚠️ Stations table: " . $e->getMessage() . "</div><br>";
    }
    
    // Database info
    echo "<h3>📋 Database Information:</h3>";
    echo "<ul>";
    echo "<li><strong>Server:</strong> 10.1.2.21:42233</li>";
    echo "<li><strong>Database:</strong> UOGIS</li>";
    echo "<li><strong>Driver:</strong> SQLSRV</li>";
    echo "<li><strong>Username:</strong> transport</li>";
    echo "<li><strong>Connection Status:</strong> <span style='color: green;'>Active</span></li>";
    echo "</ul>";
    
    echo "<hr>";
    echo "<h3>🚀 Next Steps:</h3>";
    echo "<p>✅ Database connection is working!</p>";
    echo "<p>🌐 <strong>Main Application URL:</strong> <a href='./'>http://localhost/code/public/</a></p>";
    echo "<p>📊 <strong>Dashboard:</strong> <a href='./transport/dashboard'>http://localhost/code/public/transport/dashboard</a></p>";
    echo "<p>🔌 <strong>API Test:</strong> <a href='./api/dashboard/stats'>http://localhost/code/public/api/dashboard/stats</a></p>";
    
} catch (Exception $e) {
    echo "<div style='color: red;'>❌ <strong>Database connection failed!</strong></div>";
    echo "<div style='color: red;'>Error: " . $e->getMessage() . "</div>";
    echo "<br><h3>🔧 Troubleshooting:</h3>";
    echo "<ul>";
    echo "<li>Check if SQL Server is running on 10.1.2.21:42233</li>";
    echo "<li>Verify username 'transport' has access to UOGIS database</li>";
    echo "<li>Confirm password is correct</li>";
    echo "<li>Check firewall settings</li>";
    echo "<li>Ensure SQLSRV PHP extension is installed</li>";
    echo "</ul>";
}
?>

<style>
body { font-family: Arial, sans-serif; margin: 20px; }
table { border-collapse: collapse; }
th, td { padding: 8px; text-align: left; border: 1px solid #ddd; }
th { background-color: #f2f2f2; }
</style>
