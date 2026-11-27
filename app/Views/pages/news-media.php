<?php
/**
 * View: News & Media Page (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var array $newsList
 * @var array $categories
 * @var array|null $previewArticle
 * @var string $previewImage
 * @var string $categoryFilter
 * @var string $searchQuery
 */
$isId = ($current_lang ?? 'en') === 'id';

$safeNewsImg = static function (?string $rawImg, string $fallback): string {
    $img = trim((string)$rawImg);
    if ($img === '' || str_ends_with(strtolower($img), '.svg')) {
        return BASE_URL . $fallback;
    }
    $lower = strtolower($img);
    if (
        str_contains($lower, 'neural-network-bg') ||
        str_contains($lower, 'neuroscience-banner') ||
        str_contains($lower, 'neuroscience-brain-hero') ||
        str_contains($lower, 'bali_neuroscience_hero') ||
        str_contains($lower, 'science_hero_banner') ||
        str_contains($lower, 'about_hero_banner') ||
        str_contains($lower, 'events_hero_banner') ||
        str_contains($lower, 'contact_hero_banner') ||
        str_contains($lower, 'leadership_hero_banner') ||
        str_contains($lower, 'membership_hero_banner') ||
        str_contains($lower, 'programs_hero_banner') ||
        basename($lower) === 'hero_banner.png'
    ) {
        return BASE_URL . $fallback;
    }
    return str_starts_with($img, 'http') ? $img : (BASE_URL . ltrim($img, '/'));
};

$fallbackPhotos = ['assets/images/program_fellowship.jpg', 'assets/images/program_microscope.jpg', 'assets/images/news_hero_banner.png'];

