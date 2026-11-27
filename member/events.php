<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login");
    exit;
}

$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);

$myEvents = [];

if ($pdo && isset($_SESSION['user']['id'])) {
    try {
        $stmt = $pdo->prepare("
            SELECT er.*, e.title_en, e.title_id, e.event_date, e.location, e.mode, e.venue 
            FROM event_registrations er
            JOIN members m ON er.member_id = m.id
            JOIN events e ON er.event_id = e.id
            WHERE m.user_id = ?
            ORDER BY e.event_date DESC
        ");
        $stmt->execute([$_SESSION['user']['id']]);
        $dbEvents = $stmt->fetchAll();
        foreach ($dbEvents as $dbe) {
            $eId = (int)$dbe['event_id'];
            $myEvents[$eId] = [
                'id' => $eId,
                'title' => (($current_lang ?? 'en') === 'id' && !empty($dbe['title_id'])) ? $dbe['title_id'] : $dbe['title_en'],
                'date' => $dbe['event_date'],
                'location' => $dbe['location'] ?? 'Indonesia',
                'mode' => $dbe['mode'] ?? 'Hybrid',
                'status' => $dbe['status'] ?? 'Registered',
                'payment_status' => $dbe['payment_status'] ?? 'Paid',
                'registered_at' => $dbe['registration_date']
            ];
        }
    } catch (\Throwable $e) {}
}

// Fallback to active upcoming events from database so member sees real events
if (empty($myEvents)) {
    if (!empty($_SESSION['my_events'])) {
        $myEvents = $_SESSION['my_events'];
    } elseif ($pdo) {
        try {
            $stmtUpcoming = $pdo->query("SELECT * FROM events WHERE status = 'Upcoming' ORDER BY event_date ASC LIMIT 3");
            $upcomingEvts = $stmtUpcoming->fetchAll();
            foreach ($upcomingEvts as $ue) {
                $eId = (int)$ue['id'];
                $myEvents[$eId] = [
                    'id' => $eId,
                    'title' => (($current_lang ?? 'en') === 'id' && !empty($ue['title_id'])) ? $ue['title_id'] : $ue['title_en'],
                    'date' => $ue['event_date'],
                    'location' => $ue['location'] ?? 'Indonesia',
                    'mode' => $ue['mode'] ?? 'Hybrid',
                    'status' => 'Tersedia untuk Anggota',
                    'payment_status' => 'Member Access',
                    'registered_at' => date('Y-m-d')
                ];
            }
        } catch (\Throwable $e) {}
    }
}

$pageTitle = "My Events - Member Portal";
$activeTab = 'events.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="member-layout">
  <!-- Shared Responsive Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <main class="member-main">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
      <div>
        <h2 class="h4 fw-bold text-navy mb-1">
          <i class="bi bi-calendar2-check text-primary me-2"></i>My Registered Events
        </h2>
        <p class="text-muted small mb-0">Daftar simposium, konferensi ilmiah, dan lokakarya neurosains yang Anda ikuti.</p>
      </div>
      <a href="<?= BASE_URL ?>events" class=btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm">
        <i class="bi bi-search me-1"></i> Jelajahi Agenda Simposium &rarr;
      </a>
    </div>

    <?php if ($flashSuccess): ?>
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div><?= e($flashSuccess) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <div class="d-flex flex-column gap-3">
      <?php if (!empty($myEvents)): ?>
        <?php foreach ($myEvents as $eItem): 
          $dTime = strtotime($eItem['date']);
          $dDay = date('d', $dTime);
          $dMonth = strtoupper(date('M', $dTime));
          $dYear = date('Y', $dTime);
          $isAttended = strtolower($eItem['status']) === 'attended';
        ?>
          <div class="card border shadow-sm rounded-4 p-3 p-md-4 <?= $isAttended ? 'border-start border-4 border-primary' : 'border-start border-4 border-success' ?> bg-white">
            <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
              <div class="d-flex align-items-center gap-3">
                <div class="date-badge text-center <?= $isAttended ? 'bg-secondary' : 'bg-navy' ?> text-white rounded-3 p-2 shadow-sm" style="min-width: 54px;">
                  <span class="day d-block fw-bold fs-5 lh-1"><?= $dDay ?></span>
                  <span class="month d-block small text-uppercase" style="font-size: 10px;"><?= $dMonth ?></span>
                  <span class="year d-block text-white-50" style="font-size: 9px;"><?= $dYear ?></span>
                </div>
                <div>
                  <h4 class="h6 fw-bold text-navy mb-1"><?= e($eItem['title']) ?></h4>
                  <p class="text-muted small mb-0">
                    <i class="bi bi-geo-alt me-1"></i><?= e($eItem['location']) ?> &bull; 
                    <span class="badge bg-light text-secondary border"><?= e($eItem['mode'] ?? 'Hybrid') ?></span>
                  </p>
                </div>
              </div>
              <div class="d-flex align-items-center gap-2 flex-wrap">
                <span class="badge <?= $isAttended ? 'bg-secondary-subtle text-secondary border' : 'bg-success-subtle text-success border border-success-subtle' ?> px-3 py-2 rounded-pill fw-bold">
                  <i class="bi <?= $isAttended ? 'bi-check2-all' : 'bi-check2-circle' ?> me-1"></i><?= e($eItem['status']) ?>
                </span>
                <?php if ($isAttended): ?>
                  <a href="<?= BASE_URL ?>member/certificates" class=btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold">
                    <i class="bi bi-award me-1"></i> Sertifikat
                  </a>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <!-- Elegant Empty State -->
        <div class="card border shadow-sm rounded-4 p-5 text-center bg-white my-3">
          <div class="rounded-circle bg-primary-subtle text-primary mx-auto d-flex align-items-center justify-content-center mb-3 shadow-sm" style="width: 68px; height: 68px;">
            <i class="bi bi-calendar2-x fs-2"></i>
          </div>
          <h4 class="h5 fw-bold text-navy mb-2">Belum Ada Agenda Simposium Terdaftar</h4>
          <p class="text-muted small mb-4 mx-auto" style="max-width: 480px;">
            Anda belum terdaftar pada agenda ilmiah terkini. Dapatkan poin SKP IDI, presentasikan abstrak penelitian, dan diskusikan neurosains terkini bersama para pakar.
          </p>
          <div>
            <a href="<?= BASE_URL ?>events" class=btn btn-primary rounded-pill px-4 py-2 fw-bold shadow-sm">
              <i class="bi bi-calendar-event me-1"></i> Telusuri Agenda Simposium &rarr;
            </a>
          </div>
        </div>
      <?php endif; ?>
    </div>
  </main>
</div>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
