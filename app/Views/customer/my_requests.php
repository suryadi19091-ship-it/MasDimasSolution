<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Permintaan Saya</h4>
    <a href="/customer/services" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Ajukan Baru
    </a>
</div>

<?php if (empty($requests)): ?>
    <div class="card border-0 shadow-sm">
        <div class="card-body text-center py-5">
            <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
            <h5 class="mt-3 text-muted">Belum ada permintaan</h5>
            <p class="text-muted">Anda belum mengajukan permintaan layanan.</p>
            <a href="/customer/services" class="btn btn-primary">
                <i class="bi bi-plus-circle me-2"></i>Ajukan Sekarang
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="row g-3">
        <?php foreach ($requests as $req): ?>
            <div class="col-md-6 col-lg-4">
                <a href="/customer/request/<?= $req['id'] ?>" class="text-decoration-none">
                    <div class="card border-0 shadow-sm h-100 request-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between mb-2">
                                <h6 class="text-primary mb-0">#<?= str_pad($req['id'], 5, '0', STR_PAD_LEFT) ?></h6>
                                <span
                                    class="badge bg-<?= \App\Models\RequestStatusHistoryModel::getStatusColor($req['status']) ?>">
                                    <?= \App\Models\RequestStatusHistoryModel::getStatusLabel($req['status']) ?>
                                </span>
                            </div>
                            <div class="fw-semibold text-dark mb-1"><?= $req['service_name'] ?></div>
                            <?php if ($req['no_polisi']): ?>
                                <div class="text-muted small mb-2">
                                    <i class="bi bi-car-front me-1"></i><?= $req['no_polisi'] ?>
                                </div>
                            <?php endif; ?>
                            <?php if ($req['total_amount']): ?>
                                <div class="text-primary fw-semibold small">
                                    Rp <?= number_format($req['total_amount'], 0, ',', '.') ?>
                                </div>
                            <?php endif; ?>
                            <div class="text-muted small mt-2">
                                <i class="bi bi-clock me-1"></i><?= date('d M Y, H:i', strtotime($req['created_at'])) ?>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<style>
    .request-card {
        transition: all 0.3s ease;
    }

    .request-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
    }
</style>
<?= $this->endSection() ?>