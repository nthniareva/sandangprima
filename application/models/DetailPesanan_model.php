<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class DetailPesanan_model extends CI_Model {

    public function get_by_pesanan($id_pesanan) {
        return $this->db->select('dp.*, k.nama_produk, k.foto, k.bahan')
            ->from('detail_pesanan dp')
            ->join('katalog k', 'k.id_katalog = dp.id_katalog', 'left')
            ->where('dp.id_pesanan', $id_pesanan)
            ->get()->result();
    }

    public function create($data) {
        $this->db->insert('detail_pesanan', $data);
        return $this->db->insert_id();
    }

    public function create_batch($rows) {
        return $this->db->insert_batch('detail_pesanan', $rows);
    }

    public function delete_by_pesanan($id_pesanan) {
        return $this->db->delete('detail_pesanan', ['id_pesanan' => $id_pesanan]);
    }
}