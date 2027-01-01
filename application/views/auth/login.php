<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Login Toko Buku</title>
    <link rel="stylesheet" href="<?= base_url('assets/css/adminlte.min.css') ?>">
</head>
<body class="bg-body-tertiary">
<div class="container mt-5" style="max-width:400px">
    <h3 class="text-center">Login Toko Buku</h3>
    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
    <?php endif; ?>
    <?= validation_errors('<div class="alert alert-danger">', '</div>') ?>
    <?= form_open('auth') ?>
        <input type="text" name="email" class="form-control mb-2" placeholder="Email">
        <input type="password" name="password" class="form-control mb-2" placeholder="Password">
        <button class="btn btn-primary w-100">Login</button>
    <?= form_close() ?>
</div>
</body>
</html>