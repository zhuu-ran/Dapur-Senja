<?= $this->extend('layout/frontend') ?>

<?= $this->section('title') ?>Login Admin - Dapur Senja<?= $this->endSection() ?>

<?= $this->section('content') ?>
<section class="section" style="min-height: 70vh; background-color: #faf9ff;">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-5 col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4">
          <div class="card-body">
            <h2 class="text-center mb-1 fw-semibold">Login Admin</h2>
            <p class="text-center text-muted small mb-4">Masuk untuk mengelola menu &amp; reservasi Dapur Senja.</p>

            <!-- Pesan dari Controller Auth -->
            <?php if (session()->getFlashdata('pesan')) : ?>
              <div class="alert alert-warning small"><?= esc(session()->getFlashdata('pesan')) ?></div>
            <?php endif ?>

            <!-- Dikirim ke route POST /login (Auth::proses) -->
            <form action="<?= site_url('login') ?>" method="post">
              <?= csrf_field() ?>
              <div class="mb-3">
                <label for="email" class="form-label small fw-semibold">Email</label>
                <input type="email" id="email" name="email" class="form-control rounded-3" placeholder="admin@dapursenja.id" required>
              </div>
              <div class="mb-4">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <input type="password" id="password" name="password" class="form-control rounded-3" placeholder="Masukkan password" required>
              </div>
              <button type="submit" class="btn btn-senja w-100 py-2">Masuk</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>
<?= $this->endSection() ?>
