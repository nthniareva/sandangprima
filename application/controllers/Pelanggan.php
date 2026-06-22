<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        require_pelanggan();
        $this->load->model([
            'Katalog_model',
            'Stok_model',
            'Pesanan_model',
            'DetailPesanan_model',
            'UkuranCustom_model',
            'Pembayaran_model',
            'Nota_model',
            'Diskon_model',
            'Pelanggan_model',
            'MasterData_model'
        ]);
        $this->id_pelanggan = get_user_data('id_pelanggan');
    }

    // ── Dashboard ─────────────────────────────────────────────────────────────
    public function dashboard()
    {
        $pesanan = $this->Pesanan_model->get_by_pelanggan($this->id_pelanggan);
        $data = [
            'title' => 'Dashboard — Vaelnath',
            'pesanan' => $pesanan,
            'total_pesanan' => count($pesanan),
            'pending' => count(array_filter($pesanan, function ($p) {
                return $p->status === 'pending';
            })),
            'diproses' => count(array_filter($pesanan, function ($p) {
                return in_array($p->status, ['diproses', 'produksi']);
            })),
            'selesai' => count(array_filter($pesanan, function ($p) {
                return $p->status === 'selesai';
            })),
        ];
        $this->load->view('pelanggan/dashboard', $data);
    }

    // ── Profil ────────────────────────────────────────────────────────────────
    public function profil()
    {
        $id_user = get_user_data('id_user');
        $data = [
            'title' => 'Profil Saya — Vaelnath',
            'pelanggan' => $this->Pelanggan_model->get_by_user($id_user),
        ];
        if ($this->input->method() === 'post') {
            $this->Pelanggan_model->update($id_user, [
                'nama' => $this->input->post('nama', TRUE),
                'no_hp' => $this->input->post('no_hp', TRUE),
                'alamat' => $this->input->post('alamat', TRUE),
            ]);
            $this->session->set_flashdata('success', 'Profil berhasil diperbarui.');
            redirect('pelanggan/profil');
        }
        $this->load->view('pelanggan/profil', $data);
    }

    // ── Pesanan List ──────────────────────────────────────────────────────────
    public function pesanan()
    {
        $data = [
            'title' => 'Riwayat Pesanan — Vaelnath',
            'pesanan' => $this->Pesanan_model->get_by_pelanggan($this->id_pelanggan),
        ];
        $this->load->view('pelanggan/pesanan', $data);
    }

    // ── Detail Pesanan ────────────────────────────────────────────────────────
    public function detail_pesanan($id)
    {
        $pesanan = $this->Pesanan_model->get_by_id($id);
        if (!$pesanan || $pesanan->id_pelanggan != $this->id_pelanggan)
            show_404();
        $data = [
            'title' => 'Detail Pesanan — Vaelnath',
            'pesanan' => $pesanan,
            'detail' => $this->DetailPesanan_model->get_by_pesanan($id),
            'pembayaran' => $this->Pembayaran_model->get_by_pesanan($id),
            'ukuran' => $this->UkuranCustom_model->get_by_pesanan($id),
            'nota' => $this->Nota_model->get_by_pesanan($id),
        ];
        $this->load->view('pelanggan/detail_pesanan', $data);
    }

    // ── Keranjang ─────────────────────────────────────────────────────────────
    public function keranjang()
    {
        if ($this->input->method() === 'post') {
            $action = $this->input->post('action');
            $keranjang = $this->session->userdata('keranjang') ?: [];

            if ($action === 'tambah') {
                $id_katalog = $this->input->post('id_katalog');
                $ukuran = $this->input->post('ukuran');
                $jumlah = (int) $this->input->post('jumlah');
                $produk = $this->Katalog_model->get_by_id($id_katalog);
                $stok = $this->Stok_model->get_stok_ukuran($id_katalog, $ukuran);

                if (!$stok || $stok->jumlah < $jumlah) {
                    $this->session->set_flashdata('error', 'Stok tidak cukup.');
                    redirect('katalog/' . $id_katalog);
                }
                $key = $id_katalog . '_' . $ukuran;
                if (isset($keranjang[$key])) {
                    $keranjang[$key]['jumlah'] += $jumlah;
                } else {
                    $keranjang[$key] = [
                        'id_katalog' => $id_katalog,
                        'nama_produk' => $produk->nama_produk,
                        'foto' => $produk->foto,
                        'harga_satuan' => $produk->harga,
                        'ukuran' => $ukuran,
                        'jumlah' => $jumlah,
                    ];
                }
                $this->session->set_userdata('keranjang', $keranjang);
                $this->session->set_flashdata('success', 'Produk ditambahkan ke keranjang.');
                redirect('pelanggan/keranjang');
            } elseif ($action === 'hapus') {
                $key = $this->input->post('key');
                unset($keranjang[$key]);
                $this->session->set_userdata('keranjang', $keranjang);
                redirect('pelanggan/keranjang');
            } elseif ($action === 'update') {
                $keys = $this->input->post('key');
                $jumlahs = $this->input->post('jumlah');
                foreach ($keys as $i => $key) {
                    if (isset($keranjang[$key])) {
                        $keranjang[$key]['jumlah'] = max(1, (int) $jumlahs[$i]);
                    }
                }
                $this->session->set_userdata('keranjang', $keranjang);
                redirect('pelanggan/keranjang');
            }
        }

        $keranjang = $this->session->userdata('keranjang') ?: [];
        $subtotal = array_sum(array_map(function ($i) {
            return $i['harga_satuan'] * $i['jumlah'];
        }, $keranjang));
        $data = [
            'title' => 'Keranjang Belanja — Vaelnath',
            'keranjang' => $keranjang,
            'subtotal' => $subtotal,
        ];
        $this->load->view('pelanggan/keranjang', $data);
    }

    // ── Checkout ──────────────────────────────────────────────────────────────
    public function checkout()
    {
        $keranjang = $this->session->userdata('keranjang') ?: [];
        if (empty($keranjang))
            redirect('pelanggan/keranjang');

        if ($this->input->method() === 'post') {
            $subtotal = array_sum(array_map(function ($i) {
                return $i['harga_satuan'] * $i['jumlah'];
            }, $keranjang));
            $id_diskon = null;
            $diskon_nom = 0;
            $promo_label = '';

            $posted_diskon_id = (int) $this->input->post('id_diskon');
            if ($posted_diskon_id > 0) {
                $diskon = $this->Diskon_model->get_by_id($posted_diskon_id);
                if ($this->Diskon_model->is_valid_diskon($diskon, $subtotal)) {
                    $id_diskon = $diskon->id_diskon;
                    $diskon_nom = (float) $this->Diskon_model->hitung_diskon($id_diskon, $subtotal);
                    $promo_label = 'Kupon ' . $diskon->kode_diskon;
                }
            }

            $auto_promo = $this->Diskon_model->get_auto_promo_checkout($this->id_pelanggan, array_values($keranjang), $subtotal);
            if ($auto_promo && (float) $auto_promo['nominal'] > $diskon_nom) {
                $id_diskon = null;
                $diskon_nom = (float) $auto_promo['nominal'];
                $promo_label = $auto_promo['nama'];
            }

            $grand_total = max(0, $subtotal - $diskon_nom);

            $this->db->trans_begin();

            // Buat pesanan
            $id_pesanan = $this->Pesanan_model->create([
                'id_pelanggan' => $this->id_pelanggan,
                'jenis_pesanan' => 'siap_pakai',
                'total_harga' => $subtotal,
                'diskon_nominal' => $diskon_nom,
                'grand_total' => $grand_total,
                'id_diskon' => $id_diskon,
                'jenis_pengiriman' => $this->input->post('jenis_pengiriman'),
                'alamat_pengiriman' => $this->input->post('alamat_pengiriman', TRUE),
                'catatan' => $this->input->post('catatan', TRUE),
                'status' => 'pending',
                'tanggal_selesai_est' => date('Y-m-d', strtotime('+7 days')),
            ]);

            if (!$id_pesanan) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Gagal membuat pesanan. Silakan coba lagi.');
                redirect('pelanggan/checkout');
            }

            // Detail pesanan + kurangi stok
            foreach ($keranjang as $item) {
                $detail_id = $this->DetailPesanan_model->create([
                    'id_pesanan' => $id_pesanan,
                    'id_katalog' => $item['id_katalog'],
                    'nama_item' => $item['nama_produk'],
                    'ukuran' => $item['ukuran'],
                    'jumlah' => $item['jumlah'],
                    'harga_satuan' => $item['harga_satuan'],
                    'total_harga' => $item['harga_satuan'] * $item['jumlah'],
                ]);

                if (!$detail_id) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('error', 'Gagal menyimpan detail pesanan. Silakan coba lagi.');
                    redirect('pelanggan/checkout');
                }

                if (!$this->Stok_model->kurangi($item['id_katalog'], $item['ukuran'], $item['jumlah'])) {
                    $this->db->trans_rollback();
                    $this->session->set_flashdata('error', 'Stok tidak mencukupi saat checkout. Silakan cek ulang keranjang.');
                    redirect('pelanggan/keranjang');
                }
            }

            if ($id_diskon) {
                $this->Diskon_model->increment_usage($id_diskon);
            }

            if ($this->db->trans_status() === FALSE) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Checkout gagal diproses. Silakan ulangi beberapa saat lagi.');
                redirect('pelanggan/checkout');
            }

            $this->db->trans_commit();

            // Kosongkan keranjang
            $this->session->unset_userdata('keranjang');
            $msg = 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.';
            if ($diskon_nom > 0 && $promo_label !== '') {
                $msg = 'Pesanan berhasil dibuat! Promo diterapkan: ' . $promo_label . ' (' . rupiah($diskon_nom) . '). Silakan lakukan pembayaran.';
            }
            $this->session->set_flashdata('success', $msg);
            redirect('pelanggan/pembayaran/' . $id_pesanan);
        }

        $pelanggan = $this->Pelanggan_model->get_by_user(get_user_data('id_user'));
        $subtotal = array_sum(array_map(function ($i) {
            return $i['harga_satuan'] * $i['jumlah'];
        }, $keranjang));
        $data = [
            'title' => 'Checkout — Vaelnath',
            'keranjang' => $keranjang,
            'subtotal' => $subtotal,
            'pelanggan' => $pelanggan,
            'auto_promo' => $this->Diskon_model->get_auto_promo_checkout($this->id_pelanggan, array_values($keranjang), $subtotal),
        ];
        $this->load->view('pelanggan/checkout', $data);
    }

    // ── Form Pesanan Custom ───────────────────────────────────────────────────
    public function form_custom()
    {
        if ($this->input->method() === 'post') {
            $bahan_id = $this->input->post('id_bahan');
            $kerumitan_id = $this->input->post('id_kerumitan');
            $jenis_order = strtolower((string) $this->input->post('jenis_order', TRUE));
            $is_massal = ($jenis_order === 'konveksi_massal');
            $jumlah_massal = max(1, (int) $this->input->post('jumlah_konveksi'));
            $ukuran_data = [
                'lingkar_dada' => $this->input->post('lingkar_dada'),
                'lingkar_pinggang' => $this->input->post('lingkar_pinggang'),
                'lingkar_pinggul' => $this->input->post('lingkar_pinggul'),
                'panjang_baju' => $this->input->post('panjang_baju'),
                'panjang_lengan' => $this->input->post('panjang_lengan'),
                'lebar_bahu' => $this->input->post('lebar_bahu'),
            ];
            $estimasi_satuan = $this->UkuranCustom_model->hitung_estimasi($bahan_id, $kerumitan_id, $ukuran_data);
            $estimasi_total = $is_massal ? ($estimasi_satuan * $jumlah_massal) : $estimasi_satuan;

            $catatan = (string) $this->input->post('catatan', TRUE);
            if ($is_massal) {
                $catatan = trim('[KONVEKSI_MASSAL qty=' . $jumlah_massal . '] ' . $catatan);
            }

            $id_pesanan = $this->Pesanan_model->create([
                'id_pelanggan' => $this->id_pelanggan,
                'jenis_pesanan' => 'custom',
                'total_harga' => $estimasi_total,
                'diskon_nominal' => 0,
                'grand_total' => $estimasi_total,
                'jenis_pengiriman' => $this->input->post('jenis_pengiriman'),
                'alamat_pengiriman' => $this->input->post('alamat_pengiriman', TRUE),
                'catatan' => $catatan,
                'status' => 'pending',
                'tanggal_selesai_est' => date('Y-m-d', strtotime('+14 days')),
            ]);

            $this->DetailPesanan_model->create([
                'id_pesanan' => $id_pesanan,
                'nama_item' => $this->input->post('jenis_pakaian', TRUE),
                'jumlah' => $is_massal ? $jumlah_massal : 1,
                'harga_satuan' => $estimasi_satuan,
                'total_harga' => $estimasi_total,
                'keterangan' => $is_massal ? 'Pesanan Konveksi Massal' : 'Pesanan Custom',
            ]);

            $this->load->model('UkuranCustom_model');
            $this->UkuranCustom_model->create(array_merge($ukuran_data, [
                'id_pesanan' => $id_pesanan,
                'id_bahan' => $bahan_id,
                'id_kerumitan' => $kerumitan_id,
                'jenis_pakaian' => $this->input->post('jenis_pakaian', TRUE),
                'estimasi_harga' => $estimasi_total,
                'catatan_ukuran' => $this->input->post('catatan_ukuran', TRUE),
            ]));

            if ($is_massal) {
                $this->session->set_flashdata('success', 'Pesanan konveksi massal berhasil! Sesuai ketentuan, pembayaran dilakukan lunas penuh.');
            } else {
                $this->session->set_flashdata('success', 'Pesanan custom berhasil! Lakukan DP 50% untuk memulai produksi.');
            }
            redirect('pelanggan/pembayaran/' . $id_pesanan);
        }

        $pelanggan = $this->Pelanggan_model->get_by_user(get_user_data('id_user'));
        $data = [
            'title' => 'Pesanan Custom — Vaelnath',
            'bahan_list' => $this->MasterData_model->get_by_jenis('bahan'),
            'kerumitan_list' => $this->MasterData_model->get_by_jenis('kerumitan'),
            'kategori_list' => $this->MasterData_model->get_by_jenis('kategori'),
            'pelanggan' => $pelanggan,
        ];
        $this->load->view('pelanggan/form_custom', $data);
    }

    // ── Pembayaran ────────────────────────────────────────────────────────────
