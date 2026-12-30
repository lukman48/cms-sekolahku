#!/usr/bin/env python3
"""
Generator 18 tema publik cms-sekolahku (CodeIgniter 4), terinspirasi
artikel Colorlib "18 Best School Website Templates 2026".

Arsitektur tema (kontrak CMS yang sudah ada):
  - app/Views/themes/<slug>/theme.json          -> metadata tema
  - app/Views/themes/<slug>/layouts/header.php  -> hasil substitusi header nusantara
  - app/Views/themes/<slug>/layouts/footer.php  -> hasil substitusi footer nusantara
  - app/Views/themes/<slug>/pages/home.php      -> komposisi halaman depan per varian
    (page lain diwarisi nusantara lewat fallback theme_view())
  - public/themes/<slug>/css/style.css          -> CSS dasar nusantara + layer override tema
  - public/themes/<slug>/css/style.min.css      -> versi minified

Jalankan:  php tidak dibutuhkan — jalankan `python3 tools/themes/generate-themes.py`
"""
import json
import re
import pathlib

ROOT = pathlib.Path(__file__).resolve().parents[2]
SRC = ROOT / "app/Views/themes/nusantara"
OUT_VIEWS = ROOT / "app/Views/themes"
OUT_PUB = ROOT / "public/themes"

BASE_CSS = (ROOT / "public/themes/nusantara/css/style.css").read_text(encoding="utf-8")
BASE_HEADER = (SRC / "layouts/header.php").read_text(encoding="utf-8")
BASE_FOOTER = (SRC / "layouts/footer.php").read_text(encoding="utf-8")
BASE_THEME_JSON = json.loads((SRC / "theme.json").read_text(encoding="utf-8"))

# ------------------------------------------------------------------ warna
def _rgb(h):
    h = h.lstrip("#")
    return tuple(int(h[i:i + 2], 16) for i in (0, 2, 4))

def _hex(t):
    return "#%02x%02x%02x" % tuple(max(0, min(255, int(round(c)))) for c in t)

def mix(a, b, f):
    """f=0 -> a, f=1 -> b"""
    ra, rb = _rgb(a), _rgb(b)
    return _hex([ra[i] + (rb[i] - ra[i]) * f for i in range(3)])

def darken(c, f=0.3):
    return mix(c, "#000000", f)

def lighten(c, f=0.3):
    return mix(c, "#ffffff", f)

# ------------------------------------------------------------------ chrome (masthead/util/footer)
CHROME = {
    "light": """
.masthead{background:#fff;box-shadow:0 1px 0 var(--line);position:sticky;top:0;z-index:60}
.util{background:var(--navy);color:#fff}
.util a{color:#fff}
""",
    "slim": """
.masthead{background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:60;box-shadow:none}
.masthead .wrap{padding-block:10px}
.util{background:var(--paper);color:var(--muted);border-bottom:1px solid var(--line)}
.util a{color:var(--ink)}
""",
    "centered": """
.masthead{background:#fff;border-bottom:1px solid var(--line);position:sticky;top:0;z-index:60}
.masthead .wrap{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px;padding-block:14px}
.masthead .brand{grid-column:2;justify-self:center;text-align:center}
.masthead .nav{grid-column:1;grid-row:1;justify-self:start}
.masthead .menu-btn,.masthead .burger{grid-row:1}
.masthead .btn{grid-column:3;justify-self:end}
.util{background:var(--navy);color:#fff}
.util a{color:#fff}
""",
    "dark": """
.masthead{background:var(--navy-deep);position:sticky;top:0;z-index:60;border-bottom:1px solid var(--line-dark)}
.masthead .brand-name,.masthead .brand-sub{color:#fff}
.masthead .nav a{color:rgba(255,255,255,.82)}
.masthead .nav a.active,.masthead .nav a:hover{color:#fff}
.masthead .menu-btn{color:#fff;border-color:var(--line-dark)}
.util{background:#000;color:rgba(255,255,255,.75)}
.util a{color:#fff}
""",
    "pill": """
.masthead{background:transparent;position:sticky;top:10px;z-index:60}
.masthead .wrap{background:var(--navy);border-radius:999px;padding:10px 22px;box-shadow:0 10px 30px -12px rgba(0,0,0,.35)}
.masthead .brand-name,.masthead .brand-sub{color:#fff}
.masthead .nav a{color:rgba(255,255,255,.85)}
.masthead .nav a.active,.masthead .nav a:hover{color:#fff}
.masthead .menu-btn{color:#fff;border-color:rgba(255,255,255,.4)}
.util{background:transparent;color:var(--muted)}
""",
    "transparent": """
.masthead{background:transparent;position:absolute;inset-inline:0;top:0;z-index:60}
.masthead .wrap{padding-block:16px}
.masthead .brand-name,.masthead .brand-sub{color:#fff}
.masthead .nav a{color:rgba(255,255,255,.85)}
.masthead .nav a.active,.masthead .nav a:hover{color:#fff}
.masthead .menu-btn{color:#fff;border-color:rgba(255,255,255,.4)}
.util{background:rgba(0,0,0,.18);color:rgba(255,255,255,.85)}
.util a{color:#fff}
""",
}

# ------------------------------------------------------------------ prolog PHP bersama
PROLOGUE = """<?= $this->include(theme_view('layouts/header')) ?>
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
$__badge = '%%BADGE%%';
?>
<main id="konten">
"""

def php_str(s):
    # Nilai sudah dibungkus kutip tunggal oleh template PROLOGUE — escape saja isinya.
    return str(s).replace("\\", "\\\\").replace("'", "\\'")

def initials(name):
    out = ""
    for w in str(name or "").split():
        out += w[0].upper()
        if len(out) >= 2:
            break
    return out or "SM"

# ------------------------------------------------------------------ section builders
def b_hero_split(s):
    p = s
    return f"""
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
"""

def b_hero_typo(s):
    return f"""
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
"""

def b_hero_crest(s):
    return f"""
<section class="tk-hero tk-hero-crest" id="beranda">
  <div class="wrap tk-crest-box">
    <svg class="tk-crest" viewBox="0 0 64 64" aria-hidden="true">
      <path d="M32 3 L55 11 V31 C55 45 45 55 32 60 C19 55 9 45 9 31 V11 Z" fill="var(--navy)"/>
      <path d="M32 8 L50 14.5 V31 C50 42 42 50.5 32 54.5 C22 50.5 14 42 14 31 V14.5 Z" fill="none" stroke="#fff" stroke-width="1.6"/>
      <circle cx="32" cy="24" r="6" fill="var(--red)"/>
      <path d="M22 42 L32 30 L42 42" fill="none" stroke="#fff" stroke-width="2.4" stroke-linecap="round"/>
    </svg>
    <h1><?= esc($site_name) ?></h1>
    <p class="tk-crest-sub"><?= esc($site_tagline ?: 'Profil sekolah') ?></p>
    <div class="tk-cta"><a class="btn btn-navy" href="<?= base_url('#spmb') ?>"><?= esc($hero_btn_primary_text ?: 'Pendaftaran') ?> <svg><use href="#i-arrow"/></svg></a></div>
    <div class="tk-crest-stats">
      <?php foreach (array_slice($counterItems, 0, 4) as $c): ?>
      <div><b><?= esc($c['number'] ?? '0') ?><i><?= esc($c['suffix'] ?? '+') ?></i></b><span><?= esc($c['label'] ?? '') ?></span></div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
"""

def b_hero_dark(s):
    return f"""
<section class="tk-hero tk-hero-dark" id="beranda">
  <svg class="tk-wave" viewBox="0 0 1440 90" preserveAspectRatio="none" aria-hidden="true"><path d="M0 60 C240 20 480 90 720 55 C960 20 1200 70 1440 40 L1440 90 L0 90 Z" fill="var(--paper)"/></svg>
  <div class="wrap">
    <span class="tk-kicker"><?= esc($__badge) ?></span>
    <h1><?= ($hero_title ?? '') !== '' ? esc($hero_title) : 'Selam &amp;<br>belajar bareng.' ?></h1>
    <p class="tk-lead"><?= esc($hero_subtitle ?: $site_tagline ?: $site_name) ?></p>
    <div class="tk-cta">
      <a class="btn btn-navy" href="<?= base_url('#spmb') ?>"><?= esc($hero_btn_primary_text ?: 'Mulai Daftar') ?> <svg><use href="#i-arrow"/></svg></a>
      <a class="btn btn-ghost" href="<?= base_url('gallery') ?>">Lihat Galeri</a>
    </div>
  </div>
</section>
"""

def b_hero_playful(s):
    return f"""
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
"""

def b_hero_slider(s):
    return f"""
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
"""

def b_hero_panel(s):
    return f"""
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
"""

def b_stats(s):
    return """
<section class="tk-stats" aria-label="Data sekolah">
  <div class="wrap tk-stats-grid">
    <?php foreach (array_slice($counterItems, 0, 4) as $i => $c): ?>
    <div class="tk-stat"><span class="tk-stat-n">0<?= $i + 1 ?></span><b><?= esc($c['number'] ?? '0') ?><i><?= esc($c['suffix'] ?? '+') ?></i></b><span><?= esc($c['label'] ?? '') ?></span></div>
    <?php endforeach; ?>
  </div>
</section>
"""

def b_cards(s):
    flags = s
    live = flags.get("live_chip", "")
    return f"""
<section class="tk-sec" id="akademik">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">01</span><h2>Program &amp; kelas</h2><?php if ('{live}'): ?><span class="tk-chip tk-chip-live"><i></i>{live}</span><?php endif; ?><a class="tk-more" href="<?= base_url('program') ?>">Semua program →</a></div>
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
"""

def b_numbered(s):
    return """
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
"""

