-- Create fuel_entries table in UOGIS database
-- SQL Server compatible script

USE [UOGIS]
GO

-- Drop table if it exists (for clean recreation)
IF OBJECT_ID('[dbo].[fuel_entries]', 'U') IS NOT NULL
    DROP TABLE [dbo].[fuel_entries]
GO

-- Create fuel_entries table
CREATE TABLE [dbo].[fuel_entries] (
    [id] INT PRIMARY KEY IDENTITY(1,1),
    [date] DATE NOT NULL,
    [bus_id] INT NOT NULL,
    [bus_plate] VARCHAR(20) NULL,
    [quantity] DECIMAL(8,2) NOT NULL,
    [cost] DECIMAL(10,2) NOT NULL,
    [odometer] INT NULL,
    [efficiency] DECIMAL(5,2) NULL,
    [fuel_type] VARCHAR(20) DEFAULT 'diesel',
    [station] VARCHAR(255) NULL,
    [attendant] VARCHAR(255) NULL,
    [route_id] INT NULL,
    [estimated_consumption] DECIMAL(8,2) NULL,
    [created_at] DATETIME NULL,
    [updated_at] DATETIME NULL
);
GO

-- Create indexes for better performance
CREATE INDEX [idx_fuel_entries_bus_id] ON [dbo].[fuel_entries]([bus_id]);
CREATE INDEX [idx_fuel_entries_date] ON [dbo].[fuel_entries]([date]);
GO

-- Add foreign key constraint if tblTransportVehicles exists
IF OBJECT_ID('[dbo].[tblTransportVehicles]', 'U') IS NOT NULL
BEGIN
    ALTER TABLE [dbo].[fuel_entries] 
    ADD CONSTRAINT [FK_fuel_entries_bus_id] 
    FOREIGN KEY ([bus_id]) REFERENCES [dbo].[tblTransportVehicles]([Id]) 
    ON DELETE CASCADE;
    PRINT 'Foreign key constraint added to tblTransportVehicles'
END
ELSE
BEGIN
    PRINT 'tblTransportVehicles table not found - skipping foreign key constraint'
END
GO

-- Insert sample data for testing
INSERT INTO [dbo].[fuel_entries] (
    [date], [bus_id], [bus_plate], [quantity], [cost], [odometer], 
    [fuel_type], [station], [attendant], [created_at]
) VALUES 
    (GETDATE(), 1, 'UG-2021', 45.50, 4500.00, 15250, 'diesel', 'Main Station', 'Ahmed Khan', GETDATE()),
    (DATEADD(day, -2, GETDATE()), 2, 'UG-2022', 38.75, 3875.00, 12450, 'diesel', 'City Pump', 'Mohammed Ali', GETDATE()),
    (DATEADD(day, -5, GETDATE()), 1, 'UG-2021', 42.00, 4200.00, 10800, 'diesel', 'Highway Station', 'Sara Ahmed', GETDATE());
GO

PRINT 'Fuel entries table created successfully in UOGIS database!'
PRINT 'Sample data inserted for testing.'
PRINT 'Table is ready for fuel management system.'
