<?php
session_start();
include 'koneksi.php';

// ─── FUNGSI HITUNG SKOR RISIKO ───
function hitung_skor_risiko($q1, $q2, $q3, $q4, $q5): int {
    $skor = 0;
    if ($q1 === 'ya') $skor++;
    if ($q2 === 'ya') $skor++;
    if ($q3 === 'ya') $skor++;
    if ($q4 === 'ya') $skor++;
    if ($q5 === 'ya') $skor++;
    return $skor;
}

// ─── FUNGSI TENTUKAN TINGKAT RISIKO ───
function tentukan_tingkat_risiko($skor): string {
    return match ($skor) {
        5 => 'Sangat Tinggi',
        3, 4 => 'Tinggi',
        2 => 'Sedang',
        default => 'Rendah',
    };
}

// Handle POST
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $questions = ['q1', 'q2', 'q3', 'q4', 'q5'];
  $allAnswered = true;

  foreach ($questions as $q) {
    if (!isset($_POST[$q]) || !in_array($_POST[$q], ['ya', 'tidak'])) {
      $allAnswered = false;
      break;
    }
  }

  if (!$allAnswered) {
    $errors[] = 'Harap jawab semua pertanyaan asesmen sebelum mengirim laporan.';
  } else {
    // Ambil id_lapor dan kode_laporan dari session (dari lapor.php)
    $id_lapor = $_SESSION['laporan_id'] ?? null;
    $kode = $_SESSION['kode_laporan'] ?? ('ALP-' . date('Y') . '-' . str_pad(rand(10000, 99999), 5, '0', STR_PAD_LEFT));

    if (!$id_lapor) {
        $errors[] = 'Data laporan tidak ditemukan. Silahkan buat laporan terlebih dahulu.';
    } else {
        // Ambil jawaban asesmen
        $q1 = $_POST['q1'];
        $q2 = $_POST['q2'];
        $q3 = $_POST['q3'];
        $q4 = $_POST['q4'];
        $q5 = $_POST['q5'];

        // Hitung skor dan tingkat risiko
        $skor_risiko = hitung_skor_risiko($q1, $q2, $q3, $q4, $q5);
        $tingkat_risiko = tentukan_tingkat_risiko($skor_risiko);

        // Simpan asesmen ke database
        $stmt = $conn->prepare("
            INSERT INTO asesmen (id_lapor, q1, q2, q3, q4, q5, skor_risiko, tingkat_risiko)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?)
        ");
        $stmt->bind_param(
            "issssssi",
            $id_lapor,
            $q1,
            $q2,
            $q3,
            $q4,
            $q5,
            $skor_risiko,
            $tingkat_risiko
        );

        if ($stmt->execute()) {
            // Update tabel lapor dengan tingkat_risiko dan ubah status
            $update_stmt = $conn->prepare("
                UPDATE lapor 
                SET tingkat_risiko = ?, status = 'Diverifikasi'
                WHERE id_lapor = ?
            ");
            $update_stmt->bind_param("si", $tingkat_risiko, $id_lapor);
            $update_stmt->execute();
            $update_stmt->close();

            // Store in session
            $_SESSION['kode_laporan'] = $kode;
            $_SESSION['asesmen'] = [
              'q1' => $q1,
              'q2' => $q2,
              'q3' => $q3,
              'q4' => $q4,
              'q5' => $q5,
              'skor' => $skor_risiko,
              'tingkat' => $tingkat_risiko,
            ];

            // Redirect with success flag
            header('Location: asesmen.php?success=1&kode=' . urlencode($kode));
            exit;
        } else {
            $errors[] = 'Gagal menyimpan asesmen. Silahkan coba lagi.';
        }
        $stmt->close();
    }
  }
}

// Get kode and success flag
$kode = $_SESSION['kode_laporan'] ?? urldecode($_GET['kode'] ?? '');
$isSuccess = isset($_GET['success']) && $_GET['success'] == '1' && $kode;
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Asesmen | PPKS BTH</title>
  <link rel="stylesheet" href="css/style2.css">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/privacy_policy.css">
