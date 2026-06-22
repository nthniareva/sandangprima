<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class MasterData_model extends CI_Model {

    public function get_by_jenis($jenis) {
        return $this->db->get_where('master_data', ['jenis' => $jenis, 'status' => 'aktif'])->result();
    }

    public function get_all($jenis = null) {
        if ($jenis) {
            $this->db->where('jenis', $jenis);
        }
        return $this->db->get('master_data')->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('master_data', ['id_data' => $id])->row();
    }

    public function create($data) {
        $this->db->insert('master_data', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id_data', $id)->update('master_data', $data);
    }

    public function delete($id) {
        return $this->db->delete('master_data', ['id_data' => $id]);
    }
}
