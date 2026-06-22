<?php $this->load->view('templates/pub_header'); ?>

<div class="section" style="background:#f5f5f5; padding:20px 0;">
  <div style="max-width:1100px;margin:0 auto; padding-top:50px;">

    <div class="breadcrumb">
      <a href="<?= base_url('pelanggan/pesanan') ?>">Riwayat Pesanan</a>
      <i class="fas fa-chevron-right" style="font-size:11px;"></i>
      <span>Detail <?= $pesanan->kode_pesanan ?></span>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <?php
    // Tampilkan banner jika ada pembayaran yang ditolak
    $has_ditolak = false;
    foreach ((array) $pembayaran as $pb_item) {
      if ($pb_item->status_verifikasi === 'ditolak') {
        $has_ditolak = true;
        break;
      }
    }
    ?>
    <?php if ($has_ditolak): ?>
      <div class="alert alert-danger" style="display:flex;align-items:center;gap:12px;">
        <i class="fas fa-times-circle" style="font-size:20px;flex-shrink:0;"></i>
        <div>
          <strong>Pembayaran Ditolak!</strong> Bukti pembayaran Anda ditolak oleh admin.
          Silakan cek dan upload ulang bukti pembayaran yang valid.
          <a href="<?= base_url('pelanggan/pembayaran/' . $pesanan->id_pesanan) ?>" class="btn btn-danger btn-sm"
            style="margin-left:12px;">
            <i class="fas fa-credit-card"></i> Lihat &amp; Upload Ulang
          </a>
        </div>
      </div>
    <?php endif; ?>

    <div class="card">
      <div class="card-header">
        <div style="display:flex;align-items:center;gap:12px;">
          <h5 style="margin:0;">Pesanan #<?= $pesanan->kode_pesanan ?></h5>
          <?= status_badge($pesanan->status) ?>
        </div>
        <div>
          <?php if ($pesanan->status === 'pending' || $pesanan->status === 'diproses' || $pesanan->status === 'produksi' || $pesanan->status === 'selesai'): ?>
            <a href="<?= base_url('pelanggan/pembayaran/' . $pesanan->id_pesanan) ?>" class="btn btn-primary btn-sm"><i
                class="fas fa-credit-card"></i> Info Pembayaran</a>
          <?php endif; ?>
          <?php if ($pesanan->status === 'selesai'): ?>
            <a href="<?= base_url('pelanggan/nota/' . $pesanan->id_pesanan) ?>" class="btn btn-success btn-sm"><i
                class="fas fa-print"></i> Cetak Struk</a>
          <?php endif; ?>
        </div>
      </div>
      <div class="card-body">
        <div class="grid-2" style="gap:40px;">

          <div>
            <h6 style="color:#888;text-transform:uppercase;font-size:11px;letter-spacing:1px;margin-bottom:12px;">
              Informasi Pesanan</h6>
            <table style="width:100%;font-size:14px;">
              <tr>
                <td style="padding:6px 0;color:#888;border:none;">Tanggal Pesan</td>
                <td style="padding:6px 0;font-weight:600;border:none;">
                  <?= date('d M Y H:i', strtotime($pesanan->tanggal_pesan)) ?>
                </td>
              </tr>
              <tr>
                <td style="padding:6px 0;color:#888;border:none;">Jenis Pesanan</td>
                <td style="padding:6px 0;font-weight:600;border:none;">
                  <?= $pesanan->jenis_pesanan == 'custom' ? 'Jahit Custom' : 'Pakaian Siap Pakai' ?>
                </td>
              </tr>
              <tr>
                <td style="padding:6px 0;color:#888;border:none;">Estimasi Selesai</td>
                <td style="padding:6px 0;font-weight:600;border:none;">
                  <?= $pesanan->tanggal_selesai_est ? date('d M Y', strtotime($pesanan->tanggal_selesai_est)) : '-' ?>
                </td>
              </tr>
              <tr>
                <td style="padding:6px 0;color:#888;border:none;">Pengiriman</td>
                <td style="padding:6px 0;font-weight:600;border:none;">
                  <?= ucwords(str_replace('_', ' ', $pesanan->jenis_pengiriman)) ?>
                </td>
              </tr>
            </table>

            <?php if ($pesanan->jenis_pesanan === 'custom' && !empty($ukuran)): ?>
              <div
                style="margin-top:24px;padding:16px;background:var(--light-bg);border-radius:var(--radius);border-left:3px solid var(--accent);">
                <h6 style="margin-bottom:12px;">Detail Ukuran Custom (<?= $ukuran->jenis_pakaian ?>)</h6>
                <div class="grid-2" style="gap:8px;font-size:13px;">
                  <div>Bahan: <strong><?= $ukuran->nama_bahan ?></strong></div>
                  <div>Kerumitan: <strong><?= $ukuran->nama_kerumitan ?></strong></div>
                  <div>L. Dada: <strong><?= $ukuran->lingkar_dada ?> cm</strong></div>
                  <div>L. Pinggang: <strong><?= $ukuran->lingkar_pinggang ?> cm</strong></div>
                  <div>L. Pinggul: <strong><?= $ukuran->lingkar_pinggul ?> cm</strong></div>
                  <div>P. Baju: <strong><?= $ukuran->panjang_baju ?> cm</strong></div>
                  <div>P. Lengan: <strong><?= $ukuran->panjang_lengan ?> cm</strong></div>
                  <div>L. Bahu: <strong><?= $ukuran->lebar_bahu ?> cm</strong></div>
                </div>
                <?php if ($ukuran->catatan_ukuran): ?>
                  <div style="margin-top:8px;font-size:13px;color:#666;">Catatan: <?= $ukuran->catatan_ukuran ?></div>
                <?php endif; ?>
              </div>
            <?php endif; ?>
          </div>

          <div>
            <h6 style="color:#888;text-transform:uppercase;font-size:11px;letter-spacing:1px;margin-bottom:12px;">
              Informasi Pelanggan</h6>
            <div style="padding:16px;border:1px solid var(--border);border-radius:var(--radius);">
              <div style="font-weight:600;font-size:16px;margin-bottom:4px;"><?= $pesanan->nama_pelanggan ?></div>
              <div style="color:#666;font-size:14px;margin-bottom:4px;"><i class="fas fa-phone"
                  style="width:16px;color:#aaa;"></i> <?= $pesanan->no_hp ?></div>
              <div style="color:#666;font-size:14px;margin-bottom:12px;"><i class="fas fa-envelope"
                  style="width:16px;color:#aaa;"></i> <?= $pesanan->email ?></div>
              <div style="color:#666;font-size:13px;border-top:1px dashed var(--border);padding-top:12px;">
                <strong>Alamat Pengiriman:</strong><br>
                <?= nl2br($pesanan->alamat_pengiriman ?: $pesanan->alamat) ?>
              </div>
            </div>
          </div>

        </div>
      </div>
    </div>

    <!-- Rincian Item -->
    <div class="card mt-3">
      <div class="card-header">
        <h5>Rincian Produk</h5>
      </div>
      <div class="card-body" style="padding:0;">
        <div class="table-wrapper">
          <table style="width:100%;border-collapse:collapse;">
            <thead>
              <tr>
                <th style="width:50px;text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">No</th>
                <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Item</th>
                <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Keterangan / Ukuran</th>
                <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Jumlah</th>
                <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Harga</th>
                <th style="text-align:center;padding:12px;border-bottom:1px solid #e3e8ef;">Total</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              foreach ($detail as $d): ?>
                <tr>
                  <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $no++ ?></td>
                  <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;">
                    <div style="font-weight:600;"><?= $d->nama_item ?></div>
                    <?php if ($d->bahan): ?>
                      <div style="font-size:12px;color:#888;"><?= $d->bahan ?></div><?php endif; ?>
                  </td>
                  <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $d->ukuran ?: $d->keterangan ?></td>
                  <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= $d->jumlah ?></td>
                  <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;"><?= rupiah($d->harga_satuan) ?></td>
                  <td style="text-align:center;padding:10px;border-bottom:1px solid #e3e8ef;font-weight:600;"><?= rupiah($d->total_harga) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="5" style="text-align:right;border:none;padding-top:16px;">Subtotal</td>
                <td style="text-align:right;border:none;padding-top:16px;font-weight:600;">
                  <?= rupiah($pesanan->total_harga) ?>
                </td>
              </tr>
              <?php if ($pesanan->diskon_nominal > 0): ?>
                <tr>
                  <td colspan="5" style="text-align:right;border:none;color:var(--danger);">Diskon</td>
                  <td style="text-align:right;border:none;color:var(--danger);font-weight:600;">-
                    <?= rupiah($pesanan->diskon_nominal) ?>
                  </td>
                </tr>
              <?php endif; ?>
              <tr>
                <td colspan="5" style="text-align:right;border:none;font-size:16px;font-weight:700;">Grand Total</td>
                <td style="text-align:right;border:none;font-size:18px;font-weight:700;color:var(--accent);">
                  <?= rupiah($pesanan->grand_total) ?>
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
    </div>

  </div>
</div>

<?php $this->load->view('templates/pub_footer'); ?>