<?php

namespace App\Controllers\Admin;

use App\Libraries\ThemeInstaller;
use CodeIgniter\HTTP\Files\UploadedFile;
use CodeIgniter\HTTP\RedirectResponse;
use RuntimeException;

/**
 * Theme manager: lists installed themes and installs/removes theme packages.
 *
 * Restricted to superadmin because a theme ships PHP views — installing one
 * means running third-party code on the site.
 */
class Themes extends BaseController
{
    /**
     * @param \CodeIgniter\HTTP\RequestInterface  $request
     * @param \CodeIgniter\HTTP\ResponseInterface $response
     * @param \Psr\Log\LoggerInterface            $logger
     */
    public function initController($request, $response, $logger): void
    {
        parent::initController($request, $response, $logger);

        if (($this->data['user']['role'] ?? '') !== 'superadmin') {
            redirect()->to('/admin/dashboard')->with('error', 'Akses ditolak. Hanya superadmin.')->send();
            exit;
        }
    }

    /**
     * Theme list with the install form and per-theme delete buttons.
     */
    public function index(): string
    {
        helper('theme');

        $this->data['title'] = 'Tema';
        $this->data['themes'] = theme_list();
        $this->data['active'] = active_theme();
        $this->data['fallback'] = ThemeInstaller::FALLBACK;
        $this->data['maxSize'] = ThemeInstaller::maxSizeLabel();
        $this->data['maxExtracted'] = ThemeInstaller::maxUncompressedLabel();
        $this->data['uploadLimit'] = ini_get('upload_max_filesize') ?: '-';
        $this->data['postLimit'] = ini_get('post_max_size') ?: '-';

        return view('admin/themes/index', $this->data);
    }

    /**
     * Install a theme from an uploaded .zip package.
     */
    public function install(): RedirectResponse
    {
        $file = $this->request->getFile('theme_zip');

        if (!$file instanceof UploadedFile) {
            return redirect()->to('/admin/themes')->with('error', 'Pilih berkas .zip tema terlebih dahulu.');
        }

        try {
            $name = (new ThemeInstaller())->install($file);
        } catch (RuntimeException $e) {
            return redirect()->to('/admin/themes')->with('error', $e->getMessage());
        }

        log_message('info', 'Tema {theme} dipasang oleh {user}.', [
            'theme' => $name,
            'user' => session()->get('username'),
        ]);

        return redirect()->to('/admin/themes')
            ->with('success', 'Tema "' . $name . '" berhasil dipasang. Aktifkan di Pengaturan → Tema Tampilan.');
    }

    /**
     * Remove an installed theme (views + public assets).
     */
    public function delete(): RedirectResponse
    {
        helper('theme');

        $name = (string) $this->request->getPost('name');

        if ($name === active_theme()) {
            return redirect()->to('/admin/themes')
                ->with('error', 'Tema yang sedang aktif tidak dapat dihapus. Pilih tema lain dulu di Pengaturan.');
        }

        try {
            (new ThemeInstaller())->delete($name);
        } catch (RuntimeException $e) {
            return redirect()->to('/admin/themes')->with('error', $e->getMessage());
        }

        // Theme views/assets may be cached per theme.
        try {
            cache()->clean();
        } catch (\Throwable) {
            // ignore cache backend failures
        }

        log_message('info', 'Tema {theme} dihapus oleh {user}.', [
            'theme' => $name,
            'user' => session()->get('username'),
        ]);

        return redirect()->to('/admin/themes')->with('success', 'Tema "' . $name . '" dihapus.');
    }
}
