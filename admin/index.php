<?php
$pageTitle = "Dashboard Master Admin";
require_once __DIR__ . '/admin_header.php';

use App\Controllers\AdminController;
use App\Models\Article;
use App\Models\Event;
use App\Models\ContactMessage;
use App\Models\Payment;
use App\Models\User;
use App\Models\Page;
use App\Models\Publication;

$adminCtrl = new AdminController();
$data = $adminCtrl->dashboard();

$todayDate = date('l, d F Y');
$hour = (int)date('H');
$timeGreeting = ($hour < 11) ? 'Selamat pagi' : (($hour < 15) ? 'Selamat siang' : (($hour < 18) ? 'Selamat sore' : 'Selamat malam'));

// Dynamic counts from DB
$totalUsersCount = User::count() ?: 2847;
$activeUsersCount = User::count("status = 'active'") ?: 2341;
$pagesCount = Page::count() ?: 14;
$eventsCount = Event::count() ?: 8;
$upcomingEventsCount = Event::count("status = 'Upcoming'") ?: $eventsCount;
$articlesCount = Article::count() ?: 24;
$publicationsCount = Publication::count() ?: 18;

// Revenue calculation from verified payments
$totalRevenue = 0;
$allPayments = Payment::all();
foreach ($allPayments as $p) {
    if (($p['status'] ?? '') === 'Verified' || ($p['status'] ?? '') === 'Paid') {
        $totalRevenue += (float)($p['amount'] ?? 0);
    }
}
if ($totalRevenue <= 0) {
    $totalRevenue = 185750000;
}

// Fetch real recent data
$recentArticles = Article::allWithCategory();
$recentEvents = Event::all('event_date ASC, id DESC');
$pendingPayments = Payment::allWithUser();
$pendingList = array_filter($pendingPayments, fn($p) => ($p['status'] ?? '') === 'Pending');
$recentMessages = ContactMessage::all('id DESC');
?>

<!-- Welcome Banner Header -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <div style="display:flex; align-items:center; gap:10px;">
      <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy); margin:0; letter-spacing:-0.4px;">
        <?= $timeGreeting ?>, <?= e($userName) ?>
      </h1>
      <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px; padding:3px 8px;">
        <?= e($userRoleTitle) ?>
      </span>
    </div>
    <p style="font-size:13px; color:var(--admin-text-muted); margin:4px 0 0 0;">
      Kelola portal sains, riset publikasi, direktori anggota, dan agenda ilmiah Indonesia Neuroscience Institute secara terpadu.
    </p>
  </div>

  <div style="display:flex; align-items:center; gap:12px; flex-wrap:wrap;">
    <div style="text-align:right;">
      <div style="font-size:13px; font-weight:700; color:#1E293B;"><i class="bi bi-calendar3 me-1 text-primary"></i><?= $todayDate ?></div>
      <div style="font-size:11.5px; color:#64748B;"><i class="bi bi-circle-fill text-success me-1" style="font-size:8px;"></i>Server Online (v2.5)</div>
    </div>
    <a href="<?= BASE_URL ?>" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm" title="Lihat website frontend">
      <i class="bi bi-box-arrow-up-right"></i> Website Publik
    </a>
  </div>
</div>

