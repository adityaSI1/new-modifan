<?php
$pageTitle = "Media Library & Translation Management";
require_once __DIR__ . '/admin_header.php';

use App\Models\Setting;
use App\Models\Article;
use App\Models\Page;

$mediaItems = [
    [
        'id' => 1,
        'name' => 'hero-banner-ini-2025.jpg',
        'src' => 'assets/images/hero-brain.svg',
        'type' => 'JPG (Image)',
        'dimensions' => '1920 × 1080 px',
        'size' => '1.2 MB',
        'date' => '25 May 2025, 14:32',
        'author' => 'Dr. Sari Wulandari',
        'category' => 'Hero Banners',
        'alt' => 'Indonesia Neuroscience Institute - Advancing neuroscience for a healthier Indonesia',
        'caption' => 'Advancing neuroscience through research, education, and innovation.',
        'used_in' => ['Homepage (Hero Section)', 'About Page', 'News Post'],
        'translations' => [
            'title_en' => 'Advancing Neuroscience for a Healthier Indonesia',
            'title_id' => 'Memajukan Neurosains untuk Indonesia yang Lebih Sehat',
            'subtitle_en' => 'Research. Education. Innovation for a Brighter Tomorrow.',
            'subtitle_id' => 'Riset. Edukasi. Inovasi untuk Masa Depan yang Lebih Cerah.',
            'summary_en' => 'Indonesia Neuroscience Institute (INI) drives collaborative research, education, and innovation towards better brain health for all.',
            'summary_id' => 'Indonesia Neuroscience Institute (INI) mendorong kolaborasi riset, edukasi, dan inovasi untuk kesehatan otak yang lebih baik bagi semua.',
            'btn_en' => 'Learn More',
            'btn_id' => 'Pelajari Selengkapnya',
            'body_en' => 'Join our community in building a healthier Indonesia through neuroscience.',
            'body_id' => 'Bergabunglah dengan komunitas kami untuk membangun Indonesia yang lebih sehat melalui neurosains.'
        ]
    ],
    [
        'id' => 2,
        'name' => 'team-research.jpg',
        'src' => 'assets/images/article-1.svg',
        'type' => 'JPG (Image)',
        'dimensions' => '1600 × 1067 px',
        'size' => '980 KB',
        'date' => '20 May 2025',
        'author' => 'Dr. Sari Wulandari',
        'category' => 'Team Photos',
        'alt' => 'INI Research Division Team Meeting',
        'caption' => 'INI researchers during monthly collaborative review.',
        'used_in' => ['About Page', 'Research Page'],
        'translations' => [
            'title_en' => 'INI Collaborative Research Team',
            'title_id' => 'Tim Riset Kolaboratif INI',
            'subtitle_en' => 'Multidisciplinary Clinical and Basic Neuroscience',
            'subtitle_id' => 'Neurosains Klinis dan Dasar Multidisiplin',
            'summary_en' => 'Leading clinicians, scientists, and engineers dedicated to neural discovery.',
            'summary_id' => 'Klinisi, ilmuwan, dan insinyur terkemuka yang berdedikasi untuk penemuan saraf.',
            'btn_en' => 'View Team',
            'btn_id' => 'Lihat Tim',
            'body_en' => 'Our research network spans over 15 universities across Indonesia.',
            'body_id' => 'Jaringan riset kami mencakup lebih dari 15 universitas di seluruh Indonesia.'
        ]
    ],
    [
        'id' => 3,
        'name' => 'event-neuroscience-forum.jpg',
        'src' => 'assets/images/article-2.svg',
        'type' => 'JPG (Image)',
        'dimensions' => '1920 × 1080 px',
        'size' => '1.5 MB',
        'date' => '18 May 2025',
        'author' => 'Admin',
        'category' => 'Events',
        'alt' => 'Young Neuroscientist Forum 2025',
        'caption' => 'Annual symposium gathering next-gen neuroscience leaders.',
        'used_in' => ['Events Page', 'Homepage'],
        'translations' => [
            'title_en' => 'Young Neuroscientist Forum 2025',
            'title_id' => 'Forum Neurosaintis Muda 2025',
            'subtitle_en' => 'Empowering Future Brain Scientists',
            'subtitle_id' => 'Memberdayakan Calon Ilmuwan Otak Masa Depan',
            'summary_en' => 'Annual scientific symposium featuring workshops, keynotes, and poster sessions.',
            'summary_id' => 'Simposium ilmiah tahunan yang menampilkan lokakarya, pidato utama, dan sesi poster.',
            'btn_en' => 'Register Now',
            'btn_id' => 'Daftar Sekarang',
            'body_en' => 'Open for undergraduate, postgraduate, and early-career neuroscientists.',
            'body_id' => 'Terbuka untuk mahasiswa S1, pascasarjana, dan neurosaintis pemula.'
        ]
    ],
    [
        'id' => 4,
        'name' => 'publication-cover.jpg',
        'src' => 'assets/images/article-3.svg',
        'type' => 'JPG (Image)',
        'dimensions' => '1220 × 1680 px',
        'size' => '850 KB',
        'date' => '12 May 2025',
        'author' => 'Dr. Thomas Lee',
        'category' => 'Publications',
        'alt' => 'Neuroscience in Indonesia: Progress and Opportunities',
        'caption' => 'Special report on national neuroscience development.',
        'used_in' => ['Publications Page'],
        'translations' => [
            'title_en' => 'Neuroscience in Indonesia Report',
            'title_id' => 'Laporan Neurosains di Indonesia',
            'subtitle_en' => 'Progress, Challenges, and Strategic Roadmap',
            'subtitle_id' => 'Kemajuan, Tantangan, dan Peta Jalan Strategis',
            'summary_en' => 'Comprehensive whitepaper detailing brain health data and infrastructure across Indonesia.',
            'summary_id' => 'Kertas putih komprehensif yang merinci data kesehatan otak dan infrastruktur di seluruh Indonesia.',
            'btn_en' => 'Download PDF',
            'btn_id' => 'Unduh PDF',
            'body_en' => 'Published in collaboration with Ministry of Health and BRIN.',
            'body_id' => 'Diterbitkan bekerja sama dengan Kementerian Kesehatan dan BRIN.'
        ]
    ],
    [
        'id' => 5,
        'name' => 'logo-ini-horizontal.png',
        'src' => 'assets/images/logo-placeholder.svg',
        'type' => 'PNG (Logo)',
        'dimensions' => '2000 × 800 px',
        'size' => '420 KB',
        'date' => '10 May 2025',
        'author' => 'Admin',
        'category' => 'Logos',
        'alt' => 'Indonesia Neuroscience Institute Official Logo',
        'caption' => 'Official brandmark for website, letterheads, and publications.',
        'used_in' => ['Header', 'Footer', 'All Pages'],
        'translations' => [
            'title_en' => 'Indonesia Neuroscience Institute Logo',
            'title_id' => 'Logo Indonesia Neuroscience Institute',
            'subtitle_en' => 'For a Brighter Mind, A Healthier Indonesia',
            'subtitle_id' => 'Untuk Pikiran Lebih Cerah, Indonesia Lebih Sehat',
            'summary_en' => 'Official logo with neural brain icon and typography.',
            'summary_id' => 'Logo resmi dengan ikon otak saraf dan tipografi.',
            'btn_en' => 'Brand Kit',
            'btn_id' => 'Panduan Logo',
            'body_en' => 'Vector assets available in SVG, EPS, and high-res PNG.',
            'body_id' => 'Aset vektor tersedia dalam format SVG, EPS, dan PNG resolusi tinggi.'
        ]
    ]
];

