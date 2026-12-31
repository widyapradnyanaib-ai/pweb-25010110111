<?php
function val_message_id()
{
    $CI =& get_instance(); //untuk mengambil objek
    $CI->form_validation->set_message(array(
        'required'              => '{field} wajib diisi.',
        'min_length'            => '{field} minimal {param} karakter.',
        'max_length'            => '{field} maksimal {param} karakter.',
        'is_unique'             => '{field} sudah dipakai.',
        'alpha_numeric'         => '{field} hanya boleh huruf dan angka.',
        'integer'               => '{field} harus bilangan bulat.',
        'greater_than'          => '{field} harus lebih dari {param}.',
        'greater_than_equal_to' => '{field} minimal {param}.',
        'in_list'               => 'Pilihan {field} tidak valid.'
    ));
}