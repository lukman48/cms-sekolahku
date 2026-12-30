<?= $this->include(theme_view('layouts/header')) ?>
<?php
$heroStats  = is_array($hero_stats ?? null) ? $hero_stats : [];
$counterItems = is_array($counter_stats ?? null) ? $counter_stats : [];
if (empty($counterItems)) {
    $counterItems = [
        ['number' => '120', 'suffix' => '+', 'label' => 'Siswa aktif'],
        ['number' => '24',  'suffix' => '+', 'label' => 'Pendidik & tendik'],
        ['number' => '40',  'suffix' => '+', 'label' => 'Prestasi'],
        ['number' => '15',  'suffix' => '+', 'label' => 'Program & ekstrakurikuler'],
    ];
}
$principalData = is_array($principal ?? null) ? $principal : [];
$aboutData     = is_array($about ?? null) ? $about : [];
function u_img($v, $fallback = '') {
    if (empty($v)) return $fallback;
    if (preg_match('#^https?://#', $v) || str_starts_with($v, '/') || str_starts_with($v, 'data:')) return $v;
    return base_url(ltrim($v, '/'));
}
$previewPrograms = array_slice($programs ?? [], 0, 6);
$previewEvents   = array_slice($events ?? [], 0, 4);
$previewNews     = array_slice($news ?? [], 0, 4);
$previewTeachers = array_slice($teachers ?? [], 0, 4);
$previewGalleries = array_slice($galleries ?? [], 0, 8);
$quote = ($testimonials ?? [])[0] ?? null;
$highlights = $aboutData['highlights'] ?? [];
$previewHighlights = array_slice(is_array($highlights) ? $highlights : [], 0, 6);
$spmbSteps = (!empty($spmb_steps) && is_array($spmb_steps)) ? array_values($spmb_steps) : default_spmb_steps();
$__badge = 'Visual section builder';
?>
<main id="konten">

<section class="hero tk-hero tk-hero-split" id="beranda">
  <div class="wrap tk-hero-grid">
    <div class="tk-hero-copy">
      <span class="tk-kicker"><?= esc($hero_badge ?: ($site_tagline ?: $__badge)) ?></span>
      <h1><?= ($hero_title ?? '') !== '' ? esc($hero_title) : 'Belajar tumbuh,<br><em>berkarakter.</em>' ?></h1>
      <p class="tk-lead"><?= esc($hero_subtitle ?: 'Profil, program, prestasi, dan layanan ' . $site_name) ?></p>
      <div class="tk-cta">
        <a class="btn btn-navy" href="<?= base_url('#spmb') ?>"><?= esc($hero_btn_primary_text ?: 'Daftar SPMB') ?> <svg><use href="#i-arrow"/></svg></a>
        <a class="btn btn-ghost" href="<?= base_url('profile') ?>"><?= esc($hero_btn_secondary_text ?: 'Jelajahi Sekolah') ?></a>
      </div>
      <?php if (!empty($aboutData['accreditation'])): ?>
      <span class="tk-accred">Akreditasi <?= esc($aboutData['accreditation']) ?></span>
      <?php endif; ?>
    </div>
    <aside class="tk-hero-side">
      <?php $__img = u_img($aboutData['image'] ?? '', ''); ?>
      <?php if ($__img): ?>
      <figure class="tk-frame"><img src="<?= esc($__img) ?>" alt="<?= esc($site_name) ?>" loading="eager"></figure>
      <?php else: ?>
      <div class="tk-frame tk-frame-art" aria-hidden="true"><span><?= esc(mb_strtoupper(mb_substr($site_name, 0, 3, 'UTF-8'))) ?></span></div>
      <?php endif; ?>
      <div class="tk-hero-stats">
        <?php foreach (array_slice($counterItems, 0, 3) as $c): ?>
        <div class="tk-hstat"><b><?= esc($c['number'] ?? '0') ?><i><?= esc($c['suffix'] ?? '+') ?></i></b><span><?= esc($c['label'] ?? '') ?></span></div>
        <?php endforeach; ?>
      </div>
    </aside>
  </div>
</section>

<section class="tk-stats" aria-label="Data sekolah">
  <div class="wrap tk-stats-grid">
    <?php foreach (array_slice($counterItems, 0, 4) as $i => $c): ?>
    <div class="tk-stat"><span class="tk-stat-n">0<?= $i + 1 ?></span><b><?= esc($c['number'] ?? '0') ?><i><?= esc($c['suffix'] ?? '+') ?></i></b><span><?= esc($c['label'] ?? '') ?></span></div>
    <?php endforeach; ?>
  </div>
</section>

