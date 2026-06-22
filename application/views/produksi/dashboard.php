<div class="grid-3" style="margin-bottom:24px;gap:24px;">
  <div class="stat-card" style="min-height:120px;display:flex;align-items:center;gap:16px;">
    <div class="icon" style="color:var(--warning);font-size:32px;"><i class="fas fa-industry"></i></div>
    <div>
      <div class="label" style="font-size:13px;">Sedang Diproduksi</div>
      <div class="number" style="font-size:22px;font-weight:700;line-height:1.2;min-height:32px;">
        <?= $pesanan_produksi ?>
      </div>
    </div>
  </div>
  <div class="stat-card" style="min-height:120px;display:flex;align-items:center;gap:16px;">
    <div class="icon" style="color:var(--info);font-size:32px;"><i class="fas fa-boxes"></i></div>
    <div>
      <div class="label" style="font-size:13px;">Stok Menipis</div>
      <div class="number" style="font-size:22px;font-weight:700;line-height:1.2;min-height:32px;">
        <?= $stok_menipis ?>
      </div>
    </div>
  </div>
  <div class="stat-card" style="min-height:120px;display:flex;align-items:center;gap:16px;">
    <div class="icon" style="color:var(--success);font-size:32px;"><i class="fas fa-check-circle"></i></div>
    <div>
      <div class="label" style="font-size:13px;">Produksi Selesai (Bulan Ini)</div>
      <div class="number" style="font-size:22px;font-weight:700;line-height:1.2;min-height:32px;">
        <?= $produksi_selesai_bulan ?>
      </div>
    </div>
  </div>
</div>

<style>
  .antrean-table th,
  .antrean-table td {
    text-align: center;
    vertical-align: middle;
    /* border-right: 1px solid #e3e8ef; */
  }

  .antrean-table th:last-child,
  .antrean-table td:last-child {
    border-right: none;
  }

  .antrean-table tbody td {
    border-top: 1px solid #eef2f7;
  }
</style>

<div class="card">
  <div class="card-header">
    <h5 style="margin:0;"><i class="fas fa-clipboard-list text-primary"></i> Antrean Produksi (Custom)</h5>
    <a href="<?= base_url('produksi/pesanan') ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="antrean-table" style="font-size:13px;">
        <thead>
          <tr>
            <th>Kode Pesanan</th>
            <th>Tgl Pesan</th>
            <th>Tenggat / Estimasi Selesai</th>
            <th style="text-align:center;">Status</th>
            <th style="width:100px;text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach (array_slice($antrean_produksi, 0, 10) as $p): ?>
            <tr>
              <td><strong><?= $p->kode_pesanan ?></strong></td>
              <td>
                <?php if (!empty($p->tanggal_pesan)): ?>
                  <?= date('d/m/Y', strtotime($p->tanggal_pesan)) ?>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td>
                <?php if ($p->tanggal_selesai_est): ?>
                  <?php
                  $diff = (strtotime($p->tanggal_selesai_est) - time()) / (60 * 60 * 24);
                  if ($diff < 3 && $diff >= 0)
                    echo '<span style="color:var(--danger);font-weight:600;"><i class="fas fa-exclamation-circle"></i> ' . date('d M Y', strtotime($p->tanggal_selesai_est)) . ' (H-' . round($diff) . ')</span>';
                  else if ($diff < 0)
                    echo '<span style="color:var(--danger);font-weight:700;"><i class="fas fa-exclamation-triangle"></i> TERLAMBAT</span>';
                  else
                    echo date('d M Y', strtotime($p->tanggal_selesai_est));
                  ?>
                <?php else: ?>
                  -
                <?php endif; ?>
              </td>
              <td style="text-align:center;"><?= status_badge($p->status) ?></td>
              <td style="text-align:center;"><a href="<?= base_url('produksi/pesanan/' . $p->id_pesanan) ?>"
                  class="btn btn-primary btn-sm"><i class="fas fa-arrow-right"></i> Proses</a></td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($antrean_produksi)): ?>
            <tr>
              <td colspan="5" class="text-center" style="padding:30px;">Tidak ada pesanan custom yang masuk antrean
                produksi.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>