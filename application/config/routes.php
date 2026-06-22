<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'home';
$route['404_override'] = 'errors/page_404';
$route['translate_uri_dashes'] = FALSE;

// Auth routes
$route['login'] = 'auth/login';
$route['login/admin'] = 'auth/login/admin';
$route['login/produksi'] = 'auth/login/produksi';
$route['login/pelanggan'] = 'auth/login/pelanggan';
$route['logout'] = 'auth/logout';
$route['register'] = 'auth/register';

// Dashboard route (auto redirect based on role)
$route['dashboard'] = 'dashboard/index';

// Public routes
$route['katalog'] = 'home/katalog';
$route['katalog/(:num)'] = 'home/detail_katalog/$1';
$route['tentang'] = 'home/tentang';
$route['kontak'] = 'home/kontak';
$route['estimasi'] = 'home/estimasi';

// Pelanggan routes
$route['pelanggan'] = 'pelanggan/dashboard';
$route['pelanggan/profil'] = 'pelanggan/profil';
$route['pelanggan/pesanan'] = 'pelanggan/pesanan';
$route['pelanggan/pesanan/(:num)'] = 'pelanggan/detail_pesanan/$1';
$route['pelanggan/keranjang'] = 'pelanggan/keranjang';
$route['pelanggan/checkout'] = 'pelanggan/checkout';
$route['pelanggan/custom'] = 'pelanggan/form_custom';
$route['pelanggan/pembayaran/(:num)'] = 'pelanggan/pembayaran/$1';
$route['pelanggan/nota/(:num)'] = 'pelanggan/nota/$1';

// Admin routes
$route['admin'] = 'admin/dashboard';
$route['admin/katalog'] = 'admin/katalog';
$route['admin/katalog/tambah'] = 'admin/tambah_katalog';
$route['admin/katalog/edit/(:num)'] = 'admin/edit_katalog/$1';
$route['admin/katalog/hapus/(:num)'] = 'admin/hapus_katalog/$1';
$route['admin/katalog/aktifkan/(:num)'] = 'admin/aktifkan_katalog/$1';
$route['admin/katalog/delete/(:num)'] = 'admin/delete_katalog/$1';
$route['admin/stok'] = 'admin/stok';
$route['admin/stok/tambah'] = 'admin/form_stok';
$route['admin/stok/edit/(:num)'] = 'admin/form_stok/$1';
$route['admin/master-data'] = 'admin/master_data';
$route['admin/master-data/tambah'] = 'admin/form_master_data';
$route['admin/master-data/edit/(:num)'] = 'admin/form_master_data/$1';
$route['admin/simpan_master_data'] = 'admin/simpan_master_data';
$route['admin/simpan-master-data'] = 'admin/simpan_master_data';
$route['admin/hapus_master_data/(:num)'] = 'admin/hapus_master_data/$1';
$route['admin/hapus-master-data/(:num)'] = 'admin/hapus_master_data/$1';
$route['admin/diskon'] = 'admin/diskon';
$route['admin/diskon/tambah'] = 'admin/tambah_diskon';
$route['admin/diskon/edit/(:num)'] = 'admin/edit_diskon/$1';
$route['admin/pesanan'] = 'admin/pesanan';
$route['admin/pesanan/(:num)'] = 'admin/detail_pesanan/$1';
$route['admin/pesanan/manage/(:num)'] = 'admin/manajemen_pesanan/$1';
$route['admin/pesanan/status/(:num)'] = 'admin/update_status/$1';
$route['admin/pesanan/pengiriman/(:num)'] = 'admin/update_pengiriman/$1';
$route['admin/pembayaran'] = 'admin/pembayaran';
$route['admin/pembayaran/verifikasi/(:num)'] = 'admin/verifikasi_pembayaran/$1';
$route['admin/kuitansi/(:num)'] = 'admin/cetak_kuitansi/$1';
$route['admin/nota/(:num)'] = 'admin/cetak_nota/$1';
$route['admin/laporan'] = 'admin/laporan';
$route['admin/laporan/export/csv'] = 'admin/export_laporan_csv';
$route['admin/laporan/export/excel'] = 'admin/export_laporan_excel';
$route['admin/laporan/export/pdf'] = 'admin/export_laporan_pdf';
$route['admin/pengguna'] = 'admin/pengguna';
$route['admin/pengguna/tambah'] = 'admin/form_pengguna';
$route['admin/pengguna/edit/(:num)'] = 'admin/form_pengguna/$1';
$route['admin/pengguna/simpan'] = 'admin/simpan_pengguna';
$route['admin/pengguna/hapus/(:num)'] = 'admin/hapus_pengguna/$1';

// Produksi routes
$route['produksi'] = 'produksi/dashboard';
$route['produksi/pesanan'] = 'produksi/daftar_pesanan';
$route['produksi/pesanan/(:num)'] = 'produksi/detail_pesanan/$1';
$route['produksi/update/(:num)'] = 'produksi/update_status/$1';
