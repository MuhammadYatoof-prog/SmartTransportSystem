<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TransportStationModel;

class StationApiController extends BaseController
{
    protected $stationModel;

    public function __construct()
    {
        $this->stationModel = new TransportStationModel();
    }

    public function index()
    {
        try {
            $stations = $this->stationModel->getStationsWithZones();
            
            // Transform stations to include parsed coordinates and null for missing fields
            $transformedStations = [];
            foreach ($stations as $station) {
                $coords = $this->stationModel->parseCoordinates($station['LangLate'] ?? '');
                $transformedStations[] = [
                    'id' => $station['Id'] ?? null,
                    'name' => $station['StationName'] ?? null,
                    'description' => $station['Description'] ?? null,
                    'lat' => $coords['lat'] ?? null,
                    'lng' => $coords['lng'] ?? null,
                    'zoneId' => $station['ZoneId'] ?? null,
                    'zoneName' => $station['ZoneName'] ?? null,
                    'status' => isset($station['Status']) && (int)$station['Status'] === 1 ? 'active' : 'inactive'
                ];
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $transformedStations,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'StationAPI Index Error: ' . $e->getMessage());
            log_message('error', 'StationAPI Index Stack Trace: ' . $e->getTraceAsString());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch stations: ' . $e->getMessage(),
            ]);
        }
    }

    public function show($id = null)
    {
        try {
            $station = $this->stationModel->find($id);

            if (!$station) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Station not found',
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $station,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'StationAPI Show Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch station: ' . $e->getMessage(),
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

            $data['CreatedBy']   = 'api_user';
            $data['CreatedWhen'] = date('Y-m-d H:i:s');
            $data['Status']      = $data['Status'] ?? 1;

            $id = $this->stationModel->insert($data);

            if (!$id) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to create station',
                    'errors'  => $this->stationModel->errors(),
                ]);
            }

            $station = $this->stationModel->find($id);

            return $this->response->setStatusCode(201)->setJSON([
                'status'  => 'success',
                'message' => 'Station created successfully',
                'data'    => $station,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'StationAPI Create Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to create station: ' . $e->getMessage(),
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

            $existing = $this->stationModel->find($id);
            if (!$existing) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Station not found',
                ]);
            }

            $data['ModifiedBy']   = 'api_user';
            $data['ModifiedWhen'] = date('Y-m-d H:i:s');

            if (!$this->stationModel->update($id, $data)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to update station',
                    'errors'  => $this->stationModel->errors(),
                ]);
            }

            $station = $this->stationModel->find($id);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Station updated successfully',
                'data'    => $station,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'StationAPI Update Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to update station: ' . $e->getMessage(),
            ]);
        }
    }

    public function delete($id = null)
    {
        try {
            $station = $this->stationModel->find($id);
            if (!$station) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Station not found',
                ]);
            }

            if (!$this->stationModel->update($id, [
                'Status'         => 0,
                'ModifiedBy'     => 'api_user',
                'ModifiedWhen'   => date('Y-m-d H:i:s'),
            ])) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to delete station',
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Station deleted successfully',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'StationAPI Delete Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to delete station: ' . $e->getMessage(),
            ]);
        }
    }
}


