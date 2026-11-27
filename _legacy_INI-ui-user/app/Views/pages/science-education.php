<?php
/**
 * View: Science & Education Page
 * Variables available:
 * @var string $pageTitle
 * @var array $featuredPublication
 * @var array $morePublications
 * @var array $guidelines
 * @var string $searchQ
 */
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <span>Science & Education</span>
      </div>
      <h1 class="page-hero-title">Science & Education</h1>
      <p style="font-size:13px; font-weight:700; color:#38BDF8; letter-spacing:1px; margin-bottom:8px;">KNOWLEDGE TODAY. A HEALTHIER TOMORROW.</p>
      <p class="page-hero-subtitle">
        INI is committed to advancing neuroscience through high-quality education, open access to scientific resources, and knowledge sharing across Indonesia and beyond.
      </p>
      <div style="display:flex; gap:12px; margin-top:20px; flex-wrap:wrap;">
        <a href="#search" class="btn btn-primary" style="background:#1565C0; font-weight:700;">Explore Resources &rarr;</a>
        <a href="#for-students" class="btn btn-outline-white">For Students</a>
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

<!-- Search Our Resources Bar -->
<section class="section section-bg-light" id="search" style="padding:32px 0;">
  <div class="container">
    <div class="card" style="padding:24px;">
      <div style="margin-bottom:12px;">
        <h3 style="font-size:18px; font-weight:800; color:var(--navy); margin-bottom:4px;">Search Our Resources</h3>
        <p style="font-size:12.5px; color:var(--text-muted);">Find publications, guidelines, educational materials, and more from our database.</p>
      </div>

      <form action="<?= BASE_URL ?>science-education.php#journal" method="GET" style="display:flex; gap:12px; margin-bottom:14px; flex-wrap:wrap;">
        <input type="text" name="q" value="<?= e($searchQ) ?>" placeholder="Search by keyword, topic, author, or resource type..." style="flex:1; min-width:200px; padding:12px 16px; border:1px solid var(--border-color); border-radius:6px; font-size:13.5px;">
        <button type="submit" class="btn btn-primary" style="padding:12px 24px;">Search</button>
        <?php if ($searchQ !== ''): ?>
        <a href="<?= BASE_URL ?>science-education.php#journal" class="btn btn-secondary" style="padding:12px 18px;">Reset</a>
        <?php endif; ?>
      </form>

      <!-- Popular Topics Chips -->
      <div style="display:flex; align-items:center; gap:8px; flex-wrap:wrap; font-size:12px;">
        <span style="font-weight:700; color:var(--text-muted);">Popular topics:</span>
        <a href="<?= BASE_URL ?>science-education.php?q=Stroke#journal" class="badge" style="background:#fff; border:1px solid var(--border-color); color:#475569; padding:4px 10px;">Stroke</a>
        <a href="<?= BASE_URL ?>science-education.php?q=Alzheimer#journal" class="badge" style="background:#fff; border:1px solid var(--border-color); color:#475569; padding:4px 10px;">Alzheimer's</a>
        <a href="<?= BASE_URL ?>science-education.php?q=Plasticity#journal" class="badge" style="background:#fff; border:1px solid var(--border-color); color:#475569; padding:4px 10px;">Plasticity</a>
        <a href="<?= BASE_URL ?>science-education.php?q=ADHD#journal" class="badge" style="background:#fff; border:1px solid var(--border-color); color:#475569; padding:4px 10px;">ADHD</a>
        <a href="<?= BASE_URL ?>science-education.php?q=Neuroimaging#journal" class="badge" style="background:#fff; border:1px solid var(--border-color); color:#475569; padding:4px 10px;">Neuroimaging</a>
      </div>
    </div>
  </div>
</section>

