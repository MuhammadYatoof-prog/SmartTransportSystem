<?php
// Test sqlcmd connection directly
header('Content-Type: text/html; charset=utf-8');

echo "<h2>SQLCMD Connection Test</h2>";

$server = "10.1.2.21,42233";
$database = "UOGIS";
$username = "transport";
$password = "ZohaiB@786@786@\$123@";

// Test 1: Simple connection test
echo "<h3>Test 1: Simple Connection Test</h3>";
$cmd = "sqlcmd -S \"$server\" -d \"$database\" -U \"$username\" -P \"$password\" -Q \"SELECT 'Connection OK' as message\" -W";
echo "<p>Command: <code>" . htmlspecialchars($cmd) . "</code></p>";

$output = [];
$returnCode = 0;
exec($cmd . " 2>&1", $output, $returnCode);

echo "<p>Return Code: $returnCode</p>";
echo "<h4>Output:</h4>";
echo "<pre>";
print_r($output);
echo "</pre>";

// Test 2: Count routes
echo "<hr><h3>Test 2: Count Routes</h3>";
$cmd = "sqlcmd -S \"$server\" -d \"$database\" -U \"$username\" -P \"$password\" -Q \"SELECT COUNT(*) as total FROM tblTransportRoutes\" -W -h -1";
echo "<p>Command: <code>" . htmlspecialchars($cmd) . "</code></p>";

$output = [];
$returnCode = 0;
exec($cmd . " 2>&1", $output, $returnCode);

echo "<p>Return Code: $returnCode</p>";
echo "<h4>Raw Output:</h4>";
echo "<pre>";
print_r($output);
echo "</pre>";

// Test 3: Get first route
echo "<hr><h3>Test 3: Get First Route</h3>";
$cmd = "sqlcmd -S \"$server\" -d \"$database\" -U \"$username\" -P \"$password\" -Q \"SELECT TOP 1 Id, RouteName FROM tblTransportRoutes\" -W -h -1 -s \"|\"";
echo "<p>Command: <code>" . htmlspecialchars($cmd) . "</code></p>";

$output = [];
$returnCode = 0;
exec($cmd . " 2>&1", $output, $returnCode);

echo "<p>Return Code: $returnCode</p>";
echo "<h4>Raw Output:</h4>";
echo "<pre>";
print_r($output);
echo "</pre>";

// Test 4: Check if tables exist
echo "<hr><h3>Test 4: Check if Tables Exist</h3>";
$cmd = "sqlcmd -S \"$server\" -d \"$database\" -U \"$username\" -P \"$password\" -Q \"SELECT TABLE_NAME FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME LIKE 'tblTransport%'\" -W -h -1 -s \"|\"";
echo "<p>Command: <code>" . htmlspecialchars($cmd) . "</code></p>";

$output = [];
$returnCode = 0;
exec($cmd . " 2>&1", $output, $returnCode);

echo "<p>Return Code: $returnCode</p>";
echo "<h4>Raw Output:</h4>";
echo "<pre>";
print_r($output);
echo "</pre>";

// Test 5: Try with different password escaping
echo "<hr><h3>Test 5: Alternative Password Escaping</h3>";
$password2 = "ZohaiB@786@786@\$123@";
$password2 = str_replace('@', '\\@', $password2);
$password2 = str_replace('$', '\\$', $password2);
$cmd = "sqlcmd -S \"$server\" -d \"$database\" -U \"$username\" -P \"$password2\" -Q \"SELECT COUNT(*) FROM tblTransportRoutes\" -W -h -1";
echo "<p>Command: <code>" . htmlspecialchars($cmd) . "</code></p>";

$output = [];
$returnCode = 0;
exec($cmd . " 2>&1", $output, $returnCode);

echo "<p>Return Code: $returnCode</p>";
echo "<h4>Raw Output:</h4>";
echo "<pre>";
print_r($output);
echo "</pre>";
?>
