<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php
$statusMap = [
    'menunggu_estimasi' => ['bg-yellow-100 text-yellow-800', 'Menunggu Estimasi'],
    'estimasi_dikirim' => ['bg-blue-100 text-blue-800', 'Estimasi Dikirim'],
    'menunggu_pembayaran' => ['bg-orange-100 text-orange-800', 'Menunggu Bayar'],
    'menunggu_konfirmasi_pembayaran' => ['bg-amber-100 text-amber-800', 'Konfirmasi Pembayaran'],
    'pembayaran_diverifikasi' => ['bg-cyan-100 text-cyan-800', 'Bayar Verified'],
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
<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <!-- Admin Actions (first on mobile) -->
    <div class="lg:col-span-4 order-1 lg:order-2 space-y-4">
        <!-- Estimate Form -->
        <?php if ($request['status'] === 'menunggu_estimasi'): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border-l-4 border-amber-400">
                <div class="bg-amber-400 text-slate-900 px-5 py-3">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-calculator mr-2"></i>Kirim Estimasi</h5>
                </div>
                <div class="p-5">
                    <form action="/admin/request/<?= $request['id'] ?>/estimate" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1">Perkiraan Pajak (Rp)</label>
                            <input type="number" name="estimated_tax" required min="0" placeholder="Jumlah pajak"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1">Biaya Jasa (Rp)</label>
                            <input type="number" name="service_fee" required min="0" placeholder="Biaya jasa"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none">
                        </div>
                        <button type="submit"
                            class="w-full bg-amber-400 hover:bg-amber-500 text-slate-900 font-semibold py-2.5 rounded-lg transition-colors text-sm"
                            onclick="return confirm('Kirim estimasi biaya ke customer?')"><i
                                class="bi bi-send mr-2"></i>Kirim Estimasi</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Process Status Update -->
        <?php if (in_array($request['status'], ['masuk_birojasa', 'masuk_samsat', 'cabut_berkas', 'upload_dokumen'])): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border-l-4 border-primary">
                <div class="bg-primary text-white px-5 py-3">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-arrow-up-circle mr-2"></i>Update Status</h5>
                </div>
                <div class="p-5">
                    <form action="/admin/request/<?= $request['id'] ?>/process-status" method="POST"
                        enctype="multipart/form-data">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1">Status Berikutnya</label>
                            <select name="status" required
                                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none">
                                <option value="">-- Pilih --</option>
                                <?php foreach ($process_steps as $k => $v): ?>
                                    <option value="<?= $k ?>"><?= $v ?></option><?php endforeach; ?>
                                <option value="selesai">✅ Selesai</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1">Foto Bukti</label>
                            <input type="file" name="photo_proof" accept="image/*"
                                class="w-full border border-slate-300 rounded-lg px-3 py-2 text-sm">
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1">Catatan</label>
                            <textarea name="notes" rows="2" placeholder="Opsional..."
                                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2.5 rounded-lg transition-colors text-sm"><i
                                class="bi bi-check-circle mr-2"></i>Update</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- General Status Update -->
        <?php if (in_array($request['status'], ['selesai_pengurusan', 'masuk_samsat_tujuan', 'selesai', 'menunggu_konfirmasi', 'diantar'])): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border-l-4 border-green-500">
                <div class="bg-green-500 text-white px-5 py-3">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-gear mr-2"></i>Update Status</h5>
                </div>
                <div class="p-5">
                    <form action="/admin/request/<?= $request['id'] ?>/status" method="POST">
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1">Status</label>
                            <select name="status" required
                                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm">
                                <option value="selesai">Selesai</option>
                                <option value="menunggu_konfirmasi">Menunggu Pengambilan</option>
                                <option value="diantar">Sedang Diantar</option>
                                <option value="diambil">Sudah Diambil</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="block text-sm font-semibold mb-1">Catatan</label>
                            <textarea name="notes" rows="2" placeholder="Catatan..."
                                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm"></textarea>
                        </div>
                        <button type="submit"
                            class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2.5 rounded-lg text-sm"><i
                                class="bi bi-check-circle mr-2"></i>Update</button>
                    </form>
                </div>
            </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm p-4 space-y-2">
            <a href="/admin/chat/<?= $request['id'] ?>"
                class="block text-center border border-primary text-primary hover:bg-primary hover:text-white py-2 rounded-lg transition-colors text-sm font-medium"><i
                    class="bi bi-chat-dots mr-2"></i>Chat Customer</a>
            <a href="/admin/requests"
                class="block text-center border border-slate-300 text-slate-600 hover:bg-slate-50 py-2 rounded-lg transition-colors text-sm font-medium"><i
                    class="bi bi-arrow-left mr-2"></i>Kembali</a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="lg:col-span-8 order-2 lg:order-1 space-y-4">
        <!-- Info Card -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden">
            <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                <h5 class="font-semibold text-sm m-0"><i
                        class="bi bi-file-earmark-text mr-2"></i>#<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?>
                </h5>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium <?= $s[0] ?>"><?= $s[1] ?></span>
            </div>
            <div class="p-5 grid grid-cols-2 gap-4">
                <div>
                    <div class="text-slate-400 text-xs">Pelanggan</div>
                    <div class="font-semibold text-sm"><?= $request['customer_name'] ?></div>
                    <div class="text-slate-400 text-xs"><?= $request['customer_email'] ?></div>
                </div>
                <div>
                    <div class="text-slate-400 text-xs">Layanan</div>
                    <div class="font-semibold text-sm"><?= $request['service_name'] ?></div>
                </div>
                <div>
                    <div class="text-slate-400 text-xs">No. Polisi</div>
                    <div class="font-bold text-primary text-lg"><?= $request['no_polisi'] ?? '-' ?></div>
                </div>
                <div>
                    <div class="text-slate-400 text-xs">Tanggal</div>
                    <div class="font-semibold text-sm"><?= date('d M Y, H:i', strtotime($request['created_at'])) ?>
                    </div>
                </div>
                <?php if ($request['delivery_option']): ?>
                    <div class="col-span-2">
                        <div class="text-slate-400 text-xs">Metode Pengambilan</div>
                        <div class="font-semibold text-sm">
                            <?= $request['delivery_option'] === 'antar' ? 'Diantar ke Alamat' : 'Ambil di Kantor' ?>
                        </div>
                        <?php if ($request['delivery_option'] === 'antar' && !empty($request['delivery_address'])): ?>
                            <div class="text-xs text-slate-600 mt-1">
                                <?= nl2br(htmlspecialchars($request['delivery_address'])) ?>
                            </div>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if ($request['total_amount']): ?>
                    <div>
                        <div class="text-slate-400 text-xs">Pajak</div>
                        <div class="font-semibold text-sm">Rp <?= number_format($request['estimated_tax'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <div>
                        <div class="text-slate-400 text-xs">Jasa</div>
                        <div class="font-semibold text-sm">Rp <?= number_format($request['service_fee'], 0, ',', '.') ?>
                        </div>
                    </div>
                    <div>
                        <div class="text-slate-400 text-xs">Total</div>
                        <div class="font-bold text-primary">Rp <?= number_format($request['total_amount'], 0, ',', '.') ?>
                        </div>
                    </div>
                <?php endif; ?>
                <div>
                    <div class="text-slate-400 text-xs">Metode Bayar</div>
                    <div class="font-semibold text-sm">
                        <?= $request['payment_method'] ? strtoupper($request['payment_method']) : '-' ?>
                    </div>
                </div>
                <div>
                    <div class="text-slate-400 text-xs">Status Bayar</div>
                    <?php $paymentLabels = ['unpaid' => 'Belum Bayar', 'pending' => 'Menunggu', 'confirmed' => 'Dikonfirmasi'];
                    $paymentColors = ['unpaid' => 'bg-red-100 text-red-800', 'pending' => 'bg-yellow-100 text-yellow-800', 'confirmed' => 'bg-green-100 text-green-800'];
                    $ps = $request['payment_status'] ?? 'unpaid'; ?>
                    <span
                        class="text-xs px-2 py-0.5 rounded-full font-medium <?= $paymentColors[$ps] ?? 'bg-slate-100' ?>"><?= $paymentLabels[$ps] ?? $ps ?></span>
                </div>
            </div>
        </div>

        <!-- STNK -->
        <?php if ($request['stnk_front_photo']): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-image mr-2"></i>STNK Depan</h5>
                </div>
                <div class="p-5 text-center"><img src="<?= base_url('writable/' . $request['stnk_front_photo']) ?>"
                        alt="STNK" class="max-h-72 rounded-lg inline-block"></div>
            </div>
        <?php endif; ?>

        <!-- Payment Confirmation Card -->
        <?php if ($request['status'] === 'menunggu_konfirmasi_pembayaran' || $request['payment_proof'] || ($request['payment_method'] === 'cash' && $request['payment_status'] === 'pending')): ?>
            <div
                class="bg-white rounded-xl shadow-sm overflow-hidden border-l-4 <?= $request['payment_status'] === 'confirmed' ? 'border-green-500' : ($request['payment_status'] === 'rejected' ? 'border-red-500' : 'border-amber-400') ?>">
                <div class="px-5 py-3 border-b border-slate-100 flex items-center justify-between">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-credit-card mr-2"></i>Verifikasi Pembayaran</h5>
                    <?php $ps = $request['payment_status'] ?? 'unpaid'; ?>
                    <?php if ($ps === 'confirmed'): ?>
                        <span class="text-xs bg-green-100 text-green-700 px-2.5 py-1 rounded-full font-medium"><i
                                class="bi bi-check-circle mr-1"></i>Lolos</span>
                    <?php elseif ($ps === 'rejected'): ?>
                        <span class="text-xs bg-red-100 text-red-700 px-2.5 py-1 rounded-full font-medium"><i
                                class="bi bi-x-circle mr-1"></i>Tidak Lolos</span>
                    <?php else: ?>
                        <span class="text-xs bg-amber-100 text-amber-700 px-2.5 py-1 rounded-full font-medium animate-pulse"><i
                                class="bi bi-clock mr-1"></i>Menunggu Verifikasi</span>
                    <?php endif; ?>
                </div>

                <!-- Payment method & amount summary -->
                <div class="px-5 pt-4 pb-2 flex gap-4">
                    <div class="flex-1 bg-slate-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-slate-400 mb-0.5">Metode</p>
                        <p class="font-bold text-slate-800 text-sm uppercase"><?= esc($request['payment_method'] ?? '-') ?>
                        </p>
                    </div>
                    <div class="flex-1 bg-slate-50 rounded-lg p-3 text-center">
                        <p class="text-xs text-slate-400 mb-0.5">Total</p>
                        <p class="font-bold text-primary text-sm">Rp
                            <?= number_format($request['total_amount'], 0, ',', '.') ?></p>
                    </div>
                </div>

                <!-- Proof image or cash indicator -->
                <div class="p-5 text-center">
                    <?php if ($request['payment_proof']): ?>
                        <?php $proofSrc = strpos($request['payment_proof'], 'uploads/') === 0
                            ? base_url('writable/' . $request['payment_proof'])
                            : base_url('writable/uploads/payment/' . $request['payment_proof']); ?>
                        <img src="<?= $proofSrc ?>" alt="Bukti Pembayaran"
                            class="max-h-64 rounded-xl inline-block cursor-pointer shadow border border-slate-200 hover:opacity-90 transition-opacity"
                            onclick="window.open(this.src,'_blank')" title="Klik untuk buka gambar">
                        <p class="text-xs text-slate-400 mt-2"><i class="bi bi-zoom-in mr-1"></i>Klik gambar untuk memperbesar
                        </p>
                    <?php elseif ($request['payment_method'] === 'cash'): ?>
                        <div class="py-6">
                            <i class="bi bi-cash-coin text-5xl text-green-400 mb-3"></i>
                            <p class="font-semibold text-slate-700 text-sm">Pembayaran Cash</p>
                            <p class="text-xs text-slate-400 mt-1">Customer akan membayar langsung di kantor.<br>Konfirmasi
                                setelah menerima pembayaran.</p>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- Action buttons — only when pending -->
                <?php if ($ps === 'pending'): ?>
                    <div class="px-5 pb-5 flex gap-3">
                        <form action="/admin/request/<?= $request['id'] ?>/confirm-payment" method="POST" class="flex-1">
                            <?= csrf_field() ?>
                            <button type="submit"
                                class="w-full bg-green-500 hover:bg-green-600 text-white font-semibold py-2.5 rounded-xl transition-colors text-sm shadow-sm"
                                onclick="return confirm('Konfirmasi pembayaran LOLOS?')">
                                <i class="bi bi-check-circle-fill mr-2"></i>Lolos
                            </button>
                        </form>
                        <form action="/admin/request/<?= $request['id'] ?>/reject-payment" method="POST" class="flex-1">
                            <?= csrf_field() ?>
                            <button type="submit"
                                class="w-full bg-red-500 hover:bg-red-600 text-white font-semibold py-2.5 rounded-xl transition-colors text-sm shadow-sm"
                                onclick="return confirm('Tolak pembayaran ini? Customer akan dikembalikan ke halaman pembayaran.')">
                                <i class="bi bi-x-circle-fill mr-2"></i>Tidak Lolos
                            </button>
                        </form>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Documents -->
        <?php if (!empty($request['documents'])): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-file-earmark-zip mr-2"></i>Dokumen</h5>
                </div>
                <div class="p-5 grid grid-cols-3 gap-3">
                    <?php foreach ($request['documents'] as $doc): ?>
                        <div class="p-3 bg-slate-50 rounded-lg text-center">
                            <?php $dtl = ['stnk_belakang' => 'STNK Belakang', 'ktp' => 'KTP', 'bpkb' => 'BPKB']; ?>
                            <?php if (strpos($doc['file_type'] ?? '', 'image') !== false): ?>
                                <img src="<?= base_url('writable/' . $doc['file_path']) ?>" alt="Doc"
                                    class="max-h-28 rounded mb-2 inline-block cursor-pointer"
                                    onclick="window.open(this.src,'_blank')">
                            <?php else: ?><i class="bi bi-file-earmark text-primary text-4xl"></i><?php endif; ?>
                            <div class="text-xs font-semibold"><?= $dtl[$doc['doc_type'] ?? ''] ?? $doc['original_name'] ?>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Process Tracking -->
        <?php if (in_array($request['status'], ['masuk_birojasa', 'masuk_samsat', 'selesai_pengurusan', 'cabut_berkas', 'masuk_samsat_tujuan', 'selesai', 'menunggu_konfirmasi', 'diantar', 'diambil'])): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-diagram-3 mr-2"></i>Tracking</h5>
                </div>
                <div class="p-5 space-y-0">
                    <?php $steps = $process_steps;
                    $cs = $request['status'];
                    $sk = array_keys($steps);
                    $ci = array_search($cs, $sk);
                    if ($ci === false)
                        $ci = count($sk);
                    $i = 0; ?>
                    <?php foreach ($steps as $k => $v): ?>
                        <?php $done = ($ci > $i) || in_array($cs, ['selesai', 'menunggu_konfirmasi', 'diantar', 'diambil']);
                        $act = ($ci === $i);
                        $sp = null;
                        $sn = null;
                        if (!empty($request['status_history'])) {
                            foreach ($request['status_history'] as $h) {
                                if ($h['status'] === $k) {
                                    $sp = $h['photo_proof'] ?? null;
                                    $sn = $h['notes'] ?? null;
                                    break;
                                }
                            }
                        } ?>
                        <div class="flex items-start gap-4 py-3">
                            <div
                                class="w-10 h-10 rounded-full flex items-center justify-center text-sm font-semibold flex-shrink-0 <?= $done ? 'bg-green-500 text-white' : ($act ? 'bg-gradient-to-br from-primary to-primary-dark text-white shadow-lg' : 'bg-slate-200 text-slate-400') ?>">
                                <?= $done ? '<i class="bi bi-check-lg"></i>' : ($i + 1) ?>
                            </div>
                            <div class="flex-1 pb-3 <?= $i < count($steps) - 1 ? 'border-b border-slate-100' : '' ?>">
                                <div class="font-semibold text-sm"><?= $v ?></div>
                                <?php if ($sn): ?>
                                    <div class="text-slate-400 text-xs"><?= $sn ?></div><?php endif; ?>
                                <?php if ($sp): ?>
                                    <div class="mt-2 text-center text-sm md:text-left">
                                        <?php if (strpos($sp, 'uploads/') === 0): ?>
                                            <img src="<?= base_url('writable/' . $sp) ?>" alt="Bukti"
                                                class="max-h-36 rounded-lg cursor-pointer hover:opacity-90 transition-opacity inline-block"
                                                onclick="window.open(this.src, '_blank')">
                                        <?php else: ?>
                                            <img src="<?= base_url('writable/uploads/process_photos/' . $sp) ?>" alt="Bukti"
                                                class="max-h-36 rounded-lg cursor-pointer hover:opacity-90 transition-opacity inline-block"
                                                onclick="window.open(this.src, '_blank')">
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php $i++; endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Status History -->
        <?php if (!empty($request['status_history'])): ?>
            <div class="bg-white rounded-xl shadow-sm overflow-hidden">
                <div class="px-5 py-3 border-b border-slate-100">
                    <h5 class="font-semibold text-sm m-0"><i class="bi bi-clock-history mr-2"></i>Riwayat</h5>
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
                            <?php foreach ($request['status_history'] as $h): ?>
                                <tr class="hover:bg-slate-50">
                                    <td class="px-4 py-3 text-slate-400 text-xs whitespace-nowrap">
                                        <?= date('d M Y H:i', strtotime($h['created_at'])) ?>
                                    </td>
                                    <td class="px-4 py-3">
                                        <?php $hs = $statusMap[$h['status']] ?? ['bg-slate-100 text-slate-800', $h['status']]; ?><span
                                            class="text-xs px-2 py-0.5 rounded-full font-medium <?= $hs[0] ?>"><?= $hs[1] ?></span>
                                    </td>
                                    <td class="px-4 py-3 text-xs"><?= $h['notes'] ?? '-' ?></td>
                                    <td class="px-4 py-3 text-xs"><?= $h['changed_by_name'] ?></td>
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