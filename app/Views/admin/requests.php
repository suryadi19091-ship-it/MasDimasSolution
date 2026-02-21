<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4 class="mb-0"><i class="bi bi-file-earmark-text me-2"></i>Daftar Permintaan</h4>
</div>

<!-- Filter Tabs -->
<div class="card border-0 shadow-sm mb-4">
    <div class="card-body py-2">
        <div class="d-flex flex-wrap gap-2">
            <a href="/admin/requests"
                class="btn btn-sm <?= empty($filter) ? 'btn-primary' : 'btn-outline-secondary' ?>">Semua</a>
            <a href="/admin/requests?status=menunggu_estimasi"
                class="btn btn-sm <?= $filter === 'menunggu_estimasi' ? 'btn-warning' : 'btn-outline-warning' ?>">Menunggu
                Estimasi</a>
            <a href="/admin/requests?status=estimasi_dikirim"
                class="btn btn-sm <?= $filter === 'estimasi_dikirim' ? 'btn-info' : 'btn-outline-info' ?>">Estimasi
                Dikirim</a>
            <a href="/admin/requests?status=menunggu_pembayaran"
                class="btn btn-sm <?= $filter === 'menunggu_pembayaran' ? 'btn-warning' : 'btn-outline-warning' ?>">Menunggu
                Bayar</a>
            <a href="/admin/requests?status=upload_dokumen"
                class="btn btn-sm <?= $filter === 'upload_dokumen' ? 'btn-info' : 'btn-outline-info' ?>">Upload
                Dokumen</a>
            <a href="/admin/requests?status=masuk_birojasa"
                class="btn btn-sm <?= $filter === 'masuk_birojasa' ? 'btn-primary' : 'btn-outline-primary' ?>">Masuk
                Birojasa</a>
            <a href="/admin/requests?status=selesai"
                class="btn btn-sm <?= $filter === 'selesai' ? 'btn-success' : 'btn-outline-success' ?>">Selesai</a>
            <a href="/admin/requests?status=dibatalkan"
                class="btn btn-sm <?= $filter === 'dibatalkan' ? 'btn-danger' : 'btn-outline-danger' ?>">Dibatalkan</a>
        </div>
    </div>
</div>

<!-- Requests Table -->
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (empty($requests)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                <p class="mt-2">Tidak ada permintaan<?= $filter ? ' dengan filter ini' : '' ?>.</p>
            </div>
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
                        <?php foreach ($requests as $req): ?>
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
                                <td class="text-muted small"><?= date('d M Y H:i', strtotime($req['created_at'])) ?></td>
                                <td>
                                    <a href="/admin/request/<?= $req['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>Detail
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