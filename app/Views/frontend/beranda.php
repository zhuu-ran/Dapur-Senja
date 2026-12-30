<?php // extend() = View ini memakai kerangka layout/frontend ?>
<?= $this->extend('layout/frontend') ?>

<?= $this->section('title') ?>Dapur Senja - Cita Rasa Nusantara &amp; Reservasi Meja<?= $this->endSection() ?>

<?php // Isi di antara section() dan endSection() masuk ke renderSection('content') ?>
<?= $this->section('content') ?>

    <!-- Hero Section -->
    <section id="hero" class="hero section ds-dot-grid">
      <div class="container">
        <div class="row gy-4 justify-content-center justify-content-lg-between align-items-center">
          <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center">
            <h1 class="gsap-hero">Sajian Hangat untuk<br><span class="hero-accent-italic">Momen Senja.</span></h1>
            <p class="gsap-hero">Nikmati hidangan Nusantara pilihan dengan suasana nyaman. Lihat daftar menu kami dan pesan meja Anda tanpa perlu menunggu balasan chat.</p>
            <div class="d-flex flex-wrap gap-3 align-items-center gsap-hero">
              <a href="#book-a-table" class="btn-get-started">Reservasi Meja &rarr;</a>
              <a href="#menu" class="btn-outline-senja">Lihat Menu</a>
            </div>
          </div>
          <div class="col-lg-5 order-1 order-lg-2 hero-img gsap-hero">
            <!-- GANTI GAMBAR HERO: rasio 1:1, disarankan 800x800 px, PNG transparan -->
            <img src="<?= base_url('assets/img/hero-img.png') ?>" class="img-fluid" alt="Hidangan Dapur Senja">
          </div>
        </div>
      </div>
    </section><!-- /Hero Section -->

    <!-- About Section (Statis) -->
    <section id="about" class="about section">
      <div class="container section-title gsap-reveal">
        <h2>Tentang Kami</h2>
        <p>Kenal Lebih Dekat <span class="description-title">Dapur Senja</span></p>
      </div>

      <div class="container">
        <div class="row gy-4 align-items-center">
          <div class="col-lg-6 gsap-reveal">
            <!-- GANTI GAMBAR ABOUT 1: rasio 4:3, disarankan 1024x768 px -->
            <img src="<?= base_url('assets/img/about.jpg') ?>" class="img-fluid rounded-4 mb-4" alt="Suasana Dapur Senja">
            <div class="book-a-table rounded-4">
              <h3>Reservasi Via Telepon</h3>
              <p>+62 812-3456-7890</p>
            </div>
          </div>
          <div class="col-lg-6 gsap-reveal">
            <div class="content ps-0 ps-lg-4">
              <p class="fst-italic">
                Dapur Senja menghadirkan hidangan lokal yang diolah segar setiap hari dalam suasana hangat untuk makan bersama keluarga, teman, maupun rekan kerja.
              </p>
              <ul>
                <li><i class="bi bi-check-circle-fill"></i> <span>Bahan baku segar pilihan dengan cita rasa khas Nusantara.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Ruang makan nyaman dan bersih untuk acara santai maupun formal.</span></li>
                <li><i class="bi bi-check-circle-fill"></i> <span>Pemesanan meja mudah dan cepat langsung melalui website.</span></li>
              </ul>
              <p>
                Kami berkomitmen memberikan pelayanan yang ramah dan waktu tunggu yang singkat. Silakan telusuri daftar menu kami di bawah dan jadwalkan kunjungan Anda.
              </p>
              <div class="position-relative mt-4">
                <!-- GANTI GAMBAR ABOUT 2: rasio 4:3, disarankan 1024x768 px -->
                <img src="<?= base_url('assets/img/about-2.jpg') ?>" class="img-fluid rounded-4" alt="Interior Dapur Senja">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /About Section -->

    <!-- Menu Section (nanti datanya dari MySQL, sekarang dari array di Controller Home) -->
    <section id="menu" class="menu section">
      <div class="container section-title gsap-reveal">
        <h2>Menu Kami</h2>
        <p>Pilihan Sajian <span class="description-title">Dapur Senja</span></p>
      </div>

      <div class="container">
        <!-- Tab kategori (pill) -->
        <ul class="nav nav-tabs d-flex justify-content-center mb-4 gsap-reveal" role="tablist">
          <?php $aktif = 'active show'; // hanya tab pertama yang aktif ?>
          <?php foreach ($menu as $slug => $kategori) : ?>
            <li class="nav-item" role="presentation">
              <a class="nav-link <?= $aktif ?>" data-bs-toggle="tab" data-bs-target="#menu-<?= esc($slug) ?>" role="tab">
                <h4><?= esc($kategori['label']) ?></h4>
              </a>
            </li>
            <?php $aktif = ''; ?>
          <?php endforeach ?>
        </ul>

        <div class="tab-content">
          <?php $aktif = 'active show'; ?>
          <?php foreach ($menu as $slug => $kategori) : ?>
            <div class="tab-pane fade <?= $aktif ?>" id="menu-<?= esc($slug) ?>" role="tabpanel">
              <div class="tab-header text-center">
                <p>Kategori</p>
                <h3><?= esc($kategori['label']) ?></h3>
              </div>
              <div class="row gy-4">
                <?php foreach ($kategori['items'] as [$nama, $deskripsi, $harga, $gambar]) : ?>
                  <div class="col-lg-4 col-md-6">
                    <div class="menu-item">
                      <!-- GANTI GAMBAR MENU: rasio 1:1, disarankan 600x600 px (nama file diatur di Controller Home) -->
                      <a href="<?= base_url('assets/img/menu/' . $gambar) ?>" class="glightbox">
                        <img src="<?= base_url('assets/img/menu/' . $gambar) ?>" class="menu-img img-fluid" alt="<?= esc($nama, 'attr') ?>">
                      </a>
                      <h4><?= esc($nama) ?></h4>
                      <p class="ingredients"><?= esc($deskripsi) ?></p>
                      <!-- number_format() mengubah 25000 menjadi 25.000 -->
                      <p class="price">Rp <?= number_format($harga, 0, ',', '.') ?></p>
                    </div>
                  </div>
                <?php endforeach ?>
              </div>
            </div>
            <?php $aktif = ''; ?>
          <?php endforeach ?>
        </div>
      </div>
    </section><!-- /Menu Section -->

    <!-- Book A Table Section (Nantinya terhubung ke Controller CI4 Reservasi) -->
    <section id="book-a-table" class="book-a-table section">
      <div class="container section-title gsap-reveal">
        <h2>Reservasi Meja</h2>
        <p>Pesan Meja di <span class="description-title">Dapur Senja</span></p>
      </div>

      <div class="container gsap-reveal">
        <div class="row g-0 rounded-4 overflow-hidden shadow-sm">
          <!-- GANTI GAMBAR RESERVASI: potret 3:4, disarankan 800x1060 px -->
          <div class="col-lg-4 reservation-img" style="background-image: url('<?= base_url('assets/img/reservation.jpg') ?>');"></div>

          <div class="col-lg-8 d-flex align-items-center reservation-form-bg">
            <!-- Form dikirim ke route POST /reservasi (Reservasi::simpan) -->
            <form action="<?= site_url('reservasi') ?>" method="post" class="ds-reservation-form">
              <!-- csrf_field() = token pengaman form CI4 -->
              <?= csrf_field() ?>

              <!-- session()->getFlashdata() mengambil pesan sekali tampil dari Controller -->
              <?php if (session()->getFlashdata('pesan')) : ?>
                <!-- esc() mencegah teks dijalankan sebagai HTML/script (XSS) -->
                <div class="alert alert-info"><?= esc(session()->getFlashdata('pesan')) ?></div>
              <?php endif ?>

              <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Nama Lengkap" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Alamat Email" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="text" class="form-control" name="phone" id="phone" placeholder="Nomor HP / WhatsApp" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="date" name="date" class="form-control" id="date" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="time" class="form-control" name="time" id="time" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="number" class="form-control" name="people" id="people" min="1" placeholder="Jumlah Tamu" required>
                </div>
              </div>

              <div class="form-group mt-3">
                <textarea class="form-control" name="message" rows="4" placeholder="Catatan tambahan (opsional, mis. area dekat jendela)"></textarea>
              </div>

              <div class="text-center mt-4">
                <button type="submit">Kirim Reservasi</button>
              </div>
            </form>
          </div><!-- /Reservation Form -->
        </div>
      </div>
    </section><!-- /Book A Table Section -->

    <!-- Contact Section (Tanpa Google Maps & tanpa form kedua) -->
    <section id="contact" class="contact section">
      <div class="container section-title gsap-reveal">
        <h2>Kontak</h2>
        <p>Informasi &amp; <span class="description-title">Jam Operasional</span></p>
      </div>

      <div class="container gsap-reveal">
        <div class="row gy-4">
          <div class="col-md-6">
            <div class="info-item d-flex align-items-center">
              <i class="icon bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Alamat</h3>
                <p>Jl. Senja Raya No. 18, Bandung, Jawa Barat</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center">
              <i class="icon bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Telepon / WhatsApp</h3>
                <p>+62 812-3456-7890</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center">
              <i class="icon bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email</h3>
                <p>halo@dapursenja.id</p>
              </div>
            </div>
          </div>

          <div class="col-md-6">
            <div class="info-item d-flex align-items-center">
              <i class="icon bi bi-clock flex-shrink-0"></i>
              <div>
                <h3>Jam Buka</h3>
                <p><strong>Senin–Minggu:</strong> 10.00 – 22.00 WIB</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->
<?= $this->endSection() ?>
