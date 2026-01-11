<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\ServiceRequirementModel;
use App\Models\ServiceRequestModel;
use App\Models\DocumentModel;
use App\Models\NotificationModel;
use App\Models\ChatMessageModel;
use App\Models\UserModel;
use App\Models\RequestStatusHistoryModel;

class AdminController extends BaseController
{
    protected $serviceModel;
    protected $serviceRequirementModel;
    protected $serviceRequestModel;
    protected $documentModel;
    protected $notificationModel;
    protected $chatMessageModel;
    protected $userModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        $this->serviceRequirementModel = new ServiceRequirementModel();
        $this->serviceRequestModel = new ServiceRequestModel();
        $this->documentModel = new DocumentModel();
        $this->notificationModel = new NotificationModel();
        $this->chatMessageModel = new ChatMessageModel();
        $this->userModel = new UserModel();
    }

    /**
     * Admin dashboard
     */
    public function dashboard()
    {
        $data = [
            'title'           => 'Dashboard Admin',
            'total_requests'  => $this->serviceRequestModel->countByStatus(),
            'pending_count'   => $this->serviceRequestModel->countByStatus('pending'),
            'processing_count'=> $this->serviceRequestModel->countByStatus('diproses'),
            'completed_count' => $this->serviceRequestModel->countByStatus('selesai'),
            'recent_requests' => $this->serviceRequestModel->getAllWithDetails(),
            'total_customers' => $this->userModel->where('role', 'customer')->countAllResults(),
            'total_services'  => $this->serviceModel->countAllResults(),
        ];

        return view('admin/dashboard', $data);
    }

    /**
     * List all requests
     */
    public function requests()
    {
        $status = $this->request->getGet('status');

        $data = [
            'title'    => 'Daftar Permintaan',
            'requests' => $status ? $this->serviceRequestModel->getByStatus($status) : $this->serviceRequestModel->getAllWithDetails(),
            'filter'   => $status,
        ];

        return view('admin/requests', $data);
    }

    /**
     * Request detail
     */
    public function requestDetail($id)
    {
        $request = $this->serviceRequestModel->getWithDetails($id);
        
        if (!$request) {
            return redirect()->to('/admin/requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $data = [
            'title'    => 'Detail Permintaan #' . $id,
            'request'  => $request,
            'services' => $this->serviceModel->getActiveServices(),
        ];

        return view('admin/request_detail', $data);
    }

    /**
     * Update request status
     */
    public function updateStatus($id)
    {
        $request = $this->serviceRequestModel->find($id);
        
        if (!$request) {
            return redirect()->to('/admin/requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $status = $this->request->getPost('status');
        $notes = $this->request->getPost('notes');

        $this->serviceRequestModel->updateStatus($id, $status, session()->get('user_id'), $notes);

        return redirect()->to('/admin/request/' . $id)->with('success', 'Status berhasil diperbarui.');
    }

    /**
     * List services
     */
    public function services()
    {
        $data = [
            'title'    => 'Kelola Layanan',
            'services' => $this->serviceModel->findAll(),
        ];

        return view('admin/services', $data);
    }

    /**
     * Add service form
     */
    public function addService()
    {
        $data = [
            'title' => 'Tambah Layanan',
        ];

        return view('admin/service_form', $data);
    }

    /**
     * Save new service
     */
    public function saveService()
    {
        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty',
            'price'       => 'permit_empty|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $serviceId = $this->serviceModel->insert([
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price') ?: 0,
            'icon'        => $this->request->getPost('icon'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        // Add requirements
        $requirements = $this->request->getPost('requirements');
        if ($requirements) {
            foreach ($requirements as $req) {
                if (!empty($req['name'])) {
                    $this->serviceRequirementModel->insert([
                        'service_id'       => $serviceId,
                        'requirement_name' => $req['name'],
                        'description'      => $req['description'] ?? '',
                        'is_mandatory'     => isset($req['mandatory']) ? 1 : 0,
                    ]);
                }
            }
        }

        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil ditambahkan.');
    }

    /**
     * Edit service form
     */
    public function editService($id)
    {
        $service = $this->serviceModel->getWithRequirements($id);
        
        if (!$service) {
            return redirect()->to('/admin/services')->with('error', 'Layanan tidak ditemukan.');
        }

        $data = [
            'title'   => 'Edit Layanan',
            'service' => $service,
        ];

        return view('admin/service_form', $data);
    }

    /**
     * Update service
     */
    public function updateService($id)
    {
        $service = $this->serviceModel->find($id);
        
        if (!$service) {
            return redirect()->to('/admin/services')->with('error', 'Layanan tidak ditemukan.');
        }

        $rules = [
            'name'        => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty',
            'price'       => 'permit_empty|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->serviceModel->update($id, [
            'name'        => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price'       => $this->request->getPost('price') ?: 0,
            'icon'        => $this->request->getPost('icon'),
            'is_active'   => $this->request->getPost('is_active') ? 1 : 0,
        ]);

        // Delete old requirements and add new ones
        $this->serviceRequirementModel->where('service_id', $id)->delete();

        $requirements = $this->request->getPost('requirements');
        if ($requirements) {
            foreach ($requirements as $req) {
                if (!empty($req['name'])) {
                    $this->serviceRequirementModel->insert([
                        'service_id'       => $id,
                        'requirement_name' => $req['name'],
                        'description'      => $req['description'] ?? '',
                        'is_mandatory'     => isset($req['mandatory']) ? 1 : 0,
                    ]);
                }
            }
        }

        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil diperbarui.');
    }

    /**
     * Delete service
     */
    public function deleteService($id)
    {
        $service = $this->serviceModel->find($id);
        
        if (!$service) {
            return redirect()->to('/admin/services')->with('error', 'Layanan tidak ditemukan.');
        }

        // Check if service has requests
        $hasRequests = $this->serviceRequestModel->where('service_id', $id)->countAllResults();
        if ($hasRequests > 0) {
            return redirect()->to('/admin/services')->with('error', 'Layanan tidak dapat dihapus karena masih memiliki permintaan.');
        }

        $this->serviceModel->delete($id);

        return redirect()->to('/admin/services')->with('success', 'Layanan berhasil dihapus.');
    }

    /**
     * List customers
     */
    public function customers()
    {
        $data = [
            'title'     => 'Daftar Pelanggan',
            'customers' => $this->userModel->where('role', 'customer')->findAll(),
        ];

        return view('admin/customers', $data);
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

        return view('admin/notifications', $data);
    }

    /**
     * Chat with customer
     */
    public function chat($requestId)
    {
        $request = $this->serviceRequestModel->getWithDetails($requestId);
        
        if (!$request) {
            return redirect()->to('/admin/requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        // Mark messages as read
        $this->chatMessageModel->markAsRead($requestId, session()->get('user_id'));

        $data = [
            'title'    => 'Chat - Permintaan #' . $requestId,
            'request'  => $request,
            'messages' => $this->chatMessageModel->getByRequestId($requestId),
        ];

        return view('admin/chat', $data);
    }

    /**
     * Send chat message
     */
    public function sendMessage($requestId)
    {
        $request = $this->serviceRequestModel->find($requestId);
        
        if (!$request) {
            return $this->response->setJSON(['success' => false, 'message' => 'Permintaan tidak ditemukan.']);
        }

        $message = $this->request->getPost('message');
        if (empty($message)) {
            return $this->response->setJSON(['success' => false, 'message' => 'Pesan tidak boleh kosong.']);
        }

        $messageId = $this->chatMessageModel->sendMessage($requestId, session()->get('user_id'), $message);

        return $this->response->setJSON(['success' => true, 'message_id' => $messageId]);
    }
}
