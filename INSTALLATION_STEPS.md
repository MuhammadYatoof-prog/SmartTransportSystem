# Installation Steps for Transport Management System Enhancements

## Prerequisites
- PHP 7.4 or higher
- SQL Server 2016 or higher
- Composer installed
- CodeIgniter 4 project already set up

## Step-by-Step Installation

### Step 1: Install Dompdf Library
Open command prompt in your project root directory and run:
```bash
cd c:\xampp\htdocs\code
composer require dompdf/dompdf
```

This will install the PDF generation library required for route and fuel reports.

### Step 2: Run Database Migration
1. Open SQL Server Management Studio
2. Connect to your database server
3. Open the file `database_migration.sql`
4. Execute the script

Alternatively, use sqlcmd:
```bash
sqlcmd -S your_server_name -d UOGIS -i database_migration.sql
```

### Step 3: Update Routes Configuration
Add the following to `app/Config/Routes.php` in the appropriate section:

```php
// Fuel Management API Routes
$routes->group('api/fuel', ['namespace' => 'App\Controllers\Api'], function($routes) {
    $routes->get('/', 'FuelApiController::index');
    $routes->get('show/(:num)', 'FuelApiController::show/$1');
    $routes->post('create', 'FuelApiController::create');
    $routes->put('update/(:num)', 'FuelApiController::update/$1');
    $routes->delete('delete/(:num)', 'FuelApiController::delete/$1');
    $routes->get('estimate', 'FuelApiController::estimate');
    $routes->get('monthly-report/(:num)', 'FuelApiController::monthlyReport/$1');
    $routes->get('route-consumption/(:num)', 'FuelApiController::routeConsumption/$1');
});

// Route PDF Generation
$routes->get('api/routes/pdf/(:num)', 'Api\RouteApiController::generatePDF/$1');
```

### Step 4: Verify File Permissions
Ensure these directories have write permissions:
```
writable/cache/
writable/logs/
writable/session/
```

On Windows (XAMPP):
- Right-click folder → Properties → Security
- Give "Users" group Full Control

### Step 5: Clear Cache
```bash
php spark cache:clear
```

### Step 6: Test the Installation

#### Test 1: Check if Dompdf is installed
Create a test file `test_pdf.php` in your project root:
```php
<?php
require 'vendor/autoload.php';
use Dompdf\Dompdf;

$dompdf = new Dompdf();
$dompdf->loadHtml('<h1>Test PDF</h1>');
$dompdf->render();
echo "Dompdf is working!";
```

Run: `php test_pdf.php`

#### Test 2: Check Database Migration
Run this query in SQL Server:
```sql
SELECT COLUMN_NAME 
FROM INFORMATION_SCHEMA.COLUMNS 
WHERE TABLE_NAME = 'tblTransportVehicles' 
AND COLUMN_NAME = 'FuelConsumptionPerKm';
```

Should return one row if migration was successful.

#### Test 3: Test API Endpoints
Use Postman or browser to test:
```
GET http://localhost/code/api/vehicles
GET http://localhost/code/api/fuel
```

### Step 7: Add Sample Data (Optional)
Run this SQL to add sample fuel consumption data:
```sql
UPDATE tblTransportVehicles
SET FuelConsumptionPerKm = 0.15
WHERE Capacity BETWEEN 30 AND 40;

UPDATE tblTransportVehicles
SET FuelConsumptionPerKm = 0.12
WHERE Capacity > 40;

UPDATE tblTransportVehicles
SET FuelConsumptionPerKm = 0.18
WHERE Capacity < 30;
```

## Verification Checklist

- [ ] Dompdf library installed (check vendor/dompdf folder exists)
- [ ] Database migration completed successfully
- [ ] FuelConsumptionPerKm column exists in tblTransportVehicles
- [ ] fuel_entries table created
- [ ] Routes configuration updated
- [ ] File permissions set correctly
- [ ] API endpoints responding
- [ ] Can access bus management page
- [ ] Can access fuel management page
- [ ] Can access route management page

## Common Issues and Solutions

### Issue 1: "Class 'Dompdf\Dompdf' not found"
**Solution:** Run `composer require dompdf/dompdf` and ensure vendor/autoload.php is included in your index.php

### Issue 2: "Column 'FuelConsumptionPerKm' does not exist"
**Solution:** Run the database migration script again

### Issue 3: "Permission denied" when generating PDF
**Solution:** 
```bash
# On Windows
icacls writable /grant Users:F /T

# Or set permissions via File Explorer
```

### Issue 4: "Route not found" for new API endpoints
**Solution:** 
1. Clear route cache: `php spark cache:clear`
2. Verify Routes.php has been updated
3. Restart Apache/web server

### Issue 5: API returns 500 error
**Solution:**
1. Check `writable/logs/log-YYYY-MM-DD.php` for errors
2. Enable debugging in `.env`: `CI_ENVIRONMENT = development`
3. Check database connection

## Testing the Features

### Test Fuel Consumption Tracking
1. Go to Bus Management
2. Add/Edit a bus
3. Enter fuel consumption per km (e.g., 0.15)
4. Save and verify it appears in the table

### Test Fuel Estimation
1. Go to Fuel Management
2. Click "Add Fuel Entry"
3. Select a bus with fuel consumption data
4. Select a route with stations
5. Verify estimation appears

### Test PDF Generation
1. Go to Route Management
2. Click on any route
3. Click "Generate PDF Report"
4. PDF should open/download

### Test Monthly Report
1. Go to Fuel Management
2. Click "Monthly Report"
3. Select bus, month, and year
4. Click "Generate PDF"
5. PDF should be generated

## Next Steps After Installation

1. **Add Fuel Consumption Data**: Update all vehicles with their fuel consumption rates
2. **Train Users**: Show staff how to use new features
3. **Test with Real Data**: Add actual fuel entries and generate reports
4. **Monitor Performance**: Check logs for any errors
5. **Backup Database**: Create backup before going live

## Support

If you encounter issues:
1. Check `writable/logs/` for error messages
2. Verify all installation steps were completed
3. Test each component individually
4. Check database connection settings in `.env` or `app/Config/Database.php`

## Rollback Instructions

If you need to rollback the changes:

```sql
-- Remove new column
ALTER TABLE tblTransportVehicles DROP COLUMN FuelConsumptionPerKm;

-- Drop new table
DROP TABLE fuel_entries;

-- Drop views
DROP VIEW vw_route_fuel_consumption;
DROP VIEW vw_monthly_vehicle_fuel;
```

Then remove the new files:
- `app/Libraries/PdfGenerator.php`
- Remove Dompdf: `composer remove dompdf/dompdf`

## Production Deployment

Before deploying to production:
1. Set `CI_ENVIRONMENT = production` in `.env`
2. Disable error display
3. Test all features thoroughly
4. Create database backup
5. Document any custom configurations
6. Set up monitoring/logging
7. Train end users

## Maintenance

Regular maintenance tasks:
1. Monitor fuel entry data quality
2. Review generated reports for accuracy
3. Update fuel consumption rates as needed
4. Archive old fuel entries (older than 2 years)
5. Monitor PDF generation performance
6. Check disk space for PDF storage

---

**Installation Date:** _______________
**Installed By:** _______________
**Verified By:** _______________
