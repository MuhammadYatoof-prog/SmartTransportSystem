<?php
// Check extensions via web server
header('Content-Type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>
<head>
    <title>Extension Status Check</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .success { color: green; font-weight: bold; }
        .error { color: red; font-weight: bold; }
        table { border-collapse: collapse; margin: 20px 0; }
        th, td { padding: 8px; border: 1px solid #ddd; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>
    <h2>PHP Extension Status Check (via Web Server)</h2>
    
    <p><strong>PHP Version:</strong> <?php echo PHP_VERSION; ?></p>
    <p><strong>SAPI:</strong> <?php echo php_sapi_name(); ?></p>
    <p><strong>PHP.ini Location:</strong> <?php echo php_ini_loaded_file(); ?></p>
    <p><strong>Extension Directory:</strong> <?php echo ini_get('extension_dir'); ?></p>
    
    <h3>Extension Status:</h3>
    <table>
        <tr>
            <th>Extension</th>
            <th>Status</th>
            <th>File Exists</th>
        </tr>
        <tr>
            <td>intl</td>
            <td class="<?php echo extension_loaded('intl') ? 'success' : 'error'; ?>">
                <?php echo extension_loaded('intl') ? '✓ LOADED' : '✗ NOT LOADED'; ?>
            </td>
            <td><?php echo file_exists(ini_get('extension_dir') . '/php_intl.dll') ? 'Yes' : 'No'; ?></td>
        </tr>
        <tr>
            <td>mbstring</td>
            <td class="<?php echo extension_loaded('mbstring') ? 'success' : 'error'; ?>">
                <?php echo extension_loaded('mbstring') ? '✓ LOADED' : '✗ NOT LOADED'; ?>
            </td>
            <td><?php echo file_exists(ini_get('extension_dir') . '/php_mbstring.dll') ? 'Yes' : 'No'; ?></td>
        </tr>
        <tr>
            <td>odbc</td>
            <td class="<?php echo extension_loaded('odbc') ? 'success' : 'error'; ?>">
                <?php echo extension_loaded('odbc') ? '✓ LOADED' : '✗ NOT LOADED'; ?>
            </td>
            <td><?php echo file_exists(ini_get('extension_dir') . '/php_odbc.dll') ? 'Yes' : 'No'; ?></td>
        </tr>
    </table>
    
    <?php if (!extension_loaded('intl') || !extension_loaded('mbstring')): ?>
    <h3 style="color: red;">Troubleshooting Steps:</h3>
    <ol>
        <li>Check Apache error logs: C:\xampp\apache\logs\error.log</li>
        <li>Verify php.ini file being used by Apache matches the one we edited</li>
        <li>Check if there are any dependency issues with the extensions</li>
        <li>Try restarting Apache again</li>
    </ol>
    <?php else: ?>
    <h3 style="color: green;">✅ All Required Extensions Are Loaded!</h3>
    <p>You can now use the CodeIgniter framework and database APIs.</p>
    <?php endif; ?>
    
    <h3>Loaded Extensions:</h3>
    <pre><?php print_r(get_loaded_extensions()); ?></pre>
</body>
</html>
