<?php // Flashdata: pesan sukses, error, dan daftar error validasi ?>
<?php foreach (['sukses' => 'success', 'error' => 'danger'] as $kunci => $warna) : ?>
  <?php if (session()->getFlashdata($kunci)) : ?>
    <div class="alert alert-<?= $warna ?>"><?= esc(session()->getFlashdata($kunci)) ?></div>
  <?php endif ?>
<?php endforeach ?>
<?php if (session()->getFlashdata('errors')) : ?>
  <div class="alert alert-danger">
    <?php foreach (session()->getFlashdata('errors') as $e) : ?><div><?= esc($e) ?></div><?php endforeach ?>
  </div>
<?php endif ?>
