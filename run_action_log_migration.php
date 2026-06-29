<?php
// Transport Action Log Migration Script
// This script will create the transport_action_log table and related objects

try {
    // Load CodeIgniter
    require_once 'system/bootstrap.php';
    
    $db = \Config\Database::connect();
    
    echo "Starting Transport Action Log Migration...\n";
    echo "========================================\n\n";
    
    // 1. Create transport_action_log table
    $createTableSQL = "
    IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[transport_action_log]') AND type in (N'U'))
    BEGIN
        CREATE TABLE [dbo].[transport_action_log] (
            [id] INT IDENTITY(1,1) PRIMARY KEY,
            [action_type] NVARCHAR(50) NOT NULL,
            [action_description] NVARCHAR(500) NOT NULL,
            [entity_type] NVARCHAR(50) NULL,
            [entity_id] INT NULL,
            [entity_name] NVARCHAR(200) NULL,
            [user_id] INT NULL,
            [user_name] NVARCHAR(100) NULL,
            [ip_address] NVARCHAR(45) NULL,
            [details] NVARCHAR(MAX) NULL,
            [status] NVARCHAR(20) NOT NULL DEFAULT 'completed',
            [created_at] DATETIME DEFAULT GETDATE(),
            [updated_at] DATETIME DEFAULT GETDATE()
        );
        
        PRINT 'Created transport_action_log table';
    END
    ELSE
    BEGIN
        PRINT 'transport_action_log table already exists';
    END";
    
    $db->query($createTableSQL);
    echo "✓ Transport action log table created/verified\n";
    
    // 2. Create indexes
    $indexes = [
        "IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_transport_action_log_action_type' AND object_id = OBJECT_ID('transport_action_log'))
        BEGIN
            CREATE INDEX IX_transport_action_log_action_type ON [dbo].[transport_action_log]([action_type]);
        END",
        
        "IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_transport_action_log_entity' AND object_id = OBJECT_ID('transport_action_log'))
        BEGIN
            CREATE INDEX IX_transport_action_log_entity ON [dbo].[transport_action_log]([entity_type], [entity_id]);
        END",
        
        "IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_transport_action_log_created_at' AND object_id = OBJECT_ID('transport_action_log'))
        BEGIN
            CREATE INDEX IX_transport_action_log_created_at ON [dbo].[transport_action_log]([created_at] DESC);
        END",
        
        "IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_transport_action_log_user' AND object_id = OBJECT_ID('transport_action_log'))
        BEGIN
            CREATE INDEX IX_transport_action_log_user ON [dbo].[transport_action_log]([user_id]);
        END"
    ];
    
    foreach ($indexes as $indexSQL) {
        $db->query($indexSQL);
    }
    echo "✓ Database indexes created\n";
    
    // 3. Insert sample data if table is empty
    $countSQL = "SELECT COUNT(*) as count FROM transport_action_log";
    $count = $db->query($countSQL)->getRow()->count;
    
    if ($count == 0) {
        $sampleData = [
            [
                'action_type' => 'route',
                'action_description' => 'New route "Campus to City Center" created',
                'entity_type' => 'route',
                'entity_id' => 1,
                'entity_name' => 'Campus to City Center',
                'user_name' => 'Admin',
                'status' => 'completed',
                'details' => '{"route_code": "R-001", "stops": 8}'
            ],
            [
                'action_type' => 'driver',
                'action_description' => 'Driver Ahmed Khan assigned to Route R-001',
                'entity_type' => 'driver',
                'entity_id' => 1,
                'entity_name' => 'Ahmed Khan',
                'user_name' => 'Admin',
                'status' => 'completed',
                'details' => '{"route_id": 1, "license_no": "DRV-001"}'
            ],
            [
                'action_type' => 'bus',
                'action_description' => 'Bus UG-2023 maintenance completed',
                'entity_type' => 'bus',
                'entity_id' => 1,
                'entity_name' => 'UG-2023',
                'user_name' => 'Admin',
                'status' => 'completed',
                'details' => '{"maintenance_type": "routine", "cost": 5000}'
            ],
            [
                'action_type' => 'fuel',
                'action_description' => 'Fuel alert: Bus UG-2021 consumption above threshold',
                'entity_type' => 'fuel',
                'entity_id' => null,
                'entity_name' => 'UG-2021',
                'user_name' => 'System',
                'status' => 'completed',
                'details' => '{"consumption": 15.5, "threshold": 12.0}'
            ],
            [
                'action_type' => 'system',
                'action_description' => 'Daily backup completed successfully',
                'entity_type' => 'system',
                'entity_id' => null,
                'entity_name' => 'Backup System',
                'user_name' => 'System',
                'status' => 'completed',
                'details' => '{"backup_size": "250MB", "duration": "5 minutes"}'
            ]
        ];
        
        foreach ($sampleData as $data) {
            $data['created_at'] = date('Y-m-d H:i:s');
            $data['updated_at'] = date('Y-m-d H:i:s');
            $db->table('transport_action_log')->insert($data);
        }
        echo "✓ Sample data inserted\n";
    } else {
        echo "✓ Table already contains data, skipping sample insert\n";
    }
    
    echo "\n========================================\n";
    echo "Transport Action Log Migration completed successfully!\n";
    echo "========================================\n";
    
} catch (Exception $e) {
    echo "Migration failed: " . $e->getMessage() . "\n";
    echo "Stack trace:\n" . $e->getTraceAsString() . "\n";
}
