<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?? 'Vaelnath' ?></title>
  <meta name="description" content="Vaelnath — Layanan jahit custom dan pakaian berkualitas prima.">
  <link rel="icon" href="<?= base_url('assets/images/favicon.png') ?>">
  <link rel="stylesheet"
    href="<?= base_url('assets/css/style.css?v=' . @filemtime(FCPATH . 'assets/css/style.css')) ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <?php if (isset($extra_css))
    echo $extra_css; ?>
</head>

<body class="pub-page">
  <!-- Public Navbar -->
  <nav class="pub-navbar">
    <a href="<?= base_url() ?>" class="brand">Vaelnath</a>
    <?php $custom_link = (is_logged_in() && is_pelanggan()) ? base_url('pelanggan/custom') : base_url('login?redirect=pelanggan/custom'); ?>
    <div class="pub-nav">
      <a href="<?= base_url() ?>"
        class="<?= (uri_string() === '' || uri_string() === 'home/index') ? 'active' : '' ?>">Beranda</a>
      <a href="<?= base_url('katalog') ?>"
        class="<?= strpos(uri_string(), 'katalog') !== false ? 'active' : '' ?>">Katalog</a>
      <a href="<?= $custom_link ?>" class="<?= strpos(uri_string(), 'custom') !== false ? 'active' : '' ?>">Jahit
        Custom</a>
      <a href="<?= base_url('tentang') ?>">Tentang</a>
      <a href="<?= base_url('kontak') ?>">Kontak</a>
      <?php if (is_logged_in()): ?>
        <?php if (is_pelanggan()): ?>
          <a href="<?= base_url('pelanggan/keranjang') ?>" style="position:relative">
            <i class="fas fa-shopping-bag"></i>
            <?php $kr = $this->session->userdata('keranjang') ?: [];
            if (count($kr) > 0): ?>
              <span
                style="position:absolute;top:14px;right:6px;background:var(--accent);color:#fff;border-radius:50%;width:16px;height:16px;font-size:10px;display:flex;align-items:center;justify-content:center;"><?= count($kr) ?></span>
            <?php endif; ?>
          </a>
        <?php endif; ?>
        <div class="actor-menu actor-menu-public">
          <button class="actor-menu-toggle" type="button" aria-label="Menu Akun" aria-expanded="false">
            <div class="avatar"><?= strtoupper(substr(get_user_data('nama'), 0, 1)) ?></div>
          </button>
          <div class="actor-menu-dropdown" role="menu">
            <?php if (is_pelanggan()): ?>
              <a href="<?= base_url('pelanggan') ?>" role="menuitem"><i class="fas fa-home"></i> Dashboard Pelanggan</a>
            <?php elseif (is_admin()): ?>
              <a href="<?= base_url('admin') ?>" role="menuitem"><i class="fas fa-cog"></i> Dashboard Admin</a>
            <?php elseif (is_produksi()): ?>
              <a href="<?= base_url('produksi') ?>" role="menuitem"><i class="fas fa-tachometer-alt"></i> Dashboard
                Produksi</a>
            <?php endif; ?>
            <a href="<?= base_url('logout') ?>" role="menuitem" class="logout-item"><i class="fas fa-sign-out-alt"></i>
              Logout</a>
          </div>
        </div>
      <?php else: ?>
        <a href="<?= base_url('login') ?>" class="btn btn-outline btn-sm">Masuk</a>
        <!-- <a href="<?= base_url('register') ?>" class="btn btn-primary btn-sm">Daftar</a> -->
      <?php endif; ?>
    </div>
  </nav>