# Transport Management System - Enhancement Documentation

## Overview
This document describes the enhancements made to the University of Gujrat Transport Management System, including fuel consumption tracking, route management with PDF reports, and automated fuel estimation.

## New Features

### 1. **Fuel Consumption Per Kilometer Tracking**
- Added `FuelConsumptionPerKm` field to vehicle/bus records
- Allows tracking of each vehicle's fuel efficiency
- Used for automated fuel consumption estimation

### 2. **Route-Based Fuel Management**
- Link fuel entries to specific routes
- Track fuel consumption per route
- Estimate fuel requirements based on route distance and vehicle consumption

### 3. **PDF Report Generation**
- **Route Reports**: Generate detailed PDF reports for routes including:
  - Route information (code, name, description)
  - Vehicle and driver details
  - Station list with distances between stations
  - Total route distance calculated from GPS coordinates
  - Transport Officer and Administrator signature sections
  
- **Monthly Fuel Reports**: Generate monthly consumption reports per vehicle including:
  - Total fuel consumed
  - Total cost
  - Average efficiency
  - Number of entries

### 4. **Automated Fuel Estimation**
- Calculate route distances using Haversine formula from station coordinates
- Estimate fuel consumption: `Distance × Vehicle Consumption Per KM`
- Display estimation before adding fuel entries

### 5. **Monthly Fuel Consumption Reports**
- Generate reports for specific vehicles and months
- Track fuel usage trends
- Export to PDF format

## Database Changes

### Modified Tables

#### `tblTransportVehicles`
```sql
ALTER TABLE tblTransportVehicles
ADD FuelConsumptionPerKm DECIMAL(10, 4) NULL;
```

#### `fuel_entries` (New/Updated)
```sql
CREATE TABLE fuel_entries (
    id INT IDENTITY(1,1) PRIMARY KEY,
    date DATE NOT NULL,
    bus_id INT NOT NULL,
    bus_plate NVARCHAR(50) NULL,
    route_id INT NULL,
    quantity DECIMAL(10, 2) NOT NULL,
    cost DECIMAL(10, 2) NOT NULL,
    odometer INT NULL,
    efficiency DECIMAL(10, 2) NULL,
    fuel_type NVARCHAR(20) NOT NULL DEFAULT 'diesel',
    station NVARCHAR(100) NULL,
    attendant NVARCHAR(100) NULL,
    estimated_consumption DECIMAL(10, 2) NULL,
    created_at DATETIME DEFAULT GETDATE(),
    updated_at DATETIME DEFAULT GETDATE()
);
```

### New Views

#### `vw_route_fuel_consumption`
Provides summary of fuel consumption per route

#### `vw_monthly_vehicle_fuel`
Provides monthly fuel consumption summary per vehicle

## Installation Steps

### 1. Database Migration
Run the migration script:
```bash
sqlcmd -S your_server -d UOGIS -i database_migration.sql
```

Or execute the SQL file in SQL Server Management Studio.

### 2. Install Dompdf Library
Navigate to your project root and run:
```bash
composer require dompdf/dompdf
```

### 3. Update Routes Configuration
Add the following routes to `app/Config/Routes.php`:

```php
// Fuel API Routes
$routes->group('api/fuel', ['namespace' => 'App\Controllers\Api'], function($routes) {
    $routes->get('estimate', 'FuelApiController::estimate');
    $routes->get('monthly-report/(:num)', 'FuelApiController::monthlyReport/$1');
    $routes->get('route-consumption/(:num)', 'FuelApiController::routeConsumption/$1');
});

// Route PDF Generation
$routes->get('api/routes/pdf/(:num)', 'Api\RouteApiController::generatePDF/$1');
```

### 4. Verify File Permissions
Ensure the following directories are writable:
- `writable/cache/`
- `writable/logs/`

## API Endpoints

### Fuel Management

#### Estimate Fuel Consumption
```
GET /api/fuel/estimate?route_id={route_id}&bus_id={bus_id}
```
**Response:**
```json
{
    "status": "success",
    "data": {
        "route_distance_km": 45.23,
        "vehicle_consumption_per_km": 0.15,
        "estimated_fuel_liters": 6.78
    }
}
```

#### Monthly Fuel Report
```
GET /api/fuel/monthly-report/{bus_id}?year=2024&month=12
```
**Response:**
```json
{
    "status": "success",
    "data": {
        "total_quantity": 450.50,
        "total_cost": 67500.00,
        "avg_efficiency": 12.5,
        "total_entries": 15
    }
}
```

#### Route Fuel Consumption
```
GET /api/fuel/route-consumption/{route_id}?start_date=2024-01-01&end_date=2024-12-31
```

### Route Management

