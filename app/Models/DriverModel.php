<?php

namespace App\Models;

use CodeIgniter\Model;

class DriverModel extends Model
{
    protected $table = 'drivers';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'driver_id', 'employee_id', 'name', 'cnic', 'license_no', 'license_type', 
        'license_expiry', 'phone', 'email', 'address', 'status', 'assigned_bus_id', 
        'assigned_route_id', 'experience', 'rating', 'total_trips'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name' => 'required|max_length[255]',
        'employee_id' => 'max_length[50]',
        'cnic' => 'required|max_length[20]|is_unique[drivers.cnic,id,{id}]',
        'license_no' => 'required|max_length[50]|is_unique[drivers.license_no,id,{id}]',
        'license_type' => 'required|in_list[HTV,LTV]',
        'license_expiry' => 'required|valid_date',
        'phone' => 'required|max_length[20]',
        'email' => 'valid_email|max_length[255]',
        'status' => 'in_list[available,unavailable,on_duty]'
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Driver name is required'
        ],
        'cnic' => [
            'required' => 'CNIC is required',
            'is_unique' => 'CNIC must be unique'
        ],
        'license_no' => [
            'required' => 'License number is required',
            'is_unique' => 'License number must be unique'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = ['generateDriverId'];
    protected $beforeUpdate = [];

    /**
     * Generate driver ID if not provided
     */
    protected function generateDriverId(array $data)
    {
        if (empty($data['data']['driver_id'])) {
            $lastDriver = $this->orderBy('id', 'DESC')->first();
            $lastId = $lastDriver ? $lastDriver['id'] : 0;
            $data['data']['driver_id'] = 'D-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        }
        return $data;
    }

    /**
     * Get available drivers
     */
    public function getAvailableDrivers()
    {
        return $this->where('status', 'available')->findAll();
    }

    /**
     * Get drivers with expiring licenses (within 30 days)
     */
    public function getDriversWithExpiringLicenses()
    {
        $thirtyDaysFromNow = date('Y-m-d', strtotime('+30 days'));
        return $this->where('license_expiry <=', $thirtyDaysFromNow)
                   ->where('license_expiry >=', date('Y-m-d'))
                   ->findAll();
    }

    /**
     * Get drivers for dropdown
     */
    public function getDriversForDropdown()
    {
        return $this->select('id, driver_id, name')
                   ->where('status', 'available')
                   ->findAll();
    }

    /**
     * Assign driver to route and bus
     */
    public function assignDriver($driverId, $routeId, $busId)
    {
        return $this->update($driverId, [
            'assigned_route_id' => $routeId,
            'assigned_bus_id' => $busId,
            'status' => 'on_duty'
        ]);
    }

    /**
     * Unassign driver
     */
    public function unassignDriver($driverId)
    {
        return $this->update($driverId, [
            'assigned_route_id' => null,
            'assigned_bus_id' => null,
            'status' => 'available'
        ]);
    }

    /**
     * Get driver with assigned vehicle and route details
     */
    public function getDriverWithAssignments($driverId)
    {
        $db = \Config\Database::connect();
        
        return $db->table('drivers d')
            ->select('
                d.*,
                v.VehicleNo as assigned_bus_plate,
                v.VehicleName as assigned_bus_model,
                r.Id as route_id,
                rn.RouteName as assigned_route_name
            ')
            ->join('tblTransportVehicles v', 'v.Id = d.assigned_bus_id', 'left')
            ->join('tblTransportRoutes r', 'r.Id = d.assigned_route_id', 'left')
            ->join('tblTransportRouteNames rn', 'rn.Id = r.RouteName', 'left')
            ->where('d.id', $driverId)
            ->get()
            ->getRowArray();
    }
}