</head>

<body>

<?php include 'privacy_policy.php'; ?>
<?php include 'navbar.php'; ?>
 
<div class="container">
  <div class="stepper-wrap">
    <div class="step done">
        <span class="step-num">1</span>
    </div>
    <div class="step-line done"></div>
    <div class="step done">
        <span class="step-num">2</span>
    </div>
    <div class="step-line done"></div>
    <div class="step active">
        <span class="step-num">3</span>
    </div>
</div>
  <h1 class="page-title purple">Asesmen</h1>
 
  <!-- Error -->
  <?php if (!empty($errors)): ?>
  <div class="alert alert-danger" id="asesmen-error">
    <?php foreach ($errors as $e): ?><p><?= htmlspecialchars($e) ?></p><?php endforeach; ?>
  </div>
  <?php else: ?>
  <div class="alert alert-danger hidden" id="asesmen-error"></div>
  <?php endif; ?>
 
  <div class="asesmen-card">
    <p class="asesmen-intro">i. Silahkan isi asesmen di bawah ini untuk membantu tim satgas dalam menangani laporan anda!</p>
 
    <form method="POST" action="asesmen.php" id="asesmen-form">
 
      <?php
      $questions = [
        'q1' => 'Apakah korban saat ini merasa tidak aman akibat kejadian yang dilaporkan?',
        'q2' => 'Apakah terdapat ancaman, intimidasi atau tekanan yang masih berlangsung?',
        'q3' => 'Apakah kejadian serupa sudah pernah terjadi lebih dari satu kali?',
        'q4' => 'Apakah kejadian tersebut berdampak pada kondisi psikologis, akademik, atau aktivitas sehari-hari korban?',
        'q5' => 'Apakah kasus ini memerlukan penanganan segera?',
      ];
 
      $i = 1;
      foreach ($questions as $name => $text):
        $prevYa = isset($_POST[$name]) && $_POST[$name] === 'ya';
        $prevTidak = isset($_POST[$name]) && $_POST[$name] === 'tidak';
      ?>
      <div class="asesmen-question">
        <div class="asesmen-question-text"><?= $i ?>. <?= htmlspecialchars($text) ?></div>
        <div class="asesmen-options">
          <label class="radio-opt">
            <input type="radio" name="<?= $name ?>" value="ya" <?= $prevYa ? 'checked' : '' ?>> Ya
          </label>
          <label class="radio-opt">
            <input type="radio" name="<?= $name ?>" value="tidak" <?= $prevTidak ? 'checked' : '' ?>> Tidak
          </label>
        </div>
      </div>
      <?php $i++; endforeach; ?>
 <!-- Persetujuan Kebijakan Privasi -->
<div style="margin-top:24px; margin-bottom:20px;">
    <label style="display:flex; align-items:flex-start; gap:10px; cursor:pointer; font-size:14px; color:var(--text-medium); line-height:1.6;">
        <input
            type="checkbox"
            id="privacy_agreement"
            name="privacy_agreement"
            style="margin-top:3px;"
        >

        <span>
            Saya telah membaca dan menyetujui
            <a href="#" id="openPrivacyModal"
            style="color:var(--primary); font-weight:600; text-decoration:none;">
                Kebijakan Privasi          
            </a>.
        </span>
    </label>
</div>

      <!-- JS-driven button (preferred) -->
      <button type="button" class="btn-primary" id="kirim-btn" style="margin-top:24px;">
        Kirim Laporan
      </button>
 
      <!-- PHP fallback -->
      <noscript>
        <button type="submit" class="btn-primary" style="margin-top:12px;">
          Kirim Laporan
        </button>
      </noscript>
 
    </form>
  </div>
</div>
 
