<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-info-circle me-2"></i>Detail Layanan</h5>
            </div>
            <div class="card-body">
                <h4 class="text-primary mb-3"><?= $service['name'] ?></h4>
                <p class="text-muted"><?= $service['description'] ?? 'Layanan pengurusan dokumen kendaraan.' ?></p>

                <?php if ($service['price'] > 0): ?>
                    <div class="alert alert-light border">
                        <strong>Biaya Layanan:</strong> <span class="text-primary fs-5">Rp
                            <?= number_format($service['price'], 0, ',', '.') ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Info Steps -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-list-ol me-2"></i>Tahapan Pengajuan</h5>
            </div>
            <div class="card-body">
                <div class="step-list">
                    <div class="step-item active">
                        <div class="step-number">1</div>
                        <div class="step-content">
                            <strong>Input No. Polisi & Upload STNK Depan</strong>
                            <p class="text-muted small mb-0">Masukkan nomor polisi dan foto STNK tampak depan</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">2</div>
                        <div class="step-content">
                            <strong>Menunggu Estimasi Admin</strong>
                            <p class="text-muted small mb-0">Admin akan mengirimkan perkiraan biaya pajak dan jasa</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">3</div>
                        <div class="step-content">
                            <strong>Konfirmasi & Pembayaran</strong>
                            <p class="text-muted small mb-0">Setujui estimasi dan pilih metode pembayaran</p>
                        </div>
                    </div>
                    <div class="step-item">
                        <div class="step-number">4</div>
                        <div class="step-content">
                            <strong>Upload Dokumen Lengkap</strong>
                            <p class="text-muted small mb-0">Upload STNK belakang, KTP, dan BPKB (opsional)</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <!-- Submit Request Form - Step 1 -->
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="bi bi-send me-2"></i>Ajukan Permintaan</h5>
            </div>
            <div class="card-body">
                <form action="/customer/request/submit-initial" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="service_id" value="<?= $service['id'] ?>">

                    <div class="mb-3">
                        <label for="no_polisi" class="form-label fw-semibold">Nomor Polisi <span
                                class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="no_polisi" name="no_polisi"
                            placeholder="Contoh: B 1234 ABC" required style="text-transform: uppercase;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Foto STNK Tampak Depan <span
                                class="text-danger">*</span></label>
                        <div class="upload-area" id="stnkUploadArea">
                            <input type="file" class="form-control" name="stnk_front" id="stnk_front" accept="image/*"
                                required>
                            <div id="stnkPreview" class="mt-2" style="display: none;">
                                <img id="stnkPreviewImg" src="" alt="Preview" class="img-fluid rounded"
                                    style="max-height: 200px;">
                            </div>
                        </div>
                        <small class="text-muted">Format: JPG, PNG, JPEG (Maks 5MB)</small>
                    </div>

                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan Tambahan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3"
                            placeholder="Tulis catatan jika diperlukan..."></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>Ajukan Permintaan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
    .step-list {
        position: relative;
    }

    .step-item {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 0;
        position: relative;
    }

    .step-item:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 18px;
        top: 50px;
        bottom: 0;
        width: 2px;
        background: #e2e8f0;
    }

    .step-item.active .step-number {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
    }

    .step-number {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        flex-shrink: 0;
    }

    .step-content {
        flex-grow: 1;
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // STNK preview
    document.getElementById('stnk_front').addEventListener('change', function (e) {
        const file = e.target.files[0];
        if (file) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('stnkPreviewImg').src = e.target.result;
                document.getElementById('stnkPreview').style.display = 'block';
            };
            reader.readAsDataURL(file);
        }
    });
</script>
<?= $this->endSection() ?>