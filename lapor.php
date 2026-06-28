<?php
session_start();
include 'koneksi.php';
 
$success = "";
$error = "";
 
/* =========================
   DEVICE + IP IDENTITAS
========================= */
if (!isset($_COOKIE['device_seed'])) {
    $seed = bin2hex(random_bytes(16));
    setcookie("device_seed", $seed, time() + (86400 * 365), "/");
} else {
    $seed = $_COOKIE['device_seed'];
}
 
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$user_agent = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
 
$device_id = hash('sha256', $seed . $ip . $user_agent);
 
/* =========================
   FUNCTION LOGGING
========================= */
function logAktivitas($conn, $aktivitas, $device_id, $ip, $ua, $id_lapor = null) {
    if ($id_lapor === null) {
        return; // log_aktivitas requires a related id_lapor foreign key
    }

    $stmt = $conn->prepare("
        INSERT INTO log_aktivitas (id_lapor, aktivitas, device_id, ip_address, user_agent)
        VALUES (?, ?, ?, ?, ?)
    ");
    $stmt->bind_param("issss", $id_lapor, $aktivitas, $device_id, $ip, $ua);
    $stmt->execute();
    $stmt->close();
}
 
/* =========================
   PROSES FORM
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
 
    function clean($data) {
        return htmlspecialchars(trim($data));
    }
 
    $jenis_kekerasan = clean($_POST['jenis_kekerasan'] ?? '');
    $lokasi_kejadian = clean($_POST['lokasi_kejadian'] ?? '');
    $tanggal = $_POST['tanggal'] ?? '';
    $waktu = $_POST['waktu'] ?? '';
    $pelaku = clean($_POST['pelaku'] ?? '');
    $kronologi = clean($_POST['kronologi'] ?? '');

    $kode_laporan = 'SIGAP-' . date('Y') . '-' . str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
 
    /* =========================
       VALIDASI INPUT
    ========================= */
    if (
        empty($jenis_kekerasan) ||
        empty($lokasi_kejadian) ||
        empty($tanggal) ||
        empty($waktu) ||
        empty($kronologi)
    ) {
        $error = "Semua field wajib diisi!";
    }
 
    if (!isset($_POST['pernyataan'])) {
        $error = "Anda harus menyetujui pernyataan!";
    }
 
    /* =========================
       RATE LIMIT (3/HARI)
    ========================= */
    $today = date("Y-m-d");
 
    $stmt = $conn->prepare("
        SELECT COUNT(*) as total 
        FROM lapor
        WHERE 
        (device_id = ? OR ip_address = ?)
        AND DATE(created_at) = ?
    ");
    $stmt->bind_param("sss", $device_id, $ip, $today);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();
 
    if ($result['total'] >= 3) {
        $error = "Maksimal 3 laporan per hari!";
        logAktivitas($conn, "Rate limit tercapai", $device_id, $ip, $user_agent);
    }
 
    /* =========================
       COOLDOWN 5 MENIT
    ========================= */
    if (!$error) {
            // Bandingkan waktu menggunakan fungsi database untuk menghindari perbedaan timezone
            $stmt = $conn->prepare("
                SELECT TIMESTAMPDIFF(SECOND, created_at, NOW()) AS seconds_ago
                FROM lapor
                WHERE device_id = ? OR ip_address = ?
                ORDER BY created_at DESC
                LIMIT 1
            ");
            $stmt->bind_param("ss", $device_id, $ip);
            $stmt->execute();
            $last = $stmt->get_result()->fetch_assoc();
            $stmt->close();

            if ($last && $last['seconds_ago'] !== null) {
                $secondsAgo = (int)$last['seconds_ago'];
                if ($secondsAgo < 0) {
                    $secondsAgo = 0;
                }
                if ($secondsAgo < 300) {
                    $error = "Tunggu 5 menit sebelum kirim lagi!";
                    logAktivitas($conn, "Cooldown 5 menit aktif ({$secondsAgo}s)", $device_id, $ip, $user_agent);
                }
            }
    }
 
    /* =========================
       FILE UPLOAD
    ========================= */
    $bukti = null;
 
    if (!$error && !empty($_FILES['bukti']['name'])) {
 
        $allowed = ['jpg','jpeg','png'];
        $maxSize = 2 * 1024 * 1024;
 
        $fileName = $_FILES['bukti']['name'];
        $tmpName  = $_FILES['bukti']['tmp_name'];
        $size     = $_FILES['bukti']['size'];
 
        $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
 
        if (!in_array($ext, $allowed)) {
            $error = "Format file hanya JPG/PNG!";
        }
 
        if ($size > $maxSize) {
            $error = "Ukuran maksimal 2MB!";
        }
 
        if (!is_dir('uploads')) {
            mkdir('uploads', 0777, true);
        }
 
        if (!$error) {
            $bukti = time() . "_" . bin2hex(random_bytes(5)) . "." . $ext;
            move_uploaded_file($tmpName, "uploads/" . $bukti);
        }
    }
 
    /* =========================
       INSERT DATA
    ========================= */
    if (!$error) {
 
        $stmt = $conn->prepare("
            INSERT INTO lapor
            (kode_laporan, jenis_kekerasan, lokasi_kejadian, tanggal, waktu, pelaku, kronologi, bukti, device_id, ip_address) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");
 
        $stmt->bind_param(
            "ssssssssss",
            $kode_laporan,
            $jenis_kekerasan,
            $lokasi_kejadian,
            $tanggal,
            $waktu,
            $pelaku,
            $kronologi,
            $bukti,
            $device_id,
            $ip
        );
 
        if ($stmt->execute()) {
            /* -------------------------------------------------------
               Simpan data laporan ke session lalu arahkan ke asesmen
               Ambil kembali `kode_laporan` dari database untuk memastikan
               nilai yang ditampilkan sesuai dengan yang tersimpan.
            ------------------------------------------------------- */
            $laporan_id = $stmt->insert_id;
            // tutup statement insert sebelum menjalankan query baru
            $stmt->close();

            $kode_dari_db = $kode_laporan;
            $stmt2 = $conn->prepare("SELECT kode_laporan FROM lapor WHERE id_lapor = ? LIMIT 1");
            if ($stmt2) {
                $stmt2->bind_param("i", $laporan_id);
                $stmt2->execute();
                $res = $stmt2->get_result();
                if ($row = $res->fetch_assoc()) {
                    $kode_dari_db = $row['kode_laporan'];
                }
                $stmt2->close();
            }

            $_SESSION['laporan_id'] = $laporan_id;
            $_SESSION['kode_laporan'] = $kode_dari_db;

            logAktivitas($conn, "Kirim laporan", $device_id, $ip, $user_agent, $laporan_id);

            header('Location: asesmen.php');
            exit;

        } else {
            $error = "Gagal menyimpan!";
            // Tidak ada id_lapor saat gagal insert, sehingga tidak mengirim id ke logAktivitas
            logAktivitas($conn, "Gagal simpan", $device_id, $ip, $user_agent, null);
            $stmt->close();
        }
    }
}
?>
 
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Laporan Kasus</title>
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/lapor.css">
    <link rel="stylesheet" href="css/style2.css">
    <style>
        /* ── STEPPER ── */
        .stepper-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0;
            margin: 32px auto 24px;
        }
 
        .stepper-wrap .step {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            font-weight: 700;
            font-size: 16px;
            border: 3px solid #E0E0E0;
            color: #888;
            background: #fff;
            position: relative;
            z-index: 1;
            transition: all 0.3s;
            flex-shrink: 0;
        }
 
        .stepper-wrap .step.done {
            background: #7B2D8B;
            border-color: #7B2D8B;
            color: #fff;
        }
 
        .stepper-wrap .step.active {
            background: #7B2D8B;
            border-color: #7B2D8B;
            color: #fff;
        }
 
        /* centang untuk step done */
        .stepper-wrap .step.done > .step-num { display: none; }
        .stepper-wrap .step.done::after {
            content: '✓';
            font-size: 18px;
        }
 
        .stepper-wrap .step-line {
            width: 80px;
            height: 3px;
            background: #E0E0E0;
        }
 
        .stepper-wrap .step-line.done {
            background: #7B2D8B;
        }
 
        /* ── ALERT ERROR ── */
        .alert-error {
            background: #ffeaea;
            color: #c0392b;
            border: 1px solid #f5c6cb;
            border-radius: 8px;
            padding: 12px 18px;
            font-size: 13.5px;
            margin-bottom: 18px;
        }
 
        /* ── TOMBOL SELANJUTNYA ── */
        .btn-selanjutnya {
            background: #F4A623;
            color: #fff;
            border: none;
            border-radius: 50px;
            padding: 13px 48px;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            display: block;
            margin: 8px auto 0;
            transition: all 0.25s;
            box-shadow: 0 4px 15px rgba(244,166,35,0.4);
            width: 100%;
        }
 
        .btn-selanjutnya:hover {
            background: #E8851A;
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(244,166,35,0.5);
        }
    </style>
</head>
<body>
 
    <?php include 'navbar.php'; ?>
 
    <main class="container-lapor">
 
        <!-- ══════════════════════════════
             STEPPER  (Step 1 done, Step 2 active, Step 3 pending)
        ══════════════════════════════ -->
        <div class="stepper-wrap">
            <div class="step done">
                <span class="step-num">1</span>
            </div>
            <div class="step-line done"></div>
            <div class="step active">
                <span class="step-num">2</span>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <span class="step-num">3</span>
            </div>
        </div>
        <!-- ══════════════════════════════ -->
 
        <header class="header-lapor text-center">
            <img src="asset/image/logo-satgas.png" class="logo-satgas" alt="Logo Satgas">
            <h1 class="main-title">Buat Laporan Kasus</h1>
        </header>
 
        <!-- Tampilkan error jika ada -->
        <?php if ($error): ?>
            <div class="alert-error">
                ⚠️ <?= htmlspecialchars($error) ?>
            </div>
        <?php endif; ?>
 
        <div class="lapor-wrapper">
 
            <div class="form-box card-purple-light">
                <h3 class="form-title">Formulir Pelaporan</h3>
                <form method="POST" enctype="multipart/form-data">
 
                    <label>Jenis Kekerasan</label>
                    <select name="jenis_kekerasan" required>
                        <option value="">-- Pilih --</option>
                        <option>Kekerasan Fisik</option>
                        <option>Kekerasan Seksual</option>
                        <option>Pelecehan Verbal</option>
                        <option>Pelecehan Non-Verbal</option>
                        <option>Kekerasan Seksual Berbasis Digital</option>
                        <option>Kekerasan Seksual Lainnya</option>
                    </select>
 
                    <label>Lokasi Kejadian</label>
                    <input type="text" name="lokasi_kejadian" required placeholder="Misal: Lab Komputer, Kantin...">
 
                    <div class="row">
                        <div class="col">
                            <label>Tanggal</label>
                            <input type="date" name="tanggal" required>
                        </div>
                        <div class="col">
                            <label>Waktu</label>
                            <input type="time" name="waktu" required>
                        </div>
                    </div>
 
                    <label>Terduga Pelaku</label>
                    <input type="text" name="pelaku">
 
                    <label>Kronologi</label>
                    <textarea name="kronologi" rows="5" required></textarea>
 
                    <label>Bukti Pendukung</label>
                    <input type="file" name="bukti">
 
                    <div class="checkbox-group">
                        <input type="checkbox" name="pernyataan" required>
                        <span>Saya menyatakan informasi yang saya sampaikan adalah benar.</span>
                    </div>
 
                    <!-- ══ TOMBOL BERUBAH: submit → Selanjutnya, redirect ke asesmen.php ══ -->
                    <button type="submit" name="kirim_laporan" class="btn-selanjutnya">
                        Selanjutnya
                    </button>
 
                </form>
            </div>
 
            <aside class="sidebar-lapor">
                <div class="info-card">
                    <h4>Petunjuk pengisian</h4>
                    <ol>
                        <li>Isi setiap kolom dengan informasi yang jelas.</li>
                        <li>Tuliskan kronologi secara lengkap.</li>
                        <li>Sertakan bukti pendukung jika tersedia.</li>
                    </ol>
                </div>
 
                <div class="info-card info-icon">
                    <p>Laporan yang disampaikan melalui sistem ini bersifat <strong>anonim</strong>.</p>
                </div>
            </aside>
 
        </div>
    </main>
 
    <?php include 'footer.php'; ?>
 
</body>
</html>