<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pembayaran_model extends CI_Model
{

    public function get_by_pesanan($id_pesanan)
    {
        return $this->db->get_where('pembayaran', ['id_pesanan' => $id_pesanan])->result();
    }

    public function get_by_id($id)
    {
        return $this->db->select('pb.*, ps.kode_pesanan, ps.grand_total, p.nama as nama_pelanggan, p.no_hp')
            ->from('pembayaran pb')
            ->join('pesanan ps', 'ps.id_pesanan = pb.id_pesanan')
            ->join('pelanggan p', 'p.id_pelanggan = ps.id_pelanggan')
            ->where('pb.id_pembayaran', $id)
            ->get()->row();
    }

    public function get_all_pending()
    {
        return $this->db->select('pb.*, ps.kode_pesanan, p.nama as nama_pelanggan')
            ->from('pembayaran pb')
            ->join('pesanan ps', 'ps.id_pesanan = pb.id_pesanan')
            ->join('pelanggan p', 'p.id_pelanggan = ps.id_pelanggan')
            ->where('pb.status_verifikasi', 'menunggu')
            ->order_by('pb.created_at', 'DESC')
            ->get()->result();
    }

    public function get_all($filter = [])
    {
        $this->db->select('pb.*, ps.kode_pesanan, ps.jenis_pesanan, p.nama as nama_pelanggan')
            ->from('pembayaran pb')
            ->join('pesanan ps', 'ps.id_pesanan = pb.id_pesanan')
            ->join('pelanggan p', 'p.id_pelanggan = ps.id_pelanggan')
            ->order_by('pb.created_at', 'DESC');

        if (!empty($filter['status_verifikasi'])) {
            $this->db->where('pb.status_verifikasi', $filter['status_verifikasi']);
        }
        return $this->db->get()->result();
    }

    public function create($data)
    {
        $this->db->insert('pembayaran', $data);
        return $this->db->insert_id();
    }

    public function verifikasi($id, $admin_id, $status, $catatan = '')
    {
        return $this->db->where('id_pembayaran', $id)->update('pembayaran', [
            'status_verifikasi' => $status,
            'catatan_verifikasi' => $catatan,
            'diverifikasi_oleh' => $admin_id,
            'tanggal_verifikasi' => date('Y-m-d H:i:s'),
        ]);
    }

    public function total_bayar_pesanan($id_pesanan)
    {
        $result = $this->db->select_sum('total_bayar', 'total')
            ->where('id_pesanan', $id_pesanan)
            ->where('status_verifikasi', 'diverifikasi')
            ->get('pembayaran')->row();
        if (!$result || $result->total === null) {
            return 0;
        }

        return (float) $result->total;
    }

    public function total_pending()
    {
        return $this->db->where('status_verifikasi', 'menunggu')
            ->count_all_results('pembayaran');
    }
}
