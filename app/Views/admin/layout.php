<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $title ?? 'Admin' ?> - CMS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.2/dist/js/tabler-theme.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.2/dist/css/tabler.min.css" rel="stylesheet" integrity="sha384-+TS7OjqSlhcgzIIcweirDqFhRQGHKsiqpF30Bfmn7jOGD9YCklOK6/4sJVMvs0TS" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.57.0/dist/tabler-icons.min.css" rel="stylesheet" integrity="sha384-uKzxHpRKDh4FRm1nORNNGd+L9RGvk2SWCLijjOGgWfKZtoUFUqWcP1zpiQ0l6ss9" crossorigin="anonymous">
    <!-- Font Awesome dipertahankan: nilai ikon di DB (menu, program, ekskul) masih storing "fas fa-*" -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.snow.css" rel="stylesheet">
    <style>
        /* Tabler hanya men-styling <svg> di nav-link-icon; webfont <i class="ti"> perlu ukuran eksplisit */
        .nav-link-icon .ti {
            font-size: 1.25rem;
            line-height: 1;
        }
        /* Skip-link: tersembunyi di luar layar sampai receive focus */
        .skip-link {
            transition: transform .15s ease-in-out;
        }
        .skip-link:not(:focus) {
            transform: translateY(-100%);
        }
        .table-crud thead th {
            font-weight: 600;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            color: var(--tblr-secondary);
            border-bottom: 2px solid var(--tblr-border-color);
            padding: 0.75rem 1rem;
            background: transparent;
        }
        .table-crud tbody td {
            padding: 0.75rem 1rem;
            vertical-align: middle;
            border-bottom: 1px solid var(--tblr-border-color);
        }
        .table-crud tbody tr:hover {
            background-color: rgba(var(--tblr-primary-rgb), 0.03);
        }
        .table-crud tbody tr:last-child td {
            border-bottom: none;
        }
        .news-pagination {
            display:flex;
            gap:4px;
        }
        .np-btn {
            display:inline-flex;
            align-items:center;
            justify-content:center;
            min-width:36px;
            height:36px;
            padding:0 8px;
            border-radius:var(--tblr-border-radius);
            border:1px solid var(--tblr-border-color);
            font-size:0.85rem;
            color:var(--tblr-body-color);
            background:var(--tblr-body-bg);
            text-decoration:none;
            transition:all .15s;
        }
        .np-btn:hover {
            border-color:var(--tblr-primary);
            color:var(--tblr-primary);
        }
        .np-btn.active {
            background:var(--tblr-primary);
            border-color:var(--tblr-primary);
            color:#fff;
        }
    </style>
