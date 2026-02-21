<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mas Dimas Solutions - Biro Jasa Kendaraan Online</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#2563eb', dark: '#1d4ed8' },
                    }
                }
            }
        }
    </script>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="absolute top-0 left-0 right-0 z-50 py-4 bg-white/80 backdrop-blur-md shadow-sm">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between">
            <a class="flex items-center gap-2 text-primary text-xl font-bold no-underline" href="/">
                <i class="bi bi-car-front-fill"></i>
                Mas Dimas Solutions
            </a>
            <div class="flex gap-2">
                <a href="/login"
                    class="border-2 border-primary text-primary hover:bg-primary hover:text-white px-5 py-2 rounded-xl font-semibold transition-all text-sm">Masuk</a>
                <a href="/register"
                    class="bg-primary text-white hover:bg-primary-dark px-5 py-2 rounded-xl font-semibold transition-all text-sm">Daftar</a>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="min-h-screen flex items-center text-slate-800 relative bg-slate-50 pt-20">
        <div class="max-w-6xl mx-auto px-4">
            <div class="max-w-2xl text-center mx-auto">
                <div
                    class="mb-6 inline-flex items-center gap-2 px-4 py-2 rounded-full bg-blue-100 text-primary font-medium text-sm">
                    <i class="bi bi-patch-check-fill"></i> Biro Jasa Resmi & Terpercaya
                </div>
                <h1 class="text-4xl md:text-6xl font-extrabold mb-6 leading-tight text-slate-900">Biro Jasa Kendaraan
                    <span class="text-primary">Online Terpercaya</span></h1>
                <p class="text-lg md:text-xl text-slate-600 mb-10 leading-relaxed">Urus perpanjangan STNK, balik nama,
                    dan mutasi kendaraan dengan mudah
                    tanpa ribet. Proses cepat, transparan, dan terjamin aman.</p>
                <div class="flex gap-4 justify-center flex-wrap">
                    <a href="/register"
                        class="bg-primary text-white hover:bg-primary-dark px-8 py-4 rounded-xl font-semibold transition-all hover:-translate-y-1 hover:shadow-xl text-lg flex items-center gap-2">
                        <i class="bi bi-rocket-takeoff"></i> Mulai Sekarang
                    </a>
                    <a href="#layanan"
                        class="bg-white border-2 border-slate-200 text-slate-700 hover:border-primary hover:text-primary px-8 py-4 rounded-xl font-semibold transition-all flex items-center gap-2">
                        <i class="bi bi-info-circle"></i> Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section class="py-20 bg-slate-50">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">Mengapa Memilih Kami?</h2>
                <p class="text-slate-500 text-lg">Kami memberikan pelayanan terbaik untuk kebutuhan administrasi
                    kendaraan Anda</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div
                    class="bg-white rounded-2xl p-8 text-center shadow-sm hover:-translate-y-2 hover:shadow-xl transition-all">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-lightning-charge text-white text-3xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-800 mb-2">Proses Cepat</h4>
                    <p class="text-slate-500">Pengurusan dokumen dilakukan dengan cepat dan efisien oleh tim profesional
                        kami.</p>
                </div>
                <div
                    class="bg-white rounded-2xl p-8 text-center shadow-sm hover:-translate-y-2 hover:shadow-xl transition-all">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-shield-check text-white text-3xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-800 mb-2">Aman & Terpercaya</h4>
                    <p class="text-slate-500">Data dan dokumen Anda dijaga kerahasiaannya dengan sistem keamanan
                        terbaik.</p>
                </div>
                <div
                    class="bg-white rounded-2xl p-8 text-center shadow-sm hover:-translate-y-2 hover:shadow-xl transition-all">
                    <div
                        class="w-20 h-20 bg-gradient-to-br from-primary to-primary-dark rounded-2xl flex items-center justify-center mx-auto mb-6">
                        <i class="bi bi-geo-alt text-white text-3xl"></i>
                    </div>
                    <h4 class="text-xl font-bold text-slate-800 mb-2">Pengantaran Dokumen</h4>
                    <p class="text-slate-500">Dokumen dapat diantar langsung ke alamat Anda atau diambil di kantor kami.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Section -->
    <section class="py-20" id="layanan">
        <div class="max-w-6xl mx-auto px-4">
            <div class="text-center mb-12">
                <h2 class="text-3xl md:text-4xl font-bold text-slate-800 mb-4">Layanan Kami</h2>
                <p class="text-slate-500 text-lg">Berbagai layanan administrasi kendaraan yang kami tawarkan</p>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
                <div
                    class="flex items-center p-5 bg-slate-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mr-5 flex-shrink-0">
                        <i class="bi bi-calendar-check text-white text-xl"></i>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800 mb-1">Perpanjangan Tahunan</h5>
                        <p class="text-slate-500 text-sm m-0">Perpanjangan STNK tahunan untuk semua jenis kendaraan</p>
                    </div>
                </div>
                <div
                    class="flex items-center p-5 bg-slate-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mr-5 flex-shrink-0">
                        <i class="bi bi-calendar2-range text-white text-xl"></i>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800 mb-1">Perpanjangan 5 Tahunan</h5>
                        <p class="text-slate-500 text-sm m-0">Perpanjangan STNK 5 tahun termasuk ganti plat nomor</p>
                    </div>
                </div>
                <div
                    class="flex items-center p-5 bg-slate-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mr-5 flex-shrink-0">
                        <i class="bi bi-person-lines-fill text-white text-xl"></i>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800 mb-1">Balik Nama</h5>
                        <p class="text-slate-500 text-sm m-0">Proses balik nama kendaraan ke pemilik baru</p>
                    </div>
                </div>
                <div
                    class="flex items-center p-5 bg-slate-50 rounded-2xl hover:bg-white hover:shadow-lg transition-all">
                    <div
                        class="w-14 h-14 bg-gradient-to-br from-primary to-primary-dark rounded-xl flex items-center justify-center mr-5 flex-shrink-0">
                        <i class="bi bi-arrow-left-right text-white text-xl"></i>
                    </div>
                    <div>
                        <h5 class="font-bold text-slate-800 mb-1">Mutasi Kendaraan</h5>
                        <p class="text-slate-500 text-sm m-0">Mutasi kendaraan antar wilayah atau provinsi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="bg-gradient-to-br from-primary to-primary-dark py-20 text-white text-center">
        <div class="max-w-6xl mx-auto px-4">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Siap Untuk Memulai?</h2>
            <p class="mb-8 opacity-75 text-lg">Daftarkan diri Anda sekarang dan nikmati kemudahan mengurus dokumen
                kendaraan</p>
            <a href="/register"
                class="bg-white text-primary hover:bg-blue-50 px-8 py-4 rounded-xl font-semibold text-lg transition-all hover:-translate-y-1 hover:shadow-xl inline-block">
                <i class="bi bi-person-plus mr-2"></i>Daftar Gratis
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-slate-800 text-slate-400 py-10 text-center">
        <div class="max-w-6xl mx-auto px-4">
            <div class="flex items-center justify-center gap-2 mb-3">
                <i class="bi bi-car-front-fill text-xl"></i>
                <span class="text-lg font-semibold text-white">Mas Dimas Solutions</span>
            </div>
            <p class="m-0">&copy; <?= date('Y') ?> Mas Dimas Solutions. All rights reserved.</p>
        </div>
    </footer>
</body>

</html>