<!-- Featured Publication & Publication List (Side by Side) -->
<section class="section" id="journal">
  <div class="container split-layout-responsive">
    <!-- Left: Featured Publication -->
    <div>
      <span class="section-pretitle">FEATURED PUBLICATION <?= !empty($searchQ) ? '(SEARCH RESULT)' : '' ?></span>
      <div class="card" style="padding:24px; margin-top:8px;">
        <div style="display:flex; gap:20px; align-items:flex-start; flex-wrap:wrap;">
          <!-- Journal Cover -->
          <div style="width:130px; height:180px; background:linear-gradient(135deg, #092e66 0%, #1565C0 100%); border-radius:6px; padding:14px 10px; color:#fff; text-align:center; display:flex; flex-direction:column; justify-content:space-between; flex-shrink:0; box-shadow:0 4px 12px rgba(0,0,0,0.15);">
            <div>
              <span style="font-size:9px; font-weight:800; letter-spacing:0.5px; opacity:0.8; text-transform:uppercase;">OFFICIAL JOURNAL</span>
              <h5 style="font-size:11px; font-weight:800; margin-top:4px; line-height:1.2;"><?= e($featuredPublication['journal_name'] ?? 'Journal of Neuroscience in Indonesia') ?></h5>
            </div>
            <div style="width:50px; height:50px; margin:0 auto; opacity:0.8;">
              <img src="<?= BASE_URL ?>assets/images/logo.svg" style="filter:brightness(0) invert(1);" alt="INI Logo">
            </div>
            <span style="font-size:9px; opacity:0.75;"><?= e($featuredPublication['volume_issue'] ?? 'Vol. 5, No. 1<br>Jan 2025') ?></span>
          </div>

          <!-- Paper Details -->
          <div style="flex:1; min-width:260px;">
            <span class="badge badge-research">RESEARCH ARTICLE</span>
            <h3 style="font-size:17px; font-weight:800; color:var(--navy); margin:6px 0 4px; line-height:1.3;">
              <?= e($featuredPublication['title_en']) ?>
            </h3>
            <p style="font-size:11.5px; color:#64748B; margin-bottom:10px;">
              <strong><?= e($featuredPublication['journal_name'] ?? 'Journal of Neuroscience in Indonesia') ?></strong><br>
              <?= e($featuredPublication['volume_issue'] ?? '') ?> &bull; <?= e($featuredPublication['authors'] ?? '') ?>
            </p>
            <p style="font-size:12.5px; color:#334155; line-height:1.5; margin-bottom:16px;">
              <?= e($featuredPublication['abstract_en'] ?? '') ?>
            </p>
            <div style="display:flex; align-items:center; gap:12px; font-size:11.5px; color:#64748B; flex-wrap:wrap; margin-top:12px;">
              <span>&#128065; <?= number_format((int)($featuredPublication['views_count'] ?? 100)) ?> views</span>
              <button type="button" onclick="copyCitation('<?= htmlspecialchars(($featuredPublication['authors'] ?? '') . '. ' . ($featuredPublication['title_en'] ?? '') . '. ' . ($featuredPublication['journal_name'] ?? 'J Neurosci Ind') . '.', ENT_QUOTES) ?>')" class="btn btn-secondary btn-sm" style="font-size:11px;">
                &ldquo; Cite
              </button>
              <button type="button" onclick="triggerDownload('<?= htmlspecialchars(preg_replace('/[^a-zA-Z0-9_-]/', '-', $featuredPublication['title_en']) . '.pdf', ENT_QUOTES) ?>')" class="btn btn-secondary btn-sm" style="font-size:11px;">
                &darr; Download PDF
              </button>
              <button type="button" onclick="openResourceModal('<?= htmlspecialchars($featuredPublication['title_en'], ENT_QUOTES) ?>', '<?= htmlspecialchars($featuredPublication['authors'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars(($featuredPublication['journal_name'] ?? '') . ' (' . ($featuredPublication['volume_issue'] ?? '') . ')', ENT_QUOTES) ?>', '<?= htmlspecialchars($featuredPublication['abstract_en'] ?? '', ENT_QUOTES) ?>')" class="btn btn-primary btn-sm" style="margin-left:auto;">
                Read Full Article &rarr;
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Right: More From Our Publications -->
    <div>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
        <h4 style="font-size:16px; font-weight:800; color:var(--navy);">More from Our Publications</h4>
        <span style="font-size:12px; font-weight:700; color:var(--blue);"><?= count($morePublications) ?> Artikel Lainnya</span>
      </div>

      <div style="display:flex; flex-direction:column; gap:12px;">
        <?php if (!empty($morePublications)): ?>
          <?php foreach ($morePublications as $mpub): ?>
            <div class="card" onclick="openResourceModal('<?= htmlspecialchars($mpub['title_en'], ENT_QUOTES) ?>', '<?= htmlspecialchars($mpub['authors'] ?? '', ENT_QUOTES) ?>', '<?= htmlspecialchars(($mpub['journal_name'] ?? 'Journal of Neuroscience in Indonesia') . ' (' . ($mpub['volume_issue'] ?? '') . ')', ENT_QUOTES) ?>', '<?= htmlspecialchars($mpub['abstract_en'] ?? '', ENT_QUOTES) ?>')" style="padding:14px; display:flex; justify-content:space-between; align-items:center; cursor:pointer; transition:transform 0.15s ease;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
              <div>
                <h5 style="font-size:13px; font-weight:700; color:var(--navy); margin-bottom:2px;"><?= e($mpub['title_en']) ?></h5>
                <span style="font-size:11px; color:#64748B;"><?= e($mpub['journal_name'] ?? 'Journal of Neuroscience in Indonesia') ?> &bull; <?= e($mpub['authors'] ?? '') ?></span>
              </div>
              <span style="font-size:16px; color:var(--blue); font-weight:800;">&rsaquo;</span>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="card" style="padding:20px; text-align:center; color:#64748B; font-size:13px;">
            Semua artikel ditampilkan pada sorotan utama.
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</section>