def b_faculty(s):
    return """
<section class="tk-sec tk-sec-tint" id="pengajar">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">02</span><h2>Pendidik</h2><a class="tk-more" href="<?= base_url('teachers') ?>">Direktori lengkap →</a></div>
    <div class="tk-faculty">
      <?php foreach ($previewTeachers as $t): ?>
      <div class="tk-fac">
        <?php if (!empty($t['photo'])): ?><img src="<?= esc(u_img($t['photo'])) ?>" alt="<?= esc($t['name'] ?? '') ?>" loading="lazy">
        <?php else: ?><span class="tk-fac-mono"><?= esc(initials($t['name'] ?? '')) ?></span><?php endif; ?>
        <strong><?= esc($t['name'] ?? '') ?></strong>
        <span><?= esc($t['role'] ?? 'Pendidik') ?></span>
        <?php if (!empty($t['education'])): ?><em><?= esc(mb_strimwidth($t['education'], 0, 80, '…')) ?></em><?php endif; ?>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
"""

def b_teachers_strip(s):
    return """
<section class="tk-sec" id="pengajar">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">02</span><h2>Tim pengajar</h2><a class="tk-more" href="<?= base_url('teachers') ?>">Semua →</a></div>
    <div class="tk-tutors">
      <?php foreach ($previewTeachers as $t): ?>
      <div class="tk-tutor">
        <?php if (!empty($t['photo'])): ?><img src="<?= esc(u_img($t['photo'])) ?>" alt="" loading="lazy">
        <?php else: ?><span class="tk-tutor-mono"><?= esc(initials($t['name'] ?? '')) ?></span><?php endif; ?>
        <strong><?= esc($t['name'] ?? '') ?></strong><span><?= esc($t['role'] ?? '') ?></span>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
"""

def b_gallery_strip(s):
    return """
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
"""

def b_fun(s):
    return """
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
"""

def b_news_grid(s):
    return """
<section class="tk-sec tk-sec-tint" id="berita">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">%%IDX%%</span><h2>Berita terbaru</h2><a class="tk-more" href="<?= base_url('news') ?>">Semua berita →</a></div>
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
"""

def b_news_list2(s):
    return """
<section class="tk-sec" id="berita">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">%%IDX%%</span><h2>Kabar &amp; catatan</h2><a class="tk-more" href="<?= base_url('news') ?>">Semua →</a></div>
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
"""

def b_agenda(s):
    return """
<section class="tk-sec" id="agenda">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">%%IDX%%</span><h2>Agenda terdekat</h2><a class="tk-more" href="<?= base_url('agenda') ?>">Kalender →</a></div>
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
"""

def b_quote(s):
    return """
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
"""

def b_newsletter(s):
    return """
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
"""

def b_cta_steps(s):
    return """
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
"""

def b_contact_mini(s):
    return """
<section class="tk-sec" id="kontak">
  <div class="wrap">
    <div class="tk-sec-head"><span class="tk-idx">%%IDX%%</span><h2>Kontak</h2><a class="tk-more" href="<?= base_url('contact') ?>">Halaman kontak →</a></div>
    <div class="tk-contact">
      <div class="tk-k-item"><svg><use href="#i-pin"/></svg><div><h3>Alamat</h3><p><?= esc($contact_address ?: 'Lihat halaman kontak') ?></p></div></div>
      <div class="tk-k-item"><svg><use href="#i-phone"/></svg><div><h3>Telepon</h3><p><?= esc($contact_phone ?: '-') ?></p></div></div>
      <div class="tk-k-item"><svg><use href="#i-mail"/></svg><div><h3>Surel</h3><p><?= esc($contact_email ?: '-') ?></p></div></div>
      <div class="tk-k-item"><svg><use href="#i-clock"/></svg><div><h3>Jam layanan</h3><p><?= esc($contact_hours ?: '-') ?></p></div></div>
    </div>
  </div>
</section>
"""

# ------------------------------------------------------------------ varian (urutan section)
VARIANTS = {
    "modular":   [b_hero_split, b_stats, b_cards, b_fun, b_news_grid, b_cta_steps, b_contact_mini],
    "minimal":   [b_hero_typo, b_numbered, b_news_list2, b_quote, b_cta_steps],
    "course":    [b_hero_split, b_cards, b_teachers_strip, b_news_grid, b_quote, b_cta_steps],
    "university":[b_hero_crest, b_cards, b_faculty, b_cta_steps, b_agenda, b_news_grid],
    "ocean":     [b_hero_dark, b_stats, b_gallery_strip, b_cards, b_news_grid, b_cta_steps],
    "playful":   [b_hero_playful, b_cards, b_fun, b_gallery_strip, b_news_grid, b_cta_steps],
    "newsletter":[b_hero_slider, b_news_grid, b_newsletter, b_agenda, b_cta_steps],
    "dashboard": [b_hero_panel, b_cards, b_agenda, b_news_list2, b_cta_steps],
    "inherit":   [],
}

