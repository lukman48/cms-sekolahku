<?php

namespace App\Libraries;

use CodeIgniter\HTTP\Files\UploadedFile;
use FilesystemIterator;
use RecursiveDirectoryIterator;
use RecursiveIteratorIterator;
use RuntimeException;
use ZipArchive;

/**
 * Installs or removes a frontend theme from a .zip package.
 *
 * Package layout (an optional single wrapper folder inside the zip is stripped):
 *
 *     views/theme.json     required — {"title": "...", "version": "...", ...}
 *     views/**             copied to app/Views/themes/<name>/
 *     public/**            copied to public/themes/<name>/ (never PHP)
 *
 * The theme name is the wrapper folder name, or the zip file name when the
 * archive has no wrapper; it must match /^[a-z0-9][a-z0-9_-]*$/ and must not
 * already be installed. Everything is extracted to writable/tmp first, so a
 * rejected or failed archive never leaves a half-installed theme behind.
 */
final class ThemeInstaller
{
    /** Largest accepted package (bytes). */
    public const int MAX_BYTES = 15 * 1024 * 1024;

    /** Largest accepted size after decompression (bytes) — a 15 MB zip can inflate to gigabytes. */
    public const int MAX_UNCOMPRESSED_BYTES = 64 * 1024 * 1024;

    /** Largest accepted number of files in a package. */
    public const int MAX_ENTRIES = 1000;

    /**
     * Largest accepted expansion ratio (uncompressed / compressed).
     * Theme assets are images and text, which compress a few times at most —
     * a package that grows 20x is a decompression bomb, not a theme.
     */
    public const int MAX_RATIO = 20;

    /** Built-in theme used as fallback by theme_view(); never removable. */
    public const string FALLBACK = 'nusantara';

    /** File extensions that must never land in public/themes/ (web-served PHP). */
    private const array PUBLIC_DENIED_EXT = ['php', 'phtml', 'phar', 'pht', 'php3', 'php4', 'php5', 'phps'];

    /**
     * Install a theme package and return its (slug) name.
     *
     * @throws RuntimeException with a message safe to show to the admin.
     */
    public function install(UploadedFile $file): string
    {
        if (!$file->isValid()) {
            throw new RuntimeException('Berkas gagal diunggah: ' . $file->getErrorString());
        }

        if ($file->getSize() > self::MAX_BYTES) {
            throw new RuntimeException('Ukuran paket melebihi ' . self::maxSizeLabel() . '.');
        }

        if (strtolower($file->getClientExtension()) !== 'zip') {
            throw new RuntimeException('Berkas harus berupa arsip .zip.');
        }

        $zip = new ZipArchive();

        if ($zip->open($file->getTempName()) !== true) {
            throw new RuntimeException('Arsip tidak dapat dibaca sebagai ZIP.');
        }

        $staging = WRITEPATH . 'tmp/theme_' . bin2hex(random_bytes(6));

        try {
            $plan = $this->plan($zip, $file->getClientName());

            if (is_dir(APPPATH . 'Views/themes/' . $plan['name'])) {
                throw new RuntimeException('Tema "' . $plan['name'] . '" sudah terpasang. Hapus dulu bila ingin menggantinya.');
            }

            $this->extract($zip, $plan['entries'], $staging);
            $this->validate($staging, $plan['name']);
            $this->commit($staging, $plan['name']);
        } finally {
            $zip->close();
            $this->removeDir($staging);
        }

        return $plan['name'];
    }

    /**
     * Remove an installed theme (views + public assets).
     *
     * @throws RuntimeException with a message safe to show to the admin.
     */
    public function delete(string $name): void
    {
        $this->assertSlug($name);

        if ($name === self::FALLBACK) {
            throw new RuntimeException('Tema bawaan "' . self::FALLBACK . '" tidak dapat dihapus karena menjadi fallback tampilan.');
        }

        $views = APPPATH . 'Views/themes/' . $name;

        if (!is_dir($views)) {
            throw new RuntimeException('Tema "' . $name . '" tidak ditemukan.');
        }

        $this->removeDir($views);
        $this->removeDir(FCPATH . 'themes/' . $name);
    }

