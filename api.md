# Transport Management System - API Endpoints

## Database Table Names
- **Driver Table**: `drivers`
- **Vehicles Table**: `tblTransportVehicles`
- **Routes Table**: `tblTransportRoutes`
- **Route Names Table**: `tblTransportRouteNames`
- **Stations Table**: `tblTransportStations`
- **Route Data Table**: `tblTransportRouteData`
- **Time Slots Table**: `tblTransportTimeSlots`
- **Zones Table**: `tblTransportZones`
- **Fuel Entries Table**: `fuel_entries`

---

## API Endpoints

### Routes API
- GET    http://localhost/code/public/api/routes
- GET    http://localhost/code/public/api/routes/{id}
- POST   http://localhost/code/public/api/routes
- PUT    http://localhost/code/public/api/routes/{id}
- DELETE http://localhost/code/public/api/routes/{id}
- GET    http://localhost/code/public/api/routes/statistics

### Vehicles/Buses API
- GET    http://localhost/code/public/api/vehicles
- GET    http://localhost/code/public/api/vehicles/{id}
- POST   http://localhost/code/public/api/vehicles
- PUT    http://localhost/code/public/api/vehicles/{id}
- DELETE http://localhost/code/public/api/vehicles/{id}
- GET    http://localhost/code/public/api/vehicles/statistics
- GET    http://localhost/code/public/api/vehicles/available
- GET    http://localhost/code/public/api/buses (alias)

### Drivers API
- GET    http://localhost/code/public/api/drivers
- GET    http://localhost/code/public/api/drivers/{id}
- POST   http://localhost/code/public/api/drivers
- PUT    http://localhost/code/public/api/drivers/{id}
- DELETE http://localhost/code/public/api/drivers/{id}
- GET    http://localhost/code/public/api/drivers/available

### Stations API
- GET    http://localhost/code/public/api/stations
- GET    http://localhost/code/public/api/stations/{id}
- POST   http://localhost/code/public/api/stations
- PUT    http://localhost/code/public/api/stations/{id}
- DELETE http://localhost/code/public/api/stations/{id}

### Time Slots API
- GET    http://localhost/code/public/api/timeslots
- GET    http://localhost/code/public/api/timeslots/{id}
- POST   http://localhost/code/public/api/timeslots
- PUT    http://localhost/code/public/api/timeslots/{id}
- DELETE http://localhost/code/public/api/timeslots/{id}

### Zones API
- GET    http://localhost/code/public/api/zones
- GET    http://localhost/code/public/api/zones/{id}
- POST   http://localhost/code/public/api/zones
- PUT    http://localhost/code/public/api/zones/{id}
- DELETE http://localhost/code/public/api/zones/{id}

### Fuel API
- GET    http://localhost/code/public/api/fuel
- GET    http://localhost/code/public/api/fuel/{id}
- POST   http://localhost/code/public/api/fuel
- PUT    http://localhost/code/public/api/fuel/{id}
- DELETE http://localhost/code/public/api/fuel/{id}
- GET    http://localhost/code/public/api/fuel/estimate?route_id={id}&bus_id={id}
- GET    http://localhost/code/public/api/fuel/monthly-report/{bus_id}?year={year}&month={month}
- GET    http://localhost/code/public/api/fuel/route-consumption/{route_id}

### Dashboard API
- GET    http://localhost/code/public/api/dashboard/stats
- GET    http://localhost/code/public/api/dashboard/activities

### Diagnostic API
- GET    http://localhost/code/public/api/db-status