<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Article;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Certificate;

class AdminController extends Controller {
    public function __construct() {
        // Enforce Admin or Sekretaris access
        $this->requireRole(['admin', 'sekretaris']);
    }

    public function dashboard(): array {
        return [
            'totalUsers' => User::count(),
            'totalArticles' => Article::count(),
            'totalPayments' => Payment::count(),
            'pendingPayments' => Payment::count("status = 'Pending'"),
            'totalCertificates' => Certificate::count(),
            'recentPayments' => Payment::allWithUser(),
            'recentArticles' => Article::allWithCategory()
        ];
    }

    // --- Master Menu Handlers ---
    public function handleMenuAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/menus.php');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            Menu::create([
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'url' => trim($_POST['url'] ?? ''),
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ]);
            $this->setFlash('success', 'Menu navigasi baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Menu::update($id, [
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'url' => trim($_POST['url'] ?? ''),
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ]);
            $this->setFlash('success', 'Menu navigasi berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Menu::delete($id);
            $this->setFlash('success', 'Menu navigasi berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/menus.php');
    }

    // --- Master Category Handlers ---
    public function handleCategoryAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/categories.php');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['name_en'] ?? 'cat-' . time())));
            Category::create([
                'name_en' => trim($_POST['name_en'] ?? ''),
                'name_id' => trim($_POST['name_id'] ?? ''),
                'slug' => $slug,
                'type' => $_POST['type'] ?? 'article',
                'description' => trim($_POST['description'] ?? '')
            ]);
            $this->setFlash('success', 'Kategori baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Category::update($id, [
                'name_en' => trim($_POST['name_en'] ?? ''),
                'name_id' => trim($_POST['name_id'] ?? ''),
                'description' => trim($_POST['description'] ?? '')
            ]);
            $this->setFlash('success', 'Kategori berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Category::delete($id);
            $this->setFlash('success', 'Kategori berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/categories.php');
    }

    // --- Master Article Handlers ---
    public function handleArticleAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/articles.php');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title_en'] ?? 'post-' . time())));
            Article::create([
                'category_id' => (int)($_POST['category_id'] ?? 1),
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'slug' => $slug,
                'category' => trim($_POST['category'] ?? 'RESEARCH'),
                'publish_date' => !empty($_POST['publish_date']) ? $_POST['publish_date'] : date('Y-m-d'),
                'author' => trim($_POST['author'] ?? 'INI Editorial Team'),
                'excerpt_en' => trim($_POST['excerpt_en'] ?? ''),
                'excerpt_id' => trim($_POST['excerpt_id'] ?? ''),
                'content_en' => trim($_POST['content_en'] ?? ''),
                'content_id' => trim($_POST['content_id'] ?? ''),
                'image' => trim($_POST['image'] ?? 'assets/images/article-1.svg'),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'status' => $_POST['status'] ?? 'published'
            ]);
            $this->setFlash('success', 'Artikel ilmiah / berita baru berhasil dipublikasikan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Article::update($id, [
                'category_id' => (int)($_POST['category_id'] ?? 1),
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'category' => trim($_POST['category'] ?? 'RESEARCH'),
                'publish_date' => !empty($_POST['publish_date']) ? $_POST['publish_date'] : date('Y-m-d'),
                'author' => trim($_POST['author'] ?? 'INI Editorial'),
                'excerpt_en' => trim($_POST['excerpt_en'] ?? ''),
                'excerpt_id' => trim($_POST['excerpt_id'] ?? ''),
                'content_en' => trim($_POST['content_en'] ?? ''),
                'content_id' => trim($_POST['content_id'] ?? ''),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'status' => $_POST['status'] ?? 'published'
            ]);
            $this->setFlash('success', 'Artikel berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Article::delete($id);
            $this->setFlash('success', 'Artikel berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/articles.php');
    }

    // --- Master User Handlers ---
    public function handleUserAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/users.php');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $password = trim($_POST['password'] ?? 'user123');
            $userId = User::create([
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role_id' => (int)($_POST['role_id'] ?? 4),
                'institution' => trim($_POST['institution'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'status' => $_POST['status'] ?? 'active'
            ]);
            $this->setFlash('success', 'Akun pengguna baru berhasil dibuat!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'role_id' => (int)($_POST['role_id'] ?? 4),
                'institution' => trim($_POST['institution'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'status' => $_POST['status'] ?? 'active'
            ];
            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
            User::update($id, $data);

            // Sync session if self-update
            if (isset($_SESSION['user']['id']) && (int)$_SESSION['user']['id'] === $id) {
                $_SESSION['user']['name'] = $data['name'];
                $_SESSION['user']['email'] = $data['email'];
            }

            $this->setFlash('success', 'Data akun pengguna dan peran berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            if ($id != 1) { // Protect superadmin
                User::delete($id);
                $this->setFlash('success', 'Akun pengguna berhasil dihapus!');
            }
        }
        $this->redirect(BASE_URL . 'admin/users.php');
    }

    // --- Master Payment Handlers ---
    public function handlePaymentAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/payments.php');
            return;
        }
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'verify') {
            Payment::update($id, [
                'status' => 'Verified',
                'paid_at' => date('Y-m-d H:i:s')
            ]);
            // If payment was for membership, upgrade user role to Member if Non-Member
            $payment = Payment::find($id);
            if ($payment && $payment['user_id']) {
                $u = User::find($payment['user_id']);
                if ($u && $u['role_id'] == 4) {
                    User::update($u['id'], ['role_id' => 3]); // Upgrade to Member

                    // Auto create members and memberships entries if absent
                    $db = \App\Core\Database::getConnection();
                    if ($db) {
                        $stmt = $db->prepare("SELECT id FROM members WHERE user_id = ?");
                        $stmt->execute([$u['id']]);
                        $existingMember = $stmt->fetch();
                        if (!$existingMember) {
                            $memberNo = 'INI-' . date('Y') . '-' . sprintf('%04d', $u['id']);
                            $stmtIns = $db->prepare("INSERT INTO members (user_id, member_number, full_name, institution, phone, qr_code_hash) VALUES (?, ?, ?, ?, ?, ?)");
                            $stmtIns->execute([$u['id'], $memberNo, $u['name'], $u['institution'] ?? '', $u['phone'] ?? '', $memberNo]);
                            $memberId = (int)$db->lastInsertId();

                            $stmtMem = $db->prepare("INSERT INTO memberships (member_id, membership_type_id, start_date, expiry_date, status) VALUES (?, ?, ?, ?, 'Active')");
                            $stmtMem->execute([$memberId, $payment['membership_type_id'] ?: 1, date('Y-m-d'), date('Y-m-d', strtotime('+1 year'))]);
                        }
                    }
                }
            }
            $this->setFlash('success', 'Pembayaran diverifikasi! Hak akses keanggotaan aktif.');
        } elseif ($action === 'reject') {
            Payment::update($id, ['status' => 'Rejected']);
            $this->setFlash('success', 'Status pembayaran diubah menjadi Ditolak.');
        }
        $this->redirect(BASE_URL . 'admin/payments.php');
    }

    // --- Master Certificate Handlers ---
    public function handleCertificateAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/certificates.php');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $code = 'INI-CERT-' . date('Y') . '-' . sprintf('%05d', rand(100, 99999));
            Certificate::create([
                'certificate_number' => $code,
                'user_id' => (int)$_POST['user_id'],
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'recipient_name' => trim($_POST['recipient_name'] ?? ''),
                'recipient_title' => trim($_POST['recipient_title'] ?? ''),
                'issue_date' => !empty($_POST['issue_date']) ? $_POST['issue_date'] : date('Y-m-d'),
                'cme_points' => (int)($_POST['cme_points'] ?? 0),
                'verify_code' => $code,
                'qr_verification_url' => 'verify.php?cert=' . $code,
                'status' => 'Valid'
            ]);
            $this->setFlash('success', 'Sertifikat resmi berhasil diterbitkan dengan nomor: ' . $code);
        } elseif ($action === 'revoke') {
            $id = (int)$_POST['id'];
            Certificate::update($id, ['status' => 'Revoked']);
            $this->setFlash('success', 'Sertifikat berhasil dicabut (Revoked).');
        }
        $this->redirect(BASE_URL . 'admin/certificates.php');
    }
}
