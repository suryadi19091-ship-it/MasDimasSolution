<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Mas Dimas Solutions' ?> - Mas Dimas Solutions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        :root {
            --primary-color: #2563eb;
            --primary-dark: #1d4ed8;
            --secondary-color: #64748b;
            --success-color: #22c55e;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --sidebar-width: 220px;
        }

        html {
            font-size: 85%;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f1f5f9;
            min-height: 100vh;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            background: linear-gradient(180deg, var(--primary-color) 0%, var(--primary-dark) 100%);
            padding: 1.5rem;
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar-brand {
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.2);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu li {
            margin-bottom: 0.5rem;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            color: rgba(255, 255, 255, 0.8);
            text-decoration: none;
            padding: 0.75rem 1rem;
            border-radius: 0.5rem;
            transition: all 0.3s ease;
        }

        .sidebar-menu a:hover,
        .sidebar-menu a.active {
            background: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .sidebar-menu a i {
            font-size: 1.25rem;
        }

        .main-content {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
        }

        .top-navbar {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            position: sticky;
            top: 0;
            z-index: 100;
        }

        .page-content {
            padding: 2rem;
        }

        .card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #e2e8f0;
            font-weight: 600;
        }

        .stat-card {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-dark));
            color: white;
            border-radius: 1rem;
            padding: 1.5rem;
        }

        .stat-card.success {
            background: linear-gradient(135deg, var(--success-color), #16a34a);
        }

        .stat-card.warning {
            background: linear-gradient(135deg, var(--warning-color), #d97706);
        }

        .stat-card.info {
            background: linear-gradient(135deg, #06b6d4, #0891b2);
        }

        .btn-primary {
            background: var(--primary-color);
            border-color: var(--primary-color);
        }

        .btn-primary:hover {
            background: var(--primary-dark);
            border-color: var(--primary-dark);
        }

        .table th {
            font-weight: 600;
            color: var(--secondary-color);
            border-top: none;
        }

        .badge {
            font-weight: 500;
            padding: 0.5em 0.75em;
        }

        .dropdown-menu {
            border: none;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            border-radius: 0.5rem;
        }

        .user-dropdown {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            cursor: pointer;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
        }

        .notification-badge {
            position: relative;
        }

        .notification-badge .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            font-size: 0.65rem;
        }

        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                transition: transform 0.3s ease;
            }

            .sidebar.show {
                transform: translateX(0);
            }

            .main-content {
                margin-left: 0;
            }
        }

        /* Sidebar Toggle Animation & States */
        .sidebar,
        .main-content {
            transition: all 0.3s ease;
        }

        body.sidebar-closed .sidebar {
            transform: translateX(-100%);
        }

        body.sidebar-closed .main-content {
            margin-left: 0;
        }
    </style>
</head>

