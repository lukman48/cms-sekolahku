<?= $this->include(theme_view('layouts/header')) ?>
<?php
$heroStats = is_array($hero_stats ?? null) ? $hero_stats : [];
$counterItems = is_array($counter_stats ?? null) ? $counter_stats : [];
if (empty($counterItems)) {
    $counterItems = [
        ['number' => '1240', 'suffix' => '+', 'label' => 'Siswa aktif'],
        ['number' => '86', 'suffix' => '', 'label' => 'Pendidik & tendik'],
        ['number' => '47', 'suffix' => '', 'label' => 'Prestasi setahun'],
        ['number' => '96', 'suffix' => '%', 'label' => 'Tembus PTN'],
    ];
}
$principalData = is_array($principal ?? null) ? $principal : [];
$aboutData = is_array($about ?? null) ? $about : [];
function u_img($v, $fallback = '') {
    if (empty($v)) return $fallback;
    if (preg_match('#^https?://#', $v) || str_starts_with($v, '/') || str_starts_with($v, 'data:')) return $v;
    return base_url(ltrim($v, '/'));
}
$previewPrograms = array_slice($programs ?? [], 0, 3);
$quickPrograms = array_slice($programs ?? [], 0, 4);
$previewEvents = array_slice($events ?? [], 0, 4);
$previewNews = array_slice($news ?? [], 0, 3);
$previewTeachers = array_slice($teachers ?? [], 0, 4);
$previewTestis = array_slice($testimonials ?? [], 0, 3);
$schoolImg = u_img($aboutData['image'] ?? '', '');
$quote = ($testimonials ?? [])[0] ?? null;
$highlights = $aboutData['highlights'] ?? [];
$previewHighlights = array_slice(is_array($highlights) ? $highlights : [], 0, 6);
$anchorMap = [
    '#profile' => 'profile', '#programs' => 'program', '#extracurriculars' => 'extracurriculars',
    '#teachers' => 'teachers', '#achievements' => 'achievements', '#testimonials' => 'testimonials',
    '#news' => 'news', '#events' => 'agenda', '#gallery' => 'gallery', '#faq' => 'faq',
    '#downloads' => 'downloads', '#contact' => 'contact', '#ppdb' => '#spmb', '#spmb' => '#spmb',
    '#beranda' => '#beranda', '#profil' => 'profile', '#kontak' => 'contact', '#agenda' => 'agenda',
    '#berita' => 'news', '#galeri' => 'gallery',
    'profil' => 'profile', 'pengajar' => 'teachers', 'prestasi' => 'achievements',
    'ekstrakurikuler' => 'extracurriculars', 'testimoni' => 'testimonials', 'galeri' => 'gallery',
    'kontak' => 'contact', 'beranda' => 'home',
];
$mapUrl = function ($u) use ($anchorMap) {
    $u = trim((string) $u);
    if ($u === '' || $u === '#') return base_url('#spmb');
    if (isset($anchorMap[$u])) return base_url($anchorMap[$u]);
    if (str_starts_with($u, '#')) return base_url('/' . $u);
    if (preg_match('#^https?://#', $u)) return $u;
    return base_url(ltrim($u, '/'));
};
$__pName = $principalData['name'] ?? 'Kepala Sekolah';
$__pRole = $principalData['role'] ?? $principalData['role_title'] ?? 'KEPALA SEKOLAH';
$__pQuote = $principalData['quote'] ?? $principalData['sambutan'] ?? $principalData['welcome_message'] ?? '';
$__pInitials = '';
foreach (preg_split('/\s+/', trim($__pName)) as $__w) {
    if ($__w !== '' && str_starts_with($__w, '(') === false) $__pInitials .= mb_strtoupper(mb_substr($__w, 0, 1, 'UTF-8'));
    if (mb_strlen($__pInitials, 'UTF-8') >= 2) break;
}
$__pInitials = $__pInitials !== '' ? $__pInitials : 'KS';
// Chip angka mengambang di hero: hero_stats bila diisi, jika tidak ambil 2 counter teratas.
$heroChips = [];
foreach (array_slice($heroStats, 0, 2) as $hs) {
    $t = trim((string)($hs['label'] ?? $hs['text'] ?? ''));
    $n = trim((string)($hs['number'] ?? $hs['value'] ?? ''));
    if ($t !== '' && $n !== '') $heroChips[] = ['number' => $n, 'label' => $t];
}
if (count($heroChips) < 2) {
    foreach (array_slice($counterItems, 0, 2) as $c) {
        $t = trim((string)($c['label'] ?? ''));
        $n = trim((string)($c['number'] ?? ''));
        if ($t !== '' && $n !== '' && !in_array($t, array_column($heroChips, 'label'), true)) {
            $heroChips[] = ['number' => $n . ($c['suffix'] ?? ''), 'label' => $t];
        }
    }
}
$heroChips = array_slice($heroChips, 0, 2);
// Checklist hero dari sorotan Tentang Kami, dilengkapi akreditasi & jam layanan.
$heroChecks = [];
foreach (array_slice($previewHighlights, 0, 3) as $hl) {
    $t = trim(is_array($hl) ? ($hl['text'] ?? '') : (string) $hl);
    if ($t !== '' && !in_array($t, $heroChecks, true)) $heroChecks[] = $t;
}
foreach (['Akreditasi ' . ($aboutData['accreditation'] ?? ''), $aboutData['accreditation_label'] ?? '', $contact_hours ?? ''] as $fb) {
    if (count($heroChecks) >= 3) break;
    $fb = trim((string) $fb);
    if ($fb !== '' && $fb !== 'Akreditasi ' && !in_array($fb, $heroChecks, true)) $heroChecks[] = $fb;
}
$progIcons = ['cap', 'flask', 'book'];
?>
<main id="konten">

