<?php
/**
 * View: Programs & Initiatives
 * Variables available:
 * @var string $pageTitle
 * @var array $programs
 * @var int $previewId
 */
$programsList = !empty($programs) ? $programs : [];
$previewProgram = null;
if ($previewId) {
    foreach ($programsList as $p) {
        if ((int)$p['id'] === $previewId) {
            $previewProgram = $p;
            break;
        }
    }
}


if ($previewId && $previewProgram):
    $previewTitle = ($current_lang ?? 'en') === 'id' && !empty($previewProgram['title_id'])
        ? $previewProgram['title_id']
        : $previewProgram['title_en'];
    $previewShort = ($current_lang ?? 'en') === 'id' && !empty($previewProgram['subtitle_id'])
        ? $previewProgram['subtitle_id']
        : ($previewProgram['subtitle_en'] ?? '');
    $previewDescription = ($current_lang ?? 'en') === 'id' && !empty($previewProgram['description_id'])
        ? $previewProgram['description_id']
        : ($previewProgram['description_en'] ?? '');
    $previewImage = trim((string)($previewProgram['image'] ?? ''));
    if ($previewImage === '') {
        $previewImage = BASE_URL . 'assets/images/brain-hero.svg';
    } elseif (!preg_match('#^https?://#i', $previewImage)) {
        $previewImage = BASE_URL . ltrim($previewImage, '/');
    }
?>
<main>
  <section class="page-hero">
    <div class="container">
      <div class="breadcrumbs"><a href="<?= BASE_URL ?>programs.php"><?= e(__('nav_programs')) ?></a><span>&gt;</span><span><?= e($previewTitle) ?></span></div>
      <div style="max-width:860px;">
        <span class="section-pretitle"><?= e($previewProgram['category'] ?? 'Program') ?></span>
        <h1 class="page-hero-title"><?= e($previewTitle) ?></h1>
        <?php if ($previewShort !== ''): ?><div class="page-hero-subtitle"><?= $previewShort ?></div><?php endif; ?>
      </div>
    </div>
  </section>
  <section class="section">
    <div class="container" style="max-width:1000px;">
      <div class="card" style="padding:24px;">
        <img src="<?= e($previewImage) ?>" alt="<?= e($previewTitle) ?>" style="display:block;width:100%;max-height:360px;object-fit:cover;border-radius:10px;margin-bottom:24px;" onerror="this.onerror=null;this.src='<?= e(BASE_URL . 'assets/images/brain-hero.svg', ENT_QUOTES) ?>';">
        <div style="font-size:14px;line-height:1.75;color:#334155;"><?= $previewDescription ?></div>
      </div>
    </div>
  </section>
</main>
<?php  return; endif; ?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <span>Programs</span>
      </div>
      <h1 class="page-hero-title">Programs</h1>
      <p style="font-size:13px; font-weight:700; color:#38BDF8; letter-spacing:1px; margin-bottom:8px;">PEOPLE | KNOWLEDGE | IMPACT</p>
      <p class="page-hero-subtitle">
        INI programs are designed to advance neuroscience through education, research, collaboration, and community engagement. Together, we nurture talent, generate knowledge, and create real-world impact for a healthier Indonesia.
      </p>
      <div style="display:flex; gap:12px; margin-top:20px; flex-wrap:wrap;">
        <a href="#all-programs" class="btn btn-primary" style="background:#1565C0; font-weight:700;">Explore Our Programs &rarr;</a>
        <a href="<?= BASE_URL ?>membership.php" class="btn btn-outline-white">Become a Member</a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia"><?= e(__('hero_indonesia_tagline')) ?></div>
      <div class="brain-map-wrapper" style="max-width:340px;">
        <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Brain Map">
      </div>
    </div>
  </div>
</section>

<!-- Flagship Initiatives (2 Horizontal Featured Cards) -->
<section class="section" id="flagship">
  <div class="container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
      <div>
        <span class="section-pretitle">FEATURED PROGRAMS</span>
        <h2 class="section-title">Flagship Initiatives for Greater Impact</h2>
      </div>
      <a href="#all-programs" class="btn btn-secondary btn-sm" style="font-size:11px;">View All Programs &rarr;</a>
    </div>

    <div class="grid-responsive-equal-2col" style="gap:24px;">
      <?php
      $flagships = array_filter($programsList, fn($p) => !empty($p['is_flagship']));
      if (empty($flagships)) $flagships = array_slice($programsList, 0, 2);
      foreach ($flagships as $fp):
          $fTitle = (($current_lang ?? 'en') === 'id' && !empty($fp['title_id'])) ? $fp['title_id'] : $fp['title_en'];
          $fDesc = (($current_lang ?? 'en') === 'id' && !empty($fp['subtitle_id'])) ? $fp['subtitle_id'] : ($fp['subtitle_en'] ?? ($fp['description_en'] ?? ''));
      ?>
      <div class="card" style="display:flex; gap:20px; padding:20px; align-items:center; flex-wrap:wrap;">
        <div style="width:140px; height:120px; border-radius:8px; background:#0F356B; overflow:hidden; flex-shrink:0; display:flex; align-items:center; justify-content:center; color:#38BDF8; margin:0 auto;">
          <svg width="48" height="48" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg>
        </div>
        <div style="flex:1; min-width:200px;">
          <span class="badge" style="background:#DBEAFE; color:#1D4ED8; margin-bottom:6px;"><?= strtoupper(e($fp['category'] ?? 'FEATURED')) ?></span>
          <h3 style="font-size:16px; font-weight:800; color:var(--navy); margin-bottom:4px;"><?= e($fTitle) ?></h3>
          <p style="font-size:12px; color:#475569; line-height:1.5; margin-bottom:12px;"><?= e($fDesc) ?></p>
          <a href="<?= BASE_URL ?>programs.php?preview_id=<?= (int)$fp['id'] ?>" style="font-size:12px; font-weight:700; color:var(--blue);">Learn More &rarr;</a>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- All Programs Grid with Category Tabs -->
