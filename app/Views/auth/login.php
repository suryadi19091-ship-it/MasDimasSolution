<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<h2 class="auth-title">Selamat Datang Kembali!</h2>
<p class="auth-subtitle">Masuk ke akun Anda untuk melanjutkan</p>

<form action="/login" method="POST">
    <?= csrf_field() ?>
    
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" placeholder="nama@email.com" required>
        </div>
    </div>
    
    <div class="mb-4">
        <label for="password" class="form-label">Password</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-lock"></i></span>
            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan password" required>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="bi bi-box-arrow-in-right me-2"></i>Masuk
    </button>
    
    <p class="text-center text-muted">
        Belum punya akun? <a href="/register" class="text-primary fw-semibold">Daftar sekarang</a>
    </p>
</form>
<?= $this->endSection() ?>
