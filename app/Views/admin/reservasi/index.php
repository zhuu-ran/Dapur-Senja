<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Kelola Reservasi - Dapur Senja<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Kelola Reservasi</h1>
  <div>
    <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-outline-secondary rounded-pill">Dashboard</a>
    <a href="<?= site_url('admin/reservasi/tambah') ?>" class="btn btn-senja rounded-pill">Tambah Reservasi</a>
  </div>
</div>
<?= $this->include('admin/_alert') ?>

<!-- Filter status lewat query string ?status= -->
<div class="d-flex flex-wrap gap-2 mb-3">
  <?php foreach (array_merge(['Semua'], $daftar) as $s) : ?>
    <a class="btn btn-sm rounded-pill <?= ($filter ?? 'Semua') === $s ? 'btn-senja' : 'btn-outline-secondary' ?>"
       href="<?= site_url('admin/reservasi') . ($s === 'Semua' ? '' : '?status=' . $s) ?>"><?= $s ?></a>
  <?php endforeach ?>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body table-responsive">
    <table class="table align-middle text-nowrap mb-0">
      <tr><th>Pemesan</th><th>Jadwal</th><th>Tamu</th><th>Catatan</th><th>Status</th><th>Ubah Status</th><th>Aksi</th></tr>
      <?php foreach ($reservasi as $r) : ?>
        <tr>
          <td><?= esc($r['nama']) ?><div class="small text-muted"><?= esc($r['email']) ?><br><?= esc($r['no_hp']) ?></div></td>
          <td><?= date('d-m-Y', strtotime($r['tanggal'])) ?><br><?= esc(substr($r['jam'], 0, 5)) ?></td>
          <td><?= esc($r['jumlah_tamu']) ?></td>
          <td class="text-wrap"><?= esc($r['catatan'] ?? '-') ?></td>
          <td><span class="badge rounded-pill text-bg-<?= ['Menunggu' => 'warning', 'Dikonfirmasi' => 'primary', 'Selesai' => 'success', 'Batal' => 'danger'][$r['status']] ?? 'secondary' ?>"><?= esc($r['status']) ?></span></td>
          <td>
            <form action="<?= site_url('admin/reservasi/status/' . $r['id']) ?>" method="post">
              <?= csrf_field() ?>
              <select name="status" class="form-select form-select-sm" onchange="this.form.submit()" aria-label="Ubah status">
                <?php foreach ($daftar as $s) : ?><option <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?>
              </select>
            </form>
          </td>
          <td>
            <a href="<?= site_url('admin/reservasi/edit/' . $r['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="<?= site_url('admin/reservasi/hapus/' . $r['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus reservasi ini?')">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (! $reservasi) : ?><tr><td colspan="7" class="text-muted">Tidak ada data.</td></tr><?php endif ?>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
