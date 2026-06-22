<?php $this->load->view('templates/pub_header'); ?>

<div style="background:var(--primary);padding:40px;text-align:center;color:#fff;">
  <h1 style="color:var(--accent);">Tentang Vaelnath</h1>
  <div class="breadcrumb" style="justify-content:center;margin-top:10px;">
    <a href="<?= base_url() ?>" style="color:rgba(255,255,255,.6);">Beranda</a>
    <i class="fas fa-chevron-right" style="color:rgba(255,255,255,.4);font-size:11px;"></i>
    <span style="color:var(--accent);">Tentang Kami</span>
  </div>
</div>

<section class="section" style="background:var(--light-bg);">
  <div style="max-width:1000px;margin:0 auto;display:grid;grid-template-columns:1.2fr .8fr;gap:24px;">
    <div class="card">
      <div class="card-body" style="padding:28px;">
        <p
          style="color:var(--accent);font-weight:600;letter-spacing:1px;text-transform:uppercase;font-size:12px;margin-bottom:8px;">
          Profil Perusahaan</p>
        <h2 style="margin-bottom:14px;">Kualitas Jahit yang Bisa Diandalkan</h2>
        <p style="color:#666;line-height:1.8;margin-bottom:14px;">
          Vaelnath adalah layanan konveksi yang berfokus pada kualitas hasil, ketepatan waktu, dan pengalaman
          pelanggan.
          Kami melayani pembuatan pakaian siap pakai maupun pesanan custom untuk kebutuhan personal, komunitas, hingga
          instansi.
        </p>
        <p style="color:#666;line-height:1.8;margin-bottom:0;">
          Dengan tim penjahit berpengalaman dan penggunaan bahan terpilih, kami menjaga setiap detail agar setiap produk
          nyaman dipakai, rapi, dan tahan lama.
        </p>
      </div>
    </div>

    <div class="card">
      <div class="card-body" style="padding:28px;">
        <h3 style="margin-bottom:12px;">Nilai Utama Kami</h3>
        <ul style="margin:0;padding-left:18px;color:#666;line-height:1.9;">
          <li>Kualitas jahit konsisten</li>
          <li>Komunikasi yang jelas dan responsif</li>
          <li>Pengerjaan sesuai timeline</li>
          <li>Harga yang transparan</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section style="background:#fff;padding:26px 40px;">
  <div style="max-width:1000px;margin:0 auto;display:grid;grid-template-columns:repeat(3,1fr);gap:16px;">
    <div class="card">
      <div class="card-body" style="text-align:center;"><i class="fas fa-users"
          style="font-size:22px;color:var(--accent);"></i>
        <h4 style="margin:8px 0 4px;">Tim Profesional</h4>
        <p style="font-size:13px;color:#777;">Ditangani penjahit berpengalaman.</p>
      </div>
    </div>
    <div class="card">
      <div class="card-body" style="text-align:center;"><i class="fas fa-award"
          style="font-size:22px;color:var(--accent);"></i>
        <h4 style="margin:8px 0 4px;">Mutu Terjaga</h4>
        <p style="font-size:13px;color:#777;">QC pada setiap tahapan produksi.</p>
      </div>
    </div>
    <div class="card">
      <div class="card-body" style="text-align:center;"><i class="fas fa-truck"
          style="font-size:22px;color:var(--accent);"></i>
        <h4 style="margin:8px 0 4px;">Pengiriman Aman</h4>
        <p style="font-size:13px;color:#777;">Dikemas rapi dan siap kirim.</p>
      </div>
    </div>
  </div>
</section>

<?php $this->load->view('templates/pub_footer'); ?>
