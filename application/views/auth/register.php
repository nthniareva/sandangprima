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
    </div>

    <div class="auth-right">
      <div style="margin-bottom:30px;">
        <a href="<?= base_url() ?>" style="color:var(--accent);font-size:13px;">
          <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
      </div>
      <h2>Daftar Akun Baru</h2>
      <p class="auth-sub">Buat akun untuk mulai memesan</p>

      <?php if (!empty($error)): ?>
        <?= $error ?>
      <?php endif; ?>

      <form method="post" action="<?= base_url('register') ?>">
        <div class="form-group">
          <label class="form-label">Nama Lengkap</label>
          <input type="text" name="nama" class="form-control" value="<?= set_value('nama') ?>" required autofocus>
        </div>
        <div class="form-group">
          <label class="form-label">Alamat Email</label>
          <input type="email" name="email" class="form-control" value="<?= set_value('email') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">No. WhatsApp / HP</label>
          <input type="text" name="no_hp" class="form-control" value="<?= set_value('no_hp') ?>" required>
        </div>
        <div class="form-group">
          <label class="form-label">Alamat Lengkap</label>
          <textarea name="alamat" class="form-control" required><?= set_value('alamat') ?></textarea>
        </div>
        <div class="form-row">
          <div class="form-group">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="form-group">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="confirm_password" class="form-control" required minlength="6">
          </div>
        </div>
        <button type="submit" class="btn btn-primary btn-lg" style="width:100%;justify-content:center;margin-top:8px;">
          <i class="fas fa-user-plus"></i> Daftar
        </button>
      </form>

      <div style="text-align:center;margin-top:24px;font-size:14px;">
        Sudah punya akun?
        <a href="<?= base_url('login') ?>" style="font-weight:600;">Masuk di sini</a>
      </div>
    </div>
  </div>
</body>

</html>