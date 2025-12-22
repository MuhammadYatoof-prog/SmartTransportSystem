<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'TransportController::index');

// Test routes (can be removed in production)
$routes->get('test', function() {
    return 'CodeIgniter is working!';
});
$routes->get('transport-test', 'TransportController::test');

// Transport System Routes
$routes->group('transport', function($routes) {
    $routes->get('/', 'TransportController::dashboard');
    $routes->get('dashboard', 'TransportController::dashboard');
    $routes->get('routes', 'TransportController::routes');
    $routes->get('drivers', 'TransportController::drivers');
    $routes->get('buses', 'TransportController::buses');
    $routes->get('fuel', 'TransportController::fuel');
    $routes->get('live-map', 'TransportController::liveMap');
});

// API Routes for AJAX calls
$routes->group('api', function($routes) {
    // Transport Routes API
    $routes->resource('routes', ['controller' => 'Api\RouteApiController']);
    $routes->get('routes/statistics', 'Api\RouteApiController::statistics');
    
    // Vehicles API (mapped as buses for frontend compatibility)
    $routes->resource('buses', ['controller' => 'Api\VehicleApiController']);
    $routes->resource('vehicles', ['controller' => 'Api\VehicleApiController']);
    $routes->get('vehicles/statistics', 'Api\VehicleApiController::statistics');
    $routes->get('vehicles/available', 'Api\VehicleApiController::available');
    
    // Stations API
    $routes->resource('stations', ['controller' => 'Api\StationApiController']);
    
    // Time Slots API
    $routes->resource('timeslots', ['controller' => 'Api\TimeSlotApiController']);
    
    // Zones API
    $routes->resource('zones', ['controller' => 'Api\ZoneApiController']);
    
    // Dashboard API
    $routes->get('dashboard/stats', 'Api\DashboardApiController::getStats');
    $routes->get('dashboard/activities', 'Api\DashboardApiController::getActivities');

    // Diagnostic
    $routes->get('db-status', 'Api\DbStatusController::index');
    
    // Legacy/Future APIs
    $routes->resource('drivers', ['controller' => 'Api\DriverApiController']);
    $routes->resource('fuel', ['controller' => 'Api\FuelApiController']);
});

// Legacy route
$routes->get('home', 'Home::index');
