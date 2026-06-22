<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Katalog_model extends CI_Model {

    public function get_all($filter = []) {
        $this->db->select('k.*, COALESCE(SUM(s.jumlah), 0) as total_stok')
            ->from('katalog k')
            ->join('stok s', 's.id_katalog = k.id_katalog', 'left')
            ->group_by('k.id_katalog');

        if (!empty($filter['kategori'])) {
            $this->db->where('k.kategori', $filter['kategori']);
        }
        if (!empty($filter['search'])) {
            $this->db->like('k.nama_produk', $filter['search']);
        }
        if (!empty($filter['status'])) {
            $this->db->where('k.status', $filter['status']);
        }
        return $this->db->get()->result();
    }

    public function get_aktif($filter = []) {
        $filter['status'] = 'aktif';
        return $this->get_all($filter);
    }

    public function get_by_id($id) {
        return $this->db->select('k.*, COALESCE(SUM(s.jumlah), 0) as total_stok')
            ->from('katalog k')
            ->join('stok s', 's.id_katalog = k.id_katalog', 'left')
            ->where('k.id_katalog', $id)
            ->group_by('k.id_katalog')
            ->get()->row();
    }

    public function create($data) {
        $this->db->insert('katalog', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id_katalog', $id)->update('katalog', $data);
    }

    public function delete($id) {
        return $this->db->delete('katalog', ['id_katalog' => $id]);
    }

    public function get_kategori_list() {
        return $this->db->select('kategori')->distinct()
            ->where('status', 'aktif')
            ->get('katalog')->result();
    }

    public function total() {
        return $this->db->count_all_results('katalog');
    }
}
