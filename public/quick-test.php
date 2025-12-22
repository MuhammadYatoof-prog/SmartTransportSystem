<?php
// Quick test without any framework dependencies
echo "Extension Status:\n";
echo "INTL: " . (extension_loaded('intl') ? 'YES' : 'NO') . "\n";
echo "MBSTRING: " . (extension_loaded('mbstring') ? 'YES' : 'NO') . "\n";
echo "ODBC: " . (extension_loaded('odbc') ? 'YES' : 'NO') . "\n";
echo "COM: " . (class_exists('COM') ? 'YES' : 'NO') . "\n";

if (extension_loaded('odbc')) {
    echo "\nTesting database connection...\n";
    $dsn = "Driver={ODBC Driver 17 for SQL Server};Server=10.1.2.21,42233;Database=UOGIS;Uid=transport;Pwd=ZohaiB@786@786@\$123@;";
    
    $conn = @odbc_connect($dsn, '', '');
    if ($conn) {
        echo "Database: CONNECTED!\n";
        
        $sql = "SELECT COUNT(*) as total FROM tblTransportRoutes WHERE Status = 1";
        $result = @odbc_exec($conn, $sql);
        if ($result && odbc_fetch_row($result)) {
            $count = odbc_result($result, 1);
            echo "Total Routes: $count\n";
        }
        odbc_close($conn);
    } else {
        echo "Database: FAILED\n";
    }
} else {
    echo "\nODBC not available - need to fix extensions\n";
}
?>
