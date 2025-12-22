<?php

namespace App\Models;

use CodeIgniter\Model;

class RouteModel extends Model
{
    protected $table = 'routes';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'code', 'name', 'description', 'stops', 'start_time', 'end_time',
        'assigned_bus', 'assigned_driver', 'status', 'frequency', 'distance'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'code' => 'required|max_length[20]|is_unique[routes.code,id,{id}]',
        'name' => 'required|max_length[255]',
        'status' => 'required|in_list[active,inactive]'
    ];

    protected $validationMessages = [
        'code' => [
            'required' => 'Route code is required',
            'is_unique' => 'Route code must be unique'
        ],
        'name' => [
            'required' => 'Route name is required'
        ]
    ];

    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $allowCallbacks = true;
    protected $beforeInsert = ['generateCode'];
    protected $beforeUpdate = [];

    /**
     * Generate route code if not provided
     */
    protected function generateCode(array $data)
    {
        if (empty($data['data']['code'])) {
            $lastRoute = $this->orderBy('id', 'DESC')->first();
            $lastId = $lastRoute ? $lastRoute['id'] : 0;
            $data['data']['code'] = 'R-' . str_pad($lastId + 1, 3, '0', STR_PAD_LEFT);
        }
        return $data;
    }

    /**
     * Get all active routes
     */
    public function getActiveRoutes()
    {
        return $this->where('status', 'active')->findAll();
    }

    /**
     * Get route with stops data
     */
    public function getRouteWithStops($id)
    {
        $route = $this->find($id);
        if ($route && !empty($route['stops'])) {
            $route['stops'] = json_decode($route['stops'], true);
        }
        return $route;
    }

    /**
     * Save route with stops
     */
    public function saveRouteWithStops($data)
    {
        if (isset($data['stops']) && is_array($data['stops'])) {
            $data['stops'] = json_encode($data['stops']);
        }
        return $this->save($data);
    }

    /**
     * Get routes for dropdown
     */
    public function getRoutesForDropdown()
    {
        return $this->select('id, code, name')
                   ->where('status', 'active')
                   ->findAll();
    }
}
