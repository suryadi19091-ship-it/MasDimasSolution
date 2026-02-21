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
                class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dark text-white flex items-center justify-center font-semibold text-sm shadow-lg">
                2</div><span class="text-xs text-primary font-semibold">Estimasi Biaya</span>
        </div>
        <div class="w-12 h-0.5 bg-slate-200 mx-2 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-semibold text-sm">
                3</div><span class="text-xs text-slate-400">Pembayaran</span>
        </div>
        <div class="w-12 h-0.5 bg-slate-200 mx-2 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-semibold text-sm">
                4</div><span class="text-xs text-slate-400">Dokumen</span>
        </div>
    </div>

    <!-- Request Info -->
    <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100">
            <h5 class="font-semibold text-sm m-0"><i class="bi bi-file-earmark-text mr-2"></i>Permintaan
                #<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?></h5>
        </div>
        <div class="p-5 space-y-2">
            <div class="flex"><span class="w-32 text-slate-400 text-sm">Layanan</span><span
                    class="font-semibold text-sm"><?= $request['service_name'] ?></span></div>
            <div class="flex"><span class="w-32 text-slate-400 text-sm">No. Polisi</span><span
                    class="font-semibold text-sm text-primary"><?= $request['no_polisi'] ?></span></div>
        </div>
    </div>

    <!-- Estimate Card -->
    <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden border-l-4 border-primary">
        <div class="bg-primary text-white px-5 py-3">
            <h5 class="font-semibold text-sm m-0"><i class="bi bi-calculator mr-2"></i>Rincian Estimasi Biaya</h5>
        </div>
        <div class="p-5">
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 text-sm">Perkiraan Pajak Kendaraan</span>
                    <span class="font-semibold text-lg">Rp
                        <?= number_format($request['estimated_tax'], 0, ',', '.') ?></span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-slate-500 text-sm">Biaya Jasa</span>
                    <span class="font-semibold text-lg">Rp
                        <?= number_format($request['service_fee'], 0, ',', '.') ?></span>
                </div>
                <hr class="border-slate-200">
                <div class="flex justify-between items-center">
                    <span class="font-bold text-lg">Total</span>
                    <span class="font-bold text-xl text-primary">Rp
                        <?= number_format($request['total_amount'], 0, ',', '.') ?></span>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="p-5">
            <p class="text-slate-500 text-sm mb-4">Apakah Anda menyetujui estimasi biaya di atas? Jika setuju, Anda akan
                melanjutkan ke proses pembayaran.</p>
            <div class="flex gap-3">
                <form action="/customer/request/<?= $request['id'] ?>/approve" method="POST" class="flex-1">
                    <?= csrf_field() ?>
                    <button type="submit"
                        class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-3 rounded-lg transition-colors"
                        onclick="return confirm('Apakah Anda yakin menyetujui estimasi ini?')">
                        <i class="bi bi-check-circle mr-2"></i>Setuju & Lanjutkan Bayar
                    </button>
                </form>
                <form action="/customer/request/<?= $request['id'] ?>/cancel" method="POST">
                    <?= csrf_field() ?>
                    <button type="submit"
                        class="border border-red-300 text-red-600 hover:bg-red-50 font-semibold py-3 px-4 rounded-lg transition-colors"
                        onclick="return confirm('Apakah Anda yakin ingin membatalkan permintaan ini?')">
                        <i class="bi bi-x-circle mr-2"></i>Batal
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>