-- Transport Action Log Table Migration Script
-- Date: 2025-01-03
-- Description: Create transport action log table for tracking all system activities

USE UOGIS;
GO

-- Create transport_action_log table
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[transport_action_log]') AND type in (N'U'))
BEGIN
    CREATE TABLE [dbo].[transport_action_log] (
        [id] INT IDENTITY(1,1) PRIMARY KEY,
        [action_type] NVARCHAR(50) NOT NULL,           -- route, driver, bus, fuel, system, maintenance
        [action_description] NVARCHAR(500) NOT NULL,    -- Description of the action
        [entity_type] NVARCHAR(50) NULL,               -- What entity was affected (route, driver, bus, etc.)
        [entity_id] INT NULL,                          -- ID of the affected entity
        [entity_name] NVARCHAR(200) NULL,              -- Name/identifier of the entity
        [user_id] INT NULL,                            -- ID of the user who performed the action
        [user_name] NVARCHAR(100) NULL,                -- Name of the user who performed the action
        [ip_address] NVARCHAR(45) NULL,                -- IP address of the user
        [details] NVARCHAR(MAX) NULL,                  -- Additional details in JSON format
        [status] NVARCHAR(20) NOT NULL DEFAULT 'completed', -- completed, failed, pending
        [created_at] DATETIME DEFAULT GETDATE(),
        [updated_at] DATETIME DEFAULT GETDATE()
    );
    
    PRINT 'Created transport_action_log table';
END
ELSE
BEGIN
    PRINT 'transport_action_log table already exists';
END
GO

-- Create indexes for better performance
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_transport_action_log_action_type' AND object_id = OBJECT_ID('transport_action_log'))
BEGIN
    CREATE INDEX IX_transport_action_log_action_type ON [dbo].[transport_action_log]([action_type]);
    PRINT 'Created index IX_transport_action_log_action_type';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_transport_action_log_entity' AND object_id = OBJECT_ID('transport_action_log'))
BEGIN
    CREATE INDEX IX_transport_action_log_entity ON [dbo].[transport_action_log]([entity_type], [entity_id]);
    PRINT 'Created index IX_transport_action_log_entity';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_transport_action_log_created_at' AND object_id = OBJECT_ID('transport_action_log'))
BEGIN
    CREATE INDEX IX_transport_action_log_created_at ON [dbo].[transport_action_log]([created_at] DESC);
    PRINT 'Created index IX_transport_action_log_created_at';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_transport_action_log_user' AND object_id = OBJECT_ID('transport_action_log'))
BEGIN
    CREATE INDEX IX_transport_action_log_user ON [dbo].[transport_action_log]([user_id]);
    PRINT 'Created index IX_transport_action_log_user';
END
GO

-- Create view for recent activities (used by dashboard)
IF EXISTS (SELECT * FROM sys.views WHERE name = 'vw_recent_transport_activities')
BEGIN
    DROP VIEW [dbo].[vw_recent_transport_activities];
END
GO

CREATE VIEW [dbo].[vw_recent_transport_activities] AS
SELECT TOP 50
    l.id,
    l.action_type,
    l.action_description,
    l.entity_type,
    l.entity_id,
    l.entity_name,
    l.user_name,
    l.status,
    l.created_at,
    -- Calculate relative time
    CASE 
        WHEN DATEDIFF(MINUTE, l.created_at, GETDATE()) < 60 THEN CAST(DATEDIFF(MINUTE, l.created_at, GETDATE()) AS NVARCHAR) + ' minutes ago'
        WHEN DATEDIFF(HOUR, l.created_at, GETDATE()) < 24 THEN CAST(DATEDIFF(HOUR, l.created_at, GETDATE()) AS NVARCHAR) + ' hours ago'
        WHEN DATEDIFF(DAY, l.created_at, GETDATE()) < 7 THEN CAST(DATEDIFF(DAY, l.created_at, GETDATE()) AS NVARCHAR) + ' days ago'
        ELSE FORMAT(l.created_at, 'MMM dd, yyyy')
    END AS relative_time,
    -- Icon and color mapping for UI
    CASE 
        WHEN l.action_type = 'route' THEN 'fas fa-route'
        WHEN l.action_type = 'driver' THEN 'fas fa-user-tie'
        WHEN l.action_type = 'bus' THEN 'fas fa-bus'
        WHEN l.action_type = 'fuel' THEN 'fas fa-gas-pump'
        WHEN l.action_type = 'maintenance' THEN 'fas fa-wrench'
        WHEN l.action_type = 'system' THEN 'fas fa-cog'
        ELSE 'fas fa-circle'
    END AS icon,
    CASE 
        WHEN l.action_type = 'route' THEN 'primary'
        WHEN l.action_type = 'driver' THEN 'success'
        WHEN l.action_type = 'bus' THEN 'info'
        WHEN l.action_type = 'fuel' THEN 'warning'
        WHEN l.action_type = 'maintenance' THEN 'secondary'
        WHEN l.action_type = 'system' THEN 'dark'
        ELSE 'secondary'
    END AS color
FROM 
    [dbo].[transport_action_log] l
WHERE 
    l.status = 'completed'
ORDER BY 
    l.created_at DESC;
GO

PRINT 'Created view vw_recent_transport_activities';
GO

-- Insert sample data for testing
INSERT INTO [dbo].[transport_action_log] (
    action_type, action_description, entity_type, entity_id, entity_name, 
    user_name, status, details
) VALUES 
('route', 'New route "Campus to City Center" created', 'route', 1, 'Campus to City Center', 'Admin', 'completed', '{"route_code": "R-001", "stops": 8}'),
('driver', 'Driver Ahmed Khan assigned to Route R-001', 'driver', 1, 'Ahmed Khan', 'Admin', 'completed', '{"route_id": 1, "license_no": "DRV-001"}'),
('bus', 'Bus UG-2023 maintenance completed', 'bus', 1, 'UG-2023', 'Admin', 'completed', '{"maintenance_type": "routine", "cost": 5000}'),
('fuel', 'Fuel alert: Bus UG-2021 consumption above threshold', 'fuel', NULL, 'UG-2021', 'System', 'completed', '{"consumption": 15.5, "threshold": 12.0}'),
('system', 'Daily backup completed successfully', 'system', NULL, 'Backup System', 'System', 'completed', '{"backup_size": "250MB", "duration": "5 minutes"}');

PRINT 'Inserted sample action log data';
GO

PRINT '';
PRINT '========================================';
PRINT 'Transport Action Log Migration completed successfully!';
PRINT '========================================';
PRINT '';
PRINT 'Summary of changes:';
PRINT '1. Created transport_action_log table';
PRINT '2. Created performance indexes';
PRINT '3. Created vw_recent_transport_activities view';
PRINT '4. Inserted sample data';
PRINT '';
GO
