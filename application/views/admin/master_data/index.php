<div style="display:flex;justify-content:flex-end;margin-bottom:24px;">
  <a href="<?= base_url('admin/master-data/tambah') ?>" class="btn btn-primary btn-sm">
    <i class="fas fa-plus"></i> Tambah Data
  </a>
</div>

<!-- Bahan -->
<div class="card">
  <div class="card-header" style="text-align:center;">
    <h5>Data Bahan Kain</h5>
  </div>
  <div class="card-body" style="padding:0;">
    <table style="width:100%;border-collapse:collapse;">
      <thead>
        <tr>
          <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Nama Bahan</th>
          <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Harga / m²</th>
          <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Keterangan</th>
          <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;width:60px;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($bahan as $b): ?>
          <tr>
            <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><strong><?= $b->nama ?></strong></td>
            <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= rupiah($b->nilai) ?></td>
            <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $b->keterangan ?></td>
            <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;">
              <a href="<?= base_url('admin/master-data/edit/' . $b->id_data) ?>" class="btn btn-outline btn-sm">
                <i class="fas fa-edit"></i>
              </a>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div>

  <!-- Kategori & Kerumitan -->
  <div class="grid-2" style="gap:24px;">
    <div class="card">
      <div class="card-header">
        <h5>Kategori Pakaian</h5>
      </div>
      <div class="card-body" style="padding:0;">
        <table style="font-size:13px;">
          <?php foreach ($kategori as $k): ?>
            <tr>
              <td><strong><?= $k->nama ?></strong></td>
              <td style="text-align:right;width:60px;">
                <a href="<?= base_url('admin/master-data/edit/' . $k->id_data) ?>" class="btn btn-outline btn-sm">
                  <i class="fas fa-edit"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h5>Tingkat Kerumitan</h5>
      </div>
      <div class="card-body" style="padding:0;">
        <table style="font-size:13px;">
          <?php foreach ($kerumitan as $kr): ?>
            <tr>
              <td><strong><?= $kr->nama ?></strong><br><span style="color:#888;font-size:11px;">Faktor:
                  <?= $kr->nilai ?>x</span></td>
              <td style="text-align:right;width:60px;">
                <a href="<?= base_url('admin/master-data/edit/' . $kr->id_data) ?>" class="btn btn-outline btn-sm">
                  <i class="fas fa-edit"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </table>
      </div>
    </div>
  </div>
</div>