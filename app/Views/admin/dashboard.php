<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Dashboard - Dapur Senja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
// Sapaan dan tanggal mengikuti waktu Indonesia (WIB)
$sekarang = new DateTime('now', new DateTimeZone('Asia/Jakarta'));
$jam      = (int) $sekarang->format('H');
$sapaan   = $jam < 11 ? 'Selamat pagi' : ($jam < 15 ? 'Selamat siang' : ($jam < 18 ? 'Selamat sore' : 'Selamat malam'));
?>
<div class="sapaan mb-4">
  <h1 class="h3 mb-1"><?= $sapaan ?>, <?= esc(session()->get('nama') ?? 'Admin') ?></h1>
  <div class="opacity-75">Ringkasan Dapur Senja per <?= $sekarang->format('d-m-Y') ?></div>
</div>

<?= view('admin/_pesan') ?>

<!-- 4 kartu statistik (dihitung dari database) -->
<?php $warna = ['ikon-ungu', 'ikon-pink', 'ikon-biru', 'ikon-jingga']; ?>
<div class="row g-3 mb-4">
  <?php foreach ($statistik as $i => [$label, $angka, $ikon]) : ?>
    <div class="col-sm-6 col-xl-3">
      <div class="card stat-card border-0 h-100">
        <div class="card-body d-flex align-items-center gap-3 p-4">
          <span class="stat-ikon <?= $warna[$i % 4] ?>"><i class="bi <?= esc($ikon, 'attr') ?>"></i></span>
          <div>
            <div class="fs-2 fw-bold lh-1"><?= esc($angka) ?></div>
            <div class="text-muted small mt-1"><?= esc($label) ?></div>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach ?>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body">
    <h2 class="h5 mb-3">5 Reservasi Terbaru</h2>
    <div class="table-responsive">
      <table class="table align-middle text-nowrap mb-0">
        <thead>
          <tr><th>Nama</th><th>Tanggal</th><th>Jam</th><th>Tamu</th><th>Status</th></tr>
        </thead>
        <tbody>
          <?php if (empty($terbaru)) : ?>
            <tr><td colspan="5" class="text-center text-muted">Belum ada reservasi.</td></tr>
          <?php endif ?>
          <?php foreach ($terbaru as $r) : ?>
            <tr>
              <td><?= esc($r['nama']) ?></td>
              <!-- strtotime() + date() mengubah 2027-01-02 menjadi 02-01-2027 -->
              <td><?= date('d-m-Y', strtotime($r['tanggal'])) ?></td>
              <td><?= esc(substr($r['jam'], 0, 5)) ?></td>
              <td><?= esc($r['jumlah_tamu']) ?></td>
              <td><span class="badge rounded-pill <?= $badge[$r['status']] ?? 'text-bg-secondary' ?>"><?= esc($r['status']) ?></span></td>
            </tr>
          <?php endforeach ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
