<?php

namespace App\Models;

use CodeIgniter\Model;

class BusModel extends Model
{
    protected $table = 'buses';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'plate_number', 'model', 'capacity', 'year', 'status', 'fuel_type',
        'assigned_route', 'assigned_driver', 'last_maintenance', 'next_maintenance',
        'mileage', 'fuel_efficiency', 'condition'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'plate_number' => 'required|max_length[20]|is_unique[buses.plate_number,id,{id}]',
        'model' => 'required|max_length[100]',
        'capacity' => 'required|integer|greater_than[0]',
        'year' => 'required|integer|greater_than[1990]',
        'status' => 'required|in_list[active,inactive,maintenance]',
        'fuel_type' => 'required|in_list[diesel,petrol,cng,electric]'
    ];

    protected $validationMessages = [
        'plate_number' => [
            'required' => 'Plate number is required',
            'is_unique' => 'Plate number must be unique'
        ],
        'model' => [
            'required' => 'Bus model is required'
        ],
        'capacity' => [
            'required' => 'Capacity is required',
            'greater_than' => 'Capacity must be greater than 0'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = [];
    protected $beforeUpdate = [];

    /**
     * Get active buses
     */
    public function getActiveBuses()
    {
        return $this->where('status', 'active')->findAll();
    }

    /**
     * Get buses needing maintenance
     */
    public function getBusesNeedingMaintenance()
    {
        return $this->where('next_maintenance <=', date('Y-m-d', strtotime('+7 days')))
                   ->where('status !=', 'maintenance')
                   ->findAll();
    }

    /**
     * Get buses for dropdown
     */
    public function getBusesForDropdown()
    {
        return $this->select('id, plate_number, model')
                   ->where('status', 'active')
                   ->findAll();
    }

    /**
     * Assign bus to route
     */
    public function assignBusToRoute($busId, $routeCode, $driverName = null)
    {
        $updateData = [
            'assigned_route' => $routeCode
        ];
        
        if ($driverName) {
            $updateData['assigned_driver'] = $driverName;
        }
        
        return $this->update($busId, $updateData);
    }

    /**
     * Unassign bus from route
     */
    public function unassignBusFromRoute($busId)
    {
        return $this->update($busId, [
            'assigned_route' => null,
            'assigned_driver' => null
        ]);
    }

    /**
     * Schedule maintenance
     */
    public function scheduleMaintenance($busId, $maintenanceDate)
    {
        return $this->update($busId, [
            'status' => 'maintenance',
            'next_maintenance' => $maintenanceDate
        ]);
    }

    /**
     * Complete maintenance
     */
    public function completeMaintenance($busId, $nextMaintenanceDate)
    {
        return $this->update($busId, [
            'status' => 'active',
            'last_maintenance' => date('Y-m-d'),
            'next_maintenance' => $nextMaintenanceDate
        ]);
    }

    /**
     * Update mileage
     */
    public function updateMileage($busId, $newMileage)
    {
        return $this->update($busId, [
            'mileage' => $newMileage
        ]);
    }
}
