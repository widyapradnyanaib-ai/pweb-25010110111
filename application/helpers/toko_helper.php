<?php
function gambar_url($nama = NULL)
{
    //Folder project
    if ($nama && is_file(FCPATH . 'assets/img/produk/' . $nama)) {
        return base_url('assets/img/produk/' . $nama);
    }
    return base_url('assets/img/default.png');
}

function rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}