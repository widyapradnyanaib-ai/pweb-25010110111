<?php
class Produk extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('auth');
        $this->load->model('ProdukModel');
    }
    public function index() { $this->tampil('produk/index', array('produk' => $this->ProdukModel->get_all())); }
    public function detail($id = 0) { $this->tampil('produk/detail', array('p' => $this->cari($id))); }
    public function create() { $this->form(); }
    public function edit($id = 0) { $this->form($this->cari($id)); }

    public function delete($id = 0) {
        if ($this->input->method() !== 'post') show_404();
        $p = $this->cari($id);
        $this->ProdukModel->delete($id);
        $this->hapus_file($p->produk_gambar);
        $this->session->set_flashdata('sukses', 'Produk berhasil dihapus.');
        redirect('produk');
    }

    private function form($p = NULL) {
        val_message_id();
        $kategori = $this->ProdukModel->kategori();
        $ids = implode(',', array_column($kategori, 'kategori_id'));
        $kode = 'trim|required|alpha_numeric|max_length[10]';
        if (!$p || strtolower(trim((string) $this->input->post('produk_kode'))) !== strtolower($p->produk_kode)) {
            $kode .= '|is_unique[produk.produk_kode]';
        }
        $rules = array(
            'produk_kode'      => array('Kode', $kode),
            'produk_name'      => array('Nama', 'trim|required|min_length[3]|max_length[100]'),
            'kategori_id'      => array('Kategori', "required|in_list[$ids]"),
            'produk_harga'     => array('Harga', 'required|integer|greater_than[0]'),
            'produk_stok'      => array('Stok', 'required|integer|greater_than_equal_to[0]'),
            'produk_kondisi'   => array('Kondisi', 'required|in_list[baru,bekas]'),
            'produk_deskripsi' => array('Deskripsi', 'max_length[5000]'),
            'produk_status'    => array('Status', 'required|in_list[0,1]')
        );
        foreach ($rules as $field => $r) $this->form_validation->set_rules($field, $r[0], $r[1]);

        $error = '';
        if ($this->form_validation->run()) {
            $data = array();
            foreach (array_keys($rules) as $field) $data[$field] = $this->input->post($field);

            if (!empty($_FILES['produk_gambar']['name'])) {
                $this->load->library('upload', array(
                    'upload_path' => FCPATH . 'assets/img/produk/',
                    'allowed_types' => 'jpg|jpeg|png', 'max_size' => 2048, 'encrypt_name' => TRUE));
                if ($this->upload->do_upload('produk_gambar')) {
    $data['produk_gambar'] = $this->upload->data('file_name');
} else {
    $error = $this->upload->display_errors('', '');
}
            }
            if ($error === '') {
                if ($p) {
                    $this->ProdukModel->update($p->produk_id, $data);
                    if (isset($data['produk_gambar'])) $this->hapus_file($p->produk_gambar);
                } else {
                    $this->ProdukModel->insert($data);
                }
                $this->session->set_flashdata('sukses', 'Produk berhasil disimpan.');
                redirect('produk');
            }
        }
        $this->tampil('produk/form', array('p' => $p, 'kategori' => $kategori, 'error' => $error));
    }
    private function cari($id) {
        $p = $this->ProdukModel->find($id);
        if (!$p) show_404();
        return $p;
    }
    private function hapus_file($nama) {
        $file = FCPATH . 'assets/img/produk/' . $nama;
        if ($nama && is_file($file)) unlink($file);
    }
    private function tampil($view, $data) {
        $this->load->view('layout/header');
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }
}