public function pembayaran($id_pesanan)
{
    $pesanan = $this->Pesanan_model->get_by_id($id_pesanan);
    if (!$pesanan || $pesanan->id_pelanggan != $this->id_pelanggan)
        show_404();

    $is_massal = ($pesanan->jenis_pesanan === 'custom'
        && stripos((string) $pesanan->catatan, '[KONVEKSI_MASSAL') !== false);

    if ($this->input->method() === 'post') {
        $tipe = $this->input->post('tipe_bayar');
        $metode = $this->input->post('metode');
        $grand_total = $pesanan->grand_total;
        $sudah_bayar = $this->Pembayaran_model->total_bayar_pesanan($id_pesanan);

        if ($pesanan->jenis_pesanan === 'custom' && !$is_massal) {
            if ($tipe === 'dp') {
                $total_bayar = $grand_total * 0.5;
            } elseif ($tipe === 'pelunasan') {
                $total_bayar = $grand_total - $sudah_bayar;
            } else {
                $total_bayar = $grand_total;
            }
        } else {
            $total_bayar = $grand_total - $sudah_bayar;
            $tipe = 'lunas';
        }

        $total_bayar = max(0, $total_bayar);

        $bukti = '';
        if ($metode === 'transfer') {
            $config = [
                'upload_path' => './uploads/bukti/',
                'allowed_types' => 'jpg|jpeg|png|pdf',
                'max_size' => 2048,
                'file_name' => 'bukti_' . $id_pesanan . '_' . time(),
            ];
            $this->upload->initialize($config);
            if ($this->upload->do_upload('bukti_bayar')) {
                $bukti = $this->upload->data('file_name');
            }
        }

        $this->Pembayaran_model->create([
            'id_pesanan' => $id_pesanan,
            'tipe_bayar' => $tipe,
            'total_bayar' => $total_bayar,
            'metode' => $metode,
            'bank_tujuan' => $this->input->post('bank_tujuan', TRUE),
            'no_rekening' => $this->input->post('no_rekening', TRUE),
            'nama_pengirim' => $this->input->post('nama_pengirim', TRUE),
            'bukti_bayar' => $bukti,
            'tanggal_bayar' => date('Y-m-d H:i:s'),
            'status_verifikasi' => ($metode === 'tunai' || $metode === 'cod') ? 'diverifikasi' : 'menunggu',
        ]);

        if ($metode === 'tunai' || $metode === 'cod') {
            $this->Pesanan_model->update_status($id_pesanan, 'diproses');
        }

        $this->session->set_flashdata('success', 'Pembayaran berhasil dicatat. Menunggu verifikasi admin.');
        redirect('pelanggan/pesanan/' . $id_pesanan);
    }

    $total_sudah_bayar = $this->Pembayaran_model->total_bayar_pesanan($id_pesanan);
    $data = [
        'title' => 'Pembayaran — Vaelnath',
        'pesanan' => $pesanan,
        'is_massal' => $is_massal,
        'total_sudah_bayar' => $total_sudah_bayar,
        'sisa_bayar' => $pesanan->grand_total - $total_sudah_bayar,
        'pembayaran_list' => $this->Pembayaran_model->get_by_pesanan($id_pesanan),
    ];
    $this->load->view('pelanggan/pembayaran', $data);
}


    // ── Nota / Struk ─────────────────────────────────────────────────────────
    public function nota($id_pesanan)
    {
        $pesanan = $this->Pesanan_model->get_by_id($id_pesanan);
        if (!$pesanan || $pesanan->id_pelanggan != $this->id_pelanggan)
            show_404();

        $nota_row = $this->Nota_model->get_by_pesanan($id_pesanan);

        // Auto-generate nota when it does not exist yet to avoid 404 on print.
        if (!$nota_row) {
            $total_bayar = $this->Pembayaran_model->total_bayar_pesanan($id_pesanan);
            $id_nota = $this->Nota_model->create_or_update(
                $id_pesanan,
                $pesanan->id_pelanggan,
                $pesanan->grand_total,
                $total_bayar
            );
            $nota = $this->Nota_model->get_by_id($id_nota);
        } else {
            $nota = $this->Nota_model->get_by_id($nota_row->id_nota);
        }

        if (!$nota)
            show_404();

        $data = [
            'title' => 'Struk Pesanan — Vaelnath',
            'pesanan' => $pesanan,
            'nota' => $nota,
            'detail' => $this->DetailPesanan_model->get_by_pesanan($id_pesanan),
            'pembayaran' => $this->Pembayaran_model->get_by_pesanan($id_pesanan),
            'ukuran' => $this->UkuranCustom_model->get_by_pesanan($id_pesanan),
        ];
        $this->load->view('pelanggan/nota', $data);
    }
}

