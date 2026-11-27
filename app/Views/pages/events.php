<?php
/**
 * View: Events Page (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var array $events
 * @var string $categoryFilter
 * @var string $modeFilter
 * @var string $searchQuery
 * @var string $tab
 * @var string $pageTitle
 * @var bool $isId
 */
$isId = ($current_lang ?? 'en') === 'id';

$featuredEvent = null;
$gridEvents = [];

foreach ($events as $ev) {
    if (!empty($ev['is_featured']) && !$featuredEvent) {
        $featuredEvent = $ev;
    }
}
if (!$featuredEvent && !empty($events)) {
    $featuredEvent = $events[0];
}
foreach ($events as $ev) {
    if ($featuredEvent && (int)$ev['id'] === (int)$featuredEvent['id']) {
        continue;
    }
    $gridEvents[] = $ev;
}

$fallbackThumbs = ['assets/images/program_fellowship.jpg', 'assets/images/program_microscope.jpg', 'assets/images/news_hero_banner.png'];
?>
<div class="home-arch ini-subpage">

  <!-- 1. Atmospheric Subpage Hero -->
  <section class="ini-te-subhero">
    <div class="ini-te-hero-media" aria-hidden="true">
      <div class="ini-te-hero-slide is-active">
        <img src="<?= BASE_URL ?>assets/images/program_microscope.jpg" alt="">
      </div>
    </div>
    <div class="ini-te-hero-scrim" aria-hidden="true"></div>

    <div class="ini-te-wrap">
      <div class="ini-te-breadcrumbs">
        <a href="<?= BASE_URL ?>"><?= $isId ? 'Beranda' : 'Home' ?></a>
        <span>/</span>
        <span><?= $isId ? 'Kegiatan &amp; Pertemuan Ilmiah' : 'Events &amp; Meetings' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines">
        <?= $isId ? 'Kegiatan &amp; <span class="ini-te-accent">Pertemuan Ilmiah</span>' : 'Scientific <span class="ini-te-accent">Events</span> &amp; Meetings' ?>
      </h1>
      <p class="ini-te-bordered-copy">
        <?= $isId
          ? 'Ikuti simposium nasional ber-SKP Kemenkes &amp; IDI, lokakarya neuroteknologi praktis, dan forum kolaborasi ilmu saraf Indonesia.'
          : 'Join accredited clinical symposiums, hands-on neurotechnology workshops, and multidisciplinary conferences across Indonesia.' ?>
      </p>
    </div>
  </section>

  <!-- 2. Search & Filter Strip + Featured + Grid -->
  <section class="ini-te-section pt-4">
    <div class="ini-te-wrap">

      <!-- Glassmorphic Search & Filter Bar (Fixed valid quotes!) -->
      <form action="<?= BASE_URL ?>events" method="GET" class="ini-te-filter-bar" data-ini-reveal>
        <input type="hidden" name="tab" value="<?= e($tab ?? 'upcoming') ?>">
        <div class="row g-2 align-items-center">
          <div class="col-12 col-lg-5">
            <input type="text" name="q" value="<?= e($searchQuery ?? '') ?>" class="ini-te-input" placeholder="<?= $isId ? 'Cari acara berdasarkan judul, topik, atau lokasi...' : 'Search events by title, keyword, or location...' ?>">
          </div>
          <div class="col-12 col-sm-6 col-lg-3">
            <select name="category" class="ini-select-arch">
              <option value=""><?= $isId ? 'Semua Kategori' : 'All Categories' ?></option>
              <option value="Conference" <?= ($categoryFilter ?? '') === 'Conference' ? 'selected' : '' ?>>Conference</option>
              <option value="Webinar" <?= ($categoryFilter ?? '') === 'Webinar' ? 'selected' : '' ?>>Webinar</option>
              <option value="Workshop" <?= ($categoryFilter ?? '') === 'Workshop' ? 'selected' : '' ?>>Workshop</option>
              <option value="Symposium" <?= ($categoryFilter ?? '') === 'Symposium' ? 'selected' : '' ?>>Symposium</option>
              <option value="Education" <?= ($categoryFilter ?? '') === 'Education' ? 'selected' : '' ?>>Education &amp; Training</option>
              <option value="Community" <?= ($categoryFilter ?? '') === 'Community' ? 'selected' : '' ?>>Community Event</option>
            </select>
          </div>
          <div class="col-12 col-sm-6 col-lg-2">
            <select name="mode" class="ini-select-arch">
              <option value=""><?= $isId ? 'Semua Mode' : 'All Modes' ?></option>
              <option value="Hybrid" <?= ($modeFilter ?? '') === 'Hybrid' ? 'selected' : '' ?>>Hybrid</option>
              <option value="Onsite" <?= ($modeFilter ?? '') === 'Onsite' ? 'selected' : '' ?>>Onsite</option>
              <option value="Online" <?= ($modeFilter ?? '') === 'Online' ? 'selected' : '' ?>>Online</option>
            </select>
          </div>
          <div class="col-12 col-lg-2 d-flex gap-2">
            <button type="submit" class="ini-te-btn ini-te-btn-primary w-100 py-2">
              <span><?= $isId ? 'Cari' : 'Filter' ?></span>
            </button>
            <?php if (!empty($searchQuery) || !empty($categoryFilter) || !empty($modeFilter)): ?>
              <a href="<?= BASE_URL ?>events?tab=<?= e($tab ?? 'upcoming') ?>" class="ini-te-btn ini-te-btn-ghost py-2 px-3">Reset</a>
            <?php endif; ?>
          </div>
        </div>
      </form>

      <!-- Featured Event Glass Card -->
      <?php if ($featuredEvent):
        $fTitle = $isId ? (!empty($featuredEvent['title_id']) ? $featuredEvent['title_id'] : $featuredEvent['title_en']) : $featuredEvent['title_en'];
        $fDesc  = $isId ? (!empty($featuredEvent['description_id']) ? $featuredEvent['description_id'] : ($featuredEvent['description_en'] ?? '')) : ($featuredEvent['description_en'] ?? ($featuredEvent['description_id'] ?? ''));
        $fTime  = strtotime($featuredEvent['event_date'] ?? date('Y-m-d'));
      ?>
      <div class="ini-te-panel-glass mb-5" data-ini-reveal>
        <div class="row g-4 align-items-center">
          <div class="col-12 col-lg-7">
            <div class="ini-te-stack-card" style="aspect-ratio: 16 / 9;">
              <img src="<?= BASE_URL ?>assets/images/program_fellowship.jpg" alt="<?= e($fTitle) ?>">
              <div class="ini-te-stack-caption">
                <div>
                  <span class="ini-te-outline-badge mb-1"><?= $isId ? 'ACARA UNGGULAN' : 'FEATURED EVENT' ?> &middot; <?= date('d M Y', $fTime) ?></span>
                  <div class="ini-te-stack-label"><?= e($featuredEvent['location'] ?? 'Indonesia') ?> &bull; <?= e($featuredEvent['mode'] ?? 'Hybrid') ?></div>
                </div>
              </div>
            </div>
          </div>
          <div class="col-12 col-lg-5">
            <span class="ini-te-kicker">INDONESIA NEUROSCIENCE INSTITUTE</span>
            <h2 class="h3 fw-bold text-white mb-3"><?= e($fTitle) ?></h2>
            <p class="ini-te-bordered-copy mb-4"><?= e($fDesc) ?></p>
            <button type="button"
              onclick="openEventModal(<?= (int)$featuredEvent['id'] ?>, <?= htmlspecialchars(json_encode($fTitle), ENT_QUOTES) ?>, '<?= date('d F Y', $fTime) ?>', <?= htmlspecialchars(json_encode($featuredEvent['location'] ?? 'Indonesia'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featuredEvent['category'] ?? 'Event'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($featuredEvent['mode'] ?? 'Hybrid'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($fDesc), ENT_QUOTES) ?>)"
              class="ini-te-btn ini-te-btn-primary w-100">
              <span><?= $isId ? 'Lihat Detail &amp; Daftar' : 'View Details &amp; Register' ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </button>
          </div>
        </div>
      </div>
      <?php endif; ?>

      <!-- Tabs + 2-Column Content & Sidebar -->
      <div class="row g-4">
        <div class="col-12 col-lg-8">
          <div class="d-flex align-items-center justify-content-between mb-4 pb-2 border-bottom border-white border-opacity-10 flex-wrap gap-2">
            <div class="d-flex align-items-center gap-3">
              <a href="<?= BASE_URL ?>events?tab=upcoming" class="ini-te-filter-btn <?= ($tab ?? '') !== 'past' ? 'is-active' : '' ?>">
                <?= $isId ? 'Mendatang (' . count($events) . ')' : 'Upcoming (' . count($events) . ')' ?>
              </a>
              <a href="<?= BASE_URL ?>events?tab=past" class="ini-te-filter-btn <?= ($tab ?? '') === 'past' ? 'is-active' : '' ?>">
                <?= $isId ? 'Acara Lalu' : 'Past Events' ?>
              </a>
            </div>
            <span class="small" style="color:var(--ini-text-muted-light);"><?= $isId ? 'Urut: Terdekat &rarr;' : 'Sorted by soonest &rarr;' ?></span>
          </div>

          <?php if (empty($gridEvents) && !$featuredEvent): ?>
          <div class="ini-te-panel text-center py-5">
            <h4 class="text-white fw-bold mb-2"><?= $isId ? 'Tidak Ada Kegiatan Ditemukan' : 'No Events Found' ?></h4>
            <p class="ini-te-subcopy small mb-3"><?= $isId ? 'Ubah kata kunci pencarian atau kategori filter Anda.' : 'Try adjusting your search keywords or filter category.' ?></p>
            <a href="<?= BASE_URL ?>events" class="ini-te-btn ini-te-btn-primary"><?= $isId ? 'Lihat Semua Acara' : 'View All Events' ?></a>
          </div>
          <?php else: ?>
          <div class="ini-te-grid-2" data-ini-stagger>
            <?php
            $displayList = !empty($gridEvents) ? $gridEvents : ($featuredEvent ? [$featuredEvent] : []);
            foreach ($displayList as $eIdx => $evItem):
              $evTitle = $isId ? (!empty($evItem['title_id']) ? $evItem['title_id'] : $evItem['title_en']) : $evItem['title_en'];
              $evDesc  = $isId ? (!empty($evItem['description_id']) ? $evItem['description_id'] : ($evItem['description_en'] ?? '')) : ($evItem['description_en'] ?? ($evItem['description_id'] ?? ''));
              $evTime  = strtotime($evItem['event_date'] ?? date('Y-m-d'));
              $rawThumb = $evItem['image'] ?? '';
              $rawLower = strtolower($rawThumb);
              $isBlockedThumb = str_contains($rawLower, 'neural-network-bg')
                || str_contains($rawLower, 'neuroscience-banner')
                || str_contains($rawLower, 'neuroscience-brain-hero')
                || str_contains($rawLower, 'bali_neuroscience_hero')
                || str_contains($rawLower, 'events_hero_banner')
                || str_contains($rawLower, 'science_hero_banner')
                || str_contains($rawLower, 'about_hero_banner')
                || str_ends_with($rawLower, '.svg');
              $useThumb = (!empty($rawThumb) && file_exists(ROOT_PATH . '/' . $rawThumb) && !$isBlockedThumb)
                ? $rawThumb
                : $fallbackThumbs[$eIdx % count($fallbackThumbs)];
            ?>
            <article class="ini-te-showcase-card" data-ini-stagger-item>
              <div class="ini-te-showcase-thumb">
                <img src="<?= BASE_URL . e($useThumb) ?>" alt="<?= e($evTitle) ?>" loading="lazy">
                <span class="ini-te-profile-tag"><?= date('d M Y', $evTime) ?></span>
              </div>
              <div class="ini-te-showcase-body">
                <div>
                  <div class="d-flex flex-wrap gap-2 mb-2">
                    <span class="ini-te-outline-badge"><?= strtoupper(e($evItem['category'] ?? 'EVENT')) ?></span>
                    <span class="ini-te-outline-badge" style="color:#FFFFFF; border-color:rgba(255,255,255,0.25);"><?= strtoupper(e($evItem['mode'] ?? 'HYBRID')) ?></span>
                  </div>
                  <h3 class="ini-te-showcase-title"><?= e($evTitle) ?></h3>
                  <div class="ini-te-showcase-meta mb-2">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i>
                    <span><?= e($evItem['location'] ?? 'Indonesia') ?></span>
                  </div>
                  <p class="small mb-0" style="color:var(--ini-text-muted-light); line-height:1.55;"><?= e($evDesc) ?></p>
                </div>
                <div class="ini-te-showcase-footer">
                  <button type="button"
                    onclick="openEventModal(<?= (int)$evItem['id'] ?>, <?= htmlspecialchars(json_encode($evTitle), ENT_QUOTES) ?>, '<?= date('d F Y', $evTime) ?>', <?= htmlspecialchars(json_encode($evItem['location'] ?? 'Indonesia'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($evItem['category'] ?? 'Event'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($evItem['mode'] ?? 'Hybrid'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($evDesc), ENT_QUOTES) ?>)"
                    class="ini-te-btn ini-te-btn-primary py-2 px-3" style="font-size:12.5px;">
                    <span><?= $isId ? 'Daftar' : 'Register Now' ?></span>
                  </button>
                  <button type="button"
                    onclick="openEventModal(<?= (int)$evItem['id'] ?>, <?= htmlspecialchars(json_encode($evTitle), ENT_QUOTES) ?>, '<?= date('d F Y', $evTime) ?>', <?= htmlspecialchars(json_encode($evItem['location'] ?? 'Indonesia'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($evItem['category'] ?? 'Event'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($evItem['mode'] ?? 'Hybrid'), ENT_QUOTES) ?>, <?= htmlspecialchars(json_encode($evDesc), ENT_QUOTES) ?>)"
                    class="btn btn-sm p-0 border-0 bg-transparent ini-te-link" style="font-size:12.5px;">
                    <span><?= $isId ? 'Detail' : 'Details' ?></span>
                    <span aria-hidden="true">&rarr;</span>
                  </button>
                </div>
              </div>
            </article>
            <?php endforeach; ?>
          </div>
          <?php endif; ?>
        </div>

        <aside class="col-12 col-lg-4 d-flex flex-column gap-4">
          <div class="ini-te-panel" data-ini-reveal>
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-calendar3" aria-hidden="true"></i></span>
            <h3 class="h6 fw-bold text-white mb-2"><?= $isId ? 'Kalender Ilmiah Terakreditasi' : 'Accredited Scientific Calendar' ?></h3>
            <p class="ini-te-subcopy small mb-3">
              <?= $isId
                ? 'Semua simposium dan lokakarya INI terakreditasi poin SKP IDI &amp; Kemenkes RI.'
                : 'INI symposiums and clinical workshops carry official IDI &amp; Ministry of Health CME credits.' ?>
            </p>
            <a href="<?= BASE_URL ?>membership" class="ini-te-btn ini-te-btn-ghost w-100 py-2">
              <span><?= $isId ? 'Manfaat Anggota' : 'Explore Benefits' ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </a>
          </div>

          <div class="ini-te-panel-glass" data-ini-reveal>
            <span class="ini-te-feature-badge mb-3"><i class="bi bi-megaphone" aria-hidden="true"></i></span>
            <h3 class="h6 fw-bold text-white mb-2"><?= $isId ? 'Ajukan Kolaborasi Acara' : 'Propose an Event' ?></h3>
            <p class="ini-te-subcopy small mb-3">
              <?= $isId
                ? 'Institusi Anda berminat menjadi tuan rumah simposium atau workshop neurosains bersama INI?'
                : 'Interested in co-hosting a neuroscience workshop, seminar, or joint symposium with INI?' ?>
            </p>
            <a href="<?= BASE_URL ?>contact?topic=event-collab" class="ini-te-btn ini-te-btn-primary w-100 py-2">
              <span><?= $isId ? 'Hubungi Sekretariat' : 'Contact Secretariat' ?></span>
              <span class="ini-arrow" aria-hidden="true">&rarr;</span>
            </a>
          </div>
        </aside>
      </div>
    </div>
  </section>

