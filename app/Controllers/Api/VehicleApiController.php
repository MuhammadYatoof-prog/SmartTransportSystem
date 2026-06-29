<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TransportVehicleModel;
use App\Models\TransportActionLogModel;

class VehicleApiController extends BaseController
{
    protected $vehicleModel;
    protected $actionLogModel;

    public function __construct()
    {
        $this->vehicleModel = new TransportVehicleModel();
        $this->actionLogModel = new TransportActionLogModel();
    }

    /**
     * Get all vehicles
     */
    public function index()
    {
        try {
            // Try to get data from database, fallback to static data
            try {
                $vehicles = $this->vehicleModel->getVehiclesWithRoutes();
            } catch (\Exception $dbError) {
                // Database connection failed, return static data
                log_message('warning', 'Database connection failed, using static data: ' . $dbError->getMessage());
                return $this->getStaticVehicleData();
            }
            
            // Transform data for frontend compatibility (buses)
            $transformedVehicles = [];
            foreach ($vehicles as $vehicle) {
                $transformedVehicles[] = $this->transformVehicleForFrontend($vehicle);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $transformedVehicles
            ]);
        } catch (\Exception $e) {
            log_message('error', 'VehicleAPI Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch vehicles'
            ]);
        }
    }

    /**
     * Get specific vehicle
     */
    public function show($id = null)
    {
        try {
            $vehicle = $this->vehicleModel->find($id);
            
            if (!$vehicle) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Vehicle not found'
                ]);
            }

            // Transform for frontend
            $transformedVehicle = $this->transformVehicleForFrontend($vehicle);

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $transformedVehicle
            ]);
        } catch (\Exception $e) {
            log_message('error', 'VehicleAPI Show Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch vehicle'
            ]);
        }
    }

    /**
     * Create new vehicle
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            if (!$data) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'No data provided'
                ]);
            }

            // Prepare vehicle data - handle both old and new field names
            $vehicleName = $data['VehicleName'] ?? $data['Model'] ?? $data['model'] ?? $data['vehicle_name'] ?? null;
            $vehicleNo = $data['VehicleNo'] ?? $data['plateNumber'] ?? $data['plate_number'] ?? null;
            $capacity = $data['Capacity'] ?? $data['capacity'] ?? null;
            
            // Handle DriverId or DriverCode
            $driverCode = $data['DriverCode'] ?? $data['driver_code'] ?? null;
            if (empty($driverCode) && !empty($data['DriverId'])) {
                // Try to get driver_id from drivers table
                try {
                    $db = \Config\Database::connect();
                    $driver = $db->table('drivers')->select('driver_id')->where('id', $data['DriverId'])->get()->getRowArray();
                    if ($driver) {
                        $driverCode = $driver['driver_id'];
                    }
                } catch (\Exception $e) {
                    // Ignore if drivers table doesn't exist
                }
            }
            
            // Handle status - convert 'active' string to 1
            $status = 1;
            if (isset($data['Status'])) {
                $status = ($data['Status'] === 'active' || $data['Status'] === 1 || $data['Status'] === '1') ? 1 : 0;
            }
            
            $vehicleData = [
                'VehicleName' => $vehicleName,
                'VehicleNo' => $vehicleNo,
                'Capacity' => (int)$capacity,
                'Model' => $vehicleName,
                'DriverCode' => $driverCode,
                'CreatedBy' => 'api_user',
                'CreatedWhen' => date('Y-m-d H:i:s'),
                'Status' => $status
            ];

            // Validate required fields - use isset instead of empty for capacity (0 is valid)
            if (empty($vehicleData['VehicleName']) || empty($vehicleData['VehicleNo']) || !isset($capacity)) {
                log_message('error', 'VehicleAPI Create - Missing required fields: ' . json_encode($data));
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Vehicle name, number, and capacity are required',
                    'received_data' => $data
                ]);
            }

            // Create vehicle
            $vehicleId = $this->vehicleModel->insert($vehicleData);
            
            if (!$vehicleId) {
                log_message('error', 'VehicleAPI Create - Insert failed: ' . json_encode($this->vehicleModel->errors()));
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to create vehicle',
                    'errors' => $this->vehicleModel->errors()
                ]);
            }

            // Get created vehicle
            $createdVehicle = $this->vehicleModel->find($vehicleId);

            // Log the action
            $this->actionLogModel->logBusAction(
                "New bus \"{$createdVehicle['VehicleNo']}\" added to fleet",
                $vehicleId,
                $createdVehicle['VehicleNo'],
                [
                    'vehicle_name' => $createdVehicle['VehicleName'],
                    'vehicle_no' => $createdVehicle['VehicleNo'],
                    'capacity' => $createdVehicle['Capacity']
                ]
            );

            return $this->response->setStatusCode(201)->setJSON([
                'status' => 'success',
                'message' => 'Vehicle created successfully',
                'data' => [
                    'id' => $createdVehicle['Id'],
                    'plateNumber' => $createdVehicle['VehicleNo'],
                    'model' => $createdVehicle['VehicleName'],
                    'capacity' => $createdVehicle['Capacity'],
                    'status' => 'active'
                ]
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'VehicleAPI Create Exception: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create vehicle: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Update existing vehicle
     */
    public function update($id = null)
    {
        try {
            $data = $this->request->getJSON(true);
            
            if (!$data) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'No data provided'
                ]);
            }

            // Check if vehicle exists
            $existingVehicle = $this->vehicleModel->find($id);
            if (!$existingVehicle) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Vehicle not found'
                ]);
            }

            // Prepare update data
            $updateData = [
                'ModifiedBy' => 'api_user',
                'ModifiedWhen' => date('Y-m-d H:i:s')
            ];

            // Handle vehicle name/model
            if (isset($data['Model']) || isset($data['model']) || isset($data['VehicleName']) || isset($data['vehicle_name'])) {
                $name = $data['Model'] ?? $data['model'] ?? $data['VehicleName'] ?? $data['vehicle_name'];
                $updateData['VehicleName'] = $name;
                $updateData['Model'] = $name;
            }

            // Handle plate number
            if (isset($data['VehicleNo']) || isset($data['plateNumber']) || isset($data['plate_number'])) {
                $updateData['VehicleNo'] = $data['VehicleNo'] ?? $data['plateNumber'] ?? $data['plate_number'];
            }

            // Handle capacity
            if (isset($data['Capacity']) || isset($data['capacity'])) {
                $updateData['Capacity'] = (int)($data['Capacity'] ?? $data['capacity']);
            }

            // Handle driver - DriverId or DriverCode
            if (isset($data['DriverCode']) || isset($data['driver_code'])) {
                $updateData['DriverCode'] = $data['DriverCode'] ?? $data['driver_code'];
            } elseif (isset($data['DriverId']) && !empty($data['DriverId'])) {
                // Try to get driver_id from drivers table
                try {
                    $db = \Config\Database::connect();
                    $driver = $db->table('drivers')->select('driver_id')->where('id', $data['DriverId'])->get()->getRowArray();
                    if ($driver) {
                        $updateData['DriverCode'] = $driver['driver_id'];
                    }
                } catch (\Exception $e) {
                    // Ignore if drivers table doesn't exist
                }
            }

            // Handle status
            if (isset($data['Status']) || isset($data['status'])) {
                $status = $data['Status'] ?? $data['status'];
                $updateData['Status'] = ($status === 'active' || $status === 1 || $status === '1') ? 1 : 0;
            }

            // Update vehicle
            if (!$this->vehicleModel->update($id, $updateData)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to update vehicle',
                    'errors' => $this->vehicleModel->errors()
                ]);
            }

            // Get updated vehicle
            $updatedVehicle = $this->vehicleModel->find($id);

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Vehicle updated successfully',
                'data' => [
                    'id' => $updatedVehicle['Id'],
                    'plateNumber' => $updatedVehicle['VehicleNo'],
                    'model' => $updatedVehicle['VehicleName'],
                    'capacity' => $updatedVehicle['Capacity']
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'VehicleAPI Update Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to update vehicle'
            ]);
        }
    }

    /**
     * Delete vehicle
     */
    public function delete($id = null)
    {
        try {
            // Check if vehicle exists
            $vehicle = $this->vehicleModel->find($id);
            if (!$vehicle) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Vehicle not found'
                ]);
            }

            // Soft delete by setting status to 0
            if (!$this->vehicleModel->update($id, [
                'Status' => 0,
                'ModifiedBy' => 'api_user',
                'ModifiedWhen' => date('Y-m-d H:i:s')
            ])) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to delete vehicle'
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Vehicle deleted successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'VehicleAPI Delete Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete vehicle'
            ]);
        }
    }

    /**
     * Get vehicle statistics
     */
    public function statistics()
    {
        try {
            $stats = $this->vehicleModel->getVehicleStatistics();
            
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            log_message('error', 'VehicleAPI Statistics Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch statistics'
            ]);
        }
    }

    /**
     * Get available vehicles
     */
    public function available()
    {
        try {
            $vehicles = $this->vehicleModel->getAvailableVehicles();
            
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $vehicles
            ]);
        } catch (\Exception $e) {
            log_message('error', 'VehicleAPI Available Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch available vehicles'
            ]);
        }
    }

    /**
     * Get static vehicle data as fallback
     */
    private function getStaticVehicleData()
    {
        $staticVehicles = [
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
            ],
            [
                'id' => 3,
                'plateNumber' => 'UG-2022',
                'model' => 'Isuzu NPR',
                'capacity' => 40,
                'year' => 2022,
                'status' => 'maintenance',
                'fuelType' => 'diesel',
                'assignedRoute' => null,
                'assignedDriver' => null,
                'lastMaintenance' => '2024-10-20',
                'nextMaintenance' => '2024-12-20',
                'mileage' => 52000,
                'fuelEfficiency' => '10 km/L',
                'condition' => 'fair'
            ]
        ];

        return $this->response->setJSON([
            'status' => 'success',
            'data' => $staticVehicles,
            'message' => 'Using static data - database connection not available'
        ]);
    }

    /**
     * Normalize vehicle data for frontend consumers
     */
    private function transformVehicleForFrontend(array $vehicle): array
    {
        return [
            'id' => $vehicle['Id'] ?? null,
            'plateNumber' => $vehicle['VehicleNo'] ?? null,
            'model' => $vehicle['VehicleName'] ?? ($vehicle['Model'] ?? null),
            'capacity' => $vehicle['Capacity'] ?? null,
            'year' => $vehicle['Model'] ?? null,
            'status' => isset($vehicle['Status']) && (int) $vehicle['Status'] === 1 ? 'active' : 'inactive',
            'fuelType' => 'diesel', // Default fuel type instead of null
            'fuelConsumptionPerKm' => $vehicle['FuelConsumptionPerKm'] ?? 0.15, // Default consumption
            'assignedRoute' => $vehicle['RouteName'] ?? null,
            'assignedDriver' => !empty($vehicle['DriverCode']) ? 'Driver-' . $vehicle['DriverCode'] : null,
            'lastMaintenance' => null,
            'nextMaintenance' => null,
            'mileage' => null,
            'fuelEfficiency' => null,
            'condition' => 'good' // Default condition
        ];
    }
}
