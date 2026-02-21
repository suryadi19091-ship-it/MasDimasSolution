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
            <div class="step-progress-item active">
                <div class="step-circle">2</div>
                <span>Estimasi Biaya</span>
            </div>
            <div class="step-progress-line"></div>
            <div class="step-progress-item">
                <div class="step-circle">3</div>
                <span>Pembayaran</span>
            </div>
            <div class="step-progress-line"></div>
            <div class="step-progress-item">
                <div class="step-circle">4</div>
                <span>Dokumen</span>
            </div>
        </div>

        <!-- Request Info -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0">
                    <i class="bi bi-file-earmark-text me-2"></i>
                    Permintaan #
                    <?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?>
                </h5>
            </div>
            <div class="card-body">
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">Layanan</div>
                    <div class="col-sm-8 fw-semibold">
                        <?= $request['service_name'] ?>
                    </div>
                </div>
                <div class="row mb-2">
                    <div class="col-sm-4 text-muted">No. Polisi</div>
                    <div class="col-sm-8 fw-semibold text-primary">
                        <?= $request['no_polisi'] ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Estimate Card -->
        <div class="card border-0 shadow-sm mb-4 border-start border-4 border-primary">
            <div class="card-header bg-primary text-white py-3">
                <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Rincian Estimasi Biaya</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr>
                                <td class="text-muted">Perkiraan Pajak Kendaraan</td>
                                <td class="text-end fw-semibold fs-5">Rp
                                    <?= number_format($request['estimated_tax'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr>
                                <td class="text-muted">Biaya Jasa</td>
                                <td class="text-end fw-semibold fs-5">Rp
                                    <?= number_format($request['service_fee'], 0, ',', '.') ?>
                                </td>
                            </tr>
                            <tr class="border-top">
                                <td class="fw-bold fs-5">Total</td>
                                <td class="text-end fw-bold fs-4 text-primary">Rp
                                    <?= number_format($request['total_amount'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <p class="text-muted mb-4">Apakah Anda menyetujui estimasi biaya di atas? Jika setuju, Anda akan
                    melanjutkan ke proses pembayaran.</p>

                <div class="d-flex gap-3">
                    <form action="/customer/request/<?= $request['id'] ?>/approve" method="POST" class="flex-grow-1">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-success w-100 btn-lg"
                            onclick="return confirm('Apakah Anda yakin menyetujui estimasi ini?')">
                            <i class="bi bi-check-circle me-2"></i>Setuju & Lanjutkan Bayar
                        </button>
                    </form>

                    <form action="/customer/request/<?= $request['id'] ?>/cancel" method="POST">
                        <?= csrf_field() ?>
                        <button type="submit" class="btn btn-outline-danger btn-lg"
                            onclick="return confirm('Apakah Anda yakin ingin membatalkan permintaan ini?')">
                            <i class="bi bi-x-circle me-2"></i>Batal
                        </button>
                    </form>
                </div>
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