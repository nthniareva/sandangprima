<div style="margin-bottom:20px;">
  <a href="<?= base_url('produksi/daftar_pesanan') ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i> Kembali ke Daftar</a>
</div>

<style>
  .produksi-detail-stack {
    display: grid;
    gap: 12px;
  }

  .produksi-process-body {
    display: grid;
    grid-template-columns: 1fr;
    gap: 14px;
    align-items: start;
  }

  .produksi-item-table {
    width: 100%;
    border-collapse: collapse;
    font-size: 13px;
  }

  .produksi-item-table th,
  .produksi-item-table td {
    text-align: center;
    border-right: 1px solid var(--border);
  }

  .produksi-item-table th:last-child,
  .produksi-item-table td:last-child {
    border-right: none;
  }

  .produksi-item-table td {
    border-bottom: 1px solid var(--border);
  }
</style>

<div class="produksi-detail-stack">

  <div class="card">
    <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
      <h5 style="margin:0;">Instruksi Kerja #<?= $pesanan->kode_pesanan ?></h5>
      <?= status_badge($pesanan->status) ?>
    </div>
    <div class="card-body">

      <?php if ($pesanan->jenis_pesanan === 'custom' && !empty($ukuran)): ?>
        <div style="background:var(--light-bg);padding:16px;border-radius:var(--radius);border:2px dashed var(--info);margin-bottom:24px;">
          <h5 style="margin-bottom:16px;color:var(--info);"><i class="fas fa-cut"></i> Detail Potong & Jahit (Custom)</h5>
          <div class="grid-2" style="gap:16px;font-size:14px;">
            <div>
              <div style="color:#888;font-size:11px;text-transform:uppercase;">Jenis Pakaian</div>
              <div style="font-weight:600;font-size:16px;"><?= $ukuran->jenis_pakaian ?></div>
            </div>
            <div>
              <div style="color:#888;font-size:11px;text-transform:uppercase;">Bahan Kain</div>
              <div style="font-weight:600;font-size:16px;"><?= $ukuran->nama_bahan ?></div>
            </div>
            <div>
              <div style="color:#888;font-size:11px;text-transform:uppercase;">Tingkat Kerumitan</div>
              <div style="font-weight:600;"><?= $ukuran->nama_kerumitan ?></div>
            </div>
          </div>

          <hr class="divider">

          <h6 style="margin-bottom:12px;">Ukuran Badan (cm):</h6>
          <div style="display:flex;flex-wrap:wrap;gap:12px;">
            <div style="padding:8px 12px;background:#fff;border:1px solid var(--border);border-radius:4px;text-align:center;min-width:80px;">
              <div style="font-size:11px;color:#888;">Lingkar Dada</div>
              <div style="font-weight:700;font-size:16px;"><?= $ukuran->lingkar_dada ?></div>
            </div>
            <div style="padding:8px 12px;background:#fff;border:1px solid var(--border);border-radius:4px;text-align:center;min-width:80px;">
              <div style="font-size:11px;color:#888;">L. Pinggang</div>
              <div style="font-weight:700;font-size:16px;"><?= $ukuran->lingkar_pinggang ?></div>
            </div>
            <div style="padding:8px 12px;background:#fff;border:1px solid var(--border);border-radius:4px;text-align:center;min-width:80px;">
              <div style="font-size:11px;color:#888;">L. Pinggul</div>
              <div style="font-weight:700;font-size:16px;"><?= $ukuran->lingkar_pinggul ?></div>
            </div>
            <div style="padding:8px 12px;background:#fff;border:1px solid var(--border);border-radius:4px;text-align:center;min-width:80px;">
              <div style="font-size:11px;color:#888;">Pjg Baju</div>
              <div style="font-weight:700;font-size:16px;"><?= $ukuran->panjang_baju ?></div>
            </div>
            <div style="padding:8px 12px;background:#fff;border:1px solid var(--border);border-radius:4px;text-align:center;min-width:80px;">
              <div style="font-size:11px;color:#888;">Pjg Lengan</div>
              <div style="font-weight:700;font-size:16px;"><?= $ukuran->panjang_lengan ?></div>
            </div>
            <div style="padding:8px 12px;background:#fff;border:1px solid var(--border);border-radius:4px;text-align:center;min-width:80px;">
              <div style="font-size:11px;color:#888;">Lebar Bahu</div>
              <div style="font-weight:700;font-size:16px;"><?= $ukuran->lebar_bahu ?></div>
            </div>
          </div>

          <?php if ($ukuran->catatan_ukuran): ?>
            <div style="margin-top:16px;background:#fff;padding:12px;border-left:4px solid var(--warning);font-size:13px;">
              <strong>Catatan Model / Permintaan Khusus:</strong><br>
              <?= nl2br($ukuran->catatan_ukuran) ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endif; ?>

      <h6 style="color:#888;font-size:11px;text-transform:uppercase;margin-bottom:12px;">Daftar Item yang Dibuat / Disiapkan</h6>
      <div class="table-wrapper">
        <table class="produksi-item-table">
          <thead>
            <tr>
              <th style="width:40px;">No</th>
              <th>Nama Produk / Item</th>
              <th>Keterangan / Ukuran</th>
              <th>Qty</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1;
            foreach ($detail as $d): ?>
              <tr>
                <td><?= $no++ ?></td>
                <td>
                  <div style="font-weight:600;font-size:14px;"><?= $d->nama_item ?></div>
                </td>
                <td><?= $d->ukuran ?: $d->keterangan ?></td>
                <td style="font-weight:700;font-size:16px;"><?= $d->jumlah ?></td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>

  <!-- Status Action -->
  <div class="card">
    <div class="card-header">
      <h5>Proses Produksi</h5>
    </div>
    <div class="card-body produksi-process-body">

      <div style="margin-bottom:20px;">
        <div style="font-size:12px;color:#888;margin-bottom:4px;">Target Selesai:</div>
        <div style="font-weight:600;font-size:16px;color:var(--danger);">
          <?php if ($pesanan->tanggal_selesai_est): ?>
            <i class="fas fa-calendar-alt"></i> <?= date('d M Y', strtotime($pesanan->tanggal_selesai_est)) ?>
          <?php else: ?>
            Belum ditentukan
          <?php endif; ?>
        </div>
      </div>

      <form method="post" action="<?= base_url('produksi/update_status/' . $pesanan->id_pesanan) ?>">
        <input type="hidden" name="id_pesanan" value="<?= $pesanan->id_pesanan ?>">
        <?php $status_now = isset($produksi->status) ? $produksi->status : $pesanan->status; ?>
        <div class="form-group">
          <label class="form-label">Update Status</label>
          <select name="status" class="form-control" required>
            <option value="antrian" <?= in_array($status_now, ['antrian', 'diproses'], TRUE) ? 'selected' : '' ?>>Masuk Antrean (Diproses)</option>
            <option value="dikerjakan" <?= in_array($status_now, ['dikerjakan', 'produksi'], TRUE) ? 'selected' : '' ?>>Sedang Produksi / Jahit</option>
            <option value="selesai" <?= $status_now == 'selesai' ? 'selected' : '' ?>>Selesai Produksi (Siap Kirim)</option>
          </select>
        </div>
        <?php if ($pesanan->jenis_pesanan === 'custom'): ?>
          <div class="form-group">
            <label class="form-label">Update Estimasi (Jika Ada Perubahan)</label>
            <input type="date" name="estimasi" class="form-control" value="<?= $pesanan->tanggal_selesai_est ?>">
          </div>
        <?php endif; ?>

        <div class="alert alert-info" style="font-size:12px;margin-top:16px;">
          <i class="fas fa-info-circle"></i> Jika pesanan selesai, admin akan dapat melanjutkan proses pengiriman.
        </div>

        <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;margin-top:10px;"><i class="fas fa-save"></i> Simpan Status</button>
      </form>
    </div>
  </div>
</div>