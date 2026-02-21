<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-primary to-primary-dark rounded-xl p-5 mb-6 text-white">
    <h4 class="text-lg font-bold mb-1">Selamat Datang, <?= session()->get('user_name') ?>! 👋</h4>
    <p class="text-white/80 text-sm m-0">Pilih layanan yang Anda butuhkan atau pantau status permintaan Anda.</p>
</div>

<!-- Services Grid -->
<h5 class="text-base font-semibold text-slate-800 mb-3"><i class="bi bi-grid mr-2"></i>Layanan Tersedia</h5>
<?php
$icons = ['bi-calendar-check', 'bi-calendar2-range', 'bi-person-lines-fill', 'bi-arrow-left-right'];
$colors = ['from-blue-500 to-blue-600', 'from-emerald-500 to-emerald-600', 'from-purple-500 to-purple-600', 'from-orange-500 to-orange-600'];
?>
<?php if (!empty($services)): ?>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 mb-6">
        <?php foreach ($services as $i => $service): ?>
            <a href="/customer/service/<?= $service['id'] ?>" class="no-underline group">
                <div
                    class="bg-white rounded-xl shadow-sm p-4 text-center hover:shadow-md hover:-translate-y-1 transition-all h-full">
                    <div
                        class="w-14 h-14 bg-gradient-to-br <?= $colors[$i % 4] ?> rounded-xl flex items-center justify-center mx-auto mb-3">
                        <i class="bi <?= $service['icon'] ?? $icons[$i % 4] ?> text-white text-xl"></i>
                    </div>
                    <h6 class="text-sm font-semibold text-slate-800 group-hover:text-primary transition-colors">
                        <?= $service['name'] ?></h6>
                    <?php if ($service['price'] > 0): ?>
                        <p class="text-xs text-primary font-semibold m-0">Rp <?= number_format($service['price'], 0, ',', '.') ?>
                        </p>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Recent Requests -->
<h5 class="text-base font-semibold text-slate-800 mb-3"><i class="bi bi-clock-history mr-2"></i>Permintaan Terbaru</h5>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <?php if (!empty($requests)): ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">No</th>
                        <th class="px-4 py-3 text-left font-semibold">Layanan</th>
                        <th class="px-4 py-3 text-left font-semibold">No. Polisi</th>
                        <th class="px-4 py-3 text-left font-semibold">Tanggal</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-left font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($requests as $req): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-500">#<?= str_pad($req['id'], 5, '0', STR_PAD_LEFT) ?></td>
                            <td class="px-4 py-3 font-medium text-slate-800"><?= $req['service_name'] ?></td>
                            <td class="px-4 py-3 text-primary font-semibold"><?= $req['no_polisi'] ?></td>
                            <td class="px-4 py-3 text-slate-500 whitespace-nowrap">
                                <?= date('d M Y', strtotime($req['created_at'])) ?></td>
                            <td class="px-4 py-3">
                                <?php
                                $statusMap = [
                                    'menunggu_estimasi' => ['bg-yellow-100 text-yellow-800', 'Menunggu Estimasi'],
                                    'estimasi_dikirim' => ['bg-blue-100 text-blue-800', 'Estimasi Dikirim'],
                                    'menunggu_pembayaran' => ['bg-orange-100 text-orange-800', 'Menunggu Bayar'],
                                    'pembayaran_diverifikasi' => ['bg-cyan-100 text-cyan-800', 'Bayar Diverifikasi'],
                                    'menunggu_dokumen' => ['bg-purple-100 text-purple-800', 'Menunggu Dokumen'],
                                    'proses_admin' => ['bg-indigo-100 text-indigo-800', 'Proses Admin'],
                                    'selesai' => ['bg-green-100 text-green-800', 'Selesai'],
                                    'ditolak' => ['bg-red-100 text-red-800', 'Ditolak'],
                                ];
                                $s = $statusMap[$req['status']] ?? ['bg-slate-100 text-slate-800', $req['status']];
                                ?>
                                <span class="text-xs px-2 py-1 rounded-full font-medium <?= $s[0] ?>"><?= $s[1] ?></span>
                            </td>
                            <td class="px-4 py-3">
                                <a href="/customer/request/<?= $req['id'] ?>"
                                    class="text-primary hover:text-primary-dark text-sm font-medium">
                                    Detail <i class="bi bi-arrow-right"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php else: ?>
        <div class="text-center py-10">
            <i class="bi bi-inbox text-slate-300 text-5xl"></i>
            <h6 class="mt-3 text-slate-500 font-medium">Belum Ada Permintaan</h6>
            <p class="text-slate-400 text-sm">Ajukan permintaan baru melalui menu layanan.</p>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>