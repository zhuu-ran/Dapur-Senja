<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Dashboard - Dapur Senja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<h1 class="h3 mb-4">Dashboard</h1>

<!-- Pesan sukses login (flashdata dari Auth::attemptLogin) -->
<?php if (session()->getFlashdata('sukses')) : ?>
  <div class="alert alert-success" role="alert"><?= esc(session()->getFlashdata('sukses')) ?></div>
<?php endif ?>

<!-- 4 kartu statistik (data dari Controller) -->
<div class="row g-3 mb-4">
  <?php foreach ($statistik as [$label, $angka, $ikon]) : ?>
    <div class="col-sm-6 col-xl-3">
      <div class="card stat-card border-0 shadow-sm rounded-4 h-100">
        <div class="card-body d-flex justify-content-between align-items-center">
          <div>
            <div class="text-muted small"><?= esc($label) ?></div>
            <div class="fs-2 fw-bold"><?= esc($angka) ?></div>
          </div>
          <i class="bi <?= esc($ikon, 'attr') ?>"></i>
        </div>
      </div>
    </div>
  <?php endforeach ?>
</div>

<!-- Tabel reservasi ringkas -->
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body">
    <h2 class="h5 mb-3">Reservasi Terbaru</h2>
    <!-- table-responsive: tabel bisa digeser di HP -->
    <div class="table-responsive">
      <table class="table align-middle text-nowrap mb-0">
        <thead>
          <tr><th>Nama</th><th>Tanggal</th><th>Jam</th><th>Tamu</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php foreach ($reservasi as [$nama, $tanggal, $jam, $tamu, $status]) : ?>
            <tr>
              <td><?= esc($nama) ?></td>
              <td><?= esc($tanggal) ?></td>
              <td><?= esc($jam) ?></td>
              <td><?= esc($tamu) ?></td>
              <td>
                <span class="badge rounded-pill <?= $status === 'Dikonfirmasi' ? 'text-bg-success' : 'text-bg-warning' ?>"><?= esc($status) ?></span>
              </td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
