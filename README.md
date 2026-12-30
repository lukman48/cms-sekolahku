# CMS Sekolahku v3.2.0

Rilis repo GitHub: **[v2.0.0](https://github.com/lukman48/cms-sekolahku/releases/tag/v2.0.0)** (30 Des 2026) — paket CMS Sekolahku v3.2.0 dengan CodeIgniter 4.7.6.
Website sekolah berbasis **CodeIgniter 4.7.6** + **MySQL/MariaDB**.
Panduan asli: `PANDUAN_INSTALASI.pdf`, `PANDUAN_PENGGUNA.pdf`, `PANDUAN_UPGRADE.pdf`, `CATATAN_UPDATE.pdf`.
Versi Markdown: `CHANGELOG.md` (riwayat rilis repo v2.0.0, versi aplikasi v3.2.0, dan v1.0.0) dan README ini.

## Prasyarat

- **PHP 8.5+** dengan ekstensi `curl`, `intl`, `mbstring`, `mysqli`, `openssl`, `pdo_mysql`
- **MySQL 8.0+** atau **MariaDB 10.5+**
- Web server Apache/nginx, atau XAMPP untuk uji lokal

## Bagian A — Instalasi lokal dengan XAMPP

1. **XAMPP** — install ke `C:\xampp`, jalankan **Apache** dan **MySQL** dari Control Panel.
   Bila port 80 dipakai, ubah `Listen 80` → `Listen 8080` di `httpd.conf` (akses jadi `http://localhost:8080/`).
2. **Ekstensi PHP** — buka `C:\xampp\php\php.ini`, hapus `;` di depan:
   `extension=curl`, `extension=intl`, `extension=mbstring`, `extension=mysqli`,
   `extension=openssl`, `extension=pdo_mysql`. Simpan, restart Apache.
3. **Letakkan project** — copy folder ini ke `C:\xampp\htdocs\sekolahku\`
   (struktur: `app/`, `public/`, `vendor/`, `writable/`, `.env`, `spark`).
4. **Buat database** — di phpMyAdmin jalankan:

   ```sql
   CREATE DATABASE sekolahku_db CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
   ```

5. **Impor** — pilih database `sekolahku_db` → tab **Import** → pilih `sekolahku_db.sql` → **Go**.
   File ini sudah memuat struktur tabel, akun administrator, data contoh, dan pengaturan awal.
   Bila file SQL tidak tersedia, buat dari nol dengan `php spark db:seed SettingSeeder`.
6. **`.env`** — salin template `env` menjadi `.env` (*Show Hidden Files* aktif), lalu buka `C:\xampp\htdocs\sekolahku\.env`:

   ```ini
   CI_ENVIRONMENT = development
   app.baseURL = 'http://localhost/sekolahku/'

   database.default.hostname = localhost
   database.default.database = sekolahku_db
   database.default.username = root
   database.default.password =
   database.default.DBDriver = MySQLi
   database.default.DBPrefix =
   database.default.port = 3306
   ```

   Slash di akhir `app.baseURL` wajib.
7. **Jalankan** — `cd C:\xampp\htdocs\sekolahku && php spark serve` → `http://localhost:8080`,
   atau langsung `http://localhost/sekolahku/public/` lewat Apache.
8. **Login admin** — `/login`, username `administrator`, password `12345`. **Segera ganti password.**

## Instalasi dengan Docker

```bash
cd docker
cp .env.example .env          # isi MYSQL_ROOT_PASSWORD dan ENCRYPTION_KEY
docker compose up -d --build
```

Buka `http://localhost:8099/`, login admin di `/login` (`administrator` / `12345`).
Stack: `app` (PHP 8.5 + Apache, DocumentRoot `public/`) dan `mysql` (MySQL 8.0).
`sekolahku_db.sql` diimpor otomatis saat volume MySQL pertama kali dibuat.
Detail konfigurasi dan troubleshooting ada di [`docker/README.md`](docker/README.md).

## Bagian B — Instalasi di shared hosting

1. **Metode A (disarankan)** — ekstrak paket ke `/home/username/sekolahku/` (di luar
   `public_html`), lalu ubah Document Root domain ke `/home/username/sekolahku/public`.
2. **Metode B** — isi `public/` ke `public_html/`, sisanya ke `/home/username/sekolahku/`,
   lalu ubah di `index.php`: `require FCPATH . '../sekolahku/app/Config/Paths.php';`.
3. **Database** — buat database + user di cPanel, *Assign* user ke database, impor
   `sekolahku_db.sql` lewat phpMyAdmin (sudah termasuk akun admin dan data awal).
4. **`.env`** — `CI_ENVIRONMENT = production`, kredensial cPanel, `app.baseURL = 'https://domain.sch.id/'`,
   `encryption.key` terisi (kalau kosong: `php spark key:generate`).
5. **`UPGRADE.sql`** — bila paket menyertakannya, impor lewat phpMyAdmin; isinya penambahan
   data (footer links, tema default) yang dibutuhkan versi ini.
6. **Hak akses** — `writable/` dan `writable/uploads/` → `775` (bukan `777`).

## Tema

Paket ini membawa 23 tema publik. Semuanya sudah terpasang di `app/Views/themes/<nama>/`
dan `public/themes/<nama>/`, sekaligus tersedia sebagai paket `.zip` siap pasang di
[`example-themes/`](example-themes/) (lihat [`example-themes/README.md`](example-themes/README.md)).

### Daftar tema

**Tema CMS Sekolahku (5)**

| Paket | Nama | Gaya |
|---|---|---|
| `pelita.zip` | Pelita | Indigo/coral/cyan, navbar mengambang, hero doodle, kartu program warna solid, langkah SPMB, galeri event — **tema aktif default** |
| `cendekia.zip` | Cendekia | Teal & gold, gaya Educeet, nuansa pendidikan modern |
| `nusantara.zip` | Nusantara | Navy–merah; juga menjadi fallback view untuk tema lain |
| `cakrawala.zip` | Cakrawala | Biru–kuning |
| `lentera.zip` | Lentera | Hijau–kuning |

**Tema bergaya Colorlib (18)**

| Paket | Nama | Gaya |
|---|---|---|
| `academics.zip` | Academics | Kampus/kursus online, 30+ halaman |
| `academix.zip` | Academix | Katalog program dan direktori fakultas |
| `briny.zip` | Briny | Sekolah diving/water sports, light & dark mode |
| `divi.zip` | Divi | Bergaya Divi (WordPress visual builder) |
| `ecademy.zip` | eCademy | LMS penuh (kursus, WooCommerce) |
| `educan.zip` | Educan | Situs pelatihan kecil + halaman shop |
| `edulearn.zip` | Edulearn Education | Multi-homepage, multi-header, multi-halaman |
| `jevelin.zip` | Jevelin | Bergaya Jevelin (WordPress, SEO-ready) |
| `kids-pro.zip` | Kids Pro | TK & SD, parallax, ikon, penuh warna |
| `kingster.zip` | Kingster | Universitas & kampus, 50+ halaman contoh |
| `learnhub.zip` | LearnHub | Marketing kursus: rating, sertifikat, pricing |
| `little-ones.zip` | Little Ones | One-page daycare, 4 preset warna |
| `maxcoach.zip` | MaxCoach | Kelas live, Zoom, kuis, pembayaran |
| `pallikoodam.zip` | Pallikoodam | Kursus + tutor + kalender |
| `shiksha.zip` | Shiksha | Halaman login, slider, newsletter footer |
| `smart.zip` | Smart | UI dashboard administrasi sekolah |
| `turitor.zip` | Turitor | Ramah pemula, siap LMS, komunitas |
| `udema.zip` | UDEMA | Katalog kursus + keranjang/checkout |

### Cara memakai tema

1. **Aktifkan tema bawaan** — login admin → **Admin → Settings → Tema Tampilan** →
   pilih tema dari daftar (`pelita`, `cendekia`, `nusantara`, `cakrawala`, `lentera`,
   atau tema Colorlib yang sudah terpasang) → Simpan.
2. **Pasang dari paket contoh** — semua tema di `example-themes/` sudah terpasang di
   rilis ini, jadi unggah ulang slug yang sama akan ditolak. Paket ini dipakai untuk
   instalasi lain (mis. hasil upgrade) atau memulihkan tema yang dihapus:
   login sebagai `superadmin` → **Admin → Tema** → **Install Tema** → pilih `.zip`
   dari `example-themes/` → **Pasang** → aktifkan di **Admin → Settings → Tema Tampilan**.
3. **Buat tema sendiri** — siapkan folder bertema `views/` (wajib `theme.json` + minimal
   satu view `.php`) dan opsional `public/`, zip, lalu pasang lewat **Admin → Tema**.
   Detail struktur paket ada di bawah.

### Manajemen tema (paket .zip)

Tema bisa dipasang dan dihapus dari **Admin → Tema** (menu Sistem, hanya untuk
`superadmin`) tanpa membuka File Manager/cPanel.

- **Pasang:** klik *Install Tema*, pilih berkas `.zip`, lalu *Pasang*. Nama tema
  diambil dari nama folder pembungkus di dalam zip (atau nama berkas zip bila tidak
  ada pembungkus) dan harus unik — paket dengan nama yang sudah terpasang ditolak,
  jadi hapus dulu tema lama bila ingin menggantinya.
- **Hapus:** tombol *Hapus* pada kartu tema. Tema yang sedang aktif dan tema bawaan
  `nusantara` (fallback view) tidak bisa dihapus.
- **Aktifkan:** tetap di Admin → Settings → Tema Tampilan; tema baru otomatis muncul
  di daftar tersebut.

Struktur paket — `views/` menjadi `app/Views/themes/<nama>/`, `public/` menjadi
`public/themes/<nama>/`:

```
tema-baru/
├── views/
│   ├── theme.json          {"title": "...", "version": "1.0.0", "description": "..."}
│   ├── layouts/header.php
│   └── pages/home.php      minimal satu berkas .php
└── public/                 opsional (css, js, img)
    └── css/style.css
```

Dari folder tema: `zip -r tema-baru.zip views public`. Batas ukuran 15 MB (juga
dibatasi `upload_max_filesize`/`post_max_size` PHP).

Paket diperiksa sebelum dipasang: `theme.json` wajib ada dan valid, minimal satu
berkas view, tidak boleh berisi path `../`, symlink, atau berkas PHP di dalam
`public/` (folder tersebut disajikan langsung oleh web server). Ekstraksi berjalan
di `writable/tmp/` lebih dulu sehingga paket yang ditolak tidak meninggalkan folder
tema setengah jadi. Karena tema berisi kode PHP (view), halaman ini dibatasi untuk
`superadmin` — memasang tema berarti menjalankan kode pada situs.

## Upgrade

Ikuti `PANDUAN_UPGRADE.pdf`; `UPGRADE.sql` memuat migrasi menu, tombol, copyright,
`active_theme`, `achievements.level` ENUM → VARCHAR, sinkron status events, isi
`spmb_steps` bawaan, dan indeks `idx_messages_created` / `idx_comments_created`.
Alamat halaman pindah ke bahasa Inggris (`/profile`, `/teachers`, …): `/profil`, `/pengajar`,
dan `/kontak` **tidak lagi aktif** — perbarui bookmark dan tautan eksternal.

## Reset database

`bash reset-db.sh` menghapus + membuat ulang database, mengimpor struktur, dan menjalankan
seeder. Skrip ini tidak disertakan di paket distribusi.

## Catatan keamanan (rilis ini)

- Header keamanan aktif untuk semua halaman HTML: `Content-Security-Policy`,
  `X-Frame-Options: SAMEORIGIN`, `X-Content-Type-Options: nosniff`,
  `Referrer-Policy`, `X-Permitted-Cross-Domain-Policies: none`
  (`app/Filters/SecureHeaders.php`, diaktifkan di `app/Config/Filters.php`). CSP mengizinkan
  CDN yang dipakai admin (jsdelivr, cdnjs, Google Fonts) dan `'unsafe-inline'` untuk skrip/gaya
  inline. Bila Anda memakai CDN atau embed lain, tambahkan host-nya ke direktif terkait,
  kalau tidak aset itu akan diblokir browser. Setelah mengubah `app/Config/Filters.php` di
  server dengan `configCacheEnabled` aktif, hapus `writable/cache/FactoriesCache_config` —
  tanpa itu konfigurasi lama tetap dipakai.
- `CI_ENVIRONMENT = production`, `encryption.key` di-generate ulang per paket.
- Framework 4.7.6 (dari 4.7.5): menutup GHSA-9j59-qcxw-q7qm (path traversal
  `sanitize_filename()`) dan GHSA-25rf-99hr-7pmr (SQLi named bind).
- `public/uploads/.htaccess` menolak eksekusi `.php/.phtml/.phar`. Untuk **nginx** aturan itu
  tidak berlaku — tambahkan:

  ```nginx
  location ~* ^/uploads/.*\.(php|phtml|phar)$ { deny all; }
  ```
