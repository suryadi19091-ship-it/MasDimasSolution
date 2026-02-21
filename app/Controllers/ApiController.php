<?php

namespace App\Controllers;

use App\Models\ServiceRequestModel;
use App\Models\ChatMessageModel;

class ApiController extends BaseController
{
    protected $serviceRequestModel;
    protected $chatMessageModel;

    public function __construct()
    {
        $this->serviceRequestModel = new ServiceRequestModel();
        $this->chatMessageModel = new ChatMessageModel();
    }

    /**
     * Check the status of a specific service request.
     * Used by the frontend for live polling without refresh.
     */
    public function checkStatus($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Permintaan tidak ditemukan'
            ])->setStatusCode(404);
        }

        // Basic authorization check - either user owns it, or admin is checking
        $userId = session()->get('user_id');
        $role = session()->get('role');

        if ($role !== 'admin' && $request['user_id'] != $userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Akses ditolak'
            ])->setStatusCode(403);
        }

        return $this->response->setJSON([
            'success' => true,
            'data' => [
                'id' => $request['id'],
                'status' => $request['status'],
                'payment_status' => $request['payment_status'] ?? 'unpaid',
                'updated_at' => $request['updated_at']
            ]
        ]);
    }

    /**
     * Get new chat messages for a specific request after a given message ID.
     * Used by the frontend chat UI for live polling.
     */
    public function getNewMessages($requestId)
    {
        $request = $this->serviceRequestModel->find($requestId);

        if (!$request) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Permintaan tidak ditemukan'
            ])->setStatusCode(404);
        }

        // Basic authorization check
        $userId = session()->get('user_id');
        $role = session()->get('role');

        if ($role !== 'admin' && $request['user_id'] != $userId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Akses ditolak'
            ])->setStatusCode(403);
        }

        $lastMessageId = $this->request->getGet('last_id') ?? 0;

        // Custom query to get messages greater than last_id
        $db = \Config\Database::connect();
        $builder = $db->table('chat_messages');
        $builder->select('chat_messages.*, users.name as sender_name, users.role as sender_role');
        $builder->join('users', 'users.id = chat_messages.sender_id');
        $builder->where('chat_messages.service_request_id', $requestId);
        $builder->where('chat_messages.id >', $lastMessageId);
        $builder->orderBy('chat_messages.created_at', 'ASC');
        $messages = $builder->get()->getResultArray();

        // Mark as read if user is recipient and not sender
        if (!empty($messages)) {
            $this->chatMessageModel->markAsRead($requestId, $userId);
        }

        // Format date and avatar for frontend
        foreach ($messages as &$msg) {
            $msg['time_formatted'] = date('H:i', strtotime($msg['created_at']));
            $msg['avatar_initial'] = strtoupper(substr($msg['sender_name'] ?? 'U', 0, 1));
            $msg['is_mine'] = $msg['sender_id'] == $userId;
        }

        return $this->response->setJSON([
            'success' => true,
            'messages' => $messages
        ]);
    }
}
