<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Models\Membership;
use App\Models\Certificate;
use App\Models\OfficialLetter;
use App\Models\Payment;
use App\Models\User;

class VerifyController extends Controller {
    /**
     * Public KTA / Certificate / Official Letter Verification Page
     */
    public function showVerify(): void {
        $cardCode = trim($_GET['card'] ?? '');
        $certCode = trim($_GET['cert'] ?? '');
        $letterCode = trim($_GET['letter'] ?? $_GET['doc'] ?? '');
        $genericCode = trim($_GET['code'] ?? '');
        $searchedCode = $cardCode ?: ($certCode ?: ($letterCode ?: $genericCode));

        $result = [
            'hasQuery' => !empty($searchedCode),
            'searchedCode' => $searchedCode,
            'type' => null,
            'isValid' => false,
            'data' => null
        ];

        if ($cardCode) {
            $result['type'] = 'card';
            $member = Membership::findByMemberNumber($cardCode);
            if ($member) {
                $result['isValid'] = ($member['membership_status'] === 'Active');
                $result['data'] = $member;
            }
        } elseif ($letterCode) {
            $result['type'] = 'letter';
            $letter = OfficialLetter::findByCodeOrNumber($letterCode);
            if ($letter) {
                $result['isValid'] = ($letter['status'] === 'Active');
                $result['data'] = $letter;
            }
        } elseif ($searchedCode) {
            // Smart auto-detection by code pattern or table lookup
            // 1. Check Official Letter
            $letter = OfficialLetter::findByCodeOrNumber($searchedCode);
            if ($letter) {
                $result['type'] = 'letter';
                $result['isValid'] = ($letter['status'] === 'Active');
                $result['data'] = $letter;
            } else {
                // 2. Check Certificate
                $cert = Certificate::findByCode($searchedCode);
                if ($cert) {
                    $result['type'] = 'certificate';
                    $result['isValid'] = !empty($cert['certificate_number']);
                    $result['data'] = $cert;
                } else {
                    // 3. Check Member Card (KTA)
                    $member = Membership::findByMemberNumber($searchedCode);
                    if ($member) {
                        $result['type'] = 'card';
                        $result['isValid'] = ($member['membership_status'] === 'Active');
                        $result['data'] = $member;
                    }
                }
            }
        }

        if (isset($_GET['ajax']) && $_GET['ajax'] == '1') {
            header('Content-Type: application/json');
            echo json_encode($result);
            exit;
        }

        $isId = (($GLOBALS['current_lang'] ?? 'en') === 'id');
        $pageTitle = $isId 
            ? "Verifikasi Otentisitas Kredensial & Sertifikat Resmi - INI" 
            : "Official Credential & Certificate Verification - INI";

        $this->render('pages/verify', [
            'pageTitle' => $pageTitle,
            'result' => $result,
            'isId' => $isId
        ]);
    }

    /**
     * Helper to retrieve invoice & user info for registration steps
     */
    private function getInvoiceAndUser(): array {
        $invoiceNo = trim($_GET['inv'] ?? '');
        $invoice = null;

        if ($invoiceNo) {
            if (is_numeric($invoiceNo)) {
                $invoice = Payment::find((int)$invoiceNo);
            } else {
                $invoice = Payment::firstWhere('invoice_no', $invoiceNo);
            }
        }

        if (!$invoice && isset($_SESSION['user']['id'])) {
            $userInvoices = Payment::getUserInvoices((int)$_SESSION['user']['id']);
            $invoice = $userInvoices[0] ?? null;
        }

        $currentUser = $_SESSION['user'] ?? null;
        $userInfo = null;
        if ($invoice && !empty($invoice['user_id'])) {
            $userInfo = User::find((int)$invoice['user_id']);
        }
        if (!$userInfo && $currentUser) {
            $userInfo = $currentUser;
        }

        return [$invoice, $userInfo];
    }

