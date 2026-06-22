<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan_model extends CI_Model
{

  public function get_rekap_periode($dari, $sampai)
  {
    return $this->db->select('ps.*, p.nama as nama_pelanggan, p.no_hp, p.email')
      ->from('pesanan ps')
      ->join('pelanggan p', 'p.id_pelanggan = ps.id_pelanggan', 'left')
      ->where('ps.tanggal_pesan >=', $dari . ' 00:00:00')
      ->where('ps.tanggal_pesan <=', $sampai . ' 23:59:59')
      ->order_by('ps.tanggal_pesan', 'DESC')
      ->get()
      ->result();
  }

  public function get_penjualan_selesai_periode($dari, $sampai)
  {
    return $this->db->select('ps.*, p.nama as nama_pelanggan, p.no_hp, p.email')
      ->from('pesanan ps')
      ->join('pelanggan p', 'p.id_pelanggan = ps.id_pelanggan', 'left')
      ->where('ps.tanggal_pesan >=', $dari . ' 00:00:00')
      ->where('ps.tanggal_pesan <=', $sampai . ' 23:59:59')
      ->where('ps.status', 'selesai')
      ->order_by('ps.tanggal_pesan', 'DESC')
      ->get()
      ->result();
  }

  public function total_pendapatan_periode($dari, $sampai)
  {
    $row = $this->db->select_sum('grand_total', 'total')
      ->where('tanggal_pesan >=', $dari . ' 00:00:00')
      ->where('tanggal_pesan <=', $sampai . ' 23:59:59')
      ->where('status', 'selesai')
      ->get('pesanan')
      ->row();

    return (float) ($row && $row->total !== null ? $row->total : 0);
  }
}
