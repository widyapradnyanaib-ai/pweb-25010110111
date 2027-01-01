<?php
class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('UserModel');
    }

    public function index()
    {
        if ($this->session->userdata('user_id')) {
            redirect('kategori');
        }

        val_message_id();
        $this->form_validation->set_rules('email', 'Email', 'required');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run()) {
            $user = $this->UserModel->get_by_email($this->input->post('email'));
            if ($user && password_verify($this->input->post('password'), $user->user_password)) {
                $this->session->sess_regenerate();
                $this->session->set_userdata(array('user_id' => $user->user_id, 'user_name' => $user->user_name));
                redirect('kategori');
            }
            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('auth');
        }
        $this->load->view('auth/login');
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
