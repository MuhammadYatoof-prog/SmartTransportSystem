<?php
// Debug database content
header('Content-Type: text/html; charset=utf-8');

function executeSQLCommand($query) {
    $server = "10.1.2.21,42233";
    $database = "UOGIS";
    $username = "transport";
    $password = "ZohaiB@786@786@\$123@";
    
    $escapedQuery = str_replace('"', '""', $query);
    $cmd = "sqlcmd -S \"$server\" -d \"$database\" -U \"$username\" -P \"$password\" -Q \"$escapedQuery\" -h -1 -s \"|\" -W";
    
    $output = [];
    $returnCode = 0;
    exec($cmd . " 2>&1", $output, $returnCode);
    
    return [
        'output' => $output,
        'returnCode' => $returnCode,
        'command' => $cmd
    ];
}

echo "<h2>Database Debug Information</h2>";

// Test 1: Check if we can connect
echo "<h3>1. Testing Connection:</h3>";
$result = executeSQLCommand("SELECT 'Connection Test' as message");
echo "<pre>";
print_r($result);
echo "</pre>";

// Test 2: Check Routes table - ALL records
echo "<h3>2. Routes Table (ALL records, no WHERE clause):</h3>";
$result = executeSQLCommand("SELECT TOP 5 Id, RouteName, Status FROM tblTransportRoutes");
echo "<pre>";
print_r($result);
echo "</pre>";

// Test 3: Check Routes with Status = 1
echo "<h3>3. Routes Table (Status = 1):</h3>";
$result = executeSQLCommand("SELECT TOP 5 Id, RouteName, Status FROM tblTransportRoutes WHERE Status = 1");
echo "<pre>";
print_r($result);
echo "</pre>";

// Test 4: Count Routes
echo "<h3>4. Count Routes:</h3>";
$result = executeSQLCommand("SELECT COUNT(*) as total FROM tblTransportRoutes");
echo "<pre>";
print_r($result);
echo "</pre>";

// Test 5: Check Vehicles table - ALL records
echo "<h3>5. Vehicles Table (ALL records, no WHERE clause):</h3>";
$result = executeSQLCommand("SELECT TOP 5 Id, VehicleName, VehicleNo, Status FROM tblTransportVehicles");
echo "<pre>";
print_r($result);
echo "</pre>";

// Test 6: Check Vehicles with Status = 1
echo "<h3>6. Vehicles Table (Status = 1):</h3>";
$result = executeSQLCommand("SELECT TOP 5 Id, VehicleName, VehicleNo, Status FROM tblTransportVehicles WHERE Status = 1");
echo "<pre>";
print_r($result);
echo "</pre>";

// Test 7: Check what Status values exist
echo "<h3>7. Status Values in Routes:</h3>";
$result = executeSQLCommand("SELECT DISTINCT Status FROM tblTransportRoutes");
echo "<pre>";
print_r($result);
echo "</pre>";

// Test 8: Check what Status values exist in Vehicles
echo "<h3>8. Status Values in Vehicles:</h3>";
$result = executeSQLCommand("SELECT DISTINCT Status FROM tblTransportVehicles");
echo "<pre>";
print_r($result);
echo "</pre>";
?>