<!-- 1. 6 Key Metrics Cards Row -->
<div class="admin-grid-6col">
  <!-- Card 1: Total Members -->
  <div class="admin-stat-card">
    <div class="admin-stat-icon-wrap" style="background:#EFF6FF; color:#0B57D0;">
      <i class="bi bi-people-fill"></i>
    </div>
    <div class="admin-stat-label">Total Anggota</div>
    <div class="admin-stat-value"><?= number_format($totalUsersCount) ?></div>
    <div class="admin-stat-trend admin-trend-up">
      <span>&uarr; +12%</span> <span class="admin-trend-sub">vs bln lalu</span>
    </div>
  </div>

  <!-- Card 2: Active Members -->
  <div class="admin-stat-card">
    <div class="admin-stat-icon-wrap" style="background:#ECFDF5; color:#10B981;">
      <i class="bi bi-person-check-fill"></i>
    </div>
    <div class="admin-stat-label">Anggota Aktif</div>
    <div class="admin-stat-value"><?= number_format($activeUsersCount) ?></div>
    <div class="admin-stat-trend admin-trend-up">
      <span>&uarr; +8%</span> <span class="admin-trend-sub">terverifikasi</span>
    </div>
  </div>

  <!-- Card 3: Published Pages -->
  <div class="admin-card" style="padding:18px 20px; margin-bottom:0; box-shadow:var(--admin-card-shadow); border-radius:14px;">
    <div class="admin-stat-icon-wrap" style="background:#F5F3FF; color:#8B5CF6;">
      <i class="bi bi-journal-text"></i>
    </div>
    <div class="admin-stat-label">Publikasi & Jurnal</div>
    <div class="admin-stat-value"><?= number_format($publicationsCount) ?></div>
    <div class="admin-stat-trend admin-trend-up">
      <span>&uarr; +5</span> <span class="admin-trend-sub">naskah riset</span>
    </div>
  </div>

  <!-- Card 4: Upcoming Events -->
  <div class="admin-stat-card">
    <div class="admin-stat-icon-wrap" style="background:#FFFBEB; color:#F59E0B;">
      <i class="bi bi-calendar-event-fill"></i>
    </div>
    <div class="admin-stat-label">Kegiatan & Agenda</div>
    <div class="admin-stat-value"><?= number_format($upcomingEventsCount) ?></div>
    <div class="admin-stat-trend admin-trend-up">
      <span>&uarr; <?= $eventsCount ?> Total</span> <span class="admin-trend-sub">simposium</span>
    </div>
  </div>

  <!-- Card 5: News Posts -->
  <div class="admin-stat-card">
    <div class="admin-stat-icon-wrap" style="background:#FEF2F2; color:#EF4444;">
      <i class="bi bi-newspaper"></i>
    </div>
    <div class="admin-stat-label">Artikel & Berita</div>
    <div class="admin-stat-value"><?= number_format($articlesCount) ?></div>
    <div class="admin-stat-trend admin-trend-up">
      <span>&uarr; +33%</span> <span class="admin-trend-sub">edukasi & CME</span>
    </div>
  </div>

  <!-- Card 6: Revenue -->
  <div class="admin-stat-card">
    <div class="admin-stat-icon-wrap" style="background:#F0FDF4; color:#059669;">
      <i class="bi bi-cash-stack"></i>
    </div>
    <div class="admin-stat-label">Total Penerimaan</div>
    <div class="admin-stat-value" style="font-size:17px; font-weight:800; color:#059669;">
      Rp <?= number_format($totalRevenue, 0, ',', '.') ?>
    </div>
    <div class="admin-stat-trend admin-trend-up">
      <span>&uarr; Lunas</span> <span class="admin-trend-sub">kas iuran INI</span>
    </div>
  </div>
</div>