    public static function maxUncompressedLabel(): string
    {
        return number_format(self::MAX_UNCOMPRESSED_BYTES / 1048576, 0, ',', '.') . ' MB';
    }

    public static function maxSizeLabel(): string
    {
        return number_format(self::MAX_BYTES / 1048576, 0, ',', '.') . ' MB';
    }

    /**
     * Read the archive listing, reject unsafe or off-format entries, and decide
     * the theme name and the relative path of every file to extract.
     *
     * @return array{name: string, entries: array<int, string>}
     */
    private function plan(ZipArchive $zip, string $clientName): array
    {
        $raw = [];
        $total = 0;   // uncompressed bytes
        $packed = 0;  // compressed bytes

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $path = str_replace('\\', '/', (string) $zip->getNameIndex($i));

            if ($path === '' || str_ends_with($path, '/')) {
                continue; // directory entry
            }

            if (str_starts_with($path, '/') || str_contains($path, "\0")
                || preg_match('#(^|/)\.\.(/|$)#', $path) === 1) {
                throw new RuntimeException('Arsip berisi path tidak aman ("' . $path . '").');
            }

            if ($this->isSymlink($zip, $i)) {
                throw new RuntimeException('Arsip berisi symlink, tidak diizinkan.');
            }

            $raw[$i] = $path;
            $stat   = $zip->statIndex($i);
            $total += $stat['size'];
            $packed += $stat['comp_size'];

            if (count($raw) > self::MAX_ENTRIES) {
                throw new RuntimeException('Paket berisi lebih dari ' . self::MAX_ENTRIES . ' berkas.');
            }
            if ($total > self::MAX_UNCOMPRESSED_BYTES) {
                throw new RuntimeException('Isi paket melebihi ' . self::maxUncompressedLabel() . ' setelah diekstrak.');
            }
        }

        if ($raw === []) {
            throw new RuntimeException('Arsip kosong.');
        }

        if ($packed > 0 && $total > 1024 * 1024 && $total / $packed > self::MAX_RATIO) {
            throw new RuntimeException('Paket mengembang ' . (int) round($total / $packed) . 'x saat diekstrak — ditolak (batas ' . self::MAX_RATIO . 'x).');
        }

        $wrapper = $this->wrapper($raw);

        $entries = [];
        foreach ($raw as $i => $path) {
            $rel = $wrapper === null ? $path : substr($path, strlen($wrapper) + 1);
            if ($rel === '' || ($rel !== 'views' && !str_starts_with($rel, 'views/')
                && $rel !== 'public' && !str_starts_with($rel, 'public/'))) {
                throw new RuntimeException('Struktur paket tidak dikenali: "' . $path . '". Paket tema harus berisi folder views/ (dan opsional public/).');
            }
            $entries[$i] = $rel;
        }

        $name = $wrapper ?? pathinfo($clientName, PATHINFO_FILENAME);
        $name = strtolower(trim($name));
        $this->assertSlug($name);