<!-- ============ HERO ============ -->
<section class="hero" id="beranda">
<div class="hero-deco" aria-hidden="true"></div>
<div class="wrap hero-grid">
<div class="hero-copy">
<span class="eyebrow rv"><span class="tick" aria-hidden="true"></span><?= esc($hero_badge ?: $site_tagline ?: $site_name) ?></span>
<h1 class="rv"><?= ($hero_title ?? '') !== '' ? esc($hero_title) : 'Belajar serius, <span class="mark">berprestasi</span>, dan berkarakter.' ?></h1>
<p class="hero-lead rv"><?= esc($hero_subtitle ?: 'Program, pengajar, prestasi, dan layanan ' . ($site_name ?: 'sekolah') . ' — dalam satu tempat.') ?></p>
<div class="hero-cta rv">
<?php if (!empty($hero_btn_primary_text)): ?>
<a class="btn btn-gold" href="<?= esc($mapUrl($hero_btn_primary_url ?: '#spmb')) ?>"><?= esc($hero_btn_primary_text) ?> <svg><use href="#i-arrow"/></svg></a>
<?php else: ?>
<a class="btn btn-gold" href="<?= base_url('#spmb') ?>">Daftar Sekarang <svg><use href="#i-arrow"/></svg></a>
<?php endif; ?>
<?php if (!empty($hero_btn_secondary_text)): ?>
<a class="btn btn-line-w" href="<?= esc($mapUrl($hero_btn_secondary_url ?: 'program')) ?>"><?= esc($hero_btn_secondary_text) ?></a>
<?php else: ?>
<a class="btn btn-line-w" href="<?= base_url('program') ?>">Lihat Program</a>
<?php endif; ?>
</div>
<?php if ($heroChecks): ?>
<div class="hero-checks rv">
<?php foreach ($heroChecks as $chk): ?>
<span><svg><use href="#i-check"/></svg><?= esc(mb_strimwidth($chk, 0, 44, '…')) ?></span>
<?php endforeach; ?>
</div>
<?php endif; ?>
</div>
<div class="hero-art rv">
<?php if ($schoolImg): ?>
<div class="hero-photo"><img src="<?= esc($schoolImg) ?>" alt="Suasana <?= esc($site_name) ?>" loading="eager"></div>
<?php else: ?>
<div class="hero-photo hero-photo-ph" aria-hidden="true">
<svg viewBox="0 0 520 380" role="img" aria-label="Ilustrasi sekolah">
<rect width="520" height="380" fill="#0A6E61"/>
<circle cx="430" cy="64" r="26" fill="#F8C62F"/>
<g fill="#fff" opacity=".85"><ellipse cx="110" cy="66" rx="38" ry="13"/><ellipse cx="148" cy="57" rx="27" ry="11"/><ellipse cx="280" cy="46" rx="32" ry="11"/></g>
<rect y="300" width="520" height="80" fill="#02443B"/>
<g><rect x="140" y="120" width="240" height="180" fill="#fff"/><path d="M128 120 L260 62 L392 120 Z" fill="#F8C62F"/><rect x="256" y="40" width="8" height="30" fill="#02443B"/><path d="M264 40 L292 47 L264 55 Z" fill="#02443B"/></g>
<g fill="#BFE3DC"><rect x="160" y="140" width="34" height="42"/><rect x="204" y="140" width="34" height="42"/><rect x="282" y="140" width="34" height="42"/><rect x="326" y="140" width="34" height="42"/><rect x="160" y="200" width="34" height="42"/><rect x="204" y="200" width="34" height="42"/><rect x="326" y="200" width="34" height="42"/></g>
<rect x="244" y="236" width="44" height="64" fill="#03594E"/>
<g fill="#02443B"><circle cx="96" cy="266" r="8"/><rect x="89" y="275" width="14" height="26" rx="5"/><circle cx="424" cy="268" r="8"/><rect x="417" y="277" width="14" height="24" rx="5"/></g>
</svg>
</div>
<?php endif; ?>
<?php foreach ($heroChips as $hc): ?>
<div class="hero-chip"><b><?= esc($hc['number']) ?></b><span><?= esc($hc['label']) ?></span></div>
<?php endforeach; ?>
</div>
</div>
</section>

