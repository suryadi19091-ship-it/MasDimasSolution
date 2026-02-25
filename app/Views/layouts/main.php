<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mas Dimas Solutions' ?> - Mas Dimas Solutions</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: { DEFAULT: '#2563eb', dark: '#1d4ed8', light: '#dbeafe' },
                        secondary: '#64748b',
                        success: '#22c55e',
                        warning: '#f59e0b',
                        danger: '#ef4444',
                        info: '#06b6d4',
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
    <?= $this->renderSection('styles') ?>
</head>

<body class="bg-slate-100 min-h-screen">
    <!-- Sidebar Overlay -->
    <div class="fixed inset-0 bg-black/50 z-40 opacity-0 invisible transition-all duration-300 ease-in-out lg:hidden"
        id="sidebarOverlay"></div>

    <!-- Sidebar -->
    <aside id="sidebar"
        class="fixed top-0 left-0 w-56 h-screen bg-gradient-to-b from-primary to-primary-dark z-50 overflow-y-auto p-4 -translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out">
        <a href="<?= session()->get('role') === 'admin' ? '/admin/dashboard' : '/customer/dashboard' ?>"
            class="flex flex-col items-center text-center py-3 no-underline mb-4 pb-4 border-b border-white/20">
            <div class="w-20 h-20 bg-white rounded-full p-1.5 shadow-lg mb-3 mx-auto">
                <img src="/images/logo.png" alt="Mas Dimas" class="w-full h-full object-contain">
            </div>
            <div>
                <span class="block text-white text-sm font-bold tracking-wide">MAS DIMAS</span>
                <span class="block text-white/50 text-xs tracking-widest">SOLUTIONS</span>
            </div>
        </a>

        <ul class="space-y-1">
            <?php if (session()->get('role') === 'admin'): ?>
                <li>
                    <a href="/admin/dashboard"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('admin/dashboard*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/requests"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('admin/request*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-file-earmark-text"></i> <span>Permintaan</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/services"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('admin/service*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-grid"></i> <span>Layanan</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/customers"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('admin/customers*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-people"></i> <span>Pelanggan</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/payment-settings"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('admin/payment*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-credit-card"></i> <span>Pembayaran</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/notifications"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('admin/notifications*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-bell"></i> <span>Notifikasi</span>
                        <?php if (isset($unreadNotifications) && $unreadNotifications > 0): ?>
                            <span
                                class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full"><?= $unreadNotifications ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <a href="/customer/dashboard"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('customer/dashboard*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-grid-1x2"></i> <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/customer/services"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('customer/service*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-grid"></i> <span>Layanan</span>
                    </a>
                </li>
                <li>
                    <a href="/customer/my-requests"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('customer/my-requests*') || url_is('customer/request*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-file-earmark-text"></i> <span>Permintaan Saya</span>
                    </a>
                </li>
                <li>
                    <a href="/customer/notifications"
                        class="flex items-center gap-3 text-white/80 hover:text-white hover:bg-white/15 px-3 py-2.5 rounded-lg transition-all <?= url_is('customer/notifications*') ? 'bg-white/15 text-white' : '' ?>">
                        <i class="bi bi-bell"></i> <span>Notifikasi</span>
                        <?php if (isset($unreadNotifications) && $unreadNotifications > 0): ?>
                            <span
                                class="ml-auto bg-red-500 text-white text-xs px-1.5 py-0.5 rounded-full"><?= $unreadNotifications ?></span>
                        <?php endif; ?>
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <!-- Logout -->
        <div class="mt-6 pt-4 border-t border-white/20">
            <a href="/logout"
                class="flex items-center gap-3 text-white/60 hover:text-white hover:bg-white/10 px-3 py-2.5 rounded-lg transition-all">
                <i class="bi bi-box-arrow-left"></i> <span>Keluar</span>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="lg:ml-56 min-h-screen">
        <!-- Top Navbar -->
        <nav class="bg-white shadow-sm px-4 lg:px-6 py-3 flex items-center justify-between sticky top-0 z-30">
            <div class="flex items-center gap-3">
                <button id="sidebarToggle" class="lg:hidden text-slate-600 hover:text-primary text-xl p-1">
                    <i class="bi bi-list"></i>
                </button>
                <h4 class="text-base lg:text-lg font-semibold text-slate-800 truncate max-w-[200px] lg:max-w-none m-0">
                    <?= $title ?? 'Dashboard' ?>
                </h4>
            </div>

            <div class="flex items-center gap-3">
                <!-- Notifications -->
                <a href="<?= session()->get('role') === 'admin' ? '/admin/notifications' : '/customer/notifications' ?>"
                    class="relative text-slate-500 hover:text-primary text-xl">
                    <i class="bi bi-bell"></i>
                    <?php if (isset($unreadNotifications) && $unreadNotifications > 0): ?>
                        <span
                            class="absolute -top-1 -right-1 bg-red-500 text-white text-[0.6rem] w-4 h-4 flex items-center justify-center rounded-full">
                            <?= $unreadNotifications ?>
                        </span>
                    <?php endif; ?>
                </a>

                <!-- User Dropdown -->
                <div class="relative" x-data="{ open: false }">
                    <button onclick="this.nextElementSibling.classList.toggle('hidden')"
                        class="flex items-center gap-2 text-slate-700 hover:text-primary">
                        <div
                            class="w-8 h-8 bg-gradient-to-br from-primary to-primary-dark rounded-full flex items-center justify-center text-white text-sm font-semibold">
                            <?= strtoupper(substr(session()->get('user_name') ?? 'U', 0, 1)) ?>
                        </div>
                        <span
                            class="hidden md:inline text-sm font-medium"><?= session()->get('user_name') ?? 'User' ?></span>
                        <i class="bi bi-chevron-down text-xs hidden md:inline"></i>
                    </button>
                    <div
                        class="hidden absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-slate-200 py-1 z-50">
                        <div class="px-4 py-2 border-b border-slate-100">
                            <p class="text-sm font-semibold text-slate-800"><?= session()->get('user_name') ?></p>
                            <p class="text-xs text-slate-500"><?= session()->get('user_email') ?></p>
                        </div>
                        <a href="<?= session()->get('role') === 'admin' ? '/admin/profile' : '/customer/profile' ?>"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                            <i class="bi bi-person-circle"></i> Profil Saya
                        </a>
                        <div class="border-t border-slate-100 my-1"></div>
                        <a href="/logout"
                            class="flex items-center gap-2 px-4 py-2 text-sm text-red-600 hover:bg-red-50">
                            <i class="bi bi-box-arrow-left"></i> Keluar
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Flash Messages -->
        <div class="p-4 lg:p-6">
            <?php if (session()->getFlashdata('success')): ?>
                <div
                    class="bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i>
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4 flex items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i>
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded-lg mb-4">
                    <ul class="list-disc list-inside space-y-1">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <?= $this->renderSection('scripts') ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebarOverlay');

            function closeSidebar() {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.remove('opacity-100', 'visible');
                overlay.classList.add('opacity-0', 'invisible');
            }

            function openSidebar() {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('opacity-0', 'invisible');
                overlay.classList.add('opacity-100', 'visible');
            }

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (sidebar.classList.contains('-translate-x-full')) {
                        openSidebar();
                    } else if (window.innerWidth < 1024) {
                        closeSidebar();
                    }
                });
            }

            if (overlay) {
                overlay.addEventListener('click', closeSidebar);
            }

            // Close sidebar on nav link click (mobile)
            sidebar.querySelectorAll('a').forEach(function (link) {
                link.addEventListener('click', function () {
                    if (window.innerWidth < 1024) {
                        closeSidebar();
                    }
                });
            });

            // Close dropdown on outside click
            document.addEventListener('click', function (e) {
                document.querySelectorAll('.relative .absolute').forEach(function (dropdown) {
                    if (!dropdown.parentElement.contains(e.target)) {
                        dropdown.classList.add('hidden');
                    }
                });
            });
        });
    </script>
</body>

</html>