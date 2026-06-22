<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_model extends CI_Model {

    public function get_by_user($id_user) {
        return $this->db->get_where('pelanggan', ['id_user' => $id_user])->row();
    }

    public function get_by_id($id) {
        return $this->db->get_where('pelanggan', ['id_pelanggan' => $id])->row();
    }

    public function get_all() {
        return $this->db->select('p.*, u.email, u.role')
            ->from('pelanggan p')
            ->join('users u', 'u.id_user = p.id_user')
            ->get()->result();
    }

    public function create($data) {
        $this->db->insert('pelanggan', $data);
        return $this->db->insert_id();
    }

    public function update($id_user, $data) {
        return $this->db->where('id_user', $id_user)->update('pelanggan', $data);
    }

    public function total() {
        return $this->db->count_all('pelanggan');
    }
}
