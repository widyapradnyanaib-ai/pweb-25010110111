<h3><?= html_escape($p->produk_name) ?></h3>
<img src="<?= html_escape(gambar_url($p->produk_gambar)) ?>" class="img-fluid mb-3" style="max-width:400px">
<table class="table">
<?php foreach (array(
    'ID' => $p->produk_id, 'Kode' => $p->produk_kode, 'Kategori' => $p->kategori_name,
    'Harga' => rupiah($p->produk_harga), 'Stok' => $p->produk_stok, 'Kondisi' => ucfirst($p->produk_kondisi),
    'Status' => $p->produk_status ? 'Dijual' : 'Tidak dijual',
    'File gambar' => $p->produk_gambar, 'Dibuat' => $p->created_at) as $label => $nilai): ?>
    <tr><th><?= $label ?></th><td><?= html_escape($nilai) ?></td></tr>
<?php endforeach; ?>
</table>
<h5>Deskripsi</h5>
<div><?= $p->produk_deskripsi ?></div>
<a href="<?= site_url('produk') ?>" class="btn btn-secondary">Kembali</a>