<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h4 class="mb-1">Tema</h4>
        <p class="text-body-tertiary small mb-0">Pasang tema baru dari paket .zip atau hapus tema yang tidak dipakai</p>
    </div>
    <button class="btn btn-primary rounded-pill px-4" type="button" data-bs-toggle="collapse" data-bs-target="#installTheme" aria-expanded="false" aria-controls="installTheme">
        <i class="ti ti-plus me-1"></i>Install Tema
    </button>
</div>

<div class="collapse mb-4" id="installTheme">
    <div class="card shadow-sm border-0 rounded-3">
        <div class="card-body">
            <form action="/admin/themes/install" method="post" enctype="multipart/form-data" class="row g-3 align-items-end">
                <?= csrf_field() ?>
                <div class="col-md-7">
                    <label for="themeZip" class="form-label small fw-semibold">Berkas tema (.zip)</label>
                    <input class="form-control" type="file" id="themeZip" name="theme_zip" accept=".zip,application/zip" required>
                    <div class="form-text small">
                        Maksimal <?= esc($maxSize) ?>, maksimal <?= esc($maxExtracted) ?> setelah diekstrak; batas server
                        <code>upload_max_filesize</code> <?= esc($uploadLimit) ?>, <code>post_max_size</code> <?= esc($postLimit) ?>.
                    </div>
                </div>
                <div class="col-md-5 d-flex gap-2">
                    <button type="submit" class="btn btn-primary rounded-pill px-4"><i class="ti ti-upload me-1"></i>Pasang</button>
                    <button type="button" class="btn btn-outline-secondary rounded-pill" data-bs-toggle="collapse" data-bs-target="#installTheme">Batal</button>
                </div>
            </form>

            <hr class="my-3">

            <p class="small text-body-tertiary mb-2">Struktur paket — folder <code>views/</code> berisi view + <code>theme.json</code>, folder <code>public/</code> berisi CSS/gambar/JS (opsional):</p>
            <pre class="bg-body-tertiary rounded p-3 small mb-2"><code>tema-baru/
├── views/
│   ├── theme.json      {"title": "...", "version": "1.0.0"}
│   ├── layouts/header.php
│   └── pages/home.php
└── public/
    ├── css/style.css
    └── img/hero.png</code></pre>
            <p class="small text-body-tertiary mb-0">
                Dari folder tema: <code>zip -r tema-baru.zip views public</code>.
                Nama tema diambil dari nama folder pembungkus (atau nama berkas zip). View yang tidak ada otomatis memakai tema
                <code><?= esc($fallback) ?></code>.
            </p>
        </div>
    </div>
</div>

<div class="row g-3">
    <?php if ($themes === []): ?>
        <div class="col-12">
            <div class="alert alert-warning mb-0">Tidak ada tema ditemukan di <code>app/Views/themes/</code>.</div>
        </div>
    <?php endif; ?>

    <?php foreach ($themes as $t): ?>
        <?php $isActive = $t['name'] === $active; $isFallback = $t['name'] === $fallback; ?>
        <div class="col-md-4">
            <div class="card shadow-sm border-0 rounded-3 h-100">
                <?php if ($t['screenshot'] !== ''): ?>
                    <img src="<?= esc($t['screenshot'], 'attr') ?>" class="card-img-top" alt="Pratinjau tema <?= esc($t['title'], 'attr') ?>" loading="lazy">
                <?php else: ?>
                    <div class="card-img-top d-flex align-items-center justify-content-center bg-body-tertiary" style="height:120px">
                        <i class="ti ti-photo fa-2x text-body-tertiary" aria-hidden="true"></i>
                    </div>
                <?php endif; ?>
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-semibold"><?= esc($t['title']) ?></div>
                            <div class="small text-body-tertiary">
                                <code><?= esc($t['name']) ?></code>
                                <?php if ($t['version'] !== ''): ?> · v<?= esc($t['version']) ?><?php endif; ?>
                            </div>
                        </div>
                        <div class="text-nowrap">
                            <?php if ($isActive): ?><span class="badge text-bg-success">Aktif</span><?php endif; ?>
                            <?php if ($isFallback): ?><span class="badge text-bg-light border">Bawaan</span><?php endif; ?>
                        </div>
                    </div>
                    <?php if ($t['description'] !== ''): ?>
                        <p class="small text-body-tertiary mt-2 mb-0"><?= esc($t['description']) ?></p>
                    <?php endif; ?>
                </div>
                <div class="card-footer bg-transparent border-top-0 pb-3">
                    <?php if ($isActive): ?>
                        <span class="small text-body-tertiary">Sedang dipakai — ubah di Pengaturan.</span>
                    <?php elseif ($isFallback): ?>
                        <span class="small text-body-tertiary">Tema fallback tidak dapat dihapus.</span>
                    <?php else: ?>
                        <form action="/admin/themes/delete" method="post" onsubmit="return confirm('Hapus tema <?= esc($t['name'], 'js') ?>? Berkas view dan asetnya akan dihapus permanen.');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="name" value="<?= esc($t['name'], 'attr') ?>">
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill"><i class="ti ti-trash me-1"></i>Hapus</button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>
<?= $this->endSection() ?>
