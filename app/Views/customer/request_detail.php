<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="row">
    <div class="col-lg-8">
        <!-- Request Info -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-file-earmark-text me-2"></i>
                        Permintaan #<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?>
                    </h5>
                    <span
                        class="badge bg-<?= \App\Models\RequestStatusHistoryModel::getStatusColor($request['status']) ?> px-3 py-2">
                        <?= \App\Models\RequestStatusHistoryModel::getStatusLabel($request['status']) ?>
                    </span>
                </div>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-sm-6">
                        <div class="text-muted small">Layanan</div>
                        <div class="fw-semibold"><?= $request['service_name'] ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">No. Polisi</div>
                        <div class="fw-semibold text-primary"><?= $request['no_polisi'] ?? '-' ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Tanggal Pengajuan</div>
                        <div class="fw-semibold"><?= date('d M Y, H:i', strtotime($request['created_at'])) ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Metode Pembayaran</div>
                        <div class="fw-semibold">
                            <?= $request['payment_method'] ? strtoupper($request['payment_method']) : '-' ?></div>
                    </div>
                    <?php if ($request['total_amount']): ?>
                        <div class="col-sm-6">
                            <div class="text-muted small">Total Biaya</div>
                            <div class="fw-semibold text-primary fs-5">Rp
                                <?= number_format($request['total_amount'], 0, ',', '.') ?></div>
                        </div>
                        <div class="col-sm-6">
                            <div class="text-muted small">Status Pembayaran</div>
                            <div class="fw-semibold">
                                <?php
                                $paymentLabels = ['unpaid' => 'Belum Bayar', 'pending' => 'Menunggu Konfirmasi', 'confirmed' => 'Dikonfirmasi'];
                                $paymentColors = ['unpaid' => 'danger', 'pending' => 'warning', 'confirmed' => 'success'];
                                $ps = $request['payment_status'] ?? 'unpaid';
                                ?>
                                <span
                                    class="badge bg-<?= $paymentColors[$ps] ?? 'secondary' ?>"><?= $paymentLabels[$ps] ?? $ps ?></span>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($request['notes']): ?>
                    <div class="mt-3 p-3 bg-light rounded">
                        <div class="text-muted small mb-1">Catatan</div>
                        <div><?= $request['notes'] ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 3-Step Process Tracking -->
        <?php if (in_array($request['status'], ['masuk_birojasa', 'masuk_samsat', 'selesai_pengurusan', 'cabut_berkas', 'masuk_samsat_tujuan', 'selesai', 'menunggu_konfirmasi', 'diantar', 'diambil'])): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Status Proses</h5>
                </div>
                <div class="card-body">
                    <?php
                    $category = $request['service_category'] ?? 'perpanjangan';
                    $steps = \App\Models\ServiceRequestModel::getProcessSteps($category);
                    $currentStatus = $request['status'];
                    $stepKeys = array_keys($steps);
                    $currentIndex = array_search($currentStatus, $stepKeys);
                    if ($currentIndex === false) {
                        // Already past process steps
                        $currentIndex = count($stepKeys);
                    }
                    ?>
                    <div class="process-track">
                        <?php $i = 0;
                        foreach ($steps as $stepKey => $stepLabel): ?>
                            <?php
                            $isCompleted = ($currentIndex > $i) || in_array($currentStatus, ['selesai', 'menunggu_konfirmasi', 'diantar', 'diambil']);
                            $isActive = ($currentIndex === $i);
                            $stepClass = $isCompleted ? 'completed' : ($isActive ? 'active' : '');

                            // Find photo proof from history
                            $stepPhoto = null;
                            $stepNotes = null;
                            if (!empty($request['status_history'])) {
                                foreach ($request['status_history'] as $h) {
                                    if ($h['status'] === $stepKey) {
                                        $stepPhoto = $h['photo_proof'] ?? null;
                                        $stepNotes = $h['notes'] ?? null;
                                        break;
                                    }
                                }
                            }
                            ?>
                            <div class="process-step <?= $stepClass ?>">
                                <div class="process-step-icon">
                                    <?php if ($isCompleted): ?>
                                        <i class="bi bi-check-lg"></i>
                                    <?php else: ?>
                                        <?= $i + 1 ?>
                                    <?php endif; ?>
                                </div>
                                <div class="process-step-content">
                                    <div class="fw-semibold"><?= $stepLabel ?></div>
                                    <?php if ($stepNotes): ?>
                                        <div class="text-muted small"><?= $stepNotes ?></div>
                                    <?php endif; ?>
                                    <?php if ($stepPhoto): ?>
                                        <div class="mt-2">
                                            <img src="<?= base_url('writable/' . $stepPhoto) ?>" alt="Bukti Proses"
                                                class="img-fluid rounded" style="max-height: 150px; cursor: pointer;"
                                                onclick="window.open('<?= base_url('writable/' . $stepPhoto) ?>', '_blank')">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php $i++; endforeach; ?>

                        <!-- Final step: Selesai -->
                        <div
                            class="process-step <?= in_array($currentStatus, ['selesai', 'menunggu_konfirmasi', 'diantar', 'diambil']) ? 'completed' : '' ?>">
                            <div class="process-step-icon">
                                <?php if (in_array($currentStatus, ['selesai', 'menunggu_konfirmasi', 'diantar', 'diambil'])): ?>
                                    <i class="bi bi-check-lg"></i>
                                <?php else: ?>
                                    <i class="bi bi-flag"></i>
                                <?php endif; ?>
                            </div>
                            <div class="process-step-content">
                                <div class="fw-semibold">Selesai</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Delivery Selection (when completed) -->
        <?php if (in_array($request['status'], ['selesai_pengurusan', 'masuk_samsat_tujuan', 'selesai']) && empty($request['delivery_option'])): ?>
            <div class="card border-0 shadow-sm mb-4 border-start border-4 border-success">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-truck me-2"></i>Pilih Pengambilan Dokumen</h5>
                </div>
                <div class="card-body">
                    <form action="/customer/request/<?= $request['id'] ?>/delivery" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="delivery_option" id="ambil" value="ambil"
                                    checked onchange="toggleAddress()">
                                <label class="form-check-label fw-semibold" for="ambil">
                                    <i class="bi bi-building me-1"></i>Ambil di Kantor
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="delivery_option" id="antar" value="antar"
                                    onchange="toggleAddress()">
                                <label class="form-check-label fw-semibold" for="antar">
                                    <i class="bi bi-truck me-1"></i>Antar ke Alamat
                                </label>
                            </div>
                        </div>
                        <div class="mb-3" id="addressField" style="display: none;">
                            <label class="form-label">Alamat Pengantaran</label>
                            <textarea class="form-control" name="delivery_address" rows="3"
                                placeholder="Masukkan alamat lengkap..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-2"></i>Konfirmasi Pengambilan
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Documents -->
        <?php if (!empty($request['documents'])): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-file-earmark-zip me-2"></i>Dokumen Terupload</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <?php foreach ($request['documents'] as $doc): ?>
                            <div class="col-md-4">
                                <div class="p-3 bg-light rounded text-center">
                                    <?php
                                    $docTypeLabels = [
                                        'stnk_belakang' => 'STNK Belakang',
                                        'ktp' => 'KTP',
                                        'bpkb' => 'BPKB',
                                    ];
                                    ?>
                                    <?php if (strpos($doc['file_type'] ?? '', 'image') !== false): ?>
                                        <img src="<?= base_url('writable/' . $doc['file_path']) ?>" alt="Dokumen"
                                            class="img-fluid rounded mb-2" style="max-height: 120px;">
                                    <?php else: ?>
                                        <i class="bi bi-file-earmark text-primary" style="font-size: 3rem;"></i>
                                    <?php endif; ?>
                                    <div class="small fw-semibold">
                                        <?= $docTypeLabels[$doc['doc_type'] ?? ''] ?? $doc['original_name'] ?></div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- STNK Front Photo -->
        <?php if ($request['stnk_front_photo']): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-image me-2"></i>STNK Tampak Depan</h5>
                </div>
                <div class="card-body text-center">
                    <img src="<?= base_url('writable/' . $request['stnk_front_photo']) ?>" alt="STNK Depan"
                        class="img-fluid rounded" style="max-height: 300px;">
                </div>
            </div>
        <?php endif; ?>

        <!-- Status History -->
        <?php if (!empty($request['status_history'])): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-clock-history me-2"></i>Riwayat Status</h5>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Waktu</th>
                                    <th>Status</th>
                                    <th>Catatan</th>
                                    <th>Oleh</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($request['status_history'] as $history): ?>
                                    <tr>
                                        <td class="text-muted small"><?= date('d M Y H:i', strtotime($history['created_at'])) ?>
                                        </td>
                                        <td>
                                            <span
                                                class="badge bg-<?= \App\Models\RequestStatusHistoryModel::getStatusColor($history['status']) ?>">
                                                <?= \App\Models\RequestStatusHistoryModel::getStatusLabel($history['status']) ?>
                                            </span>
                                        </td>
                                        <td class="small"><?= $history['notes'] ?? '-' ?></td>
                                        <td class="small"><?= $history['changed_by_name'] ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Right Sidebar -->
    <div class="col-lg-4">
        <!-- Actions -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Tindakan</h5>
            </div>
            <div class="card-body">
                <a href="/customer/chat/<?= $request['id'] ?>" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-chat-dots me-2"></i>Chat dengan Admin
                </a>
                <a href="/customer/my-requests" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-2"></i>Kembali
                </a>
            </div>
        </div>

        <!-- Payment Info -->
        <?php if ($request['payment_proof']): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Bukti Pembayaran</h5>
                </div>
                <div class="card-body text-center">
                    <img src="<?= base_url('writable/' . $request['payment_proof']) ?>" alt="Bukti Bayar"
                        class="img-fluid rounded" style="max-height: 300px;">
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .process-track {
        position: relative;
    }

    .process-step {
        display: flex;
        align-items: flex-start;
        gap: 1rem;
        padding: 1rem 0;
        position: relative;
    }

    .process-step:not(:last-child)::after {
        content: '';
        position: absolute;
        left: 19px;
        top: 55px;
        bottom: 0;
        width: 2px;
        background: #e2e8f0;
    }

    .process-step.completed:not(:last-child)::after {
        background: #22c55e;
    }

    .process-step-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: #e2e8f0;
        color: #94a3b8;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 600;
        flex-shrink: 0;
    }

    .process-step.active .process-step-icon {
        background: linear-gradient(135deg, #2563eb, #1d4ed8);
        color: white;
        box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        animation: pulse 2s ease-in-out infinite;
    }

    .process-step.completed .process-step-icon {
        background: #22c55e;
        color: white;
    }

    @keyframes pulse {

        0%,
        100% {
            box-shadow: 0 4px 15px rgba(37, 99, 235, 0.3);
        }

        50% {
            box-shadow: 0 4px 25px rgba(37, 99, 235, 0.6);
        }
    }
</style>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleAddress() {
        const antar = document.getElementById('antar');
        const addressField = document.getElementById('addressField');
        if (addressField) {
            addressField.style.display = antar.checked ? 'block' : 'none';
        }
    }
</script>
<?= $this->endSection() ?>