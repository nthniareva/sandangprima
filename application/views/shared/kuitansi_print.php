<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>

<body style="background:#f5f6fa;padding:20px;">
  <div
    style="max-width:760px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;">
    <div style="background:#0f172a;color:#fff;padding:20px;">
      <h2 style="margin:0;">KUITANSI PEMBAYARAN</h2>
      <div style="opacity:.8;font-size:13px;">Vaelnath</div>
    </div>

    <div style="padding:20px;">
      <div style="display:grid;grid-template-columns:1fr 1fr;gap:14px;">
        <div>
          <div style="font-size:12px;color:#6b7280;">No. Pesanan</div>
          <div style="font-weight:700;"><?= $pesanan->kode_pesanan ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#6b7280;">Tanggal Bayar</div>
          <div style="font-weight:700;"><?= date('d M Y H:i', strtotime($pembayaran->tanggal_bayar)) ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#6b7280;">Pelanggan</div>
          <div style="font-weight:700;"><?= $pembayaran->nama_pelanggan ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#6b7280;">Metode</div>
          <div style="font-weight:700;"><?= strtoupper($pembayaran->metode) ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#6b7280;">Tipe Pembayaran</div>
          <div style="font-weight:700;"><?= strtoupper($pembayaran->tipe_bayar) ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#6b7280;">Status Verifikasi</div>
          <div style="font-weight:700;"><?= strtoupper($pembayaran->status_verifikasi) ?></div>
        </div>
      </div>

      <hr style="border:none;border-top:1px solid #e5e7eb;margin:18px 0;">

      <div
        style="display:flex;justify-content:space-between;align-items:center;padding:14px;background:#f8fafc;border-radius:8px;">
        <span style="font-size:14px;color:#334155;">Nominal Diterima</span>
        <strong style="font-size:24px;color:#111827;"><?= rupiah($pembayaran->total_bayar) ?></strong>
      </div>

      <div style="margin-top:20px;display:grid;grid-template-columns:1fr 1fr;gap:20px;">
        <div>
          <div style="font-size:12px;color:#6b7280;">Catatan</div>
          <div><?= $pembayaran->catatan_verifikasi ?: '-' ?></div>
        </div>
        <div style="text-align:right;">
          <div style="font-size:12px;color:#6b7280;">Admin Verifikator</div>
          <div style="font-weight:700;">ID: <?= $pembayaran->diverifikasi_oleh ?: '-' ?></div>
          <div style="font-size:12px;color:#6b7280;">
            <?= !empty($pembayaran->tanggal_verifikasi) ? date('d M Y H:i', strtotime($pembayaran->tanggal_verifikasi)) : '-' ?>
          </div>
        </div>
      </div>

      <div style="margin-top:18px;text-align:right;">
        <button onclick="window.print()"
          style="padding:10px 14px;border:0;background:#0f172a;color:#fff;border-radius:6px;cursor:pointer;">Cetak
          Kuitansi</button>
      </div>
    </div>
  </div>
</body>

</html>
