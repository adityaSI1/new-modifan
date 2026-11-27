<?php
/**
 * View: Contact Us Page
 * Variables available:
 * @var string $pageTitle
 */

$sentSuccess = !empty($_SESSION['flash_success']);
$contactError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_success'], $_SESSION['flash_error']);
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <div class="breadcrumbs">
        <a href="<?= BASE_URL ?>index.php"><?= e(__('nav_home')) ?></a>
        <span>&gt;</span>
        <span>Contact</span>
      </div>
      <h1 class="page-hero-title">Contact Us</h1>
      <p style="font-size:16px; font-weight:700; color:#38BDF8; margin-bottom:8px;">Let's Build a Brighter Tomorrow Together</p>
      <p class="page-hero-subtitle">
        We're here to connect, collaborate, and support your journey in neuroscience. Whether you are a student, researcher, clinician, educator, media professional, or community member, we'd love to hear from you.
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

<!-- Contact Info & Send Message Form -->
<section class="section">
  <div class="container split-layout-responsive">
    <!-- Left: Our Contact Information -->
    <div>
      <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:4px;">Our Contact Information</h3>
      <p style="font-size:13px; color:var(--text-muted); margin-bottom:24px;">Reach out to us through any of the channels below. We look forward to hearing from you.</p>

      <!-- Office Address -->
      <div style="display:flex; gap:14px; margin-bottom:20px;">
        <div style="width:42px; height:42px; border-radius:50%; background:var(--light-blue); color:var(--blue); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
        </div>
        <div>
          <h5 style="font-size:13.5px; font-weight:800; color:var(--navy);">Office Address</h5>
          <p style="font-size:12.5px; color:#475569; line-height:1.5;">
            Jl. Salemba Raya No.6, Jakarta 10430, Indonesia<br>
            <small style="color:#64748B;">c/o Faculty of Medicine, Universitas Indonesia</small>
          </p>
        </div>
      </div>

      <!-- Email -->
      <div style="display:flex; gap:14px; margin-bottom:20px;">
        <div style="width:42px; height:42px; border-radius:50%; background:var(--light-blue); color:var(--blue); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path><polyline points="22,6 12,13 2,6"></polyline></svg>
        </div>
        <div>
          <h5 style="font-size:13.5px; font-weight:800; color:var(--navy);">Email</h5>
          <p style="font-size:12.5px; color:#475569;">info@ini.or.id<br><small style="color:#64748B;">We typically respond within 1–2 business days.</small></p>
        </div>
      </div>

      <!-- Phone -->
      <div style="display:flex; gap:14px; margin-bottom:20px;">
        <div style="width:42px; height:42px; border-radius:50%; background:var(--light-blue); color:var(--blue); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path></svg>
        </div>
        <div>
          <h5 style="font-size:13.5px; font-weight:800; color:var(--navy);">Phone</h5>
          <p style="font-size:12.5px; color:#475569;">+62 21 3193 1234</p>
        </div>
      </div>

      <!-- Office Hours -->
      <div style="display:flex; gap:14px; margin-bottom:20px;">
        <div style="width:42px; height:42px; border-radius:50%; background:var(--light-blue); color:var(--blue); display:flex; align-items:center; justify-content:center; flex-shrink:0;">
          <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><polyline points="12 6 12 12 16 14"></polyline></svg>
        </div>
        <div>
          <h5 style="font-size:13.5px; font-weight:800; color:var(--navy);">Office Hours</h5>
          <p style="font-size:12.5px; color:#475569;">
            Monday &ndash; Friday: 08:00 &ndash; 16:00 WIB (GMT+7)<br>
            <small style="color:#64748B;">Closed on weekends and national holidays.</small>
          </p>
        </div>
      </div>

      <!-- Follow Us -->
      <div>
        <h5 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:8px;">Follow Us</h5>
        <div style="display:flex; gap:8px;">
          <a href="#" class="social-btn" style="background:var(--light-blue); color:var(--blue);"><svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M19 0h-14c-2.761 0-5 2.239-5 5v14c0 2.761 2.239 5 5 5h14c2.762 0 5-2.239 5-5v-14c0-2.761-2.238-5-5-5zm-11 19h-3v-11h3v11zm-1.5-12.268c-.966 0-1.75-.79-1.75-1.764s.784-1.764 1.75-1.764 1.75.79 1.75 1.764-.783 1.764-1.75 1.764zm13.5 12.268h-3v-5.604c0-3.368-4-3.113-4 0v5.604h-3v-11h3v1.765c1.396-2.586 7-2.777 7 2.476v6.759z"/></svg></a>
          <a href="#" class="social-btn" style="background:var(--light-blue); color:var(--blue);"><svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069z"/></svg></a>
          <a href="#" class="social-btn" style="background:var(--light-blue); color:var(--blue);"><svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M19.615 3.184c-3.604-.246-11.631-.245-15.23 0-3.897.266-4.356 2.62-4.385 8.816.029 6.185.484 8.549 4.385 8.816 3.6.245 11.626.246 15.23 0 3.897-.266 4.356-2.62 4.385-8.816-.029-6.185-.484-8.549-4.385-8.816zm-10.615 12.816v-8l8 3.993-8 4.007z"/></svg></a>
          <a href="#" class="social-btn" style="background:var(--light-blue); color:var(--blue);"><svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg></a>
          <a href="#" class="social-btn" style="background:var(--light-blue); color:var(--blue);"><svg width="15" height="15" fill="currentColor" viewBox="0 0 24 24"><path d="M9 8H6v4h3v12h5V12h3.642L18 8h-4V6.333C14 5.374 14.5 5 15.5 5H18V0h-3.808C10.597 0 9 1.583 9 4.615V8z"/></svg></a>
        </div>
      </div>
    </div>

    <!-- Right: Send Us a Message Card -->
    <div class="card" style="padding:28px;">
      <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:4px;">Send Us a Message</h3>
      <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:20px;">Have a question, suggestion, or just want to say hello? Fill out the form below and we will get back to you soon.</p>

      <?php if ($sentSuccess): ?>
        <div style="background:#DCFCE7; border:1px solid #86EFAC; color:#166534; padding:14px; border-radius:6px; margin-bottom:16px; font-size:13px;">
          &check; Thank you! Your message has been sent successfully. We will get back to you shortly.
        </div>
      <?php endif; ?>

      <?php if ($contactError): ?>
        <div style="background:#FEE2E2; border:1px solid #FECACA; color:#B91C1C; padding:14px; border-radius:6px; margin-bottom:16px; font-size:13px;">
          &times; <?= e($contactError) ?>
        </div>
      <?php endif; ?>

      <form id="iniContactForm" action="<?= BASE_URL ?>contact.php" method="POST">
        <?= csrf_field() ?>
        <div class="grid-responsive-equal-2col" style="gap:16px; margin-bottom:14px;">
          <div>
            <label style="font-size:12px; font-weight:700; color:var(--navy); display:block; margin-bottom:4px;">Full Name *</label>
            <input type="text" name="name" required placeholder="Your full name" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>
          <div>
            <label style="font-size:12px; font-weight:700; color:var(--navy); display:block; margin-bottom:4px;">Email Address *</label>
            <input type="email" name="email" required placeholder="your.email@domain.com" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>
        </div>

        <div class="grid-responsive-equal-2col" style="gap:16px; margin-bottom:14px;">
          <div>
            <label style="font-size:12px; font-weight:700; color:var(--navy); display:block; margin-bottom:4px;">Institution / Organization</label>
            <input type="text" name="institution" placeholder="Your school, university, or organization" style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
          </div>
          <div>
            <label style="font-size:12px; font-weight:700; color:var(--navy); display:block; margin-bottom:4px;">Subject *</label>
            <select name="subject" required style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
              <option value="">Select a subject</option>
              <option value="General Inquiry">General Inquiry</option>
              <option value="Membership Question">Membership Question</option>
              <option value="Research Collaboration">Research Collaboration</option>
              <option value="Event Registration">Event Registration</option>
              <option value="Media Request">Media Request</option>
            </select>
          </div>
        </div>

        <div style="margin-bottom:18px;">
          <label style="font-size:12px; font-weight:700; color:var(--navy); display:block; margin-bottom:4px;">Message *</label>
          <textarea name="message" rows="5" required placeholder="Write your message here..." style="width:100%; padding:10px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;"></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="padding:10px 24px;">Send Message &rarr;</button>
        <span style="font-size:11px; color:#64748B; margin-left:12px;">&#128274; Your information will only be used to respond to your inquiry.</span>
      </form>
    </div>
  </div>
