<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <!-- renderSection() = tempat isi yang dikirim dari View anak -->
  <title><?= $this->renderSection('title') ?></title>
  <meta name="description" content="Dapur Senja - Restoran Nusantara modern dengan sistem informasi menu dan reservasi meja online.">

  <!-- base_url() membuat alamat lengkap ke folder public/ -->
  <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
  <link href="<?= base_url('assets/img/apple-touch-icon.png') ?>" rel="apple-touch-icon">

  <link href="<?= base_url('assets/fonts/fonts.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/glightbox/css/glightbox.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/main.css') ?>" rel="stylesheet">
  <!-- Tema glass: harus sesudah main.css -->
  <link href="<?= base_url('assets/css/glass.css') ?>" rel="stylesheet">
</head>

<body>

<?php
// url_is('/') bernilai true jika sedang di beranda.
// Di beranda cukup "#menu", di halaman lain harus "alamat-beranda/#menu".
$beranda = url_is('/') ? '' : site_url('/');
?>

  <!-- Header & Navbar -->
  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container position-relative d-flex align-items-center justify-content-between">

      <a href="<?= site_url('/') ?>" class="logo d-flex align-items-center me-auto me-xl-0">
        <h1 class="sitename">Dapur Senja</h1>
        <span>.</span>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="<?= $beranda ?>#hero">Beranda</a></li>
          <li><a href="<?= $beranda ?>#about">Tentang</a></li>
          <li><a href="<?= $beranda ?>#menu">Menu</a></li>
          <li><a href="<?= $beranda ?>#book-a-table">Reservasi</a></li>
          <li><a href="<?= $beranda ?>#contact">Kontak</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

      <?php // Sudah login: tampil ikon user (ke dashboard). Belum: tombol Login Admin ?>
      <?php if (session()->get('isLoggedIn')) : ?>
        <a class="user-admin" href="<?= site_url('admin/dashboard') ?>" title="Ke dashboard">
          <i class="bi bi-person-circle"></i><span>Admin</span>
        </a>
      <?php else : ?>
        <a class="btn-getstarted" href="<?= site_url('login') ?>">Login Admin</a>
      <?php endif ?>

    </div>
  </header>

  <main class="main">
    <?= $this->renderSection('content') ?>
  </main>

  <!-- Footer -->
  <footer id="footer" class="footer dark-background">
    <div class="container">
      <div class="row gy-3">
        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-geo-alt icon"></i>
          <div class="address">
            <h4>Alamat</h4>
            <p>Jl. Senja Raya No. 18</p>
            <p>Bandung, Jawa Barat</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-telephone icon"></i>
          <div>
            <h4>Kontak</h4>
            <p><strong>Telepon:</strong> +62 812-3456-7890<br><strong>Email:</strong> halo@dapursenja.id</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6 d-flex">
          <i class="bi bi-clock icon"></i>
          <div>
            <h4>Jam Buka</h4>
            <p><strong>Senin–Minggu:</strong><br>10.00 – 22.00 WIB</p>
          </div>
        </div>
        <div class="col-lg-3 col-md-6">
          <h4>Ikuti Kami</h4>
          <div class="social-links d-flex">
            <a href="#" class="instagram" aria-label="Instagram"><i class="bi bi-instagram"></i></a>
            <a href="#" class="whatsapp" aria-label="WhatsApp"><i class="bi bi-whatsapp"></i></a>
            <a href="#" class="facebook" aria-label="Facebook"><i class="bi bi-facebook"></i></a>
          </div>
        </div>
      </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>&copy; <span>Copyright</span> <strong class="px-1 sitename">Dapur Senja</strong> <span>All Rights Reserved</span></p>
    </div>
  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center" aria-label="Ke atas"><i class="bi bi-arrow-up-short"></i></a>

  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/glightbox/js/glightbox.min.js') ?>"></script>
  <!-- Lenis: library smooth scroll -->
  <script src="<?= base_url('assets/vendor/lenis/lenis.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/gsap/gsap.min.js') ?>"></script>
  <script src="<?= base_url('assets/vendor/gsap/ScrollTrigger.min.js') ?>"></script>
  <script src="<?= base_url('assets/js/main.js') ?>"></script>
</body>

</html>
