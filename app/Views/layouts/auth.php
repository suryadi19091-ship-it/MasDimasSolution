<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mas Dimas Solutions' ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#2563eb', dark: '#1d4ed8', light: '#dbeafe' },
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

<body class="bg-gradient-to-br from-blue-50 to-slate-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-4xl bg-white rounded-2xl shadow-2xl overflow-hidden flex flex-col md:flex-row">
        <!-- Banner (hidden on mobile) -->
        <div
            class="hidden md:flex md:w-1/2 bg-gradient-to-br from-primary to-primary-dark p-8 flex-col justify-center text-white relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-white/10 rounded-full -translate-y-1/2 translate-x-1/2">
            </div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-white/10 rounded-full translate-y-1/2 -translate-x-1/2">
            </div>

            <div class="relative z-10">
                <div class="flex items-center gap-2 mb-6">
                    <i class="bi bi-car-front-fill text-2xl"></i>
                    <span class="text-xl font-bold">Mas Dimas Solutions</span>
                </div>

                <h2 class="text-2xl font-bold mb-3">Biro Jasa Kendaraan Online</h2>
                <p class="text-white/80 mb-6 text-sm leading-relaxed">
                    Urus perpanjangan STNK, balik nama, dan mutasi kendaraan dengan mudah tanpa ribet.
                </p>

                <ul class="space-y-3">
                    <li class="flex items-center gap-3 text-white/90 text-sm">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-lightning-charge"></i>
                        </div>
                        Proses Cepat & Transparan
                    </li>
                    <li class="flex items-center gap-3 text-white/90 text-sm">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-shield-check"></i>
                        </div>
                        Aman & Terpercaya
                    </li>
                    <li class="flex items-center gap-3 text-white/90 text-sm">
                        <div class="w-8 h-8 bg-white/20 rounded-full flex items-center justify-center flex-shrink-0">
                            <i class="bi bi-geo-alt"></i>
                        </div>
                        Pengantaran Dokumen
                    </li>
                </ul>
            </div>
        </div>

        <!-- Form -->
        <div class="w-full md:w-1/2 p-6 md:p-8">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4 text-sm">
                    <i class="bi bi-check-circle-fill mr-1"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4 text-sm">
                    <i class="bi bi-exclamation-circle-fill mr-1"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <!-- Mobile Logo -->
            <div class="flex items-center gap-2 mb-6 md:hidden text-primary">
                <i class="bi bi-car-front-fill text-2xl"></i>
                <span class="text-xl font-bold">Mas Dimas Solutions</span>
            </div>

            <?= $this->renderSection('content') ?>
        </div>
    </div>
</body>

</html>