<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produksi extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        require_produksi();
        $this->load->model([
            'Produksi_model',
            'Pesanan_model',
            'DetailPesanan_model',
            'UkuranCustom_model',
            'Pelanggan_model',
            'BagianProduksi_model'
        ]);
        $this->id_user = get_user_data('id_user');
        $bagian = $this->BagianProduksi_model->get_by_user($this->id_user);
        $this->id_bagian = $bagian ? $bagian->id_bagian : NULL;
    }

    public function dashboard()
    {
        $data = [
            'title' => 'Dashboard Produksi — Vaelnath',
            'antrian' => $this->Produksi_model->get_all(['status' => 'antrian']),
            'dikerjakan' => $this->Produksi_model->get_all(['status' => 'dikerjakan']),
            'selesai' => $this->Produksi_model->get_all(['status' => 'selesai']),
            'total_antrian' => $this->Produksi_model->total_by_status('antrian'),
            'total_dikerjakan' => $this->Produksi_model->total_by_status('dikerjakan'),
            'total_selesai' => $this->Produksi_model->total_by_status('selesai'),
            'pesanan_produksi' => $this->Produksi_model->total_by_status('dikerjakan'),
            'stok_menipis' => method_exists($this->Produksi_model, 'total_stok_menipis') ? $this->Produksi_model->total_stok_menipis() : 0,
            'produksi_selesai_bulan' => method_exists($this->Produksi_model, 'total_selesai_bulan') ? $this->Produksi_model->total_selesai_bulan(date('m'), date('Y')) : 0,
            'antrean_produksi' => $this->Produksi_model->get_all(['status' => 'antrian']),
        ];
        $this->_render_panel('produksi/dashboard', $data);
    }

    public function daftar_pesanan()
    {
        $statusInput = strtolower((string) $this->input->get('status', TRUE));
        $statusMap = [
            'antrian' => 'antrian',
            'diproses' => 'antrian',
            'dikerjakan' => 'dikerjakan',
            'produksi' => 'dikerjakan',
            'selesai' => 'selesai',
        ];

        $filter = [
            'status' => isset($statusMap[$statusInput]) ? $statusMap[$statusInput] : '',
            'q' => $this->input->get('q', TRUE),
        ];
        $data_pesanan = $this->Produksi_model->get_all($filter);
        $data = [
            'title' => 'Daftar Pesanan Produksi — Vaelnath',
            'pesanan' => $data_pesanan,
            'daftar' => $data_pesanan,
            'filter' => $filter,
        ];
        $this->_render_panel('produksi/daftar_pesanan', $data);
    }

    public function detail_pesanan($id_pesanan)
    {
        $pesanan = $this->Pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan)
            show_404();
        $data = [
            'title' => 'Detail Pesanan Produksi — Vaelnath',
            'pesanan' => $pesanan,
            'produksi' => $this->Produksi_model->get_by_pesanan($id_pesanan),
            'detail' => $this->DetailPesanan_model->get_by_pesanan($id_pesanan),
            'ukuran' => $this->UkuranCustom_model->get_by_pesanan($id_pesanan),
        ];
        $this->_render_panel('produksi/detail_pesanan', $data);
    }

    public function update_status($id_pesanan = null)
    {
        if ($id_pesanan === null) {
            $id_pesanan = (int) $this->input->post('id_pesanan');
        }

        if (empty($id_pesanan)) {
            show_error('ID pesanan tidak valid.', 400);
        }

        $statusInput = strtolower((string) $this->input->post('status', TRUE));
        $statusMap = [
            'antrian' => 'antrian',
            'diproses' => 'antrian',
            'dikerjakan' => 'dikerjakan',
            'produksi' => 'dikerjakan',
            'selesai' => 'selesai',
        ];

        $status = isset($statusMap[$statusInput]) ? $statusMap[$statusInput] : '';
        $catatan = $this->input->post('catatan', TRUE);

        if ($status === '') {
            $this->session->set_flashdata('error', 'Status produksi wajib dipilih.');
            redirect('produksi/pesanan/' . $id_pesanan);
        }

        $existing = $this->Produksi_model->get_by_pesanan($id_pesanan);
        if ($existing) {
            $update_data = ['status' => $status, 'catatan' => $catatan];
            if ($status === 'dikerjakan' && !$existing->tanggal_mulai) {
                $update_data['tanggal_mulai'] = date('Y-m-d');
                $update_data['id_bagian'] = $this->id_bagian;
            }
            if ($status === 'selesai') {
                $update_data['tanggal_selesai_aktual'] = date('Y-m-d');
                $this->Pesanan_model->update_status($id_pesanan, 'selesai');
            }
            $this->Produksi_model->update($existing->id_produksi, $update_data);
        } else {
            $insert_data = [
                'id_pesanan' => $id_pesanan,
                'id_bagian' => $this->id_bagian,
                'status' => $status,
                'catatan' => $catatan,
            ];
            if ($status === 'dikerjakan') {
                $insert_data['tanggal_mulai'] = date('Y-m-d');
            }
            if ($status === 'selesai') {
                $insert_data['tanggal_mulai'] = date('Y-m-d');
                $insert_data['tanggal_selesai_aktual'] = date('Y-m-d');
                $this->Pesanan_model->update_status($id_pesanan, 'selesai');
            }
            $this->Produksi_model->create($insert_data);
        }

        $this->session->set_flashdata('success', 'Status produksi berhasil diperbarui.');
        redirect('produksi/daftar_pesanan');
    }

    public function hapus_pesanan()
    {
        $id_pesanan = (int) $this->input->post('id_pesanan');
        
        if (empty($id_pesanan)) {
            echo json_encode(['success' => false, 'message' => 'ID pesanan tidak valid.']);
            return;
        }
        
        $pesanan = $this->Pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan) {
            echo json_encode(['success' => false, 'message' => 'Pesanan tidak ditemukan.']);
            return;
        }
        
        $this->db->query('SET FOREIGN_KEY_CHECKS=0');
        
        $this->db->trans_start();
        
        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->delete('produksi');
        
        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->delete('detail_pesanan');
        
        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->delete('ukuran_custom');
        
        $this->db->where('id_pesanan', $id_pesanan);
        $this->db->delete('pesanan');
        
        $this->db->trans_complete();
        
        $this->db->query('SET FOREIGN_KEY_CHECKS=1');
        
        if ($this->db->trans_status() === FALSE) {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus pesanan.']);
            return;
        }
        
        echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dihapus.']);
    }

    private function _render_panel($view, $data = [])
    {
        $data['content'] = $this->load->view($view, $data, TRUE);
        $this->load->view('templates/admin_layout', $data);
    }
}