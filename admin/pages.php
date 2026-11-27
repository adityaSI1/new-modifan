<?php
$pageTitle = "Pages CMS & Homepage Builder";
require_once __DIR__ . '/admin_header.php';

use App\Models\Setting;
use App\Models\Page;
use App\Models\Menu;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handlePagesAction();
}

$viewMode = $_GET['view'] ?? 'list'; // 'list', 'builder', 'edit_page'
$editSlug = $_GET['slug'] ?? 'about-ini';

// All Front-end Pages Definition
$websitePages = [
    [
        'id' => 1,
        'title' => 'Home (Landing Page)',
        'slug' => 'index',
        'url' => 'index.php',
        'template' => 'Homepage Layout',
        'sections_count' => 8,
        'author' => 'Dr. Sari Wulandari',
        'updated_at' => '27 May 2025, 14:20',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => true
    ],
    [
        'id' => 2,
        'title' => 'About Indonesia Neuroscience Institute',
        'slug' => 'about-ini',
        'url' => 'about.php',
        'template' => 'Default Page',
        'sections_count' => 8,
        'author' => 'Dr. Sari Wulandari',
        'updated_at' => '27 May 2025, 10:24',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ],
    [
        'id' => 3,
        'title' => 'Science & Education',
        'slug' => 'science-education',
        'url' => 'science-education.php',
        'template' => 'Science Layout',
        'sections_count' => 6,
        'author' => 'Prof. Ahmad Fauzi',
        'updated_at' => '26 May 2025',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ],
    [
        'id' => 4,
        'title' => 'Programs & Research Grants',
        'slug' => 'programs',
        'url' => 'programs.php',
        'template' => 'Programs Grid',
        'sections_count' => 5,
        'author' => 'Dr. Maya Putri',
        'updated_at' => '25 May 2025',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ],
    [
        'id' => 5,
        'title' => 'Events & Symposiums',
        'slug' => 'events',
        'url' => 'events.php',
        'template' => 'Events Calendar',
        'sections_count' => 4,
        'author' => 'Admin INI',
        'updated_at' => '25 May 2025',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ],
    [
        'id' => 6,
        'title' => 'Leadership & Committees',
        'slug' => 'leadership',
        'url' => 'leadership.php',
        'template' => 'Team & Board',
        'sections_count' => 4,
        'author' => 'Dr. Sari Wulandari',
        'updated_at' => '24 May 2025',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ],
    [
        'id' => 7,
        'title' => 'Research Publications & Media',
        'slug' => 'publications',
        'url' => 'publications.php',
        'template' => 'Publications Library',
        'sections_count' => 5,
        'author' => 'Dr. Thomas Lee',
        'updated_at' => '23 May 2025',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ],
    [
        'id' => 8,
        'title' => 'News & Press Releases',
        'slug' => 'news',
        'url' => 'news.php',
        'template' => 'Articles Blog',
        'sections_count' => 4,
        'author' => 'Admin INI',
        'updated_at' => '22 May 2025',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ],
    [
        'id' => 9,
        'title' => 'Membership & Benefits',
        'slug' => 'membership',
        'url' => 'membership.php',
        'template' => 'Membership Portal',
        'sections_count' => 5,
        'author' => 'Dr. Andi Pratama',
        'updated_at' => '20 May 2025',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ],
    [
        'id' => 10,
        'title' => 'Contact Secretariat',
        'slug' => 'contact',
        'url' => 'contact.php',
        'template' => 'Contact & Map',
        'sections_count' => 3,
        'author' => 'Sekretariat INI',
        'updated_at' => '18 May 2025',
        'status' => 'Published',
        'in_menu' => true,
        'is_builder' => false
    ]
];

// Values from Settings
$heroTitleEn = Setting::get('hero_title_en', 'Advancing Neuroscience for a Healthier Indonesia');
$heroTitleId = Setting::get('hero_title_id', 'Memajukan Neurosains untuk Indonesia yang Lebih Sehat');
$heroSubtitleEn = Setting::get('hero_subtitle_en', 'Collaborative research, education, and innovation towards better brain health for all.');
$heroSubtitleId = Setting::get('hero_subtitle_id', 'Riset kolaboratif, pendidikan, dan inovasi menuju kesehatan otak yang lebih baik bagi semua.');
$heroBtnTextEn = Setting::get('hero_btn_text_en', 'Learn More');
$heroBtnTextId = Setting::get('hero_btn_text_id', 'Pelajari Selengkapnya');
$heroBtnLink = Setting::get('hero_btn_link', 'about.php');
$heroSecBtnTextEn = Setting::get('hero_sec_btn_text_en', 'Our Programs');
$heroSecBtnTextId = Setting::get('hero_sec_btn_text_id', 'Program Kami');
$heroSecBtnLink = Setting::get('hero_sec_btn_link', 'programs.php');
$heroBgImage = Setting::get('hero_bg_image', 'assets/images/about_hero_banner.png');
$heroOpacity = Setting::get('hero_opacity', '60');
$heroTagline = Setting::get('hero_tagline', 'People | Science | A Brighter Tomorrow');

// About Us Page CMS Content
$aboutContentEn = Setting::get('about_content_en', '<h2>About Indonesia Neuroscience Institute</h2><p>The Indonesia Neuroscience Institute (INI) is a national center for neuroscience research, education, and innovation. We bring together clinicians, researchers, educators, and the community to advance brain health and improve quality of life for all Indonesians.</p><blockquote>"Science, people, and collaboration for a better tomorrow."</blockquote><h3>Who We Are</h3><p>INI is a collaborative platform that connects science, clinical practice, and community engagement. We work across disciplines to address the most pressing challenges in brain health in Indonesia.</p><ul><li>A national network of experts and institutions</li><li>Evidence-based research and innovation</li><li>Education and capacity building for future talent</li><li>Community outreach and public awareness</li></ul>');
$aboutContentId = Setting::get('about_content_id', '<h2>Tentang Indonesia Neuroscience Institute</h2><p>Indonesia Neuroscience Institute (INI) adalah pusat nasional untuk penelitian neurosains, pendidikan kedokteran, dan inovasi klinis. Kami menyatukan para dokter spesialis saraf, periset, pendidik, dan masyarakat demi memajukan kesehatan otak di Indonesia.</p><blockquote>"Sains, insan, dan kolaborasi untuk masa depan yang lebih cerah."</blockquote><h3>Siapa Kami</h3><p>INI adalah platform kolaboratif yang menghubungkan sains terdepan, layanan klinis, dan pemberdayaan masyarakat.</p><ul><li>Jejaring pakar dan institusi riset nasional</li><li>Penelitian dan inovasi klinis berbasis bukti ilmiah</li><li>Pendidikan profesional berkelanjutan bagi talenta muda</li><li>Penyuluhan dan skrining kesehatan otak masyarakat</li></ul>');
?>

<!-- Breadcrumb & Top Navigation Bar -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:20px; flex-wrap:wrap; gap:14px;">
  <div>
    <!-- Breadcrumb -->
    <div style="font-size:11.5px; color:#64748B; margin-bottom:4px; display:flex; align-items:center; gap:6px;">
      <a href="<?= BASE_URL ?>admin/pages" style=color:#64748B; text-decoration:none;">Pages</a>
      <span>&rsaquo;</span>
      <?php if ($viewMode === 'builder'): ?>
        <span style="color:var(--admin-navy); font-weight:700;">Homepage Builder</span>
      <?php elseif ($viewMode === 'edit_page'): ?>
        <span>About INI</span>
        <span>&rsaquo;</span>
        <span style="color:var(--admin-navy); font-weight:700;">Edit</span>
      <?php else: ?>
        <span style="color:var(--admin-navy); font-weight:700;">All Pages Directory</span>
      <?php endif; ?>
    </div>

    <!-- Title -->
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy); margin:0 0 4px 0; letter-spacing:-0.4px;">
      <?php if ($viewMode === 'builder'): ?>
        Homepage Builder
      <?php elseif ($viewMode === 'edit_page'): ?>
        Edit Page: About Indonesia Neuroscience Institute
      <?php else: ?>
        Pages & Navigation Manager
      <?php endif; ?>
    </h1>
    
    <p style="font-size:13px; color:var(--admin-text-muted); margin:0;">
      <?php if ($viewMode === 'builder'): ?>
        Manage and customize the content of INI's public homepage. Drag to reorder sections, edit content, and publish your changes.
      <?php elseif ($viewMode === 'edit_page'): ?>
        Edit your page content, structure, and settings. Changes will be reflected on the website after publishing.
      <?php else: ?>
        Manage public website pages, modify templates, edit sections with WYSIWYG, and control header menu visibility.
      <?php endif; ?>
    </p>
  </div>

  <!-- Header Action Buttons -->
  <div style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
    <?php if ($viewMode === 'edit_page'): ?>
      <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="alert('Version history: 12 revisions available.')">
        <i class="bi bi-clock-history"></i> Revisions
      </button>
      <a href="<?= BASE_URL ?>about" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm">
        <i class="bi bi-box-arrow-up-right"></i> View on Website
      </a>
      <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick="alert('Draft berhasil disimpan!')">
        Save Draft
      </button>
      <button type="submit" form="pageEditForm" class="admin-btn admin-btn-primary admin-btn-sm">
        <i class="bi bi-cloud-upload"></i> Update Page
      </button>
    <?php elseif ($viewMode === 'builder'): ?>
      <a href="<?= BASE_URL ?>admin/pages" class=admin-btn admin-btn-secondary admin-btn-sm">
        <i class="bi bi-list-ul"></i> All Pages List
      </a>
      <a href="<?= BASE_URL ?>" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm">
        <i class="bi bi-eye"></i> Preview Live
      </a>
      <button type="submit" form="pageBuilderForm" class="admin-btn admin-btn-primary admin-btn-sm">
        <i class="bi bi-cloud-upload"></i> Publish Update
      </button>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/menus" class=admin-btn admin-btn-secondary admin-btn-sm">
        <i class="bi bi-list-nested"></i> Header Menus Master
      </a>
      <a href="<?= BASE_URL ?>admin/pages?view=builder" class="admin-btn admin-btn-secondary admin-btn-sm">
        <i class="bi bi-layout-text-window-reverse"></i> Homepage Builder
      </a>
      <a href="<?= BASE_URL ?>admin/pages?view=edit_page&slug=about-ini" class="admin-btn admin-btn-primary admin-btn-sm">
        <i class="bi bi-pencil-square"></i> Edit About Page (WYSIWYG)
      </a>
    <?php endif; ?>
  </div>
