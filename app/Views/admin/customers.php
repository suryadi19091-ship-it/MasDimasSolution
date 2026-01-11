<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($customers)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Nama</th>
                            <th>Email</th>
                            <th>No. Telepon</th>
                            <th>Alamat</th>
                            <th>Bergabung</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($customers as $customer): ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="user-avatar-sm me-2">
                                            <?= strtoupper(substr($customer['name'], 0, 1)) ?>
                                        </div>
                                        <strong><?= $customer['name'] ?></strong>
                                    </div>
                                </td>
                                <td><?= $customer['email'] ?></td>
                                <td><?= $customer['phone'] ?: '-' ?></td>
                                <td><?= character_limiter($customer['address'] ?? '-', 30) ?></td>
                                <td><?= date('d M Y', strtotime($customer['created_at'])) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-people text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3 text-muted">Belum Ada Pelanggan</h5>
                <p class="text-muted">Pelanggan yang mendaftar akan muncul di sini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .user-avatar-sm {
        width: 32px;
        height: 32px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.8rem;
        font-weight: 600;
    }
</style>
<?= $this->endSection() ?>
