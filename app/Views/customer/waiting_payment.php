<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <!-- Step Progress -->
    <div class="flex items-center justify-center py-4 mb-4">
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold text-sm">
                <i class="bi bi-check"></i></div><span class="text-xs text-primary font-semibold">Data</span>
        </div>
        <div class="w-10 h-0.5 bg-green-500 mx-1 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold text-sm">
                <i class="bi bi-check"></i></div><span class="text-xs text-primary font-semibold">Estimasi</span>
        </div>
        <div class="w-10 h-0.5 bg-green-500 mx-1 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dark text-white flex items-center justify-center font-semibold text-sm shadow-lg">
                <i class="bi bi-check"></i></div><span class="text-xs text-primary font-semibold">Bayar</span>
        </div>
        <div class="w-10 h-0.5 bg-slate-200 mx-1 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-semibold text-sm">
                4</div><span class="text-xs text-slate-400">Dokumen</span>
        </div>
    </div>

    <!-- Waiting Card -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-amber-400 to-orange-500 px-6 py-8 text-white text-center">
            <div class="relative w-20 h-20 mx-auto mb-4">
                <div class="w-20 h-20 rounded-full bg-white/20 flex items-center justify-center">
                    <i class="bi bi-hourglass-split text-4xl animate-pulse"></i>
                </div>
            </div>
            <h3 class="text-xl font-bold mb-1">Menunggu Konfirmasi Pembayaran</h3>
            <p class="text-white/80 text-sm">Bukti pembayaran Anda sedang direview oleh admin</p>
        </div>

        <div class="p-6">
            <!-- Info Banner -->
            <div class="bg-amber-50 border border-amber-200 rounded-lg p-4 mb-5 flex gap-3">
                <i class="bi bi-info-circle-fill text-amber-500 text-lg mt-0.5 flex-shrink-0"></i>
                <div class="text-sm text-amber-800">
                    <p class="font-semibold mb-1">Apa yang terjadi selanjutnya?</p>
                    <ol class="list-decimal list-inside space-y-1 text-amber-700">
                        <li>Admin akan memeriksa bukti pembayaran Anda</li>
                        <li>Konfirmasi biasanya dilakukan dalam 1×24 jam</li>
                        <li>Setelah dikonfirmasi, Anda bisa melanjutkan upload dokumen</li>
                    </ol>
                </div>
            </div>

            <!-- Payment Proof Preview -->
            <?php if (!empty($request['payment_proof'])): ?>
                <div class="bg-slate-50 rounded-lg p-4 mb-5">
                    <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Bukti Pembayaran yang
                        Dikirim</p>
                    <div class="flex items-center gap-4">
                        <a href="/writable/<?= esc($request['payment_proof']) ?>" target="_blank">
                            <img src="/writable/<?= esc($request['payment_proof']) ?>" alt="Bukti Pembayaran"
                                class="w-24 h-24 object-cover rounded-lg border border-slate-200 hover:opacity-80 transition">
                        </a>
                        <div>
                            <p class="text-sm font-semibold text-slate-700">
                                <i class="bi bi-image mr-1 text-primary"></i>Bukti sudah dikirim
                            </p>
                            <p class="text-xs text-slate-500 mt-1">Klik gambar untuk melihat lebih besar</p>
                            <span
                                class="inline-flex items-center gap-1 mt-2 text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full font-medium">
                                <i class="bi bi-clock"></i> Menunggu Konfirmasi Admin
                            </span>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <!-- Request Summary -->
            <div class="grid grid-cols-2 gap-3 mb-5">
                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-xs text-slate-500 mb-0.5">No. Permintaan</p>
                    <p class="font-bold text-slate-800 text-sm">#
                        <?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?>
                    </p>
                </div>
                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-xs text-slate-500 mb-0.5">Total Bayar</p>
                    <p class="font-bold text-primary text-sm">Rp
                        <?= number_format($request['total_amount'], 0, ',', '.') ?>
                    </p>
                </div>
                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-xs text-slate-500 mb-0.5">Metode Bayar</p>
                    <p class="font-bold text-slate-800 text-sm capitalize">
                        <?= esc($request['payment_method'] ?? '-') ?>
                    </p>
                </div>
                <div class="bg-slate-50 rounded-lg p-3">
                    <p class="text-xs text-slate-500 mb-0.5">Status</p>
                    <span
                        class="inline-flex items-center gap-1 text-xs bg-amber-100 text-amber-700 px-2 py-0.5 rounded-full font-medium">
                        <span class="w-1.5 h-1.5 bg-amber-500 rounded-full animate-pulse"></span> Pending
                    </span>
                </div>
            </div>

            <!-- Auto-refresh notice -->
            <div class="text-center text-xs text-slate-400 flex items-center justify-center gap-1.5" id="refreshNotice">
                <i class="bi bi-arrow-clockwise" id="refreshIcon"></i>
                <span id="refreshText">Halaman otomatis terupdate setiap 10 detik...</span>
            </div>
        </div>
    </div>

    <!-- Back links -->
    <div class="mt-4 text-center">
        <a href="/customer/my-requests" class="text-sm text-slate-500 hover:text-slate-700">
            <i class="bi bi-list-ul mr-1"></i>Lihat Semua Permintaan
        </a>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Poll every 10 seconds for status change
    const requestId = <?= $request['id'] ?>;

    function poll() {
        fetch('/api/request/' + requestId + '/status')
            .then(r => r.json())
            .then(data => {
                if (data.status === 'upload_dokumen') {
                    document.getElementById('refreshText').textContent = 'Pembayaran dikonfirmasi! Mengalihkan...';
                    document.getElementById('refreshIcon').className = 'bi bi-check-circle-fill text-green-500';
                    setTimeout(() => {
                        window.location.href = '/customer/request/' + requestId + '/upload-docs';
                    }, 1500);
                }
            })
            .catch(() => { });
    }

    setInterval(poll, 10000);
</script>
<?= $this->endSection() ?>