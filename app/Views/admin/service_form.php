<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-<?= isset($service) ? 'pencil' : 'plus-circle' ?> me-2"></i>
                    <?= isset($service) ? 'Edit Layanan' : 'Tambah Layanan Baru' ?>
                </h5>
            </div>
            <div class="card-body">
                <form
                    action="<?= isset($service) ? '/admin/service/' . $service['id'] . '/edit' : '/admin/service/add' ?>"
                    method="POST">
                    <?= csrf_field() ?>

                    <div class="mb-3">
                        <label for="name" class="form-label">Nama Layanan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" id="name" name="name"
                            value="<?= old('name', $service['name'] ?? '') ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description"
                            rows="3"><?= old('description', $service['description'] ?? '') ?></textarea>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="price" class="form-label">Harga (Rp)</label>
                            <input type="number" class="form-control" id="price" name="price"
                                value="<?= old('price', $service['price'] ?? 0) ?>" min="0" step="1000">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label for="icon" class="form-label">Icon (Bootstrap Icons)</label>
                            <input type="text" class="form-control" id="icon" name="icon"
                                value="<?= old('icon', $service['icon'] ?? '') ?>" placeholder="bi-file-earmark-text">
                            <small class="text-muted">Lihat: <a href="https://icons.getbootstrap.com/"
                                    target="_blank">Bootstrap Icons</a></small>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="service_category" class="form-label">Kategori Layanan</label>
                        <select class="form-select" id="service_category" name="service_category">
                            <option value="perpanjangan" <?= old('service_category', $service['service_category'] ?? '') === 'perpanjangan' ? 'selected' : '' ?>>Perpanjangan / Balik Nama 1 Daerah</option>
                            <option value="balik_nama_luar_daerah" <?= old('service_category', $service['service_category'] ?? '') === 'balik_nama_luar_daerah' ? 'selected' : '' ?>>
                                Balik Nama Luar Daerah</option>
                        </select>
                        <small class="text-muted">Menentukan tahapan proses tracking (3 langkah)</small>
                    </div>

                    <div class="mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                                <?= old('is_active', $service['is_active'] ?? 1) ? 'checked' : '' ?>>
                            <label class="form-check-label" for="is_active">
                                Layanan Aktif
                            </label>
                        </div>
                    </div>

                    <hr>

                    <h6 class="mb-3"><i class="bi bi-list-check me-2"></i>Persyaratan Dokumen</h6>

                    <div id="requirements-container">
                        <?php if (isset($service['requirements']) && !empty($service['requirements'])): ?>
                            <?php foreach ($service['requirements'] as $index => $req): ?>
                                <div class="requirement-row border rounded p-3 mb-3">
                                    <div class="row">
                                        <div class="col-md-5 mb-2">
                                            <input type="text" class="form-control" name="requirements[<?= $index ?>][name]"
                                                value="<?= $req['requirement_name'] ?>" placeholder="Nama Persyaratan">
                                        </div>
                                        <div class="col-md-5 mb-2">
                                            <input type="text" class="form-control"
                                                name="requirements[<?= $index ?>][description]"
                                                value="<?= $req['description'] ?>" placeholder="Keterangan">
                                        </div>
                                        <div class="col-md-2 mb-2 d-flex align-items-center">
                                            <div class="form-check me-2">
                                                <input class="form-check-input" type="checkbox"
                                                    name="requirements[<?= $index ?>][mandatory]" <?= $req['is_mandatory'] ? 'checked' : '' ?>>
                                                <label class="form-check-label small">Wajib</label>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-danger remove-requirement">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>

                    <button type="button" class="btn btn-outline-secondary mb-4" id="add-requirement">
                        <i class="bi bi-plus me-2"></i>Tambah Persyaratan
                    </button>

                    <hr>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="bi bi-check-circle me-2"></i>Simpan
                        </button>
                        <a href="/admin/services" class="btn btn-outline-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let reqIndex = <?= isset($service['requirements']) ? count($service['requirements']) : 0 ?>;

    document.getElementById('add-requirement').addEventListener('click', function () {
        const container = document.getElementById('requirements-container');
        const html = `
            <div class="requirement-row border rounded p-3 mb-3">
                <div class="row">
                    <div class="col-md-5 mb-2">
                        <input type="text" class="form-control" name="requirements[${reqIndex}][name]" placeholder="Nama Persyaratan">
                    </div>
                    <div class="col-md-5 mb-2">
                        <input type="text" class="form-control" name="requirements[${reqIndex}][description]" placeholder="Keterangan">
                    </div>
                    <div class="col-md-2 mb-2 d-flex align-items-center">
                        <div class="form-check me-2">
                            <input class="form-check-input" type="checkbox" name="requirements[${reqIndex}][mandatory]" checked>
                            <label class="form-check-label small">Wajib</label>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger remove-requirement">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                </div>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        reqIndex++;
    });

    document.addEventListener('click', function (e) {
        if (e.target.closest('.remove-requirement')) {
            e.target.closest('.requirement-row').remove();
        }
    });
</script>
<?= $this->endSection() ?>