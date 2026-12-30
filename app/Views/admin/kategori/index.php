<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Kelola Kategori - Dapur Senja<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Kelola Kategori</h1>
  <div>
    <a href="<?= site_url('admin/dashboard') ?>" class="btn btn-outline-secondary rounded-pill">Dashboard</a>
    <a href="<?= site_url('admin/kategori/tambah') ?>" class="btn btn-senja rounded-pill">Tambah Kategori</a>
  </div>
</div>
<?= $this->include('admin/_alert') ?>
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body table-responsive">
    <table class="table align-middle text-nowrap mb-0">
      <tr><th>Nama Kategori</th><th>Slug</th><th>Jumlah Menu</th><th>Aksi</th></tr>
      <?php foreach ($kategori as $k) : ?>
        <tr>
          <td><?= esc($k['nama_kategori']) ?></td>
          <td><?= esc($k['slug']) ?></td>
          <td><?= esc($k['jumlah_menu']) ?></td>
          <td>
            <a href="<?= site_url('admin/kategori/edit/' . $k['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="<?= site_url('admin/kategori/hapus/' . $k['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus kategori ini?')">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (! $kategori) : ?><tr><td colspan="4" class="text-muted">Belum ada kategori.</td></tr><?php endif ?>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