<!-- ============ JENJANG / PROGRAM CEPAT ============ -->
<?php if (!empty($quickPrograms)): ?>
<section class="cat-strip" aria-label="Program">
<div class="wrap">
<div class="cat-grid">
<?php foreach ($quickPrograms as $i => $p): ?>
<a class="cat-card rv" href="<?= program_link($p, 'program') ?>">
<span class="cat-ico"><svg><use href="#i-<?= $progIcons[$i % 3] ?>"/></svg></span>
<span class="cat-body"><b><?= esc($p['title']) ?></b><span><?= esc(mb_strimwidth($p['description'] ?? 'Program pembinaan di ' . ($site_name ?: 'sekolah'), 0, 64, '…')) ?></span></span>
<svg class="cat-a"><use href="#i-arrow"/></svg>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- ============ FUNFACT ============ -->
<section class="funfacts" aria-label="Fakta sekolah">
<div class="wrap">
<div class="ff-head rv"><span class="s-kick light">Fakta <?= esc($site_name ?: 'Sekolah') ?></span><h2 class="s-title light">Angka yang bicara <em>sendiri.</em></h2></div>
<div class="ff-grid">
<?php $ffIcons = ['users', 'cap', 'trophy', 'spark']; $ffN = 0; ?>
<?php foreach ($counterItems as $i => $c): $num = (string)($c['number'] ?? '0'); $isNum = is_numeric(str_replace(['.', ','], '', $num)); ?>
<div class="ff rv">
<span class="ff-ico"><svg><use href="#i-<?= $ffIcons[$i % 4] ?>"/></svg></span>
<?php if ($isNum): ?>
<div class="ff-num"><span class="num" data-count="<?= esc($num) ?>" data-suffix="<?= esc($c['suffix'] ?? '') ?>">0</span></div>
<?php else: ?>
<div class="ff-num"><span class="num"><?= esc($num) ?><?= esc($c['suffix'] ?? '') ?></span></div>
<?php endif; ?>
<div class="ff-label"><?= esc($c['label'] ?? '') ?></div>
</div>
<?php endforeach; ?>
</div>
</div>
</section>

