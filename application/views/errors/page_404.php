<?php $this->load->view('templates/pub_header'); ?>

<div
  style="min-height:60vh;display:flex;align-items:center;justify-content:center;text-align:center;padding:60px 20px;">
  <div>
    <div style="font-size:80px;font-weight:800;color:var(--accent);line-height:1;">404</div>
    <h2 style="margin:16px 0 8px;">Halaman Tidak Ditemukan</h2>
    <p style="color:#888;margin-bottom:28px;">Maaf, halaman yang Anda cari tidak tersedia atau telah dipindahkan.</p>
    <a href="<?= base_url() ?>" class="btn btn-primary">
      <i class="fas fa-home"></i> Kembali ke Beranda
    </a>
  </div>
</div>

<?php $this->load->view('templates/pub_footer'); ?>