$selectedMedia = $mediaItems[0];
?>

<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--text-main); margin-bottom:4px; letter-spacing:-0.02em;">Media Library & Translation Management</h1>
    <p style="font-size:13px; color:var(--text-muted);">Manage images, documents, and multimedia files, and provide bilingual content for the website.</p>
  </div>
  <div style="display:flex; align-items:center; gap:12px;">
    <span style="font-size:12px; color:var(--text-muted); font-weight:600;"><?= date('l, d F Y') ?></span>
    <button class="admin-btn admin-btn-primary" onclick="alert('Pilih file untuk diunggah ke Media Library!')">
      <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
      Upload Media
    </button>
  </div>
</div>

<!-- Folder Pills -->
<div style="display:flex; gap:8px; overflow-x:auto; padding-bottom:12px; margin-bottom:18px;">
  <button class="admin-btn" style="background:#0F52BA; color:#fff; font-size:12px; padding:7px 14px; border-radius:8px; white-space:nowrap;">📁 All Media (128)</button>
  <button class="admin-btn" style="background:#F1F5F9; color:#475569; font-size:12px; padding:7px 14px; border-radius:8px; white-space:nowrap;">📁 Hero Banners (12)</button>
  <button class="admin-btn" style="background:#F1F5F9; color:#475569; font-size:12px; padding:7px 14px; border-radius:8px; white-space:nowrap;">📁 Team Photos (28)</button>
  <button class="admin-btn" style="background:#F1F5F9; color:#475569; font-size:12px; padding:7px 14px; border-radius:8px; white-space:nowrap;">📁 Events (20)</button>
  <button class="admin-btn" style="background:#F1F5F9; color:#475569; font-size:12px; padding:7px 14px; border-radius:8px; white-space:nowrap;">📁 Publications (18)</button>
  <button class="admin-btn" style="background:#F1F5F9; color:#475569; font-size:12px; padding:7px 14px; border-radius:8px; white-space:nowrap;">📁 Logos (10)</button>
