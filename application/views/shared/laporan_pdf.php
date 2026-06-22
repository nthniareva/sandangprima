<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
  <style>
    @media print {
      .no-print {
        display: none !important;
      }
    }
  </style>
</head>

<body style="background:#f3f4f6;padding:20px;">
  <div
    style="max-width:980px;margin:0 auto;background:#fff;border:1px solid #e5e7eb;border-radius:10px;overflow:hidden;">
    <div style="background:#111827;color:#fff;padding:20px;">
      <h2 style="margin:0;">Laporan Penjualan Vaelnath</h2>
      <div style="font-size:13px;opacity:.85;">Periode <?= date('F', mktime(0, 0, 0, (int) $bulan, 1)) ?> <?= $tahun ?>
      </div>
    </div>

    <div style="padding:20px;">
      <div style="display:flex;justify-content:space-between;margin-bottom:14px;">
        <div>Total transaksi selesai: <strong><?= count((array) $data_laporan) ?></strong></div>
        <div>Total pendapatan: <strong><?= rupiah($total_pendapatan) ?></strong></div>
      </div>

      <div class="table-wrapper" style="border:1px solid #e5e7eb;border-radius:8px;overflow:hidden;">
        <table style="width:100%;border-collapse:collapse;">
          <thead>
            <tr style="background:#f9fafb;">
              <th style="padding:10px;text-align:left;">Tanggal</th>
              <th style="padding:10px;text-align:left;">Kode Pesanan</th>
              <th style="padding:10px;text-align:left;">Pelanggan</th>
              <th style="padding:10px;text-align:left;">Jenis</th>
              <th style="padding:10px;text-align:right;">Grand Total</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ((array) $data_laporan as $row): ?>
              <tr>
                <td style="padding:10px;border-top:1px solid #f0f0f0;">
                  <?= ($ts = strtotime($row->tanggal_pesan)) ? date('d/m/Y', $ts) : '-' ?>
                </td>
                <td style="padding:10px;border-top:1px solid #f0f0f0;"><?= $row->kode_pesanan ?></td>
                <td style="padding:10px;border-top:1px solid #f0f0f0;"><?= $row->nama_pelanggan ?></td>
                <td style="padding:10px;border-top:1px solid #f0f0f0;"><?= strtoupper($row->jenis_pesanan) ?></td>
                <td style="padding:10px;border-top:1px solid #f0f0f0;text-align:right;"><?= rupiah($row->grand_total) ?>
                </td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($data_laporan)): ?>
              <tr>
                <td colspan="5" style="padding:16px;text-align:center;">Tidak ada data transaksi selesai pada periode ini.
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="no-print" style="text-align:right;margin-top:16px;">
        <button onclick="window.print()"
          style="padding:10px 14px;border:0;background:#111827;color:#fff;border-radius:6px;cursor:pointer;">Print /
          Save PDF</button>
      </div>
    </div>
  </div>
</body>

</html>