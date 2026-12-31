<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Kelola Reservasi - Dapur Senja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <h1 class="h3 mb-0">Reservasi Meja</h1>
  <a href="<?= site_url('admin/reservasi/baru') ?>" class="btn btn-senja btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Tambah Reservasi</a>
</div>

<?= view('admin/_pesan') ?>

<!-- Filter status -->
<div class="d-flex flex-wrap gap-2 mb-3">
  <a href="<?= site_url('admin/reservasi') ?>" class="btn btn-sm rounded-pill <?= $filter === '' ? 'btn-dark' : 'btn-outline-secondary' ?>">Semua</a>
  <?php foreach (array_keys($badge) as $s) : ?>
    <a href="<?= site_url('admin/reservasi') . '?status=' . $s ?>"
       class="btn btn-sm rounded-pill <?= $filter === $s ? 'btn-dark' : 'btn-outline-secondary' ?>"><?= $s ?></a>
  <?php endforeach ?>
</div>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body table-responsive">
    <table class="table align-middle mb-0">
      <thead class="text-nowrap">
        <tr><th>Pemesan</th><th>Jadwal</th><th>Tamu</th><th>Catatan</th><th>Status</th><th>Ubah Status</th><th class="text-end">Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (empty($reservasi)) : ?>
          <tr><td colspan="7" class="text-center text-muted">Tidak ada data reservasi.</td></tr>
        <?php endif ?>
        <?php foreach ($reservasi as $r) : ?>
          <tr>
            <td class="text-nowrap">
              <div class="fw-semibold"><?= esc($r['nama']) ?></div>
              <div class="small text-muted"><?= esc($r['email']) ?><br><?= esc($r['no_hp']) ?></div>
            </td>
            <td class="text-nowrap"><?= date('d-m-Y', strtotime($r['tanggal'])) ?><br><?= esc(substr($r['jam'], 0, 5)) ?></td>
            <td><?= esc($r['jumlah_tamu']) ?></td>
            <td style="min-width: 140px;"><?= esc($r['catatan'] ?? '-') ?></td>
            <td><span class="badge rounded-pill <?= $badge[$r['status']] ?? 'text-bg-secondary' ?>"><?= esc($r['status']) ?></span></td>
            <td>
              <!-- Ubah status cepat: form terkirim begitu pilihan diganti -->
              <form action="<?= site_url('admin/reservasi/status/' . $r['id']) ?>" method="post">
                <?= csrf_field() ?>
                <input type="hidden" name="filter" value="<?= esc($filter, 'attr') ?>">
                <select name="status" class="form-select form-select-sm" style="min-width: 140px;"
                        aria-label="Ubah status" onchange="this.form.submit()">
                  <?php foreach (array_keys($badge) as $s) : ?>
                    <option value="<?= $s ?>" <?= $r['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
                  <?php endforeach ?>
                </select>
              </form>
            </td>
            <td class="text-end text-nowrap">
              <a href="<?= site_url('admin/reservasi/edit/' . $r['id']) ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
              <form action="<?= site_url('admin/reservasi/hapus/' . $r['id']) ?>" method="post" class="d-inline"
                    onsubmit="return confirm('Hapus data reservasi ini?')">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
              </form>
            </td>
          </tr>
        <?php endforeach ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
