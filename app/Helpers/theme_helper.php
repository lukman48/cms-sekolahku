<?php

// Helper theme frontend: resolves views & assets to the active theme
// with automatic fallback to the "nusantara" theme.

use App\Models\SettingModel;

if (!function_exists('active_theme')) {
    /**
     * Get the sanitized active theme name (fallback: "nusantara").
     */
    function active_theme(): string
    {
        static $theme = null;
        if ($theme !== null) {
            return $theme;
        }
        // Override per-proses (mis. server pratinjau tema): CMS_THEME=<slug> php -S ...
        $env = getenv('CMS_THEME');
        if (is_string($env) && $env !== '' && preg_match('/^[a-z0-9_-]+$/', $env)
            && is_dir(APPPATH . 'Views/themes/' . $env)) {
            return $theme = $env;
        }
        $theme = 'nusantara';
        try {
            $val = new SettingModel()->get('active_theme');
            // BC: "default" was renamed to "nusantara" in v3.2.0
            if ($val === 'default') {
                $val = 'nusantara';
            }
            if (is_string($val) && preg_match('/^[a-z0-9_-]+$/i', $val)
                && is_dir(APPPATH . 'Views/themes/' . $val)) {
                $theme = $val;
            }
        } catch (Throwable) {
            $theme = 'nusantara';
        }
        return $theme;
    }
}

if (!function_exists('theme_list')) {
    /**
     * List available frontend themes (folder + theme.json metadata).
     *
     * @return array<string, array{name,title,description,version,screenshot}>
     */
    function theme_list(): array
    {
        $list = [];
        foreach (glob(APPPATH . 'Views/themes/*', GLOB_ONLYDIR) ?: [] as $dir) {
            $name = basename($dir);
            if (!preg_match('/^[a-z0-9_-]+$/i', $name)) {
                continue;
            }
            $meta = [];
            $json = $dir . '/theme.json';
            if (is_file($json)) {
                $meta = json_decode((string)file_get_contents($json), true) ?: [];
            }
            $shot = 'themes/' . $name . '/screenshot.png';
            $list[$name] = [
                'name' => $name,
                'title' => $meta['title'] ?? ucfirst($name),
                'description' => $meta['description'] ?? '',
                'version' => $meta['version'] ?? '',
                'screenshot' => is_file(FCPATH . $shot) ? base_url($shot) : '',
            ];
        }
        return $list;
    }
}

if (!function_exists('theme_view')) {
    /**
     * Resolve a view path (e.g. "pages/home") to the active theme,
     * falling back to the nusantara theme when the file is missing.
     */
    function theme_view(string $view): string
    {
        $view = ltrim(str_replace('\\', '/', $view), '/');
        $t = active_theme();
        if ($t !== 'nusantara'
            && is_file(APPPATH . 'Views/themes/' . $t . '/' . $view . '.php')) {
            return 'themes/' . $t . '/' . $view;
        }
        return 'themes/nusantara/' . $view;
    }
}

if (!function_exists('theme_asset')) {
    /**
     * Resolve a public asset path (e.g. "css/style.min.css") to the
     * active theme, falling back to the nusantara theme.
     */
    function theme_asset(string $path): string
    {
        $path = ltrim($path, '/');
        $t = active_theme();
        if ($t !== 'nusantara' && is_file(FCPATH . 'themes/' . $t . '/' . $path)) {
            return base_url('themes/' . $t . '/' . $path);
        }
        return base_url('themes/nusantara/' . $path);
    }
}

if (!function_exists('theme_og')) {
    /**
     * Open Graph cover image for the active theme (fallback: nusantara).
     */
    function theme_og(): string
    {
        return theme_asset('img/og-cover.png');
    }
}

