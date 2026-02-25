<?php

namespace App\Controllers;

use App\Models\ServiceModel;
use App\Models\ServiceRequirementModel;
use App\Models\ServiceRequestModel;
use App\Models\DocumentModel;
use App\Models\NotificationModel;
use App\Models\ChatMessageModel;
use App\Models\RequestStatusHistoryModel;
use App\Models\PaymentSettingModel;

class CustomerController extends BaseController
{
    protected $serviceModel;
    protected $serviceRequirementModel;
    protected $serviceRequestModel;
    protected $documentModel;
    protected $notificationModel;
    protected $chatMessageModel;
    protected $paymentSettingModel;

    public function __construct()
    {
        $this->serviceModel = new ServiceModel();
        $this->serviceRequirementModel = new ServiceRequirementModel();
        $this->serviceRequestModel = new ServiceRequestModel();
        $this->documentModel = new DocumentModel();
        $this->notificationModel = new NotificationModel();
        $this->chatMessageModel = new ChatMessageModel();
        $this->paymentSettingModel = new PaymentSettingModel();
    }

    /**
     * Customer dashboard
     */
    public function dashboard()
    {
        $userId = session()->get('user_id');

        $data = [
            'title' => 'Dashboard',
            'services' => $this->serviceModel->getActiveServices(),
            'recent_requests' => $this->serviceRequestModel->getByUserId($userId),
            'unread_notif' => $this->notificationModel->getUnreadCount($userId),
        ];

        return view('customer/dashboard', $data);
    }

    /**
     * List services
     */
    public function services()
    {
        $data = [
            'title' => 'Layanan Kami',
            'services' => $this->serviceModel->getActiveServices(),
        ];

        return view('customer/services', $data);
    }

    /**
     * Service detail with requirements - Step 1 form
     */
    public function serviceDetail($id)
    {
        $service = $this->serviceModel->getWithRequirements($id);

        if (!$service) {
            return redirect()->to('/customer/services')->with('error', 'Layanan tidak ditemukan.');
        }

        $data = [
            'title' => $service['name'],
            'service' => $service,
        ];

        return view('customer/service_detail', $data);
    }

    /**
     * Step 1: Submit initial request (no polisi + STNK depan)
     */
    public function submitInitial()
    {
        $userId = session()->get('user_id');
        $serviceId = $this->request->getPost('service_id');
        $noPolisi = strtoupper($this->request->getPost('no_polisi'));
        $notes = $this->request->getPost('notes');

        // Validate service
        $service = $this->serviceModel->find($serviceId);
        if (!$service) {
            return redirect()->back()->with('error', 'Layanan tidak ditemukan.');
        }

        // Validate STNK front photo
        $stnkFile = $this->request->getFile('stnk_front');
        if (!$stnkFile || !$stnkFile->isValid()) {
            return redirect()->back()->with('error', 'Foto STNK tampak depan wajib diupload.');
        }

        // Upload STNK front photo
        $stnkName = $stnkFile->getRandomName();
        $stnkFile->move(WRITEPATH . 'uploads/stnk', $stnkName);
        $stnkPath = 'uploads/stnk/' . $stnkName;

        // Create request with status menunggu_estimasi
        $requestId = $this->serviceRequestModel->insert([
            'user_id' => $userId,
            'service_id' => $serviceId,
            'no_polisi' => $noPolisi,
            'stnk_front_photo' => $stnkPath,
            'notes' => $notes,
            'status' => 'menunggu_estimasi',
            'payment_status' => 'unpaid',
        ]);

        if ($requestId) {
            // Create status history
            $historyModel = new RequestStatusHistoryModel();
            $historyModel->insert([
                'service_request_id' => $requestId,
                'status' => 'menunggu_estimasi',
                'notes' => 'Permintaan diajukan - No. Polisi: ' . $noPolisi,
                'changed_by' => $userId,
            ]);

            return redirect()->to('/customer/request/' . $requestId . '/waiting')->with('success', 'Permintaan berhasil diajukan! Menunggu estimasi dari admin.');
        }

        return redirect()->back()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
    }

