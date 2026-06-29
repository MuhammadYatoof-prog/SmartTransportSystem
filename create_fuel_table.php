<?php
// Simple script to create fuel_entries table
try {
    // Connect to database
    $db = \Config\Database::connect();
    
    // Check if table already exists
    $query = $db->query("SELECT * FROM INFORMATION_SCHEMA.TABLES WHERE TABLE_NAME = 'fuel_entries'");
    if ($query->getNumRows() > 0) {
        echo "Fuel entries table already exists!<br>";
    } else {
        // SQL to create fuel_entries table for SQL Server
        $sql = "
        CREATE TABLE fuel_entries (
            id INT PRIMARY KEY IDENTITY(1,1),
            date DATE NOT NULL,
            bus_id INT NOT NULL,
            bus_plate VARCHAR(20),
            quantity DECIMAL(8,2) NOT NULL,
            cost DECIMAL(10,2) NOT NULL,
            odometer INT NULL,
            efficiency DECIMAL(5,2) NULL,
            fuel_type VARCHAR(20) DEFAULT 'diesel',
            station VARCHAR(255) NULL,
            attendant VARCHAR(255) NULL,
            route_id INT NULL,
            estimated_consumption DECIMAL(8,2) NULL,
            created_at DATETIME NULL,
            updated_at DATETIME NULL
        );
        ";
        
        // Try to create table
        if (!$db->query($sql)) {
            echo "Error creating table: " . print_r($db->error(), true);
        } else {
            echo "Fuel entries table created successfully!<br>";
        }
        
        // Create indexes
        $db->query("CREATE INDEX idx_fuel_entries_bus_id ON fuel_entries(bus_id)");
        $db->query("CREATE INDEX idx_fuel_entries_date ON fuel_entries(date)");
        echo "Indexes created successfully!<br>";
    }
    
    // Insert sample data (only if table is empty)
    $countQuery = $db->query("SELECT COUNT(*) as count FROM fuel_entries");
    $count = $countQuery->getRow()->count;
    
    if ($count == 0) {
        $sampleData = [
            [
                'date' => date('Y-m-d'),
                'bus_id' => 1,
                'bus_plate' => 'UG-2021',
                'quantity' => 45.50,
                'cost' => 4500.00,
                'odometer' => 15250,
                'fuel_type' => 'diesel',
                'station' => 'Main Station',
                'attendant' => 'Ahmed Khan',
                'created_at' => date('Y-m-d H:i:s')
            ],
            [
                'date' => date('Y-m-d', strtotime('-2 days')),
                'bus_id' => 2,
                'bus_plate' => 'UG-2022',
                'quantity' => 38.75,
                'cost' => 3875.00,
                'odometer' => 12450,
                'fuel_type' => 'diesel',
                'station' => 'City Pump',
                'attendant' => 'Mohammed Ali',
                'created_at' => date('Y-m-d H:i:s')
            ]
        ];
        
        foreach ($sampleData as $data) {
            $db->table('fuel_entries')->insert($data);
        }
        
        echo "Sample data inserted successfully!<br>";
    } else {
        echo "Table already has data. Skipping sample data insertion.<br>";
    }
    
    echo "Fuel management system is ready to use!<br>";
    echo "You can now visit: <a href='http://localhost/code/public/transport/fuel'>http://localhost/code/public/transport/fuel</a>";
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
?>