if (!function_exists('default_spmb_steps')) {
    /**
     * Default SPMB steps (10 steps). Used when the "spmb_steps" setting
     * has not been filled in — each level can customize them via
     * Admin → Settings (SPMB steps section, see spmb_step_presets()).
     *
     * @return array<int, array{title: string, desc: string}>
     */
    function default_spmb_steps(): array
    {
        return [
            ['title' => 'Identitas Diri', 'desc' => 'Nama lengkap, TTL, jenis kelamin'],
            ['title' => 'Alamat Tinggal', 'desc' => 'Alamat, kelurahan, kecamatan, kota, provinsi'],
            ['title' => 'Kontak', 'desc' => 'Telepon, email, kontak darurat'],
            ['title' => 'Data Ayah & Ibu', 'desc' => 'Nama, pekerjaan, pendidikan, penghasilan'],
            ['title' => 'Data Wali', 'desc' => 'Nama, alamat, hubungan, kontak'],
            ['title' => 'Asal Sekolah', 'desc' => 'Nama sekolah, alamat, NISN'],
            ['title' => 'Pilihan Program', 'desc' => 'Pilih program/jurusan yang diminati'],
            ['title' => 'Input Nilai Rapor', 'desc' => 'Isi nilai sesuai mata pelajaran'],
            ['title' => 'Upload Dokumen', 'desc' => 'Foto, ijazah, KK, dokumen pendukung'],
            ['title' => 'Finalisasi & Cetak PDF', 'desc' => 'Periksa kembali lalu cetak formulir'],
        ];
    }
}

if (!function_exists('spmb_step_presets')) {
    /**
     * SPMB step presets per level for the "Quick customize" button on the
     * admin page. Only the steps specific to each level are different
     * (program & report grades); the other steps match the defaults.
     *
     * @return array<string, array<int, array{title: string, desc: string}>>
     */
    function spmb_step_presets(): array
    {
        $base = default_spmb_steps();

        $sd = $base;
        $sd[6] = ['title' => 'Pilihan Layanan', 'desc' => 'Pilih layanan yang diminati: reguler, tahfidz, atau bilingual'];
        $sd[7] = ['title' => 'Input Nilai Rapor', 'desc' => 'Isi nilai rapor tematik semester 1–5 (tema 1–8)'];

        $smp = $base;
        $smp[6] = ['title' => 'Pilihan Program', 'desc' => 'Pilih program unggulan: sains, tahfidz, bahasa, atau olahraga'];
        $smp[7] = ['title' => 'Input Nilai Rapor', 'desc' => 'Isi nilai rapor semester 1–5 sesuai mata pelajaran'];

        return ['SD' => $sd, 'SMP' => $smp, 'SMA' => $base];
    }
}

if (!function_exists('resolve_spmb_steps')) {
    /**
     * Get the SPMB steps from the setting (JSON) or return the defaults.
     * Rows without a title are dropped; maximum 12 steps.
     *
     * @return array<int, array{title: string, desc: string}>
     */
    function resolve_spmb_steps(?string $json): array
    {
        if (is_string($json) && $json !== '') {
            $rows = json_decode($json, true);
            if (is_array($rows)) {
                $out = [];
                foreach (array_slice(array_values($rows), 0, 12) as $r) {
                    $t = trim((string)($r['title'] ?? ''));
                    if ($t === '') {
                        continue;
                    }
                    $out[] = ['title' => $t, 'desc' => trim((string)($r['desc'] ?? ''))];
                }
                if (!empty($out)) {
                    return $out;
                }
            }
        }
        return default_spmb_steps();
    }
}

if (!function_exists('theme_brand_text')) {
    /**
     * Brand text in the navbar: the `site_logo_text` setting when filled in.
     * Read directly from the setting (not from a view variable) because each
     * controller uses a different default placeholder.
     */
    function theme_brand_text(): string
    {
        static $text = null;
        if ($text !== null) {
            return $text;
        }

        try {
            $logo = new SettingModel()->get('site_logo_text');
        } catch (Throwable) {
            $logo = null;
        }

        $text = is_string($logo) ? trim($logo) : '';

        return $text;
    }
}

