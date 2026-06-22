<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(['Katalog_model', 'MasterData_model', 'UkuranCustom_model', 'Diskon_model']);
    }

    public function index() {
        $data = [
            'title'   => 'Vaelnath — Kualitas Prima, Karya Istimewa',
            'katalog' => $this->Katalog_model->get_aktif(),
        ];
        $this->load->view('home/index', $data);
    }

    public function katalog() {
        $filter = [
            'kategori' => $this->input->get('kategori'),
            'search'   => $this->input->get('q'),
        ];
        $data = [
            'title'          => 'Katalog Produk — Vaelnath',
            'katalog'        => $this->Katalog_model->get_aktif($filter),
            'kategori_list'  => $this->Katalog_model->get_kategori_list(),
            'filter'         => $filter,
        ];
        $this->load->view('home/katalog', $data);
    }

    public function detail_katalog($id) {
        $produk = $this->Katalog_model->get_by_id($id);
        if (!$produk || $produk->status !== 'aktif') {
            show_404();
        }
        $this->load->model('Stok_model');
        $data = [
            'title'  => $produk->nama_produk . ' — Vaelnath',
            'produk' => $produk,
            'stok'   => $this->Stok_model->get_by_katalog($id),
        ];
        $this->load->view('home/detail_katalog', $data);
    }

    public function estimasi() {
        if (!$this->input->is_ajax_request()) {
            redirect('/');
        }
        $id_bahan      = $this->input->post('id_bahan');
        $id_kerumitan  = $this->input->post('id_kerumitan');
        $ukuran_data   = [
            'lingkar_dada' => $this->input->post('lingkar_dada'),
            'panjang_baju' => $this->input->post('panjang_baju'),
        ];
        $estimasi = $this->UkuranCustom_model->hitung_estimasi($id_bahan, $id_kerumitan, $ukuran_data);
        echo json_encode(['estimasi' => $estimasi, 'formatted' => rupiah($estimasi)]);
    }

    public function cek_diskon() {
        if (!$this->input->is_ajax_request()) {
            redirect('/');
        }
        
        $kode   = trim($this->input->post('kode'));
        $total  = (float) $this->input->post('total');
        
        if (empty($kode)) {
            echo json_encode(['status' => 'error', 'message' => 'Masukkan kode kupon.']);
            return;
        }
        
        $diskon = $this->Diskon_model->get_by_kode_cepat($kode);
        
        if ($diskon) {
            if ($diskon->min_belanja && $total < $diskon->min_belanja) {
                echo json_encode(['status' => 'error', 'message' => 'Minimum belanja ' . rupiah($diskon->min_belanja)]);
                return;
            }
            
            $nominal = round(($total * $diskon->persentase) / 100);
            echo json_encode([
                'status'      => 'ok',
                'id_diskon'   => $diskon->id_diskon,
                'persentase'  => $diskon->persentase,
                'nominal'     => $nominal,
                'formatted'   => rupiah($nominal),
                'message'     => 'Diskon ' . $diskon->persentase . '% berhasil diterapkan!',
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Kode diskon tidak valid atau sudah kadaluarsa.']);
        }
    }

    public function tentang() {
        $this->load->view('home/tentang', ['title' => 'Tentang Kami — Vaelnath']);
    }

    public function kontak() {
        $this->load->view('home/kontak', ['title' => 'Kontak — Vaelnath']);
    }
}