<?php $this->load->view('templates/pub_header'); ?>

<div class="section bg-light" style="padding:0;">
  <style>
    .profil-page-wrap {
      width: 100%;
      margin: 0;
    }

    .profil-shell {
      display: grid;
      grid-template-columns: 330px minmax(0, 1fr);
      gap: 0;
      align-items: start;
    }

    .profil-shell .pelanggan-sidebar-panel {
      border-radius: 0;
      min-height: 100vh;
      height: 100vh;
      top: 0;
      padding-top: var(--pub-nav-h);
      display: flex;
      flex-direction: column;
    }

    .profil-shell .ps-nav {
      flex: 1;
    }

    .profil-shell .ps-footer {
      margin-top: auto;
      padding-bottom: 20px;
    }

    .profil-content {
      padding: calc(var(--pub-nav-h) + 24px) 30px 24px;
    }

    @media (max-width: 992px) {
      .profil-shell {
        grid-template-columns: 1fr;
      }

      .profil-shell .pelanggan-sidebar-panel {
        height: 100vh;
        top: 0;
      }

      .profil-content {
        padding: calc(var(--pub-nav-h) + 16px) 16px 20px;
      }
    }
  </style>

  <div class="profil-page-wrap">
    <div class="profil-shell">
      <?php $this->load->view('pelanggan/_sidebar'); ?>

      <!-- Main Content -->
      <div class="profil-content">
        <h2 style="margin-bottom:24px;">Profil Saya</h2>

        <?php if ($this->session->flashdata('success')): ?>
          <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
          </div>
        <?php endif; ?>

        <div class="card">
          <div class="card-body">
            <form method="post" action="<?= base_url('pelanggan/profil') ?>">
              <div class="form-row">
                <div class="form-group">
                  <label class="form-label">Nama Lengkap</label>
                  <input type="text" name="nama" class="form-control" value="<?= $pelanggan->nama ?>" required>
                </div>
                <div class="form-group">
                  <label class="form-label">Email (Tidak bisa diubah)</label>
                  <input type="email" class="form-control" value="<?= $pelanggan->email ?>" readonly disabled
                    style="background:#f5f5f5;">
                </div>
              </div>
              <div class="form-group">
                <label class="form-label">No. HP / WhatsApp</label>
                <input type="text" name="no_hp" class="form-control" value="<?= $pelanggan->no_hp ?>" required>
              </div>
              <div class="form-group">
                <label class="form-label">Alamat Lengkap</label>
                <textarea name="alamat" class="form-control" required><?= $pelanggan->alamat ?></textarea>
              </div>
              <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Simpan Perubahan</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('templates/pub_footer'); ?>