<!-- ============ SAMBUTAN / TENTANG ============ -->
<section class="sec" id="profil">
<div class="wrap">
<div class="about-grid">
<div class="about-art rv">
<?php if ($schoolImg): ?>
<img src="<?= esc($schoolImg) ?>" alt="Gedung <?= esc($site_name) ?>" loading="lazy">
<?php elseif (!empty($principalData['photo'])): ?>
<img src="<?= esc(u_img($principalData['photo'])) ?>" alt="<?= esc($__pName) ?>" loading="lazy">
<?php else: ?>
<div class="about-ph" aria-hidden="true"><svg viewBox="0 0 400 300"><rect width="400" height="300" fill="#E4F0EC"/><circle cx="330" cy="56" r="24" fill="#F8C62F"/><rect x="70" y="120" width="260" height="140" fill="#fff" stroke="#03594E" stroke-width="3"/><path d="M60 120 L200 58 L340 120" fill="none" stroke="#03594E" stroke-width="3"/><rect x="180" y="196" width="40" height="64" fill="#03594E"/></svg></div>
<?php endif; ?>
<div class="about-badge"><svg><use href="#i-cap"/></svg><span>Mendidik sejak<br><b><?= esc($aboutData['founded'] ?? 'selamanya') ?></b></span></div>
</div>
<div class="about-body">
<div class="s-head rv"><span class="s-chip">01</span><span class="s-kick">Tentang kami</span><span class="s-rule"></span><a class="s-more" href="<?= base_url('profile') ?>">Profil lengkap →</a></div>
<h2 class="s-title rv">Sambutan <em>Kepala Sekolah.</em></h2>
<?php if (!empty($aboutData['content_1'])): ?><p class="rv"><?= esc($aboutData['content_1']) ?></p><?php endif; ?>
<?php if (!empty($aboutData['content_2'])): ?><p class="rv"><?= esc($aboutData['content_2']) ?></p><?php endif; ?>
<?php if (empty($aboutData['content_1']) && empty($aboutData['content_2'])): ?>
<p class="rv">Pembelajaran yang tertib, guru yang mengenal setiap siswa, dan target yang transparan bagi orang tua — itulah dasar <?= esc($site_name ?: 'sekolah ini') ?>.</p>
<?php endif; ?>
<?php if (!empty($aboutData['visi'])): ?><p class="rv"><strong>Visi:</strong> <?= esc($aboutData['visi']) ?></p><?php endif; ?>
<div class="kepsek-card rv">
<span class="kepsek-ava" aria-hidden="true"><?= esc($__pInitials) ?></span>
<div>
<?php if ($__pQuote): ?><p class="kepsek-quote">“<?= esc($__pQuote) ?>”</p><?php endif; ?>
<div class="kepsek-name"><strong><?= esc($__pName) ?></strong><span><?= esc(strtoupper($__pRole)) ?></span></div>
</div>
</div>
<div class="rv" style="margin-top:18px"><a class="btn btn-teal" href="<?= base_url('profile') ?>">Sejarah &amp; Visi Misi <svg><use href="#i-arrow"/></svg></a></div>
</div>
</div>
</div>
</section>

