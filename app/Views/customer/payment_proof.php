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
                3</div><span class="text-xs text-primary font-semibold">Bayar</span>
        </div>
        <div class="w-10 h-0.5 bg-slate-200 mx-1 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-semibold text-sm">
                4</div><span class="text-xs text-slate-400">Dokumen</span>
        </div>
    </div>

    <!-- Total -->
    <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg mb-4 flex items-center gap-3">
        <i class="bi bi-info-circle text-xl"></i>
        <div><strong>Total:</strong> <span class="text-lg font-bold ml-1">Rp
                <?= number_format($request['total_amount'], 0, ',', '.') ?></span></div>
    </div>

    <?php if ($method === 'qris'): ?>
        <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100">
                <h5 class="font-semibold text-sm m-0"><i class="bi bi-qr-code-scan mr-2"></i>QRIS</h5>
            </div>
            <div class="p-5 text-center">
                <?php if ($qris_image): ?>
                    <img src="<?= base_url('writable/' . $qris_image) ?>" alt="QRIS"
                        class="max-w-[300px] rounded-lg inline-block mb-3">
                <?php else: ?>
                    <div class="p-10 bg-slate-50 rounded-lg mb-3"><i class="bi bi-qr-code text-slate-300 text-6xl"></i>
                        <p class="text-slate-400 mt-2 text-sm">QR belum tersedia.</p>
                    </div>
                <?php endif; ?>
                <p class="text-slate-500 text-sm">Scan QR dengan e-wallet atau mobile banking</p>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100">
                <h5 class="font-semibold text-sm m-0"><i class="bi bi-upload mr-2"></i>Upload Bukti</h5>
            </div>
            <div class="p-5">
                <form action="/customer/request/<?= $request['id'] ?>/payment" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?><input type="hidden" name="payment_method" value="qris">
                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-1">Bukti Pembayaran <span
                                class="text-red-500">*</span></label>
                        <input type="file" name="payment_proof" accept="image/*" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <button type="submit"
                        class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2.5 rounded-lg transition-colors"><i
                            class="bi bi-check-circle mr-2"></i>Kirim Bukti</button>
                </form>
            </div>
        </div>

    <?php elseif ($method === 'transfer'): ?>
        <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100">
                <h5 class="font-semibold text-sm m-0"><i class="bi bi-bank mr-2"></i>Transfer Bank</h5>
            </div>
            <div class="p-5">
                <p class="text-slate-500 text-sm mb-3">Transfer ke rekening:</p>
                <?php if (!empty($bank_accounts)): ?>
                    <?php foreach ($bank_accounts as $account): ?>
                        <div class="flex items-center p-4 bg-slate-50 rounded-lg mb-3">
                            <i class="bi bi-bank2 text-primary text-2xl mr-4"></i>
                            <div class="flex-1">
                                <div class="font-bold text-primary text-sm"><?= $account['bank'] ?></div>
                                <div class="text-lg font-semibold font-mono"><?= $account['account_number'] ?></div>
                                <div class="text-slate-400 text-xs">a.n. <?= $account['account_name'] ?></div>
                            </div>
                            <button class="copy-btn border border-primary text-primary px-3 py-1.5 rounded-lg text-xs font-medium"
                                data-copy="<?= $account['account_number'] ?>"><i class="bi bi-clipboard mr-1"></i>Salin</button>
                        </div>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div class="bg-yellow-50 border border-yellow-200 text-yellow-800 px-4 py-3 rounded-lg text-sm"><i
                            class="bi bi-exclamation-triangle mr-2"></i>Rekening belum tersedia.</div>
                <?php endif; ?>
            </div>
        </div>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100">
                <h5 class="font-semibold text-sm m-0"><i class="bi bi-upload mr-2"></i>Upload Bukti Transfer</h5>
            </div>
            <div class="p-5">
                <form action="/customer/request/<?= $request['id'] ?>/payment" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?><input type="hidden" name="payment_method" value="transfer">
                    <div class="mb-4">
                        <label class="block text-sm font-semibold mb-1">Bukti Transfer <span
                                class="text-red-500">*</span></label>
                        <input type="file" name="payment_proof" accept="image/*" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                    </div>
                    <button type="submit"
                        class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2.5 rounded-lg transition-colors"><i
                            class="bi bi-check-circle mr-2"></i>Kirim Bukti</button>
                </form>
            </div>
        </div>

    <?php elseif ($method === 'cash'): ?>
        <div class="bg-white rounded-xl shadow-sm overflow-hidden text-center p-10">
            <i class="bi bi-geo-alt text-primary text-5xl mb-3"></i>
            <h5 class="font-bold mb-2">Bayar di Kantor</h5>
            <p class="text-slate-500 text-sm mb-4">Datang ke kantor Birojasa Mas Dimas.</p>
            <div class="bg-slate-50 rounded-lg p-4 inline-block text-left text-sm mb-4">
                <div class="mb-1"><i class="bi bi-building mr-2 text-primary"></i><strong>Birojasa Mas Dimas</strong></div>
                <div><i class="bi bi-clock mr-2 text-primary"></i>Sen-Sab, 08:00-17:00</div>
            </div>
            <form action="/customer/request/<?= $request['id'] ?>/payment" method="POST">
                <?= csrf_field() ?><input type="hidden" name="payment_method" value="cash">
                <button type="submit" class="bg-primary hover:bg-primary-dark text-white font-semibold py-3 px-6 rounded-lg"
                    onclick="return confirm('Konfirmasi bayar cash?')"><i class="bi bi-check-circle mr-2"></i>Konfirmasi
                    Cash</button>
            </form>
        </div>
    <?php endif; ?>

    <div class="mt-4">
        <a href="/customer/request/<?= $request['id'] ?>/payment"
            class="border border-slate-300 text-slate-600 px-4 py-2 rounded-lg text-sm"><i
                class="bi bi-arrow-left mr-2"></i>Metode Lain</a>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.querySelectorAll('.copy-btn').forEach(function (btn) { btn.addEventListener('click', function () { navigator.clipboard.writeText(this.getAttribute('data-copy')).then(() => { btn.innerHTML = '<i class="bi bi-check mr-1"></i>Tersalin'; setTimeout(() => { btn.innerHTML = '<i class="bi bi-clipboard mr-1"></i>Salin' }, 2000) }) }) });
</script>
<?= $this->endSection() ?>