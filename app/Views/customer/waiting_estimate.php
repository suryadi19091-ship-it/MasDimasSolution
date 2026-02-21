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
            <div class="step-progress-line"></div>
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
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Layanan</div>
                    <div class="col-sm-8 fw-semibold">
                        <?= $request['service_name'] ?>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">No. Polisi</div>
                    <div class="col-sm-8 fw-semibold text-primary">
                        <?= $request['no_polisi'] ?>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-sm-4 text-muted">Tanggal Pengajuan</div>
                    <div class="col-sm-8">
                        <?= date('d M Y, H:i', strtotime($request['created_at'])) ?>
                    </div>
                </div>
                <?php if ($request['stnk_front_photo']): ?>
                    <div class="row mb-3">
                        <div class="col-sm-4 text-muted">STNK Depan</div>
                        <div class="col-sm-8">
                            <img src="<?= base_url('writable/' . $request['stnk_front_photo']) ?>" alt="STNK Depan"
                                class="img-fluid rounded" style="max-height: 200px;">
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Waiting Card -->
        <div class="card border-0 shadow-sm text-center">
            <div class="card-body py-5">
                <div class="waiting-animation mb-4">
                    <div class="spinner-border text-primary" style="width: 4rem; height: 4rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
                <h4 class="mb-3">Menunggu Estimasi dari Admin</h4>
                <p class="text-muted mb-4">Permintaan Anda sedang ditinjau oleh tim kami. Admin akan segera mengirimkan
                    perkiraan biaya pajak dan harga jasa.</p>
                <div class="d-flex justify-content-center gap-3">
                    <a href="/customer/chat/<?= $request['id'] ?>" class="btn btn-outline-primary">
                        <i class="bi bi-chat-dots me-2"></i>Chat Admin
                    </a>
                    <a href="/customer/my-requests" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left me-2"></i>Kembali
                    </a>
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

    .waiting-animation {
        animation: pulse 2s ease-in-out infinite;
    }

    @keyframes pulse {

        0%,
        100% {
            opacity: 1;
        }

        50% {
            opacity: 0.5;
        }
    }
</style>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Auto-refresh every 30 seconds to check for estimate
    setTimeout(function () {
        location.reload();
    }, 30000);
</script>
<?= $this->endSection() ?>