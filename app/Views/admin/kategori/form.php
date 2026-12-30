<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Form Kategori - Dapur Senja<?= $this->endSection() ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4"><?= $kategori ? 'Edit' : 'Tambah' ?> Kategori</h1>
<?= $this->include('admin/_alert') ?>
<form action="<?= site_url($kategori ? 'admin/kategori/update/' . $kategori['id'] : 'admin/kategori/simpan') ?>" method="post" class="card border-0 shadow-sm rounded-4 p-4">
  <?= csrf_field() ?>
  <label for="nama_kategori" class="form-label">Nama Kategori</label>
  <input id="nama_kategori" name="nama_kategori" class="form-control mb-2" maxlength="100" required value="<?= esc(old('nama_kategori', $kategori['nama_kategori'] ?? '', false), 'attr') ?>">
  <div class="form-text mb-3">Slug dibuat otomatis dari nama.</div>
  <div>
    <button class="btn btn-senja rounded-pill">Simpan</button>
    <a href="<?= site_url('admin/kategori') ?>" class="btn btn-link">Batal</a>
  </div>
</form>
<?= $this->endSection() ?>
