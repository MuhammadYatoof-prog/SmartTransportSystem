-- Database Migration Script for Transport Management System
-- Date: 2024-12-11
-- Description: Add fuel consumption tracking and route management enhancements

USE UOGIS;
GO

-- 1. Add FuelConsumptionPerKm column to tblTransportVehicles
IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[tblTransportVehicles]') AND name = 'FuelConsumptionPerKm')
BEGIN
    ALTER TABLE [dbo].[tblTransportVehicles]
    ADD [FuelConsumptionPerKm] DECIMAL(10, 4) NULL;
    
    PRINT 'Added FuelConsumptionPerKm column to tblTransportVehicles';
END
ELSE
BEGIN
    PRINT 'FuelConsumptionPerKm column already exists in tblTransportVehicles';
END
GO

-- 2. Create or update fuel_entries table
IF NOT EXISTS (SELECT * FROM sys.objects WHERE object_id = OBJECT_ID(N'[dbo].[fuel_entries]') AND type in (N'U'))
BEGIN
    CREATE TABLE [dbo].[fuel_entries] (
        [id] INT IDENTITY(1,1) PRIMARY KEY,
        [date] DATE NOT NULL,
        [bus_id] INT NOT NULL,
        [bus_plate] NVARCHAR(50) NULL,
        [route_id] INT NULL,
        [quantity] DECIMAL(10, 2) NOT NULL,
        [cost] DECIMAL(10, 2) NOT NULL,
        [odometer] INT NULL,
        [efficiency] DECIMAL(10, 2) NULL,
        [fuel_type] NVARCHAR(20) NOT NULL DEFAULT 'diesel',
        [station] NVARCHAR(100) NULL,
        [attendant] NVARCHAR(100) NULL,
        [estimated_consumption] DECIMAL(10, 2) NULL,
        [created_at] DATETIME DEFAULT GETDATE(),
        [updated_at] DATETIME DEFAULT GETDATE(),
        CONSTRAINT FK_fuel_entries_vehicle FOREIGN KEY ([bus_id]) 
            REFERENCES [dbo].[tblTransportVehicles]([Id]),
        CONSTRAINT FK_fuel_entries_route FOREIGN KEY ([route_id]) 
            REFERENCES [dbo].[tblTransportRoutes]([Id])
    );
    
    PRINT 'Created fuel_entries table';
END
ELSE
BEGIN
    -- Add missing columns if table exists
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[fuel_entries]') AND name = 'route_id')
    BEGIN
        ALTER TABLE [dbo].[fuel_entries]
        ADD [route_id] INT NULL;
        
        ALTER TABLE [dbo].[fuel_entries]
        ADD CONSTRAINT FK_fuel_entries_route FOREIGN KEY ([route_id]) 
            REFERENCES [dbo].[tblTransportRoutes]([Id]);
        
        PRINT 'Added route_id column to fuel_entries';
    END
    
    IF NOT EXISTS (SELECT * FROM sys.columns WHERE object_id = OBJECT_ID(N'[dbo].[fuel_entries]') AND name = 'estimated_consumption')
    BEGIN
        ALTER TABLE [dbo].[fuel_entries]
        ADD [estimated_consumption] DECIMAL(10, 2) NULL;
        
        PRINT 'Added estimated_consumption column to fuel_entries';
    END
    
    PRINT 'fuel_entries table already exists - updated with missing columns';
END
GO

-- 3. Create indexes for better performance
IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_fuel_entries_bus_id' AND object_id = OBJECT_ID('fuel_entries'))
BEGIN
    CREATE INDEX IX_fuel_entries_bus_id ON [dbo].[fuel_entries]([bus_id]);
    PRINT 'Created index IX_fuel_entries_bus_id';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_fuel_entries_route_id' AND object_id = OBJECT_ID('fuel_entries'))
BEGIN
    CREATE INDEX IX_fuel_entries_route_id ON [dbo].[fuel_entries]([route_id]);
    PRINT 'Created index IX_fuel_entries_route_id';
END
GO

IF NOT EXISTS (SELECT * FROM sys.indexes WHERE name = 'IX_fuel_entries_date' AND object_id = OBJECT_ID('fuel_entries'))
BEGIN
    CREATE INDEX IX_fuel_entries_date ON [dbo].[fuel_entries]([date]);
    PRINT 'Created index IX_fuel_entries_date';
