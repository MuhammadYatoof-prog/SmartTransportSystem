<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\FuelModel;
use App\Models\TransportActionLogModel;

class FuelApiController extends BaseController
{
    protected $fuelModel;
    protected $actionLogModel;

    public function __construct()
    {
        $this->fuelModel = new FuelModel();
        $this->actionLogModel = new TransportActionLogModel();
    }

    public function index()
    {
        try {
            $entries = $this->fuelModel->findAll();

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $entries,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch fuel entries',
            ]);
        }
    }

    public function show($id = null)
    {
        try {
            $entry = $this->fuelModel->find($id);

            if (!$entry) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Fuel entry not found',
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $entry,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch fuel entry',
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

            // Prepare fuel data with proper field mapping
            $fuelData = [
                'date' => $data['date'] ?? date('Y-m-d'),
                'bus_id' => $data['bus_id'] ?? null,
                'quantity' => $data['quantity'] ?? null,
                'cost' => $data['cost'] ?? null,
                'odometer' => $data['odometer'] ?? null,
                'fuel_type' => $data['fuel_type'] ?? 'diesel',
                'station' => $data['station'] ?? null,
                'attendant' => $data['attendant'] ?? null,
                'route_id' => $data['route_id'] ?? null,
                'estimated_consumption' => $data['estimated_consumption'] ?? null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Get bus plate number from vehicle table
            if ($fuelData['bus_id']) {
                $db = \Config\Database::connect();
                $vehicle = $db->table('tblTransportVehicles')
                    ->select('VehicleNo')
                    ->where('Id', $fuelData['bus_id'])
                    ->get()
                    ->getRowArray();
                
                if ($vehicle) {
                    $fuelData['bus_plate'] = $vehicle['VehicleNo'];
                }
            }

            $id = $this->fuelModel->insert($fuelData);

            if (!$id) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to create fuel entry',
                    'errors'  => $this->fuelModel->errors(),
                ]);
            }

            $entry = $this->fuelModel->find($id);

            // Log the action
            $this->actionLogModel->logFuelAction(
                "Fuel entry recorded for {$fuelData['bus_plate']} - {$fuelData['quantity']}L",
                [
                    'bus_plate' => $fuelData['bus_plate'],
                    'quantity' => $fuelData['quantity'],
                    'cost' => $fuelData['cost'],
                    'date' => $fuelData['date']
                ]
            );

            return $this->response->setStatusCode(201)->setJSON([
                'status'  => 'success',
                'message' => 'Fuel entry created successfully',
                'data'    => $entry,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'FuelAPI Create Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to create fuel entry: ' . $e->getMessage(),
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

            $existing = $this->fuelModel->find($id);
            if (!$existing) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Fuel entry not found',
                ]);
            }

            // Prepare update data
            $fuelData = [
                'updated_at' => date('Y-m-d H:i:s')
            ];

            // Update only provided fields
            if (isset($data['date'])) $fuelData['date'] = $data['date'];
            if (isset($data['bus_id'])) $fuelData['bus_id'] = $data['bus_id'];
            if (isset($data['quantity'])) $fuelData['quantity'] = $data['quantity'];
            if (isset($data['cost'])) $fuelData['cost'] = $data['cost'];
            if (isset($data['odometer'])) $fuelData['odometer'] = $data['odometer'];
            if (isset($data['fuel_type'])) $fuelData['fuel_type'] = $data['fuel_type'];
            if (isset($data['station'])) $fuelData['station'] = $data['station'];
            if (isset($data['attendant'])) $fuelData['attendant'] = $data['attendant'];
            if (isset($data['route_id'])) $fuelData['route_id'] = $data['route_id'];
            if (isset($data['estimated_consumption'])) $fuelData['estimated_consumption'] = $data['estimated_consumption'];

            // Update bus plate if bus_id changed
            if (isset($data['bus_id']) && $data['bus_id'] != $existing['bus_id']) {
                $db = \Config\Database::connect();
                $vehicle = $db->table('tblTransportVehicles')
                    ->select('VehicleNo')
                    ->where('Id', $data['bus_id'])
                    ->get()
                    ->getRowArray();
                
                if ($vehicle) {
                    $fuelData['bus_plate'] = $vehicle['VehicleNo'];
                }
            }

            if (!$this->fuelModel->update($id, $fuelData)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to update fuel entry',
                    'errors'  => $this->fuelModel->errors(),
                ]);
            }

            $entry = $this->fuelModel->find($id);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Fuel entry updated successfully',
                'data'    => $entry,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'FuelAPI Update Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to update fuel entry: ' . $e->getMessage(),
            ]);
        }
    }

    public function delete($id = null)
    {
        try {
            $entry = $this->fuelModel->find($id);
            if (!$entry) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Fuel entry not found',
                ]);
            }

            if (!$this->fuelModel->delete($id)) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to delete fuel entry',
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Fuel entry deleted successfully',
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to delete fuel entry',
            ]);
        }
    }

    /**
     * Estimate fuel consumption for a route and vehicle
     */
    public function estimate()
    {
        try {
            $routeId = $this->request->getGet('route_id');
            $busId = $this->request->getGet('bus_id');

            if (!$routeId || !$busId) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Route ID and Bus ID are required',
                ]);
            }

            $estimation = $this->fuelModel->estimateFuelConsumption($routeId, $busId);

            if (!$estimation) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Unable to estimate fuel consumption. Check if vehicle has fuel consumption data.',
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $estimation,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to estimate fuel consumption: ' . $e->getMessage(),
            ]);
        }
    }

    /**
     * Get monthly consumption report for a vehicle
     */
    public function monthlyReport($busId = null)
    {
        try {
            if (!$busId) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Bus ID is required',
                ]);
            }

            $year = $this->request->getGet('year') ?? date('Y');
            $month = $this->request->getGet('month') ?? date('m');

            $report = $this->fuelModel->getMonthlyConsumptionByVehicle($busId, $year, $month);

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $report,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to generate monthly report',
            ]);
        }
    }

    /**
     * Get fuel consumption by route
     */
    public function routeConsumption($routeId = null)
    {
        try {
            if (!$routeId) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Route ID is required',
                ]);
            }

            $startDate = $this->request->getGet('start_date');
            $endDate = $this->request->getGet('end_date');

            $consumption = $this->fuelModel->getFuelConsumptionByRoute($routeId, $startDate, $endDate);

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $consumption,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to get route consumption',
            ]);
        }
    }
}


