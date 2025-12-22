<?php
// Test database content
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
    
    if ($returnCode === 0 && !empty($output)) {
        $results = [];
        foreach ($output as $line) {
            $line = trim($line);
            if (!empty($line) && strpos($line, '|') !== false) {
                $values = explode('|', $line);
                $results[] = array_map('trim', $values);
            }
        }
        return $results;
    }
    
    return $output; // Return raw output for debugging
}

echo "Testing Database Content:\n";
echo "========================\n\n";

// Test 1: Check if tables exist
echo "1. Checking Routes table:\n";
$result = executeSQLCommand("SELECT COUNT(*) FROM tblTransportRoutes");
print_r($result);

echo "\n2. Checking Routes with any status:\n";
$result = executeSQLCommand("SELECT TOP 3 Id, RouteName, Status FROM tblTransportRoutes");
print_r($result);

echo "\n3. Checking Vehicles table:\n";
$result = executeSQLCommand("SELECT COUNT(*) FROM tblTransportVehicles");
print_r($result);

echo "\n4. Checking Vehicles with any status:\n";
$result = executeSQLCommand("SELECT TOP 3 Id, VehicleName, VehicleNo, Status FROM tblTransportVehicles");
print_r($result);

echo "\n5. Checking Stations table:\n";
$result = executeSQLCommand("SELECT COUNT(*) FROM tblTransportStations");
print_r($result);

echo "\n6. Testing simple query:\n";
$result = executeSQLCommand("SELECT 'Database Connected' as message");
print_r($result);
?>
