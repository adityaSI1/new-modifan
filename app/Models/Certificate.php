<?php
namespace App\Models;

use App\Core\Model;

class Certificate extends Model {
    protected static string $table = 'certificates';

    public static function getUserCertificates(int $userId): array {
        $db = static::db();
        if (!$db) return [];
        $results = [];
        try {
            $stmt = $db->prepare("
                SELECT c.*, 
                       COALESCE(e.title_en, c.title_en) as event_title_en, 
                       COALESCE(e.title_id, c.title_id) as event_title_id, 
                       COALESCE(e.event_date, c.issue_date) as event_date,
                       COALESCE(c.recipient_name, m.full_name, u.name) as recipient_name,
                       m.institution
                FROM certificates c
                LEFT JOIN users u ON c.user_id = u.id
                LEFT JOIN members m ON (c.member_id = m.id OR m.user_id = c.user_id)
                LEFT JOIN events e ON c.event_id = e.id
                WHERE c.user_id = ? OR m.user_id = ?
                ORDER BY c.issue_date DESC, c.id DESC
            ");
            $stmt->execute([$userId, $userId]);
            $results = $stmt->fetchAll() ?: [];
        } catch (\Exception $e) {}

        // Also fetch certificates earned from LMS Course Enrollments
        try {
            $cStmt = $db->prepare("
                SELECT 
                    (10000 + ce.id) as id,
                    ce.user_id,
                    ce.certificate_code as certificate_number,
                    ce.certificate_code as verify_code,
                    COALESCE(ce.completed_at, ce.created_at) as issue_date,
                    COALESCE(ce.completed_at, ce.created_at) as event_date,
                    COALESCE(co.skp_idi, 4) as cme_points,
                    co.title_en,
                    co.title_id,
                    co.title_en as event_title_en,
                    co.title_id as event_title_id,
                    COALESCE(m.full_name, u.name) as recipient_name,
                    m.institution,
                    co.category,
                    'Valid' as status
                FROM course_enrollments ce
                JOIN courses co ON ce.course_id = co.id
                LEFT JOIN users u ON ce.user_id = u.id
                LEFT JOIN members m ON m.user_id = u.id
                WHERE ce.user_id = ? AND ce.certificate_code IS NOT NULL AND ce.certificate_code != ''
                ORDER BY ce.completed_at DESC
            ");
            $cStmt->execute([$userId]);
            $courseCerts = $cStmt->fetchAll() ?: [];
            if (!empty($courseCerts)) {
                $results = array_merge($results, $courseCerts);
            }
        } catch (\Exception $e) {}

        return $results;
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
                LEFT JOIN users u ON c.user_id = u.id
                LEFT JOIN members m ON (c.member_id = m.id OR m.user_id = c.user_id)
                LEFT JOIN events e ON c.event_id = e.id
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
                       COALESCE(u.name, c.recipient_name) as user_name,
                       m.institution, m.member_number,
                       COALESCE(e.title_en, c.title_en) as event_title_en, 
                       COALESCE(e.title_id, c.title_id) as event_title_id, 
                       COALESCE(e.event_date, c.issue_date) as event_date
                FROM certificates c
                LEFT JOIN users u ON c.user_id = u.id
                LEFT JOIN members m ON (c.member_id = m.id OR m.user_id = c.user_id)
                LEFT JOIN events e ON c.event_id = e.id
                WHERE c.certificate_number = ? OR c.verify_code = ? OR c.qr_verification_url LIKE ?
                LIMIT 1
            ");
            $stmt->execute([$code, $code, '%' . $code . '%']);
            $res = $stmt->fetch();
            if ($res) return $res;

            // Fallback: Check course enrollments & courses table
            $cStmt = $db->prepare("
                SELECT 
                    ce.certificate_code as certificate_number,
                    ce.certificate_code as verify_code,
                    ce.completed_at as issue_date,
                    ce.completed_at as event_date,
                    COALESCE(m.full_name, u.name, 'Dokter Spesialis Saraf INI') as recipient_name,
                    COALESCE(u.name, m.full_name) as user_name,
                    m.institution,
                    m.member_number,
                    co.title_en as event_title_en,
                    co.title_id as event_title_id,
                    co.title_en as title_en,
                    co.title_id as title_id,
                    co.skp_points as cme_points,
                    co.instructor_name as signatory_name,
                    co.instructor_title as signatory_title
                FROM course_enrollments ce
                JOIN courses co ON ce.course_id = co.id
                LEFT JOIN users u ON ce.user_id = u.id
                LEFT JOIN members m ON m.user_id = u.id
                WHERE ce.certificate_code = ? OR ce.certificate_code LIKE ?
                LIMIT 1
            ");
            $cStmt->execute([$code, '%' . $code . '%']);
            $cRes = $cStmt->fetch();
            return $cRes ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    /**
     * Generate 1-Click LinkedIn Add to Profile URL
     */
    public static function getLinkedInShareUrl(array $cert): string {
        $title = $cert['title_id'] ?? ($cert['title_en'] ?? ($cert['event_title_id'] ?? ($cert['event_title_en'] ?? 'INI Accredited CME Certification')));
        $certCode = $cert['certificate_number'] ?? ($cert['verify_code'] ?? 'INI-CERT-2026');
        $issueYear = !empty($cert['issue_date']) ? date('Y', strtotime($cert['issue_date'])) : date('Y');
        $issueMonth = !empty($cert['issue_date']) ? date('n', strtotime($cert['issue_date'])) : date('n');
        $verifyUrl = BASE_URL . 'verify?cert=' . urlencode($certCode);

        $params = [
            'startTask' => 'CERTIFICATION_NAME',
            'name' => $title,
            'organizationName' => 'Indonesian Neuroscience Institute (INI)',
            'issueYear' => $issueYear,
            'issueMonth' => $issueMonth,
            'certUrl' => $verifyUrl,
            'certId' => $certCode
        ];

        return 'https://www.linkedin.com/profile/add?' . http_build_query($params);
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

