<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <!-- Step Progress -->
    <div class="flex items-center justify-center py-4 mb-4">
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold text-sm">
                <i class="bi bi-check"></i></div><span class="text-xs text-primary font-semibold">Data Kendaraan</span>
        </div>
        <div class="w-12 h-0.5 bg-green-500 mx-2 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold text-sm">
                <i class="bi bi-check"></i></div><span class="text-xs text-primary font-semibold">Estimasi Biaya</span>
        </div>
        <div class="w-12 h-0.5 bg-green-500 mx-2 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dark text-white flex items-center justify-center font-semibold text-sm shadow-lg">
                3</div><span class="text-xs text-primary font-semibold">Pembayaran</span>
        </div>
        <div class="w-12 h-0.5 bg-slate-200 mx-2 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-semibold text-sm">
                4</div><span class="text-xs text-slate-400">Dokumen</span>
        </div>
    </div>

    <!-- Billing Summary -->
    <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100">
            <h5 class="font-semibold text-sm m-0"><i class="bi bi-receipt mr-2"></i>Ringkasan Biaya</h5>
        </div>
        <div class="p-5 space-y-2 text-sm">
            <div class="flex justify-between"><span class="text-slate-400">Permintaan</span><span
                    class="font-semibold">#<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?> -
                    <?= $request['service_name'] ?></span></div>
            <div class="flex justify-between"><span class="text-slate-400">No. Polisi</span><span
                    class="font-semibold"><?= $request['no_polisi'] ?></span></div>
            <hr class="border-slate-200">
            <div class="flex justify-between"><span class="text-slate-400">Perkiraan Pajak</span><span>Rp
                    <?= number_format($request['estimated_tax'], 0, ',', '.') ?></span></div>
            <div class="flex justify-between"><span class="text-slate-400">Biaya Jasa</span><span>Rp
                    <?= number_format($request['service_fee'], 0, ',', '.') ?></span></div>
            <hr class="border-slate-200">
            <div class="flex justify-between"><span class="font-bold text-lg">Total</span><span
                    class="font-bold text-lg text-primary">Rp
                    <?= number_format($request['total_amount'], 0, ',', '.') ?></span></div>
        </div>
    </div>

    <!-- Payment Methods -->
    <h5 class="text-base font-semibold text-slate-800 mb-3"><i class="bi bi-credit-card mr-2"></i>Pilih Metode
        Pembayaran</h5>
    <div class="grid grid-cols-3 gap-3">
        <a href="/customer/request/<?= $request['id'] ?>/payment-page?method=qris" class="no-underline group">
            <div
                class="bg-white rounded-xl shadow-sm p-5 text-center hover:-translate-y-1 hover:shadow-lg hover:border-primary border-2 border-transparent transition-all h-full">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-qr-code-scan text-white text-xl"></i>
                </div>
                <h6 class="font-semibold text-slate-800 text-sm mb-1">QRIS</h6>
                <p class="text-slate-400 text-xs m-0">Scan QR Code</p>
            </div>
        </a>
        <a href="/customer/request/<?= $request['id'] ?>/payment-page?method=transfer" class="no-underline group">
            <div
                class="bg-white rounded-xl shadow-sm p-5 text-center hover:-translate-y-1 hover:shadow-lg hover:border-primary border-2 border-transparent transition-all h-full">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-bank text-white text-xl"></i>
                </div>
                <h6 class="font-semibold text-slate-800 text-sm mb-1">Transfer Bank</h6>
                <p class="text-slate-400 text-xs m-0">Transfer ke rekening</p>
            </div>
        </a>
        <a href="/customer/request/<?= $request['id'] ?>/payment-page?method=cash" class="no-underline group">
            <div
                class="bg-white rounded-xl shadow-sm p-5 text-center hover:-translate-y-1 hover:shadow-lg hover:border-primary border-2 border-transparent transition-all h-full">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-3">
                    <i class="bi bi-cash-stack text-white text-xl"></i>
                </div>
                <h6 class="font-semibold text-slate-800 text-sm mb-1">Cash</h6>
                <p class="text-slate-400 text-xs m-0">Bayar di kantor</p>
            </div>
        </a>
    </div>
</div>
<?= $this->endSection() ?>