# ------------------------------------------------------------------ CSS per varian
VAR_CSS = {
    "modular": """
.tk-hero-split{background:linear-gradient(180deg,var(--paper),#fff);padding-block:72px 56px}
.tk-hero-grid{display:grid;grid-template-columns:1.15fr .85fr;gap:40px;align-items:center}
.tk-kicker{display:inline-block;font:600 12px/1 var(--sans);letter-spacing:.12em;text-transform:uppercase;color:var(--red);background:color-mix(in srgb,var(--red) 10%,transparent);padding:7px 12px;border-radius:999px}
.tk-hero h1{font:700 clamp(30px,4.4vw,52px)/1.12 var(--serif);color:var(--ink);margin:14px 0 12px}
.tk-hero h1 em{color:var(--navy);font-style:normal}
.tk-lead{font:400 16px/1.65 var(--sans);color:var(--muted);max-width:56ch}
.tk-cta{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}
.tk-accred{display:inline-block;margin-top:16px;font:600 12px/1 var(--sans);color:var(--navy);border:1px dashed var(--navy);padding:8px 12px;border-radius:8px}
.tk-frame{margin:0;border-radius:calc(var(--rad)*2);overflow:hidden;box-shadow:0 24px 50px -24px rgba(0,0,0,.35)}
.tk-frame img{width:100%;display:block;aspect-ratio:4/3;object-fit:cover}
.tk-frame-art{aspect-ratio:4/3;display:grid;place-items:center;background:var(--navy);color:#fff;font:800 42px/1 var(--serif)}
.tk-hero-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:14px}
.tk-hstat{background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:12px}
.tk-hstat b{display:block;font:800 22px/1 var(--serif);color:var(--navy)}
.tk-hstat b i{font-style:normal;color:var(--red)}
.tk-hstat span{font:500 11px/1.3 var(--sans);color:var(--muted)}
.tk-stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.tk-stat{background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:18px;position:relative}
.tk-stat-n{position:absolute;top:10px;right:12px;font:600 10px/1 var(--mono);color:var(--line)}
.tk-stat b{display:block;font:800 30px/1 var(--serif);color:var(--navy)}
.tk-stat b i{font-style:normal;color:var(--red);font-size:.6em}
.tk-stat span{font:500 12px/1.4 var(--sans);color:var(--muted)}
.tk-sec{padding-block:56px}
.tk-sec-tint{background:var(--paper)}
.tk-sec-head{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:26px}
.tk-idx{font:600 11px/1 var(--mono);color:var(--red);border:1px solid var(--red);border-radius:999px;padding:6px 9px}
.tk-sec-head h2{font:700 clamp(22px,3vw,34px)/1.15 var(--serif);color:var(--ink);margin-right:auto}
.tk-more{font:600 13px/1 var(--sans);color:var(--navy)}
.tk-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-card{display:flex;gap:14px;align-items:flex-start;background:#fff;border:1px solid var(--line);border-radius:calc(var(--rad)*1.6);padding:16px;text-decoration:none;transition:transform .15s,box-shadow .15s}
.tk-card:hover{transform:translateY(-3px);box-shadow:0 16px 34px -18px rgba(0,0,0,.25)}
.tk-card-tile{flex:0 0 46px;height:46px;display:grid;place-items:center;border-radius:var(--rad);font:800 15px/1 var(--sans);color:#fff}
.tk-tile-0{background:var(--navy)}.tk-tile-1{background:var(--red)}.tk-tile-2{background:var(--navy-deep)}.tk-tile-3{background:var(--red-dark)}
.tk-card-body strong{display:block;font:700 15px/1.3 var(--sans);color:var(--ink)}
.tk-card-body span{display:block;font:400 12.5px/1.5 var(--sans);color:var(--muted);margin-top:4px}
.tk-card-go{margin-left:auto;color:var(--line)}
.tk-chip{display:inline-flex;align-items:center;gap:7px;font:600 11px/1 var(--sans);color:var(--red);border:1px solid var(--red);border-radius:999px;padding:7px 11px}
.tk-chip i{width:7px;height:7px;border-radius:50%;background:var(--red);animation:tkPulse 1.6s infinite}
@keyframes tkPulse{50%{opacity:.3}}
.tk-fun{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.tk-fun-item{background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:16px;position:relative}
.tk-fun-n{position:absolute;top:-12px;left:14px;width:26px;height:26px;display:grid;place-items:center;border-radius:999px;background:var(--red);color:#fff;font:700 12px/1 var(--sans)}
.tk-fun-item p{font:500 13.5px/1.55 var(--sans);color:var(--ink);margin-top:8px}
.tk-fun-1{border-top:3px solid var(--navy)}.tk-fun-2{border-top:3px solid var(--red)}.tk-fun-3{border-top:3px solid var(--navy-deep)}
.tk-news{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-news-item{background:#fff;border:1px solid var(--line);border-radius:calc(var(--rad)*1.4);overflow:hidden;text-decoration:none;display:flex;flex-direction:column}
.tk-news-img{display:block;aspect-ratio:16/10;overflow:hidden;background:var(--paper)}
.tk-news-img img{width:100%;height:100%;object-fit:cover}
.tk-news-ph{display:grid;place-items:center;font:800 34px/1 var(--serif);color:var(--navy);background:color-mix(in srgb,var(--navy) 8%,#fff)}
.tk-news-body{padding:14px;display:flex;flex-direction:column;gap:6px}
.tk-news-cat{font:600 10.5px/1 var(--mono);color:var(--red);text-transform:uppercase;letter-spacing:.06em}
.tk-news-body strong{font:700 15px/1.35 var(--sans);color:var(--ink)}
.tk-news-body span:last-child{font:400 12.5px/1.5 var(--sans);color:var(--muted)}
.tk-cta{background:var(--navy);color:#fff;padding-block:56px}
.tk-cta-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start}
.tk-cta h2{font:700 clamp(24px,3.2vw,38px)/1.15 var(--serif);margin:10px 0}
.tk-cta h2 em{color:var(--red);font-style:normal}
.tk-cta .tk-lead{color:rgba(255,255,255,.8)}
.tk-kicker-w{color:#fff;background:rgba(255,255,255,.14)}
.tk-steps{list-style:none;margin:0;padding:0;display:grid;gap:10px}
.tk-steps li{display:flex;gap:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:var(--rad);padding:12px 14px}
.tk-steps li>span{flex:0 0 30px;height:30px;display:grid;place-items:center;border-radius:999px;background:var(--red);color:#fff;font:700 12px/1 var(--sans)}
.tk-steps h3{font:700 14px/1.3 var(--sans);margin:0 0 3px}
.tk-steps p{font:400 12px/1.5 var(--sans);color:rgba(255,255,255,.75);margin:0}
.tk-contact{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.tk-k-item{display:flex;gap:10px;background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:14px}
.tk-k-item svg{width:20px;height:20px;color:var(--red);flex:0 0 20px}
.tk-k-item h3{font:700 13px/1 var(--sans);margin:0 0 4px}
.tk-k-item p{font:400 12.5px/1.5 var(--sans);color:var(--muted);margin:0}
@media(max-width:900px){.tk-hero-grid,.tk-cta-grid{grid-template-columns:1fr}.tk-cards,.tk-news,.tk-fun,.tk-contact,.tk-stats-grid{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.tk-cards,.tk-news,.tk-fun,.tk-contact,.tk-stats-grid{grid-template-columns:1fr}}
""",
    "minimal": """
.tk-hero-typo{padding-block:96px 64px;text-align:center;background:#fff}
.tk-hero-typo h1{font:400 clamp(34px,5vw,60px)/1.08 var(--serif);color:var(--ink);margin:16px 0 14px;letter-spacing:-.01em}
.tk-hero-typo .tk-lead{margin-inline:auto}
.tk-hero-typo .tk-cta{justify-content:center}
.tk-kicker{display:inline-block;font:600 11px/1 var(--mono);letter-spacing:.18em;text-transform:uppercase;color:var(--muted)}
.tk-sec{padding-block:56px}
.tk-sec-head{display:flex;align-items:center;gap:14px;margin-bottom:22px;border-bottom:1px solid var(--line);padding-bottom:12px}
.tk-idx{font:600 11px/1 var(--mono);color:var(--red)}
.tk-sec-head h2{font:600 clamp(20px,2.6vw,30px)/1.2 var(--serif);color:var(--ink);margin-right:auto}
.tk-more{font:500 12.5px/1 var(--sans);color:var(--muted)}
.tk-rows{display:grid}
.tk-row{display:flex;align-items:center;gap:18px;padding:18px 4px;border-top:1px solid var(--line);text-decoration:none}
.tk-row:hover{background:var(--paper)}
.tk-row-n{font:500 12px/1 var(--mono);color:var(--muted)}
.tk-row-t{margin-right:auto}
.tk-row-t strong{display:block;font:600 16px/1.3 var(--sans);color:var(--ink)}
.tk-row-t span{font:400 13px/1.5 var(--sans);color:var(--muted)}
.tk-row-a{width:18px;height:18px;color:var(--line)}
.tk-news2{display:grid;grid-template-columns:1fr 1fr;gap:0 32px}
.tk-news2-item{padding:16px 4px;border-top:1px solid var(--line);text-decoration:none;display:block}
.tk-news2-item span{display:block;font:500 11px/1 var(--mono);color:var(--muted);margin-bottom:6px}
.tk-news2-item strong{font:600 15.5px/1.4 var(--sans);color:var(--ink)}
.tk-news2-item:hover strong{color:var(--navy)}
.tk-quote{padding-block:64px;background:var(--paper)}
.tk-quote blockquote{font:400 clamp(19px,2.6vw,27px)/1.5 var(--serif);color:var(--ink);margin:0 0 14px;max-width:60ch}
.tk-quote cite{font:500 13px/1 var(--sans);color:var(--muted);font-style:normal}
.tk-cta{background:var(--ink);color:#fff;padding-block:56px}
.tk-cta-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px}
.tk-cta h2{font:600 clamp(22px,3vw,34px)/1.2 var(--serif);margin:10px 0}
.tk-cta h2 em{color:var(--red);font-style:normal}
.tk-cta .tk-lead{color:rgba(255,255,255,.75)}
.tk-kicker-w{color:rgba(255,255,255,.7);font:600 11px/1 var(--mono);letter-spacing:.16em;text-transform:uppercase}
.tk-steps{list-style:none;margin:0;padding:0;display:grid;gap:8px}
.tk-steps li{display:flex;gap:12px;border-top:1px solid rgba(255,255,255,.16);padding:12px 2px}
.tk-steps li>span{font:500 12px/1.6 var(--mono);color:var(--red)}
.tk-steps h3{font:600 14px/1.3 var(--sans);margin:0 0 3px}
.tk-steps p{font:400 12px/1.5 var(--sans);color:rgba(255,255,255,.7);margin:0}
@media(max-width:800px){.tk-cta-grid,.tk-news2{grid-template-columns:1fr}}
""",
    "course": """
.tk-hero-split{padding-block:72px 56px}
.tk-hero-grid{display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center}
.tk-kicker{display:inline-block;font:700 11.5px/1 var(--sans);letter-spacing:.1em;text-transform:uppercase;color:#fff;background:var(--navy);padding:8px 13px;border-radius:999px}
.tk-hero h1{font:800 clamp(30px,4.2vw,50px)/1.12 var(--sans);color:var(--ink);margin:14px 0 12px}
.tk-hero h1 em{color:var(--red);font-style:normal}
.tk-lead{font:400 16px/1.65 var(--sans);color:var(--muted);max-width:56ch}
.tk-cta{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}
.tk-accred{display:inline-block;margin-top:16px;font:600 12px/1 var(--sans);color:var(--navy);border:1px dashed var(--navy);padding:8px 12px;border-radius:8px}
.tk-frame{margin:0;border-radius:calc(var(--rad)*1.8);overflow:hidden;box-shadow:0 22px 44px -22px rgba(0,0,0,.3)}
.tk-frame img{width:100%;display:block;aspect-ratio:4/3;object-fit:cover}
.tk-frame-art{aspect-ratio:4/3;display:grid;place-items:center;background:var(--navy);color:#fff;font:800 40px/1 var(--sans)}
.tk-hero-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:10px;margin-top:14px}
.tk-hstat{background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:12px}
.tk-hstat b{display:block;font:800 22px/1 var(--sans);color:var(--navy)}
.tk-hstat b i{font-style:normal;color:var(--red)}
.tk-hstat span{font:500 11px/1.3 var(--sans);color:var(--muted)}
.tk-sec{padding-block:56px}
.tk-sec-tint{background:var(--paper)}
.tk-sec-head{display:flex;align-items:center;gap:14px;flex-wrap:wrap;margin-bottom:26px}
.tk-idx{font:700 11px/1 var(--sans);color:#fff;background:var(--red);border-radius:999px;padding:7px 10px}
.tk-sec-head h2{font:800 clamp(22px,3vw,34px)/1.15 var(--sans);color:var(--ink);margin-right:auto}
.tk-more{font:700 13px/1 var(--sans);color:var(--navy)}
.tk-chip{display:inline-flex;align-items:center;gap:7px;font:700 11px/1 var(--sans);color:var(--red);border:1.5px solid var(--red);border-radius:999px;padding:7px 12px}
.tk-chip i{width:7px;height:7px;border-radius:50%;background:var(--red);animation:tkPulse 1.6s infinite}
@keyframes tkPulse{50%{opacity:.3}}
.tk-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-card{display:flex;gap:14px;background:#fff;border:1px solid var(--line);border-radius:calc(var(--rad)*1.4);padding:16px;text-decoration:none;transition:transform .15s,box-shadow .15s}
.tk-card:hover{transform:translateY(-3px);box-shadow:0 16px 34px -18px rgba(0,0,0,.25)}
.tk-card-tile{flex:0 0 46px;height:46px;display:grid;place-items:center;border-radius:var(--rad);font:800 15px/1 var(--sans);color:#fff}
.tk-tile-0{background:var(--navy)}.tk-tile-1{background:var(--red)}.tk-tile-2{background:var(--navy-deep)}.tk-tile-3{background:var(--red-dark)}
.tk-card-body strong{display:block;font:700 15px/1.3 var(--sans);color:var(--ink)}
.tk-card-body span{display:block;font:400 12.5px/1.5 var(--sans);color:var(--muted);margin-top:4px}
.tk-card-go{margin-left:auto;color:var(--line)}
.tk-tutors{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.tk-tutor{background:#fff;border:1px solid var(--line);border-radius:calc(var(--rad)*1.4);padding:18px;text-align:center}
.tk-tutor img,.tk-tutor-mono{width:64px;height:64px;border-radius:50%;object-fit:cover;display:grid;place-items:center;margin:0 auto 10px;background:var(--navy);color:#fff;font:800 20px/1 var(--sans)}
.tk-tutor strong{display:block;font:700 14px/1.3 var(--sans);color:var(--ink)}
.tk-tutor span{font:400 12px/1.4 var(--sans);color:var(--muted)}
.tk-news{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-news-item{background:#fff;border:1px solid var(--line);border-radius:calc(var(--rad)*1.2);overflow:hidden;text-decoration:none;display:flex;flex-direction:column}
.tk-news-img{display:block;aspect-ratio:16/10;overflow:hidden;background:var(--paper)}
.tk-news-img img{width:100%;height:100%;object-fit:cover}
.tk-news-ph{display:grid;place-items:center;font:800 32px/1 var(--sans);color:var(--navy);background:color-mix(in srgb,var(--navy) 8%,#fff)}
.tk-news-body{padding:14px;display:flex;flex-direction:column;gap:6px}
.tk-news-cat{font:700 10.5px/1 var(--sans);color:var(--red);text-transform:uppercase;letter-spacing:.06em}
.tk-news-body strong{font:700 15px/1.35 var(--sans);color:var(--ink)}
.tk-news-body span:last-child{font:400 12.5px/1.5 var(--sans);color:var(--muted)}
.tk-quote{padding-block:60px;background:var(--paper)}
.tk-quote blockquote{font:600 clamp(19px,2.6vw,27px)/1.5 var(--sans);color:var(--ink);margin:0 0 14px;max-width:60ch}
.tk-quote cite{font:500 13px/1 var(--sans);color:var(--muted);font-style:normal}
.tk-cta{background:var(--navy-deep);color:#fff;padding-block:56px}
.tk-cta-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start}
.tk-cta h2{font:800 clamp(24px,3.2vw,38px)/1.15 var(--sans);margin:10px 0}
.tk-cta h2 em{color:var(--red);font-style:normal}
.tk-cta .tk-lead{color:rgba(255,255,255,.8)}
.tk-kicker-w{color:#fff;background:rgba(255,255,255,.16)}
.tk-steps{list-style:none;margin:0;padding:0;display:grid;gap:10px}
.tk-steps li{display:flex;gap:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:var(--rad);padding:12px 14px}
.tk-steps li>span{flex:0 0 30px;height:30px;display:grid;place-items:center;border-radius:999px;background:var(--red);color:#fff;font:700 12px/1 var(--sans)}
.tk-steps h3{font:700 14px/1.3 var(--sans);margin:0 0 3px}
.tk-steps p{font:400 12px/1.5 var(--sans);color:rgba(255,255,255,.75);margin:0}
@media(max-width:900px){.tk-hero-grid,.tk-cta-grid{grid-template-columns:1fr}.tk-cards,.tk-news,.tk-tutors{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.tk-cards,.tk-news,.tk-tutors{grid-template-columns:1fr}}
""",
    "university": """
.tk-hero-crest{padding-block:80px 60px;text-align:center;background:linear-gradient(180deg,var(--paper),#fff)}
.tk-crest-box{max-width:760px}
.tk-crest{width:76px;height:76px;margin-bottom:14px}
.tk-hero-crest h1{font:700 clamp(30px,4.4vw,50px)/1.15 var(--serif);color:var(--ink);margin:0 0 8px}
.tk-crest-sub{font:500 15px/1.6 var(--sans);color:var(--muted);letter-spacing:.04em}
.tk-hero-crest .tk-cta{justify-content:center}
.tk-kicker{display:inline-block;font:600 11px/1 var(--mono);letter-spacing:.16em;text-transform:uppercase;color:var(--red)}
.tk-lead{font:400 15.5px/1.65 var(--sans);color:var(--muted)}
.tk-cta{display:flex;gap:10px;flex-wrap:wrap;margin-top:20px}
.tk-crest-stats{display:grid;grid-template-columns:repeat(4,1fr);gap:1px;background:var(--line);border:1px solid var(--line);border-radius:var(--rad);overflow:hidden;margin-top:34px}
.tk-crest-stats>div{background:#fff;padding:16px 10px}
.tk-crest-stats b{display:block;font:700 26px/1 var(--serif);color:var(--navy)}
.tk-crest-stats b i{font-style:normal;color:var(--red);font-size:.6em}
.tk-crest-stats span{font:500 11.5px/1.3 var(--sans);color:var(--muted)}
.tk-sec{padding-block:56px}
.tk-sec-tint{background:var(--paper)}
.tk-sec-head{display:flex;align-items:center;gap:14px;margin-bottom:26px}
.tk-idx{font:600 11px/1 var(--mono);color:var(--red)}
.tk-sec-head h2{font:700 clamp(22px,3vw,34px)/1.2 var(--serif);color:var(--ink);margin-right:auto}
.tk-more{font:600 13px/1 var(--sans);color:var(--navy)}
.tk-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-card{display:flex;gap:14px;background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:16px;text-decoration:none}
.tk-card:hover{border-color:var(--navy)}
.tk-card-tile{flex:0 0 44px;height:44px;display:grid;place-items:center;border-radius:var(--rad);font:700 14px/1 var(--serif);color:#fff;background:var(--navy)}
.tk-tile-1{background:var(--red)}.tk-tile-2{background:var(--navy-deep)}.tk-tile-3{background:var(--red-dark)}
.tk-card-body strong{display:block;font:700 15px/1.3 var(--serif);color:var(--ink)}
.tk-card-body span{display:block;font:400 12.5px/1.5 var(--sans);color:var(--muted);margin-top:4px}
.tk-card-go{margin-left:auto;color:var(--line)}
.tk-faculty{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.tk-fac{background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:18px;text-align:center}
.tk-fac img,.tk-fac-mono{width:70px;height:70px;border-radius:50%;object-fit:cover;display:grid;place-items:center;margin:0 auto 10px;background:var(--navy);color:#fff;font:700 22px/1 var(--serif);border:3px solid var(--red)}
.tk-fac strong{display:block;font:700 14.5px/1.3 var(--serif);color:var(--ink)}
.tk-fac span{display:block;font:500 12px/1.4 var(--sans);color:var(--red);margin-top:2px}
.tk-fac em{display:block;font:400 11.5px/1.5 var(--sans);color:var(--muted);margin-top:6px;font-style:normal}
.tk-agenda{display:grid;gap:10px}
.tk-ag{display:flex;gap:16px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:14px 16px}
.tk-ag-d{flex:0 0 54px;text-align:center;border-right:1px solid var(--line);padding-right:14px}
.tk-ag-d b{display:block;font:700 22px/1 var(--serif);color:var(--navy)}
.tk-ag-d i{font:600 11px/1 var(--sans);color:var(--red);font-style:normal;text-transform:uppercase}
.tk-ag-t{margin-right:auto}
.tk-ag-t strong{display:block;font:700 14.5px/1.3 var(--sans);color:var(--ink)}
.tk-ag-t span{font:400 12.5px/1.5 var(--sans);color:var(--muted)}
.tk-ag-l{font:500 12px/1.4 var(--sans);color:var(--muted)}
.tk-news{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-news-item{background:#fff;border:1px solid var(--line);border-radius:var(--rad);overflow:hidden;text-decoration:none;display:flex;flex-direction:column}
.tk-news-img{display:block;aspect-ratio:16/10;overflow:hidden;background:var(--paper)}
.tk-news-img img{width:100%;height:100%;object-fit:cover}
.tk-news-ph{display:grid;place-items:center;font:700 32px/1 var(--serif);color:var(--navy);background:color-mix(in srgb,var(--navy) 8%,#fff)}
.tk-news-body{padding:14px;display:flex;flex-direction:column;gap:6px}
.tk-news-cat{font:600 10.5px/1 var(--mono);color:var(--red)}
.tk-news-body strong{font:700 15px/1.35 var(--serif);color:var(--ink)}
.tk-news-body span:last-child{font:400 12.5px/1.5 var(--sans);color:var(--muted)}
.tk-cta{background:var(--navy-deep);color:#fff;padding-block:56px}
.tk-cta-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start}
.tk-cta h2{font:700 clamp(24px,3.2vw,38px)/1.2 var(--serif);margin:10px 0}
.tk-cta h2 em{color:var(--red);font-style:normal}
.tk-cta .tk-lead{color:rgba(255,255,255,.8)}
.tk-kicker-w{color:rgba(255,255,255,.8);font:600 11px/1 var(--mono);letter-spacing:.14em;text-transform:uppercase}
.tk-steps{list-style:none;margin:0;padding:0;display:grid;gap:10px}
.tk-steps li{display:flex;gap:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:var(--rad);padding:12px 14px}
.tk-steps li>span{flex:0 0 30px;height:30px;display:grid;place-items:center;border-radius:999px;background:var(--red);color:#fff;font:700 12px/1 var(--sans)}
.tk-steps h3{font:700 14px/1.3 var(--sans);margin:0 0 3px}
.tk-steps p{font:400 12px/1.5 var(--sans);color:rgba(255,255,255,.75);margin:0}
@media(max-width:900px){.tk-cta-grid{grid-template-columns:1fr}.tk-cards,.tk-news,.tk-faculty,.tk-crest-stats{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.tk-cards,.tk-news,.tk-faculty{grid-template-columns:1fr}.tk-crest-stats{grid-template-columns:1fr 1fr}}
""",
    "ocean": """
:root{color-scheme:dark}
body{background:var(--paper);color:var(--ink)}
.tk-hero-dark{position:relative;padding-block:96px 110px;background:linear-gradient(160deg,var(--navy-deep),var(--navy));color:#fff;overflow:hidden}
.tk-wave{position:absolute;bottom:-1px;left:0;width:100%;height:70px}
.tk-hero-dark h1{font:700 clamp(32px,4.6vw,54px)/1.1 var(--serif);margin:14px 0 12px}
.tk-hero-dark .tk-lead{color:rgba(255,255,255,.82)}
.tk-kicker{display:inline-block;font:700 11.5px/1 var(--sans);letter-spacing:.12em;text-transform:uppercase;color:#fff;background:rgba(255,255,255,.16);padding:8px 13px;border-radius:999px}
.tk-cta{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}
.tk-stats{background:var(--paper);padding-block:8px 40px;margin-top:-30px;position:relative}
.tk-stats-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.tk-stat{background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:18px}
.tk-stat b{display:block;font:800 30px/1 var(--sans);color:var(--navy)}
.tk-stat b i{font-style:normal;color:var(--red);font-size:.6em}
.tk-stat span{font:500 12px/1.4 var(--sans);color:var(--muted)}
.tk-sec{padding-block:56px}
.tk-sec-tint{background:color-mix(in srgb,var(--navy) 6%,var(--paper))}
.tk-sec-head{display:flex;align-items:center;gap:14px;margin-bottom:26px}
.tk-idx{font:600 11px/1 var(--mono);color:var(--red)}
.tk-sec-head h2{font:700 clamp(22px,3vw,34px)/1.2 var(--serif);color:var(--ink);margin-right:auto}
.tk-more{font:600 13px/1 var(--sans);color:var(--navy)}
.tk-gal{display:grid;grid-template-columns:repeat(4,1fr);gap:12px}
.tk-gal figure{margin:0;border-radius:var(--rad);overflow:hidden;position:relative;background:var(--navy);aspect-ratio:1}
.tk-gal img{width:100%;height:100%;object-fit:cover;display:block}
.tk-gal-ph{display:grid;place-items:center;color:#fff;font:800 30px/1 var(--sans)}
.tk-gal figcaption{position:absolute;inset-inline:0;bottom:0;background:linear-gradient(transparent,rgba(0,0,0,.7));color:#fff;font:600 11.5px/1.4 var(--sans);padding:22px 10px 9px}
.tk-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-card{display:flex;gap:14px;background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:16px;text-decoration:none}
.tk-card:hover{border-color:var(--navy)}
.tk-card-tile{flex:0 0 44px;height:44px;display:grid;place-items:center;border-radius:var(--rad);font:800 14px/1 var(--sans);color:#fff;background:var(--navy)}
.tk-tile-1{background:var(--red)}.tk-tile-2{background:#155e75}.tk-tile-3{background:var(--red-dark)}
.tk-card-body strong{display:block;font:700 15px/1.3 var(--sans);color:var(--ink)}
.tk-card-body span{display:block;font:400 12.5px/1.5 var(--sans);color:var(--muted);margin-top:4px}
.tk-card-go{margin-left:auto;color:var(--line)}
.tk-news{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-news-item{background:#fff;border:1px solid var(--line);border-radius:var(--rad);overflow:hidden;text-decoration:none;display:flex;flex-direction:column}
.tk-news-img{display:block;aspect-ratio:16/10;overflow:hidden;background:var(--paper)}
.tk-news-img img{width:100%;height:100%;object-fit:cover}
.tk-news-ph{display:grid;place-items:center;font:800 32px/1 var(--sans);color:var(--navy)}
.tk-news-body{padding:14px;display:flex;flex-direction:column;gap:6px}
.tk-news-cat{font:700 10.5px/1 var(--sans);color:var(--red);text-transform:uppercase}
.tk-news-body strong{font:700 15px/1.35 var(--sans);color:var(--ink)}
.tk-news-body span:last-child{font:400 12.5px/1.5 var(--sans);color:var(--muted)}
.tk-cta{background:var(--navy-deep);color:#fff;padding-block:56px}
.tk-cta-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start}
.tk-cta h2{font:700 clamp(24px,3.2vw,38px)/1.2 var(--serif);margin:10px 0}
.tk-cta h2 em{color:var(--red);font-style:normal}
.tk-cta .tk-lead{color:rgba(255,255,255,.8)}
.tk-kicker-w{color:#fff;background:rgba(255,255,255,.16)}
.tk-steps{list-style:none;margin:0;padding:0;display:grid;gap:10px}
.tk-steps li{display:flex;gap:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:var(--rad);padding:12px 14px}
.tk-steps li>span{flex:0 0 30px;height:30px;display:grid;place-items:center;border-radius:999px;background:var(--red);color:#fff;font:700 12px/1 var(--sans)}
.tk-steps h3{font:700 14px/1.3 var(--sans);margin:0 0 3px}
.tk-steps p{font:400 12px/1.5 var(--sans);color:rgba(255,255,255,.75);margin:0}
@media(max-width:900px){.tk-cta-grid{grid-template-columns:1fr}.tk-cards,.tk-news,.tk-gal,.tk-stats-grid{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.tk-cards,.tk-news,.tk-gal{grid-template-columns:1fr}.tk-stats-grid{grid-template-columns:1fr 1fr}}
""",
    "playful": """
.tk-hero-playful{position:relative;padding-block:80px 70px;overflow:hidden;background:color-mix(in srgb,var(--navy) 7%,#fff)}
.tk-blob{position:absolute;border-radius:50%;filter:blur(2px);opacity:.5}
.tk-blob-1{width:220px;height:220px;background:var(--red);top:-70px;right:-60px}
.tk-blob-2{width:150px;height:150px;background:var(--navy);bottom:-50px;left:-40px}
.tk-play-box{display:grid;grid-template-columns:1.1fr .9fr;gap:36px;align-items:center;position:relative}
.tk-kicker{display:inline-block;font:800 12px/1 var(--sans);letter-spacing:.08em;text-transform:uppercase;color:#fff;background:var(--red);padding:9px 14px;border-radius:999px}
.tk-hero-playful h1{font:800 clamp(32px,4.6vw,54px)/1.1 var(--sans);color:var(--ink);margin:14px 0 12px}
.tk-hero-playful h1 em{color:var(--navy);font-style:normal}
.tk-lead{font:500 16px/1.6 var(--sans);color:var(--muted);max-width:52ch}
.tk-cta{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}
.tk-play-cards{display:grid;gap:12px}
.tk-play-card{display:flex;align-items:center;gap:12px;background:#fff;border-radius:22px;padding:14px 18px;box-shadow:0 14px 30px -16px rgba(0,0,0,.25);transform:rotate(-1.5deg)}
.tk-play-card:nth-child(2){transform:rotate(1.5deg)}
.tk-play-card{font:800 20px/1 var(--sans);color:#fff;width:56px;height:56px;flex:0 0 56px;display:grid;place-items:center;border-radius:18px}
.tk-play-card em{font:700 14px/1.2 var(--sans);font-style:normal;color:var(--ink)}
.tk-pc-0{background:var(--red)}.tk-pc-1{background:var(--navy)}.tk-pc-2{background:#f59e0b}
.tk-play-card{display:flex}
.tk-sec{padding-block:56px}
.tk-sec-head{display:flex;align-items:center;gap:14px;margin-bottom:26px}
.tk-idx{font:800 11px/1 var(--sans);color:#fff;background:var(--navy);border-radius:999px;padding:8px 11px}
.tk-sec-head h2{font:800 clamp(22px,3vw,34px)/1.15 var(--sans);color:var(--ink);margin-right:auto}
.tk-more{font:800 13px/1 var(--sans);color:var(--red)}
.tk-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.tk-card{display:flex;gap:14px;background:#fff;border-radius:24px;padding:18px;text-decoration:none;box-shadow:0 14px 30px -18px rgba(0,0,0,.22)}
.tk-card-tile{flex:0 0 52px;height:52px;display:grid;place-items:center;border-radius:18px;font:800 16px/1 var(--sans);color:#fff}
.tk-tile-0{background:var(--navy)}.tk-tile-1{background:var(--red)}.tk-tile-2{background:#f59e0b}.tk-tile-3{background:#10b981}
.tk-card-body strong{display:block;font:800 15px/1.3 var(--sans);color:var(--ink)}
.tk-card-body span{display:block;font:500 12.5px/1.5 var(--sans);color:var(--muted);margin-top:4px}
.tk-card-go{margin-left:auto;color:var(--line)}
.tk-fun{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-fun-item{background:#fff;border-radius:24px;padding:20px 16px 16px;position:relative;box-shadow:0 14px 30px -18px rgba(0,0,0,.22)}
.tk-fun-n{position:absolute;top:-14px;left:16px;width:30px;height:30px;display:grid;place-items:center;border-radius:999px;background:var(--red);color:#fff;font:800 13px/1 var(--sans)}
.tk-fun-item p{font:600 13.5px/1.55 var(--sans);color:var(--ink);margin-top:8px}
.tk-fun-1{box-shadow:0 14px 30px -18px rgba(0,0,0,.22),inset 0 3px 0 var(--navy)}
.tk-fun-2{box-shadow:0 14px 30px -18px rgba(0,0,0,.22),inset 0 3px 0 var(--red)}
.tk-fun-3{box-shadow:0 14px 30px -18px rgba(0,0,0,.22),inset 0 3px 0 #f59e0b}
.tk-gal{display:grid;grid-template-columns:repeat(4,1fr);gap:14px}
.tk-gal figure{margin:0;border-radius:22px;overflow:hidden;position:relative;aspect-ratio:1;background:var(--navy)}
.tk-gal img{width:100%;height:100%;object-fit:cover;display:block}
.tk-gal-ph{display:grid;place-items:center;color:#fff;font:800 30px/1 var(--sans)}
.tk-gal figcaption{position:absolute;inset-inline:0;bottom:0;background:linear-gradient(transparent,rgba(0,0,0,.65));color:#fff;font:700 11.5px/1.4 var(--sans);padding:22px 10px 9px}
.tk-news{display:grid;grid-template-columns:repeat(3,1fr);gap:16px}
.tk-news-item{background:#fff;border-radius:24px;overflow:hidden;text-decoration:none;display:flex;flex-direction:column;box-shadow:0 14px 30px -18px rgba(0,0,0,.22)}
.tk-news-img{display:block;aspect-ratio:16/10;overflow:hidden}
.tk-news-img img{width:100%;height:100%;object-fit:cover}
.tk-news-ph{display:grid;place-items:center;font:800 34px/1 var(--sans);color:var(--navy);background:color-mix(in srgb,var(--navy) 10%,#fff)}
.tk-news-body{padding:15px;display:flex;flex-direction:column;gap:6px}
.tk-news-cat{font:800 10.5px/1 var(--sans);color:var(--red);text-transform:uppercase}
.tk-news-body strong{font:800 15px/1.35 var(--sans);color:var(--ink)}
.tk-news-body span:last-child{font:500 12.5px/1.5 var(--sans);color:var(--muted)}
.tk-cta{background:var(--navy);color:#fff;padding-block:56px;border-radius:34px 34px 0 0}
.tk-cta-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start}
.tk-cta h2{font:800 clamp(24px,3.2vw,38px)/1.15 var(--sans);margin:10px 0}
.tk-cta h2 em{color:#fcd34d;font-style:normal}
.tk-cta .tk-lead{color:rgba(255,255,255,.85)}
.tk-kicker-w{color:#fff;background:rgba(255,255,255,.2)}
.tk-steps{list-style:none;margin:0;padding:0;display:grid;gap:10px}
.tk-steps li{display:flex;gap:12px;background:rgba(255,255,255,.1);border-radius:18px;padding:12px 14px}
.tk-steps li>span{flex:0 0 30px;height:30px;display:grid;place-items:center;border-radius:999px;background:#fcd34d;color:var(--navy-deep);font:800 12px/1 var(--sans)}
.tk-steps h3{font:800 14px/1.3 var(--sans);margin:0 0 3px}
.tk-steps p{font:500 12px/1.5 var(--sans);color:rgba(255,255,255,.8);margin:0}
@media(max-width:900px){.tk-play-box,.tk-cta-grid{grid-template-columns:1fr}.tk-cards,.tk-news,.tk-fun,.tk-gal{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.tk-cards,.tk-news,.tk-fun,.tk-gal{grid-template-columns:1fr}}
""",
    "newsletter": """
.tk-hero-slider{padding-block:76px 60px;background:linear-gradient(120deg,color-mix(in srgb,var(--navy) 90%,#000),var(--navy));color:#fff;position:relative;overflow:hidden}
.tk-slider-box{display:grid;grid-template-columns:1.1fr .9fr;gap:40px;align-items:center}
.tk-kicker{display:inline-block;font:700 11.5px/1 var(--sans);letter-spacing:.1em;text-transform:uppercase;color:#fff;background:rgba(255,255,255,.18);padding:8px 13px;border-radius:999px}
.tk-hero-slider h1{font:800 clamp(30px,4.2vw,50px)/1.12 var(--sans);margin:14px 0 12px}
.tk-hero-slider .tk-lead{color:rgba(255,255,255,.85)}
.tk-cta{display:flex;gap:10px;flex-wrap:wrap;margin-top:22px}
.tk-slider-side{aspect-ratio:4/3;border-radius:calc(var(--rad)*2);overflow:hidden;background:rgba(255,255,255,.1);display:grid;place-items:center}
.tk-slider-side img{width:100%;height:100%;object-fit:cover}
.tk-slider-art{font:800 44px/1 var(--sans);color:rgba(255,255,255,.6)}
.tk-sec{padding-block:56px}
.tk-sec-tint{background:var(--paper)}
.tk-sec-head{display:flex;align-items:center;gap:14px;margin-bottom:26px}
.tk-idx{font:700 11px/1 var(--sans);color:#fff;background:var(--red);border-radius:999px;padding:7px 10px}
.tk-sec-head h2{font:800 clamp(22px,3vw,34px)/1.15 var(--sans);color:var(--ink);margin-right:auto}
.tk-more{font:700 13px/1 var(--sans);color:var(--navy)}
.tk-news{display:grid;grid-template-columns:repeat(3,1fr);gap:14px}
.tk-news-item{background:#fff;border:1px solid var(--line);border-radius:calc(var(--rad)*1.3);overflow:hidden;text-decoration:none;display:flex;flex-direction:column}
.tk-news-img{display:block;aspect-ratio:16/10;overflow:hidden;background:var(--paper)}
.tk-news-img img{width:100%;height:100%;object-fit:cover}
.tk-news-ph{display:grid;place-items:center;font:800 32px/1 var(--sans);color:var(--navy)}
.tk-news-body{padding:14px;display:flex;flex-direction:column;gap:6px}
.tk-news-cat{font:700 10.5px/1 var(--sans);color:var(--red);text-transform:uppercase}
.tk-news-body strong{font:700 15px/1.35 var(--sans);color:var(--ink)}
.tk-news-body span:last-child{font:400 12.5px/1.5 var(--sans);color:var(--muted)}
.tk-newsletter{padding-block:52px;background:var(--paper)}
.tk-nl-box{display:grid;grid-template-columns:1.2fr .8fr;gap:30px;align-items:center;background:#fff;border:2px solid var(--navy);border-radius:calc(var(--rad)*2);padding:30px 32px}
.tk-nl-box h2{font:800 clamp(20px,2.8vw,30px)/1.2 var(--sans);color:var(--ink);margin:0 0 8px}
.tk-nl-box p{font:400 14px/1.6 var(--sans);color:var(--muted);margin:0}
.tk-nl-form{display:grid;gap:10px;justify-items:start}
.tk-nl-note{font:500 12.5px/1.4 var(--sans);color:var(--muted)}
.tk-agenda{display:grid;gap:10px}
.tk-ag{display:flex;gap:16px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:14px 16px}
.tk-ag-d{flex:0 0 54px;text-align:center;border-right:1px solid var(--line);padding-right:14px}
.tk-ag-d b{display:block;font:800 22px/1 var(--sans);color:var(--navy)}
.tk-ag-d i{font:700 11px/1 var(--sans);color:var(--red);font-style:normal;text-transform:uppercase}
.tk-ag-t{margin-right:auto}
.tk-ag-t strong{display:block;font:700 14.5px/1.3 var(--sans);color:var(--ink)}
.tk-ag-t span{font:400 12.5px/1.5 var(--sans);color:var(--muted)}
.tk-ag-l{font:500 12px/1.4 var(--sans);color:var(--muted)}
.tk-cta{background:var(--navy-deep);color:#fff;padding-block:56px}
.tk-cta-grid{display:grid;grid-template-columns:1fr 1fr;gap:40px;align-items:start}
.tk-cta h2{font:800 clamp(24px,3.2vw,38px)/1.15 var(--sans);margin:10px 0}
.tk-cta h2 em{color:var(--red);font-style:normal}
.tk-cta .tk-lead{color:rgba(255,255,255,.8)}
.tk-kicker-w{color:#fff;background:rgba(255,255,255,.16)}
.tk-steps{list-style:none;margin:0;padding:0;display:grid;gap:10px}
.tk-steps li{display:flex;gap:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:var(--rad);padding:12px 14px}
.tk-steps li>span{flex:0 0 30px;height:30px;display:grid;place-items:center;border-radius:999px;background:var(--red);color:#fff;font:700 12px/1 var(--sans)}
.tk-steps h3{font:700 14px/1.3 var(--sans);margin:0 0 3px}
.tk-steps p{font:400 12px/1.5 var(--sans);color:rgba(255,255,255,.75);margin:0}
@media(max-width:900px){.tk-slider-box,.tk-nl-box,.tk-cta-grid{grid-template-columns:1fr}.tk-news{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.tk-news{grid-template-columns:1fr}}
""",
    "dashboard": """
.tk-hero-panel{padding-block:64px 40px;background:var(--paper)}
.tk-panel{background:#fff;border:1px solid var(--line);border-radius:calc(var(--rad)*1.6);padding:28px;box-shadow:0 18px 40px -26px rgba(0,0,0,.25)}
.tk-panel-hero{display:grid;grid-template-columns:1.1fr .9fr;gap:30px;align-items:center}
.tk-kicker{display:inline-block;font:700 11px/1 var(--mono);letter-spacing:.1em;text-transform:uppercase;color:var(--navy);background:color-mix(in srgb,var(--navy) 10%,#fff);padding:7px 11px;border-radius:6px}
.tk-hero-panel h1{font:800 clamp(28px,4vw,46px)/1.12 var(--sans);color:var(--ink);margin:12px 0 10px}
.tk-lead{font:400 15px/1.6 var(--sans);color:var(--muted);max-width:54ch}
.tk-cta{display:flex;gap:10px;flex-wrap:wrap;margin-top:20px}
.tk-panel-stats{display:grid;grid-template-columns:1fr 1fr;gap:12px}
.tk-pstat{background:var(--paper);border:1px solid var(--line);border-radius:var(--rad);padding:14px}
.tk-pstat span{display:block;font:600 11px/1.3 var(--sans);color:var(--muted);margin-bottom:6px}
.tk-pstat b{font:800 26px/1 var(--sans);color:var(--navy)}
.tk-pstat b i{font-style:normal;color:var(--red);font-size:.6em}
.tk-sec{padding-block:44px}
.tk-sec-head{display:flex;align-items:center;gap:12px;margin-bottom:20px}
.tk-idx{font:700 10.5px/1 var(--mono);color:#fff;background:var(--navy);border-radius:6px;padding:6px 8px}
.tk-sec-head h2{font:800 clamp(19px,2.4vw,28px)/1.2 var(--sans);color:var(--ink);margin-right:auto}
.tk-more{font:700 12.5px/1 var(--sans);color:var(--navy)}
.tk-cards{display:grid;grid-template-columns:repeat(3,1fr);gap:12px}
.tk-card{display:flex;gap:12px;background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:14px;text-decoration:none}
.tk-card:hover{border-color:var(--navy)}
.tk-card-tile{flex:0 0 40px;height:40px;display:grid;place-items:center;border-radius:8px;font:800 13px/1 var(--sans);color:#fff;background:var(--navy)}
.tk-tile-1{background:var(--red)}.tk-tile-2{background:var(--navy-deep)}.tk-tile-3{background:var(--red-dark)}
.tk-card-body strong{display:block;font:700 14px/1.3 var(--sans);color:var(--ink)}
.tk-card-body span{display:block;font:400 12px/1.5 var(--sans);color:var(--muted);margin-top:3px}
.tk-card-go{margin-left:auto;color:var(--line)}
.tk-agenda{display:grid;gap:8px}
.tk-ag{display:flex;gap:14px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:var(--rad);padding:12px 14px}
.tk-ag-d{flex:0 0 48px;text-align:center}
.tk-ag-d b{display:block;font:800 20px/1 var(--sans);color:var(--navy)}
.tk-ag-d i{font:700 10.5px/1 var(--sans);color:var(--red);font-style:normal;text-transform:uppercase}
.tk-ag-t{margin-right:auto}
.tk-ag-t strong{display:block;font:700 13.5px/1.3 var(--sans);color:var(--ink)}
.tk-ag-t span{font:400 12px/1.5 var(--sans);color:var(--muted)}
.tk-ag-l{font:600 11.5px/1.4 var(--sans);color:var(--muted)}
.tk-news2{display:grid;grid-template-columns:1fr 1fr;gap:0 24px}
.tk-news2-item{padding:13px 4px;border-top:1px solid var(--line);text-decoration:none;display:block}
.tk-news2-item span{display:block;font:600 10.5px/1 var(--mono);color:var(--muted);margin-bottom:5px}
.tk-news2-item strong{font:700 14.5px/1.4 var(--sans);color:var(--ink)}
.tk-news2-item:hover strong{color:var(--navy)}
.tk-cta{background:var(--navy-deep);color:#fff;padding-block:52px}
.tk-cta-grid{display:grid;grid-template-columns:1fr 1fr;gap:36px;align-items:start}
.tk-cta h2{font:800 clamp(22px,3vw,34px)/1.18 var(--sans);margin:10px 0}
.tk-cta h2 em{color:var(--red);font-style:normal}
.tk-cta .tk-lead{color:rgba(255,255,255,.8)}
.tk-kicker-w{color:#fff;background:rgba(255,255,255,.16)}
.tk-steps{list-style:none;margin:0;padding:0;display:grid;gap:8px}
.tk-steps li{display:flex;gap:12px;background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.14);border-radius:var(--rad);padding:11px 13px}
.tk-steps li>span{flex:0 0 28px;height:28px;display:grid;place-items:center;border-radius:999px;background:var(--red);color:#fff;font:700 11.5px/1 var(--sans)}
.tk-steps h3{font:700 13.5px/1.3 var(--sans);margin:0 0 3px}
.tk-steps p{font:400 11.5px/1.5 var(--sans);color:rgba(255,255,255,.75);margin:0}
@media(max-width:900px){.tk-panel-hero,.tk-cta-grid{grid-template-columns:1fr}.tk-cards,.tk-news2{grid-template-columns:1fr 1fr}}
@media(max-width:600px){.tk-cards,.tk-news2,.tk-panel-stats{grid-template-columns:1fr}}
""",
    "inherit": "",
}

