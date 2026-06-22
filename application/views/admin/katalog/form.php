<div class="card" style="max-width:800px;margin:0 auto;">
  <div class="card-header">
    <div style="display:flex;align-items:center;gap:12px;">
      <a href="<?= base_url('admin/katalog') ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i>
        Kembali</a>
      <h5 style="margin:0;"><?= isset($produk) ? 'Edit Produk' : 'Tambah Produk Baru' ?></h5>
    </div>
  </div>
  <div class="card-body">
    <form method="post" action="" enctype="multipart/form-data">
      <div class="form-group">
        <label class="form-label">Nama Produk</label>
        <input type="text" name="nama_produk" class="form-control"
          value="<?= isset($produk) ? $produk->nama_produk : '' ?>" required>
      </div>
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Kategori</label>
          <select name="kategori" class="form-control" required>
            <option value="">Pilih Kategori</option>
            <?php foreach ($kategori_list as $k): ?>
              <?php $kategori_nama = isset($k->nama) ? $k->nama : (isset($k->kategori) ? $k->kategori : ''); ?>
              <option value="<?= $kategori_nama ?>" <?= (isset($produk) && $produk->kategori == $kategori_nama) ? 'selected' : '' ?>><?= $kategori_nama ?></option>
            <?php endforeach; ?>
          </select>
        </div>
        <div class="form-group">
          <label class="form-label">Bahan</label>
          <select name="bahan" class="form-control" required>
            <option value="">Pilih Bahan Utama</option>
            <?php foreach ($bahan_list as $b): ?>
              <option value="<?= $b->nama ?>" <?= (isset($produk) && $produk->bahan == $b->nama) ? 'selected' : '' ?>>
                <?= $b->nama ?>
              </option>
            <?php endforeach; ?>
          </select>
        </div>
      </div>
      <div class="grid-2">
        <div class="form-group">
          <label class="form-label">Harga (Rp)</label>
          <input type="number" name="harga" class="form-control"
            value="<?= isset($produk) ? (int) $produk->harga : '' ?>" required>
        </div>
        <?php if (isset($produk)): ?>
          <div class="form-group">
            <label class="form-label">Status Produk</label>
            <select name="status" class="form-control">
              <option value="aktif" <?= $produk->status == 'aktif' ? 'selected' : '' ?>>Aktif (Ditampilkan)</option>
              <option value="nonaktif" <?= $produk->status == 'nonaktif' ? 'selected' : '' ?>>Nonaktif (Disembunyikan)
              </option>
            </select>
          </div>
        <?php endif; ?>
      </div>
      <div class="form-group">
        <label class="form-label">Deskripsi Lengkap</label>
        <textarea name="deskripsi" class="form-control" style="min-height:120px;"
          required><?= isset($produk) ? $produk->deskripsi : '' ?></textarea>
      </div>

      <div class="form-group">
        <label class="form-label">Foto Produk Utama (Opsional saat edit)</label>
        <?php if (isset($produk)): ?>
          <div style="margin-bottom:10px;">
            <img src="<?= produk_image_url($produk->foto, $produk->kategori) ?>"
              style="max-height:120px;border-radius:var(--radius);border:1px solid var(--border);">
          </div>
        <?php endif; ?>
        <input type="file" name="foto_katalog" class="form-control" accept="image/*" <?= !isset($produk) ? 'required' : '' ?> style="padding:7px;">
        <small style="color:#888;">Format: JPG/PNG/WEBP. Max: 5MB.</small>
      </div>

      <div class="form-group">
        <label class="form-label">Foto Galeri Tambahan (Maks. 2 gambar)</label>
        <input type="file" name="foto_katalog_extra[]" class="form-control" accept="image/*" multiple
          style="padding:7px;">
        <small style="color:#888;">Opsional. Sistem akan otomatis menyimpan sebagai gambar ke-2 dan ke-3 untuk produk
          ini.</small>
      </div>

      <div style="margin-top:30px;border-top:1px solid var(--border);padding-top:20px;text-align:right;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Data Produk</button>
      </div>
    </form>
  </div>
</div>