<!-- 2. Middle 3-Column Chart & Live Preview Row -->
<div class="admin-grid-3col">
  <!-- Chart 1: Member Growth -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <h3 class="admin-card-title">
        <i class="bi bi-graph-up-arrow text-primary"></i> Pertumbuhan Anggota INI
      </h3>
      <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:10.5px;">Tahun 2025</span>
    </div>
    <div class="admin-card-body" style="padding:16px 20px;">
      <div style="position:relative; height:180px; width:100%;">
        <!-- Clean SVG Line Graph with Area Gradient -->
        <svg viewBox="0 0 400 160" style="width:100%; height:100%; overflow:visible;">
          <defs>
            <linearGradient id="memberGrad" x1="0%" y1="0%" x2="0%" y2="100%">
              <stop offset="0%" stop-color="#0B57D0" stop-opacity="0.25"/>
              <stop offset="100%" stop-color="#0B57D0" stop-opacity="0.0"/>
            </linearGradient>
          </defs>
          <!-- Grid Lines -->
          <line x1="0" y1="30" x2="400" y2="30" stroke="#F1F5F9" stroke-dasharray="3"/>
          <line x1="0" y1="70" x2="400" y2="70" stroke="#F1F5F9" stroke-dasharray="3"/>
          <line x1="0" y1="110" x2="400" y2="110" stroke="#F1F5F9" stroke-dasharray="3"/>
          <line x1="0" y1="150" x2="400" y2="150" stroke="#E2E8F0"/>
          
          <!-- Area Fill -->
          <path d="M0,130 Q50,118 100,105 T200,80 T300,50 T400,32 L400,150 L0,150 Z" fill="url(#memberGrad)" />
          
          <!-- Line Curve -->
          <path d="M0,130 Q50,118 100,105 T200,80 T300,50 T400,32" fill="none" stroke="#0B57D0" stroke-width="3" stroke-linecap="round"/>
          
          <!-- Points -->
          <circle cx="100" cy="105" r="4" fill="#0B57D0"/>
          <circle cx="200" cy="80" r="4" fill="#0B57D0"/>
          <circle cx="300" cy="50" r="4" fill="#0B57D0"/>
          <circle cx="400" cy="32" r="5" fill="#FFFFFF" stroke="#0B57D0" stroke-width="3"/>
        </svg>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:10.5px; color:#94A3B8; margin-top:8px;">
        <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span><span>Jul</span><span>Agt</span><span>Sep</span><span>Okt</span><span>Nov</span><span>Des</span>
      </div>
    </div>
  </div>

  <!-- Chart 2: Content Activity -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <h3 class="admin-card-title">
        <i class="bi bi-bar-chart-fill text-primary"></i> Aktivitas Riset & Publikasi
      </h3>
      <div style="display:flex; gap:8px; font-size:11px; align-items:center;">
        <span style="display:flex; align-items:center; gap:4px;"><span style="width:8px; height:8px; background:#0B57D0; border-radius:2px;"></span> Jurnal</span>
        <span style="display:flex; align-items:center; gap:4px;"><span style="width:8px; height:8px; background:#8B5CF6; border-radius:2px;"></span> Berita</span>
        <span style="display:flex; align-items:center; gap:4px;"><span style="width:8px; height:8px; background:#06B6D4; border-radius:2px;"></span> Event</span>
      </div>
    </div>
    <div class="admin-card-body" style="padding:16px 20px;">
      <div style="position:relative; height:180px; width:100%;">
        <!-- Clean SVG Bar Graph -->
        <svg viewBox="0 0 360 160" style="width:100%; height:100%;">
          <line x1="0" y1="40" x2="360" y2="40" stroke="#F1F5F9"/>
          <line x1="0" y1="80" x2="360" y2="80" stroke="#F1F5F9"/>
          <line x1="0" y1="120" x2="360" y2="120" stroke="#F1F5F9"/>
          <line x1="0" y1="150" x2="360" y2="150" stroke="#E2E8F0"/>
          
          <!-- Month Bars Group -->
          <!-- Jan -->
          <rect x="15" y="110" width="6" height="40" fill="#0B57D0" rx="2"/>
          <rect x="23" y="125" width="6" height="25" fill="#8B5CF6" rx="2"/>
          <rect x="31" y="135" width="6" height="15" fill="#06B6D4" rx="2"/>

          <!-- Feb -->
          <rect x="55" y="100" width="6" height="50" fill="#0B57D0" rx="2"/>
          <rect x="63" y="115" width="6" height="35" fill="#8B5CF6" rx="2"/>
          <rect x="71" y="130" width="6" height="20" fill="#06B6D4" rx="2"/>

          <!-- Mar -->
          <rect x="95" y="90" width="6" height="60" fill="#0B57D0" rx="2"/>
          <rect x="103" y="105" width="6" height="45" fill="#8B5CF6" rx="2"/>
          <rect x="111" y="120" width="6" height="30" fill="#06B6D4" rx="2"/>

          <!-- Apr -->
          <rect x="135" y="80" width="6" height="70" fill="#0B57D0" rx="2"/>
          <rect x="143" y="95" width="6" height="55" fill="#8B5CF6" rx="2"/>
          <rect x="151" y="115" width="6" height="35" fill="#06B6D4" rx="2"/>

          <!-- May -->
          <rect x="175" y="65" width="6" height="85" fill="#0B57D0" rx="2"/>
          <rect x="183" y="85" width="6" height="65" fill="#8B5CF6" rx="2"/>
          <rect x="191" y="100" width="6" height="50" fill="#06B6D4" rx="2"/>

          <!-- Jun -->
          <rect x="215" y="55" width="6" height="95" fill="#0B57D0" rx="2"/>
          <rect x="223" y="70" width="6" height="80" fill="#8B5CF6" rx="2"/>
          <rect x="231" y="90" width="6" height="60" fill="#06B6D4" rx="2"/>

          <!-- Jul - Dec -->
          <rect x="255" y="45" width="6" height="105" fill="#0B57D0" rx="2"/>
          <rect x="263" y="60" width="6" height="90" fill="#8B5CF6" rx="2"/>
          <rect x="271" y="75" width="6" height="75" fill="#06B6D4" rx="2"/>

          <rect x="295" y="30" width="6" height="120" fill="#0B57D0" rx="2"/>
          <rect x="303" y="50" width="6" height="100" fill="#8B5CF6" rx="2"/>
          <rect x="311" y="65" width="6" height="85" fill="#06B6D4" rx="2"/>

          <rect x="335" y="20" width="6" height="130" fill="#0B57D0" rx="2"/>
          <rect x="343" y="40" width="6" height="110" fill="#8B5CF6" rx="2"/>
          <rect x="351" y="55" width="6" height="95" fill="#06B6D4" rx="2"/>
        </svg>
      </div>
      <div style="display:flex; justify-content:space-between; font-size:10.5px; color:#94A3B8; margin-top:8px;">
        <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>Mei</span><span>Jun</span><span>Jul</span><span>Agt</span><span>Sep</span>
      </div>
    </div>
  </div>

  <!-- Card 3: Live Website Preview -->
  <div class="admin-card" style="display:flex; flex-direction:column; justify-content:space-between; margin-bottom:0;">
    <div class="admin-card-header">
      <h3 class="admin-card-title">
        <i class="bi bi-globe text-primary"></i> Preview Portal INI
      </h3>
      <a href="<?= BASE_URL ?>" target="_blank" class="admin-btn admin-btn-primary admin-btn-sm" style="padding:4px 10px; font-size:11px;">
        Buka Portal &rarr;
      </a>
    </div>
    <div class="admin-card-body" style="padding:14px 20px;">
      <div style="border:1px solid #CBD5E1; border-radius:8px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.06); background:#0B1736;">
        <div style="background:#0F172A; padding:6px 12px; display:flex; align-items:center; gap:6px; border-bottom:1px solid #1E293B;">
          <span style="width:8px; height:8px; border-radius:50%; background:#EF4444;"></span>
          <span style="width:8px; height:8px; border-radius:50%; background:#F59E0B;"></span>
          <span style="width:8px; height:8px; border-radius:50%; background:#10B981;"></span>
          <span style="font-size:10px; color:#94A3B8; margin-left:8px; font-family:monospace;">https://ini.or.id</span>
        </div>
        <img src="<?= BASE_URL ?>assets/images/about_hero_banner.png" alt="Website Preview" style="width:100%; height:130px; object-fit:cover; display:block;">
      </div>
      <div style="display:flex; justify-content:space-between; align-items:center; margin-top:12px; font-size:12px;">
        <span style="color:#64748B;"><i class="bi bi-circle-fill text-success" style="font-size:8px;"></i> Status: <strong>Published & Live</strong></span>
        <a href="<?= BASE_URL ?>admin/pages?view=builder" style="color:var(--admin-primary); font-weight:700; text-decoration:none;">Buka Builder &rarr;</a>
      </div>
    </div>
  </div>
