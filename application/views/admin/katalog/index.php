<div class="card" style="margin-bottom:16px;">
  <div class="card-body">
    <form method="get" action="" style="display:flex;gap:12px;align-items:flex-end;flex-wrap:wrap;">
      <div class="form-group" style="margin:0;flex:1;min-width:220px;">
        <label class="form-label">Cari Produk</label>
        <input type="text" name="q" class="form-control" placeholder="Nama produk..."
          value="<?= isset($filter['search']) ? $filter['search'] : '' ?>">
      </div>
      <div class="form-group" style="margin:0;min-width:180px;">
        <label class="form-label">Kategori</label>
        <select name="kategori" class="form-control">
          <option value="">Semua Kategori</option>
          <?php foreach ((array) $kategori_list as $kat): ?>
            <?php $is_sel = isset($filter['kategori']) && $filter['kategori'] === $kat->kategori; ?>
            <option value="<?= $kat->kategori ?>" <?= $is_sel ? 'selected' : '' ?>><?= $kat->kategori ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div class="form-group" style="margin:0;min-width:140px;">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="">Semua</option>
          <option value="aktif" <?= (isset($filter['status']) && $filter['status'] === 'aktif') ? 'selected' : '' ?>>Aktif
          </option>
          <option value="nonaktif" <?= (isset($filter['status']) && $filter['status'] === 'nonaktif') ? 'selected' : '' ?>>
            Nonaktif</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Cari</button>
      <a href="<?= base_url('admin/katalog') ?>" class="btn btn-primary"><i class="fas fa-sync-alt"></i> Reset</a>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header" style="text-align:center;">
    <h5 style="margin:0;">Data Katalog Produk</h5>
    <a href="<?= base_url('admin/katalog/tambah') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Produk</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="katalog-table" style="width:100%;border-collapse:collapse;">
        <thead>
          <tr>
            <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Foto</th>
            <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Nama Produk</th>
            <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Kategori</th>
            <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Bahan</th>
            <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Harga</th>
            <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Total Stok</th>
            <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Status</th>
            <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;width:170px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ((array) $katalog as $p): ?>
            <tr style="<?= $p->status == 'nonaktif' ? 'background:#fcfcfc;' : '' ?>">
              <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;">
                <div style="width:50px;height:50px;background:#eee;border-radius:6px;display:flex;align-items:center;justify-content:center;overflow:hidden;margin:0 auto;">
                  <img src="<?= produk_image_url($p->foto, $p->kategori) ?>" style="width:100%;height:100%;object-fit:cover;">
                </div>
              </td>
              <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><strong><?= $p->nama_produk ?></strong></td>
              <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $p->kategori ?></td>
              <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $p->bahan ?></td>
              <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= rupiah($p->harga) ?></td>
              <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;">
                <?php if ($p->total_stok > 0): ?>
                  <span class="badge badge-success"><?= $p->total_stok ?></span>
                <?php else: ?>
                  <span class="badge badge-danger">Habis</span>
                <?php endif; ?>
              </td>
              <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;">
                <?= $p->status == 'aktif'
                  ? '<span class="badge badge-success" style="min-width:86px;text-align:center;">Aktif</span>'
                  : '<span class="badge badge-secondary" style="min-width:86px;text-align:center;">Nonaktif</span>' ?>
              </td>
              <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;">
                <div style="display:inline-flex;align-items:center;justify-content:center;gap:8px;min-width:140px;">
                  <a href="<?= base_url('admin/katalog/edit/' . $p->id_katalog) ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
                  <?php if ($p->status == 'aktif'): ?>
                    <a href="<?= base_url('admin/katalog/hapus/' . $p->id_katalog) ?>" class="btn btn-warning btn-sm" onclick="return confirm('Nonaktifkan produk ini?')"><i class="fas fa-ban"></i></a>
                  <?php else: ?>
                    <a href="<?= base_url('admin/katalog/aktifkan/' . $p->id_katalog) ?>" class="btn btn-success btn-sm" onclick="return confirm('Aktifkan kembali produk ini?')"><i class="fas fa-check"></i></a>
                  <?php endif; ?>
                  <a href="<?= base_url('admin/katalog/delete/' . $p->id_katalog) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus permanen produk ini? Data yang dihapus tidak bisa dikembalikan.')"><i class="fas fa-trash"></i></a>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($katalog)): ?>
            <tr>
              <td colspan="8" class="text-center" style="padding:40px;"><i class="fas fa-box-open" style="font-size:32px;color:#ddd;display:block;margin-bottom:10px;"></i> Belum ada data katalog.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
  .katalog-table tbody tr:last-child td {
    border-bottom: none;
  }
</style>