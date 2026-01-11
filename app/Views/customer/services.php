<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row g-4">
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
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 shadow-sm">
                    <div class="card-body p-4">
                        <div class="d-flex align-items-center mb-3">
                            <div class="service-icon me-3">
                                <i class="bi <?= $service['icon'] ?? ($icons[$service['name']] ?? 'bi-file-earmark-text') ?>"></i>
                            </div>
                            <div>
                                <h5 class="mb-0"><?= $service['name'] ?></h5>
                                <?php if ($service['price'] > 0): ?>
                                    <span class="text-primary fw-semibold">Rp <?= number_format($service['price'], 0, ',', '.') ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="text-muted mb-3"><?= $service['description'] ?? 'Layanan pengurusan dokumen kendaraan.' ?></p>
                        <a href="/customer/service/<?= $service['id'] ?>" class="btn btn-primary w-100">
                            <i class="bi bi-arrow-right-circle me-2"></i>Pilih Layanan
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-12">
            <div class="alert alert-info">
                <i class="bi bi-info-circle me-2"></i>
                Belum ada layanan tersedia.
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
    .service-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border-radius: 0.75rem;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    
    .service-icon i {
        font-size: 1.5rem;
        color: white;
    }
</style>
<?= $this->endSection() ?>
