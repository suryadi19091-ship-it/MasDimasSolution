<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<h2 class="text-2xl font-bold text-slate-800 mb-1">Selamat Datang Kembali!</h2>
<p class="text-slate-500 mb-6 text-sm">Masuk ke akun Anda untuk melanjutkan</p>

<form action="/login" method="POST">
    <?= csrf_field() ?>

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

    <div class="mb-6">
        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
        <div class="flex">
            <span
                class="inline-flex items-center px-3 bg-slate-100 border border-r-0 border-slate-300 rounded-l-lg text-slate-500">
                <i class="bi bi-lock"></i>
            </span>
            <input type="password" id="password" name="password" placeholder="Masukkan password" required
                class="flex-1 border border-slate-300 rounded-r-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-primary focus:border-primary outline-none">
        </div>
    </div>

    <button type="submit"
        class="w-full bg-primary hover:bg-primary-dark text-white font-semibold py-2.5 px-4 rounded-lg transition-colors mb-4">
        <i class="bi bi-box-arrow-in-right mr-2"></i>Masuk
    </button>

    <p class="text-center text-slate-500 text-sm">
        Belum punya akun? <a href="/register" class="text-primary font-semibold hover:underline">Daftar sekarang</a>
    </p>
</form>
<?= $this->endSection() ?>