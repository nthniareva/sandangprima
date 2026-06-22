<?php
defined('BASEPATH') OR exit('No direct script access allowed');

if (!function_exists('katalog_placeholder_file')) {
  function katalog_placeholder_file($kategori = '')
  {
    $text = strtolower(trim((string) $kategori));

    $map = [
      'kaos' => 'kaos.svg',
      'tshirt' => 'kaos.svg',
      't-shirt' => 'kaos.svg',
      'polo' => 'kaos.svg',
      'kemeja' => 'kemeja.svg',
      'jaket' => 'jaket.svg',
      'hoodie' => 'jaket.svg',
      'sweater' => 'jaket.svg',
      'celana' => 'celana.svg',
      'jeans' => 'celana.svg',
      'chino' => 'celana.svg',
      'dress' => 'dress.svg',
      'gamis' => 'dress.svg',
      'tunik' => 'dress.svg',
      'seragam' => 'seragam.svg',
      'uniform' => 'seragam.svg',
    ];

    foreach ($map as $keyword => $file) {
      if ($text !== '' && strpos($text, $keyword) !== FALSE) {
        return $file;
      }
    }

    return 'default.svg';
  }
}

if (!function_exists('produk_image_url')) {
  function produk_image_url($foto = '', $kategori = '')
  {
    $foto = (string) $foto;
    if ($foto !== '' && file_exists(FCPATH . 'uploads/katalog/' . $foto)) {
      return base_url('uploads/katalog/' . $foto);
    }

    $file = katalog_placeholder_file($kategori);
    $relative = 'assets/images/katalog/' . $file;

    if (!file_exists(FCPATH . $relative)) {
      $relative = 'assets/images/katalog/default.svg';
    }

    return base_url($relative);
  }
}
