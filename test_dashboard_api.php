<?php
// Test Dashboard API endpoints
echo "Testing Dashboard API Endpoints\n";
echo "==============================\n\n";

$baseUrl = 'http://localhost/code/public/';

// Test 1: Dashboard Stats
echo "1. Testing Dashboard Stats API...\n";
$statsUrl = $baseUrl . 'api/dashboard/stats';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $statsUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "  ✗ Connection error: " . $error . "\n";
} elseif ($httpCode == 200) {
    $data = json_decode($response, true);
    if ($data && isset($data['status']) && $data['status'] == 'success') {
        echo "  ✓ API Success\n";
        if (isset($data['data'])) {
            $stats = $data['data'];
            echo "  Statistics:\n";
            echo "    - Total Routes: " . ($stats['totalRoutes'] ?? 'N/A') . "\n";
            echo "    - Active Buses: " . ($stats['activeBuses'] ?? 'N/A') . "\n";
            echo "    - Available Drivers: " . ($stats['availableDrivers'] ?? 'N/A') . "\n";
            echo "    - Fuel Consumption: " . ($stats['fuelConsumption'] ?? 'N/A') . "L\n";
        }
    } else {
        echo "  ✗ Invalid response format\n";
        echo "  Response: " . substr($response, 0, 200) . "...\n";
    }
} else {
    echo "  ✗ HTTP Error: " . $httpCode . "\n";
    echo "  Response: " . substr($response, 0, 200) . "...\n";
}

echo "\n";

// Test 2: Dashboard Activities
echo "2. Testing Dashboard Activities API...\n";
$activitiesUrl = $baseUrl . 'api/dashboard/activities';

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $activitiesUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_TIMEOUT, 10);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
$error = curl_error($ch);
curl_close($ch);

if ($error) {
    echo "  ✗ Connection error: " . $error . "\n";
} elseif ($httpCode == 200) {
    $data = json_decode($response, true);
    if ($data && isset($data['status']) && $data['status'] == 'success') {
        echo "  ✓ API Success\n";
        if (isset($data['data']) && is_array($data['data'])) {
            echo "  Recent Activities (" . count($data['data']) . " items):\n";
            foreach ($data['data'] as $i => $activity) {
                echo "    " . ($i + 1) . ". " . ($activity['description'] ?? 'No description') . 
                     " (" . ($activity['time'] ?? 'No time') . ")\n";
            }
        }
    } else {
        echo "  ✗ Invalid response format\n";
        echo "  Response: " . substr($response, 0, 200) . "...\n";
    }
} else {
    echo "  ✗ HTTP Error: " . $httpCode . "\n";
    echo "  Response: " . substr($response, 0, 200) . "...\n";
}

echo "\n==============================\n";
echo "API Testing Complete!\n";
echo "==============================\n";

echo "\nIf both APIs are working, visit the dashboard:\n";
echo "http://localhost/code/public/transport/dashboard\n";

echo "\nIf APIs are not working, check:\n";
echo "1. CodeIgniter is running correctly\n";
echo "2. Database connection is working\n";
echo "3. Transport action log table exists\n";
echo "4. Routes are properly configured\n";
