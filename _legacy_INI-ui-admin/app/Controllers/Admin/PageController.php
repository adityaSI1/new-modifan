<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\Page;
use App\Models\PageSection;

class PageController extends AdminController
{
    public function index(): void
    {
        $search = trim((string)($_GET['search'] ?? ''));
        $pages = Page::getAll($search);
        $page = $pages[0] ?? null;
        $this->render('admin/pages/index', [
            'current_page' => 'pages_list',
            'pages' => $pages,
            'page' => $page,
            'pageSections' => $page ? PageSection::forPage((int)$page['id']) : [],
            'search' => $search,
            'action' => $page ? 'update&id=' . (int)$page['id'] : 'store',
        ]);
    }

    public function create(): void { $this->index(); }

    public function edit(int $id): void
    {
        $page = Page::find($id);
        if (!$page) { $this->setFlash('error', 'Page not found.'); $this->redirect('index.php?page=admin/pages'); }
        $this->render('admin/pages/index', [
            'current_page' => 'pages_edit',
            'pages' => Page::getAll(),
            'page' => $page,
            'pageSections' => PageSection::forPage($id),
            'search' => '',
            'action' => 'update&id=' . $id,
        ]);
    }

    public function saveSections(int $id): void
    {
        $this->requirePost();
        $this->verifyCsrf();
        if (!Page::find($id)) {
            $this->setFlash('error', 'Page not found.');
            $this->redirect('index.php?page=admin/pages');
        }
        $sections = json_decode((string)($_POST['sections'] ?? ''), true);
        if (!is_array($sections)) {
            $this->setFlash('error', 'Page sections data is invalid.');
            $this->redirect('index.php?page=admin/pages/edit&id=' . $id);
        }
        $ok = PageSection::replaceForPage($id, $sections);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Page sections saved successfully.' : 'Unable to save page sections.');
        $this->redirect('index.php?page=admin/pages/edit&id=' . $id);
    }

    public function store(): void { $this->save(); }
    public function update(int $id): void { $this->save($id); }

    private function save(?int $id = null): void
    {
        $this->requirePost(); $this->verifyCsrf();
        $title = trim((string)($_POST['title_en'] ?? ''));
        $slug = strtolower(trim((string)($_POST['slug'] ?? '')));
        $slug = trim(preg_replace('/[^a-z0-9]+/', '-', $slug ?: $title), '-');
        if ($title === '' || $slug === '') {
            $this->setFlash('error', 'English title and slug are required.');
            $this->redirect($id ? 'index.php?page=admin/pages/edit&id=' . $id : 'index.php?page=admin/pages');
        }
        $data = ['title_en' => $title, 'title_id' => trim((string)($_POST['title_id'] ?? $title)), 'slug' => $slug,
            'content_en' => trim((string)($_POST['content_en'] ?? '')), 'content_id' => trim((string)($_POST['content_id'] ?? '')),
            'status' => in_array($_POST['status'] ?? '', ['Draft', 'Published'], true) ? $_POST['status'] : 'Draft'];
        $ok = $id ? Page::update($id, $data) : Page::create($data);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Page saved successfully.' : 'Unable to save page (slug may already exist).');
        $this->redirect('index.php?page=admin/pages');
    }

    public function delete(int $id): void
    {
        $this->requirePost(); $this->verifyCsrf();
        $this->setFlash(Page::delete($id) ? 'success' : 'error', 'Page deleted.');
        $this->redirect('index.php?page=admin/pages');
    }
}
