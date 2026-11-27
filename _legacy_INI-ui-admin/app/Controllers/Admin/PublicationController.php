<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Core\Model;

class PublicationController extends AdminController {

    public function index(): void {
        $db = Model::connection();
        $publications = [];

        if ($db) {
            try {
                $stmt = $db->query("SELECT * FROM publications ORDER BY publish_date DESC, id DESC");
                $publications = $stmt ? $stmt->fetchAll() : [];
            } catch (\Exception $e) {
                error_log("PublicationController index error: " . $e->getMessage());
            }
        }

        $this->render('admin/publications/index', [
            'current_page' => 'publications',
            'publications' => $publications,
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error')
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $this->verifyCsrf();

        $titleEn = trim((string)($_POST['title_en'] ?? ''));
        $titleId = trim((string)($_POST['title_id'] ?? ''));
        $journalName = trim((string)($_POST['journal_name'] ?? 'Journal of Neuroscience in Indonesia'));
        $volumeIssue = trim((string)($_POST['volume_issue'] ?? ''));
        $authors = trim((string)($_POST['authors'] ?? ''));
        $abstractEn = trim((string)($_POST['abstract_en'] ?? ''));
        $abstractId = trim((string)($_POST['abstract_id'] ?? ''));
        $publishDate = trim((string)($_POST['publish_date'] ?? date('Y-m-d')));
        $pdfFile = trim((string)($_POST['pdf_file'] ?? ''));
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

        if ($titleEn === '' || $authors === '') {
            $this->setFlash('error', 'Judul publikasi ilmiah dan nama penulis wajib diisi.');
            $this->redirect('index.php?page=admin/publications');
        }

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO publications (title_en, title_id, journal_name, volume_issue, authors, abstract_en, abstract_id, publish_date, pdf_file, is_featured)
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$titleEn, $titleId ?: $titleEn, $journalName, $volumeIssue, $authors, $abstractEn, $abstractId, $publishDate, $pdfFile, $isFeatured]);
                $this->setFlash('success', "Naskah publikasi ilmiah '{$titleEn}' berhasil ditambahkan.");
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menambahkan publikasi: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/publications');
    }

    public function update(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $titleEn = trim((string)($_POST['title_en'] ?? ''));
        $titleId = trim((string)($_POST['title_id'] ?? ''));
        $journalName = trim((string)($_POST['journal_name'] ?? ''));
        $volumeIssue = trim((string)($_POST['volume_issue'] ?? ''));
        $authors = trim((string)($_POST['authors'] ?? ''));
        $abstractEn = trim((string)($_POST['abstract_en'] ?? ''));
        $abstractId = trim((string)($_POST['abstract_id'] ?? ''));
        $publishDate = trim((string)($_POST['publish_date'] ?? date('Y-m-d')));
        $pdfFile = trim((string)($_POST['pdf_file'] ?? ''));
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("
                    UPDATE publications
                    SET title_en = ?, title_id = ?, journal_name = ?, volume_issue = ?, authors = ?, abstract_en = ?, abstract_id = ?, publish_date = ?, pdf_file = ?, is_featured = ?
                    WHERE id = ?
                ");
                $stmt->execute([$titleEn, $titleId ?: $titleEn, $journalName, $volumeIssue, $authors, $abstractEn, $abstractId, $publishDate, $pdfFile, $isFeatured, $id]);
                $this->setFlash('success', 'Data publikasi ilmiah berhasil diperbarui.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal memperbarui publikasi: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/publications');
    }

    public function delete(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $db->prepare("DELETE FROM publications WHERE id = ?")->execute([$id]);
                $this->setFlash('success', 'Publikasi ilmiah berhasil dihapus.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menghapus publikasi: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/publications');
    }
}