# ------------------------------------------------------------------ spec 18 tema
SPECS = [
    # slug, judul, inspired, varian, chrome, font (sans, serif), warna, radius, badge, chrome extra
    dict(slug="divi", title="Divi", inspire="Divi (WordPress — visual builder)", variant="modular", chrome="light",
         sans="Plus Jakarta Sans", serif="Lora", primary="#4f46e5", accent="#f59e0b", rad="14px",
         badge="Visual section builder",
         extra="""
.tk-card{border-radius:20px}
.tk-fun-item{border-radius:18px}
.tk-news-item{border-radius:20px}
.tk-cta{background:linear-gradient(120deg,var(--navy-deep),var(--navy))}
"""),
    dict(slug="jevelin", title="Jevelin", inspire="Jevelin (WordPress — WPBakery, SEO-ready)", variant="minimal", chrome="slim",
         sans="Inter", serif="Libre Baskerville", primary="#334155", accent="#0ea5e9", rad="3px",
         badge="40+ shortcode siap pakai",
         extra="""
.tk-row-t strong{font-weight:600}
.tk-quote{border-top:1px solid var(--line)}
"""),
    dict(slug="pallikoodam", title="Pallikoodam", inspire="Pallikoodam (Elementor — kursus + tutor + kalender)", variant="course", chrome="light",
         sans="Nunito Sans", serif="Merriweather", primary="#0f766e", accent="#f59e0b", rad="10px",
         badge="Asesmen, prasyarat & tutor",
         extra="""
.tk-tutor{border-radius:18px}
.tk-tutor img,.tk-tutor-mono{border:3px solid var(--accent)}
"""),
    dict(slug="maxcoach", title="MaxCoach", inspire="MaxCoach (kelas live, Zoom, kuis, pembayaran)", variant="course", chrome="light",
         sans="Manrope", serif="Sora", primary="#4338ca", accent="#fb923c", rad="12px", live_chip="Kelas live + Zoom",
         badge="Kelas live & pembayaran",
         extra="""
.tk-cta{background:linear-gradient(120deg,var(--navy),var(--accent));background:linear-gradient(120deg,var(--navy-deep),var(--navy))}
.tk-card{border-radius:16px}
"""),
    dict(slug="ecademy", title="eCademy", inspire="eCademy (LMS penuh: LearnPress/Tutor, WooCommerce)", variant="course", chrome="light",
         sans="Inter", serif="Source Serif 4", primary="#2563eb", accent="#22c55e", rad="8px", live_chip="LMS + event manager",
         badge="Platform LMS lengkap",
         extra="""
.tk-card{border-radius:12px}
.tk-chip{color:var(--accent);border-color:var(--accent)}
.tk-chip i{background:var(--accent)}
"""),
    dict(slug="kingster", title="Kingster", inspire="Kingster (universitas & kampus, 50+ halaman contoh)", variant="university", chrome="centered",
         sans="Source Sans 3", serif="Playfair Display", primary="#1e3a5f", accent="#c9a227", rad="2px",
         badge="Gaya universitas klasik",
         extra="""
.tk-card{border-radius:2px}
.tk-fac{border-radius:2px}
"""),
    dict(slug="turitor", title="Turitor", inspire="Turitor (ramah pemula, siap LMS, komunitas)", variant="inherit", chrome="light",
         sans="Poppins", serif="Bitter", primary="#059669", accent="#f97316", rad="16px",
         badge="Ramah pemula & komunitas",
         extra="""
.btn{border-radius:999px}
.tk-card,.tk-news-item,.tk-fun-item{border-radius:18px}
.masthead .wrap{border-radius:0}
"""),
    dict(slug="briny", title="Briny", inspire="Briny (sekolah diving/water sports, light & dark mode)", variant="ocean", chrome="dark",
         sans="Outfit", serif="Cormorant Garamond", primary="#0e7490", accent="#38bdf8", rad="6px", dark=True,
         badge="Light & dark mode",
         extra="""
.hero,.sec{transition:none}
.tk-gal figure{border-radius:10px}
"""),
    dict(slug="academix", title="Academix", inspire="Academix (Astro + Tailwind — katalog program, direktori fakultas)", variant="university", chrome="transparent",
         sans="Inter", serif="Fraunces", primary="#0d9488", accent="#6366f1", rad="8px",
         badge="Katalog program + direktori",
         extra="""
.tk-hero-crest{background:linear-gradient(160deg,var(--navy-deep),var(--navy));color:#fff}
.tk-hero-crest h1{color:#fff}
.tk-crest-sub{color:rgba(255,255,255,.8)}
.tk-crest{filter:drop-shadow(0 6px 14px rgba(0,0,0,.35))}
.tk-crest-stats{background:rgba(255,255,255,.16);border-color:rgba(255,255,255,.2)}
.tk-crest-stats>div{background:transparent}
.tk-crest-stats b{color:#fff}
.tk-crest-stats span{color:rgba(255,255,255,.75)}
"""),
    dict(slug="learnhub", title="LearnHub", inspire="LearnHub ( Astro — marketing kursus: rating, sertFit, pricing)", variant="course", chrome="transparent",
         sans="Sora", serif="Manrope", primary="#7c3aed", accent="#a3e635", rad="12px", live_chip="Sertifikat resmi",
         badge="Kursus bersertifikat",
         extra="""
.tk-hero-split{background:linear-gradient(160deg,var(--navy-deep),var(--navy));color:#fff;padding-block:120px 70px}
.tk-hero-split h1{color:#fff}
.tk-hero-split .tk-lead{color:rgba(255,255,255,.85)}
.tk-kicker{background:rgba(255,255,255,.18);color:#fff}
.tk-frame-art{background:rgba(255,255,255,.14)}
.tk-hstat{background:rgba(255,255,255,.1);border-color:rgba(255,255,255,.18)}
.tk-hstat b{color:#fff}
.tk-hstat span{color:rgba(255,255,255,.7)}
.tk-card{border-radius:16px}
"""),
    dict(slug="edulearn", title="Edulearn Education", inspire="Edulearn (HTML — 5 homepage, 4 header, multi halaman)", variant="inherit", chrome="light",
         sans="Public Sans", serif="Roboto Slab", primary="#1e40af", accent="#f97316", rad="6px",
         badge="Multi halaman siap pakai",
         extra="""
.btn{border-radius:8px}
"""),
    dict(slug="shiksha", title="Shiksha", inspire="Shiksha (HTML — halaman login, slider, newsletter footer)", variant="newsletter", chrome="light",
         sans="Mukta", serif="Zilla Slab", primary="#ea580c", accent="#0f766e", rad="8px",
         badge="Newsletter & portal siswa",
         extra="""
.tk-nl-box{border-radius:16px}
"""),
    dict(slug="udema", title="UDEMA", inspire="UDEMA (katalog kursus + keranjang/checkout)", variant="course", chrome="dark",
         sans="Inter", serif="Fraunces", primary="#6d28d9", accent="#f97316", rad="4px", live_chip="Katalog + keranjang",
         badge="Katalog kursus + keranjang",
         extra="""
.tk-card{border-radius:6px}
.tk-card::after{content:'Keranjang';margin-left:auto;align-self:center;font:700 10.5px/1 var(--sans);color:var(--accent);border:1.5px solid var(--accent);border-radius:999px;padding:6px 9px}
.tk-card-go{display:none}
"""),
    dict(slug="kids-pro", title="Kids Pro", inspire="Kids Pro (TK & SD — parallax, ikon, penuh warna)", variant="playful", chrome="pill",
         sans="Baloo 2", serif="Quicksand", primary="#f97316", accent="#ec4899", rad="24px",
         badge="TK & sekolah dasar",
         extra="""
.btn{border-radius:999px;font-weight:800}
"""),
    dict(slug="little-ones", title="Little Ones", inspire="Little Ones (Bootstrap — one-page daycare, 4 preset warna)", variant="playful", chrome="pill",
         sans="Quicksand", serif="Quicksand", primary="#f472b6", accent="#34d399", rad="28px",
         badge="One-page daycare",
         extra="""
.btn{border-radius:999px;font-weight:700}
.tk-hero-playful{background:color-mix(in srgb,var(--navy) 5%,#fff)}
"""),
    dict(slug="educan", title="Educan", inspire="Educan (Bootstrap — situs pelatihan kecil + halaman shop)", variant="course", chrome="light",
         sans="Work Sans", serif="Zilla Slab", primary="#16a34a", accent="#ea580c", rad="8px", live_chip="Kursus + shop",
         badge="Pelatihan & shop",
         extra="""
.tk-card::after{content:'Shop';margin-left:auto;align-self:center;font:700 10.5px/1 var(--sans);color:var(--accent);border:1.5px solid var(--accent);border-radius:999px;padding:6px 9px}
.tk-card-go{display:none}
"""),
    dict(slug="academics", title="Academics", inspire="Academics (HTML — 30+ halaman, kampus jual kursus online)", variant="university", chrome="centered",
         sans="Lato", serif="Libre Caslon Text", primary="#800020", accent="#d4af37", rad="2px", paper="#faf6ef",
         badge="Kit kampus lengkap",
         extra="""
.tk-hero-crest{background:linear-gradient(180deg,var(--paper),#fff)}
"""),
    dict(slug="smart", title="Smart", inspire="Smart (Bootstrap — UI dashboard administrasi sekolah)", variant="dashboard", chrome="slim",
         sans="Inter", serif="Inter", primary="#334155", accent="#3b82f6", rad="10px",
         badge="UI dashboard sekolah",
         extra="""
.tk-panel{border-radius:14px}
"""),
]

