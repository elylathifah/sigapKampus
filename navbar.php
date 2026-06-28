<?php
  $current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="navbar">
  <div class="navbar-left">
    <a href="index.php" class="navbar-logo">
      <img src="asset/image/logo.png" alt="Logo" />
    </a>
  </div>

  <button class="hamburger" id="hamburger" aria-label="Toggle menu" aria-expanded="false">
    <span></span>
    <span></span>
    <span></span>
  </button>

  <div class="menu" id="nav-menu">
    <a href="index.php" class="menu-item <?= ($current_page == 'index.php') ? 'active' : ''; ?>">Beranda</a>
    <a href="landing.php" class="menu-item <?= ($current_page == 'landing.php') ? 'active' : ''; ?>">Buat Laporan</a>
    <a href="tracking.php" class="menu-item <?= ($current_page == 'tracking.php') ? 'active' : ''; ?>">Tracking Laporan</a>
    <a href="edukasi.php" class="menu-item <?= ($current_page == 'edukasi.php') ? 'active' : ''; ?>">Dukungan & Edukasi</a>
  </div>
</nav>

<script>
  const hamburger = document.getElementById('hamburger');
  const navMenu = document.getElementById('nav-menu');

  hamburger.addEventListener('click', () => {
    const isOpen = navMenu.classList.toggle('active');
    hamburger.classList.toggle('active');
    hamburger.setAttribute('aria-expanded', isOpen);
  });

  // Tutup menu otomatis saat salah satu link diklik (khusus mode mobile)
  document.querySelectorAll('.menu-item').forEach(link => {
    link.addEventListener('click', () => {
      navMenu.classList.remove('active');
      hamburger.classList.remove('active');
      hamburger.setAttribute('aria-expanded', false);
    });
  });
</script>