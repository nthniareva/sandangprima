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
    style="max-width:900px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;">
    <div style="background:#111827;color:#fff;padding:20px;">
      <h2 style="margin:0;">Vaelnath</h2>
      <div style="opacity:.8;font-size:13px;">Dokumen Nota / Struk Pesanan</div>
    </div>

    <div style="padding:20px;">
      <div style="display:flex;justify-content:space-between;gap:20px;flex-wrap:wrap;">
        <div>
          <div style="font-size:12px;color:#6b7280;">Kode Nota</div>
          <div style="font-weight:700;"><?= $nota->kode_nota ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#6b7280;">Kode Pesanan</div>
          <div style="font-weight:700;"><?= $pesanan->kode_pesanan ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#6b7280;">Tanggal</div>
          <div style="font-weight:700;"><?= date('d M Y', strtotime($nota->tanggal)) ?></div>
        </div>
      </div>

      <hr style="border:none;border-top:1px solid #e5e7eb;margin:18px 0;">

      <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;">
        <div>
          <div style="font-size:12px;color:#6b7280;">Pelanggan</div>
          <div style="font-weight:700;"><?= $pesanan->nama_pelanggan ?></div>
          <div style="font-size:13px;"><?= $pesanan->no_hp ?></div>
          <div style="font-size:13px;"><?= $pesanan->email ?></div>
        </div>
        <div>
          <div style="font-size:12px;color:#6b7280;">Alamat Pengiriman</div>
          <div><?= nl2br($pesanan->alamat_pengiriman ?: $pesanan->alamat) ?></div>
        </div>
      </div>

      <div class="table-wrapper" style="margin-top:18px;border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;">
          <thead>
            <tr style="background:#f9fafb;">
              <th style="text-align:left;padding:10px;">Item</th>
              <th style="text-align:center;padding:10px;width:80px;">Qty</th>
              <th style="text-align:right;padding:10px;width:140px;">Harga</th>
              <th style="text-align:right;padding:10px;width:140px;">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ((array) $detail as $d): ?>
              <tr>
                <td style="padding:10px;border-top:1px solid #f0f0f0;"><?= $d->nama_item ?></td>
                <td style="padding:10px;border-top:1px solid #f0f0f0;text-align:center;"><?= $d->jumlah ?></td>
                <td style="padding:10px;border-top:1px solid #f0f0f0;text-align:right;"><?= rupiah($d->harga_satuan) ?>
                </td>
                <td style="padding:10px;border-top:1px solid #f0f0f0;text-align:right;"><?= rupiah($d->total_harga) ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>

      <div style="margin-top:16px;display:flex;justify-content:flex-end;">
        <div style="width:320px;">
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
            <span>Subtotal</span><strong><?= rupiah($pesanan->total_harga) ?></strong></div>
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;">
            <span>Diskon</span><strong><?= rupiah($pesanan->diskon_nominal) ?></strong></div>
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><span>Grand
              Total</span><strong><?= rupiah($pesanan->grand_total) ?></strong></div>
          <div style="display:flex;justify-content:space-between;margin-bottom:6px;"><span>Total
              Bayar</span><strong><?= rupiah($nota->total_bayar) ?></strong></div>
          <div style="display:flex;justify-content:space-between;"><span>Sisa
              Bayar</span><strong><?= rupiah($nota->sisa_bayar) ?></strong></div>
        </div>
      </div>

      <div style="margin-top:18px;text-align:right;">
        <button onclick="window.print()"
          style="padding:10px 14px;border:0;background:#111827;color:#fff;border-radius:6px;cursor:pointer;">Cetak
          Dokumen</button>
      </div>
    </div>
  </div>
</body>

</html>
