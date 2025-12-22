<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportTimeSlotModel extends Model
{
    protected $table = 'tblTransportTimeSlots';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'SlotTime', 'CreatedBy', 'ModifiedBy', 'CreatedWhen', 'ModifiedWhen',
        'CreatedWorkstation', 'ModifiedWorkstation', 'CreatedMac', 'ModifiedMac', 'Status'
    ];

    protected $useTimestamps = false;
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $validationRules = [
        'SlotTime' => 'required|max_length[10]',
        'Status' => 'in_list[0,1]'
    ];

    protected $validationMessages = [
        'SlotTime' => [
            'required' => 'Time slot is required'
        ]
    ];

    /**
     * Get all active time slots
     */
    public function getActiveTimeSlots()
    {
        return $this->where('Status', 1)
                   ->orderBy('SlotTime', 'ASC')
                   ->findAll();
    }

    /**
     * Get time slots for dropdown
     */
    public function getTimeSlotsForDropdown()
    {
        return $this->select('Id, SlotTime')
                   ->where('Status', 1)
                   ->orderBy('SlotTime', 'ASC')
                   ->findAll();
    }

    /**
     * Get time slots with route assignments
     */
    public function getTimeSlotsWithRoutes()
    {
        return $this->select('
                tblTransportTimeSlots.Id,
                tblTransportTimeSlots.SlotTime,
                tblTransportTimeSlots.Status,
                COUNT(tblTransportRoutes.Id) as route_count
            ')
            ->join('tblTransportRoutes', 'tblTransportRoutes.TimeSlotId = tblTransportTimeSlots.Id', 'left')
            ->where('tblTransportTimeSlots.Status', 1)
            ->groupBy('tblTransportTimeSlots.Id, tblTransportTimeSlots.SlotTime, tblTransportTimeSlots.Status')
            ->findAll();
    }

    /**
     * Check if time slot is available
     */
    public function isTimeSlotAvailable($timeSlot, $excludeId = null)
    {
        $builder = $this->where('SlotTime', $timeSlot)->where('Status', 1);
        
        if ($excludeId) {
            $builder->where('Id !=', $excludeId);
        }
        
        return $builder->countAllResults() === 0;
    }
}
