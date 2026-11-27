<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\News;

class NewsController extends AdminController {

    public function uploadEditorImage(): void
    {
        $this->requirePost();
        $this->verifyCsrf();
        try {
            $path = parent::uploadImage('file');
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['location' => USER_BASE_URL . ltrim((string)$path, '/')]);
        } catch (\RuntimeException $e) {
            http_response_code(422);
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['error' => $e->getMessage()]);
        }
        exit;
    }
    
    public function index() {
        $search = trim((string) ($_GET['search'] ?? ''));
        $status = trim((string) ($_GET['status'] ?? ''));
        $category = trim((string) ($_GET['category'] ?? ''));
        $newsList = News::getAll($search, $status, $category);
        
        // Prepare base URL for assets
        $script_name = dirname($_SERVER['SCRIPT_NAME']);
        $base_url = $script_name === '/' || $script_name === '\\' ? '' : $script_name;

        $this->render('admin/news/index', [
            'current_page' => 'news_media',
            'newsList' => $newsList,
            'base_url' => $base_url,
            'filters' => [
                'search' => $search,
                'status' => $status,
                'category' => $category
            ]
        ]);
    }

    public function create() {
        $script_name = dirname($_SERVER['SCRIPT_NAME']);
        $base_url = $script_name === '/' || $script_name === '\\' ? '' : $script_name;

        $this->render('admin/news/form', [
            'current_page' => 'news_media',
            'base_url' => $base_url,
            'action' => 'store',
            'news' => null,
            'defaultCategory' => $_GET['category'] ?? 'NEWS'
        ]);
    }

    public function store() {
        $this->requirePost();
        $this->verifyCsrf();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $image = $this->uploadImage('image_upload', trim((string)($_POST['existing_image'] ?? '')) ?: null);
            } catch (\RuntimeException $e) {
                $this->setFlash('error', $e->getMessage());
                $this->redirect('index.php?page=admin/news/create');
            }
            $data = [
                'title_en' => $_POST['title_en'] ?? '',
                'title_id' => $_POST['title_id'] ?? '',
                'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title_en']))),
                'category' => $_POST['category'] ?? 'NEWS',
                'publish_date' => $_POST['publish_date'] ?? date('Y-m-d'),
                'author' => trim((string)($_POST['author'] ?? 'INI Editorial Team')),
                'status' => $_POST['status'] ?? 'draft',
                'excerpt_en' => $_POST['excerpt_en'] ?? '',
                'excerpt_id' => $_POST['excerpt_id'] ?? '',
                'content_en' => $_POST['content_en'] ?? '',
                'content_id' => $_POST['content_id'] ?? '',
                'image' => $image,
                'is_featured' => !empty($_POST['is_featured']) ? 1 : 0
            ];
            
            if (News::create($data)) {
                $this->setFlash('success', 'News article created successfully.');
            } else {
                $this->setFlash('error', 'Failed to create news article.');
            }
        }
        $this->redirect('index.php?page=admin/news');
    }

    public function edit(int $id) {
        $news = News::getById($id);
        if (!$news) {
            $this->setFlash('error', 'News article not found.');
            $this->redirect('index.php?page=admin/news');
        }

        $script_name = dirname($_SERVER['SCRIPT_NAME']);
        $base_url = $script_name === '/' || $script_name === '\\' ? '' : $script_name;

        $this->render('admin/news/form', [
            'current_page' => 'news_media',
            'base_url' => $base_url,
            'action' => 'update&id=' . $id,
            'news' => $news
        ]);
    }

    public function preview(int $id) {
        $news = News::getById($id);
        if (!$news) {
            $this->setFlash('error', 'News article not found.');
            $this->redirect('index.php?page=admin/news');
        }

        $this->render('admin/news/preview', [
            'current_page' => 'news_media',
            'news' => $news
        ]);
    }

    public function update(int $id) {
        $this->requirePost();
        $this->verifyCsrf();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            try {
                $image = $this->uploadImage('image_upload', trim((string)($_POST['existing_image'] ?? '')) ?: null);
            } catch (\RuntimeException $e) {
                $this->setFlash('error', $e->getMessage());
                $this->redirect('index.php?page=admin/news/edit&id=' . $id);
            }
            $data = [
                'title_en' => $_POST['title_en'] ?? '',
                'title_id' => $_POST['title_id'] ?? '',
                'slug' => strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title_en']))),
                'category' => $_POST['category'] ?? 'NEWS',
                'publish_date' => $_POST['publish_date'] ?? date('Y-m-d'),
                'author' => trim((string)($_POST['author'] ?? 'INI Editorial Team')),
                'status' => $_POST['status'] ?? 'draft',
                'excerpt_en' => $_POST['excerpt_en'] ?? '',
                'excerpt_id' => $_POST['excerpt_id'] ?? '',
                'content_en' => $_POST['content_en'] ?? '',
                'content_id' => $_POST['content_id'] ?? '',
                'image' => $image,
                'is_featured' => !empty($_POST['is_featured']) ? 1 : 0
            ];
            
            if (News::update($id, $data)) {
                $this->setFlash('success', 'News article updated successfully.');
            } else {
                $this->setFlash('error', 'Failed to update news article.');
            }
        }
        $this->redirect('index.php?page=admin/news');
    }

    public function delete(int $id) {
        $this->requirePost();
        $this->verifyCsrf();
        if (News::delete($id)) {
            $this->setFlash('success', 'News article deleted successfully.');
        } else {
            $this->setFlash('error', 'Failed to delete news article.');
        }
        $this->redirect('index.php?page=admin/news');
    }
}
