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
  <style>
    /* Palet Dusk Indigo khusus panel admin */
    :root { --dusk: #3730a3; --dusk-deep: #272275; --dusk-mist: #f6f5fd; }
    body.admin-page { background: var(--dusk-mist); font-family: "Plus Jakarta Sans", system-ui, sans-serif; }
    .admin-page h1, .admin-page h2, .admin-page .brand { font-family: "Fraunces", Georgia, serif; }
    .admin-page .admin-sidebar { background: var(--dusk) !important; color: #fff; }
    .admin-page .admin-sidebar .nav-link { color: #dcd9ff; border-radius: .6rem; padding: .65rem .9rem; }
    .admin-page .admin-sidebar .nav-link:hover { background: var(--dusk-deep); color: #fff; }
    .admin-page .admin-sidebar .nav-link.active { background: #fff; color: var(--dusk); font-weight: 700; }
    .admin-page .admin-sidebar .nav-link:focus-visible { outline: 2px solid #fff; outline-offset: 2px; }
    .admin-main { min-width: 0; } /* agar tabel lebar tidak mendorong layar */
    .admin-topbar { border-bottom: 3px solid var(--dusk); }
    .thumb-menu { width: 64px; height: 64px; object-fit: cover; }
    /* Sidebar tetap terlihat saat halaman digulir (layar besar) */
    @media (min-width: 992px) {
      .admin-page .admin-sidebar { width: 250px; flex-shrink: 0; position: sticky; top: 0; height: 100vh; }
      .admin-page .admin-sidebar .offcanvas-body { flex-direction: column; }
    }
  </style>
</head>

<body class="admin-page">
  <?php
  // [url, label, ikon]
  $navigasi = [
      ['admin/dashboard', 'Dashboard', 'bi-speedometer2'],
      ['admin/kategori', 'Kategori', 'bi-tags'],
      ['admin/menu', 'Menu', 'bi-journal-text'],
      ['admin/reservasi', 'Reservasi', 'bi-calendar-check'],
  ];
  ?>
  <div class="d-lg-flex">

    <!-- Sidebar: di layar kecil menjadi panel geser (offcanvas Bootstrap) -->
    <aside class="admin-sidebar offcanvas-lg offcanvas-start" tabindex="-1" id="sidebar" aria-label="Menu admin">
      <div class="offcanvas-header">
        <span class="brand fs-4">Dapur Senja</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" data-bs-target="#sidebar" aria-label="Tutup"></button>
      </div>
      <div class="offcanvas-body d-flex flex-column p-3 h-100">
        <span class="brand fs-4 mb-4 px-2 d-none d-lg-block">Dapur Senja</span>
        <nav class="nav flex-column gap-1">
          <?php foreach ($navigasi as [$url, $label, $ikon]) : ?>
            <?php // url_is() menandai halaman yang sedang dibuka ?>
            <?php $aktif = url_is($url . '*') || ($url === 'admin/dashboard' && url_is('admin')); ?>
            <a class="nav-link <?= $aktif ? 'active' : '' ?>" href="<?= site_url($url) ?>"><i class="bi <?= $ikon ?> me-2"></i><?= $label ?></a>
          <?php endforeach ?>
        </nav>
        <nav class="nav flex-column gap-1 mt-auto pt-3">
          <a class="nav-link" href="<?= site_url('/') ?>"><i class="bi bi-globe me-2"></i>Lihat Website</a>
          <a class="nav-link" href="<?= site_url('logout') ?>"><i class="bi bi-box-arrow-right me-2"></i>Logout</a>
        </nav>
      </div>
    </aside>

    <div class="admin-main flex-grow-1 d-flex flex-column min-vh-100">
      <header class="admin-topbar bg-white px-3 px-lg-4 py-3 d-flex align-items-center gap-3 sticky-top">
        <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#sidebar" aria-controls="sidebar" aria-label="Buka menu">
          <i class="bi bi-list"></i>
        </button>
        <span class="fw-semibold">Panel Admin</span>
        <span class="small text-muted ms-auto text-truncate"><i class="bi bi-person-circle me-1"></i><?= esc(session()->get('nama') ?? 'Admin') ?></span>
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
