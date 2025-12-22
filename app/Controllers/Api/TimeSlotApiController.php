<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TransportTimeSlotModel;

class TimeSlotApiController extends BaseController
{
    protected $timeSlotModel;

    public function __construct()
    {
        $this->timeSlotModel = new TransportTimeSlotModel();
    }

    public function index()
    {
        try {
            $slots = $this->timeSlotModel->getActiveTimeSlots();
            
            // Transform time slots to return start and end times
            $transformedSlots = [];
            foreach ($slots as $slot) {
                $slotTime = $slot['SlotTime'] ?? null;
                $startTime = null;
                $endTime = null;
                
                // Parse SlotTime which might be "7:30 AM" or "7:30 AM - 8:30 AM"
                if ($slotTime) {
                    if (strpos($slotTime, ' - ') !== false) {
                        $parts = explode(' - ', $slotTime);
                        $startTime = trim($parts[0]);
                        $endTime = isset($parts[1]) ? trim($parts[1]) : null;
                    } else {
                        $startTime = $slotTime;
                    }
                }
                
                $transformedSlots[] = [
                    'id' => $slot['Id'] ?? null,
                    'time' => $slotTime,
                    'startTime' => $startTime,
                    'endTime' => $endTime,
                    'status' => isset($slot['Status']) && (int)$slot['Status'] === 1 ? 'active' : 'inactive'
                ];
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $transformedSlots,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'TimeSlotAPI Index Error: ' . $e->getMessage());
            log_message('error', 'TimeSlotAPI Index Stack Trace: ' . $e->getTraceAsString());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch time slots: ' . $e->getMessage(),
            ]);
        }
    }

    public function show($id = null)
    {
        try {
            $slot = $this->timeSlotModel->find($id);

            if (!$slot) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Time slot not found',
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data'   => $slot,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'TimeSlotAPI Show Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to fetch time slot: ' . $e->getMessage(),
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

            $id = $this->timeSlotModel->insert($data);

            if (!$id) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to create time slot',
                    'errors'  => $this->timeSlotModel->errors(),
                ]);
            }

            $slot = $this->timeSlotModel->find($id);

            return $this->response->setStatusCode(201)->setJSON([
                'status'  => 'success',
                'message' => 'Time slot created successfully',
                'data'    => $slot,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'TimeSlotAPI Create Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to create time slot: ' . $e->getMessage(),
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

            $existing = $this->timeSlotModel->find($id);
            if (!$existing) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Time slot not found',
                ]);
            }

            $data['ModifiedBy']   = 'api_user';
            $data['ModifiedWhen'] = date('Y-m-d H:i:s');

            if (!$this->timeSlotModel->update($id, $data)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to update time slot',
                    'errors'  => $this->timeSlotModel->errors(),
                ]);
            }

            $slot = $this->timeSlotModel->find($id);

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Time slot updated successfully',
                'data'    => $slot,
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'TimeSlotAPI Update Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to update time slot: ' . $e->getMessage(),
            ]);
        }
    }

    public function delete($id = null)
    {
        try {
            $slot = $this->timeSlotModel->find($id);
            if (!$slot) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status'  => 'error',
                    'message' => 'Time slot not found',
                ]);
            }

            if (!$this->timeSlotModel->update($id, [
                'Status'        => 0,
                'ModifiedBy'    => 'api_user',
                'ModifiedWhen'  => date('Y-m-d H:i:s'),
            ])) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status'  => 'error',
                    'message' => 'Failed to delete time slot',
                ]);
            }

            return $this->response->setJSON([
                'status'  => 'success',
                'message' => 'Time slot deleted successfully',
            ]);
        } catch (\Throwable $e) {
            log_message('error', 'TimeSlotAPI Delete Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status'  => 'error',
                'message' => 'Failed to delete time slot: ' . $e->getMessage(),
            ]);
        }
    }
}


