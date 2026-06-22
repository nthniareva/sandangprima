<div class="card" style="margin-bottom:20px;">
  <div class="card-body">
    <?php $status_filter = strtolower((string) $this->input->get('status')); ?>
    <form method="get" action="" style="display:flex;gap:12px;align-items:flex-end;">
      <div class="form-group" style="margin:0;flex:1;">
        <label class="form-label">Cari Pesanan</label>
        <input type="text" name="q" class="form-control" placeholder="Kode Pesanan..."
          value="<?= $this->input->get('q') ?>">
      </div>
      <div class="form-group" style="margin:0;width:150px;">
        <label class="form-label">Status Produksi</label>
        <select name="status" class="form-control">
          <option value="">Semua Status</option>
          <option value="antrian" <?= in_array($status_filter, ['antrian', 'diproses'], TRUE) ? 'selected' : '' ?>>
            Diproses (Antrean)
          </option>
          <option value="dikerjakan" <?= in_array($status_filter, ['dikerjakan', 'produksi'], TRUE) ? 'selected' : '' ?>>
            Sedang Produksi
          </option>
          <option value="selesai" <?= $status_filter == 'selesai' ? 'selected' : '' ?>>Selesai</option>
        </select>
      </div>
      <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> Filter</button>
    </form>
  </div>
</div>

<style>
  .produksi-list-table th,
  .produksi-list-table td {
    text-align: center;
    vertical-align: middle;
    /* border-right: 1px solid #e3e8ef; */
  }

  .produksi-list-table th:last-child,
  .produksi-list-table td:last-child {
    border-right: none;
  }

  .produksi-list-table td.actions {
    display: table-cell;
  }

  .produksi-list-table td.actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
  }
</style>

<div class="card">
  <div class="card-header">
    <h5 style="margin:0;">Daftar Pesanan Produksi</h5>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="produksi-list-table">
        <thead>
          <tr>
            <th>Kode Pesanan</th>
            <th>Nama Pesanan</th>
            <th>Jenis Pesanan</th>
            <th>Tgl Pesan / Estimasi Selesai</th>
            <th style="text-align:center;">Status</th>
            <th style="width:100px;text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pesanan as $p): ?>
            <?php
            // Ambil nama produk dari detail pesanan
            $nama_pesanan = '';
            $detail_produk = $this->DetailPesanan_model->get_by_pesanan($p->id_pesanan);
            if (!empty($detail_produk)) {
                $nama_item = [];
                foreach ($detail_produk as $dp) {
                    $nama_item[] = $dp->nama_item;
                }
                $nama_pesanan = implode(', ', $nama_item);
            } else {
                $nama_pesanan = '-';
            }
            ?>
            <tr>
              <td><strong><?= $p->kode_pesanan ?></strong></td>
              <td style="text-align:center;"><?= $nama_pesanan ?></td>
              <td>
                <?php if ($p->jenis_pesanan == 'custom'): ?>
                  <span class="badge badge-info"><i class="fas fa-ruler"></i> Custom</span>
                <?php else: ?>
                  <span class="badge badge-secondary"><i class="fas fa-tshirt"></i> Siap Pakai</span>
                <?php endif; ?>
              </td>
              <td>
                <div style="font-size:12px;color:#888;">Pesan:
                  <?= ($ts = strtotime($p->tanggal_pesan)) ? date('d/m/Y', $ts) : '-' ?></div>
                <?php if ($p->tanggal_selesai_est): ?>
                  <div style="font-weight:600;margin-top:4px;">Target:
                    <?= date('d M Y', strtotime($p->tanggal_selesai_est)) ?>
                  </div>
                <?php else: ?>
                  <div style="font-weight:600;margin-top:4px;">Target: -</div>
                <?php endif; ?>
              </td>
              <td style="text-align:center;"><?= status_badge($p->status) ?></td>
              <td style="text-align:center;" class="actions">
                <div style="display:flex; gap:5px; justify-content:center;">
                  <a href="<?= base_url('produksi/pesanan/' . $p->id_pesanan) ?>" class="btn btn-primary btn-sm"><i class="fas fa-cog"></i></a>
                  <button type="button" class="btn btn-danger btn-sm btn-hapus" data-id="<?= $p->id_pesanan ?>" data-kode="<?= $p->kode_pesanan ?>"><i class="fas fa-trash"></i></button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($pesanan)): ?>
            <tr>
              <td colspan="6" class="text-center" style="padding:40px;">Tidak ada pesanan ditemukan.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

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
                    url: '<?= base_url("produksi/hapus_pesanan") ?>',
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