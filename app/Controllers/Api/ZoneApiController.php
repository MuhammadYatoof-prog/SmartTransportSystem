<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TransportZoneModel;

class ZoneApiController extends BaseController
{
    protected $zoneModel;

    public function __construct()
    {
        $this->zoneModel = new TransportZoneModel();
    }

    public function index()
    {
        try {
            $zones = $this->zoneModel->getActiveZones();
            
            // Transform zones to return null for missing fields
            $transformedZones = [];
            foreach ($zones as $zone) {
                $transformedZones[] = [
                    'id' => $zone['Id'] ?? null,
                    'name' => $zone['ZoneName'] ?? null,
                    'status' => isset($zone['Status']) && (int)$zone['Status'] === 1 ? 'active' : 'inactive'
                ];
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $transformedZones,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ZoneAPI Index Error: ' . $e->getMessage());
            log_message('error', 'ZoneAPI Index Stack Trace: ' . $e->getTraceAsString());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch zones: ' . $e->getMessage(),
            ]);
        }
    }

    public function show($id = null)
    {
        try {
            $zone = $this->zoneModel->find($id);

            if (!$zone) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Zone not found',
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $zone,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ZoneAPI Show Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch zone: ' . $e->getMessage(),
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

            $id = $this->zoneModel->insert($data);

            if (!$id) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to create zone',
                    'errors'  => $this->zoneModel->errors(),
                ]);
            }

            $zone = $this->zoneModel->find($id);

            return $this->response->setStatusCode(201)->setJSON([
                'status'  => 'success',
                'message' => 'Zone created successfully',
                'data'    => $zone,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ZoneAPI Create Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to create zone: ' . $e->getMessage(),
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

            $existing = $this->zoneModel->find($id);
            if (!$existing) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Zone not found',
                ]);
            }

            $data['ModifiedBy']   = 'api_user';
            $data['ModifiedWhen'] = date('Y-m-d H:i:s');

            if (!$this->zoneModel->update($id, $data)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to update zone',
                    'errors'  => $this->zoneModel->errors(),
                ]);
            }

            $zone = $this->zoneModel->find($id);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Zone updated successfully',
                'data'    => $zone,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ZoneAPI Update Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to update zone: ' . $e->getMessage(),
            ]);
        }
    }

    public function delete($id = null)
    {
        try {
            $zone = $this->zoneModel->find($id);
            if (!$zone) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Zone not found',
                ]);
            }

            if (!$this->zoneModel->update($id, [
                'Status'        => 0,
                'ModifiedBy'    => 'api_user',
                'ModifiedWhen'  => date('Y-m-d H:i:s'),
            ])) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to delete zone',
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Zone deleted successfully',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'ZoneAPI Delete Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to delete zone: ' . $e->getMessage(),
            ]);
        }
    }
}


