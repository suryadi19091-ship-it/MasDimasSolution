<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="mb-0"><i class="bi bi-gear me-2"></i>Pengaturan Pembayaran</h4>
        </div>

        <form action="/admin/payment-settings" method="POST" enctype="multipart/form-data">
            <?= csrf_field() ?>

            <!-- QRIS Setting -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-qr-code-scan me-2"></i>QRIS</h5>
                </div>
                <div class="card-body">
                    <?php if ($qris_image): ?>
                        <div class="mb-3 text-center">
                            <p class="text-muted small mb-2">QR Code saat ini:</p>
                            <img src="<?= base_url('writable/' . $qris_image) ?>" alt="QRIS"
                                class="img-fluid rounded border" style="max-width: 250px;">
                        </div>
                    <?php endif; ?>
                    <div class="mb-0">
                        <label class="form-label fw-semibold">
                            <?= $qris_image ? 'Ganti Gambar QR Code' : 'Upload Gambar QR Code' ?>
                        </label>
                        <input type="file" class="form-control" name="qris_image" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG (disarankan ukuran 300x300 px)</small>
                    </div>
                </div>
            </div>

            <!-- Bank Accounts -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-bank me-2"></i>Rekening Bank</h5>
                    <button type="button" class="btn btn-sm btn-primary" onclick="addBankAccount()">
                        <i class="bi bi-plus me-1"></i>Tambah Rekening
                    </button>
                </div>
                <div class="card-body">
                    <div id="bankAccountsContainer">
                        <?php if (!empty($bank_accounts)): ?>
                            <?php foreach ($bank_accounts as $index => $account): ?>
                                <div class="bank-account-item p-3 bg-light rounded mb-3">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <strong>Rekening #
                                            <?= $index + 1 ?>
                                        </strong>
                                        <button type="button" class="btn btn-sm btn-outline-danger"
                                            onclick="this.closest('.bank-account-item').remove()">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </div>
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <label class="form-label small">Nama Bank</label>
                                            <input type="text" class="form-control" name="bank_accounts[<?= $index ?>][bank]"
                                                value="<?= $account['bank'] ?>" placeholder="BCA" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">No. Rekening</label>
                                            <input type="text" class="form-control"
                                                name="bank_accounts[<?= $index ?>][account_number]"
                                                value="<?= $account['account_number'] ?>" placeholder="1234567890" required>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small">Nama Pemilik</label>
                                            <input type="text" class="form-control"
                                                name="bank_accounts[<?= $index ?>][account_name]"
                                                value="<?= $account['account_name'] ?>" placeholder="Nama Pemilik">
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-lg w-100">
                <i class="bi bi-check-circle me-2"></i>Simpan Pengaturan
            </button>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    let bankIndex = <?= count($bank_accounts ?? []) ?>;

    function addBankAccount() {
        const container = document.getElementById('bankAccountsContainer');
        const html = `
            <div class="bank-account-item p-3 bg-light rounded mb-3">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <strong>Rekening Baru</strong>
                    <button type="button" class="btn btn-sm btn-outline-danger" onclick="this.closest('.bank-account-item').remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
                <div class="row g-2">
                    <div class="col-md-4">
                        <label class="form-label small">Nama Bank</label>
                        <input type="text" class="form-control" name="bank_accounts[${bankIndex}][bank]" placeholder="BCA" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">No. Rekening</label>
                        <input type="text" class="form-control" name="bank_accounts[${bankIndex}][account_number]" placeholder="1234567890" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label small">Nama Pemilik</label>
                        <input type="text" class="form-control" name="bank_accounts[${bankIndex}][account_name]" placeholder="Nama Pemilik">
                    </div>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        bankIndex++;
    }
</script>
<?= $this->endSection() ?>