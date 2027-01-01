
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Penjualan Buku</title>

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
</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">
<div class="app-wrapper">

    <nav class="app-header navbar navbar-expand bg-body">
        <div class="container-fluid">
            <a class="nav-link" data-lte-toggle="sidebar" href="#">
                <i class="bi bi-list"></i>
            </a>
        </div>
    </nav>

    <aside class="app-sidebar bg-body-secondary shadow"
           data-bs-theme="dark">

        <div class="sidebar-brand">
            <span class="brand-text">Toko Buku</span>
        </div>

        <div class="sidebar-wrapper">
            <ul class="nav sidebar-menu flex-column"></ul>
            <li class="nav-item"><a class="nav-link" href="<?= site_url('kategori') ?>"><i class="nav-icon bi bi-tags"></i><p>Kategori</p></a></li>
        </div>

        <div class="ms-auto d-flex align-items-center gap-2">
            <span><?= html_escape($this->session->userdata('user_name')) ?></span>
            <a href="<?= site_url('auth/logout') ?>" class="btn btn-sm btn-outline-danger">Logout</a>
        </div>

    </aside>

    <main class="app-main">
        <div class="app-content pt-3">
            <div class="container-fluid">
