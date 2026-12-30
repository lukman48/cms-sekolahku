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
$__badge = 'TK & sekolah dasar';
?>
<main id="konten">

<section class="tk-hero tk-hero-playful" id="beranda">
  <span class="tk-blob tk-blob-1" aria-hidden="true"></span>
  <span class="tk-blob tk-blob-2" aria-hidden="true"></span>
  <div class="wrap tk-play-box">
    <div>
      <span class="tk-kicker"><?= esc($__badge) ?></span>
      <h1><?= ($hero_title ?? '') !== '' ? esc($hero_title) : 'Belajar itu<br><em>seru!</em>' ?></h1>
      <p class="tk-lead"><?= esc($hero_subtitle ?: $site_tagline ?: $site_name) ?></p>
      <div class="tk-cta">
        <a class="btn btn-navy" href="<?= base_url('#spmb') ?>"><?= esc($hero_btn_primary_text ?: 'Daftar Sekarang') ?> <svg><use href="#i-arrow"/></svg></a>
        <a class="btn btn-ghost" href="<?= base_url('gallery') ?>">Lihat Suasana</a>
      </div>
    </div>
    <div class="tk-play-cards" aria-hidden="true">
      <?php foreach (array_slice($previewPrograms ?: $counterItems, 0, 3) as $i => $p): $t = $p['title'] ?? $p['label'] ?? 'Fun'; ?>
      <span class="tk-play-card tk-pc-<?= $i ?>"><?= esc(mb_strtoupper(mb_substr($t, 0, 2, 'UTF-8'))) ?><em><?= esc($t) ?></em></span>
      <?php endforeach; ?>
    </div>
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

<section class="tk-sec tk-sec-tint" id="galeri">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">02</span><h2>Suasana sekolah</h2><a class="tk-more" href="<?= base_url('gallery') ?>">Galeri penuh →</a></div>
    <div class="tk-gal">
      <?php foreach ($previewGalleries as $g): $im = u_img($g['image'] ?? '', ''); ?>
      <figure class="<?= $im ? '' : 'tk-gal-ph' ?>">
        <?php if ($im): ?><img src="<?= esc($im) ?>" alt="<?= esc($g['caption'] ?? '') ?>" loading="lazy">
        <?php else: ?><span><?= esc(mb_strtoupper(mb_substr($g['caption'] ?? $site_name, 0, 2, 'UTF-8'))) ?></span><?php endif; ?>
        <?php if (!empty($g['caption'])): ?><figcaption><?= esc($g['caption']) ?></figcaption><?php endif; ?>
      </figure>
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

</main>

<?= $this->include(theme_view('layouts/footer')) ?>
