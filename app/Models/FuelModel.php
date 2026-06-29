<?php

namespace App\Models;

use CodeIgniter\Model;

class FuelModel extends Model
{
    protected $table = 'fuel_entries';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'date', 'bus_id', 'bus_plate', 'route_id', 'quantity', 'cost', 'odometer',
        'efficiency', 'fuel_type', 'station', 'attendant', 'estimated_consumption'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'date' => 'required|valid_date',
        'bus_id' => 'required|integer',
        'quantity' => 'required|decimal|greater_than[0]',
        'cost' => 'required|decimal|greater_than[0]',
        'fuel_type' => 'required|in_list[diesel,petrol,cng,electric]'
    ];

    protected $validationMessages = [
        'date' => [
            'required' => 'Date is required'
        ],
        'bus_id' => [
            'required' => 'Bus selection is required'
        ],
        'quantity' => [
            'required' => 'Fuel quantity is required',
            'greater_than' => 'Quantity must be greater than 0'
        ],
        'cost' => [
            'required' => 'Cost is required',
            'greater_than' => 'Cost must be greater than 0'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = ['calculateEfficiency'];
    protected $beforeUpdate = ['calculateEfficiency'];

    /**
     * Calculate fuel efficiency before saving
     */
    protected function calculateEfficiency(array $data)
    {
        if (isset($data['data']['odometer']) && isset($data['data']['quantity']) && 
            $data['data']['odometer'] > 0 && $data['data']['quantity'] > 0) {
            
            // Get previous fuel entry for this bus to calculate distance
            $busId = $data['data']['bus_id'];
            $previousEntry = $this->where('bus_id', $busId)
                                 ->where('odometer <', $data['data']['odometer'])
                                 ->orderBy('odometer', 'DESC')
                                 ->first();
            
            if ($previousEntry) {
                $distance = $data['data']['odometer'] - $previousEntry['odometer'];
                if ($distance > 0) {
                    $data['data']['efficiency'] = round($distance / $data['data']['quantity'], 2);
                } else {
                    // Default efficiency if no distance change
                    $data['data']['efficiency'] = 12.5; // Default km/L
                }
            } else {
                // Default efficiency for first entry
                $data['data']['efficiency'] = 12.5; // Default km/L
            }
        } else {
            // Default efficiency if odometer or quantity is missing
            $data['data']['efficiency'] = 12.5; // Default km/L
        }
        
        return $data;
    }

    /**
     * Get fuel entries for a specific bus
     */
    public function getFuelEntriesForBus($busId, $limit = null)
    {
        $builder = $this->select('
            id, date, bus_id, bus_plate, quantity, 
            cost, odometer, efficiency,
            fuel_type, station, attendant,
            route_id, estimated_consumption,
            created_at, updated_at
        ')
        ->where('bus_id', $busId)
        ->orderBy('date', 'DESC');
        
        if ($limit) {
            $builder->limit($limit);
        }
        
        return $builder->findAll();
    }

    /**
     * Get fuel statistics
     */
    public function getFuelStatistics($startDate = null, $endDate = null)
    {
        $builder = $this->select('
            COUNT(*) as total_entries,
            SUM(quantity) as total_quantity,
            SUM(cost) as total_cost,
            COALESCE(AVG(CASE WHEN efficiency > 0 THEN efficiency ELSE 12.5 END), 12.5) as avg_efficiency,
            AVG(cost/quantity) as avg_cost_per_liter
        ');
        
        if ($startDate) {
            $builder->where('date >=', $startDate);
        }
        
        if ($endDate) {
            $builder->where('date <=', $endDate);
        }
        
        $result = $builder->first();
        
        // Ensure no null values
        if ($result) {
            $result['avg_efficiency'] = $result['avg_efficiency'] ?: 12.5;
            $result['total_quantity'] = $result['total_quantity'] ?: 0;
            $result['total_cost'] = $result['total_cost'] ?: 0;
        }
        
        return $result;
    }

    /**
     * Get monthly fuel consumption
     */
    public function getMonthlyConsumption($year = null, $month = null)
    {
        if (!$year) $year = date('Y');
        if (!$month) $month = date('m');
        
        return $this->select('
            bus_id,
            bus_plate,
            SUM(quantity) as total_quantity,
            SUM(cost) as total_cost,
            AVG(efficiency) as avg_efficiency
        ')
        ->where('YEAR(date)', $year)
        ->where('MONTH(date)', $month)
        ->groupBy('bus_id')
        ->findAll();
    }

    /**
     * Get fuel efficiency trends
     */
    public function getEfficiencyTrends($busId, $months = 6)
    {
        $startDate = date('Y-m-d', strtotime("-{$months} months"));
        
        return $this->select('
            DATE_FORMAT(date, "%Y-%m") as month,
            AVG(efficiency) as avg_efficiency,
            SUM(quantity) as total_quantity,
            SUM(cost) as total_cost
        ')
        ->where('bus_id', $busId)
        ->where('date >=', $startDate)
        ->where('efficiency >', 0)
        ->groupBy('DATE_FORMAT(date, "%Y-%m")')
        ->orderBy('month', 'ASC')
        ->findAll();
    }

    /**
     * Get fuel alerts (unusual consumption)
     */
    public function getFuelAlerts()
    {
        // Get entries with efficiency significantly below average
        $avgEfficiency = $this->selectAvg('efficiency')->first()['efficiency'] ?? 10;
        $threshold = $avgEfficiency * 0.7; // 30% below average
        
        return $this->select('fuel_entries.*, tblTransportVehicles.VehicleNo as plate_number, tblTransportVehicles.VehicleName as model')
                   ->join('tblTransportVehicles', 'tblTransportVehicles.Id = fuel_entries.bus_id')
                   ->where('fuel_entries.efficiency <', $threshold)
                   ->where('fuel_entries.efficiency >', 0)
                   ->where('fuel_entries.date >=', date('Y-m-d', strtotime('-30 days')))
                   ->orderBy('fuel_entries.date', 'DESC')
                   ->findAll();
    }

    /**
     * Get cost analysis
     */
    public function getCostAnalysis($period = 'month')
    {
        $dateFormat = $period === 'week' ? '%Y-%u' : '%Y-%m';
        $dateInterval = $period === 'week' ? '-12 weeks' : '-12 months';
        
        return $this->select("
            DATE_FORMAT(date, '{$dateFormat}') as period,
            SUM(cost) as total_cost,
            SUM(quantity) as total_quantity,
            AVG(cost/quantity) as avg_price_per_liter,
            COUNT(DISTINCT bus_id) as buses_fueled
        ")
        ->where('date >=', date('Y-m-d', strtotime($dateInterval)))
        ->groupBy("DATE_FORMAT(date, '{$dateFormat}')")
        ->orderBy('period', 'ASC')
        ->findAll();
    }

    /**
     * Get fuel consumption by route
     */
    public function getFuelConsumptionByRoute($routeId, $startDate = null, $endDate = null)
    {
        $builder = $this->select('
            SUM(quantity) as total_quantity,
            SUM(cost) as total_cost,
            AVG(efficiency) as avg_efficiency,
            COUNT(*) as total_entries
        ')
        ->where('route_id', $routeId);
        
        if ($startDate) {
            $builder->where('date >=', $startDate);
        }
        
        if ($endDate) {
            $builder->where('date <=', $endDate);
        }
        
        return $builder->first();
    }

    /**
     * Get monthly fuel consumption report for a specific vehicle
     */
    public function getMonthlyConsumptionByVehicle($busId, $year = null, $month = null)
    {
        if (!$year) $year = date('Y');
        if (!$month) $month = date('m');
        
        return $this->select('
            SUM(quantity) as total_quantity,
            SUM(cost) as total_cost,
            AVG(efficiency) as avg_efficiency,
            COUNT(*) as total_entries,
            MIN(date) as first_entry,
            MAX(date) as last_entry
        ')
        ->where('bus_id', $busId)
        ->where('YEAR(date)', $year)
        ->where('MONTH(date)', $month)
        ->first();
    }

    /**
     * Estimate fuel consumption for a route based on vehicle
     */
    public function estimateFuelConsumption($routeId, $busId)
    {
        $db = \Config\Database::connect();
        
        // Get vehicle fuel consumption per km
        $vehicle = $db->table('tblTransportVehicles')
            ->select('FuelConsumptionPerKm')
            ->where('Id', $busId)
            ->get()
            ->getRowArray();
        
        if (!$vehicle || !$vehicle['FuelConsumptionPerKm']) {
            return null;
        }
        
        // Calculate route distance from stations
        $route = $db->table('tblTransportRoutes')
            ->where('Id', $routeId)
            ->get()
            ->getRowArray();
        
        if (!$route) {
            return null;
        }
        
        // Get stations for the route
        $stations = $db->table('tblTransportRouteData trd')
            ->select('ts.LangLate')
            ->join('tblTransportStations ts', 'ts.Id = trd.StationId', 'left')
            ->where('trd.RouteName', $route['RouteName'])
            ->where('trd.Status', 1)
            ->orderBy('trd.Id', 'ASC')
            ->get()
            ->getResultArray();
        
        // Calculate total distance
        $totalDistance = $this->calculateRouteDistance($stations);
        
        // Estimate fuel consumption
        $estimatedConsumption = $totalDistance * $vehicle['FuelConsumptionPerKm'];
        
        return [
            'route_distance_km' => round($totalDistance, 2),
            'vehicle_consumption_per_km' => $vehicle['FuelConsumptionPerKm'],
            'estimated_fuel_liters' => round($estimatedConsumption, 2)
        ];
    }

    /**
     * Calculate distance between stations using Haversine formula
     */
    private function calculateRouteDistance($stations)
    {
        if (count($stations) < 2) {
            return 0;
        }
        
        $totalDistance = 0;
        
        for ($i = 0; $i < count($stations) - 1; $i++) {
            $coords1 = $this->parseCoordinates($stations[$i]['LangLate'] ?? '');
            $coords2 = $this->parseCoordinates($stations[$i + 1]['LangLate'] ?? '');
            
            if ($coords1 && $coords2) {
                $totalDistance += $this->haversineDistance(
                    $coords1['lat'], $coords1['lng'],
                    $coords2['lat'], $coords2['lng']
                );
            }
        }
        
        return $totalDistance;
    }

    /**
     * Parse coordinates from string
     */
    private function parseCoordinates($coordString)
    {
        if (empty($coordString)) {
            return null;
        }
        
        $parts = explode(',', $coordString);
        if (count($parts) !== 2) {
            return null;
        }
        
        return [
            'lat' => floatval(trim($parts[0])),
            'lng' => floatval(trim($parts[1]))
        ];
    }

    /**
     * Calculate distance between two points using Haversine formula
     */
    private function haversineDistance($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; // km
        
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        
        $c = 2 * atan2(sqrt($a), sqrt(1-$a));
        
        return $earthRadius * $c;
    }
}
