<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>404 — Halaman Tidak Ditemukan</title>
<meta name="description" content="Halaman yang Anda cari tidak ditemukan. Kembali ke beranda atau gunakan jalan pintas berikut.">
<meta name="robots" content="noindex">
<link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='8' fill='%2317356B'/%3E%3Cpath d='M32 8 L50 15 V32 C50 44 42 52 32 56 C22 52 14 44 14 32 V15 Z' fill='none' stroke='white' stroke-width='3'/%3E%3Ccircle cx='32' cy='27' r='6' fill='%23D22630'/%3E%3Cpath d='M24 42 L32 34 L40 42' fill='none' stroke='white' stroke-width='3'/%3E%3C/svg%3E">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,500;0,9..144,600;1,9..144,500&family=Archivo:wght@400;500;600;700&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= theme_asset('css/style.min.css') ?>">
<meta name="theme-color" content="#17356B">
</head>
<body data-page="">

<a href="#konten" style="position:absolute;left:-9999px" onfocus="this.style.left='12px';this.style.top='12px';this.style.zIndex=99;this.style.background='#17356b';this.style.color='#fff';this.style.padding='10px 18px'" onblur="this.style.left='-9999px'">Lewati ke konten</a>

<svg width="0" height="0" style="position:absolute" aria-hidden="true">
  <defs>
    <symbol id="i-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 12h15M13 6l6 6-6 6"/></symbol>
    <symbol id="i-up" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 19V5M6 11l6-6 6 6"/></symbol>
    <symbol id="i-menu" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h10"/></symbol>
    <symbol id="i-close" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4.5 12.5l5 5 10-11"/></symbol>
  </defs>
</svg>

<div class="util">
  <div class="wrap">
    <div class="util-left"><span class="dot"></span><span>PROFIL SEKOLAH</span></div>
    <div class="util-right"><a class="ppdb-flag" href="<?= base_url('#spmb') ?>"><span class="pulse"></span>SPMB Dibuka</a></div>
  </div>
</div>

<header class="masthead" id="masthead">
  <div class="wrap">
    <a class="brand" href="<?= base_url('/') ?>" aria-label="Beranda">
      <svg width="52" height="52" viewBox="0 0 64 64" role="img" aria-label="Lambang sekolah">
        <path d="M32 3 L55 11 V31 C55 45 45 55 32 60 C19 55 9 45 9 31 V11 Z" fill="#17356B"/>
        <path d="M32 8 L50 14.5 V31 C50 42 42 50.5 32 54.5 C22 50.5 14 42 14 31 V14.5 Z" fill="none" stroke="#fff" stroke-width="1.6"/>
        <path d="M22 40 L32 28 L42 40" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/>
        <circle cx="32" cy="22" r="5.5" fill="#D22630"/>
      </svg>
      <span><span class="brand-name">Sekolah</span><span class="brand-sub" style="display:block">Profil Sekolah</span></span>
    </a>
    <nav class="nav" aria-label="Navigasi utama">
      <a href="<?= base_url('/') ?>" data-p="home">Beranda</a>
      <a href="<?= base_url('profile') ?>" data-p="profile">Profil</a>
      <a href="<?= base_url('program') ?>" data-p="program">Program</a>
      <a href="<?= base_url('news') ?>" data-p="news">Berita</a>
      <a href="<?= base_url('contact') ?>" data-p="contact">Kontak</a>
    </nav>
    <button class="menu-btn" id="menuBtn"><svg><use href="#i-menu"/></svg>Menu</button>
    <a class="btn btn-red" href="<?= base_url('#spmb') ?>">SPMB <svg><use href="#i-arrow"/></svg></a>
    <button class="burger" id="burger" aria-label="Buka menu"><svg><use href="#i-menu"/></svg></button>
  </div>
</header>

