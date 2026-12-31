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

</body>
</html>

