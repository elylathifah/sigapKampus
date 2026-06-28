<?php
/**
 * Layanan Pendampingan - SIGAP Kampus
 * Universitas Bhakti Tunas Husada
 */

$kontakMetode = [
    [
        'icon'  => 'whatsapp',
        'color' => 'green',
        'label' => 'WhatsApp',
        'value' => '0897-5907-99XX',
        'desc'  => 'Chat WhatsApp untuk respons lebih cepat',
    ],
    [
        'icon'  => 'email',
        'color' => 'purple',
        'label' => 'Email',
        'value' => 'sigapppks.univ-bth@gmail.com',
        'desc'  => 'Kirim laporan atau pertanyaan melalui email',
    ],
    [
        'icon'  => 'phone',
        'color' => 'blue',
        'label' => 'Telepon',
        'value' => '0897-5907-99XX',
        'desc'  => 'Senin - Jumat 08.00 - 16.00 WIB',
    ],
    [
        'icon'  => 'person',
        'color' => 'orange',
        'label' => 'Tatap Muka',
        'value' => 'Ruang Satgas PPKS Universitas Bhakti Tunas Husada',
        'desc'  => 'Jalan Griya Husada No. 2, Tasikmalaya',
    ],
];

$catatan = 'Seluruh layanan pendampingan bersifat rahasia, sukarela, dan tanpa diskriminasi.';
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Layanan Pendampingan - SIGAP Kampus</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="css/style.css">
<link rel="stylesheet" href="css/layanan.css">
</head>
<body>

<?php include 'navbar.php'; ?>

<main class="page">

    <h1>Layanan Pendampingan</h1>

    <section class="card">
        <h3>Hubungi Satgas PPKS</h3>
        <p class="card__subtitle">Anda dapat menghubungi kami melalui kontak berikut:</p>

        <div class="contact-grid">
            <?php foreach ($kontakMetode as $item): ?>
            <div class="contact-card">
                <span class="contact-card__icon contact-card__icon--<?= htmlspecialchars($item['color']) ?> icon-<?= htmlspecialchars($item['icon']) ?>"></span>
                <p class="contact-card__label"><?= htmlspecialchars($item['label']) ?></p>
                <p class="contact-card__value"><?= htmlspecialchars($item['value']) ?></p>
                <p class="contact-card__desc"><?= htmlspecialchars($item['desc']) ?></p>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="note">
            <span class="note__icon">i</span>
            <p><?= htmlspecialchars($catatan) ?></p>
        </div>
    </section>

</main>

<?php include 'footer.php'; ?>

</body>
</html>