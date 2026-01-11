<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Welcome Banner -->
<div class="card mb-4 border-0" style="background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white;">
    <div class="card-body p-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h3 class="mb-2">Selamat Datang, <?= session()->get('user_name') ?>! 👋</h3>
                <p class="mb-0 opacity-75">Pilih layanan yang Anda butuhkan untuk memulai pengajuan.</p>
            </div>
            <div class="col-md-4 text-end d-none d-md-block">
                <i class="bi bi-car-front-fill" style="font-size: 4rem; opacity: 0.3;"></i>
            </div>
        </div>
    </div>
</div>

<!-- Services Grid -->
<h5 class="mb-3"><i class="bi bi-grid-3x3-gap me-2"></i>Pilih Layanan</h5>
<div class="row g-4 mb-4">
    <?php 
    $icons = [
        'Perpanjangan Tahunan' => 'bi-calendar-check',
        'Perpanjangan 5 Tahunan' => 'bi-calendar2-range',
        'Balik Nama' => 'bi-person-lines-fill',
        'Mutasi Kendaraan' => 'bi-arrow-left-right',
    ];
    ?>
    <?php if (!empty($services)): ?>
        <?php foreach ($services as $service): ?>
            <div class="col-md-6 col-lg-3">
                <a href="/customer/service/<?= $service['id'] ?>" class="text-decoration-none">
                    <div class="card h-100 border-0 shadow-sm service-card">
                        <div class="card-body text-center p-4">
                            <div class="service-icon mb-3">
                                <i class="bi <?= $service['icon'] ?? ($icons[$service['name']] ?? 'bi-file-earmark-text') ?>"></i>
                            </div>
                            <h6 class="mb-2"><?= $service['name'] ?></h6>
                            <p class="text-muted small mb-0"><?= character_limiter($service['description'] ?? 'Klik untuk info lebih lanjut', 50) ?></p>
                            <?php if ($service['price'] > 0): ?>
                                <div class="mt-2 text-primary fw-semibold">Rp <?= number_format($service['price'], 0, ',', '.') ?></div>
                            <?php endif; ?>
                        </div>
                    </div>
                </a>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Belum ada layanan tersedia. Silakan hubungi admin.
            </div>
        </div>
    <?php endif; ?>
</div>

<!-- Recent Requests -->
<h5 class="mb-3"><i class="bi bi-clock-history me-2"></i>Permintaan Terbaru</h5>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($recent_requests)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Permintaan</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach (array_slice($recent_requests, 0, 5) as $request): ?>
                            <tr>
                                <td><strong>#<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?></strong></td>
                                <td><?= $request['service_name'] ?></td>
                                <td><?= date('d M Y', strtotime($request['created_at'])) ?></td>
                                <td>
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
                                    <span class="badge bg-<?= $statusColors[$request['status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$request['status']] ?? $request['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/customer/request/<?= $request['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php if (count($recent_requests) > 5): ?>
                <div class="card-footer bg-white text-center">
                    <a href="/customer/my-requests" class="btn btn-link">Lihat Semua Permintaan</a>
                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 3rem;"></i>
                <p class="text-muted mt-3">Belum ada permintaan. Pilih layanan di atas untuk memulai.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .service-card {
        transition: all 0.3s ease;
        cursor: pointer;
    }
    
    .service-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important;
    }
    
    .service-icon {
        width: 70px;
        height: 70px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }
    
    .service-icon i {
        font-size: 2rem;
        color: white;
    }
</style>
<?= $this->endSection() ?>
