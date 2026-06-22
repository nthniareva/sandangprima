<div style="margin-bottom:20px;display:flex;justify-content:space-between;align-items:center;">
  <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-outline btn-sm"><i class="fas fa-arrow-left"></i>
    Kembali</a>
  <div style="display:flex;gap:10px;align-items:center;">
    <a href="<?= base_url('admin/pesanan/manage/' . $pesanan->id_pesanan) ?>" class="btn btn-primary btn-sm"><i
        class="fas fa-sliders-h"></i> Kelola Status & Pengiriman</a>
    <?php if ($pesanan->status === 'selesai'): ?>
      <a href="<?= base_url('admin/nota/' . $pesanan->id_pesanan) ?>" target="_blank" class="btn btn-secondary btn-sm"><i
          class="fas fa-print"></i> Cetak Nota</a>
    <?php endif; ?>
  </div>
</div>

<div class="card" style="margin-bottom:24px;width:100%;">
  <div class="card-header" style="display:flex;justify-content:space-between;align-items:center;">
    <h5 style="margin:0;">Pesanan #<?= $pesanan->kode_pesanan ?></h5>
    <?= status_badge($pesanan->status) ?>
  </div>
  <div class="card-body" style="padding:28px;">
    <div class="grid-2" style="grid-template-columns:1fr 1fr;gap:32px;margin-bottom:28px;">
      <div>
        <h6 style="color:#888;font-size:11px;text-transform:uppercase;margin-bottom:8px;">Data Pelanggan</h6>
        <div style="font-weight:600;font-size:32px;line-height:1.1;margin-bottom:10px;"><?= $pesanan->nama_pelanggan ?>
        </div>
        <div style="font-size:16px;color:#555;margin-top:4px;"><i class="fas fa-phone"
            style="width:20px;color:#aaa;"></i>
          <?= $pesanan->no_hp ?></div>
        <div style="font-size:16px;color:#555;margin-top:4px;"><i class="fas fa-envelope"
            style="width:20px;color:#aaa;"></i> <?= $pesanan->email ?></div>
      </div>
      <div>
        <h6 style="color:#888;font-size:11px;text-transform:uppercase;margin-bottom:8px;">Informasi Pengiriman</h6>
        <div style="font-weight:600;font-size:22px;line-height:1.2;">
          <?= ucwords(str_replace('_', ' ', $pesanan->jenis_pengiriman)) ?>
        </div>
        <div style="font-size:16px;color:#555;margin-top:8px;line-height:1.5;">
          <?= nl2br($pesanan->alamat_pengiriman ?: $pesanan->alamat) ?>
        </div>
      </div>
    </div>

    <?php if ($pesanan->jenis_pesanan === 'custom' && !empty($ukuran)): ?>
      <div
        style="background:var(--light-bg);padding:18px;border-radius:var(--radius);border-left:3px solid var(--info);margin-bottom:28px;">
        <h6 style="margin-bottom:12px;"><i class="fas fa-ruler-combined text-info"></i> Detail Ukuran Custom
          (<?= $ukuran->jenis_pakaian ?>)</h6>
        <div class="grid-2" style="gap:8px;font-size:14px;">
          <div>Bahan: <strong><?= $ukuran->nama_bahan ?></strong></div>
          <div>Kerumitan: <strong><?= $ukuran->nama_kerumitan ?></strong></div>
          <div>Lingkar Dada: <strong><?= $ukuran->lingkar_dada ?> cm</strong></div>
          <div>Panjang Baju: <strong><?= $ukuran->panjang_baju ?> cm</strong></div>
          <div>Lingkar Pinggang: <strong><?= $ukuran->lingkar_pinggang ?> cm</strong></div>
          <div>Panjang Lengan: <strong><?= $ukuran->panjang_lengan ?> cm</strong></div>
          <div>Lingkar Pinggul: <strong><?= $ukuran->lingkar_pinggul ?> cm</strong></div>
          <div>Lebar Bahu: <strong><?= $ukuran->lebar_bahu ?> cm</strong></div>
        </div>
        <?php if ($ukuran->catatan_ukuran): ?>
          <div style="margin-top:8px;font-size:13px;color:#d35400;background:#fef9e7;padding:8px;border-radius:4px;">
            <strong>Catatan Model:</strong> <?= $ukuran->catatan_ukuran ?>
          </div>
        <?php endif; ?>
      </div>
    <?php endif; ?>

    <h6 style="color:#888;font-size:11px;text-transform:uppercase;margin-bottom:12px;">Rincian Item</h6>
    <div class="table-wrapper">
      <table style="font-size:15px;">
        <thead>
          <tr>
            <th style="width:50px;">No</th>
            <th>Item / Ukuran</th>
            <th style="text-align:center;">Qty</th>
            <th style="text-align:right;">Harga</th>
            <th style="text-align:right;">Total</th>
          </tr>
        </thead>
        <tbody>
          <?php $no = 1;
          foreach ($detail as $d): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td>
                <div style="font-weight:600;"><?= $d->nama_item ?></div>
                <?php if ($d->ukuran || $d->keterangan): ?>
                  <div style="color:#888;font-size:12px;"><?= $d->ukuran ?: $d->keterangan ?></div>
                <?php endif; ?>
              </td>
              <td style="text-align:center;"><?= $d->jumlah ?></td>
              <td style="text-align:right;"><?= rupiah($d->harga_satuan) ?></td>
              <td style="text-align:right;font-weight:600;"><?= rupiah($d->total_harga) ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
        <tfoot>
          <tr>
            <td colspan="4" style="text-align:right;border:none;padding-top:18px;">Subtotal</td>
            <td style="text-align:right;border:none;padding-top:18px;font-weight:600;">
              <?= rupiah($pesanan->total_harga) ?>
            </td>
          </tr>
          <?php if ($pesanan->diskon_nominal > 0): ?>
            <tr>
              <td colspan="4" style="text-align:right;border:none;color:var(--danger);">Diskon</td>
              <td style="text-align:right;border:none;color:var(--danger);font-weight:600;">-
                <?= rupiah($pesanan->diskon_nominal) ?>
              </td>
            </tr>
          <?php endif; ?>
          <tr>
            <td colspan="4" style="text-align:right;border:none;font-size:18px;font-weight:700;">Grand Total</td>
            <td style="text-align:right;border:none;font-size:34px;font-weight:700;color:var(--accent);line-height:1;">
              <?= rupiah($pesanan->grand_total) ?>
            </td>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>