$featuredItem = \App\Models\Article::getFeatured() ?: ($newsList[0] ?? null);
$featTitle    = $featuredItem ? (($isId && !empty($featuredItem['title_id'])) ? $featuredItem['title_id'] : $featuredItem['title_en']) : ($isId ? 'INI Memperkuat Kolaborasi Regional Asia pada 2025' : 'INI Strengthens Regional Collaboration in 2025');
$featExcerpt  = $featuredItem ? (($isId && !empty($featuredItem['excerpt_id'])) ? $featuredItem['excerpt_id'] : ($featuredItem['excerpt_en'] ?? '')) : ($isId ? 'Memperluas kemitraan strategis di Asia guna memajukan riset neurosains.' : 'Expanding partnerships across Asia to advance neuroscience research.');
$featContent  = $featuredItem ? (($isId && !empty($featuredItem['content_id'])) ? $featuredItem['content_id'] : (!empty($featuredItem['content_en']) ? $featuredItem['content_en'] : $featExcerpt)) : $featExcerpt;
$featCat      = $featuredItem ? strtoupper($featuredItem['category'] ?? 'RESEARCH') : 'RESEARCH';
$featDate     = $featuredItem ? date('M d, Y', strtotime($featuredItem['publish_date'] ?? 'now')) : 'Feb 10, 2025';
$featAuthor   = $featuredItem['author'] ?? 'Humas INI';
$featImage    = $safeNewsImg($featuredItem['image'] ?? '', 'assets/images/news_hero_banner.png');
?>
<div class="home-arch ini-subpage">

  <!-- 1. Atmospheric Subpage Hero -->
  <section class="ini-te-subhero">
    <div class="ini-te-hero-media" aria-hidden="true">
      <div class="ini-te-hero-slide is-active">
        <img src="<?= BASE_URL ?>assets/images/news_hero_banner.png" alt="">
      </div>
    </div>
    <div class="ini-te-hero-scrim" aria-hidden="true"></div>

    <div class="ini-te-wrap">
      <div class="ini-te-breadcrumbs">
        <a href="<?= BASE_URL ?>"><?= $isId ? 'Beranda' : 'Home' ?></a>
        <span>/</span>
        <span><?= $isId ? 'Berita &amp; Media' : 'News &amp; Media' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines">
        <?= $isId ? '<span class="ini-te-accent">Warta</span>, Riset &amp; Media INI' : '<span class="ini-te-accent">News</span>, Research &amp; Media' ?>
      </h1>
      <p class="ini-te-bordered-copy">
        <?= $isId
          ? 'Liputan terobosan ilmu saraf, siaran pers resmi, kebijakan kesehatan otak nasional, dan dokumentasi kegiatan INI.'
          : 'Stay informed with clinical discoveries, institutional press releases, policy milestones, and symposium highlights.' ?>
      </p>
    </div>
  </section>

  <!-- Sticky Category Subnav -->
  <div class="ini-te-subnav-bar">
    <div class="ini-te-wrap">
      <div class="ini-te-subnav-pills">
        <a href="<?= BASE_URL ?>news-media" class="ini-te-subnav-link <?= empty($categoryFilter) ? 'is-active' : '' ?>"><i class="bi bi-newspaper" aria-hidden="true"></i><?= $isId ? 'Semua Berita' : 'All News' ?></a>
        <a href="<?= BASE_URL ?>news-media?category=PRESS+RELEASE" class="ini-te-subnav-link <?= strcasecmp($categoryFilter ?? '', 'PRESS RELEASE') === 0 ? 'is-active' : '' ?>"><i class="bi bi-file-earmark-text" aria-hidden="true"></i><?= $isId ? 'Siaran Pers' : 'Press Releases' ?></a>
        <a href="#announcements" class="ini-te-subnav-link"><i class="bi bi-bell" aria-hidden="true"></i><?= $isId ? 'Pengumuman' : 'Announcements' ?></a>
        <a href="#gallery" class="ini-te-subnav-link"><i class="bi bi-images" aria-hidden="true"></i><?= $isId ? 'Galeri' : 'Gallery' ?></a>
        <a href="#newsletter" class="ini-te-subnav-link"><i class="bi bi-envelope" aria-hidden="true"></i><?= $isId ? 'Buletin' : 'Newsletter' ?></a>
      </div>
    </div>
  </div>

  <!-- 2. Main Editorial Body -->
  <section class="ini-te-section pt-4">
    <div class="ini-te-wrap">

      <!-- Featured News Spotlight Card -->
      <div class="ini-te-panel-glass mb-5" data-ini-reveal>
        <div class="row g-4 align-items-center">
          <div class="col-12 col-lg-7">
            <div class="ini-te-stack-card" style="aspect-ratio: 16 / 9;">
              <img src="<?= e($featImage) ?>" alt="<?= e($featTitle) ?>">
              <div class="ini-te-stack-caption">
                <span class="ini-te-outline-badge"><?= $isId ? 'BERITA UTAMA' : 'FEATURED DISPATCH' ?> &middot; <?= e($featCat) ?></span>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-5">
            <div class="small fw-semibold mb-2" style="color:var(--ini-accent-soft);"><?= e($featDate) ?> &middot; <?= e($featAuthor) ?></div>
            <h2 class="h3 fw-bold text-white mb-3"><?= e($featTitle) ?></h2>
            <p class="ini-te-bordered-copy mb-4"><?= e($featExcerpt) ?></p>
            <button type="button" class="ini-te-btn ini-te-btn-primary w-100"
              onclick="openNewsModal(<?= htmlspecialchars(json_encode($featTitle), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featCat), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featDate), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featAuthor), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featContent), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featImage), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featExcerpt), ENT_QUOTES) ?>)">
              <span><?= $isId ? 'Baca Artikel Lengkap' : 'Read Full Article' ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </button>
          </div>
        </div>
      </div>

      <!-- Filter & Search Bar (Fixed method="GET"!) -->
      <form action="<?= BASE_URL ?>news-media" method="GET" class="ini-te-filter-bar" data-ini-reveal>
        <div class="row g-2 align-items-center">
          <div class="col-12 col-lg-5">
            <input type="text" name="q" value="<?= e($searchQuery) ?>" class="ini-te-input" placeholder="<?= $isId ? 'Cari berita, artikel riset, atau kata kunci...' : 'Search news, articles, or keywords...' ?>">
          </div>
          <div class="col-12 col-sm-6 col-lg-3">
            <select name="category" class="ini-select-arch">
              <option value=""><?= $isId ? 'Semua Kategori' : 'All Categories' ?></option>
              <option value="RESEARCH" <?= $categoryFilter === 'RESEARCH' ? 'selected' : '' ?>>Research</option>
              <option value="COMMUNITY" <?= $categoryFilter === 'COMMUNITY' ? 'selected' : '' ?>>Community</option>
              <option value="EDUCATION" <?= $categoryFilter === 'EDUCATION' ? 'selected' : '' ?>>Education</option>
              <option value="EVENTS" <?= $categoryFilter === 'EVENTS' ? 'selected' : '' ?>>Events</option>
              <option value="PARTNERSHIP" <?= $categoryFilter === 'PARTNERSHIP' ? 'selected' : '' ?>>Partnership</option>
              <option value="PRESS RELEASE" <?= $categoryFilter === 'PRESS RELEASE' ? 'selected' : '' ?>>Press Release</option>
            </select>
          </div>
          <div class="col-12 col-sm-6 col-lg-2">
            <select name="tag" class="ini-select-arch">
              <option value=""><?= $isId ? 'Semua Topik' : 'All Topics' ?></option>
              <option value="Stroke">Stroke</option>
              <option value="Alzheimer">Alzheimer</option>
              <option value="Plasticity">Brain Plasticity</option>
            </select>
          </div>
          <div class="col-12 col-lg-2 d-flex gap-2">
            <button type="submit" class="ini-te-btn ini-te-btn-primary w-100 py-2">
              <i class="bi bi-search" aria-hidden="true"></i>
              <span><?= $isId ? 'Cari' : 'Search' ?></span>
            </button>
          </div>
        </div>
      </form>

      <!-- News Grid + Sidebar -->
      <div class="row g-4">
        <div class="col-12 col-lg-8">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <h3 class="h5 fw-bold text-white mb-0"><?= $isId ? 'Berita &amp; Siaran Pers Terbaru' : 'Latest Dispatches' ?></h3>
            <?php if (!empty($searchQuery) || !empty($categoryFilter)): ?>
              <a href="<?= BASE_URL ?>news-media" class="ini-te-link" style="font-size:12px;">Reset Filter</a>
            <?php endif; ?>
          </div>

          <div class="ini-te-grid-2" data-ini-stagger>
            <?php foreach ($newsList as $nIdx => $newsItem):
              $cat = strtoupper($newsItem['category'] ?? ($newsItem['cat_name_en'] ?? 'NEWS'));
              $thumb = $safeNewsImg($newsItem['image'] ?? '', $fallbackPhotos[$nIdx % count($fallbackPhotos)]);
              $displayTitle = ($isId && !empty($newsItem['title_id'])) ? $newsItem['title_id'] : ($newsItem['title_en'] ?? 'News Title');
              $displayExcerpt = ($isId && !empty($newsItem['excerpt_id'])) ? $newsItem['excerpt_id'] : ($newsItem['excerpt_en'] ?? '');
              $displayContent = ($isId && !empty($newsItem['content_id'])) ? $newsItem['content_id'] : (!empty($newsItem['content_en']) ? $newsItem['content_en'] : ($displayExcerpt . ' Laporan selengkapnya dipublikasikan melalui kanal resmi Indonesia Neuroscience Institute.'));
              $displayDate = date('M d, Y', strtotime($newsItem['publish_date'] ?? date('Y-m-d')));
              $itemAuthor = $newsItem['author'] ?? 'INI Editorial Team';
            ?>
            <article class="ini-te-showcase-card" data-ini-stagger-item>
              <div class="ini-te-showcase-thumb">
                <img src="<?= e($thumb) ?>" alt="<?= e($displayTitle) ?>" loading="lazy">
                <span class="ini-te-profile-tag"><?= e($displayDate) ?></span>
              </div>
              <div class="ini-te-showcase-body">
                <div>
                  <h4 class="ini-te-showcase-title"><?= e($displayTitle) ?></h4>
                  <p class="small mb-0" style="color:var(--ini-text-muted-light); line-height:1.55;"><?= e($displayExcerpt) ?></p>
                </div>
                <div class="ini-te-showcase-footer">
                  <span class="ini-te-outline-badge"><?= e($cat) ?></span>
                  <button type="button" class="btn btn-sm p-0 border-0 bg-transparent ini-te-link" style="font-size:12px;"
                    onclick="openNewsModal(<?= htmlspecialchars(json_encode($displayTitle), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($cat), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($displayDate), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($itemAuthor), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($displayContent), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($thumb), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($displayExcerpt), ENT_QUOTES) ?>)">
                    <span><?= $isId ? 'Baca Selengkapnya' : 'Read More' ?></span>
                    <span aria-hidden="true">&rarr;</span>
                  </button>
                </div>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
        </div>

        <aside class="col-12 col-lg-4 d-flex flex-column gap-4">
          <!-- Announcements -->
          <div class="ini-te-panel" id="announcements" data-ini-reveal>
            <span class="ini-te-kicker mb-2"><?= $isId ? 'PENGUMUMAN RESMI' : 'ANNOUNCEMENTS' ?></span>
            <h4 class="h6 fw-bold text-white mb-3"><?= $isId ? 'Papan Informasi Terkini' : 'Latest Notices' ?></h4>
            <div class="d-flex flex-column gap-3">
              <button type="button" class="ini-te-panel-glass p-3 text-start w-100" onclick="openNewsModal('Call for Abstracts: INI Annual Scientific Meeting 2025', 'EVENTS', 'Mar 01, 2025', 'Sekretariat INI', 'Panitia Ilmiah INI mengundang peneliti, klinisi, dan mahasiswa untuk menyerahkan abstrak naskah riset neurosains.')">
                <div class="small fw-bold" style="color:var(--ini-accent-soft); font-size:10.5px;">MAR 01, 2025</div>
                <div class="small fw-semibold text-white">Call for Abstracts: INI Annual Scientific Meeting 2025 &rarr;</div>
              </button>
              <button type="button" class="ini-te-panel-glass p-3 text-start w-100" onclick="openNewsModal('INI Research Grant Program Now Open', 'RESEARCH', 'Feb 18, 2025', 'Komite Hibah INI', 'Pendaftaran program hibah riset insentif INI 2025 resmi dibuka bagi peneliti muda dan spesialis saraf.')">
                <div class="small fw-bold" style="color:var(--ini-accent-soft); font-size:10.5px;">FEB 18, 2025</div>
                <div class="small fw-semibold text-white">INI Research Grant Program Now Open &rarr;</div>
              </button>
              <button type="button" class="ini-te-panel-glass p-3 text-start w-100" onclick="openNewsModal('Membership Renewal for 2025', 'MEMBERSHIP', 'Feb 05, 2025', 'Keanggotaan INI', 'Diimbau kepada seluruh anggota profesional dan mahasiswa untuk memperpanjang iuran tahunan guna mempertahankan akses jurnal dan poin SKP CME.')">
                <div class="small fw-bold" style="color:var(--ini-accent-soft); font-size:10.5px;">FEB 05, 2025</div>
                <div class="small fw-semibold text-white">Membership Renewal Notice 2025 &rarr;</div>
              </button>
            </div>
          </div>

          <!-- Inline Newsletter (Zero alert()!) -->
          <div class="ini-te-panel-glass" id="newsletter" data-ini-reveal>
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-envelope-fill" aria-hidden="true"></i></span>
            <h4 class="h6 fw-bold text-white mb-2"><?= $isId ? 'Berlangganan Buletin INI' : 'Subscribe to Our Newsletter' ?></h4>
            <p class="ini-te-subcopy small mb-3">
              <?= $isId ? 'Berita ilmiah terbaru, jadwal workshop ber-SKP, dan siaran pers langsung ke email Anda.' : 'Research dispatches, CME dates, and press updates directly to your inbox.' ?>
            </p>
            <form class="ini-subpage-newsletter-form d-flex flex-column gap-2" data-success-msg="<?= e($isId ? 'Terima kasih telah mendaftar buletin resmi INI!' : 'Subscribed to official INI Newsletter!') ?>">
              <input type="email" class="ini-te-input" placeholder="<?= $isId ? 'Alamat email Anda...' : 'Your email address' ?>" required>
              <button type="submit" class="ini-te-btn ini-te-btn-primary w-100 py-2">
                <span><?= $isId ? 'Berlangganan' : 'Subscribe' ?></span>
              </button>
            </form>
            <div class="ini-newsletter-feedback" role="status" aria-live="polite"></div>
          </div>

          <!-- Media Inquiries -->
          <div class="ini-te-panel" data-ini-reveal>
            <h4 class="h6 fw-bold text-white mb-2"><?= $isId ? 'Pertanyaan Media &amp; Pers' : 'Media &amp; Press Inquiries' ?></h4>
            <p class="ini-te-subcopy small mb-3">
              <?= $isId ? 'Untuk wawancara pakar, materi pers, atau peliputan resmi simposium INI:' : 'For expert interviews, official statements, and press accreditation:' ?>
            </p>
            <div class="small fw-semibold text-info mb-3"><i class="bi bi-envelope me-2" aria-hidden="true"></i>media@ini.or.id</div>
            <a href="<?= BASE_URL ?>contact" class="ini-te-btn ini-te-btn-ghost w-100 py-2">
              <span><?= $isId ? 'Hubungi Hubungan Media' : 'Contact Media Relations' ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </aside>
      </div>

      <!-- Photo Gallery (Clean Photography) -->
      <div class="pt-5 mt-3" id="gallery" data-ini-reveal>
        <div class="d-flex align-items-center justify-content-between mb-4">
          <div>
            <span class="ini-te-kicker"><?= $isId ? 'DOKUMENTASI' : 'ARCHIVES' ?></span>
            <h3 class="h4 fw-bold text-white mb-0"><?= $isId ? 'Galeri Foto &amp; Video Ilmiah' : 'Scientific Media Gallery' ?></h3>
          </div>
        </div>
        <div class="ini-te-grid-4" data-ini-stagger>
          <?php
          $galleryItems = [
              ['img' => 'assets/images/program_fellowship.jpg', 'title' => 'INI Clinical MRI & Neuroimaging Team', 'tag' => 'GALLERY'],
              ['img' => 'assets/images/program_microscope.jpg', 'title' => 'Laboratory Neural Circuit Microscopy', 'tag' => 'VIDEO'],
              ['img' => 'assets/images/news_hero_banner.png', 'title' => 'National Brain Health Symposium', 'tag' => 'GALLERY'],
              ['img' => 'assets/images/program_microscope.jpg', 'title' => 'Connectome & Functional Brain Exhibition', 'tag' => 'IMAGING'],
          ];
          foreach ($galleryItems as $gi): ?>
          <button type="button" class="ini-te-stack-card p-0 text-start" style="aspect-ratio: 4/3; cursor:pointer;" data-ini-stagger-item
            onclick="openNewsModal(<?= htmlspecialchars(json_encode($gi['title']), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($gi['tag']), ENT_QUOTES) ?>, '2025', 'Dokumentasi INI', 'Arsip dokumentasi resmi kegiatan simposium, pelatihan laboratorium, dan konferensi nasional Indonesia Neuroscience Institute.', '<?= BASE_URL . e($gi['img']) ?>', '')">
            <img src="<?= BASE_URL . e($gi['img']) ?>" alt="<?= e($gi['title']) ?>" loading="lazy">
            <div class="ini-te-stack-caption">
              <span class="ini-te-stack-tag"><?= e($gi['tag']) ?></span>
            </div>
          </button>
          <?php endforeach; ?>
        </div>
      </div>

    </div>
  </section>