<!-- ============ PROGRAM / KURSUS ============ -->
<?php if (!empty($previewPrograms)): ?>
<section class="sec alt" id="program">
<div class="wrap">
<div class="s-head rv"><span class="s-chip">02</span><span class="s-kick">Program unggulan</span><span class="s-rule"></span><a class="s-more" href="<?= base_url('program') ?>">Semua program →</a></div>
<h2 class="s-title rv">Kelas yang <em>tepat sasaran.</em></h2>
<p class="s-lead rv">Peminatan dan pembinaan di <?= esc($site_name ?: 'sekolah') ?> — dikelola dinamis dari admin.</p>
<div class="course-grid">
<?php foreach ($previewPrograms as $i => $p): ?>
<a class="course rv" href="<?= program_link($p, 'program') ?>">
<div class="course-art c<?= $i % 3 ?>"><svg><use href="#i-<?= $progIcons[$i % 3] ?>"/></svg><span class="course-tag">PROGRAM / 0<?= $i + 1 ?></span></div>
<div class="course-body">
<h3><?= esc($p['title']) ?></h3>
<p><?= esc(mb_strimwidth($p['description'] ?? '', 0, 130, '…')) ?></p>
<div class="course-foot"><span class="course-km">Kurikulum Merdeka</span><span class="course-go">Detail <svg><use href="#i-arrow"/></svg></span></div>
</div>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- ============ FASILITAS / SOROTAN ============ -->
<?php if (!empty($previewHighlights)): ?>
<section class="sec" id="fasilitas">
<div class="wrap">
<div class="s-head rv"><span class="s-chip">03</span><span class="s-kick">Fasilitas &amp; keunggulan</span><span class="s-rule"></span></div>
<h2 class="s-title rv">Lingkungan yang membuat anak <em>betah belajar.</em></h2>
<div class="hl-grid">
<?php $fasIcons = ['book', 'flask', 'trophy', 'users', 'globe', 'heart']; ?>
<?php foreach ($previewHighlights as $i => $hl): $t = is_array($hl) ? ($hl['text'] ?? '') : $hl; $long = mb_strlen($t) > 60; ?>
<div class="hl rv"><span class="hl-ico"><svg><use href="#i-<?= $fasIcons[$i % 6] ?>"/></svg></span><h3><?= esc($long ? mb_strimwidth($t, 0, 42, '…') : $t) ?></h3><?php if ($long): ?><p><?= esc($t) ?></p><?php endif; ?></div>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- ============ AGENDA ============ -->
<?php if (!empty($previewEvents)): ?>
<section class="sec alt" id="agenda">
<div class="wrap">
<div class="s-head rv"><span class="s-chip">04</span><span class="s-kick">Agenda</span><span class="s-rule"></span><a class="s-more" href="<?= base_url('agenda') ?>">Kalender penuh →</a></div>
<h2 class="s-title rv">Agenda <em>terdekat.</em></h2>
<div class="agenda rv">
<?php foreach ($previewEvents as $ev): $ts = strtotime($ev['event_date'] ?? ''); ?>
<div class="ag-row"><div class="ag-date"><div class="d"><?= $ts ? date('d', $ts) : '–' ?></div><div class="m"><?= $ts ? date("M 'y", $ts) : '' ?></div></div><div class="ag-info"><span class="cat">Agenda<?= !empty($ev['event_time']) ? ' · ' . esc($ev['event_time']) : '' ?></span><h3><?= esc($ev['title']) ?></h3><p><?= esc(mb_strimwidth($ev['description'] ?? '', 0, 110, '…')) ?></p></div><span class="ag-loc"><svg><use href="#i-pin"/></svg><?= esc($ev['location'] ?: 'Sekolah') ?></span></div>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- ============ BERITA ============ -->
<?php if (!empty($previewNews)): ?>
<section class="sec" id="berita">
<div class="wrap">
<div class="s-head rv"><span class="s-chip">05</span><span class="s-kick">Berita</span><span class="s-rule"></span><a class="s-more" href="<?= base_url('news') ?>">Semua berita →</a></div>
<h2 class="s-title rv">Kabar terbaru <em>dari sekolah.</em></h2>
<div class="post-grid">
<?php foreach ($previewNews as $n): $ni = u_img($n['image'] ?? '', ''); $ncat = trim(explode(',', $n['category'] ?? 'Berita')[0]); ?>
<a class="post rv" href="<?= base_url('news/' . esc($n['slug'])) ?>">
<div class="post-art"><?php if ($ni): ?><img src="<?= esc($ni) ?>" alt="<?= esc($n['title']) ?>" loading="lazy"><?php else: ?><span class="post-ph" aria-hidden="true"><?= esc(mb_strtoupper(mb_substr(trim($n['title']), 0, 1, 'UTF-8'))) ?></span><?php endif; ?></div>
<div class="post-body">
<div class="post-meta"><span class="pcat"><?= esc($ncat) ?></span><span><?= date('j M Y', strtotime($n['published_at'] ?? $n['created_at'] ?? 'now')) ?></span></div>
<h3><?= esc($n['title']) ?></h3>
<p><?= esc(mb_strimwidth($n['excerpt'] ?? strip_tags($n['content'] ?? ''), 0, 120, '…')) ?></p>
<span class="post-go">Baca selengkapnya <svg><use href="#i-arrow"/></svg></span>
</div>
</a>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- ============ TESTIMONI ============ -->
<?php if (!empty($previewTestis)): ?>
<section class="sec alt" id="testimoni">
<div class="wrap">
<div class="s-head rv"><span class="s-chip">06</span><span class="s-kick">Testimoni</span><span class="s-rule"></span><a class="s-more" href="<?= base_url('testimonials') ?>">Semua testimoni →</a></div>
<h2 class="s-title rv">Kata mereka yang <em>pernah di sini.</em></h2>
<div class="quote-grid">
<?php foreach ($previewTestis as $t): $tp = u_img($t['photo'] ?? '', ''); $tn = trim((string)($t['name'] ?? '?')); $ti = mb_strtoupper(mb_substr($tn, 0, 1, 'UTF-8')); ?>
<figure class="quote rv">
<span class="q-mark" aria-hidden="true">“</span>
<blockquote><?= esc($t['quote'] ?? '') ?></blockquote>
<figcaption><?php if ($tp): ?><img class="q-ava" src="<?= esc($tp) ?>" alt="" loading="lazy"><?php else: ?><span class="q-ava q-ava-ph" aria-hidden="true"><?= esc($ti) ?></span><?php endif; ?><span><strong><?= esc($tn) ?></strong><em><?= esc($t['role'] ?? 'Testimoni') ?></em></span></figcaption>
</figure>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- ============ TIM / PENGAJAR ============ -->
<?php if (!empty($previewTeachers)): ?>
<section class="sec" id="pengajar">
<div class="wrap">
<div class="s-head rv"><span class="s-chip">07</span><span class="s-kick">Tim pengajar</span><span class="s-rule"></span><a class="s-more" href="<?= base_url('teachers') ?>">Semua pengajar →</a></div>
<h2 class="s-title rv">Guru yang hafal <em>nama anak.</em></h2>
<div class="team-grid">
<?php foreach ($previewTeachers as $i => $t): $ph = ''; if (!empty($t['photo'])) { if (preg_match('#^https?://#', $t['photo']) || str_starts_with($t['photo'], '/')) $ph = $t['photo']; else $ph = base_url('uploads/teachers/' . ltrim($t['photo'], '/')); } $tn = trim((string)($t['name'] ?? '?')); $p = preg_split('/\s+/', $tn); $ini = mb_strtoupper(mb_substr($p[0] ?? '?', 0, 1, 'UTF-8') . (isset($p[1]) ? mb_substr($p[1], 0, 1, 'UTF-8') : '.'), 'UTF-8'); ?>
<div class="team rv">
<div class="team-ava<?= $i % 2 ? ' b' : '' ?>"><?php if ($ph): ?><img src="<?= esc($ph) ?>" alt="<?= esc($tn) ?>" loading="lazy"><?php else: ?><span aria-hidden="true"><?= esc($ini) ?></span><?php endif; ?></div>
<h3><?= esc($tn) ?></h3>
<span class="team-role"><?= esc($t['role'] ?? 'Guru') ?></span>
<p><?= esc($t['education'] ?: ($t['experience'] ?: 'Tenaga pendidik')) ?></p>
</div>
<?php endforeach; ?>
</div>
</div>
</section>
<?php endif; ?>

