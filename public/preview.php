<?php

/**
 * Router pratinjau tema (`php -S ... public/preview.php`).
 *
 * baseURL mengikuti host:port proses saat ini, sehingga tiap server pratinjau
 * tema punya link navigasi & asset yang konsisten dengan portnya.
 * Dipakai tools/themes/serve.sh; produksi tetap memakai rewrite.php + .env
 * (dengan config cache nyala, lihat app/Config/Optimize.php).
 */
$host   = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$base   = $scheme . '://' . $host . '/';

$_ENV['app.baseURL']    = $base;
$_SERVER['app.baseURL'] = $base;

// File statis (css/js/gambar tema) dilayani langsung oleh php -S.
$uri_path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
if ($uri_path !== '/' && is_file(__DIR__ . $uri_path)) {
    return false;
}

require dirname(__DIR__) . '/vendor/codeigniter4/framework/system/rewrite.php';