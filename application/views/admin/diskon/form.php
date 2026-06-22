
<div class="card" style="max-width:700px;margin:0 auto;">
  <div class="card-header">
    <div style="display:flex;align-items:center;gap:12px;">
      <a href="<?= base_url('admin/diskon') ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali</a>
      <h5 style="margin:0;"><?= isset($diskon) ? 'Edit Diskon' : 'Tambah Diskon Baru' ?></h5>
    </div>
  </div>
  <div class="card-body">
    <form method="post" action="">
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Nama Promo/Diskon</label>
          <input type="text" name="nama_diskon" class="form-control" value="<?= isset($diskon) ? $diskon->nama_diskon : '' ?>" placeholder="Promo Lebaran..." required>
        </div>
        <div class="form-group">
          <label class="form-label">Kode Kupon</label>
          <input type="text" name="kode_diskon" class="form-control" value="<?= isset($diskon) ? $diskon->kode_diskon : '' ?>" style="text-transform:uppercase;" placeholder="LEBARAN20" required>
        </div>
      </div>
      
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Potongan Persen (%)</label>
          <input type="number" name="persentase" class="form-control" min="1" max="100" value="<?= isset($diskon) ? $diskon->persentase : '' ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Min. Belanja (Rp)</label>
          <input type="number" name="min_belanja" class="form-control" min="0" value="<?= isset($diskon) ? $diskon->min_belanja : '0' ?>" required>
        </div>
      </div>

      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Tanggal Mulai</label>
          <input type="date" name="tanggal_mulai" class="form-control" value="<?= isset($diskon) ? $diskon->tanggal_mulai : date('Y-m-d') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Tanggal Selesai</label>
          <input type="date" name="tanggal_selesai" class="form-control" value="<?= isset($diskon) ? $diskon->tanggal_selesai : date('Y-m-d', strtotime('+7 days')) ?>" required>
        </div>
      </div>

      <?php if(isset($diskon)): ?>
      <div class="form-group">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="aktif" <?= $diskon->status == 'aktif' ? 'selected' : '' ?>>Aktif</option>
          <option value="nonaktif" <?= $diskon->status == 'nonaktif' ? 'selected' : '' ?>>Nonaktif</option>
        </select>
      </div>
      <?php endif; ?>

      <div style="margin-top:20px;text-align:right;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Diskon</button>
      </div>
    </form>
  </div>
</div>
