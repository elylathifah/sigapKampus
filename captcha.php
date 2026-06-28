<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Verifikasi — SIGAP KAMPUS</title>
  <link rel="stylesheet" href="assets/style.css">
  <style>
    .captcha-page-inner {
      max-width: 480px;
      margin: 0 auto;
    }
    .captcha-card {
      background: var(--bg-card);
      border-radius: var(--radius-lg);
      box-shadow: var(--shadow-md);
      padding: 44px 40px;
      text-align: center;
    }
    .captcha-icon {
      font-size: 48px;
      margin-bottom: 12px;
      display: block;
    }
    .captcha-card h2 {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 22px; font-weight: 800;
      color: var(--text); margin-bottom: 8px;
    }
    .captcha-card p {
      font-size: 14px; color: var(--text-muted);
      margin-bottom: 28px; line-height: 1.55;
    }
    .captcha-math-display {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 28px; font-weight: 800;
      color: var(--purple-dark);
      background: var(--gradient-soft);
      border: 2px solid var(--border);
      border-radius: 12px;
      padding: 16px 32px;
      display: inline-block;
      letter-spacing: 4px;
      margin-bottom: 20px;
      user-select: none;
    }
    .captcha-input-row {
      display: flex; gap: 10px; align-items: center;
      justify-content: center; margin-bottom: 24px;
    }
    .captcha-input-row .form-control {
      max-width: 120px;
      font-size: 20px;
      font-weight: 700;
      text-align: center;
      letter-spacing: 4px;
    }
    .refresh-btn {
      background: none; border: none; cursor: pointer;
      color: var(--purple); font-size: 20px;
      transition: transform .3s;
    }
    .refresh-btn:hover { transform: rotate(180deg); }
    .error-msg {
      background: #FFEBEE;
      border: 1px solid #FFCDD2;
      color: #C62828;
      border-radius: 8px;
      padding: 12px 16px;
      font-size: 13.5px;
      margin-bottom: 16px;
      display: none;
    }
    .why-captcha {
      background: var(--purple-pale);
      border-radius: var(--radius-sm);
      padding: 16px;
      margin-top: 24px;
      text-align: left;
    }
    .why-captcha h4 {
      font-size: 13px; font-weight: 700; color: var(--purple);
      margin-bottom: 8px;
    }
    .why-captcha ul {
      list-style: disc; padding-left: 18px;
      font-size: 12.5px; color: var(--text-body);
    }
    .why-captcha ul li { margin-bottom: 4px; }
  </style>
</head>
<body>

<?php
// ── PHP: Generate & verify captcha ──────────────────────────────────────────
session_start();

$error = '';
$success = false;

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $userAnswer = trim($_POST['captcha_answer'] ?? '');
  $expected   = $_SESSION['captcha_answer'] ?? null;

  if ($expected === null) {
    $error = 'Sesi kadaluarsa. Halaman akan dimuat ulang.';
  } elseif (!is_numeric($userAnswer)) {
    $error = 'Masukkan angka yang valid sebagai jawaban.';
  } elseif ((int)$userAnswer !== (int)$expected) {
    $error = 'Jawaban salah. Silakan coba lagi.';
    // Buat soal baru
    unset($_SESSION['captcha_answer']);
  } else {
    // Berhasil — tandai sesi
    $_SESSION['captcha_passed'] = true;
    $_SESSION['captcha_time']   = time();
    header('Location: page3_form.php');
    exit;
  }
}

// Generate soal baru jika belum ada
if (!isset($_SESSION['captcha_answer'])) {
  $ops   = ['+', '-', '×'];
  $op    = $ops[array_rand($ops)];
  $a     = rand(2, 15);
  $b     = rand(2, 10);

  if ($op === '+') { $ans = $a + $b; }
  elseif ($op === '-') {
    // Pastikan tidak negatif
    if ($a < $b) [$a, $b] = [$b, $a];
    $ans = $a - $b;
  } else {
    // Kalikan tapi jaga kecil
    $a = rand(2, 9); $b = rand(2, 5);
    $ans = $a * $b;
  }

  $_SESSION['captcha_a']      = $a;
  $_SESSION['captcha_b']      = $b;
  $_SESSION['captcha_op']     = $op;
  $_SESSION['captcha_answer'] = $ans;
}

$display_a  = $_SESSION['captcha_a'];
$display_b  = $_SESSION['captcha_b'];
$display_op = $_SESSION['captcha_op'];
?>

<!-- NAVBAR -->
<?php include 'navbar.php'; ?>

