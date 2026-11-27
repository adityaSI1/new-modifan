<?php
namespace App\Models;

use App\Core\Model;

class Certificate extends Model {
    protected static string $table = 'certificates';

    public static function getUserCertificates(int $userId): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->prepare("
                SELECT c.*, 
                       COALESCE(e.title_en, c.title_en) as event_title_en, 
                       COALESCE(e.title_id, c.title_id) as event_title_id, 
                       COALESCE(e.event_date, c.issue_date) as event_date,
                       m.full_name as recipient_name,
                       m.institution
                FROM certificates c
                JOIN members m ON c.member_id = m.id
                LEFT JOIN event_registrations er ON c.event_registration_id = er.id
                LEFT JOIN events e ON er.event_id = e.id
                WHERE m.user_id = ?
                ORDER BY c.issue_date DESC, c.id DESC
            ");
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function allWithDetails(): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->query("
                SELECT c.*, 
                       u.name as user_name, u.email as user_email,
                       m.institution,
                       COALESCE(e.title_en, c.title_en) as event_title
                FROM certificates c
                JOIN members m ON c.member_id = m.id
                JOIN users u ON m.user_id = u.id
                LEFT JOIN event_registrations er ON c.event_registration_id = er.id
                LEFT JOIN events e ON er.event_id = e.id
                ORDER BY c.id DESC
            ");
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function findByCode(string $code): ?array {
        $db = static::db();
        if (!$db) return null;
        try {
            $stmt = $db->prepare("
                SELECT c.*, 
                       u.name as user_name, m.institution, m.member_number,
                       COALESCE(e.title_en, c.title_en) as event_title_en, 
                       COALESCE(e.title_id, c.title_id) as event_title_id, 
                       COALESCE(e.event_date, c.issue_date) as event_date
                FROM certificates c
                JOIN members m ON c.member_id = m.id
                JOIN users u ON m.user_id = u.id
                LEFT JOIN event_registrations er ON c.event_registration_id = er.id
                LEFT JOIN events e ON er.event_id = e.id
                WHERE c.certificate_number = ? OR c.qr_verification_url LIKE ?
                LIMIT 1
            ");
            $stmt->execute([$code, '%' . $code . '%']);
            $res = $stmt->fetch();
            return $res ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function issue(array $data): ?int {
        if (empty($data['certificate_number'])) {
            $data['certificate_number'] = 'INI-CERT-' . date('Y') . '-' . sprintf('%05d', rand(100, 99999));
        }
        if (empty($data['qr_verification_url'])) {
            $data['qr_verification_url'] = 'verify.php?cert=' . $data['certificate_number'];
        }
        return static::create($data);
    }
}
