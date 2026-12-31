<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Kelola Kategori - Dapur Senja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
  <h1 class="h3 mb-0">Kategori Menu</h1>
  <a href="<?= site_url('admin/kategori/baru') ?>" class="btn btn-senja btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Tambah Kategori</a>
</div>

<?= view('admin/_pesan') ?>

<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body table-responsive">
    <table class="table align-middle text-nowrap mb-0">
      <thead>
        <tr><th>No</th><th>Nama Kategori</th><th>Slug</th><th>Jumlah Menu</th><th class="text-end">Aksi</th></tr>
      </thead>
      <tbody>
        <?php if (empty($kategori)) : ?>
          <tr><td colspan="5" class="text-center text-muted">Belum ada kategori.</td></tr>
        <?php endif ?>
        <?php foreach ($kategori as $i => $k) : ?>
          <tr>
            <td><?= $i + 1 ?></td>
            <td><?= esc($k['nama_kategori']) ?></td>
            <td><code><?= esc($k['slug']) ?></code></td>
            <td><?= esc($k['jumlah_menu']) ?></td>
            <td class="text-end">
              <a href="<?= site_url('admin/kategori/edit/' . $k['id']) ?>" class="btn btn-outline-secondary btn-sm">Edit</a>
              <!-- Hapus memakai POST + konfirmasi browser -->
              <form action="<?= site_url('admin/kategori/hapus/' . $k['id']) ?>" method="post" class="d-inline"
                    onsubmit="return confirm('Hapus kategori ini?')">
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
