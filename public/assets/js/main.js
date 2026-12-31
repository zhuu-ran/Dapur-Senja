/**
 * Dapur Senja - Main JS
 * Lenis = smooth scroll, GSAP + ScrollTrigger = animasi masuk & keluar saat digulir.
 */
(function () {
  "use strict";

  const body = document.body;
  const scrollTop = document.querySelector(".scroll-top");
  const navLinks = document.querySelectorAll(".navmenu a");

  // true jika pengguna mematikan animasi di perangkatnya
  const reduceMotion = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  // --- Konfigurasi smooth scroll (Lenis) ---
  let lenis = null;
  if (typeof Lenis !== "undefined" && !reduceMotion) {
    lenis = new Lenis({
      lerp: 0.12,               // makin besar makin responsif, makin kecil makin "mengayun"
      autoRaf: true             // Lenis menjalankan loop animasinya sendiri
    });
  }
  // Klik link #menu, #contact, dll: tahan lompatan bawaan browser, lalu geser halus
  if (lenis) {
    document.addEventListener("click", (e) => {
      const link = e.target.closest('a[href*="#"]');
      // Hanya link ke bagian di halaman yang sama (bukan "#" kosong atau foto preview)
      if (!link || !link.hash || link.pathname !== location.pathname) return;
      const tujuan = document.querySelector(link.hash);
      if (!tujuan) return;
      e.preventDefault();
      history.pushState(null, "", link.hash);
      lenis.start(); // menu mobile sempat mengunci scroll
      lenis.scrollTo(tujuan, { duration: 1.2 });
    });
  }

  // Catatan dalam textarea tetap bisa digulir sendiri
  document.querySelectorAll("textarea").forEach((el) => el.setAttribute("data-lenis-prevent", ""));
  // Hal-hal yang berubah saat halaman digulir: bayangan header, tombol ke atas, menu aktif
  function onScroll() {
    body.classList.toggle("scrolled", window.scrollY > 80);
    if (scrollTop) scrollTop.classList.toggle("active", window.scrollY > 100);

    const position = window.scrollY + 200;
    navLinks.forEach((link) => {
      const section = link.hash ? document.querySelector(link.hash) : null;
      if (!section) return;
      const inside = position >= section.offsetTop && position < section.offsetTop + section.offsetHeight;
      link.classList.toggle("active", inside);
    });
  }
  window.addEventListener("scroll", onScroll, { passive: true });
  window.addEventListener("load", onScroll);

  if (scrollTop) {
    scrollTop.addEventListener("click", (e) => {
      e.preventDefault();
      lenis ? lenis.scrollTo(0) : window.scrollTo({ top: 0 });
    });
  }

  // Menu mobile
  const toggle = document.querySelector(".mobile-nav-toggle");
  function toggleMobileNav() {
    body.classList.toggle("mobile-nav-active");
    toggle.classList.toggle("bi-list");
    toggle.classList.toggle("bi-x");
    // Scroll halaman dikunci selama menu mobile terbuka
    if (lenis) body.classList.contains("mobile-nav-active") ? lenis.stop() : lenis.start();
  }
  if (toggle) {
    toggle.addEventListener("click", toggleMobileNav);
    navLinks.forEach((link) => link.addEventListener("click", () => {
      if (body.classList.contains("mobile-nav-active")) toggleMobileNav();
    }));
  }

  // Preview foto menu
  if (typeof GLightbox !== "undefined") {
    GLightbox({
      selector: ".glightbox",
      onOpen: () => lenis && lenis.stop(),
      onClose: () => lenis && lenis.start()
    });
  }

  // --- Konfigurasi animasi GSAP ---
  if (typeof gsap === "undefined" || typeof ScrollTrigger === "undefined" || reduceMotion) return;

  gsap.registerPlugin(ScrollTrigger);
  if (lenis) lenis.on("scroll", ScrollTrigger.update); // posisi Lenis disamakan dengan GSAP

  // Animasi in-out: muncul saat masuk layar, memudar saat keluar (dua arah)
  function reveal(selector, from) {
    gsap.utils.toArray(selector).forEach((el, i) => {
      gsap.fromTo(el,
        { opacity: 0, x: 0, y: 0, scale: 1, ...from },
        {
          opacity: 1, x: 0, y: 0, scale: 1,
          duration: 0.6,
          ease: "power2.out",
          delay: (i % 3) * 0.08, // muncul bergantian
          scrollTrigger: {
            trigger: el,
            start: "top 92%",    // mulai masuk
            end: "bottom 12%",   // mulai keluar
            // urutan: masuk, keluar ke atas, masuk lagi dari atas, keluar ke bawah
            toggleActions: "play reverse play reverse"
          }
        });
    });
  }

  reveal(".gsap-hero", { y: 30 });
  reveal(".section-title", { y: 30 });
  reveal("#about .col-lg-6:first-child", { x: -40 }); // dari kiri
  reveal("#about .col-lg-6:last-child", { x: 40 });   // dari kanan
  reveal("#menu .nav-tabs", { y: 20 });
  reveal("#menu .tab-content", { y: 40 });
  reveal(".keunggulan-item", { y: 30 });
  reveal(".cara-item", { y: 30 });
  reveal("#book-a-table .row.shadow-sm", { scale: 0.96 });
  reveal(".ajakan-isi", { y: 30 });
  reveal("#contact .row > div", { y: 30 });
  reveal(".footer .row > div", { y: 20 });
  reveal("main .card:not(.stat-card)", { y: 30 });      // kartu login

  // Kartu menu muncul satu per satu saat ganti kategori.
  // Yang dianimasikan kolomnya, agar tidak bentrok dengan efek hover kartu.
  document.querySelectorAll('#menu [data-bs-toggle="tab"]').forEach((tab) => {
    tab.addEventListener("shown.bs.tab", () => {
      const cols = document.querySelectorAll(tab.dataset.bsTarget + " .row > div");
      gsap.fromTo(cols, { y: 36, opacity: 0 }, { y: 0, opacity: 1, duration: 0.7, stagger: 0.12, ease: "power2.out", clearProps: "all" });
      ScrollTrigger.refresh(); // tinggi halaman bisa berubah
      // Geser halus ke deretan tab (sesudah refresh, supaya gesernya tidak dibatalkan)
      if (lenis) lenis.scrollTo("#menu .nav-tabs", { offset: -120, duration: 0.9 });
    });
  });
})();