# ------------------------------------------------------------------ mesin generator
def build_tokens(s):
    p, a = s["primary"], s["accent"]
    dark = s.get("dark", False)
    if dark:
        return {
            "--navy": p, "--navy-deep": darken(p, .45), "--navy-ink": darken(p, .3),
            "--red": a, "--red-dark": darken(a, .25),
            "--ink": "#e8f1f8", "--muted": "#9fb3c8",
            "--line": "rgba(255,255,255,.14)", "--line-dark": "rgba(255,255,255,.18)",
            "--paper": s.get("paper", "#0b1b2b"),
            "--serif": f"'{s['serif']}',Georgia,serif",
            "--sans": f"'{s['sans']}',-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif",
            "--mono": "'IBM Plex Mono',ui-monospace,SFMono-Regular,Menlo,monospace",
            "--rad": s["rad"],
        }
    return {
        "--navy": p, "--navy-deep": darken(p, .35), "--navy-ink": darken(p, .18),
        "--red": a, "--red-dark": darken(a, .22),
        "--ink": darken(mix(p, "#1b2434", .55), .1), "--muted": mix(p, "#5b6a84", .5),
        "--line": mix(p, "#e1e7f0", .82), "--line-dark": "rgba(255,255,255,.16)",
        "--paper": s.get("paper", mix(p, "#f6f8fb", .93)),
        "--serif": f"'{s['serif']}',Georgia,'Times New Roman',serif",
        "--sans": f"'{s['sans']}',-apple-system,'Segoe UI',Roboto,Helvetica,Arial,sans-serif",
        "--mono": "'IBM Plex Mono',ui-monospace,SFMono-Regular,Menlo,monospace",
        "--rad": s["rad"],
    }

