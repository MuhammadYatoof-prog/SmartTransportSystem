<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportRouteModel extends Model
{
    protected $table = 'tblTransportRoutes';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'RouteName', 'VehicleId', 'TimeSlotId', 'CreatedBy', 'ModifiedBy',
        'CreatedWhen', 'ModifiedWhen', 'CreatedWorkstation', 'ModifiedWorkstation',
        'CreatedMac', 'ModifiedMac', 'Status'
    ];

    protected $useTimestamps = false; // Using custom timestamp fields
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $validationRules = [
        'RouteName' => 'required|max_length[255]',
        'Status' => 'in_list[0,1]'
    ];

    protected $validationMessages = [
        'RouteName' => [
            'required' => 'Route name is required'
        ]
    ];

    /**
     * Get all active routes with related data
     */
    public function getActiveRoutesWithDetails()
    {
        try {
            $db = \Config\Database::connect();
            
            // Simple query without complex column checks
            $routes = $db->table('tblTransportRoutes tr')
                ->select('
                    tr.Id,
                    tr.RouteName as RouteNameId,
                    tr.VehicleId,
                    tr.TimeSlotId,
                    tr.Status,
                    trn.RouteName,
                    trn.RouteType,
                    trn.City,
                    tv.VehicleName,
                    tv.VehicleNo,
                    tv.Capacity,
                    tv.DriverCode,
                    tts.SlotTime
                ')
                ->join('tblTransportRouteNames trn', 'trn.Id = tr.RouteName', 'left')
                ->join('tblTransportVehicles tv', 'tv.Id = tr.VehicleId', 'left')
                ->join('tblTransportTimeSlots tts', 'tts.Id = tr.TimeSlotId', 'left')
                ->where('tr.Status', 1)
                ->get()
                ->getResultArray();
            
            // Add default driver fields
            foreach ($routes as &$route) {
                $route['DriverCode'] = $route['DriverCode'] ?? null;
                $route['DriverName'] = null;
                $route['DriverId'] = null;
            }
            
            return $routes;
        } catch (\Exception $e) {
            log_message('error', 'getActiveRoutesWithDetails Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get route with all stations
     */
    public function getRouteWithStations($routeId)
    {
        try {
            $db = \Config\Database::connect();
            
            $route = $db->table('tblTransportRoutes tr')
                ->select('
                    tr.Id,
                    tr.RouteName as RouteNameId,
                    tr.VehicleId,
                    tr.TimeSlotId,
                    tr.Status,
                    trn.RouteName,
                    trn.RouteType,
                    trn.City,
                    tv.VehicleName,
                    tv.VehicleNo,
                    tv.DriverCode,
                    tts.SlotTime
                ')
                ->join('tblTransportRouteNames trn', 'trn.Id = tr.RouteName', 'left')
                ->join('tblTransportVehicles tv', 'tv.Id = tr.VehicleId', 'left')
                ->join('tblTransportTimeSlots tts', 'tts.Id = tr.TimeSlotId', 'left')
                ->where('tr.Id', $routeId)
                ->get()
                ->getRowArray();
            
            if (!$route) {
                return null;
            }
            
            // Add default driver fields
            $route['DriverCode'] = $route['DriverCode'] ?? null;
            $route['DriverName'] = null;
            $route['DriverId'] = null;

            // Get route stations using RouteName (which is the ID in tblTransportRouteData)
            $stations = [];
            if (!empty($route['RouteNameId']) && is_numeric($route['RouteNameId'])) {
                $routeNameId = (int)$route['RouteNameId'];
                $stations = $db->table('tblTransportRouteData trd')
                    ->select('
                        ts.Id,
                        ts.StationName,
                        ts.Description,
                        ts.LangLate,
                        ts.ZoneId,
                        tz.ZoneName
                    ')
                    ->join('tblTransportStations ts', 'ts.Id = trd.StationId', 'left')
                    ->join('tblTransportZones tz', 'tz.Id = ts.ZoneId', 'left')
                    ->where('trd.RouteName', $routeNameId)
                    ->where('trd.Status', 1)
                    ->orderBy('trd.Id', 'ASC')
                    ->get()
                    ->getResultArray();
            }

            $route['stations'] = $stations;
            return $route;
        } catch (\Exception $e) {
            log_message('error', 'getRouteWithStations Error: ' . $e->getMessage());
            return null;
        }
    }

    /**
     * Get routes for dropdown
     */
    public function getRoutesForDropdown()
    {
        return $this->select('Id, RouteName')
                   ->where('Status', 1)
                   ->findAll();
    }

    /**
     * Get route statistics
     */
    public function getRouteStatistics()
    {
        $db = \Config\Database::connect();
        
        return [
            'total_routes' => $this->countAll(),
            'active_routes' => $this->where('Status', 1)->countAllResults(false),
            'routes_with_vehicles' => $this->where('VehicleId IS NOT NULL')->where('Status', 1)->countAllResults(false),
            'routes_without_vehicles' => $this->where('VehicleId IS NULL')->where('Status', 1)->countAllResults(false)
        ];
    }

    /**
     * Create route with stations
     */
    public function createRouteWithStations($routeData, $stationIds = [])
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            // Insert route
            $routeId = $this->insert($routeData);
            
            if ($routeId && !empty($stationIds)) {
                // Insert route stations
                $routeDataModel = new \App\Models\TransportRouteDataModel();
                foreach ($stationIds as $stationId) {
                    $routeDataModel->insert([
                        'RouteName' => $routeData['RouteName'],
                        'StationId' => $stationId,
                        'CreatedBy' => $routeData['CreatedBy'] ?? 'system',
                        'CreatedWhen' => date('Y-m-d H:i:s'),
                        'Status' => 1
                    ]);
                }
            }

            $db->transComplete();
            
            if ($db->transStatus() === false) {
                return false;
            }
            
            return $routeId;
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error creating route: ' . $e->getMessage());
            return false;
        }
    }
}
