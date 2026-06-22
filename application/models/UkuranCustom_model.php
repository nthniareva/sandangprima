<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class UkuranCustom_model extends CI_Model {

    public function get_by_pesanan($id_pesanan) {
        return $this->db->select('uc.*, mb.nama as nama_bahan, mb.nilai as harga_bahan,
                mk.nama as nama_kerumitan, mk.nilai as faktor_kerumitan')
            ->from('ukuran_custom uc')
            ->join('master_data mb', 'mb.id_data = uc.id_bahan', 'left')
            ->join('master_data mk', 'mk.id_data = uc.id_kerumitan', 'left')
            ->where('uc.id_pesanan', $id_pesanan)
            ->get()->row();
    }

    public function create($data) {
        $this->db->insert('ukuran_custom', $data);
        return $this->db->insert_id();
    }

    public function update($id_pesanan, $data) {
        return $this->db->where('id_pesanan', $id_pesanan)->update('ukuran_custom', $data);
    }

    /**
     * Hitung estimasi harga custom: Harga Bahan × Luas Ukuran × Faktor Kerumitan
     * Luas ukuran = (lingkar_dada + panjang_baju) / 100 (perkiraan m2 kain)
     */
    public function hitung_estimasi($id_bahan, $id_kerumitan, $ukuran_data) {
        $bahan     = $this->db->get_where('master_data', ['id_data' => $id_bahan])->row();
        $kerumitan = $this->db->get_where('master_data', ['id_data' => $id_kerumitan])->row();

        if (!$bahan || !$kerumitan) return 0;

        $harga_bahan    = $bahan->nilai;       // Rp per m2
        $faktor         = $kerumitan->nilai;   // pengali

        // Estimasi luas kain dalam m2 berdasarkan ukuran
        $ld  = isset($ukuran_data['lingkar_dada'])    ? $ukuran_data['lingkar_dada']    : 100;
        $pb  = isset($ukuran_data['panjang_baju'])    ? $ukuran_data['panjang_baju']    : 70;
        $luas = (($ld / 100) * ($pb / 100)) * 2; // perkiraan depan+belakang

        $estimasi = $harga_bahan * $luas * $faktor;
        return round($estimasi, 0);
    }

    public function delete_by_pesanan($id_pesanan)
    {
        return $this->db->delete('ukuran_custom', ['id_pesanan' => $id_pesanan]);
    }
}
