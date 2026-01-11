<?php

namespace App\Models;

use CodeIgniter\Model;

class NotificationModel extends Model
{
    protected $table            = 'notifications';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['user_id', 'title', 'message', 'type', 'reference_id', 'is_read'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    /**
     * Get notifications by user id
     */
    public function getByUserId(int $userId, int $limit = 20)
    {
        return $this->where('user_id', $userId)
                    ->orderBy('created_at', 'DESC')
                    ->limit($limit)
                    ->findAll();
    }

    /**
     * Get unread count
     */
    public function getUnreadCount(int $userId): int
    {
        return $this->where('user_id', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }

    /**
     * Mark as read
     */
    public function markAsRead(int $id)
    {
        return $this->update($id, ['is_read' => 1]);
    }

    /**
     * Mark all as read
     */
    public function markAllAsRead(int $userId)
    {
        return $this->where('user_id', $userId)
                    ->set(['is_read' => 1])
                    ->update();
    }

    /**
     * Create status notification
     */
    public function createStatusNotification(int $userId, int $requestId, string $status)
    {
        $statusLabel = RequestStatusHistoryModel::getStatusLabel($status);
        
        return $this->insert([
            'user_id'      => $userId,
            'title'        => 'Status Permintaan Diperbarui',
            'message'      => "Status permintaan Anda telah berubah menjadi: {$statusLabel}",
            'type'         => 'status_update',
            'reference_id' => $requestId,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
    }

    /**
     * Create chat notification
     */
    public function createChatNotification(int $userId, int $requestId, string $senderName)
    {
        return $this->insert([
            'user_id'      => $userId,
            'title'        => 'Pesan Baru',
            'message'      => "Anda menerima pesan baru dari {$senderName}",
            'type'         => 'chat',
            'reference_id' => $requestId,
            'created_at'   => date('Y-m-d H:i:s'),
        ]);
    }
}
