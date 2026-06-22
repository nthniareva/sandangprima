<?php $this->load->view('templates/pub_header'); ?>

<div style="background:var(--primary);padding:40px;text-align:center;color:#fff;">
  <h1 style="color:var(--accent);">Detail Produk</h1>
  <div class="breadcrumb" style="justify-content:center;margin-top:10px;">
    <a href="<?= base_url() ?>" style="color:rgba(255,255,255,.6);">Beranda</a>
    <i class="fas fa-chevron-right" style="color:rgba(255,255,255,.4);font-size:11px;"></i>
    <a href="<?= base_url('katalog') ?>" style="color:rgba(255,255,255,.6);">Katalog</a>
    <i class="fas fa-chevron-right" style="color:rgba(255,255,255,.4);font-size:11px;"></i>
    <span style="color:var(--accent);"><?= $produk->nama_produk ?></span>
  </div>
</div>

<section class="section" style="background:var(--light-bg);">
  <div style="max-width:1000px;margin:0 auto;">
    <?php if ($this->session->flashdata('error')): ?>
      <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $this->session->flashdata('error') ?>
      </div>
    <?php endif; ?>
    <?php if ($this->session->flashdata('success')): ?>
      <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
      </div>
    <?php endif; ?>

    <div class="grid-2" style="gap:32px;">
      <!-- Gambar Produk -->
      <div>
        <?php
        $main_image = produk_image_url($produk->foto, $produk->kategori);
        $gallery_images = [$main_image];

        if (!empty($produk->foto)) {
          $name = pathinfo($produk->foto, PATHINFO_FILENAME);
          $allowed_ext = ['jpg', 'jpeg', 'png', 'webp'];
          for ($i = 2; $i <= 3; $i++) {
            foreach ($allowed_ext as $ext) {
              $variant = $name . '_' . $i . '.' . $ext;
              if (file_exists(FCPATH . 'uploads/katalog/' . $variant)) {
                $gallery_images[] = base_url('uploads/katalog/' . $variant);
                break;
              }
            }
          }
        }
        ?>
        <div class="card" style="overflow:hidden;">
          <div class="product-image-stage">
            <img id="detail-main-image" src="<?= $main_image ?>" alt="<?= $produk->nama_produk ?>"
              style="width:100%;height:520px;object-fit:contain;background:#f7f7f7;display:block;">
          </div>
        </div>

        <?php if (count($gallery_images) > 1): ?>
          <div class="detail-thumb-list" style="display:flex;gap:10px;margin-top:12px;">
            <?php foreach ($gallery_images as $idx => $img): ?>
              <button type="button" class="detail-thumb-btn <?= $idx === 0 ? 'active' : '' ?>" data-src="<?= $img ?>"
                style="border:1px solid var(--border);background:#fff;border-radius:8px;padding:4px;cursor:pointer;">
                <img src="<?= $img ?>" alt="Thumbnail <?= $idx + 1 ?>"
                  style="width:68px;height:68px;object-fit:cover;border-radius:6px;display:block;">
              </button>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Info Produk -->
      <div>
        <div class="card">
          <div class="card-body">
            <span class="badge badge-secondary"><?= $produk->kategori ?></span>
            <h2 style="margin-top:10px;font-size:26px;"><?= $produk->nama_produk ?></h2>
            <div style="font-size:28px;font-weight:700;color:var(--accent);margin:12px 0;"><?= rupiah($produk->harga) ?>
            </div>
            <p style="color:#888;font-size:14px;line-height:1.7;"><?= nl2br($produk->deskripsi) ?></p>
            <hr class="divider">
            <div class="grid-2" style="gap:12px;margin-bottom:16px;">
              <div><span style="font-size:12px;color:#888;">Bahan</span>
                <div style="font-weight:600;"><?= $produk->bahan ?></div>
              </div>
              <div><span style="font-size:12px;color:#888;">Total Stok</span>
                <div style="font-weight:600;"><?= $produk->total_stok ?> pcs</div>
              </div>
            </div>

            <?php if (!empty($stok)): ?>
              <!-- Form Pesan -->
              <?php if (is_logged_in() && is_pelanggan()): ?>
                <form method="post" action="<?= base_url('pelanggan/keranjang') ?>">
                  <input type="hidden" name="action" value="tambah">
                  <input type="hidden" name="id_katalog" value="<?= $produk->id_katalog ?>">
                  <div class="form-group">
                    <label class="form-label">Pilih Ukuran</label>
                    <div style="display:flex;gap:8px;flex-wrap:wrap;">
                      <?php foreach ($stok as $s): ?>
                        <?php if ($s->jumlah > 0): ?>
                          <label style="cursor:pointer;">
                            <input type="radio" name="ukuran" value="<?= $s->ukuran ?>" style="display:none;" required
                              id="ukuran_<?= $s->ukuran ?>">
                            <span class="ukuran-btn" data-for="ukuran_<?= $s->ukuran ?>"
                              style="display:inline-block;padding:8px 16px;border:2px solid var(--border);border-radius:6px;font-weight:600;transition:all .2s;min-width:50px;text-align:center;">
                              <?= $s->ukuran ?>
                              <div style="font-size:10px;color:#888;"><?= $s->jumlah ?> pcs</div>
                            </span>
                          </label>
                        <?php endif; ?>
                      <?php endforeach; ?>
                    </div>
                  </div>
                  <div class="form-group">
                    <label class="form-label">Jumlah</label>
                    <div style="display:flex;align-items:center;gap:10px;">
                      <button type="button"
                        onclick="this.nextElementSibling.value=Math.max(1,+this.nextElementSibling.value-1)"
                        class="btn btn-outline btn-sm">−</button>
                      <input type="number" name="jumlah" value="1" min="1" max="10" class="form-control"
                        style="width:70px;text-align:center;">
                      <button type="button"
                        onclick="this.previousElementSibling.value=Math.min(10,+this.previousElementSibling.value+1)"
                        class="btn btn-outline btn-sm">+</button>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-primary btn-lg" style="width:100%;">
                    <i class="fas fa-cart-plus"></i> Tambah ke Keranjang
                  </button>
                </form>
              <?php else: ?>
                <div class="alert alert-info">
                  <i class="fas fa-info-circle"></i>
                  <a href="<?= base_url('login') ?>" style="color:var(--info);font-weight:600;">Masuk</a> untuk memesan
                  produk ini.
                </div>
              <?php endif; ?>
            <?php else: ?>
              <div class="alert alert-warning"><i class="fas fa-exclamation-triangle"></i> Stok habis. Hubungi kami untuk
                pre-order.</div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<script>
  const ukuranButtons = document.querySelectorAll('.ukuran-btn');

  // Ensure only one ukuran looks selected at any time.
  ukuranButtons.forEach(btn => {
    btn.addEventListener('click', function () {
      ukuranButtons.forEach(b => {
        b.classList.remove('selected');
        b.style.background = '';
        b.style.color = '';
        b.style.borderColor = '';
      });

      this.classList.add('selected');
      this.style.background = 'var(--accent)';
      this.style.color = '#fff';
      this.style.borderColor = 'var(--accent)';

      const radio = document.getElementById(this.dataset.for);
      if (radio) {
        radio.checked = true;
      }
    });
  });

  const mainImage = document.getElementById('detail-main-image');
  const thumbs = document.querySelectorAll('.detail-thumb-btn');
  thumbs.forEach(btn => {
    btn.addEventListener('click', function () {
      const src = this.getAttribute('data-src');
      if (mainImage && src) {
        mainImage.src = src;
      }
      thumbs.forEach(t => t.classList.remove('active'));
      this.classList.add('active');
    });
  });
</script>

<?php $this->load->view('templates/pub_footer'); ?>