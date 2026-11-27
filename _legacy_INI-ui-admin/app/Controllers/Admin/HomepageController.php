<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\HomepageSection;

class HomepageController extends AdminController
{
    public function index(): void
    {
        $this->render('admin/homepage/index', [
            'current_page' => 'homepage',
            'homepageSections' => HomepageSection::ordered(),
        ]);
    }

    public function save(): void
    {
        $this->requirePost();
        $this->verifyCsrf();
        $payload = json_decode((string)($_POST['payload'] ?? ''), true);
        if (!is_array($payload) || !is_array($payload['sections'] ?? null)) {
            $this->setFlash('error', 'Data homepage tidak valid.');
            $this->redirect('index.php?page=admin/homepage');
        }

        foreach ($payload['sections'] as $index => $section) {
            $key = preg_replace('/[^a-z0-9_-]/i', '', (string)($section['key'] ?? ''));
            if ($key === '') continue;
            $content = is_array($section['fields'] ?? null) ? $section['fields'] : [];
            $ok = HomepageSection::saveSection($key, [
                'title_en' => $content[$key . '_title_en'] ?? null,
                'title_id' => $content[$key . '_title_id'] ?? null,
                'subtitle_en' => $content[$key . '_subtitle_en'] ?? null,
                'subtitle_id' => $content[$key . '_subtitle_id'] ?? null,
                'content_data' => $content,
                'is_visible' => !empty($section['visible']),
                'sort_order' => $index,
            ]);
            if (!$ok) {
                $this->setFlash('error', 'Homepage gagal disimpan.');
                $this->redirect('index.php?page=admin/homepage');
            }
        }
        $this->setFlash('success', 'Homepage berhasil disimpan.');
        $this->redirect('index.php?page=admin/homepage');
    }
}