def fonts_url(s):
    fams = []
    for fam in dict.fromkeys([s["sans"], s["serif"]]):
        fams.append(fam.replace(" ", "+") + ":wght@400;500;600;700;800")
    return "https://fonts.googleapis.com/css2?" + "&".join("family=" + f for f in fams) + "&display=swap"

def recolor(text, s):
    """Ganti warna lambang/default nusantara jadi warna tema (header & footer)."""
    p, a = s["primary"], s["accent"]
    for old in ("#17356B", "#17356b"):
        text = text.replace(old, p)
    for old in ("#D22630", "#d22630"):
        text = text.replace(old, a)
    return text

def build_header(s):
    h = recolor(BASE_HEADER, s)
    h = re.sub(r"https://fonts\.googleapis\.com/css2\?[^\"']+", fonts_url(s), h, count=1)
    h = re.sub(r'(<meta name="theme-color" content=")[^"]+', r"\g<1>" + s["primary"], h, count=1)
    # favicon inline SVG: warna rect & circle
    h = h.replace("fill='%2317356B'", "fill='%23" + s["primary"].lstrip("#") + "'")
    h = h.replace("fill='%23D22630'", "fill='%23" + s["accent"].lstrip("#") + "'")
    return h

def build_home(s):
    builders = VARIANTS[s["variant"]]
    if not builders:
        return None  # warisi home nusantara
    parts = [PROLOGUE.replace("%%BADGE%%", php_str(s["badge"]))]
    idx = 0
    for b in builders:
        sec = b(s)
        idx += 1
        sec = sec.replace("%%IDX%%", f"{idx:02d}")
        parts.append(sec)
    parts.append("\n</main>\n\n<?= $this->include(theme_view('layouts/footer')) ?>\n")
    return "".join(parts)

