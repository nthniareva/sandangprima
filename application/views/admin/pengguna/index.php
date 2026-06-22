<div class="card">
  <div class="card-header">
    <h5 style="margin:0;">Manajemen Pengguna (Admin & Produksi)</h5>
    <a href="<?= base_url('admin/pengguna/tambah') ?>" class="btn btn-primary btn-sm">
      <i class="fas fa-plus"></i> Tambah Pengguna
    </a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Nama Lengkap</th>
            <th>Email / Username</th>
            <th style="text-align:center;">Role (Hak Akses)</th>
            <th>Terakhir Login</th>
            <th style="text-align:center;width:150px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ((array) $pengguna as $u): ?>
            <tr>
              <td><strong><?= $u->nama ?></strong></td>
              <td><?= $u->email ?></td>
              <td style="text-align:center;">
                <?php if ($u->role === 'admin'): ?>
                  <span class="badge badge-primary"><i class="fas fa-user-shield"></i> Administrator</span>
                <?php elseif ($u->role === 'produksi'): ?>
                  <span class="badge badge-warning"><i class="fas fa-industry"></i> Produksi</span>
                <?php else: ?>
                  <span class="badge badge-secondary">Pelanggan</span>
                <?php endif; ?>
              </td>
              <td>
                <?php
                $last_login = isset($u->last_login) ? $u->last_login : (isset($u->terakhir_login) ? $u->terakhir_login : NULL);
                echo $last_login ? date('d/m/Y H:i', strtotime($last_login)) : '-';
                ?>
              </td>
              <td style="text-align:center;">
                <a href="<?= base_url('admin/pengguna/edit/' . (int) $u->id_user) ?>" class="btn btn-outline btn-sm"><i
                    class="fas fa-edit"></i></a>
                <?php if ((int) $u->id_user !== (int) get_user_data('id_user')): ?>
                  <a href="<?= base_url('admin/pengguna/hapus/' . $u->id_user) ?>" class="btn btn-danger btn-sm"
                    onclick="return confirm('Hapus pengguna ini?')"><i class="fas fa-trash"></i></a>
                <?php endif; ?>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<div class="card mt-4">
  <div class="card-header">
    <h5 style="margin:0;">Data Pelanggan Terdaftar</h5>
    <a href="<?= base_url('admin/pengguna/tambah') ?>" class="btn btn-primary btn-sm">
      <i class="fas fa-user-plus"></i> Tambah Pelanggan
    </a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table>
        <thead>
          <tr>
            <th>Nama Pelanggan</th>
            <th>Kontak (Email / HP)</th>
            <th>Alamat</th>
            <th>Tanggal Daftar</th>
            <th style="text-align:center;width:120px;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ((array) $pelanggan as $p): ?>
            <tr>
              <td><strong><?= $p->nama ?></strong></td>
              <td>
                <div style="font-size:13px;"><i class="fas fa-envelope text-info"></i> <?= $p->email ?></div>
                <div style="font-size:13px;margin-top:4px;"><i class="fas fa-phone text-success"></i> <?= $p->no_hp ?>
                </div>
              </td>
              <td>
                <div style="font-size:13px;color:#555;max-width:300px;"><?= nl2br($p->alamat) ?></div>
              </td>
              <td>
                <?php
                $tgl_daftar = isset($p->dibuat_pada) ? $p->dibuat_pada : (isset($p->created_at) ? $p->created_at : NULL);
                echo $tgl_daftar ? date('d/m/Y', strtotime($tgl_daftar)) : '-';
                ?>
              </td>
              <td style="text-align:center;">
                <a href="<?= base_url('admin/pengguna/edit/' . (int) $p->id_user) ?>" class="btn btn-outline btn-sm"><i
                    class="fas fa-edit"></i> Edit</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>