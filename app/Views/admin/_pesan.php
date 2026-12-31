<?php // Potongan View: alert flashdata, dipakai di semua halaman admin ?>
<?php if (session()->getFlashdata('sukses')) : ?>
  <div class="alert alert-success" role="alert"><?= esc(session()->getFlashdata('sukses')) ?></div>
<?php endif ?>
<?php if (session()->getFlashdata('error')) : ?>
  <div class="alert alert-danger" role="alert"><?= esc(session()->getFlashdata('error')) ?></div>
<?php endif ?>
<?php if (session()->getFlashdata('errors')) : ?>
  <div class="alert alert-danger" role="alert">
    <ul class="mb-0">
      <?php foreach (session()->getFlashdata('errors') as $error) : ?>
        <li><?= esc($error) ?></li>
      <?php endforeach ?>
    </ul>
  </div>
<?php endif ?>
