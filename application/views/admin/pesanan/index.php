<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <form method="get" action="" style="display:flex;gap:12px;align-items:flex-end;">
      <div class="form-group" style="margin:0;flex:1;">
        <label class="form-label">Cari Pesanan</label>
        <input type="text" name="q" class="form-control" placeholder="Kode Pesanan / Nama Pelanggan..."
          value="<?= $this->input->get('q') ?>">
      </div>
      <div class="form-group" style="margin:0;width:150px;">
        <label class="form-label">Jenis</label>
        <select name="jenis" class="form-control">
          <option value="">Semua Jenis</option>
          <option value="custom" <?= $this->input->get('jenis') == 'custom' ? 'selected' : '' ?>>Custom</option>
          <option value="siap_pakai" <?= $this->input->get('jenis') == 'siap_pakai' ? 'selected' : '' ?>>Siap Pakai
          </option>
        </select>
      </div>
      <div class="form-group" style="margin:0;width:150px;">
        <label class="form-label">Status</label>
        <select name="status" class="form-control">
          <option value="">Semua Status</option>
          <option value="pending" <?= $this->input->get('status') == 'pending' ? 'selected' : '' ?>>Pending</option>
          <option value="diproses" <?= $this->input->get('status') == 'diproses' ? 'selected' : '' ?>>Diproses</option>
          <option value="produksi" <?= $this->input->get('status') == 'produksi' ? 'selected' : '' ?>>Produksi</option>
          <option value="selesai" <?= $this->input->get('status') == 'selesai' ? 'selected' : '' ?>>Selesai</option>
          <option value="dibatalkan" <?= $this->input->get('status') == 'dibatalkan' ? 'selected' : '' ?>>Dibatalkan
          </option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
      <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline"><i class="fas fa-sync-alt"></i></a>
    </form>
  </div>
</div>

<div class="card">
  <div class="card-header">
    <h5 style="margin:0;">Daftar Pesanan</h5>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="produksi-list-table">
        <thead>
          <tr>
            <th>Kode Pesanan</th>
            <th>Pelanggan</th>
            <th>Jenis</th>
            <th>Tanggal</th>
            <th style="text-align:right;">Total Harga</th>
            <th style="text-align:center;">Status</th>
            <th style="text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pesanan as $p): ?>
            <tr>
              <td><strong><?= $p->kode_pesanan ?></strong></td>
              <td>
                <div style="font-weight:600;"><?= $p->nama_pelanggan ?></div>
                <div style="font-size:11px;color:#888;"><?= $p->no_hp ?></div>
              </td>
              <td>
                <?php if ($p->jenis_pesanan == 'custom'): ?>
                  <span class="badge badge-info"><i class="fas fa-ruler"></i> Custom</span>
                <?php else: ?>
                  <span class="badge badge-secondary"><i class="fas fa-tshirt"></i> Siap Pakai</span>
                <?php endif; ?>
              </td>
              <td><?= date('d/m/Y H:i', strtotime($p->tanggal_pesan)) ?></td>
              <td style="text-align:right;font-weight:600;"><?= rupiah($p->grand_total) ?></td>
              <td style="text-align:center;"><?= status_badge($p->status) ?></td>
              <td class="actions">
                <div class="btn-group" style="display:flex; gap:5px; justify-content:center;">
                  <a href="<?= base_url('admin/pesanan/' . $p->id_pesanan) ?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i></a>
                  <!-- <a href="<?= base_url('admin/pesanan/edit/' . $p->id_pesanan) ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i></a> -->
                  <button type="button" class="btn btn-danger btn-sm btn-hapus" data-id="<?= $p->id_pesanan ?>" data-kode="<?= $p->kode_pesanan ?>"><i class="fas fa-trash"></i></button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($pesanan)): ?>
            <tr>
              <td colspan="7" class="text-center" style="padding:40px;">Pesanan tidak ditemukan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<style>
  .produksi-list-table th,
  .produksi-list-table td {
    text-align: center;
    vertical-align: middle;
    /* border-right: 1px solid #e3e8ef; -- GARIS PEMISAH KOLOM*/
  }

  .produksi-list-table th:last-child,
  .produksi-list-table td:last-child {
    border-right: none;
  }

  .produksi-list-table td.actions {
    display: table-cell;
  }

  .produksi-list-table td.actions .btn-group {
    display: flex;
    gap: 5px;
    justify-content: center;
    flex-wrap: nowrap;
  }

  .produksi-list-table td.actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    $('.btn-hapus').click(function(e) {
        e.preventDefault();
        var idPesanan = $(this).data('id');
        var kodePesanan = $(this).data('kode');
        
        Swal.fire({
            title: 'Hapus Pesanan?',
            text: 'Apakah Anda yakin ingin menghapus pesanan ' + kodePesanan + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url("admin/hapus_pesanan") ?>',
                    type: 'POST',
                    data: { id_pesanan: idPesanan },
                    dataType: 'json',
                    success: function(response) {
                        if (response.success) {
                            Swal.fire('Terhapus!', response.message, 'success').then(() => {
                                location.reload();
                            });
                        } else {
                            Swal.fire('Gagal!', response.message, 'error');
                        }
                    },
                    error: function() {
                        Swal.fire('Error!', 'Terjadi kesalahan saat menghapus data.', 'error');
                    }
                });
            }
        });
    });
});
</script>