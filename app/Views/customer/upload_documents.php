<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <!-- Progress Steps -->
        <div class="step-progress mb-4">
            <div class="step-progress-item completed">
                <div class="step-circle"><i class="bi bi-check"></i></div>
                <span>Data Kendaraan</span>
            </div>
            <div class="step-progress-line completed"></div>
            <div class="step-progress-item completed">
                <div class="step-circle"><i class="bi bi-check"></i></div>
                <span>Estimasi Biaya</span>
            </div>
            <div class="step-progress-line completed"></div>
            <div class="step-progress-item completed">
                <div class="step-circle"><i class="bi bi-check"></i></div>
                <span>Pembayaran</span>
            </div>
            <div class="step-progress-line completed"></div>
            <div class="step-progress-item active">
                <div class="step-circle">4</div>
                <span>Dokumen</span>
            </div>
        </div>

        <!-- Info -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Permintaan #
                    <?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?> —
                    <?= $request['service_name'] ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="alert alert-info mb-0">
                    <i class="bi bi-info-circle me-2"></i>
                    Silakan upload dokumen-dokumen berikut untuk melengkapi pengajuan Anda.
                </div>
            </div>
        </div>

        <!-- Upload Form -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="bi bi-cloud-arrow-up me-2"></i>Upload Dokumen</h5>
            </div>
            <div class="card-body">
                <form action="/customer/request/<?= $request['id'] ?>/upload-docs" method="POST"
                    enctype="multipart/form-data">
                    <?= csrf_field() ?>

                    <!-- STNK Belakang -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-file-earmark-image text-primary me-1"></i>
                            STNK Tampak Belakang <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" name="stnk_belakang" accept="image/*" required>
                        <small class="text-muted">Upload foto STNK bagian belakang (JPG, PNG, maks 5MB)</small>
                        <div id="previewStnkBelakang" class="mt-2" style="display: none;">
                            <img id="imgStnkBelakang" src="" alt="Preview" class="img-fluid rounded"
                                style="max-height: 200px;">
                        </div>
                    </div>

                    <!-- KTP -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-person-vcard text-primary me-1"></i>
                            KTP <span class="text-danger">*</span>
                        </label>
                        <input type="file" class="form-control" name="ktp" accept="image/*" required>
                        <small class="text-muted">Upload foto KTP pemilik kendaraan (JPG, PNG, maks 5MB)</small>
                        <div id="previewKtp" class="mt-2" style="display: none;">
                            <img id="imgKtp" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>

                    <!-- BPKB (Opsional) -->
                    <div class="mb-4">
                        <label class="form-label fw-semibold">
                            <i class="bi bi-journal-bookmark text-primary me-1"></i>
                            BPKB <span class="badge bg-secondary">Opsional</span>
                        </label>
                        <input type="file" class="form-control" name="bpkb" accept="image/*">
                        <small class="text-muted">Upload foto BPKB jika tersedia (JPG, PNG, maks 5MB)</small>
                        <div id="previewBpkb" class="mt-2" style="display: none;">
                            <img id="imgBpkb" src="" alt="Preview" class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 btn-lg">
                        <i class="bi bi-check-circle me-2"></i>Kirim Dokumen
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .step-progress {
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 1rem 0;
    }

    .step-progress-item {
        display: flex;
        flex-direction: column;
        align-items: center;
        gap: 0.5rem;
    }

    .step-progress-item span {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
    }

    .step-progress-item.active span,
    .step-progress-item.completed span {
        color: #2563eb;
        font-weight: 600;
    }

    .step-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        font-size: 0.875rem;
    }

    .step-progress-item.active .step-circle {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
    }

    .step-progress-item.completed .step-circle {
        background: #22c55e;
        color: white;
    }

    .step-progress-line {
        width: 60px;
        height: 2px;
        background: #e2e8f0;
        margin: 0 0.5rem;
        margin-bottom: 1.5rem;
    }

    .step-progress-line.completed {
        background: #22c55e;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Preview uploads
    function setupPreview(inputName, previewId, imgId) {
        document.querySelector('input[name="' + inputName + '"]').addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    document.getElementById(imgId).src = e.target.result;
                    document.getElementById(previewId).style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    }

    setupPreview('stnk_belakang', 'previewStnkBelakang', 'imgStnkBelakang');
    setupPreview('ktp', 'previewKtp', 'imgKtp');
    setupPreview('bpkb', 'previewBpkb', 'imgBpkb');
</script>
<?= $this->endSection() ?>