if (!function_exists('theme_setting_links')) {
    /**
     * Get the footer link list from the JSON settings (`footer_services` /
     * `footer_links`). Entries without a label are dropped.
     *
     * @return list<array{label: string, url: string}>
     */
    function theme_setting_links(string $key): array
    {
        try {
            $raw = new SettingModel()->get($key);
        } catch (Throwable) {
            return [];
        }

        $rows = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
        if (!is_array($rows)) {
            return [];
        }

        $out = [];
        foreach (array_slice($rows, 0, 10) as $row) {
            if (!is_array($row)) {
                continue;
            }
            $label = trim((string)($row['label'] ?? ''));
            if ($label === '') {
                continue;
            }
            $out[] = ['label' => $label, 'url' => trim((string)($row['url'] ?? ''))];
        }

        return $out;
    }
}

if (!function_exists('theme_banner')) {
    /**
     * Get the banner for a single page from the `page_banners` setting
     * (keys: news, single_post, pages, contact, downloads).
     *
     * @return array{badge: string, title: string, subtitle: string}
     */
    function theme_banner(string $key): array
    {
        static $all = null;
        if ($all === null) {
            try {
                $raw = new SettingModel()->get('page_banners');
            } catch (Throwable) {
                $raw = null;
            }
            $decoded = is_string($raw) && $raw !== '' ? json_decode($raw, true) : null;
            $all = is_array($decoded) ? $decoded : [];
        }

        $b = is_array($all[$key] ?? null) ? $all[$key] : [];
        $str = static fn($v): string => is_string($v) ? $v : '';

        return [
            'badge' => $str($b['badge'] ?? null),
            'title' => $str($b['title'] ?? null),
            'subtitle' => $str($b['subtitle'] ?? null),
        ];
    }
}

if (!function_exists('theme_nav_url')) {
    /**
     * Prepare a setting link URL for the href attribute: anchors & paths are kept,
     * relative paths ("program") are converted with base_url(), and unknown
     * schemes (including javascript:/data:) become "#". Values must still be
     * escaped when printed.
     */
    function theme_nav_url(?string $url): string
    {
        $url = trim((string)$url);
        if ($url === '' || is_dangerous_url($url)) {
            return '#';
        }

        if (str_starts_with($url, '#') || str_starts_with($url, '/')) {
            return $url;
        }

        if (preg_match('#^([a-z][a-z0-9+.\-]*):#i', $url, $m)) {
            return in_array(strtolower($m[1]), ['http', 'https', 'mailto', 'tel'], true) ? $url : '#';
        }

        return base_url($url);
    }
}

if (!function_exists('program_link')) {
    /**
     * Determine the destination URL for program cards on the frontend.
     *
     * Uses the admin "URL" column (link_url) when filled in; when empty,
     * falls back to $fallback (a path for base_url(), e.g. '#spmb'
     * or 'program'). Absolute URLs are used as-is.
     */
    function program_link(array $program, string $fallback = '#spmb'): string
    {
        $url = trim((string)($program['link_url'] ?? ''));
        if ($url === '') {
            return base_url($fallback);
        }

        if (preg_match('#^https?://#i', $url)) {
            return $url;
        }

        return base_url($url);
    }
}

if (!function_exists('initials')) {
    /**
     * Inisial 1–2 huruf dari sebuah nama (fallback avatar kartu guru/tutor).
     * Dipakai view home tema Colorlib; cermin logika generator tema.
     */
    function initials(string $name): string
    {
        $out = '';
        foreach (preg_split('/\s+/', trim($name)) ?: [] as $word) {
            if ($word === '') {
                continue;
            }
            $out .= mb_strtoupper(mb_substr($word, 0, 1));
            if (mb_strlen($out) >= 2) {
                break;
            }
        }

        return $out !== '' ? $out : 'SM';
    }
}
