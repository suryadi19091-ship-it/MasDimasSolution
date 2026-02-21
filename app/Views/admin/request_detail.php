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
                        <div class="text-muted small">Pelanggan</div>
                        <div class="fw-semibold"><?= $request['customer_name'] ?></div>
                        <div class="text-muted small"><?= $request['customer_email'] ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Layanan</div>
                        <div class="fw-semibold"><?= $request['service_name'] ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">No. Polisi</div>
                        <div class="fw-semibold text-primary fs-5"><?= $request['no_polisi'] ?? '-' ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Tanggal Pengajuan</div>
                        <div class="fw-semibold"><?= date('d M Y, H:i', strtotime($request['created_at'])) ?></div>
                    </div>
                    <?php if ($request['total_amount']): ?>
                        <div class="col-sm-4">
                            <div class="text-muted small">Pajak</div>
                            <div class="fw-semibold">Rp <?= number_format($request['estimated_tax'], 0, ',', '.') ?></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small">Jasa</div>
                            <div class="fw-semibold">Rp <?= number_format($request['service_fee'], 0, ',', '.') ?></div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small">Total</div>
                            <div class="fw-bold text-primary">Rp <?= number_format($request['total_amount'], 0, ',', '.') ?>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="col-sm-6">
                        <div class="text-muted small">Metode Bayar</div>
                        <div class="fw-semibold">
                            <?= $request['payment_method'] ? strtoupper($request['payment_method']) : '-' ?></div>
                    </div>
                    <div class="col-sm-6">
                        <div class="text-muted small">Status Bayar</div>
                        <?php
                        $paymentLabels = ['unpaid' => 'Belum Bayar', 'pending' => 'Menunggu Konfirmasi', 'confirmed' => 'Dikonfirmasi'];
                        $paymentColors = ['unpaid' => 'danger', 'pending' => 'warning', 'confirmed' => 'success'];
                        $ps = $request['payment_status'] ?? 'unpaid';
                        ?>
                        <div><span
                                class="badge bg-<?= $paymentColors[$ps] ?? 'secondary' ?>"><?= $paymentLabels[$ps] ?? $ps ?></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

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

        <!-- Payment Proof -->
        <?php if ($request['payment_proof']): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Bukti Pembayaran</h5>
                    <?php if ($request['payment_status'] === 'pending'): ?>
                        <form action="/admin/request/<?= $request['id'] ?>/confirm-payment" method="POST" class="d-inline">
                            <?= csrf_field() ?>
                            <button type="submit" class="btn btn-success btn-sm"
                                onclick="return confirm('Konfirmasi pembayaran ini?')">
                                <i class="bi bi-check-circle me-1"></i>Konfirmasi Bayar
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
                <div class="card-body text-center">
                    <img src="<?= base_url('writable/' . $request['payment_proof']) ?>" alt="Bukti Bayar"
                        class="img-fluid rounded" style="max-height: 300px;">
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
                                    $docTypeLabels = ['stnk_belakang' => 'STNK Belakang', 'ktp' => 'KTP', 'bpkb' => 'BPKB'];
                                    ?>
                                    <?php if (strpos($doc['file_type'] ?? '', 'image') !== false): ?>
                                        <img src="<?= base_url('writable/' . $doc['file_path']) ?>" alt="Dokumen"
                                            class="img-fluid rounded mb-2" style="max-height: 120px; cursor: pointer;"
                                            onclick="window.open('<?= base_url('writable/' . $doc['file_path']) ?>', '_blank')">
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

        <!-- 3-Step Process Tracking -->
        <?php if (in_array($request['status'], ['masuk_birojasa', 'masuk_samsat', 'selesai_pengurusan', 'cabut_berkas', 'masuk_samsat_tujuan', 'selesai', 'menunggu_konfirmasi', 'diantar', 'diambil'])): ?>
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white py-3">
                    <h5 class="mb-0"><i class="bi bi-diagram-3 me-2"></i>Tracking Proses</h5>
                </div>
                <div class="card-body">
                    <?php
                    $steps = $process_steps;
                    $currentStatus = $request['status'];
                    $stepKeys = array_keys($steps);
                    $currentIndex = array_search($currentStatus, $stepKeys);
                    if ($currentIndex === false)
                        $currentIndex = count($stepKeys);
                    ?>
                    <div class="process-track">
                        <?php $i = 0;
                        foreach ($steps as $stepKey => $stepLabel): ?>
                            <?php
                            $isCompleted = ($currentIndex > $i) || in_array($currentStatus, ['selesai', 'menunggu_konfirmasi', 'diantar', 'diambil']);
                            $isActive = ($currentIndex === $i);
                            $stepClass = $isCompleted ? 'completed' : ($isActive ? 'active' : '');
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
                                    <?php if ($isCompleted): ?><i
                                            class="bi bi-check-lg"></i><?php else: ?><?= $i + 1 ?><?php endif; ?>
                                </div>
                                <div class="process-step-content">
                                    <div class="fw-semibold"><?= $stepLabel ?></div>
                                    <?php if ($stepNotes): ?>
                                        <div class="text-muted small"><?= $stepNotes ?></div><?php endif; ?>
                                    <?php if ($stepPhoto): ?>
                                        <div class="mt-2">
                                            <img src="<?= base_url('writable/' . $stepPhoto) ?>" alt="Bukti"
                                                class="img-fluid rounded" style="max-height: 150px; cursor: pointer;"
                                                onclick="window.open('<?= base_url('writable/' . $stepPhoto) ?>', '_blank')">
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php $i++; endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Status History -->
        <?php if (!empty($request['status_history'])): ?>
            <div class="card border-0 shadow-sm">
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
                                        <td class="small"><?= date('d M Y H:i', strtotime($history['created_at'])) ?></td>
                                        <td><span
                                                class="badge bg-<?= \App\Models\RequestStatusHistoryModel::getStatusColor($history['status']) ?>"><?= \App\Models\RequestStatusHistoryModel::getStatusLabel($history['status']) ?></span>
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

    <!-- Right Sidebar - Admin Actions -->
    <div class="col-lg-4">
        <!-- Submit Estimate -->
        <?php if ($request['status'] === 'menunggu_estimasi'): ?>
            <div class="card border-0 shadow-sm mb-4 border-start border-4 border-warning">
                <div class="card-header bg-warning text-dark py-3">
                    <h5 class="mb-0"><i class="bi bi-calculator me-2"></i>Kirim Estimasi Biaya</h5>
                </div>
                <div class="card-body">
                    <form action="/admin/request/<?= $request['id'] ?>/estimate" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Perkiraan Pajak (Rp)</label>
                            <input type="number" class="form-control" name="estimated_tax" required min="0"
                                placeholder="Masukkan jumlah pajak">
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Biaya Jasa (Rp)</label>
                            <input type="number" class="form-control" name="service_fee" required min="0"
                                placeholder="Masukkan biaya jasa">
                        </div>
                        <button type="submit" class="btn btn-warning w-100"
                            onclick="return confirm('Kirim estimasi biaya ke customer?')">
                            <i class="bi bi-send me-2"></i>Kirim Estimasi
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Update Process Status -->
        <?php if (in_array($request['status'], ['masuk_birojasa', 'masuk_samsat', 'cabut_berkas', 'upload_dokumen'])): ?>
            <div class="card border-0 shadow-sm mb-4 border-start border-4 border-primary">
                <div class="card-header bg-primary text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-arrow-up-circle me-2"></i>Update Status Proses</h5>
                </div>
                <div class="card-body">
                    <form action="/admin/request/<?= $request['id'] ?>/process-status" method="POST"
                        enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status Berikutnya</label>
                            <select class="form-select" name="status" required>
                                <option value="">-- Pilih Status --</option>
                                <?php foreach ($process_steps as $stepKey => $stepLabel): ?>
                                    <option value="<?= $stepKey ?>"><?= $stepLabel ?></option>
                                <?php endforeach; ?>
                                <option value="selesai">✅ Selesai</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Foto Bukti Proses</label>
                            <input type="file" class="form-control" name="photo_proof" accept="image/*">
                            <small class="text-muted">Upload foto sebagai bukti update proses</small>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea class="form-control" name="notes" rows="2"
                                placeholder="Catatan opsional..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="bi bi-check-circle me-2"></i>Update Status
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- General Status Update -->
        <?php if (in_array($request['status'], ['selesai_pengurusan', 'masuk_samsat_tujuan', 'selesai'])): ?>
            <div class="card border-0 shadow-sm mb-4 border-start border-4 border-success">
                <div class="card-header bg-success text-white py-3">
                    <h5 class="mb-0"><i class="bi bi-gear me-2"></i>Update Status</h5>
                </div>
                <div class="card-body">
                    <form action="/admin/request/<?= $request['id'] ?>/status" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Status</label>
                            <select class="form-select" name="status" required>
                                <option value="selesai">Selesai</option>
                                <option value="menunggu_konfirmasi">Menunggu Pengambilan</option>
                                <option value="diantar">Sedang Diantar</option>
                                <option value="diambil">Sudah Diambil</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Catatan</label>
                            <textarea class="form-control" name="notes" rows="2" placeholder="Catatan..."></textarea>
                        </div>
                        <button type="submit" class="btn btn-success w-100">
                            <i class="bi bi-check-circle me-2"></i>Update Status
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Chat -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <a href="/admin/chat/<?= $request['id'] ?>" class="btn btn-outline-primary w-100 mb-2">
                    <i class="bi bi-chat-dots me-2"></i>Chat dengan Customer
                </a>
                <a href="/admin/requests" class="btn btn-outline-secondary w-100">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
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
    }

    .process-step.completed .process-step-icon {
        background: #22c55e;
        color: white;
    }
</style>
<?= $this->endSection() ?>