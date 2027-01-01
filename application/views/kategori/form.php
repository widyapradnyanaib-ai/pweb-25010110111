<h3><?=  $k ? 'Ubah' : 'Tambah' ?> Kategori</h3>
<?=  validation_errors('<div class="alert alert-danger">', '</div>') ?>
<?=  form_open(uri_string(), array('id' => 'form-kategori')) ?>
    <label>Nama</label>
    <input type="text" name="kategori_name" class="form-control mb-2" value="<?=  set_value('kategori_name', $k ? $k->kategori_name : '') ?>">
    <label>Keterangan</label>
    <input type="text" name="kategori_keterangan" class="form-control mb-2" value="<?=  set_value('kategori_keterangan', $k ? $k->kategori_keterangan : '') ?>">
    <button class="btn btn-primary">Simpan</button>
    <a href="<?= site_url('kategori') ?>" class="btn btn-secondary">Batal</a>
<?=  form_close() ?>

