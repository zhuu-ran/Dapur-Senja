<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Form Menu - Dapur Senja<?= $this->endSection() ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4"><?= $menu ? 'Edit' : 'Tambah' ?> Menu</h1>
<?= $this->include('admin/_alert') ?>
<?php // enctype multipart wajib agar file foto ikut terkirim ?>
<form action="<?= site_url($menu ? 'admin/menu/update/' . $menu['id'] : 'admin/menu/simpan') ?>" method="post" enctype="multipart/form-data" class="card border-0 shadow-sm rounded-4 p-4">
  <?= csrf_field() ?>
  <div class="row g-3">
    <div class="col-md-6">
      <label for="nama_menu" class="form-label">Nama Menu</label>
      <input id="nama_menu" name="nama_menu" class="form-control" maxlength="150" required value="<?= esc(old('nama_menu', $menu['nama_menu'] ?? '', false), 'attr') ?>">
    </div>
    <div class="col-md-3">
      <label for="kategori_id" class="form-label">Kategori</label>
      <select id="kategori_id" name="kategori_id" class="form-select" required>
        <option value="">Pilih kategori</option>
        <?php $dipilih = old('kategori_id', $menu['kategori_id'] ?? '', false); ?>
        <?php foreach ($kategori as $k) : ?>
          <option value="<?= $k['id'] ?>" <?= (string) $dipilih === (string) $k['id'] ? 'selected' : '' ?>><?= esc($k['nama_kategori']) ?></option>
        <?php endforeach ?>
      </select>
    </div>
    <div class="col-md-3">
      <label for="harga" class="form-label">Harga (Rp)</label>
      <input type="number" id="harga" name="harga" class="form-control" min="1" step="1" required value="<?= esc(old('harga', $menu['harga'] ?? '', false), 'attr') ?>">
    </div>
    <div class="col-12">
      <label for="deskripsi" class="form-label">Deskripsi</label>
      <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3" maxlength="500"><?= esc(old('deskripsi', $menu['deskripsi'] ?? '', false)) ?></textarea>
    </div>
    <div class="col-12">
      <label for="foto" class="form-label">Foto</label>
      <?php if ($menu) : ?>
        <div class="mb-2"><img src="<?= esc(\App\Models\MenuModel::urlFoto($menu['foto']), 'attr') ?>" alt="Foto saat ini" class="thumb-menu rounded-3"></div>
      <?php endif ?>
      <input type="file" id="foto" name="foto" class="form-control" accept=".jpg,.jpeg,.png,.webp">
      <div class="form-text">JPG, PNG, atau WEBP, maksimal 2 MB.<?= $menu ? ' Kosongkan jika foto tidak diganti.' : '' ?></div>
    </div>
  </div>
  <div class="mt-4">
    <button class="btn btn-senja rounded-pill">Simpan</button>
    <a href="<?= site_url('admin/menu') ?>" class="btn btn-link">Batal</a>
  </div>
</form>
<?= $this->endSection() ?>
