<?php
echo "<h2>Extension Status Test</h2>";
echo "<p>PHP Version: " . PHP_VERSION . "</p>";
echo "<p>SAPI: " . php_sapi_name() . "</p>";
echo "<p>PHP.ini: " . php_ini_loaded_file() . "</p>";
echo "<p>Extension Dir: " . ini_get('extension_dir') . "</p>";
echo "<hr>";
echo "<h3>Extensions:</h3>";
echo "<p>INTL: " . (extension_loaded('intl') ? '<strong style="color:green;">✓ LOADED</strong>' : '<strong style="color:red;">✗ NOT LOADED</strong>') . "</p>";
echo "<p>MBSTRING: " . (extension_loaded('mbstring') ? '<strong style="color:green;">✓ LOADED</strong>' : '<strong style="color:red;">✗ NOT LOADED</strong>') . "</p>";
echo "<p>ODBC: " . (extension_loaded('odbc') ? '<strong style="color:green;">✓ LOADED</strong>' : '<strong style="color:red;">✗ NOT LOADED</strong>') . "</p>";
?>
