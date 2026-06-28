<?php

$pelaporAsal = [
    ['icon' => 'student', 'label' => 'Mahasiswa'],
    ['icon' => 'lecturer', 'label' => 'Dosen'],
    ['icon' => 'staff', 'label' => 'Tenaga Kependidikan'],
    ['icon' => 'public', 'label' => 'Pihak lain'],
];

$infoDilaporkan = [
    'Waktu kejadian',
    'Lokasi kejadian',
    'Kronologi peristiwa',
    'Pihak yang terlibat',
    'Saksi yang mengetahui kejadian',
    'Bukti pendukung apabila tersedia',
];

$langkahLaporan = [
    ['no' => 1, 'icon' => 'menu',   'title' => 'Buka Menu "Buat Laporan"', 'desc' => 'Pilih menu pelaporan pada halaman utama SIGAP Kampus.'],
    ['no' => 2, 'icon' => 'form',   'title' => 'Isi Formulir Pelaporan',   'desc' => 'Lengkapi informasi yang diketahui mengenai kejadian dengan jelas dan sesuai kondisi yang diketahui.'],
    ['no' => 3, 'icon' => 'upload', 'title' => 'Unggah Bukti Pendukung (Opsional)', 'desc' => 'Unggah bukti seperti tangkapan layar, foto, dokumen pendukung lainnya apabila ada dan memungkinkan.'],
    ['no' => 4, 'icon' => 'review', 'title' => 'Tinjau Kembali Laporan',     'desc' => 'Pastikan informasi yang disampaikan sudah sesuai sebelum laporan dikirimkan.'],
    ['no' => 5, 'icon' => 'send',   'title' => 'Kirim Laporan',             'desc' => 'Setelah laporan dikirim, sistem akan meneruskan laporan tersebut kepada Satgas PPKS Universitas Bhakti Tunas Husada.'],
];

$setelahLaporan = [
    'Satgas PPKS akan melakukan verifikasi awal terhadap laporan yang masuk.',
    'Satgas PPKS akan menentukan langkah penanganan sesuai prosedur yang berlaku.',
    'Apabila pelapor memberikan informasi kontak, Satgas PPKS menghubungi pelapor untuk klarifikasi atau pendampingan lanjutan.',
];

$kondisiDarurat = [
    ['icon' => 'shield',  'label' => 'Pihak keamanan kampus'],
    ['icon' => 'medkit',  'label' => 'Fasilitas kesehatan terdekat'],
    ['icon' => 'police',  'label' => 'Aparat penegak hukum'],
    ['icon' => 'phone',   'label' => 'Layanan darurat yang relevan'],
];

