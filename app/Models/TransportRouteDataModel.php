<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportRouteDataModel extends Model
{
    protected $table = 'tblTransportRouteData';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'RouteName', 'StationId', 'CreatedBy', 'ModifiedBy',
        'CreatedWhen', 'ModifiedWhen', 'CreatedWorkstation', 'ModifiedWorkstation',
        'CreatedMac', 'ModifiedMac', 'Status'
    ];

    protected $useTimestamps = false;
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $validationRules = [
        'RouteName' => 'required|max_length[255]',
        'StationId' => 'required|integer',
        'Status' => 'in_list[0,1]'
    ];

    protected $validationMessages = [
        'RouteName' => [
            'required' => 'Route name is required'
        ],
        'StationId' => [
            'required' => 'Station is required'
        ]
    ];

    /**
     * Get route data with station details
     */
    public function getRouteDataWithStations($routeName)
    {
        return $this->select('
                tblTransportRouteData.Id,
                tblTransportRouteData.RouteName,
                tblTransportRouteData.StationId,
                tblTransportStations.StationName,
                tblTransportStations.Description,
                tblTransportStations.LangLate,
                tblTransportZones.ZoneName
            ')
            ->join('tblTransportStations', 'tblTransportStations.Id = tblTransportRouteData.StationId')
            ->join('tblTransportZones', 'tblTransportZones.Id = tblTransportStations.ZoneId', 'left')
            ->where('tblTransportRouteData.RouteName', $routeName)
            ->where('tblTransportRouteData.Status', 1)
            ->orderBy('tblTransportRouteData.Id', 'ASC')
            ->findAll();
    }

    /**
     * Get all routes with their stations count
     */
    public function getRoutesWithStationCount()
    {
        return $this->select('
                RouteName,
                COUNT(*) as station_count
            ')
            ->where('Status', 1)
            ->groupBy('RouteName')
            ->findAll();
    }

    /**
     * Add station to route
     */
    public function addStationToRoute($routeName, $stationId, $createdBy = 'system')
    {
        // Check if station already exists in route
        $existing = $this->where('RouteName', $routeName)
                        ->where('StationId', $stationId)
                        ->where('Status', 1)
                        ->first();

        if ($existing) {
            return false; // Station already exists in route
        }

        return $this->insert([
            'RouteName' => $routeName,
            'StationId' => $stationId,
            'CreatedBy' => $createdBy,
            'CreatedWhen' => date('Y-m-d H:i:s'),
            'Status' => 1
        ]);
    }

    /**
     * Remove station from route
     */
    public function removeStationFromRoute($routeName, $stationId)
    {
        return $this->where('RouteName', $routeName)
                   ->where('StationId', $stationId)
                   ->update(['Status' => 0, 'ModifiedWhen' => date('Y-m-d H:i:s')]);
    }

    /**
     * Get stations not in specific route
     */
    public function getStationsNotInRoute($routeName)
    {
        $db = \Config\Database::connect();
        
        return $db->table('tblTransportStations ts')
            ->select('ts.Id, ts.StationName, ts.Description')
            ->where('ts.Status', 1)
            ->where('ts.Id NOT IN (
                SELECT StationId 
                FROM tblTransportRouteData 
                WHERE RouteName = ? AND Status = 1
            )', [$routeName])
            ->get()
            ->getResultArray();
    }

    /**
     * Reorder stations in route
     */
    public function reorderRouteStations($routeName, $stationOrder)
    {
        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($stationOrder as $index => $stationId) {
                // Update with order index (you might need to add an Order column)
                $this->where('RouteName', $routeName)
                     ->where('StationId', $stationId)
                     ->update([
                         'ModifiedWhen' => date('Y-m-d H:i:s'),
                         // 'OrderIndex' => $index + 1  // Add this column if needed
                     ]);
            }

            $db->transComplete();
            return $db->transStatus();
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error reordering stations: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get route statistics
     */
    public function getRouteDataStatistics()
    {
        return [
            'total_route_stations' => $this->where('Status', 1)->countAllResults(false),
            'unique_routes' => $this->select('RouteName')->distinct()->where('Status', 1)->countAllResults(false),
            'average_stations_per_route' => $this->select('AVG(station_count) as avg_stations')
                                                ->from('(SELECT RouteName, COUNT(*) as station_count FROM tblTransportRouteData WHERE Status = 1 GROUP BY RouteName) as route_stats')
                                                ->first()['avg_stations'] ?? 0
        ];
    }

    /**
     * Copy stations from one route to another
     */
    public function copyRouteStations($sourceRouteName, $targetRouteName, $createdBy = 'system')
    {
        $sourceStations = $this->where('RouteName', $sourceRouteName)
                              ->where('Status', 1)
                              ->findAll();

        if (empty($sourceStations)) {
            return false;
        }

        $db = \Config\Database::connect();
        $db->transStart();

        try {
            foreach ($sourceStations as $station) {
                $this->insert([
                    'RouteName' => $targetRouteName,
                    'StationId' => $station['StationId'],
                    'CreatedBy' => $createdBy,
                    'CreatedWhen' => date('Y-m-d H:i:s'),
                    'Status' => 1
                ]);
            }

            $db->transComplete();
            return $db->transStatus();
        } catch (\Exception $e) {
            $db->transRollback();
            log_message('error', 'Error copying route stations: ' . $e->getMessage());
            return false;
        }
    }
}
