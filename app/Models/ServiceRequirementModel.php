<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceRequirementModel extends Model
{
    protected $table            = 'service_requirements';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['service_id', 'requirement_name', 'description', 'is_mandatory'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    // Validation
    protected $validationRules = [
        'service_id'       => 'required|integer',
        'requirement_name' => 'required|min_length[3]|max_length[100]',
    ];
    protected $skipValidation = false;

    /**
     * Get requirements by service id
     */
    public function getByServiceId(int $serviceId)
    {
        return $this->where('service_id', $serviceId)->findAll();
    }

    /**
     * Get mandatory requirements by service id
     */
    public function getMandatoryByServiceId(int $serviceId)
    {
        return $this->where('service_id', $serviceId)
                    ->where('is_mandatory', 1)
                    ->findAll();
    }
}
