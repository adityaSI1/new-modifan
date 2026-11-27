<?php
/**
 * View: News & Media Page
 * Variables available:
 * @var array $newsList
 * @var array $categories
 * @var array|null $previewArticle
 * @var string $previewImage
 * @var string $categoryFilter
 * @var string $searchQuery
 * @var string $pageTitle
 */
?>
<style>
.news-reader-backdrop {
  align-items: flex-start;
  overflow-y: auto;
  padding: clamp(18px, 5vh, 52px) 16px;
}
.news-reader-dialog {
  width: min(860px, 100%);
  max-width: 860px !important;
  max-height: calc(100vh - 36px);
  display: flex;
  flex-direction: column;
}
.news-reader-header {
  flex: 0 0 auto;
  padding: 18px 26px;
}
.news-reader-body {
  overflow-y: auto;
  padding: 0 26px 30px;
  overscroll-behavior: contain;
}
.news-reader-meta {
  display: flex;
  align-items: center;
  gap: 9px;
  flex-wrap: wrap;
  color: #64748B;
  font-size: 12px;
}
.news-reader-hero {
  width: 100%;
  max-height: 300px;
  object-fit: cover;
  border-radius: 12px;
  margin: 22px 0 24px;
  background: #EAF2FB;
}
.news-reader-title {
  color: var(--navy);
  font-size: clamp(25px, 4vw, 38px);
  font-weight: 900;
  line-height: 1.15;
  margin: 20px 0 10px;
}
.news-reader-byline {
  color: #64748B;
  font-size: 13px;
  padding-bottom: 20px;
  border-bottom: 1px solid #E2E8F0;
}
.news-reader-excerpt {
  color: #475569;
  font-size: 16px;
  line-height: 1.65;
  font-weight: 600;
  padding: 20px 22px;
  margin: 24px 0;
  background: #F1F7FE;
  border-left: 4px solid #2563EB;
  border-radius: 0 10px 10px 0;
}
.news-reader-content {
  color: #1E293B;
  font-size: 16px;
  line-height: 1.85;
  overflow-wrap: anywhere;
}
.news-reader-content h1, .news-reader-content h2, .news-reader-content h3,
.news-reader-content h4 { color: var(--navy); line-height: 1.3; margin: 1.5em 0 .55em; }
.news-reader-content p { margin: 0 0 1em; }
.news-reader-content ul, .news-reader-content ol { padding-left: 1.5em; margin: 0 0 1em; }
.news-reader-content blockquote { margin: 1.25em 0; padding: 12px 18px; border-left: 4px solid #38BDF8; background: #F8FAFC; color: #475569; }
.news-reader-content img, .news-reader-content video { max-width: 100%; height: auto; border-radius: 8px; }
.news-reader-footer {
  flex: 0 0 auto;
  padding: 16px 26px;
}
@media (max-width: 600px) {
  .news-reader-backdrop { padding: 0; }
  .news-reader-dialog { width: 100%; max-height: 100vh; border-radius: 0; }
  .news-reader-header, .news-reader-body, .news-reader-footer { padding-left: 18px; padding-right: 18px; }
}
</style>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <span>News & Media</span>
      </div>
      <h1 class="page-hero-title">News & Media</h1>
      <p class="page-hero-subtitle">
        Latest updates, stories, and resources from the Indonesia Neuroscience Institute (INI). Discover our research breakthroughs, community initiatives, and media coverage.
      </p>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia"><?= e(__('hero_indonesia_tagline')) ?></div>
      <div class="brain-map-wrapper" style="max-width:340px;">
        <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Brain Map">
      </div>
    </div>
  </div>
</section>

<!-- Sub-navigation Pills -->
<section style="background:#fff; border-bottom:1px solid var(--border-color); padding:12px 0;">
  <div class="container" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>news-media.php" class="btn btn-primary btn-sm">&#128240; News</a>
    <a href="<?= BASE_URL ?>news-media.php#announcements" class="btn btn-secondary btn-sm">&#128227; Announcements</a>
    <a href="<?= BASE_URL ?>news-media.php" class="btn btn-secondary btn-sm">&#128196; Press Releases</a>
    <a href="<?= BASE_URL ?>news-media.php#gallery" class="btn btn-secondary btn-sm">&#128247; Gallery</a>
    <a href="<?= BASE_URL ?>news-media.php#newsletter" class="btn btn-secondary btn-sm">&#9993; Newsletter</a>
  </div>
</section>

<!-- Featured News Carousel Banner -->
<section style="padding:28px 0 10px;">
  <div class="container">
    <div class="card grid-responsive-equal-2col" style="padding:0; overflow:hidden; background:#fff;">
      <div style="background:#092E66; min-height:220px; display:flex; align-items:center; justify-content:center; color:#38BDF8; padding:30px; position:relative;">
        <svg width="100" height="100" fill="none" stroke="currentColor" stroke-width="1.2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
        <span style="position:absolute; bottom:16px; left:20px; font-size:11px; font-weight:800; color:#fff; letter-spacing:1px; text-transform:uppercase;">COLLABORATION &bull; RESEARCH &bull; BETTER LIVES</span>
      </div>
      <div style="padding:32px; display:flex; flex-direction:column; justify-content:center;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:8px;">
          <div>
            <span class="badge badge-research">RESEARCH</span>
            <span style="font-size:11.5px; color:#64748B; margin-left:6px;">Feb 10, 2025</span>
          </div>
          <span style="font-size:12px; color:#94A3B8;">1 / 3</span>
        </div>
        <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:8px; line-height:1.3;">
          INI Strengthens Regional Collaboration in 2025
        </h3>
        <p style="font-size:13px; color:#475569; line-height:1.6; margin-bottom:18px;">
          Expanding partnerships across Asia to advance neuroscience research and education for healthier communities. Joint research groups established with global universities.
        </p>
        <div>
          <button type="button" onclick="openNewsModal('INI Strengthens Regional Collaboration in 2025', 'RESEARCH', 'Feb 10, 2025', 'dr. Irawan Satriotomo, Ph.D., BCMAS', 'The Indonesia Neuroscience Institute has officially established a multilateral scientific consortium uniting researchers, clinical neurologists, and bioinformaticians from across ASEAN. The program focuses on accelerated genomic sequencing and advanced functional MRI mapping to understand unique neurological profiles in regional populations.')" class="btn btn-primary btn-sm">Read More &rarr;</button>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Main News Grid & Sidebar -->
<section class="section" id="newsGrid">
  <div class="container main-sidebar-responsive">
    <!-- Left: Filter & News Grid -->
    <div>
      <!-- Filter bar -->
      <form action="<?= BASE_URL ?>news-media.php" method="GET" style="display:flex; gap:10px; margin-bottom:24px; flex-wrap:wrap;">
        <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="Search news, articles, or keywords..." style="flex:1; min-width:200px; padding:9px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
        <select name="category" style="padding:9px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          <option value="">All Categories</option>
          <option value="Research" <?= $categoryFilter === 'Research' ? 'selected' : '' ?>>Research</option>
          <option value="Community" <?= $categoryFilter === 'Community' ? 'selected' : '' ?>>Community</option>
          <option value="Education" <?= $categoryFilter === 'Education' ? 'selected' : '' ?>>Education</option>
          <option value="Events" <?= $categoryFilter === 'Events' ? 'selected' : '' ?>>Events</option>
        </select>
        <button type="submit" class="btn btn-primary btn-sm">Search</button>
      </form>

      <h3 style="font-size:18px; font-weight:800; color:var(--navy); margin-bottom:16px;">Latest News (<?= count($newsList) ?>)</h3>

      <div class="grid-responsive-equal-2col">
        <?php foreach ($newsList as $n): 
          $cat = strtolower(str_replace(' ', '', $n['category'] ?? $n['cat_name_en'] ?? 'News'));
          $badgeClass = "badge-research";
          if ($cat == 'community') $badgeClass = "badge-community";
          if ($cat == 'education') $badgeClass = "badge-education";
          if ($cat == 'events') $badgeClass = "badge-events";
          if ($cat == 'partnership') $badgeClass = "badge-partnership";
          if ($cat == 'pressrelease') $badgeClass = "badge-press";

          $displayTitle = (($current_lang ?? 'en') === 'id' && !empty($n['title_id'])) ? $n['title_id'] : ($n['title_en'] ?? 'News Title');
          $displayExcerpt = (($current_lang ?? 'en') === 'id' && !empty($n['excerpt_id'])) ? $n['excerpt_id'] : ($n['excerpt_en'] ?? '');
          $displayContent = (($current_lang ?? 'en') === 'id' && !empty($n['content_id'])) ? $n['content_id'] : ($n['content_en'] ?? $displayExcerpt);
        ?>
        <div class="card" style="padding:16px; display:flex; flex-direction:column;">
          <div style="width:100%; height:130px; border-radius:6px; background:#0B3A82; margin-bottom:12px; overflow:hidden; display:flex; align-items:center; justify-content:center; color:#38BDF8;">
            <svg width="40" height="40" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg>
          </div>
          <div>
            <span class="badge <?= $badgeClass ?>"><?= e($n['category'] ?? $n['cat_name_en'] ?? 'News') ?></span>
            <span style="font-size:11px; color:#64748B; margin-left:6px;"><?= date('M d, Y', strtotime($n['publish_date'] ?? date('Y-m-d'))) ?></span>
          </div>
          <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin:6px 0; line-height:1.3;"><?= e($displayTitle) ?></h4>
          <p style="font-size:12px; color:#475569; line-height:1.5; margin-bottom:12px; flex-grow:1;"><?= e($displayExcerpt) ?></p>
          <button type="button" onclick="openNewsModal('<?= e(addslashes($displayTitle)) ?>', '<?= e(addslashes($n['category'] ?? 'News')) ?>', '<?= date('M d, Y', strtotime($n['publish_date'] ?? date('Y-m-d'))) ?>', '<?= e(addslashes($n['author'] ?? 'INI Editorial')) ?>', '<?= e(addslashes($displayContent)) ?>')" style="font-size:12px; font-weight:700; color:var(--blue); background:none; border:none; padding:0; cursor:pointer; text-align:left;">Read More &rarr;</button>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Right Sidebar -->
    <aside id="announcements">
      <!-- Latest Announcements -->
      <div class="card" style="padding:18px; margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
          <h4 style="font-size:14px; font-weight:800; color:var(--navy);">Latest Announcements</h4>
          <a href="#newsGrid" style="font-size:11px; font-weight:700; color:var(--blue);">View All &rarr;</a>
        </div>

        <ul style="list-style:none; font-size:12.5px;">
          <li style="padding:8px 0; border-bottom:1px solid #F1F5F9;">
            <span style="font-size:10px; color:#64748B; display:block;">Mar 01, 2025</span>
            <button type="button" onclick="openNewsModal('Call for Abstracts: INI Annual Scientific Meeting 2025', 'EVENTS', 'Mar 01, 2025', 'Sekretariat INI', 'Panitia Ilmiah INI mengundang peneliti, klinisi, dan mahasiswa untuk menyerahkan abstrak naskah riset neurosains. Abstrak terpilih akan dipublikasikan pada Jurnal Neurosains Indonesia dan dipresentasikan pada simposium utama.')" style="font-weight:700; color:var(--navy); background:none; border:none; padding:0; cursor:pointer; text-align:left;">Call for Abstracts: INI Annual Scientific Meeting 2025 &rarr;</button>
          </li>
          <li style="padding:8px 0; border-bottom:1px solid #F1F5F9;">
            <span style="font-size:10px; color:#64748B; display:block;">Feb 18, 2025</span>
            <button type="button" onclick="openNewsModal('INI Research Grant Program Now Open', 'RESEARCH', 'Feb 18, 2025', 'Komite Hibah INI', 'Pendaftaran program hibah riset insentif INI 2025 resmi dibuka bagi peneliti muda dan spesialis saraf. Total dana hibah disalurkan untuk 10 proposal riset terbaik.')" style="font-weight:700; color:var(--navy); background:none; border:none; padding:0; cursor:pointer; text-align:left;">INI Research Grant Program Now Open &rarr;</button>
          </li>
          <li style="padding:8px 0; border-bottom:1px solid #F1F5F9;">
            <span style="font-size:10px; color:#64748B; display:block;">Feb 05, 2025</span>
            <button type="button" onclick="openNewsModal('Membership Renewal for 2025', 'MEMBERSHIP', 'Feb 05, 2025', 'Keanggotaan INI', 'Diimbau kepada seluruh anggota profesional dan mahasiswa untuk memperpanjang iuran tahunan sebelum 31 Maret 2025 guna mempertahankan akses jurnal dan poin SKP CME.')" style="font-weight:700; color:var(--navy); background:none; border:none; padding:0; cursor:pointer; text-align:left;">Membership Renewal for 2025 &rarr;</button>
          </li>
          <li style="padding:8px 0;">
            <span style="font-size:10px; color:#64748B; display:block;">Jan 20, 2025</span>
            <button type="button" onclick="openNewsModal('Neuroscience Education Initiative Applications Open', 'EDUCATION', 'Jan 20, 2025', 'Divisi Edukasi', 'Program beasiswa pelatihan dan workshop neuroteknologi tingkat lanjut kini dapat didaftarkan oleh mahasiswa kedokteran dan residen spesialis saraf.')" style="font-weight:700; color:var(--navy); background:none; border:none; padding:0; cursor:pointer; text-align:left;">Neuroscience Education Initiative Applications Open &rarr;</button>
          </li>
        </ul>
      </div>

      <!-- Subscribe to Newsletter -->
      <div class="card" id="newsletter" style="padding:18px; margin-bottom:20px; background:var(--very-light-blue);">
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">Subscribe to Our Newsletter</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Get the latest news, events, and updates from INI delivered straight to your inbox.</p>
        <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Terima kasih telah mendaftar newsletter INI!');">
          <input type="email" placeholder="Your email address" required style="width:100%; padding:9px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:12px; margin-bottom:8px;">
          <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">Subscribe</button>
        </form>
        <span style="font-size:10px; color:#94A3B8; margin-top:6px; display:block;">We respect your privacy. Unsubscribe anytime.</span>
      </div>

      <!-- Media Inquiries -->
      <div class="card" style="padding:18px; background:linear-gradient(135deg, #092e66 0%, #1565C0 100%); color:#fff;">
        <h4 style="font-size:14px; font-weight:800; margin-bottom:6px;">Media Inquiries</h4>
        <p style="font-size:11.5px; opacity:0.9; margin-bottom:12px;">For press inquiries, interview requests, or media resources, please contact:</p>
        <div style="font-size:12px; font-weight:700; margin-bottom:12px;">&#9993; media@ini.or.id</div>
        <a href="<?= BASE_URL ?>contact.php" class="btn btn-outline-white btn-sm" style="width:100%;">Contact Media Relations &rarr;</a>
      </div>
    </aside>
  </div>
</section>

<!-- Photo & Video Gallery Slider Preview -->
<section class="section section-bg-light" id="gallery">
  <div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <div>
        <h3 style="font-size:18px; font-weight:800; color:var(--navy);">Photo & Video Gallery</h3>
      </div>
      <button type="button" onclick="openNewsModal('Album Dokumentasi & Galeri Neurosains INI', 'GALLERY', '2025', 'Pusat Dokumentasi INI', 'Galeri dokumentasi lengkap menyajikan album simposium tahunan, rekaman workshop klinis, video tutorial prosedur neuro-radiologi, serta foto kegiatan delegasi internasional INI.')" class="btn btn-secondary btn-sm" style="font-size:11px;">View All Gallery &rarr;</button>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap:12px;">
      <div onclick="openNewsModal('Dokumentasi INI Annual Scientific Meeting', 'GALLERY', 'Nov 2024', 'Dokumentasi INI', 'Album foto dan momen penting pelaksanaan Pertemuan Ilmiah Tahunan Indonesia Neuroscience Institute.')" style="height:100px; border-radius:6px; background:#0B3A82; display:flex; align-items:center; justify-content:center; color:#fff; font-size:11px; font-weight:700; cursor:pointer; text-align:center; padding:8px;">Annual Meeting</div>
      <div onclick="openNewsModal('Video Prosedur Praktikum Neurosains', 'VIDEO', 'Dec 2024', 'Laboratorium INI', 'Rekaman video tutorial penggunaan perangkat EEG dan pemetaan impuls saraf otak.')" style="height:100px; border-radius:6px; background:#1E3A8A; display:flex; align-items:center; justify-content:center; color:#fff; font-size:11px; font-weight:700; cursor:pointer; text-align:center; padding:8px;">&#9654; Lab Video</div>
      <div onclick="openNewsModal('Delegasi Riset Internasional INI', 'GALLERY', 'Jan 2025', 'Humas INI', 'Kunjungan dan penandatanganan kemitraan riset bersama konsorsium neurosains Asia Tenggara.')" style="height:100px; border-radius:6px; background:#0284C7; display:flex; align-items:center; justify-content:center; color:#fff; font-size:11px; font-weight:700; cursor:pointer; text-align:center; padding:8px;">Group Delegation</div>
      <div onclick="openNewsModal('KTT Kesehatan Otak Indonesia', 'SUMMIT', 'Jan 2025', 'Panitia KTT', 'Dokumentasi pertemuan para pemangku kepentingan kesehatan otak nasional di Jakarta.')" style="height:100px; border-radius:6px; background:#0D9488; display:flex; align-items:center; justify-content:center; color:#fff; font-size:11px; font-weight:700; cursor:pointer; text-align:center; padding:8px;">Indonesia Summit</div>
      <div onclick="openNewsModal('Video Workshop Neurostimulasi', 'VIDEO', 'Feb 2025', 'Divisi Pelatihan', 'Video rekaman materi pelatihan aplikasi stimulasi tDCS dan neurorehabilitasi.')" style="height:100px; border-radius:6px; background:#4338CA; display:flex; align-items:center; justify-content:center; color:#fff; font-size:11px; font-weight:700; cursor:pointer; text-align:center; padding:8px;">&#9654; Workshop</div>
      <div onclick="openNewsModal('Hasil Pemetaan Neuroimaging fMRI', 'IMAGING', 'Feb 2025', 'Pusat Neuroimaging', 'Hasil pemetaan jaringan konektivitas fMRI fungsional pada populasi responden Indonesia.')" style="height:100px; border-radius:6px; background:#1E293B; display:flex; align-items:center; justify-content:center; color:#fff; font-size:11px; font-weight:700; cursor:pointer; text-align:center; padding:8px;">Brain Scan MRI</div>
    </div>
  </div>
</section>

<!-- Article Reader Modal -->
<div id="newsReaderModal" class="modal-backdrop news-reader-backdrop" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15,23,42,0.7); z-index:99999; justify-content:center; align-items:center;">
  <div class="modal-dialog news-reader-dialog" style="background:#FFFFFF; border-radius:16px; overflow:hidden; box-shadow:0 25px 50px -12px rgba(0,0,0,0.3);">
    <div class="news-reader-header" style="background:#FFFFFF; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center;">
      <div>
        <span class="badge badge-research" id="newsModalCategory">RESEARCH</span>
        <span id="newsModalDate" class="news-reader-meta">Feb 10, 2025</span>
      </div>
      <button type="button" onclick="closeNewsModal()" style="background:none; border:none; font-size:24px; cursor:pointer; color:#64748B;">&times;</button>
    </div>

    <article class="news-reader-body">
      <img id="newsModalImage" class="news-reader-hero" alt="" style="display:none;">
      <h1 class="news-reader-title" id="newsModalTitle">
        Article Title
      </h1>
      <div class="news-reader-byline">
        Penulis / Contributor: <strong id="newsModalAuthor" style="color:var(--navy);">INI Editorial Team</strong>
      </div>
      <div class="news-reader-excerpt" id="newsModalExcerpt" style="display:none;"></div>
      <div class="news-reader-content" id="newsModalContent">
        Content body goes here.
      </div>
    </article>
    <div class="news-reader-footer" style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #E2E8F0; background:#F8FAFC;">
      <span style="font-size:12px; color:#64748B;">Bagikan Artikel:</span>
      <div style="display:flex; gap:8px;">
        <button type="button" id="copyBtn" onclick="navigator.clipboard.writeText(window.location.href); this.innerText='✓ Tautan Tersalin';" class="btn btn-secondary btn-sm" style="font-size:11px;">
          &#128279; Salin Tautan
        </button>
        <button type="button" onclick="closeNewsModal()" class="btn btn-primary btn-sm">
          Tutup Pembaca
        </button>
      </div>
    </div>
  </div>
