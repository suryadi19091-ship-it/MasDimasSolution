<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mas Dimas Solutions - Biro Jasa Kendaraan Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
        }
        
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        .hero {
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.95), rgba(29, 78, 216, 0.98)), url('https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&w=1920') center/cover;
            min-height: 100vh;
            display: flex;
            align-items: center;
            color: white;
        }
        
        .hero-content {
            max-width: 600px;
        }
        
        .hero h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .hero p {
            font-size: 1.25rem;
            opacity: 0.9;
            margin-bottom: 2rem;
        }
        
        .btn-light {
            padding: 0.875rem 2rem;
            font-weight: 600;
            border-radius: 0.75rem;
            transition: all 0.3s ease;
        }
        
        .btn-light:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }
        
        .btn-outline-light {
            padding: 0.875rem 2rem;
            font-weight: 600;
            border-radius: 0.75rem;
            border-width: 2px;
        }
        
        .features {
            padding: 5rem 0;
            background: #f8fafc;
        }
        
        .feature-card {
            background: white;
            border-radius: 1rem;
            padding: 2rem;
            text-align: center;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
        }
        
        .feature-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        }
        
        .feature-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }
        
        .feature-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .services {
            padding: 5rem 0;
        }
        
        .section-title {
            text-align: center;
            margin-bottom: 3rem;
        }
        
        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 1rem;
        }
        
        .section-title p {
            color: #64748b;
            font-size: 1.1rem;
        }
        
        .service-item {
            display: flex;
            align-items: center;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 1rem;
            margin-bottom: 1rem;
            transition: all 0.3s ease;
        }
        
        .service-item:hover {
            background: white;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
        }
        
        .service-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.5rem;
            flex-shrink: 0;
        }
        
        .service-icon i {
            font-size: 1.5rem;
            color: white;
        }
        
        .cta {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            padding: 5rem 0;
            color: white;
            text-align: center;
        }
        
        .cta h2 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        footer {
            background: #1e293b;
            color: #94a3b8;
            padding: 3rem 0;
            text-align: center;
        }
        
        .navbar {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            padding: 1.5rem 0;
        }
        
        .navbar-brand {
            color: white !important;
            font-size: 1.5rem;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="bi bi-car-front-fill"></i>
                Mas Dimas Solutions
            </a>
            <div class="d-flex gap-2">
                <a href="/login" class="btn btn-outline-light">Masuk</a>
                <a href="/register" class="btn btn-light text-primary">Daftar</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>Biro Jasa Kendaraan Online Terpercaya</h1>
                <p>Urus perpanjangan STNK, balik nama, dan mutasi kendaraan dengan mudah tanpa ribet. Proses cepat, transparan, dan terjamin.</p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="/register" class="btn btn-light text-primary">
                        <i class="bi bi-rocket-takeoff me-2"></i>Mulai Sekarang
                    </a>
                    <a href="#layanan" class="btn btn-outline-light">
                        <i class="bi bi-info-circle me-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="features">
        <div class="container">
            <div class="section-title">
                <h2>Mengapa Memilih Kami?</h2>
                <p>Kami memberikan pelayanan terbaik untuk kebutuhan administrasi kendaraan Anda</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        <h4>Proses Cepat</h4>
                        <p class="text-muted mb-0">Pengurusan dokumen dilakukan dengan cepat dan efisien oleh tim profesional kami.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        <h4>Aman & Terpercaya</h4>
                        <p class="text-muted mb-0">Data dan dokumen Anda dijaga kerahasiaannya dengan sistem keamanan terbaik.</p>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        <h4>Pengantaran Dokumen</h4>
                        <p class="text-muted mb-0">Dokumen dapat diantar langsung ke alamat Anda atau diambil di kantor kami.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="services" id="layanan">
        <div class="container">
            <div class="section-title">
                <h2>Layanan Kami</h2>
                <p>Berbagai layanan administrasi kendaraan yang kami tawarkan</p>
            </div>
            
            <div class="row">
                <div class="col-lg-6">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="bi bi-calendar-check"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Perpanjangan Tahunan</h5>
                            <p class="text-muted mb-0">Perpanjangan STNK tahunan untuk semua jenis kendaraan</p>
                        </div>
                    </div>
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="bi bi-calendar2-range"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Perpanjangan 5 Tahunan</h5>
                            <p class="text-muted mb-0">Perpanjangan STNK 5 tahun termasuk ganti plat nomor</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="bi bi-person-lines-fill"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Balik Nama</h5>
                            <p class="text-muted mb-0">Proses balik nama kendaraan ke pemilik baru</p>
                        </div>
                    </div>
                    <div class="service-item">
                        <div class="service-icon">
                            <i class="bi bi-arrow-left-right"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">Mutasi Kendaraan</h5>
                            <p class="text-muted mb-0">Mutasi kendaraan antar wilayah atau provinsi</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta">
        <div class="container">
            <h2>Siap Untuk Memulai?</h2>
            <p class="mb-4 opacity-75">Daftarkan diri Anda sekarang dan nikmati kemudahan mengurus dokumen kendaraan</p>
            <a href="/register" class="btn btn-light text-primary btn-lg">
                <i class="bi bi-person-plus me-2"></i>Daftar Gratis
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="d-flex align-items-center justify-content-center gap-2 mb-3">
                <i class="bi bi-car-front-fill fs-4"></i>
                <span class="fs-5 fw-semibold text-white">Mas Dimas Solutions</span>
            </div>
            <p class="mb-0">&copy; <?= date('Y') ?> Mas Dimas Solutions. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
