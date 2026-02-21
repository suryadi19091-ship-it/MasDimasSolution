<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <div class="px-5 py-3 border-b border-slate-100 flex justify-between items-center">
        <h5 class="font-semibold text-sm m-0"><i class="bi bi-people mr-2"></i>Daftar Pelanggan</h5>
        <span class="text-xs bg-primary/10 text-primary px-2 py-1 rounded-full font-medium"><?= count($customers) ?>
            pelanggan</span>
    </div>
    <?php if (empty($customers)): ?>
        <div class="text-center py-12"><i class="bi bi-people text-slate-300 text-5xl"></i>
            <p class="text-slate-400 mt-2 text-sm">Belum ada pelanggan terdaftar.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">#</th>
                        <th class="px-4 py-3 text-left font-semibold">Nama</th>
                        <th class="px-4 py-3 text-left font-semibold">Email</th>
                        <th class="px-4 py-3 text-left font-semibold">No. HP</th>
                        <th class="px-4 py-3 text-left font-semibold">Bergabung</th>
                        <th class="px-4 py-3 text-left font-semibold">Permintaan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($customers as $i => $c): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-400"><?= $i + 1 ?></td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 bg-gradient-to-br from-primary to-primary-dark text-white rounded-full flex items-center justify-center text-xs font-bold">
                                        <?= strtoupper(substr($c['name'], 0, 1)) ?></div>
                                    <span class="font-semibold text-slate-800"><?= $c['name'] ?></span>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-slate-500"><?= $c['email'] ?></td>
                            <td class="px-4 py-3"><?= $c['phone'] ?? '-' ?></td>
                            <td class="px-4 py-3 text-slate-400 text-xs whitespace-nowrap">
                                <?= date('d M Y', strtotime($c['created_at'])) ?></td>
                            <td class="px-4 py-3"><span
                                    class="text-xs bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full font-medium"><?= $c['request_count'] ?? 0 ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>