<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\Setting;

class SettingsController extends AdminController
{
    public function index(): void
    {
        $this->render('admin/settings/index', [
            'current_page' => 'settings',
            'settings' => Setting::values(),
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $this->verifyCsrf();
        $values = $_POST['settings'] ?? [];
        if (!is_array($values)) {
            $this->setFlash('error', 'Data settings tidak valid.');
            $this->redirect('index.php?page=admin/settings');
        }
        foreach ($values as $key => $value) {
            $key = preg_replace('/[^a-zA-Z0-9_.-]/', '', (string)$key);
            if ($key === '') continue;
            if (!Setting::put($key, is_array($value) ? json_encode($value) : trim((string)$value))) {
                $this->setFlash('error', 'Settings gagal disimpan.');
                $this->redirect('index.php?page=admin/settings');
            }
        }
        $this->setFlash('success', 'Settings berhasil disimpan.');
        $this->redirect('index.php?page=admin/settings');
    }
}
