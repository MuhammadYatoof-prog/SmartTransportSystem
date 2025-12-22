<?php
echo "Fixing PHP Configuration for Database Connection\n";
echo "================================================\n\n";

// Read current php.ini content
$phpIniPath = 'C:\xampp\php\php.ini';
$phpIniContent = file_get_contents($phpIniPath);

// Check if extension_dir is set correctly
if (strpos($phpIniContent, 'extension_dir = "C:\xampp\php\ext"') === false) {
    // Add correct extension directory
    $phpIniContent .= "\n; Extension directory\n";
    $phpIniContent .= 'extension_dir = "C:\xampp\php\ext"' . "\n";
    echo "✓ Added correct extension directory\n";
}

// Add extensions if not already present
$extensionsToAdd = [
    'intl' => 'extension=intl',
    'mbstring' => 'extension=mbstring', 
    'odbc' => 'extension=odbc'
];

$phpIniContent .= "\n; Extensions for Smart Transport System\n";

foreach ($extensionsToAdd as $ext => $line) {
    if (strpos($phpIniContent, $line) === false) {
        $phpIniContent .= $line . "\n";
        echo "✓ Added extension: $ext\n";
    } else {
        echo "- Extension already present: $ext\n";
    }
}

// Write updated content back to php.ini
file_put_contents($phpIniPath, $phpIniContent);

echo "\n✅ PHP configuration updated successfully!\n";
echo "\nNext steps:\n";
echo "1. Restart Apache in XAMPP Control Panel\n";
echo "2. Test extensions: php -f public/extension-test.php\n";
echo "3. Test API: http://localhost:8000/real-api.php/api/dashboard/stats\n";
?>
