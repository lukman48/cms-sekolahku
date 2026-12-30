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
$__badge = '40+ shortcode siap pakai';
?>
<main id="konten">

<section class="tk-hero tk-hero-typo" id="beranda">
  <div class="wrap">
    <span class="tk-kicker"><?= esc($__badge) ?></span>
    <h1><?= ($hero_title ?? '') !== '' ? esc($hero_title) : 'Sekolah yang<br>tenang &amp; tertata.' ?></h1>
    <p class="tk-lead"><?= esc($hero_subtitle ?: $site_tagline ?: $site_name) ?></p>
    <div class="tk-cta">
      <a class="btn btn-navy" href="<?= base_url('#spmb') ?>"><?= esc($hero_btn_primary_text ?: 'Daftar SPMB') ?> <svg><use href="#i-arrow"/></svg></a>
      <a class="btn btn-ghost" href="<?= base_url('program') ?>">Lihat Program</a>
    </div>
  </div>
</section>

<section class="tk-sec" id="akademik">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">01</span><h2>Program</h2><a class="tk-more" href="<?= base_url('program') ?>">Semua →</a></div>
    <div class="tk-rows">
      <?php foreach ($previewPrograms as $i => $p): $t = $p['title'] ?? ''; ?>
      <a class="tk-row" href="<?= program_link($p, 'program') ?>">
        <span class="tk-row-n"><?= str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
        <span class="tk-row-t"><strong><?= esc($t) ?></strong><span><?= esc(mb_strimwidth($p['description'] ?? '', 0, 120, '…')) ?></span></span>
        <svg class="tk-row-a"><use href="#i-arrow"/></svg>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="tk-sec" id="berita">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">03</span><h2>Kabar &amp; catatan</h2><a class="tk-more" href="<?= base_url('news') ?>">Semua →</a></div>
    <div class="tk-news2">
      <?php foreach ($previewNews as $n): $ts = strtotime($n['published_at'] ?? $n['created_at'] ?? 'now'); ?>
      <a class="tk-news2-item" href="<?= base_url('news/' . esc($n['slug'] ?? '')) ?>">
        <span><?= $ts ? date('j M Y', $ts) : '' ?> — <?= esc(explode(',', $n['category'] ?? 'Berita')[0]) ?></span>
        <strong><?= esc($n['title'] ?? '') ?></strong>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section class="tk-quote">
  <div class="wrap">
    <?php if ($quote): ?>
    <blockquote><?= esc($quote['quote'] ?? '') ?></blockquote>
    <cite><strong><?= esc($quote['name'] ?? '') ?></strong> · <?= esc($quote['role'] ?? 'Testimoni') ?></cite>
    <?php else: ?>
    <blockquote>Pendidikan terbaik lahir dari keteladanan dan kasih sayang.</blockquote>
    <cite><strong><?= esc($site_name) ?></strong></cite>
    <?php endif; ?>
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