<body>
    <!-- Sidebar -->
    <aside class="sidebar">
        <a href="<?= session()->get('role') === 'admin' ? '/admin/dashboard' : '/customer/dashboard' ?>"
            class="sidebar-brand flex-column text-center py-3">
            <div class="position-relative mb-3 mx-auto"
                style="width: 120px; height: 120px; background: white; border-radius: 50%; padding: 8px; box-shadow: 0 4px 15px rgba(0,0,0,0.2);">
                <img src="/images/logo.png" alt="Mas Dimas" class="img-fluid"
                    style="width: 100%; height: 100%; object-fit: contain;">
            </div>
            <div class="brand-text">
                <span class="d-block text-white"
                    style="font-size: 1.1rem; font-weight: 700; letter-spacing: 0.5px; text-shadow: 0 2px 4px rgba(0,0,0,0.1);">MAS
                    DIMAS</span>
                <span class="d-block text-white-50" style="font-size: 0.75rem; letter-spacing: 2px;">SOLUTIONS</span>
            </div>
        </a>

        <ul class="sidebar-menu">
            <?php if (session()->get('role') === 'admin'): ?>
                <li>
                    <a href="/admin/dashboard" class="<?= uri_string() === 'admin/dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/requests" class="<?= str_starts_with(uri_string(), 'admin/request') ? 'active' : '' ?>">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Permintaan</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/services" class="<?= str_starts_with(uri_string(), 'admin/service') ? 'active' : '' ?>">
                        <i class="bi bi-gear"></i>
                        <span>Kelola Layanan</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/customers" class="<?= uri_string() === 'admin/customers' ? 'active' : '' ?>">
                        <i class="bi bi-people"></i>
                        <span>Pelanggan</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/notifications" class="<?= uri_string() === 'admin/notifications' ? 'active' : '' ?>">
                        <i class="bi bi-bell"></i>
                        <span>Notifikasi</span>
                    </a>
                </li>
                <li>
                    <a href="/admin/payment-settings"
                        class="<?= uri_string() === 'admin/payment-settings' ? 'active' : '' ?>">
                        <i class="bi bi-credit-card"></i>
                        <span>Pengaturan Bayar</span>
                    </a>
                </li>
            <?php else: ?>
                <li>
                    <a href="/customer/dashboard" class="<?= uri_string() === 'customer/dashboard' ? 'active' : '' ?>">
                        <i class="bi bi-speedometer2"></i>
                        <span>Dashboard</span>
                    </a>
                </li>
                <li>
                    <a href="/customer/services"
                        class="<?= str_starts_with(uri_string(), 'customer/service') ? 'active' : '' ?>">
                        <i class="bi bi-grid-3x3-gap"></i>
                        <span>Layanan</span>
                    </a>
                </li>
                <li>
                    <a href="/customer/my-requests"
                        class="<?= str_starts_with(uri_string(), 'customer/my-request') || str_starts_with(uri_string(), 'customer/request') ? 'active' : '' ?>">
                        <i class="bi bi-file-earmark-text"></i>
                        <span>Permintaan Saya</span>
                    </a>
                </li>
                <li>
                    <a href="/customer/notifications"
                        class="<?= uri_string() === 'customer/notifications' ? 'active' : '' ?>">
                        <i class="bi bi-bell"></i>
                        <span>Notifikasi</span>
                    </a>
                </li>
            <?php endif; ?>
        </ul>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <!-- Top Navbar -->
        <nav class="top-navbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn border-0 p-0" id="sidebarToggle">
                    <i class="bi bi-list fs-3 text-primary"></i>
                </button>
                <h4 class="mb-0"><?= $title ?? 'Dashboard' ?></h4>
            </div>

            <div class="d-flex align-items-center gap-3">
                <a href="<?= session()->get('role') === 'admin' ? '/admin/notifications' : '/customer/notifications' ?>"
                    class="notification-badge text-dark">
                    <i class="bi bi-bell fs-5"></i>
                    <?php if (isset($unread_notif) && $unread_notif > 0): ?>
                        <span class="badge bg-danger"><?= $unread_notif ?></span>
                    <?php endif; ?>
                </a>

                <div class="dropdown">
                    <div class="user-dropdown" data-bs-toggle="dropdown">
                        <div class="user-avatar">
                            <?= strtoupper(substr(session()->get('user_name'), 0, 1)) ?>
                        </div>
                        <div>
                            <div class="fw-semibold"><?= session()->get('user_name') ?></div>
                            <small class="text-muted"><?= ucfirst(session()->get('role')) ?></small>
                        </div>
                        <i class="bi bi-chevron-down"></i>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li><a class="dropdown-item text-danger" href="/logout"><i
                                    class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                    </ul>
                </div>
            </div>
        </nav>

        <!-- Page Content -->
        <div class="page-content">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i>
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <?= session()->getFlashdata('error') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('errors')): ?>
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-circle me-2"></i>
                    <ul class="mb-0">
                        <?php foreach (session()->getFlashdata('errors') as $error): ?>
                            <li><?= $error ?></li>
                        <?php endforeach; ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <?= $this->renderSection('content') ?>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?= $this->renderSection('scripts') ?>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const sidebarToggle = document.getElementById('sidebarToggle');
            const sidebar = document.querySelector('.sidebar');

            if (sidebarToggle) {
                sidebarToggle.addEventListener('click', function (e) {
                    e.preventDefault();
                    if (window.innerWidth >= 768) {
                        document.body.classList.toggle('sidebar-closed');
                    } else {
                        sidebar.classList.toggle('show');
                    }
                });
            }

            // Close sidebar when clicking outside on mobile
            document.addEventListener('click', function (e) {
                if (window.innerWidth < 768 &&
                    sidebar.classList.contains('show') &&
                    !sidebar.contains(e.target) &&
                    !sidebarToggle.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            });
        });
    </script>
</body>

</html>