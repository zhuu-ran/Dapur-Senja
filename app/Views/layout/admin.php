<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?= $this->renderSection('title') ?></title>
  <link href="<?= base_url('assets/img/favicon.png') ?>" rel="icon">
  <link href="<?= base_url('assets/fonts/fonts.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap/css/bootstrap.min.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/vendor/bootstrap-icons/bootstrap-icons.css') ?>" rel="stylesheet">
  <link href="<?= base_url('assets/css/main.css') ?>" rel="stylesheet">
</head>

<body class="admin-page">
  <div class="d-lg-flex">

    <!-- Sidebar: di layar kecil menjadi panel geser (offcanvas Bootstrap) -->
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar">
      <div class="offcanvas-header">
        <span class="brand fs-4">Dapur Senja.</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
      </div>
      <div class="offcanvas-body d-flex flex-column p-3">
        <span class="brand fs-4 mb-4 d-none d-lg-block">Dapur Senja.</span>
        <ul class="nav flex-column gap-2">
          <li><a class="nav-link active" href="<?= site_url('admin/dashboard') ?>"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
          <!-- Diaktifkan setelah halaman CRUD dibuat -->
          <li><span class="nav-link disabled"><i class="bi bi-journal-text me-2"></i>Kelola Menu</span></li>
          <li><span class="nav-link disabled"><i class="bi bi-calendar-check me-2"></i>Reservasi</span></li>
          <li><a class="nav-link" href="<?= site_url('/') ?>"><i class="bi bi-globe me-2"></i>Lihat Website</a></li>
          <!-- Nanti diganti route logout -->
          <li><a class="nav-link" href="<?= site_url('login') ?>"><i class="bi bi-box-arrow-right me-2"></i>Keluar</a></li>
        </ul>
      </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column min-vh-100">
      <!-- Topbar -->
      <header class="bg-white border-bottom px-3 py-3 d-flex align-items-center justify-content-between">
        <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-label="Buka menu">
          <i class="bi bi-list"></i>
        </button>
        <span class="fw-semibold">Panel Admin</span>
        <span class="small text-muted"><i class="bi bi-person-circle me-1"></i>Admin</span>
      </header>

      <main class="p-3 p-lg-4 flex-grow-1">
        <?= $this->renderSection('content') ?>
      </main>

      <footer class="text-center text-muted small py-3">&copy; Dapur Senja</footer>
    </div>
  </div>

  <script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
</body>

</html>
