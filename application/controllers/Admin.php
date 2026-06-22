<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller
{
    protected $id_admin;

    public function __construct()
    {
        parent::__construct();
        require_admin();
        $this->load->model([
            'Katalog_model',
            'Stok_model',
            'Pesanan_model',
            'DetailPesanan_model',
            'Pembayaran_model',
            'Produksi_model',
            'Nota_model',
            'MasterData_model',
            'Diskon_model',
            'Pelanggan_model',
            'UkuranCustom_model',
            'User_model',
            'Laporan_model',
            'Admin_model',
            'BagianProduksi_model'
        ]);
        $this->id_admin = get_user_data('id_user');
    }

    // ── Dashboard ─────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $tahun = date('Y');
        $data = [
            'title' => 'Dashboard Admin — Vaelnath',
            'total_pesanan' => $this->Pesanan_model->total_by_status(),
            'pesanan_pending' => $this->Pesanan_model->total_by_status('pending'),
            'pesanan_produksi' => $this->Pesanan_model->total_by_status('produksi'),
            'pesanan_selesai' => $this->Pesanan_model->total_by_status('selesai'),
            'total_pelanggan' => $this->Pelanggan_model->total(),
            'total_katalog' => $this->Katalog_model->total(),
            'pembayaran_pending' => $this->Pembayaran_model->total_pending(),
            'pendapatan_bulan' => $this->Pesanan_model->total_pendapatan(date('m'), $tahun),
            'pesanan_terbaru' => $this->Pesanan_model->get_all(['status' => 'pending']),
            'statistik_bulanan' => $this->Pesanan_model->get_statistik_bulanan($tahun),
        ];
        $this->_render_admin('admin/dashboard', $data);
    }

    // ════════ KATALOG ════════════════════════════════════════════════════════
    public function katalog()
    {
        $filter = [
            'search' => $this->input->get('q', TRUE),
            'kategori' => $this->input->get('kategori', TRUE),
            'status' => $this->input->get('status', TRUE),
        ];
        $data = [
            'title' => 'Kelola Katalog — Vaelnath',
            'katalog' => $this->Katalog_model->get_all($filter),
            'filter' => $filter,
            'kategori_list' => $this->Katalog_model->get_kategori_list(),
        ];
        $this->_render_admin('admin/katalog/index', $data);
    }

    public function tambah_katalog()
    {
        if ($this->input->method() === 'post') {
            $upload = $this->_upload_foto('foto_katalog');
            if (!$upload['success']) {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('admin/katalog/tambah');
            }

            $foto = $upload['file'];
            if ($foto === '') {
                $this->session->set_flashdata('error', 'Foto produk wajib diunggah saat menambah produk baru.');
                redirect('admin/katalog/tambah');
            }

            $extra_upload = $this->_upload_foto_tambahan('foto_katalog_extra', $foto);
            if (!$extra_upload['success']) {
                @unlink(FCPATH . 'uploads/katalog/' . $foto);
                $this->session->set_flashdata('error', $extra_upload['error']);
                redirect('admin/katalog/tambah');
            }

            $this->Katalog_model->create([
                'nama_produk' => $this->input->post('nama_produk', TRUE),
                'kategori' => $this->input->post('kategori', TRUE),
                'harga' => $this->input->post('harga'),
                'bahan' => $this->input->post('bahan', TRUE),
                'deskripsi' => $this->input->post('deskripsi', TRUE),
                'foto' => $foto,
                'status' => 'aktif',
            ]);
            $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
            redirect('admin/katalog');
        }
        $data = [
            'title' => 'Tambah Katalog — Vaelnath',
            'kategori_list' => $this->MasterData_model->get_by_jenis('kategori'),
            'bahan_list' => $this->MasterData_model->get_by_jenis('bahan'),
        ];
        $this->_render_admin('admin/katalog/form', $data);
    }

    public function edit_katalog($id)
    {
        $produk = $this->Katalog_model->get_by_id($id);
        if (!$produk)
            show_404();

        if ($this->input->method() === 'post') {
            $upload = $this->_upload_foto('foto_katalog');
            if (!$upload['success']) {
                $this->session->set_flashdata('error', $upload['error']);
                redirect('admin/katalog/edit/' . $id);
            }

            $foto = $upload['file'] ?: $produk->foto;

            $extra_upload = $this->_upload_foto_tambahan('foto_katalog_extra', $foto);
            if (!$extra_upload['success']) {
                if (!empty($upload['file'])) {
                    @unlink(FCPATH . 'uploads/katalog/' . $upload['file']);
                }
                $this->session->set_flashdata('error', $extra_upload['error']);
                redirect('admin/katalog/edit/' . $id);
            }

            $this->Katalog_model->update($id, [
                'nama_produk' => $this->input->post('nama_produk', TRUE),
                'kategori' => $this->input->post('kategori', TRUE),
                'harga' => $this->input->post('harga'),
                'bahan' => $this->input->post('bahan', TRUE),
                'deskripsi' => $this->input->post('deskripsi', TRUE),
                'foto' => $foto,
                'status' => $this->input->post('status'),
            ]);
            $this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
            redirect('admin/katalog');
        }
        $data = [
            'title' => 'Edit Katalog — Vaelnath',
            'produk' => $produk,
            'stok' => $this->Stok_model->get_by_katalog($id),
            'kategori_list' => $this->MasterData_model->get_by_jenis('kategori'),
            'bahan_list' => $this->MasterData_model->get_by_jenis('bahan'),
        ];
        $this->_render_admin('admin/katalog/form', $data);
    }

    public function hapus_katalog($id)
    {
        $this->Katalog_model->update($id, ['status' => 'nonaktif']);
        $this->session->set_flashdata('success', 'Produk dinonaktifkan.');
        redirect('admin/katalog');
    }

    public function aktifkan_katalog($id)
    {
        $this->Katalog_model->update($id, ['status' => 'aktif']);
        $this->session->set_flashdata('success', 'Produk berhasil diaktifkan kembali.');
        redirect('admin/katalog');
    }

    public function delete_katalog($id)
    {
        $produk = $this->Katalog_model->get_by_id($id);
        if (!$produk) {
            show_404();
        }

        $this->Katalog_model->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus permanen.');
        redirect('admin/katalog');
    }

    // ════════ HAPUS ════════════════════════════════════════════════════════════
    public function hapus_pembayaran()
{
    $id_pembayaran = (int) $this->input->post('id_pembayaran');
    
    if (empty($id_pembayaran)) {
        echo json_encode(['success' => false, 'message' => 'ID pembayaran tidak valid.']);
        return;
    }
    
    $pembayaran = $this->Pembayaran_model->get_by_id($id_pembayaran);
    if (!$pembayaran) {
        echo json_encode(['success' => false, 'message' => 'Pembayaran tidak ditemukan.']);
        return;
    }
    
    $this->db->where('id_pembayaran', $id_pembayaran)->delete('pembayaran');
    
    if ($this->db->affected_rows() > 0) {
        echo json_encode(['success' => true, 'message' => 'Pembayaran berhasil dihapus.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus pembayaran.']);
    }
}

    // ════════ STOK ════════════════════════════════════════════════════════════
    public function stok()
    {
        $data = [
            'title' => 'Kelola Stok — Vaelnath',
            'stok' => $this->Stok_model->get_all_with_katalog(),
        ];
        $this->_render_admin('admin/stok/index', $data);
    }

    public function form_stok($id = null)
    {
        if ($id) {
            // Edit mode
            $stok = $this->Stok_model->get_by_id($id);
            if (!$stok)
                show_404();
            if ($this->input->method() === 'post') {
                $this->Stok_model->update($id, [
                    'ukuran' => $this->input->post('ukuran'),
                    'jumlah' => $this->input->post('jumlah'),
                ]);
                $this->session->set_flashdata('success', 'Stok berhasil diperbarui.');
                redirect('admin/stok');
            }
            $data = [
                'title' => 'Edit Stok — Vaelnath',
                'stok' => $stok,
            ];
        } else {
            // Add mode
            if ($this->input->method() === 'post') {
                $this->Stok_model->tambah(
                    $this->input->post('id_katalog'),
                    $this->input->post('ukuran'),
                    $this->input->post('jumlah')
                );
                $this->session->set_flashdata('success', 'Stok berhasil ditambahkan.');
                redirect('admin/stok');
            }
            $data = [
                'title' => 'Tambah Stok — Vaelnath',
                'stok' => null,
                'katalog' => $this->Katalog_model->get_aktif(),
            ];
        }
        $this->_render_admin('admin/stok/form', $data);
    }

    public function edit_stok($id)
    {
        redirect('admin/stok/edit/' . $id);
    }

    public function tambah_stok()
    {
        redirect('admin/stok/tambah');
    }

    // ════════ MASTER DATA ════════════════════════════════════════════════════
    public function master_data()
    {
        $data = [
            'title' => 'Master Data — Vaelnath',
            'bahan' => $this->MasterData_model->get_all('bahan'),
            'kategori' => $this->MasterData_model->get_all('kategori'),
            'kerumitan' => $this->MasterData_model->get_all('kerumitan'),
        ];
        $this->_render_admin('admin/master_data/index', $data);
    }

    public function form_master_data($id = null)
    {
        $data = [
            'title' => ($id ? 'Edit' : 'Tambah') . ' Master Data — Vaelnath',
            'master_data' => $id ? $this->MasterData_model->get_by_id($id) : null,
        ];
        $this->_render_admin('admin/master_data/form', $data);
    }

    public function simpan_master_data()
    {
        if ($this->input->method() === 'post') {
            $id = $this->input->post('id_data');
            $dt = [
                'jenis' => $this->input->post('jenis'),
                'nama' => $this->input->post('nama', TRUE),
                'nilai' => $this->input->post('nilai') ?: NULL,
                'keterangan' => $this->input->post('keterangan', TRUE),
            ];
            if ($id) {
                $this->MasterData_model->update($id, $dt);
                $this->session->set_flashdata('success', 'Data berhasil diperbarui.');
            } else {
                $this->MasterData_model->create($dt);
                $this->session->set_flashdata('success', 'Data berhasil ditambahkan.');
            }
        }
        redirect('admin/master-data');
    }

    public function hapus_master_data($id)
    {
        $this->MasterData_model->delete($id);
        $this->session->set_flashdata('success', 'Data dihapus.');
        redirect('admin/master-data');
    }

    // ════════ DISKON ════════════════════════════════════════════════════════
    public function diskon()
    {
        $data = [
            'title' => 'Kelola Diskon — Vaelnath',
            'diskon' => $this->Diskon_model->get_all(),
        ];
        $this->_render_admin('admin/diskon/index', $data);
    }

    public function tambah_diskon()
    {
        if ($this->input->method() === 'post') {
            $this->Diskon_model->create([
                'nama_diskon' => $this->input->post('nama_diskon', TRUE),
                'kode_diskon' => $this->input->post('kode_diskon', TRUE),
                'persentase' => $this->input->post('persentase'),
                'tanggal_mulai' => $this->input->post('tanggal_mulai'),
                'tanggal_selesai' => $this->input->post('tanggal_selesai'),
                'min_belanja' => $this->input->post('min_belanja') ?: 0,
                'status' => 'aktif',
            ]);
            $this->session->set_flashdata('success', 'Diskon berhasil ditambahkan.');
            redirect('admin/diskon');
        }
        $this->_render_admin('admin/diskon/form', ['title' => 'Tambah Diskon — Vaelnath']);
    }

    public function edit_diskon($id)
    {
        $diskon = $this->Diskon_model->get_by_id($id);
        if (!$diskon)
            show_404();
        if ($this->input->method() === 'post') {
            $this->Diskon_model->update($id, [
                'nama_diskon' => $this->input->post('nama_diskon', TRUE),
                'kode_diskon' => $this->input->post('kode_diskon', TRUE),
                'persentase' => $this->input->post('persentase'),
                'tanggal_mulai' => $this->input->post('tanggal_mulai'),
                'tanggal_selesai' => $this->input->post('tanggal_selesai'),
                'min_belanja' => $this->input->post('min_belanja') ?: 0,
                'status' => $this->input->post('status'),
            ]);
            $this->session->set_flashdata('success', 'Diskon berhasil diperbarui.');
            redirect('admin/diskon');
        }
        $data = ['title' => 'Edit Diskon — Vaelnath', 'diskon' => $diskon];
        $this->_render_admin('admin/diskon/form', $data);
    }

    // ════════ PESANAN ════════════════════════════════════════════════════════
    public function pesanan()
    {
        $filter = [
            'q' => $this->input->get('q'),
            'status' => $this->input->get('status'),
            'jenis' => $this->input->get('jenis'),
        ];
        $data = [
            'title' => 'Kelola Pesanan — Vaelnath',
            'pesanan' => $this->Pesanan_model->get_all($filter),
            'filter' => $filter,
        ];
        $this->_render_admin('admin/pesanan/index', $data);
    }

    public function detail_pesanan($id)
    {
        $pesanan = $this->Pesanan_model->get_by_id($id);
        if (!$pesanan)
            show_404();
        $total_bayar = $this->Pembayaran_model->total_bayar_pesanan($id);
        $data = [
            'title' => 'Detail Pesanan — Vaelnath',
            'pesanan' => $pesanan,
            'detail' => $this->DetailPesanan_model->get_by_pesanan($id),
            'pembayaran' => $this->Pembayaran_model->get_by_pesanan($id),
            'produksi' => $this->Produksi_model->get_by_pesanan($id),
            'ukuran' => $this->UkuranCustom_model->get_by_pesanan($id),
            'nota' => $this->Nota_model->get_by_pesanan($id),
            'total_bayar' => $total_bayar,
            'sisa_bayar' => $pesanan->grand_total - $total_bayar,
        ];
        $this->_render_admin('admin/pesanan/detail', $data);
    }

    public function manajemen_pesanan($id)
    {
        $pesanan = $this->Pesanan_model->get_by_id($id);
        if (!$pesanan)
            show_404();

        $pembayaran = $this->Pembayaran_model->get_by_pesanan($id);
        $total_bayar = 0;
        foreach ($pembayaran as $pb) {
            if ($pb->status_verifikasi == 'diverifikasi' || $pb->status_verifikasi == 'disetujui') {
                $total_bayar += (float) $pb->total_bayar;
            }
        }

        $data = [
            'title' => 'Manajemen Pesanan — Vaelnath',
            'pesanan' => $pesanan,
            'pembayaran' => $pembayaran,
            'total_bayar' => $total_bayar,
            'sisa_bayar' => max(0, (float) $pesanan->grand_total - $total_bayar),
        ];
        $this->_render_admin('admin/pesanan/manajemen', $data);
    }

    public function update_status($id)
    {
        $status = $this->input->post('status');
        $catatan = $this->input->post('catatan', TRUE);
        $pesanan = $this->Pesanan_model->get_by_id($id);
        if (!$pesanan)
            show_404();

        $this->Pesanan_model->update_status($id, $status);

        // Jika status jadi produksi, buat/update record produksi
        if ($status === 'produksi') {
            $existing = $this->Produksi_model->get_by_pesanan($id);
            if (!$existing) {
                $this->Produksi_model->create([
                    'id_pesanan' => $id,
                    'status' => 'antrian',
                    'tanggal_selesai_est' => $pesanan->tanggal_selesai_est,
                ]);
            }
        }

        // Jika selesai, buat/update nota
        if ($status === 'selesai') {
            $total_bayar = $this->Pembayaran_model->total_bayar_pesanan($id);
            $this->Nota_model->create_or_update(
                $id,
                $pesanan->id_pelanggan,
                $pesanan->grand_total,
                $total_bayar
            );
        }

        $this->session->set_flashdata('success', 'Status pesanan berhasil diperbarui.');
        redirect('admin/pesanan');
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
    
    $this->db->where('id_pesanan', $id_pesanan)->delete('produksi');
    $this->db->where('id_pesanan', $id_pesanan)->delete('detail_pesanan');
    $this->db->where('id_pesanan', $id_pesanan)->delete('ukuran_custom');
    $this->db->where('id_pesanan', $id_pesanan)->delete('pembayaran');
    $this->db->where('id_pesanan', $id_pesanan)->delete('nota');
    $this->db->where('id_pesanan', $id_pesanan)->delete('pesanan');
    
    $this->db->trans_complete();
    $this->db->query('SET FOREIGN_KEY_CHECKS=1');
    
    if ($this->db->trans_status() === FALSE) {
        echo json_encode(['success' => false, 'message' => 'Gagal menghapus pesanan.']);
        return;
    }
    
    echo json_encode(['success' => true, 'message' => 'Pesanan berhasil dihapus.']);
}

    // ════════ PEMBAYARAN ════════════════════════════════════════════════════
    public function pembayaran()
    {
        $data = [
            'title' => 'Kelola Pembayaran — Vaelnath',
            'pembayaran' => $this->Pembayaran_model->get_all(),
            'pending' => $this->Pembayaran_model->get_all_pending(),
        ];
        $this->_render_admin('admin/pembayaran/index', $data);
    }

    public function verifikasi_pembayaran($id)
    {
        $pembayaran = $this->Pembayaran_model->get_by_id($id);
        if (!$pembayaran)
            show_404();

        if ($this->input->method() === 'post') {
            $status = $this->input->post('status_verifikasi');
            if ($status === 'disetujui') {
                $status = 'diverifikasi';
            }
            $catatan = $this->input->post('catatan_verifikasi', TRUE);

            $this->Pembayaran_model->verifikasi($id, $this->id_admin, $status, $catatan);

            if ($status === 'diverifikasi') {
                $pesanan = $this->Pesanan_model->get_by_id($pembayaran->id_pesanan);
                if ($pesanan->status === 'pending') {
                    $this->Pesanan_model->update_status($pembayaran->id_pesanan, 'diproses');
                }
            }
            $this->session->set_flashdata('success', 'Verifikasi pembayaran berhasil.');
            redirect('admin/pembayaran');
        }

        $data = [
            'title' => 'Verifikasi Pembayaran — Vaelnath',
            'pembayaran' => $pembayaran,
        ];
        $this->_render_admin('admin/pembayaran/verifikasi', $data);
    }

    public function cetak_kuitansi($id_pembayaran)
    {
        $pembayaran = $this->Pembayaran_model->get_by_id($id_pembayaran);
        if (!$pembayaran)
            show_404();

        $pesanan = $this->Pesanan_model->get_by_id($pembayaran->id_pesanan);
        if (!$pesanan)
            show_404();

        $data = [
            'title' => 'Kuitansi Pembayaran — Vaelnath',
            'pembayaran' => $pembayaran,
            'pesanan' => $pesanan,
        ];
        $this->load->view('shared/kuitansi_print', $data);
    }

    // ════════ NOTA / STRUK ════════════════════════════════════════════════════
    public function cetak_nota($id_pesanan)
    {
        $pesanan = $this->Pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan)
            show_404();
        $nota = $this->Nota_model->get_by_pesanan($id_pesanan);
        if (!$nota) {
            $total_bayar = $this->Pembayaran_model->total_bayar_pesanan($id_pesanan);
            $this->Nota_model->create_or_update($id_pesanan, $pesanan->id_pelanggan, $pesanan->grand_total, $total_bayar);
            $nota = $this->Nota_model->get_by_pesanan($id_pesanan);
        }
        $data = [
            'title' => 'Struk Pesanan — Vaelnath',
            'pesanan' => $pesanan,
            'nota' => $nota,
            'detail' => $this->DetailPesanan_model->get_by_pesanan($id_pesanan),
            'pembayaran' => $this->Pembayaran_model->get_by_pesanan($id_pesanan),
            'ukuran' => $this->UkuranCustom_model->get_by_pesanan($id_pesanan),
        ];
        $this->load->view('shared/nota_print', $data);
    }

    // ════════ LAPORAN ════════════════════════════════════════════════════════
    public function laporan()
    {
        if ($this->input->get('export') === 'csv') {
            return $this->export_laporan_csv();
        }

        $bulan = str_pad($this->input->get('bulan') ?: date('m'), 2, '0', STR_PAD_LEFT);
        $tahun = $this->input->get('tahun') ?: date('Y');
        $dari = $tahun . '-' . $bulan . '-01';
        $sampai = date('Y-m-t', strtotime($dari));

        $pesanan = $this->Laporan_model->get_rekap_periode($dari, $sampai);

        $selesai = array_values(array_filter($pesanan, function ($p) {
            return $p->status === 'selesai';
        }));
        $pending = array_values(array_filter($pesanan, function ($p) {
            return $p->status === 'pending';
        }));
        $diproses = array_values(array_filter($pesanan, function ($p) {
            return in_array($p->status, ['diproses', 'produksi'], TRUE);
        }));
        $batal = array_values(array_filter($pesanan, function ($p) {
            return $p->status === 'dibatalkan' || $p->status === 'batal';
        }));

        $data = [
            'title' => 'Laporan — Vaelnath',
            'pesanan' => $pesanan,
            'bulan' => $bulan,
            'tahun' => $tahun,
            'data_laporan' => $selesai,
            'pesanan_selesai' => count($selesai),
            'pesanan_pending' => count($pending),
            'pesanan_diproses' => count($diproses),
            'pesanan_batal' => count($batal),
            'total_pendapatan' => $this->Laporan_model->total_pendapatan_periode($dari, $sampai),
            'data_laporan_pesanan' => $pesanan,
            'dari' => $dari,
            'sampai' => $sampai,
        ];
        $this->_render_admin('admin/laporan/index', $data);
    }

    public function export_laporan_pdf()
    {
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');
        $dari = $tahun . '-' . $bulan . '-01';
        $sampai = date('Y-m-t', strtotime($dari));

        $selesai = $this->Laporan_model->get_penjualan_selesai_periode($dari, $sampai);

        $data = [
            'title' => 'Laporan Penjualan PDF — Vaelnath',
            'bulan' => $bulan,
            'tahun' => $tahun,
            'data_laporan' => $selesai,
            'total_pendapatan' => $this->Laporan_model->total_pendapatan_periode($dari, $sampai),
        ];
        $this->load->view('shared/laporan_pdf', $data);
    }

    public function export_laporan_csv()
    {
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');
        $dari = $tahun . '-' . $bulan . '-01';
        $sampai = date('Y-m-t', strtotime($dari));

        $selesai = $this->Laporan_model->get_penjualan_selesai_periode($dari, $sampai);

        $filename = 'laporan-penjualan-' . $tahun . '-' . $bulan . '.csv';
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');
        fputcsv($output, ['Tanggal', 'Kode Pesanan', 'Pelanggan', 'Jenis Pesanan', 'Grand Total']);
        foreach ($selesai as $row) {
            fputcsv($output, [
                date('Y-m-d', strtotime($row->tanggal_pesan)),
                $row->kode_pesanan,
                $row->nama_pelanggan,
                $row->jenis_pesanan,
                (float) $row->grand_total,
            ]);
        }
        fclose($output);
        exit;
    }

    public function export_laporan_excel()
    {
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');
        $dari = $tahun . '-' . $bulan . '-01';
        $sampai = date('Y-m-t', strtotime($dari));

        $selesai = $this->Laporan_model->get_penjualan_selesai_periode($dari, $sampai);
        $filename = 'laporan-penjualan-' . $tahun . '-' . $bulan . '.xls';

        header('Content-Type: application/vnd.ms-excel; charset=utf-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        echo "<table border='1'>";
        echo '<tr><th>Tanggal</th><th>Kode Pesanan</th><th>Pelanggan</th><th>Jenis Pesanan</th><th>Grand Total</th></tr>';
        foreach ($selesai as $row) {
            echo '<tr>';
            echo '<td>' . (($ts = strtotime($row->tanggal_pesan)) ? date('Y-m-d', $ts) : '-') . '</td>';
            echo '<td>' . htmlspecialchars($row->kode_pesanan, ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row->nama_pelanggan, ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . htmlspecialchars($row->jenis_pesanan, ENT_QUOTES, 'UTF-8') . '</td>';
            echo '<td>' . (float) $row->grand_total . '</td>';
            echo '</tr>';
        }
        echo '</table>';
        exit;
    }

    // ════════ PENGGUNA ════════════════════════════════════════════════════════
    public function pengguna()
    {
        $users = $this->User_model->get_all_with_role();
        $data = [
            'title' => 'Kelola Pengguna — Vaelnath',
            'pelanggan' => $this->Pelanggan_model->get_all(),
            'users' => $users,
            'pengguna' => $users,
        ];
        $this->_render_admin('admin/pengguna/index', $data);
    }

    public function form_pengguna($id_user = null)
    {
        $user = null;
        $pelanggan = null;

        if ($id_user !== null) {
            $id_user = (int) $id_user;
            $user = $this->User_model->get_by_id($id_user);
            if (!$user) {
                show_404();
            }
            $pelanggan = $this->Pelanggan_model->get_by_user($id_user);
        }

        $data = [
            'title' => $user ? 'Edit Pengguna — Vaelnath' : 'Tambah Pengguna — Vaelnath',
            'user' => $user,
            'pelanggan_data' => $pelanggan,
        ];
        $this->_render_admin('admin/pengguna/form', $data);
    }

    public function simpan_pengguna()
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/pengguna');
        }

        $id_user = (int) $this->input->post('id_user');
        $nama = $this->input->post('nama', TRUE);
        $email = $this->input->post('email', TRUE);
        $no_hp = $this->input->post('no_hp', TRUE);
        $role = $this->input->post('role', TRUE);
        $password = $this->input->post('password');
        $alamat = $this->input->post('alamat', TRUE);

        if (!$nama || !$email || !$role) {
            $this->session->set_flashdata('error', 'Nama, email, dan role wajib diisi.');
            redirect('admin/pengguna');
        }

        if ($this->User_model->email_exists($email, $id_user > 0 ? $id_user : null)) {
            $this->session->set_flashdata('error', 'Email sudah digunakan pengguna lain.');
            redirect('admin/pengguna');
        }

        $user_data = [
            'nama' => $nama,
            'email' => $email,
            'no_hp' => $no_hp,
            'role' => $role,
        ];

        if ($id_user > 0) {
            if (!empty($password)) {
                $user_data['password'] = $password;
            }
            $this->User_model->update($id_user, $user_data);
        } else {
            if (empty($password)) {
                $this->session->set_flashdata('error', 'Password wajib diisi untuk pengguna baru.');
                redirect('admin/pengguna');
            }
            $user_data['password'] = $password;
            $id_user = $this->User_model->create($user_data);
        }

        if ($role === 'pelanggan') {
            $existing_pelanggan = $this->Pelanggan_model->get_by_user($id_user);
            $pelanggan_data = [
                'nama' => $nama,
                'email' => $email,
                'no_hp' => $no_hp,
                'alamat' => $alamat,
            ];
            if ($existing_pelanggan) {
                $this->Pelanggan_model->update($id_user, $pelanggan_data);
            } else {
                $pelanggan_data['id_user'] = $id_user;
                $this->Pelanggan_model->create($pelanggan_data);
            }
        }

        if ($role === 'produksi') {
            $this->BagianProduksi_model->upsert_by_user($id_user, [
                'nama' => $nama,
                'no_hp' => $no_hp,
            ]);
        }

        if ($role === 'admin') {
            $this->Admin_model->upsert_by_user($id_user, [
                'nama' => $nama,
                'no_hp' => $no_hp,
            ]);
        }

        $this->session->set_flashdata('success', 'Data pengguna berhasil disimpan.');
        redirect('admin/pengguna');
    }

    public function hapus_pengguna($id_user)
    {
        if ((int) $id_user === (int) get_user_data('id_user')) {
            $this->session->set_flashdata('error', 'Akun yang sedang login tidak dapat dihapus.');
            redirect('admin/pengguna');
        }

        $this->User_model->delete($id_user);
        $this->session->set_flashdata('success', 'Pengguna berhasil dihapus.');
        redirect('admin/pengguna');
    }

    public function update_pengiriman($id)
    {
        if ($this->input->method() !== 'post') {
            redirect('admin/pesanan/manage/' . $id);
        }

        if (!$this->db->field_exists('no_resi', 'pesanan') || !$this->db->field_exists('status_pengiriman', 'pesanan')) {
            $this->session->set_flashdata('error', 'Kolom pengiriman belum tersedia di database. Jalankan update skema terlebih dahulu.');
            redirect('admin/pesanan/manage/' . $id);
        }

        $data = [
            'no_resi' => $this->input->post('no_resi', TRUE),
            'status_pengiriman' => $this->input->post('status_pengiriman', TRUE),
        ];
        $this->Pesanan_model->update($id, $data);

        $this->session->set_flashdata('success', 'Data pengiriman berhasil diperbarui.');
        redirect('admin/pesanan/manage/' . $id);
    }

    // ════════ HELPER UPLOAD ════════════════════════════════════════════════
    private function _upload_foto($field)
    {
        if (!isset($_FILES[$field]) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
            return ['success' => true, 'file' => '', 'error' => ''];
        }

        if ($_FILES[$field]['error'] !== UPLOAD_ERR_OK) {
            return [
                'success' => false,
                'file' => '',
                'error' => 'Upload gambar gagal: Terjadi kesalahan saat proses upload file.',
            ];
        }

        $upload_path = FCPATH . 'uploads/katalog/';
        if (!is_dir($upload_path)) {
            @mkdir($upload_path, 0755, true);
        }
        if (!is_dir($upload_path) || !is_really_writable($upload_path)) {
            return [
                'success' => false,
                'file' => '',
                'error' => 'Folder upload katalog tidak dapat ditulis. Periksa permission folder uploads/katalog.',
            ];
        }

        $max_size = 5 * 1024 * 1024; // 5MB
        if ((int) $_FILES[$field]['size'] > $max_size) {
            return [
                'success' => false,
                'file' => '',
                'error' => 'Upload gambar gagal: ukuran file melebihi 5MB.',
            ];
        }

        $tmp_name = $_FILES[$field]['tmp_name'];
        $mime = '';
        if (function_exists('finfo_open')) {
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            if ($finfo) {
                $mime = (string) finfo_file($finfo, $tmp_name);
                finfo_close($finfo);
            }
        }
        if ($mime === '' && function_exists('mime_content_type')) {
            $mime = (string) mime_content_type($tmp_name);
        }

        $allowed_mime = [
            'image/jpeg' => 'jpg',
            'image/pjpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        if (!isset($allowed_mime[$mime])) {
            return [
                'success' => false,
                'file' => '',
                'error' => 'Upload gambar gagal: format file tidak didukung. Gunakan JPG, PNG, atau WEBP.',
            ];
        }

        $ext = $allowed_mime[$mime];
        $filename = 'katalog_' . time() . '_' . mt_rand(1000, 9999) . '.' . $ext;
        $target = $upload_path . $filename;

        if (!move_uploaded_file($tmp_name, $target)) {
            return [
                'success' => false,
                'file' => '',
                'error' => 'Upload gambar gagal: file tidak dapat dipindahkan ke folder tujuan.',
            ];
        }

        return ['success' => true, 'file' => $filename, 'error' => ''];
    }

    private function _upload_foto_tambahan($field, $main_filename)
    {
        if (empty($main_filename)) {
            return [
                'success' => false,
                'error' => 'Gagal memproses galeri: gambar utama tidak ditemukan.',
            ];
        }

        if (!isset($_FILES[$field])) {
            return ['success' => true, 'error' => ''];
        }

        $files = $_FILES[$field];
        if (!isset($files['name']) || !is_array($files['name'])) {
            return ['success' => true, 'error' => ''];
        }

        $has_any_file = false;
        for ($i = 0; $i < count($files['name']); $i++) {
            if (!empty($files['name'][$i])) {
                $has_any_file = true;
                break;
            }
        }

        if (!$has_any_file) {
            return ['success' => true, 'error' => ''];
        }

        $upload_path = FCPATH . 'uploads/katalog/';
        if (!is_dir($upload_path)) {
            @mkdir($upload_path, 0755, true);
        }
        if (!is_dir($upload_path) || !is_really_writable($upload_path)) {
            return [
                'success' => false,
                'error' => 'Folder upload katalog tidak dapat ditulis. Periksa permission folder uploads/katalog.',
            ];
        }

        $max_size = 5 * 1024 * 1024; // 5MB
        $allowed_mime = [
            'image/jpeg' => 'jpg',
            'image/pjpeg' => 'jpg',
            'image/png' => 'png',
            'image/webp' => 'webp',
        ];

        $main_name = pathinfo($main_filename, PATHINFO_FILENAME);
        $uploaded_count = 0;

        for ($i = 0; $i < count($files['name']); $i++) {
            if (empty($files['name'][$i])) {
                continue;
            }

            if ($uploaded_count >= 2) {
                return [
                    'success' => false,
                    'error' => 'Maksimal 2 gambar galeri tambahan.',
                ];
            }

            $error_code = (int) $files['error'][$i];
            if ($error_code === UPLOAD_ERR_NO_FILE) {
                continue;
            }
            if ($error_code !== UPLOAD_ERR_OK) {
                return [
                    'success' => false,
                    'error' => 'Upload gambar galeri gagal pada file ke-' . ($i + 1) . '.',
                ];
            }

            if ((int) $files['size'][$i] > $max_size) {
                return [
                    'success' => false,
                    'error' => 'Upload gambar galeri gagal: ukuran file ke-' . ($i + 1) . ' melebihi 5MB.',
                ];
            }

            $tmp_name = $files['tmp_name'][$i];
            $mime = '';
            if (function_exists('finfo_open')) {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                if ($finfo) {
                    $mime = (string) finfo_file($finfo, $tmp_name);
                    finfo_close($finfo);
                }
            }
            if ($mime === '' && function_exists('mime_content_type')) {
                $mime = (string) mime_content_type($tmp_name);
            }

            if (!isset($allowed_mime[$mime])) {
                return [
                    'success' => false,
                    'error' => 'Upload gambar galeri gagal: format file ke-' . ($i + 1) . ' tidak didukung. Gunakan JPG, PNG, atau WEBP.',
                ];
            }

            $ext = $allowed_mime[$mime];
            $suffix = $uploaded_count + 2;
            $filename = $main_name . '_' . $suffix . '.' . $ext;
            $target = $upload_path . $filename;

            if (!move_uploaded_file($tmp_name, $target)) {
                return [
                    'success' => false,
                    'error' => 'Upload gambar galeri gagal: file ke-' . ($i + 1) . ' tidak dapat dipindahkan.',
                ];
            }

            $uploaded_count++;
        }

        return ['success' => true, 'error' => ''];
    }

    private function _render_admin($view, $data = [])
    {
        $data['content'] = $this->load->view($view, $data, TRUE);
        $this->load->view('templates/admin_layout', $data);
    }
}