<section class="section section-bg-light" id="all-programs">
  <div class="container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:12px; margin-bottom:24px;">
      <div>
        <span class="section-pretitle">OUR COMPLETE PORTFOLIO</span>
        <h2 class="section-title">Explore All Programs</h2>
      </div>

      <!-- Category Filter Tabs -->
      <div class="filter-tabs" style="display:flex; gap:8px; flex-wrap:wrap;">
        <button class="btn btn-secondary btn-sm filter-tab-btn active" data-category="all">All (<?= count($programsList) ?>)</button>
        <button class="btn btn-secondary btn-sm filter-tab-btn" data-category="education">Education</button>
        <button class="btn btn-secondary btn-sm filter-tab-btn" data-category="research">Research</button>
        <button class="btn btn-secondary btn-sm filter-tab-btn" data-category="community">Community</button>
        <button class="btn btn-secondary btn-sm filter-tab-btn" data-category="collaboration">Collaboration</button>
      </div>
    </div>

    <div class="grid-responsive-3col">
      <?php foreach ($programsList as $prog): 
          $cat = strtolower($prog['category'] ?? 'education');
          $title = (($current_lang ?? 'en') === 'id' && !empty($prog['title_id'])) ? $prog['title_id'] : $prog['title_en'];
          $desc = (($current_lang ?? 'en') === 'id' && !empty($prog['subtitle_id'])) ? $prog['subtitle_id'] : ($prog['subtitle_en'] ?? ($prog['description_en'] ?? ''));
      ?>
      <div class="card filterable-item" data-category="<?= e($cat) ?>" style="padding:20px;">
        <div class="focus-icon" style="margin-bottom:12px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg></div>
        <h4 style="font-size:15px; font-weight:800; color:var(--navy); margin-bottom:6px;"><?= e($title) ?></h4>
        <p style="font-size:12px; color:#64748B; line-height:1.5; margin-bottom:14px;"><?= e($desc) ?></p>
        <a href="<?= BASE_URL ?>programs.php?preview_id=<?= (int)$prog['id'] ?>" style="font-size:12px; font-weight:700; color:var(--blue);">Learn More &rarr;</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Our Impact Metrics -->
<section class="section" id="impact">
  <div class="container">
    <div style="text-align:center; margin-bottom:32px;">
      <span class="section-pretitle">OUR IMPACT</span>
      <h2 class="section-title">Creating Lasting Change Through Our Programs</h2>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(180px, 1fr)); gap:20px; text-align:center;">
      <div class="card" style="padding:24px 16px;">
        <div class="stat-number" style="font-size:26px; color:var(--navy);">1,200+</div>
        <h5 style="font-size:13px; font-weight:800; color:var(--navy); margin:4px 0;">Students & Professionals Trained</h5>
        <p style="font-size:11px; color:#64748B;">Building the next generation of neuroscience leaders.</p>
      </div>
      <div class="card" style="padding:24px 16px;">
        <div class="stat-number" style="font-size:26px; color:var(--navy);">300+</div>
        <h5 style="font-size:13px; font-weight:800; color:var(--navy); margin:4px 0;">Research Projects Supported</h5>
        <p style="font-size:11px; color:#64748B;">Driving scientific discovery and innovation.</p>
      </div>
      <div class="card" style="padding:24px 16px;">
        <div class="stat-number" style="font-size:26px; color:var(--navy);">50+</div>
        <h5 style="font-size:13px; font-weight:800; color:var(--navy); margin:4px 0;">National & Global Partners</h5>
        <p style="font-size:11px; color:#64748B;">Strengthening international collaboration.</p>
      </div>
      <div class="card" style="padding:24px 16px;">
        <div class="stat-number" style="font-size:26px; color:var(--navy);">100,000+</div>
        <h5 style="font-size:13px; font-weight:800; color:var(--navy); margin:4px 0;">Community Members Reached</h5>
        <p style="font-size:11px; color:#64748B;">Expanding brain health awareness across Indonesia.</p>
      </div>
    </div>

    <!-- Propose Collaboration CTA Banner -->
    <div style="margin-top:36px; background:#fff; border:1px solid var(--border-color); border-radius:10px; padding:24px 30px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
      <div>
        <span style="font-size:10.5px; font-weight:700; color:var(--blue); letter-spacing:1px; text-transform:uppercase;">LET'S BUILD A BRIGHTER TOMORROW TOGETHER</span>
        <h3 style="font-size:18px; font-weight:800; color:var(--navy); margin:2px 0 4px;">Propose a Collaboration or Join a Program</h3>
        <p style="font-size:12.5px; color:#475569;">Whether you are a student, researcher, clinician, or community partner, there are many ways to get involved.</p>
      </div>
      <div style="display:flex; gap:10px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>contact.php" class="btn btn-primary btn-sm">Propose a Collaboration &rarr;</a>
        <a href="<?= BASE_URL ?>membership.php" class="btn btn-secondary btn-sm">Join a Program &rarr;</a>
      </div>
    </div>
  </div>
</section>

<script>
document.querySelectorAll('.filter-tab-btn').forEach(btn => {
  btn.addEventListener('click', function() {
    document.querySelectorAll('.filter-tab-btn').forEach(b => b.classList.remove('active'));
    this.classList.add('active');
    const cat = this.dataset.category;
    document.querySelectorAll('.filterable-item').forEach(item => {
      if (cat === 'all' || item.dataset.category === cat) {
        item.style.display = 'block';
      } else {
        item.style.display = 'none';
      }
    });
  });
});
</script>

