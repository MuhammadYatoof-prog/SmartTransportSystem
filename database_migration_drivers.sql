-- Database Migration Script for Driver Management System
-- Date: 2024-12-11
-- Description: Update driver table and add driver assignment to routes

USE UOGIS;
GO

-- 1. Create or update drivers table
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[drivers]') AND type in (N'U'))
BEGIN
    CREATE TABLE [dbo].[drivers] (
        [id] INT IDENTITY(1,1) PRIMARY KEY,
        [driver_id] NVARCHAR(50) NULL,
        [employee_id] NVARCHAR(50) NULL,
        [name] NVARCHAR(255) NOT NULL,
        [cnic] NVARCHAR(20) NOT NULL UNIQUE,
        [license_no] NVARCHAR(50) NOT NULL UNIQUE,
        [license_type] NVARCHAR(10) NOT NULL CHECK ([license_type] IN ('HTV', 'LTV')),
        [license_expiry] DATE NOT NULL,
        [phone] NVARCHAR(20) NOT NULL,
        [email] NVARCHAR(255) NULL,
        [address] NVARCHAR(500) NULL,
        [status] NVARCHAR(20) DEFAULT 'available' CHECK ([status] IN ('available', 'on_duty', 'unavailable')),
        [assigned_bus_id] INT NULL,
        [assigned_route_id] INT NULL,
        [experience] INT NULL,
        [rating] DECIMAL(3, 2) NULL,
        [total_trips] INT DEFAULT 0,
        [created_at] DATETIME DEFAULT GETDATE(),
        [updated_at] DATETIME DEFAULT GETDATE(),
        CONSTRAINT FK_drivers_vehicle FOREIGN KEY ([assigned_bus_id]) 
            REFERENCES [dbo].[tblTransportVehicles]([Id]),
        CONSTRAINT FK_drivers_route FOREIGN KEY ([assigned_route_id]) 
            REFERENCES [dbo].[tblTransportRoutes]([Id])
    );
    
    PRINT 'Created drivers table';
END
ELSE
BEGIN
    -- Add missing columns if table exists
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[drivers]') AND name = 'employee_id')
    BEGIN
        ALTER TABLE [dbo].[drivers]
        ADD [employee_id] NVARCHAR(50) NULL;
        PRINT 'Added employee_id column to drivers';
    END
    
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[drivers]') AND name = 'license_type')
    BEGIN
        ALTER TABLE [dbo].[drivers]
        ADD [license_type] NVARCHAR(10) NULL;
        PRINT 'Added license_type column to drivers';
    END
    
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[drivers]') AND name = 'assigned_bus_id')
    BEGIN
        ALTER TABLE [dbo].[drivers]
        ADD [assigned_bus_id] INT NULL;
        
        ALTER TABLE [dbo].[drivers]
        ADD CONSTRAINT FK_drivers_vehicle FOREIGN KEY ([assigned_bus_id]) 
            REFERENCES [dbo].[tblTransportVehicles]([Id]);
        
        PRINT 'Added assigned_bus_id column to drivers';
    END
    
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[drivers]') AND name = 'assigned_route_id')
    BEGIN
        ALTER TABLE [dbo].[drivers]
        ADD [assigned_route_id] INT NULL;
        
        ALTER TABLE [dbo].[drivers]
        ADD CONSTRAINT FK_drivers_route FOREIGN KEY ([assigned_route_id]) 
            REFERENCES [dbo].[tblTransportRoutes]([Id]);
        
        PRINT 'Added assigned_route_id column to drivers';
    END
    
    -- Rename old columns if they exist
    IF EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[drivers]') AND name = 'assigned_bus')
    BEGIN
        -- Migrate data if needed
        EXEC sp_rename 'drivers.assigned_bus', 'assigned_bus_old', 'COLUMN';
        PRINT 'Renamed old assigned_bus column';
    END
    
    IF EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[drivers]') AND name = 'assigned_route')
    BEGIN
        EXEC sp_rename 'drivers.assigned_route', 'assigned_route_old', 'COLUMN';
        PRINT 'Renamed old assigned_route column';
    END
    
    PRINT 'drivers table already exists - updated with missing columns';
END
GO

-- 2. Add DriverId column to tblTransportRoutes
IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[tblTransportRoutes]') AND name = 'DriverId')
BEGIN
    ALTER TABLE [dbo].[tblTransportRoutes]
    ADD [DriverId] INT NULL;
    
    ALTER TABLE [dbo].[tblTransportRoutes]
    ADD CONSTRAINT FK_routes_driver FOREIGN KEY ([DriverId]) 
        REFERENCES [dbo].[drivers]([id]);
    
    PRINT 'Added DriverId column to tblTransportRoutes';
