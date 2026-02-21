<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Filter Tabs -->
<div class="bg-white rounded-xl shadow-sm mb-4 p-3">
    <div class="flex flex-wrap gap-2">
        <?php
        $filters = [
            '' => 'Semua',
            'menunggu_estimasi' => 'Menunggu Estimasi',
            'estimasi_dikirim' => 'Estimasi Dikirim',
            'menunggu_pembayaran' => 'Menunggu Bayar',
            'upload_dokumen' => 'Upload Dokumen',
            'masuk_birojasa' => 'Masuk Birojasa',
            'selesai' => 'Selesai',
            'dibatalkan' => 'Dibatalkan',
        ];
        foreach ($filters as $key => $label):
            $isActive = ($filter ?? '') === $key || (empty($filter) && empty($key));
            ?>
            <a href="/admin/requests<?= $key ? '?status=' . $key : '' ?>"
                class="px-3 py-1.5 rounded-lg text-xs font-medium transition-colors <?= $isActive ? 'bg-primary text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' ?>">
                <?= $label ?>
            </a>
        <?php endforeach; ?>
    </div>
</div>

<!-- Requests Table -->
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <?php if (empty($requests)): ?>
        <div class="text-center py-12">
            <i class="bi bi-inbox text-slate-300 text-5xl"></i>
            <p class="text-slate-400 mt-2 text-sm">Tidak ada permintaan<?= $filter ? ' dengan filter ini' : '' ?>.</p>
        </div>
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
                    <?php foreach ($requests as $req): ?>
                        <?php
                        $statusMap = [
                            'menunggu_estimasi' => ['bg-yellow-100 text-yellow-800', 'Menunggu Estimasi'],
                            'estimasi_dikirim' => ['bg-blue-100 text-blue-800', 'Estimasi Dikirim'],
                            'menunggu_pembayaran' => ['bg-orange-100 text-orange-800', 'Menunggu Bayar'],
                            'pembayaran_diverifikasi' => ['bg-cyan-100 text-cyan-800', 'Bayar Verified'],
                            'menunggu_dokumen' => ['bg-purple-100 text-purple-800', 'Upload Dokumen'],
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
                                <?= date('d M Y H:i', strtotime($req['created_at'])) ?></td>
                            <td class="px-4 py-3">
                                <a href="/admin/request/<?= $req['id'] ?>"
                                    class="text-primary hover:text-primary-dark text-sm font-medium"><i
                                        class="bi bi-eye mr-1"></i>Detail</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>