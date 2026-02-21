<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <!-- Step Progress -->
    <div class="flex items-center justify-center py-4 mb-4">
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-green-500 text-white flex items-center justify-center font-semibold text-sm">
                <i class="bi bi-check"></i>
            </div><span class="text-xs text-primary font-semibold">Data Kendaraan</span>
        </div>
        <div class="w-12 h-0.5 bg-green-500 mx-2 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-gradient-to-br from-primary to-primary-dark text-white flex items-center justify-center font-semibold text-sm shadow-lg">
                2</div><span class="text-xs text-primary font-semibold">Estimasi Biaya</span>
        </div>
        <div class="w-12 h-0.5 bg-slate-200 mx-2 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-semibold text-sm">
                3</div><span class="text-xs text-slate-400">Pembayaran</span>
        </div>
        <div class="w-12 h-0.5 bg-slate-200 mx-2 mb-5"></div>
        <div class="flex flex-col items-center gap-1">
            <div
                class="w-10 h-10 rounded-full bg-slate-200 text-slate-400 flex items-center justify-center font-semibold text-sm">
                4</div><span class="text-xs text-slate-400">Dokumen</span>
        </div>
    </div>

    <!-- Request Info -->
    <div class="bg-white rounded-xl shadow-sm mb-4 overflow-hidden">
        <div class="px-5 py-3 border-b border-slate-100">
            <h5 class="font-semibold text-sm m-0"><i class="bi bi-file-earmark-text mr-2"></i>Permintaan
                #<?= str_pad($request['id'], 5, '0', STR_PAD_LEFT) ?></h5>
        </div>
        <div class="p-5 space-y-3">
            <div class="flex"><span class="w-32 text-slate-400 text-sm">Layanan</span><span
                    class="font-semibold text-sm"><?= $request['service_name'] ?></span></div>
            <div class="flex"><span class="w-32 text-slate-400 text-sm">No. Polisi</span><span
                    class="font-semibold text-sm text-primary"><?= $request['no_polisi'] ?></span></div>
            <div class="flex"><span class="w-32 text-slate-400 text-sm">Tanggal</span><span
                    class="text-sm"><?= date('d M Y, H:i', strtotime($request['created_at'])) ?></span></div>
            <?php if ($request['stnk_front_photo']): ?>
                <div class="flex items-start"><span class="w-32 text-slate-400 text-sm">STNK Depan</span><img
                        src="<?= base_url('writable/' . $request['stnk_front_photo']) ?>" alt="STNK"
                        class="max-h-48 rounded-lg"></div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Waiting Card -->
    <div class="bg-white rounded-xl shadow-sm overflow-hidden text-center">
        <div class="py-12 px-5">
            <div class="animate-pulse mb-6">
                <div class="w-16 h-16 border-4 border-primary border-t-transparent rounded-full animate-spin mx-auto">
                </div>
            </div>
            <h4 class="text-lg font-bold text-slate-800 mb-2">Menunggu Estimasi dari Admin</h4>
            <p class="text-slate-500 text-sm mb-6">Permintaan Anda sedang ditinjau oleh tim kami. Admin akan segera
                mengirimkan perkiraan biaya pajak dan harga jasa.</p>
            <div class="flex justify-center gap-3">
                <a href="/customer/chat/<?= $request['id'] ?>"
                    class="border border-primary text-primary hover:bg-primary hover:text-white px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                    <i class="bi bi-chat-dots mr-2"></i>Chat Admin
                </a>
                <a href="/customer/my-requests"
                    class="border border-slate-300 text-slate-600 hover:bg-slate-50 px-4 py-2 rounded-lg transition-colors text-sm font-medium">
                    <i class="bi bi-arrow-left mr-2"></i>Kembali
                </a>
            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const requestId = <?= $request['id'] ?>;
        const currentStatus = '<?= $request['status'] ?>';

        function checkStatus() {
            fetch(`/api/request/${requestId}/status`)
                .then(response => response.json())
                .then(data => {
                    if (data.success && data.data.status !== currentStatus) {
                        // Status changed, fetch new HTML and replace smoothly
                        fetch(`/customer/request/${requestId}`)
                            .then(response => response.text())
                            .then(html => {
                                // Parse the new HTML
                                const parser = new DOMParser();
                                const doc = parser.parseFromString(html, 'text/html');

                                // Find the main container in both documents
                                const newContainer = doc.querySelector('.max-w-2xl');
                                const oldContainer = document.querySelector('.max-w-2xl');

                                if (newContainer && oldContainer) {
                                    // Replace the container smoothly
                                    oldContainer.style.opacity = '0';
                                    setTimeout(() => {
                                        oldContainer.innerHTML = newContainer.innerHTML;
                                        oldContainer.style.opacity = '1';

                                        // Also update URL in history
                                        window.history.replaceState({}, '', `/customer/request/${requestId}`);
                                    }, 300);
                                } else {
                                    // Fallback if structure is different
                                    window.location.href = `/customer/request/${requestId}`;
                                }
                            });
                    } else {
                        // Check again in 5 seconds
                        setTimeout(checkStatus, 5000);
                    }
                })
                .catch(error => {
                    console.error('Error checking status:', error);
                    setTimeout(checkStatus, 10000); // Retry later if error
                });
        }

        // Start polling
        setTimeout(checkStatus, 5000);

        // Add CSS transition for smooth fade
        const container = document.querySelector('.max-w-2xl');
        if (container) {
            container.style.transition = 'opacity 0.3s ease-in-out';
        }
    });
</script>
<?= $this->endSection() ?>