END
GO

-- 4. Create view for route fuel consumption summary
IF EXISTS (SELECT * FROM sys.views WHERE name = 'vw_route_fuel_consumption')
BEGIN
    DROP VIEW [dbo].[vw_route_fuel_consumption];
END
GO

CREATE VIEW [dbo].[vw_route_fuel_consumption] AS
SELECT 
    r.Id AS RouteId,
    rn.RouteName,
    v.VehicleNo,
    v.VehicleName,
    COUNT(f.id) AS TotalEntries,
    SUM(f.quantity) AS TotalFuelConsumed,
    SUM(f.cost) AS TotalCost,
    AVG(f.efficiency) AS AvgEfficiency,
    MAX(f.date) AS LastFuelDate
FROM 
    [dbo].[tblTransportRoutes] r
    LEFT JOIN [dbo].[tblTransportRouteNames] rn ON r.RouteName = rn.Id
    LEFT JOIN [dbo].[tblTransportVehicles] v ON r.VehicleId = v.Id
    LEFT JOIN [dbo].[fuel_entries] f ON f.route_id = r.Id
WHERE 
    r.Status = 1
GROUP BY 
    r.Id, rn.RouteName, v.VehicleNo, v.VehicleName;
GO

PRINT 'Created view vw_route_fuel_consumption';
GO

-- 5. Create view for monthly vehicle fuel consumption
IF EXISTS (SELECT * FROM sys.views WHERE name = 'vw_monthly_vehicle_fuel')
BEGIN
    DROP VIEW [dbo].[vw_monthly_vehicle_fuel];
END
GO

CREATE VIEW [dbo].[vw_monthly_vehicle_fuel] AS
SELECT 
    v.Id AS VehicleId,
    v.VehicleNo,
    v.VehicleName,
    v.FuelConsumptionPerKm,
    YEAR(f.date) AS Year,
    MONTH(f.date) AS Month,
    COUNT(f.id) AS TotalEntries,
    SUM(f.quantity) AS TotalFuelConsumed,
    SUM(f.cost) AS TotalCost,
    AVG(f.efficiency) AS AvgEfficiency,
    MIN(f.date) AS FirstEntry,
    MAX(f.date) AS LastEntry
FROM 
    [dbo].[tblTransportVehicles] v
    LEFT JOIN [dbo].[fuel_entries] f ON f.bus_id = v.Id
WHERE 
    v.Status = 1
GROUP BY 
    v.Id, v.VehicleNo, v.VehicleName, v.FuelConsumptionPerKm, YEAR(f.date), MONTH(f.date);
GO

PRINT 'Created view vw_monthly_vehicle_fuel';
GO

-- 6. Sample data update (optional - update existing vehicles with sample fuel consumption)
-- Uncomment if you want to add sample data
/*
UPDATE [dbo].[tblTransportVehicles]
SET FuelConsumptionPerKm = 0.15
WHERE Capacity BETWEEN 30 AND 40 AND FuelConsumptionPerKm IS NULL;

UPDATE [dbo].[tblTransportVehicles]
SET FuelConsumptionPerKm = 0.12
WHERE Capacity > 40 AND FuelConsumptionPerKm IS NULL;

UPDATE [dbo].[tblTransportVehicles]
SET FuelConsumptionPerKm = 0.18
WHERE Capacity < 30 AND FuelConsumptionPerKm IS NULL;

PRINT 'Updated sample fuel consumption data';
*/

PRINT '';
PRINT '========================================';
PRINT 'Migration completed successfully!';
PRINT '========================================';
PRINT '';
PRINT 'Summary of changes:';
PRINT '1. Added FuelConsumptionPerKm to tblTransportVehicles';
PRINT '2. Created/Updated fuel_entries table';
PRINT '3. Created performance indexes';
PRINT '4. Created vw_route_fuel_consumption view';
PRINT '5. Created vw_monthly_vehicle_fuel view';
PRINT '';
PRINT 'Next steps:';
PRINT '1. Install Dompdf library: composer require dompdf/dompdf';
PRINT '2. Update routes in Config/Routes.php for new API endpoints';
PRINT '3. Test the new functionality';
GO
