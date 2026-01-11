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
                        <strong>Biaya Layanan:</strong> <span class="text-primary fs-5">Rp <?= number_format($service['price'], 0, ',', '.') ?></span>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <!-- Requirements -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-list-check me-2"></i>Persyaratan Dokumen</h5>
            </div>
            <div class="card-body">
                <?php if (!empty($service['requirements'])): ?>
                    <ul class="list-group list-group-flush">
                        <?php foreach ($service['requirements'] as $req): ?>
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    <i class="bi bi-file-earmark text-primary me-2"></i>
                                    <strong><?= $req['requirement_name'] ?></strong>
                                    <?php if ($req['description']): ?>
                                        <br><small class="text-muted"><?= $req['description'] ?></small>
                                    <?php endif; ?>
                                </div>
                                <?php if ($req['is_mandatory']): ?>
                                    <span class="badge bg-danger">Wajib</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Opsional</span>
                                <?php endif; ?>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                <?php else: ?>
                    <p class="text-muted mb-0">Tidak ada persyaratan khusus untuk layanan ini.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <div class="col-lg-4">
        <!-- Submit Request Form -->
        <div class="card border-0 shadow-sm sticky-top" style="top: 100px;">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="bi bi-send me-2"></i>Ajukan Permintaan</h5>
            </div>
            <div class="card-body">
                <form action="/customer/request/submit" method="POST" enctype="multipart/form-data">
                    <?= csrf_field() ?>
                    <input type="hidden" name="service_id" value="<?= $service['id'] ?>">
                    
                    <?php if (!empty($service['requirements'])): ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Upload Dokumen</label>
                            <?php foreach ($service['requirements'] as $index => $req): ?>
                                <div class="mb-2">
                                    <label class="form-label small text-muted">
                                        <?= $req['requirement_name'] ?>
                                        <?php if ($req['is_mandatory']): ?>
                                            <span class="text-danger">*</span>
                                        <?php endif; ?>
                                    </label>
                                    <input type="hidden" name="requirement_id[]" value="<?= $req['id'] ?>">
                                    <input type="file" class="form-control form-control-sm" name="documents[]" <?= $req['is_mandatory'] ? 'required' : '' ?>>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                    
                    <div class="mb-3">
                        <label for="notes" class="form-label">Catatan Tambahan</label>
                        <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Tulis catatan jika diperlukan..."></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="bi bi-check-circle me-2"></i>Ajukan Permintaan
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
