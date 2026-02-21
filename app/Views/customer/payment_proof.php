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
            <div class="step-progress-item active">
                <div class="step-circle">3</div>
                <span>Pembayaran</span>
            </div>
            <div class="step-progress-line"></div>
            <div class="step-progress-item">
                <div class="step-circle">4</div>
                <span>Dokumen</span>
            </div>
        </div>

        <!-- Total Amount -->
        <div class="alert alert-primary d-flex align-items-center mb-4">
            <i class="bi bi-info-circle fs-4 me-3"></i>
            <div>
                <strong>Total Pembayaran:</strong>
                <span class="fs-5 fw-bold ms-2">Rp
                    <?= number_format($request['total_amount'], 0, ',', '.') ?>
                </span>
            </div>
        </div>

        <?php if ($method === 'qris'): ?>
            <!-- QRIS Payment -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-qr-code-scan me-2"></i>Pembayaran QRIS</h5>
                </div>
                <div class="card-body text-center">
                    <?php if ($qris_image): ?>
                        <div class="mb-3">
                            <img src="<?= base_url('writable/' . $qris_image) ?>" alt="QRIS Code" class="img-fluid rounded"
                                style="max-width: 300px;">
                        </div>
                    <?php else: ?>
                        <div class="mb-3 p-5 bg-light rounded">
                            <i class="bi bi-qr-code text-muted" style="font-size: 5rem;"></i>
                            <p class="text-muted mt-2">QR Code belum tersedia. Hubungi admin.</p>
                        </div>
                    <?php endif; ?>
                    <p class="text-muted">Scan QR Code di atas menggunakan aplikasi e-wallet atau mobile banking Anda</p>
                </div>
            </div>

            <!-- Upload Bukti Bayar -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-upload me-2"></i>Upload Bukti Pembayaran</h5>
                </div>
                <div class="card-body">
                    <form action="/customer/request/<?= $request['id'] ?>/payment" method="POST"
                        enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="payment_method" value="qris">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bukti Pembayaran <span
                                    class="text-danger">*</span></label>
                            <input type="file" class="form-control" name="payment_proof" accept="image/*" required>
                            <small class="text-muted">Upload screenshot bukti transfer/pembayaran (JPG, PNG)</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-2"></i>Kirim Bukti Pembayaran
                        </button>
                    </form>
                </div>
            </div>

        <?php elseif ($method === 'transfer'): ?>
            <!-- Transfer Payment -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-bank me-2"></i>Pembayaran Transfer Bank</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted mb-3">Silakan transfer ke salah satu rekening berikut:</p>

                    <?php if (!empty($bank_accounts)): ?>
                        <?php foreach ($bank_accounts as $account): ?>
                            <div class="d-flex align-items-center p-3 bg-light rounded mb-3">
                                <div class="me-3">
                                    <i class="bi bi-bank2 text-primary fs-3"></i>
                                </div>
                                <div class="flex-grow-1">
                                    <div class="fw-bold text-primary">
                                        <?= $account['bank'] ?>
                                    </div>
                                    <div class="fs-5 fw-semibold font-monospace">
                                        <?= $account['account_number'] ?>
                                    </div>
                                    <div class="text-muted small">a.n.
                                        <?= $account['account_name'] ?>
                                    </div>
                                </div>
                                <button class="btn btn-outline-primary btn-sm copy-btn"
                                    data-copy="<?= $account['account_number'] ?>">
                                    <i class="bi bi-clipboard me-1"></i>Salin
                                </button>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle me-2"></i>
                            Rekening pembayaran belum tersedia. Hubungi admin.
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Upload Bukti Bayar -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-upload me-2"></i>Upload Bukti Transfer</h5>
                </div>
                <div class="card-body">
                    <form action="/customer/request/<?= $request['id'] ?>/payment" method="POST"
                        enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <input type="hidden" name="payment_method" value="transfer">

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Bukti Transfer <span class="text-danger">*</span></label>
                            <input type="file" class="form-control" name="payment_proof" accept="image/*" required>
                            <small class="text-muted">Upload screenshot bukti transfer (JPG, PNG)</small>
                        </div>

                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-2"></i>Kirim Bukti Transfer
                        </button>
                    </form>
                </div>
            </div>

        <?php elseif ($method === 'cash'): ?>
            <!-- Cash Payment -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-cash-stack me-2"></i>Pembayaran Cash</h5>
                </div>
                <div class="card-body text-center py-5">
                    <div class="mb-3">
                        <i class="bi bi-geo-alt text-primary" style="font-size: 4rem;"></i>
                    </div>
                    <h5 class="mb-3">Bayar Langsung di Kantor</h5>
                    <p class="text-muted mb-4">Silakan datang ke kantor Birojasa Mas Dimas untuk melakukan pembayaran secara
                        langsung.</p>

                    <div class="bg-light rounded p-4 text-start d-inline-block">
                        <div class="mb-2"><i class="bi bi-building me-2 text-primary"></i><strong>Birojasa Mas Dimas
                                Solutions</strong></div>
                        <div class="mb-2"><i class="bi bi-clock me-2 text-primary"></i>Senin - Sabtu, 08:00 - 17:00 WIB
                        </div>
                    </div>

                    <form action="/customer/request/<?= $request['id'] ?>/payment" method="POST" class="mt-4">
                        <?= csrf_field() ?>
                        <input type="hidden" name="payment_method" value="cash">

                        <button type="submit" class="btn btn-primary btn-lg"
                            onclick="return confirm('Konfirmasi bahwa Anda akan membayar secara cash di kantor?')">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Bayar Cash
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Back button -->
        <div class="mt-3">
            <a href="/customer/request/<?= $request['id'] ?>/payment" class="btn btn-outline-secondary">
                <i class="bi bi-arrow-left me-2"></i>Pilih Metode Lain
            </a>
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
    // Copy button functionality
    document.querySelectorAll('.copy-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const text = this.getAttribute('data-copy');
            navigator.clipboard.writeText(text).then(function () {
                btn.innerHTML = '<i class="bi bi-check me-1"></i>Tersalin';
                btn.classList.remove('btn-outline-primary');
                btn.classList.add('btn-success');
                setTimeout(function () {
                    btn.innerHTML = '<i class="bi bi-clipboard me-1"></i>Salin';
                    btn.classList.remove('btn-success');
                    btn.classList.add('btn-outline-primary');
                }, 2000);
            });
        });
    });
</script>
<?= $this->endSection() ?>