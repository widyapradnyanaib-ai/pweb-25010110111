
<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">
                <?= $p ? 'Ubah Produk' : 'Tambah Produk' ?>
            </h3>
            <p class="text-muted">
                Lengkapi informasi buku yang akan disimpan.
            </p>
        </div>
        <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <?php if (validation_errors()): ?>
        <div class="alert alert-danger">
            <?= validation_errors() ?>
        </div>
    <?php endif; ?>

    <?php if (!empty($error)): ?>
        <div class="alert alert-danger">
            <?= html_escape($error) ?>
        </div>
    <?php endif; ?>

    <?= form_open_multipart(uri_string(), array('id' => 'form-produk')) ?>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Informasi Produk</h5>
        </div>

        <div class="card-body">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kode Produk</label>
                    <input type="text"
                           name="produk_kode"
                           class="form-control"
                           placeholder="Contoh: BK001"
                           value="<?= html_escape(set_value('produk_kode', $p ? $p->produk_kode : '')) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Nama Buku</label>
                    <input type="text"
                           name="produk_name"
                           class="form-control"
                           placeholder="Masukkan nama buku"
                           value="<?= html_escape(set_value('produk_name', $p ? $p->produk_name : '')) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Harga (Rp)</label>
                    <input type="number"
                           name="produk_harga"
                           class="form-control"
                           min="1"
                           value="<?= html_escape(set_value('produk_harga', $p ? $p->produk_harga : '')) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Stok</label>
                    <input type="number"
                           name="produk_stok"
                           class="form-control"
                           min="0"
                           value="<?= html_escape(set_value('produk_stok', $p ? $p->produk_stok : '')) ?>">
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Kategori Buku</label>
                    <?php $pilih = set_value('kategori_id', $p ? $p->kategori_id : ''); ?>

                    <select name="kategori_id" id="kategori_id" class="form-select">
                        <option value="">Pilih kategori</option>

                        <?php foreach ($kategori as $k): ?>
                            <option value="<?= $k->kategori_id ?>"
                                <?= $pilih == $k->kategori_id ? 'selected' : '' ?>>
                                <?= html_escape($k->kategori_name) ?>
                            </option>
                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label d-block">Kondisi Buku</label>

                    <?php $kondisi = set_value('produk_kondisi', $p ? $p->produk_kondisi : 'baru'); ?>

                    <div class="btn-group">
                        <input type="radio"
                               class="btn-check"
                               name="produk_kondisi"
                               id="baru"
                               value="baru"
                               <?= $kondisi === 'baru' ? 'checked' : '' ?>>

                        <label class="btn btn-outline-primary" for="baru">
                            Baru
                        </label>

                        <input type="radio"
                               class="btn-check"
                               name="produk_kondisi"
                               id="bekas"
                               value="bekas"
                               <?= $kondisi === 'bekas' ? 'checked' : '' ?>>

                        <label class="btn btn-outline-primary" for="bekas">
                            Bekas
                        </label>
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Deskripsi Buku</label>

                    <textarea name="produk_deskripsi"
                              id="produk_deskripsi"
                              class="form-control"
                              rows="4"><?= html_escape(set_value('produk_deskripsi', $p ? $p->produk_deskripsi : '')) ?></textarea>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Status Produk</label>

                    <?php $status = set_value('produk_status', $p ? $p->produk_status : 1); ?>

                    <div class="form-check form-switch">
                        <input type="hidden" name="produk_status" value="0">

                        <input type="checkbox"
                               class="form-check-input"
                               name="produk_status"
                               value="1"
                               <?= $status == 1 ? 'checked' : '' ?>>

                        <label class="form-check-label">
                            Produk Dijual
                        </label>
                    </div>
                </div>

                <div class="col-12 mb-3">
                    <label class="form-label">Foto Sampul Buku</label>

                    <input type="file"
                           name="produk_gambar"
                           id="produk_gambar"
                           class="form-control"
                           accept="image/jpeg,image/png">

                    <small class="text-muted">
                        Format JPG atau PNG. Ukuran maksimal 2 MB.
                    </small>

                    <div class="mt-3">
                        <p class="fw-semibold mb-2">Preview Gambar:</p>

                        <img id="preview"
                             src="<?= html_escape(gambar_url($p ? $p->produk_gambar : NULL)) ?>"
                             alt="Preview sampul buku"
                             style="width:160px;height:200px;object-fit:cover;border:1px solid #ddd;border-radius:8px;padding:4px;">
                    </div>
                </div>

            </div>
        </div>

        <div class="card-footer d-flex justify-content-end gap-2">
            <a href="<?= site_url('produk') ?>" class="btn btn-secondary">
                Batal
            </a>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-save me-1"></i>
                Simpan Produk
            </button>
        </div>
    </div>

    <?= form_close() ?>

</div>

<script>
document.getElementById('produk_gambar').addEventListener('change', function(event) {

    const file = event.target.files[0];

    if (!file) return;

    if (!['image/jpeg', 'image/png'].includes(file.type)) {
        alert('Format gambar harus JPG atau PNG.');
        this.value = '';
        return;
    }

    if (file.size > 2 * 1024 * 1024) {
        alert('Ukuran gambar maksimal 2 MB.');
        this.value = '';
        return;
    }

    const reader = new FileReader();

    reader.onload = function(e) {
        document.getElementById('preview').src = e.target.result;
    };

    reader.readAsDataURL(file);
});
</script>
