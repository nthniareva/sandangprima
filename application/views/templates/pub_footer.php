<footer class="pub-footer" style="padding:30px 24px 10px;">
  <div class="footer-grid" style="max-width:1200px;margin:0 auto;grid-template-columns:1fr;">
    <div style="text-align:center;">
      <div class="brand">Vaelnath</div>
      <p style="margin-top:12px;font-size:13px;line-height:1.7;">
        Konveksi berkualitas tinggi dengan pengerjaan teliti dan bahan pilihan terbaik.
        Melayani pesanan siap pakai dan custom.
      </p>
      <ul style="margin-top:16px;display:flex;flex-wrap:wrap;gap:8px 22px;justify-content:center;">
        <li style="color:rgba(255,255,255,.6);font-size:13px;margin-bottom:0;"><i class="fas fa-map-marker-alt"
            style="width:16px;color:var(--accent)"></i> Jl. Konveksi No.1, Jakarta</li>
        <li style="color:rgba(255,255,255,.6);font-size:13px;margin-bottom:0;"><i class="fas fa-phone"
            style="width:16px;color:var(--accent)"></i> +62 812-3456-7890</li>
        <li style="color:rgba(255,255,255,.6);font-size:13px;margin-bottom:0;"><i class="fas fa-envelope"
            style="width:16px;color:var(--accent)"></i> info@vaelnath.com</li>
        <li style="color:rgba(255,255,255,.6);font-size:13px;margin-bottom:0;"><i class="fas fa-clock"
            style="width:16px;color:var(--accent)"></i> Senin–Sabtu, 08:00–17:00</li>
      </ul>
      <div style="margin-top:14px;display:flex;gap:12px;justify-content:center;">
        <a href="#" style="color:rgba(255,255,255,.6);font-size:18px;"><i class="fab fa-instagram"></i></a>
        <a href="#" style="color:rgba(255,255,255,.6);font-size:18px;"><i class="fab fa-facebook"></i></a>
        <a href="#" style="color:rgba(255,255,255,.6);font-size:18px;"><i class="fab fa-whatsapp"></i></a>
      </div>
    </div>
  </div>
  <div class="footer-bottom" style="margin-top:20px;padding-top:12px;">
    <p>&copy; <?= date('Y') ?> Vaelnath. Semua hak dilindungi.</p>
  </div>
</footer>
<script src="<?= base_url('assets/js/app.js?v=' . @filemtime(FCPATH . 'assets/js/app.js')) ?>"></script>
<?php if (isset($extra_js))
  echo $extra_js; ?>
</body>

</html>