</div>

<script>
function openNewsModal(title, category, date, author, content, image, excerpt) {
  document.getElementById('newsModalTitle').innerText = title;
  document.getElementById('newsModalCategory').innerText = (category || 'NEWS').toUpperCase();
  document.getElementById('newsModalDate').innerText = date;
  document.getElementById('newsModalAuthor').innerText = author;
  document.getElementById('newsModalContent').innerHTML = content;
  var imageElement = document.getElementById('newsModalImage');
  imageElement.src = image || '';
  imageElement.style.display = image ? 'block' : 'none';
  var excerptElement = document.getElementById('newsModalExcerpt');
  excerptElement.innerHTML = excerpt || '';
  excerptElement.style.display = excerpt ? 'block' : 'none';
  document.getElementById('newsReaderModal').style.display = 'flex';
  document.body.style.overflow = 'hidden';
}
function closeNewsModal() {
  document.getElementById('newsReaderModal').style.display = 'none';
  document.body.style.overflow = '';
}

<?php if ($previewArticle): ?>
window.addEventListener('DOMContentLoaded', function () {
  openNewsModal(
    <?= json_encode((($current_lang ?? 'en') === 'id' && !empty($previewArticle['title_id'])) ? $previewArticle['title_id'] : ($previewArticle['title_en'] ?? '')) ?>,
    <?= json_encode((($current_lang ?? 'en') === 'id' && !empty($previewArticle['cat_name_id'])) ? $previewArticle['cat_name_id'] : ($previewArticle['cat_name_en'] ?? $previewArticle['category'] ?? 'News')) ?>,
    <?= json_encode($previewArticle['publish_date'] ?? '') ?>,
    <?= json_encode($previewArticle['author'] ?? 'Admin') ?>,
    <?= json_encode((($current_lang ?? 'en') === 'id' && !empty($previewArticle['content_id'])) ? $previewArticle['content_id'] : ($previewArticle['content_en'] ?? $previewArticle['excerpt_en'] ?? '')) ?>,
    <?= json_encode($previewImage) ?>,
    <?= json_encode((($current_lang ?? 'en') === 'id' && !empty($previewArticle['excerpt_id'])) ? $previewArticle['excerpt_id'] : ($previewArticle['excerpt_en'] ?? '')) ?>
  );
});
<?php endif; ?>
</script>

