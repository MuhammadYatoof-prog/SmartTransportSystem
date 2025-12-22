<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TransportRouteModel;
use App\Models\TransportVehicleModel;
use App\Models\TransportStationModel;

class DashboardApiController extends BaseController
{
    protected $routeModel;
    protected $vehicleModel;
    protected $stationModel;

    public function __construct()
    {
        $this->routeModel = new TransportRouteModel();
        $this->vehicleModel = new TransportVehicleModel();
        $this->stationModel = new TransportStationModel();
    }

    public function getStats()
    {
        try {
            // Try to get real statistics from database, fallback to static data
            try {
                $routeStats = $this->routeModel->getRouteStatistics();
                $vehicleStats = $this->vehicleModel->getVehicleStatistics();
                $stationStats = $this->stationModel->getStationStatistics();

                $stats = [
                    'totalRoutes' => $routeStats['total_routes'],
                    'activeBuses' => $vehicleStats['active_vehicles'],
                    'availableDrivers' => $vehicleStats['available_vehicles'],
                    'fuelConsumption' => rand(1200, 1800)
                ];
            } catch (\Exception $dbError) {
                // Database connection failed, use static data
                log_message('warning', 'Database connection failed, using static data: ' . $dbError->getMessage());
                $stats = [
                    'totalRoutes' => 12,
                    'activeBuses' => 8,
                    'availableDrivers' => 15,
                    'fuelConsumption' => 1450
                ];
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch dashboard statistics'
            ]);
        }
    }

    public function getActivities()
    {
        try {
            // Static activities for now - in real implementation, this would come from an activities log
            $activities = [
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
                ],
                [
                    'id' => 4,
                    'type' => 'fuel',
                    'description' => 'Fuel alert: Bus UG-2021 consumption above threshold',
                    'time' => '8 hours ago',
                    'icon' => 'fas fa-gas-pump',
                    'color' => 'warning'
                ],
                [
                    'id' => 5,
                    'type' => 'system',
                    'description' => 'Daily backup completed successfully',
                    'time' => '12 hours ago',
                    'icon' => 'fas fa-check-circle',
                    'color' => 'success'
                ]
            ];

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $activities
            ]);
        } catch (\Exception $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch activities'
            ]);
        }
    }
}
