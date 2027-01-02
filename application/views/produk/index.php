<h3>Produk Buku</h3>
<a href="<?= site_url('produk/create') ?>" class="btn btn-primary mb-3">Tambah</a>
<table class="table table-bordered datatable">
<thead><tr><th>No</th><th>Gambar</th><th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
<tbody>
<?php foreach ($produk as $i => $p): ?>
<tr>
    <td><?= $i + 1 ?></td>
    <td><img src="<?= html_escape(gambar_url($p->produk_gambar)) ?>" width="50"></td>
    <td><?= html_escape($p->produk_kode) ?></td>
    <td><?= html_escape($p->produk_name) ?></td>
    <td><?= html_escape($p->kategori_name) ?></td>
    <td><?= rupiah($p->produk_harga) ?></td>
    <td><?= (int) $p->produk_stok ?></td>
    <td><span class="badge <?= $p->produk_status ? 'text-bg-success' : 'text-bg-secondary' ?>"><?= $p->produk_status ? 'Dijual' : 'Tidak dijual' ?></span></td>
    <td>
        <a href="<?= site_url('produk/detail/'.$p->produk_id) ?>" class="btn btn-sm btn-info">Detail</a>
        <a href="<?= site_url('produk/edit/'.$p->produk_id) ?>" class="btn btn-sm btn-warning">Ubah</a>
        <?= form_open('produk/delete/'.$p->produk_id, array('class' => 'form-hapus d-inline')) ?>
            <button class="btn btn-sm btn-danger">Hapus</button>
        <?= form_close() ?>
    </td>
</tr>
<?php endforeach; ?>
</tbody>
</table>