<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="grid grid-cols-2 lg:grid-cols-3 gap-4">
    <?php
    $icons = ['bi-calendar-check', 'bi-calendar2-range', 'bi-person-lines-fill', 'bi-arrow-left-right'];
    $colors = ['from-blue-500 to-blue-600', 'from-emerald-500 to-emerald-600', 'from-purple-500 to-purple-600', 'from-orange-500 to-orange-600'];
    ?>
    <?php if (!empty($services)): ?>
        <?php foreach ($services as $i => $service): ?>
            <div class="bg-white rounded-xl shadow-sm hover:shadow-md hover:-translate-y-1 transition-all">
                <div class="p-5">
                    <div class="flex items-center gap-3 mb-3">
                        <div
                            class="w-12 h-12 bg-gradient-to-br <?= $colors[$i % 4] ?> rounded-xl flex items-center justify-center flex-shrink-0">
                            <i class="bi <?= $service['icon'] ?? $icons[$i % 4] ?> text-white text-lg"></i>
                        </div>
                        <h6 class="font-semibold text-slate-800 text-sm"><?= $service['name'] ?></h6>
                    </div>
                    <p class="text-slate-500 text-xs mb-3 line-clamp-2">
                        <?= $service['description'] ?? 'Layanan pengurusan dokumen kendaraan.' ?></p>
                    <?php if ($service['price'] > 0): ?>
                        <p class="text-primary font-bold text-sm mb-3">Rp <?= number_format($service['price'], 0, ',', '.') ?></p>
                    <?php endif; ?>
                    <a href="/customer/service/<?= $service['id'] ?>"
                        class="block text-center bg-primary hover:bg-primary-dark text-white text-sm font-medium py-2 rounded-lg transition-colors">
                        Ajukan <i class="bi bi-arrow-right ml-1"></i>
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php else: ?>
        <div class="col-span-full text-center py-10">
            <i class="bi bi-grid text-slate-300 text-5xl"></i>
            <h6 class="mt-3 text-slate-500">Belum ada layanan tersedia</h6>
        </div>
    <?php endif; ?>
</div>
<?= $this->endSection() ?>