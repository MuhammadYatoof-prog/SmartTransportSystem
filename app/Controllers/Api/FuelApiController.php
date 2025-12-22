<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\FuelModel;

class FuelApiController extends BaseController
{
    protected $fuelModel;

    public function __construct()
    {
        $this->fuelModel = new FuelModel();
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

            $id = $this->fuelModel->insert($data);

            if (!$id) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to create fuel entry',
                    'errors'  => $this->fuelModel->errors(),
                ]);
            }

            $entry = $this->fuelModel->find($id);

            return $this->response->setStatusCode(201)->setJSON([
                'status'  => 'success',
                'message' => 'Fuel entry created successfully',
                'data'    => $entry,
            ]);
        } catch (\Throwable $e) {
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to create fuel entry',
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

            if (!$this->fuelModel->update($id, $data)) {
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
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to update fuel entry',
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


