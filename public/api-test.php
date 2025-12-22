<?php
header('Content-Type: application/json');

// Simple API test without CodeIgniter framework
$requestUri = $_SERVER['REQUEST_URI'];

if (strpos($requestUri, '/api/dashboard/stats') !== false) {
    // Dashboard stats
    echo json_encode([
        'status' => 'success',
        'data' => [
            'totalRoutes' => 12,
            'activeBuses' => 8,
            'availableDrivers' => 15,
            'fuelConsumption' => 1450
        ],
        'message' => 'Static data - extensions not loaded'
    ]);
} elseif (strpos($requestUri, '/api/dashboard/activities') !== false) {
    // Dashboard activities
    echo json_encode([
        'status' => 'success',
        'data' => [
            [
                'id' => 1,
                'type' => 'route',
                'description' => 'New route "Campus to City Center" created',
                'time' => '2 hours ago',
                'icon' => 'fas fa-route',
                'color' => 'primary'
            ],
            [
                'id' => 2,
                'type' => 'driver',
                'description' => 'Driver Ahmed Khan assigned to Route R-001',
                'time' => '4 hours ago',
                'icon' => 'fas fa-user-tie',
                'color' => 'success'
            ],
            [
                'id' => 3,
                'type' => 'bus',
                'description' => 'Bus UG-2023 maintenance completed',
                'time' => '6 hours ago',
                'icon' => 'fas fa-bus',
                'color' => 'info'
            ]
        ]
    ]);
} elseif (strpos($requestUri, '/api/buses') !== false || strpos($requestUri, '/api/vehicles') !== false) {
    // Vehicles/Buses data
    echo json_encode([
        'status' => 'success',
        'data' => [
            [
                'id' => 1,
                'plateNumber' => 'UG-2024',
                'model' => 'Hino Rosa',
                'capacity' => 35,
                'year' => 2024,
                'status' => 'active',
                'fuelType' => 'diesel',
                'assignedRoute' => 'Campus to City Center',
                'assignedDriver' => 'Ahmed Khan',
                'lastMaintenance' => '2024-10-01',
                'nextMaintenance' => '2024-12-01',
                'mileage' => 45000,
                'fuelEfficiency' => '12 km/L',
                'condition' => 'good'
            ],
            [
                'id' => 2,
                'plateNumber' => 'UG-2023',
                'model' => 'Toyota Coaster',
                'capacity' => 30,
                'year' => 2023,
                'status' => 'active',
                'fuelType' => 'diesel',
                'assignedRoute' => 'Hostel Route',
                'assignedDriver' => 'Muhammad Ali',
                'lastMaintenance' => '2024-09-15',
                'nextMaintenance' => '2024-11-15',
                'mileage' => 38000,
                'fuelEfficiency' => '11 km/L',
                'condition' => 'good'
            ]
        ]
    ]);
} elseif (strpos($requestUri, '/api/routes') !== false) {
    // Routes data
    echo json_encode([
        'status' => 'success',
        'data' => [
            [
                'id' => 1,
                'code' => 'R-001',
                'name' => 'Campus to City Center',
                'description' => 'Main route connecting university campus to city center',
                'stops' => [
                    ['name' => 'Main Gate', 'lat' => 32.1617, 'lng' => 74.1883],
                    ['name' => 'Library', 'lat' => 32.1620, 'lng' => 74.1890],
                    ['name' => 'City Center', 'lat' => 32.1650, 'lng' => 74.1920]
                ],
                'startTime' => '07:00',
                'endTime' => '19:00',
                'assignedBus' => 'UG-2024',
                'assignedDriver' => 'Ahmed Khan',
                'status' => 'active',
                'frequency' => '30 minutes',
                'distance' => '15.2 km'
            ],
            [
                'id' => 2,
                'code' => 'R-002',
                'name' => 'Hostel Route',
                'description' => 'Route serving student hostels',
                'stops' => [
                    ['name' => 'Boys Hostel', 'lat' => 32.1600, 'lng' => 74.1870],
                    ['name' => 'Girls Hostel', 'lat' => 32.1610, 'lng' => 74.1875],
                    ['name' => 'Academic Block', 'lat' => 32.1625, 'lng' => 74.1885]
                ],
                'startTime' => '06:30',
                'endTime' => '20:00',
                'assignedBus' => 'UG-2023',
                'assignedDriver' => 'Muhammad Ali',
                'status' => 'active',
                'frequency' => '20 minutes',
                'distance' => '8.5 km'
            ]
        ]
    ]);
} else {
    echo json_encode([
        'status' => 'error',
        'message' => 'API endpoint not found'
    ]);
}
?>
