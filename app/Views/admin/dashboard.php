<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-6 col-lg-3">
        <div class="stat-card">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h3 class="mb-1"><?= $total_requests ?></h3>
                    <p class="mb-0 opacity-75">Total Permintaan</p>
                </div>
                <i class="bi bi-file-earmark-text fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card warning">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h3 class="mb-1"><?= $pending_count ?></h3>
                    <p class="mb-0 opacity-75">Menunggu Proses</p>
                </div>
                <i class="bi bi-hourglass-split fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card info">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h3 class="mb-1"><?= $processing_count ?></h3>
                    <p class="mb-0 opacity-75">Sedang Diproses</p>
                </div>
                <i class="bi bi-gear fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
    <div class="col-md-6 col-lg-3">
        <div class="stat-card success">
            <div class="d-flex justify-content-between align-items-start">
                <div>
                    <h3 class="mb-1"><?= $completed_count ?></h3>
                    <p class="mb-0 opacity-75">Selesai</p>
                </div>
                <i class="bi bi-check-circle fs-1 opacity-50"></i>
            </div>
        </div>
    </div>
</div>

<!-- Quick Stats -->
<div class="row g-4 mb-4">
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-4">
                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-people text-primary fs-3"></i>
                    </div>
                </div>
                <div>
                    <h4 class="mb-0"><?= $total_customers ?></h4>
                    <p class="text-muted mb-0">Total Pelanggan</p>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body d-flex align-items-center">
                <div class="me-4">
                    <div class="bg-success bg-opacity-10 p-3 rounded-circle">
                        <i class="bi bi-grid text-success fs-3"></i>
                    </div>
                </div>
                <div>
                    <h4 class="mb-0"><?= $total_services ?></h4>
                    <p class="text-muted mb-0">Layanan Aktif</p>
                </div>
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
        <?php if (!empty($recent_requests)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No.</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($recent_requests, 0, 10) as $request): ?>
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
                                'pending' => 'Menunggu',
                                'diproses' => 'Diproses',
                                'selesai' => 'Selesai',
                                'menunggu_konfirmasi' => 'Konfirmasi',
                                'diantar' => 'Diantar',
                                'diambil' => 'Diambil',
                            ];
                            ?>
                            <tr>
                                <td><strong>#<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?></strong></td>
                                <td><?= $request['customer_name'] ?></td>
                                <td><?= $request['service_name'] ?></td>
                                <td><?= date('d M Y', strtotime($request['created_at'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= $statusColors[$request['status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$request['status']] ?? $request['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/admin/request/<?= $request['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada permintaan.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
