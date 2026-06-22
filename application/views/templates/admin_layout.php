<?php
// Template: Admin/Produksi Sidebar Layout
// Usage: $this->load->view('templates/admin_layout', $data);
// Required vars: $title, $content_view, $sidebar_type ('admin'|'produksi')
?>
<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Panel — Vaelnath' ?></title>
  <?php if (file_exists(FCPATH . 'assets/images/favicon.png')): ?>
    <link rel="icon" href="<?= base_url('assets/images/favicon.png') ?>">
  <?php endif; ?>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <?php if (isset($extra_css))
    echo $extra_css; ?>
</head>

<body>
  <div class="app-wrapper" id="app-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-brand">
        <div class="brand-full">
          <div class="brand-name">Vaelnath</div>
          <div class="brand-sub">
            <?php if (is_admin())
              echo 'Admin Panel';
            else
              echo 'Produksi Panel'; ?>
          </div>
        </div>
        <div class="brand-mini" aria-hidden="true">
          <i class="fas fa-scissors"></i>
        </div>
      </div>

      <nav class="sidebar-nav">
        <?php if (is_admin()): ?>
          <div class="nav-section">Utama</div>
          <a href="<?= base_url('admin') ?>" class="<?= uri_string() === 'admin' ? 'active' : '' ?>" title="Dashboard">
            <i class="fas fa-tachometer-alt"></i>
            <span class="nav-label">Dashboard</span>
          </a>

          <div class="nav-section">Produk</div>
          <a href="<?= base_url('admin/katalog') ?>"
            class="<?= strpos(uri_string(), 'admin/katalog') !== false ? 'active' : '' ?>" title="Katalog">
            <i class="fas fa-tshirt"></i>
            <span class="nav-label">Katalog</span>
          </a>
          <a href="<?= base_url('admin/stok') ?>"
            class="<?= strpos(uri_string(), 'admin/stok') !== false ? 'active' : '' ?>" title="Stok">
            <i class="fas fa-boxes"></i>
            <span class="nav-label">Stok</span>
          </a>
          <a href="<?= base_url('admin/master-data') ?>"
            class="<?= strpos(uri_string(), 'master-data') !== false ? 'active' : '' ?>" title="Master Data">
            <i class="fas fa-database"></i>
            <span class="nav-label">Master Data</span>
          </a>
          <a href="<?= base_url('admin/diskon') ?>"
            class="<?= strpos(uri_string(), 'admin/diskon') !== false ? 'active' : '' ?>" title="Diskon">
            <i class="fas fa-tags"></i>
            <span class="nav-label">Diskon</span>
          </a>

          <div class="nav-section">Transaksi</div>
          <a href="<?= base_url('admin/pesanan') ?>"
            class="<?= strpos(uri_string(), 'admin/pesanan') !== false ? 'active' : '' ?>" title="Pesanan">
            <i class="fas fa-shopping-cart"></i>
            <span class="nav-label">Pesanan</span>
            <?php
            $ci =& get_instance();
            $ci->load->model('Pesanan_model');
            $pending = $ci->Pesanan_model->total_by_status('pending');
            if ($pending > 0): ?>
              <span class="badge badge-danger" style="margin-left:auto;"><?= $pending ?></span>
            <?php endif; ?>
          </a>
          <a href="<?= base_url('admin/pembayaran') ?>"
            class="<?= strpos(uri_string(), 'admin/pembayaran') !== false ? 'active' : '' ?>" title="Pembayaran">
            <i class="fas fa-credit-card"></i>
            <span class="nav-label">Pembayaran</span>
            <?php
            $ci->load->model('Pembayaran_model');
            $pb = $ci->Pembayaran_model->total_pending();
            if ($pb > 0): ?>
              <span class="badge badge-warning" style="margin-left:auto;"><?= $pb ?></span>
            <?php endif; ?>
          </a>

          <div class="nav-section">Laporan</div>
          <a href="<?= base_url('admin/laporan') ?>"
            class="<?= strpos(uri_string(), 'admin/laporan') !== false ? 'active' : '' ?>" title="Laporan">
            <i class="fas fa-chart-bar"></i>
            <span class="nav-label">Laporan</span>
          </a>
          <a href="<?= base_url('admin/pengguna') ?>"
            class="<?= strpos(uri_string(), 'admin/pengguna') !== false ? 'active' : '' ?>" title="Pengguna">
            <i class="fas fa-users"></i>
            <span class="nav-label">Pengguna</span>
          </a>

        <?php else: /* produksi */ ?>
          <div class="nav-section">Produksi</div>
          <a href="<?= base_url('produksi') ?>" class="<?= uri_string() === 'produksi' ? 'active' : '' ?>"
            title="Dashboard">
            <i class="fas fa-tachometer-alt"></i>
            <span class="nav-label">Dashboard</span>
          </a>
          <a href="<?= base_url('produksi/pesanan') ?>"
            class="<?= strpos(uri_string(), 'produksi/pesanan') !== false ? 'active' : '' ?>" title="Daftar Pesanan">
            <i class="fas fa-list"></i>
            <span class="nav-label">Daftar Pesanan</span>
          </a>
        <?php endif; ?>
      </nav>

      <div class="sidebar-footer">
        <div class="sidebar-user" style="color:rgba(255,255,255,.5);font-size:12px;margin-bottom:8px;"
          title="<?= get_user_data('nama') ?>">
          <i class="fas fa-user-circle" style="margin-right:6px;"></i>
          <span class="footer-label"><?= get_user_data('nama') ?></span>
        </div>
        <a href="<?= base_url('/') ?>" title="Situs Utama"><i class="fas fa-home"></i><span class="footer-label">Situs
            Utama</span></a>
        <a href="<?= base_url('auth/logout') ?>" class="btn btn-danger btn-sm"
          style="margin-top:10px;width:100%;justify-content:center;"><i class="fas fa-sign-out-alt"></i> Logout</a>
      </div>
    </aside>

    <!-- Main Content -->
    <div class="main-content">
      <div class="topbar">
        <div style="display:flex;align-items:center;gap:12px;">
          <button class="sidebar-toggle" id="menu-toggle" type="button" aria-label="Toggle sidebar">
            <i class="fas fa-bars"></i>
          </button>
          <div class="page-title"><?= $title ?? 'Dashboard' ?></div>
        </div>
        <div class="topbar-user">
          <div class="actor-menu">
            <button class="actor-menu-toggle" type="button" aria-label="Menu Akun" aria-expanded="false">
              <div class="avatar"><?= strtoupper(substr(get_user_data('nama'), 0, 1)) ?></div>
            </button>
            <div class="actor-menu-dropdown" role="menu">
              <a href="<?= base_url('logout') ?>" role="menuitem"><i class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
          </div>
          <div class="topbar-user-info">
            <div style="font-weight:600;font-size:13px;"><?= get_user_data('nama') ?></div>
            <div style="font-size:11px;color:#888;"><?= ucfirst(get_role()) ?></div>
          </div>
        </div>
      </div>

      <div class="content-area">
        <?php if ($this->session->flashdata('success')): ?>
          <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
          </div>
        <?php endif; ?>
        <?php if ($this->session->flashdata('error')): ?>
          <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i>
            <?= $this->session->flashdata('error') ?></div>
        <?php endif; ?>

        <?= isset($content) ? $content : '' ?>
      </div>
    </div>
  </div>
  <script src="<?= base_url('assets/js/app.js') ?>"></script>
  <?php if (isset($extra_js))
    echo $extra_js; ?>
</body>

</html>