<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <div class="bg-primary text-white px-5 py-3">
            <h5 class="font-semibold text-sm m-0"><i
                    class="bi bi-gear mr-2"></i><?= isset($service) ? 'Edit Layanan' : 'Tambah Layanan' ?></h5>
        </div>
        <div class="p-5">
            <form action="<?= isset($service) ? '/admin/service/update/' . $service['id'] : '/admin/service/store' ?>"
                method="POST">
                <?= csrf_field() ?>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Nama Layanan <span
                            class="text-red-500">*</span></label>
                    <input type="text" name="name" value="<?= $service['name'] ?? '' ?>" required
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none"
                        placeholder="Contoh: Perpanjangan STNK">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Deskripsi</label>
                    <textarea name="description" rows="3"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none"
                        placeholder="Deskripsi layanan..."><?= $service['description'] ?? '' ?></textarea>
                </div>
                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Harga (Rp) <span
                                class="text-red-500">*</span></label>
                        <input type="number" name="price" value="<?= $service['price'] ?? '' ?>" required min="0"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none"
                            placeholder="0">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1">Kategori <span
                                class="text-red-500">*</span></label>
                        <select name="category" required
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none">
                            <option value="">-- Pilih --</option>
                            <option value="perpanjangan" <?= ($service['category'] ?? '') === 'perpanjangan' ? 'selected' : '' ?>>Perpanjangan</option>
                            <option value="balik_nama" <?= ($service['category'] ?? '') === 'balik_nama' ? 'selected' : '' ?>>Balik Nama</option>
                            <option value="mutasi" <?= ($service['category'] ?? '') === 'mutasi' ? 'selected' : '' ?>>
                                Mutasi</option>
                        </select>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1">Icon (Bootstrap Icons)</label>
                    <input type="text" name="icon" value="<?= $service['icon'] ?? '' ?>"
                        class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary outline-none"
                        placeholder="bi-calendar-check">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-2">Persyaratan Dokumen</label>
                    <div id="requirementsList" class="space-y-2">
                        <?php if (!empty($service['requirements'])): ?>
                            <?php foreach ($service['requirements'] as $req): ?>
                                <div class="flex gap-2"><input type="text" name="requirements[]"
                                        value="<?= esc($req['requirement_name']) ?>"
                                        class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm"><button
                                        type="button" class="text-red-500 px-2" onclick="this.parentElement.remove()"><i
                                            class="bi bi-trash"></i></button></div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <button type="button" onclick="addRequirement()" class="mt-2 text-primary text-sm font-medium"><i
                            class="bi bi-plus-circle mr-1"></i>Tambah Persyaratan</button>
                </div>

                <?php if (isset($service)): ?>
                    <div class="mb-4">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" <?= ($service['is_active'] ?? 1) ? 'checked' : '' ?> class="accent-primary">
                            <span class="text-sm font-medium">Layanan Aktif</span>
                        </label>
                    </div>
                <?php endif; ?>

                <div class="flex gap-3">
                    <button type="submit"
                        class="flex-1 bg-primary hover:bg-primary-dark text-white font-semibold py-2.5 rounded-lg transition-colors text-sm"><i
                            class="bi bi-check-circle mr-2"></i>Simpan</button>
                    <a href="/admin/services"
                        class="border border-slate-300 text-slate-600 px-4 py-2.5 rounded-lg text-sm hover:bg-slate-50">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function addRequirement() { var d = document.createElement('div'); d.className = 'flex gap-2'; d.innerHTML = '<input type="text" name="requirements[]" class="flex-1 border border-slate-300 rounded-lg px-3 py-2 text-sm" placeholder="Nama persyaratan"><button type="button" class="text-red-500 px-2" onclick="this.parentElement.remove()"><i class="bi bi-trash"></i></button>'; document.getElementById('requirementsList').appendChild(d) }
</script>
<?= $this->endSection() ?>