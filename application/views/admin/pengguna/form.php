<div class="card" style="margin-bottom:24px;">
  <div class="card-header">
    <h5 style="margin:0;"><?= !empty($user) ? 'Edit Pengguna' : 'Tambah Pengguna' ?></h5>
    <a href="<?= base_url('admin/pengguna') ?>" class="btn btn-outline btn-sm">
      <i class="fas fa-arrow-left"></i> Kembali ke Manajemen
    </a>
  </div>
  <div class="card-body">
    <form method="post" action="<?= base_url('admin/pengguna/simpan') ?>" id="form-pengguna">
      <input type="hidden" name="id_user" value="<?= !empty($user) ? (int) $user->id_user : '' ?>">

      <div class="grid-2" style="gap:16px;">
        <div class="form-group" style="margin:0;">
          <label class="form-label">Nama</label>
          <input type="text" name="nama" class="form-control"
            value="<?= !empty($user) ? htmlspecialchars($user->nama, ENT_QUOTES, 'UTF-8') : '' ?>" required>
        </div>

        <div class="form-group" style="margin:0;">
          <label class="form-label">Email</label>
          <input type="email" name="email" class="form-control"
            value="<?= !empty($user) ? htmlspecialchars($user->email, ENT_QUOTES, 'UTF-8') : '' ?>" required>
        </div>

        <div class="form-group" style="margin:0;">
          <label class="form-label">No HP</label>
          <input type="text" name="no_hp" class="form-control"
            value="<?= !empty($user) ? htmlspecialchars($user->no_hp, ENT_QUOTES, 'UTF-8') : '' ?>">
        </div>

        <div class="form-group" style="margin:0;">
          <label class="form-label">Role</label>
          <?php $selected_role = !empty($user) ? (string) $user->role : ''; ?>
          <select name="role" class="form-control" required>
            <option value="">Pilih Role</option>
            <option value="admin" <?= $selected_role === 'admin' ? 'selected' : '' ?>>Admin</option>
            <option value="produksi" <?= $selected_role === 'produksi' ? 'selected' : '' ?>>Produksi</option>
            <option value="pelanggan" <?= $selected_role === 'pelanggan' ? 'selected' : '' ?>>Pelanggan</option>
          </select>
        </div>

        <div class="form-group" style="margin:0;">
          <label class="form-label">Password
            <?= !empty($user) ? '(isi jika ingin ubah)' : '(wajib untuk pengguna baru)' ?></label>
          <input type="password" name="password" class="form-control" <?= empty($user) ? 'required' : '' ?>>
        </div>

        <div class="form-group" style="margin:0;">
          <label class="form-label">Alamat (khusus pelanggan)</label>
          <input type="text" name="alamat" class="form-control"
            value="<?= !empty($pelanggan_data) ? htmlspecialchars($pelanggan_data->alamat, ENT_QUOTES, 'UTF-8') : '' ?>">
        </div>
      </div>

      <div style="margin-top:12px;display:flex;gap:8px;">
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Pengguna</button>
        <a href="<?= base_url('admin/pengguna') ?>" class="btn btn-outline"><i class="fas fa-times"></i> Batal</a>
      </div>
    </form>
  </div>
</div>