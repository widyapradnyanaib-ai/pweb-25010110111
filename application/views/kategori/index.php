
<?php $total_kategori = count($kategori); ?>

<!-- JUDUL HALAMAN -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">

    <div>
        <h2 class="page-heading mb-1">
            <i class="bi bi-tags me-2 text-primary"></i>
            Kategori Buku
        </h2>

        <p class="text-secondary mb-0">
            Kelola dan atur kategori buku pada toko Anda.
        </p>
    </div>

    <a href="<?= site_url('kategori/create') ?>"
       class="btn btn-primary px-3 py-2 mt-3 mt-md-0">

        <i class="bi bi-plus-circle me-1"></i>
        Tambah Kategori

    </a>

</div>


<!-- KARTU STATISTIK -->
<div class="row mb-4">

    <div class="col-md-4 col-sm-6 mb-3">

        <div class="card stat-card">

            <div class="card-body d-flex align-items-center">

                <div class="rounded-3 bg-primary bg-opacity-10
                            text-primary p-3 me-3">

                    <i class="bi bi-tags fs-3"></i>

                </div>

                <div>
                    <p class="text-secondary mb-1">
                        Total Kategori
                    </p>

                    <h3 class="fw-bold mb-0">
                        <?= $total_kategori ?>
                    </h3>
                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4 col-sm-6 mb-3">

        <div class="card stat-card">

            <div class="card-body d-flex align-items-center">

                <div class="rounded-3 bg-success bg-opacity-10
                            text-success p-3 me-3">

                    <i class="bi bi-book fs-3"></i>

                </div>

                <div>
                    <p class="text-secondary mb-1">
                        Total Produk
                    </p>

                    <h3 class="fw-bold mb-0">
                        <?= array_sum(array_map(
                            function($item) {
                                return (int) $item->jumlah_produk;
                            },
                            $kategori
                        )) ?>
                    </h3>
                </div>

            </div>

        </div>

    </div>

    <div class="col-md-4 col-sm-6 mb-3">

        <div class="card stat-card">

            <div class="card-body d-flex align-items-center">

                <div class="rounded-3 bg-warning bg-opacity-10
                            text-warning p-3 me-3">

                    <i class="bi bi-shop fs-3"></i>

                </div>

                <div>
                    <p class="text-secondary mb-1">
                        Status Toko
                    </p>

                    <h5 class="fw-bold mb-0 text-success">
                        Aktif
                    </h5>
                </div>

            </div>

        </div>

    </div>

</div>


<!-- TABEL KATEGORI -->
<div class="content-card">

    <div class="d-flex justify-content-between
                align-items-center mb-3">

        <div>
            <h5 class="fw-bold mb-1">
                Daftar Kategori
            </h5>

            <small class="text-secondary">
                Informasi kategori buku yang tersedia.
            </small>
        </div>

        <span class="badge bg-primary rounded-pill px-3 py-2">
            <?= $total_kategori ?> Kategori
        </span>

    </div>

    <div class="table-responsive">

        <table class="table table-hover table-bordered
                      align-middle datatable">

            <thead class="table-light">

                <tr>
                    <th width="60">No</th>
                    <th>Nama Kategori</th>
                    <th>Keterangan</th>
                    <th width="150">Jumlah Produk</th>
                    <th width="160">Aksi</th>
                </tr>

            </thead>

            <tbody>

            <?php foreach ($kategori as $i => $k): ?>

                <tr>

                    <td><?= $i + 1 ?></td>

                    <td>
                        <span class="fw-semibold">
                            <?= html_escape($k->kategori_name) ?>
                        </span>
                    </td>

                    <td>
                        <?= html_escape($k->kategori_keterangan) ?>
                    </td>

                    <td>
                        <span class="badge bg-info text-dark">
                            <?= (int) $k->jumlah_produk ?> Buku
                        </span>
                    </td>

                    <td>

                        <div class="d-flex gap-2">

                            <a href="<?= site_url('kategori/edit/'.$k->kategori_id) ?>"
                               class="btn btn-sm btn-warning">

                                <i class="bi bi-pencil-square"></i>
                                Ubah

                            </a>

                            <?= form_open(
                                'kategori/delete/'.$k->kategori_id,
                                array('class' => 'form-hapus d-inline')
                            ) ?>

                                <button type="submit"
                                        class="btn btn-sm btn-danger">

                                    <i class="bi bi-trash"></i>
                                    Hapus

                                </button>

                            <?= form_close() ?>

                        </div>

                    </td>

                </tr>

            <?php endforeach; ?>

            </tbody>

        </table>

    </div>

</div>
