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
$__badge = 'UI dashboard sekolah';
?>
<main id="konten">

<section class="tk-hero tk-hero-panel" id="beranda">
  <div class="wrap">
    <div class="tk-panel tk-panel-hero">
      <div>
        <span class="tk-kicker"><?= esc($__badge) ?></span>
        <h1><?= ($hero_title ?? '') !== '' ? esc($hero_title) : 'Dashboard<br>sekolah.' ?></h1>
        <p class="tk-lead"><?= esc($hero_subtitle ?: 'Ringkasan program, prestasi, dan agenda ' . $site_name) ?></p>
        <div class="tk-cta">
          <a class="btn btn-navy" href="<?= base_url('#spmb') ?>"><?= esc($hero_btn_primary_text ?: 'Buka Pendaftaran') ?> <svg><use href="#i-arrow"/></svg></a>
        </div>
      </div>
      <div class="tk-panel-stats">
        <?php foreach (array_slice($counterItems, 0, 4) as $c): ?>
        <div class="tk-pstat"><span><?= esc($c['label'] ?? '') ?></span><b><?= esc($c['number'] ?? '0') ?><i><?= esc($c['suffix'] ?? '+') ?></i></b></div>
        <?php endforeach; ?>
      </div>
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

<section class="tk-sec" id="agenda">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">03</span><h2>Agenda terdekat</h2><a class="tk-more" href="<?= base_url('agenda') ?>">Kalender →</a></div>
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

<section class="tk-sec" id="berita">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">04</span><h2>Kabar &amp; catatan</h2><a class="tk-more" href="<?= base_url('news') ?>">Semua →</a></div>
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
