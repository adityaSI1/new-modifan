<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Core\Model;

class LogController extends AdminController {

    public function index(): void {
        $db = Model::connection();
        $auditLogs = [];
        $emailLogs = [];

        if ($db) {
            try {
                // Fetch latest audit logs with user info
                $stmtAudit = $db->query("
                    SELECT a.*, u.name as user_name, u.email as user_email
                    FROM audit_logs a
                    LEFT JOIN users u ON a.user_id = u.id
                    ORDER BY a.id DESC
                    LIMIT 150
                ");
                $auditLogs = $stmtAudit ? $stmtAudit->fetchAll() : [];

                // Fetch latest email logs
                $stmtEmail = $db->query("
                    SELECT * FROM email_logs
                    ORDER BY id DESC
                    LIMIT 150
                ");
                $emailLogs = $stmtEmail ? $stmtEmail->fetchAll() : [];
            } catch (\Exception $e) {
                error_log("LogController Error: " . $e->getMessage());
            }
        }

        $activeTab = trim((string)($_GET['tab'] ?? 'audit'));

        $this->render('admin/logs/index', [
            'current_page' => 'logs',
            'auditLogs' => $auditLogs,
            'emailLogs' => $emailLogs,
            'activeTab' => $activeTab,
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error')
        ]);
    }

    public function clearEmailLogs(): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $db->exec("DELETE FROM email_logs");
                $this->setFlash('success', 'Seluruh riwayat log email berhasil dibersihkan.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal membersihkan log email: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/logs&tab=emails');
    }

    public function clearAuditLogs(): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $db->exec("DELETE FROM audit_logs");
                $this->setFlash('success', 'Seluruh rekam jejak audit log berhasil dibersihkan.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal membersihkan log audit: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/logs&tab=audit');
    }
}
