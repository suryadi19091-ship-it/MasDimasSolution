<?php

namespace App\Models;

use CodeIgniter\Model;

class RequestStatusHistoryModel extends Model
{
    protected $table            = 'request_status_history';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['service_request_id', 'status', 'notes', 'changed_by'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    /**
     * Get history by request id
     */
    public function getByRequestId(int $requestId)
    {
        return $this->select('request_status_history.*, users.name as changed_by_name')
                    ->join('users', 'users.id = request_status_history.changed_by')
                    ->where('service_request_id', $requestId)
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Get status label
     */
    public static function getStatusLabel(string $status): string
    {
        $labels = [
            'pending'              => 'Menunggu Proses',
            'diproses'             => 'Sedang Diproses',
            'selesai'              => 'Telah Selesai',
            'menunggu_konfirmasi'  => 'Menunggu Konfirmasi',
            'diantar'              => 'Sedang Diantar',
            'diambil'              => 'Sudah Diambil',
        ];
        return $labels[$status] ?? $status;
    }

    /**
     * Get status color class
     */
    public static function getStatusColor(string $status): string
    {
        $colors = [
            'pending'              => 'warning',
            'diproses'             => 'info',
            'selesai'              => 'success',
            'menunggu_konfirmasi'  => 'primary',
            'diantar'              => 'info',
            'diambil'              => 'success',
        ];
        return $colors[$status] ?? 'secondary';
    }
}
