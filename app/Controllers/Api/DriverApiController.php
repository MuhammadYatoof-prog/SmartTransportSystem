<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\DriverModel;
use App\Models\TransportActionLogModel;

class DriverApiController extends BaseController
{
    protected $driverModel;
    protected $actionLogModel;

    public function __construct()
    {
        $this->driverModel = new DriverModel();
        $this->actionLogModel = new TransportActionLogModel();
    }

    public function index()
    {
        try {
            // Check if drivers table exists
            $db = \Config\Database::connect();
            $tableExists = $db->tableExists('drivers');
            
            if (!$tableExists) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'data'   => [],
                    'message' => 'Drivers table not found. Please run database migration.'
                ]);
            }
            
            $drivers = $this->driverModel->findAll();
            
            // Transform drivers to return null for missing fields
            $transformedDrivers = [];
            foreach ($drivers as $driver) {
                $transformedDrivers[] = [
                    'id' => $driver['id'] ?? null,
                    'driverId' => $driver['driver_id'] ?? null,
                    'employeeId' => $driver['employee_id'] ?? null,
                    'name' => $driver['name'] ?? null,
                    'cnic' => $driver['cnic'] ?? null,
                    'licenseNo' => $driver['license_no'] ?? null,
                    'licenseType' => $driver['license_type'] ?? null,
                    'licenseExpiry' => $driver['license_expiry'] ?? null,
                    'phone' => $driver['phone'] ?? null,
                    'email' => $driver['email'] ?? null,
                    'address' => $driver['address'] ?? null,
                    'status' => $driver['status'] ?? null,
                    'assignedBusId' => $driver['assigned_bus_id'] ?? null,
                    'assignedRouteId' => $driver['assigned_route_id'] ?? null,
                    'experience' => $driver['experience'] ?? null,
                    'rating' => $driver['rating'] ?? null,
                    'totalTrips' => $driver['total_trips'] ?? null
                ];
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $transformedDrivers,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'DriverAPI Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch drivers: ' . $e->getMessage(),
            ]);
        }
    }

    public function show($id = null)
    {
        try {
            $driver = $this->driverModel->find($id);

            if (!$driver) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Driver not found',
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $driver,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch driver',
            ]);
        }
    }

    public function create()
    {
        try {
            $data = $this->request->getJSON(true);

            if (!$data) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'No data provided',
                ]);
            }

            // Set default status if not provided
            if (!isset($data['status'])) {
                $data['status'] = 'available';
            }

            $id = $this->driverModel->insert($data);

            if (!$id) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to create driver',
                    'errors'  => $this->driverModel->errors(),
                ]);
            }

            $driver = $this->driverModel->find($id);

            // Log the action
            $driverName = $driver['name'] ?? $driver['driver_name'] ?? 'Unknown';
            $driverId = $driver['driver_id'] ?? $driver['id'] ?? $id;
            $this->actionLogModel->logDriverAction(
                "New driver \"{$driverName}\" added to system",
                $id,
                $driverId,
                [
                    'driver_name' => $driverName,
                    'driver_id' => $driverId,
                    'license_no' => $driver['license_no'] ?? null
                ]
            );

            return $this->response->setStatusCode(201)->setJSON([
                'status'  => 'success',
                'message' => 'Driver created successfully',
                'data'    => $driver,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to create driver',
            ]);
        }
    }

    public function update($id = null)
    {
        try {
            $data = $this->request->getJSON(true);

            if (!$data) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'No data provided',
                ]);
            }

            $existing = $this->driverModel->find($id);
            if (!$existing) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Driver not found',
                ]);
            }

            // Map data fields properly
            $updateData = [
                'name' => $data['name'] ?? $existing['name'],
                'employee_id' => $data['employee_id'] ?? $existing['employee_id'],
                'cnic' => $data['cnic'] ?? $existing['cnic'],
                'license_no' => $data['license_no'] ?? $existing['license_no'],
                'license_type' => $data['license_type'] ?? $existing['license_type'],
                'license_expiry' => $data['license_expiry'] ?? $existing['license_expiry'],
                'phone' => $data['phone'] ?? $existing['phone'],
                'email' => $data['email'] ?? $existing['email'],
                'address' => $data['address'] ?? $existing['address'],
                'status' => $data['status'] ?? $existing['status'],
                'assigned_bus_id' => $data['assigned_bus_id'] ?? $existing['assigned_bus_id'],
                'assigned_route_id' => $data['assigned_route_id'] ?? $existing['assigned_route_id'],
            ];

            // Set the id for uniqueness validation
            $updateData['id'] = $id;

            if (!$this->driverModel->update($id, $updateData)) {
                log_message('error', 'Driver update failed: ' . json_encode($this->driverModel->errors()));
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to update driver',
                    'errors'  => $this->driverModel->errors(),
                ]);
            }

            $driver = $this->driverModel->find($id);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Driver updated successfully',
                'data'    => $driver,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'Driver update exception: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to update driver: ' . $e->getMessage(),
            ]);
        }
    }

    public function delete($id = null)
    {
        try {
            $driver = $this->driverModel->find($id);
            if (!$driver) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Driver not found',
                ]);
            }

            if (!$this->driverModel->delete($id)) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to delete driver',
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Driver deleted successfully',
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to delete driver',
            ]);
        }
    }

    /**
     * Get available drivers for dropdown
     */
    public function available()
    {
        try {
            // Check if drivers table exists
            $db = \Config\Database::connect();
            if (!$db->tableExists('drivers')) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'data'   => []
                ]);
            }
            
            $drivers = $this->driverModel->getAvailableDrivers();
            
            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $drivers,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'DriverAPI Available Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch available drivers',
            ]);
        }
    }
}


