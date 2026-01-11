<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\ServiceRequirementModel;
use App\Models\ServiceRequestModel;
use App\Models\DocumentModel;
use App\Models\NotificationModel;
use App\Models\ChatMessageModel;
use App\Models\RequestStatusHistoryModel;

class CustomerController extends BaseController
{
    protected $serviceModel;
    protected $serviceRequirementModel;
    protected $serviceRequestModel;
    protected $documentModel;
    protected $notificationModel;
    protected $chatMessageModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        $this->serviceRequirementModel = new ServiceRequirementModel();
        $this->serviceRequestModel = new ServiceRequestModel();
        $this->documentModel = new DocumentModel();
        $this->notificationModel = new NotificationModel();
        $this->chatMessageModel = new ChatMessageModel();
    }

    /**
     * Customer dashboard
     */
    public function dashboard()
    {
        $userId = session()->get('user_id');
        
        $data = [
            'title'            => 'Dashboard',
            'services'         => $this->serviceModel->getActiveServices(),
            'recent_requests'  => $this->serviceRequestModel->getByUserId($userId),
            'unread_notif'     => $this->notificationModel->getUnreadCount($userId),
        ];

        return view('customer/dashboard', $data);
    }

    /**
     * List services
     */
    public function services()
    {
        $data = [
            'title'    => 'Layanan Kami',
            'services' => $this->serviceModel->getActiveServices(),
        ];

        return view('customer/services', $data);
    }

    /**
     * Service detail with requirements
     */
    public function serviceDetail($id)
    {
        $service = $this->serviceModel->getWithRequirements($id);
        
        if (!$service) {
            return redirect()->to('/customer/services')->with('error', 'Layanan tidak ditemukan.');
        }

        $data = [
            'title'   => $service['name'],
            'service' => $service,
        ];

        return view('customer/service_detail', $data);
    }

    /**
     * Submit service request
     */
    public function submitRequest()
    {
        $userId = session()->get('user_id');
        $serviceId = $this->request->getPost('service_id');
        $notes = $this->request->getPost('notes');

        // Validate service
        $service = $this->serviceModel->find($serviceId);
        if (!$service) {
            return redirect()->back()->with('error', 'Layanan tidak ditemukan.');
        }

        // Create request
        $requestId = $this->serviceRequestModel->insert([
            'user_id'    => $userId,
            'service_id' => $serviceId,
            'notes'      => $notes,
            'status'     => 'pending',
        ]);

        if ($requestId) {
            // Handle file uploads
            $files = $this->request->getFiles();
            if (isset($files['documents'])) {
                foreach ($files['documents'] as $key => $file) {
                    if ($file->isValid() && !$file->hasMoved()) {
                        $requirementId = $this->request->getPost('requirement_id')[$key] ?? null;
                        $this->documentModel->saveDocument($requestId, $file, $requirementId);
                    }
                }
            }

            // Create status history
            $historyModel = new RequestStatusHistoryModel();
            $historyModel->insert([
                'service_request_id' => $requestId,
                'status'             => 'pending',
                'notes'              => 'Permintaan diajukan',
                'changed_by'         => $userId,
            ]);

            return redirect()->to('/customer/my-requests')->with('success', 'Permintaan layanan berhasil diajukan!');
        }

        return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    /**
     * Upload document
     */
    public function uploadDocument()
    {
        $requestId = $this->request->getPost('request_id');
        $requirementId = $this->request->getPost('requirement_id');

        $request = $this->serviceRequestModel->find($requestId);
        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak.']);
        }

        $file = $this->request->getFile('document');
        if ($file->isValid() && !$file->hasMoved()) {
            $docId = $this->documentModel->saveDocument($requestId, $file, $requirementId);
            return $this->response->setJSON(['success' => true, 'message' => 'Dokumen berhasil diupload.', 'doc_id' => $docId]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Upload gagal.']);
    }

    /**
     * My requests history
     */
    public function myRequests()
    {
        $userId = session()->get('user_id');

        $data = [
            'title'    => 'Permintaan Saya',
            'requests' => $this->serviceRequestModel->getByUserId($userId),
        ];

        return view('customer/my_requests', $data);
    }

    /**
     * Request detail
     */
    public function requestDetail($id)
    {
        $request = $this->serviceRequestModel->getWithDetails($id);
        
        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $data = [
            'title'   => 'Detail Permintaan #' . $id,
            'request' => $request,
        ];

        return view('customer/request_detail', $data);
    }

    /**
     * Select delivery option
     */
    public function selectDelivery($id)
    {
        $request = $this->serviceRequestModel->find($id);
        
        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $deliveryOption = $this->request->getPost('delivery_option');
        $deliveryAddress = $this->request->getPost('delivery_address');

        $this->serviceRequestModel->update($id, [
            'delivery_option'  => $deliveryOption,
            'delivery_address' => $deliveryOption === 'antar' ? $deliveryAddress : null,
        ]);

        // Update status
        $newStatus = $deliveryOption === 'antar' ? 'diantar' : 'diambil';
        $this->serviceRequestModel->updateStatus($id, $newStatus, session()->get('user_id'), 'Pelanggan memilih: ' . ($deliveryOption === 'antar' ? 'Diantar' : 'Diambil sendiri'));

        return redirect()->to('/customer/request/' . $id)->with('success', 'Pilihan pengiriman berhasil disimpan.');
    }

    /**
     * Change service request
     */
    public function changeService($id)
    {
        $request = $this->serviceRequestModel->find($id);
        
        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        // Only allow change if status is pending
        if ($request['status'] !== 'pending') {
            return redirect()->to('/customer/request/' . $id)->with('error', 'Layanan tidak dapat diubah karena sedang diproses.');
        }

        $newServiceId = $this->request->getPost('service_id');
        $service = $this->serviceModel->find($newServiceId);

        if (!$service) {
            return redirect()->back()->with('error', 'Layanan tidak ditemukan.');
        }

        $this->serviceRequestModel->update($id, [
            'service_id' => $newServiceId,
        ]);

        return redirect()->to('/customer/request/' . $id)->with('success', 'Layanan berhasil diubah.');
    }

    /**
     * View notifications
     */
    public function notifications()
    {
        $userId = session()->get('user_id');

        $data = [
            'title'         => 'Notifikasi',
            'notifications' => $this->notificationModel->getByUserId($userId),
        ];

        // Mark all as read
        $this->notificationModel->markAllAsRead($userId);

        return view('customer/notifications', $data);
    }

    /**
     * Chat with admin
     */
    public function chat($requestId)
    {
        $request = $this->serviceRequestModel->find($requestId);
        
        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        // Mark messages as read
        $this->chatMessageModel->markAsRead($requestId, session()->get('user_id'));

        $data = [
            'title'    => 'Chat - Permintaan #' . $requestId,
            'request'  => $request,
            'messages' => $this->chatMessageModel->getByRequestId($requestId),
        ];

        return view('customer/chat', $data);
    }

    /**
     * Send chat message
     */
    public function sendMessage($requestId)
    {
        $request = $this->serviceRequestModel->find($requestId);
        
        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak.']);
        }

        $message = $this->request->getPost('message');
        if (empty($message)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesan tidak boleh kosong.']);
        }

        $messageId = $this->chatMessageModel->sendMessage($requestId, session()->get('user_id'), $message);

        return $this->response->setJSON(['success' => true, 'message_id' => $messageId]);
    }
}
