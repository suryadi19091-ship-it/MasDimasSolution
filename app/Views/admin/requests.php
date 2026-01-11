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
    'menunggu_konfirmasi' => 'Konfirmasi',
    'diantar' => 'Diantar',
    'diambil' => 'Diambil',
];
?>

<!-- Filter -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body">
        <form method="GET" class="row g-3 align-items-center">
            <div class="col-auto">
                <label class="form-label mb-0">Filter Status:</label>
            </div>
            <div class="col-auto">
                <select name="status" class="form-select" onchange="this.form.submit()">
                    <option value="">Semua Status</option>
                    <?php foreach ($statusLabels as $key => $label): ?>
                        <option value="<?= $key ?>" <?= $filter === $key ? 'selected' : '' ?>><?= $label ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <?php if ($filter): ?>
                <div class="col-auto">
                    <a href="/admin/requests" class="btn btn-outline-secondary">Reset Filter</a>
                </div>
            <?php endif; ?>
        </form>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($requests)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Permintaan</th>
                            <th>Pelanggan</th>
                            <th>Layanan</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td><strong>#<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?></strong></td>
                                <td><?= $request['customer_name'] ?></td>
                                <td><?= $request['service_name'] ?></td>
                                <td><?= date('d M Y, H:i', strtotime($request['created_at'])) ?></td>
                                <td>
                                    <span class="badge bg-<?= $statusColors[$request['status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$request['status']] ?? $request['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/admin/request/<?= $request['id'] ?>" class="btn btn-sm btn-primary">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                    <a href="/admin/chat/<?= $request['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-chat-dots"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-inbox text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3 text-muted">Tidak Ada Permintaan</h5>
                <p class="text-muted">Belum ada permintaan <?= $filter ? 'dengan status "' . $statusLabels[$filter] . '"' : '' ?>.</p>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
