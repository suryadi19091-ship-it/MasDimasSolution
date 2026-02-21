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
                class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold text-sm">
                <i class="bi bi-check"></i></div><span class="text-xs text-primary font-semibold">Bayar</span>
        </div>
        <div class="w-10 h-0.5 bg-green-500 mx-1 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dark text-white flex items-center justify-center font-semibold text-sm shadow-lg">
                4</div><span class="text-xs text-primary font-semibold">Dokumen</span>
        </div>
    </div>

    <!-- Info -->
    <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100">
            <h5 class="font-semibold text-sm m-0"><i class="bi bi-file-earmark-text mr-2"></i>Permintaan
                #<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?> — <?= $request['service_name'] ?></h5>
        </div>
        <div class="p-5">
            <div class="bg-blue-50 border border-blue-200 text-blue-800 px-4 py-3 rounded-lg text-sm">
                <i class="bi bi-info-circle mr-2"></i>Silakan upload dokumen-dokumen berikut untuk melengkapi pengajuan
                Anda.
            </div>
        </div>
    </div>

    <!-- Upload Form -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="bg-primary text-white px-5 py-3">
            <h5 class="font-semibold text-sm m-0"><i class="bi bi-cloud-arrow-up mr-2"></i>Upload Dokumen</h5>
        </div>
        <div class="p-5">
            <form action="/customer/request/<?= $request['id'] ?>/upload-docs" method="POST"
                enctype="multipart/form-data">
                <?= csrf_field() ?>

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        <i class="bi bi-file-earmark-image text-primary mr-1"></i>STNK Tampak Belakang <span
                            class="text-red-500">*</span>
                    </label>
                    <input type="file" name="stnk_belakang" accept="image/*" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
                    <small class="text-slate-400 text-xs">JPG, PNG, maks 5MB</small>
                    <div id="previewStnkBelakang" class="mt-2 hidden"><img id="imgStnkBelakang" src="" alt="Preview"
                            class="max-h-48 rounded-lg"></div>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        <i class="bi bi-person-vcard text-primary mr-1"></i>KTP <span class="text-red-500">*</span>
                    </label>
                    <input type="file" name="ktp" accept="image/*" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
                    <small class="text-slate-400 text-xs">JPG, PNG, maks 5MB</small>
                    <div id="previewKtp" class="mt-2 hidden"><img id="imgKtp" src="" alt="Preview"
                            class="max-h-48 rounded-lg"></div>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">
                        <i class="bi bi-journal-bookmark text-primary mr-1"></i>BPKB <span
                            class="text-xs bg-slate-200 text-slate-600 px-2 py-0.5 rounded-full ml-1">Opsional</span>
                    </label>
                    <input type="file" name="bpkb" accept="image/*"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm file:mr-3 file:py-1 file:px-3 file:rounded-md file:border-0 file:bg-primary/10 file:text-primary file:font-medium">
                    <small class="text-slate-400 text-xs">JPG, PNG, maks 5MB</small>
                    <div id="previewBpkb" class="mt-2 hidden"><img id="imgBpkb" src="" alt="Preview"
                            class="max-h-48 rounded-lg"></div>
                </div>

                <button type="submit"
                    class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-3 rounded-lg transition-colors">
                    <i class="bi bi-check-circle mr-2"></i>Kirim Dokumen
                </button>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function setupPreview(n, p, i) { document.querySelector('input[name="' + n + '"]').addEventListener('change', function (e) { var f = e.target.files[0]; if (f) { var r = new FileReader(); r.onload = function (e) { document.getElementById(i).src = e.target.result; document.getElementById(p).classList.remove('hidden') }; r.readAsDataURL(f) } }) }
    setupPreview('stnk_belakang', 'previewStnkBelakang', 'imgStnkBelakang');
    setupPreview('ktp', 'previewKtp', 'imgKtp');
    setupPreview('bpkb', 'previewBpkb', 'imgBpkb');
</script>
<?= $this->endSection() ?>