</div>

<!-- Main 2-Column Grid -->
<div style="display:grid; grid-template-columns: 1.15fr 0.85fr; gap:24px;" class="admin-media-grid">
  
  <!-- Left Column: Media Browser & File Details -->
  <div style="display:flex; flex-direction:column; gap:20px;">
    
    <div class="admin-card" style="padding:20px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; align-items:center; gap:8px;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F52BA" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><circle cx="8.5" cy="8.5" r="1.5"/><path d="M21 15l-5-5L5 21"/></svg>
          <h3 style="font-size:15px; font-weight:800; color:var(--text-main);">Media Library</h3>
        </div>
        
        <!-- Controls -->
        <div style="display:flex; align-items:center; gap:8px;">
          <input type="text" placeholder="Search files by name, tag..." style="padding:6px 12px; border:1px solid #E2E8F0; border-radius:6px; font-size:12px; width:160px;">
          <select style="padding:6px 10px; border:1px solid #E2E8F0; border-radius:6px; font-size:12px;">
            <option>All File Types</option>
            <option>Images (JPG/PNG)</option>
            <option>Documents (PDF)</option>
            <option>Vectors (SVG)</option>
          </select>
          <select style="padding:6px 10px; border:1px solid #E2E8F0; border-radius:6px; font-size:12px;">
            <option>Sort by Newest</option>
            <option>Sort by Name</option>
            <option>Sort by Size</option>
          </select>
        </div>
      </div>

      <!-- Media Items Grid -->
      <div style="display:grid; grid-template-columns: repeat(auto-fill, minmax(130px, 1fr)); gap:14px;">
        <?php foreach ($mediaItems as $idx => $m): ?>
          <div style="border:2px solid <?= $idx === 0 ? '#0F52BA' : '#E2E8F0' ?>; border-radius:10px; overflow:hidden; background:#fff; cursor:pointer; position:relative; box-shadow:<?= $idx === 0 ? '0 4px 12px rgba(15,82,186,0.15)' : 'none' ?>;" onclick="selectMediaItem(<?= htmlspecialchars(json_encode($m)) ?>)">
            <?php if ($idx === 0): ?>
              <div style="position:absolute; top:6px; left:6px; width:18px; height:18px; background:#0F52BA; border-radius:50%; display:flex; align-items:center; justify-content:center; color:#fff; font-size:10px; z-index:2;">✓</div>
            <?php endif; ?>
            <div style="height:90px; background:#F8FAFC; display:flex; align-items:center; justify-content:center; overflow:hidden;">
              <img src="<?= BASE_URL . $m['src'] ?>" alt="<?= e($m['name']) ?>" style="width:100%; height:100%; object-fit:cover;">
            </div>
            <div style="padding:8px 10px;">
              <div style="font-size:11px; font-weight:700; color:var(--text-main); white-space:nowrap; overflow:hidden; text-overflow:ellipsis;" title="<?= e($m['name']) ?>"><?= e($m['name']) ?></div>
              <div style="font-size:9.5px; color:var(--text-muted); margin-top:2px;"><?= $m['dimensions'] ?></div>
              <div style="font-size:9.5px; color:var(--text-muted);"><?= $m['date'] ?></div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- File Details Widget -->
    <div class="admin-card" style="padding:20px;" id="file-details-card">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:14px;">
        <div style="display:flex; align-items:center; gap:8px;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F52BA" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/></svg>
          <h3 style="font-size:15px; font-weight:800; color:var(--text-main);">File Details</h3>
        </div>
        <button class="admin-btn admin-btn-secondary" style="font-size:11px; padding:4px 10px;" onclick="alert('Fitur edit metadata file dibuka!')">✏️ Edit Metadata</button>
      </div>

      <div style="display:grid; grid-template-columns: 140px 1fr; gap:16px; align-items:start;">
        <div style="border-radius:8px; overflow:hidden; border:1px solid #E2E8F0; background:#0F172A; height:120px; display:flex; align-items:center; justify-content:center;">
          <img id="detail-img" src="<?= BASE_URL . $selectedMedia['src'] ?>" style="width:100%; height:100%; object-fit:cover;">
        </div>

        <div style="font-size:12px;">
          <div style="display:grid; grid-template-columns: 100px 1fr; row-gap:6px; margin-bottom:10px;">
            <span style="color:var(--text-muted); font-weight:600;">File Name:</span>
            <span style="font-weight:700; color:var(--text-main);" id="detail-name"><?= $selectedMedia['name'] ?></span>

            <span style="color:var(--text-muted); font-weight:600;">Alt Text:</span>
            <span style="color:var(--text-main);" id="detail-alt"><?= $selectedMedia['alt'] ?></span>

            <span style="color:var(--text-muted); font-weight:600;">Caption:</span>
            <span style="color:var(--text-main);" id="detail-caption"><?= $selectedMedia['caption'] ?></span>

            <span style="color:var(--text-muted); font-weight:600;">Dimensions:</span>
            <span style="color:var(--text-main);" id="detail-dim"><?= $selectedMedia['dimensions'] ?> (<?= $selectedMedia['size'] ?>)</span>

            <span style="color:var(--text-muted); font-weight:600;">Upload Date:</span>
            <span style="color:var(--text-main);" id="detail-date"><?= $selectedMedia['date'] ?> by <?= $selectedMedia['author'] ?></span>
          </div>

          <div style="padding-top:8px; border-top:1px solid #F1F5F9; display:flex; align-items:center; gap:8px; flex-wrap:wrap;">
            <span style="color:var(--text-muted); font-size:11px; font-weight:600;">Used In:</span>
            <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:10px;">Homepage (Hero)</span>
            <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:10px;">About Page</span>
            <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:10px;">News Post</span>
            <a href="#" style="font-size:11px; color:#0F52BA; font-weight:700; margin-left:auto;">View all usage (3) &rarr;</a>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- Right Column: Language Content EN / ID & Live Usage Preview -->
  <div style="display:flex; flex-direction:column; gap:20px;">
    
    <!-- Bilingual Translation Card -->
    <div class="admin-card" style="padding:20px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <div style="display:flex; align-items:center; gap:8px;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F52BA" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="2" y1="12" x2="22" y2="12"/><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"/></svg>
          <h3 style="font-size:15px; font-weight:800; color:var(--text-main);">Language Content: EN / ID</h3>
        </div>
        <a href="<?= BASE_URL ?>admin/pages" class=admin-btn admin-btn-secondary" style="font-size:11px; padding:4px 10px;">Open in Page Builder ↗</a>
      </div>
      <p style="font-size:12px; color:var(--text-muted); margin-bottom:16px;">Manage bilingual content for the selected media banner/card.</p>

      <!-- Selected Item Bar -->
      <div style="display:flex; align-items:center; gap:12px; padding:10px 14px; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:18px;">
        <img src="<?= BASE_URL . $selectedMedia['src'] ?>" style="width:36px; height:24px; object-fit:cover; border-radius:4px;">
        <div style="font-size:12px; font-weight:700; color:var(--text-main); flex:1; overflow:hidden; text-overflow:ellipsis;">Editing content for: <span style="color:#0F52BA;"><?= $selectedMedia['name'] ?></span></div>
        <button class="admin-btn admin-btn-secondary" style="font-size:10.5px; padding:3px 8px;">Change Item</button>
      </div>

      <!-- Bilingual Translation Table -->
      <div style="border:1px solid #E2E8F0; border-radius:8px; overflow:hidden; margin-bottom:18px;">
        <table style="width:100%; border-collapse:collapse; font-size:12px;">
          <thead style="background:#F8FAFC; border-bottom:1px solid #E2E8F0; text-align:left;">
            <tr>
              <th style="padding:10px 12px; width:90px; color:#475569; font-weight:700;">Field</th>
              <th style="padding:10px 12px; color:#0F52BA; font-weight:700;">English</th>
              <th style="padding:10px 12px; color:#0F52BA; font-weight:700;">Bahasa Indonesia</th>
              <th style="padding:10px 12px; width:70px; text-align:center; color:#475569; font-weight:700;">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr style="border-bottom:1px solid #F1F5F9;">
              <td style="padding:10px 12px; font-weight:700; color:var(--text-main);">Title</td>
              <td style="padding:8px 12px;"><input type="text" value="<?= e($selectedMedia['translations']['title_en']) ?>" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"></td>
              <td style="padding:8px 12px;"><input type="text" value="<?= e($selectedMedia['translations']['title_id']) ?>" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"></td>
              <td style="padding:8px 12px; text-align:center;"><span class="badge" style="background:#DCFCE7; color:#15803D; font-size:10px;">Complete</span></td>
            </tr>
            <tr style="border-bottom:1px solid #F1F5F9;">
              <td style="padding:10px 12px; font-weight:700; color:var(--text-main);">Subtitle</td>
              <td style="padding:8px 12px;"><input type="text" value="<?= e($selectedMedia['translations']['subtitle_en']) ?>" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"></td>
              <td style="padding:8px 12px;"><input type="text" value="<?= e($selectedMedia['translations']['subtitle_id']) ?>" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"></td>
              <td style="padding:8px 12px; text-align:center;"><span class="badge" style="background:#DCFCE7; color:#15803D; font-size:10px;">Complete</span></td>
            </tr>
            <tr style="border-bottom:1px solid #F1F5F9;">
              <td style="padding:10px 12px; font-weight:700; color:var(--text-main);">Summary</td>
              <td style="padding:8px 12px;"><textarea rows="2" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"><?= e($selectedMedia['translations']['summary_en']) ?></textarea></td>
              <td style="padding:8px 12px;"><textarea rows="2" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"><?= e($selectedMedia['translations']['summary_id']) ?></textarea></td>
              <td style="padding:8px 12px; text-align:center;"><span class="badge" style="background:#FEF3C7; color:#B45309; font-size:10px;">Needs Review</span></td>
            </tr>
            <tr style="border-bottom:1px solid #F1F5F9;">
              <td style="padding:10px 12px; font-weight:700; color:var(--text-main);">Button Text</td>
              <td style="padding:8px 12px;"><input type="text" value="<?= e($selectedMedia['translations']['btn_en']) ?>" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"></td>
              <td style="padding:8px 12px;"><input type="text" value="<?= e($selectedMedia['translations']['btn_id']) ?>" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"></td>
              <td style="padding:8px 12px; text-align:center;"><span class="badge" style="background:#DCFCE7; color:#15803D; font-size:10px;">Complete</span></td>
            </tr>
            <tr>
              <td style="padding:10px 12px; font-weight:700; color:var(--text-main);">Body Excerpt</td>
              <td style="padding:8px 12px;"><textarea rows="2" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"><?= e($selectedMedia['translations']['body_en']) ?></textarea></td>
              <td style="padding:8px 12px;"><textarea rows="2" style="width:100%; padding:6px 8px; border:1px solid #E2E8F0; border-radius:4px; font-size:11.5px;"><?= e($selectedMedia['translations']['body_id']) ?></textarea></td>
              <td style="padding:8px 12px; text-align:center;"><span class="badge" style="background:#FEE2E2; color:#DC2626; font-size:10px;">Missing</span></td>
            </tr>
          </tbody>
        </table>
      </div>

      <!-- Action Buttons -->
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
        <div style="display:flex; gap:10px;">
          <button class="admin-btn admin-btn-secondary" onclick="alert('Draf terjemahan berhasil disimpan!')">💾 Save Translation</button>
          <button class="admin-btn admin-btn-primary" onclick="alert('Konten bilingual kedua bahasa berhasil dipublikasikan!')">🚀 Publish Both Languages</button>
        </div>
        <div style="font-size:11px; color:#10B981; font-weight:600; display:flex; align-items:center; gap:4px;">
          <span>✓</span> Last saved: <?= date('d M Y, H:i') ?>
        </div>
      </div>
    </div>

    <!-- Usage Preview Card -->
    <div class="admin-card" style="padding:20px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <div style="display:flex; align-items:center; gap:8px;">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#0F52BA" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
          <h3 style="font-size:15px; font-weight:800; color:var(--text-main);">Usage Preview</h3>
        </div>
        <a href="<?= BASE_URL ?>" target="_blank" style="font-size:11px; color:#0F52BA; font-weight:700;">Open Live Site ↗</a>
      </div>

      <div style="display:flex; gap:8px; margin-bottom:14px;">
        <span class="badge" style="background:#0F52BA; color:#fff; font-size:11px; cursor:pointer;">Homepage (Hero Section)</span>
        <span class="badge" style="background:#F1F5F9; color:#475569; font-size:11px; cursor:pointer;">About Page</span>
        <span class="badge" style="background:#F1F5F9; color:#475569; font-size:11px; cursor:pointer;">News Post</span>
      </div>

      <!-- Device Previews -->
      <div style="display:grid; grid-template-columns: 2fr 1fr; gap:12px;">
        <!-- Desktop view -->
        <div style="border:1px solid #E2E8F0; border-radius:8px; overflow:hidden; background:#0B132B; color:#fff; padding:14px; position:relative; min-height:120px; display:flex; flex-direction:column; justify-content:center;">
          <div style="font-size:8px; text-transform:uppercase; color:#94A3B8; letter-spacing:0.05em; margin-bottom:4px;">Desktop View</div>
          <div style="font-size:13px; font-weight:800; line-height:1.2; max-width:80%;">Advancing Neuroscience for a Healthier Indonesia</div>
          <div style="margin-top:8px;">
            <span style="font-size:9px; background:#0F52BA; color:#fff; padding:3px 8px; border-radius:4px;">Learn More &rarr;</span>
          </div>
        </div>
        
        <!-- Mobile view -->
        <div style="border:1px solid #E2E8F0; border-radius:8px; overflow:hidden; background:#0B132B; color:#fff; padding:10px; min-height:120px; display:flex; flex-direction:column; justify-content:center; text-align:center;">
          <div style="font-size:8px; text-transform:uppercase; color:#94A3B8; margin-bottom:4px;">Mobile</div>
          <div style="font-size:11px; font-weight:800; line-height:1.2;">Advancing Neuroscience...</div>
          <div style="margin-top:6px;">
            <span style="font-size:8px; background:#0F52BA; color:#fff; padding:2px 6px; border-radius:3px;">Explore</span>
          </div>
        </div>
      </div>
    </div>

  </div>
</div>

<script>
function selectMediaItem(item) {
  document.getElementById('detail-name').innerText = item.name;
  document.getElementById('detail-alt').innerText = item.alt;
  document.getElementById('detail-caption').innerText = item.caption;
  document.getElementById('detail-dim').innerText = item.dimensions + ' (' + item.size + ')';
  document.getElementById('detail-date').innerText = item.date + ' by ' + item.author;
  document.getElementById('detail-img').src = '<?= BASE_URL ?>' + item.src;
}
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
