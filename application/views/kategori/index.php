<h3>Kategori</h3>
<a href="<?= site_url('kategori/create') ?>" class="btn btn-primary mb-3">Tambah</a>
<table class="table table-bordered datatable">
    <thead><tr><th>No</th><th>Nama</th><th>Keterangan</th><th>Jumlah Produk</th><th>Aksi</th></tr></thead>
    <tbody>
    <?php foreach ($kategori as $i => $k): ?>
        <tr>
            <td><?= $i + 1 ?></td>
            <td><?= html_escape($k->kategori_name) ?></td>
            <td><?= html_escape($k->kategori_keterangan) ?></td>
            <td><?= $k->jumlah_produk ?></td>
            <td>
                <a href="<?= site_url('kategori/edit/'.$k->kategori_id) ?>" class="btn btn-sm btn-warning">Ubah</a>
                <?= form_open('kategori/delete/'.$k->kategori_id, array('class' => 'form-hapus d-inline')) ?>
                    <button class="btn btn-sm btn-danger">Hapus</button>
                <?= form_close() ?>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
</table>