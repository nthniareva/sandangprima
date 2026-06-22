<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produksi_model extends CI_Model
{

    public function get_all($filter = [])
    {
        $this->db->select('prod.*, ps.kode_pesanan, ps.jenis_pesanan, ps.tanggal_pesan, ps.tanggal_selesai_est,
                p.nama as nama_pelanggan, bp.nama as nama_bagian')
            ->from('produksi prod')
            ->join('pesanan ps', 'ps.id_pesanan = prod.id_pesanan')
            ->join('pelanggan p', 'p.id_pelanggan = ps.id_pelanggan')
            ->join('bagian_produksi bp', 'bp.id_bagian = prod.id_bagian', 'left')
            ->order_by('prod.created_at', 'DESC');

        if (!empty($filter['status'])) {
            $this->db->where('prod.status', $filter['status']);
        }
        if (!empty($filter['id_bagian'])) {
            $this->db->where('prod.id_bagian', $filter['id_bagian']);
        }
        if (!empty($filter['q'])) {
            $this->db->group_start();
            $this->db->like('ps.kode_pesanan', $filter['q']);
            $this->db->or_like('p.nama', $filter['q']);
            $this->db->group_end();
        }
        return $this->db->get()->result();
    }

    public function get_by_pesanan($id_pesanan)
    {
        return $this->db->select('prod.*, bp.nama as nama_bagian')
            ->from('produksi prod')
            ->join('bagian_produksi bp', 'bp.id_bagian = prod.id_bagian', 'left')
            ->where('prod.id_pesanan', $id_pesanan)
            ->get()->row();
    }

    public function create($data)
    {
        $this->db->insert('produksi', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        return $this->db->where('id_produksi', $id)->update('produksi', $data);
    }

    public function update_status($id_pesanan, $status, $catatan = '')
    {
        $data = ['status' => $status, 'catatan' => $catatan];
        if ($status === 'selesai') {
            $data['tanggal_selesai_aktual'] = date('Y-m-d');
        }
        if ($status === 'dikerjakan') {
            $data['tanggal_mulai'] = date('Y-m-d');
        }
        return $this->db->where('id_pesanan', $id_pesanan)->update('produksi', $data);
    }

    public function total_by_status($status)
    {
        return $this->db->where('status', $status)->count_all_results('produksi');
    }

    public function delete($id_produksi)
    {
        return $this->db->delete('produksi', ['id_produksi' => $id_produksi]);
    }
}
