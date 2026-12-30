<!DOCTYPE html>
<html lang="id" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Panel Admin <?= esc($settings['site_name'] ?? 'Sekolah') ?></title>
    <meta name="description" content="Halaman masuk panel administrator <?= esc($settings['site_name'] ?? '') ?>">
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.2/dist/js/tabler-theme.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.2/dist/css/tabler.min.css" rel="stylesheet" integrity="sha384-+TS7OjqSlhcgzIIcweirDqFhRQGHKsiqpF30Bfmn7jOGD9YCklOK6/4sJVMvs0TS" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@3.57.0/dist/tabler-icons.min.css" rel="stylesheet" integrity="sha384-uKzxHpRKDh4FRm1nORNNGd+L9RGvk2SWCLijjOGgWfKZtoUFUqWcP1zpiQ0l6ss9" crossorigin="anonymous">
</head>
<body>
    <?php
    $__phone = trim((string) ($settings['contact_phone'] ?? ''));
    $__email = trim((string) ($settings['contact_email'] ?? ''));
    $__addr  = trim((string) ($settings['contact_address'] ?? ''));
    $__socials = [];
    foreach (['social_facebook' => ['Facebook', 'ti ti-brand-facebook'], 'social_instagram' => ['Instagram', 'ti ti-brand-instagram'], 'social_youtube' => ['YouTube', 'ti ti-brand-youtube'], 'social_tiktok' => ['TikTok', 'ti ti-brand-tiktok']] as $__sk => $__meta) {
        $__su = trim((string) ($settings[$__sk] ?? ''));
        if ($__su !== '' && $__su !== '#') $__socials[$__sk] = [$__su, $__meta[0], $__meta[1]];
    }
    ?>
    <div class="page page-center">
        <div class="container container-tight py-4">
            <div class="text-center mb-4">
                <div class="text-uppercase small fw-semibold text-secondary" style="letter-spacing:.12em">Panel Administrator</div>
                <div class="d-flex align-items-center justify-content-center gap-2 mt-2">
                    <i class="ti ti-school" style="font-size:2rem" aria-hidden="true"></i>
                    <span class="h3 mb-0"><?= esc($settings['site_name'] ?? 'Sekolah') ?></span>
                </div>
                <?php if (($settings['site_tagline'] ?? '') !== ''): ?>
                    <p class="text-secondary mt-1 mb-2"><?= esc($settings['site_tagline']) ?></p>
                <?php endif; ?>
                <p class="text-secondary small mb-0">Akreditasi <?= esc(($settings['accreditation'] ?? '') !== '' ? $settings['accreditation'] : '—') ?> · Kurikulum Merdeka · Akses khusus petugas</p>
            </div>

            <div class="card card-md">
                <div class="card-body p-4">
                    <h1 class="h4 text-center mb-1">Selamat datang kembali.</h1>
                    <p class="text-center text-secondary small mb-4">Masuk untuk mengelola konten website sekolah.</p>

                    <?php $loginError = session()->getFlashdata('error'); $loginErrors = session()->getFlashdata('errors'); ?>
                    <?php if ($loginError || $loginErrors): ?>
                        <div class="alert alert-danger" role="alert">
                            <?php if ($loginError): ?><?= esc($loginError) ?><?php endif; ?>
                            <?php if ($loginErrors): ?>
                                <ul class="mb-0<?php echo $loginError ? ' mt-2' : ''; ?>"><?php foreach ((array) $loginErrors as $e): ?><li><?= esc($e) ?></li><?php endforeach; ?></ul>
                            <?php endif; ?>
                        </div>
                    <?php endif; ?>

                    <form action="/login/attempt" method="post" novalidate>
                        <?= csrf_field() ?>
                        <div class="mb-3">
                            <label class="form-label" for="username">Username</label>
                            <input type="text" class="form-control" name="username" id="username" placeholder="Nama pengguna Anda" required autofocus autocomplete="username" value="<?= esc(old('username')) ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label" for="password">Kata sandi</label>
                            <div class="input-group">
                                <input type="password" class="form-control" name="password" id="password" placeholder="••••••••" required autocomplete="current-password">
                                <button type="button" class="btn text-secondary" id="togglePassword" aria-label="Tampilkan kata sandi" aria-pressed="false" tabindex="-1">
                                    <i class="ti ti-eye" aria-hidden="true"></i>
                                </button>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">
                            Masuk <i class="ti ti-arrow-right ms-1" aria-hidden="true"></i>
                        </button>
                    </form>

                    <div class="d-flex justify-content-between flex-wrap gap-2 mt-4 pt-3 border-top small text-secondary">
                        <span>&copy; <?= date('Y') ?> <?= esc($settings['site_name'] ?? '') ?></span>
                        <a href="<?= base_url('/') ?>" class="text-decoration-none">&larr; Kembali ke situs</a>
                    </div>
                </div>
            </div>

            <?php if ($__phone !== '' || $__email !== '' || $__addr !== '' || !empty($__socials)): ?>
            <div class="text-center mt-4 small text-secondary">
                <?php if ($__addr !== ''): ?>
                    <div><i class="ti ti-map-pin me-1" aria-hidden="true"></i><?= esc($__addr) ?></div>
                <?php endif; ?>
                <?php if ($__phone !== '' || $__email !== ''): ?>
                    <div class="d-flex justify-content-center flex-wrap gap-3 mt-1">
                        <?php if ($__phone !== ''): ?>
                            <a href="tel:<?= esc(preg_replace('/[^+\d]/', '', $__phone)) ?>" class="text-secondary text-decoration-none"><i class="ti ti-phone me-1" aria-hidden="true"></i><?= esc($__phone) ?></a>
                        <?php endif; ?>
                        <?php if ($__email !== ''): ?>
                            <a href="mailto:<?= esc($__email) ?>" class="text-secondary text-decoration-none"><i class="ti ti-mail me-1" aria-hidden="true"></i><?= esc($__email) ?></a>
                        <?php endif; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($__socials)): ?>
                    <div class="d-flex justify-content-center gap-3 mt-2 fs-5">
                        <?php foreach ($__socials as $__s): ?>
                            <a href="<?= esc($__s[0]) ?>" target="_blank" rel="noopener" class="text-secondary" aria-label="<?= esc($__s[1]) ?>" title="<?= esc($__s[1]) ?>"><i class="<?= esc($__s[2]) ?>" aria-hidden="true"></i></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
            <?php endif; ?>

            <p class="text-center text-secondary small mt-3 mb-0">CMS Sekolahku · <?= esc(defined('APP_VERSION') ? APP_VERSION : '') ?> · Dikembangkan oleh <a href="https://sekolahku.web.id/" target="_blank" rel="noopener" class="text-secondary">sekolahku.web.id</a></p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.8.2/dist/js/tabler.min.js" integrity="sha384-QiYZ8+jNbrCKKnkZUbs2z99Gu4lSrflNgYo3PvG1naxQR3XwWFubqmwMyAnGmaVk" crossorigin="anonymous"></script>
    <script>
    (function() {
        var btn = document.getElementById('togglePassword');
        var input = document.getElementById('password');
        if (!btn || !input) return;
        btn.addEventListener('click', function() {
            var show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-pressed', show ? 'true' : 'false');
            btn.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            var icon = btn.querySelector('i');
            if (icon) icon.className = show ? 'ti ti-eye-off' : 'ti ti-eye';
            input.focus();
        });
    })();
    </script>
</body>
</html>