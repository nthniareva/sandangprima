<div class="print-area">
  <div style="text-align:center;margin-bottom:30px;" class="only-print">
    <h2>Laporan Pendapatan Vaelnath</h2>
    <p>Periode: <?= isset($bulan_arr[(string) $bulan]) ? $bulan_arr[(string) $bulan] : '-' ?>
      <?= isset($tahun) ? $tahun : '' ?>
    </p>
  </div>

  <div class="grid-5" style="margin-bottom:24px;display:grid;grid-template-columns:repeat(5,1fr);gap:12px;">
    <div class="stat-card" style="border:1px solid var(--border);padding:10px;text-align:center;">
      <div class="icon" style="color:var(--accent);"><i class="fas fa-wallet"></i></div>
      <div>
        <div class="label" style="font-size:12px;">Total Pendapatan</div>
        <div class="number" style="font-size:16px;"><?= rupiah($total_pendapatan) ?></div>
      </div>
    </div>
    <div class="stat-card" style="border:1px solid var(--border);padding:10px;text-align:center;">
      <div class="icon" style="color:var(--warning);"><i class="fas fa-hourglass-half"></i></div>
      <div>
        <div class="label" style="font-size:12px;">Pesanan Pending</div>
        <div class="number" style="font-size:16px;"><?= $pesanan_pending ?></div>
      </div>
    </div>
    <div class="stat-card" style="border:1px solid var(--border);padding:10px;text-align:center;">
      <div class="icon" style="color:var(--info);"><i class="fas fa-cogs"></i></div>
      <div>
        <div class="label" style="font-size:12px;">Diproses/Produksi</div>
        <div class="number" style="font-size:16px;"><?= $pesanan_diproses ?></div>
      </div>
    </div>
    <div class="stat-card" style="border:1px solid var(--border);padding:10px;text-align:center;">
      <div class="icon" style="color:var(--success);"><i class="fas fa-check-circle"></i></div>
      <div>
        <div class="label" style="font-size:12px;">Pesanan Selesai</div>
        <div class="number" style="font-size:16px;"><?= $pesanan_selesai ?></div>
      </div>
    </div>
    <div class="stat-card" style="border:1px solid var(--border);padding:10px;text-align:center;">
      <div class="icon" style="color:var(--danger);"><i class="fas fa-times-circle"></i></div>
      <div>
        <div class="label" style="font-size:12px;">Pesanan Batal</div>
        <div class="number" style="font-size:16px;"><?= $pesanan_batal ?></div>
      </div>
    </div>
  </div>

  <div class="card" style="margin-bottom:20px;">
  <div class="card-body" style="padding:20px;">
    <form method="get" action="" style="display:flex;gap:16px;align-items:flex-end;flex-wrap:wrap;justify-content:space-between;">
      <div class="form-group" style="margin:0;">
        <label class="form-label">Pilih Bulan</label>
        <select name="bulan" class="form-control" style="width:200px;">
          <?php
          $bulan_arr = ['01' => 'Januari', '02' => 'Februari', '03' => 'Maret', '04' => 'April', '05' => 'Mei', '06' => 'Juni', '07' => 'Juli', '08' => 'Agustus', '09' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember'];
          foreach ($bulan_arr as $k => $v) {
            $sel = $k == $bulan ? 'selected' : '';
            echo "<option value=\"$k\" $sel>$v</option>";
          }
          ?>
        </select>
      </div>
      <div class="form-group" style="margin:0;">
        <label class="form-label">Pilih Tahun</label>
        <select name="tahun" class="form-control" style="width:150px;">
          <?php
          $thn_skrg = date('Y');
          for ($i = $thn_skrg; $i >= $thn_skrg - 3; $i--) {
            $sel = $i == $tahun ? 'selected' : '';
            echo "<option value=\"$i\" $sel>$i</option>";
          }
          ?>
        </select>
      </div>
      <button type="submit" class="btn btn-primary" style="padding:8px 20px;"><i class="fas fa-filter"></i> Tampilkan Laporan</button>
      <a href="<?= base_url('admin/laporan/export/csv?bulan=' . $bulan . '&tahun=' . $tahun) ?>" class="btn btn-primary" style="padding:8px 20px;"><i class="fas fa-file-csv"></i> CSV</a>
      <a href="<?= base_url('admin/laporan/export/excel?bulan=' . $bulan . '&tahun=' . $tahun) ?>" class="btn btn-primary" style="padding:8px 20px;"><i class="fas fa-file-excel"></i> Excel</a>
      <a href="<?= base_url('admin/laporan/export/pdf?bulan=' . $bulan . '&tahun=' . $tahun) ?>" target="_blank" class="btn btn-primary" style="padding:8px 20px;"><i class="fas fa-file-pdf"></i> PDF</a>
      <button type="button" onclick="window.print()" class="btn btn-primary" style="padding:8px 20px;"><i class="fas fa-print"></i> Cetak</button>
    </form>
  </div>
</div>

  <div class="card no-print" style="margin-bottom:24px;background:var(--info-light);border:1px solid var(--info);">
    <div class="card-body" style="padding:16px;">
      <p style="margin:0;font-size:15px;"><i class="fas fa-info-circle" style="color:var(--info);margin-right:8px;"></i><strong>Periode Laporan:</strong>
        <?= date('d', strtotime($dari)) ?> <?= isset($bulan_arr[$bulan]) ? $bulan_arr[$bulan] : $bulan ?> <?= $tahun ?> -
        <?= date('d', strtotime($sampai)) ?> <?= isset($bulan_arr[$bulan]) ? $bulan_arr[$bulan] : $bulan ?> <?= $tahun ?>
        | <strong>Total Data:</strong> <?= count((array) $pesanan) ?> pesanan
      </p>
    </div>
  </div>

  <div class="card">
    <div class="card-header" style="text-align:center;">
      <h5>Rincian Transaksi Selesai</h5>
    </div>
    <div class="card-body" style="padding:0;">
      <div class="table-wrapper">
        <table class="laporan-table" style="width:100%;border-collapse:collapse;">
          <thead>
            <tr>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Tanggal</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">No. Pesanan</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Pelanggan</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Jenis</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Nominal (Rp)</th>
            </tr>
          </thead>
          <tbody>
            <?php
            $gt = 0;
            foreach ((array) $data_laporan as $dl):
              $gt += $dl->grand_total;
              ?>
              <tr>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= date('d/m/Y', strtotime($dl->tanggal_pesan)) ?></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><strong><?= $dl->kode_pesanan ?></strong></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $dl->nama_pelanggan ?></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $dl->jenis_pesanan == 'custom' ? 'Custom' : 'Siap Pakai' ?></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;font-weight:600;"><?= number_format($dl->grand_total, 0, ',', '.') ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($data_laporan)): ?>
              <tr>
                <td colspan="5" class="text-center" style="padding:30px;">Tidak ada transaksi selesai pada periode ini.</td>
              </tr>
            <?php endif; ?>
          </tbody>
          <?php if (!empty($data_laporan)): ?>
            <tfoot>
              <tr style="background:#f0f0f0;">
                <td colspan="4" style="text-align:right; padding:12px; font-weight:800; font-size:14px; border-top:2px solid #ddd;">TOTAL PENDAPATAN</td>
                <td style="text-align:right; padding:12px; font-weight:800; color:var(--accent); font-size:16px; border-top:2px solid #ddd;"><?= number_format($gt, 0, ',', '.') ?></td>
              </tr>
            </tfoot>
          <?php endif; ?>
        </table>
      </div>
    </div>
  </div>

  <div class="card" style="margin-top:20px;">
    <div class="card-header" style="text-align:center;">
      <h5>Rincian Laporan Pesanan</h5>
    </div>
    <div class="card-body" style="padding:0;">
      <div class="table-wrapper">
        <table class="laporan-table" style="width:100%;border-collapse:collapse;">
          <thead>
            <tr>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Tanggal</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">No. Pesanan</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Pelanggan</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Jenis</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Grand Total (Rp)</th>
              <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Status</th>
            <tr>
          </thead>
          <tbody>
            <?php foreach ((array) $data_laporan_pesanan as $row): ?>
              <tr>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= date('d/m/Y', strtotime($row->tanggal_pesan)) ?></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><strong><?= $row->kode_pesanan ?></strong></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $row->nama_pelanggan ?></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $row->jenis_pesanan == 'custom' ? 'Custom' : 'Siap Pakai' ?></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= number_format($row->grand_total, 0, ',', '.') ?></td>
                <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= status_badge($row->status) ?></td>
              </tr>
            <?php endforeach; ?>
            <?php if (empty($data_laporan_pesanan)): ?>
              <tr>
                <td colspan="6" class="text-center" style="padding:30px;">Tidak ada data pesanan pada periode ini.</td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<style>
  .only-print {
    display: none;
  }

  @media print {
    body * {
      visibility: hidden;
    }

    .sidebar,
    .topbar,
    .card-header .btn,
    .no-print {
      display: none !important;
    }

    .app-wrapper {
      padding: 0 !important;
      margin: 0 !important;
      display: block;
    }

    .main-content {
      margin-left: 0 !important;
      width: 100% !important;
      padding: 0 !important;
    }

    .print-area,
    .print-area * {
      visibility: visible;
    }

    .print-area {
      position: absolute;
      left: 0;
      top: 0;
      width: 100%;
    }

    .only-print {
      display: block;
    }

    .card {
      border: none !important;
      box-shadow: none !important;
    }

    .laporan-table th,
    .laporan-table td {
      border: 1px solid #ccc !important;
      padding: 8px !important;
      text-align: center !important;
    }
  }
</style>
