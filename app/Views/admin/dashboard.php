<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Dashboard - Dapur Senja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <h1 class="h3 mb-0">Dashboard</h1>
  <!-- Tombol pintasan -->
  <div class="d-flex gap-2">
    <a href="<?= site_url('admin/reservasi') ?>" class="btn btn-senja btn-sm px-3">Kelola Reservasi</a>
    <a href="<?= site_url('admin/kategori') ?>" class="btn btn-outline-secondary btn-sm rounded-pill px-3">Kelola Kategori</a>
  </div>
</div>

<?= view('admin/_pesan') ?>

<!-- 4 kartu statistik (dihitung dari database) -->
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
