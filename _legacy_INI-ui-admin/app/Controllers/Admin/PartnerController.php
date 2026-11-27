<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Core\Model;

class PartnerController extends AdminController {

    public function index(): void {
        $db = Model::connection();
        $partners = [];

        if ($db) {
            try {
                $stmt = $db->query("SELECT * FROM partners ORDER BY sort_order ASC, id ASC");
                $partners = $stmt ? $stmt->fetchAll() : [];
            } catch (\Exception $e) {
                error_log("PartnerController index error: " . $e->getMessage());
            }
        }

        $this->render('admin/partners/index', [
            'current_page' => 'partners',
            'partners' => $partners,
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error')
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $this->verifyCsrf();

        $name = trim((string)($_POST['name'] ?? ''));
        $logoPath = trim((string)($_POST['logo_path'] ?? ''));
        $websiteUrl = trim((string)($_POST['website_url'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);

        if ($name === '') {
            $this->setFlash('error', 'Nama institusi mitra / kolaborator wajib diisi.');
            $this->redirect('index.php?page=admin/partners');
        }

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO partners (name, logo_path, website_url, sort_order)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$name, $logoPath, $websiteUrl, $sortOrder]);
                $this->setFlash('success', "Mitra kolaborasi '{$name}' berhasil ditambahkan.");
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menambahkan mitra: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/partners');
    }

    public function update(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $name = trim((string)($_POST['name'] ?? ''));
        $logoPath = trim((string)($_POST['logo_path'] ?? ''));
        $websiteUrl = trim((string)($_POST['website_url'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);

        if ($name === '') {
            $this->setFlash('error', 'Nama institusi mitra / kolaborator wajib diisi.');
            $this->redirect('index.php?page=admin/partners');
        }

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("
                    UPDATE partners
                    SET name = ?, logo_path = ?, website_url = ?, sort_order = ?
                    WHERE id = ?
                ");
                $stmt->execute([$name, $logoPath, $websiteUrl, $sortOrder, $id]);
                $this->setFlash('success', 'Data mitra kolaborasi berhasil diperbarui.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal memperbarui data mitra: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/partners');
    }

    public function delete(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $db->prepare("DELETE FROM partners WHERE id = ?")->execute([$id]);
                $this->setFlash('success', 'Mitra kolaborasi berhasil dihapus.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menghapus mitra: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/partners');
    }
}