<!-- Explore Our Resources (5 Cards) -->
<section class="section section-bg-light">
  <div class="container">
    <div style="margin-bottom:24px;">
      <span class="section-pretitle">EXPLORE OUR RESOURCES</span>
      <h2 class="section-title">Knowledge Across Multiple Modalities</h2>
    </div>

    <div class="grid-responsive-5col">
      <div class="card" style="padding:20px; text-align:center; cursor:pointer;" onclick="openResourceModal('INI Scientific Datasets & Brain Atlases 2025', 'Komite Riset INI', 'Data Repository INI', 'Kumpulan atlas fMRI 3D dan dataset gelombang EEG populasi Indonesia yang dapat diakses oleh peneliti terdaftar.')">
        <div class="focus-icon" style="margin:0 auto 12px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path><polyline points="14 2 14 8 20 8"></polyline></svg></div>
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:6px;">Scientific Resources</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Curated tools, datasets, brain atlases, and materials.</p>
        <span style="font-size:11.5px; font-weight:700; color:var(--blue);">Browse Resources &rarr;</span>
      </div>

      <div class="card" style="padding:20px; text-align:center; cursor:pointer;" onclick="location.href='#journal'">
        <div class="focus-icon" style="margin:0 auto 12px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg></div>
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:6px;">Publications</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Journals, conference proceedings, and outputs.</p>
        <span style="font-size:11.5px; font-weight:700; color:var(--blue);">Browse Publications &rarr;</span>
      </div>

      <div class="card" style="padding:20px; text-align:center; cursor:pointer;" onclick="openResourceModal('Panduan Konsensus Klinis Penanganan Stroke Akut 2025', 'Tim Pakar Neurosains INI', 'Panduan Praktik Klinis', 'Panduan standar penanganan stroke iskemik dan hemoragik berbasis bukti ilmiah terbaru di Indonesia.')">
        <div class="focus-icon" style="margin:0 auto 12px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div>
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:6px;">Guidelines & Consensus</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Clinical guidelines and best practice statements.</p>
        <span style="font-size:11.5px; font-weight:700; color:var(--blue);">Browse Guidelines &rarr;</span>
      </div>

      <div class="card" style="padding:20px; text-align:center; cursor:pointer;" onclick="openResourceModal('Video Edukasi: Prosedur Pemetaan Otak fMRI & Neurostimulasi', 'Divisi Edukasi INI', 'Video Tutorial Ilmiah', 'Rekaman video tutorial prosedur klinis pemetaan jaringan saraf otak dan aplikasi neurostimulasi terarah.')">
        <div class="focus-icon" style="margin:0 auto 12px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="23 7 16 12 23 17 23 7"></polygon><rect x="1" y="5" width="15" height="14" rx="2" ry="2"></rect></svg></div>
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:6px;">Educational Videos</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Expert talks, clinical procedures, and animations.</p>
        <span style="font-size:11.5px; font-weight:700; color:var(--blue);">Browse Videos &rarr;</span>
      </div>

      <div class="card" style="padding:20px; text-align:center; cursor:pointer;" onclick="location.href='#cme'">
        <div class="focus-icon" style="margin:0 auto 12px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 10v6M2 10l10-5 10 5-10 5z"></path><path d="M6 12v5c3 3 9 3 12 0v-5"></path></svg></div>
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:6px;">Neuroscience Learning</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Interactive learning modules and student case studies.</p>
        <span style="font-size:11.5px; font-weight:700; color:var(--blue);">Start Learning &rarr;</span>
      </div>
    </div>
  </div>