#### Generate Route PDF
```
GET /api/routes/pdf/{route_id}
```
Returns a PDF document with route details.

### Vehicle Management

#### Create/Update Vehicle with Fuel Consumption
```
POST /api/vehicles
```
**Request Body:**
```json
{
    "plateNumber": "UG-2024",
    "model": "Hino Rosa",
    "capacity": 35,
    "fuel_consumption_per_km": 0.15,
    "driver_code": "DRV001",
    "status": "active"
}
```

## User Interface Updates

### 1. Bus Management View
- Added "Fuel Consumption (L/km)" column to bus table
- Added fuel consumption input field in add/edit bus form
- Field accepts decimal values (e.g., 0.15 for 150ml per km)

### 2. Fuel Management View
- Added route selection dropdown
- Real-time fuel estimation display when route and bus are selected
- Monthly report generation button
- Fuel estimation calculator button

### 3. Route Management View
- Added "Report" column with PDF generation button
- PDF button in route details modal
- Generates comprehensive route report with station distances

## Usage Guide

### Adding a Bus with Fuel Consumption
1. Go to Bus Management
2. Click "Add New Bus"
3. Fill in bus details
4. Enter fuel consumption per km (e.g., 0.15 for 15%)
5. Save

### Recording Fuel Entry with Route
1. Go to Fuel Management
2. Click "Add Fuel Entry"
3. Select Bus
4. Select Route (optional - shows estimation)
5. View estimated fuel consumption
6. Enter actual quantity and cost
7. Save

### Generating Route PDF Report
1. Go to Route Management
2. Click on a route to view details
3. Click "Generate PDF Report" button
4. PDF opens in new tab/downloads

### Generating Monthly Fuel Report
1. Go to Fuel Management
2. Click "Monthly Report" button
3. Select vehicle
4. Select month and year
5. Click "Generate PDF"

## Calculation Methods

### Distance Calculation
Uses Haversine formula to calculate distance between GPS coordinates:
```
a = sin²(Δlat/2) + cos(lat1) × cos(lat2) × sin²(Δlon/2)
c = 2 × atan2(√a, √(1−a))
distance = R × c
```
Where R = 6371 km (Earth's radius)

### Fuel Estimation
```
Estimated Fuel = Route Distance (km) × Vehicle Consumption (L/km)
```

## PDF Report Features

### Route Report Includes:
- University letterhead
- Route code and name
- Route description
- Vehicle details (plate number, model, capacity, driver)
- Total route distance
- Station list with:
  - Station name
  - GPS coordinates
  - Distance from previous station
- Transport Officer signature
- Administrator signature
- Generation timestamp

### Monthly Fuel Report Includes:
- University letterhead
- Vehicle information
- Month and year
- Total fuel consumed
- Total cost
- Average efficiency
- Number of fuel entries
- Signature sections

## Troubleshooting

### PDF Generation Issues
**Error:** "Undefined type 'Dompdf\Dompdf'"
**Solution:** Run `composer require dompdf/dompdf`

**Error:** "Failed to generate PDF"
**Solution:** Check write permissions on `writable/` directory

### Database Issues
**Error:** "Column 'FuelConsumptionPerKm' does not exist"
**Solution:** Run the database migration script

**Error:** "Table 'fuel_entries' does not exist"
**Solution:** Run the database migration script

### Fuel Estimation Not Working
**Issue:** Estimation shows 0 or null
**Solution:** 
1. Ensure vehicle has `FuelConsumptionPerKm` value set
2. Ensure route has stations with valid GPS coordinates
3. Check that stations are properly linked to route

## Security Considerations

1. **API Authentication**: Ensure API endpoints are protected with proper authentication
2. **Input Validation**: All inputs are validated on server-side
3. **SQL Injection**: Using parameterized queries throughout
4. **File Permissions**: PDF generation requires write access to temp directory

## Performance Optimization

1. **Database Indexes**: Created on frequently queried columns
2. **Views**: Pre-calculated aggregations for reports
3. **Caching**: Consider implementing caching for route calculations

## Future Enhancements

Potential improvements:
1. Real-time GPS tracking integration
2. Fuel price fluctuation tracking
3. Maintenance scheduling based on fuel consumption
4. Driver performance analytics
5. Route optimization suggestions
6. Mobile app integration
7. Email notifications for reports
8. Automated report scheduling

## Support

For issues or questions:
1. Check the logs in `writable/logs/`
2. Verify database connection
3. Ensure all dependencies are installed
4. Check API responses for error messages

## Version History

### Version 1.0 (December 2024)
- Initial implementation of fuel consumption tracking
- PDF report generation for routes
- Monthly fuel consumption reports
- Automated fuel estimation
- Route distance calculation

## Credits

Developed for University of Gujrat Transport Management System
