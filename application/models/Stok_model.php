<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stok_model extends CI_Model {

    public function get_by_katalog($id_katalog) {
        return $this->db->get_where('stok', ['id_katalog' => $id_katalog])->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where('stok', ['id_stok' => $id])->row();
    }

    public function get_stok_ukuran($id_katalog, $ukuran) {
        return $this->db->get_where('stok', [
            'id_katalog' => $id_katalog,
            'ukuran'     => $ukuran
        ])->row();
    }

    public function create($data) {
        $this->db->insert('stok', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data) {
        return $this->db->where('id_stok', $id)->update('stok', $data);
    }

    public function kurangi($id_katalog, $ukuran, $jumlah) {
        $stok = $this->get_stok_ukuran($id_katalog, $ukuran);
        if ($stok && $stok->jumlah >= $jumlah) {
            $this->db->set('jumlah', 'jumlah - ' . (int)$jumlah, FALSE)
                ->where('id_stok', $stok->id_stok)
                ->update('stok');
            return TRUE;
        }
        return FALSE;
    }

    public function tambah($id_katalog, $ukuran, $jumlah) {
        $stok = $this->get_stok_ukuran($id_katalog, $ukuran);
        if ($stok) {
            $this->db->set('jumlah', 'jumlah + ' . (int)$jumlah, FALSE)
                ->where('id_stok', $stok->id_stok)
                ->update('stok');
        } else {
            $this->create(['id_katalog' => $id_katalog, 'ukuran' => $ukuran, 'jumlah' => $jumlah]);
        }
    }

    public function delete($id) {
        return $this->db->delete('stok', ['id_stok' => $id]);
    }

    public function get_all_with_katalog() {
        return $this->db->select('s.*, k.nama_produk, k.kategori')
            ->from('stok s')
            ->join('katalog k', 'k.id_katalog = s.id_katalog')
            ->order_by('k.nama_produk', 'ASC')
            ->get()->result();
    }
}
