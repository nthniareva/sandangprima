<?php $this->load->view('templates/pub_header'); ?>

<div class="section" style="background:#f5f5f5; padding:20px 0;">
  <div style="max-width:1280px;width:100%;margin:0 auto;">
    <style>
      .payment-stack {
        display: grid;
        gap: 20px;
      }
    </style>
    <div class="breadcrumb">
      <a href="<?= base_url('pelanggan/pesanan') ?>">Riwayat Pesanan</a>
      <i class="fas fa-chevron-right" style="font-size:11px;"></i>
      <a href="<?= base_url('pelanggan/pesanan/' . $pesanan->id_pesanan) ?>">Detail <?= $pesanan->kode_pesanan ?></a>
      <i class="fas fa-chevron-right" style="font-size:11px;"></i>
      <span>Pembayaran</span>
    </div>

    <div
      style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;flex-wrap:wrap;margin-bottom:24px;">
      <div style="text-align:left;">
        <h2 style="margin-bottom:8px;">Pembayaran Pesanan</h2>
        <div style="font-size:24px;font-weight:700;color:var(--accent);font-family:'Playfair Display',serif;">
          #<?= $pesanan->kode_pesanan ?></div>
      </div>
      <a href="<?= base_url('pelanggan/pesanan') ?>" class="btn btn-outline btn-sm" style="white-space:nowrap;">
        <i class="fas fa-arrow-left"></i> Kembali Pesanan
      </a>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <div class="payment-stack">
      <div class="card" style="background:#ffffff; border:1px solid #e9ecef; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
        <div class="card-header" style="background:#ffffff; border-bottom:1px solid #e9ecef;">
          <h5>Riwayat Pembayaran</h5>
        </div>
        <div class="card-body" style="padding:0;">
          <?php if (!empty($pembayaran_list)): ?>
            <table style="width:100%;font-size:13px;">
              <?php foreach ($pembayaran_list as $pb): ?>
                <tr>
                  <td style="padding:12px 16px;border-bottom:1px solid var(--border);">
                    <div style="font-weight:600;"><?= strtoupper($pb->tipe_bayar) ?> - <?= ucwords($pb->metode) ?></div>
                    <div style="color:#888;font-size:11px;"><?= date('d/m/Y H:i', strtotime($pb->tanggal_bayar)) ?></div>
                  </td>
                  <td style="padding:12px 16px;border-bottom:1px solid var(--border);text-align:right;font-weight:600;">
                    <?= rupiah($pb->total_bayar) ?>
                  </td>
                  <td style="padding:12px 16px;border-bottom:1px solid var(--border);text-align:center;">
                    <?= status_badge($pb->status_verifikasi) ?>
                  </td>
                </tr>
                <?php if ($pb->catatan_verifikasi && $pb->status_verifikasi == 'ditolak'): ?>
                  <tr>
                    <td colspan="3"
                      style="padding:8px 16px 12px;border-bottom:1px solid var(--border);background:#fdedec;color:var(--danger);font-size:12px;">
                      <strong>Alasan Penolakan:</strong> <?= $pb->catatan_verifikasi ?>
                    </td>
                  </tr>
                <?php endif; ?>
              <?php endforeach; ?>
            </table>
          <?php else: ?>
            <div class="empty-state" style="padding:30px 20px;text-align:left;">
              <i class="fas fa-receipt"></i>
              <p class="mt-2">Belum ada riwayat pembayaran.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <div>
        <div class="card" style="background:#ffffff; border:1px solid #e9ecef; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
          <div class="card-header" style="background:#ffffff; border-bottom:1px solid #e9ecef;">
            <h5>Informasi Tagihan</h5>
          </div>
          <div class="card-body">
            <table style="width:100%;font-size:14px;">
              <tr>
                <td style="padding:8px 0;color:#888;border-bottom:1px solid var(--border);">Total Pesanan</td>
                <td style="padding:8px 0;font-weight:600;text-align:right;border-bottom:1px solid var(--border);">
                  <?= rupiah($pesanan->grand_total) ?>
                </td>
              </tr>
              <tr>
                <td style="padding:8px 0;color:#888;border-bottom:1px solid var(--border);">Sudah Dibayar</td>
                <td
                  style="padding:8px 0;font-weight:600;color:var(--success);text-align:right;border-bottom:1px solid var(--border);">
                  <?= rupiah($total_sudah_bayar) ?>
                </td>
              </tr>
              <tr>
                <td style="padding:12px 0;font-size:16px;font-weight:700;border:none;">Sisa Tagihan</td>
                <td
                  style="padding:12px 0;font-size:18px;font-weight:700;color:var(--danger);text-align:right;border:none;">
                  <?= rupiah($sisa_bayar) ?>
                </td>
              </tr>
            </table>

            <?php if ($sisa_bayar <= 0): ?>
              <div class="alert alert-success mt-2" style="justify-content:center;">
                <i class="fas fa-check-circle"></i> Pesanan Lunas
              </div>
            <?php else: ?>
              <div style="margin-top:20px;padding:16px;background:#f8f9fa;border-radius:8px;border:1px solid #e9ecef;">
                <h6 style="margin-bottom:12px;font-size:12px;text-transform:uppercase;color:#888;letter-spacing:1px;">
                  Rekening Tujuan Transfer</h6>
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
                  <div
                    style="width:40px;height:40px;background:#fff;border-radius:6px;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--primary);border:1px solid #e9ecef;">
                    BCA</div>
                  <div>
                    <div style="font-weight:600;font-size:16px;">1234 5678 90</div>
                    <div style="font-size:12px;color:#888;">a.n. Vaelnath</div>
                  </div>
                </div>
                <div style="display:flex;align-items:center;gap:12px;">
                  <div
                    style="width:40px;height:40px;background:#fff;border-radius:6px;display:flex;align-items:center;justify-content:center;font-weight:700;color:var(--primary);border:1px solid #e9ecef;">
                    MDR</div>
                  <div>
                    <div style="font-weight:600;font-size:16px;">0987 6543 21</div>
                    <div style="font-size:12px;color:#888;">a.n. Vaelnath</div>
                  </div>
                </div>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>

      <!-- Form Konfirmasi -->
      <div>
        <div class="card" style="background:#ffffff; border:1px solid #e9ecef; box-shadow:0 2px 8px rgba(0,0,0,0.05);">
          <div class="card-header" style="background:#ffffff; border-bottom:1px solid #e9ecef;">
            <h5>Form Konfirmasi Pembayaran</h5>
          </div>
          <div class="card-body">
            <?php if ($sisa_bayar > 0): ?>
              <form method="post" action="<?= base_url('pelanggan/pembayaran/' . $pesanan->id_pesanan) ?>"
                enctype="multipart/form-data">

                <?php if ($pesanan->jenis_pesanan === 'custom' && empty($is_massal)): ?>
                  <div class="form-group">
                    <label class="form-label">Tipe Pembayaran</label>
                    <select name="tipe_bayar" class="form-control" required>
                      <?php if ($total_sudah_bayar == 0): ?>
                        <option value="dp">Pembayaran DP 50% (<?= rupiah($pesanan->grand_total * 0.5) ?>)</option>
                        <option value="lunas">Langsung Lunas (<?= rupiah($pesanan->grand_total) ?>)</option>
                      <?php else: ?>
                        <option value="pelunasan">Pelunasan Sisa (<?= rupiah($sisa_bayar) ?>)</option>
                      <?php endif; ?>
                    </select>
                  </div>
                <?php else: ?>
                  <input type="hidden" name="tipe_bayar" value="lunas">
                  <div class="alert alert-info" style="font-size:13px;padding:10px;">
                    <i class="fas fa-info-circle"></i>
                    <?= !empty($is_massal)
                      ? 'Pesanan konveksi massal membutuhkan pembayaran lunas penuh'
                      : 'Pesanan siap pakai membutuhkan pembayaran lunas penuh' ?>
                    (<?= rupiah($sisa_bayar) ?>).
                  </div>
                <?php endif; ?>

                <div class="form-group">
                  <label class="form-label">Metode Pembayaran</label>
                  <select name="metode" id="metode" class="form-control" required
                    onchange="toggleTransferFields(this.value)">
                    <option value="transfer">Transfer Bank</option>
                    <option value="tunai">Tunai di Toko</option>
                  </select>
                </div>

                <div id="transfer-fields">
                  <div class="form-group">
                    <label class="form-label">Bank Tujuan</label>
                    <select name="bank_tujuan" class="form-control">
                      <option value="BCA">BCA (1234 5678 90)</option>
                      <option value="Mandiri">Mandiri (0987 6543 21)</option>
                    </select>
                  </div>
                  <div class="form-group">
                    <label class="form-label">No. Rekening Pengirim</label>
                    <input type="text" name="no_rekening" class="form-control" placeholder="Contoh: 11223344">
                  </div>
                  <div class="form-group">
                    <label class="form-label">Nama Pengirim</label>
                    <input type="text" name="nama_pengirim" class="form-control" placeholder="Sesuai nama di rekening">
                  </div>
                  <div class="form-group">
                    <label class="form-label">Upload Bukti Transfer</label>
                    <input type="file" name="bukti_bayar" class="form-control" accept="image/*,application/pdf"
                      style="padding:7px;">
                    <small style="color:#888;">Format JPG, PNG, PDF (Maks 2MB)</small>
                  </div>
                </div>

                <button type="submit" class="btn btn-primary btn-lg mt-2" style="width:100%;justify-content:center;">
                  Kirim Konfirmasi <i class="fas fa-paper-plane"></i>
                </button>
              </form>
            <?php else: ?>
              <div class="empty-state" style="padding:40px 20px;">
                <i class="fas fa-check-circle" style="color:var(--success);"></i>
                <h4>Terima Kasih!</h4>
                <p>Pesanan Anda sudah lunas sepenuhnya.</p>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
  function toggleTransferFields(val) {
    const fields = document.getElementById('transfer-fields');
    const inputs = fields.querySelectorAll('input, select');
    if (val === 'transfer') {
      fields.style.display = 'block';
      inputs.forEach(i => { if (i.name !== 'bukti_bayar') i.required = true; });
    } else {
      fields.style.display = 'none';
      inputs.forEach(i => i.required = false);
    }
  }
</script>

<?php $this->load->view('templates/pub_footer'); ?>