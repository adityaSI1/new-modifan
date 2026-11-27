<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Core\Model;

class FaqController extends AdminController {

    public function index(): void {
        $db = Model::connection();
        $faqs = [];

        if ($db) {
            try {
                $stmt = $db->query("SELECT * FROM faqs ORDER BY sort_order ASC, id ASC");
                $faqs = $stmt ? $stmt->fetchAll() : [];
            } catch (\Exception $e) {
                error_log("FaqController index error: " . $e->getMessage());
            }
        }

        $this->render('admin/faqs/index', [
            'current_page' => 'faqs',
            'faqs' => $faqs,
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error')
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $this->verifyCsrf();

        $questionEn = trim((string)($_POST['question_en'] ?? ''));
        $questionId = trim((string)($_POST['question_id'] ?? ''));
        $answerEn = trim((string)($_POST['answer_en'] ?? ''));
        $answerId = trim((string)($_POST['answer_id'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);

        if ($questionEn === '' && $questionId === '') {
            $this->setFlash('error', 'Pertanyaan FAQ wajib diisi.');
            $this->redirect('index.php?page=admin/faqs');
        }

        $questionEn = $questionEn ?: $questionId;
        $questionId = $questionId ?: $questionEn;
        $answerEn = $answerEn ?: $answerId;
        $answerId = $answerId ?: $answerEn;

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("
                    INSERT INTO faqs (question_en, question_id, answer_en, answer_id, sort_order)
                    VALUES (?, ?, ?, ?, ?)
                ");
                $stmt->execute([$questionEn, $questionId, $answerEn, $answerId, $sortOrder]);
                $this->setFlash('success', 'FAQ baru berhasil ditambahkan.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menambahkan FAQ: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/faqs');
    }

    public function update(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $questionEn = trim((string)($_POST['question_en'] ?? ''));
        $questionId = trim((string)($_POST['question_id'] ?? ''));
        $answerEn = trim((string)($_POST['answer_en'] ?? ''));
        $answerId = trim((string)($_POST['answer_id'] ?? ''));
        $sortOrder = (int)($_POST['sort_order'] ?? 0);

        $questionEn = $questionEn ?: $questionId;
        $questionId = $questionId ?: $questionEn;
        $answerEn = $answerEn ?: $answerId;
        $answerId = $answerId ?: $answerEn;

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("
                    UPDATE faqs
                    SET question_en = ?, question_id = ?, answer_en = ?, answer_id = ?, sort_order = ?
                    WHERE id = ?
                ");
                $stmt->execute([$questionEn, $questionId, $answerEn, $answerId, $sortOrder, $id]);
                $this->setFlash('success', 'FAQ berhasil diperbarui.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal memperbarui FAQ: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/faqs');
    }

    public function delete(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $db->prepare("DELETE FROM faqs WHERE id = ?")->execute([$id]);
                $this->setFlash('success', 'FAQ berhasil dihapus.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menghapus FAQ: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/faqs');
    }
}
