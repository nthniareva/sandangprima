<div class="grid-4" style="margin-bottom:24px;">
  <div class="stat-card">
    <div class="icon" style="color:var(--info);"><i class="fas fa-shopping-cart"></i></div>
    <div>
      <div class="label">Pesanan Baru</div>
      <div class="number"><?= $pesanan_pending ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon" style="color:var(--warning);"><i class="fas fa-industry"></i></div>
    <div>
      <div class="label">Sedang Produksi</div>
      <div class="number"><?= $pesanan_produksi ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon" style="color:var(--success);"><i class="fas fa-check-circle"></i></div>
    <div>
      <div class="label">Pesanan Selesai</div>
      <div class="number"><?= $pesanan_selesai ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon" style="color:var(--accent);"><i class="fas fa-wallet"></i></div>
    <div>
      <div class="label">Pendapatan Bulan Ini</div>
      <div class="number" style="font-size:20px;"><?= rupiah($pendapatan_bulan) ?></div>
    </div>
  </div>
</div>

<div class="grid-2" style="gap:24px;">
  <div class="card">
    <div class="card-header">
      <h5><i class="fas fa-bell text-warning"></i> Menunggu Verifikasi Pembayaran</h5>
      <a href="<?= base_url('admin/pembayaran') ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body" style="padding:0;">
      <?php if ($pembayaran_pending > 0): ?>
        <div style="padding:20px;text-align:center;">
          <h3 style="color:var(--danger);"><?= $pembayaran_pending ?></h3>
          <p style="color:#888;">Pembayaran menunggu verifikasi Anda.</p>
          <a href="<?= base_url('admin/pembayaran') ?>" class="btn btn-primary mt-2">Verifikasi Sekarang</a>
        </div>
      <?php else: ?>
        <div class="empty-state" style="padding:30px;">
          <i class="fas fa-check-circle" style="color:var(--success);font-size:32px;"></i>
          <p class="mt-2">Semua pembayaran telah diverifikasi.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <h5><i class="fas fa-shopping-bag text-primary"></i> Pesanan Baru Masuk</h5>
      <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
    </div>
    <div class="card-body" style="padding:0;">
      <?php if (!empty($pesanan_terbaru)): ?>
        <div class="table-wrapper">
          <table style="font-size:13px;">
            <?php foreach (array_slice($pesanan_terbaru, 0, 5) as $p): ?>
              <tr>
                <td><strong><?= $p->kode_pesanan ?></strong><br><span
                    style="color:#888;font-size:11px;"><?= date('d/m/Y H:i', strtotime($p->tanggal_pesan)) ?></span></td>
                <td><?= $p->nama_pelanggan ?></td>
                <td style="text-align:right;font-weight:600;"><?= rupiah($p->grand_total) ?></td>
                <td style="text-align:center;"><a href="<?= base_url('admin/pesanan/' . $p->id_pesanan) ?>"
                    class="btn btn-primary btn-sm"><i class="fas fa-arrow-right"></i></a></td>
              </tr>
            <?php endforeach; ?>
          </table>
        </div>
      <?php else: ?>
        <div class="empty-state" style="padding:30px;">
          <i class="fas fa-box-open" style="font-size:32px;"></i>
          <p class="mt-2">Belum ada pesanan baru hari ini.</p>
        </div>
      <?php endif; ?>
    </div>
  </div>
</div>

<div class="card mt-3">
  <div class="card-header">
    <h5>Statistik Cepat</h5>
  </div>
  <div class="card-body">
    <div class="grid-4 text-center" style="gap:16px;">
      <div style="padding:20px;background:var(--light-bg);border-radius:var(--radius);border:1px solid var(--border);">
        <i class="fas fa-tshirt" style="font-size:24px;color:var(--primary);margin-bottom:10px;"></i>
        <div style="font-weight:700;font-size:20px;"><?= $total_katalog ?></div>
        <div style="font-size:12px;color:#888;">Total Katalog</div>
      </div>
      <div style="padding:20px;background:var(--light-bg);border-radius:var(--radius);border:1px solid var(--border);">
        <i class="fas fa-users" style="font-size:24px;color:var(--info);margin-bottom:10px;"></i>
        <div style="font-weight:700;font-size:20px;"><?= $total_pelanggan ?></div>
        <div style="font-size:12px;color:#888;">Total Pelanggan</div>
      </div>
      <div style="padding:20px;background:var(--light-bg);border-radius:var(--radius);border:1px solid var(--border);">
        <i class="fas fa-layer-group" style="font-size:24px;color:var(--accent);margin-bottom:10px;"></i>
        <div style="font-weight:700;font-size:20px;"><?= $total_pesanan ?></div>
        <div style="font-size:12px;color:#888;">Total Pesanan</div>
      </div>
      <div style="padding:20px;background:var(--light-bg);border-radius:var(--radius);border:1px solid var(--border);">
        <i class="fas fa-chart-line" style="font-size:24px;color:var(--success);margin-bottom:10px;"></i>
        <div style="font-weight:700;font-size:20px;"><?= count($statistik_bulanan) ?></div>
        <div style="font-size:12px;color:#888;">Bulan Aktif Transaksi</div>
      </div>
    </div>
  </div>
</div>

