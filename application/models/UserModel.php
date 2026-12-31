<?php
class UserModel extends CI_Model {
    public function get_by_email($email) {
        return $this->db->get_where('users', array('user_email' => $email))->row();
    }
}