<!-- ============ CTA ============ -->
<section class="cta-band" id="spmb">
<div class="wrap cta-inner rv">
<div>
<span class="cta-kick">Penerimaan Peserta Didik Baru</span>
<h2>Siap bergabung dengan <em><?= esc($site_name ?: 'kami') ?>?</em></h2>
<p>Daftarkan putra-putri Anda — panitia siap membantu setiap hari kerja.</p>
</div>
<div class="cta-btns">
<a class="btn btn-ink" href="<?= base_url('contact') ?>">Daftar Sekarang <svg><use href="#i-arrow"/></svg></a>
<a class="btn btn-line-d" href="<?= base_url('downloads') ?>">Unduh Formulir</a>
</div>
</div>
</section>

<!-- ============ KONTAK ============ -->
<section class="sec" id="kontak">
<div class="wrap">
<div class="s-head rv"><span class="s-chip">08</span><span class="s-kick">Kontak</span><span class="s-rule"></span><a class="s-more" href="<?= base_url('contact') ?>">Halaman kontak →</a></div>
<h2 class="s-title rv">Datang, lihat, dan <em>bertanya langsung.</em></h2>
<div class="kontak-grid">
<div class="k-card rv">
<div class="k-item"><span class="k-ico"><svg><use href="#i-pin"/></svg></span><div><h3>Alamat</h3><p><?= esc($contact_address ?: 'Lihat halaman kontak') ?></p></div></div>
<div class="k-item"><span class="k-ico gold"><svg><use href="#i-phone"/></svg></span><div><h3>Telepon / WA</h3><p><?= esc($contact_phone ?: '-') ?></p></div></div>
<div class="k-item"><span class="k-ico"><svg><use href="#i-mail"/></svg></span><div><h3>Surel</h3><p><?= esc($contact_email ?: '-') ?></p></div></div>
<div class="k-item"><span class="k-ico gold"><svg><use href="#i-clock"/></svg></span><div><h3>Jam layanan</h3><p><?= esc($contact_hours ?: '-') ?></p></div></div>
</div>
<div class="form rv">
<h3>Butuh informasi cepat?</h3>
<p>Kirim pesan melalui halaman kontak — balasan maks. 1×24 jam pada hari kerja.</p>
<a class="btn btn-teal" href="<?= base_url('contact') ?>" style="width:100%;justify-content:center">Buka Halaman Kontak <svg><use href="#i-arrow"/></svg></a>
</div>
</div>
</div>
</section>

</main>

<?= $this->include(theme_view('layouts/footer')) ?>