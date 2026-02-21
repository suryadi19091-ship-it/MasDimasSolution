<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Stats Cards -->
<div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
    <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white rounded-xl p-4 shadow-sm">
        <div class="flex justify-between items-center">
            <div>
                <div class="text-xs opacity-75">Total Permintaan</div>
                <div class="text-2xl font-bold"><?= $total_requests ?></div>
            </div>
            <i class="bi bi-file-earmark-text text-2xl opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-amber-400 to-amber-500 text-white rounded-xl p-4 shadow-sm">
        <div class="flex justify-between items-center">
            <div>
                <div class="text-xs opacity-75">Menunggu Estimasi</div>
                <div class="text-2xl font-bold"><?= $pending_count ?></div>
            </div>
            <i class="bi bi-hourglass-split text-2xl opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-cyan-500 to-cyan-600 text-white rounded-xl p-4 shadow-sm">
        <div class="flex justify-between items-center">
            <div>
                <div class="text-xs opacity-75">Sedang Diproses</div>
                <div class="text-2xl font-bold"><?= $processing_count ?></div>
            </div>
            <i class="bi bi-arrow-repeat text-2xl opacity-50"></i>
        </div>
    </div>
    <div class="bg-gradient-to-br from-green-500 to-green-600 text-white rounded-xl p-4 shadow-sm">
        <div class="flex justify-between items-center">
            <div>
                <div class="text-xs opacity-75">Selesai</div>
                <div class="text-2xl font-bold"><?= $completed_count ?></div>
            </div>
            <i class="bi bi-check-circle text-2xl opacity-50"></i>
        </div>
    </div>
</div>

<!-- Summary Row -->
<div class="grid grid-cols-2 gap-3 mb-6">
    <div class="bg-white rounded-xl shadow-sm p-4 flex items-center justify-between">
        <div>
            <div class="text-slate-400 text-xs">Total Pelanggan</div>
            <div class="text-2xl font-bold text-primary"><?= $total_customers ?></div>
        </div>
        <i class="bi bi-people text-primary text-2xl"></i>
    </div>
    <div class="bg-white rounded-xl shadow-sm p-4 flex items-center justify-between">
        <div>
            <div class="text-slate-400 text-xs">Total Layanan</div>
            <div class="text-2xl font-bold text-primary"><?= $total_services ?></div>
        </div>
        <i class="bi bi-gear text-primary text-2xl"></i>
    </div>
</div>

<!-- Recent Requests -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-100 flex justify-between items-center">
        <h5 class="font-semibold text-sm m-0"><i class="bi bi-clock-history mr-2"></i>Permintaan Terbaru</h5>
        <a href="/admin/requests" class="text-primary text-xs font-medium hover:underline">Lihat Semua</a>
    </div>
    <?php if (empty($recent_requests)): ?>
        <div class="text-center py-10 text-slate-400">Belum ada permintaan.</div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">ID</th>
                        <th class="px-4 py-3 text-left font-semibold">Pelanggan</th>
                        <th class="px-4 py-3 text-left font-semibold">Layanan</th>
                        <th class="px-4 py-3 text-left font-semibold">No. Polisi</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach (array_slice($recent_requests, 0, 10) as $req): ?>
                        <?php
                        $statusMap = [
                            'menunggu_estimasi' => ['bg-yellow-100 text-yellow-800', 'Menunggu Estimasi'],
                            'estimasi_dikirim' => ['bg-blue-100 text-blue-800', 'Estimasi Dikirim'],
                            'menunggu_pembayaran' => ['bg-orange-100 text-orange-800', 'Menunggu Bayar'],
                            'pembayaran_diverifikasi' => ['bg-cyan-100 text-cyan-800', 'Bayar Verified'],
                            'menunggu_dokumen' => ['bg-purple-100 text-purple-800', 'Upload Dokumen'],
                            'proses_admin' => ['bg-indigo-100 text-indigo-800', 'Proses Admin'],
                            'masuk_birojasa' => ['bg-indigo-100 text-indigo-800', 'Masuk Birojasa'],
                            'masuk_samsat' => ['bg-indigo-100 text-indigo-800', 'Masuk Samsat'],
                            'selesai' => ['bg-green-100 text-green-800', 'Selesai'],
                            'ditolak' => ['bg-red-100 text-red-800', 'Ditolak'],
                        ];
                        $s = $statusMap[$req['status']] ?? ['bg-slate-100 text-slate-800', $req['status']];
                        ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 font-semibold">#<?= str_pad($req['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td class="px-4 py-3"><?= $req['customer_name'] ?></td>
                            <td class="px-4 py-3"><?= $req['service_name'] ?></td>
                            <td class="px-4 py-3 text-primary font-semibold"><?= $req['no_polisi'] ?? '-' ?></td>
                            <td class="px-4 py-3"><span
                                    class="text-xs px-2 py-0.5 rounded-full font-medium <?= $s[0] ?>"><?= $s[1] ?></span></td>
                            <td class="px-4 py-3 text-slate-400 text-xs whitespace-nowrap">
                                <?= date('d M Y', strtotime($req['created_at'])) ?></td>
                            <td class="px-4 py-3"><a href="/admin/request/<?= $req['id'] ?>"
                                    class="text-primary hover:text-primary-dark"><i class="bi bi-eye"></i></a></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>