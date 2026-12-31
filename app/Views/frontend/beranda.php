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

    <!-- Keunggulan Section (statis) -->
    <section id="keunggulan" class="keunggulan section">
      <div class="container">
        <div class="row gy-4">
          <?php
          // [ikon Bootstrap Icons, judul, keterangan] - ubah teksnya di sini
          $keunggulan = [
              ['bi-basket', 'Bahan Segar', 'Bahan pilihan yang diolah segar setiap hari.'],
              ['bi-fire', 'Rasa Nusantara', 'Resep dengan bumbu khas berbagai daerah.'],
              ['bi-house-heart', 'Ruang Nyaman', 'Tempat bersih untuk keluarga, teman, dan rekan kerja.'],
              ['bi-calendar-check', 'Reservasi Mudah', 'Pesan meja langsung dari website.'],
          ];
          ?>
          <?php foreach ($keunggulan as [$ikon, $judul, $teks]) : ?>
            <div class="col-lg-3 col-sm-6">
              <div class="keunggulan-item">
                <i class="bi <?= $ikon ?>"></i>
                <h3><?= $judul ?></h3>
                <p><?= $teks ?></p>
              </div>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    </section><!-- /Keunggulan Section -->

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

    <!-- Menu Section: data dari tabel kategori_menu & menu (lihat Controller Home) -->
    <section id="menu" class="menu section">
      <div class="container section-title gsap-reveal">
        <h2>Menu Kami</h2>
        <p>Pilihan Sajian <span class="description-title">Dapur Senja</span></p>
      </div>

      <div class="container">
        <?php if (! $menu) : ?>
          <p class="text-center">Menu belum tersedia.</p>
        <?php endif ?>

        <!-- Tab kategori (pill) -->
        <ul class="nav nav-tabs d-flex justify-content-center mb-4 gsap-reveal" role="tablist">
          <?php $aktif = 'active show'; // hanya tab pertama yang aktif ?>
          <?php foreach ($menu as $id => $kategori) : ?>
            <li class="nav-item" role="presentation">
              <button type="button" class="nav-link <?= $aktif ?>" data-bs-toggle="tab" data-bs-target="#menu-<?= esc($id, 'attr') ?>" role="tab">
                <h4><?= esc($kategori['label']) ?></h4>
              </button>
            </li>
            <?php $aktif = ''; ?>
          <?php endforeach ?>
        </ul>

        <div class="tab-content">
          <?php $aktif = 'active show'; ?>
          <?php foreach ($menu as $id => $kategori) : ?>
            <div class="tab-pane fade <?= $aktif ?>" id="menu-<?= esc($id, 'attr') ?>" role="tabpanel">
              <div class="tab-header text-center">
                <p>Kategori</p>
                <h3><?= esc($kategori['label']) ?></h3>
              </div>
              <div class="row gy-4">
                <?php foreach ($kategori['items'] as $item) : ?>
                  <?php $foto = \App\Models\MenuModel::urlFoto($item['foto']); ?>
                  <div class="col-lg-4 col-md-6">
                    <div class="menu-item">
                      <a href="<?= esc($foto, 'attr') ?>" class="glightbox">
                        <img src="<?= esc($foto, 'attr') ?>" class="menu-img img-fluid" style="aspect-ratio: 1; object-fit: cover;" alt="<?= esc($item['nama_menu'], 'attr') ?>">
                      </a>
                      <h4><?= esc($item['nama_menu']) ?></h4>
                      <p class="ingredients"><?= esc($item['deskripsi'] ?? '') ?></p>
                      <!-- number_format() mengubah 25000 menjadi 25.000 -->
                      <p class="price">Rp <?= number_format($item['harga'], 0, ',', '.') ?></p>
                    </div>
                  </div>
                <?php endforeach ?>
                <?php if (! $kategori['items']) : ?>
                  <p class="text-center">Belum ada menu di kategori ini.</p>
                <?php endif ?>
              </div>
            </div>
            <?php $aktif = ''; ?>
          <?php endforeach ?>
        </div>
      </div>
    </section><!-- /Menu Section -->

    <!-- Cara Reservasi Section (statis) -->
    <section id="cara-reservasi" class="cara section">
      <div class="container section-title gsap-reveal">
        <h2>Cara Reservasi</h2>
        <p>Tiga Langkah <span class="description-title">Mudah</span></p>
      </div>

      <div class="container">
        <div class="row gy-4">
          <?php
          // [judul, keterangan] - nomor urut dibuat otomatis
          $langkah = [
              ['Isi Formulir', 'Lengkapi nama, kontak, tanggal, jam, dan jumlah tamu.'],
              ['Tunggu Konfirmasi', 'Admin memeriksa dan mengonfirmasi lewat telepon atau WhatsApp.'],
              ['Datang & Nikmati', 'Datang sesuai jadwal, meja Anda sudah kami siapkan.'],
          ];
          ?>
          <?php foreach ($langkah as $i => [$judul, $teks]) : ?>
            <div class="col-md-4">
              <div class="cara-item">
                <span class="cara-nomor"><?= $i + 1 ?></span>
                <h3><?= $judul ?></h3>
                <p><?= $teks ?></p>
              </div>
            </div>
          <?php endforeach ?>
        </div>
      </div>
    </section><!-- /Cara Reservasi Section -->

    <!-- Book A Table Section (disimpan oleh Controller Reservasi) -->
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

              <!-- Flashdata sukses / gagal dari Controller (partial yang sama dengan admin) -->
              <?= $this->include('admin/_alert') ?>

              <div class="row gy-4">
                <div class="col-lg-4 col-md-6">
                  <input type="text" name="name" class="form-control" id="name" placeholder="Nama Lengkap" value="<?= esc(old('name', '', false), 'attr') ?>" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="email" class="form-control" name="email" id="email" placeholder="Alamat Email" value="<?= esc(old('email', '', false), 'attr') ?>" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="text" class="form-control" name="phone" id="phone" placeholder="Nomor HP / WhatsApp" value="<?= esc(old('phone', '', false), 'attr') ?>" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="date" name="date" class="form-control" id="date" value="<?= esc(old('date', '', false), 'attr') ?>" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="time" class="form-control" name="time" id="time" value="<?= esc(old('time', '', false), 'attr') ?>" required>
                </div>
                <div class="col-lg-4 col-md-6">
                  <input type="number" class="form-control" name="people" id="people" min="1" placeholder="Jumlah Tamu" value="<?= esc(old('people', '', false), 'attr') ?>" required>
                </div>
              </div>

              <div class="form-group mt-3">
                <textarea class="form-control" name="message" rows="4" placeholder="Catatan tambahan (opsional, mis. area dekat jendela)" maxlength="500"><?= esc(old('message', '', false)) ?></textarea>
              </div>

              <div class="text-center mt-4">
                <button type="submit">Kirim Reservasi</button>
              </div>
            </form>
          </div><!-- /Reservation Form -->
        </div>
      </div>
    </section><!-- /Book A Table Section -->

    <!-- Contact Section: daftar kontak di kiri, jam buka di kanan -->
    <section id="contact" class="contact section">
      <div class="container">
        <div class="row g-5 align-items-stretch">
          <div class="col-lg-7 kontak-kiri">
            <span class="kontak-label">Kontak</span>
            <h2 class="kontak-judul">Sampai Jumpa di <em>Dapur Senja</em></h2>

            <?php
            // [label, isi, link] - link null berarti teks biasa
            $kontak = [
                ['Alamat', 'Jl. Senja Raya No. 18, Bandung, Jawa Barat', null],
                ['Telepon / WhatsApp', '+62 812-3456-7890', 'tel:+6281234567890'],
                ['Email', 'halo@dapursenja.id', 'mailto:halo@dapursenja.id'],
            ];
            ?>
            <?php foreach ($kontak as [$label, $isi, $link]) : ?>
              <div class="kontak-baris">
                <span><?= $label ?></span>
                <?php if ($link) : ?>
                  <a href="<?= $link ?>"><?= $isi ?></a>
                <?php else : ?>
                  <p><?= $isi ?></p>
                <?php endif ?>
              </div>
            <?php endforeach ?>
          </div>

          <div class="col-lg-5">
            <div class="kontak-jam">
              <span class="kontak-label">Jam Buka</span>
              <p class="jam-besar">10.00 – 22.00</p>
              <p>Senin sampai Minggu (WIB)</p>
            </div>
          </div>
        </div>
      </div>
    </section><!-- /Contact Section -->

    <!-- Banner Ajakan Section: ganti fotonya di glass.css (.ajakan) -->
    <section id="ajakan" class="ajakan section">
      <div class="container ajakan-isi">
        <h2>Ada Momen yang Ingin Dirayakan?</h2>
        <p>Pesan meja Anda dan nikmati hidangan Nusantara bersama orang terdekat.</p>
        <a href="#book-a-table" class="ajakan-tombol">Reservasi Sekarang</a>
      </div>
    </section><!-- /Banner Ajakan Section -->
<?= $this->endSection() ?>
