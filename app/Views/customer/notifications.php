<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="card border-0 shadow-sm">
    <div class="card-body p-0">
        <?php if (!empty($notifications)): ?>
            <div class="list-group list-group-flush">
                <?php foreach ($notifications as $notif): ?>
                    <a href="<?= $notif['type'] === 'status_update' || $notif['type'] === 'chat' ? '/customer/request/' . $notif['reference_id'] : '#' ?>" 
                       class="list-group-item list-group-item-action <?= !$notif['is_read'] ? 'bg-light' : '' ?>">
                        <div class="d-flex align-items-start">
                            <div class="notification-icon me-3">
                                <?php if ($notif['type'] === 'status_update'): ?>
                                    <i class="bi bi-arrow-repeat text-primary"></i>
                                <?php elseif ($notif['type'] === 'chat'): ?>
                                    <i class="bi bi-chat-dots text-info"></i>
                                <?php else: ?>
                                    <i class="bi bi-bell text-secondary"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <div class="d-flex justify-content-between">
                                    <h6 class="mb-1"><?= $notif['title'] ?></h6>
                                    <small class="text-muted"><?= date('d M Y, H:i', strtotime($notif['created_at'])) ?></small>
                                </div>
                                <p class="mb-0 text-muted"><?= $notif['message'] ?></p>
                            </div>
                            <?php if (!$notif['is_read']): ?>
                                <span class="badge bg-primary ms-2">Baru</span>
                            <?php endif; ?>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="bi bi-bell-slash text-muted" style="font-size: 4rem;"></i>
                <h5 class="mt-3 text-muted">Tidak Ada Notifikasi</h5>
                <p class="text-muted">Anda akan menerima notifikasi tentang status permintaan Anda di sini.</p>
            </div>
        <?php endif; ?>
    </div>
</div>

<style>
    .notification-icon {
        width: 40px;
        height: 40px;
        background: #f1f5f9;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }
</style>
<?= $this->endSection() ?>
