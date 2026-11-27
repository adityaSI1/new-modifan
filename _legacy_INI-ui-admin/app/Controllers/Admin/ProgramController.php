<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\Program;

class ProgramController extends AdminController
{
    public function index(): void
    {
        $search = trim((string)($_GET['search'] ?? ''));
        $programs = Program::getAll($search);
        $this->render('admin/programs/index', $this->viewData($programs, $programs[0] ?? null, $search, !empty($programs) ? 'update&id=' . (int)$programs[0]['id'] : 'store'));
    }
    public function create(): void
    {
        $this->render('admin/programs/index', $this->viewData(Program::getAll(), null, '', 'store'));
    }
    public function edit(int $id): void
    {
        $program = Program::find($id);
        if (!$program) {
            $this->setFlash('error', 'Program not found.');
            $this->redirect('index.php?page=admin/programs');
        }
        $this->render('admin/programs/index', $this->viewData(Program::getAll(), $program, '', 'update&id=' . $id));
    }
    private function viewData(array $programs, ?array $program, string $search, string $action): array
    {
        $active = 0;
        $featured = 0;
        $categories = ['Research' => 0, 'Education' => 0, 'Community' => 0];
        foreach ($programs as $item) {
            $active++;
            if (!empty($item['is_flagship'])) {
                $featured++;
            }
            $category = (string)($item['category'] ?? '');
            if (array_key_exists($category, $categories)) {
                $categories[$category]++;
            }
        }
        return [
            'current_page' => 'programs',
            'programs' => $programs,
            'program' => $program,
            'search' => $search,
            'action' => $action,
            'program_stats' => [
                'active' => $active,
                'featured' => $featured,
                'applications' => 0,
                'partners' => 0,
            ],
            'program_category_counts' => $categories,
        ];
    }
    public function store(): void { $this->save(); }
    public function update(int $id): void { $this->save($id); }
    private function save(?int $id = null): void
    {
        $this->requirePost(); $this->verifyCsrf();
        $title = trim((string)($_POST['title_en'] ?? ''));
        if ($title === '') { $this->setFlash('error', 'Program title is required.'); $this->redirect($id ? 'index.php?page=admin/programs/edit&id=' . $id : 'index.php?page=admin/programs'); }
        $category = trim((string)($_POST['category'] ?? 'Education'));
        if (!in_array($category, ['Research', 'Education', 'Community'], true)) {
            $category = 'Education';
        }
        try {
            $image = $this->uploadImage('image_upload', trim((string)($_POST['existing_image'] ?? '')) ?: null);
        } catch (\RuntimeException $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect($id ? 'index.php?page=admin/programs/edit&id=' . $id : 'index.php?page=admin/programs');
        }
        $data = [
            'title_en' => $title,
            'title_id' => trim((string)($_POST['title_id'] ?? $title)),
            'category' => $category,
            'subtitle_en' => trim((string)($_POST['subtitle_en'] ?? '')),
            'subtitle_id' => trim((string)($_POST['subtitle_id'] ?? '')),
            'description_en' => trim((string)($_POST['description_en'] ?? '')),
            'description_id' => trim((string)($_POST['description_id'] ?? '')),
            'image' => $image,
            'is_flagship' => (int)($_POST['is_flagship'] ?? 0) === 1 ? 1 : 0,
        ];
        $ok = $id ? Program::update($id, $data) : Program::create($data);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Program saved successfully.' : 'Failed to save program.');
        $this->redirect('index.php?page=admin/programs');
    }
    public function delete(int $id): void
    {
        $this->requirePost(); $this->verifyCsrf();
        $deleted = Program::delete($id);
        $this->setFlash($deleted ? 'success' : 'error', $deleted ? 'Program deleted.' : 'Failed to delete program.');
        $this->redirect('index.php?page=admin/programs');
    }
}
