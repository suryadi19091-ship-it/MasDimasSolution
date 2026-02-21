<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if (empty($requests)): ?>
    <div class="text-center py-16">
        <i class="bi bi-inbox text-slate-300 text-6xl"></i>
        <h5 class="mt-4 text-slate-500 font-semibold">Belum Ada Permintaan</h5>
        <p class="text-slate-400 text-sm mb-4">Anda belum mengajukan permintaan apapun.</p>
        <a href="/customer/services"
            class="inline-block bg-primary hover:bg-primary-dark text-white font-medium py-2 px-4 rounded-lg transition-colors text-sm">
            <i class="bi bi-plus-circle mr-2"></i>Ajukan Permintaan
        </a>
    </div>
<?php else: ?>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
        <?php foreach ($requests as $req): ?>
            <a href="/customer/request/<?= $req['id'] ?>" class="no-underline group">
                <div class="bg-white rounded-xl shadow-sm hover:shadow-md transition-all p-4 h-full">
                    <div class="flex items-center justify-between mb-3">
                        <span
                            class="text-xs text-slate-400 font-medium">#<?= str_pad($req['id'], 5, '0', STR_PAD_LEFT) ?></span>
                        <?php
                        $statusMap = [
                            'menunggu_estimasi' => ['bg-yellow-100 text-yellow-800', 'Menunggu Estimasi'],
                            'estimasi_dikirim' => ['bg-blue-100 text-blue-800', 'Estimasi Dikirim'],
                            'menunggu_pembayaran' => ['bg-orange-100 text-orange-800', 'Menunggu Bayar'],
                            'pembayaran_diverifikasi' => ['bg-cyan-100 text-cyan-800', 'Bayar Verified'],
                            'menunggu_dokumen' => ['bg-purple-100 text-purple-800', 'Upload Dokumen'],
                            'proses_admin' => ['bg-indigo-100 text-indigo-800', 'Proses Admin'],
                            'selesai' => ['bg-green-100 text-green-800', 'Selesai'],
                            'ditolak' => ['bg-red-100 text-red-800', 'Ditolak'],
                        ];
                        $s = $statusMap[$req['status']] ?? ['bg-slate-100 text-slate-800', $req['status']];
                        ?>
                        <span class="text-xs px-2 py-0.5 rounded-full font-medium <?= $s[0] ?>"><?= $s[1] ?></span>
                    </div>
                    <h6 class="font-semibold text-slate-800 text-sm group-hover:text-primary transition-colors">
                        <?= $req['service_name'] ?></h6>
                    <div class="text-primary font-bold text-sm mb-2"><?= $req['no_polisi'] ?></div>
                    <div class="text-xs text-slate-400">
                        <i class="bi bi-calendar3 mr-1"></i><?= date('d M Y', strtotime($req['created_at'])) ?>
                    </div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>