    /**
     * Step 1b: Waiting for admin estimate
     */
    public function waitingEstimate($id)
    {
        $request = $this->serviceRequestModel->getWithDetails($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        // If estimate already sent, redirect to confirm page
        if ($request['status'] === 'estimasi_dikirim') {
            return redirect()->to('/customer/request/' . $id . '/confirm');
        }

        $data = [
            'title' => 'Menunggu Estimasi #' . str_pad($id, 5, '0', STR_PAD_LEFT),
            'request' => $request,
        ];

        return view('customer/waiting_estimate', $data);
    }

    /**
     * Step 2: Confirm/reject estimate
     */
    public function confirmEstimate($id)
    {
        $request = $this->serviceRequestModel->getWithDetails($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        if ($request['status'] !== 'estimasi_dikirim') {
            return redirect()->to('/customer/request/' . $id)->with('error', 'Status permintaan tidak sesuai.');
        }

        $data = [
            'title' => 'Konfirmasi Estimasi #' . str_pad($id, 5, '0', STR_PAD_LEFT),
            'request' => $request,
        ];

        return view('customer/confirm_estimate', $data);
    }

    /**
     * Step 2a: Approve estimate
     */
    public function approveEstimate($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        if ($request['status'] !== 'estimasi_dikirim') {
            return redirect()->to('/customer/request/' . $id)->with('error', 'Status permintaan tidak sesuai.');
        }

        $this->serviceRequestModel->updateStatus(
            $id,
            'menunggu_pembayaran',
            session()->get('user_id'),
            'Customer menyetujui estimasi biaya'
        );

        return redirect()->to('/customer/request/' . $id . '/payment')->with('success', 'Estimasi disetujui! Silakan pilih metode pembayaran.');
    }

    /**
     * Step 2b: Cancel request
     */
    public function cancelRequest($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $this->serviceRequestModel->updateStatus(
            $id,
            'dibatalkan',
            session()->get('user_id'),
            'Customer membatalkan permintaan'
        );

        return redirect()->to('/customer/my-requests')->with('success', 'Permintaan berhasil dibatalkan.');
    }

    /**
     * Step 3: Select payment method
     */
    public function selectPayment($id)
    {
        $request = $this->serviceRequestModel->getWithDetails($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        if ($request['status'] !== 'menunggu_pembayaran') {
            return redirect()->to('/customer/request/' . $id)->with('error', 'Status permintaan tidak sesuai.');
        }

        $data = [
            'title' => 'Pilih Metode Pembayaran',
            'request' => $request,
        ];

        return view('customer/select_payment', $data);
    }

    /**
     * Step 4: Payment proof page (after selecting method)
     */
    public function paymentPage($id)
    {
        $request = $this->serviceRequestModel->getWithDetails($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $method = $this->request->getGet('method') ?? $request['payment_method'];

        if (!$method || !in_array($method, ['qris', 'transfer', 'cash'])) {
            return redirect()->to('/customer/request/' . $id . '/payment')->with('error', 'Metode pembayaran tidak valid.');
        }

        $data = [
            'title' => 'Pembayaran - ' . strtoupper($method),
            'request' => $request,
            'method' => $method,
            'qris_image' => $this->paymentSettingModel->getQrisImage(),
            'bank_accounts' => $this->paymentSettingModel->getBankAccounts(),
        ];

        return view('customer/payment_proof', $data);
    }

    /**
     * Step 4: Submit payment
     */
    public function submitPayment($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $method = $this->request->getPost('payment_method');

        if (!in_array($method, ['qris', 'transfer', 'cash'])) {
            return redirect()->back()->with('error', 'Metode pembayaran tidak valid.');
        }

        $updateData = [
            'payment_method' => $method,
            'payment_status' => 'pending',
        ];

        // Handle payment proof upload (for qris and transfer)
        if (in_array($method, ['qris', 'transfer'])) {
            $proofFile = $this->request->getFile('payment_proof');
            if ($proofFile && $proofFile->isValid() && !$proofFile->hasMoved()) {
                $proofName = $proofFile->getRandomName();
                $proofFile->move(WRITEPATH . 'uploads/payment', $proofName);
                $updateData['payment_proof'] = 'uploads/payment/' . $proofName;
            } else {
                return redirect()->back()->with('error', 'Bukti pembayaran wajib diupload.');
            }
        }

        $this->serviceRequestModel->update($id, $updateData);

        // Update status
        $statusNote = 'Pembayaran via ' . strtoupper($method);
        if ($method === 'cash') {
            $statusNote .= ' - Bayar langsung di kantor';
        }

        // All methods require admin confirmation before upload-docs
        $this->serviceRequestModel->updateStatus(
            $id,
            'menunggu_konfirmasi_pembayaran',
            session()->get('user_id'),
            $statusNote
        );

        return redirect()->to('/customer/request/' . $id . '/waiting-payment')->with('success', 'Pembayaran berhasil dikonfirmasi! Menunggu verifikasi dari admin.');
    }

    /**
     * Step 5: Upload remaining documents page
     */
    public function uploadRemainingDocs($id)
    {
        $request = $this->serviceRequestModel->getWithDetails($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        if (!in_array($request['status'], ['upload_dokumen', 'menunggu_estimasi', 'estimasi_dikirim'])) {
            // Allow viewing even if already submitted, but show as read-only
        }

        $data = [
            'title' => 'Upload Dokumen',
            'request' => $request,
        ];

        return view('customer/upload_documents', $data);
    }

    /**
     * Step 5: Submit remaining documents
     */
    public function submitRemainingDocs($id)
    {
        $request = $this->serviceRequestModel->find($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        $uploaded = false;

        // Upload STNK Belakang
        $stnkBack = $this->request->getFile('stnk_belakang');
        if ($stnkBack && $stnkBack->isValid() && !$stnkBack->hasMoved()) {
            $this->documentModel->saveDocumentWithType($id, $stnkBack, 'stnk_belakang');
            $uploaded = true;
        }

        // Upload KTP
        $ktp = $this->request->getFile('ktp');
        if ($ktp && $ktp->isValid() && !$ktp->hasMoved()) {
            $this->documentModel->saveDocumentWithType($id, $ktp, 'ktp');
            $uploaded = true;
        }

        // Upload BPKB (optional)
        $bpkb = $this->request->getFile('bpkb');
        if ($bpkb && $bpkb->isValid() && !$bpkb->hasMoved()) {
            $this->documentModel->saveDocumentWithType($id, $bpkb, 'bpkb');
            $uploaded = true;
        }

        if (!$uploaded) {
            return redirect()->back()->with('error', 'Minimal upload STNK Belakang dan KTP.');
        }

        // Update status to masuk_birojasa (first process step)
        $this->serviceRequestModel->updateStatus(
            $id,
            'masuk_birojasa',
            session()->get('user_id'),
            'Dokumen lengkap telah diupload oleh customer'
        );

        return redirect()->to('/customer/request/' . $id)->with('success', 'Dokumen berhasil diupload! Berkas Anda sedang diproses.');
    }

    /**
     * Submit service request (legacy - redirects to new flow)
     */
    public function submitRequest()
    {
        // Redirect to service detail for new flow
        $serviceId = $this->request->getPost('service_id');
        return redirect()->to('/customer/service/' . $serviceId);
    }

    /**
     * Upload document
     */
    public function uploadDocument()
    {
        $requestId = $this->request->getPost('request_id');
        $requirementId = $this->request->getPost('requirement_id');
        $docType = $this->request->getPost('doc_type');

        $request = $this->serviceRequestModel->find($requestId);
        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return $this->response->setJSON(['success' => false, 'message' => 'Akses ditolak.']);
        }

        $file = $this->request->getFile('document');
        if ($file->isValid() && !$file->hasMoved()) {
            if ($docType) {
                $docId = $this->documentModel->saveDocumentWithType($requestId, $file, $docType, $requirementId);
            } else {
                $docId = $this->documentModel->saveDocument($requestId, $file, $requirementId);
            }
            return $this->response->setJSON(['success' => true, 'message' => 'Dokumen berhasil diupload.', 'doc_id' => $docId]);
        }

        return $this->response->setJSON(['success' => false, 'message' => 'Upload gagal.']);
    }

    /**
     * Step 4b: Waiting for admin to confirm payment
     */
    public function waitingPaymentConfirmation($id)
    {
        $request = $this->serviceRequestModel->getWithDetails($id);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        // If already confirmed by admin, redirect to upload-docs
        if ($request['status'] === 'upload_dokumen') {
            return redirect()->to('/customer/request/' . $id . '/upload-docs');
        }

        // If somehow reverted, redirect to payment page
        if ($request['status'] === 'menunggu_pembayaran') {
            return redirect()->to('/customer/request/' . $id . '/payment');
        }

        $data = [
            'title' => 'Menunggu Konfirmasi Pembayaran',
            'request' => $request,
        ];

        return view('customer/waiting_payment', $data);
    }

    /**
     * My requests history
     */
    public function myRequests()
    {
        $userId = session()->get('user_id');

        $data = [
            'title' => 'Permintaan Saya',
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

        // Redirect to appropriate step page based on status
        switch ($request['status']) {
            case 'menunggu_estimasi':
                return redirect()->to('/customer/request/' . $id . '/waiting');
            case 'estimasi_dikirim':
                return redirect()->to('/customer/request/' . $id . '/confirm');
            case 'menunggu_pembayaran':
                return redirect()->to('/customer/request/' . $id . '/payment');
            case 'menunggu_konfirmasi_pembayaran':
                return redirect()->to('/customer/request/' . $id . '/waiting-payment');
            case 'upload_dokumen':
                return redirect()->to('/customer/request/' . $id . '/upload-docs');
        }

        $data = [
            'title' => 'Detail Permintaan #' . str_pad($id, 5, '0', STR_PAD_LEFT),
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
            'delivery_option' => $deliveryOption,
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

        // Only allow change if status is menunggu_estimasi
        if (!in_array($request['status'], ['menunggu_estimasi', 'pending'])) {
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
            'title' => 'Notifikasi',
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
        $request = $this->serviceRequestModel->getWithDetails($requestId);

        if (!$request || $request['user_id'] != session()->get('user_id')) {
            return redirect()->to('/customer/my-requests')->with('error', 'Permintaan tidak ditemukan.');
        }

        // Mark messages as read
        $this->chatMessageModel->markAsRead($requestId, session()->get('user_id'));

        $data = [
            'title' => 'Chat - Permintaan #' . $requestId,
            'request' => $request,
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
}
