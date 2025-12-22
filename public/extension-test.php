<?php
echo "PHP Extension Test\n";
echo "==================\n\n";

echo "PHP Version: " . PHP_VERSION . "\n";
echo "SAPI: " . php_sapi_name() . "\n\n";

echo "Extension Status:\n";
echo "- INTL: " . (extension_loaded('intl') ? 'LOADED' : 'NOT LOADED') . "\n";
echo "- MBSTRING: " . (extension_loaded('mbstring') ? 'LOADED' : 'NOT LOADED') . "\n";
echo "- ODBC: " . (extension_loaded('odbc') ? 'LOADED' : 'NOT LOADED') . "\n";
echo "- SQLSRV: " . (extension_loaded('sqlsrv') ? 'LOADED' : 'NOT LOADED') . "\n";
echo "- PDO_SQLSRV: " . (extension_loaded('pdo_sqlsrv') ? 'LOADED' : 'NOT LOADED') . "\n\n";

if (extension_loaded('odbc')) {
    echo "Testing ODBC Connection...\n";
    $dsn = "Driver={ODBC Driver 17 for SQL Server};Server=10.1.2.21,42233;Database=UOGIS;Uid=transport;Pwd=ZohaiB@786@786@\$123@;";
    
    $conn = @odbc_connect($dsn, '', '');
    
    if ($conn) {
        echo "✓ ODBC Connection successful!\n";
        
        $sql = "SELECT TOP 3 Id, RouteName FROM tblTransportRoutes";
        $result = @odbc_exec($conn, $sql);
        
        if ($result) {
            echo "✓ Query successful!\n";
            echo "Sample data:\n";
            while (odbc_fetch_row($result)) {
                $id = odbc_result($result, 1);
                $routeName = odbc_result($result, 2);
                echo "  ID: $id, Route: $routeName\n";
            }
            odbc_free_result($result);
        } else {
            echo "✗ Query failed: " . odbc_errormsg() . "\n";
        }
        
        odbc_close($conn);
    } else {
        echo "✗ ODBC Connection failed: " . odbc_errormsg() . "\n";
    }
} else {
    echo "ODBC extension not available\n";
}
?>