</section>

<!-- Continuing Education CME & Member-Only Resources Lock Box -->
<section class="section" id="cme">
  <div class="container main-sidebar-responsive">
    <!-- Continuing Education -->
    <div class="card" style="padding:24px;">
      <span class="section-pretitle">CONTINUING EDUCATION</span>
      <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:8px;">Advance Your Knowledge with INI Continuing Education</h3>
      <p style="font-size:13px; color:#475569; line-height:1.6; margin-bottom:20px;">
        Join our CME-accredited seminars, workshops, and online courses designed for clinicians, researchers, and students. Earn CME credits while learning from leading experts in neuroscience.
      </p>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:16px; margin-bottom:20px;">
        <div style="background:var(--very-light-blue); padding:12px; border-radius:6px;">
          <h5 style="font-size:16px; font-weight:800; color:var(--navy);">150+</h5>
          <span style="font-size:11px; color:#64748B;">Scientific Events</span>
        </div>
        <div style="background:var(--very-light-blue); padding:12px; border-radius:6px;">
          <h5 style="font-size:16px; font-weight:800; color:var(--navy);">CME</h5>
          <span style="font-size:11px; color:#64748B;">Accredited Programs</span>
        </div>
        <div style="background:var(--very-light-blue); padding:12px; border-radius:6px;">
          <h5 style="font-size:16px; font-weight:800; color:var(--navy);">Expert</h5>
          <span style="font-size:11px; color:#64748B;">Speakers & Clinicians</span>
        </div>
        <div style="background:var(--very-light-blue); padding:12px; border-radius:6px;">
          <h5 style="font-size:16px; font-weight:800; color:var(--navy);">Flexible</h5>
          <span style="font-size:11px; color:#64748B;">Online & In-Person Learning</span>
        </div>
      </div>

      <a href="<?= BASE_URL ?>events.php" class="btn btn-primary btn-sm">View Upcoming Programs &rarr;</a>
    </div>

    <!-- Member-Only Resources Lock Box -->
    <div class="card" style="padding:24px; background:linear-gradient(135deg, #F0F6FF 0%, #FFFFFF 100%); border:1px solid #BFDBFE;">
      <span class="badge" style="background:#DBEAFE; color:#1D4ED8; margin-bottom:8px;">MEMBER-ONLY RESOURCES</span>
      <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:8px;">Unlock Exclusive Content</h3>
      <p style="font-size:13px; color:#475569; line-height:1.6; margin-bottom:16px;">
        INI members get full access to premium resources, including full-text articles, exclusive educational content, datasets, and more.
      </p>

      <ul style="list-style:none; font-size:12.5px; color:#334155; margin-bottom:20px;">
        <li style="margin-bottom:8px; display:flex; align-items:center; gap:8px;">
          <span style="color:#10B981; font-weight:800;">&#10003;</span> Full-text journal access & archives
        </li>
        <li style="margin-bottom:8px; display:flex; align-items:center; gap:8px;">
          <span style="color:#10B981; font-weight:800;">&#10003;</span> Exclusive clinical guidelines & diagnostic tools
        </li>
        <li style="margin-bottom:8px; display:flex; align-items:center; gap:8px;">
          <span style="color:#10B981; font-weight:800;">&#10003;</span> Member-only webinars and video lectures
        </li>
        <li style="margin-bottom:8px; display:flex; align-items:center; gap:8px;">
          <span style="color:#10B981; font-weight:800;">&#10003;</span> Early registration access for scientific meetings
        </li>
      </ul>

      <a href="<?= BASE_URL ?>membership.php" class="btn btn-primary" style="width:100%;">Become a Member &rarr;</a>
    </div>
  </div>
