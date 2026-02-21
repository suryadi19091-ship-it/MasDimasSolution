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

        <!-- Billing Summary -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Ringkasan Biaya</h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col text-muted">Permintaan</div>
                    <div class="col-auto fw-semibold">#
                        <?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?> -
                        <?= $request['service_name'] ?>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col text-muted">No. Polisi</div>
                    <div class="col-auto fw-semibold">
                        <?= $request['no_polisi'] ?>
                    </div>
                </div>
                <hr>
                <div class="row mb-1">
                    <div class="col text-muted">Perkiraan Pajak</div>
                    <div class="col-auto">Rp
                        <?= number_format($request['estimated_tax'], 0, ',', '.') ?>
                    </div>
                </div>
                <div class="row mb-1">
                    <div class="col text-muted">Biaya Jasa</div>
                    <div class="col-auto">Rp
                        <?= number_format($request['service_fee'], 0, ',', '.') ?>
                    </div>
                </div>
                <hr>
                <div class="row">
                    <div class="col fw-bold fs-5">Total Pembayaran</div>
                    <div class="col-auto fw-bold fs-5 text-primary">Rp
                        <?= number_format($request['total_amount'], 0, ',', '.') ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Payment Method Selection -->
        <h5 class="mb-3"><i class="bi bi-credit-card me-2"></i>Pilih Metode Pembayaran</h5>
        <div class="row g-3">
            <!-- QRIS -->
            <div class="col-md-4">
                <a href="/customer/request/<?= $request['id'] ?>/payment-page?method=qris" class="text-decoration-none">
                    <div class="card border-0 shadow-sm payment-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="payment-icon mb-3">
                                <i class="bi bi-qr-code-scan"></i>
                            </div>
                            <h6 class="mb-1">QRIS</h6>
                            <p class="text-muted small mb-0">Scan QR Code</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Transfer -->
            <div class="col-md-4">
                <a href="/customer/request/<?= $request['id'] ?>/payment-page?method=transfer"
                    class="text-decoration-none">
                    <div class="card border-0 shadow-sm payment-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="payment-icon mb-3">
                                <i class="bi bi-bank"></i>
                            </div>
                            <h6 class="mb-1">Transfer Bank</h6>
                            <p class="text-muted small mb-0">Transfer ke rekening</p>
                        </div>
                    </div>
                </a>
            </div>

            <!-- Cash -->
            <div class="col-md-4">
                <a href="/customer/request/<?= $request['id'] ?>/payment-page?method=cash" class="text-decoration-none">
                    <div class="card border-0 shadow-sm payment-card h-100">
                        <div class="card-body text-center p-4">
                            <div class="payment-icon mb-3">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                            <h6 class="mb-1">Cash</h6>
                            <p class="text-muted small mb-0">Bayar di kantor</p>
                        </div>
                    </div>
                </a>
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

    .payment-card {
        transition: all 0.3s ease;
        cursor: pointer;
        border: 2px solid transparent !important;
    }

    .payment-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1) !important;
        border-color: #2563eb !important;
    }

    .payment-icon {
        width: 60px;
        height: 60px;
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        border-radius: 1rem;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto;
    }

    .payment-icon i {
        font-size: 1.5rem;
        color: white;
    }
</style>
<?= $this->endSection() ?>