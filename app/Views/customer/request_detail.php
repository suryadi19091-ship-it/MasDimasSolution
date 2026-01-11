<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$statusColors = [
    'pending' => 'warning',
    'diproses' => 'info',
    'selesai' => 'success',
    'menunggu_konfirmasi' => 'primary',
    'diantar' => 'info',
    'diambil' => 'success',
];
$statusLabels = [
    'pending' => 'Menunggu Proses',
    'diproses' => 'Sedang Diproses',
    'selesai' => 'Telah Selesai',
    'menunggu_konfirmasi' => 'Konfirmasi Pengambilan',
    'diantar' => 'Sedang Diantar',
    'diambil' => 'Sudah Diambil',
];
?>

<div class="row">
    <div class="col-lg-8">
        <!-- Request Info -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Permintaan #<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?>
                </h5>
                <span class="badge bg-<?= $statusColors[$request['status']] ?? 'secondary' ?> fs-6">
                    <?= $statusLabels[$request['status']] ?? $request['status'] ?>
                </span>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Layanan</div>
                    <div class="col-sm-8 fw-semibold"><?= $request['service_name'] ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Tanggal Pengajuan</div>
                    <div class="col-sm-8"><?= date('d M Y, H:i', strtotime($request['created_at'])) ?></div>
                </div>
                <?php if ($request['notes']): ?>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Catatan</div>
                        <div class="col-sm-8"><?= $request['notes'] ?></div>
                    </div>
                <?php endif; ?>
                <?php if ($request['delivery_option']): ?>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Opsi Pengambilan</div>
                        <div class="col-sm-8">
                            <span class="badge bg-<?= $request['delivery_option'] === 'antar' ? 'info' : 'success' ?>">
                                <?= $request['delivery_option'] === 'antar' ? 'Diantar ke Alamat' : 'Ambil di Kantor' ?>
                            </span>
                        </div>
                    </div>
                    <?php if ($request['delivery_option'] === 'antar' && $request['delivery_address']): ?>
                        <div class="row mb-3">
                            <div class="col-sm-4 text-muted">Alamat Pengiriman</div>
                            <div class="col-sm-8"><?= $request['delivery_address'] ?></div>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Delivery Option (if status is selesai and no delivery option yet) -->
        <?php if ($request['status'] === 'selesai' && !$request['delivery_option']): ?>
            <div class="card border-0 shadow-sm mb-4 border-primary" style="border-left: 4px solid #2563eb !important;">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-question-circle me-2"></i>Pilih Opsi Pengambilan Dokumen</h5>
                </div>
                <div class="card-body">
                    <p>Dokumen Anda telah selesai diproses. Silakan pilih bagaimana Anda ingin menerima dokumen:</p>
                    
                    <form action="/customer/request/<?= $request['id'] ?>/delivery" method="POST">
                        <?= csrf_field() ?>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="delivery_option" id="ambil" value="ambil" checked>
                            <label class="form-check-label" for="ambil">
                                <strong>Ambil di Kantor</strong><br>
                                <small class="text-muted">Ambil dokumen langsung di kantor Mas Dimas Solutions</small>
                            </label>
                        </div>
                        
                        <div class="form-check mb-3">
                            <input class="form-check-input" type="radio" name="delivery_option" id="antar" value="antar">
                            <label class="form-check-label" for="antar">
                                <strong>Antar ke Alamat</strong><br>
                                <small class="text-muted">Dokumen akan dikirim ke alamat Anda via kurir</small>
                            </label>
                        </div>
                        
                        <div id="addressField" class="mb-3" style="display: none;">
                            <label for="delivery_address" class="form-label">Alamat Pengiriman</label>
                            <textarea class="form-control" id="delivery_address" name="delivery_address" rows="3" placeholder="Masukkan alamat lengkap..."><?= $request['customer_address'] ?></textarea>
                        </div>
                        
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Pilihan
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Documents -->
        <?php if (!empty($request['documents'])): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-paperclip me-2"></i>Dokumen Terlampir</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($request['documents'] as $doc): ?>
                            <div class="col-md-6">
                                <div class="d-flex align-items-center p-3 bg-light rounded">
                                    <i class="bi bi-file-earmark text-primary fs-3 me-3"></i>
                                    <div class="flex-grow-1">
                                        <div class="fw-semibold"><?= $doc['original_name'] ?></div>
                                        <small class="text-muted"><?= date('d M Y', strtotime($doc['uploaded_at'])) ?></small>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Status History -->
        <?php if (!empty($request['status_history'])): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Status</h5>
                </div>
                <div class="card-body">
                    <div class="timeline">
                        <?php foreach ($request['status_history'] as $history): ?>
                            <div class="timeline-item">
                                <div class="timeline-marker bg-<?= $statusColors[$history['status']] ?? 'secondary' ?>"></div>
                                <div class="timeline-content">
                                    <div class="d-flex justify-content-between">
                                        <strong><?= $statusLabels[$history['status']] ?? $history['status'] ?></strong>
                                        <small class="text-muted"><?= date('d M Y, H:i', strtotime($history['created_at'])) ?></small>
                                    </div>
                                    <?php if ($history['notes']): ?>
                                        <p class="text-muted mb-0 mt-1"><?= $history['notes'] ?></p>
                                    <?php endif; ?>
                                    <small class="text-muted">oleh <?= $history['changed_by_name'] ?></small>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>
    
    <div class="col-lg-4">
        <!-- Actions -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <a href="/customer/chat/<?= $request['id'] ?>" class="btn btn-primary w-100 mb-2">
                    <i class="bi bi-chat-dots me-2"></i>Chat dengan Admin
                </a>
                <a href="/customer/my-requests" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
        
        <!-- Change Service (only if pending) -->
        <?php if ($request['status'] === 'pending'): ?>
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h6 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>Ganti Layanan</h6>
                </div>
                <div class="card-body">
                    <form action="/customer/request/<?= $request['id'] ?>/change-service" method="POST">
                        <?= csrf_field() ?>
                        <input type="hidden" name="service_id" id="change_service_id">
                        <p class="text-muted small">Anda dapat mengubah layanan selama status masih menunggu proses.</p>
                        <button type="button" class="btn btn-outline-warning w-100" data-bs-toggle="modal" data-bs-target="#changeServiceModal">
                            <i class="bi bi-arrow-repeat me-2"></i>Ganti Layanan
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .timeline {
        position: relative;
        padding-left: 30px;
    }
    
    .timeline-item {
        position: relative;
        padding-bottom: 1.5rem;
        border-left: 2px solid #e2e8f0;
        padding-left: 20px;
        margin-left: 8px;
    }
    
    .timeline-item:last-child {
        border-left: 2px solid transparent;
        padding-bottom: 0;
    }
    
    .timeline-marker {
        position: absolute;
        left: -9px;
        top: 0;
        width: 16px;
        height: 16px;
        border-radius: 50%;
        border: 3px solid white;
        box-shadow: 0 0 0 2px #e2e8f0;
    }
</style>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Toggle address field based on delivery option
    document.querySelectorAll('input[name="delivery_option"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const addressField = document.getElementById('addressField');
            if (this.value === 'antar') {
                addressField.style.display = 'block';
                document.getElementById('delivery_address').required = true;
            } else {
                addressField.style.display = 'none';
                document.getElementById('delivery_address').required = false;
            }
        });
    });
</script>
<?= $this->endSection() ?>
