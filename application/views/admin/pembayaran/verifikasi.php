<div style="margin-bottom:20px;">
  <a href="<?= base_url('admin/pembayaran') ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i>
    Kembali</a>
</div>

<div class="grid-2" style="grid-template-columns:1fr 400px;gap:30px;">

  <!-- Info Pembayaran & Bukti -->
  <div class="card">
    <div class="card-header">
      <div style="display:flex;justify-content:space-between;align-items:center;">
        <h5 style="margin:0;">Detail Pembayaran</h5>
        <?= status_badge($pembayaran->status_verifikasi) ?>
      </div>
    </div>
    <div class="card-body">
      <div class="grid-2" style="gap:20px;margin-bottom:24px;">
        <div>
          <div style="font-size:12px;color:#888;margin-bottom:4px;">No. Pesanan</div>
          <div style="font-weight:600;font-size:16px;">
            <a href="<?= base_url('admin/pesanan/' . $pembayaran->id_pesanan) ?>" target="_blank"
              style="color:var(--primary);"><?= $pembayaran->kode_pesanan ?> <i class="fas fa-external-link-alt"
                style="font-size:10px;"></i></a>
          </div>
        </div>
        <div>
          <div style="font-size:12px;color:#888;margin-bottom:4px;">Pelanggan</div>
          <div style="font-weight:600;"><?= $pembayaran->nama_pelanggan ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#888;margin-bottom:4px;">Tanggal & Waktu Transfer</div>
          <div style="font-weight:600;"><?= date('d M Y H:i', strtotime($pembayaran->tanggal_bayar)) ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#888;margin-bottom:4px;">Tipe Pembayaran</div>
          <div style="font-weight:600;"><?= strtoupper($pembayaran->tipe_bayar) ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#888;margin-bottom:4px;">Metode Pembayaran</div>
          <div style="font-weight:600;"><?= ucwords($pembayaran->metode) ?>
            <?= $pembayaran->bank_tujuan ? '(' . $pembayaran->bank_tujuan . ')' : '' ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#888;margin-bottom:4px;">Nama Pengirim (Rekening)</div>
          <div style="font-weight:600;"><?= $pembayaran->nama_pengirim ?: '-' ?></div>
        </div>
        <div style="grid-column:1/-1;">
          <div style="font-size:12px;color:#888;margin-bottom:4px;">Nominal Pembayaran</div>
          <div style="font-weight:700;font-size:24px;color:var(--accent);"><?= rupiah($pembayaran->total_bayar) ?></div>
        </div>
      </div>

      <div style="border-top:1px solid var(--border);padding-top:20px;">
        <h6 style="margin-bottom:12px;">Bukti Pembayaran:</h6>
        <?php if ($pembayaran->bukti_bayar && file_exists('./uploads/bukti/' . $pembayaran->bukti_bayar)): ?>
          <div
            style="text-align:center;background:var(--light-bg);padding:10px;border-radius:var(--radius);border:1px solid var(--border);">
            <a href="<?= base_url('uploads/bukti/' . $pembayaran->bukti_bayar) ?>" target="_blank">
              <img src="<?= base_url('uploads/bukti/' . $pembayaran->bukti_bayar) ?>"
                style="max-width:100%;max-height:400px;object-fit:contain;border-radius:4px;">
            </a>
            <div style="margin-top:10px;">
              <a href="<?= base_url('uploads/bukti/' . $pembayaran->bukti_bayar) ?>" target="_blank"
                class="btn btn-outline btn-sm"><i class="fas fa-search-plus"></i> Perbesar Bukti</a>
            </div>
          </div>
        <?php else: ?>
          <div class="alert alert-warning">
            <i class="fas fa-exclamation-triangle"></i> Pelanggan tidak mengunggah bukti transfer atau bukti tidak
            ditemukan.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

  <!-- Form Verifikasi -->
  <div>
    <div class="card" style="position:sticky;top:80px;">
      <div class="card-header">
        <h5>Proses Verifikasi</h5>
      </div>
      <div class="card-body">
        <?php if ($pembayaran->status_verifikasi === 'menunggu'): ?>
          <form method="post" action="">
            <div class="alert alert-info" style="font-size:13px;">
              <i class="fas fa-info-circle"></i> Pastikan dana sebesar
              <strong><?= rupiah($pembayaran->total_bayar) ?></strong> telah masuk ke rekening Anda sebelum menyetujui.
            </div>
            <div class="form-group" style="margin-top:16px;">
              <label class="form-label">Keputusan Verifikasi</label>
              <select name="status_verifikasi" id="status_verifikasi" class="form-control" required
                onchange="toggleCatatan()">
                <option value="">Pilih Keputusan</option>
                <option value="diverifikasi">Setujui (Pembayaran Valid)</option>
                <option value="ditolak">Tolak (Pembayaran Tidak Valid)</option>
              </select>
            </div>
            <div class="form-group" id="box-catatan" style="display:none;">
              <label class="form-label">Alasan Penolakan <span style="color:var(--danger);">*</span></label>
              <textarea name="catatan_verifikasi" id="catatan" class="form-control"
                placeholder="Contoh: Dana belum masuk, nominal tidak sesuai..."></textarea>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:10px;"><i
                class="fas fa-save"></i> Simpan Verifikasi</button>
          </form>
        <?php else: ?>
          <div class="text-center" style="padding:20px 0;">
            <?php if ($pembayaran->status_verifikasi === 'diverifikasi'): ?>
              <i class="fas fa-check-circle" style="font-size:48px;color:var(--success);margin-bottom:16px;"></i>
              <h5 style="color:var(--success);">Pembayaran Disetujui</h5>
            <?php else: ?>
              <i class="fas fa-times-circle" style="font-size:48px;color:var(--danger);margin-bottom:16px;"></i>
              <h5 style="color:var(--danger);">Pembayaran Ditolak</h5>
              <div style="background:var(--light-bg);padding:12px;border-radius:4px;margin-top:12px;font-size:12px;">
                <strong>Alasan:</strong><br>
                <?= $pembayaran->catatan_verifikasi ?>
              </div>
            <?php endif; ?>
            <div style="margin-top:12px;font-size:12px;color:#888;">
              Diverifikasi oleh: Admin
              (<?= !empty($pembayaran->tanggal_verifikasi) ? date('d M Y H:i', strtotime($pembayaran->tanggal_verifikasi)) : '-' ?>)
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>

</div>

<script>
  function toggleCatatan() {
    const status = document.getElementById('status_verifikasi').value;
    const box = document.getElementById('box-catatan');
    const cat = document.getElementById('catatan');
    if (status === 'ditolak') {
      box.style.display = 'block';
      cat.required = true;
    } else {
      box.style.display = 'none';
      cat.required = false;
    }
  }
</script>