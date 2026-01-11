<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatMessageModel extends Model
{
    protected $table            = 'chat_messages';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['service_request_id', 'sender_id', 'message', 'is_read'];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    // Dates
    protected $useTimestamps = false;
    protected $createdField  = 'created_at';

    /**
     * Get chat messages by request id
     */
    public function getByRequestId(int $requestId)
    {
        return $this->select('chat_messages.*, users.name as sender_name, users.role as sender_role')
                    ->join('users', 'users.id = chat_messages.sender_id')
                    ->where('service_request_id', $requestId)
                    ->orderBy('created_at', 'ASC')
                    ->findAll();
    }

    /**
     * Send message
     */
    public function sendMessage(int $requestId, int $senderId, string $message)
    {
        $messageId = $this->insert([
            'service_request_id' => $requestId,
            'sender_id'          => $senderId,
            'message'            => $message,
            'created_at'         => date('Y-m-d H:i:s'),
        ]);

        // Create notification for receiver
        $requestModel = new ServiceRequestModel();
        $request = $requestModel->find($requestId);
        
        $userModel = new UserModel();
        $sender = $userModel->find($senderId);

        if ($request && $sender) {
            $notificationModel = new NotificationModel();
            
            // If sender is admin, notify customer
            if ($sender['role'] === 'admin') {
                $notificationModel->createChatNotification($request['user_id'], $requestId, $sender['name']);
            } else {
                // If sender is customer, notify all admins
                $admins = $userModel->where('role', 'admin')->findAll();
                foreach ($admins as $admin) {
                    $notificationModel->createChatNotification($admin['id'], $requestId, $sender['name']);
                }
            }
        }

        return $messageId;
    }

    /**
     * Mark messages as read
     */
    public function markAsRead(int $requestId, int $userId)
    {
        return $this->where('service_request_id', $requestId)
                    ->where('sender_id !=', $userId)
                    ->set(['is_read' => 1])
                    ->update();
    }

    /**
     * Get unread count for request
     */
    public function getUnreadCount(int $requestId, int $userId): int
    {
        return $this->where('service_request_id', $requestId)
                    ->where('sender_id !=', $userId)
                    ->where('is_read', 0)
                    ->countAllResults();
    }
}
