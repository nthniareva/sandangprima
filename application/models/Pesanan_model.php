<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesanan_model extends CI_Model
{

    public function get_all($filter = [])
    {
        $this->db->select('ps.*, p.nama as nama_pelanggan, p.no_hp, p.email')
            ->from('pesanan ps')
            ->join('pelanggan p', 'p.id_pelanggan = ps.id_pelanggan')
            ->order_by('ps.created_at', 'DESC');

        if (!empty($filter['status'])) {
            $this->db->where('ps.status', $filter['status']);
        }
        if (!empty($filter['jenis'])) {
            $this->db->where('ps.jenis_pesanan', $filter['jenis']);
        }
        if (!empty($filter['q'])) {
            $this->db->group_start();
            $this->db->like('ps.kode_pesanan', $filter['q']);
            $this->db->or_like('p.nama', $filter['q']);
            $this->db->group_end();
        }
        if (!empty($filter['id_pelanggan'])) {
            $this->db->where('ps.id_pelanggan', $filter['id_pelanggan']);
        }
        if (!empty($filter['tanggal_dari'])) {
            $this->db->where('DATE(ps.tanggal_pesan) >=', $filter['tanggal_dari']);
        }
        if (!empty($filter['tanggal_sampai'])) {
            $this->db->where('DATE(ps.tanggal_pesan) <=', $filter['tanggal_sampai']);
        }
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->select('ps.*, p.nama as nama_pelanggan, p.no_hp, p.email, p.alamat')
            ->from('pesanan ps')
            ->join('pelanggan p', 'p.id_pelanggan = ps.id_pelanggan')
            ->where('ps.id_pesanan', $id)
            ->get()->row();
    }

    public function get_by_pelanggan($id_pelanggan)
    {
        return $this->get_all(['id_pelanggan' => $id_pelanggan]);
    }

    public function create($data)
    {
        $data['kode_pesanan'] = generate_kode('ORD');
        $data['tanggal_pesan'] = date('Y-m-d H:i:s');
        $this->db->insert('pesanan', $data);
        return $this->db->insert_id();
    }

    public function update_status($id, $status)
    {
        return $this->db->where('id_pesanan', $id)->update('pesanan', ['status' => $status]);
    }

    public function update($id, $data)
    {
        return $this->db->where('id_pesanan', $id)->update('pesanan', $data);
    }

    public function total_by_status($status = null)
    {
        if ($status) {
            $this->db->where('status', $status);
        }
        return $this->db->count_all_results('pesanan');
    }

    public function total_pendapatan($bulan = null, $tahun = null)
    {
        $this->db->select_sum('grand_total', 'total')
            ->where('status', 'selesai');
        if ($bulan)
            $this->db->where('MONTH(tanggal_pesan)', $bulan);
        if ($tahun)
            $this->db->where('YEAR(tanggal_pesan)', $tahun);
        $result = $this->db->get('pesanan')->row();
        return $result ? $result->total : 0;
    }

    public function get_statistik_bulanan($tahun)
    {
        return $this->db->select('MONTH(tanggal_pesan) as bulan, COUNT(*) as total, SUM(grand_total) as pendapatan')
            ->where('YEAR(tanggal_pesan)', $tahun)
            ->where('status', 'selesai')
            ->group_by('MONTH(tanggal_pesan)')
            ->get('pesanan')->result();
    }

    public function delete($id_pesanan)
    {
        return $this->db->delete('pesanan', ['id_pesanan' => $id_pesanan]);
    }
}
