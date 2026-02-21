<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<?php if (empty($notifications)): ?>
    <div class="text-center py-16">
        <i class="bi bi-bell-slash text-slate-300 text-6xl"></i>
        <h5 class="mt-4 text-slate-500 font-semibold">Tidak Ada Notifikasi</h5>
        <p class="text-slate-400 text-sm">Anda belum memiliki notifikasi baru.</p>
    </div>
<?php else: ?>
    <div class="space-y-2">
        <?php foreach ($notifications as $notif): ?>
            <a href="<?= $notif['link'] ?? '#' ?>"
                class="no-underline block bg-white rounded-xl shadow-sm hover:shadow-md transition-all p-4 <?= empty($notif['read_at']) ? 'border-l-4 border-primary' : '' ?>">
                <div class="flex items-start gap-3">
                    <div
                        class="w-10 h-10 rounded-full flex items-center justify-center flex-shrink-0 <?= empty($notif['read_at']) ? 'bg-primary/10 text-primary' : 'bg-slate-100 text-slate-400' ?>">
                        <i class="bi <?= $notif['icon'] ?? 'bi-bell' ?>"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm text-slate-800 m-0 <?= empty($notif['read_at']) ? 'font-semibold' : '' ?>">
                            <?= $notif['message'] ?></p>
                        <span class="text-xs text-slate-400 mt-1 block"><i
                                class="bi bi-clock mr-1"></i><?= date('d M Y, H:i', strtotime($notif['created_at'])) ?></span>
                    </div>
                    <?php if (empty($notif['read_at'])): ?>
                        <div class="w-2 h-2 bg-primary rounded-full flex-shrink-0 mt-2"></div>
                    <?php endif; ?>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
<?= $this->endSection() ?>