<?php
namespace App\Models;

use App\Core\Model;
use App\Core\Database;
use PDO;

class OfficialLetter extends Model {
    protected static string $table = 'official_letters';

    /**
     * Get all letters belonging to a specific user or member
     */
    public static function getUserLetters(int $userId): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->prepare("
                SELECT l.*, 
                       u.name as user_name, u.email as user_email,
                       m.member_number, m.institution, m.position, m.academic_title
                FROM official_letters l
                LEFT JOIN users u ON l.user_id = u.id
                LEFT JOIN members m ON (l.member_id = m.id OR m.user_id = l.user_id)
                WHERE l.user_id = ? OR m.user_id = ?
                ORDER BY l.issue_date DESC, l.id DESC
            ");
            $stmt->execute([$userId, $userId]);
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("OfficialLetter::getUserLetters Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Get all letters with member and user details for Admin Management
     */
    public static function allWithDetails(): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->query("
                SELECT l.*, 
                       u.name as user_name, u.email as user_email,
                       m.member_number, m.institution, m.position, m.academic_title
                FROM official_letters l
                LEFT JOIN users u ON l.user_id = u.id
                LEFT JOIN members m ON (l.member_id = m.id OR m.user_id = l.user_id)
                ORDER BY l.id DESC
            ");
            return $stmt->fetchAll(PDO::FETCH_ASSOC);
        } catch (\Exception $e) {
            error_log("OfficialLetter::allWithDetails Error: " . $e->getMessage());
            return [];
        }
    }

    /**
     * Find letter by verify code or letter number
     */
    public static function findByCodeOrNumber(string $query): ?array {
        $db = static::db();
        if (!$db) return null;
        try {
            $stmt = $db->prepare("
                SELECT l.*, 
                       u.name as user_name, u.email as user_email,
                       m.member_number, m.institution, m.position, m.academic_title
                FROM official_letters l
                LEFT JOIN users u ON l.user_id = u.id
                LEFT JOIN members m ON (l.member_id = m.id OR m.user_id = l.user_id)
                WHERE l.verify_code = ? OR l.letter_number = ?
                LIMIT 1
            ");
            $stmt->execute([$query, $query]);
            $res = $stmt->fetch(PDO::FETCH_ASSOC);
            return $res ?: null;
        } catch (\Exception $e) {
            error_log("OfficialLetter::findByCodeOrNumber Error: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Generate the next official letter number
     * Format: {INDEX}/SKET-ANGGOTA/INI-PUSAT/{ROMAN_MONTH}/{YEAR}
     */
    public static function generateNextNumber(string $type = 'good_standing'): string {
        $db = static::db();
        $count = 1;
        if ($db) {
            try {
                $stmt = $db->query("SELECT COUNT(*) FROM official_letters");
                $count = (int)$stmt->fetchColumn() + 1;
            } catch (\Exception $e) {}
        }

        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV', 5 => 'V', 6 => 'VI',
            7 => 'VII', 8 => 'VIII', 9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII'
        ];
        $month = $romanMonths[(int)date('n')] ?? 'X';
        $year = date('Y');

        $prefix = match($type) {
            'research_recommendation' => 'REK-RISET',
            'ethics_clearance' => 'SKET-ETIK',
            'appointment' => 'SK-PENGURUS',
            default => 'SKET-ANGGOTA'
        };

        return sprintf("%03d/%s/INI-PUSAT/%s/%s", $count, $prefix, $month, $year);
    }

    /**
     * Generate a unique verification code
     */
    public static function generateVerifyCode(): string {
        $rand = strtoupper(substr(bin2hex(random_bytes(3)), 0, 5));
        return 'INI-LTR-' . date('Y') . '-' . $rand;
    }
}
