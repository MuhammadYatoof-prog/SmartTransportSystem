<?php
// Test script to verify dashboard functionality
// This will test the API endpoints and database connections

echo "Testing Dashboard Functionality\n";
echo "================================\n\n";

// Test 1: Database Connection
echo "1. Testing Database Connection...\n";
try {
    $db = \Config\Database::connect();
    $result = $db->query("SELECT 1 as test")->getRow();
    if ($result && $result->test == 1) {
        echo "✓ Database connection successful\n";
    } else {
        echo "✗ Database connection failed\n";
    }
} catch (Exception $e) {
    echo "✗ Database connection error: " . $e->getMessage() . "\n";
}

// Test 2: Check if transport_action_log table exists
echo "\n2. Checking Transport Action Log Table...\n";
try {
    $db = \Config\Database::connect();
    $tableExists = $db->tableExists('transport_action_log');
    if ($tableExists) {
        echo "✓ Transport action log table exists\n";
        
        // Count records
        $count = $db->table('transport_action_log')->countAllResults();
        echo "  - Records in table: " . $count . "\n";
        
        if ($count > 0) {
            // Get latest activity
            $latest = $db->table('transport_action_log')
                        ->orderBy('created_at', 'DESC')
                        ->limit(1)
                        ->get()
                        ->getRow();
            echo "  - Latest activity: " . $latest->action_description . "\n";
        }
    } else {
        echo "✗ Transport action log table not found\n";
        echo "  - Please run the migration script first\n";
    }
} catch (Exception $e) {
    echo "✗ Error checking table: " . $e->getMessage() . "\n";
}

// Test 3: Check transport tables
echo "\n3. Checking Transport Tables...\n";
$tables = ['tblTransportRoutes', 'tblTransportVehicles', 'tblTransportRouteNames'];
foreach ($tables as $table) {
    try {
        $db = \Config\Database::connect();
        $exists = $db->tableExists($table);
        $count = $exists ? $db->table($table)->countAllResults() : 0;
        echo "  - " . $table . ": " . ($exists ? "✓ Exists ({$count} records)" : "✗ Not found") . "\n";
    } catch (Exception $e) {
        echo "  - " . $table . ": ✗ Error - " . $e->getMessage() . "\n";
    }
}

// Test 4: Test Dashboard API Endpoints
echo "\n4. Testing Dashboard API Endpoints...\n";

$baseUrl = 'http://localhost/code/public/';
$endpoints = [
    'api/dashboard/stats' => 'Dashboard Stats',
    'api/dashboard/activities' => 'Dashboard Activities'
];

foreach ($endpoints as $endpoint => $name) {
    echo "  Testing {$name}...\n";
    
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $baseUrl . $endpoint);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    curl_close($ch);
    
    if ($error) {
        echo "    ✗ Connection error: " . $error . "\n";
    } elseif ($httpCode == 200) {
        $data = json_decode($response, true);
        if ($data && isset($data['status'])) {
            echo "    ✓ Success (Status: " . $data['status'] . ")\n";
            if (isset($data['data']) && is_array($data['data'])) {
                echo "      - Data items: " . count($data['data']) . "\n";
            }
        } else {
            echo "    ✗ Invalid response format\n";
        }
    } else {
        echo "    ✗ HTTP Error: " . $httpCode . "\n";
    }
}

// Test 5: Sample Action Log Entry
echo "\n5. Creating Sample Action Log Entry...\n";
try {
    $actionLogModel = new \App\Models\TransportActionLogModel();
    
    $id = $actionLogModel->logSystemAction(
        "Dashboard test completed successfully",
        [
            'test_time' => date('Y-m-d H:i:s'),
            'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'CLI'
        ]
    );
    
    if ($id) {
        echo "✓ Sample action logged successfully (ID: {$id})\n";
    } else {
        echo "✗ Failed to log sample action\n";
    }
} catch (Exception $e) {
    echo "✗ Error logging action: " . $e->getMessage() . "\n";
}

echo "\n================================\n";
echo "Dashboard Test Complete\n";
echo "================================\n";

echo "\nNext Steps:\n";
echo "1. If transport_action_log table doesn't exist, run: php run_action_log_migration.php\n";
echo "2. Visit dashboard: http://localhost/code/public/transport/dashboard\n";
echo "3. Create some routes, buses, drivers, or fuel entries to see activities\n";
echo "4. Check the Recent Activities section on the dashboard\n";