</section>

<!-- Location Section & Map Simulation -->
<section class="section section-bg-light" style="padding:40px 0;">
  <div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; margin-bottom:20px;">
      <div>
        <h3 style="font-size:18px; font-weight:800; color:var(--navy);">Our Location</h3>
        <p style="font-size:12.5px; color:var(--text-muted);">Find us at the heart of Jakarta, easily accessible for students, researchers, and partners.</p>
      </div>
      <a href="https://maps.google.com/?q=Faculty+of+Medicine+Universitas+Indonesia+Salemba" target="_blank" rel="noopener noreferrer" class="btn btn-secondary btn-sm" style="font-size:11px;">Get Directions &#8599;</a>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:24px;">
      <!-- Styled Map Visual -->
      <div style="border-radius:10px; overflow:hidden; background:#E2E8F0; min-height:240px; position:relative; border:1px solid var(--border-color); display:flex; align-items:center; justify-content:center;">
        <div style="text-align:center; padding:20px;">
          <div style="width:40px; height:40px; border-radius:50%; background:#EF4444; color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 10px; font-size:20px;">&#128205;</div>
          <h4 style="font-size:15px; font-weight:800; color:var(--navy);">Indonesia Neuroscience Institute (INI)</h4>
          <p style="font-size:12px; color:#475569;">Faculty of Medicine, Universitas Indonesia<br>Jl. Salemba Raya No.6, Central Jakarta</p>
          <span style="display:inline-block; font-size:11px; color:#2563EB; margin-top:8px; font-weight:700;">Salemba &bull; RSCM &bull; Kramat Area</span>
        </div>
      </div>

      <!-- Visit Us & Quote Box -->
      <div style="display:flex; flex-direction:column; gap:16px;">
        <div class="card" style="padding:18px;">
          <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">Visit Us</h4>
          <p style="font-size:12px; color:#475569; line-height:1.5;">Our office is located at the Faculty of Medicine, Universitas Indonesia, in the Salemba area of Central Jakarta. We welcome students, researchers, and partners to visit us by appointment.</p>
        </div>
        <div style="background:linear-gradient(135deg, #EAF3FF 0%, #FFFFFF 100%); border-left:4px solid var(--blue); padding:18px; border-radius:6px;">
          <p style="font-family:serif; font-style:italic; font-size:15px; color:var(--navy); margin-bottom:6px;">
            "Connecting minds today for a healthier tomorrow."
          </p>
          <span style="font-size:11px; font-weight:700; color:var(--blue);">&mdash; Indonesia Neuroscience Institute (INI)</span>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- 3 Inquiry Pathways & FAQ Bar -->