</div>

<!-- Interactive News Reader Modal -->
<div id="newsReaderModal" class="ini-te-modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="newsModalTitle">
  <div class="ini-te-modal-dialog">
    <div style="background:#FFFFFF; padding:18px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center;">
      <div>
        <span class="badge bg-primary text-white fw-bold" id="newsModalCategory" style="font-size:10px;">RESEARCH</span>
        <span id="newsModalDate" class="small text-secondary ms-2 fw-semibold">Feb 10, 2025</span>
      </div>
      <button type="button" onclick="closeNewsModal()" class="ini-vision-close position-static" aria-label="<?= $isId ? 'Tutup' : 'Close' ?>">&times;</button>
    </div>

    <div class="p-4" style="max-height:72vh; overflow-y:auto;">
      <img id="newsModalImage" src="<?= BASE_URL ?>assets/images/program_fellowship.jpg" alt="News hero" style="width:100%; max-height:220px; object-fit:cover; border-radius:8px; margin-bottom:16px; display:none;">
      <h3 class="h5 fw-bold mb-2" style="color:#082B5A;" id="newsModalTitle">Article Title</h3>
      <div class="small text-secondary mb-3"><?= $isId ? 'Penulis:' : 'Author:' ?> <strong id="newsModalAuthor" style="color:#082B5A;">INI Editorial Team</strong></div>
      <div class="p-3 rounded-2 mb-3 small fw-semibold" style="background:#EFF6FF; border-left:3px solid #1565C0; color:#082B5A; display:none;" id="newsModalExcerpt"></div>
      <div class="small" style="color:#334155; line-height:1.7;" id="newsModalContent">Content</div>
    </div>

    <div class="px-4 py-3 bg-light border-top d-flex justify-content-end gap-2">
      <button type="button" onclick="closeNewsModal()" class="btn btn-primary btn-sm px-4" style="background:#1565C0; border-color:#1565C0;">
        <?= $isId ? 'Tutup' : 'Close' ?>
      </button>
    </div>
  </div>
