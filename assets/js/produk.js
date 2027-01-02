if ($('#form-produk').length) {
  $('#kategori_id').select2({width: '100%'});
  $('#produk_deskripsi').summernote({height: 200,
    toolbar: [['style', ['bold', 'italic', 'underline']], ['para', ['ul', 'ol']]]});

  const input = document.getElementById('produk_gambar');
  const gambar = document.getElementById('gambar-crop');
  const modalEl = document.getElementById('modal-crop');
  const modal = new bootstrap.Modal(modalEl);
  let cropper, terpotong = false;

  input.addEventListener('change', () => {
    const file = input.files[0];
    if (!file || !['image/jpeg', 'image/png'].includes(file.type)) return; // ditolak server
    terpotong = false;
    gambar.src = URL.createObjectURL(file);
    modal.show();
  });
  modalEl.addEventListener('shown.bs.modal', () => cropper = new Cropper(gambar, {aspectRatio: 1, viewMode: 1}));
  modalEl.addEventListener('hidden.bs.modal', () => { cropper.destroy(); if (!terpotong) input.value = ''; });
  document.getElementById('btn-potong').addEventListener('click', () => {
    cropper.getCroppedCanvas({width: 600, height: 600, fillColor: '#fff'}).toBlob(blob => {
      const dt = new DataTransfer();
      dt.items.add(new File([blob], 'produk.jpg', {type: 'image/jpeg'}));
      input.files = dt.files;
      document.getElementById('preview').src = URL.createObjectURL(blob);
      terpotong = true;
      modal.hide();
    }, 'image/jpeg', 0.9);
  });

  $.validator.addMethod('alnum', function (v, el) {
    return this.optional(el) || /^[a-z0-9]+$/i.test(v);
  }, 'Hanya huruf dan angka.');
  $.extend($.validator.messages, {required: 'Wajib diisi.', digits: 'Harus bilangan bulat.',
    min: $.validator.format('Minimal {0}.'), minlength: $.validator.format('Minimal {0} karakter.'),
    maxlength: $.validator.format('Maksimal {0} karakter.')});
  $('#form-produk').validate({
    ignore: '.note-editor *',
    rules: {
      produk_kode: {required: true, alnum: true, maxlength: 10},
      produk_name: {required: true, minlength: 3, maxlength: 100},
      kategori_id: {required: true},
      produk_harga: {required: true, digits: true, min: 1},
      produk_stok: {required: true, digits: true, min: 0},
      produk_kondisi: {required: true},
      produk_status: {required: true},
      produk_deskripsi: {maxlength: 5000}
    },
    errorClass: 'text-danger d-block',
    errorPlacement: (error, el) => error.appendTo(el.closest('.mb-3'))
  });
}