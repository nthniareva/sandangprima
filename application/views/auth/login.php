<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $title ?></title>
  <link rel="stylesheet"
    href="<?= base_url('assets/css/style.css?v=' . @filemtime(FCPATH . 'assets/css/style.css')) ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body class="auth-layout">
  <div class="auth-page">
    <div class="auth-left">
      <div style="font-family:'Playfair Display',serif;font-size:52px;color:var(--accent);margin-bottom:8px;">✦</div>
      <h1>Vaelnath</h1>
      <p>Konveksi berkualitas tinggi dengan pengerjaan teliti dan bahan pilihan terbaik.</p>
      <div style="margin-top:40px;display:grid;gap:16px;width:100%;max-width:280px;">
        <div style="display:flex;align-items:center;gap:12px;color:rgba(255,255,255,.7);">
          <i class="fas fa-check-circle" style="color:var(--accent);"></i> Ukuran Custom Presisi
        </div>
        <div style="display:flex;align-items:center;gap:12px;color:rgba(255,255,255,.7);">
          <i class="fas fa-check-circle" style="color:var(--accent);"></i> Bahan Premium Pilihan
        </div>
        <div style="display:flex;align-items:center;gap:12px;color:rgba(255,255,255,.7);">
          <i class="fas fa-check-circle" style="color:var(--accent);"></i> Garansi Kepuasan
        </div>
      </div>
    </div>

    <div class="auth-right">
      <div style="margin-bottom:30px;">
        <a href="<?= base_url() ?>" style="color:var(--accent);font-size:13px;">
          <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
      </div>
      <h2>Selamat Datang</h2>
      <p class="auth-sub">Masuk ke akun Vaelnath Anda</p>

      <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $this->session->flashdata('success') ?>
        </div>
      <?php endif; ?>
      <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
      <?php endif; ?>

      <?php $login_action = !empty($ctx) ? 'login/' . $ctx : 'login'; ?>
      <form method="post" action="<?= base_url($login_action) ?>" id="form-login">
        <?php if (empty($ctx)): ?>
          <div class="form-group">
            <label class="form-label">Login Sebagai</label>
            <select name="ctx" class="form-control" required>
              <option value="pelanggan" <?= set_select('ctx', 'pelanggan', TRUE) ?>>Pelanggan</option>
              <option value="admin" <?= set_select('ctx', 'admin') ?>>Admin</option>
              <option value="produksi" <?= set_select('ctx', 'produksi') ?>>Produksi</option>
            </select>
          </div>
        <?php else: ?>
          <input type="hidden" name="ctx" value="<?= htmlspecialchars($ctx, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <?php if (!empty($redirect)): ?>
          <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirect, ENT_QUOTES, 'UTF-8') ?>">
        <?php endif; ?>
        <div class="form-group">
          <label class="form-label">Email / Username</label>
          <input type="text" name="identity" class="form-control" id="identity"
            placeholder="email@example.com atau nama akun" value="<?= set_value('identity') ?: set_value('email') ?>"
            required autofocus>
        </div>
        <div class="form-group">
          <label class="form-label">Password</label>
          <div style="position:relative;">
            <input type="password" name="password" class="form-control" id="password" placeholder="Masukkan password"
              required>
            <button type="button" onclick="togglePass()"
              style="position:absolute;right:12px;top:50%;transform:translateY(-50%);background:none;border:none;color:#888;cursor:pointer;">
              <i class="fas fa-eye" id="pass-icon"></i>
            </button>
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;margin-top:8px;">
          <i class="fas fa-sign-in-alt"></i> Masuk
        </button>
      </form>

      <div style="text-align:center;margin-top:24px;font-size:14px;">
        Belum punya akun?
        <a href="<?= base_url('register') ?>" style="font-weight:600;">Daftar Sekarang</a>
      </div>
    </div>
  </div>

  <script>
    function togglePass() {
      const p = document.getElementById('password');
      const i = document.getElementById('pass-icon');
      if (p.type === 'password') { p.type = 'text'; i.className = 'fas fa-eye-slash'; }
      else { p.type = 'password'; i.className = 'fas fa-eye'; }
    }
  </script>
</body>

</html>