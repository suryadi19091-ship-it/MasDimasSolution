<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($requests)): ?>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>No. Permintaan</th>
                            <th>Layanan</th>
                            <th>Tanggal Pengajuan</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($requests as $request): ?>
                            <tr>
                                <td><strong>#<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?></strong></td>
                                <td><?= $request['service_name'] ?></td>
                                <td><?= date('d M Y, H:i', strtotime($request['created_at'])) ?></td>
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
                                        'pending' => 'Menunggu Proses',
                                        'diproses' => 'Sedang Diproses',
                                        'selesai' => 'Telah Selesai',
                                        'menunggu_konfirmasi' => 'Konfirmasi Pengambilan',
                                        'diantar' => 'Sedang Diantar',
                                        'diambil' => 'Sudah Diambil',
                                    ];
                                    ?>
                                    <span class="badge bg-<?= $statusColors[$request['status']] ?? 'secondary' ?>">
                                        <?= $statusLabels[$request['status']] ?? $request['status'] ?>
                                    </span>
                                </td>
                                <td>
                                    <a href="/customer/request/<?= $request['id'] ?>" class="btn btn-sm btn-outline-primary">
                                        <i class="bi bi-eye me-1"></i>Detail
                                    </a>
                                    <a href="/customer/chat/<?= $request['id'] ?>" class="btn btn-sm btn-outline-secondary">
                                        <i class="bi bi-chat-dots me-1"></i>Chat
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
                <h5 class="mt-3 text-muted">Belum Ada Permintaan</h5>
                <p class="text-muted">Anda belum mengajukan permintaan layanan apapun.</p>
                <a href="/customer/services" class="btn btn-primary">
                    <i class="bi bi-plus-circle me-2"></i>Ajukan Permintaan Baru
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>