</div>

<!-- Navigation Tabs -->
<div style="display:flex; gap:8px; border-bottom:1px solid #E2E8F0; padding-bottom:12px; margin-bottom:24px; overflow-x:auto; -webkit-overflow-scrolling:touch;">
  <a href="<?= BASE_URL ?>admin/pages" class=admin-btn <?= ($viewMode === 'list') ? 'admin-btn-primary' : 'admin-btn-secondary' ?> admin-btn-sm" style="white-space:nowrap;">
    <i class="bi bi-grid-fill"></i> All Pages (<?= count($websitePages) ?>)
  </a>
  <a href="<?= BASE_URL ?>admin/pages?view=builder" class="admin-btn <?= ($viewMode === 'builder') ? 'admin-btn-primary' : 'admin-btn-secondary' ?> admin-btn-sm" style="white-space:nowrap;">
    <i class="bi bi-layout-text-window-reverse"></i> Homepage Builder
  </a>
  <a href="<?= BASE_URL ?>admin/pages?view=edit_page&slug=about-ini" class="admin-btn <?= ($viewMode === 'edit_page') ? 'admin-btn-primary' : 'admin-btn-secondary' ?> admin-btn-sm" style="white-space:nowrap;">
    <i class="bi bi-file-earmark-richtext"></i> Page Editor: About INI
  </a>
  <a href="<?= BASE_URL ?>admin/menus" class=admin-btn admin-btn-secondary admin-btn-sm" style="white-space:nowrap;">
    <i class="bi bi-link-45deg"></i> Navigation Menus Master
  </a>
</div>

<?php if ($viewMode === 'list'): ?>
  <!-- ==========================================================================
       1. ALL PAGES DIRECTORY VIEW (Front-end Pages Management Table)
       ========================================================================== -->
  <div class="admin-card" style="padding:0; overflow:hidden;">
    <div style="padding:16px 20px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap; width:100%; max-width:500px;">
        <input type="text" placeholder="Search pages by name or slug..." style="padding:7px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12px; flex:1; min-width:180px;">
        <select style="padding:7px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12px;">
          <option>All Templates</option>
          <option>Default Page</option>
          <option>Homepage Layout</option>
          <option>Science Layout</option>
          <option>Programs Grid</option>
        </select>
      </div>
      <div style="font-size:12px; color:var(--text-muted);">
        Total: <strong><?= count($websitePages) ?></strong> pages connected to front-end
      </div>
    </div>

    <div class="table-responsive" style="width:100%; overflow-x:auto;">
      <table class="admin-table">
        <thead>
          <tr>
            <th style="width:40px;">#</th>
            <th>Page Title</th>
            <th>URL Path</th>
            <th>Template</th>
            <th>Sections</th>
            <th>Author</th>
            <th>Menu Status</th>
            <th>Status</th>
            <th style="text-align:right;">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($websitePages as $idx => $p): ?>
            <tr>
              <td style="font-weight:700; color:#64748B; font-size:12px;"><?= $idx + 1 ?></td>
              <td>
                <strong style="color:var(--admin-navy); font-size:13.5px;"><?= e($p['title']) ?></strong>
                <?php if ($p['slug'] === 'index'): ?>
                  <span class="badge" style="background:#EFF6FF; color:#0D6EFD; font-size:9.5px; margin-left:4px;">HOMEPAGE</span>
                <?php endif; ?>
              </td>
              <td style="font-family:monospace; color:#334155; font-size:12px;">
                <a href="<?= BASE_URL . e($p['url']) ?>" target="_blank" style="color:#0D6EFD; text-decoration:none;">
                  /<?= e($p['url']) ?> ↗
                </a>
              </td>
              <td style="color:#475569; font-size:12px;"><?= e($p['template']) ?></td>
              <td>
                <span class="badge" style="background:#F1F5F9; color:#475569; font-size:11px;">
                  <?= $p['sections_count'] ?> sections
                </span>
              </td>
              <td style="color:#64748B; font-size:12px;"><?= e($p['author']) ?></td>
              <td>
                <span class="badge" style="background:<?= $p['in_menu'] ? '#DCFCE7; color:#15803D' : '#F1F5F9; color:#64748B' ?>; font-size:11px;">
                  <?= $p['in_menu'] ? '✓ In Menu' : 'Hidden' ?>
                </span>
              </td>
              <td>
                <span class="badge" style="background:<?= $p['status'] === 'Published' ? '#DCFCE7; color:#15803D' : '#FEF3C7; color:#B45309' ?>; font-size:11px;">
                  <?= e($p['status']) ?>
                </span>
              </td>
              <td style="text-align:right; white-space:nowrap;">
                <?php if ($p['is_builder']): ?>
                  <a href="<?= BASE_URL ?>admin/pages?view=builder" class="admin-btn admin-btn-primary admin-btn-sm" style="font-size:11px; padding:4px 10px; margin-right:4px;">
                    <i class="bi bi-layout-text-window-reverse"></i> Builder
                  </a>
                <?php else: ?>
                  <a href="<?= BASE_URL ?>admin/pages?view=edit_page&slug=<?= e($p['slug']) ?>" class="admin-btn admin-btn-primary admin-btn-sm" style="font-size:11px; padding:4px 10px; margin-right:4px;">
                    <i class="bi bi-pencil-square"></i> Edit
                  </a>
                <?php endif; ?>
                <a href="<?= BASE_URL . e($p['url']) ?>" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm" style="font-size:11px; padding:4px 8px;">
                  <i class="bi bi-box-arrow-up-right"></i>
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>

