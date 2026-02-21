<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Stats Cards -->
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Total Permintaan</div>
                    <div class="fs-4 fw-bold"><?= $total_requests ?></div>
                </div>
                <i class="bi bi-file-earmark-text fs-3 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Menunggu Estimasi</div>
                    <div class="fs-4 fw-bold"><?= $pending_count ?></div>
                </div>
                <i class="bi bi-hourglass-split fs-3 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card info">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Sedang Diproses</div>
                    <div class="fs-4 fw-bold"><?= $processing_count ?></div>
                </div>
                <i class="bi bi-arrow-repeat fs-3 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <div class="small opacity-75">Selesai</div>
                    <div class="fs-4 fw-bold"><?= $completed_count ?></div>
                </div>
                <i class="bi bi-check-circle fs-3 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Summary Row -->
<div class="row g-3 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Pelanggan</div>
                    <div class="fs-4 fw-bold text-primary"><?= $total_customers ?></div>
                </div>
                <i class="bi bi-people text-primary fs-3"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center justify-content-between">
                <div>
                    <div class="text-muted small">Total Layanan</div>
                    <div class="fs-4 fw-bold text-primary"><?= $total_services ?></div>
                </div>
                <i class="bi bi-gear text-primary fs-3"></i>
            </div>
        </div>
    </div>
</div>

<!-- Recent Requests -->
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Permintaan Terbaru</h5>
        <a href="/admin/requests" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <?php if (empty($recent_requests)): ?>
            <div class="text-center py-5 text-muted">Belum ada permintaan.</div>
        <?php else: ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>No. Polisi</th>
                            <th>Status</th>
                            <th>Tanggal</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($recent_requests, 0, 10) as $req): ?>
                            <tr>
                                <td class="fw-semibold">#<?= str_pad($req['id'], 5, '0', STR_PAD_LEFT) ?></td>
                                <td><?= $req['customer_name'] ?></td>
                                <td><?= $req['service_name'] ?></td>
                                <td class="text-primary fw-semibold"><?= $req['no_polisi'] ?? '-' ?></td>
                                <td>
                                    <span
                                        class="badge bg-<?= \App\Models\RequestStatusHistoryModel::getStatusColor($req['status']) ?>">
                                        <?= \App\Models\RequestStatusHistoryModel::getStatusLabel($req['status']) ?>
                                    </span>
                                </td>
                                <td class="text-muted small"><?= date('d M Y', strtotime($req['created_at'])) ?></td>
                                <td>
                                    <a href="/admin/request/<?= $req['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>