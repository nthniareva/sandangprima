<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Diskon_model extends CI_Model
{

    public function is_valid_diskon($diskon, $total_harga)
    {
        if (!$diskon) {
            return false;
        }

        if ($diskon->status !== 'aktif') {
            return false;
        }

        $hari_ini = date('Y-m-d');
        if ($diskon->tanggal_mulai > $hari_ini || $diskon->tanggal_selesai < $hari_ini) {
            return false;
        }

        if (!empty($diskon->min_belanja) && (float) $total_harga < (float) $diskon->min_belanja) {
            return false;
        }

        if (!empty($diskon->maks_penggunaan) && (int) $diskon->sudah_dipakai >= (int) $diskon->maks_penggunaan) {
            return false;
        }

        return true;
    }

    public function get_all()
    {
        return $this->db->get('diskon')->result();
    }

    public function get_aktif()
    {
        return $this->db->where('status', 'aktif')
            ->where('tanggal_mulai <=', date('Y-m-d'))
            ->where('tanggal_selesai >=', date('Y-m-d'))
            ->get('diskon')->result();
    }

    public function get_by_kode($kode)
    {
        return $this->db->where('kode_diskon', strtoupper($kode))
            ->where('status', 'aktif')
            ->where('tanggal_mulai <=', date('Y-m-d'))
            ->where('tanggal_selesai >=', date('Y-m-d'))
            ->group_start()
            ->where('maks_penggunaan IS NULL', null, false)
            ->or_where('sudah_dipakai < maks_penggunaan', null, false)
            ->group_end()
            ->get('diskon')->row();
    }

    // METHOD BARU UNTUK CEK KUPON LEBIH CEPAT
    public function get_by_kode_cepat($kode)
    {
        $kode = strtoupper(trim($kode));
        $hari_ini = date('Y-m-d');
        
        $query = $this->db->select('id_diskon, kode_diskon, nama_diskon, persentase, min_belanja, status, tanggal_mulai, tanggal_selesai, sudah_dipakai, maks_penggunaan')
            ->from('diskon')
            ->where('kode_diskon', $kode)
            ->where('status', 'aktif')
            ->where('tanggal_mulai <=', $hari_ini)
            ->where('tanggal_selesai >=', $hari_ini)
            ->get();
        
        $diskon = $query->row();
        
        if ($diskon && !empty($diskon->maks_penggunaan) && $diskon->sudah_dipakai >= $diskon->maks_penggunaan) {
            return null;
        }
        
        return $diskon;
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('diskon', ['id_diskon' => $id])->row();
    }

    public function create($data)
    {
        $data['kode_diskon'] = strtoupper($data['kode_diskon']);
        $this->db->insert('diskon', $data);
        return $this->db->insert_id();
    }

    public function update($id, $data)
    {
        if (isset($data['kode_diskon'])) {
            $data['kode_diskon'] = strtoupper($data['kode_diskon']);
        }
        return $this->db->where('id_diskon', $id)->update('diskon', $data);
    }

    public function increment_usage($id)
    {
        return $this->db->set('sudah_dipakai', 'sudah_dipakai + 1', FALSE)
            ->where('id_diskon', $id)->update('diskon');
    }

    public function delete($id)
    {
        return $this->db->delete('diskon', ['id_diskon' => $id]);
    }

    public function hitung_diskon($id_diskon, $total_harga)
    {
        $diskon = $this->get_by_id($id_diskon);
        if (!$this->is_valid_diskon($diskon, $total_harga))
            return 0;
        return round(($total_harga * $diskon->persentase) / 100);
    }

    public function get_auto_promo_checkout($id_pelanggan, $keranjang, $subtotal)
    {
        $keranjang = (array) $keranjang;
        $subtotal = (float) $subtotal;
        $candidates = [];

        // Loyalitas: pelanggan dengan >= 5 pesanan selesai mendapat 20%
        $total_selesai = $this->db->where('id_pelanggan', $id_pelanggan)
            ->where('status', 'selesai')
            ->count_all_results('pesanan');
        if ($total_selesai >= 5) {
            $candidates[] = [
                'id_diskon' => null,
                'kode' => 'LOYALITAS20',
                'nama' => 'Diskon Loyalitas 20%',
                'persentase' => 20,
                'nominal' => round(($subtotal * 20) / 100, 0),
            ];
        }

        // Produk kurang diminati: OPTIMASI dengan 1 query untuk semua item
        $id_katalog_list = [];
        foreach ($keranjang as $item) {
            $id = isset($item['id_katalog']) ? (int) $item['id_katalog'] : 0;
            if ($id > 0) {
                $id_katalog_list[] = $id;
            }
        }

        if (!empty($id_katalog_list)) {
            // Satu query untuk mendapatkan semua total order
            $this->db->select('dp.id_katalog, COUNT(dp.id_detail) as total_order');
            $this->db->from('detail_pesanan dp');
            $this->db->join('pesanan ps', 'ps.id_pesanan = dp.id_pesanan', 'left');
            $this->db->where_in('dp.id_katalog', $id_katalog_list);
            $this->db->where_in('ps.status', ['diproses', 'produksi', 'selesai']);
            $this->db->group_by('dp.id_katalog');
            $order_counts = $this->db->get()->result();

            // Buat mapping id_katalog => total_order
            $order_map = [];
            foreach ($order_counts as $oc) {
                $order_map[$oc->id_katalog] = (int) $oc->total_order;
            }

            $contains_low_demand = false;
            foreach ($id_katalog_list as $id_katalog) {
                $total_order = isset($order_map[$id_katalog]) ? $order_map[$id_katalog] : 0;
                if ($total_order <= 2) {
                    $contains_low_demand = true;
                    break;
                }
            }

            if ($contains_low_demand) {
                $candidates[] = [
                    'id_diskon' => null,
                    'kode' => 'MINATI10',
                    'nama' => 'Diskon Produk Kurang Diminati 20%',
                    'persentase' => 20,
                    'nominal' => round(($subtotal * 20) / 100, 0),
                ];
            }
        }

        if (empty($candidates)) {
            return null;
        }

        usort($candidates, function ($a, $b) {
            return $b['nominal'] <=> $a['nominal'];
        });

        return $candidates[0];
    }
}