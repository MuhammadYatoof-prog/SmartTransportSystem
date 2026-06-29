-- Add fuel-related columns to existing table [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ]

-- First, add a type column to distinguish between existing data and fuel data
ALTER TABLE [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ] 
ADD [type] VARCHAR(20) NULL DEFAULT 'existing';

-- Add fuel-specific columns
ALTER TABLE [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ] 
ADD [fuel_date] DATE NULL,
    [fuel_quantity] DECIMAL(8,2) NULL,
    [fuel_cost] DECIMAL(10,2) NULL,
    [fuel_odometer] INT NULL,
    [fuel_efficiency] DECIMAL(5,2) NULL,
    [fuel_type] VARCHAR(20) NULL DEFAULT 'diesel',
    [fuel_station] VARCHAR(255) NULL,
    [fuel_attendant] VARCHAR(255) NULL,
    [fuel_route_id] INT NULL,
    [fuel_estimated_consumption] DECIMAL(8,2) NULL,
    [fuel_created_at] DATETIME NULL,
    [fuel_updated_at] DATETIME NULL;

-- Create indexes for fuel data
CREATE INDEX idx_tbl_fuel_type ON [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ]([type]);
CREATE INDEX idx_tbl_fuel_date ON [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ]([fuel_date]) WHERE [type] = 'fuel';
CREATE INDEX idx_tbl_fuel_bus_id ON [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ]([bus_id]) WHERE [type] = 'fuel';

-- Update existing records to have type = 'existing'
UPDATE [dbo].[tblZZZZZZZZZZZZZZZZZZZZZ] 
SET [type] = 'existing' 
WHERE [type] IS NULL;

PRINT 'Fuel columns added successfully to existing table!';
PRINT 'Existing data is marked as type = existing';
PRINT 'New fuel entries will use type = fuel';
