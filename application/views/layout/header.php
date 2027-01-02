
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Buku | Admin Dashboard</title>

    <?php foreach (array(
        'adminlte.min',
        'bootstrap-icons.min',
        'dataTables.bootstrap5.min',
        'select2.min',
        'summernote-bs5.min',
        'cropper.min'
    ) as $css): ?>
        <link rel="stylesheet"
              href="<?= base_url('assets/css/'.$css.'.css') ?>">
    <?php endforeach; ?>

    <style>
        :root {
            --sidebar-color: #202b3c;
            --sidebar-hover: #34445d;
            --accent-color: #4776e6;
        }

        body {
            font-family: Arial, sans-serif;
        }

        .app-sidebar {
            background: var(--sidebar-color) !important;
        }

        .sidebar-brand {
            height: 75px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-bottom: 1px solid rgba(255,255,255,.1);
        }

        .brand-text {
            color: white;
            font-size: 22px;
            font-weight: 700;
        }

        .sidebar-menu .nav-link {
            color: #cbd5e1;
            margin: 5px 12px;
            border-radius: 8px;
            padding: 12px 15px;
            transition: .2s;
        }

        .sidebar-menu .nav-link:hover,
        .sidebar-menu .nav-link.active {
            background: var(--sidebar-hover);
            color: white;
        }

        .sidebar-menu .nav-icon {
            margin-right: 8px;
        }

        .admin-profile {
            margin: 12px;
            padding: 14px 10px;
            border-top: 1px solid rgba(255,255,255,.15);
            color: white;
        }

        .admin-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--accent-color);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 18px;
            flex-shrink: 0;
        }

        .admin-name {
            font-size: 12px;
            color: #d1d5db;
            overflow-wrap: anywhere;
        }

        .app-header {
            border-bottom: 1px solid #e5e7eb;
        }

        .app-main {
            background: #f4f6f9;
        }

        .page-heading {
            font-weight: 700;
            color: #1e293b;
        }

        .content-card {
            background: white;
            border-radius: 12px;
            border: 1px solid #e8edf3;
            padding: 22px;
            box-shadow: 0 2px 10px rgba(0,0,0,.03);
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,.04);
        }

        .app-sidebar{
            display: flex;
            flex-direction: column;
        }

        .app-sidebar .sidebar-wrapper {
            flex: 1;
        }
        
    </style>
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    <!-- navbar bagian atas -->
    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <a class="nav-link" data-lte-toggle="sidebar" href="#">
                <i class="bi bi-list fs-4"></i>
            </a>

            <span class="ms-auto text-secondary small">
                <i class="bi bi-shop me-1"></i>
                Toko Buku - Ida Bagus Widya Pradnyana
            </span>
        </div>
    </nav>

    <!-- SIDEBAR -->
    <aside class="app-sidebar shadow" data-bs-theme="dark">

        <div class="sidebar-brand">
            <span class="brand-text">
                <i class="bi bi-book-half me-2"></i>
                Toko Buku
            </span>
        </div>

        <div class="sidebar-wrapper">

            <ul class="nav sidebar-menu flex-column">

                <li class="nav-item">
                    <a href="<?= site_url('kategori') ?>"
                       class="nav-link <?= uri_string() == 'kategori' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-tags"></i>
                        <p>Kategori</p>
                    </a>
                </li>

                <li class="nav-item">
                    <a href="<?= site_url('produk') ?>"
                       class="nav-link <?= uri_string() == 'produk' ? 'active' : '' ?>">
                        <i class="nav-icon bi bi-book"></i>
                        <p>Produk Buku</p>
                    </a>
                </li>

            </ul>

        </div>

        <!-- profil Ida bagus widya Pradnyana -->
        <div class="admin-profile mt-auto">

            <div class="d-flex align-items-center gap-2">

                <div class="admin-avatar">
                    <?= strtoupper(substr($this->session->userdata('user_name'), 0, 1)) ?>
                </div>

                <div class="flex-grow-1">
                    <div class="fw-bold small">Administrator</div>

                    <div class="admin-name">
                        <?= html_escape($this->session->userdata('user_name')) ?>
                    </div>
                </div>

            </div>

            <a href="<?= site_url('auth/logout') ?>"
               class="btn btn-outline-danger btn-sm w-100 mt-3">
                <i class="bi bi-box-arrow-right me-1"></i>
                Logout
            </a>

        </div>

    </aside>

    <!-- KONTEN UTAMA -->
    <main class="app-main">
        <div class="app-content pt-4 pb-4">
            <div class="container-fluid">
