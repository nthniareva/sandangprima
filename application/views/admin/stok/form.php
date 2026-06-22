<div>

  <!-- Card Utama -->
  <div class="card" style="margin-bottom:20px;">
    <div class="card-header" style="display:flex;align-items:center;justify-content:space-between;">
      <div>
        <h5 style="margin:0;display:flex;align-items:center;gap:8px;">
          <i class="fas fa-<?= isset($stok) && $stok ? 'edit' : 'plus-circle' ?>" style="color:var(--primary);"></i>
          <?= isset($stok) && $stok ? 'Edit Stok Produk' : 'Tambah Stok Baru' ?>
        </h5>
        <p style="margin:2px 0 0;font-size:13px;color:var(--text-muted);">
          <?= isset($stok) && $stok ? 'Perbarui jumlah atau ukuran stok produk' : 'Isi formulir berikut untuk menambahkan stok produk baru' ?>
        </p>
      </div>
      <a href="<?= base_url('admin/stok') ?>" class="btn btn-outline">
        <i class="fas fa-arrow-left"></i> Kembali
      </a>
    </div>
    <div class="card-body" style="padding:20px;">

      <!-- Catatan -->
      <div style="background:#fff8e1;border-left:4px solid var(--warning);padding:12px 16px;border-radius:6px;margin-bottom:20px;display:flex;gap:10px;align-items:flex-start;">
        <i class="fas fa-lightbulb" style="color:#e6a800;font-size:16px;margin-top:2px;flex-shrink:0;"></i>
        <div style="font-size:13px;color:#665200;">
          <strong>Catatan:</strong> Jika produk dengan ukuran yang sama sudah ada, jumlah stok akan
          <strong>ditambahkan</strong> ke stok yang sudah ada.
        </div>
      </div>

      <form method="post" action="">

        <?php if (isset($stok) && $stok): ?>
          <!-- ══ EDIT MODE ══════════════════════════════════════════════ -->

          <div class="card" style="margin-bottom:16px;border:1px solid #e3e8ef;">
            <div class="card-header" style="background:#f8f9fa;">
              <h5 style="margin:0;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-info-circle" style="color:var(--primary);"></i>
                Informasi Stok
              </h5>
            </div>
            <div class="card-body" style="padding:20px;">
              <div style="background:#f5f7ff;border:1px solid #dde2f5;border-radius:8px;padding:14px 16px;margin-bottom:20px;display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
                <i class="fas fa-tag" style="color:var(--primary);font-size:18px;flex-shrink:0;"></i>
                <div>
                  <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">ID Katalog</div>
                  <div style="font-weight:700;font-size:16px;color:var(--primary);">#<?= $stok->id_katalog ?></div>
                </div>
                <div style="padding-left:20px;border-left:1px solid #dde2f5;">
                  <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">Stok Saat Ini</div>
                  <div style="font-weight:700;font-size:16px;color:var(--success);"><?= $stok->jumlah ?> unit</div>
                </div>
                <div style="padding-left:20px;border-left:1px solid #dde2f5;">
                  <div style="font-size:12px;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.5px;margin-bottom:2px;">Ukuran</div>
                  <div style="font-weight:700;font-size:16px;color:var(--accent);"><?= $stok->ukuran ?></div>
                </div>
              </div>
              <div class="grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group" style="margin-bottom:0;">
                  <label class="form-label" style="display:flex;align-items:center;gap:6px;">
                    <i class="fas fa-ruler-horizontal" style="color:var(--accent);font-size:12px;"></i>
                    Ukuran <span style="color:var(--danger);">*</span>
                  </label>
                  <select name="ukuran" class="form-control" required>
                    <option value="S" <?= $stok->ukuran == 'S' ? 'selected' : '' ?>>S — Small</option>
                    <option value="M" <?= $stok->ukuran == 'M' ? 'selected' : '' ?>>M — Medium</option>
                    <option value="L" <?= $stok->ukuran == 'L' ? 'selected' : '' ?>>L — Large</option>
                    <option value="XL" <?= $stok->ukuran == 'XL' ? 'selected' : '' ?>>XL — Extra Large</option>
                    <option value="XXL" <?= $stok->ukuran == 'XXL' ? 'selected' : '' ?>>XXL — Double XL</option>
                    <option value="ALL" <?= $stok->ukuran == 'ALL' ? 'selected' : '' ?>>All Size</option>
                  </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                  <label class="form-label" style="display:flex;align-items:center;gap:6px;">
                    <i class="fas fa-cubes" style="color:var(--success);font-size:12px;"></i>
                    Total Stok Akhir <span style="color:var(--danger);">*</span>
                  </label>
                  <input type="number" name="jumlah" class="form-control" min="0" value="<?= $stok->jumlah ?>" required>
                  <small style="color:var(--text-muted);margin-top:4px;display:block;">Masukkan jumlah stok akhir setelah diperbarui</small>
                </div>
              </div>
            </div>
          </div>

          <div style="margin-top:16px;">
            <button type="submit" class="btn btn-primary" style="width:100%;display:block;text-align:center;padding:12px;">
              <i class="fas fa-check"></i> Perbarui Stok
            </button>
          </div>

        <?php else: ?>
          <!-- ══ ADD MODE ══════════════════════════════════════════════ -->

          <!-- Card: Pilih Produk -->
          <div class="card" style="margin-bottom:16px;border:1px solid #e3e8ef;">
            <div class="card-header" style="background:#f8f9fa;">
              <h5 style="margin:0;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-box-open" style="color:var(--primary);"></i>
                Pilih Produk
              </h5>
            </div>
            <div class="card-body" style="padding:20px;">
              <div class="form-group" style="margin-bottom:0;">
                <label class="form-label" style="display:flex;align-items:center;gap:6px;">
                  <i class="fas fa-tags" style="color:var(--primary);font-size:12px;"></i>
                  Nama Produk <span style="color:var(--danger);">*</span>
                </label>
                <select name="id_katalog" class="form-control" required>
                  <option value="">— Pilih produk dari katalog —</option>
                  <?php if (isset($katalog) && !empty($katalog)): ?>
                    <?php foreach ($katalog as $p): ?>
                      <option value="<?= $p->id_katalog ?>"><?= htmlspecialchars($p->nama_produk) ?> (<?= htmlspecialchars($p->kategori) ?>)</option>
                    <?php endforeach; ?>
                  <?php else: ?>
                    <option value="" disabled>Tidak ada produk tersedia</option>
                  <?php endif; ?>
                </select>
                <small style="color:var(--text-muted);margin-top:4px;display:block;"><i class="fas fa-info-circle"></i> Hanya produk aktif yang ditampilkan</small>
              </div>
            </div>
          </div>

          <!-- Card: Detail Stok -->
          <div class="card" style="margin-bottom:16px;border:1px solid #e3e8ef;">
            <div class="card-header" style="background:#f8f9fa;">
              <h5 style="margin:0;display:flex;align-items:center;gap:8px;">
                <i class="fas fa-layer-group" style="color:var(--success);"></i>
                Detail Stok
              </h5>
            </div>
            <div class="card-body" style="padding:20px;">
              <div class="grid-2" style="display:grid;grid-template-columns:1fr 1fr;gap:20px;">
                <div class="form-group" style="margin-bottom:0;">
                  <label class="form-label" style="display:flex;align-items:center;gap:6px;">
                    <i class="fas fa-ruler-horizontal" style="color:var(--accent);font-size:12px;"></i>
                    Ukuran <span style="color:var(--danger);">*</span>
                  </label>
                  <select name="ukuran" class="form-control" required>
                    <option value="">— Pilih ukuran —</option>
                    <option value="S">S — Small</option>
                    <option value="M">M — Medium</option>
                    <option value="L">L — Large</option>
                    <option value="XL">XL — Extra Large</option>
                    <option value="XXL">XXL — Double XL</option>
                    <option value="ALL">All Size</option>
                  </select>
                </div>
                <div class="form-group" style="margin-bottom:0;">
                  <label class="form-label" style="display:flex;align-items:center;gap:6px;">
                    <i class="fas fa-cubes" style="color:var(--success);font-size:12px;"></i>
                    Jumlah Stok <span style="color:var(--danger);">*</span>
                  </label>
                  <input type="number" name="jumlah" class="form-control" min="1" value="1" required>
                  <small style="color:var(--text-muted);margin-top:4px;display:block;">Minimal 1 unit</small>
                </div>
              </div>
            </div>
          </div>

          <div style="margin-top:16px;">
            <button type="submit" class="btn btn-primary" style="width:100%;display:block;text-align:center;padding:12px;">
              <i class="fas fa-save"></i> Simpan Stok
            </button>
          </div>

        <?php endif; ?>
      </form>
    </div>
  </div>
</div>