</div>

<!-- Event Registration Interactive Modal (Fixed method="POST" attribute!) -->
<div id="eventModal" class="ini-te-modal-backdrop" style="display:none;" role="dialog" aria-modal="true" aria-labelledby="modalEventTitle">
  <div class="ini-te-modal-dialog p-4 p-md-5 position-relative">
    <button type="button" onclick="closeEventModal()" class="ini-vision-close" aria-label="<?= $isId ? 'Tutup' : 'Close' ?>">&times;</button>

    <div class="d-flex gap-3 align-items-start mb-3">
      <div style="width:54px; height:54px; border-radius:10px; background:#EAF3FF; border:1px solid #BFDBFE; display:flex; align-items:center; justify-content:center; flex-shrink:0; font-size:22px; color:#1565C0;">
        <i class="bi bi-calendar-check" aria-hidden="true"></i>
      </div>
      <div>
        <span id="modalEventBadge" class="badge bg-primary text-white mb-1" style="font-size:10px;">EVENT</span>
        <h3 id="modalEventTitle" class="h5 fw-bold mb-1" style="color:#082B5A;">Event Title</h3>
        <p id="modalEventMeta" class="text-secondary small mb-0 fw-semibold">Date &bull; Location</p>
      </div>
    </div>

    <hr class="border-secondary-subtle my-3">
    <h4 class="h6 fw-bold mb-2" style="color:#082B5A;"><?= $isId ? 'Ringkasan Kegiatan' : 'Event Overview' ?></h4>
    <p id="modalEventDesc" class="text-secondary small mb-4" style="line-height:1.65;"></p>

    <form action="<?= BASE_URL ?>events" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="register_event">
      <input type="hidden" name="event_id" id="modalEventIdInput" value="1">
      <input type="hidden" name="event_title" id="modalEventTitleInput" value="">
      <input type="hidden" name="event_date" id="modalEventDateInput" value="">
      <input type="hidden" name="event_location" id="modalEventLocInput" value="">
      <input type="hidden" name="event_mode" id="modalEventModeInput" value="">

      <div class="d-flex justify-content-end gap-2">
        <button type="button" onclick="closeEventModal()" class="btn btn-outline-secondary btn-sm px-3 fw-semibold">
          <?= $isId ? 'Tutup' : 'Close' ?>
        </button>
        <button type="submit" class="btn btn-primary btn-sm px-4 fw-bold" style="background:#1565C0; border-color:#1565C0;">
          <?= $isId ? 'Konfirmasi Pendaftaran' : 'Confirm Registration' ?>
        </button>
      </div>
    </form>
  </div>
</div>

<script>
function openEventModal(id, title, date, location, category, mode, desc) {
  document.getElementById('modalEventIdInput').value = id;
  document.getElementById('modalEventTitleInput').value = title;
  document.getElementById('modalEventDateInput').value = date;
  document.getElementById('modalEventLocInput').value = location;
  document.getElementById('modalEventModeInput').value = mode;
  document.getElementById('modalEventTitle').innerText = title;
  document.getElementById('modalEventBadge').innerText = category + ' • ' + mode;
  document.getElementById('modalEventMeta').innerText = date + ' • ' + location;
  document.getElementById('modalEventDesc').innerText = desc;
  document.getElementById('eventModal').style.display = 'flex';
}
function closeEventModal() {
  document.getElementById('eventModal').style.display = 'none';
}
window.addEventListener('click', function(e) {
  var modal = document.getElementById('eventModal');
  if (e.target === modal) closeEventModal();
});
</script>
