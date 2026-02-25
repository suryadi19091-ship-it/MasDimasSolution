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
use App\Models\PaymentSettingModel;

class AdminController extends BaseController
{
    protected $serviceModel;
    protected $serviceRequirementModel;
    protected $serviceRequestModel;
    protected $documentModel;
    protected $notificationModel;
    protected $chatMessageModel;
    protected $userModel;
    protected $paymentSettingModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        $this->serviceRequirementModel = new ServiceRequirementModel();
        $this->serviceRequestModel = new ServiceRequestModel();
        $this->documentModel = new DocumentModel();
        $this->notificationModel = new NotificationModel();
        $this->chatMessageModel = new ChatMessageModel();
        $this->userModel = new UserModel();
        $this->paymentSettingModel = new PaymentSettingModel();
    }

    /**
     * Admin dashboard
     */
    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Admin',
            'total_requests' => $this->serviceRequestModel->countByStatus(),
            'pending_count' => $this->serviceRequestModel->countByStatus('menunggu_estimasi'),
            'processing_count' => $this->serviceRequestModel->countByStatus('masuk_birojasa'),
            'completed_count' => $this->serviceRequestModel->countByStatus('selesai_pengurusan'),
            'recent_requests' => $this->serviceRequestModel->getAllWithDetails(),
            'total_customers' => $this->userModel->where('role', 'customer')->countAllResults(),
            'total_services' => $this->serviceModel->countAllResults(),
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
            'title' => 'Daftar Permintaan',
            'requests' => $status ? $this->serviceRequestModel->getByStatus($status) : $this->serviceRequestModel->getAllWithDetails(),
            'filter' => $status,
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
            'title' => 'Detail Permintaan #' . str_pad($id, 5, '0', STR_PAD_LEFT),
            'request' => $request,
            'services' => $this->serviceModel->getActiveServices(),
            'process_steps' => ServiceRequestModel::getProcessSteps($request['service_category'] ?? 'perpanjangan'),
        ];

        return view('admin/request_detail', $data);
    }

    /**
     * Submit estimate (tax + service fee)
     */
    public function submitEstimate($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request) {
            return redirect()->to('/admin/requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $estimatedTax = $this->request->getPost('estimated_tax');
        $serviceFee = $this->request->getPost('service_fee');
        $totalAmount = floatval($estimatedTax) + floatval($serviceFee);

        $this->serviceRequestModel->update($id, [
            'estimated_tax' => $estimatedTax,
            'service_fee' => $serviceFee,
            'total_amount' => $totalAmount,
        ]);

        $this->serviceRequestModel->updateStatus(
            $id,
            'estimasi_dikirim',
            session()->get('user_id'),
            'Estimasi biaya: Pajak Rp ' . number_format($estimatedTax, 0, ',', '.') . ' + Jasa Rp ' . number_format($serviceFee, 0, ',', '.') . ' = Total Rp ' . number_format($totalAmount, 0, ',', '.')
        );

        return redirect()->to('/admin/request/' . $id)->with('success', 'Estimasi biaya berhasil dikirim ke customer.');
    }

    /**
     * Confirm payment
     */
    public function confirmPayment($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request) {
            return redirect()->to('/admin/requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $this->serviceRequestModel->update($id, [
            'payment_status' => 'confirmed',
        ]);

        $this->serviceRequestModel->updateStatus(
            $id,
            'upload_dokumen',
            session()->get('user_id'),
            'Pembayaran dikonfirmasi oleh admin — LOLOS'
        );

        return redirect()->to('/admin/request/' . $id)->with('success', 'Pembayaran berhasil dikonfirmasi (Lolos).');
    }

    /**
     * Reject payment — return customer to payment page
     */
    public function rejectPayment($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request) {
            return redirect()->to('/admin/requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $this->serviceRequestModel->update($id, [
            'payment_status' => 'pending',
            'payment_proof' => null,
        ]);

        $this->serviceRequestModel->updateStatus(
            $id,
            'menunggu_pembayaran',
            session()->get('user_id'),
            'Pembayaran ditolak oleh admin — Tidak Lolos. Customer diminta upload ulang bukti.'
        );

        return redirect()->to('/admin/request/' . $id)->with('success', 'Pembayaran ditolak. Customer dikembalikan ke halaman pembayaran.');
    }

    /**
     * Update process status with photo proof
     */
    public function updateProcessStatus($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request) {
            return redirect()->to('/admin/requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $status = $this->request->getPost('status');
        $notes = $this->request->getPost('notes');
        $photoProof = null;

        // Handle photo upload
        $photoFile = $this->request->getFile('photo_proof');
        if ($photoFile && $photoFile->isValid() && !$photoFile->hasMoved()) {
            $photoName = $photoFile->getRandomName();
            $photoFile->move(WRITEPATH . 'uploads/process_photos', $photoName);
            $photoProof = 'uploads/process_photos/' . $photoName;
        }

        $this->serviceRequestModel->updateStatus($id, $status, session()->get('user_id'), $notes, $photoProof);

        return redirect()->to('/admin/request/' . $id)->with('success', 'Status proses berhasil diperbarui.');
    }

    /**
     * Update request status (legacy)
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
            'title' => 'Kelola Layanan',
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
            'name' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty',
            'price' => 'permit_empty|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $serviceId = $this->serviceModel->insert([
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price') ?: 0,
            'icon' => $this->request->getPost('icon'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'service_category' => $this->request->getPost('service_category'),
        ]);

        // Add requirements
        $requirements = $this->request->getPost('requirements');
        if ($requirements) {
            foreach ($requirements as $req) {
                if (!empty($req['name'])) {
                    $this->serviceRequirementModel->insert([
                        'service_id' => $serviceId,
                        'requirement_name' => $req['name'],
                        'description' => $req['description'] ?? '',
                        'is_mandatory' => isset($req['mandatory']) ? 1 : 0,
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
            'title' => 'Edit Layanan',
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
            'name' => 'required|min_length[3]|max_length[100]',
            'description' => 'permit_empty',
            'price' => 'permit_empty|decimal',
        ];

        if (!$this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->serviceModel->update($id, [
            'name' => $this->request->getPost('name'),
            'description' => $this->request->getPost('description'),
            'price' => $this->request->getPost('price') ?: 0,
            'icon' => $this->request->getPost('icon'),
            'is_active' => $this->request->getPost('is_active') ? 1 : 0,
            'service_category' => $this->request->getPost('service_category'),
        ]);

        // Delete old requirements and add new ones
        $this->serviceRequirementModel->where('service_id', $id)->delete();

        $requirements = $this->request->getPost('requirements');
        if ($requirements) {
            foreach ($requirements as $req) {
                if (!empty($req['name'])) {
                    $this->serviceRequirementModel->insert([
                        'service_id' => $id,
                        'requirement_name' => $req['name'],
                        'description' => $req['description'] ?? '',
                        'is_mandatory' => isset($req['mandatory']) ? 1 : 0,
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
            'title' => 'Daftar Pelanggan',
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
            'title' => 'Notifikasi',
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
            'title' => 'Chat - Permintaan #' . $requestId,
            'request' => $request,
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

        $attachmentPath = null;
        $file = $this->request->getFile('attachment');
        if ($file && $file->isValid() && !$file->hasMoved()) {
            $newName = $file->getRandomName();
            $file->move(WRITEPATH . 'uploads/chat', $newName);
            $attachmentPath = 'uploads/chat/' . $newName;
        }

        $messageId = $this->chatMessageModel->sendMessage($requestId, session()->get('user_id'), $message, $attachmentPath);

        return $this->response->setJSON(['success' => true, 'message_id' => $messageId]);
    }

    /**
     * Payment settings page
     */
    public function paymentSettings()
    {
        $data = [
            'title' => 'Pengaturan Pembayaran',
            'qris_image' => $this->paymentSettingModel->getQrisImage(),
            'bank_accounts' => $this->paymentSettingModel->getBankAccounts(),
        ];

        return view('admin/payment_settings', $data);
    }

    /**
     * Save QRIS Image
     */
    public function saveQris()
    {
        $qrisFile = $this->request->getFile('qris_image');
        if ($qrisFile && $qrisFile->isValid() && !$qrisFile->hasMoved()) {
            $qrisName = $qrisFile->getRandomName();
            $qrisFile->move(WRITEPATH . 'uploads/settings', $qrisName);
            $this->paymentSettingModel->setQrisImage('uploads/settings/' . $qrisName);
            return redirect()->to('/admin/payment-settings')->with('success', 'QRIS berhasil diperbarui.');
        }
        return redirect()->to('/admin/payment-settings')->with('error', 'Gagal memproses gambar QRIS.');
    }

    /**
     * Add bank account
     */
    public function addBankAccount()
    {
        $bankAccounts = $this->paymentSettingModel->getBankAccounts();

        $bank = $this->request->getPost('bank');
        $accountNumber = $this->request->getPost('account_number');
        $accountName = $this->request->getPost('account_name');

        if (!empty($bank) && !empty($accountNumber)) {
            $bankAccounts[] = [
                'bank' => $bank,
                'account_number' => $accountNumber,
                'account_name' => $accountName ?? '',
            ];
            $this->paymentSettingModel->setBankAccounts($bankAccounts);
            return redirect()->to('/admin/payment-settings')->with('success', 'Rekening bank berhasil ditambahkan.');
        }

        return redirect()->to('/admin/payment-settings')->with('error', 'Data rekening tidak lengkap.');
    }

    /**
     * Delete bank account
     */
    public function deleteBankAccount($index)
    {
        $bankAccounts = $this->paymentSettingModel->getBankAccounts();

        if (isset($bankAccounts[$index])) {
            unset($bankAccounts[$index]);
            // Re-index array
            $bankAccounts = array_values($bankAccounts);
            $this->paymentSettingModel->setBankAccounts($bankAccounts);
            return redirect()->to('/admin/payment-settings')->with('success', 'Rekening bank berhasil dihapus.');
        }

        return redirect()->to('/admin/payment-settings')->with('error', 'Rekening tidak ditemukan.');
    }
}
