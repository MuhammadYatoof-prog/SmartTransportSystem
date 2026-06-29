<?php
// Populate sample data for dashboard testing
echo "Populating Sample Data for Dashboard\n";
echo "====================================\n\n";

try {
    // Load CodeIgniter
    require_once 'system/bootstrap.php';
    
    $db = \Config\Database::connect();
    
    // 1. Check and create transport_action_log table if needed
    echo "1. Checking transport_action_log table...\n";
    $tableExists = $db->tableExists('transport_action_log');
    
    if (!$tableExists) {
        echo "  - Creating table...\n";
        $createSQL = "
        CREATE TABLE transport_action_log (
            id INT IDENTITY(1,1) PRIMARY KEY,
            action_type NVARCHAR(50) NOT NULL,
            action_description NVARCHAR(500) NOT NULL,
            entity_type NVARCHAR(50) NULL,
            entity_id INT NULL,
            entity_name NVARCHAR(200) NULL,
            user_id INT NULL,
            user_name NVARCHAR(100) NULL,
            ip_address NVARCHAR(45) NULL,
            details NVARCHAR(MAX) NULL,
            status NVARCHAR(20) NOT NULL DEFAULT 'completed',
            created_at DATETIME DEFAULT GETDATE(),
            updated_at DATETIME DEFAULT GETDATE()
        )";
        $db->query($createSQL);
        echo "  ✓ Table created\n";
    } else {
        echo "  ✓ Table exists\n";
    }
    
    // 2. Clear existing sample data
    echo "\n2. Clearing existing sample data...\n";
    $db->table('transport_action_log')->truncate();
    echo "  ✓ Table cleared\n";
    
    // 3. Insert sample activities
    echo "\n3. Inserting sample activities...\n";
    
    $sampleActivities = [
        [
            'action_type' => 'route',
            'action_description' => 'New route "Campus to City Center" created',
            'entity_type' => 'route',
            'entity_id' => 1,
            'entity_name' => 'Campus to City Center',
            'user_name' => 'Admin',
            'status' => 'completed',
            'details' => '{"route_code": "R-001", "stops": 8}',
            'created_at' => date('Y-m-d H:i:s', strtotime('-2 hours'))
        ],
        [
            'action_type' => 'driver',
            'action_description' => 'Driver Ahmed Khan assigned to Route R-001',
            'entity_type' => 'driver',
            'entity_id' => 1,
            'entity_name' => 'Ahmed Khan',
            'user_name' => 'Admin',
            'status' => 'completed',
            'details' => '{"route_id": 1, "license_no": "DRV-001"}',
            'created_at' => date('Y-m-d H:i:s', strtotime('-4 hours'))
        ],
        [
            'action_type' => 'bus',
            'action_description' => 'Bus UG-2023 maintenance completed',
            'entity_type' => 'bus',
            'entity_id' => 1,
            'entity_name' => 'UG-2023',
            'user_name' => 'Admin',
            'status' => 'completed',
            'details' => '{"maintenance_type": "routine", "cost": 5000}',
            'created_at' => date('Y-m-d H:i:s', strtotime('-6 hours'))
        ],
        [
            'action_type' => 'fuel',
            'action_description' => 'Fuel alert: Bus UG-2021 consumption above threshold',
            'entity_type' => 'fuel',
            'entity_id' => null,
            'entity_name' => 'UG-2021',
            'user_name' => 'System',
            'status' => 'completed',
            'details' => '{"consumption": 15.5, "threshold": 12.0}',
            'created_at' => date('Y-m-d H:i:s', strtotime('-8 hours'))
        ],
        [
            'action_type' => 'system',
            'action_description' => 'Daily backup completed successfully',
            'entity_type' => 'system',
            'entity_id' => null,
            'entity_name' => 'Backup System',
            'user_name' => 'System',
            'status' => 'completed',
            'details' => '{"backup_size": "250MB", "duration": "5 minutes"}',
            'created_at' => date('Y-m-d H:i:s', strtotime('-12 hours'))
        ],
        [
            'action_type' => 'fuel',
            'action_description' => 'Fuel entry recorded for UG-2024 - 150L',
            'entity_type' => 'fuel',
            'entity_id' => null,
            'entity_name' => 'UG-2024',
            'user_name' => 'Admin',
            'status' => 'completed',
            'details' => '{"bus_plate": "UG-2024", "quantity": 150, "cost": 1300.50}',
            'created_at' => date('Y-m-d H:i:s', strtotime('-1 hour'))
        ],
        [
            'action_type' => 'bus',
            'action_description' => 'New bus "UG-2025" added to fleet',
            'entity_type' => 'bus',
            'entity_id' => 2,
            'entity_name' => 'UG-2025',
            'user_name' => 'Admin',
            'status' => 'completed',
            'details' => '{"vehicle_name": "Toyota Coaster", "capacity": 30}',
            'created_at' => date('Y-m-d H:i:s', strtotime('-30 minutes'))
        ]
    ];
    
    foreach ($sampleActivities as $activity) {
        $activity['updated_at'] = $activity['created_at'];
        $db->table('transport_action_log')->insert($activity);
        echo "  ✓ {$activity['action_description']}\n";
    }
    
    // 4. Check transport tables and get real counts
    echo "\n4. Checking transport table counts...\n";
    
    // Routes
    try {
        $routeCount = $db->table('tblTransportRoutes')
                        ->where('Status', 1)
                        ->countAllResults();
        echo "  - Active Routes: {$routeCount}\n";
    } catch (Exception $e) {
        echo "  - Routes table not accessible, using default: 12\n";
        $routeCount = 12;
    }
    
    // Buses
    try {
        $busCount = $db->table('tblTransportVehicles')
                      ->where('Status', 1)
                      ->countAllResults();
        echo "  - Active Buses: {$busCount}\n";
    } catch (Exception $e) {
        echo "  - Buses table not accessible, using default: 8\n";
        $busCount = 8;
    }
    
    // Drivers
    $driverCount = 15; // Default
    try {
        if ($db->tableExists('drivers')) {
            $driverCount = $db->table('drivers')
                             ->where('status', 'available')
                             ->countAllResults();
            echo "  - Available Drivers: {$driverCount}\n";
        } else {
            echo "  - Drivers table not found, using default: 15\n";
        }
    } catch (Exception $e) {
        echo "  - Drivers table error, using default: 15\n";
    }
    
    // Fuel consumption
    $fuelConsumption = 1450; // Default
    try {
        if ($db->tableExists('fuel_entries')) {
            $fuelResult = $db->table('fuel_entries')
                           ->selectSum('quantity')
                           ->get()
                           ->getRow();
            $fuelConsumption = $fuelResult ? floatval($fuelResult->quantity) : 1450;
            echo "  - Fuel Consumption: {$fuelConsumption}L\n";
        } else {
            echo "  - Fuel entries table not found, using default: 1450L\n";
        }
    } catch (Exception $e) {
        echo "  - Fuel entries error, using default: 1450L\n";
    }
    
    echo "\n====================================\n";
    echo "Sample Data Population Complete!\n";
    echo "====================================\n";
    
    echo "\nDashboard Statistics:\n";
    echo "- Total Routes: {$routeCount}\n";
    echo "- Active Buses: {$busCount}\n";
    echo "- Available Drivers: {$driverCount}\n";
    echo "- Fuel Consumption: {$fuelConsumption}L\n";
    
    echo "\nNext Steps:\n";
    echo "1. Visit: http://localhost/code/public/transport/dashboard\n";
    echo "2. The dashboard should show real statistics and activities\n";
    echo "3. Create new routes/buses/drivers to see live action logs\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