</section>

<!-- For Students Banner -->
<section style="padding-bottom:60px;" id="for-students">
  <div class="container">
    <div class="card" style="padding:20px 28px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; background:var(--very-light-blue);">
      <div>
        <span style="font-size:11px; font-weight:800; color:var(--blue); letter-spacing:1px; text-transform:uppercase;">FOR STUDENTS</span>
        <h4 style="font-size:16px; font-weight:800; color:var(--navy); margin:2px 0;">Are you an undergraduate or graduate student?</h4>
        <p style="font-size:12.5px; color:#64748B;">Explore tailored learning resources, mentorship opportunities, and get involved in our scientific community.</p>
      </div>
      <a href="<?= BASE_URL ?>membership.php" class="btn btn-secondary btn-sm" style="font-weight:700;">Learn More for Students &rarr;</a>
    </div>
  </div>
</section>

<!-- Scientific Resource Reader Modal -->
<div id="resourceReaderModal" class="modal-backdrop" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15,23,42,0.7); z-index:99999; justify-content:center; align-items:center; padding:16px;">
  <div class="modal-dialog" style="max-width:700px; width:100%; background:#fff; border-radius:16px; overflow:hidden;">
    <div style="background:#FFFFFF; padding:20px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center;">
      <div>
        <span class="badge badge-research">OFFICIAL INI PUBLICATION</span>
        <span id="resModalMeta" style="font-size:11px; color:#64748B; margin-left:8px;">Journal of Neuroscience in Indonesia</span>
      </div>
      <button type="button" onclick="closeResourceModal()" style="background:none; border:none; font-size:24px; cursor:pointer; color:#64748B;">&times;</button>
    </div>

    <div style="padding:24px;">
      <h3 style="font-size:20px; font-weight:900; color:var(--navy); margin-bottom:8px;" id="resModalTitle">
        Resource Title
      </h3>
      <div style="font-size:12.5px; color:#0284C7; font-weight:700; margin-bottom:16px;" id="resModalAuthors">
        Authors
      </div>

      <div style="background:#F8FAFC; border-left:4px solid var(--blue); padding:16px; border-radius:6px; margin-bottom:20px; font-size:13px; color:#334155; line-height:1.7;" id="resModalAbstract">
        Abstract text goes here.
      </div>

      <div style="display:flex; gap:12px; justify-content:flex-end; flex-wrap:wrap;">
        <button type="button" onclick="copyCitation('INI Scientific Publication Reference. J Neurosci Ind. 2025.')" class="btn btn-secondary btn-sm">
          &ldquo; Salin Sitasi IEEE / APA
        </button>
        <button type="button" onclick="triggerDownload('INI-Scientific-Publication-Full.pdf')" class="btn btn-primary btn-sm">
          &darr; Unduh PDF Naskah Lengkap
        </button>
      </div>
    </div>
  </div>
</div>

<script>
function openResourceModal(title, authors, meta, abstract) {
  document.getElementById('resModalTitle').innerText = title;
  document.getElementById('resModalAuthors').innerText = authors;
  document.getElementById('resModalMeta').innerText = meta;
  document.getElementById('resModalAbstract').innerText = abstract;
  document.getElementById('resourceReaderModal').style.display = 'flex';
}
function closeResourceModal() {
  document.getElementById('resourceReaderModal').style.display = 'none';
}
function copyCitation(text) {
  navigator.clipboard.writeText(text).then(() => {
    alert('Sitasi ilmiah berhasil disalin ke clipboard!\n\n' + text);
  }).catch(() => {
    alert('Sitasi:\n' + text);
  });
}
function triggerDownload(filename) {
  alert('Memulai pengunduhan naskah PDF resmi INI:\n' + filename + '\n\nFile siap disimpan.');
}
</script>

