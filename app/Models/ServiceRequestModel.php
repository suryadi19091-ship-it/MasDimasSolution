<?php

namespace App\Models;

use CodeIgniter\Model;

class ServiceRequestModel extends Model
{
    protected $table            = 'service_requests';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'service_id', 'status', 'notes', 'delivery_option', 'delivery_address'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = true;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';

    // Validation
    protected $validationRules = [
        'user_id'    => 'required|integer',
        'service_id' => 'required|integer',
        'status'     => 'in_list[pending,diproses,selesai,menunggu_konfirmasi,diantar,diambil]',
    ];
    protected $skipValidation = false;

    /**
     * Get requests by user id
     */
    public function getByUserId(int $userId)
    {
        return $this->select('service_requests.*, services.name as service_name')
                    ->join('services', 'services.id = service_requests.service_id')
                    ->where('service_requests.user_id', $userId)
                    ->orderBy('service_requests.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get request with full details
     */
    public function getWithDetails(int $id)
    {
        $request = $this->select('service_requests.*, services.name as service_name, users.name as customer_name, users.email as customer_email, users.phone as customer_phone, users.address as customer_address')
                        ->join('services', 'services.id = service_requests.service_id')
                        ->join('users', 'users.id = service_requests.user_id')
                        ->find($id);
        
        if ($request) {
            $documentModel = new DocumentModel();
            $request['documents'] = $documentModel->where('service_request_id', $id)->findAll();
            
            $historyModel = new RequestStatusHistoryModel();
            $request['status_history'] = $historyModel->getByRequestId($id);
        }
        
        return $request;
    }

    /**
     * Get all requests (admin)
     */
    public function getAllWithDetails()
    {
        return $this->select('service_requests.*, services.name as service_name, users.name as customer_name')
                    ->join('services', 'services.id = service_requests.service_id')
                    ->join('users', 'users.id = service_requests.user_id')
                    ->orderBy('service_requests.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Get requests by status
     */
    public function getByStatus(string $status)
    {
        return $this->select('service_requests.*, services.name as service_name, users.name as customer_name')
                    ->join('services', 'services.id = service_requests.service_id')
                    ->join('users', 'users.id = service_requests.user_id')
                    ->where('service_requests.status', $status)
                    ->orderBy('service_requests.created_at', 'DESC')
                    ->findAll();
    }

    /**
     * Update status with history
     */
    public function updateStatus(int $id, string $status, int $changedBy, string $notes = null)
    {
        $this->update($id, ['status' => $status]);
        
        $historyModel = new RequestStatusHistoryModel();
        $historyModel->insert([
            'service_request_id' => $id,
            'status'             => $status,
            'notes'              => $notes,
            'changed_by'         => $changedBy,
        ]);

        // Create notification
        $request = $this->find($id);
        if ($request) {
            $notificationModel = new NotificationModel();
            $notificationModel->createStatusNotification($request['user_id'], $id, $status);
        }

        return true;
    }

    /**
     * Count by status
     */
    public function countByStatus(string $status = null)
    {
        if ($status) {
            return $this->where('status', $status)->countAllResults();
        }
        return $this->countAllResults();
    }
}
