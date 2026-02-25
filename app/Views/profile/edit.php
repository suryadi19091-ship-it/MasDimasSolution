<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-xl shadow-sm overflow-hidden">
        <!-- Header -->
        <div class="bg-gradient-to-r from-primary to-primary-dark px-6 py-8 text-white text-center">
            <div
                class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-3 text-3xl font-bold">
                <?= strtoupper(substr($user['name'], 0, 1)) ?>
            </div>
            <h2 class="text-xl font-bold">
                <?= esc($user['name']) ?>
            </h2>
            <p class="text-white/70 text-sm mt-1">
                <?= esc($user['email']) ?>
            </p>
            <span class="inline-block mt-2 text-xs bg-white/20 px-3 py-0.5 rounded-full capitalize">
                <?= esc($user['role']) ?>
            </span>
        </div>

        <!-- Form -->
        <form action="<?= session()->get('role') === 'admin' ? '/admin/profile' : '/customer/profile' ?>" method="POST"
            class="p-6 space-y-5">
            <?= csrf_field() ?>

            <!-- Nama -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    <i class="bi bi-person mr-1 text-primary"></i>Nama Lengkap
                </label>
                <input type="text" name="name" value="<?= esc(old('name', $user['name'])) ?>"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition">
            </div>

            <!-- Email -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    <i class="bi bi-envelope mr-1 text-primary"></i>Email
                </label>
                <input type="email" name="email" value="<?= esc(old('email', $user['email'])) ?>"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition">
            </div>

            <!-- Telepon -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    <i class="bi bi-telephone mr-1 text-primary"></i>No. Telepon
                </label>
                <input type="text" name="phone" value="<?= esc(old('phone', $user['phone'] ?? '')) ?>"
                    placeholder="Contoh: 08123456789"
                    class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition">
            </div>

            <!-- Alamat -->
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                    <i class="bi bi-geo-alt mr-1 text-primary"></i>Alamat
                </label>
                <textarea name="address" rows="3" placeholder="Alamat lengkap..."
                    class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition resize-none"><?= esc(old('address', $user['address'] ?? '')) ?></textarea>
            </div>

            <!-- Divider -->
            <div class="border-t border-slate-100 pt-4">
                <p class="text-xs text-slate-500 mb-4 flex items-center gap-1.5">
                    <i class="bi bi-lock text-primary"></i>
                    Ganti password — kosongkan jika tidak ingin mengubah password.
                </p>

                <!-- Password Baru -->
                <div class="mb-4">
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Password Baru</label>
                    <div class="relative">
                        <input type="password" name="password" id="newPassword" placeholder="Min. 6 karakter"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm pr-10 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition">
                        <button type="button" onclick="togglePassword('newPassword', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <!-- Konfirmasi Password -->
                <div>
                    <label class="block text-sm font-semibold text-slate-700 mb-1.5">Konfirmasi Password</label>
                    <div class="relative">
                        <input type="password" name="password_confirm" id="confirmPassword"
                            placeholder="Ulangi password baru"
                            class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm pr-10 focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary transition">
                        <button type="button" onclick="togglePassword('confirmPassword', this)"
                            class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>
            </div>

            <!-- Submit -->
            <div class="flex items-center justify-between pt-2">
                <a href="<?= session()->get('role') === 'admin' ? '/admin/dashboard' : '/customer/dashboard' ?>"
                    class="text-sm text-slate-500 hover:text-slate-700 transition">
                    <i class="bi bi-arrow-left mr-1"></i>Kembali
                </a>
                <button type="submit"
                    class="bg-primary hover:bg-primary-dark text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition-colors shadow-sm">
                    <i class="bi bi-check-lg mr-1"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    function togglePassword(id, btn) {
        const input = document.getElementById(id);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
<?= $this->endSection() ?>