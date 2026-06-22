<div style="margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;">
  <div style="display:flex;gap:10px;align-items:center;">
    <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Daftar
      Pesanan</a>
    <a href="<?= base_url('admin/pesanan/' . $pesanan->id_pesanan) ?>" class="btn btn-outline btn-sm"><i
        class="fas fa-file-alt"></i> Detail Pesanan</a>
  </div>
  <div style="font-weight:600;">Pesanan #<?= $pesanan->kode_pesanan ?></div>
</div>

<div class="grid-2" style="grid-template-columns:1fr 1fr;gap:24px;align-items:stretch;">
  <div class="card" style="margin-bottom:24px;height:100%;">
    <div class="card-header">
      <h5>Update Status Pesanan</h5>
    </div>
    <div class="card-body" style="display:flex;">
      <form method="post" action="<?= base_url('admin/pesanan/status/' . $pesanan->id_pesanan) ?>"
        style="display:flex;flex-direction:column;width:100%;">
        <div class="form-group">
          <label class="form-label">Status Saat Ini</label>
          <select name="status" class="form-control" required>
            <option value="pending" <?= $pesanan->status == 'pending' ? 'selected' : '' ?>>Pending / Menunggu Pembayaran
            </option>
            <option value="diproses" <?= $pesanan->status == 'diproses' ? 'selected' : '' ?>>Diproses (Admin)</option>
            <option value="produksi" <?= $pesanan->status == 'produksi' ? 'selected' : '' ?>>Masuk Produksi</option>
            <option value="selesai" <?= $pesanan->status == 'selesai' ? 'selected' : '' ?>>Selesai / Dikirim</option>
            <option value="dibatalkan" <?= $pesanan->status == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan</option>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Catatan Status (Opsional)</label>
          <textarea name="catatan" class="form-control"
            placeholder="Contoh: sedang antre produksi"><?= $pesanan->catatan ?></textarea>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:auto;">Update
          Status</button>
      </form>
    </div>
  </div>

  <div class="card" style="margin-bottom:24px;height:100%;">
    <div class="card-header">
      <h5>Tracking Pengiriman</h5>
    </div>
    <div class="card-body" style="display:flex;">
      <form method="post" action="<?= base_url('admin/pesanan/pengiriman/' . $pesanan->id_pesanan) ?>"
        style="display:flex;flex-direction:column;width:100%;">
        <div class="form-group">
          <label class="form-label">No. Resi</label>
          <input type="text" name="no_resi" class="form-control"
            value="<?= isset($pesanan->no_resi) ? $pesanan->no_resi : '' ?>" placeholder="Masukkan nomor resi">
        </div>
        <div class="form-group">
          <label class="form-label">Status Pengiriman</label>
          <select name="status_pengiriman" class="form-control">
            <?php $status_kirim = isset($pesanan->status_pengiriman) ? $pesanan->status_pengiriman : 'belum_dikirim'; ?>
            <option value="belum_dikirim" <?= $status_kirim === 'belum_dikirim' ? 'selected' : '' ?>>Belum Dikirim</option>
            <option value="diproses_kurir" <?= $status_kirim === 'diproses_kurir' ? 'selected' : '' ?>>Diproses Kurir
            </option>
            <option value="dikirim" <?= $status_kirim === 'dikirim' ? 'selected' : '' ?>>Dalam Pengiriman</option>
            <option value="diterima" <?= $status_kirim === 'diterima' ? 'selected' : '' ?>>Diterima Pelanggan</option>
          </select>
        </div>
        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:auto;">Simpan
          Data
          Pengiriman</button>
      </form>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5>Status Pembayaran</h5>
  </div>
  <div class="card-body">
    <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:13px;">
      <span style="color:#888;">Total Tagihan:</span>
      <span style="font-weight:600;"><?= rupiah($pesanan->grand_total) ?></span>
    </div>
    <div style="display:flex;justify-content:space-between;margin-bottom:8px;font-size:13px;">
      <span style="color:#888;">Sudah Dibayar:</span>
      <span style="font-weight:600;color:var(--success);"><?= rupiah($total_bayar) ?></span>
    </div>
    <div
      style="display:flex;justify-content:space-between;margin-bottom:16px;font-size:14px;border-top:1px solid var(--border);padding-top:8px;">
      <span style="font-weight:600;">Sisa Tagihan:</span>
      <span
        style="font-weight:700;color:<?= $sisa_bayar > 0 ? 'var(--danger)' : 'var(--success)' ?>;"><?= rupiah($sisa_bayar) ?></span>
    </div>

    <?php if (!empty($pembayaran)): ?>
      <hr class="divider">
      <h6 style="font-size:12px;margin-bottom:12px;">Riwayat Transfer:</h6>
      <?php foreach ($pembayaran as $pb): ?>
        <div style="background:var(--light-bg);padding:10px;border-radius:4px;margin-bottom:8px;font-size:12px;">
          <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
            <strong style="color:var(--primary);"><?= rupiah($pb->total_bayar) ?></strong>
            <?= status_badge($pb->status_verifikasi) ?>
          </div>
          <div style="color:#666;"><?= date('d/m/y H:i', strtotime($pb->tanggal_bayar)) ?> -
            <?= strtoupper($pb->tipe_bayar) ?>
          </div>
        </div>
      <?php endforeach; ?>
    <?php endif; ?>

    <div style="margin-top:16px;text-align:center;">
      <a href="<?= base_url('admin/pembayaran') ?>" class="btn btn-primary"
        style="width:100%;justify-content:center;">Lihat Data Pembayaran</a>
    </div>
  </div>
</div>