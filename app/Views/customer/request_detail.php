<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Actions First on Mobile -->
    <div class="lg:col-span-4 order-1 lg:order-2">
        <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100">
                <h5 class="font-semibold text-sm m-0"><i class="bi bi-gear mr-2"></i>Tindakan</h5>
            </div>
            <div class="p-4 space-y-2">
                <a href="/customer/chat/<?= $request['id'] ?>"
                    class="block text-center border border-primary text-primary hover:bg-primary hover:text-white py-2 rounded-lg transition-colors text-sm font-medium">
                    <i class="bi bi-chat-dots mr-2"></i>Chat dengan Admin
                </a>
                <a href="/customer/my-requests"
                    class="block text-center border border-slate-300 text-slate-600 hover:bg-slate-50 py-2 rounded-lg transition-colors text-sm font-medium">
                    <i class="bi bi-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>

        <?php if ($request['payment_proof']): ?>
            <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-receipt mr-2"></i>Bukti Pembayaran</h5>
                </div>
                <div class="p-4 text-center">
                    <?php if (strpos($request['payment_proof'], 'uploads/') === 0): ?>
                        <img src="<?= base_url('writable/' . $request['payment_proof']) ?>" alt="Bukti Bayar"
                            class="max-h-72 rounded-lg inline-block cursor-pointer hover:opacity-90 transition-opacity"
                            onclick="window.open(this.src,'_blank')">
                    <?php else: ?>
                        <img src="<?= base_url('writable/uploads/payment/' . $request['payment_proof']) ?>" alt="Bukti Bayar"
                            class="max-h-72 rounded-lg inline-block cursor-pointer hover:opacity-90 transition-opacity"
                            onclick="window.open(this.src,'_blank')">
                    <?php endif; ?>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-8 order-2 lg:order-1">
        <!-- Request Info -->
        <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                <h5 class="font-semibold text-sm m-0">
                    <i class="bi bi-file-earmark-text mr-2"></i>Permintaan
                    #<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?>
                </h5>
                <?php
                $statusMap = [
                    'menunggu_estimasi' => ['bg-yellow-100 text-yellow-800', 'Menunggu Estimasi'],
                    'estimasi_dikirim' => ['bg-blue-100 text-blue-800', 'Estimasi Dikirim'],
                    'menunggu_pembayaran' => ['bg-orange-100 text-orange-800', 'Menunggu Bayar'],
                    'pembayaran_diverifikasi' => ['bg-cyan-100 text-cyan-800', 'Bayar Diverifikasi'],
                    'menunggu_dokumen' => ['bg-purple-100 text-purple-800', 'Upload Dokumen'],
                    'proses_admin' => ['bg-indigo-100 text-indigo-800', 'Proses Admin'],
                    'masuk_birojasa' => ['bg-indigo-100 text-indigo-800', 'Masuk Birojasa'],
                    'masuk_samsat' => ['bg-indigo-100 text-indigo-800', 'Masuk Samsat'],
                    'selesai_pengurusan' => ['bg-teal-100 text-teal-800', 'Selesai Pengurusan'],
                    'cabut_berkas' => ['bg-indigo-100 text-indigo-800', 'Cabut Berkas'],
                    'masuk_samsat_tujuan' => ['bg-indigo-100 text-indigo-800', 'Masuk Samsat Tujuan'],
                    'selesai' => ['bg-green-100 text-green-800', 'Selesai'],
                    'ditolak' => ['bg-red-100 text-red-800', 'Ditolak'],
                    'menunggu_konfirmasi' => ['bg-amber-100 text-amber-800', 'Menunggu Konfirmasi'],
                    'diantar' => ['bg-sky-100 text-sky-800', 'Diantar'],
                    'diambil' => ['bg-sky-100 text-sky-800', 'Diambil'],
                ];
                $s = $statusMap[$request['status']] ?? ['bg-slate-100 text-slate-800', $request['status']];
                ?>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium <?= $s[0] ?>"><?= $s[1] ?></span>
            </div>
            <div class="p-5">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <div class="text-slate-400 text-xs mb-0.5">Layanan</div>
                        <div class="font-semibold text-sm text-slate-800"><?= $request['service_name'] ?></div>
                    </div>
                    <div>
                        <div class="text-slate-400 text-xs mb-0.5">No. Polisi</div>
                        <div class="font-semibold text-sm text-primary"><?= $request['no_polisi'] ?? '-' ?></div>
                    </div>
                    <div>
                        <div class="text-slate-400 text-xs mb-0.5">Tanggal Pengajuan</div>
                        <div class="font-semibold text-sm"><?= date('d M Y, H:i', strtotime($request['created_at'])) ?>
                        </div>
                    </div>
                    <div>
                        <div class="text-slate-400 text-xs mb-0.5">Metode Pembayaran</div>
                        <div class="font-semibold text-sm">
                            <?= $request['payment_method'] ? strtoupper($request['payment_method']) : '-' ?>
                        </div>
                    </div>
                    <?php if ($request['total_amount']): ?>
                        <div>
                            <div class="text-slate-400 text-xs mb-0.5">Total Biaya</div>
                            <div class="font-bold text-lg text-primary">Rp
                                <?= number_format($request['total_amount'], 0, ',', '.') ?>
                            </div>
                        </div>
                        <div>
                            <div class="text-slate-400 text-xs mb-0.5">Status Pembayaran</div>
                            <?php
                            $paymentLabels = ['unpaid' => 'Belum Bayar', 'pending' => 'Menunggu Konfirmasi', 'confirmed' => 'Dikonfirmasi'];
                            $paymentColors = ['unpaid' => 'bg-red-100 text-red-800', 'pending' => 'bg-yellow-100 text-yellow-800', 'confirmed' => 'bg-green-100 text-green-800'];
                            $ps = $request['payment_status'] ?? 'unpaid';
                            ?>
                            <span
                                class="text-xs px-2 py-0.5 rounded-full font-medium <?= $paymentColors[$ps] ?? 'bg-slate-100 text-slate-800' ?>"><?= $paymentLabels[$ps] ?? $ps ?></span>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if ($request['notes']): ?>
                    <div class="mt-4 p-3 bg-slate-50 rounded-lg">
                        <div class="text-slate-400 text-xs mb-1">Catatan</div>
                        <div class="text-sm"><?= $request['notes'] ?></div>
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- 3-Step Process Tracking -->
        <?php if (in_array($request['status'], ['masuk_birojasa', 'masuk_samsat', 'selesai_pengurusan', 'cabut_berkas', 'masuk_samsat_tujuan', 'selesai', 'menunggu_konfirmasi', 'diantar', 'diambil'])): ?>
            <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-diagram-3 mr-2"></i>Status Proses</h5>
                </div>
                <div class="p-5">
                    <?php
                    $category = $request['service_category'] ?? 'perpanjangan';
                    $steps = \App\Models\ServiceRequestModel::getProcessSteps($category);
                    $currentStatus = $request['status'];
                    $stepKeys = array_keys($steps);
                    $currentIndex = array_search($currentStatus, $stepKeys);
                    if ($currentIndex === false)
                        $currentIndex = count($stepKeys);
                    ?>
                    <div class="space-y-0">
                        <?php $i = 0;
                        foreach ($steps as $stepKey => $stepLabel): ?>
                            <?php
                            $isCompleted = ($currentIndex > $i) || in_array($currentStatus, ['selesai', 'menunggu_konfirmasi', 'diantar', 'diambil']);
                            $isActive = ($currentIndex === $i);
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
                            <div class="flex items-start gap-4 py-3 relative">
                                <div
                                    class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold flex-shrink-0 <?= $isCompleted ? 'bg-green-500 text-white' : ($isActive ? 'bg-gradient-to-br from-primary to-primary-dark text-white shadow-lg' : 'bg-slate-200 text-slate-400') ?>">
                                    <?php if ($isCompleted): ?><i
                                            class="bi bi-check-lg"></i><?php else: ?><?= $i + 1 ?><?php endif; ?>
                                </div>
                                <div class="flex-1 pb-3 <?= $i < count($steps) - 1 ? 'border-b border-slate-100' : '' ?>">
                                    <div class="font-semibold text-sm"><?= $stepLabel ?></div>
                                    <?php if ($stepNotes): ?>
                                        <div class="text-slate-400 text-xs"><?= $stepNotes ?></div><?php endif; ?>
                                    <?php if ($stepPhoto): ?>
                                        <div class="mt-2 text-center text-sm md:text-left">
                                            <?php if (strpos($stepPhoto, 'uploads/') === 0): ?>
                                                <img src="<?= base_url('writable/' . $stepPhoto) ?>" alt="Bukti"
                                                    class="max-h-36 rounded-lg cursor-pointer hover:opacity-90 transition-opacity inline-block"
                                                    onclick="window.open(this.src, '_blank')">
                                            <?php else: ?>
                                                <img src="<?= base_url('writable/uploads/process_photos/' . $stepPhoto) ?>" alt="Bukti"
                                                    class="max-h-36 rounded-lg cursor-pointer hover:opacity-90 transition-opacity inline-block"
                                                    onclick="window.open(this.src, '_blank')">
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <?php $i++; endforeach; ?>
                        <!-- Final: Selesai -->
                        <div class="flex items-start gap-4 py-3">
                            <div
                                class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold flex-shrink-0 <?= in_array($currentStatus, ['selesai', 'menunggu_konfirmasi', 'diantar', 'diambil']) ? 'bg-green-500 text-white' : 'bg-slate-200 text-slate-400' ?>">
                                <?php if (in_array($currentStatus, ['selesai', 'menunggu_konfirmasi', 'diantar', 'diambil'])): ?><i
                                        class="bi bi-check-lg"></i><?php else: ?><i class="bi bi-flag"></i><?php endif; ?>
                            </div>
                            <div class="flex-1">
                                <div class="font-semibold text-sm">Selesai</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>

        <!-- Delivery Selection -->
        <?php if (in_array($request['status'], ['selesai_pengurusan', 'masuk_samsat_tujuan', 'selesai']) && empty($request['delivery_option'])): ?>
            <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden border-l-4 border-green-500">
                <div class="bg-green-500 text-white px-5 py-3">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-truck mr-2"></i>Pilih Pengambilan Dokumen</h5>
                </div>
                <div class="p-5">
                    <form action="/customer/request/<?= $request['id'] ?>/delivery" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-4 space-y-2">
                            <label
                                class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 hover:border-primary cursor-pointer">
                                <input type="radio" name="delivery_option" value="ambil" checked onchange="toggleAddress()"
                                    class="accent-primary">
                                <span class="font-semibold text-sm"><i class="bi bi-building mr-1"></i>Ambil di
                                    Kantor</span>
                            </label>
                            <label
                                class="flex items-center gap-3 p-3 rounded-lg border border-slate-200 hover:border-primary cursor-pointer">
                                <input type="radio" name="delivery_option" value="antar" onchange="toggleAddress()"
                                    class="accent-primary">
                                <span class="font-semibold text-sm"><i class="bi bi-truck mr-1"></i>Antar ke Alamat</span>
                            </label>
                        </div>
                        <div class="mb-4 hidden" id="addressField">
                            <label class="block text-sm font-medium text-slate-700 mb-1">Alamat Pengantaran</label>
                            <textarea name="delivery_address" rows="3" placeholder="Masukkan alamat lengkap..."
                                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2.5 rounded-lg transition-colors text-sm">
                            <i class="bi bi-check-circle mr-2"></i>Konfirmasi Pengambilan
                        </button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Documents -->
        <?php if (!empty($request['documents'])): ?>
            <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-file-earmark-zip mr-2"></i>Dokumen Terupload</h5>
                </div>
                <div class="p-5 grid grid-cols-2 md:grid-cols-3 gap-3">
                    <?php foreach ($request['documents'] as $doc): ?>
                        <div class="p-3 bg-slate-50 border border-slate-100 rounded-lg text-center shadow-sm">
                            <?php
                            $docTypeLabels = ['stnk_belakang' => 'STNK Belakang', 'ktp' => 'KTP', 'bpkb' => 'BPKB'];
                            $isImage = strpos($doc['file_type'] ?? '', 'image') !== false || preg_match('/\.(jpg|jpeg|png|webp|gif)$/i', $doc['file_path']);
                            ?>
                            <?php if ($isImage): ?>
                                <a href="<?= base_url('writable/' . $doc['file_path']) ?>" target="_blank"
                                    class="block bg-white rounded-lg p-1 border border-slate-200 mb-2 hover:border-primary transition-colors">
                                    <img src="<?= base_url('writable/' . $doc['file_path']) ?>" alt="Dokumen"
                                        class="h-24 w-full object-cover rounded">
                                </a>
                            <?php else: ?>
                                <a href="<?= base_url('writable/' . $doc['file_path']) ?>" target="_blank"
                                    class="block bg-white rounded-lg p-4 border border-slate-200 mb-2 hover:border-primary text-primary transition-colors">
                                    <i class="bi bi-file-earmark-pdf text-4xl"></i>
                                </a>
                            <?php endif; ?>
                            <div class="text-xs font-semibold text-slate-700 truncate px-1"
                                title="<?= $doc['original_name'] ?>">
                                <?= $docTypeLabels[$doc['doc_type'] ?? ''] ?? $doc['original_name'] ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- STNK Front Photo -->
        <?php if ($request['stnk_front_photo']): ?>
            <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-image mr-2"></i>STNK Tampak Depan</h5>
                </div>
                <div class="p-5 text-center">
                    <img src="<?= base_url('writable/' . $request['stnk_front_photo']) ?>" alt="STNK Depan"
                        class="max-h-72 rounded-lg inline-block">
                </div>
            </div>
        <?php endif; ?>

        <!-- Status History -->
        <?php if (!empty($request['status_history'])): ?>
            <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-clock-history mr-2"></i>Riwayat Status</h5>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead class="bg-slate-50 text-slate-600">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold">Waktu</th>
                                <th class="px-4 py-3 text-left font-semibold">Status</th>
                                <th class="px-4 py-3 text-left font-semibold">Catatan</th>
                                <th class="px-4 py-3 text-left font-semibold">Oleh</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            <?php foreach ($request['status_history'] as $history): ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-slate-400 text-xs whitespace-nowrap">
                                        <?= date('d M Y H:i', strtotime($history['created_at'])) ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?php $hs = $statusMap[$history['status']] ?? ['bg-slate-100 text-slate-800', $history['status']]; ?>
                                        <span
                                            class="text-xs px-2 py-0.5 rounded-full font-medium <?= $hs[0] ?>"><?= $hs[1] ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-xs"><?= $history['notes'] ?? '-' ?></td>
                                    <td class="px-4 py-3 text-xs"><?= $history['changed_by_name'] ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        <?php endif; ?>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function toggleAddress() {
        const antar = document.querySelector('input[value="antar"]');
        const addressField = document.getElementById('addressField');
        if (addressField) {
            addressField.classList.toggle('hidden', !antar.checked);
        }
    }

    document.addEventListener('DOMContentLoaded', function () {
        const requestId = <?= $request['id'] ?>;
        const currentStatus = '<?= $request['status'] ?>';
        let currentPaymentStatus = '<?= $request['payment_status'] ?? 'unpaid' ?>';

        function checkStatus() {
            fetch(`/api/request/${requestId}/status`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && (data.data.status !== currentStatus || data.data.payment_status !== currentPaymentStatus)) {
                        // Refresh URL
                        fetch(window.location.href)
                            .then(response => response.text())
                            .then(html => {
                                // Parse the new HTML
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');

                                // Replace the grid container
                                const newContainer = doc.querySelector('.grid.grid-cols-1.lg\\:grid-cols-12.gap-6');
                                const oldContainer = document.querySelector('.grid.grid-cols-1.lg\\:grid-cols-12.gap-6');

                                if (newContainer && oldContainer) {
                                    // Replace the container smoothly
                                    oldContainer.style.opacity = '0.5';
                                    setTimeout(() => {
                                        oldContainer.innerHTML = newContainer.innerHTML;
                                        oldContainer.style.opacity = '1';

                                        // Update status trackers
                                        currentPaymentStatus = data.data.payment_status;
                                        // NOTE: currentStatus is const so we don't update it directly and let the page logic handle it,
                                        // but since it's a full replace, a page reload might be better for safety if structural changes exist.
                                        // However, the user wants no-refresh. If the backend changes to a completely different view (redirect),
                                        // this logic will grab the new view's HTML.

                                        // If url changed due to redirect in controller
                                        if (response.url !== window.location.href) {
                                            window.location.href = response.url; // We have to redirect if the controller issued a redirect (e.g. status moved out of active tracking)
                                        }
                                    }, 300);
                                } else {
                                    window.location.reload();
                                }
                            });
                    } else {
                        // Poll again
                        setTimeout(checkStatus, 5000);
                    }
                })
                .catch(error => {
                    console.error('Error checking status:', error);
                    setTimeout(checkStatus, 10000); // Retry later if error
                });
        }

        // Start polling if not completed
        const completedStatuses = ['selesai', 'ditolak', 'dibatalkan', 'diambil', 'diantar'];
        if (!completedStatuses.includes(currentStatus)) {
            setTimeout(checkStatus, 5000);

            // Add smooth transition
            const container = document.querySelector('.grid.grid-cols-1.lg\\:grid-cols-12.gap-6');
            if (container) {
                container.style.transition = 'opacity 0.3s ease-in-out';
            }
        }
    });
</script>
<?= $this->endSection() ?>