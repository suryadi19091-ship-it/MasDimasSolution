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
                    <div class="col-sm-4 text-muted">Pelanggan</div>
                    <div class="col-sm-8 fw-semibold"><?= $request['customer_name'] ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Email</div>
                    <div class="col-sm-8"><?= $request['customer_email'] ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">No. Telepon</div>
                    <div class="col-sm-8"><?= $request['customer_phone'] ?: '-' ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Alamat</div>
                    <div class="col-sm-8"><?= $request['customer_address'] ?: '-' ?></div>
                </div>
                <hr>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Layanan</div>
                    <div class="col-sm-8 fw-semibold text-primary"><?= $request['service_name'] ?></div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Tanggal Pengajuan</div>
                    <div class="col-sm-8"><?= date('d M Y, H:i', strtotime($request['created_at'])) ?></div>
                </div>
                <?php if ($request['notes']): ?>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">Catatan Pelanggan</div>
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
        
        <!-- Documents -->
        <?php if (!empty($request['documents'])): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-paperclip me-2"></i>Dokumen</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($request['documents'] as $doc): ?>
                            <div class="col-md-6">
                                <a href="<?= base_url('writable/' . $doc['file_path']) ?>" target="_blank" class="text-decoration-none">
                                    <div class="d-flex align-items-center p-3 bg-light rounded">
                                        <i class="bi bi-file-earmark-arrow-down text-primary fs-3 me-3"></i>
                                        <div class="flex-grow-1">
                                            <div class="fw-semibold text-dark"><?= $doc['original_name'] ?></div>
                                            <small class="text-muted"><?= date('d M Y', strtotime($doc['uploaded_at'])) ?></small>
                                        </div>
                                    </div>
                                </a>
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
        <!-- Update Status -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="bi bi-arrow-repeat me-2"></i>Update Status</h5>
            </div>
            <div class="card-body">
                <form action="/admin/request/<?= $request['id'] ?>/status" method="POST">
                    <?= csrf_field() ?>
                    
                    <div class="mb-3">
                        <label for="status" class="form-label">Status Baru</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Pilih Status</option>
                            <option value="pending" <?= $request['status'] === 'pending' ? 'selected' : '' ?>>Menunggu Proses</option>
                            <option value="diproses" <?= $request['status'] === 'diproses' ? 'selected' : '' ?>>Sedang Diproses</option>
                            <option value="selesai" <?= $request['status'] === 'selesai' ? 'selected' : '' ?>>Telah Selesai</option>
                            <option value="menunggu_konfirmasi" <?= $request['status'] === 'menunggu_konfirmasi' ? 'selected' : '' ?>>Konfirmasi Pengambilan</option>
                            <option value="diantar" <?= $request['status'] === 'diantar' ? 'selected' : '' ?>>Sedang Diantar</option>
                            <option value="diambil" <?= $request['status'] === 'diambil' ? 'selected' : '' ?>>Sudah Diambil</option>
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Tambahkan catatan..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>Update Status
                    </button>
                </form>
            </div>
        </div>
        
        <!-- Actions -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <a href="/admin/chat/<?= $request['id'] ?>" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-chat-dots me-2"></i>Chat dengan Pelanggan
                </a>
                <a href="/admin/requests" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>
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
