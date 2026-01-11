<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceModel extends Model
{
    protected $table            = 'services';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['name', 'description', 'price', 'icon', 'is_active'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'name'  => 'required|min_length[3]|max_length[100]',
        'price' => 'permit_empty|decimal',
    ];
    protected $skipValidation = false;

    /**
     * Get active services
     */
    public function getActiveServices()
    {
        return $this->where('is_active', 1)->findAll();
    }

    /**
     * Get service with requirements
     */
    public function getWithRequirements(int $id)
    {
        $service = $this->find($id);
        if ($service) {
            $requirementModel = new ServiceRequirementModel();
            $service['requirements'] = $requirementModel->where('service_id', $id)->findAll();
        }
        return $service;
    }
}
