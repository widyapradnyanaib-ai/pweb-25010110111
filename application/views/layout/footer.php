            </div>
        </div>
    </main>
</div>

<?php foreach (array(
    'jquery.min',
    'bootstrap.bundle.min',
    'adminlte.min',
    'dataTables.min',
    'dataTables.bootstrap5.min',
    'sweetalert2.all.min',
    'jquery.validate.min',
    'select2.min',
    'summernote-bs5.min',
    'cropper.min'
)as $js): ?>
    <script src="<?= base_url('assets/js/'.$js.'js') ?>"></script>
<?php endforeach; ?>

<?php foreach (array(
    'sukses' => 'success',
    'error' => 'error'
) as $key => $icon): ?>
    <?php if ($this->session->flashdata($key)): ?>
        <script>
            Swal.fire({
                icon: '<?= $icon ?>',
                text: <?= json_encode($this->session->flashdata($key)) ?>
            });
        </script>
    <?php endif; ?>
<?php endforeach; ?>

<script>
$('.datatable').DataTable();
$(document).on('submit', '.form-hapus', function (e) {
    e.preventDefault();
    const form = this;
    Swal.fire({icon: 'warning', title: 'Hapus data ini?', showCancelButton: true,
               confirmButtonText: 'Hapus', cancelButtonText: 'Batal'})
        .then(r => { if (r.isConfirmed) form.submit(); });
});
$('#form-kategori').validate({
    rules: { kategori_name: {required: true, minlength: 3, maxlength: 50},
             kategori_keterangan: {maxlength: 255} },
    messages: { kategori_name: {required: 'Nama wajib diisi.', minlength: 'Nama minimal 3 karakter.', maxlength: 'Nama maksimal 50 karakter.'},
                kategori_keterangan: {maxlength: 'Keterangan maksimal 255 karakter.'} },
    errorClass: 'text-danger d-block'
});
</script>

<script src="<?= base_url('assets/js/produk.js') ?>"></script>
</body>
</html>

