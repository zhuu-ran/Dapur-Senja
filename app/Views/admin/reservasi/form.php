<?= $this->extend('layout/admin') ?>
<?= $this->section('title') ?>Form Reservasi - Dapur Senja<?= $this->endSection() ?>
<?= $this->section('content') ?>
<h1 class="h3 mb-4"><?= $r ? 'Edit' : 'Tambah' ?> Reservasi</h1>
<?= $this->include('admin/_alert') ?>
<form action="<?= site_url($r ? 'admin/reservasi/update/' . $r['id'] : 'admin/reservasi/simpan') ?>" method="post" class="card border-0 shadow-sm rounded-4 p-4">
  <?= csrf_field() ?>
  <div class="row g-3">
    <?php foreach (['nama' => ['Nama', 'text'], 'email' => ['Email', 'email'], 'no_hp' => ['No. HP', 'tel'], 'tanggal' => ['Tanggal', 'date'], 'jam' => ['Jam', 'time'], 'jumlah_tamu' => ['Jumlah Tamu', 'number']] as $f => [$label, $tipe]) : ?>
      <?php $nilai = $r[$f] ?? ''; if ($f === 'jam') { $nilai = substr($nilai, 0, 5); } ?>
      <div class="col-md-4">
        <label for="<?= $f ?>" class="form-label"><?= $label ?></label>
        <input type="<?= $tipe ?>" id="<?= $f ?>" name="<?= $f ?>" class="form-control" required value="<?= esc(old($f, $nilai, false), 'attr') ?>">
      </div>
    <?php endforeach ?>
    <div class="col-md-8">
      <label for="catatan" class="form-label">Catatan</label>
      <textarea id="catatan" name="catatan" class="form-control" maxlength="500"><?= esc(old('catatan', $r['catatan'] ?? '', false)) ?></textarea>
    </div>
    <div class="col-md-4">
      <label for="status" class="form-label">Status</label>
      <select id="status" name="status" class="form-select">
        <?php foreach ($daftar as $s) : ?><option <?= old('status', $r['status'] ?? 'Menunggu', false) === $s ? 'selected' : '' ?>><?= $s ?></option><?php endforeach ?>
      </select>
    </div>
  </div>
  <div class="mt-4">
    <button class="btn btn-senja rounded-pill">Simpan</button>
    <a href="<?= site_url('admin/reservasi') ?>" class="btn btn-link">Batal</a>
  </div>
</form>
<?= $this->endSection() ?>
