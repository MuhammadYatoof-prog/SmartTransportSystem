# Smart Transport System

Smart Transport System is a CodeIgniter 4 application that powers an admin dashboard for managing university transport operations—routes, buses, drivers, fuel logs, and live tracking—backed by a Microsoft SQL Server database.

## Tech Stack

- PHP 8.1 + CodeIgniter 4 for MVC controllers, REST APIs, and dependency wiring  
- SQL Server (`sqlsrv` driver) for operational data (`app/Config/Database.php`)  
- Bootstrap 5, Font Awesome, custom CSS for UI styling (`public/assets/css/style.css`)  
- jQuery + vanilla JS for dashboard logic (`public/assets/js/app.js`)  
- Leaflet + OpenStreetMap tiles for live maps (`public/assets/js/map.js`)  
- Composer for PHP dependency management  

## Getting Started

1. **Clone & Install**
   ```bash
   git clone <repo-url>
   cd code
   composer install
   ```
2. **Set Environment**
   ```bash
   cp env .env
   php spark key:generate
   ```
3. **Configure Base URL**
   Update `app/Config/App.php` or `.env`:
   ```
   app.baseURL = 'http://localhost/code/public/'
   ```
4. **Configure Database (SQL Server)**
   In `.env`:
   ```
   database.default.hostname = <server>
   database.default.username = <user>
   database.default.password = <pass>
   database.default.database = UOGIS
   database.default.DBDriver  = SQLSRV
   database.default.port      = 42233
   ```
5. **Migrate / Seed (optional)**
   ```bash
   php spark migrate
   php spark db:seed TransportSystemSeeder
   ```
6. **Serve**
   Point Apache/Nginx to `public/` or run `php spark serve`.

## Project Structure

```
app/
├── Controllers/            # Web + API controllers
├── Models/                 # Transport domain models
├── Views/                  # Blade-like templates
├── Config/                 # CI4 configuration
├── Database/               # Migrations & seeds
public/
├── assets/css/style.css    # Custom theme
├── assets/js/app.js        # Admin panel SPA logic
├── assets/js/data.js       # Local data helpers
├── assets/js/map.js        # Leaflet live map
└── index.php               # Front controller
system/                     # CodeIgniter core
```

## Key Features

- Dashboard cards with live KPIs and activity feed  
- CRUD screens for routes, buses, drivers, and fuel records  
- REST endpoints under `app/Controllers/Api/*` for mobile integration  
- Leaflet-powered live map showing route geometry, stops, and simulated tracking  
- Local `dataManager` fallback when APIs are offline  

## Running Tests

```bash
php spark test                 # All tests
phpunit --filter RouteApiTest  # Example filtered run
```

## Deployment Notes

- Ensure PHP extensions `intl`, `mbstring`, `sqlsrv`, `curl`, `json` are enabled  
- Configure a writable `writable/` directory for cache, logs, and sessions  
- Set production flags: `CI_ENVIRONMENT = production`, disable `app.debugToolbar`  

## Contributors

- Zohaib Suleman (22011598-011)  
- Muhammad Yatoof (22011598-039)  
- Hassan Tanveer (22011598-033)  

Department of Software Engineering, University of Gujrat — October 2024.  "# transportweb" 