</div>

<script>
function openNewsModal(title, category, date, author, content, image, excerpt) {
  document.getElementById('newsModalTitle').innerText = title || 'Article';
  document.getElementById('newsModalCategory').innerText = (category || 'NEWS').toUpperCase();
  document.getElementById('newsModalDate').innerText = date || '';
  document.getElementById('newsModalAuthor').innerText = author || 'INI Editorial Team';

  var contentEl = document.getElementById('newsModalContent');
  if (content && (content.indexOf('<p>') !== -1 || content.indexOf('<div>') !== -1 || content.indexOf('<br>') !== -1)) {
    contentEl.innerHTML = content;
  } else {
    contentEl.innerText = content || '';
  }

  var imgEl = document.getElementById('newsModalImage');
  if (image) {
    imgEl.src = image;
    imgEl.style.display = 'block';
  } else {
    imgEl.style.display = 'none';
  }

  var excEl = document.getElementById('newsModalExcerpt');
  if (excerpt) {
    excEl.innerText = excerpt;
    excEl.style.display = 'block';
  } else {
    excEl.style.display = 'none';
  }

  document.getElementById('newsReaderModal').style.display = 'flex';
}
function closeNewsModal() {
  document.getElementById('newsReaderModal').style.display = 'none';
}
document.getElementById('newsReaderModal')?.addEventListener('click', function(e) {
  if (e.target === this) closeNewsModal();
});
<?php if (!empty($previewArticle)):
  $pTitle   = ($isId && !empty($previewArticle['title_id'])) ? $previewArticle['title_id'] : ($previewArticle['title_en'] ?? 'Article Preview');
  $pExcerpt = ($isId && !empty($previewArticle['excerpt_id'])) ? $previewArticle['excerpt_id'] : ($previewArticle['excerpt_en'] ?? '');
  $pContent = ($isId && !empty($previewArticle['content_id'])) ? $previewArticle['content_id'] : (!empty($previewArticle['content_en']) ? $previewArticle['content_en'] : $pExcerpt);
  $pDate    = date('M d, Y', strtotime($previewArticle['publish_date'] ?? date('Y-m-d')));
  $pCat     = $previewArticle['category'] ?? 'NEWS';
  $pAuthor  = $previewArticle['author'] ?? 'INI Editorial Team';
  $pImg     = $safeNewsImg($previewArticle['image'] ?? '', '');
?>
document.addEventListener('DOMContentLoaded', function() {
  openNewsModal(<?= json_encode($pTitle) ?>, <?= json_encode($pCat) ?>, <?= json_encode($pDate) ?>, <?= json_encode($pAuthor) ?>, <?= json_encode($pContent) ?>, <?= json_encode($pImg) ?>, <?= json_encode($pExcerpt) ?>);
});
<?php endif; ?>
</script>