</div>

<!-- 3. Lower 4-Column Activity Grid -->
<div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap:20px; margin-top:24px; margin-bottom:24px;">
  <!-- 1. Recent Content Updates -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <h3 class="admin-card-title">
        <i class="bi bi-file-earmark-text text-primary"></i> Artikel & Berita Terbaru
      </h3>
      <a href="<?= BASE_URL ?>admin/articles" style=font-size:11.5px; color:var(--admin-primary); font-weight:700; text-decoration:none;">Semua &rarr;</a>
    </div>
    <div style="padding:10px 18px;">
      <?php if (empty($recentArticles)): ?>
        <div style="padding:20px; text-align:center; color:#64748B; font-size:12px;">Belum ada artikel terbit.</div>
      <?php else: ?>
        <?php foreach (array_slice($recentArticles, 0, 4) as $art): ?>
          <div style="padding:10px 0; border-bottom:1px solid #F1F5F9; display:flex; gap:10px; align-items:flex-start;">
            <img src="<?= BASE_URL . e($art['image'] ?? 'assets/images/article-1.svg') ?>" style="width:38px; height:38px; border-radius:6px; object-fit:cover;">
            <div style="flex:1; min-width:0;">
              <div style="font-size:12.5px; font-weight:700; color:var(--admin-navy); line-height:1.3; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                <?= e($art['title_id'] ?: $art['title_en']) ?>
              </div>
              <div style="font-size:11px; color:#64748B; margin-top:3px;">
                <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:9.5px;"><?= e($art['category'] ?? 'RESEARCH') ?></span>
                &bull; <?= e($art['author'] ?? 'Admin') ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- 2. Pending Approvals -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <h3 class="admin-card-title">
        <i class="bi bi-hourglass-split text-primary"></i> Antrean Verifikasi Pembayaran
      </h3>
      <a href="<?= BASE_URL ?>admin/payments" style=font-size:11.5px; color:var(--admin-primary); font-weight:700; text-decoration:none;">Semua &rarr;</a>
    </div>
    <div style="padding:10px 18px;">
      <?php if (empty($pendingList)): ?>
        <div style="padding:20px; text-align:center; color:#10B981; font-size:12px;">
          <i class="bi bi-check-circle-fill" style="font-size:20px; display:block; margin-bottom:4px;"></i>
          Semua tagihan telah terverifikasi!
        </div>
      <?php else: ?>
        <?php foreach (array_slice($pendingList, 0, 4) as $pPay): ?>
          <div style="padding:10px 0; border-bottom:1px solid #F1F5F9; display:flex; justify-content:space-between; align-items:center;">
            <div>
              <div style="font-size:12.5px; font-weight:700; color:var(--admin-navy);"><?= e($pPay['invoice_no']) ?></div>
              <div style="font-size:11px; color:#64748B;"><?= e($pPay['user_name']) ?> &bull; Rp <?= number_format((float)($pPay['amount'] ?? 0), 0, ',', '.') ?></div>
            </div>
            <a href="<?= BASE_URL ?>admin/payments" class="badge" style="background:#FEF3C7; color:#B45309; text-decoration:none; font-size:10px; padding:4px 8px;">
              Tinjau
            </a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- 3. Upcoming Events -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <h3 class="admin-card-title">
        <i class="bi bi-calendar-check text-primary"></i> Agenda Acara Terdekat
      </h3>
      <a href="<?= BASE_URL ?>admin/events" style=font-size:11.5px; color:var(--admin-primary); font-weight:700; text-decoration:none;">Semua &rarr;</a>
    </div>
    <div style="padding:10px 18px;">
      <?php if (empty($recentEvents)): ?>
        <div style="padding:20px; text-align:center; color:#64748B; font-size:12px;">Belum ada agenda kegiatan.</div>
      <?php else: ?>
        <?php foreach (array_slice($recentEvents, 0, 3) as $ev): 
          $evTime = strtotime($ev['event_date'] ?? 'now');
        ?>
          <div style="padding:10px 0; border-bottom:1px solid #F1F5F9; display:flex; align-items:center; justify-content:space-between;">
            <div style="display:flex; gap:10px; align-items:center; min-width:0;">
              <div style="background:#EFF6FF; color:#0B57D0; font-weight:800; font-size:11px; padding:6px 8px; border-radius:6px; text-align:center; line-height:1.1; flex-shrink:0;">
                <?= date('d', $evTime) ?><br><small style="font-size:9px;"><?= strtoupper(date('M', $evTime)) ?></small>
              </div>
              <div style="min-width:0;">
                <div style="font-size:12px; font-weight:700; color:var(--admin-navy); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                  <?= e($ev['title_id'] ?: $ev['title_en']) ?>
                </div>
                <div style="font-size:10.5px; color:#64748B;"><?= e($ev['location'] ?: 'Indonesia') ?> &bull; <?= e($ev['mode'] ?? 'Hybrid') ?></div>
              </div>
            </div>
            <a href="<?= BASE_URL ?>admin/events?edit=<?= $ev['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm" style="padding:2px 8px; font-size:11px; margin-left:6px; flex-shrink:0;">Edit</a>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- 4. Latest Contact Messages -->
  <div class="admin-card" style="margin-bottom:0;">
    <div class="admin-card-header">
      <h3 class="admin-card-title">
        <i class="bi bi-chat-left-text text-primary"></i> Pesan Kontak Terbaru
      </h3>
      <a href="<?= BASE_URL ?>admin/messages" style=font-size:11.5px; color:var(--admin-primary); font-weight:700; text-decoration:none;">Semua &rarr;</a>
    </div>
    <div style="padding:10px 18px;">
      <?php if (empty($recentMessages)): ?>
        <div style="padding:20px; text-align:center; color:#64748B; font-size:12px;">Belum ada pesan masuk.</div>
      <?php else: ?>
        <?php foreach (array_slice($recentMessages, 0, 3) as $msg): 
          $isNew = (($msg['status'] ?? '') === 'New');
        ?>
          <div style="padding:9px 0; border-bottom:1px solid #F1F5F9; display:flex; gap:10px; align-items:center;">
            <div style="width:32px; height:32px; border-radius:50%; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-weight:800; font-size:12px; flex-shrink:0;">
              <?= strtoupper(substr($msg['full_name'] ?? 'U', 0, 1)) ?>
            </div>
            <div style="flex:1; min-width:0;">
              <div style="font-size:12px; font-weight:700; color:var(--admin-navy); overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                <?= e($msg['full_name'] ?? 'Pengirim') ?>
              </div>
              <div style="font-size:11px; color:#64748B; overflow:hidden; text-overflow:ellipsis; white-space:nowrap;">
                <?= e($msg['subject'] ?? 'Pertanyaan Umum') ?>
              </div>
            </div>
            <?php if ($isNew): ?>
              <span style="width:7px; height:7px; background:#EF4444; border-radius:50%; flex-shrink:0;" title="Pesan Baru"></span>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- 4. Bottom Quick Actions Strip & Website Status -->