<!-- Success Modal (JS or PHP) -->
<div class="modal-overlay <?= $isSuccess ? '' : 'hidden' ?>" id="success-modal">
  <div class="modal-box" style="text-align:center;">
    <h2 style="color:var(--primary);font-size:22px;margin-bottom:20px;">Laporan Berhasil Dikirim</h2>
 
    <div class="success-icon" style="margin-bottom:20px;">
      <svg xmlns="http://www.w3.org/2000/svg" width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="white" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"></polyline></svg>
    </div>
 
    <p style="font-size:13.5px;color:var(--text-medium);margin-bottom:16px;">
      Gunakan kode berikut untuk dapat mengakses tracking laporan.
    </p>
 
    <div class="kode-laporan">
      <span class="kode-text" id="kode-laporan-text"><?= htmlspecialchars($kode ?: '') ?></span>
      <span class="kode-hint">Salin kode. Tanpa kode ini Anda tidak dapat mengakses laporan.</span>
    </div>
 
    <button class="copy-btn" id="copy-btn" onclick="doCopy()">Salin Kode</button>
 
    <div style="margin-top:20px;">
      <a href="index.php" style="font-size:13px;color:var(--primary);text-decoration:none;font-weight:600;">
        ← Kembali ke Beranda
      </a>
    </div>
  </div>
</div>
 
<?php include 'footer.php'; ?>
 
<script src="js/app.js"></script>
<script>
  // JS-driven submit: validate then submit to server so kode diambil dari DB/sesi
  document.getElementById('kirim-btn')?.addEventListener('click', function () {
    const questions = document.querySelectorAll('.asesmen-question');
    let allAnswered = true;
    const errDiv = document.getElementById('asesmen-error');

    questions.forEach(q => {
      const radios = q.querySelectorAll('input[type="radio"]');
      let answered = false;
      radios.forEach(r => { if (r.checked) answered = true; });
      if (!answered) allAnswered = false;
    });

    if (!allAnswered) {
      errDiv.textContent = 'Harap jawab semua pertanyaan asesmen sebelum mengirim laporan.';
      errDiv.classList.remove('hidden');
      errDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    
    const privacyAgreement = document.getElementById('privacy_agreement');

    if (!privacyAgreement.checked) {
      errDiv.textContent = 'Anda harus membaca dan menyetujui Kebijakan Privasi sebelum mengirim laporan.';
      errDiv.classList.remove('hidden');
      errDiv.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }
    errDiv.classList.add('hidden');

    // Submit form to server; server will redirect back with kode dari database
    document.getElementById('asesmen-form').submit();
  });
 
  function doCopy() {
    const kode = window._generatedKode ||
                 document.getElementById('kode-laporan-text').textContent;
    const btn = document.getElementById('copy-btn');
 
    navigator.clipboard.writeText(kode).then(() => {
      btn.textContent = '✓ Kode Tersalin!';
      btn.classList.add('copied');
      setTimeout(() => {
        btn.textContent = 'Salin Kode';
        btn.classList.remove('copied');
      }, 2500);
    }).catch(() => {
      const el = document.createElement('textarea');
      el.value = kode;
      document.body.appendChild(el);
      el.select();
      document.execCommand('copy');
      document.body.removeChild(el);
      btn.textContent = '✓ Kode Tersalin!';
      btn.classList.add('copied');
      setTimeout(() => {
        btn.textContent = 'Salin Kode';
        btn.classList.remove('copied');
      }, 2500);
    });
  }
 
  // If success via PHP redirect, disable form
  <?php if ($isSuccess): ?>
  document.getElementById('asesmen-form')?.querySelectorAll('input,button').forEach(el => el.setAttribute('disabled', 'true'));
  <?php endif; ?>

  const privacyModal = document.getElementById('privacyModal');
  const openPrivacy = document.getElementById('openPrivacyModal');
  const closePrivacy = document.getElementById('closePrivacy');

  openPrivacy.addEventListener('click', function(e){
      e.preventDefault();
      privacyModal.style.display = 'block';
  });

  closePrivacy.addEventListener('click', function(){
      privacyModal.style.display = 'none';
  });

  window.addEventListener('click', function(e){
      if(e.target === privacyModal){
          privacyModal.style.display = 'none';
      }
  });
</script>
</body>
</html>