</head>
<body class="small">
    <?php
    $uri = service('uri');
    $activeBase = $uri->getSegment(1) . '/' . $uri->getSegment(2);
    $user = session()->get('user') ?? [];
    $userName = $user['fullName'] ?? $user['username'] ?? 'Admin';
    $userRole = $user['role'] ?? '';
    $isSuperadmin = $userRole === 'superadmin';
    $userInitial = mb_strtoupper(mb_substr($userName !== '' ? $userName : 'A', 0, 1));

    $isActiveNav = function (string $path) use ($activeBase): bool {
        if ($activeBase === 'admin/dashboard' || rtrim($activeBase, '/') === 'admin') {
            return $path === 'admin/dashboard';
        }
        return $activeBase === $path;
    };

    // ['path', 'label', 'icon', role?] — '-' = judul grup; path '' = tautan eksternal
    $navItems = [
        ['admin/dashboard', 'Dashboard', 'gauge'],
        ['-', 'Konten'],
        ['admin/news', 'Berita', 'news'],
        ['admin/teachers', 'Guru', 'chalkboard-teacher'],
        ['admin/programs', 'Program', 'book'],
        ['admin/extracurriculars', 'Ekskul', 'ball-football'],
        ['admin/achievements', 'Prestasi', 'trophy'],
        ['admin/testimonials', 'Testimoni', 'quote'],
        ['admin/events', 'Agenda', 'calendar-event'],
        ['admin/gallery', 'Galeri', 'photo'],
        ['admin/faq', 'FAQ', 'help-circle'],
        ['admin/downloads', 'Download', 'download'],
        ['admin/pages', 'Halaman', 'file-text'],
        ['-', 'Layanan'],
        ['admin/messages', 'Pesan', 'mail'],
        ['admin/comments', 'Komentar', 'messages'],
        ['-', 'Sistem'],
        ['admin/uploads', 'Upload', 'cloud-upload'],
        ['admin/users', 'Pengguna', 'users', 'superadmin'],
        ['admin/themes', 'Tema', 'palette', 'superadmin'],
        ['admin/settings', 'Pengaturan', 'settings'],
        ['-', 'Navigasi'],
        ['admin/menus', 'Menu', 'menu-2'],
        ['', 'Lihat Situs', 'external-link'],
    ];
    ?>
    <div class="page">
        <a href="#content" class="skip-link">Lewati ke konten</a>
        <aside class="navbar navbar-vertical navbar-expand-lg" aria-label="Navigasi admin">
            <div class="container-fluid">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#sidebar-menu" aria-controls="sidebar-menu" aria-expanded="false" aria-label="Buka navigasi">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="navbar-brand">
                    <a href="/admin/dashboard" class="d-flex align-items-center gap-2 text-truncate" style="min-width:0">
                        <i class="ti ti-school flex-shrink-0" aria-hidden="true"></i>
                        <span class="text-truncate"><?= esc($site_name ?? 'Sekolahku') ?></span>
                    </a>
                    <button type="button" class="btn btn-action btn-sm ms-auto" data-bs-toggle="sidebar-folded" aria-pressed="false" title="Lipat sidebar" aria-label="Lipat sidebar">
                        <i class="ti ti-pin" aria-hidden="true"></i>
                    </button>
                </div>
                <nav class="collapse navbar-collapse" id="sidebar-menu">
                    <ul class="navbar-nav pt-lg-3">
                        <?php foreach ($navItems as $item): ?>
                            <?php if ($item[0] === '-'): ?>
                                <li class="nav-section-title"><?= $item[1] ?></li>
                            <?php elseif ($item[0] === ''): ?>
                                <li class="nav-item">
                                    <a class="nav-link" href="<?= base_url('/') ?>" target="_blank" rel="noopener">
                                        <span class="nav-link-icon"><i class="ti ti-<?= $item[2] ?>" aria-hidden="true"></i></span>
                                        <span class="nav-link-title"><?= $item[1] ?></span>
                                    </a>
                                </li>
                            <?php else: ?>
                                <?php $role = $item[3] ?? null; ?>
                                <?php if ($role === 'superadmin' && !$isSuperadmin) continue; ?>
                                <li class="nav-item">
                                    <a class="nav-link <?= $isActiveNav($item[0]) ? 'active' : '' ?>" href="/<?= $item[0] ?>" <?= $isActiveNav($item[0]) ? 'aria-current="page"' : '' ?>>
                                        <span class="nav-link-icon"><i class="ti ti-<?= $item[2] ?>" aria-hidden="true"></i></span>
                                        <span class="nav-link-title"><?= $item[1] ?></span>
                                    </a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </ul>
                </nav>
                <div class="navbar-footer">
                    <ul class="navbar-nav">
                        <li class="nav-item dropup">
                            <a href="#" class="nav-link d-flex align-items-center gap-2" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Menu pengguna">
                                <span class="avatar avatar-sm flex-shrink-0" aria-hidden="true"><?= $userInitial ?></span>
                                <span class="nav-link-title" style="min-width:0">
                                    <span class="text-truncate d-block"><?= esc($userName) ?></span>
                                    <?php if ($userRole !== ''): ?>
                                        <span class="small text-secondary d-block"><?= esc(ucfirst($userRole)) ?></span>
                                    <?php endif; ?>
                                </span>
                            </a>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="/admin/profile"><i class="ti ti-user me-2" aria-hidden="true"></i>Profil Saya</a>
                                <a class="dropdown-item" href="<?= base_url('/') ?>" target="_blank" rel="noopener"><i class="ti ti-external-link me-2" aria-hidden="true"></i>Lihat Situs</a>
                                <div class="dropdown-divider"></div>
                                <form action="/logout" method="post"><?= csrf_field() ?>
                                    <button type="submit" class="dropdown-item"><i class="ti ti-logout me-2" aria-hidden="true"></i>Logout</button>
                                </form>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </aside>
        <div class="page-wrapper">
            <main id="content" class="d-flex flex-column flex-fill bg-body-tertiary">
                <div class="page-body">
                    <div class="container-fluid p-4">
                        <?php if (session()->getFlashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert"><i class="ti ti-circle-check me-1" aria-hidden="true"></i><?= esc(session()->getFlashdata('success')) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
                        <?php endif; ?>
                        <?php if (session()->getFlashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert"><i class="ti ti-alert-circle me-1" aria-hidden="true"></i><?= esc(session()->getFlashdata('error')) ?><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
                        <?php endif; ?>
                        <?= $this->renderSection('content') ?>
                    </div>
                </div>
            </main>
            <footer class="footer d-print-none">
                <div class="container-fluid px-4 d-flex flex-wrap justify-content-between gap-2 small text-secondary">
                    <span>&copy; <?= date('Y') ?> CMS Sekolahku <?= APP_VERSION ?>. All rights reserved.</span>
                    <span>CMS by <a href="https://sekolahku.web.id" target="_blank" class="text-decoration-none fw-medium link-primary">sekolahku.web.id</a></span>
                </div>
            </footer>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.2/dist/js/tabler.min.js" integrity="sha384-QiYZ8+jNbrCKKnkZUbs2z99Gu4lSrflNgYo3PvG1naxQR3XwWFubqmwMyAnGmaVk" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/quill@2.0.3/dist/quill.js"></script>
    <script>
    // Sinkronkan token CSRF ke seluruh halaman setelah aksi AJAX memutar token.
    // CSRF cookie memakai $regenerate = true, jadi setiap POST sukses menghasilkan
    // token baru. Tanpa ini, form yang di-render server (mis. tombol Hapus per-baris
    // dan form logout) tetap membawa token lama dan gagal 403.
    window.syncCsrf = function (hash) {
        if (!hash) return;
        document.querySelectorAll('meta[name="csrf-token"]').forEach(function (el) {
            el.setAttribute('content', hash);
        });
        document.querySelectorAll('input[name="csrf_test_name"]').forEach(function (el) {
            el.value = hash;
        });
    };
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>