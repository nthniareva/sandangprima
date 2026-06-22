<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Nota_model extends CI_Model
{

    public function get_by_pesanan($id_pesanan)
    {
        return $this->db->get_where('nota', ['id_pesanan' => $id_pesanan])->row();
    }

    public function get_by_id($id)
    {
        return $this->db->select('n.*, ps.kode_pesanan, ps.jenis_pesanan, ps.tanggal_pesan,
                ps.grand_total, p.nama as nama_pelanggan, p.no_hp, p.email, p.alamat')
            ->from('nota n')
            ->join('pesanan ps', 'ps.id_pesanan = n.id_pesanan')
            ->join('pelanggan p', 'p.id_pelanggan = n.id_pelanggan')
            ->where('n.id_nota', $id)
            ->get()->row();
    }

    public function create_or_update($id_pesanan, $id_pelanggan, $total_harga, $total_bayar)
    {
        $total_harga = (float) $total_harga;
        $total_bayar = (float) ($total_bayar ?? 0);
        $sisa = max(0, $total_harga - $total_bayar);
        $status = ($sisa <= 0) ? 'lunas' : (($total_bayar > 0) ? 'dp' : 'belum_bayar');

        $existing = $this->get_by_pesanan($id_pesanan);
        $data = [
            'id_pesanan' => $id_pesanan,
            'id_pelanggan' => $id_pelanggan,
            'tanggal' => date('Y-m-d'),
            'total_harga' => $total_harga,
            'total_bayar' => $total_bayar,
            'sisa_bayar' => $sisa,
            'status_bayar' => $status,
        ];

        if ($existing) {
            $this->db->where('id_pesanan', $id_pesanan)->update('nota', $data);
            return $existing->id_nota;
        } else {
            $data['kode_nota'] = generate_kode('NTA');
            $this->db->insert('nota', $data);
            return $this->db->insert_id();
        }
    }

    public function get_all()
    {
        return $this->db->select('n.*, p.nama as nama_pelanggan, ps.kode_pesanan')
            ->from('nota n')
            ->join('pesanan ps', 'ps.id_pesanan = n.id_pesanan')
            ->join('pelanggan p', 'p.id_pelanggan = n.id_pelanggan')
            ->order_by('n.tanggal', 'DESC')
            ->get()->result();
    }
}
