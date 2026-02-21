<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Form Column (first on mobile) -->
    <div class="lg:col-span-4 order-1 lg:order-2">
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="bg-primary text-white px-5 py-3">
                <h5 class="font-semibold text-sm m-0"><i class="bi bi-send mr-2"></i>Ajukan Permintaan</h5>
            </div>
            <div class="p-5">
                <form action="/customer/request/submit-initial" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="service_id" value="<?= $service['id'] ?>">

                    <div class="mb-4">
                        <label for="no_polisi" class="block text-sm font-semibold text-slate-700 mb-1">Nomor Polisi
                            <span class="text-red-500">*</span></label>
                        <input type="text" id="no_polisi" name="no_polisi" placeholder="CONTOH: B 1234 ABC" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none uppercase">
                    </div>

                    <div class="mb-4">
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Foto STNK Tampak Depan <span
                                class="text-red-500">*</span></label>
                        <input type="file" name="stnk_front" id="stnk_front" accept="image/*" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
                        <div id="stnkPreview" class="mt-2 hidden">
                            <img id="stnkPreviewImg" src="" alt="Preview" class="max-h-48 rounded-lg">
                        </div>
                        <small class="text-slate-400 text-xs">Format: JPG, PNG, JPEG (Maks 5MB)</small>
                    </div>

                    <div class="mb-4">
                        <label for="notes" class="block text-sm text-slate-700 mb-1">Catatan Tambahan</label>
                        <textarea id="notes" name="notes" rows="3" placeholder="Tulis catatan jika diperlukan..."
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none"></textarea>
                    </div>

                    <button type="submit"
                        class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2.5 rounded-lg transition-colors">
                        <i class="bi bi-check-circle mr-2"></i>Ajukan Permintaan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <!-- Detail Column -->
    <div class="lg:col-span-8 order-2 lg:order-1">
        <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
            <div class="bg-white px-5 py-3 border-b border-slate-100">
                <h5 class="font-semibold text-sm m-0"><i class="bi bi-info-circle mr-2"></i>Detail Layanan</h5>
            </div>
            <div class="p-5">
                <h4 class="text-primary font-bold text-lg mb-2"><?= $service['name'] ?></h4>
                <p class="text-slate-500 text-sm">
                    <?= $service['description'] ?? 'Layanan pengurusan dokumen kendaraan.' ?></p>
                <?php if ($service['price'] > 0): ?>
                    <div class="bg-slate-50 border border-slate-200 rounded-lg px-4 py-3 mt-3">
                        <strong class="text-slate-700">Biaya Layanan:</strong>
                        <span class="text-primary text-lg font-bold ml-2">Rp
                            <?= number_format($service['price'], 0, ',', '.') ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Steps -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="bg-white px-5 py-3 border-b border-slate-100">
                <h5 class="font-semibold text-sm m-0"><i class="bi bi-list-ol mr-2"></i>Tahapan Pengajuan</h5>
            </div>
            <div class="p-5 space-y-0">
                <?php
                $steps = [
                    ['Input No. Polisi & Upload STNK Depan', 'Masukkan nomor polisi dan foto STNK tampak depan', true],
                    ['Menunggu Estimasi Admin', 'Admin akan mengirimkan perkiraan biaya pajak dan jasa', false],
                    ['Konfirmasi & Pembayaran', 'Setujui estimasi dan pilih metode pembayaran', false],
                    ['Upload Dokumen Lengkap', 'Upload STNK belakang, KTP, dan BPKB (opsional)', false],
                ];
                ?>
                <?php foreach ($steps as $i => $step): ?>
                    <div class="flex items-start gap-4 py-3 relative">
                        <div
                            class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-semibold flex-shrink-0 <?= $step[2] ? 'bg-gradient-to-br from-primary to-primary-dark text-white' : 'bg-slate-200 text-slate-500' ?>">
                            <?= $i + 1 ?>
                        </div>
                        <div class="flex-1 pb-3 <?= $i < 3 ? 'border-b border-slate-100' : '' ?>">
                            <strong class="text-slate-800 text-sm"><?= $step[0] ?></strong>
                            <p class="text-slate-400 text-xs mt-0.5 m-0"><?= $step[1] ?></p>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.getElementById('stnk_front').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('stnkPreviewImg').src = e.target.result;
                document.getElementById('stnkPreview').classList.remove('hidden');
            };
            reader.readAsDataURL(file);
        }
    });
</script>
<?= $this->endSection() ?>