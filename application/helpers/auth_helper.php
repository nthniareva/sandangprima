<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Cek apakah user sudah login
function is_logged_in()
{
    $CI =& get_instance();
    return $CI->session->userdata('logged_in') === TRUE;
}

// Cek role user
function get_role()
{
    $CI =& get_instance();
    return $CI->session->userdata('role');
}

// Cek apakah user adalah admin
function is_admin()
{
    return get_role() === 'admin';
}

// Cek apakah user adalah pelanggan
function is_pelanggan()
{
    return get_role() === 'pelanggan';
}

// Cek apakah user adalah bagian produksi
function is_produksi()
{
    return get_role() === 'produksi';
}

// Paksa login (redirect ke login jika belum)
function require_login()
{
    if (!is_logged_in()) {
        $target = uri_string();
        if (!empty($_SERVER['QUERY_STRING'])) {
            $target .= '?' . $_SERVER['QUERY_STRING'];
        }
        if ($target) {
            redirect('login?redirect=' . rawurlencode($target));
        }
        redirect('login');
    }
}

// Paksa role admin
function require_admin()
{
    require_login();
    if (!is_admin()) {
        show_error('Akses Ditolak: Halaman ini hanya untuk Admin.', 403);
    }
}

// Paksa role pelanggan
function require_pelanggan()
{
    require_login();
    if (!is_pelanggan()) {
        redirect_by_role(get_role());
    }
}

// Paksa role produksi
function require_produksi()
{
    require_login();
    if (!is_produksi()) {
        show_error('Akses Ditolak: Halaman ini hanya untuk Bagian Produksi.', 403);
    }
}

// Ambil data session user
function get_user_data($key = null)
{
    $CI =& get_instance();
    if ($key) {
        return $CI->session->userdata($key);
    }
    return $CI->session->userdata();
}

// Format Rupiah
function rupiah($angka)
{
    return 'Rp ' . number_format($angka, 0, ',', '.');
}

// Generate kode unik pesanan
function generate_kode($prefix = 'ORD')
{
    return $prefix . date('Ymd') . strtoupper(substr(uniqid(), -5));
}

// Redirect berdasarkan role setelah login
function redirect_by_role($role)
{
    switch ($role) {
        case 'admin':
            redirect('admin');
            break;
        case 'produksi':
            redirect('produksi');
            break;
        default:
            redirect('pelanggan');
    }
}

// Status badge HTML
function status_badge($status)
{
    $map = [
        'pending' => ['warning', 'Menunggu'],
        'diproses' => ['info', 'Diproses'],
        'produksi' => ['primary', 'Produksi'],
        'selesai' => ['success', 'Selesai'],
        'dibatalkan' => ['danger', 'Dibatalkan'],
        'antrian' => ['secondary', 'Antrian'],
        'dikerjakan' => ['primary', 'Dikerjakan'],
        'revisi' => ['warning', 'Revisi'],
        'menunggu' => ['warning', 'Menunggu'],
        'diverifikasi' => ['success', 'Terverifikasi'],
        'ditolak' => ['danger', 'Ditolak'],
        'lunas' => ['success', 'Lunas'],
        'dp' => ['info', 'DP'],
        'belum_bayar' => ['danger', 'Belum Bayar'],
    ];
    if (isset($map[$status])) {
        return '<span class="badge badge-' . $map[$status][0] . '">' . $map[$status][1] . '</span>';
    }
    return '<span class="badge badge-secondary">' . ucfirst($status) . '</span>';
}
