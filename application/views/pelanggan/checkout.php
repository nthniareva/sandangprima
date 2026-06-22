<?php $this->load->view('templates/pub_header'); ?>

<div class="section" style="background:#f5f5f5; min-height:70vh; padding:20px 0;">
  <div style="max-width:1100px;margin:0 auto;">

    <div style="text-align:center;margin-bottom:30px;">
      <h2 style="color:var(--primary);">Checkout Pesanan</h2>
    </div>

    <form method="post" action="<?= base_url('pelanggan/checkout') ?>" id="form-checkout">
      <div class="card" style="background:#ffffff; border:1px solid #e9ecef; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
        <div class="card-body" style="padding:0;">
          <div style="padding:24px 24px 0 24px;">
            <h5 style="margin-bottom:16px;">Item Pesanan</h5>
          </div>
          <table style="width:100%;">
            <?php foreach ($keranjang as $item): ?>
              <tr>
                <td style="padding:16px 24px;border-top:1px solid var(--border);">
                  <div style="display:flex;align-items:center;gap:12px;">
                    <div
                      style="width:50px;height:50px;background:#eee;border-radius:6px;display:flex;align-items:center;justify-content:center;overflow:hidden;">
                      <img src="<?= produk_image_url($item['foto'], $item['nama_produk']) ?>"
                        style="width:100%;height:100%;object-fit:cover;">
                    </div>
                    <div>
                      <div style="font-weight:600;"><?= $item['nama_produk'] ?></div>
                      <div style="font-size:12px;color:#888;">Ukuran: <?= $item['ukuran'] ?> | Qty:
                        <?= $item['jumlah'] ?>
                      </div>
                    </div>
                  </div>
                </td>
                <td style="padding:16px 24px;border-top:1px solid var(--border);text-align:right;font-weight:600;">
                  <?= rupiah($item['harga_satuan'] * $item['jumlah']) ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </table>

          <div style="padding:24px;border-top:1px solid var(--border);">
            <h5 style="margin-bottom:16px;">Informasi Pengiriman</h5>
            <div class="form-group">
              <label class="form-label">Metode Pengambilan</label>
              <div style="display:flex;gap:16px;flex-wrap:wrap;">
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                  <input type="radio" name="jenis_pengiriman" value="ambil_sendiri" checked
                    onchange="toggleAlamat(this.value)">
                  Ambil di Toko
                </label>
                <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                  <input type="radio" name="jenis_pengiriman" value="diantar" onchange="toggleAlamat(this.value)">
                  Dikirim (Ekspedisi/Kurir)
                </label>
              </div>
            </div>
            <div class="form-group" id="box-alamat" style="display:none;margin-top:20px;">
              <label class="form-label">Alamat Lengkap Pengiriman</label>
              <textarea name="alamat_pengiriman" class="form-control"><?= $pelanggan->alamat ?></textarea>
            </div>
            <div class="form-group" style="margin-top:20px;">
              <label class="form-label">Catatan Pesanan (Opsional)</label>
              <textarea name="catatan" class="form-control" placeholder="Contoh: Tolong dikemas rapi untuk kado..."
                style="min-height:60px;"></textarea>
            </div>
          </div>

          <div style="padding:24px;border-top:1px solid var(--border);">
            <h5 style="margin-bottom:16px;">Kode Kupon / Diskon</h5>
            <?php if (!empty($auto_promo)): ?>
              <div class="alert alert-info" style="margin-bottom:12px;font-size:12px;">
                <i class="fas fa-bolt"></i>
                Promo otomatis tersedia: <strong><?= $auto_promo['nama'] ?></strong>
                (<?= rupiah($auto_promo['nominal']) ?>).
                Sistem akan menerapkan promo terbaik saat pesanan diproses.
              </div>
            <?php endif; ?>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
              <input type="text" id="kode_kupon" class="form-control" placeholder="Masukkan kode kupon"
                style="text-transform:uppercase;max-width:320px;">
              <button type="button" onclick="cekKupon()" class="btn btn-outline" id="btn-kupon">Terapkan</button>
            </div>
            <div id="msg-kupon" style="margin-top:10px;font-size:12px;"></div>
          </div>

          <div style="padding:24px;border-top:1px solid var(--border);background:#f8f9fa;">
            <h5 style="margin-bottom:16px;font-size:18px;">Ringkasan Pembayaran</h5>
            <div class="summary-row">
              <span>Subtotal Produk</span>
              <span><?= rupiah($subtotal) ?></span>
            </div>
            <div class="summary-row" id="row-diskon" style="display:none;color:var(--danger);">
              <span>Diskon Kupon</span>
              <span id="txt-diskon">- Rp 0</span>
            </div>
            <div class="summary-row total" style="margin-top:10px;padding-top:16px;">
              <span>Total Pembayaran</span>
              <span class="val" id="txt-grandtotal"><?= rupiah($subtotal) ?></span>
            </div>

            <input type="hidden" name="id_diskon" id="id_diskon" value="">
            <input type="hidden" name="diskon_nominal" id="diskon_nominal" value="0">
            <input type="hidden" id="subtotal_val" value="<?= $subtotal ?>">

            <div style="margin-top:24px;">
              <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;">Buat
                Pesanan <i class="fas fa-check"></i></button>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</div>

