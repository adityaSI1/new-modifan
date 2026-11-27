<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Models\Menu;
use App\Core\Model;

class MenuController extends AdminController {

    public function index(): void {
        $db = Model::connection();
        $menus = [];
        if ($db) {
            try {
                $stmt = $db->query("SELECT * FROM menus ORDER BY sort_order ASC, id ASC");
                $menus = $stmt->fetchAll();
            } catch (\Exception $e) {
                $menus = [];
            }
        }

        $this->render('admin/menus/index', [
            'current_page' => 'menus',
            'menus' => $menus,
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error'),
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $this->verifyCsrf();

        $titleEn = trim((string)($_POST['title_en'] ?? ''));
        $titleId = trim((string)($_POST['title_id'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $target = in_array($_POST['target'] ?? '_self', ['_self', '_blank'], true) ? $_POST['target'] : '_self';

        if ($titleEn === '' || $titleId === '' || $url === '') {
            $this->setFlash('error', 'Nama menu (EN & ID) serta URL tautan wajib diisi.');
            $this->redirect('index.php?page=admin/menus');
        }

        $db = Model::connection();
        if (!$db) {
            $this->setFlash('error', 'Koneksi database tidak tersedia.');
            $this->redirect('index.php?page=admin/menus');
        }

        try {
            $stmt = $db->prepare("INSERT INTO menus (title_en, title_id, url, sort_order, is_active, target) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$titleEn, $titleId, $url, $sortOrder, $isActive, $target]);
            $this->setFlash('success', 'Menu navigasi baru berhasil ditambahkan.');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Gagal menambahkan menu: ' . $e->getMessage());
        }

        $this->redirect('index.php?page=admin/menus');
    }

    public function update(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $titleEn = trim((string)($_POST['title_en'] ?? ''));
        $titleId = trim((string)($_POST['title_id'] ?? ''));
        $url = trim((string)($_POST['url'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);
        $isActive = isset($_POST['is_active']) ? 1 : 0;
        $target = in_array($_POST['target'] ?? '_self', ['_self', '_blank'], true) ? $_POST['target'] : '_self';

        if ($titleEn === '' || $titleId === '' || $url === '') {
            $this->setFlash('error', 'Nama menu (EN & ID) serta URL tautan wajib diisi.');
            $this->redirect('index.php?page=admin/menus');
        }

        $db = Model::connection();
        if (!$db) {
            $this->setFlash('error', 'Koneksi database tidak tersedia.');
            $this->redirect('index.php?page=admin/menus');
        }

        try {
            $stmt = $db->prepare("UPDATE menus SET title_en = ?, title_id = ?, url = ?, sort_order = ?, is_active = ?, target = ? WHERE id = ?");
            $stmt->execute([$titleEn, $titleId, $url, $sortOrder, $isActive, $target, $id]);
            $this->setFlash('success', 'Menu navigasi berhasil diperbarui.');
        } catch (\Exception $e) {
            $this->setFlash('error', 'Gagal memperbarui menu: ' . $e->getMessage());
        }

        $this->redirect('index.php?page=admin/menus');
    }

    public function toggle(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("UPDATE menus SET is_active = CASE WHEN is_active = 1 THEN 0 ELSE 1 END WHERE id = ?");
                $stmt->execute([$id]);
                $this->setFlash('success', 'Status visibilitas menu berhasil diubah.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal mengubah status menu.');
            }
        }
        $this->redirect('index.php?page=admin/menus');
    }

    public function delete(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("DELETE FROM menus WHERE id = ?");
                $stmt->execute([$id]);
                $this->setFlash('success', 'Menu navigasi berhasil dihapus.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menghapus menu.');
            }
        }
        $this->redirect('index.php?page=admin/menus');
    }
}
