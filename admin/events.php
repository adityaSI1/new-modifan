<?php
$pageTitle = "Master Kegiatan & Events";
require_once __DIR__ . '/admin_header.php';

use App\Models\Event;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleEventAction();
}

$events = Event::all('event_date DESC, id DESC');
$action = $_GET['action'] ?? 'list';
$editId = (int)($_GET['edit'] ?? 0);
$editEvent = $editId ? Event::find($editId) : null;

// Summary counts
$totalEvents = count($events);
$upcomingCount = 0;
$workshopCount = 0;
$featuredCount = 0;
foreach ($events as $ev) {
    if (($ev['status'] ?? '') === 'Upcoming') $upcomingCount++;
    if (!empty($ev['is_featured'])) $featuredCount++;
    $catLower = strtolower($ev['category'] ?? '');
    if (strpos($catLower, 'work') !== false || strpos($catLower, 'symp') !== false || strpos($catLower, 'conf') !== false) {
        $workshopCount++;
    }
}
?>

<style>
@media (max-width: 768px) {
  .admin-form-grid-2,
  .admin-form-grid-3 {
    grid-template-columns: 1fr !important;
  }
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-calendar-event-fill text-primary"></i> Master Kegiatan & Events Ilmiah
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Kelola simposium nasional, workshop neuroteknologi, webinar CME IDI terakreditasi, dan konferensi internasional INI.
    </p>
  </div>
  
  <div>
    <?php if ($action === 'new' || $editEvent): ?>
      <a href="<?= BASE_URL ?>admin/events" class=admin-btn admin-btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Kegiatan
      </a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/events?action=new" class="admin-btn admin-btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Kegiatan Baru
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($action === 'new' || $editEvent): ?>
  <!-- =========================================================================
       FORM CREATE / EDIT EVENT (Clean, Modern, Responsive Card)
       ========================================================================= -->
  <div class="admin-card" style="padding:28px; max-width:960px; margin:0 auto;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:22px; flex-wrap:wrap; gap:10px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi <?= $editEvent ? 'bi-pencil-square' : 'bi-calendar-plus-fill' ?>"></i>
        </div>
        <div>
          <h2 style="font-size:17px; font-weight:800; color:#0B3A82; margin:0;">
            <?= $editEvent ? 'Edit Kegiatan: ' . e($editEvent['title_en']) : 'Tambah Kegiatan / Event Ilmiah Baru' ?>
          </h2>
          <span style="font-size:12px; color:#64748B;">Lengkapi parameter jadwal, narasumber, biaya registrasi, dan modul acara.</span>
        </div>
      </div>
      <span class="badge" style="background:<?= ($editEvent['status'] ?? 'Upcoming') === 'Upcoming' ? '#DCFCE7; color:#15803D' : '#F1F5F9; color:#64748B' ?>; font-size:11px;">
        <?= ucfirst($editEvent['status'] ?? 'Upcoming') ?>
      </span>
    </div>

    <form action="<?= BASE_URL ?>admin/events" method=POST" id="eventForm">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editEvent ? 'update' : 'create' ?>">
      <?php if ($editEvent): ?>
        <input type="hidden" name="id" value="<?= $editEvent['id'] ?>">
      <?php endif; ?>

      <!-- Row 1: Dual Language Titles -->
      <div class="admin-form-grid-2" style="display:grid; grid-template-columns: 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Judul Kegiatan (English) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="title_en" required value="<?= e($editEvent['title_en'] ?? '') ?>" placeholder="e.g. INI Annual Scientific Meeting 2025" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Judul Kegiatan (Bahasa Indonesia) <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="title_id" required value="<?= e($editEvent['title_id'] ?? '') ?>" placeholder="e.g. Pertemuan Ilmiah Tahunan INI 2025" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 2: Category, Mode, Status -->
      <div class="admin-form-grid-3" style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Kategori Acara <span style="color:#EF4444;">*</span>
          </label>
          <select name="category" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; box-sizing:border-box;">
            <option value="Conference" <?= ($editEvent['category'] ?? '') === 'Conference' ? 'selected' : '' ?>>Conference (Konferensi Tahunan)</option>
            <option value="Workshop" <?= ($editEvent['category'] ?? '') === 'Workshop' ? 'selected' : '' ?>>Workshop (Lokakarya Praktis CME)</option>
            <option value="Symposium" <?= ($editEvent['category'] ?? '') === 'Symposium' ? 'selected' : '' ?>>Symposium (Simposium Ilmiah)</option>
            <option value="Webinar" <?= ($editEvent['category'] ?? '') === 'Webinar' ? 'selected' : '' ?>>Webinar (Sesi Daring)</option>
            <option value="Forum" <?= ($editEvent['category'] ?? '') === 'Forum' ? 'selected' : '' ?>>Forum Publik / Komunitas</option>
            <option value="Education" <?= ($editEvent['category'] ?? '') === 'Education' ? 'selected' : '' ?>>Education & Training</option>
          </select>
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Mode Pelaksanaan <span style="color:#EF4444;">*</span>
          </label>
          <select name="mode" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; box-sizing:border-box;">
            <option value="Hybrid" <?= ($editEvent['mode'] ?? '') === 'Hybrid' ? 'selected' : '' ?>>Hybrid (Online & Onsite)</option>
            <option value="Onsite" <?= ($editEvent['mode'] ?? '') === 'Onsite' ? 'selected' : '' ?>>Onsite (Tatap Muka)</option>
            <option value="Online" <?= ($editEvent['mode'] ?? '') === 'Online' ? 'selected' : '' ?>>Online (Zoom / Webinar Portal)</option>
          </select>
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Status Acara <span style="color:#EF4444;">*</span>
          </label>
          <select name="status" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; box-sizing:border-box;">
            <option value="Upcoming" <?= ($editEvent['status'] ?? '') === 'Upcoming' ? 'selected' : '' ?>>Upcoming (Akan Datang)</option>
            <option value="Past" <?= ($editEvent['status'] ?? '') === 'Past' ? 'selected' : '' ?>>Past (Telah Terlaksana)</option>
            <option value="Cancelled" <?= ($editEvent['status'] ?? '') === 'Cancelled' ? 'selected' : '' ?>>Cancelled (Dibatalkan)</option>
          </select>
        </div>
      </div>

      <!-- Row 3: Event Date, Time, Location -->
      <div class="admin-form-grid-3" style="display:grid; grid-template-columns: 1fr 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Tanggal Pelaksanaan <span style="color:#EF4444;">*</span>
          </label>
          <input type="date" name="event_date" required value="<?= e($editEvent['event_date'] ?? date('Y-m-d', strtotime('+1 month'))) ?>" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Waktu / Jam Sesi
          </label>
          <input type="text" name="event_time" value="<?= e($editEvent['event_time'] ?? '08:30 - 16:30 WIB') ?>" placeholder="e.g. 08:30 - 16:30 WIB" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Kota / Lokasi <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="location" required value="<?= e($editEvent['location'] ?? 'Jakarta, Indonesia') ?>" placeholder="e.g. Jakarta, Indonesia" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 4: Venue & Keynote Speakers -->
      <div class="admin-form-grid-2" style="display:grid; grid-template-columns: 1.1fr 0.9fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Gedung / Tempat (Venue)
          </label>
          <input type="text" name="venue" value="<?= e($editEvent['venue'] ?? '') ?>" placeholder="e.g. Auditorium IMERI FKUI / Hotel Grand Mercure" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Narasumber / Keynote Speakers
          </label>
          <input type="text" name="speakers" value="<?= e($editEvent['speakers'] ?? '') ?>" placeholder="e.g. Prof. Arifin Nugroho, Dr. Sari Wulandari, Ph.D" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 5: Registration Fees -->
      <div class="admin-form-grid-2" style="display:grid; grid-template-columns: 1fr 1fr; gap:18px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Biaya Registrasi Anggota INI (Rp)
          </label>
          <input type="number" name="fee_member" value="<?= e($editEvent['fee_member'] ?? '0') ?>" placeholder="0 untuk Gratis" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Biaya Registrasi Non-Anggota (Rp)
          </label>
          <input type="number" name="fee_regular" value="<?= e($editEvent['fee_regular'] ?? '0') ?>" placeholder="e.g. 500000" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>
      </div>

      <!-- Row 6: Descriptions with WYSIWYG -->
      <div style="margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:8px;">
          <label style="font-size:12px; font-weight:700; color:#1E293B; margin:0;">
            Deskripsi & Agenda Ilmiah (English) <span style="font-weight:normal; color:#64748B;">[WYSIWYG Rich Editor]</span>
          </label>
          <span style="font-size:11.5px; color:#0B57D0; font-weight:600;">
            <i class="bi bi-magic"></i> Sisipkan Gambar, Video YouTube, Tabel & Link
          </span>
        </div>
        <textarea name="description_en" class="wysiwyg-editor" rows="6" placeholder="Overview of the scientific event, objectives, and schedule in English..."><?= e($editEvent['description_en'] ?? '') ?></textarea>
      </div>

      <div style="margin-bottom:20px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:8px;">
          <label style="font-size:12px; font-weight:700; color:#1E293B; margin:0;">
            Deskripsi & Agenda Ilmiah (Bahasa Indonesia) <span style="font-weight:normal; color:#64748B;">[WYSIWYG Rich Editor]</span>
          </label>
          <span style="font-size:11.5px; color:#0B57D0; font-weight:600;">
            <i class="bi bi-magic"></i> Sisipkan Gambar, Video YouTube, Tabel & Link
          </span>
        </div>
        <textarea name="description_id" class="wysiwyg-editor" rows="6" placeholder="Ringkasan kegiatan ilmiah, topik bahasan, SKP IDI, dan panduan partisipasi dalam Bahasa Indonesia..."><?= e($editEvent['description_id'] ?? '') ?></textarea>
      </div>

      <!-- Featured Event Checkbox Card -->
      <div style="padding:14px 18px; border-radius:8px; border:1px solid #E2E8F0; background:#F8FAFC; margin-bottom:24px; display:flex; align-items:center; gap:12px;">
        <input type="checkbox" id="featuredCheckbox" name="is_featured" value="1" <?= !empty($editEvent['is_featured']) ? 'checked' : '' ?> style="width:18px; height:18px; cursor:pointer; accent-color:#0B57D0;">
        <label for="featuredCheckbox" style="cursor:pointer; user-select:none; margin:0;">
          <div style="font-weight:700; color:#0B3A82; font-size:13px;">
            <i class="bi bi-star-fill" style="color:#D97706; margin-right:4px;"></i> Tampilkan sebagai Event Utama (Featured Hero Banner)
          </div>
          <div style="font-size:11.5px; color:#64748B;">
            Acara ini akan diprioritaskan tampil pada banner sorotan teratas di halaman depan dan kalender kegiatan utama.
          </div>
        </label>
      </div>

      <!-- Action Buttons -->
      <div style="display:flex; align-items:center; gap:12px; padding-top:16px; border-top:1px solid #E2E8F0;">
        <button type="submit" class="admin-btn admin-btn-primary" style="padding:10px 24px;">
          <i class="bi bi-check2-circle"></i> <?= $editEvent ? 'Simpan Perubahan Kegiatan' : 'Publikasikan Kegiatan Baru' ?>
        </button>
        <a href="<?= BASE_URL ?>admin/events" class=admin-btn admin-btn-secondary" style="padding:10px 20px;">
          Batal
        </a>
      </div>
    </form>
  </div>

<?php else: ?>
  <!-- =========================================================================
       LIST OF EVENTS (Clean, Responsive Grid, High-Density Table with Filters)
       ========================================================================= -->

  <!-- 1. Quick Stats Strip -->
  <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap:16px; margin-bottom:24px;">
    <!-- Stat 1 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#EFF6FF; color:#0B57D0; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-calendar-event-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Kegiatan</div>
        <div style="font-size:22px; font-weight:800; color:#0B3A82; line-height:1.2;"><?= $totalEvents ?></div>
        <div style="font-size:11px; color:#94A3B8;">Agenda Terdaftar</div>
      </div>
    </div>

    <!-- Stat 2 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#ECFDF5; color:#10B981; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-calendar2-check-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Akan Datang</div>
        <div style="font-size:22px; font-weight:800; color:#10B981; line-height:1.2;"><?= $upcomingCount ?></div>
        <div style="font-size:11px; color:#94A3B8;">Upcoming Sessions</div>
      </div>
    </div>

    <!-- Stat 3 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#F5F3FF; color:#7E22CE; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-award-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Simposium & CME</div>
        <div style="font-size:22px; font-weight:800; color:#7E22CE; line-height:1.2;"><?= $workshopCount ?></div>
        <div style="font-size:11px; color:#94A3B8;">Workshop & Konferensi</div>
      </div>
    </div>

    <!-- Stat 4 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-star-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Event Unggulan</div>
        <div style="font-size:22px; font-weight:800; color:#D97706; line-height:1.2;"><?= $featuredCount ?></div>
        <div style="font-size:11px; color:#94A3B8;">Featured Hero</div>
      </div>
    </div>
  </div>

  <!-- 2. Search & Filter Bar Card -->
  <div class="admin-card" style="padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:240px; max-width:380px;">
      <div style="position:relative; width:100%;">
        <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
        <input type="text" id="eventSearchInput" placeholder="Cari nama acara, lokasi, narasumber..." onkeyup="filterEventsTable()" style="width:100%; padding:9px 12px 9px 36px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
      </div>
    </div>
    
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <select id="eventCategorySelect" onchange="filterEventsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">Semua Kategori</option>
        <option value="Conference">Conference</option>
        <option value="Workshop">Workshop</option>
        <option value="Symposium">Symposium</option>
        <option value="Webinar">Webinar</option>
        <option value="Forum">Forum</option>
        <option value="Education">Education</option>
      </select>

      <select id="eventModeSelect" onchange="filterEventsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">Semua Mode</option>
        <option value="Hybrid">Hybrid</option>
        <option value="Onsite">Onsite</option>
        <option value="Online">Online</option>
      </select>

      <select id="eventStatusSelect" onchange="filterEventsTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">Semua Status</option>
        <option value="Upcoming">Upcoming</option>
        <option value="Past">Past</option>
        <option value="Cancelled">Cancelled</option>
      </select>
    </div>
  </div>

  <!-- 3. Responsive Data Table -->
  <div class="admin-card" style="padding:0; overflow:hidden;">
    <div style="overflow-x:auto; width:100%;">
      <table class="admin-table" id="eventsDataTable" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="width:120px;">Tanggal & Waktu</th>
            <th>Judul Kegiatan & Narasumber</th>
            <th style="width:180px;">Kategori & Mode</th>
            <th style="width:180px;">Lokasi & Biaya</th>
            <th style="width:120px;">Status</th>
            <th style="width:150px; text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($events)): ?>
            <tr>
              <td colspan="6" style="padding:48px 20px; text-align:center; color:#64748B;">
                <i class="bi bi-calendar-x" style="font-size:32px; display:block; margin-bottom:8px; color:#94A3B8;"></i>
                <div style="font-weight:600; font-size:14px; margin-bottom:4px;">Belum ada kegiatan ilmiah terdaftar.</div>
                <div style="font-size:12px; margin-bottom:14px;">Mulai dengan menjadwalkan agenda simposium atau workshop baru.</div>
                <a href="<?= BASE_URL ?>admin/events?action=new" class="admin-btn admin-btn-primary admin-btn-sm">
                  <i class="bi bi-plus-lg"></i> Tambah Kegiatan Pertama
                </a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($events as $ev): 
              $evTime = strtotime($ev['event_date'] ?? 'now');
              $status = $ev['status'] ?? 'Upcoming';
              $isUpcoming = ($status === 'Upcoming');
              $isPast = ($status === 'Past');
              $category = $ev['category'] ?? 'Conference';
              $mode = $ev['mode'] ?? 'Hybrid';

              $catBadgeBg = '#EFF6FF';
              $catBadgeColor = '#1D4ED8';
              if (stripos($category, 'Workshop') !== false) { $catBadgeBg = '#F3E8FF'; $catBadgeColor = '#7E22CE'; }
              elseif (stripos($category, 'Symposium') !== false) { $catBadgeBg = '#ECFDF5'; $catBadgeColor = '#047857'; }
              elseif (stripos($category, 'Webinar') !== false) { $catBadgeBg = '#FFFBEB'; $catBadgeColor = '#B45309'; }

              $statusBg = $isUpcoming ? '#DCFCE7' : ($isPast ? '#F1F5F9' : '#FEE2E2');
              $statusColor = $isUpcoming ? '#15803D' : ($isPast ? '#64748B' : '#B91C1C');
            ?>
              <tr class="event-row" data-category="<?= e($category) ?>" data-mode="<?= e($mode) ?>" data-status="<?= e($status) ?>">
                <td>
                  <div style="font-weight:700; color:#0B3A82; font-size:13px; line-height:1.2;">
                    <?= date('d M Y', $evTime) ?>
                  </div>
                  <div style="color:#64748B; font-size:11px; margin-top:2px;">
                    <i class="bi bi-clock me-1"></i><?= e($ev['event_time'] ?: '09:00 WIB') ?>
                  </div>
                </td>

                <td>
                  <div style="font-weight:700; color:#0B3A82; font-size:13.5px; line-height:1.3;">
                    <?= e($ev['title_en']) ?>
                    <?php if (!empty($ev['is_featured'])): ?>
                      <span class="badge" style="background:#FEF3C7; color:#B45309; border:1px solid #FDE68A; font-size:9.5px; padding:2px 6px; margin-left:4px;">
                        ★ FEATURED
                      </span>
                    <?php endif; ?>
                  </div>
                  <div style="color:#64748B; font-size:11.5px; margin-top:2px;">
                    <?= e($ev['title_id']) ?>
                  </div>
                  <?php if (!empty($ev['speakers'])): ?>
                    <div style="color:#475569; font-size:11px; margin-top:3px; display:flex; align-items:center; gap:4px;">
                      <i class="bi bi-person-badge text-primary"></i> <span style="font-weight:600;"><?= e($ev['speakers']) ?></span>
                    </div>
                  <?php endif; ?>
                </td>

                <td>
                  <div style="display:flex; flex-direction:column; gap:4px; align-items:flex-start;">
                    <span class="badge" style="background:<?= $catBadgeBg ?>; color:<?= $catBadgeColor ?>; font-size:10.5px; padding:3px 7px;">
                      <?= e($category) ?>
                    </span>
                    <span class="badge" style="background:#F1F5F9; color:#475569; font-size:10px; padding:2px 6px;">
                      <i class="bi bi-broadcast me-1"></i><?= e($mode) ?>
                    </span>
                  </div>
                </td>

                <td>
                  <div style="color:#1E293B; font-size:12.5px; font-weight:600;">
                    <i class="bi bi-geo-alt-fill text-danger me-1"></i><?= e($ev['location'] ?: 'Indonesia') ?>
                  </div>
                  <?php if (!empty($ev['venue'])): ?>
                    <div style="color:#64748B; font-size:11px; white-space:nowrap; overflow:hidden; text-overflow:ellipsis; max-width:180px;">
                      <?= e($ev['venue']) ?>
                    </div>
                  <?php endif; ?>
                  <div style="color:#059669; font-size:11px; font-weight:700; margin-top:2px;">
                    <?= (!empty($ev['fee_member']) && (float)$ev['fee_member'] > 0) ? 'Rp ' . number_format((float)$ev['fee_member'], 0, ',', '.') : 'Gratis Anggota' ?>
                  </div>
                </td>

                <td>
                  <span class="badge" style="background:<?= $statusBg ?>; color:<?= $statusColor ?>; font-size:11px; padding:4px 8px;">
                    <?= e($status) ?>
                  </span>
                </td>

                <td style="text-align:center;">
                  <div style="display:inline-flex; align-items:center; gap:6px;">
                    <a href="<?= BASE_URL ?>admin/events?edit=<?= $ev['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm" title="Edit Kegiatan">
                      <i class="bi bi-pencil-square"></i> Edit
                    </a>
                    
                    <form action="<?= BASE_URL ?>admin/events" method=POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus agenda: <?= htmlspecialchars(addslashes($ev['title_en']), ENT_QUOTES) ?>?');" style="display:inline-block; margin:0;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $ev['id'] ?>">
                      <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" title="Hapus Kegiatan">
                        <i class="bi bi-trash3"></i> Hapus
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Table Footer Meta -->
    <div style="padding:12px 18px; background:#F8FAFC; border-top:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; font-size:12px; color:#64748B;">
      <div>
        Menampilkan <strong id="visibleEventCount" style="color:#1E293B;"><?= count($events) ?></strong> dari <strong style="color:#1E293B;"><?= count($events) ?></strong> kegiatan
      </div>
      <div>
        <span>Sinkron otomatis ke <a href="<?= BASE_URL ?>events" target="_blank" style="text-decoration:none; font-weight:700; color:#0B57D0;">Front-End Events &rarr;</a></span>
      </div>
    </div>
  </div>

  <script>
  function filterEventsTable() {
    var searchVal = (document.getElementById('eventSearchInput')?.value || '').toLowerCase();
    var catVal = (document.getElementById('eventCategorySelect')?.value || '').toLowerCase();
    var modeVal = (document.getElementById('eventModeSelect')?.value || '').toLowerCase();
    var statusVal = (document.getElementById('eventStatusSelect')?.value || '').toLowerCase();

    var rows = document.querySelectorAll('.event-row');
    var visibleCount = 0;

    rows.forEach(function(row) {
      var text = row.innerText.toLowerCase();
      var rowCat = (row.getAttribute('data-category') || '').toLowerCase();
      var rowMode = (row.getAttribute('data-mode') || '').toLowerCase();
      var rowStatus = (row.getAttribute('data-status') || '').toLowerCase();

      var matchSearch = !searchVal || text.indexOf(searchVal) !== -1;
      var matchCat = !catVal || rowCat.indexOf(catVal) !== -1;
      var matchMode = !modeVal || rowMode.indexOf(modeVal) !== -1;
      var matchStatus = !statusVal || rowStatus.indexOf(statusVal) !== -1;

      if (matchSearch && matchCat && matchMode && matchStatus) {
        row.style.display = '';
        visibleCount++;
      } else {
        row.style.display = 'none';
      }
    });

    var countEl = document.getElementById('visibleEventCount');
    if (countEl) {
      countEl.innerText = visibleCount;
    }
  }
  </script>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
