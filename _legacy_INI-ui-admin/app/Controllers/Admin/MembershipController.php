<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Core\Model;
use App\Models\Membership;
use App\Models\Payment;
use App\Models\Certificate;
use App\Models\Event;

class MembershipController extends AdminController {

    public function index(): void {
        $db = Model::connection();
        $members = [];
        $membershipTypes = [];
        $payments = [];
        $certificates = [];
        $events = [];

        $stats = [
            'total' => 0,
            'active' => 0,
            'pending' => 0,
            'expired' => 0
        ];

        if ($db) {
            try {
                // Fetch all members with user and membership status
                $stmt = $db->query("
                    SELECT m.*, u.name as user_name, u.email, u.status as user_status,
                           ms.id as membership_id, ms.status AS membership_status, 
                           ms.start_date, ms.expiry_date, 
                           mt.id as type_id, mt.name_en AS type_name_en, mt.name_id as type_name_id, mt.annual_fee_idr
                    FROM members m 
                    JOIN users u ON u.id = m.user_id 
                    LEFT JOIN memberships ms ON ms.member_id = m.id 
                    LEFT JOIN membership_types mt ON mt.id = ms.membership_type_id 
                    ORDER BY m.id DESC
                ");
                $members = $stmt->fetchAll();

                // Compute stats
                $stats['total'] = count($members);
                foreach ($members as $m) {
                    $st = strtolower((string)($m['membership_status'] ?? 'pending'));
                    if ($st === 'active') $stats['active']++;
                    elseif ($st === 'pending') $stats['pending']++;
                    elseif ($st === 'expired') $stats['expired']++;
                }

                // Fetch membership types
                $stmtTypes = $db->query("SELECT * FROM membership_types ORDER BY annual_fee_idr ASC");
                $membershipTypes = $stmtTypes->fetchAll();

                // Fetch payments
                $stmtPay = $db->query("
                    SELECT p.*, u.name as user_name, u.email as user_email,
                           mt.name_en as tier_name_en, mt.name_id as tier_name_id
                    FROM payments p
                    JOIN users u ON p.user_id = u.id
                    LEFT JOIN membership_types mt ON p.membership_type_id = mt.id
                    ORDER BY p.id DESC
                ");
                $payments = $stmtPay->fetchAll();

                // Fetch certificates
                $stmtCert = $db->query("
                    SELECT c.*, m.full_name as recipient_name, m.member_number,
                           u.email as user_email, m.institution,
                           COALESCE(e.title_en, c.title_en) as event_title
                    FROM certificates c
                    JOIN members m ON c.member_id = m.id
                    JOIN users u ON m.user_id = u.id
                    LEFT JOIN event_registrations er ON c.event_registration_id = er.id
                    LEFT JOIN events e ON er.event_id = e.id
                    ORDER BY c.id DESC
                ");
                $certificates = $stmtCert->fetchAll();

                // Fetch active events for certificate issuing
                $events = Event::getAll();

            } catch (\Exception $e) {
                error_log('Admin Membership index error: ' . $e->getMessage());
            }
        }

        $activeTab = trim((string)($_GET['tab'] ?? 'members'));

        $this->render('admin/membership/index', [
            'current_page' => 'membership',
            'members' => $members,
            'membershipTypes' => $membershipTypes,
            'payments' => $payments,
            'certificates' => $certificates,
            'events' => $events,
            'stats' => $stats,
            'activeTab' => $activeTab,
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error')
        ]);
    }

    public function store(): void {
        $this->requirePost();
        $this->verifyCsrf();

        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $typeId = (int)($_POST['membership_type_id'] ?? 1);
        $institution = trim((string)($_POST['institution'] ?? ''));
        $academicTitle = trim((string)($_POST['academic_title'] ?? ''));
        $status = (string)($_POST['status'] ?? 'Active');

        if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Nama lengkap dan email yang valid wajib diisi.');
            $this->redirect('index.php?page=admin/membership');
        }

        $db = Model::connection();
        if (!$db) {
            $this->setFlash('error', 'Koneksi database tidak tersedia.');
            $this->redirect('index.php?page=admin/membership');
        }

        try {
            $db->beginTransaction();

            // Check if email exists
            $checkStmt = $db->prepare("SELECT id FROM users WHERE email = ? LIMIT 1");
            $checkStmt->execute([$email]);
            $existingUser = $checkStmt->fetch();

            if ($existingUser) {
                $userId = (int)$existingUser['id'];
            } else {
                $roleId = $db->query("SELECT id FROM roles WHERE slug = 'member' LIMIT 1")->fetchColumn() ?: 4;
                $defaultPass = password_hash('member123', PASSWORD_DEFAULT);
                $stmtUser = $db->prepare("INSERT INTO users (name, email, password, role_id, status) VALUES (?, ?, ?, ?, 'active')");
                $stmtUser->execute([$name, $email, $defaultPass, $roleId]);
                $userId = (int)$db->lastInsertId();
            }

            // Create Member record
            $memberNumber = 'INI-' . date('Y') . '-' . str_pad((string)$userId, 4, '0', STR_PAD_LEFT);
            $stmtMember = $db->prepare("
                INSERT INTO members (user_id, member_number, full_name, academic_title, institution, qr_code_hash) 
                VALUES (?, ?, ?, ?, ?, ?)
            ");
            $stmtMember->execute([$userId, $memberNumber, $name, $academicTitle, $institution, 'INI-CARD-' . date('Y') . '-' . $userId]);
            $memberId = (int)$db->lastInsertId();

            // Create Membership period
            $startDate = date('Y-m-d');
            $expiryDate = date('Y-m-d', strtotime('+1 year'));
            $stmtMs = $db->prepare("
                INSERT INTO memberships (member_id, membership_type_id, start_date, expiry_date, status) 
                VALUES (?, ?, ?, ?, ?)
            ");
            $stmtMs->execute([$memberId, $typeId, $startDate, $expiryDate, $status]);

            $db->commit();
            $this->setFlash('success', "Anggota baru '$name' berhasil didaftarkan (No KTA: $memberNumber).");
        } catch (\Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Membership create error: ' . $e->getMessage());
            $this->setFlash('error', 'Gagal menambahkan anggota: ' . $e->getMessage());
        }

        $this->redirect('index.php?page=admin/membership');
    }

    public function update(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $status = (string)($_POST['status'] ?? 'Active');
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $institution = trim((string)($_POST['institution'] ?? ''));
        $academicTitle = trim((string)($_POST['academic_title'] ?? ''));
        $department = trim((string)($_POST['department'] ?? ''));
        $fieldOfExpertise = trim((string)($_POST['field_of_expertise'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $expiryDate = trim((string)($_POST['expiry_date'] ?? ''));
        $typeId = (int)($_POST['membership_type_id'] ?? 1);

        $db = Model::connection();
        if ($db) {
            try {
                $db->beginTransaction();

                if ($fullName !== '') {
                    $upMember = $db->prepare("
                        UPDATE members 
                        SET full_name = ?, academic_title = ?, institution = ?, 
                            department = COALESCE(NULLIF(?, ''), department), 
                            field_of_expertise = COALESCE(NULLIF(?, ''), field_of_expertise),
                            phone = COALESCE(NULLIF(?, ''), phone)
                        WHERE id = ?
                    ");
                    $upMember->execute([$fullName, $academicTitle, $institution, $department, $fieldOfExpertise, $phone, $id]);
                }

                $upMs = $db->prepare("
                    UPDATE memberships 
                    SET status = ?, membership_type_id = ?, expiry_date = COALESCE(NULLIF(?, ''), expiry_date) 
                    WHERE member_id = ? 
                    ORDER BY id DESC LIMIT 1
                ");
                $upMs->execute([$status, $typeId, $expiryDate, $id]);

                $db->commit();
                $this->setFlash('success', 'Data anggota dan status keanggotaan berhasil diperbarui.');
            } catch (\Exception $e) {
                if ($db->inTransaction()) $db->rollBack();
                $this->setFlash('error', 'Gagal memperbarui keanggotaan: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/membership');
    }

    public function approve(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $db->beginTransaction();

                // Activate membership
                $stmt = $db->prepare("
                    UPDATE memberships 
                    SET status = 'Active', start_date = CURRENT_DATE, expiry_date = DATE_ADD(CURRENT_DATE, INTERVAL 1 YEAR) 
                    WHERE member_id = ?
                ");
                $stmt->execute([$id]);

                // Ensure user status is active
                $stmtUser = $db->prepare("UPDATE users SET status = 'active' WHERE id = (SELECT user_id FROM members WHERE id = ?)");
                $stmtUser->execute([$id]);

                $db->commit();
                $this->setFlash('success', 'Pendaftaran anggota berhasil disetujui. Status keanggotaan kini Aktif.');
            } catch (\Exception $e) {
                if ($db->inTransaction()) $db->rollBack();
                $this->setFlash('error', 'Gagal menyetujui anggota: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/membership');
    }

    public function delete(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $db->beginTransaction();
                $db->prepare("DELETE FROM memberships WHERE member_id = ?")->execute([$id]);
                $db->prepare("DELETE FROM certificates WHERE member_id = ?")->execute([$id]);
                $db->prepare("DELETE FROM members WHERE id = ?")->execute([$id]);
                $db->commit();
                $this->setFlash('success', 'Data anggota berhasil dihapus.');
            } catch (\Exception $e) {
                if ($db->inTransaction()) $db->rollBack();
                $this->setFlash('error', 'Gagal menghapus anggota: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/membership');
    }

    public function verifyPayment(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $action = trim((string)($_POST['payment_action'] ?? 'approve'));
        $db = Model::connection();

        if ($db) {
            try {
                $db->beginTransaction();

                if ($action === 'approve') {
                    // Update payment status to Verified
                    $stmtPay = $db->prepare("UPDATE payments SET status = 'Verified', paid_at = NOW() WHERE id = ?");
                    $stmtPay->execute([$id]);

                    // Get user_id from payment
                    $userId = $db->query("SELECT user_id FROM payments WHERE id = $id")->fetchColumn();
                    if ($userId) {
                        // Activate user & membership
                        $db->prepare("UPDATE users SET status = 'active' WHERE id = ?")->execute([$userId]);
                        $memberId = $db->query("SELECT id FROM members WHERE user_id = $userId LIMIT 1")->fetchColumn();
                        if ($memberId) {
                            $db->prepare("
                                UPDATE memberships 
                                SET status = 'Active', start_date = CURRENT_DATE, expiry_date = DATE_ADD(CURRENT_DATE, INTERVAL 1 YEAR) 
                                WHERE member_id = ?
                            ")->execute([$memberId]);
                        }
                    }
                    $db->commit();
                    $this->setFlash('success', 'Pembayaran berhasil diverifikasi. Status keanggotaan pengguna otomatis diaktifkan.');
                } else {
                    // Reject payment
                    $stmtPay = $db->prepare("UPDATE payments SET status = 'Rejected' WHERE id = ?");
                    $stmtPay->execute([$id]);
                    $db->commit();
                    $this->setFlash('success', 'Pembayaran telah ditolak.');
                }
            } catch (\Exception $e) {
                if ($db->inTransaction()) $db->rollBack();
                $this->setFlash('error', 'Gagal memproses verifikasi pembayaran: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/membership&tab=payments');
    }

    public function storeCertificate(): void {
        $this->requirePost();
        $this->verifyCsrf();

        $memberId = (int)($_POST['member_id'] ?? 0);
        $titleEn = trim((string)($_POST['title_en'] ?? ''));
        $titleId = trim((string)($_POST['title_id'] ?? ''));
        $issueDate = trim((string)($_POST['issue_date'] ?? date('Y-m-d')));
        $certNo = trim((string)($_POST['certificate_number'] ?? ''));

        if ($memberId < 1 || $titleEn === '') {
            $this->setFlash('error', 'Anggota penerima dan judul kegiatan sertifikat wajib diisi.');
            $this->redirect('index.php?page=admin/membership&tab=certificates');
        }

        if ($certNo === '') {
            $certNo = 'INI-CERT-' . date('Y') . '-' . sprintf('%05d', rand(100, 99999));
        }

        $db = Model::connection();
        if ($db) {
            try {
                $qrUrl = 'verify.php?cert=' . urlencode($certNo);
                $stmt = $db->prepare("
                    INSERT INTO certificates (certificate_number, member_id, title_en, title_id, issue_date, qr_verification_url)
                    VALUES (?, ?, ?, ?, ?, ?)
                ");
                $stmt->execute([$certNo, $memberId, $titleEn, $titleId ?: $titleEn, $issueDate, $qrUrl]);
                $this->setFlash('success', "Sertifikat resmi '$certNo' berhasil diterbitkan dan langsung terverifikasi.");
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menerbitkan sertifikat: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/membership&tab=certificates');
    }

    public function deleteCertificate(int $id): void {
        $this->requirePost();
        $this->verifyCsrf();

        $db = Model::connection();
        if ($db) {
            try {
                $db->prepare("DELETE FROM certificates WHERE id = ?")->execute([$id]);
                $this->setFlash('success', 'Sertifikat berhasil dihapus.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menghapus sertifikat.');
            }
        }
        $this->redirect('index.php?page=admin/membership&tab=certificates');
    }

    public function exportMembers(): void {
        $db = Model::connection();
        if (!$db) {
            die("Database connection unavailable.");
        }

        $stmt = $db->query("
            SELECT m.*, u.name as user_name, u.email, u.phone as user_phone,
                   ms.status AS membership_status, ms.start_date, ms.expiry_date,
                   mt.name_id as type_name_id, mt.name_en as type_name_en, mt.annual_fee_idr
            FROM members m 
            JOIN users u ON u.id = m.user_id 
            LEFT JOIN memberships ms ON ms.member_id = m.id 
            LEFT JOIN membership_types mt ON mt.id = ms.membership_type_id 
            ORDER BY m.id DESC
        ");
        $members = $stmt->fetchAll();

        $filename = 'laporan_anggota_ini_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // Output UTF-8 BOM for Microsoft Excel compatibility
        fwrite($out, "\xEF\xBB\xBF");

        // Header Row
        fputcsv($out, [
            'No. KTA',
            'Nama Lengkap',
            'Gelar Akademik',
            'Email',
            'Nomor Telepon',
            'Institusi / RS',
            'Departemen',
            'Posisi / Jabatan',
            'Spesialisasi / Keahlian',
            'Tingkat Keanggotaan',
            'Biaya Iuran Tahunan (IDR)',
            'Masa Berlaku Mulai',
            'Masa Berlaku Berakhir',
            'Status Keanggotaan',
            'Tanggal Terdaftar'
        ]);

        foreach ($members as $m) {
            fputcsv($out, [
                $m['member_number'] ?? '-',
                $m['full_name'] ?? $m['user_name'],
                $m['academic_title'] ?? '-',
                $m['email'] ?? '-',
                $m['phone'] ?? $m['user_phone'] ?? '-',
                $m['institution'] ?? '-',
                $m['department'] ?? '-',
                $m['position'] ?? '-',
                $m['field_of_expertise'] ?? '-',
                $m['type_name_id'] ?? $m['type_name_en'] ?? 'Reguler',
                number_format((float)($m['annual_fee_idr'] ?? 0), 0, ',', '.'),
                !empty($m['start_date']) ? date('d/m/Y', strtotime($m['start_date'])) : '-',
                !empty($m['expiry_date']) ? date('d/m/Y', strtotime($m['expiry_date'])) : '-',
                ucfirst((string)($m['membership_status'] ?? 'Pending')),
                !empty($m['created_at']) ? date('d/m/Y H:i', strtotime($m['created_at'])) : '-'
            ]);
        }

        fclose($out);
        exit;
    }

    public function exportPayments(): void {
        $db = Model::connection();
        if (!$db) {
            die("Database connection unavailable.");
        }

        $stmt = $db->query("
            SELECT p.*, u.name as user_name, u.email as user_email,
                   mt.name_id as tier_name_id, mt.name_en as tier_name_en
            FROM payments p
            JOIN users u ON p.user_id = u.id
            LEFT JOIN membership_types mt ON p.membership_type_id = mt.id
            ORDER BY p.id DESC
        ");
        $payments = $stmt->fetchAll();

        $filename = 'laporan_pembayaran_ini_' . date('Ymd_His') . '.csv';

        header('Content-Type: text/csv; charset=UTF-8');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Pragma: no-cache');
        header('Expires: 0');

        $out = fopen('php://output', 'w');
        // Output UTF-8 BOM for Microsoft Excel compatibility
        fwrite($out, "\xEF\xBB\xBF");

        // Header Row
        fputcsv($out, [
            'No. Invoice',
            'Nama Pembayar',
            'Email',
            'Deskripsi Tagihan',
            'Paket Keanggotaan',
            'Nominal (IDR)',
            'Metode Pembayaran',
            'Status Transaksi',
            'Tanggal Tagihan Dibuat',
            'Tanggal Pelunasan (Paid At)'
        ]);

        foreach ($payments as $p) {
            fputcsv($out, [
                $p['invoice_no'],
                $p['user_name'] ?? '-',
                $p['user_email'] ?? '-',
                $p['description'],
                $p['tier_name_id'] ?? $p['tier_name_en'] ?? '-',
                number_format((float)$p['amount'], 0, ',', '.'),
                $p['payment_method'],
                ucfirst((string)$p['status']),
                !empty($p['created_at']) ? date('d/m/Y H:i', strtotime($p['created_at'])) : '-',
                !empty($p['paid_at']) ? date('d/m/Y H:i', strtotime($p['paid_at'])) : '-'
            ]);
        }

        fclose($out);
        exit;
    }
}