<section class="tk-sec" id="akademik">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">01</span><h2>Program &amp; kelas</h2><?php if (''): ?><span class="tk-chip tk-chip-live"><i></i></span><?php endif; ?><a class="tk-more" href="<?= base_url('program') ?>">Semua program →</a></div>
    <div class="tk-cards">
      <?php foreach ($previewPrograms as $i => $p): $t = $p['title'] ?? ''; ?>
      <a class="tk-card" href="<?= program_link($p, 'program') ?>">
        <span class="tk-card-tile tk-tile-<?= $i % 4 ?>"><?= esc(mb_strtoupper(mb_substr($t, 0, 2, 'UTF-8'))) ?></span>
        <span class="tk-card-body">
          <strong><?= esc($t) ?></strong>
          <span><?= esc(mb_strimwidth($p['description'] ?? '', 0, 110, '…')) ?></span>
        </span>
        <span class="tk-card-go"><svg><use href="#i-arrow"/></svg></span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="tk-sec" id="fasilitas">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">02</span><h2>Kenapa betah belajar di sini?</h2></div>
    <div class="tk-fun">
      <?php foreach ($previewHighlights as $i => $hl): $t = is_array($hl) ? ($hl['text'] ?? '') : $hl; ?>
      <div class="tk-fun-item tk-fun-<?= $i % 4 ?>"><span class="tk-fun-n"><?= $i + 1 ?></span><p><?= esc($t) ?></p></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="tk-sec tk-sec-tint" id="berita">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">05</span><h2>Berita terbaru</h2><a class="tk-more" href="<?= base_url('news') ?>">Semua berita →</a></div>
    <div class="tk-news">
      <?php foreach ($previewNews as $n): $im = u_img($n['image'] ?? '', ''); $ts = strtotime($n['published_at'] ?? $n['created_at'] ?? 'now'); ?>
      <a class="tk-news-item" href="<?= base_url('news/' . esc($n['slug'] ?? '')) ?>">
        <?php if ($im): ?><span class="tk-news-img"><img src="<?= esc($im) ?>" alt="" loading="lazy"></span>
        <?php else: ?><span class="tk-news-img tk-news-ph"><?= esc(mb_strtoupper(mb_substr($n['title'] ?? '', 0, 2, 'UTF-8'))) ?></span><?php endif; ?>
        <span class="tk-news-body">
          <span class="tk-news-cat"><?= esc(explode(',', $n['category'] ?? 'Berita')[0]) ?> · <?= $ts ? date('j M Y', $ts) : '' ?></span>
          <strong><?= esc($n['title'] ?? '') ?></strong>
          <span><?= esc(mb_strimwidth($n['excerpt'] ?? strip_tags($n['content'] ?? ''), 0, 110, '…')) ?></span>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="tk-cta" id="spmb">
  <div class="wrap tk-cta-grid">
    <div>
      <span class="tk-kicker tk-kicker-w">SPMB — Seleksi Penerimaan Murid Baru</span>
      <h2><?= count($spmbSteps) ?> Langkah <em>Mendaftar.</em></h2>
      <p class="tk-lead">Dibimbing penuh sampai cetak formulir. Butuh bantuan? Hubungi kami.</p>
      <div class="tk-cta">
        <a class="btn btn-red" href="<?= base_url('contact') ?>">Daftar Sekarang <svg><use href="#i-arrow"/></svg></a>
        <a class="btn btn-outline-w" href="<?= base_url('contact') ?>">Jadwal Open House</a>
      </div>
    </div>
    <ol class="tk-steps">
      <?php foreach ($spmbSteps as $i => $st): ?>
      <li><span><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span><div><h3><?= esc($st['title'] ?? '') ?></h3><p><?= esc($st['desc'] ?? '') ?></p></div></li>
      <?php endforeach; ?>
    </ol>
  </div>
</section>

<section class="tk-sec" id="kontak">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">07</span><h2>Kontak</h2><a class="tk-more" href="<?= base_url('contact') ?>">Halaman kontak →</a></div>
    <div class="tk-contact">
      <div class="tk-k-item"><svg><use href="#i-pin"/></svg><div><h3>Alamat</h3><p><?= esc($contact_address ?: 'Lihat halaman kontak') ?></p></div></div>
      <div class="tk-k-item"><svg><use href="#i-phone"/></svg><div><h3>Telepon</h3><p><?= esc($contact_phone ?: '-') ?></p></div></div>
      <div class="tk-k-item"><svg><use href="#i-mail"/></svg><div><h3>Surel</h3><p><?= esc($contact_email ?: '-') ?></p></div></div>
      <div class="tk-k-item"><svg><use href="#i-clock"/></svg><div><h3>Jam layanan</h3><p><?= esc($contact_hours ?: '-') ?></p></div></div>
    </div>
  </div>
</section>

</main>

<?= $this->include(theme_view('layouts/footer')) ?>