<script>
  function toggleAlamat(val) {
    document.getElementById('box-alamat').style.display = (val === 'diantar') ? 'block' : 'none';
    if (val === 'diantar') document.querySelector('[name=alamat_pengiriman]').required = true;
    else document.querySelector('[name=alamat_pengiriman]').required = false;
  }

  function cekKupon() {
    const kode = document.getElementById('kode_kupon').value.trim();
    const total = document.getElementById('subtotal_val').value;
    const msg = document.getElementById('msg-kupon');
    const btn = document.getElementById('btn-kupon');

    if (!kode) return;

    btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
    btn.disabled = true;

    fetch('<?= base_url("home/cek_diskon") ?>', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: `kode=${kode}&total=${total}`
    })
      .then(res => res.json())
      .then(res => {
        btn.innerHTML = 'Terapkan';
        btn.disabled = false;
        if (res.status === 'ok') {
          msg.innerHTML = `<span style="color:var(--success);"><i class="fas fa-check-circle"></i> ${res.message}</span>`;
          document.getElementById('id_diskon').value = res.id_diskon;
          document.getElementById('diskon_nominal').value = res.nominal;

          document.getElementById('row-diskon').style.display = 'flex';
          document.getElementById('txt-diskon').innerText = '- ' + res.formatted;

          const gt = parseInt(total) - parseInt(res.nominal);
          document.getElementById('txt-grandtotal').innerText = 'Rp ' + gt.toLocaleString('id-ID');
        } else {
          msg.innerHTML = `<span style="color:var(--danger);"><i class="fas fa-times-circle"></i> ${res.message}</span>`;
          batalKupon();
        }
      });
  }

  function batalKupon() {
    document.getElementById('id_diskon').value = '';
    document.getElementById('diskon_nominal').value = 0;
    document.getElementById('row-diskon').style.display = 'none';
    const total = parseInt(document.getElementById('subtotal_val').value);
    document.getElementById('txt-grandtotal').innerText = 'Rp ' + total.toLocaleString('id-ID');
  }

  // Auto apply promo otomatis saat halaman load
  <?php if (!empty($auto_promo)): ?>
  document.addEventListener('DOMContentLoaded', function() {
    var total = <?= $subtotal ?>;
    var diskonNominal = <?= $auto_promo['nominal'] ?>;
    var totalSetelahDiskon = total - diskonNominal;
    
    document.getElementById('row-diskon').style.display = 'flex';
    document.getElementById('txt-diskon').innerHTML = '- Rp ' + diskonNominal.toLocaleString('id-ID');
    document.getElementById('txt-grandtotal').innerHTML = 'Rp ' + totalSetelahDiskon.toLocaleString('id-ID');
    document.getElementById('id_diskon').value = '<?= $auto_promo['id_diskon'] ?? '' ?>';
    document.getElementById('diskon_nominal').value = diskonNominal;
  });
  <?php endif; ?>
</script>

<?php $this->load->view('templates/pub_footer'); ?>