# CMS Sekolahku — Docker

Stack: `app` (PHP 8.5 + Apache, DocumentRoot `public/`) + `mysql` (MySQL 8.0).
Image app dibangun dari kode repo (termasuk `composer install --no-dev`), jadi
tidak ada bind-mount kode; perubahan kode butuh `--build`.

## Jalan / berhenti / status

```bash
cd docker
cp .env.example .env          # isi MYSQL_ROOT_PASSWORD + ENCRYPTION_KEY
docker compose up -d --build  # build image php lalu start mysql + app
docker compose ps
docker compose logs -f app
docker compose down           # berhenti, data TETAP aman
```

- Web: http://localhost:8099/
- Panel admin: http://localhost:8099/login (username `administrator`, password `12345` — segera ganti)
- MySQL dari host: `127.0.0.1:3311` (user `root`, password di `docker/.env`)

`sekolahku_db.sql` otomatis diimpor oleh container MySQL saat volume `mysql-data`
masih kosong (inisialisasi pertama). Untuk mengulang dari nol:
`docker compose down -v` (menghapus data).

## Konfigurasi

| Env di `docker/.env` | Default | Keterangan |
|---|---|---|
| `MYSQL_ROOT_PASSWORD` | — (wajib) | password root MySQL, juga dipakai app |
| `ENCRYPTION_KEY` | — (wajib) | key CI4; generate `openssl rand -base64 32` |
| `APP_PORT` | `8099` | port web di host |
| `MYSQL_PORT` | `3311` | port MySQL di host |
| `APP_BASE_URL` | `http://localhost:8099/` | harus diakhiri `/` |
| `CI_ENVIRONMENT` | `production` | set `development` untuk debugbar/error detail |

`docker/.env` jangan di-commit (sudah di `.gitignore`).

## Cache CI4

Jika pernah menjalankan `php spark serve` di host lalu pindah ke Docker (atau
sebaliknya) dan muncul HTTP 500 `FileLocatorCache`, hapus cache path absolut:

```bash
rm -f ../writable/cache/FileLocatorCache
```