    /**
     * Registration Flow - Verify Step
     */
    public function showVerifyStep(): void {
        [$invoice, $userInfo] = $this->getInvoiceAndUser();
        $isApproved = (($userInfo['role_slug'] ?? '') === 'member') || (($invoice['status'] ?? '') === 'Verified');

        $pageTitle = "Verifikasi & Persetujuan Keanggotaan INI";
        $this->render('pages/verify-step', [
            'pageTitle' => $pageTitle,
            'invoice' => $invoice,
            'userInfo' => $userInfo,
            'isApproved' => $isApproved
        ]);
    }

    /**
     * Registration Flow - Step 3
     */
    public function showStep3(): void {
        [$invoice, $userInfo] = $this->getInvoiceAndUser();
        $pageTitle = "Step 3: Verifikasi Data Pendaftaran & Pembayaran - INI";
        $this->render('pages/step3-verify', [
            'pageTitle' => $pageTitle,
            'invoice' => $invoice,
            'userInfo' => $userInfo
        ]);
    }

    /**
     * Registration Flow - Step 4
     */
    public function showStep4(): void {
        [$invoice, $userInfo] = $this->getInvoiceAndUser();
        $pageTitle = "Step 4: Persetujuan Admin & Sekretariat INI";
        $this->render('pages/step4-approval', [
            'pageTitle' => $pageTitle,
            'invoice' => $invoice,
            'userInfo' => $userInfo
        ]);
    }

    /**
     * Handle Admin/Secretariat Approval Simulation (POST)
     */
    public function handleApprove(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token keamanan CSRF tidak valid.');
            $this->redirect(BASE_URL . 'step4-approval.php');
            return;
        }

        [$invoice, $userInfo] = $this->getInvoiceAndUser();
        $currentUser = $_SESSION['user'] ?? null;
        $userId = (int)($invoice['user_id'] ?? ($currentUser['id'] ?? 4));
        $targetUserId = (int)($_POST['user_id'] ?? $userId);

        User::update($targetUserId, ['role_id' => 3]); // Upgrade to Member
        if (!empty($invoice['id'])) {
            Payment::update((int)$invoice['id'], ['status' => 'Verified']);
        }

        if (isset($_SESSION['user'])) {
            $_SESSION['user']['role'] = 'Member';
            $_SESSION['user']['role_slug'] = 'member';
            $_SESSION['user']['role_name'] = 'Member';
            $_SESSION['user']['status'] = 'Active';
            $_SESSION['user']['member_id'] = 'INI-' . date('Y') . '-' . sprintf('%04d', $targetUserId);
            $_SESSION['user']['valid_until'] = date('M d, Y', strtotime('+1 year'));
        }

        // Create member entry in DB
        $db = Database::getConnection();
        if ($db) {
            $stmt = $db->prepare("SELECT id FROM members WHERE user_id = ?");
            $stmt->execute([$targetUserId]);
            $existing = $stmt->fetch();
            if (!$existing) {
                $memberNo = 'INI-' . date('Y') . '-' . sprintf('%04d', $targetUserId);
                $u = User::find($targetUserId);
                $stmtIns = $db->prepare("INSERT INTO members (user_id, member_number, full_name, institution, phone, qr_code_hash) VALUES (?, ?, ?, ?, ?, ?)");
                $stmtIns->execute([$targetUserId, $memberNo, $u['name'] ?? 'Member INI', $u['institution'] ?? '', $u['phone'] ?? '', $memberNo]);
                $memberId = (int)$db->lastInsertId();

                $stmtMem = $db->prepare("INSERT INTO memberships (member_id, membership_type_id, start_date, expiry_date, status) VALUES (?, ?, ?, ?, 'Active')");
                $stmtMem->execute([$memberId, !empty($invoice['membership_type_id']) ? $invoice['membership_type_id'] : 1, date('Y-m-d'), date('Y-m-d', strtotime('+1 year'))]);
            }
        }

        $_SESSION['flash_success'] = "Selamat! Pendaftaran keanggotaan Anda telah disetujui secara resmi oleh Sekretariat INI. Kartu Anggota Digital Anda kini AKTIF.";
        $this->redirect(BASE_URL . "member/membership.php");
    }
}
