<?php

namespace App\Controllers\Api;

use App\Controllers\BaseController;
use App\Models\TransportRouteModel;
use App\Models\TransportVehicleModel;
use App\Models\TransportTimeSlotModel;
use App\Models\TransportStationModel;
use App\Models\TransportActionLogModel;

class RouteApiController extends BaseController
{
    protected $routeModel;
    protected $vehicleModel;
    protected $timeSlotModel;
    protected $stationModel;
    protected $actionLogModel;

    public function __construct()
    {
        $this->routeModel = new TransportRouteModel();
        $this->vehicleModel = new TransportVehicleModel();
        $this->timeSlotModel = new TransportTimeSlotModel();
        $this->stationModel = new TransportStationModel();
        $this->actionLogModel = new TransportActionLogModel();
    }

    /**
     * Get all routes with details
     */
    public function index()
    {
        try {
            $routes = $this->routeModel->getActiveRoutesWithDetails();
            
            // If routes is null or empty, return empty array
            if (empty($routes)) {
                return $this->response->setJSON([
                    'status' => 'success',
                    'data' => []
                ]);
            }
            
            // Transform data for frontend compatibility
            $transformedRoutes = [];
            foreach ($routes as $route) {
                try {
                    // Get stations for this route - safely handle null values
                    $routeNameId = $route['RouteNameId'] ?? $route['RouteName'] ?? null;
                    $stations = [];
                    if ($routeNameId && is_numeric($routeNameId)) {
                        $stations = $this->stationModel->getStationsForRoute($routeNameId);
                    }
                    
                    // Get driver info if available
                    $driverName = $route['DriverName'] ?? null;
                    $driverCode = $route['DriverCode'] ?? null;
                    
                    $transformedRoutes[] = [
                        'id' => $route['Id'] ?? null,
                        'code' => 'R-' . str_pad($route['Id'] ?? 0, 3, '0', STR_PAD_LEFT),
                        'name' => $route['RouteName'] ?? null,
                        'description' => $route['City'] ?? null,
                        'stops' => $this->transformStationsToStops($stations ?? []),
                        'startTime' => $route['SlotTime'] ?? null,
                        'endTime' => null,
                        'assignedBus' => $route['VehicleNo'] ?? null,
                        'assignedDriver' => $driverName ?? ($driverCode ? 'Driver-' . $driverCode : null),
                        'driverId' => $route['DriverId'] ?? null,
                        'vehicleId' => $route['VehicleId'] ?? null,
                        'timeSlotId' => $route['TimeSlotId'] ?? null,
                        'status' => ($route['Status'] ?? 0) == 1 ? 'active' : 'inactive',
                        'frequency' => null,
                        'distance' => null
                    ];
                } catch (\Exception $routeError) {
                    // Log but continue with other routes
                    log_message('error', 'Route transform error for ID ' . ($route['Id'] ?? 'unknown') . ': ' . $routeError->getMessage());
                }
            }

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $transformedRoutes
            ]);
        } catch (\Exception $e) {
            log_message('error', 'RouteAPI Error: ' . $e->getMessage() . ' at ' . $e->getFile() . ':' . $e->getLine());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch routes: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Get specific route with full details
     */
    public function show($id = null)
    {
        try {
            log_message('debug', 'RouteAPI Show - Requested ID: ' . $id);
            
            if (empty($id)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Route ID is required'
                ]);
            }
            
            $route = $this->routeModel->getRouteWithStations($id);
            
            if (!$route) {
                log_message('warning', 'RouteAPI Show - Route not found for ID: ' . $id);
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Route not found with ID: ' . $id
                ]);
            }

            log_message('debug', 'RouteAPI Show - Found route: ' . json_encode($route));
            log_message('debug', 'RouteAPI Show - Stations count: ' . (isset($route['stations']) ? count($route['stations']) : 0));

            // Driver info is already included from the model join
            $driverCode = $route['DriverCode'] ?? null;
            $driverName = $route['DriverName'] ?? null;

            // Get driver ID from DriverCode if available
            $driverId = null;
            if (!empty($driverCode)) {
                try {
                    $db = \Config\Database::connect();
                    // Try both driver_id and id columns
                    $driver = $db->table('drivers')
                        ->select('id')
                        ->where('driver_id', $driverCode)
                        ->get()
                        ->getRowArray();
                    
                    if ($driver) {
                        $driverId = $driver['id'];
                    } else {
                        // Maybe DriverCode is already the ID
                        if (is_numeric($driverCode)) {
                            $driverId = (int)$driverCode;
                        }
                    }
                    log_message('debug', 'Driver lookup: DriverCode=' . $driverCode . ', Found driverId=' . ($driverId ?? 'null'));
                } catch (\Exception $e) {
                    log_message('debug', 'Driver lookup failed: ' . $e->getMessage());
                    // If drivers table doesn't exist, try using DriverCode as ID
                    if (is_numeric($driverCode)) {
                        $driverId = (int)$driverCode;
                    }
                }
            }

            // Transform for frontend
            $transformedRoute = [
                'id' => $route['Id'],
                'code' => 'R-' . str_pad($route['Id'], 3, '0', STR_PAD_LEFT),
                'name' => $route['RouteName'] ?? null,
                'description' => $route['City'] ?? null,
                'stops' => $this->transformStationsToStops($route['stations'] ?? []),
                'startTime' => $route['SlotTime'] ?? null,
                'endTime' => null,
                'assignedBus' => $route['VehicleNo'] ?? null,
                'assignedDriver' => $driverName ?? ($driverCode ? 'Driver-' . $driverCode : null),
                'driverId' => $driverId,
                'vehicleId' => $route['VehicleId'] ?? null,
                'timeSlotId' => $route['TimeSlotId'] ?? null,
                'status' => $route['Status'] == 1 ? 'active' : 'inactive',
                'frequency' => null,
                'distance' => null
            ];

            return $this->response->setJSON([
                'status' => 'success',
                'data' => $transformedRoute
            ]);
        } catch (\Exception $e) {
            log_message('error', 'RouteAPI Show Error: ' . $e->getMessage());
            log_message('error', 'RouteAPI Show Stack Trace: ' . $e->getTraceAsString());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch route: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Create new route
     */
    public function create()
    {
        try {
            $data = $this->request->getJSON(true);
            
            if (!$data) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'No data provided'
                ]);
            }

            // Prepare route data
            $routeData = [
                'RouteName' => $data['name'] ?? $data['route_name'],
                'CreatedBy' => 'api_user',
                'CreatedWhen' => date('Y-m-d H:i:s'),
                'Status' => 1
            ];

            // Validate required fields
            if (empty($routeData['RouteName'])) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Route name is required'
                ]);
            }

            // Extract station IDs from stops if provided
            $stationIds = [];
            if (isset($data['stops']) && is_array($data['stops'])) {
                foreach ($data['stops'] as $stop) {
                    if (isset($stop['station_id'])) {
                        $stationIds[] = $stop['station_id'];
                    }
                }
            }

            // Create route with stations
            $routeId = $this->routeModel->createRouteWithStations($routeData, $stationIds);
            
            if (!$routeId) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to create route',
                    'errors' => $this->routeModel->errors()
                ]);
            }

            // Get created route
            $createdRoute = $this->routeModel->getRouteWithStations($routeId);

            // Log the action
            $routeCode = 'R-' . str_pad($createdRoute['Id'], 3, '0', STR_PAD_LEFT);
            $this->actionLogModel->logRouteAction(
                "New route \"{$createdRoute['RouteName']}\" created",
                $routeId,
                $routeCode,
                [
                    'route_name' => $createdRoute['RouteName'],
                    'route_code' => $routeCode,
                    'stops_count' => count($createdRoute['stations'] ?? [])
                ]
            );

            return $this->response->setStatusCode(201)->setJSON([
                'status' => 'success',
                'message' => 'Route created successfully',
                'data' => [
                    'id' => $createdRoute['Id'],
                    'code' => 'R-' . str_pad($createdRoute['Id'], 3, '0', STR_PAD_LEFT),
                    'name' => $createdRoute['RouteName'],
                    'stops' => $this->transformStationsToStops($createdRoute['stations']),
                    'status' => 'active'
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'RouteAPI Create Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to create route'
            ]);
        }
    }

    /**
     * Update existing route
     */
    public function update($id = null)
    {
        try {
            $data = $this->request->getJSON(true);
            
            if (!$data) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'No data provided'
                ]);
            }

            // Check if route exists
            $existingRoute = $this->routeModel->find($id);
            if (!$existingRoute) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Route not found'
                ]);
            }

            // Prepare update data
            $updateData = [
                'ModifiedBy' => 'api_user',
                'ModifiedWhen' => date('Y-m-d H:i:s')
            ];

            // Note: RouteName in tblTransportRoutes is a foreign key (int) to tblTransportRouteNames.Id
            // We don't update it here - the route name comes from tblTransportRouteNames

            // Handle VehicleId
            if (isset($data['VehicleId']) || isset($data['vehicle_id'])) {
                $updateData['VehicleId'] = $data['VehicleId'] ?? $data['vehicle_id'];
            }

            // Note: DriverId column doesn't exist in tblTransportRoutes
            // Driver assignment is handled through vehicle's DriverCode field

            // Handle TimeSlotId
            if (isset($data['TimeSlotId']) || isset($data['time_slot_id'])) {
                $updateData['TimeSlotId'] = $data['TimeSlotId'] ?? $data['time_slot_id'];
            }
            
            // Handle Status
            if (isset($data['Status']) || isset($data['status'])) {
                $status = $data['Status'] ?? $data['status'];
                $updateData['Status'] = ($status === 'active' || $status === 1 || $status === '1') ? 1 : 0;
            }

            // Update route
            if (!$this->routeModel->update($id, $updateData)) {
                log_message('error', 'Route update failed: ' . json_encode($this->routeModel->errors()));
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to update route',
                    'errors' => $this->routeModel->errors()
                ]);
            }

            // Handle stops update if provided
            if (isset($data['stops']) && is_array($data['stops'])) {
                $this->updateRouteStops($id, $data['stops']);
            }

            // Handle driver assignment - update vehicle's DriverCode
            if (isset($data['DriverId']) || isset($data['driver_id'])) {
                $driverId = $data['DriverId'] ?? $data['driver_id'];
                $vehicleId = $updateData['VehicleId'] ?? $existingRoute['VehicleId'] ?? null;
                
                if ($vehicleId && $driverId) {
                    $this->assignDriverToVehicle($vehicleId, $driverId);
                }
            }

            // Get updated route - wrap in try-catch to prevent failure
            $updatedRoute = null;
            try {
                $updatedRoute = $this->routeModel->getRouteWithStations($id);
            } catch (\Exception $e) {
                log_message('error', 'Failed to get updated route: ' . $e->getMessage());
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Route updated successfully',
                'data' => [
                    'id' => $id,
                    'name' => $updatedRoute['RouteName'] ?? $updateData['RouteName'] ?? null,
                    'stops' => $updatedRoute ? $this->transformStationsToStops($updatedRoute['stations'] ?? []) : []
                ]
            ]);
        } catch (\Exception $e) {
            log_message('error', 'RouteAPI Update Error: ' . $e->getMessage() . ' Trace: ' . $e->getTraceAsString());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to update route: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Delete route
     */
    public function delete($id = null)
    {
        try {
            // Check if route exists
            $route = $this->routeModel->find($id);
            if (!$route) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Route not found'
                ]);
            }

            // Soft delete by setting status to 0
            if (!$this->routeModel->update($id, [
                'Status' => 0,
                'ModifiedBy' => 'api_user',
                'ModifiedWhen' => date('Y-m-d H:i:s')
            ])) {
                return $this->response->setStatusCode(500)->setJSON([
                    'status' => 'error',
                    'message' => 'Failed to delete route'
                ]);
            }

            return $this->response->setJSON([
                'status' => 'success',
                'message' => 'Route deleted successfully'
            ]);
        } catch (\Exception $e) {
            log_message('error', 'RouteAPI Delete Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to delete route'
            ]);
        }
    }

    /**
     * Get route statistics
     */
    public function statistics()
    {
        try {
            $stats = $this->routeModel->getRouteStatistics();
            
            return $this->response->setJSON([
                'status' => 'success',
                'data' => $stats
            ]);
        } catch (\Exception $e) {
            log_message('error', 'RouteAPI Statistics Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to fetch statistics'
            ]);
        }
    }

    /**
     * Generate PDF report for a route
     */
    public function generatePDF($id = null)
    {
        try {
            if (empty($id)) {
                return $this->response->setStatusCode(400)->setJSON([
                    'status' => 'error',
                    'message' => 'Route ID is required'
                ]);
            }

            // Get route with stations
            $route = $this->routeModel->getRouteWithStations($id);
            
            if (!$route) {
                return $this->response->setStatusCode(404)->setJSON([
                    'status' => 'error',
                    'message' => 'Route not found'
                ]);
            }

            // Get vehicle details if assigned
            $vehicle = null;
            if (!empty($route['VehicleId'])) {
                $vehicle = $this->vehicleModel->find($route['VehicleId']);
            }

            // Prepare route data for PDF
            $routeData = [
                'code' => 'R-' . str_pad($route['Id'], 3, '0', STR_PAD_LEFT),
                'name' => $route['RouteName'] ?? 'N/A',
                'description' => $route['City'] ?? 'N/A'
            ];

            // Load PDF generator library
            $pdfGenerator = new \App\Libraries\PdfGenerator();
            $pdf = $pdfGenerator->generateRoutePDF(
                $routeData,
                $route['stations'] ?? [],
                $vehicle
            );

            // Stream PDF to browser
            $filename = 'Route_' . $routeData['code'] . '_' . date('Y-m-d') . '.pdf';
            return $this->response
                ->setHeader('Content-Type', 'application/pdf')
                ->setHeader('Content-Disposition', 'inline; filename="' . $filename . '"')
                ->setBody($pdf->output());

        } catch (\Exception $e) {
            log_message('error', 'RouteAPI PDF Generation Error: ' . $e->getMessage());
            return $this->response->setStatusCode(500)->setJSON([
                'status' => 'error',
                'message' => 'Failed to generate PDF: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Transform stations to stops format for frontend compatibility
     */
    private function transformStationsToStops($stations)
    {
        if (empty($stations) || !is_array($stations)) {
            return [];
        }
        
        $stops = [];
        foreach ($stations as $station) {
            try {
                $coords = $this->stationModel->parseCoordinates($station['LangLate'] ?? '');
                $lat = null;
                $lng = null;
                if (is_array($coords)) {
                    $lat = $coords['lat'] ?? null;
                    $lng = $coords['lng'] ?? null;
                }
                $stops[] = [
                    'name' => $station['StationName'] ?? null,
                    'lat' => $lat,
                    'lng' => $lng,
                    'station_id' => $station['Id'] ?? null
                ];
            } catch (\Exception $e) {
                // Skip this station if parsing fails
                continue;
            }
        }
        return $stops;
    }

    /**
     * Update route stops (stations)
     */
    private function updateRouteStops($routeId, $stops)
    {
        try {
            $db = \Config\Database::connect();
            
            // Get existing stations for this route
            $existingStations = $db->table('tblTransportRouteDetails')
                ->where('RouteId', $routeId)
                ->get()
                ->getResultArray();
            
            $existingCount = count($existingStations);
            $newCount = count($stops);
            
            log_message('debug', "Updating stops for route $routeId: existing=$existingCount, new=$newCount");
            
            // Update existing or insert new stops
            foreach ($stops as $index => $stop) {
                $stationName = $stop['name'] ?? '';
                $lat = $stop['lat'] ?? null;
                $lng = $stop['lng'] ?? null;
                
                // Format coordinates as "lat,lng" for LangLate field
                $langLate = ($lat && $lng) ? "$lat,$lng" : null;
                
                // Check if station exists in tblTransportStations, create if not
                $stationId = $this->getOrCreateStation($stationName, $langLate);
                
                if ($index < $existingCount) {
                    // Update existing route detail
                    $existingDetail = $existingStations[$index];
                    $db->table('tblTransportRouteDetails')
                        ->where('Id', $existingDetail['Id'])
                        ->update([
                            'StationId' => $stationId,
                            'ModifiedWhen' => date('Y-m-d H:i:s')
                        ]);
                } else {
                    // Insert new route detail
                    $db->table('tblTransportRouteDetails')->insert([
                        'RouteId' => $routeId,
                        'StationId' => $stationId,
                        'Status' => 1,
                        'CreatedBy' => 'api_user',
                        'CreatedWhen' => date('Y-m-d H:i:s')
                    ]);
                }
            }
            
            log_message('debug', "Stops updated successfully for route $routeId");
            return true;
        } catch (\Exception $e) {
            log_message('error', 'Failed to update route stops: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Get or create a station
     */
    private function getOrCreateStation($stationName, $langLate)
    {
        $db = \Config\Database::connect();
        
        // Try to find existing station by name
        $existing = $db->table('tblTransportStations')
            ->where('StationName', $stationName)
            ->get()
            ->getRowArray();
        
        if ($existing) {
            // Update coordinates if provided
            if ($langLate && $langLate !== $existing['LangLate']) {
                $db->table('tblTransportStations')
                    ->where('Id', $existing['Id'])
                    ->update(['LangLate' => $langLate]);
            }
            return $existing['Id'];
        }
        
        // Create new station
        $db->table('tblTransportStations')->insert([
            'StationName' => $stationName,
            'LangLate' => $langLate,
            'Status' => 1,
            'CreatedBy' => 'api_user',
            'CreatedWhen' => date('Y-m-d H:i:s')
        ]);
        
        return $db->insertID();
    }

    /**
     * Assign driver to vehicle
     */
    private function assignDriverToVehicle($vehicleId, $driverId)
    {
        try {
            $db = \Config\Database::connect();
            
            // Get driver's driver_id code
            $driver = $db->table('drivers')
                ->select('driver_id')
                ->where('id', $driverId)
                ->get()
                ->getRowArray();
            
            if ($driver) {
                $driverCode = $driver['driver_id'];
                
                // Update vehicle's DriverCode
                $db->table('tblTransportVehicles')
                    ->where('Id', $vehicleId)
                    ->update(['DriverCode' => $driverCode]);
                
                log_message('debug', "Assigned driver $driverCode to vehicle $vehicleId");
                return true;
            }
            
            return false;
        } catch (\Exception $e) {
            log_message('error', 'Failed to assign driver to vehicle: ' . $e->getMessage());
            return false;
        }
    }
}
