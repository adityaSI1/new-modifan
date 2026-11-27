<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\TeamMember;

class LeadershipController extends AdminController
{
    public function index(): void
    {
        $search = trim((string)($_GET['search'] ?? ''));
        $this->render('admin/leadership/index', ['current_page' => 'leadership', 'members' => TeamMember::getAll($search), 'member' => null, 'positions' => TeamMember::positions(), 'search' => $search, 'action' => 'store']);
    }
    public function create(): void { $this->index(); }
    public function edit(int $id): void
    {
        $member = TeamMember::find($id);
        if (!$member) { $this->setFlash('error', 'Member not found.'); $this->redirect('index.php?page=admin/leadership'); }
        $this->render('admin/leadership/index', ['current_page' => 'leadership', 'members' => TeamMember::getAll(), 'member' => $member, 'positions' => TeamMember::positions(), 'search' => '', 'action' => 'update&id=' . $id]);
    }
    public function store(): void { $this->save(); }
    public function update(int $id): void { $this->save($id); }
    private function save(?int $id = null): void
    {
        $this->requirePost(); $this->verifyCsrf();
        $name = trim((string)($_POST['name'] ?? '')); $position = (int)($_POST['position_id'] ?? 0);
        if ($position < 1) {
            $position = TeamMember::createPosition(trim((string)($_POST['position_title'] ?? ''))) ?? 0;
        }
        if ($name === '' || $position < 1) { $this->setFlash('error', 'Name and position are required.'); $this->redirect('index.php?page=admin/leadership'); }
        try {
            $photo = $this->uploadImage('photo_upload', trim((string)($_POST['existing_photo'] ?? '')) ?: null);
        } catch (\RuntimeException $e) {
            $this->setFlash('error', $e->getMessage());
            $this->redirect($id ? 'index.php?page=admin/leadership/edit&id=' . $id : 'index.php?page=admin/leadership');
        }
        $data = ['name' => $name, 'position_id' => $position, 'photo' => $photo,
            'bio_en' => trim((string)($_POST['bio_en'] ?? '')), 'bio_id' => trim((string)($_POST['bio_id'] ?? '')), 'sort_order' => max(0, (int)($_POST['sort_order'] ?? 0))];
        $ok = $id ? TeamMember::update($id, $data) : TeamMember::create($data);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Member saved successfully.' : 'Unable to save member.');
        $this->redirect('index.php?page=admin/leadership');
    }
    public function delete(int $id): void
    {
        $this->requirePost(); $this->verifyCsrf();
        $this->setFlash(TeamMember::delete($id) ? 'success' : 'error', 'Member deleted.');
        $this->redirect('index.php?page=admin/leadership');
    }
}