<div class="overlay" id="menuOverlay" aria-hidden="true" role="dialog" aria-label="Indeks halaman">
  <div class="wrap ov-top">
    <span class="ov-label">Indeks — 13 Halaman</span>
    <button class="ov-close" id="menuClose"><span>Tutup</span><svg><use href="#i-close"/></svg></button>
  </div>
  <nav class="wrap ov-grid" aria-label="Indeks halaman">
    <a href="<?= base_url('/') ?>"><span class="ov-n">01</span><span><span class="ov-t">Beranda</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('profile') ?>"><span class="ov-n">02</span><span><span class="ov-t">Profil</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('program') ?>"><span class="ov-n">03</span><span><span class="ov-t">Program</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('news') ?>"><span class="ov-n">04</span><span><span class="ov-t">Berita</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('contact') ?>"><span class="ov-n">05</span><span><span class="ov-t">Kontak</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('teachers') ?>"><span class="ov-n">06</span><span><span class="ov-t">Pengajar</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('achievements') ?>"><span class="ov-n">07</span><span><span class="ov-t">Prestasi</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('extracurriculars') ?>"><span class="ov-n">08</span><span><span class="ov-t">Ekstrakurikuler</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('testimonials') ?>"><span class="ov-n">09</span><span><span class="ov-t">Testimoni</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('gallery') ?>"><span class="ov-n">10</span><span><span class="ov-t">Galeri</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('agenda') ?>"><span class="ov-n">11</span><span><span class="ov-t">Agenda</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('faq') ?>"><span class="ov-n">12</span><span><span class="ov-t">FAQ</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
    <a href="<?= base_url('downloads') ?>"><span class="ov-n">13</span><span><span class="ov-t">Download</span></span><svg class="ov-a"><use href="#i-arrow"/></svg></a>
  </nav>
  <div class="wrap ov-foot"><span>Halaman tidak ditemukan.</span><a class="btn btn-red" href="<?= base_url('/') ?>">Beranda <svg><use href="#i-arrow"/></svg></a></div>
</div>

<main id="konten">

<section class="pagehero">
  <div class="wrap">
    <div class="crumbs"><a href="<?= base_url('/') ?>">Beranda</a><i>/</i><span>404</span></div>
    <div class="err-code rv">404<i>.</i></div>
    <h1 class="rv">Halaman tidak <em>ditemukan.</em></h1>
    <p class="lead rv">Alamatnya salah ketik, halamannya sudah pindah, atau sedang dalam perbaikan.</p>
    <div class="hero-cta rv" style="margin-top:28px">
      <a class="btn btn-white" href="<?= base_url('/') ?>">Kembali ke Beranda <svg><use href="#i-arrow"/></svg></a>
      <a class="btn btn-ghost" href="<?= base_url('faq') ?>">Lihat FAQ</a>
    </div>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <div class="rv" style="margin-bottom:18px;font-weight:700;letter-spacing:.08em">Jalan pintas</div>
    <div class="fas-grid rv">
      <div class="fas"><h3><a href="<?= base_url('profile') ?>" style="text-decoration:none">Profil Sekolah</a></h3><p>Sejarah, visi-misi, dan budaya.</p></div>
      <div class="fas"><h3><a href="<?= base_url('program') ?>" style="text-decoration:none">Program Unggulan</a></h3><p>Peminatan dan pembinaan.</p></div>
      <div class="fas"><h3><a href="<?= base_url('agenda') ?>" style="text-decoration:none">Agenda</a></h3><p>Kalender kegiatan sekolah.</p></div>
      <div class="fas"><h3><a href="<?= base_url('downloads') ?>" style="text-decoration:none">Download File</a></h3><p>Brosur, formulir, dan dokumen.</p></div>
      <div class="fas"><h3><a href="<?= base_url('#spmb') ?>" style="text-decoration:none">SPMB</a></h3><p>Seleksi penerimaan murid baru.</p></div>
      <div class="fas"><h3><a href="<?= base_url('contact') ?>" style="text-decoration:none">Hubungi Kami</a></h3><p>Alamat, jam layanan, dan pesan.</p></div>
    </div>
  </div>
</section>

</main>

<footer>
  <div class="foot-bottom"><div class="wrap"><span>© <span id="year">2026</span> SEKOLAH</span><button class="totop" id="totop" aria-label="Kembali ke atas"><svg><use href="#i-up"/></svg></button></div></div>
</footer>

<div class="toast" id="toast" role="status"><svg><use href="#i-check"/></svg><span id="toastMsg">Pesan terkirim.</span></div>
<script defer src="<?= theme_asset('js/script.min.js') ?>"></script>
</body>
</html>
