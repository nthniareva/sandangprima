<?php $this->load->view('templates/pub_header'); ?>
<?php $custom_link = (is_logged_in() && is_pelanggan()) ? base_url('pelanggan/custom') : base_url('login/pelanggan?redirect=pelanggan/custom'); ?>

<!-- Hero Section -->
<section class="hero">
  <div class="hero-content">
    <p class="hero-kicker">✦ Vaelnath Signature Tailoring</p>
    <h1>Rancang <span>Gaya Anda</span>,<br>Jahit Dengan <span>Presisi</span></h1>
    <p>Layanan jahit custom dan pakaian siap pakai premium, dikerjakan oleh tim berpengalaman dengan standar finishing
      rapi.
    </p>
    <div class="hero-btns">
      <a href="<?= base_url('katalog') ?>" class="btn btn-primary btn-lg">
        <i class="fas fa-tshirt"></i> Lihat Katalog
      </a>
      <a href="<?= $custom_link ?>" class="btn btn-outline btn-lg" style="border-color:#fff;color:#fff;">
        <i class="fas fa-ruler"></i> Jahit Custom
      </a>
    </div>
  </div>
</section>

<!-- Stats Bar -->
<div class="stats-strip">
  <div class="stats-grid">
    <div class="stats-item">
      <div class="stats-value">500+</div>
      <div class="stats-label">Pelanggan Puas</div>
    </div>
    <div class="stats-item">
      <div class="stats-value">10+</div>
      <div class="stats-label">Tahun Pengalaman</div>
    </div>
    <div class="stats-item">
      <div class="stats-value">50+</div>
      <div class="stats-label">Model Pakaian</div>
    </div>
    <div class="stats-item">
      <div class="stats-value">100%</div>
      <div class="stats-label">Garansi Kualitas</div>
    </div>
  </div>
</div>

<!-- Featured Products -->
<section class="section" style="background:var(--light-bg);">
  <div style="max-width:1200px;margin:0 auto;">
    <div class="section-title">
      <p style="color:var(--accent);font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:2px;">Koleksi
        Kami</p>
      <h2>Produk Unggulan</h2>
      <div class="section-divider"></div>
    </div>
    <p style="text-align:center;color:#888;font-size:12px;margin-bottom:12px;">Geser ke samping untuk melihat produk
      lainnya</p>
    <div class="product-scroll-row">
      <?php if (!empty($katalog)): ?>
        <?php foreach (array_slice($katalog, 0, 8) as $p): ?>
          <div class="product-card product-scroll-item">
            <div class="img-wrap">
              <img src="<?= produk_image_url($p->foto, $p->kategori) ?>" alt="<?= $p->nama_produk ?>">
              <span class="badge-stok">
                <?php if ($p->total_stok > 0): ?>
                  <span class="badge badge-success">Stok Ada</span>
                <?php else: ?>
                  <span class="badge badge-danger">Habis</span>
                <?php endif; ?>
              </span>
            </div>
            <div class="card-info">
              <div class="product-cat"><?= $p->kategori ?></div>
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
                <a href="<?= base_url('login/pelanggan') ?>" class="btn btn-primary" style="flex:1;justify-content:center;">
                  <i class="fas fa-sign-in-alt"></i> Masuk
                </a>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="empty-state" style="width:100%;">
          <i class="fas fa-tshirt"></i>
          <p>Belum ada produk tersedia</p>
        </div>
      <?php endif; ?>
    </div>
    <div style="text-align:center;margin-top:32px;">
      <a href="<?= base_url('katalog') ?>" class="btn btn-dark btn-lg">
        Lihat Semua Produk <i class="fas fa-arrow-right"></i>
      </a>
    </div>
  </div>
</section>

<!-- Services -->
<section class="section bg-light">
  <div style="max-width:1100px;margin:0 auto;">
    <div class="section-title">
      <p style="color:var(--accent);font-size:13px;font-weight:600;text-transform:uppercase;letter-spacing:2px;">Kenapa
        Kami?</p>
      <h2>Layanan Terbaik Kami</h2>
      <div class="section-divider"></div>
    </div>
    <div class="grid-4">
      <div style="text-align:center;padding:30px 20px;">
        <div
          style="width:64px;height:64px;background:var(--light-bg);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;color:var(--accent);">
          <i class="fas fa-ruler-combined"></i>
        </div>
        <h4 style="margin-bottom:8px;">Ukuran Custom</h4>
        <p style="color:#888;font-size:13px;">Jahit sesuai ukuran badan Anda dengan presisi tinggi untuk hasil terbaik.
        </p>
      </div>
      <div style="text-align:center;padding:30px 20px;">
        <div
          style="width:64px;height:64px;background:var(--light-bg);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;color:var(--accent);">
          <i class="fas fa-gem"></i>
        </div>
        <h4 style="margin-bottom:8px;">Bahan Premium</h4>
        <p style="color:#888;font-size:13px;">Menggunakan bahan pilihan berkualitas tinggi yang nyaman dan tahan lama.
        </p>
      </div>
      <div style="text-align:center;padding:30px 20px;">
        <div
          style="width:64px;height:64px;background:var(--light-bg);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;color:var(--accent);">
          <i class="fas fa-clock"></i>
        </div>
        <h4 style="margin-bottom:8px;">Tepat Waktu</h4>
        <p style="color:#888;font-size:13px;">Komitmen menyelesaikan pesanan sesuai jadwal yang telah disepakati.</p>
      </div>
      <div style="text-align:center;padding:30px 20px;">
        <div
          style="width:64px;height:64px;background:var(--light-bg);border-radius:50%;display:flex;align-items:center;justify-content:center;margin:0 auto 16px;font-size:26px;color:var(--accent);">
          <i class="fas fa-shield-alt"></i>
        </div>
        <h4 style="margin-bottom:8px;">Garansi Kualitas</h4>
        <p style="color:#888;font-size:13px;">Jaminan kepuasan pelanggan dengan layanan revisi tanpa biaya tambahan.</p>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section style="background:var(--primary);padding:70px 40px;text-align:center;">
  <h2 style="color:var(--white);font-size:36px;margin-bottom:12px;">Siap Memesan Pakaian Custom?</h2>
  <p
    style="color:rgba(255,255,255,.7);font-size:16px;margin-bottom:32px;max-width:500px;margin-left:auto;margin-right:auto;">
    Hitung estimasi harga sekarang dan mulai perjalanan fashion Anda bersama kami.
  </p>
  <div style="display:flex;gap:16px;justify-content:center;flex-wrap:wrap;">
    <a href="<?= $custom_link ?>" class="btn btn-primary btn-lg">
      <i class="fas fa-ruler"></i> Pesan Custom Sekarang
    </a>
    <a href="<?= base_url('kontak') ?>" class="btn btn-lg"
      style="background:transparent;border:2px solid rgba(255,255,255,.4);color:#fff;">
      <i class="fas fa-phone"></i> Hubungi Kami
    </a>
  </div>
</section>

<?php $this->load->view('templates/pub_footer'); ?>