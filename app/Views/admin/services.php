<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="mb-0"><i class="bi bi-gear me-2"></i><?= $title ?></h5>
    <a href="/admin/service/add" class="btn btn-primary">
        <i class="bi bi-plus-circle me-2"></i>Tambah Layanan
    </a>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($services)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama Layanan</th>
                            <th>Harga</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($services as $service): ?>
                            <tr>
                                <td>
                                    <div class="fw-semibold"><?= $service['name'] ?></div>
                                    <small class="text-muted"><?= character_limiter($service['description'] ?? '', 50) ?></small>
                                </td>
                                <td>Rp <?= number_format($service['price'], 0, ',', '.') ?></td>
                                <td>
                                    <?php if ($service['is_active']): ?>
                                        <span class="badge bg-success">Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">Nonaktif</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="/admin/service/<?= $service['id'] ?>/edit" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-pencil"></i>
                                    </a>
                                    <a href="/admin/service/<?= $service['id'] ?>/delete" class="btn btn-sm btn-outline-danger" onclick="return confirm('Hapus layanan ini?')">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-grid text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3 text-muted">Belum Ada Layanan</h5>
                <p class="text-muted">Tambah layanan baru untuk mulai menerima permintaan.</p>
                <a href="/admin/service/add" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Tambah Layanan
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
