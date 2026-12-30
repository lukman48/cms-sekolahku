<footer class="foot" id="tentang">
<div class="wrap foot-grid">
<div>
<a class="brand" href="<?= base_url('/') ?>" style="margin-bottom:16px">
<span class="brand-mark" aria-hidden="true"><b><?php
$__fw = preg_split('/\s+/', trim($site_name ?? 'Sekolah Pelita'));
$__fi = '';
foreach ($__fw as $__f) { if ($__f !== '') $__fi .= mb_strtoupper(mb_substr($__f, 0, 1, 'UTF-8')); }
echo esc(mb_substr($__fi, 0, 2, 'UTF-8') ?: 'PL');
?></b></span>
<span><span class="brand-name" style="color:#fff"><?= esc(theme_brand_text() !== '' ? theme_brand_text() : $site_name) ?></span><span class="brand-sub" style="color:#A9A6C4"><?= esc($site_tagline ?: 'Profil Sekolah') ?></span></span>
</a>
<p class="foot-desc"><?= esc($footer_description ?? $site_description ?? $site_tagline) ?></p>
<div class="foot-chips"><span class="hl">Edunic Style</span><span>Coral · Cyan · Indigo</span></div>
</div>
<div>
<div class="foot-h">Jelajahi</div>
<ul class="foot-links">
<li><a href="<?= base_url('/') ?>">Beranda</a></li>
<li><a href="<?= base_url('profile') ?>">Profil sekolah</a></li>
<li><a href="<?= base_url('program') ?>">Program</a></li>
<li><a href="<?= base_url('news') ?>">Berita</a></li>
<li><a href="<?= base_url('#spmb') ?>">Pendaftaran</a></li>
</ul>
</div>
<?php $__fservices = function_exists('theme_setting_links') ? theme_setting_links('footer_services') : []; ?>
<?php if ($__fservices): ?>
<div>
<div class="foot-h">Layanan</div>
<ul class="foot-links">
<?php foreach ($__fservices as $__f): ?><li><a href="<?= esc(theme_nav_url($__f['url'])) ?>"><?= esc($__f['label']) ?></a></li><?php endforeach; ?>
</ul>
</div>
<?php endif; ?>
<?php $__flinks = function_exists('theme_setting_links') ? theme_setting_links('footer_links') : []; ?>
<?php if ($__flinks): ?>
<div>
<div class="foot-h">Tautan</div>
<ul class="foot-links">
<?php foreach ($__flinks as $__f): ?><li><a href="<?= esc(theme_nav_url($__f['url'])) ?>"><?= esc($__f['label']) ?></a></li><?php endforeach; ?>
</ul>
</div>
<?php endif; ?>
<div>
<div class="foot-h">Kontak</div>
<ul class="foot-links">
<?php if (!empty($contact_address)): ?><li><?= esc($contact_address) ?></li><?php endif; ?>
<?php if (!empty($contact_phone)): ?><li><a href="tel:<?= esc(preg_replace('/[^+\d]/', '', $contact_phone)) ?>"><?= esc($contact_phone) ?></a></li><?php endif; ?>
<?php if (!empty($contact_email)): ?><li><a href="mailto:<?= esc($contact_email) ?>"><?= esc($contact_email) ?></a></li><?php endif; ?>
<?php if (!empty($contact_hours)): ?><li><?= esc($contact_hours) ?></li><?php endif; ?>
</ul>
<?php if (!empty($footer_note)): ?><p class="foot-desc" style="margin-top:14px"><?= nl2br(esc($footer_note)) ?></p><?php endif; ?>
</div>
</div>
<div class="foot-bottom">
<div class="wrap">
<span>© <?= date('Y') ?> <?= esc(strtoupper($site_name ?? '')) ?>. Seluruh hak cipta.</span>
<button class="totop" id="totop" aria-label="Kembali ke atas"><svg><use href="#i-up"/></svg></button>
</div>
</div>
</footer>

<div id="lightbox" aria-hidden="true"><figure><img src="" alt="" id="lbFig"><figcaption id="lbCap"></figcaption></figure></div>
<div id="toast" role="status" aria-live="polite"></div>

<script src="<?= theme_asset('js/script.min.js') ?>"></script>
<script>
(function () {
  var meta = document.querySelector('meta[name="csrf-token"]');
  if (!meta) {
    meta = document.createElement('meta');
    meta.name = 'csrf-token';
    meta.content = '<?= esc(csrf_hash()) ?>';
    document.head.appendChild(meta);
  }
  if (!window.fetch || !window.AbortController) return;
  var refreshToken = function () {
    fetch("<?= base_url('csrf-refresh') ?>", { credentials: 'same-origin', cache: 'no-store' })
      .then(function (r) { return r.ok ? r.text() : ''; })
      .then(function (t) { if (t) meta.content = t.trim(); })
      .catch(function () {});
  };
  var idle = window.requestIdleCallback || function (cb) { return setTimeout(cb, 2000); };
  idle(refreshToken);
  document.addEventListener('visibilitychange', function () {
    if (document.visibilityState === 'visible') refreshToken();
  });
})();
</script>
</body>
</html>