<?php elseif ($viewMode === 'builder'): ?>
  <!-- ==========================================================================
       2. HOMEPAGE BUILDER VIEW (Matching Exact Screenshot 2)
       ========================================================================== -->
  <form action="<?= BASE_URL ?>admin/pages" method=POST" id="pageBuilderForm">
    <?= csrf_field() ?>
    <input type="hidden" name="view" value="builder">

    <div class="admin-grid-sidebar-layout">
      <!-- 1. Left Sidebar: Homepage Sections List with Visibility Switches -->
      <div class="admin-card" style="padding:0; overflow:hidden;">
        <div class="admin-card-header">
          <h3 class="admin-card-title" style="font-size:14px;">
            <i class="bi bi-layers text-primary"></i> Homepage Sections
          </h3>
        </div>
        <div style="padding:12px;">
          <p style="font-size:11px; color:#64748B; margin-bottom:12px;">Drag and drop to reorder sections. Click on a section to edit its content.</p>
          
          <div style="display:flex; flex-direction:column; gap:8px;">
            <!-- Section 1: Hero Banner -->
            <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px;">
              <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-grip-vertical text-muted"></i>
                <span style="font-size:11px; font-weight:800; color:#0B57D0;">1</span>
                <i class="bi bi-image text-primary"></i>
                <div>
                  <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Hero Banner</div>
                  <div style="font-size:10px; color:#64748B;">Main banner with headline & CTA</div>
                </div>
              </div>
              <label class="admin-switch">
                <input type="checkbox" name="sec_hero_visible" <?= Setting::get('sec_hero_visible', '1') !== '0' ? 'checked' : '' ?>>
                <span class="admin-slider"></span>
              </label>
            </div>

            <!-- Section 2: Key Statistics -->
            <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:8px;">
              <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-grip-vertical text-muted"></i>
                <span style="font-size:11px; font-weight:700; color:#64748B;">2</span>
                <i class="bi bi-bar-chart text-secondary"></i>
                <div>
                  <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Key Statistics</div>
                  <div style="font-size:10px; color:#64748B;">Numbers and impact metrics</div>
                </div>
              </div>
              <label class="admin-switch">
                <input type="checkbox" name="sec_stats_visible" <?= Setting::get('sec_stats_visible', '1') !== '0' ? 'checked' : '' ?>>
                <span class="admin-slider"></span>
              </label>
            </div>

            <!-- Section 3: Focus Areas -->
            <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:8px;">
              <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-grip-vertical text-muted"></i>
                <span style="font-size:11px; font-weight:700; color:#64748B;">3</span>
                <i class="bi bi-bullseye text-secondary"></i>
                <div>
                  <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Focus Areas</div>
                  <div style="font-size:10px; color:#64748B;">Our main focus areas</div>
                </div>
              </div>
              <label class="admin-switch">
                <input type="checkbox" name="sec_focus_visible" <?= Setting::get('sec_focus_visible', '1') !== '0' ? 'checked' : '' ?>>
                <span class="admin-slider"></span>
              </label>
            </div>

            <!-- Section 4: Upcoming Events -->
            <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:8px;">
              <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-grip-vertical text-muted"></i>
                <span style="font-size:11px; font-weight:700; color:#64748B;">4</span>
                <i class="bi bi-calendar-event text-secondary"></i>
                <div>
                  <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Upcoming Events</div>
                  <div style="font-size:10px; color:#64748B;">Featured upcoming events</div>
                </div>
              </div>
              <label class="admin-switch">
                <input type="checkbox" name="sec_events_visible" <?= Setting::get('sec_events_visible', '1') !== '0' ? 'checked' : '' ?>>
                <span class="admin-slider"></span>
              </label>
            </div>

            <!-- Section 5: Latest News -->
            <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:8px;">
              <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-grip-vertical text-muted"></i>
                <span style="font-size:11px; font-weight:700; color:#64748B;">5</span>
                <i class="bi bi-newspaper text-secondary"></i>
                <div>
                  <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Latest News</div>
                  <div style="font-size:10px; color:#64748B;">Recent news and publications</div>
                </div>
              </div>
              <label class="admin-switch">
                <input type="checkbox" name="sec_news_visible" <?= Setting::get('sec_news_visible', '1') !== '0' ? 'checked' : '' ?>>
                <span class="admin-slider"></span>
              </label>
            </div>

            <!-- Section 6: Featured Programs -->
            <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:8px;">
              <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-grip-vertical text-muted"></i>
                <span style="font-size:11px; font-weight:700; color:#64748B;">6</span>
                <i class="bi bi-mortarboard text-secondary"></i>
                <div>
                  <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Featured Programs</div>
                  <div style="font-size:10px; color:#64748B;">Highlight key programs</div>
                </div>
              </div>
              <label class="admin-switch">
                <input type="checkbox" name="sec_programs_visible" <?= Setting::get('sec_programs_visible', '1') !== '0' ? 'checked' : '' ?>>
                <span class="admin-slider"></span>
              </label>
            </div>

            <!-- Section 7: Partners -->
            <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:8px;">
              <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-grip-vertical text-muted"></i>
                <span style="font-size:11px; font-weight:700; color:#64748B;">7</span>
                <i class="bi bi-people text-secondary"></i>
                <div>
                  <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Partners</div>
                  <div style="font-size:10px; color:#64748B;">Logos of strategic partners</div>
                </div>
              </div>
              <label class="admin-switch">
                <input type="checkbox" name="sec_partners_visible" <?= Setting::get('sec_partners_visible', '1') !== '0' ? 'checked' : '' ?>>
                <span class="admin-slider"></span>
              </label>
            </div>

            <!-- Section 8: Footer CTA -->
            <div style="display:flex; align-items:center; justify-content:space-between; padding:10px 12px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:8px;">
              <div style="display:flex; align-items:center; gap:8px;">
                <i class="bi bi-grip-vertical text-muted"></i>
                <span style="font-size:11px; font-weight:700; color:#64748B;">8</span>
                <i class="bi bi-megaphone text-secondary"></i>
                <div>
                  <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Footer CTA</div>
                  <div style="font-size:10px; color:#64748B;">Call to action before footer</div>
                </div>
              </div>
              <label class="admin-switch">
                <input type="checkbox" name="sec_cta_visible" <?= Setting::get('sec_cta_visible', '1') !== '0' ? 'checked' : '' ?>>
                <span class="admin-slider"></span>
              </label>
            </div>
          </div>
        </div>
      </div>

      <!-- 2. Center Column: Section Editor Form (Matching Screenshot 2) -->
      <div class="admin-card" style="padding:22px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; border-bottom:1px solid #E2E8F0; padding-bottom:12px;">
          <div>
            <h3 style="font-size:16px; font-weight:800; color:var(--admin-navy); margin:0 0 2px 0;">Edit Hero Banner</h3>
            <p style="font-size:11.5px; color:#64748B; margin:0;">Update the hero section that appears at the top of the homepage.</p>
          </div>
          <div style="display:flex; align-items:center; gap:8px;">
            <span style="font-size:12px; font-weight:600; color:#475569;">Section Visible</span>
            <label class="admin-switch">
              <input type="checkbox" checked>
              <span class="admin-slider"></span>
            </label>
          </div>
        </div>

        <!-- EN / ID Language Switch Tabs -->
        <div style="display:flex; gap:8px; margin-bottom:18px;">
          <button type="button" class="admin-btn admin-btn-primary admin-btn-sm" id="tabBtnEn" onclick="switchLangTab('en')">English (EN)</button>
          <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" id="tabBtnId" onclick="switchLangTab('id')">Bahasa Indonesia (ID)</button>
        </div>

        <!-- English Inputs -->
        <div id="langGroupEn">
          <div class="admin-form-group">
            <label class="admin-label">Headline (EN) *</label>
            <input type="text" name="hero_title_en" value="<?= e($heroTitleEn) ?>" class="admin-input" placeholder="Advancing Neuroscience for a Healthier Indonesia">
          </div>
          <div class="admin-form-group">
            <label class="admin-label">Subheadline (EN) *</label>
            <textarea name="hero_subtitle_en" rows="3" class="admin-textarea"><?= e($heroSubtitleEn) ?></textarea>
          </div>
          <div class="admin-form-grid-2col admin-form-group">
            <div>
              <label class="admin-label">Primary Button Text (EN) *</label>
              <input type="text" name="hero_btn_text_en" value="<?= e($heroBtnTextEn) ?>" class="admin-input">
            </div>
            <div>
              <label class="admin-label">Primary Button Link Target</label>
              <select name="hero_btn_link" class="admin-select">
                <option value="about" <?= in_array($heroBtnLink, ['about', 'about.php']) ? 'selected' : '' ?>>About Us (about)</option>
                <option value="membership" <?= in_array($heroBtnLink, ['membership', 'membership.php']) ? 'selected' : '' ?>>Membership (membership)</option>
                <option value="events" <?= in_array($heroBtnLink, ['events', 'events.php']) ? 'selected' : '' ?>>Events (events)</option>
                <option value="programs" <?= in_array($heroBtnLink, ['programs', 'programs.php']) ? 'selected' : '' ?>>Programs (programs)</option>
              </select>
            </div>
          </div>
          <div class="admin-form-grid-2col admin-form-group">
            <div>
              <label class="admin-label">Secondary Button Text (EN)</label>
              <input type="text" name="hero_sec_btn_text_en" value="<?= e($heroSecBtnTextEn) ?>" class="admin-input">
            </div>
            <div>
              <label class="admin-label">Secondary Button Link Target</label>
              <select name="hero_sec_btn_link" class="admin-select">
                <option value="programs" <?= in_array($heroSecBtnLink, ['programs', 'programs.php']) ? 'selected' : '' ?>>Programs (programs)</option>
                <option value="about" <?= in_array($heroSecBtnLink, ['about', 'about.php']) ? 'selected' : '' ?>>About Us (about)</option>
                <option value="science-education" <?= in_array($heroSecBtnLink, ['science-education', 'science-education.php']) ? 'selected' : '' ?>>Science & Education</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Bahasa Indonesia Inputs -->
        <div id="langGroupId" style="display:none;">
          <div class="admin-form-group">
            <label class="admin-label">Headline (ID) *</label>
            <input type="text" name="hero_title_id" value="<?= e($heroTitleId) ?>" class="admin-input" placeholder="Memajukan Neurosains untuk Indonesia yang Lebih Sehat">
          </div>
          <div class="admin-form-group">
            <label class="admin-label">Subheadline (ID) *</label>
            <textarea name="hero_subtitle_id" rows="3" class="admin-textarea"><?= e($heroSubtitleId) ?></textarea>
          </div>
          <div class="admin-form-grid-2col admin-form-group">
            <div>
              <label class="admin-label">Primary Button Text (ID)</label>
              <input type="text" name="hero_btn_text_id" value="<?= e($heroBtnTextId) ?>" class="admin-input">
            </div>
            <div>
              <label class="admin-label">Secondary Button Text (ID)</label>
              <input type="text" name="hero_sec_btn_text_id" value="<?= e($heroSecBtnTextId) ?>" class="admin-input">
            </div>
          </div>
        </div>

        <!-- Image Upload & Overlay Opacity -->
        <div class="admin-form-group">
          <label class="admin-label">Hero Background Image *</label>
          <div class="admin-form-grid-2col" style="align-items:center;">
            <div style="border:1px solid #CBD5E1; border-radius:8px; overflow:hidden; position:relative; background:#0B1736; height:110px;">
              <img src="<?= BASE_URL ?>assets/images/about_hero_banner.png" style="width:100%; height:100%; object-fit:cover;">
              <div style="position:absolute; bottom:6px; left:8px; font-size:10px; color:#fff; background:rgba(0,0,0,0.6); padding:2px 6px; border-radius:4px;">hero-banner.jpg &bull; 1920x1080</div>
            </div>
            <div style="border:2px dashed #CBD5E1; border-radius:8px; padding:14px; text-align:center; cursor:pointer; background:#F8FAFC;" onclick="alert('Pilih gambar baru dari Media Library!')">
              <i class="bi bi-cloud-arrow-up text-primary" style="font-size:22px;"></i>
              <div style="font-size:12px; font-weight:700; color:var(--admin-navy); margin-top:2px;">Change Image</div>
              <div style="font-size:10px; color:#64748B;">Drop a file here (Max 5MB)</div>
            </div>
          </div>
        </div>

        <div class="admin-form-group">
          <label class="admin-label">Overlay Opacity (<?= $heroOpacity ?>%)</label>
          <input type="range" min="0" max="100" value="<?= $heroOpacity ?>" name="hero_opacity" style="width:100%;">
          <small style="color:#64748B; font-size:11px;">Adjust the overlay to ensure text is readable over the background image.</small>
        </div>

        <div class="admin-form-group">
          <label class="admin-label">Tagline / Badges</label>
          <input type="text" name="hero_tagline" value="<?= e($heroTagline) ?>" class="admin-input" placeholder="People | Science | A Brighter Tomorrow">
          <small style="color:#64748B; font-size:11px;">These badges appear at the top of the hero section.</small>
        </div>

        <button type="submit" class="admin-btn admin-btn-primary">
          <i class="bi bi-check2-circle"></i> Save Section Changes
        </button>
      </div>

      <!-- 3. Right Column: Live Preview & SEO Score (Matching Screenshot 2) -->
      <div>
        <!-- Live Preview Card -->
        <div class="admin-card" style="margin-bottom:20px;">
          <div class="admin-card-header">
            <h3 class="admin-card-title" style="font-size:13.5px;">
              <i class="bi bi-laptop text-primary"></i> Live Preview
            </h3>
            <a href="<?= BASE_URL ?>" target="_blank" style="font-size:11px; color:var(--admin-primary); font-weight:700; text-decoration:none;">Open in new tab &nearr;</a>
          </div>
          <div style="padding:16px;">
            <div style="border:1px solid #CBD5E1; border-radius:8px; overflow:hidden; background:#0B1736; box-shadow:0 4px 12px rgba(0,0,0,0.06);">
              <div style="background:#0F172A; padding:4px 8px; display:flex; align-items:center; gap:4px;">
                <span style="width:6px; height:6px; border-radius:50%; background:#EF4444;"></span>
                <span style="width:6px; height:6px; border-radius:50%; background:#F59E0B;"></span>
                <span style="width:6px; height:6px; border-radius:50%; background:#10B981;"></span>
              </div>
              <img src="<?= BASE_URL ?>assets/images/about_hero_banner.png" style="width:100%; height:130px; object-fit:cover;">
            </div>
            <div style="margin-top:12px; font-size:11.5px; color:#475569; line-height:1.5;">
              <strong style="color:var(--admin-navy);">Advancing Neuroscience for a Healthier Indonesia</strong>
              <p style="margin:4px 0 0 0; font-size:11px; color:#64748B;">Collaborative research, education, and innovation towards better brain health for all.</p>
            </div>
          </div>
        </div>

        <!-- SEO Score Checklist Widget (Matching Screenshot 2) -->
        <div class="admin-card">
          <div class="admin-card-header">
            <h3 class="admin-card-title" style="font-size:13.5px;">
              <i class="bi bi-search text-success"></i> Homepage SEO
            </h3>
            <span class="badge" style="background:#ECFDF5; color:#059669; font-weight:800; font-size:10px;">Good</span>
          </div>
          <div style="padding:16px; font-size:12px;">
            <div style="margin-bottom:10px;">
              <div style="font-weight:700; color:var(--admin-navy); font-size:11px;">SEO Title</div>
              <div style="color:#64748B; font-size:10.5px;">Indonesia Neuroscience Institute (INI) | A Brighter Mind, A Healthier Indonesia</div>
            </div>
            <div style="margin-bottom:14px;">
              <div style="font-weight:700; color:var(--admin-navy); font-size:11px;">Meta Description</div>
              <div style="color:#64748B; font-size:10.5px;">Indonesia Neuroscience Institute (INI) advances brain health through research, education, and innovation...</div>
            </div>
            
            <div style="border-top:1px solid #F1F5F9; padding-top:10px; display:flex; flex-direction:column; gap:6px; font-size:11px;">
              <div style="display:flex; align-items:center; gap:6px; color:#059669;"><i class="bi bi-check-circle-fill"></i> Title length (58/60)</div>
              <div style="display:flex; align-items:center; gap:6px; color:#059669;"><i class="bi bi-check-circle-fill"></i> Meta description (153/160)</div>
              <div style="display:flex; align-items:center; gap:6px; color:#059669;"><i class="bi bi-check-circle-fill"></i> Open Graph image attached</div>
              <div style="display:flex; align-items:center; gap:6px; color:#059669;"><i class="bi bi-check-circle-fill"></i> Structured data schema valid</div>
              <div style="display:flex; align-items:center; gap:6px; color:#059669;"><i class="bi bi-check-circle-fill"></i> Canonical URL configured</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </form>

