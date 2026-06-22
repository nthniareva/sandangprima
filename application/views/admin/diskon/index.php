<div class="card">
  <div class="card-header" style="text-align:center;">
    <h5 style="margin:0;">Data Diskon / Kupon</h5>
    <a href="<?= base_url('admin/diskon/tambah') ?>" class="btn btn-primary btn-sm"><i class="fas fa-plus"></i> Tambah Diskon</a>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="produksi-list-table">
        <thead>
          <tr>
            <th style="text-align:center;">Nama / Kode</th>
            <th style="text-align:center;">Potongan</th>
            <th style="text-align:center;">Periode Berlaku</th>
            <th style="text-align:center;">Digunakan</th>
            <th style="text-align:center;">Status</th>
            <th style="width:80px;text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($diskon as $d): ?>
          <tr>
            <td style="text-align:center;">
              <strong><?= $d->nama_diskon ?></strong><br>
              <span style="font-family:monospace;font-size:12px;background:#eee;padding:2px 6px;border-radius:4px;"><?= $d->kode_diskon ?></span>
            </td>
            <td style="text-align:center;font-weight:600;color:var(--danger);"><?= $d->persentase ?>%</td>
            <td style="text-align:center;">
              <div style="font-size:12px;color:#666;">
                <i class="fas fa-calendar-alt" style="color:#aaa;"></i> <?= date('d M Y', strtotime($d->tanggal_mulai)) ?> s/d <br>
                <i class="fas fa-calendar-check" style="color:#aaa;"></i> <?= date('d M Y', strtotime($d->tanggal_selesai)) ?>
              </div>
            </td>
            <td style="text-align:center;">
              <div style="font-size:16px;font-weight:600;"><?= $d->sudah_dipakai ?>x</div>
            </td>
            <td style="text-align:center;">
              <?php
              $today = date('Y-m-d');
              if ($d->status == 'aktif') {
                if ($d->tanggal_selesai < $today) echo '<span class="badge badge-warning">Kadaluarsa</span>';
                else if ($d->tanggal_mulai > $today) echo '<span class="badge badge-info">Akan Datang</span>';
                else echo '<span class="badge badge-success">Berlaku</span>';
              } else {
                echo '<span class="badge badge-secondary">Nonaktif</span>';
              }
              ?>
            </td>
            <td style="text-align:center;" class="actions">
              <a href="<?= base_url('admin/diskon/edit/'.$d->id_diskon) ?>" class="btn btn-primary btn-sm"><i class="fas fa-edit"></i></a>
            </td>
          </tr>
          <?php endforeach; ?>
          <?php if(empty($diskon)): ?>
          <tr><td colspan="6" class="text-center" style="padding:40px;">Belum ada kupon diskon.</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
  .produksi-list-table {
    width: 100%;
    border-collapse: collapse;
  }

  .produksi-list-table th,
  .produksi-list-table td {
    text-align: center;
    vertical-align: middle;
    padding: 12px 8px;
    border-bottom: 1px solid #e3e8ef;
  }

  .produksi-list-table th {
    text-align: center;
  }

  .produksi-list-table tbody tr:last-child td {
    border-bottom: none;
  }
</style>