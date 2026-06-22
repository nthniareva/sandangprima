<?php $this->load->view('templates/pub_header'); ?>

<div class="section bg-light" style="min-height:70vh;">
  <div class="nota-wrapper">
    <div class="nota-header text-center">
      <h2>Vaelnath</h2>
      <p>Jl. Konveksi No.1, Jakarta | Telp: 0812-3456-7890</p>
    </div>

    <div class="nota-body">
      <div style="text-align:center;margin-bottom:30px;">
        <h3 style="font-size:22px;color:var(--primary);margin-bottom:4px;">BUKTI PEMBAYARAN / STRUK</h3>
        <div
          style="display:inline-block;padding:4px 12px;background:var(--light-bg);border-radius:20px;font-weight:600;font-size:14px;color:var(--accent);">
          No. Nota: <?= $nota->kode_nota ?>
        </div>
      </div>

      <div class="nota-info">
        <div>
          <div class="nota-info-item">
            <label>Tanggal Transaksi</label>
            <p><?= date('d M Y', strtotime($nota->tanggal)) ?></p>
          </div>
          <div class="nota-info-item">
            <label>No. Pesanan</label>
            <p><?= $nota->kode_pesanan ?> (<?= $nota->jenis_pesanan == 'custom' ? 'Custom' : 'Siap Pakai' ?>)</p>
          </div>
          <div class="nota-info-item">
            <label>Status Pembayaran</label>
            <p><?= strtoupper(str_replace('_', ' ', $nota->status_bayar)) ?></p>
          </div>
        </div>
        <div>
          <div class="nota-info-item">
            <label>Pelanggan</label>
            <p><?= $nota->nama_pelanggan ?></p>
          </div>
          <div class="nota-info-item">
            <label>Kontak</label>
            <p><?= $nota->no_hp ?> / <?= $nota->email ?></p>
          </div>
          <div class="nota-info-item">
            <label>Alamat Pengiriman</label>
            <p><?= nl2br($nota->alamat) ?></p>
          </div>
        </div>
      </div>

      <div class="table-wrapper" style="margin-bottom:24px;">
        <table class="nota-table">
          <thead>
            <tr>
              <th style="width:40px;">No</th>
              <th>Deskripsi Item</th>
              <th style="text-align:center;">Qty</th>
              <th style="text-align:right;">Harga</th>
              <th style="text-align:right;">Total</th>
            </tr>
          </thead>
          <tbody>
            <?php $no = 1;
            foreach ($detail as $d): ?>
              <tr>
                <td style="padding:10px;"><?= $no++ ?></td>
                <td style="padding:10px;">
                  <div style="font-weight:600;"><?= $d->nama_item ?></div>
                  <div style="font-size:11px;color:#888;">Ukuran: <?= $d->ukuran ?: '-' ?></div>
                </td>
                <td style="text-align:center;padding:10px;"><?= $d->jumlah ?></td>
                <td style="text-align:right;padding:10px;"><?= rupiah($d->harga_satuan) ?></td>
                <td style="text-align:right;font-weight:600;padding:10px;"><?= rupiah($d->total_harga) ?></td>
              </tr>
            <?php endforeach; ?>

            <?php if ($nota->jenis_pesanan === 'custom' && !empty($ukuran)): ?>
              <tr>
                <td colspan="5"
                  style="padding:10px;font-size:11px;color:#666;background:var(--light-bg);border-top:1px dashed var(--border);">
                  <strong>Detail Custom:</strong> Bahan <?= $ukuran->nama_bahan ?>,
                  LD: <?= $ukuran->lingkar_dada ?>, PB: <?= $ukuran->panjang_baju ?>
                </td>
              </tr>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <div class="nota-total">
        <div style="display:flex;justify-content:flex-end;margin-bottom:8px;">
          <div style="width:150px;text-align:right;color:#888;">Subtotal</div>
          <div style="width:150px;text-align:right;font-weight:600;"><?= rupiah($pesanan->total_harga) ?></div>
        </div>
        <?php if ($pesanan->diskon_nominal > 0): ?>
          <div style="display:flex;justify-content:flex-end;margin-bottom:8px;">
            <div style="width:150px;text-align:right;color:var(--danger);">Diskon</div>
            <div style="width:150px;text-align:right;color:var(--danger);font-weight:600;">-
              <?= rupiah($pesanan->diskon_nominal) ?></div>
          </div>
        <?php endif; ?>
        <div style="display:flex;justify-content:flex-end;margin-bottom:16px;">
          <div style="width:150px;text-align:right;font-size:16px;font-weight:700;">Grand Total</div>
          <div style="width:150px;text-align:right;font-size:16px;font-weight:700;" class="grand">
            <?= rupiah($nota->total_harga) ?></div>
        </div>

        <div style="border-top:2px dashed var(--border);padding-top:16px;">
          <div style="display:flex;justify-content:flex-end;margin-bottom:8px;">
            <div style="width:150px;text-align:right;color:var(--success);">Telah Dibayar</div>
            <div style="width:150px;text-align:right;color:var(--success);font-weight:600;">
              <?= rupiah($nota->total_bayar) ?></div>
          </div>
          <?php if ($nota->sisa_bayar > 0): ?>
            <div style="display:flex;justify-content:flex-end;">
              <div style="width:150px;text-align:right;color:var(--danger);">Sisa Pembayaran</div>
              <div style="width:150px;text-align:right;color:var(--danger);font-weight:600;">
                <?= rupiah($nota->sisa_bayar) ?></div>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </div>

    <div class="nota-footer no-print" style="display:flex;justify-content:center;gap:12px;flex-wrap:wrap;">
      <button onclick="window.print()" class="btn btn-primary btn-lg" style="min-width:200px;justify-content:center;"><i
          class="fas fa-print"></i> Cetak Dokumen</button>
      <a href="<?= base_url('pelanggan/pesanan') ?>" class="btn btn-primary btn-lg"
        style="min-width:200px;justify-content:center;"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>
    <div class="nota-footer" style="display:none;padding-top:0;" id="print-footer">
      <p>Terima kasih telah mempercayakan jahitan Anda kepada Vaelnath.</p>
      <p>Barang yang sudah dibeli/dipesan tidak dapat dikembalikan tanpa persetujuan.</p>
    </div>
  </div>
</div>

<style>
  @media print {
    body {
      background: white !important;
    }

    .no-print {
      display: none !important;
    }

    #print-footer {
      display: block !important;
    }

    .nota-wrapper {
      box-shadow: none;
      max-width: 100%;
      margin: 0;
      padding: 0;
    }

    .nota-header {
      -webkit-print-color-adjust: exact;
      print-color-adjust: exact;
      background: #2C3E50 !important;
      color: white !important;
    }
  }
</style>

<?php $this->load->view('templates/pub_footer'); ?>