END
ELSE
BEGIN
    PRINT 'DriverId column already exists in tblTransportRoutes';
END
GO

-- 3. Create indexes for better performance
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_drivers_status' AND object_id = OBJECT_ID('drivers'))
BEGIN
    CREATE INDEX IX_drivers_status ON [dbo].[drivers]([status]);
    PRINT 'Created index IX_drivers_status';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_drivers_license_expiry' AND object_id = OBJECT_ID('drivers'))
BEGIN
    CREATE INDEX IX_drivers_license_expiry ON [dbo].[drivers]([license_expiry]);
    PRINT 'Created index IX_drivers_license_expiry';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_drivers_assigned_bus' AND object_id = OBJECT_ID('drivers'))
BEGIN
    CREATE INDEX IX_drivers_assigned_bus ON [dbo].[drivers]([assigned_bus_id]);
    PRINT 'Created index IX_drivers_assigned_bus';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_drivers_assigned_route' AND object_id = OBJECT_ID('drivers'))
BEGIN
    CREATE INDEX IX_drivers_assigned_route ON [dbo].[drivers]([assigned_route_id]);
    PRINT 'Created index IX_drivers_assigned_route';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_routes_driver' AND object_id = OBJECT_ID('tblTransportRoutes'))
BEGIN
    CREATE INDEX IX_routes_driver ON [dbo].[tblTransportRoutes]([DriverId]);
    PRINT 'Created index IX_routes_driver';
END
GO

-- 4. Create view for driver assignments
IF EXISTS (SELECT * FROM sys.views WHERE name = 'vw_driver_assignments')
BEGIN
    DROP VIEW [dbo].[vw_driver_assignments];
END
GO

CREATE VIEW [dbo].[vw_driver_assignments] AS
SELECT 
    d.id AS DriverId,
    d.driver_id AS DriverCode,
    d.employee_id AS EmployeeId,
    d.name AS DriverName,
    d.license_no AS LicenseNo,
    d.license_type AS LicenseType,
    d.license_expiry AS LicenseExpiry,
    d.phone AS Phone,
    d.status AS Status,
    v.Id AS VehicleId,
    v.VehicleNo AS VehiclePlate,
    v.VehicleName AS VehicleModel,
    r.Id AS RouteId,
    rn.RouteName AS RouteName,
    rn.City AS RouteCity
FROM 
    [dbo].[drivers] d
    LEFT JOIN [dbo].[tblTransportVehicles] v ON d.assigned_bus_id = v.Id
    LEFT JOIN [dbo].[tblTransportRoutes] r ON d.assigned_route_id = r.Id
    LEFT JOIN [dbo].[tblTransportRouteNames] rn ON r.RouteName = rn.Id;
GO

PRINT 'Created view vw_driver_assignments';
GO

-- 5. Sample data (optional - uncomment to add sample drivers)
/*
INSERT INTO [dbo].[drivers] (driver_id, employee_id, name, cnic, license_no, license_type, license_expiry, phone, status)
VALUES 
    ('D-001', 'EMP-001', 'Muhammad Ali', '12345-1234567-1', 'LIC-001', 'HTV', '2025-12-31', '0300-1234567', 'available'),
    ('D-002', 'EMP-002', 'Ahmed Khan', '12345-1234567-2', 'LIC-002', 'HTV', '2025-06-30', '0301-1234567', 'available'),
    ('D-003', 'EMP-003', 'Hassan Raza', '12345-1234567-3', 'LIC-003', 'LTV', '2026-03-15', '0302-1234567', 'available');

PRINT 'Added sample driver data';
*/

PRINT '';
PRINT '========================================';
PRINT 'Driver Migration completed successfully!';
PRINT '========================================';
PRINT '';
PRINT 'Summary of changes:';
PRINT '1. Created/Updated drivers table with all required fields';
PRINT '2. Added DriverId to tblTransportRoutes';
PRINT '3. Created performance indexes';
PRINT '4. Created vw_driver_assignments view';
PRINT '';
PRINT 'Next steps:';
PRINT '1. Add sample driver data if needed';
PRINT '2. Update application routes in Config/Routes.php';
PRINT '3. Test driver CRUD operations';
PRINT '4. Test driver assignment to routes';
GO
