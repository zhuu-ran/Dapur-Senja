<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Form Kategori - Dapur Senja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
// $kategori null = mode tambah, ada isinya = mode edit
$aksi = $kategori ? site_url('admin/kategori/update/' . $kategori['id']) : site_url('admin/kategori/simpan');
?>
<h1 class="h3 mb-4"><?= $kategori ? 'Edit' : 'Tambah' ?> Kategori</h1>

<?= view('admin/_pesan') ?>

<div class="card border-0 shadow-sm rounded-4" style="max-width: 540px;">
  <div class="card-body">
    <form action="<?= $aksi ?>" method="post">
      <?= csrf_field() ?>
      <div class="mb-3">
        <label for="nama_kategori" class="form-label">Nama Kategori</label>
        <!-- old() mengisi ulang ketikan terakhir jika validasi gagal -->
        <input type="text" name="nama_kategori" id="nama_kategori" class="form-control" maxlength="90" required
               value="<?= esc(old('nama_kategori', $kategori['nama_kategori'] ?? '', false)) ?>">
        <div class="form-text">Slug dibuat otomatis dari nama.</div>
      </div>
      <button type="submit" class="btn btn-senja px-4">Simpan</button>
      <a href="<?= site_url('admin/kategori') ?>" class="btn btn-link">Batal</a>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