        return ['name' => $name, 'entries' => $entries];
    }

    /**
     * Detect a single top-level folder wrapping the whole archive.
     *
     * @param array<int, string> $paths
     */
    private function wrapper(array $paths): ?string
    {
        $first = null;
        $single = true;

        foreach ($paths as $path) {
            $segments = explode('/', $path);
            $top = count($segments) > 1 ? $segments[0] : null;

            if ($top === null) {
                return null; // a file sits at the archive root — no wrapper
            }
            if ($first === null) {
                $first = $top;
            } elseif ($first !== $top) {
                $single = false;
                break;
            }
        }

        if (!$single || $first === null) {
            return null;
        }

        // A wrapper named "views" or "public" is the package layout itself.
        return in_array($first, ['views', 'public'], true) ? null : $first;
    }

    /**
     * Extract the planned entries below the staging directory.
     *
     * @param array<int, string> $entries
     */
    private function extract(ZipArchive $zip, array $entries, string $staging): void
    {
        foreach ($entries as $i => $rel) {
            $target = $staging . '/' . $rel;

            if (str_starts_with($rel, 'public/')) {
                $ext = strtolower(pathinfo($rel, PATHINFO_EXTENSION));
                if (in_array($ext, self::PUBLIC_DENIED_EXT, true)) {
                    throw new RuntimeException('Aset tema di folder public/ tidak boleh berisi berkas PHP ("' . $rel . '").');
                }
            }

            $content = $zip->getFromIndex($i);

            if ($content === false) {
                throw new RuntimeException('Gagal membaca "' . $rel . '" dari arsip.');
            }

            $dir = dirname($target);
            if (!is_dir($dir) && !mkdir($dir, 0775, true) && !is_dir($dir)) {
                throw new RuntimeException('Gagal membuat folder sementara.');
            }

            if (file_put_contents($target, $content) === false) {
                throw new RuntimeException('Gagal menulis "' . $rel . '" ke folder sementara.');
            }
        }
    }

    /**
     * A package is only a theme if it carries metadata and at least one view.
     */
    private function validate(string $staging, string $name): void
    {
        $views = $staging . '/views';
        $metaFile = $views . '/theme.json';

        if (!is_file($metaFile)) {
            throw new RuntimeException('Paket tema harus memiliki views/theme.json.');
        }

        $meta = json_decode((string) file_get_contents($metaFile), true);
        if (!is_array($meta) || trim((string) ($meta['title'] ?? '')) === '') {
            throw new RuntimeException('views/theme.json tidak valid: wajib berisi minimal "title".');
        }

        $hasView = glob($views . '/{*,*/*,*/*/*}.php', GLOB_BRACE) ?: [];

        if ($hasView === []) {
            throw new RuntimeException('Paket tema tidak berisi satu pun berkas view (.php) di views/.');
        }
    }

    /**
     * Move the staged package into place, rolling back when the second move fails.
     */
    private function commit(string $staging, string $name): void
    {
        $viewsTarget = APPPATH . 'Views/themes/' . $name;
        $publicTarget = FCPATH . 'themes/' . $name;

        if (!@rename($staging . '/views', $viewsTarget)) {
            throw new RuntimeException('Gagal memasang tema ke app/Views/themes/. Periksa izin tulis folder tersebut.');
        }

        if (is_dir($staging . '/public') && !@rename($staging . '/public', $publicTarget)) {
            $this->removeDir($viewsTarget);
            throw new RuntimeException('Gagal menyalin aset ke public/themes/. Periksa izin tulis folder tersebut.');
        }
    }

    private function assertSlug(string $name): void
    {
        if (preg_match('/^[a-z0-9][a-z0-9_-]{1,39}$/', $name) !== 1) {
            throw new RuntimeException('Nama tema "' . $name . '" tidak valid. Gunakan huruf kecil, angka, tanda hubung, atau garis bawah (2–40 karakter).');
        }
    }

    private function isSymlink(ZipArchive $zip, int $index): bool
    {
        $attributes = 0;
        $opsys = 0;

        if (!$zip->getExternalAttributesIndex($index, $opsys, $attributes)) {
            return false;
        }

        return (($attributes >> 16) & 0xF000) === 0xA000;
    }

    /**
     * Recursively delete a directory; symlinks are unlinked, never followed.
     */
    private function removeDir(string $dir): void
    {
        if (!is_dir($dir) || is_link($dir)) {
            return;
        }

        $iterator = new RecursiveIteratorIterator(
            new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS),
            RecursiveIteratorIterator::CHILD_FIRST,
        );

        foreach ($iterator as $item) {
            if ($item->isLink() || $item->isFile()) {
                @unlink($item->getPathname());
            } elseif ($item->isDir()) {
                @rmdir($item->getPathname());
            }
        }

        @rmdir($dir);
    }
}