<?php else: ?>
  <!-- ==========================================================================
       3. ABOUT INI & PAGES CMS SECTION-BY-SECTION MULTIMEDIA EDITOR
       ========================================================================== -->
  <?php
  // Load current values for About INI Page
  $aHeroTitleEn = Setting::get('about_hero_title_en', 'About Indonesia Neuroscience Institute');
  $aHeroTitleId = Setting::get('about_hero_title_id', 'Tentang Indonesia Neuroscience Institute');
  $aHeroSubEn = Setting::get('about_hero_subtitle_en', 'A collaborative platform for a healthier brain and a brighter Indonesia.');
  $aHeroSubId = Setting::get('about_hero_subtitle_id', 'Platform kolaboratif untuk kesehatan otak yang lebih baik dan Indonesia yang lebih cerah.');

  $aIntroTitleEn = Setting::get('about_intro_title_en', 'Indonesia Neuroscience Institute (INI)');
  $aIntroTitleId = Setting::get('about_intro_title_id', 'Indonesia Neuroscience Institute (INI)');
  $aIntroP1En = Setting::get('about_intro_p1_en', 'The Indonesia Neuroscience Institute (INI) is a collaborative platform uniting clinicians, researchers, educators, and communities to advance neuroscience for a healthier Indonesia and a better tomorrow.');
  $aIntroP1Id = Setting::get('about_intro_p1_id', 'Indonesia Neuroscience Institute (INI) adalah platform kolaboratif yang menyatukan para klinisi, peneliti, pendidik, dan komunitas untuk memajukan neurosains demi Indonesia yang lebih sehat dan masa depan yang lebih cerah.');
  $aIntroP2En = Setting::get('about_intro_p2_en', 'We connect minds, knowledge, and action across Indonesia and beyond to address the growing burden of brain disorders and to unlock the potential of every individual through brain health.');
  $aIntroP2Id = Setting::get('about_intro_p2_id', 'Kami menghubungkan pikiran, pengetahuan, dan tindakan di seluruh Indonesia dan dunia untuk mengatasi beban gangguan saraf yang kian meningkat serta membuka potensi setiap individu melalui kesehatan otak.');
  $aQuoteEn = Setting::get('about_quote_text_en', 'Healthier brains. Stronger people. A brighter Indonesia.');
  $aQuoteId = Setting::get('about_quote_text_id', 'Otak lebih sehat. Insan lebih tangguh. Indonesia lebih cerah.');

  $aWhoTitleEn = Setting::get('about_who_title_en', 'Who We Are');
  $aWhoTitleId = Setting::get('about_who_title_id', 'Siapa Kami (Who We Are)');
  $aWhoTextEn = Setting::get('about_who_text_en', 'INI is a network of healthcare professionals, researchers, educators, students, and community partners who share a common purpose: to advance brain health through collaboration, innovation, and real-world impact. We work across disciplines and sectors to translate neuroscience knowledge into better care, policies, and opportunities for all Indonesians.');
  $aWhoTextId = Setting::get('about_who_text_id', 'INI adalah jejaring dokter spesialis, periset medis, pendidik, mahasiswa, dan mitra komunitas yang memiliki tujuan bersama: memajukan kesehatan otak melalui kolaborasi, inovasi mutakhir, dan dampak nyata. Kami bekerja lintas disiplin ilmu untuk menerjemahkan ilmu neurosains menjadi pelayanan kesehatan yang lebih baik, kebijakan terarah, dan peluang kemajuan bagi seluruh masyarakat Indonesia.');
  $aWhoMottoTitle = Setting::get('about_who_motto_title', 'People. Science. A Brighter Tomorrow.');
  $aWhoMottoSub = Setting::get('about_who_motto_sub', 'Indonesia Neuroscience Institute');

  // Mission
  $aMis1TitleEn = Setting::get('about_mission1_title_en', 'Advance Research');
  $aMis1TitleId = Setting::get('about_mission1_title_id', 'Memajukan Riset');
  $aMis1DescEn = Setting::get('about_mission1_desc_en', 'Generate and translate neuroscience knowledge into real-world solutions.');
  $aMis1DescId = Setting::get('about_mission1_desc_id', 'Menghasilkan dan menerjemahkan pengetahuan neurosains menjadi solusi dunia nyata.');

  $aMis2TitleEn = Setting::get('about_mission2_title_en', 'Educate and Empower');
  $aMis2TitleId = Setting::get('about_mission2_title_id', 'Edukasi & Pemberdayaan');
  $aMis2DescEn = Setting::get('about_mission2_desc_en', 'Build the next generation of neuroscience leaders and increase public awareness.');
  $aMis2DescId = Setting::get('about_mission2_desc_id', 'Membangun generasi penerus pemimpin neurosains dan meningkatkan kesadaran publik.');

  $aMis3TitleEn = Setting::get('about_mission3_title_en', 'Connect Communities');
  $aMis3TitleId = Setting::get('about_mission3_title_id', 'Menghubungkan Komunitas');
  $aMis3DescEn = Setting::get('about_mission3_desc_en', 'Foster collaboration across disciplines, institutions, and society.');
  $aMis3DescId = Setting::get('about_mission3_desc_id', 'Mendorong kolaborasi lintas disiplin ilmu, institusi pendidikan, dan masyarakat.');

  $aMis4TitleEn = Setting::get('about_mission4_title_en', 'Improve Lives');
  $aMis4TitleId = Setting::get('about_mission4_title_id', 'Meningkatkan Kualitas Hidup');
  $aMis4DescEn = Setting::get('about_mission4_desc_en', 'Drive innovations that prevent, diagnose, and treat brain disorders for healthier communities.');
  $aMis4DescId = Setting::get('about_mission4_desc_id', 'Mendorong inovasi pencegahan, diagnosis, dan terapi gangguan saraf bagi komunitas yang lebih sehat.');

  // Vision
  $aVisTitleEn = Setting::get('about_vision_title_en', 'Our Vision');
  $aVisTitleId = Setting::get('about_vision_title_id', 'Visi Kami');
  $aVisTextEn = Setting::get('about_vision_text_en', 'A healthier Indonesia through neuroscience for a brighter tomorrow.');
  $aVisTextId = Setting::get('about_vision_text_id', 'Indonesia yang lebih sehat melalui ilmu neurosains mutakhir untuk hari esok yang lebih cerah.');
  $aVisSlogan = Setting::get('about_vision_slogan', "Healthy Brains.<br>Thriving People.<br>A Stronger Indonesia.");

  // Core Values
  $aVal1TitleEn = Setting::get('about_val1_title_en', 'Integrity');
  $aVal1TitleId = Setting::get('about_val1_title_id', 'Integritas');
  $aVal1DescEn = Setting::get('about_val1_desc_en', 'We uphold the highest ethical standards in all that we do.');
  $aVal1DescId = Setting::get('about_val1_desc_id', 'Menjunjung standar etika tertinggi dalam setiap tindakan.');

  $aVal2TitleEn = Setting::get('about_val2_title_en', 'Collaboration');
  $aVal2TitleId = Setting::get('about_val2_title_id', 'Kolaborasi');
  $aVal2DescEn = Setting::get('about_val2_desc_en', 'We believe in the power of diverse minds working together.');
  $aVal2DescId = Setting::get('about_val2_desc_id', 'Percaya pada kekuatan pikiran yang beragam untuk bersinergi.');

  $aVal3TitleEn = Setting::get('about_val3_title_en', 'Innovation');
  $aVal3TitleId = Setting::get('about_val3_title_id', 'Inovasi');
  $aVal3DescEn = Setting::get('about_val3_desc_en', 'We embrace new ideas to solve real-world challenges.');
  $aVal3DescId = Setting::get('about_val3_desc_id', 'Merangkul gagasan baru demi menjawab tantangan nyata.');

  $aVal4TitleEn = Setting::get('about_val4_title_en', 'Impact');
  $aVal4TitleId = Setting::get('about_val4_title_id', 'Dampak Nyata');
  $aVal4DescEn = Setting::get('about_val4_desc_en', 'We are committed to creating meaningful and lasting change.');
  $aVal4DescId = Setting::get('about_val4_desc_id', 'Berkomitmen menciptakan perubahan bermakna dan berkelanjutan.');

  $aVal5TitleEn = Setting::get('about_val5_title_en', 'Excellence');
  $aVal5TitleId = Setting::get('about_val5_title_id', 'Keunggulan');
  $aVal5DescEn = Setting::get('about_val5_desc_en', 'We pursue the highest standards in research, education, and service.');
  $aVal5DescId = Setting::get('about_val5_desc_id', 'Mengejar standar tertinggi dalam riset, pendidikan, dan pelayanan.');

  // Milestones Timeline
  $aHist2018En = Setting::get('about_hist_2018_en', 'The idea for INI was born among a group of clinicians and researchers.');
  $aHist2018Id = Setting::get('about_hist_2018_id', 'Gagasan pembentukan INI lahir di antara sekelompok klinisi dan periset.');

  $aHist2020En = Setting::get('about_hist_2020_en', 'Initial network formed and community engagements began.');
  $aHist2020Id = Setting::get('about_hist_2020_id', 'Jejaring awal terbentuk dan pelibatan komunitas ilmiah dimulai.');

  $aHist2022En = Setting::get('about_hist_2022_en', 'INI officially established as a collaborative platform with national reach.');
  $aHist2022Id = Setting::get('about_hist_2022_id', 'INI resmi didirikan sebagai platform kolaboratif berjangkauan nasional.');

  $aHist2024En = Setting::get('about_hist_2024_en', 'Expanded programs, partnerships, and scientific events across Indonesia.');
  $aHist2024Id = Setting::get('about_hist_2024_id', 'Ekspansi program, kemitraan global, dan simposium ilmiah di seluruh nusantara.');

  $aHist2025En = Setting::get('about_hist_2025_en', 'Continuing to grow for greater impact — a healthier Indonesia.');
  $aHist2025Id = Setting::get('about_hist_2025_id', 'Terus bertumbuh menciptakan dampak lebih besar — Indonesia yang lebih sehat.');

  // CTA
  $aCtaTitleEn = Setting::get('about_cta_title_en', 'Join Our Community');
  $aCtaTitleId = Setting::get('about_cta_title_id', 'Bergabung dengan Komunitas Kami');
  $aCtaDescEn = Setting::get('about_cta_desc_en', 'Be part of a growing network of professionals, students, and partners dedicated to advancing neuroscience for a better Indonesia.');
  $aCtaDescId = Setting::get('about_cta_desc_id', 'Jadilah bagian dari jaringan profesional, mahasiswa, dan mitra yang berdedikasi memajukan neurosains demi Indonesia yang lebih baik.');
  ?>

  <form action="<?= BASE_URL ?>admin/pages" method=POST" id="pageEditForm">
    <?= csrf_field() ?>
    <input type="hidden" name="view" value="edit_page">
    <input type="hidden" name="slug" value="about-ini">

    <div class="admin-grid-sidebar-layout">
      <!-- 1. Left Subnav / Page Sections list -->
      <div class="admin-card" style="padding:0; overflow:hidden; position:sticky; top:80px;">
        <div class="admin-card-header" style="background:#F8FAFC;">
          <h3 class="admin-card-title" style="font-size:13px; font-weight:800;">
            <i class="bi bi-layout-text-sidebar text-primary"></i> Sections About INI
          </h3>
        </div>
        <div style="padding:10px; display:flex; flex-direction:column; gap:4px;">
          <a href="javascript:void(0)" onclick="selectAboutSec('sec-hero')" id="nav-sec-hero" class="admin-nav-link active" style="font-size:12px; padding:7px 10px;">
            <div class="admin-nav-link-content"><i class="bi bi-image"></i><span>1. Hero & Intro</span></div>
          </a>
          <a href="javascript:void(0)" onclick="selectAboutSec('sec-who')" id="nav-sec-who" class="admin-nav-link" style="font-size:12px; padding:7px 10px;">
            <div class="admin-nav-link-content"><i class="bi bi-people-fill"></i><span>2. Who We Are</span></div>
          </a>
          <a href="javascript:void(0)" onclick="selectAboutSec('sec-mission')" id="nav-sec-mission" class="admin-nav-link" style="font-size:12px; padding:7px 10px;">
            <div class="admin-nav-link-content"><i class="bi bi-bullseye"></i><span>3. Misi (Our Mission)</span></div>
          </a>
          <a href="javascript:void(0)" onclick="selectAboutSec('sec-vision')" id="nav-sec-vision" class="admin-nav-link" style="font-size:12px; padding:7px 10px;">
            <div class="admin-nav-link-content"><i class="bi bi-eye-fill"></i><span>4. Visi (Our Vision)</span></div>
          </a>
          <a href="javascript:void(0)" onclick="selectAboutSec('sec-values')" id="nav-sec-values" class="admin-nav-link" style="font-size:12px; padding:7px 10px;">
            <div class="admin-nav-link-content"><i class="bi bi-gem"></i><span>5. Core Values</span></div>
          </a>
          <a href="javascript:void(0)" onclick="selectAboutSec('sec-history')" id="nav-sec-history" class="admin-nav-link" style="font-size:12px; padding:7px 10px;">
            <div class="admin-nav-link-content"><i class="bi bi-geo-alt-fill"></i><span>6. Sejarah & Timeline</span></div>
          </a>
          <a href="javascript:void(0)" onclick="selectAboutSec('sec-cta')" id="nav-sec-cta" class="admin-nav-link" style="font-size:12px; padding:7px 10px;">
            <div class="admin-nav-link-content"><i class="bi bi-megaphone-fill"></i><span>7. Call To Action</span></div>
          </a>
        </div>
      </div>

      <!-- 2. Center Column: Dynamic Section Cards -->
      <div>
        <!-- Language Switch Tabs -->
        <div class="admin-card" style="padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px;">
          <div style="display:flex; align-items:center; gap:8px;">
            <span style="font-size:12px; font-weight:700; color:var(--admin-navy);">Bahasa Pengeditan:</span>
            <button type="button" class="admin-btn admin-btn-primary admin-btn-sm" id="tabBtnEn" onclick="switchLangTab('en')">English (EN)</button>
            <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" id="tabBtnId" onclick="switchLangTab('id')">Bahasa Indonesia (ID)</button>
          </div>
          <button type="submit" class="admin-btn admin-btn-primary admin-btn-sm" style="padding:7px 16px;">
            <i class="bi bi-check2-circle"></i> Simpan Semua Perubahan
          </button>
        </div>

        <!-- SECTION 1: HERO & INTRO -->
        <div id="sec-hero" class="about-sec-card admin-card" style="padding:22px; margin-bottom:20px;">
          <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:16px;">
            <h3 style="font-size:16px; font-weight:800; color:var(--admin-navy); margin:0;">1. Hero Banner & Intro Quote Box</h3>
            <p style="font-size:11.5px; color:#64748B; margin:2px 0 0 0;">Teks headline atas dan kotak pembuka deskripsi INI beserta kutipan inspiratif.</p>
          </div>

          <!-- EN -->
          <div class="lang-group-en">
            <div class="admin-form-group">
              <label class="admin-label">Hero Title (EN)</label>
              <input type="text" name="about_hero_title_en" value="<?= e($aHeroTitleEn) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Hero Subtitle (EN)</label>
              <input type="text" name="about_hero_subtitle_en" value="<?= e($aHeroSubEn) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Intro Paragraph 1 (EN)</label>
              <textarea name="about_intro_p1_en" rows="3" class="admin-textarea"><?= e($aIntroP1En) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Intro Paragraph 2 (EN)</label>
              <textarea name="about_intro_p2_en" rows="3" class="admin-textarea"><?= e($aIntroP2En) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Quote Callout Text (EN)</label>
              <input type="text" name="about_quote_text_en" value="<?= e($aQuoteEn) ?>" class="admin-input">
            </div>
          </div>

          <!-- ID -->
          <div class="lang-group-id" style="display:none;">
            <div class="admin-form-group">
              <label class="admin-label">Judul Utama Hero (ID)</label>
              <input type="text" name="about_hero_title_id" value="<?= e($aHeroTitleId) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Subjudul Hero (ID)</label>
              <input type="text" name="about_hero_subtitle_id" value="<?= e($aHeroSubId) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Paragraf Pembuka 1 (ID)</label>
              <textarea name="about_intro_p1_id" rows="3" class="admin-textarea"><?= e($aIntroP1Id) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Paragraf Pembuka 2 (ID)</label>
              <textarea name="about_intro_p2_id" rows="3" class="admin-textarea"><?= e($aIntroP2Id) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Teks Kutipan Box (ID)</label>
              <input type="text" name="about_quote_text_id" value="<?= e($aQuoteId) ?>" class="admin-input">
            </div>
          </div>
        </div>

        <!-- SECTION 2: WHO WE ARE -->
        <div id="sec-who" class="about-sec-card admin-card" style="padding:22px; margin-bottom:20px;">
          <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:16px;">
            <h3 style="font-size:16px; font-weight:800; color:var(--admin-navy); margin:0;">2. Who We Are (Siapa Kami)</h3>
            <p style="font-size:11.5px; color:#64748B; margin:2px 0 0 0;">Profil jejaring INI dan kartu visual slogan.</p>
          </div>

          <div class="lang-group-en">
            <div class="admin-form-group">
              <label class="admin-label">Section Title (EN)</label>
              <input type="text" name="about_who_title_en" value="<?= e($aWhoTitleEn) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Description Text (EN)</label>
              <textarea name="about_who_text_en" rows="4" class="admin-textarea"><?= e($aWhoTextEn) ?></textarea>
            </div>
          </div>

          <div class="lang-group-id" style="display:none;">
            <div class="admin-form-group">
              <label class="admin-label">Judul Bagian (ID)</label>
              <input type="text" name="about_who_title_id" value="<?= e($aWhoTitleId) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Teks Deskripsi (ID)</label>
              <textarea name="about_who_text_id" rows="4" class="admin-textarea"><?= e($aWhoTextId) ?></textarea>
            </div>
          </div>

          <div class="admin-form-grid-2col admin-form-group">
            <div>
              <label class="admin-label">Motto Banner Title</label>
              <input type="text" name="about_who_motto_title" value="<?= e($aWhoMottoTitle) ?>" class="admin-input">
            </div>
            <div>
              <label class="admin-label">Motto Banner Subtitle</label>
              <input type="text" name="about_who_motto_sub" value="<?= e($aWhoMottoSub) ?>" class="admin-input">
            </div>
          </div>
        </div>

        <!-- SECTION 3: MISSION -->
        <div id="sec-mission" class="about-sec-card admin-card" style="padding:22px; margin-bottom:20px;">
          <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:16px;">
            <h3 style="font-size:16px; font-weight:800; color:var(--admin-navy); margin:0;">3. Misi Kami (Our Mission &mdash; 4 Pilar)</h3>
            <p style="font-size:11.5px; color:#64748B; margin:2px 0 0 0;">Empat pilar utama misi Indonesia Neuroscience Institute.</p>
          </div>

          <div class="lang-group-en">
            <!-- Pillar 1 -->
            <div style="background:#F8FAFC; padding:14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:12px;">
              <strong style="color:var(--admin-navy); font-size:12.5px; display:block; margin-bottom:6px;">Pilar 1: Research</strong>
              <input type="text" name="about_mission1_title_en" value="<?= e($aMis1TitleEn) ?>" class="admin-input" style="margin-bottom:6px;" placeholder="Mission Title (EN)">
              <textarea name="about_mission1_desc_en" rows="2" class="admin-textarea" placeholder="Mission Description (EN)"><?= e($aMis1DescEn) ?></textarea>
            </div>
            <!-- Pillar 2 -->
            <div style="background:#F8FAFC; padding:14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:12px;">
              <strong style="color:var(--admin-navy); font-size:12.5px; display:block; margin-bottom:6px;">Pilar 2: Education</strong>
              <input type="text" name="about_mission2_title_en" value="<?= e($aMis2TitleEn) ?>" class="admin-input" style="margin-bottom:6px;" placeholder="Mission Title (EN)">
              <textarea name="about_mission2_desc_en" rows="2" class="admin-textarea" placeholder="Mission Description (EN)"><?= e($aMis2DescEn) ?></textarea>
            </div>
            <!-- Pillar 3 -->
            <div style="background:#F8FAFC; padding:14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:12px;">
              <strong style="color:var(--admin-navy); font-size:12.5px; display:block; margin-bottom:6px;">Pilar 3: Community</strong>
              <input type="text" name="about_mission3_title_en" value="<?= e($aMis3TitleEn) ?>" class="admin-input" style="margin-bottom:6px;" placeholder="Mission Title (EN)">
              <textarea name="about_mission3_desc_en" rows="2" class="admin-textarea" placeholder="Mission Description (EN)"><?= e($aMis3DescEn) ?></textarea>
            </div>
            <!-- Pillar 4 -->
            <div style="background:#F8FAFC; padding:14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:12px;">
              <strong style="color:var(--admin-navy); font-size:12.5px; display:block; margin-bottom:6px;">Pilar 4: Healthcare & Impact</strong>
              <input type="text" name="about_mission4_title_en" value="<?= e($aMis4TitleEn) ?>" class="admin-input" style="margin-bottom:6px;" placeholder="Mission Title (EN)">
              <textarea name="about_mission4_desc_en" rows="2" class="admin-textarea" placeholder="Mission Description (EN)"><?= e($aMis4DescEn) ?></textarea>
            </div>
          </div>

          <div class="lang-group-id" style="display:none;">
            <!-- Pilar 1 ID -->
            <div style="background:#F8FAFC; padding:14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:12px;">
              <strong style="color:var(--admin-navy); font-size:12.5px; display:block; margin-bottom:6px;">Pilar 1: Riset</strong>
              <input type="text" name="about_mission1_title_id" value="<?= e($aMis1TitleId) ?>" class="admin-input" style="margin-bottom:6px;" placeholder="Judul Misi (ID)">
              <textarea name="about_mission1_desc_id" rows="2" class="admin-textarea" placeholder="Deskripsi Misi (ID)"><?= e($aMis1DescId) ?></textarea>
            </div>
            <!-- Pilar 2 ID -->
            <div style="background:#F8FAFC; padding:14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:12px;">
              <strong style="color:var(--admin-navy); font-size:12.5px; display:block; margin-bottom:6px;">Pilar 2: Edukasi</strong>
              <input type="text" name="about_mission2_title_id" value="<?= e($aMis2TitleId) ?>" class="admin-input" style="margin-bottom:6px;" placeholder="Judul Misi (ID)">
              <textarea name="about_mission2_desc_id" rows="2" class="admin-textarea" placeholder="Deskripsi Misi (ID)"><?= e($aMis2DescId) ?></textarea>
            </div>
            <!-- Pilar 3 ID -->
            <div style="background:#F8FAFC; padding:14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:12px;">
              <strong style="color:var(--admin-navy); font-size:12.5px; display:block; margin-bottom:6px;">Pilar 3: Komunitas</strong>
              <input type="text" name="about_mission3_title_id" value="<?= e($aMis3TitleId) ?>" class="admin-input" style="margin-bottom:6px;" placeholder="Judul Misi (ID)">
              <textarea name="about_mission3_desc_id" rows="2" class="admin-textarea" placeholder="Deskripsi Misi (ID)"><?= e($aMis3DescId) ?></textarea>
            </div>
            <!-- Pilar 4 ID -->
            <div style="background:#F8FAFC; padding:14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:12px;">
              <strong style="color:var(--admin-navy); font-size:12.5px; display:block; margin-bottom:6px;">Pilar 4: Pelayanan Kesehatan</strong>
              <input type="text" name="about_mission4_title_id" value="<?= e($aMis4TitleId) ?>" class="admin-input" style="margin-bottom:6px;" placeholder="Judul Misi (ID)">
              <textarea name="about_mission4_desc_id" rows="2" class="admin-textarea" placeholder="Deskripsi Misi (ID)"><?= e($aMis4DescId) ?></textarea>
            </div>
          </div>
        </div>

        <!-- SECTION 4: VISION -->
        <div id="sec-vision" class="about-sec-card admin-card" style="padding:22px; margin-bottom:20px;">
          <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:16px;">
            <h3 style="font-size:16px; font-weight:800; color:var(--admin-navy); margin:0;">4. Visi Kami (Our Vision)</h3>
            <p style="font-size:11.5px; color:#64748B; margin:2px 0 0 0;">Pernyataan visi strategis masa depan neurosains dan slogan banner.</p>
          </div>

          <div class="lang-group-en">
            <div class="admin-form-group">
              <label class="admin-label">Vision Headline (EN)</label>
              <input type="text" name="about_vision_title_en" value="<?= e($aVisTitleEn) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Vision Statement (EN)</label>
              <textarea name="about_vision_text_en" rows="3" class="admin-textarea"><?= e($aVisTextEn) ?></textarea>
            </div>
          </div>

          <div class="lang-group-id" style="display:none;">
            <div class="admin-form-group">
              <label class="admin-label">Judul Visi (ID)</label>
              <input type="text" name="about_vision_title_id" value="<?= e($aVisTitleId) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Pernyataan Visi (ID)</label>
              <textarea name="about_vision_text_id" rows="3" class="admin-textarea"><?= e($aVisTextId) ?></textarea>
            </div>
          </div>

          <div class="admin-form-group">
            <label class="admin-label">Vision Card Slogan (HTML / Line break)</label>
            <input type="text" name="about_vision_slogan" value="<?= e($aVisSlogan) ?>" class="admin-input">
          </div>
        </div>

        <!-- SECTION 5: CORE VALUES -->
        <div id="sec-values" class="about-sec-card admin-card" style="padding:22px; margin-bottom:20px;">
          <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:16px;">
            <h3 style="font-size:16px; font-weight:800; color:var(--admin-navy); margin:0;">5. Nilai-Nilai Utama (Core Values &mdash; 5 Nilai)</h3>
            <p style="font-size:11.5px; color:#64748B; margin:2px 0 0 0;">Prinsip etika dan budaya kerja organisasi.</p>
          </div>

          <div class="lang-group-en">
            <!-- Val 1 -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">1. Integrity (EN)</strong>
              <input type="text" name="about_val1_title_en" value="<?= e($aVal1TitleEn) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val1_desc_en" value="<?= e($aVal1DescEn) ?>" class="admin-input">
            </div>
            <!-- Val 2 -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">2. Collaboration (EN)</strong>
              <input type="text" name="about_val2_title_en" value="<?= e($aVal2TitleEn) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val2_desc_en" value="<?= e($aVal2DescEn) ?>" class="admin-input">
            </div>
            <!-- Val 3 -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">3. Innovation (EN)</strong>
              <input type="text" name="about_val3_title_en" value="<?= e($aVal3TitleEn) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val3_desc_en" value="<?= e($aVal3DescEn) ?>" class="admin-input">
            </div>
            <!-- Val 4 -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">4. Impact (EN)</strong>
              <input type="text" name="about_val4_title_en" value="<?= e($aVal4TitleEn) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val4_desc_en" value="<?= e($aVal4DescEn) ?>" class="admin-input">
            </div>
            <!-- Val 5 -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">5. Excellence (EN)</strong>
              <input type="text" name="about_val1_title_en" value="<?= e($aVal5TitleEn) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val1_desc_en" value="<?= e($aVal5DescEn) ?>" class="admin-input">
            </div>
          </div>

          <div class="lang-group-id" style="display:none;">
            <!-- Val 1 ID -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">1. Integritas (ID)</strong>
              <input type="text" name="about_val1_title_id" value="<?= e($aVal1TitleId) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val1_desc_id" value="<?= e($aVal1DescId) ?>" class="admin-input">
            </div>
            <!-- Val 2 ID -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">2. Kolaborasi (ID)</strong>
              <input type="text" name="about_val2_title_id" value="<?= e($aVal2TitleId) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val2_desc_id" value="<?= e($aVal2DescId) ?>" class="admin-input">
            </div>
            <!-- Val 3 ID -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">3. Inovasi (ID)</strong>
              <input type="text" name="about_val3_title_id" value="<?= e($aVal3TitleId) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val3_desc_id" value="<?= e($aVal3DescId) ?>" class="admin-input">
            </div>
            <!-- Val 4 ID -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">4. Dampak Nyata (ID)</strong>
              <input type="text" name="about_val4_title_id" value="<?= e($aVal4TitleId) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val4_desc_id" value="<?= e($aVal4DescId) ?>" class="admin-input">
            </div>
            <!-- Val 5 ID -->
            <div style="background:#F8FAFC; padding:12px 14px; border:1px solid #E2E8F0; border-radius:8px; margin-bottom:10px;">
              <strong style="color:var(--admin-navy); font-size:12px;">5. Keunggulan (ID)</strong>
              <input type="text" name="about_val5_title_id" value="<?= e($aVal5TitleId) ?>" class="admin-input" style="margin:4px 0;">
              <input type="text" name="about_val5_desc_id" value="<?= e($aVal5DescId) ?>" class="admin-input">
            </div>
          </div>
        </div>

        <!-- SECTION 6: HISTORY & TIMELINE -->
        <div id="sec-history" class="about-sec-card admin-card" style="padding:22px; margin-bottom:20px;">
          <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:16px;">
            <h3 style="font-size:16px; font-weight:800; color:var(--admin-navy); margin:0;">6. Sejarah & Tonggak Perjalanan (Milestones Timeline)</h3>
            <p style="font-size:11.5px; color:#64748B; margin:2px 0 0 0;">Perkembangan INI dari gagasan awal hingga platform nasional.</p>
          </div>

          <div class="lang-group-en">
            <div class="admin-form-group">
              <label class="admin-label">Milestone 2018 (EN)</label>
              <textarea name="about_hist_2018_en" rows="2" class="admin-textarea"><?= e($aHist2018En) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Milestone 2020 (EN)</label>
              <textarea name="about_hist_2020_en" rows="2" class="admin-textarea"><?= e($aHist2020En) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Milestone 2022 (EN)</label>
              <textarea name="about_hist_2022_en" rows="2" class="admin-textarea"><?= e($aHist2022En) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Milestone 2024 (EN)</label>
              <textarea name="about_hist_2024_en" rows="2" class="admin-textarea"><?= e($aHist2024En) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Milestone 2025+ (EN)</label>
              <textarea name="about_hist_2025_en" rows="2" class="admin-textarea"><?= e($aHist2025En) ?></textarea>
            </div>
          </div>

          <div class="lang-group-id" style="display:none;">
            <div class="admin-form-group">
              <label class="admin-label">Tonggak 2018 (ID)</label>
              <textarea name="about_hist_2018_id" rows="2" class="admin-textarea"><?= e($aHist2018Id) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Tonggak 2020 (ID)</label>
              <textarea name="about_hist_2020_id" rows="2" class="admin-textarea"><?= e($aHist2020Id) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Tonggak 2022 (ID)</label>
              <textarea name="about_hist_2022_id" rows="2" class="admin-textarea"><?= e($aHist2022Id) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Tonggak 2024 (ID)</label>
              <textarea name="about_hist_2024_id" rows="2" class="admin-textarea"><?= e($aHist2024Id) ?></textarea>
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Tonggak 2025+ (ID)</label>
              <textarea name="about_hist_2025_id" rows="2" class="admin-textarea"><?= e($aHist2025Id) ?></textarea>
            </div>
          </div>
        </div>

        <!-- SECTION 7: CTA -->
        <div id="sec-cta" class="about-sec-card admin-card" style="padding:22px; margin-bottom:20px;">
          <div style="border-bottom:1px solid #E2E8F0; padding-bottom:10px; margin-bottom:16px;">
            <h3 style="font-size:16px; font-weight:800; color:var(--admin-navy); margin:0;">7. Call To Action (Bottom Strip)</h3>
            <p style="font-size:11.5px; color:#64748B; margin:2px 0 0 0;">Banner ajakan bergabung sebelum footer halaman.</p>
          </div>

          <div class="lang-group-en">
            <div class="admin-form-group">
              <label class="admin-label">CTA Title (EN)</label>
              <input type="text" name="about_cta_title_en" value="<?= e($aCtaTitleEn) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">CTA Description (EN)</label>
              <textarea name="about_cta_desc_en" rows="3" class="admin-textarea"><?= e($aCtaDescEn) ?></textarea>
            </div>
          </div>

          <div class="lang-group-id" style="display:none;">
            <div class="admin-form-group">
              <label class="admin-label">Judul CTA (ID)</label>
              <input type="text" name="about_cta_title_id" value="<?= e($aCtaTitleId) ?>" class="admin-input">
            </div>
            <div class="admin-form-group">
              <label class="admin-label">Deskripsi CTA (ID)</label>
              <textarea name="about_cta_desc_id" rows="3" class="admin-textarea"><?= e($aCtaDescId) ?></textarea>
            </div>
          </div>
        </div>

        <div style="display:flex; justify-content:space-between; align-items:center; margin-top:20px; flex-wrap:wrap; gap:10px;">
          <button type="submit" class="admin-btn admin-btn-primary" style="padding:10px 24px;">
            <i class="bi bi-check2-circle"></i> Simpan Semua Konten Halaman
          </button>
          <a href="<?= BASE_URL ?>about" target="_blank" class="admin-btn admin-btn-secondary">
            <i class="bi bi-box-arrow-up-right"></i> Lihat di Web Publik &nearr;
          </a>
        </div>
      </div>

      <!-- 3. Right Sidebar: Page Settings & Live Preview -->
      <div>
        <!-- Live Preview Card -->
        <div class="admin-card" style="margin-bottom:20px;">
          <div class="admin-card-header">
            <h3 class="admin-card-title" style="font-size:13.5px;">
              <i class="bi bi-laptop text-primary"></i> Live Preview
            </h3>
            <a href="<?= BASE_URL ?>about" target="_blank" style="font-size:11px; color:var(--admin-primary); font-weight:700; text-decoration:none;">Buka di Tab Baru &nearr;</a>
          </div>
          <div style="padding:16px;">
            <div style="border:1px solid #CBD5E1; border-radius:8px; overflow:hidden; background:#0B1736; box-shadow:0 4px 12px rgba(0,0,0,0.06);">
              <div style="background:#0F172A; padding:4px 8px; display:flex; align-items:center; gap:4px;">
                <span style="width:6px; height:6px; border-radius:50%; background:#EF4444;"></span>
                <span style="width:6px; height:6px; border-radius:50%; background:#F59E0B;"></span>
                <span style="width:6px; height:6px; border-radius:50%; background:#10B981;"></span>
                <span style="font-size:9.5px; color:#94A3B8; margin-left:6px; font-family:monospace;">https://ini.or.id/about.php</span>
              </div>
              <img src="<?= BASE_URL ?>assets/images/about_hero_banner.png" style="width:100%; height:120px; object-fit:cover;">
            </div>
            <div style="margin-top:12px; font-size:11.5px; color:#475569; line-height:1.5;">
              <strong style="color:var(--admin-navy);">About Indonesia Neuroscience Institute</strong>
              <p style="margin:4px 0 0 0; font-size:11px; color:#64748B;">Halaman profil lengkap: Visi, Misi, Sejarah, Nilai Utama, dan Tata Kelola.</p>
            </div>
          </div>
        </div>

        <!-- Page Settings Card -->
        <div class="admin-card" style="padding:20px;">
          <h3 class="admin-card-title" style="font-size:13.5px; margin-bottom:12px;">
            <i class="bi bi-gear-fill text-secondary"></i> Status Publikasi
          </h3>
          
          <div class="admin-form-group">
            <label class="admin-label">Status</label>
            <select class="admin-select" name="about_page_status">
              <option value="Published" selected>🟢 Published & Live</option>
              <option value="Draft">🟡 Draft</option>
            </select>
          </div>

          <div class="admin-form-group">
            <label class="admin-label">Penulis / Editor</label>
            <div style="display:flex; align-items:center; gap:8px;">
              <img src="<?= BASE_URL ?>assets/images/dr-sari.svg" style="width:28px; height:28px; border-radius:50%; border:1px solid #BFDBFE;">
              <span style="font-size:12px; font-weight:700; color:var(--admin-navy);">Dr. Sari Wulandari</span>
            </div>
          </div>

          <div class="admin-form-group">
            <label class="admin-label">URL Slug</label>
            <input type="text" value="about" readonly class="admin-input" style="font-family:monospace; font-size:12px; background:#F8FAFC;">
          </div>
        </div>
      </div>
    </div>
  </form>