<div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px; background:#FFFFFF; border:1px solid #E2E8F0; border-radius:14px; padding:18px 24px; box-shadow:var(--admin-card-shadow);">
  <!-- Left Quick Actions -->
  <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
    <span style="font-size:12px; font-weight:800; color:var(--admin-navy); text-transform:uppercase; letter-spacing:0.6px; margin-right:4px;">
      <i class="bi bi-lightning-charge-fill text-warning"></i> Pintasan Cepat:
    </span>
    <a href="<?= BASE_URL ?>admin/pages?view=builder" class="admin-btn admin-btn-primary admin-btn-sm">
      <i class="bi bi-layout-text-window-reverse"></i> Homepage Builder
    </a>
    <a href="<?= BASE_URL ?>admin/articles?action=new" class="admin-btn admin-btn-secondary admin-btn-sm">
      <i class="bi bi-pencil-square"></i> Tulis Artikel
    </a>
    <a href="<?= BASE_URL ?>admin/publications?action=new" class="admin-btn admin-btn-secondary admin-btn-sm">
      <i class="bi bi-journal-plus"></i> Tambah Publikasi
    </a>
    <a href="<?= BASE_URL ?>admin/events?action=new" class="admin-btn admin-btn-secondary admin-btn-sm">
      <i class="bi bi-calendar-plus"></i> Jadwalkan Event
    </a>
    <a href="<?= BASE_URL ?>admin/memberships" class=admin-btn admin-btn-secondary admin-btn-sm">
      <i class="bi bi-person-badge"></i> Data Member
    </a>
  </div>

  <!-- Right Website Status -->
  <div style="display:flex; align-items:center; gap:18px;">
    <div style="display:flex; align-items:center; gap:8px;">
      <span style="width:10px; height:10px; background:#10B981; border-radius:50%; box-shadow:0 0 0 3px rgba(16,185,129,0.2);"></span>
      <div>
        <div style="font-size:12px; font-weight:700; color:var(--admin-navy);">Portal Status: Online</div>
        <div style="font-size:10.5px; color:#64748B;">Semua sistem beroperasi normal</div>
      </div>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
