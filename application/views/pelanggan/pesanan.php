<?php $this->load->view('templates/pub_header'); ?>

<div class="section bg-light" style="padding:0;">
  <style>
    .pesanan-page-wrap {
      width: 100%;
      margin: 0;
    }

    .pesanan-shell {
      display: grid;
      grid-template-columns: 330px minmax(0, 1fr);
      gap: 0;
      align-items: start;
    }

    .pesanan-shell .pelanggan-sidebar-panel {
      border-radius: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      height: 100vh;
      padding-top: var(--pub-nav-h);
      top: 0;
    }

    .pesanan-shell .ps-nav {
      flex: 1;
    }

    .pesanan-shell .ps-footer {
      margin-top: auto;
      padding-bottom: 20px;
    }

    .pesanan-content {
      padding: calc(var(--pub-nav-h) + 24px) 30px 24px;
    }

    .riwayat-card {
      overflow: hidden;
    }

    .riwayat-table {
      width: 100%;
      border-collapse: collapse;
    }

    .riwayat-table th,
    .riwayat-table td {
      vertical-align: middle;
      text-align: center;
      padding: 12px 8px;
      border-bottom: 1px solid var(--border);
    }

    .riwayat-table th:last-child,
    .riwayat-table td:last-child {
      border-bottom: 1px solid var(--border);
    }

    .riwayat-table tbody tr:last-child td {
      border-bottom: none;
    }

    .riwayat-table tbody tr:nth-child(even) {
      background: #fcfbf8;
    }

    @media (max-width: 992px) {
      .pesanan-shell {
        grid-template-columns: 1fr;
      }

      .pesanan-shell .pelanggan-sidebar-panel {
        height: 100vh;
        top: 0;
      }

      .pesanan-content {
        padding: calc(var(--pub-nav-h) + 16px) 16px 20px;
      }
    }
  </style>

  <div class="pesanan-page-wrap">
    <div class="pesanan-shell">
      <?php $this->load->view('pelanggan/_sidebar'); ?>

      <!-- Main Content -->
      <div class="pesanan-content">
        <div class="flex-between" style="margin-bottom:24px;">
          <h2 style="margin:0;">Riwayat Pesanan</h2>
        </div>

        <div class="card riwayat-card">
          <div class="card-body" style="padding:0;">
            <?php if (!empty($pesanan)): ?>
              <div class="table-wrapper">
                <table class="riwayat-table">
                  <thead>
                    <tr>
                      <th style="text-align:center;">Kode</th>
                      <th style="text-align:center;">Tanggal</th>
                      <th style="text-align:center;">Jenis</th>
                      <th style="text-align:center;">Total</th>
                      <th style="text-align:center;">Status</th>
                      <th style="text-align:center;">Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach ($pesanan as $p): ?>
                      <tr>
                        <td style="text-align:center;"><strong><?= $p->kode_pesanan ?></strong></td>
                        <td style="text-align:center;"><?= date('d M Y H:i', strtotime($p->tanggal_pesan)) ?></td>
                        <td style="text-align:center;"><?= $p->jenis_pesanan == 'custom' ? 'Custom' : 'Siap Pakai' ?></td>
                        <td style="text-align:center;"><?= rupiah($p->grand_total) ?></td>
                        <td style="text-align:center;"><?= status_badge($p->status) ?></td>
                        <td style="text-align:center;">
                          <a href="<?= base_url('pelanggan/pesanan/' . $p->id_pesanan) ?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> Detail</a>
                        </td>
                      </tr>
                    <?php endforeach; ?>
                  </tbody>
                </table>
              </div>
            <?php else: ?>
              <div class="empty-state">
                <i class="fas fa-shopping-bag"></i>
                <p>Belum ada pesanan.</p>
                <a href="<?= base_url('katalog') ?>" class="btn btn-primary mt-2">Belanja Sekarang</a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<?php $this->load->view('templates/pub_footer'); ?>