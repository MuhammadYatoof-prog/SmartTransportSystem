<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class TransportSystemSeeder extends Seeder
{
    public function run()
    {
        // Seed Routes
        $routeData = [
            [
                'code' => 'R-001',
                'name' => 'Campus to City Center',
                'description' => 'Main route connecting university campus to city center',
                'stops' => json_encode([
                    ['name' => 'Main Gate', 'lat' => 32.1617, 'lng' => 74.1883],
                    ['name' => 'Library', 'lat' => 32.1627, 'lng' => 74.1893],
                    ['name' => 'Cafeteria', 'lat' => 32.1637, 'lng' => 74.1903],
                    ['name' => 'Admin Block', 'lat' => 32.1647, 'lng' => 74.1913],
                    ['name' => 'City Center', 'lat' => 32.1657, 'lng' => 74.1923]
                ]),
                'start_time' => '07:00:00',
                'end_time' => '19:00:00',
                'assigned_bus' => 'UG-2023',
                'assigned_driver' => 'Ahmed Khan',
                'status' => 'active',
                'frequency' => '30 minutes',
                'distance' => '15.5 km',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'code' => 'R-002',
                'name' => 'Hostel Shuttle',
                'description' => 'Shuttle service between hostels and academic blocks',
                'stops' => json_encode([
                    ['name' => 'Boys Hostel', 'lat' => 32.1607, 'lng' => 74.1873],
                    ['name' => 'Girls Hostel', 'lat' => 32.1617, 'lng' => 74.1883],
                    ['name' => 'Engineering Block', 'lat' => 32.1627, 'lng' => 74.1893],
                    ['name' => 'Science Block', 'lat' => 32.1637, 'lng' => 74.1903]
                ]),
                'start_time' => '06:30:00',
                'end_time' => '22:00:00',
                'assigned_bus' => 'UG-2022',
                'assigned_driver' => 'Muhammad Ali',
                'status' => 'active',
                'frequency' => '15 minutes',
                'distance' => '8.2 km',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('routes')->insertBatch($routeData);

        // Seed Drivers
        $driverData = [
            [
                'driver_id' => 'D-001',
                'name' => 'Ahmed Khan',
                'cnic' => '12345-6789012-3',
                'license_no' => 'LIC-001-2023',
                'license_expiry' => '2025-12-31',
                'phone' => '+92-300-1234567',
                'email' => 'ahmed.khan@transport.ug.edu.pk',
                'address' => 'House 123, Street 5, Gujrat',
                'status' => 'on_duty',
                'assigned_bus' => 'UG-2023',
                'assigned_route' => 'R-001',
                'experience' => '8 years',
                'rating' => 4.8,
                'total_trips' => 1250,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'driver_id' => 'D-002',
                'name' => 'Muhammad Ali',
                'cnic' => '12345-6789012-4',
                'license_no' => 'LIC-002-2023',
                'license_expiry' => '2025-08-15',
                'phone' => '+92-301-2345678',
                'email' => 'muhammad.ali@transport.ug.edu.pk',
                'address' => 'House 456, Street 8, Gujrat',
                'status' => 'on_duty',
                'assigned_bus' => 'UG-2022',
                'assigned_route' => 'R-002',
                'experience' => '5 years',
                'rating' => 4.6,
                'total_trips' => 890,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('drivers')->insertBatch($driverData);

        // Seed Buses
        $busData = [
            [
                'plate_number' => 'UG-2023',
                'model' => 'Hino Rosa',
                'capacity' => 35,
                'year' => 2023,
                'status' => 'active',
                'fuel_type' => 'diesel',
                'assigned_route' => 'R-001',
                'assigned_driver' => 'Ahmed Khan',
                'last_maintenance' => '2024-10-01',
                'next_maintenance' => '2024-12-01',
                'mileage' => 25000,
                'fuel_efficiency' => '12 km/L',
                'condition' => 'excellent',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'plate_number' => 'UG-2022',
                'model' => 'Toyota Coaster',
                'capacity' => 30,
                'year' => 2022,
                'status' => 'active',
                'fuel_type' => 'diesel',
                'assigned_route' => 'R-002',
                'assigned_driver' => 'Muhammad Ali',
                'last_maintenance' => '2024-09-15',
                'next_maintenance' => '2024-11-15',
                'mileage' => 45000,
                'fuel_efficiency' => '10 km/L',
                'condition' => 'good',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('buses')->insertBatch($busData);

        // Seed Fuel Entries
        $fuelData = [
            [
                'date' => '2024-10-20',
                'bus_id' => 1,
                'bus_plate' => 'UG-2023',
                'quantity' => 45.5,
                'cost' => 6825.00,
                'odometer' => 25150,
                'efficiency' => 11.8,
                'fuel_type' => 'diesel',
                'station' => 'PSO Main Station',
                'attendant' => 'Ali Hassan',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ],
            [
                'date' => '2024-10-19',
                'bus_id' => 2,
                'bus_plate' => 'UG-2022',
                'quantity' => 38.2,
                'cost' => 5730.00,
                'odometer' => 45280,
                'efficiency' => 10.2,
                'fuel_type' => 'diesel',
                'station' => 'Shell Station',
                'attendant' => 'Ahmad Khan',
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ]
        ];

        $this->db->table('fuel_entries')->insertBatch($fuelData);
    }
}
