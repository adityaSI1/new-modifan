<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\Gallery;

class MediaController extends AdminController
{
    private string $uploadDir;
    public function __construct()
    {
        parent::__construct();
        $this->uploadDir = dirname(__DIR__, 4) . '/INI-ui-user/uploads/media';
        if (!is_dir($this->uploadDir)) @mkdir($this->uploadDir, 0755, true);
    }
    public function index(): void
    {
        $search = trim((string)($_GET['search'] ?? ''));
        $this->render('admin/media/index', [
            'current_page' => 'media_library',
            'media' => Gallery::getAll($search),
            'item' => null,
            'search' => $search,
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error'),
        ]);
    }
    public function edit(int $id): void
    {
        $item = Gallery::find($id);
        if (!$item) { $this->setFlash('error', 'Media not found.'); $this->redirect('index.php?page=admin/media'); }
        $this->render('admin/media/index', [
            'current_page' => 'media_library',
            'media' => Gallery::getAll(),
            'item' => $item,
            'search' => '',
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error'),
        ]);
    }
    public function upload(): void
    {
        $this->requirePost(); $this->verifyCsrf();
        if (
            !isset($_FILES['media']) ||
            $_FILES['media']['error'] !== UPLOAD_ERR_OK ||
            !is_uploaded_file($_FILES['media']['tmp_name'])
        ) {
            $this->setFlash('error', 'Choose a valid file.');
            $this->redirect('index.php?page=admin/media');
        }
        $file = $_FILES['media']; $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp', 'application/pdf' => 'pdf'];
        $finfo = new \finfo(FILEINFO_MIME_TYPE);
        $type = $finfo->file($file['tmp_name']);
        if (!isset($allowed[$type]) || $file['size'] > 10 * 1024 * 1024) { $this->setFlash('error', 'Only JPG, PNG, GIF, WEBP, and PDF files up to 10 MB are allowed.'); $this->redirect('index.php?page=admin/media'); }
        if (!is_writable($this->uploadDir)) { $this->setFlash('error', 'The media upload directory is not writable.'); $this->redirect('index.php?page=admin/media'); }
        $name = bin2hex(random_bytes(16)) . '.' . $allowed[$type]; $path = $this->uploadDir . '/' . $name;
        if (!move_uploaded_file($file['tmp_name'], $path)) { $this->setFlash('error', 'Unable to store uploaded file.'); $this->redirect('index.php?page=admin/media'); }
        $user = $_SESSION['user']['id'] ?? null;
        $galleryId = Gallery::create([
            'title' => trim((string)($_POST['title'] ?? pathinfo($file['name'], PATHINFO_FILENAME))),
            'file_path' => 'uploads/media/' . $name,
            'file_type' => $type,
            'size_bytes' => (int)$file['size'],
            'uploaded_by' => $user,
        ]);
        if (!$galleryId) {
            @unlink($path);
            $this->setFlash('error', 'The file was uploaded but could not be added to the media library.');
            $this->redirect('index.php?page=admin/media');
        }
        $this->setFlash('success', 'Media uploaded successfully.'); $this->redirect('index.php?page=admin/media');
    }
    public function update(int $id): void
    {
        $this->requirePost(); $this->verifyCsrf();
        $title = trim((string)($_POST['title'] ?? '')); if ($title === '') { $this->setFlash('error', 'Title is required.'); $this->redirect('index.php?page=admin/media/edit&id=' . $id); }
        $this->setFlash(Gallery::update($id, ['title' => $title]) ? 'success' : 'error', 'Media updated.');
        $this->redirect('index.php?page=admin/media');
    }
    public function delete(int $id): void
    {
        $this->requirePost(); $this->verifyCsrf(); $item = Gallery::find($id);
        $ok = Gallery::delete($id); if ($ok && $item) @unlink(dirname(__DIR__, 4) . '/INI-ui-user/' . ltrim($item['file_path'], '/'));
        $this->setFlash($ok ? 'success' : 'error', 'Media deleted.'); $this->redirect('index.php?page=admin/media');
    }
}
