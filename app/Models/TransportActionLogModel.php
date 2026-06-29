<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportActionLogModel extends Model
{
    protected $table = 'transport_action_log';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'action_type',
        'action_description',
        'entity_type',
        'entity_id',
        'entity_name',
        'user_id',
        'user_name',
        'ip_address',
        'details',
        'status'
    ];
    protected $useTimestamps = false;
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    // Action types
    const ACTION_ROUTE = 'route';
    const ACTION_DRIVER = 'driver';
    const ACTION_BUS = 'bus';
    const ACTION_FUEL = 'fuel';
    const ACTION_MAINTENANCE = 'maintenance';
    const ACTION_SYSTEM = 'system';

    // Status types
    const STATUS_COMPLETED = 'completed';
    const STATUS_FAILED = 'failed';
    const STATUS_PENDING = 'pending';

    /**
     * Log an action in the transport system
     */
    public function logAction($actionType, $description, $entityType = null, $entityId = null, $entityName = null, $details = null, $status = self::STATUS_COMPLETED)
    {
        $data = [
            'action_type' => $actionType,
            'action_description' => $description,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'entity_name' => $entityName,
            'user_id' => session()->get('user_id') ?? null,
            'user_name' => session()->get('user_name') ?? 'System',
            'ip_address' => $this->request->getIPAddress(),
            'details' => $details ? json_encode($details) : null,
            'status' => $status,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        return $this->insert($data);
    }

    /**
     * Get recent activities for dashboard
     */
    public function getRecentActivities($limit = 10)
    {
        try {
            $db = \Config\Database::connect();
            
            // Use direct SQL query for better compatibility with SQL Server
            $sql = "
                SELECT TOP {$limit}
                    id,
                    action_type,
                    action_description,
                    entity_type,
                    entity_id,
                    entity_name,
                    user_name,
                    status,
                    created_at,
                    CASE 
                        WHEN DATEDIFF(MINUTE, created_at, GETDATE()) < 60 THEN CAST(DATEDIFF(MINUTE, created_at, GETDATE()) AS VARCHAR) + ' minutes ago'
                        WHEN DATEDIFF(HOUR, created_at, GETDATE()) < 24 THEN CAST(DATEDIFF(HOUR, created_at, GETDATE()) AS VARCHAR) + ' hours ago'
                        WHEN DATEDIFF(DAY, created_at, GETDATE()) < 7 THEN CAST(DATEDIFF(DAY, created_at, GETDATE()) AS VARCHAR) + ' days ago'
                        ELSE FORMAT(created_at, 'MMM dd, yyyy')
                    END AS relative_time,
                    CASE 
                        WHEN action_type = 'route' THEN 'fas fa-route'
                        WHEN action_type = 'driver' THEN 'fas fa-user-tie'
                        WHEN action_type = 'bus' THEN 'fas fa-bus'
                        WHEN action_type = 'fuel' THEN 'fas fa-gas-pump'
                        WHEN action_type = 'maintenance' THEN 'fas fa-wrench'
                        WHEN action_type = 'system' THEN 'fas fa-cog'
                        ELSE 'fas fa-circle'
                    END AS icon,
                    CASE 
                        WHEN action_type = 'route' THEN 'primary'
                        WHEN action_type = 'driver' THEN 'success'
                        WHEN action_type = 'bus' THEN 'info'
                        WHEN action_type = 'fuel' THEN 'warning'
                        WHEN action_type = 'maintenance' THEN 'secondary'
                        WHEN action_type = 'system' THEN 'dark'
                        ELSE 'secondary'
                    END AS color
                FROM transport_action_log
                WHERE status = 'completed'
                ORDER BY created_at DESC
            ";
            
            $result = $db->query($sql)->getResultArray();
            return $result;
            
        } catch (\Exception $e) {
            log_message('error', 'Error getting recent activities: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get activities by entity type
     */
    public function getActivitiesByEntity($entityType, $entityId)
    {
        return $this->where('entity_type', $entityType)
                    ->where('entity_id', $entityId)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get activities by action type
     */
    public function getActivitiesByAction($actionType, $limit = 50)
    {
        return $this->where('action_type', $actionType)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Get user activities
     */
    public function getUserActivities($userId, $limit = 50)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Get activities within date range
     */
    public function getActivitiesByDateRange($startDate, $endDate)
    {
        return $this->where('created_at >=', $startDate)
                    ->where('created_at <=', $endDate)
                    ->orderBy('created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get activity statistics
     */
    public function getActivityStatistics($startDate = null, $endDate = null)
    {
        $builder = $this->db->table('transport_action_log');
        
        if ($startDate) {
            $builder->where('created_at >=', $startDate);
        }
        if ($endDate) {
            $builder->where('created_at <=', $endDate);
        }

        $result = $builder->select('
                action_type,
                COUNT(*) as count,
                COUNT(CASE WHEN status = \'completed\' THEN 1 END) as completed,
                COUNT(CASE WHEN status = \'failed\' THEN 1 END) as failed
            ')
            ->groupBy('action_type')
            ->get();

        return $result->getResultArray();
    }

    /**
     * Log route-related actions
     */
    public function logRouteAction($action, $routeId, $routeName, $details = null)
    {
        return $this->logAction(self::ACTION_ROUTE, $action, 'route', $routeId, $routeName, $details);
    }

    /**
     * Log driver-related actions
     */
    public function logDriverAction($action, $driverId, $driverName, $details = null)
    {
        return $this->logAction(self::ACTION_DRIVER, $action, 'driver', $driverId, $driverName, $details);
    }

    /**
     * Log bus-related actions
     */
    public function logBusAction($action, $busId, $busName, $details = null)
    {
        return $this->logAction(self::ACTION_BUS, $action, 'bus', $busId, $busName, $details);
    }

    /**
     * Log fuel-related actions
     */
    public function logFuelAction($action, $details = null)
    {
        return $this->logAction(self::ACTION_FUEL, $action, 'fuel', null, null, $details);
    }

    /**
     * Log maintenance-related actions
     */
    public function logMaintenanceAction($action, $busId, $busName, $details = null)
    {
        return $this->logAction(self::ACTION_MAINTENANCE, $action, 'bus', $busId, $busName, $details);
    }

    /**
     * Log system-related actions
     */
    public function logSystemAction($action, $details = null)
    {
        return $this->logAction(self::ACTION_SYSTEM, $action, 'system', null, null, $details);
    }

    /**
     * Clean old activities (keep last 1000 records)
     */
    public function cleanOldActivities()
    {
        $subQuery = $this->db->table('transport_action_log')
                            ->select('id')
                            ->orderBy('created_at', 'DESC')
                            ->limit(1000);

        return $this->where("id NOT IN ({$subQuery->getCompiledSelect()})", null, false)
                    ->delete();
    }
}
