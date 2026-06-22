<?php $this->load->view('templates/pub_header'); ?>

<div style="background:var(--primary);padding:40px;text-align:center;color:#fff;">
  <h1 style="color:var(--accent);">Jahit Custom</h1>
  <p style="color:rgba(255,255,255,.7);font-size:15px;max-width:600px;margin:10px auto 0;">
    Pesan pakaian idaman Anda dengan ukuran yang pas dan presisi.
    Lengkapi data di bawah ini untuk melihat estimasi harga.
  </p>
</div>

<section class="section" style="padding-top:40px;  background:#f5f5f5;">
  <div style="max-width:900px;margin:0 auto;">
    <form method="post" action="<?= base_url('pelanggan/custom') ?>" id="form-custom">
      <div class="card">
        <div class="card-header">
          <h5>Detail Pakaian & Bahan</h5>
        </div>
        <div class="card-body">
          <div class="grid-2">
            <div class="form-group">
              <label class="form-label">Jenis Pakaian / Model</label>
              <input type="text" name="jenis_pakaian" class="form-control"
                placeholder="Contoh: Kemeja Lengan Panjang, Kebaya Modern" required>
            </div>
            <div class="form-group">
              <label class="form-label">Jenis Pesanan</label>
              <select name="jenis_order" id="jenis_order" class="form-control"
                onchange="toggleJenisOrder(this.value);hitungEstimasi();" required>
                <option value="custom">Custom Satuan (Boleh DP 50%)</option>
                <option value="konveksi_massal">Konveksi Massal (Wajib Lunas)</option>
              </select>
            </div>
            <div class="form-group" id="box-jumlah-massal" style="display:none;">
              <label class="form-label">Jumlah Konveksi (pcs)</label>
              <input type="number" min="2" name="jumlah_konveksi" id="jumlah_konveksi" class="form-control" value="2"
                onchange="hitungEstimasi()">
            </div>
            <div class="form-group">
              <label class="form-label">Tingkat Kerumitan Model</label>
              <select name="id_kerumitan" id="id_kerumitan" class="form-control" required onchange="hitungEstimasi()">
                <option value="">-- Pilih Tingkat Kerumitan --</option>
                <?php foreach ($kerumitan_list as $k): ?>
                  <option value="<?= $k->id_data ?>" data-faktor="<?= $k->nilai ?>"><?= $k->nama ?>
                    (<?= $k->keterangan ?>)</option>
                <?php endforeach; ?>
              </select>
            </div>
            <div class="form-group" style="grid-column:1/-1;">
              <label class="form-label">Pilih Bahan Kain</label>
              <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(180px,1fr));gap:12px;">
                <?php foreach ($bahan_list as $b): ?>
                  <label style="cursor:pointer;">
                    <input type="radio" name="id_bahan" value="<?= $b->id_data ?>" style="display:none;" required
                      onchange="hitungEstimasi()" id="bahan_<?= $b->id_data ?>" data-harga="<?= $b->nilai ?>">
                    <div class="bahan-card" data-for="bahan_<?= $b->id_data ?>"
                      style="padding:12px;border:2px solid var(--border);border-radius:var(--radius);text-align:center;transition:all .2s;">
                      <div style="font-weight:600;margin-bottom:4px;"><?= $b->nama ?></div>
                      <div style="font-size:12px;color:#888;"><?= rupiah($b->nilai) ?> /m²</div>
                      <div style="font-size:10px;color:#aaa;margin-top:4px;"><?= $b->keterangan ?></div>
                    </div>
                  </label>
                <?php endforeach; ?>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h5>Ukuran Badan (cm)</h5>
        </div>
        <div class="card-body">
          <div
            style="background:#eaf4fb;color:#1a5276;padding:12px 16px;border-radius:var(--radius);font-size:13px;margin-bottom:20px;display:flex;gap:12px;align-items:center;">
            <i class="fas fa-info-circle" style="font-size:20px;"></i>
            Masukkan ukuran sebenarnya dalam centimeter (cm). Jika ada bagian yang tidak diperlukan, isi dengan angka 0.
          </div>
          <div class="ukuran-grid">
            <div class="form-group">
              <label class="form-label">Lingkar Dada</label>
              <input type="number" name="lingkar_dada" id="lingkar_dada" class="form-control" placeholder="cm" required
                oninput="hitungEstimasi()" onchange="hitungEstimasi()">
            </div>
            <div class="form-group">
              <label class="form-label">Lingkar Pinggang</label>
              <input type="number" name="lingkar_pinggang" class="form-control" placeholder="cm" required>
            </div>
            <div class="form-group">
              <label class="form-label">Lingkar Pinggul</label>
              <input type="number" name="lingkar_pinggul" class="form-control" placeholder="cm" required>
            </div>
            <div class="form-group">
              <label class="form-label">Panjang Baju</label>
              <input type="number" name="panjang_baju" id="panjang_baju" class="form-control" placeholder="cm" required
                oninput="hitungEstimasi()" onchange="hitungEstimasi()">
            </div>
            <div class="form-group">
              <label class="form-label">Panjang Lengan</label>
              <input type="number" name="panjang_lengan" class="form-control" placeholder="cm" required>
            </div>
            <div class="form-group">
              <label class="form-label">Lebar Bahu</label>
              <input type="number" name="lebar_bahu" class="form-control" placeholder="cm" required>
            </div>
          </div>
          <div class="form-group mt-2">
            <label class="form-label">Catatan Tambahan untuk Ukuran/Model (Opsional)</label>
            <textarea name="catatan_ukuran" class="form-control"
              placeholder="Contoh: Lengan dibuat model lonceng, kerah sanghai..."></textarea>
          </div>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <h5>Estimasi Harga & Pengiriman</h5>
        </div>
        <div class="card-body">
          <div class="grid-2" style="gap:40px;">
            <div>
              <div class="form-group">
                <label class="form-label">Metode Pengambilan</label>
                <div style="display:flex;gap:16px;">
                  <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="radio" name="jenis_pengiriman" value="ambil_sendiri" checked
                      onchange="toggleAlamat(this.value)"> Ambil di Toko
                  </label>
                  <label style="display:flex;align-items:center;gap:8px;cursor:pointer;">
                    <input type="radio" name="jenis_pengiriman" value="diantar" onchange="toggleAlamat(this.value)">
                    Dikirim (Ekspedisi/Kurir)
                  </label>
                </div>
              </div>
              <div class="form-group" id="box-alamat" style="display:none;margin-top:20px;">
                <label class="form-label">Alamat Lengkap Pengiriman</label>
                <textarea name="alamat_pengiriman" class="form-control"><?= $pelanggan->alamat ?></textarea>
              </div>
              <div class="form-group" style="margin-top:20px;">
                <label class="form-label">Catatan Umum</label>
                <textarea name="catatan" class="form-control" placeholder="Catatan pengiriman dll..."></textarea>
              </div>
            </div>

            <div>
              <div class="estimasi-box">
                <div
                  style="font-size:13px;color:rgba(255,255,255,.7);text-transform:uppercase;letter-spacing:1px;margin-bottom:8px;">
                  Estimasi Harga</div>
                <div class="amount" id="txt-estimasi">Rp 0</div>
                <div style="font-size:11px;color:rgba(255,255,255,.5);margin-top:8px;">
                  *Harga ini adalah estimasi awal berdasarkan luas bahan dan kerumitan. Harga pasti bisa disesuaikan
                  setelah diskusi dengan admin.
                </div>
              </div>

              <div id="info-pembayaran"
                style="margin-top:20px;padding:16px;background:#fef9e7;border:1px solid #f9e79f;border-radius:var(--radius);font-size:12px;color:#9a7d0a;">
                <i class="fas fa-exclamation-triangle"></i> <strong>Sistem DP 50%</strong><br>
                Pesanan custom mewajibkan pembayaran DP (Down Payment) sebesar minimal 50% dari estimasi harga agar
                dapat mulai diproduksi.
              </div>

              <button type="submit" class="btn btn-primary btn-lg mt-3" style="width:100%;justify-content:center;"
                id="btn-submit" disabled>
                Buat Pesanan Custom <i class="fas fa-arrow-right"></i>
              </button>
              <p id="hint-submit" style="text-align:center;font-size:12px;color:#9a7d0a;margin-top:8px;">
                <i class="fas fa-info-circle"></i> Pilih bahan &amp; kerumitan, lalu isi lingkar dada dan panjang baju
                untuk mengaktifkan tombol ini.
              </p>
            </div>
          </div>
        </div>
      </div>
    </form>
  </div>
