<?php $this->load->view('templates/pub_header'); ?>

<div class="section bg-light" style="min-height:70vh;">
  <div style="max-width:1100px;margin:0 auto;">

    <div style="text-align:center;margin-bottom:30px;">
      <h2 style="color:var(--primary);">Keranjang Belanja</h2>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php if (!empty($keranjang)): ?>
      <div style="margin-bottom:16px;">
        <a href="<?= base_url('katalog') ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Lanjut
          Belanja</a>
      </div>

      <div class="card">
        <div class="card-body" style="padding:0;">
          <form method="post" action="<?= base_url('pelanggan/keranjang') ?>" id="form-update">
            <input type="hidden" name="action" value="update">
            <div class="table-wrapper">
              <table class="keranjang-table">
                <thead>
                  <tr>
                    <th>Produk</th>
                    <th>Ukuran</th>
                    <th>Harga</th>
                    <th style="width:120px;">Jumlah</th>
                    <th style="text-align:right;">Total</th>
                    <th style="width:50px;"></th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($keranjang as $key => $item): ?>
                    <tr>
                      <td>
                        <div style="display:flex;align-items:center;gap:12px;">
                          <img src="<?= produk_image_url($item['foto'], $item['nama_produk']) ?>" class="product-thumb">
                          <div style="font-weight:600;"><?= $item['nama_produk'] ?></div>
                        </div>
                      </td>
                      <td><span class="badge badge-secondary"><?= $item['ukuran'] ?></span></td>
                      <td><?= rupiah($item['harga_satuan']) ?></td>
                      <td>
                        <input type="hidden" name="key[]" value="<?= $key ?>">
                        <input type="number" name="jumlah[]" value="<?= $item['jumlah'] ?>" min="1" max="10"
                          class="form-control" style="text-align:center;padding:6px;"
                          onchange="document.getElementById('form-update').submit()">
                      </td>
                      <td style="text-align:right;font-weight:600;"><?= rupiah($item['harga_satuan'] * $item['jumlah']) ?>
                      </td>
                      <td style="text-align:center;">
                        <button type="button" onclick="hapusItem('<?= $key ?>')"
                          style="background:none;border:none;color:var(--danger);cursor:pointer;font-size:16px;"><i
                            class="fas fa-trash"></i></button>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </form>

          <div style="padding:24px;background:var(--light-bg);border-top:1px solid var(--border);">
            <h5 style="margin-bottom:16px;font-size:16px;">Ringkasan Pesanan</h5>
            <div class="summary-row">
              <span>Subtotal (<?= count($keranjang) ?> produk)</span>
              <span><?= rupiah($subtotal) ?></span>
            </div>
            <div class="summary-row total" style="margin-top:10px;padding-top:16px;">
              <span>Total Estimasi</span>
              <span class="val"><?= rupiah($subtotal) ?></span>
            </div>
            <p style="font-size:11px;color:#888;margin:12px 0;">Pajak dan biaya pengiriman dihitung saat checkout.</p>
            <a href="<?= base_url('pelanggan/checkout') ?>" class="btn btn-primary btn-lg"
              style="width:100%;justify-content:center;">Checkout <i class="fas fa-arrow-right"></i></a>
          </div>
        </div>
      </div>
    <?php else: ?>
      <div class="card empty-state" style="max-width:500px;margin:0 auto;">
        <i class="fas fa-shopping-cart" style="font-size:60px;color:#ddd;margin-bottom:20px;"></i>
        <h3 style="margin-bottom:10px;">Keranjang Masih Kosong</h3>
        <p style="color:#888;margin-bottom:24px;">Temukan pakaian terbaik kami dan tambahkan ke keranjang.</p>
        <a href="<?= base_url('katalog') ?>" class="btn btn-primary btn-lg">Lihat Katalog</a>
      </div>
    <?php endif; ?>
  </div>
</div>

<form method="post" action="<?= base_url('pelanggan/keranjang') ?>" id="form-hapus" style="display:none;">
  <input type="hidden" name="action" value="hapus">
  <input type="hidden" name="key" id="hapus-key">
</form>

<script>
  function hapusItem(key) {
    if (confirm('Hapus produk ini dari keranjang?')) {
      document.getElementById('hapus-key').value = key;
      document.getElementById('form-hapus').submit();
    }
  }
</script>

<?php $this->load->view('templates/pub_footer'); ?>