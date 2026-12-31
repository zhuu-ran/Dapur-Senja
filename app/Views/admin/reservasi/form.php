<?= $this->extend('layout/admin') ?>

<?= $this->section('title') ?>Form Reservasi - Dapur Senja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<?php
// $reservasi null = mode tambah, ada isinya = mode edit
$aksi = $reservasi ? site_url('admin/reservasi/update/' . $reservasi['id']) : site_url('admin/reservasi/simpan');

// Ketikan terakhir (jika validasi gagal) > data database > kosong
$isi = static fn (string $kolom, $awal = '') => esc(old($kolom, $reservasi[$kolom] ?? $awal, false));

// Jam di database 18:00:00, input type="time" cukup 18:00
$jam    = substr((string) old('jam', $reservasi['jam'] ?? '', false), 0, 5);
$status = old('status', $reservasi['status'] ?? 'Menunggu', false);
?>
<h1 class="h3 mb-4"><?= $reservasi ? 'Edit' : 'Tambah' ?> Reservasi</h1>

<?= view('admin/_pesan') ?>

<div class="card border-0 shadow-sm rounded-4" style="max-width: 800px;">
  <div class="card-body">
    <form action="<?= $aksi ?>" method="post">
      <?= csrf_field() ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label for="nama" class="form-label">Nama</label>
          <input type="text" name="nama" id="nama" class="form-control" maxlength="100" required value="<?= $isi('nama') ?>">
        </div>
        <div class="col-md-6">
          <label for="email" class="form-label">Email</label>
          <input type="email" name="email" id="email" class="form-control" maxlength="150" required value="<?= $isi('email') ?>">
        </div>
        <div class="col-md-6">
          <label for="no_hp" class="form-label">Nomor HP</label>
          <input type="text" name="no_hp" id="no_hp" class="form-control" maxlength="20" required value="<?= $isi('no_hp') ?>">
        </div>
        <div class="col-md-6">
          <label for="jumlah_tamu" class="form-label">Jumlah Tamu</label>
          <input type="number" name="jumlah_tamu" id="jumlah_tamu" class="form-control" min="1" max="100" required value="<?= $isi('jumlah_tamu') ?>">
        </div>
        <div class="col-md-4">
          <label for="tanggal" class="form-label">Tanggal</label>
          <input type="date" name="tanggal" id="tanggal" class="form-control" required value="<?= $isi('tanggal') ?>">
        </div>
        <div class="col-md-4">
          <label for="jam" class="form-label">Jam</label>
          <input type="time" name="jam" id="jam" class="form-control" required value="<?= esc($jam, 'attr') ?>">
        </div>
        <div class="col-md-4">
          <label for="status" class="form-label">Status</label>
          <select name="status" id="status" class="form-select">
            <?php foreach (array_keys($badge) as $s) : ?>
              <option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
            <?php endforeach ?>
          </select>
        </div>
        <div class="col-12">
          <label for="catatan" class="form-label">Catatan (opsional)</label>
          <textarea name="catatan" id="catatan" rows="3" class="form-control" maxlength="500"><?= $isi('catatan') ?></textarea>
        </div>
      </div>
      <div class="mt-4">
        <button type="submit" class="btn btn-senja px-4">Simpan</button>
        <a href="<?= site_url('admin/reservasi') ?>" class="btn btn-link">Batal</a>
      </div>
    </form>
  </div>
</div>
<?= $this->endSection() ?>
