<?= $this->include(theme_view('layouts/header')) ?>
<main id="konten">

<section class="pagehero">
  <div class="wrap">
    <div class="crumbs"><a href="<?= base_url('/') ?>">Beranda</a><i>/</i><span>Testimoni</span></div>
    <h1>Kata mereka yang <em>pernah di sini.</em></h1>
    <p class="lead">Cerita alumni, orang tua, dan siswa tentang <?= esc($site_name) ?>.</p>
  </div>
</section>

<section class="sec">
  <div class="wrap">
    <?php if (!empty($testimonials)): ?>
    <div class="quote-grid rv">
      <?php foreach ($testimonials as $t): $tn = trim((string)($t['name'] ?? '?')); $ti = mb_strtoupper(mb_substr($tn, 0, 1, 'UTF-8')); $tp = !empty($t['photo']) ? $t['photo'] : ''; ?>
      <figure class="quote">
        <span class="q-mark" aria-hidden="true">“</span>
        <blockquote><?= esc($t['quote'] ?? '') ?></blockquote>
        <figcaption><?php if ($tp): ?><img class="q-ava" src="<?= esc($tp) ?>" alt="" loading="lazy"><?php else: ?><span class="q-ava q-ava-ph" aria-hidden="true"><?= esc($ti) ?></span><?php endif; ?><span><strong><?= esc($tn) ?></strong><em><?= esc($t['role'] ?? 'Testimoni') ?></em></span></figcaption>
      </figure>
      <?php endforeach; ?>
    </div>
    <?php else: ?>
    <p style="color:var(--muted)">Belum ada testimoni. Tambahkan melalui Admin → Testimonials.</p>
    <?php endif; ?>
    <div class="cta-mini rv">
      <div><h2>Jadilah cerita <em>berikutnya.</em></h2><p>Pendaftaran peserta didik baru telah dibuka.</p></div>
      <a class="btn btn-gold" href="<?= base_url('#spmb') ?>">Daftar SPMB <svg><use href="#i-arrow"/></svg></a>
    </div>
  </div>
</section>

</main>
<?= $this->include(theme_view('layouts/footer')) ?>