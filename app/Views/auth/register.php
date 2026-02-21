<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<h2 class="text-2xl font-bold text-slate-800 mb-1">Buat Akun Baru</h2>
<p class="text-slate-500 mb-6 text-sm">Daftar untuk menggunakan layanan kami</p>

<form action="/register" method="POST">
    <?= csrf_field() ?>

    <div class="mb-4">
        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
        <div class="flex">
            <span
                class="inline-flex items-center px-3 bg-slate-100 border border-r-0 border-slate-300 rounded-l-lg text-slate-500">
                <i class="bi bi-person"></i>
            </span>
            <input type="text" id="name" name="name" value="<?= old('name') ?>" placeholder="Masukkan nama lengkap"
                required
                class="flex-1 border border-slate-300 rounded-r-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
    </div>

    <div class="mb-4">
        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
        <div class="flex">
            <span
                class="inline-flex items-center px-3 bg-slate-100 border border-r-0 border-slate-300 rounded-l-lg text-slate-500">
                <i class="bi bi-envelope"></i>
            </span>
            <input type="email" id="email" name="email" value="<?= old('email') ?>" placeholder="nama@email.com"
                required
                class="flex-1 border border-slate-300 rounded-r-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
    </div>

    <div class="mb-4">
        <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">No. Telepon</label>
        <div class="flex">
            <span
                class="inline-flex items-center px-3 bg-slate-100 border border-r-0 border-slate-300 rounded-l-lg text-slate-500">
                <i class="bi bi-phone"></i>
            </span>
            <input type="text" id="phone" name="phone" value="<?= old('phone') ?>" placeholder="08xxxxxxxxxx"
                class="flex-1 border border-slate-300 rounded-r-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
    </div>

    <div class="mb-4">
        <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Alamat</label>
        <textarea id="address" name="address" rows="2" placeholder="Masukkan alamat lengkap"
            class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none"><?= old('address') ?></textarea>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input type="password" id="password" name="password" placeholder="Min. 6 karakter" required
                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
        <div>
            <label for="password_confirm" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi
                Password</label>
            <input type="password" id="password_confirm" name="password_confirm" placeholder="Ulangi password" required
                class="w-full border border-slate-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
    </div>

    <button type="submit"
        class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2.5 px-4 rounded-lg transition-colors mb-4">
        <i class="bi bi-person-plus mr-2"></i>Daftar
    </button>

    <p class="text-center text-slate-500 text-sm">
        Sudah punya akun? <a href="/login" class="text-primary font-semibold hover:underline">Masuk di sini</a>
    </p>
</form>
<?= $this->endSection() ?>