<!-- PROGRESS STEPS -->
<div class="progress-bar-wrapper">
  <div class="progress-steps">
    <div class="step done">
      <div class="step-circle">✓</div>
      <div class="step-label">Informasi</div>
    </div>
    <div class="step active">
      <div class="step-circle">2</div>
      <div class="step-label">Verifikasi</div>
    </div>
    <div class="step">
      <div class="step-circle">3</div>
      <div class="step-label">Formulir</div>
    </div>
    <div class="step">
      <div class="step-circle">4</div>
      <div class="step-label">Asesmen</div>
    </div>
  </div>
</div>

<div class="page-wrapper">
  <div class="captcha-page-inner">

    <div class="page-title fade-up">Verifikasi Keamanan</div>
    <div class="page-subtitle fade-up delay-1">Langkah ini memastikan Anda adalah manusia, bukan bot otomatis.</div>

    <div class="captcha-card fade-up delay-2">
      <span class="captcha-icon">🤖</span>
      <h2>Buktikan Anda Bukan Robot</h2>
      <p>Jawab pertanyaan matematika sederhana berikut untuk melanjutkan proses pelaporan.</p>

      <!-- Error message -->
      <div class="error-msg" id="errorMsg" <?= $error ? 'style="display:block"' : '' ?>>
        ⚠️ <?= htmlspecialchars($error) ?>
      </div>

      <!-- Soal captcha -->
      <div class="captcha-math-display" id="captchaDisplay">
        <?= $display_a ?> <?= $display_op ?> <?= $display_b ?> = ?
      </div>
      <br>

      <form method="POST" action="page2_captcha.php" onsubmit="return validateCaptcha()">
        <div class="captcha-input-row">
          <input
            type="text"
            name="captcha_answer"
            id="captchaAnswer"
            class="form-control"
            placeholder="?"
            maxlength="4"
            autocomplete="off"
            autofocus
            inputmode="numeric"
            pattern="[0-9]*"
          >
          <button type="button" class="refresh-btn" onclick="refreshCaptcha()" title="Ganti soal">🔄</button>
        </div>

        <div class="check-group" style="justify-content:center; text-align:left; max-width:300px; margin:0 auto 24px;">
          <input type="checkbox" id="notRobot" required>
          <label for="notRobot">Saya bukan robot dan memahami bahwa laporan saya akan diproses secara serius.</label>
        </div>

        <button type="submit" class="btn btn-primary btn-block btn-lg">
          Verifikasi &amp; Lanjutkan →
        </button>
      </form>

      <div class="why-captcha">
        <h4>🔐 Mengapa ada langkah verifikasi ini?</h4>
        <ul>
          <li>Mencegah pengiriman laporan massal secara otomatis oleh bot</li>
          <li>Melindungi sistem dari serangan spam dan DDoS</li>
          <li>Memastikan setiap laporan berasal dari pengguna nyata</li>
          <li>Menjaga kualitas dan validitas data laporan yang masuk</li>
        </ul>
      </div>
    </div>

    <div style="text-align:center; margin-top:20px;">
      <a href="page1_landing.php" class="btn btn-secondary btn-sm">← Kembali ke Informasi</a>
    </div>

  </div>
</div>

<footer class="site-footer">
  <div class="footer-inner">
    <div>
      <div class="footer-brand">🛡️ SIGAP KAMPUS</div>
      <div>Sistem Pelaporan Kekerasan Seksual — Satgas PPKS</div>
    </div>
    <div class="footer-links">
      <a href="#">Kebijakan Privasi</a>
      <a href="#">Bantuan</a>
      <a href="#">Kontak</a>
    </div>
    <div class="footer-contact">📧 satgasppks@univ-bth.go.id &nbsp;|&nbsp; 📞 089590799</div>
  </div>
</footer>

<script>
  function validateCaptcha() {
    const ans = document.getElementById('captchaAnswer').value.trim();
    if (!ans || isNaN(ans)) {
      document.getElementById('errorMsg').style.display = 'block';
      document.getElementById('errorMsg').textContent = '⚠️ Harap masukkan angka jawaban terlebih dahulu.';
      return false;
    }
    return true;
  }

  // Refresh soal via reload (soal di-server-side)
  function refreshCaptcha() {
    // Reset sesi captcha lalu reload
    fetch('captcha_reset.php').then(() => location.reload());
  }

  // Allow enter key
  document.getElementById('captchaAnswer').addEventListener('keypress', function(e) {
    if (e.key === 'Enter') { this.form.submit(); }
  });
</script>
</body>
</html>
