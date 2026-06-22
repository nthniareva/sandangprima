<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller
{
  public function index()
  {
    // Cek apakah user sudah login
    if (!is_logged_in()) {
      // Jika belum login, redirect ke halaman login
      redirect('login?redirect=' . rawurlencode('dashboard'));
    }

    // Jika sudah login, redirect ke dashboard sesuai role
    redirect_by_role(get_role());
  }
}
