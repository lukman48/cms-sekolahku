# Changelog

Semua perubahan penting pada **CMS Sekolahku** dicatat di file ini.
Format mengikuti [Keep a Changelog](https://keepachangelog.com/id-ID/1.1.0/).
Versi Markdown dari `CATATAN_UPDATE.pdf` (catatan rilis untuk pengguna non-IT).

Nomor versi rilis repo GitHub berbeda dengan nomor versi aplikasi:
**v2.0.0** (rilis repo) memuat **CMS Sekolahku 3.2.0** dengan CodeIgniter 4.7.6.
**v1.0.0** adalah rilis repo pertama yang masih memakai CodeIgniter 3.

## [v2.0.0] - 2026-12-30

Rilis repo: paket **CMS Sekolahku 3.2.0** + **CodeIgniter 4.7.6**, migrasi penuh dari CodeIgniter 3.

### Ditambahkan
- **Docker Compose siap pakai** (`docker/compose.yml`, `docker/Dockerfile`,
  `docker/.env.example`) — stack `app` (PHP 8.5 + Apache, DocumentRoot `public/`,
  ekstensi `pdo_mysql mysqli gd zip mbstring intl exif bcmath`) dan `mysql` 8.0;
  `sekolahku_db.sql` diimpor otomatis pada inisialisasi volume pertama, konfigurasi
  aplikasi lewat env (kredensial DB, `app.baseURL`, `encryption.key`, `CI_ENVIRONMENT`),
  tanpa bind-mount kode sehingga perilaku sama di semua mesin.
- **Tema contoh siap pasang** di `example-themes/` — 23 paket `.zip` (5 tema CMS Sekolahku
  + 18 tema Colorlib) yang dapat diunggah lewat Admin → Tema.
- **Manajemen tema lewat paket .zip** — halaman **Admin → Tema** (khusus `superadmin`)
  untuk memasang dan menghapus tema tanpa File Manager: unggah `.zip` berisi `views/`
  (dengan `theme.json`) dan `public/`, validasi struktur + nama tema, ekstraksi ke
  `writable/tmp/` lalu pemindahan atomik ke `app/Views/themes/<nama>` dan
  `public/themes/<nama>`. Tema aktif dan tema fallback `nusantara` tidak bisa dihapus.
  Sebelumnya tema baru harus dibuat manual sebagai folder di hosting.
- **18 tema publik baru** mengikuti "18 Best School Website Templates 2026"
  (Colorlib): `divi`, `jevelin`, `pallikoodam`, `maxcoach`, `ecademy`, `kingster`,
  `turitor`, `briny`, `academix`, `learnhub`, `edulearn`, `shiksha`, `udema`,
  `kids-pro`, `little-ones`, `educan`, `academics`, `smart`. Basis CSS tema `nusantara`
  + layer override per tema; tiap tema punya `theme.json`, layout, `pages/home.php`,
  dan CSS sendiri — halaman lain diwarisi `nusantara` lewat fallback `theme_view()`.
- **Tema CMS Sekolahku `pelita` dan `cendekia`** — dua tema tambahan lengkap
  (multi-halaman), di samping `nusantara`, `cakrawala`, dan `lentera`.
- **Helper `initials()`** di `theme_helper.php` — inisial nama untuk avatar
  fallback kartu guru/tutor di view home tema baru.

### Diubah
- **Migrasi penuh ke CodeIgniter 4.7.6** — struktur aplikasi pindah ke `app/`,
  `public/`, `writable/`; `composer.json` PHP `^8.5` dengan `vendor/` hasil
  `composer install --no-dev --optimize-autoloader` ikut di-commit; dokumen
  `README.md` dan `CHANGELOG.md` disusun ulang untuk paket ini.
- **Config cache dimatikan** (`app/Config/Optimize.php`: `configCacheEnabled = false`)
  — file cache config satu-bejana membuat baseURL & setting membeku di nilai
  proses pertama dan 18 server pratinjau saling menimpa; nyalakan lagi lewat
  env `app.configCacheEnabled=true` untuk server produksi tunggal.
- **UI admin berpindah dari CoreUI 5 ke [Tabler](https://tabler.io)** (`@tabler/core`
  1.8.2 + Tabler Icons webfont 3.57.0, dari cdn.jsdelivr.net): layout admin
  (`app/Views/admin/layout.php`) memakai struktur Tabler resmi — sidebar
  `navbar-vertical` dengan `nav-section-title`, blok pengguna di `navbar-footer`
  (avatar + dropup Profil/Lihat Situs/Logout), tombol lipat sidebar
  (`data-bs-toggle="sidebar-folded"`, persisten via `tabler-theme.js`), dan
  responsif via `navbar-toggler`. Seluruh view admin dan halaman login dimigrasi
  ke class Tabler (`data-bs-*`, `--tblr-*`) dan ikon Font Awesome → `ti ti-*`
  (pemetaan 1:1, termasuk nilai ikon di database yang masih `fas fa-*` — Font
  Awesome tetap dimuat untuk itu). CSS kustom `.table-crud` dan pager `.np-btn`
  dipertahankan, kini memakai variabel `--tblr-*`. CSP: `font-src` menambahkan
  cdn.jsdelivr.net (webfont Tabler Icons).
- **Folder `tools/` dikeluarkan dari repo** — skrip generator/pratinjau tema internal
  tidak lagi dilacak git dan diabaikan lewat `.gitignore`; hasilnya dibagikan
  sebagai paket siap pasang di `example-themes/`.

### Dihapus
- Struktur CodeIgniter 3 (`application/`, `system/`, `assets/`, `views/`, `install/`,
  `db/`, `index.php`, `Dockerfile`/`docker-compose.yml` lama) beserta
  `CHANGELOG_CI_3.1.13.md`, `DATABASE_UPGRADE.sql`, `db_cms_sekolahku.sql`, dan `PANDUAN.txt`.

### Security
- **Content-Security-Policy + header keamanan standar** dikirim pada semua respons HTML
  (`App\Filters\SecureHeaders`, turunan filter `secureheaders` CI4 yang diaktifkan di
  `Config\Filters::$globals['after']`): `default-src 'self'`, aset CDN yang memang dipakai
  (jsdelivr, cdnjs, Google Fonts), `object-src 'none'`, `base-uri 'self'`,
  `form-action 'self'`, `frame-ancestors 'self'`. Respons non-HTML (XML/JSON/unduhan) tidak
  diberi CSP. `script-src`/`style-src` masih memuat `'unsafe-inline'` karena view memakai
  blok `<script>` inline dan ±300 atribut `style=""`; menghapusnya perlu memindahkan kode
  inline ke berkas/nonce (belum dilakukan).
- **Theme Installer menolak paket yang mengembang saat diekstrak** — batas 64 MB hasil
  ekstrak, maksimum 1.000 berkas, dan rasio kompresi maksimum 20x. Tanpa ini, zip 15 MB
  bisa mengembang menjadi gigabyte dan memenuhi disk (`ThemeInstaller::MAX_UNCOMPRESSED_BYTES`,
  `MAX_ENTRIES`, `MAX_RATIO`).
- Framework CodeIgniter 4.7.5 → **4.7.6** (`composer.lock`; `vendor/` dibangun ulang) —
  menutup GHSA-9j59-qcxw-q7qm (path traversal pada `sanitize_filename()`) dan
  GHSA-25rf-99hr-7pmr (SQLi pada named bind).
- `.env` paket disetel `CI_ENVIRONMENT = production` (sebelumnya `development`).
- `encryption.key` di-generate ulang untuk paket ini (format `hex2bin:<64 hex>`).
- `public/uploads/.htaccess` menolak eksekusi `.php`, `.phtml`, dan `.phar` dari folder
  unggahan. Untuk nginx, aturan `deny all` harus ditambahkan manual di konfigurasi server.

## [v3.2.0] - 2026-10-13

Versi aplikasi CMS Sekolahku yang termuat dalam rilis repo v2.0.0.

### Ditambahkan
- **Sistem multi-tema** untuk tampilan website: tiga tema bawaan — Nusantara (navy-merah,
  aktif), Cakrawala (biru-kuning), Lentera (hijau) — plus menu jelajah 13 halaman dan footer
  baru. Tema dipilih di Admin → Settings → Tema Tampilan (menggantikan pengaturan "Warna Tema"
  lama). Menambah tema baru cukup dengan folder baru; file yang tidak ada memakai versi
  tema nusantara.
- **Menu dinamis**: halaman statis dan menu kustom dari Admin → Menus ikut tampil di panel
  jelajah setelah 13 halaman bawaan. Halaman berstatus draft tidak ditampilkan.
- **Satu halaman panjang → banyak halaman**: beranda hanya ringkasan + "Lihat semua", sisanya
  punya URL sendiri — `/profile`, `/program`, `/teachers`, `/achievements`, `/extracurriculars`,
  `/testimonials`, `/gallery`, `/agenda`, `/faq`; `/news`, `/downloads`, `/contact` tetap.
- **Tahapan SPMB dinamis**: "10 Langkah Mudah Mendaftar" dengan progress bar, dapat diubah di
  Admin → Settings → Tahapan SPMB (tambah/hapus/urut ulang, maksimal 12 langkah), plus preset
  SD/SMP/SMA.
- Halaman berita: foto pengganti otomatis, tombol Cari + Reset, saringan kategori, sidebar
  (Pencarian, Kategori, Berita Terbaru, Arsip, Tags, Ikuti Kami) pada tema Nusantara.
- Teks berjalan di beranda otomatis terisi dari pengumuman, berita, agenda, dan prestasi terbaru.

### Diubah
- Istilah **PPDB → SPMB** di seluruh tulisan dan tautan (termasuk bagian `#spmb` di beranda).
- Alamat halaman memakai bahasa Inggris; `/profil`, `/pengajar`, dan `/kontak` tidak lagi aktif.
- `APP_VERSION` → `v3.2.0`; dependensi `codeigniter4/framework` v4.7.4 → v4.7.5,
  `myclabs/deep-copy` 1.13.4 → 1.14.0, `nikic/php-parser` v5.8.0 → v5.9.0,
  phpunit 10.5.64 → 10.5.66, `sebastian/recursion-context` 5.0.1 → 5.0.2.
- Pengaturan warna tema (`theme_color`) diganti pemilih Tema Tampilan (`active_theme`);
  dark mode dihapus.

### Diperbaiki
- Copyright footer yang dobel ("© 2026… © 2026…").
- Upload foto kepala sekolah yang sebelumnya error.
- Tombol "Jelajahi Sekolah" yang salah alamat (kini `/profile`).

### Catatan teknis
- Controller baru `App\Controllers\Site` + 9 view modul, rute bahasa Inggris,
  `menu_helper` dan Sitemap disesuaikan.
- Multi-tema: view di `app/Views/themes/<nama>/`, aset di `public/themes/<nama>/`,
  loader `theme_view()`/`theme_asset()` dengan fallback ke nusantara, cache per tema;
  9 file `*-theme.css` dihapus.
- `UPGRADE.sql`: migrasi menu, tombol, copyright, `active_theme`, kolom `achievements.level`
  ENUM → VARCHAR, sinkron status events, isi `spmb_steps` bawaan, indeks `idx_messages_created`
  dan `idx_comments_created`.
- Keamanan: reorder + paginasi 8 modul diperbaiki (`offset`), `mb_substr`/`mb_strlen`
  menggantikan `substr`/`strlen`, `esc()` diterapkan pada form admin (users, settings, pages,
  achievements, faq, messages), `MenuItemModel::getDescendantIds()` tidak lagi rekursif tanpa
  penjaga (cycle → memori habis), `MenuItemModel::hasCycle()` memvalidasi payload reorder,
  `SettingModel::setSetting()` memakai `upsert()` (race condition dua INSERT), token CSRF
  disinkronkan ke seluruh form lewat `window.syncCsrf()`, JSON-LD berita memakai
  `JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT`, throttle 5 pesan/10 menit pada
  form kontak, `is_dangerous_url()` menjadi aturan tunggal untuk URL menu berbahaya.

## [v1.0.0] - 2026-05-22

Rilis repo pertama: CMS Sekolahku berbasis CodeIgniter 3 + MariaDB/MySQL.

### Infrastruktur
- Docker environment: PHP 7.4 Apache + MariaDB 10.5
- Healthcheck dan inisialisasi database otomatis
- Perbaikan session database (PRIMARY KEY + utf8 charset)

### Modul Presensi & Agenda Mengajar
- Presensi siswa (Hadir, Tidak Hadir, Sakit, Izin), batch input per kelas
- Agenda mengajar guru
- Cetak rekap presensi (PDF via TCPDF)
- Siswa dapat melihat riwayat presensi sendiri

### PPDB / PMB
- Master gedung, ruang ujian, mata pelajaran ujian
- Jadwal ujian tes tulis, ruang peserta ujian dengan nomor kursi
- Cetak kartu ujian (PDF via TCPDF)
- Master mata pelajaran nilai rapor dan input nilai rapor calon siswa baru
- Sidebar menu baru untuk semua modul

### Diperbaiki
- LEFT JOIN order pada `M_exam_participants`
- Kompatibilitas utf8mb3 untuk MariaDB 10.5
- Kerusakan identifier single-quote pada SQL dump
