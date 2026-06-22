<style>
  .payment-table {
    width: 100%;
    border-collapse: collapse;
    border: 1px solid var(--border);
  }

  .payment-table th,
  .payment-table td {
    /* border-right: 1px solid var(--border); */
    border-bottom: 1px solid var(--border);
    padding: 10px 8px;
    text-align: center;
  }

  .payment-table th:last-child,
  .payment-table td:last-child {
    border-right: none;
  }

  .payment-table tbody tr:last-child td {
    border-bottom: none;
  }

  .aksi-buttons {
    display: flex;
    gap: 5px;
    justify-content: center;
    flex-wrap: nowrap;
  }

  .aksi-buttons .btn {
    padding: 5px 8px;
    font-size: 12px;
  }
</style>

<div class="card">
  <div class="card-header">
    <h5 style="margin:0;">Verifikasi Pembayaran Masuk</h5>
  </div>
  <div class="card-body" style="padding:0;">
    <div class="table-wrapper">
      <table class="payment-table">
        <thead>
          <tr>
            <th>Tanggal / Waktu</th>
            <th>No. Pesanan</th>
            <th>Pelanggan</th>
            <th>Metode & Tipe</th>
            <th style="text-align:right;">Nominal</th>
            <th style="text-align:center;">Status</th>
            <th style="width:120px;text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($pembayaran as $p): ?>
            <tr>
              <td>
                <div style="font-weight:600;"><?= date('d M Y', strtotime($p->tanggal_bayar)) ?></div>
                <div style="font-size:11px;color:#888;"><i class="fas fa-clock"></i> <?= date('H:i', strtotime($p->tanggal_bayar)) ?></div>
              </td>
              <td>
                <a href="<?= base_url('admin/pesanan/' . $p->id_pesanan) ?>" style="font-weight:600;color:var(--primary);"><?= $p->kode_pesanan ?></a>
              </td>
              <td><?= $p->nama_pelanggan ?></td>
              <td>
                <div style="font-weight:600;"><?= strtoupper($p->tipe_bayar) ?></div>
                <div style="font-size:11px;color:#666;"><?= ucwords($p->metode) ?> <?= $p->bank_tujuan ? '(' . $p->bank_tujuan . ')' : '' ?></div>
              </td>
              <td style="text-align:right;font-weight:700;color:var(--accent);"><?= rupiah($p->total_bayar) ?></td>
              <td style="text-align:center;"><?= status_badge($p->status_verifikasi) ?></td>
              <td style="text-align:center;">
                <div class="aksi-buttons">
                  <a href="<?= base_url('admin/pembayaran/verifikasi/' . $p->id_pembayaran) ?>" class="btn btn-primary btn-sm" title="Verifikasi"><i class="fas fa-check-circle"></i></a>
                  <a href="<?= base_url('admin/kuitansi/' . $p->id_pembayaran) ?>" target="_blank" class="btn btn-outline btn-sm" title="Kuitansi"><i class="fas fa-file-invoice"></i></a>
                  <button type="button" class="btn btn-danger btn-sm btn-hapus-pembayaran" data-id="<?= $p->id_pembayaran ?>" data-kode="<?= $p->kode_pesanan ?>" title="Hapus"><i class="fas fa-trash"></i></button>
                </div>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($pembayaran)): ?>
            <tr>
              <td colspan="7" class="text-center" style="padding:40px;">Belum ada data pembayaran masuk.</td>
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
    $('.btn-hapus-pembayaran').click(function(e) {
        e.preventDefault();
        var idPembayaran = $(this).data('id');
        var kodePesanan = $(this).data('kode');
        
        Swal.fire({
            title: 'Hapus Pembayaran?',
            text: 'Hapus pembayaran untuk pesanan ' + kodePesanan + '?',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '<?= base_url("admin/hapus_pembayaran") ?>',
                    type: 'POST',
                    data: { id_pembayaran: idPembayaran },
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