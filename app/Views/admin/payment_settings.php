<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-3xl mx-auto space-y-6">
    <!-- QRIS Image -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100">
            <h5 class="font-semibold text-sm m-0"><i class="bi bi-qr-code mr-2"></i>QRIS Pembayaran</h5>
        </div>
        <div class="p-5">
            <form action="/admin/payment-settings/qris" method="POST" enctype="multipart/form-data">
                <?= csrf_field() ?>
                <div class="flex flex-col sm:flex-row items-start gap-6">
                    <div class="w-48 h-48 bg-slate-50 rounded-lg flex items-center justify-center flex-shrink-0">
                        <?php if (!empty($qris_image)): ?>
                            <img src="<?= base_url('writable/' . $qris_image) ?>" alt="QRIS"
                                class="max-w-full max-h-full rounded-lg">
                        <?php else: ?>
                            <i class="bi bi-qr-code text-slate-300 text-5xl"></i>
                        <?php endif; ?>
                    </div>
                    <div class="flex-1 w-full">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Upload Gambar QRIS Baru</label>
                        <input type="file" name="qris_image" accept="image/*"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-primary/10 file:text-primary file:font-medium mb-2">
                        <small class="text-slate-400 text-xs block mb-3">Format: JPG, PNG (Maks 2MB)</small>
                        <button type="submit"
                            class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors"><i
                                class="bi bi-check-circle mr-2"></i>Simpan QRIS</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Bank Accounts -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100 flex justify-between items-center">
            <h5 class="font-semibold text-sm m-0"><i class="bi bi-bank mr-2"></i>Rekening Bank</h5>
        </div>
        <div class="p-5">
            <?php if (!empty($bank_accounts)): ?>
                <div class="space-y-3 mb-4">
                    <?php foreach ($bank_accounts as $index => $acc): ?>
                        <div class="flex items-center p-4 bg-slate-50 rounded-lg">
                            <i class="bi bi-bank2 text-primary text-xl mr-4"></i>
                            <div class="flex-1">
                                <div class="font-bold text-primary text-sm"><?= $acc['bank'] ?></div>
                                <div class="font-semibold font-mono"><?= $acc['account_number'] ?></div>
                                <div class="text-slate-400 text-xs">a.n. <?= $acc['account_name'] ?></div>
                            </div>
                            <form action="/admin/payment-settings/bank/delete/<?= $index ?>" method="POST">
                                <?= csrf_field() ?><button type="submit" class="text-red-500 hover:text-red-700 text-sm"
                                    onclick="return confirm('Hapus rekening ini?')"><i class="bi bi-trash"></i></button>
                            </form>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <!-- Add Form -->
            <form action="/admin/payment-settings/bank/add" method="POST"
                class="border border-slate-200 rounded-lg p-4">
                <?= csrf_field() ?>
                <h6 class="font-semibold text-sm text-slate-700 mb-3"><i class="bi bi-plus-circle mr-1"></i>Tambah
                    Rekening</h6>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 mb-3">
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Nama Bank</label>
                        <input type="text" name="bank" required placeholder="BCA, BNI, dll"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">No. Rekening</label>
                        <input type="text" name="account_number" required placeholder="1234567890"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-600 mb-1">Atas Nama</label>
                        <input type="text" name="account_name" required placeholder="Nama pemilik"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-primary outline-none">
                    </div>
                </div>
                <button type="submit"
                    class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors"><i
                        class="bi bi-plus-circle mr-2"></i>Tambah</button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>