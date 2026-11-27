<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\Language;

class LanguageController extends AdminController
{
    public function index(): void
    {
        $search = trim((string)($_GET['search'] ?? ''));
        Language::ensureDefaults();
        $this->render('admin/languages/index', [
            'current_page' => 'languages',
            'languages' => Language::getAll($search),
            'search' => $search,
        ]);
    }

    public function store(): void
    {
        $this->requirePost();
        $this->verifyCsrf();
        $code = strtoupper(trim((string)($_POST['code'] ?? '')));
        $name = trim((string)($_POST['name'] ?? ''));
        $nativeName = trim((string)($_POST['native_name'] ?? $name));
        if (!preg_match('/^[A-Z]{2,5}$/', $code) || $name === '') {
            $this->setFlash('error', 'Nama dan kode bahasa wajib diisi dengan format yang valid.');
            $this->redirect('index.php?page=admin/languages');
        }
        $ok = Language::create([
            'name' => $name, 'native_name' => $nativeName, 'code' => $code,
            'is_default' => empty($_POST['is_default']) ? 0 : 1, 'status' => 'Active',
        ]) !== null;
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Bahasa berhasil ditambahkan.' : 'Bahasa gagal ditambahkan.');
        $this->redirect('index.php?page=admin/languages');
    }

    public function delete(int $id): void
    {
        $this->requirePost();
        $this->verifyCsrf();
        $language = Language::find($id);
        $ok = $language && empty($language['is_default']) && Language::delete($id);
        $this->setFlash($ok ? 'success' : 'error', $ok ? 'Bahasa berhasil dihapus.' : 'Bahasa default tidak dapat dihapus.');
        $this->redirect('index.php?page=admin/languages');
    }
}
