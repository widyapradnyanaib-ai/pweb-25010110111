var flash = document.getElementById('flash').dataset;

// DataTables: hanya di halaman yang punya tabel #tabel-data
if (document.querySelector('#tabel-data')) {
    new DataTable('#tabel-data', {
        language: { url: flash.assets + 'js/dataTables.id.json' },
        columnDefs: [{ targets: 'tanpa-urut', orderable: false }]
    });
}

// Notifikasi sukses setelah tambah/ubah/hapus
if (flash.success) {
    Swal.fire({
        icon: 'success',
        title: 'Berhasil',
        text: flash.success,
        timer: 2000,
        showConfirmButton: false
    });
}

// Konfirmasi hapus
document.addEventListener('submit', function (e) {
    var form = e.target.closest('.form-hapus');
    if (!form) return;

    e.preventDefault();
    Swal.fire({
        icon: 'warning',
        title: 'Hapus?',
        text: 'Pacuk kek mau dihapus ne?.',
        showCancelButton: true,
        confirmButtonText: 'Aok hapus wahh',
        cancelButtonText: 'Nbwww',
        confirmButtonColor: '#dc3545'
    }).then(function (hasil) {
        if (hasil.isConfirmed) {
            form.submit();
        }
    });
});

// Validasi di browser
$('#form-mahasiswa').validate({
    ignore: ':hidden, .note-editor *',
    errorElement: 'div',
    errorClass: 'invalid-feedback',
    highlight: function (el) { $(el).addClass('is-invalid'); },
    unhighlight: function (el) { $(el).removeClass('is-invalid'); },
    errorPlacement: function (error, el) {
        // Pesan ditaruh di akhir kelompok, supaya pas untuk Select2 dan radio
        el.closest('.mb-3').append(error);
    }
});

// Foto profil: pilih, potong, lalu tampilkan preview
var inputFoto = document.getElementById('mahasiswa_foto');

if (inputFoto) {
    var modalCrop = new bootstrap.Modal('#modal-crop');
    var gambar = document.getElementById('crop-gambar');
    var fotoDipakai = new DataTransfer(); // hasil potong terakhir
    var cropper = null;

    var tolakFoto = function (pesan) {
        inputFoto.files = fotoDipakai.files;
        Swal.fire({ icon: 'error', title: 'Foto ditolak', text: pesan });
    };

    // 1. File dipilih: periksa, lalu muat gambarnya
    inputFoto.addEventListener('change', function () {
        var file = inputFoto.files[0];
        if (!file) {
            inputFoto.files = fotoDipakai.files;
            return;
        }

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            return tolakFoto('Gunakan file JPG atau PNG.');
        }
        if (file.size > 10 * 1024 * 1024) {
            return tolakFoto('Ukuran file maksimal 10 MB.');
        }

        gambar.onload = function () { modalCrop.show(); };
        gambar.onerror = function () { tolakFoto('File rusak atau bukan gambar.'); };
        gambar.src = URL.createObjectURL(file);
    });

    // 2. Jendela terbuka: pasang Cropper. Jendela tertutup: lepas lagi
    $('#modal-crop').on('shown.bs.modal', function () {
        cropper = new Cropper(gambar, {
            aspectRatio: 1,
            viewMode: 1,
            autoCropArea: 1,
            dragMode: 'move',
            preview: '.crop-preview'
        });
    }).on('hidden.bs.modal', function () {
        cropper.destroy();
        inputFoto.files = fotoDipakai.files; // kalau batal, kembali ke pilihan sebelumnya
    });

    $('#crop-putar').on('click', function () { cropper.rotate(90); });
    $('#crop-besar').on('click', function () { cropper.zoom(0.1); });
    $('#crop-kecil').on('click', function () { cropper.zoom(-0.1); });

    // 3. Pakai hasil potong: jadikan file JPG 400 x 400, masukkan ke input file
    $('#crop-pakai').on('click', function () {
        var kanvas = cropper.getCroppedCanvas({ width: 400, height: 400, fillColor: '#fff' });

        kanvas.toBlob(function (blob) {
            fotoDipakai = new DataTransfer();
            fotoDipakai.items.add(new File([blob], 'foto.jpg', { type: 'image/jpeg' }));

            document.getElementById('foto-preview').src = URL.createObjectURL(blob);
            modalCrop.hide();
        }, 'image/jpeg', 0.9);
    });
}

// Summernote: editor teks untuk profil (cocok juga untuk isi berita)
// $(function) = tunggu halaman siap, karena Summernote memakai tooltip Bootstrap
$(function () {
    $('.editor').summernote({
        lang: 'id-ID',
        height: 180,
        dialogsInBody: true,
        toolbar: [
            ['gaya', ['style']],
            ['huruf', ['bold', 'italic', 'underline', 'clear']],
            ['paragraf', ['ul', 'ol']],
            ['sisip', ['link']],
            ['lihat', ['codeview']]
        ],
        callbacks: {
            // Gambar yang di-drag ke editor ditolak, supaya tidak memenuhi database
            onImageUpload: function () {
                Swal.fire({ icon: 'info', title: 'Editor ini hanya untuk teks' });
            }
        }
    });
});

// Select2: dropdown dengan kotak pencarian
$('.pilih-cari').select2({
    theme: 'bootstrap-5',
    width: '100%',
    language: 'id'
}).on('change', function () {
    $(this).valid(); // hapus pesan merah begitu dipilih
});