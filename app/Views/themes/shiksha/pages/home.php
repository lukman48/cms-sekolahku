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
$__badge = 'Newsletter & portal siswa';
?>
<main id="konten">

<section class="tk-hero tk-hero-slider" id="beranda">
  <div class="wrap tk-slider-box">
    <div class="tk-slider-copy">
      <span class="tk-kicker"><?= esc($__badge) ?></span>
      <h1><?= ($hero_title ?? '') !== '' ? esc($hero_title) : 'Sekolah dengan<br>kurikulum nyata.' ?></h1>
      <p class="tk-lead"><?= esc($hero_subtitle ?: $site_tagline ?: $site_name) ?></p>
      <div class="tk-cta">
        <a class="btn btn-navy" href="<?= base_url('#spmb') ?>"><?= esc($hero_btn_primary_text ?: 'Daftar SPMB') ?> <svg><use href="#i-arrow"/></svg></a>
        <a class="btn btn-ghost" href="<?= base_url('news') ?>">Berita &amp; Agenda</a>
      </div>
    </div>
    <div class="tk-slider-side" aria-hidden="true">
      <?php $__img = u_img($aboutData['image'] ?? '', ''); ?>
      <?php if ($__img): ?><img src="<?= esc($__img) ?>" alt="" loading="eager"><?php else: ?><span class="tk-slider-art"><?= esc(mb_strtoupper(mb_substr($site_name, 0, 3, 'UTF-8'))) ?></span><?php endif; ?>
    </div>
  </div>
</section>

<section class="tk-sec tk-sec-tint" id="berita">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">02</span><h2>Berita terbaru</h2><a class="tk-more" href="<?= base_url('news') ?>">Semua berita →</a></div>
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

<section class="tk-newsletter" id="langganan">
  <div class="wrap tk-nl-box">
    <div>
      <h2>Dapat kabar sekolah lebih cepat.</h2>
      <p>Berita, agenda, dan pengumuman SPMB dikirim hemat — tanpa spam.</p>
    </div>
    <div class="tk-nl-form">
      <a class="btn btn-navy" href="<?= esc($contact_email ? 'mailto:' . $contact_email : base_url('contact')) ?>">Langganan via Email <svg><use href="#i-arrow"/></svg></a>
      <?php if (!empty($contact_phone)): ?><span class="tk-nl-note">Atau WhatsApp: <?= esc($contact_phone) ?></span><?php endif; ?>
    </div>
  </div>
</section>

<section class="tk-sec" id="agenda">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">04</span><h2>Agenda terdekat</h2><a class="tk-more" href="<?= base_url('agenda') ?>">Kalender →</a></div>
    <div class="tk-agenda">
      <?php foreach ($previewEvents as $ev): $ts = strtotime($ev['event_date'] ?? ''); ?>
      <div class="tk-ag">
        <span class="tk-ag-d"><b><?= $ts ? date('d', $ts) : '–' ?></b><i><?= $ts ? date('M', $ts) : '' ?></i></span>
        <span class="tk-ag-t"><strong><?= esc($ev['title'] ?? '') ?></strong><span><?= esc(mb_strimwidth($ev['description'] ?? '', 0, 100, '…')) ?></span></span>
        <span class="tk-ag-l"><?= esc($ev['location'] ?: ($ev['event_time'] ?: 'Sekolah')) ?></span>
      </div>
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
