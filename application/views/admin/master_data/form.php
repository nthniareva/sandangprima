<div style="max-width:700px;margin:0 auto;">
  <div class="card">
    <div class="card-header">
      <h5 style="margin:0;"><?= isset($master_data) ? 'Edit Master Data' : 'Tambah Master Data' ?></h5>
    </div>
    <div class="card-body">
      <form method="post" action="<?= base_url('admin/simpan_master_data') ?>">
        <input type="hidden" name="id_data" value="<?= $master_data->id_data ?? '' ?>">

        <div class="form-group">
          <label class="form-label">Jenis Data <span style="color:var(--danger);">*</span></label>
          <select name="jenis" id="jenis" class="form-control" required onchange="toggleNilai()" <?= isset($master_data) ? 'disabled' : '' ?>>
            <option value="bahan" <?= isset($master_data) && $master_data->jenis == 'bahan' ? 'selected' : '' ?>>Bahan Kain
            </option>
            <option value="kategori" <?= isset($master_data) && $master_data->jenis == 'kategori' ? 'selected' : '' ?>>
              Kategori Pakaian</option>
            <option value="kerumitan" <?= isset($master_data) && $master_data->jenis == 'kerumitan' ? 'selected' : '' ?>>
              Tingkat Kerumitan</option>
          </select>
          <?php if (isset($master_data)): ?>
            <input type="hidden" name="jenis" value="<?= $master_data->jenis ?>">
          <?php endif; ?>
        </div>

        <div class="form-group">
          <label class="form-label">Nama Item <span style="color:var(--danger);">*</span></label>
          <input type="text" name="nama" id="nama" class="form-control" required
            value="<?= $master_data->nama ?? '' ?>">
        </div>

        <div class="form-group" id="box-nilai">
          <label class="form-label" id="label-nilai">Nilai / Harga</label>
          <input type="number" step="0.01" name="nilai" id="nilai" class="form-control"
            value="<?= $master_data->nilai ?? '' ?>">
        </div>

        <div class="form-group">
          <label class="form-label">Keterangan (Opsional)</label>
          <textarea name="keterangan" id="keterangan" class="form-control"
            rows="4"><?= $master_data->keterangan ?? '' ?></textarea>
        </div>

        <div style="display:flex;gap:12px;margin-top:28px;">
          <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan</button>
          <a href="<?= base_url('admin/master-data') ?>" class="btn btn-outline">Batal</a>
          <?php if (isset($master_data)): ?>
            <a href="<?= base_url('admin/hapus-master-data/' . $master_data->id_data) ?>" class="btn btn-danger"
              onclick="return confirm('Yakin ingin menghapus data ini? Aksi ini bisa berdampak pada data yang berelasi.')"
              style="margin-left:auto;">
              <i class="fas fa-trash"></i> Hapus
            </a>
          <?php endif; ?>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  function toggleNilai() {
    const jenis = document.getElementById('jenis').value;
    const box = document.getElementById('box-nilai');
    const label = document.getElementById('label-nilai');
    const input = document.getElementById('nilai');

    if (jenis === 'kategori') {
      box.style.display = 'none';
      input.removeAttribute('required');
    } else {
      box.style.display = 'block';
      if (jenis === 'bahan') {
        label.innerHTML = 'Harga per meter persegi (Rp) <span style="color:var(--danger);">*</span>';
        input.setAttribute('required', 'required');
      }
      if (jenis === 'kerumitan') {
        label.innerHTML = 'Faktor Pengali <span style="color:var(--danger);">*</span>';
        input.setAttribute('required', 'required');
      }
    }
  }

  // Run on page load
  toggleNilai();
</script>