</section>

<script>
  document.querySelectorAll('input[name="id_bahan"]').forEach(input => {
    input.addEventListener('change', function () {
      document.querySelectorAll('.bahan-card').forEach(c => c.style.cssText = c.style.cssText.replace('background:var(--light-bg);border-color:var(--accent);', ''));
      const card = document.querySelector(`.bahan-card[data-for="${this.id}"]`);
      if (card) {
        card.style.background = 'var(--light-bg)';
        card.style.borderColor = 'var(--accent)';
      }
    });
  });

  function toggleAlamat(val) {
    document.getElementById('box-alamat').style.display = (val === 'diantar') ? 'block' : 'none';
    if (val === 'diantar') document.querySelector('[name=alamat_pengiriman]').required = true;
    else document.querySelector('[name=alamat_pengiriman]').required = false;
  }

  function toggleJenisOrder(val) {
    const box = document.getElementById('box-jumlah-massal');
    const input = document.getElementById('jumlah_konveksi');
    const info = document.getElementById('info-pembayaran');
    if (val === 'konveksi_massal') {
      box.style.display = 'block';
      input.required = true;
      info.innerHTML = '<i class="fas fa-exclamation-triangle"></i> <strong>Pembayaran Lunas</strong><br>Pesanan konveksi massal wajib dibayar lunas penuh sebelum proses produksi dimulai.';
    } else {
      box.style.display = 'none';
      input.required = false;
      info.innerHTML = '<i class="fas fa-exclamation-triangle"></i> <strong>Sistem DP 50%</strong><br>Pesanan custom mewajibkan pembayaran DP (Down Payment) sebesar minimal 50% dari estimasi harga agar dapat mulai diproduksi.';
    }
  }

  function hitungEstimasi() {
    const bahan = document.querySelector('input[name="id_bahan"]:checked');
    const kerumitanEl = document.getElementById('id_kerumitan');
    const kerumitan = kerumitanEl.value;
    const jenisOrder = document.getElementById('jenis_order').value;
    const qtyMassal = parseInt(document.getElementById('jumlah_konveksi').value || '1', 10);
    const ld = parseFloat(document.getElementById('lingkar_dada').value || '0');
    const pb = parseFloat(document.getElementById('panjang_baju').value || '0');

    if (bahan && kerumitan && ld > 0 && pb > 0) {
      const btn = document.getElementById('btn-submit');
      const hint = document.getElementById('hint-submit');
      const hargaBahan = parseFloat(bahan.dataset.harga || '0');
      const selectedKerumitan = kerumitanEl.options[kerumitanEl.selectedIndex];
      const faktorKerumitan = parseFloat(selectedKerumitan?.dataset?.faktor || '0');

      const luas = ((ld / 100) * (pb / 100)) * 2;
      const estimasiSatuan = Math.round(hargaBahan * luas * faktorKerumitan);
      const finalEstimasi = (jenisOrder === 'konveksi_massal') ? (estimasiSatuan * Math.max(1, qtyMassal)) : estimasiSatuan;

      document.getElementById('txt-estimasi').innerText = 'Rp ' + Number(finalEstimasi).toLocaleString('id-ID');
      const enabled = finalEstimasi > 0;
      btn.disabled = !enabled;
      if (hint) hint.style.display = enabled ? 'none' : 'block';
    } else {
      document.getElementById('btn-submit').disabled = true;
      document.getElementById('txt-estimasi').innerText = 'Rp 0';
      const hint = document.getElementById('hint-submit');
      if (hint) hint.style.display = 'block';
    }
  }
</script>

<?php $this->load->view('templates/pub_footer'); ?>