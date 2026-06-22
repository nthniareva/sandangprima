<!-- <div class="page-header" style="margin-bottom:24px;display:flex;justify-content:flex-end;align-items:center;">
  <a href="<?= base_url('admin/stok/tambah') ?>" class="btn btn-primary"><i class="fas fa-plus-circle"></i> Tambah Stok Baru</a>
</div> -->

<!-- Stat Cards -->
<div class="grid-4" style="margin-bottom:24px;">
  <?php
  $total_stok = 0;
  $stok_aman = 0;
  $stok_menipis = 0;
  $stok_habis = 0;
  foreach ($stok as $s) {
    $total_stok += $s->jumlah;
    if ($s->jumlah > 10)
      $stok_aman++;
    elseif ($s->jumlah > 0)
      $stok_menipis++;
    else
      $stok_habis++;
  }
  ?>
  <div class="stat-card">
    <div class="icon" style="color:var(--primary);"><i class="fas fa-cubes"></i></div>
    <div>
      <div class="label">Total Item Stok</div>
      <div class="number"><?= count($stok) ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon" style="color:var(--success);"><i class="fas fa-check-circle"></i></div>
    <div>
      <div class="label">Stok Aman</div>
      <div class="number"><?= $stok_aman ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon" style="color:var(--warning);"><i class="fas fa-exclamation-triangle"></i></div>
    <div>
      <div class="label">Stok Menipis</div>
      <div class="number"><?= $stok_menipis ?></div>
    </div>
  </div>
  <div class="stat-card">
    <div class="icon" style="color:var(--danger);"><i class="fas fa-times-circle"></i></div>
    <div>
      <div class="label">Stok Habis</div>
      <div class="number"><?= $stok_habis ?></div>
    </div>
  </div>
</div>

<div class="card">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
    <h5 style="margin:0;display:flex;align-items:center;gap:8px;">
      <i class="fas fa-list" style="font-size:18px;color:var(--primary);"></i>
      Data Stok Produk
    </h5>
    <a href="<?= base_url('admin/stok/tambah') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Stok</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Produk / Kategori</th>
            <th style="text-align:center;">Ukuran</th>
            <th style="text-align:center;">Jumlah</th>
            <th style="text-align:center;">Status</th>
            <th style="width:80px;text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($stok as $s): ?>
            <tr>
              <td style="text-align:center;">
                <strong><?= $s->nama_produk ?></strong><br>
                <span style="font-size:11px;color:#888;"><?= $s->kategori ?></span>
              </td>
              <td style="text-align:center;"><span class="badge badge-secondary"><?= $s->ukuran ?></span></td>
              <td style="text-align:center;font-weight:600;font-size:16px;"><?= $s->jumlah ?></td>
              <td style="text-align:center;">
                <?php if ($s->jumlah > 10): ?>
                  <span class="badge badge-success">Aman</span>
                <?php elseif ($s->jumlah > 0): ?>
                  <span class="badge badge-warning">Menipis</span>
                <?php else: ?>
                  <span class="badge badge-danger">Habis</span>
                <?php endif; ?>
              </td>
              <td style="text-align:center;" class="actions">
                <a href="<?= base_url('admin/stok/edit/' . $s->id_stok) ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($stok)): ?>
            <tr>
              <td colspan="5" class="text-center" style="padding:60px;">
                <div style="color:#aaa;">
                  <i class="fas fa-box-open" style="font-size:48px;margin-bottom:16px;opacity:0.5;"></i>
                  <p style="margin:0;font-size:16px;font-weight:500;">Belum ada data stok tercatat</p>
                  <p style="margin:8px 0 0 0;font-size:14px;color:#999;">Tambahkan stok produk dengan klik tombol "Tambah Stok"</p>
                </div>
              </td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>