<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="flex justify-between items-center mb-4">
    <h4 class="text-lg font-bold text-slate-800 m-0"><i class="bi bi-gear mr-2"></i>Kelola Layanan</h4>
    <a href="/admin/service/add"
        class="bg-primary hover:bg-primary-dark text-white px-4 py-2 rounded-lg text-sm font-medium transition-colors"><i
            class="bi bi-plus-circle mr-2"></i>Tambah Layanan</a>
</div>
<div class="bg-white rounded-xl shadow-sm overflow-hidden">
    <?php if (empty($services)): ?>
        <div class="text-center py-12"><i class="bi bi-gear text-slate-300 text-5xl"></i>
            <p class="text-slate-400 mt-2 text-sm">Belum ada layanan.</p>
        </div>
    <?php else: ?>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-slate-50 text-slate-600">
                    <tr>
                        <th class="px-4 py-3 text-left font-semibold">#</th>
                        <th class="px-4 py-3 text-left font-semibold">Nama Layanan</th>
                        <th class="px-4 py-3 text-left font-semibold">Harga</th>
                        <th class="px-4 py-3 text-left font-semibold">Kategori</th>
                        <th class="px-4 py-3 text-left font-semibold">Status</th>
                        <th class="px-4 py-3 text-center font-semibold">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    <?php foreach ($services as $i => $svc): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="px-4 py-3 text-slate-400"><?= $i + 1 ?></td>
                            <td class="px-4 py-3 font-semibold text-slate-800"><?= $svc['name'] ?></td>
                            <td class="px-4 py-3 text-primary font-semibold">Rp <?= number_format($svc['price'], 0, ',', '.') ?>
                            </td>
                            <td class="px-4 py-3"><span
                                    class="text-xs bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full"><?= $svc['category'] ?? '-' ?></span>
                            </td>
                            <td class="px-4 py-3">
                                <span
                                    class="text-xs px-2 py-0.5 rounded-full font-medium <?= ($svc['is_active'] ?? 1) ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' ?>"><?= ($svc['is_active'] ?? 1) ? 'Aktif' : 'Nonaktif' ?></span>
                            </td>
                            <td class="px-4 py-3 text-center">
                                <a href="/admin/service/<?= $svc['id'] ?>/edit"
                                    class="text-primary hover:text-primary-dark mr-2"><i class="bi bi-pencil"></i></a>
                                <form action="/admin/service/delete/<?= $svc['id'] ?>" method="POST" class="inline">
                                    <?= csrf_field() ?><button type="submit" class="text-red-500 hover:text-red-700"
                                        onclick="return confirm('Hapus layanan ini?')"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>