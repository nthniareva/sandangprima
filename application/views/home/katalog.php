<?php $this->load->view('templates/pub_header'); ?>

<div style="background:var(--primary);padding:40px;text-align:center;color:#fff;">
  <h1 style="color:var(--accent);">Katalog Produk</h1>
  <div class="breadcrumb" style="justify-content:center;margin-top:10px;">
    <a href="<?= base_url() ?>" style="color:rgba(255,255,255,.6);">Beranda</a>
    <i class="fas fa-chevron-right" style="color:rgba(255,255,255,.4);font-size:11px;"></i>
    <span style="color:var(--accent);">Katalog</span>
  </div>
</div>

<section class="section" style="background:var(--light-bg);">
  <div style="max-width:1200px;margin:0 auto;">

    <!-- Kategori & Filter -->
    <?php
    $KATALOG_KAT = ['Seragam', 'Kemeja', 'Celana', 'Jaket', 'Topi', 'Emblem', 'Kaos', 'Custom Jahit'];
    $currentKat = $filter['kategori'] ?? '';
    $currentQ = $filter['search'] ?? '';
    ?>

    <!-- Search bar -->
    <form method="get" action="<?= base_url('katalog') ?>"
      style="display:flex;gap:8px;align-items:center;margin-bottom:20px;flex-wrap:wrap;">
      <?php if ($currentKat !== ''): ?>
        <input type="hidden" name="kategori" value="<?= htmlspecialchars($currentKat, ENT_QUOTES) ?>">
      <?php endif; ?>
      <input type="text" name="q" class="form-control" placeholder="Cari produk..."
        value="<?= htmlspecialchars($currentQ, ENT_QUOTES) ?>" style="max-width:380px;flex:1;">
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
      <?php if ($currentKat !== '' || $currentQ !== ''): ?>
        <a href="<?= base_url('katalog') ?>" class="btn btn-outline">
          <i class="fas fa-times"></i> Reset
        </a>
      <?php endif; ?>
    </form>

    <!-- Category Tabs -->
    <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:28px;">
      <?php
      $KAT_ICONS = [
        'Semua' => 'fa-th-large',
        'Seragam' => 'fa-user-tie',
        'Kemeja' => 'fa-tshirt',
        'Celana' => 'fa-male',
        'Jaket' => 'fa-wind',
        'Topi' => 'fa-hat-cowboy',
        'Emblem' => 'fa-medal',
        'Kaos' => 'fa-tshirt',
        'Custom Jahit' => 'fa-cut',
      ];
      foreach (array_merge(['Semua'], $KATALOG_KAT) as $kat):
        $isActive = ($kat === 'Semua' && $currentKat === '') || $currentKat === $kat;
        $params = [];
        if ($kat !== 'Semua')
          $params['kategori'] = $kat;
        if ($currentQ !== '')
          $params['q'] = $currentQ;
        $tabUrl = base_url('katalog') . (!empty($params) ? '?' . http_build_query($params) : '');
        $icon = $KAT_ICONS[$kat] ?? 'fa-tag';
        ?>
        <a href="<?= $tabUrl ?>" style="display:inline-flex;align-items:center;gap:6px;padding:9px 20px;border-radius:50px;
                 font-size:13px;font-weight:700;text-decoration:none;transition:all .2s;white-space:nowrap;
                 border:2px solid <?= $isActive ? 'var(--accent)' : 'var(--border)' ?>;
                 background:<?= $isActive ? 'var(--accent)' : '#fff' ?>;
                 color:<?= $isActive ? '#fff' : 'var(--primary)' ?>;
                 box-shadow:<?= $isActive ? '0 2px 10px rgba(0,0,0,.18)' : 'none' ?>;">
          <i class="fas <?= $icon ?>" style="font-size:12px;"></i> <?= $kat ?>
        </a>
      <?php endforeach; ?>
    </div>

    <!-- Hasil -->
    <?php if (!empty($katalog)): ?>
      <p style="color:#888;font-size:13px;margin-bottom:16px;"><?= count($katalog) ?> produk ditemukan</p>
      <div class="product-grid" style="padding:0;">
        <?php foreach ($katalog as $p): ?>
          <div class="product-card">
            <div class="img-wrap">
              <img src="<?= produk_image_url($p->foto, $p->kategori) ?>" alt="<?= $p->nama_produk ?>">
              <span class="badge-stok">
                <?php if ($p->total_stok > 0): ?>
                  <span class="badge badge-success">Stok <?= $p->total_stok ?></span>
                <?php else: ?>
                  <span class="badge badge-danger">Habis</span>
                <?php endif; ?>
              </span>
            </div>
            <div class="card-info">
              <div class="product-cat"><?= $p->kategori ?> · <?= $p->bahan ?></div>
              <div class="product-name"><?= $p->nama_produk ?></div>
              <div class="product-price"><?= rupiah($p->harga) ?></div>
            </div>
            <div class="card-actions">
              <a href="<?= base_url('katalog/' . $p->id_katalog) ?>" class="btn btn-outline"
                style="flex:1;justify-content:center;">
                <i class="fas fa-eye"></i> Detail
              </a>
              <?php if ($p->total_stok > 0 && is_logged_in() && is_pelanggan()): ?>
                <a href="<?= base_url('katalog/' . $p->id_katalog) ?>" class="btn btn-primary"
                  style="flex:1;justify-content:center;">
                  <i class="fas fa-cart-plus"></i> Pesan
                </a>
              <?php elseif (!is_logged_in()): ?>
                <a href="<?= base_url('login/pelanggan') ?>" class="btn btn-primary"
                  style="flex:1;justify-content:center;">Masuk</a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div class="empty-state card">
        <div class="card-body">
          <i class="fas fa-search"></i>
          <h3>Produk Tidak Ditemukan</h3>
          <p>Coba kata kunci atau filter yang berbeda.</p>
          <a href="<?= base_url('katalog') ?>" class="btn btn-primary mt-2">Tampilkan Semua</a>
        </div>
      </div>
    <?php endif; ?>
  </div>
</section>

<?php $this->load->view('templates/pub_footer'); ?>