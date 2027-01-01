<?php
class Kategori extends CI_Controller {
    public function __construct() {
        parent::__construct();
        if (!$this->session->userdata('user_id')) redirect('auth');
        $this->load->model('KategoriModel');
    }
    public function index() {
        $this->tampil('kategori/index', array('kategori' => $this->KategoriModel->get_all()));
    }
    public function create() { $this->form(); }
    public function edit($id = 0) {
        $k = $this->KategoriModel->find($id);
        if (!$k) show_404();
        $this->form($k);
    }
    private function form($k = NULL) {
        val_message_id();
        $rule = 'trim|required|min_length[3]|max_length[50]';
        $nama = trim((string) $this->input->post('kategori_name'));
        if (!$k || strtolower($nama) !== strtolower($k->kategori_name)) {
            $rule .= '|is_unique[kategori.kategori_name]';
        }
        $this->form_validation->set_rules('kategori_name', 'Nama', $rule);
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'trim|max_length[255]');

        if ($this->form_validation->run()) {
            $data = array(
                'kategori_name'       => $this->input->post('kategori_name'),
                'kategori_keterangan' => $this->input->post('kategori_keterangan')
            );
            if ($k) $this->KategoriModel->update($k->kategori_id, $data);
            else    $this->KategoriModel->insert($data);
            $this->session->set_flashdata('sukses', 'Kategori berhasil disimpan.');
            redirect('kategori');
        }
        $this->tampil('kategori/form', array('k' => $k));
    }
    public function delete($id = 0) {
        if ($this->input->method() !== 'post' || !$this->KategoriModel->find($id)) show_404();
        $jumlah = $this->KategoriModel->jumlah_produk($id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', "Kategori masih dipakai $jumlah produk.");
        } else {
            $this->KategoriModel->delete($id);
            $this->session->set_flashdata('sukses', 'Kategori berhasil dihapus.');
        }
        redirect('kategori');
    }
    private function tampil($view, $data) {
        $this->load->view('layout/header');
        $this->load->view($view, $data);
        $this->load->view('layout/footer');
    }
}