<?php endif; ?>

<script>
function switchLangTab(lang) {
  const tabEn = document.getElementById('tabBtnEn');
  const tabId = document.getElementById('tabBtnId');
  const groupsEn = document.querySelectorAll('.lang-group-en');
  const groupsId = document.querySelectorAll('.lang-group-id');

  if (lang === 'en') {
    if (tabEn) tabEn.className = 'admin-btn admin-btn-primary admin-btn-sm';
    if (tabId) tabId.className = 'admin-btn admin-btn-secondary admin-btn-sm';
    groupsEn.forEach(el => el.style.display = 'block');
    groupsId.forEach(el => el.style.display = 'none');
  } else {
    if (tabEn) tabEn.className = 'admin-btn admin-btn-secondary admin-btn-sm';
    if (tabId) tabId.className = 'admin-btn admin-btn-primary admin-btn-sm';
    groupsEn.forEach(el => el.style.display = 'none');
    groupsId.forEach(el => el.style.display = 'block');
  }
}

function selectAboutSec(secId) {
  const targetEl = document.getElementById(secId);
  if (targetEl) {
    targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
    targetEl.style.transition = 'outline 0.3s ease';
    targetEl.style.outline = '2px solid #0D6EFD';
    setTimeout(() => { targetEl.style.outline = 'none'; }, 1500);
  }

  // Update nav link active state
  document.querySelectorAll('.admin-nav-link').forEach(link => link.classList.remove('active'));
  const navLink = document.getElementById('nav-' + secId);
  if (navLink) navLink.classList.add('active');
}

// Auto-scroll if hash in URL (e.g. #section-vision or #sec-vision)
window.addEventListener('load', function() {
  const hash = window.location.hash;
  if (hash) {
    let cleanHash = hash.replace('#section-', 'sec-').replace('#', '');
    if (!cleanHash.startsWith('sec-')) cleanHash = 'sec-' + cleanHash;
    selectAboutSec(cleanHash);
  }
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>

