<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\Event;

class EventController extends AdminController
{
    public function index(): void
    {
        $search = trim((string)($_GET['search'] ?? ''));
        $events = Event::getAll($search);
        $this->render('admin/events/index', $this->viewData($events, $events[0] ?? null, $search, 'store'));
    }

    public function create(): void
    {
        $this->render('admin/events/index', $this->viewData(Event::getAll(), null, '', 'store'));
    }

    public function edit(int $id): void
    {
        $event = Event::find($id);
        if (!$event) {
            $this->setFlash('error', 'Event not found.');
            $this->redirect('index.php?page=admin/events');
        }
        $this->render('admin/events/index', $this->viewData(Event::getAll(), $event, '', 'update&id=' . $id));
    }
    private function viewData(array $events, ?array $event, string $search, string $action): array
    {
        $now = date('Y-m-d');
        $stats = ['total' => count($events), 'upcoming' => 0, 'past' => 0, 'drafts' => 0];
        $categories = [];
        foreach ($events as $item) {
            $status = (string)($item['status'] ?? '');
            if ($status === 'Upcoming' && (string)($item['event_date'] ?? '') >= $now) $stats['upcoming']++;
            if ($status === 'Past' || (string)($item['event_date'] ?? '') < $now) $stats['past']++;
            if ($status === 'Draft') $stats['drafts']++;
            $category = trim((string)($item['category'] ?? ''));
            if ($category !== '') $categories[$category] = ($categories[$category] ?? 0) + 1;
        }
        ksort($categories);
        return ['current_page' => 'events', 'events' => $events, 'event' => $event, 'search' => $search, 'action' => $action, 'event_stats' => $stats, 'event_categories' => $categories];
    }

    public function store(): void
    {
        $this->save();
    }

    public function update(int $id): void
    {
        $this->save($id);
    }

    private function save(?int $id = null): void
    {
        $this->requirePost();
        $this->verifyCsrf();
        $title = trim((string)($_POST['title_en'] ?? ''));
        $date = trim((string)($_POST['event_date'] ?? ''));
        $location = trim((string)($_POST['location'] ?? ''));
        $dateObject = \DateTime::createFromFormat('Y-m-d', $date);
        if ($title === '' || $location === '' || !$dateObject || $dateObject->format('Y-m-d') !== $date) {
            $this->setFlash('error', 'Title, date, and location are required.');
            $this->redirect($id ? 'index.php?page=admin/events/edit&id=' . $id : 'index.php?page=admin/events');
        }
        try {
            $image = $this->uploadImage('image_upload', trim((string)($_POST['existing_image'] ?? '')) ?: null);
        } catch (\RuntimeException $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect($id ? 'index.php?page=admin/events/edit&id=' . $id : 'index.php?page=admin/events');
        }
        $data = [
            'title_en' => $title, 'title_id' => trim((string)($_POST['title_id'] ?? $title)),
            'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $title), '-')) . ($id ? '-' . $id : ''),
            'category' => trim((string)($_POST['category'] ?? 'Conference')),
            'mode' => in_array($_POST['mode'] ?? '', ['Online', 'Onsite', 'Hybrid'], true) ? $_POST['mode'] : 'Hybrid',
            'event_date' => $date, 'event_time' => trim((string)($_POST['event_time'] ?? '09:00 - 16:00 WIB')),
            'location' => $location, 'venue' => trim((string)($_POST['venue'] ?? '')),
            'description_en' => trim((string)($_POST['description_en'] ?? '')),
            'image' => $image,
            'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
            'description_id' => trim((string)($_POST['description_id'] ?? '')),
            'status' => in_array($_POST['status'] ?? '', ['Upcoming', 'Past', 'Cancelled', 'Draft'], true) ? $_POST['status'] : 'Upcoming',
        ];
        $ok = $id ? Event::update($id, $data) : Event::create($data);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Event saved successfully.' : 'Failed to save event.');
        $this->redirect('index.php?page=admin/events');
    }

    public function delete(int $id): void
    {
        $this->requirePost();
        $this->verifyCsrf();
        $this->setFlash(Event::delete($id) ? 'success' : 'error', 'Event deleted.');
        $this->redirect('index.php?page=admin/events');
    }
}
