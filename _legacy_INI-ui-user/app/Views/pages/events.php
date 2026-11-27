<?php
/**
 * View: Events Page
 * Variables available:
 * @var array $events
 * @var string $categoryFilter
 * @var string $modeFilter
 * @var string $searchQuery
 * @var string $tab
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
        <span>Events</span>
      </div>
      <h1 class="page-hero-title">Events</h1>
      <p class="page-hero-subtitle">
        Join our scientific community through seminars, workshops, conferences, and more. Explore upcoming events to learn, connect, and contribute to a healthier brain for a brighter Indonesia.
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

<!-- Search & Filter Bar -->
<section style="background:#fff; border-bottom:1px solid var(--border-color); padding:16px 0;">
  <div class="container">
    <form action="<?= BASE_URL ?>events.php" method="GET" style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
      <div style="flex:1; min-width:200px; position:relative;">
        <input type="text" name="q" value="<?= e($searchQuery) ?>" placeholder="Search events by title, keyword, or speaker..." style="width:100%; padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
      </div>
      <select name="category" style="padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
        <option value="">All Categories</option>
        <option value="Conference" <?= $categoryFilter == 'Conference' ? 'selected' : '' ?>>Conference</option>
        <option value="Workshop" <?= $categoryFilter == 'Workshop' ? 'selected' : '' ?>>Workshop</option>
        <option value="Webinar" <?= $categoryFilter == 'Webinar' ? 'selected' : '' ?>>Webinar</option>
        <option value="Symposium" <?= $categoryFilter == 'Symposium' ? 'selected' : '' ?>>Symposium</option>
      </select>
      <select name="mode" style="padding:10px 14px; border:1px solid var(--border-color); border-radius:6px; font-size:13px;">
        <option value="">All Modes</option>
        <option value="Hybrid" <?= $modeFilter == 'Hybrid' ? 'selected' : '' ?>>Hybrid</option>
        <option value="Onsite" <?= $modeFilter == 'Onsite' ? 'selected' : '' ?>>Onsite</option>
        <option value="Online" <?= $modeFilter == 'Online' ? 'selected' : '' ?>>Online</option>
      </select>
      <button type="submit" class="btn btn-primary btn-sm" style="padding:10px 18px;">Search</button>
    </form>
  </div>
</section>

<!-- Featured Event Big Card -->
<section style="padding:30px 0 10px;">
  <div class="container">
    <div class="card featured-event-grid" style="background:linear-gradient(135deg, #092e66 0%, #1565C0 100%); color:#fff; border:none; padding:28px;">
      <!-- Big Date Block -->
      <div style="background:#fff; border-radius:8px; padding:12px; text-align:center; color:var(--navy);">
        <span style="display:block; font-size:28px; font-weight:800; line-height:1;">12</span>
        <span style="display:block; font-size:13px; font-weight:800; color:var(--blue); margin-top:2px;">MAR</span>
        <span style="display:block; font-size:11px; color:#64748B;">2025</span>
      </div>
      <div>
        <span class="badge" style="background:rgba(255,255,255,0.2); color:#fff; margin-bottom:6px;">FEATURED EVENT</span>
        <h3 style="font-size:22px; font-weight:800; margin-bottom:4px;">INI Annual Scientific Meeting 2025</h3>
        <p style="font-size:12.5px; opacity:0.9; margin-bottom:8px;">Jakarta, Indonesia | Hybrid Event</p>
        <p style="font-size:13px; opacity:0.9; line-height:1.5;">Join leading researchers, clinicians, and students from across Indonesia and beyond for INI flagship event featuring cutting-edge science, clinical innovations, and collaboration.</p>
      </div>
      <div style="text-align:right;">
        <button type="button" onclick="openEventModal(1, 'INI Annual Scientific Meeting 2025', '12 March 2025', 'Jakarta, Indonesia', 'Conference', 'Hybrid', 'Join leading researchers, clinicians, and students from across Indonesia and beyond for INI flagship event featuring cutting-edge science, clinical innovations, and collaboration.')" class="btn btn-primary" style="background:#fff; color:var(--navy); font-weight:700; width:100%;">View Details & Register &rarr;</button>
      </div>
    </div>
  </div>
</section>

<!-- Events Main Grid + Sidebar -->
<section class="section">
  <div class="container main-sidebar-responsive">
    <!-- Left: Event Cards Grid -->
    <div>
      <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px; border-bottom:2px solid var(--border-color); padding-bottom:12px; margin-bottom:24px;">
        <div style="display:flex; gap:18px;">
          <a href="<?= BASE_URL ?>events.php" style="font-size:15px; font-weight:800; color:<?= $tab != 'past' ? 'var(--blue)' : '#64748B' ?>; border-bottom:<?= $tab != 'past' ? '3px solid var(--blue)' : 'none' ?>; padding-bottom:12px;">Upcoming Events (<?= count($events) ?>)</a>
          <a href="<?= BASE_URL ?>events.php?tab=past" style="font-size:15px; font-weight:800; color:<?= $tab == 'past' ? 'var(--blue)' : '#64748B' ?>; border-bottom:<?= $tab == 'past' ? '3px solid var(--blue)' : 'none' ?>; padding-bottom:12px;">Past Events</a>
        </div>
        <span style="font-size:12px; color:var(--text-muted);">Sort by: <strong>Date (Soonest) &darr;</strong></span>
      </div>

      <div class="grid-responsive-equal-2col">
        <?php foreach ($events as $evt): 
          $d = strtotime($evt['event_date']);
          $day = date('d', $d);
          $month = strtoupper(date('M', $d));
          $year = date('Y', $d);
        ?>
        <div class="card" style="padding:18px; display:flex; flex-direction:column;">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
            <div class="date-badge">
              <span class="day"><?= $day ?></span>
              <span class="month"><?= $month ?></span>
              <span class="year"><?= $year ?></span>
            </div>
            <div style="text-align:right;">
              <span class="badge" style="background:#EFF6FF; color:#1D4ED8;"><?= e(strtoupper($evt['category'] ?? 'EVENT')) ?></span>
              <span class="badge" style="background:#F1F5F9; color:#475569;"><?= e(strtoupper($evt['mode'] ?? 'HYBRID')) ?></span>
            </div>
          </div>
          <h4 style="font-size:15px; font-weight:800; color:var(--navy); margin-bottom:4px; line-height:1.3;"><?= e($evt['title_en'] ?? $evt['title_id'] ?? 'Event') ?></h4>
          <div style="font-size:12px; color:var(--text-muted); margin-bottom:8px; display:flex; align-items:center; gap:5px;">
            <svg width="12" height="12" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path><circle cx="12" cy="10" r="3"></circle></svg>
            <span><?= e($evt['location'] ?? 'Indonesia') ?></span>
          </div>
          <p style="font-size:12px; color:#475569; line-height:1.5; margin-bottom:16px; flex-grow:1;"><?= e($evt['description_en'] ?? $evt['description_id'] ?? '') ?></p>
          <div style="display:flex; gap:8px; border-top:1px solid #F1F5F9; padding-top:12px;">
            <button type="button" onclick="openEventModal(<?= (int)$evt['id'] ?>, '<?= e(addslashes($evt['title_en'] ?? $evt['title_id'] ?? '')) ?>', '<?= date('d F Y', $d) ?>', '<?= e(addslashes($evt['location'] ?? '')) ?>', '<?= e(addslashes($evt['category'] ?? 'Workshop')) ?>', '<?= e(addslashes($evt['mode'] ?? 'Hybrid')) ?>', '<?= e(addslashes($evt['description_en'] ?? '')) ?>')" class="btn btn-primary btn-sm" style="flex:1;">
              Register Now &rarr;
            </button>
            <button type="button" onclick="openEventModal(<?= (int)$evt['id'] ?>, '<?= e(addslashes($evt['title_en'] ?? $evt['title_id'] ?? '')) ?>', '<?= date('d F Y', $d) ?>', '<?= e(addslashes($evt['location'] ?? '')) ?>', '<?= e(addslashes($evt['category'] ?? 'Workshop')) ?>', '<?= e(addslashes($evt['mode'] ?? 'Hybrid')) ?>', '<?= e(addslashes($evt['description_en'] ?? '')) ?>')" class="btn btn-secondary btn-sm" style="flex:1;">
              View Details
            </button>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <!-- Right Sidebar -->
    <aside>
      <!-- Event Categories -->
      <div class="card" style="padding:18px; margin-bottom:20px;">
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:12px;">Event Categories</h4>
        <ul style="list-style:none; font-size:13px;">
          <li style="padding:8px 0; border-bottom:1px solid #F1F5F9;"><a href="<?= BASE_URL ?>events.php" style="display:flex; justify-content:space-between; color:var(--blue); font-weight:700;"><span>All Events</span> <span>&rsaquo;</span></a></li>
          <li style="padding:8px 0; border-bottom:1px solid #F1F5F9;"><a href="<?= BASE_URL ?>events.php?category=Conference" style="display:flex; justify-content:space-between; color:#475569;"><span>Conference</span> <span>&rsaquo;</span></a></li>
          <li style="padding:8px 0; border-bottom:1px solid #F1F5F9;"><a href="<?= BASE_URL ?>events.php?category=Webinar" style="display:flex; justify-content:space-between; color:#475569;"><span>Webinar</span> <span>&rsaquo;</span></a></li>
          <li style="padding:8px 0; border-bottom:1px solid #F1F5F9;"><a href="<?= BASE_URL ?>events.php?category=Workshop" style="display:flex; justify-content:space-between; color:#475569;"><span>Workshop</span> <span>&rsaquo;</span></a></li>
          <li style="padding:8px 0; border-bottom:1px solid #F1F5F9;"><a href="<?= BASE_URL ?>events.php?category=Symposium" style="display:flex; justify-content:space-between; color:#475569;"><span>Symposium</span> <span>&rsaquo;</span></a></li>
        </ul>
      </div>

      <!-- Stay Updated Newsletter -->
      <div class="card" style="padding:18px; margin-bottom:20px; background:var(--very-light-blue);">
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:6px;">Stay Updated</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Get the latest information on INI events and neuroscience news delivered to your inbox.</p>
        <form class="newsletter-form" onsubmit="event.preventDefault(); alert('Terima kasih telah berlangganan newsletter INI!');">
          <input type="email" placeholder="Enter your email address..." required style="width:100%; padding:9px 12px; border:1px solid var(--border-color); border-radius:6px; font-size:12px; margin-bottom:8px;">
          <button type="submit" class="btn btn-primary btn-sm" style="width:100%;">Subscribe</button>
        </form>
      </div>

      <!-- Are you a student? Card -->
      <div class="card" style="padding:18px; text-align:center;">
        <div style="font-size:28px; color:var(--blue); margin-bottom:6px;">&#127891;</div>
        <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:4px;">Are you a student?</h4>
        <p style="font-size:11.5px; color:#64748B; margin-bottom:12px;">Many of our events are open to students with special rates. Explore, learn, and be part of the community!</p>
        <a href="<?= BASE_URL ?>membership.php" class="btn btn-secondary btn-sm" style="font-size:11px; width:100%;">View Student Opportunities &rarr;</a>
      </div>
    </aside>
  </div>
</section>

<!-- Partners section -->
<section class="partners-section">
  <div class="container">
    <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:20px;">
      <div>
        <span class="section-pretitle">OUR PARTNERS</span>
        <h3 style="font-size:16px; font-weight:800; color:var(--navy);">In Collaboration for a Healthier Tomorrow</h3>
      </div>
      <a href="<?= BASE_URL ?>leadership.php#governance" class="btn btn-secondary btn-sm" style="font-size:11px;">View All Partners &rarr;</a>
    </div>
    <!-- Interactive Partner Logos Carousel in Events -->
    <div class="partners-carousel-wrapper" id="partnerEventsCarouselWrapper">
      <div class="partners-track" id="partnerEventsTrack">
        <a href="https://fk.ui.ac.id" target="_blank" rel="noopener" class="partner-card-item" title="Universitas Indonesia">
          <img src="<?= BASE_URL ?>assets/images/partners/ui.svg" alt="Universitas Indonesia">
        </a>
        <a href="https://kemkes.go.id" target="_blank" rel="noopener" class="partner-card-item" title="Kementerian Kesehatan RI">
          <img src="<?= BASE_URL ?>assets/images/partners/kemenkes.svg" alt="Kemenkes RI">
        </a>
        <a href="https://perdosni.id" target="_blank" rel="noopener" class="partner-card-item" title="PERDOSNI">
          <img src="<?= BASE_URL ?>assets/images/partners/perdosni.svg" alt="PERDOSNI">
        </a>
        <a href="https://who.int" target="_blank" rel="noopener" class="partner-card-item" title="WHO">
          <img src="<?= BASE_URL ?>assets/images/partners/who.svg" alt="WHO">
        </a>
        <a href="https://world-stroke.org" target="_blank" rel="noopener" class="partner-card-item" title="World Stroke Organization">
          <img src="<?= BASE_URL ?>assets/images/partners/wso.svg" alt="WSO">
        </a>
        <a href="https://unimelb.edu.au" target="_blank" rel="noopener" class="partner-card-item" title="University of Melbourne">
          <img src="<?= BASE_URL ?>assets/images/partners/unimelb.svg" alt="UniMelb">
        </a>
        <a href="https://nus.edu.sg" target="_blank" rel="noopener" class="partner-card-item" title="NUS Singapore">
          <img src="<?= BASE_URL ?>assets/images/partners/nus.svg" alt="NUS">
        </a>
        <a href="https://brin.go.id" target="_blank" rel="noopener" class="partner-card-item" title="BRIN">
          <img src="<?= BASE_URL ?>assets/images/partners/brin.svg" alt="BRIN">
        </a>
        <a href="https://nni.com.sg" target="_blank" rel="noopener" class="partner-card-item" title="NNI Singapore">
          <img src="<?= BASE_URL ?>assets/images/partners/nni.svg" alt="NNI">
        </a>
        <a href="https://rscm.co.id" target="_blank" rel="noopener" class="partner-card-item" title="RSCM">
          <img src="<?= BASE_URL ?>assets/images/partners/rscm.svg" alt="RSCM">
        </a>
        <a href="https://rspon.co.id" target="_blank" rel="noopener" class="partner-card-item" title="RSPON">
          <img src="<?= BASE_URL ?>assets/images/partners/rspon.svg" alt="RSPON">
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Interactive Event Detail & Registration Modal -->
<div id="eventDetailModal" class="custom-modal-backdrop" onclick="if(event.target === this) closeEventModal();" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(15,23,42,0.65); z-index:99999; justify-content:center; align-items:center; padding:16px;">
  <div class="modal-dialog" style="max-width:640px; width:100%; margin:auto; pointer-events:auto !important;">
    <div class="modal-content" style="background:#FFFFFF; border:none; border-radius:16px; overflow:hidden; box-shadow:0 25px 50px -12px rgba(0,0,0,0.25); pointer-events:auto !important;">
      <div style="background:#FFFFFF; padding:20px 24px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center;">
        <div style="display:flex; align-items:center; gap:10px;">
          <span class="badge" id="modalEvtCategory" style="background:#EFF6FF; color:#1D4ED8; font-weight:800;">CONFERENCE</span>
          <span class="badge" id="modalEvtMode" style="background:#DCFCE7; color:#15803D; font-weight:800;">HYBRID</span>
        </div>
        <button type="button" onclick="closeEventModal()" style="background:none; border:none; font-size:24px; cursor:pointer; color:#64748B; line-height:1; pointer-events:auto !important;">&times;</button>
      </div>

      <div style="padding:24px;">
        <h3 style="font-size:20px; font-weight:900; color:var(--navy); margin-bottom:8px;" id="modalEvtTitle">
          Event Title
        </h3>

        <div style="display:flex; gap:16px; font-size:12.5px; color:#64748B; margin-bottom:16px; padding:10px 14px; background:#F8FAFC; border-radius:8px;">
          <div>&#128197; <strong id="modalEvtDate" style="color:var(--navy);">-</strong></div>
          <div>&#128205; <strong id="modalEvtLocation" style="color:var(--navy);">-</strong></div>
          <div>&#127891; <strong>Akreditasi 8 SKP IDI</strong></div>
        </div>

        <p style="font-size:13px; color:#334155; line-height:1.6; margin-bottom:20px;" id="modalEvtDesc">
          Event description goes here.
        </p>

        <form action="<?= BASE_URL ?>events.php" method="POST" style="border-top:1px solid #E2E8F0; padding-top:16px; pointer-events:auto !important;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="register_event">
          <input type="hidden" name="event_id" id="modalFormEvtId" value="1">
          <input type="hidden" name="event_title" id="modalFormEvtTitle" value="">
          <input type="hidden" name="event_date" id="modalFormEvtDate" value="">
          <input type="hidden" name="event_location" id="modalFormEvtLocation" value="">
          <input type="hidden" name="event_mode" id="modalFormEvtMode" value="">

          <?php if (isset($_SESSION['user'])): ?>
            <div style="background:#DCFCE7; color:#166534; padding:10px 14px; border-radius:6px; font-size:12px; margin-bottom:14px; border:1px solid #BBF7D0;">
              &#10003; Anda masuk sebagai: <strong><?= e($_SESSION['user']['name']) ?></strong> (<?= e($_SESSION['user']['role_name'] ?? $_SESSION['user']['role']) ?>)
            </div>
            <button type="submit" id="btnConfirmRegister" class="btn btn-primary" style="width:100%; padding:14px; font-weight:800; font-size:14px; cursor:pointer !important; pointer-events:auto !important; position:relative; z-index:10;">
              &#9997; Konfirmasi Pendaftaran Sekarang &rarr;
            </button>
          <?php else: ?>
            <div style="background:#FEF3C7; color:#92400E; padding:10px 14px; border-radius:6px; font-size:12px; margin-bottom:14px; border:1px solid #FCD34D;">
              &#9888; Silakan masuk/login terlebih dahulu untuk melakukan pendaftaran kegiatan ini.
            </div>
            <a href="<?= BASE_URL ?>login.php" class="btn btn-primary" style="display:block; text-align:center; padding:12px; font-weight:800; text-decoration:none; cursor:pointer !important; pointer-events:auto !important;">
              Masuk / Login Akun &rarr;
            </a>
          <?php endif; ?>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const wrapper = document.getElementById('partnerEventsCarouselWrapper');
  const track = document.getElementById('partnerEventsTrack');
  if (wrapper && track) {
    let isPaused = false;
    function autoScroll() {
      if (!isPaused) {
        wrapper.scrollLeft += 0.8;
        if (wrapper.scrollLeft >= track.scrollWidth - wrapper.clientWidth) {
          wrapper.scrollLeft = 0;
        }
      }
      requestAnimationFrame(autoScroll);
    }
    requestAnimationFrame(autoScroll);
    wrapper.addEventListener('mouseenter', () => { isPaused = true; });
    wrapper.addEventListener('mouseleave', () => { isPaused = false; });
  }
});

function openEventModal(id, title, date, location, category, mode, desc) {
  document.getElementById('modalFormEvtId').value = id;
  document.getElementById('modalFormEvtTitle').value = title;
  document.getElementById('modalFormEvtDate').value = date;
  document.getElementById('modalFormEvtLocation').value = location;
  document.getElementById('modalFormEvtMode').value = mode;

  document.getElementById('modalEvtTitle').innerText = title;
  document.getElementById('modalEvtDate').innerText = date;
  document.getElementById('modalEvtLocation').innerText = location;
  document.getElementById('modalEvtCategory').innerText = category.toUpperCase();
  document.getElementById('modalEvtMode').innerText = mode.toUpperCase();
  document.getElementById('modalEvtDesc').innerText = desc;

  document.getElementById('eventDetailModal').style.display = 'flex';
}
function closeEventModal() {
  document.getElementById('eventDetailModal').style.display = 'none';
}
</script>

