<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Kelola Menu - Dapur Senja<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
  <h1 class="h3 mb-0">Kelola Menu</h1>
  <a href="<?= site_url('admin/menu/tambah') ?>" class="btn btn-senja rounded-pill">Tambah Menu</a>
</div>
<?= $this->include('admin/_alert') ?>
<div class="card border-0 shadow-sm rounded-4">
  <div class="card-body table-responsive">
    <table class="table align-middle text-nowrap mb-0">
      <thead><tr><th>Foto</th><th>Nama Menu</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr></thead>
      <tbody>
      <?php foreach ($menu as $m) : ?>
        <tr>
          <td><img src="<?= esc(\App\Models\MenuModel::urlFoto($m['foto']), 'attr') ?>" alt="<?= esc($m['nama_menu'], 'attr') ?>" class="thumb-menu rounded-3"></td>
          <td><?= esc($m['nama_menu']) ?></td>
          <td><?= esc($m['nama_kategori']) ?></td>
          <td>Rp <?= number_format($m['harga'], 0, ',', '.') ?></td>
          <td>
            <a href="<?= site_url('admin/menu/edit/' . $m['id']) ?>" class="btn btn-sm btn-outline-secondary">Edit</a>
            <form action="<?= site_url('admin/menu/hapus/' . $m['id']) ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus menu ini?')">
              <?= csrf_field() ?>
              <button class="btn btn-sm btn-outline-danger">Hapus</button>
            </form>
          </td>
        </tr>
      <?php endforeach ?>
      <?php if (! $menu) : ?><tr><td colspan="5" class="text-muted">Belum ada menu. Klik Tambah Menu untuk mengisi.</td></tr><?php endif ?>
      </tbody>
    </table>
  </div>
</div>
<?= $this->endSection() ?>
