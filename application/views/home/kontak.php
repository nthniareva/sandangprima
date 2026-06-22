<?php $this->load->view('templates/pub_header'); ?>

<div style="background:var(--primary);padding:40px;text-align:center;color:#fff;">
  <h1 style="color:var(--accent);">Kontak Kami</h1>
  <div class="breadcrumb" style="justify-content:center;margin-top:10px;">
    <a href="<?= base_url() ?>" style="color:rgba(255,255,255,.6);">Beranda</a>
    <i class="fas fa-chevron-right" style="color:rgba(255,255,255,.4);font-size:11px;"></i>
    <span style="color:var(--accent);">Kontak</span>
  </div>
</div>

<section class="section" style="background:var(--light-bg);">
  <div style="max-width:1000px;margin:0 auto;display:grid;grid-template-columns:1fr 1fr;gap:24px;">
    <div class="card">
      <div class="card-body" style="padding:28px;">
        <h3 style="margin-bottom:14px;">Informasi Kontak</h3>
        <p style="margin-bottom:10px;color:#666;"><i class="fas fa-map-marker-alt"
            style="color:var(--accent);margin-right:8px;"></i>Alamat: Vaelnath, Indonesia</p>
        <p style="margin-bottom:10px;color:#666;"><i class="fas fa-phone"
            style="color:var(--accent);margin-right:8px;"></i>Telepon: 08xx-xxxx-xxxx</p>
        <p style="margin-bottom:10px;color:#666;"><i class="fas fa-envelope"
            style="color:var(--accent);margin-right:8px;"></i>Email: info@Vaelnath.com</p>
        <p style="margin-bottom:0;color:#666;"><i class="fas fa-clock"
            style="color:var(--accent);margin-right:8px;"></i>Jam Operasional: Senin - Sabtu, 08.00 - 17.00</p>
      </div>
    </div>

    <div class="card">
      <div class="card-body" style="padding:28px;">
        <h3 style="margin-bottom:14px;">Butuh Bantuan Cepat?</h3>
        <p style="color:#666;line-height:1.8;margin-bottom:16px;">
          Untuk konsultasi pesanan custom, ketersediaan produk, atau status pesanan,
          silakan hubungi tim kami. Kami siap membantu Anda.
        </p>
        <a href="<?= base_url('katalog') ?>" class="btn btn-primary" style="margin-right:8px;">
          <i class="fas fa-tshirt"></i> Lihat Katalog
        </a>
        <a href="<?= base_url('login/pelanggan') ?>" class="btn btn-outline">
          <i class="fas fa-user"></i> Masuk Akun
        </a>
      </div>
    </div>
  </div>
</section>

<?php $this->load->view('templates/pub_footer'); ?>