def build_css(s):
    tokens = build_tokens(s)
    tok_css = ":root{\n" + "".join(f"  {k}:{v};\n" for k, v in tokens.items()) + "}\n"
    chrome = CHROME[s["chrome"]]
    var = VAR_CSS[s["variant"]]
    extra = s.get("extra", "")
    header = (
        f"\n\n/* ================= TEMA: {s['title']} =================\n"
        f"/* Inspirasi: {s['inspire']} — artikel Colorlib 18 school templates */\n"
        f"@import url('{fonts_url(s)}');\n\n"
    )
    return BASE_CSS + header + tok_css + "\n/* chrome */" + chrome + "\n/* varian */" + var + "\n/* tema */" + extra

def minify(css):
    css = re.sub(r"/\*.*?\*/", "", css, flags=re.S)
    css = re.sub(r"\s+", " ", css)
    css = css.replace("{ ", "{").replace(" }", "}").replace("; ", ";")
    css = css.replace(", ", ",").replace(": ", ":")
    return css.strip()

def main():
    made = []
    for s in SPECS:
        vd = OUT_VIEWS / s["slug"]
        pd = OUT_PUB / s["slug"] / "css"
        vd.joinpath("layouts").mkdir(parents=True, exist_ok=True)
        vd.joinpath("pages").mkdir(parents=True, exist_ok=True)
        pd.mkdir(parents=True, exist_ok=True)

        meta = dict(BASE_THEME_JSON)
        meta.update(title=s["title"], description=f"Tema publik bergaya {s['inspire']}.", version="1.0.0")
        (vd / "theme.json").write_text(json.dumps(meta, indent=2, ensure_ascii=False) + "\n", encoding="utf-8")

        (vd / "layouts/header.php").write_text(build_header(s), encoding="utf-8")
        (vd / "layouts/footer.php").write_text(recolor(BASE_FOOTER, s), encoding="utf-8")

        home = build_home(s)
        if home is not None:
            (vd / "pages/home.php").write_text(home, encoding="utf-8")
        elif (vd / "pages/home.php").exists():
            (vd / "pages/home.php").unlink()

        css = build_css(s)
        (pd / "style.css").write_text(css, encoding="utf-8")
        (pd / "style.min.css").write_text(minify(css), encoding="utf-8")
        made.append(s["slug"])
    print("TEMA DIBUAT:", len(made))
    for m in made:
        print(" -", m)

if __name__ == "__main__":
    main()