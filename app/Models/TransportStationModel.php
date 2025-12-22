<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportStationModel extends Model
{
    protected $table = 'tblTransportStations';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'StationName', 'Description', 'LangLate', 'ZoneId',
        'CreatedBy', 'ModifiedBy', 'CreatedWhen', 'ModifiedWhen',
        'CreatedWorkstation', 'ModifiedWorkstation', 'CreatedMac', 'ModifiedMac', 'Status'
    ];

    protected $useTimestamps = false;
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $validationRules = [
        'StationName' => 'required|max_length[255]',
        'Status' => 'in_list[0,1]'
    ];

    protected $validationMessages = [
        'StationName' => [
            'required' => 'Station name is required'
        ]
    ];

    /**
     * Get all active stations
     */
    public function getActiveStations()
    {
        return $this->where('Status', 1)->findAll();
    }

    /**
     * Get stations with zone information
     */
    public function getStationsWithZones()
    {
        return $this->select('
                tblTransportStations.Id,
                tblTransportStations.StationName,
                tblTransportStations.Description,
                tblTransportStations.LangLate,
                tblTransportStations.ZoneId,
                tblTransportStations.Status,
                tblTransportZones.ZoneName
            ')
            ->join('tblTransportZones', 'tblTransportZones.Id = tblTransportStations.ZoneId', 'left')
            ->where('tblTransportStations.Status', 1)
            ->findAll();
    }

    /**
     * Get stations by zone
     */
    public function getStationsByZone($zoneId)
    {
        return $this->where('ZoneId', $zoneId)
                   ->where('Status', 1)
                   ->findAll();
    }

    /**
     * Get stations for dropdown
     */
    public function getStationsForDropdown()
    {
        return $this->select('Id, StationName')
                   ->where('Status', 1)
                   ->orderBy('StationName', 'ASC')
                   ->findAll();
    }

    /**
     * Parse coordinates from LangLate field
     */
    public function parseCoordinates($langLate)
    {
        if (empty($langLate)) {
            return null;
        }

        // Assuming format is "latitude,longitude" or similar
        $coords = explode(',', $langLate);
        if (count($coords) >= 2) {
            return [
                'lat' => trim($coords[0]),
                'lng' => trim($coords[1])
            ];
        }

        return null;
    }

    /**
     * Get stations with parsed coordinates
     */
    public function getStationsWithCoordinates()
    {
        $stations = $this->getActiveStations();
        
        foreach ($stations as &$station) {
            $coords = $this->parseCoordinates($station['LangLate']);
            $station['coordinates'] = $coords;
        }

        return $stations;
    }

    /**
     * Get stations for specific route
     */
    public function getStationsForRoute($routeName)
    {
        try {
            $db = \Config\Database::connect();
            
            // Ensure routeName is valid and numeric to prevent SQL injection and type conversion errors
            if (empty($routeName) || !is_numeric($routeName)) {
                return [];
            }
            
            // Cast to integer to ensure proper type for SQL Server
            $routeNameId = (int)$routeName;
            
            return $db->table('tblTransportRouteData trd')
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
                ->get()
                ->getResultArray();
        } catch (\Exception $e) {
            log_message('error', 'getStationsForRoute Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get station statistics
     */
    public function getStationStatistics()
    {
        $db = \Config\Database::connect();
        
        return [
            'total_stations' => $this->countAll(),
            'active_stations' => $this->where('Status', 1)->countAllResults(false),
            'stations_with_coordinates' => $this->where('LangLate IS NOT NULL')->where('LangLate !=', '')->where('Status', 1)->countAllResults(false),
            'stations_by_zone' => $this->select('ZoneId, COUNT(*) as count')
                                      ->where('Status', 1)
                                      ->groupBy('ZoneId')
                                      ->findAll()
        ];
    }

    /**
     * Search stations by name or description
     */
    public function searchStations($searchTerm)
    {
        return $this->like('StationName', $searchTerm)
                   ->orLike('Description', $searchTerm)
                   ->where('Status', 1)
                   ->findAll();
    }

    /**
     * Get nearby stations (if coordinates are available)
     */
    public function getNearbyStations($lat, $lng, $radius = 5)
    {
        // This is a simplified version - for production, you'd want to use proper geospatial queries
        $stations = $this->getStationsWithCoordinates();
        $nearbyStations = [];

        foreach ($stations as $station) {
            if ($station['coordinates']) {
                $distance = $this->calculateDistance(
                    $lat, $lng,
                    $station['coordinates']['lat'],
                    $station['coordinates']['lng']
                );

                if ($distance <= $radius) {
                    $station['distance'] = $distance;
                    $nearbyStations[] = $station;
                }
            }
        }

        // Sort by distance
        usort($nearbyStations, function($a, $b) {
            return $a['distance'] <=> $b['distance'];
        });

        return $nearbyStations;
    }

    /**
     * Calculate distance between two coordinates (Haversine formula)
     */
    private function calculateDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // Earth's radius in kilometers

        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat/2) * sin($dLat/2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));

        return $earthRadius * $c;
    }
}
