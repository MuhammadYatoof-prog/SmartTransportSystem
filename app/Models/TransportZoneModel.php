<?php

namespace App\Models;

use CodeIgniter\Model;

class TransportZoneModel extends Model
{
    protected $table = 'tblTransportZones';
    protected $primaryKey = 'Id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;
    protected $allowedFields = [
        'ZoneName', 'CreatedBy', 'ModifiedBy', 'CreatedWhen', 'ModifiedWhen',
        'CreatedWorkstation', 'ModifiedWorkstation', 'CreatedMac', 'ModifiedMac', 'Status'
    ];

    protected $useTimestamps = false;
    protected $skipValidation = false;
    protected $cleanValidationRules = true;

    protected $validationRules = [
        'ZoneName' => 'required|max_length[255]',
        'Status' => 'in_list[0,1]'
    ];

    protected $validationMessages = [
        'ZoneName' => [
            'required' => 'Zone name is required'
        ]
    ];

    /**
     * Get all active zones
     */
    public function getActiveZones()
    {
        return $this->where('Status', 1)->findAll();
    }

    /**
     * Get zones for dropdown
     */
    public function getZonesForDropdown()
    {
        return $this->select('Id, ZoneName')
                   ->where('Status', 1)
                   ->orderBy('ZoneName', 'ASC')
                   ->findAll();
    }

    /**
     * Get zones with station count
     */
    public function getZonesWithStationCount()
    {
        return $this->select('
                tblTransportZones.Id,
                tblTransportZones.ZoneName,
                tblTransportZones.Status,
                COUNT(tblTransportStations.Id) as station_count
            ')
            ->join('tblTransportStations', 'tblTransportStations.ZoneId = tblTransportZones.Id', 'left')
            ->where('tblTransportZones.Status', 1)
            ->groupBy('tblTransportZones.Id, tblTransportZones.ZoneName, tblTransportZones.Status')
            ->findAll();
    }
}