$kontak = [
    'email' => 'sigapppks.univ-bth@gmail.com',
    'phone' => '0897-5907-99XX',
    'jam'   => 'Senin - Jumat, 08.00 - 16.00 WIB',
];
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Panduan Pelaporan - SIGAP Kampus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/panduan.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<main class="page">

    <!-- ===== HERO ===== -->
    <section class="hero">
        <div class="hero__text">
            <h1>Panduan Pelaporan</h1>
            <p>Panduan ini berisi informasi penting untuk membantu Anda memahami proses pelaporan di SIGAP Kampus. Kami berkomitmen untuk menjaga keamanan dan kerahasiaan setiap laporan yang masuk.</p>
        </div>
        <div class="hero__art">
            <div class="hero__badge">
                <span class="hero__check">✓</span>
                <span class="hero__check">✓</span>
                <span class="hero__check">✓</span>
                <span class="hero__shield">🛡</span>
            </div>
        </div>
    </section>

    <!-- ===== GRID: SECTION 1 & 2 ===== -->
    <section class="grid grid--two">

        <article class="card card--purple">
            <div class="card__head">
                <span class="card__number card__number--purple">1</span>
                <h3>Siapa yang dapat melapor?</h3>
            </div>
            <p class="card__subtitle">Pelaporan dapat dilakukan oleh:</p>
            <ul class="bullet-list">
                <li>Korban yang mengalami kekerasan seksual</li>
                <li>Saksi yang mengetahui adanya dugaan kekerasan seksual</li>
                <li>Pihak lain yang memiliki informasi terkait dugaan kekerasan seksual di lingkungan kampus</li>
            </ul>

            <p class="card__subtitle card__subtitle--label">Pelapor dapat berasal dari:</p>
            <div class="origin-grid">
                <?php foreach ($pelaporAsal as $p): ?>
                <div class="origin-grid__item">
                    <span class="origin-grid__icon icon-<?= htmlspecialchars($p['icon']) ?>"></span>
                    <p><?= htmlspecialchars($p['label']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
        </article>

        <article class="card card--blue">
            <div class="card__head">
                <span class="card__number card__number--blue">2</span>
                <h3>Apa yang dapat dilaporkan?</h3>
            </div>
            <p class="card__subtitle">SIGAP Kampus digunakan untuk menyampaikan dugaan kejadian kekerasan seksual yang terjadi di lingkungan Universitas Bhakti Tunas Husada atau yang melibatkan sivitas akademika kampus.</p>

            <p class="card__subtitle card__subtitle--label">Informasi yang dapat dilaporkan antara lain:</p>
            <div class="check-grid">
                <?php foreach ($infoDilaporkan as $info): ?>
                <div class="check-grid__item">
                    <span class="check-grid__icon">✓</span>
                    <p><?= htmlspecialchars($info) ?></p>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="note note--blue">
                <span class="note__icon">i</span>
                <p>Pelapor tidak diwajibkan memiliki seluruh informasi tersebut untuk dapat menyampaikan laporan.</p>
            </div>
        </article>

    </section>

    <!-- ===== SECTION 3: STEPS ===== -->
    <section class="card card--steps">
        <div class="card__head">
            <span class="card__number card__number--purple">3</span>
            <h3>Cara menyampaikan laporan</h3>
        </div>

        <div class="steps">
            <?php foreach ($langkahLaporan as $i => $step): ?>
            <div class="step">
                <div class="step__circle">
                    <span class="step__icon icon-<?= htmlspecialchars($step['icon']) ?>"></span>
                </div>
                <span class="step__no"><?= $step['no'] ?></span>
                <p class="step__title"><?= htmlspecialchars($step['title']) ?></p>
            </div>
            <?php if ($i < count($langkahLaporan) - 1): ?>
            <div class="step__arrow">➜</div>
            <?php endif; ?>
            <?php endforeach; ?>
        </div>
    </section>

    <!-- ===== GRID: SECTION 4 & 5 ===== -->
    <section class="grid grid--two">

        <article class="card card--green">
            <div class="card__head">
                <span class="card__number card__number--green">4</span>
                <h3>Apa yang terjadi setelah laporan dikirim?</h3>
            </div>
            <ul class="step-list">
                <?php foreach ($setelahLaporan as $i => $point): ?>
                <li>
                    <span class="step-list__bullet"><?= $i + 1 ?></span>
                    <p><?= htmlspecialchars($point) ?></p>
                </li>
                <?php endforeach; ?>
            </ul>
        </article>

        <article class="card card--orange">
            <div class="card__head">
                <span class="card__number card__number--orange">5</span>
                <h3>Kerahasiaan informasi</h3>
            </div>
            <p>Seluruh informasi dan dokumen yang disampaikan melalui SIGAP Kampus dijaga kerahasiaannya dan hanya dapat diakses oleh pihak yang berwenang dalam proses penanganan laporan.</p>
            <div class="note note--orange">
                <span class="note__icon">i</span>
                <p>Identitas pelapor tidak akan dipublikasikan atau dibagikan kepada pihak lain di luar mekanisme penanganan yang sah.</p>
            </div>
        </article>

    </section>

    <!-- ===== GRID: SECTION 6 & 7 ===== -->
    <section class="grid grid--two">

        <article class="card card--red">
            <div class="card__head">
                <span class="card__number card__number--red">6</span>
                <h3>Kondisi Darurat</h3>
            </div>
            <p>Apabila Anda berada dalam kondisi darurat, mengalami kekerasan seksual yang sedang berlangsung, atau membutuhkan bantuan segera, segera hubungi:</p>

            <div class="emergency-grid">
                <?php foreach ($kondisiDarurat as $item): ?>
                <div class="emergency-grid__item">
                    <span class="emergency-grid__icon icon-<?= htmlspecialchars($item['icon']) ?>"></span>
                    <p><?= htmlspecialchars($item['label']) ?></p>
                </div>
                <?php endforeach; ?>
            </div>
            <p class="emergency-footnote">Utamakan keselamatan diri. Dapatkan bantuan sesegera mungkin.</p>
        </article>

        <article class="card card--info">
            <div class="card__head">
                <span class="card__number card__number--info">7</span>
                <h3>Butuh Bantuan?</h3>
            </div>
            <p>Apabila Anda memiliki pertanyaan terkait proses pelaporan atau penanganan kasus, silakan menghubungi:</p>

            <div class="contact-box">
                <p><span class="contact-box__icon">✉</span> <?= htmlspecialchars($kontak['email']) ?></p>
                <p><span class="contact-box__icon">📞</span> <?= htmlspecialchars($kontak['phone']) ?></p>
                <p><span class="contact-box__icon">🕑</span> <?= htmlspecialchars($kontak['jam']) ?></p>
            </div>
            <p>Kami siap membantu dengan empati, profesional, dan menjaga kerahasiaan Anda.</p>
        </article>

    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>