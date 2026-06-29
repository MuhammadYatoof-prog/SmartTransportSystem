<?php
// Script to add fuel columns to existing table [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ]

try {
    // Connect to database
    $db = \Config\Database::connect();
    
    echo "Setting up existing table for fuel management...<br><br>";
    
    // Check if type column exists, if not add it
    $checkTypeColumn = $db->query("
        SELECT COLUMN_NAME 
        FROM INFORMATION_SCHEMA.COLUMNS 
        WHERE TABLE_NAME = 'tblZZZZZZZZZZZZZZZZZZZZZ' 
        AND COLUMN_NAME = 'type'
    ");
    
    if ($checkTypeColumn->getNumRows() == 0) {
        echo "Adding 'type' column to distinguish data types...<br>";
        $db->query("ALTER TABLE [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ] ADD [type] VARCHAR(20) NULL DEFAULT 'existing'");
        echo "✓ Type column added<br>";
    } else {
        echo "✓ Type column already exists<br>";
    }
    
    // List of fuel columns to add
    $fuelColumns = [
        'fuel_date' => 'DATE NULL',
        'fuel_quantity' => 'DECIMAL(8,2) NULL',
        'fuel_cost' => 'DECIMAL(10,2) NULL',
        'fuel_odometer' => 'INT NULL',
        'fuel_efficiency' => 'DECIMAL(5,2) NULL',
        'fuel_type' => 'VARCHAR(20) NULL DEFAULT \'diesel\'',
        'fuel_station' => 'VARCHAR(255) NULL',
        'fuel_attendant' => 'VARCHAR(255) NULL',
        'fuel_route_id' => 'INT NULL',
        'fuel_estimated_consumption' => 'DECIMAL(8,2) NULL',
        'fuel_created_at' => 'DATETIME NULL',
        'fuel_updated_at' => 'DATETIME NULL'
    ];
    
    // Add fuel columns if they don't exist
    foreach ($fuelColumns as $columnName => $columnDefinition) {
        $checkColumn = $db->query("
            SELECT COLUMN_NAME 
            FROM INFORMATION_SCHEMA.COLUMNS 
            WHERE TABLE_NAME = 'tblZZZZZZZZZZZZZZZZZZZZZ' 
            AND COLUMN_NAME = '$columnName'
        ");
        
        if ($checkColumn->getNumRows() == 0) {
            echo "Adding column: $columnName...<br>";
            $db->query("ALTER TABLE [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ] ADD [$columnName] $columnDefinition");
            echo "✓ $columnName added<br>";
        } else {
            echo "✓ $columnName already exists<br>";
        }
    }
    
    // Mark existing records as 'existing' type
    $db->query("UPDATE [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ] SET [type] = 'existing' WHERE [type] IS NULL");
    echo "✓ Existing records marked as 'existing' type<br>";
    
    // Create indexes for better performance
    $indexes = [
        'idx_tbl_fuel_type' => 'type',
        'idx_tbl_fuel_date' => 'fuel_date',
        'idx_tbl_fuel_bus_id' => 'bus_id'
    ];
    
    foreach ($indexes as $indexName => $columnName) {
        try {
            $db->query("CREATE INDEX [$indexName] ON [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ]([$columnName])");
            echo "✓ Index $indexName created<br>";
        } catch (\Exception $e) {
            echo "⚠ Index $indexName might already exist<br>";
        }
    }
    
    // Insert sample fuel data
    $countFuel = $db->query("SELECT COUNT(*) as count FROM [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ] WHERE [type] = 'fuel'")->getRow()->count;
    
    if ($countFuel == 0) {
        echo "<br>Adding sample fuel data...<br>";
        
        $sampleFuelData = [
            [
                'type' => 'fuel',
                'fuel_date' => date('Y-m-d'),
                'bus_id' => 1,
                'bus_plate' => 'UG-2021',
                'fuel_quantity' => 45.50,
                'fuel_cost' => 4500.00,
                'fuel_odometer' => 15250,
                'fuel_type' => 'diesel',
                'fuel_station' => 'Main Station',
                'fuel_attendant' => 'Ahmed Khan',
                'fuel_created_at' => date('Y-m-d H:i:s')
            ],
            [
                'type' => 'fuel',
                'fuel_date' => date('Y-m-d', strtotime('-2 days')),
                'bus_id' => 2,
                'bus_plate' => 'UG-2022',
                'fuel_quantity' => 38.75,
                'fuel_cost' => 3875.00,
                'fuel_odometer' => 12450,
                'fuel_type' => 'diesel',
                'fuel_station' => 'City Pump',
                'fuel_attendant' => 'Mohammed Ali',
                'fuel_created_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        foreach ($sampleFuelData as $data) {
            $db->table('tblZZZZZZZZZZZZZZZZZZZZZ')->insert($data);
        }
        
        echo "✓ Sample fuel data added<br>";
    } else {
        echo "✓ Fuel data already exists ($countFuel records)<br>";
    }
    
    echo "<br><strong>✅ Setup completed successfully!</strong><br>";
    echo "Existing table is now ready for fuel management.<br>";
    echo "Existing data is preserved and marked as type='existing'.<br>";
    echo "New fuel entries will use type='fuel'.<br><br>";
    echo "You can now visit: <a href='http://localhost/code/public/transport/fuel'>http://localhost/code/public/transport/fuel</a>";
    
} catch (\Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