<section class="section" style="padding-top:20px;">
  <div class="container">
    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:20px; margin-bottom:32px;">
      <div class="card" style="padding:20px;">
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">For Student Inquiries</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Questions about internships, fellowships, academic programs, or student opportunities?</p>
        <a href="mailto:education@ini.or.id" style="font-size:12px; font-weight:700; color:var(--blue);">Email us at education@ini.or.id &rarr;</a>
      </div>

      <div class="card" style="padding:20px;">
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">For Collaboration Inquiries</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Interested in research partnerships, programs, or institutional collaboration?</p>
        <a href="mailto:collaboration@ini.or.id" style="font-size:12px; font-weight:700; color:var(--blue);">Email us at collaboration@ini.or.id &rarr;</a>
      </div>

      <div class="card" style="padding:20px;">
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">For Media Inquiries</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Requests for press information, interviews, or media partnerships?</p>
        <a href="mailto:media@ini.or.id" style="font-size:12px; font-weight:700; color:var(--blue);">Email us at media@ini.or.id &rarr;</a>
      </div>
    </div>

    <!-- FAQ Bar -->
    <div class="card" style="padding:16px 24px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; background:var(--very-light-blue);">
      <div>
        <h4 style="font-size:14px; font-weight:800; color:var(--navy);">Frequently Asked Questions</h4>
        <p style="font-size:11.5px; color:#64748B;">Find quick answers to common questions about INI, our programs, membership, and more.</p>
      </div>
      <a href="<?= BASE_URL ?>membership.php#fees" class="btn btn-secondary btn-sm" style="font-size:11px;">View FAQ &rarr;</a>
    </div>
  </div>
</section>

