<aside class="pelanggan-sidebar-panel">
  <div class="ps-brand">
    <div class="ps-brand-name">Vaelnath</div>
    <div class="ps-brand-sub">Panel Pelanggan</div>
  </div>

  <nav class="ps-nav">
    <div class="ps-section">Menu Utama</div>
    <a href="<?= base_url('pelanggan') ?>" class="<?= uri_string() === 'pelanggan' ? 'active' : '' ?>">
      <i class="fas fa-home"></i>
      <span>Dashboard</span>
    </a>
    <a href="<?= base_url('pelanggan/profil') ?>" class="<?= uri_string() === 'pelanggan/profil' ? 'active' : '' ?>">
      <i class="fas fa-user"></i>
      <span>Profil Saya</span>
    </a>
    <a href="<?= base_url('pelanggan/pesanan') ?>"
      class="<?= strpos(uri_string(), 'pelanggan/pesanan') !== false ? 'active' : '' ?>">
      <i class="fas fa-shopping-bag"></i>
      <span>Riwayat Pesanan</span>
    </a>
  </nav>

  <div class="ps-footer">
    <div class="ps-user" title="<?= get_user_data('nama') ?>">
      <i class="fas fa-user-circle"></i>
      <span class="ps-user-name"><?= get_user_data('nama') ?></span>
    </div>
    <a href="<?= base_url('/') ?>" class="ps-home-link">
      <i class="fas fa-home"></i>
      <span>Situs Utama</span>
    </a>
    <a href="<?= base_url('logout') ?>" class="btn btn-danger btn-sm ps-logout-btn">
      <i class="fas fa-sign-out-alt"></i>
      Logout
    </a>
  </div>
</aside>