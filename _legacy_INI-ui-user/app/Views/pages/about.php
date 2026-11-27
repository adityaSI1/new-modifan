<?php
/**
 * View: About Page
 * Variables available:
 * @var string $pageTitle
 */
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <span>About INI</span>
      </div>
      <h1 class="page-hero-title">About Indonesia Neuroscience Institute</h1>
      <p class="page-hero-subtitle">A collaborative platform for a healthier brain and a brighter Indonesia.</p>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia"><?= e(__('hero_indonesia_tagline')) ?></div>
      <div class="brain-map-wrapper" style="max-width:340px;">
        <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Brain Map">
      </div>
    </div>
  </div>
</section>

<!-- About Main Body Layout -->
<section class="section">
  <div class="container sidebar-layout-responsive">
    <!-- Left Sticky Subnav -->
    <aside>
      <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; overflow:hidden; position:sticky; top:96px;">
        <a href="#about" style="display:block; padding:12px 18px; font-weight:700; color:var(--blue); background:var(--light-blue); border-left:4px solid var(--blue); font-size:13.5px;">About INI</a>
        <a href="#mission" style="display:block; padding:12px 18px; font-weight:600; color:#334155; border-bottom:1px solid #F1F5F9; font-size:13.5px;">Vision & Mission</a>
        <a href="#values" style="display:block; padding:12px 18px; font-weight:600; color:#334155; border-bottom:1px solid #F1F5F9; font-size:13.5px;">Core Values</a>
        <a href="#journey" style="display:block; padding:12px 18px; font-weight:600; color:#334155; border-bottom:1px solid #F1F5F9; font-size:13.5px;">History & Journey</a>
        <a href="<?= BASE_URL ?>leadership.php" style="display:block; padding:12px 18px; font-weight:600; color:#334155; border-bottom:1px solid #F1F5F9; font-size:13.5px;">Organizational Structure</a>
        <a href="<?= BASE_URL ?>leadership.php#governance" style="display:block; padding:12px 18px; font-weight:600; color:#334155; font-size:13.5px;">Governance</a>
      </div>
    </aside>

    <!-- Right Detailed Content -->
    <div id="about">
      <div class="split-layout-responsive" style="margin-bottom:32px; align-items:center;">
        <div>
          <h2 style="font-size:24px; font-weight:800; color:var(--navy); margin-bottom:14px;">Indonesia Neuroscience Institute (INI)</h2>
          <p style="font-size:14px; color:#334155; line-height:1.7;">
            The Indonesia Neuroscience Institute (INI) is a collaborative platform uniting clinicians, researchers, educators, and communities to advance neuroscience for a healthier Indonesia and a better tomorrow. We connect minds, knowledge, and action across Indonesia and beyond to address the growing burden of brain disorders and to unlock the potential of every individual through brain health.
          </p>
        </div>
        <div style="background:#F0F7FF; border-left:4px solid var(--blue); padding:20px; border-radius:6px;">
          <p style="font-family:serif; font-style:italic; font-size:18px; color:var(--navy); line-height:1.4; margin-bottom:8px;">
            "Healthier brains. Stronger people. A brighter Indonesia."
          </p>
          <span style="font-size:11px; font-weight:700; color:var(--blue); letter-spacing:1px; text-transform:uppercase;">People. Science. A Brighter Tomorrow.</span>
        </div>
      </div>

      <!-- Who We Are -->
      <div class="split-layout-responsive" style="background:var(--white); border:1px solid var(--border-color); border-radius:10px; padding:24px; margin-bottom:36px; align-items:center;">
        <div>
          <h3 style="font-size:18px; font-weight:800; color:var(--navy); margin-bottom:8px; display:flex; align-items:center; gap:8px;">
            <svg width="22" height="22" fill="none" stroke="var(--blue)" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg>
            Who We Are
          </h3>
          <p style="font-size:13px; color:#475569; line-height:1.6;">
            INI is a network of healthcare professionals, researchers, educators, students, and community partners who share a common purpose: to advance brain health through collaboration, innovation, and real-world impact. We work across disciplines and sectors to translate neuroscience knowledge into better care, policies, and opportunities for all Indonesians.
          </p>
        </div>
        <div style="border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1); background:#0F356B; color:#fff; padding:20px; text-align:center;">
          <h4 style="font-size:15px; font-weight:800; color:#38BDF8;">Indonesian Excellence</h4>
          <p style="font-size:12px; opacity:0.85; margin-top:4px;">Connecting medical faculties, research institutes, and clinical centers nationwide.</p>
        </div>
      </div>

      <!-- Our Mission (4 Pillars) -->
      <div id="mission" style="margin-bottom:36px;">
        <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:16px;">Our Mission</h3>
        <div class="grid-responsive-4col">
          <div class="card" style="padding:18px;">
            <div class="focus-icon" style="margin-bottom:10px; width:42px; height:42px;"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M10 2v7.31M14 9.3V1.99M8.5 2h7M14 9.3a6.5 6.5 0 1 1-4 0"/></svg></div>
            <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">Advance Research</h4>
            <p style="font-size:11.5px; color:#64748B;">Generate and translate neuroscience knowledge into real-world solutions.</p>
          </div>
          <div class="card" style="padding:18px;">
            <div class="focus-icon" style="margin-bottom:10px; width:42px; height:42px;"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"></path><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"></path></svg></div>
            <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">Educate and Empower</h4>
            <p style="font-size:11.5px; color:#64748B;">Build the next generation of neuroscience leaders and raise public awareness.</p>
          </div>
          <div class="card" style="padding:18px;">
            <div class="focus-icon" style="margin-bottom:10px; width:42px; height:42px;"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg></div>
            <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">Connect Communities</h4>
            <p style="font-size:11.5px; color:#64748B;">Foster collaboration across disciplines, institutions, and society.</p>
          </div>
          <div class="card" style="padding:18px;">
            <div class="focus-icon" style="margin-bottom:10px; width:42px; height:42px;"><svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></div>
            <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">Improve Lives</h4>
            <p style="font-size:11.5px; color:#64748B;">Drive innovations that prevent, diagnose, and treat brain disorders.</p>
          </div>
        </div>
      </div>

      <!-- Our Vision -->
      <div style="background:linear-gradient(90deg, #092e66 0%, #1565C0 100%); color:#fff; border-radius:10px; padding:28px 32px; margin-bottom:36px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
        <div>
          <span style="font-size:11px; font-weight:700; letter-spacing:1.5px; opacity:0.8; text-transform:uppercase;">OUR VISION</span>
          <h3 style="font-size:22px; font-weight:800; margin:6px 0;">Healthy Brains. Thriving People. A Stronger Indonesia.</h3>
          <p style="font-size:13px; opacity:0.9;">A healthier Indonesia through world-class neuroscience for a brighter tomorrow.</p>
        </div>
        <a href="<?= BASE_URL ?>membership.php" class="btn btn-primary" style="background:#fff; color:var(--navy); font-weight:700;">Join INI Today &rarr;</a>
      </div>

      <!-- Core Values -->
      <div id="values" style="margin-bottom:36px;">
        <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:16px;">Core Values</h3>
        <div class="grid-responsive-5col">
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:16px; text-align:center;">
            <h5 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Integrity</h5>
            <p style="font-size:11px; color:#64748B;">Upholding the highest ethical standards.</p>
          </div>
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:16px; text-align:center;">
            <h5 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Collaboration</h5>
            <p style="font-size:11px; color:#64748B;">Diverse minds working together.</p>
          </div>
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:16px; text-align:center;">
            <h5 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Innovation</h5>
            <p style="font-size:11px; color:#64748B;">Embracing new ideas and science.</p>
          </div>
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:16px; text-align:center;">
            <h5 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Impact</h5>
            <p style="font-size:11px; color:#64748B;">Creating lasting meaningful change.</p>
          </div>
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:16px; text-align:center;">
            <h5 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Excellence</h5>
            <p style="font-size:11px; color:#64748B;">Pursuing highest quality in research.</p>
          </div>
        </div>
      </div>

      <!-- Our Journey (Timeline) -->
      <div id="journey" style="margin-bottom:36px; background:#fff; border:1px solid var(--border-color); border-radius:10px; padding:24px;">
        <h3 style="font-size:18px; font-weight:800; color:var(--navy); margin-bottom:20px;">Our Journey</h3>
        <div class="table-responsive">
          <div style="min-width:520px; display:grid; grid-template-columns: repeat(5, 1fr); gap:14px; position:relative;">
            <div style="text-align:center; position:relative;">
              <span style="display:inline-block; width:36px; height:36px; border-radius:50%; background:var(--light-blue); color:var(--blue); line-height:36px; font-weight:800; font-size:12px; margin-bottom:8px;">2018</span>
              <h5 style="font-size:12px; font-weight:800; color:var(--navy);">Idea Conceived</h5>
              <p style="font-size:10.5px; color:#64748B;">Clinicians & researchers brainstorm INI.</p>
            </div>
            <div style="text-align:center; position:relative;">
              <span style="display:inline-block; width:36px; height:36px; border-radius:50%; background:var(--light-blue); color:var(--blue); line-height:36px; font-weight:800; font-size:12px; margin-bottom:8px;">2020</span>
              <h5 style="font-size:12px; font-weight:800; color:var(--navy);">Network Formed</h5>
              <p style="font-size:10.5px; color:#64748B;">Initial engagements begin across universities.</p>
            </div>
            <div style="text-align:center; position:relative;">
              <span style="display:inline-block; width:36px; height:36px; border-radius:50%; background:var(--light-blue); color:var(--blue); line-height:36px; font-weight:800; font-size:12px; margin-bottom:8px;">2022</span>
              <h5 style="font-size:12px; font-weight:800; color:var(--navy);">INI Established</h5>
              <p style="font-size:10.5px; color:#64748B;">Official collaborative platform launch.</p>
            </div>
            <div style="text-align:center; position:relative;">
              <span style="display:inline-block; width:36px; height:36px; border-radius:50%; background:var(--light-blue); color:var(--blue); line-height:36px; font-weight:800; font-size:12px; margin-bottom:8px;">2024</span>
              <h5 style="font-size:12px; font-weight:800; color:var(--navy);">National Scale</h5>
              <p style="font-size:10.5px; color:#64748B;">Expanded scientific events & grants.</p>
            </div>
            <div style="text-align:center; position:relative;">
              <span style="display:inline-block; width:36px; height:36px; border-radius:50%; background:var(--blue); color:#fff; line-height:36px; font-weight:800; font-size:12px; margin-bottom:8px;">2025+</span>
              <h5 style="font-size:12px; font-weight:800; color:var(--navy);">Global Impact</h5>
              <p style="font-size:10.5px; color:#64748B;">International research & member portal.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

