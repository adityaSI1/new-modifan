<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Event;

class EventController extends Controller
{
    /**
     * Display events list and handle event registrations with rich SEO
     */
    public function index(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        // Handle Event Registration via POST
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_event') {
            $this->handleRegistration();
            return;
        }

        // Filter state & query parameters (sanitized)
        $categoryFilter = trim($_GET['category'] ?? '');
        $modeFilter = trim($_GET['mode'] ?? '');
        $searchQuery = trim($_GET['q'] ?? '');
        $tab = trim($_GET['tab'] ?? 'upcoming');

        $events = $this->fetchEvents($tab, $categoryFilter, $modeFilter, $searchQuery);

        $pageTitle = $isId
            ? "Konferensi Ilmiah, Simposium & Workshop | Agenda Acara INI"
            : "Conferences, Symposia & Workshops | INI Scientific Events";

        $seoDescription = $isId
            ? "Daftar konferensi ilmiah neurosains, simposium terakreditasi SKP IDI/Kemenkes, workshop neuroteknologi, dan webinar ilmu saraf terkini di Indonesia."
            : "Join premier neuroscience conferences, CME-accredited workshops, neurotechnology seminars, and international forums organized by INI across Indonesia.";

        $seoKeywords = $isId
            ? "konferensi neurosains 2025, simposium neurologi, seminar dokter saraf, workshop bedah saraf, SKP IDI, agenda acara INI"
            : "neuroscience conference Indonesia, neurology symposium, brain workshop, CME credits IDI, medical webinar, INI events";

        $this->render('pages/events', compact('events', 'categoryFilter', 'modeFilter', 'searchQuery', 'tab', 'pageTitle', 'seoDescription', 'seoKeywords'));
    }

    /**
     * Fetch events from database using prepared statements or provide fallback dummy data
     */
    private function fetchEvents(string $tab, string $category, string $mode, string $search): array
    {
        $db = Database::getConnection();
        $events = [];

        if ($db) {
            try {
                $status = ($tab === 'past') ? 'Past' : 'Upcoming';
                $sql = "SELECT * FROM events WHERE status = ?";
                $params = [$status];

                if (!empty($category)) {
                    $sql .= " AND category = ?";
                    $params[] = $category;
                }
                if (!empty($mode)) {
                    $sql .= " AND mode = ?";
                    $params[] = $mode;
                }
                if (!empty($search)) {
                    $sql .= " AND (title_en LIKE ? OR title_id LIKE ? OR location LIKE ?)";
                    $term = '%' . $search . '%';
                    $params[] = $term;
                    $params[] = $term;
                    $params[] = $term;
                }

                $sql .= " ORDER BY event_date ASC, id DESC";
                $stmt = $db->prepare($sql);
                $stmt->execute($params);
                $events = $stmt->fetchAll();
            } catch (\Throwable $e) {
                error_log("Event fetch error: " . $e->getMessage());
            }
        }

        // Fallback default events if database is empty or offline
        if (empty($events)) {
            $events = [
                ['id' => 2, 'event_date' => '2025-04-24', 'category' => 'Workshop', 'mode' => 'Hybrid', 'title_en' => 'Neurotechnology Workshop', 'location' => 'Bandung, Indonesia', 'description_en' => 'Hands-on workshop on emerging neurotechnologies and applications in research and clinical practice.'],
                ['id' => 3, 'event_date' => '2025-06-18', 'category' => 'Forum', 'mode' => 'Onsite', 'title_en' => 'Brain Health Public Forum', 'location' => 'Surabaya, Indonesia', 'description_en' => 'Building brain health awareness for a stronger society. Open to public, students, and healthcare professionals.'],
                ['id' => 4, 'event_date' => '2025-07-10', 'category' => 'Webinar', 'mode' => 'Online', 'title_en' => 'Current Advances in Alzheimer Disease Research', 'location' => 'Online', 'description_en' => 'A webinar featuring international experts on the latest research and therapeutic approaches.'],
                ['id' => 5, 'event_date' => '2025-08-14', 'category' => 'Symposium', 'mode' => 'Onsite', 'title_en' => 'Neuroimaging in the AI Era', 'location' => 'Yogyakarta, Indonesia', 'description_en' => 'Exploring how artificial intelligence is transforming brain imaging and neuroscience research.'],
                ['id' => 6, 'event_date' => '2025-10-16', 'category' => 'Conference', 'mode' => 'Hybrid', 'title_en' => 'Mental Health Across the Lifespan', 'location' => 'Bali, Indonesia', 'description_en' => 'A multidisciplinary conference on mental health research, policy and community care.'],
                ['id' => 7, 'event_date' => '2025-11-20', 'category' => 'Education', 'mode' => 'Onsite', 'title_en' => 'Neuroscience for the Next Generation', 'location' => 'Jakarta, Indonesia', 'description_en' => 'A special event for students and early-career researchers featuring talks, networking, and career insights.']
            ];
        }

        return $events;
    }

    /**
     * Securely handle event registration
     */
    private function handleRegistration(): void
    {
        if (!$this->validateCsrf(BASE_URL . 'events.php')) {
            return;
        }

        if (!isset($_SESSION['user'])) {
            $this->setFlash('error', 'Silakan login terlebih dahulu untuk mendaftar kegiatan ilmiah.');
            $this->redirect(BASE_URL . 'login.php');
            return;
        }

        $eventId = (int)($_POST['event_id'] ?? 1);
        $eventTitle = trim($_POST['event_title'] ?? 'Event Neurosains INI');
        $eventDate = trim($_POST['event_date'] ?? date('Y-m-d'));
        $eventLocation = trim($_POST['event_location'] ?? 'Jakarta, Indonesia');
        $eventMode = trim($_POST['event_mode'] ?? 'Hybrid');

        if (!isset($_SESSION['my_events'])) {
            $_SESSION['my_events'] = [];
        }

        $db = Database::getConnection();
        if ($db && isset($_SESSION['user']['id'])) {
            try {
                $mStmt = $db->prepare("SELECT id FROM members WHERE user_id = ?");
                $mStmt->execute([$_SESSION['user']['id']]);
                $mId = $mStmt->fetchColumn();
                if (!$mId) {
                    $memberNumber = 'INI-' . date('Y') . '-' . sprintf('%04d', $_SESSION['user']['id']);
                    $stmtNewMem = $db->prepare("INSERT INTO members (user_id, member_number, full_name, qr_code_hash) VALUES (?, ?, ?, ?)");
                    $stmtNewMem->execute([$_SESSION['user']['id'], $memberNumber, $_SESSION['user']['name'] ?? 'Member', $memberNumber]);
                    $mId = (int)$db->lastInsertId();
                }
                if ($mId) {
                    $regStmt = $db->prepare("INSERT INTO event_registrations (event_id, member_id, status, payment_status) VALUES (?, ?, 'Registered', 'Paid') ON DUPLICATE KEY UPDATE status = 'Registered'");
                    $regStmt->execute([$eventId, $mId]);
                }
            } catch (\Throwable $e) {
                error_log("Event registration DB error: " . $e->getMessage());
            }
        }

        $_SESSION['my_events'][$eventId] = [
            'id' => $eventId,
            'title' => $eventTitle,
            'date' => $eventDate,
            'location' => $eventLocation,
            'mode' => $eventMode,
            'status' => 'Registered',
            'registered_at' => date('Y-m-d H:i:s')
        ];

        $this->setFlash('success', 'Pendaftaran Berhasil! Anda telah terdaftar pada: ' . $eventTitle);
        $this->redirect(BASE_URL . 'member/events.php');
    }
}
