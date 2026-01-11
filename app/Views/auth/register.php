<?= $this->extend('layouts/auth') ?>

<?= $this->section('content') ?>
<h2 class="auth-title">Buat Akun Baru</h2>
<p class="auth-subtitle">Daftar untuk menggunakan layanan kami</p>

<form action="/register" method="POST">
    <?= csrf_field() ?>
    
    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-person"></i></span>
            <input type="text" class="form-control" id="name" name="name" value="<?= old('name') ?>" placeholder="Masukkan nama lengkap" required>
        </div>
    </div>
    
    <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
            <input type="email" class="form-control" id="email" name="email" value="<?= old('email') ?>" placeholder="nama@email.com" required>
        </div>
    </div>
    
    <div class="mb-3">
        <label for="phone" class="form-label">No. Telepon</label>
        <div class="input-group">
            <span class="input-group-text"><i class="bi bi-phone"></i></span>
            <input type="text" class="form-control" id="phone" name="phone" value="<?= old('phone') ?>" placeholder="08xxxxxxxxxx">
        </div>
    </div>
    
    <div class="mb-3">
        <label for="address" class="form-label">Alamat</label>
        <textarea class="form-control" id="address" name="address" rows="2" placeholder="Masukkan alamat lengkap"><?= old('address') ?></textarea>
    </div>
    
    <div class="row">
        <div class="col-md-6 mb-3">
            <label for="password" class="form-label">Password</label>
            <input type="password" class="form-control" id="password" name="password" placeholder="Min. 6 karakter" required>
        </div>
        <div class="col-md-6 mb-3">
            <label for="password_confirm" class="form-label">Konfirmasi Password</label>
            <input type="password" class="form-control" id="password_confirm" name="password_confirm" placeholder="Ulangi password" required>
        </div>
    </div>
    
    <button type="submit" class="btn btn-primary w-100 mb-3">
        <i class="bi bi-person-plus me-2"></i>Daftar
    </button>
    
    <p class="text-center text-muted">
        Sudah punya akun? <a href="/login" class="text-primary fw-semibold">Masuk di sini</a>
    </p>
</form>
<?= $this->endSection() ?>
