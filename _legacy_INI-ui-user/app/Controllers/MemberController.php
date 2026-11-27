<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Certificate;

class MemberController extends Controller {
    public function dashboard(): array {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];

        $memberInfo = Membership::getMemberDetails($userId);
        $invoices = Payment::getUserInvoices($userId);
        $certificates = Certificate::getUserCertificates($userId);

        return [
            'user' => $user,
            'memberInfo' => $memberInfo,
            'invoices' => $invoices,
            'certificates' => $certificates,
            'isNonMember' => ($user['role_slug'] ?? '') === 'non-member'
        ];
    }

    public function handleSimulatePayment(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token keamanan CSRF tidak valid.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }
        $user = $this->requireAuth();
        $invoiceId = (int)($_POST['invoice_id'] ?? 0);

        if ($invoiceId <= 0) {
            $this->setFlash('error', 'ID Invoice tidak valid.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }

        // IDOR Check: Ensure invoice belongs to current logged-in user
        $invoice = Payment::find($invoiceId);
        if (!$invoice || (int)$invoice['user_id'] !== (int)$user['id']) {
            $this->setFlash('error', 'Akses ditolak: Invoice tidak ditemukan atau bukan milik Anda.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }

        Payment::update($invoiceId, [
            'status' => 'Paid',
            'paid_at' => date('Y-m-d H:i:s'),
            'proof_file' => 'qris_instant_settlement_' . time() . '.png'
        ]);

        // If user is non-member, auto upgrade session & DB to Member!
        if (($user['role_slug'] ?? '') === 'non-member') {
            User::update($user['id'], ['role_id' => 3]);
            $_SESSION['user']['role'] = 'Member';
            $_SESSION['user']['role_slug'] = 'member';
            $_SESSION['user']['role_name'] = 'Member';
            $_SESSION['user']['status'] = 'Active';
            $_SESSION['user']['member_id'] = 'INI-' . date('Y') . '-' . sprintf('%04d', $user['id']);
            $_SESSION['user']['valid_until'] = date('M d, Y', strtotime('+1 year'));

            // Create member profile and active membership period in DB if not existing
            $db = \App\Core\Database::getConnection();
            if ($db) {
                $stmt = $db->prepare("SELECT id FROM members WHERE user_id = ?");
                $stmt->execute([$user['id']]);
                $existingMember = $stmt->fetch();
                if (!$existingMember) {
                    $memberNo = $_SESSION['user']['member_id'];
                    $stmtIns = $db->prepare("INSERT INTO members (user_id, member_number, full_name, institution, phone, qr_code_hash) VALUES (?, ?, ?, ?, ?, ?)");
                    $stmtIns->execute([$user['id'], $memberNo, $user['name'], $user['institution'] ?? '', $user['phone'] ?? '', $memberNo]);
                    $memberId = (int)$db->lastInsertId();

                    $stmtMem = $db->prepare("INSERT INTO memberships (member_id, membership_type_id, start_date, expiry_date, status) VALUES (?, ?, ?, ?, 'Active')");
                    $stmtMem->execute([$memberId, $invoice['membership_type_id'] ?: 1, date('Y-m-d'), date('Y-m-d', strtotime('+1 year'))]);
                }
            }
        }

        $this->setFlash('success', 'Pembayaran QRIS Berhasil Diverifikasi Otomatis! Keanggotaan Anda kini Aktif.');
        $this->redirect(BASE_URL . 'member/payments.php');
    }

    public function handleUploadProof(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token keamanan CSRF tidak valid.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }
        $user = $this->requireAuth();
        $invoiceId = (int)($_POST['invoice_id'] ?? 0);

        if ($invoiceId <= 0) {
            $this->setFlash('error', 'ID Invoice tidak valid.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }

        // IDOR Check: Ensure invoice belongs to current logged-in user
        $invoice = Payment::find($invoiceId);
        if (!$invoice || (int)$invoice['user_id'] !== (int)$user['id']) {
            $this->setFlash('error', 'Akses ditolak: Invoice tidak ditemukan atau bukan milik Anda.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }

        if (!isset($_FILES['proof_file']) || $_FILES['proof_file']['error'] !== UPLOAD_ERR_OK) {
            $this->setFlash('error', 'Silakan pilih berkas bukti pembayaran yang valid.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }

        $file = $_FILES['proof_file'];
        $maxSize = 5 * 1024 * 1024; // 5MB
        if ($file['size'] > $maxSize) {
            $this->setFlash('error', 'Ukuran berkas melebihi batas maksimal (5MB).');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }

        $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];
        $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        if (!in_array($ext, $allowedExts)) {
            $this->setFlash('error', 'Format berkas tidak diizinkan. Hanya JPG, PNG, WEBP, dan PDF.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }

        // Validate MIME type
        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime = finfo_file($finfo, $file['tmp_name']);
        finfo_close($finfo);

        $allowedMimes = ['image/jpeg', 'image/png', 'image/webp', 'application/pdf'];
        if (!in_array($mime, $allowedMimes)) {
            $this->setFlash('error', 'Tipe MIME berkas tidak valid.');
            $this->redirect(BASE_URL . 'member/payments.php');
            return;
        }

        $uploadDir = __DIR__ . '/../../uploads/proofs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $safeFileName = 'proof_' . $invoiceId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
        $destination = $uploadDir . $safeFileName;

        if (move_uploaded_file($file['tmp_name'], $destination)) {
            Payment::update($invoiceId, [
                'status' => 'Paid',
                'proof_file' => $safeFileName,
                'paid_at' => date('Y-m-d H:i:s')
            ]);
            $this->setFlash('success', 'Bukti transfer berhasil diunggah! Sekretariat akan memverifikasi dalam 1x24 jam.');
        } else {
            $this->setFlash('error', 'Gagal menyimpan berkas ke server. Silakan coba kembali.');
        }

        $this->redirect(BASE_URL . 'member/payments.php');
    }
}
