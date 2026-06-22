<?php $this->load->view('templates/pub_header'); ?>

<div class="section bg-light" style="padding:0;">
  <style>
    .dashboard-page-wrap {
      width: 100%;
      margin: 0;
    }

    .dashboard-shell {
      display: grid;
      grid-template-columns: 280px minmax(0, 1fr);
      gap: 0;
      align-items: start;
    }

    .dashboard-shell .pelanggan-sidebar-panel {
      border-radius: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
      height: 100vh;
      padding-top: var(--pub-nav-h);
      top: 0;
    }

    .dashboard-shell .ps-nav {
      flex: 1;
    }

    .dashboard-shell .ps-footer {
      margin-top: auto;
      padding-bottom: 20px;
    }

    .dashboard-content {
      padding: calc(var(--pub-nav-h) + 32px) 40px 32px;
      max-width: 1400px;
      margin: 0 auto;
      width: 100%;
    }

    .dashboard-content>h2 {
      font-size: 28px;
      color: var(--primary);
      margin: 0 0 28px 0;
      padding-bottom: 4px;
      border-bottom: 2px solid var(--accent);
      display: inline-block;
    }

    .pelanggan-stats-row {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 20px;
      margin-bottom: 28px;
    }

    .pelanggan-stats-row .stat-card {
      min-height: 100px;
      padding: 18px 22px;
    }

    .pelanggan-stats-row .stat-card .icon {
      width: 48px;
      height: 48px;
      font-size: 20px;
    }

    .pelanggan-stats-row .stat-card .number {
      font-size: 32px;
      line-height: 1.1;
    }

    .pelanggan-stats-row .stat-card .label {
      font-size: 11px;
      font-weight: 500;
    }

    .card {
      margin-bottom: 0;
    }

    .pelanggan-order-table {
      width: 100%;
      border-collapse: collapse;
    }

    .pelanggan-order-table thead {
      background: var(--primary);
    }

    .pelanggan-order-table th {
      background: var(--primary);
      color: var(--white);
      padding: 13px 16px;
      font-weight: 500;
      font-size: 13px;
      text-align: center;
      white-space: nowrap;
    }

    .pelanggan-order-table td {
      padding: 12px 16px;
      border-bottom: 1px solid var(--border);
      text-align: center;
      vertical-align: middle;
      font-size: 13px;
    }

    .pelanggan-order-table tbody tr:hover {
      background: #faf8f5;
    }

    .pelanggan-order-table tbody tr:last-child td {
      border-bottom: none;
    }

    @media (max-width: 991px) {
      .dashboard-shell {
        grid-template-columns: 1fr;
      }

      .dashboard-shell .pelanggan-sidebar-panel {
        height: auto;
        min-height: auto;
        padding-top: var(--pub-nav-h);
      }

      .dashboard-content {
        padding: calc(var(--pub-nav-h) + 24px) 20px 24px;
      }

      .pelanggan-stats-row {
        grid-template-columns: 1fr;
        gap: 16px;
      }
    }

    @media (max-width: 768px) {
      .dashboard-content {
        padding: calc(var(--pub-nav-h) + 20px) 16px 20px;
      }

      .pelanggan-order-table {
        font-size: 12px;
      }

      .pelanggan-order-table th,
      .pelanggan-order-table td {
        padding: 10px 8px;
      }
    }
  </style>

  <div class="dashboard-page-wrap">
    <div class="dashboard-shell">
      <?php $this->load->view('pelanggan/_sidebar'); ?>

      <!-- Main Content -->
      <div class="dashboard-content">
        <h2>Dashboard Pelanggan</h2>

        <div class="pelanggan-stats-row">
          <div class="stat-card accent">
            <div class="icon"><i class="fas fa-shopping-bag"></i></div>
            <div>
              <div class="label">Total Pesanan</div>
              <div class="number"><?= $total_pesanan ?></div>
            </div>
          </div>
          <div class="stat-card info">
            <div class="icon"><i class="fas fa-clock"></i></div>
            <div>
              <div class="label">Diproses/Produksi</div>
              <div class="number"><?= $diproses ?></div>
            </div>
          </div>
          <div class="stat-card success">
            <div class="icon"><i class="fas fa-check-circle"></i></div>
            <div>
              <div class="label">Selesai</div>
              <div class="number"><?= $selesai ?></div>
            </div>
          </div>
        </div>

        <div class="card">
          <div class="card-header">
            <h5>Pesanan Terbaru</h5>
            <a href="<?= base_url('pelanggan/pesanan') ?>" class="btn btn-outline btn-sm">Lihat Semua</a>
          </div>
          <div class="card-body" style="padding:0;">
            <?php if (!empty($pesanan)): ?>
              <div class="table-wrapper">
                <table class="pelanggan-order-table">
                  <thead>
                    <tr>
                      <th>Kode</th>
                      <th>Tanggal</th>
                      <th>Jenis</th>
                      <th>Total</th>
                      <th>Status</th>
                      <th>Aksi</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php foreach (array_slice($pesanan, 0, 5) as $p): ?>
                      <tr>
                        <td><strong><?= $p->kode_pesanan ?></strong></td>
                        <td><?= date('d M Y', strtotime($p->tanggal_pesan)) ?></td>
                        <td><?= $p->jenis_pesanan == 'custom' ? 'Custom' : 'Siap Pakai' ?></td>
                        <td><?= rupiah($p->grand_total) ?></td>
                        <td><?= status_badge($p->status) ?></td>
                        <td>
                          <a href="<?= base_url('pelanggan/pesanan/' . $p->id_pesanan) ?>" class="btn btn-primary btn-sm"><i
                              class="fas fa-eye"></i></a>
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
</div>

<?php $this->load->view('templates/pub_footer'); ?>