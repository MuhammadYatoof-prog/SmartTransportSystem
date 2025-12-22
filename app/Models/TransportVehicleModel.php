<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportVehicleModel extends Model
{
    protected $table = 'tblTransportVehicles';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'VehicleName', 'Capacity', 'Model', 'VehicleNo', 'DriverCode',
        'CreatedBy', 'ModifiedBy', 'CreatedWhen', 'ModifiedWhen',
        'CreatedWorkstation', 'ModifiedWorkstation', 'CreatedMac', 'ModifiedMac', 'Status'
    ];

    protected $useTimestamps = false;
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $validationRules = [
        'VehicleName' => 'required|max_length[50]',
        'VehicleNo' => 'required|max_length[100]|is_unique[tblTransportVehicles.VehicleNo,Id,{Id}]',
        'Capacity' => 'required|integer|greater_than[0]',
        'Status' => 'in_list[0,1]'
    ];

    protected $validationMessages = [
        'VehicleName' => [
            'required' => 'Vehicle name is required'
        ],
        'VehicleNo' => [
            'required' => 'Vehicle number is required',
            'is_unique' => 'Vehicle number must be unique'
        ],
        'Capacity' => [
            'required' => 'Capacity is required',
            'greater_than' => 'Capacity must be greater than 0'
        ]
    ];

    /**
     * Get all active vehicles
     */
    public function getActiveVehicles()
    {
        return $this->where('Status', 1)->findAll();
    }

    /**
     * Get vehicles with route assignments
     */
    public function getVehiclesWithRoutes()
    {
        return $this->select('
                tblTransportVehicles.Id,
                tblTransportVehicles.VehicleName,
                tblTransportVehicles.VehicleNo,
                tblTransportVehicles.Capacity,
                tblTransportVehicles.Model,
                tblTransportVehicles.DriverCode,
                tblTransportVehicles.Status,
                tblTransportRoutes.RouteName
            ')
            ->join('tblTransportRoutes', 'tblTransportRoutes.VehicleId = tblTransportVehicles.Id', 'left')
            ->where('tblTransportVehicles.Status', 1)
            ->findAll();
    }

    /**
     * Get available vehicles (not assigned to any route)
     */
    public function getAvailableVehicles()
    {
        $db = \Config\Database::connect();
        
        return $db->table('tblTransportVehicles v')
            ->select('v.Id, v.VehicleName, v.VehicleNo, v.Capacity, v.Model')
            ->where('v.Status', 1)
            ->where('v.Id NOT IN (SELECT VehicleId FROM tblTransportRoutes WHERE VehicleId IS NOT NULL AND Status = 1)', null, false)
            ->get()
            ->getResultArray();
    }

    /**
     * Get vehicles for dropdown
     */
    public function getVehiclesForDropdown()
    {
        return $this->select('Id, VehicleName, VehicleNo')
                   ->where('Status', 1)
                   ->findAll();
    }

    /**
     * Get vehicle statistics
     */
    public function getVehicleStatistics()
    {
        $db = \Config\Database::connect();
        
        // Get assigned vehicles count
        $assignedCount = $db->table('tblTransportRoutes')
            ->where('VehicleId IS NOT NULL')
            ->where('Status', 1)
            ->countAllResults();

        return [
            'total_vehicles' => $this->countAll(),
            'active_vehicles' => $this->where('Status', 1)->countAllResults(false),
            'assigned_vehicles' => $assignedCount,
            'available_vehicles' => $this->where('Status', 1)->countAllResults(false) - $assignedCount
        ];
    }

    /**
     * Assign vehicle to route
     */
    public function assignToRoute($vehicleId, $routeId)
    {
        $db = \Config\Database::connect();
        
        return $db->table('tblTransportRoutes')
            ->where('Id', $routeId)
            ->update(['VehicleId' => $vehicleId, 'ModifiedWhen' => date('Y-m-d H:i:s')]);
    }

    /**
     * Unassign vehicle from route
     */
    public function unassignFromRoute($vehicleId)
    {
        $db = \Config\Database::connect();
        
        return $db->table('tblTransportRoutes')
            ->where('VehicleId', $vehicleId)
            ->update(['VehicleId' => null, 'ModifiedWhen' => date('Y-m-d H:i:s')]);
    }

    /**
     * Get vehicle capacity summary
     */
    public function getCapacitySummary()
    {
        return $this->select('
                COUNT(*) as total_vehicles,
                SUM(Capacity) as total_capacity,
                AVG(Capacity) as average_capacity,
                MIN(Capacity) as min_capacity,
                MAX(Capacity) as max_capacity
            ')
            ->where('Status', 1)
            ->first();
    }

    /**
     * Search vehicles by name or number
     */
    public function searchVehicles($searchTerm)
    {
        return $this->like('VehicleName', $searchTerm)
                   ->orLike('VehicleNo', $searchTerm)
                   ->where('Status', 1)
                   ->findAll();
    }
}
