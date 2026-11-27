<?php
namespace App\Models;

use App\Core\Model;

class Membership extends Model {
    protected static string $table = 'membership_types';

    public static function getActiveTypes(): array {
        return static::where('status', 'active');
    }

    public static function getMemberDetails(int $userId): ?array {
        $db = static::db();
        if (!$db) return null;
        try {
            $stmt = $db->prepare("
                SELECT m.*, u.name as user_name, u.email, u.status as user_status,
                       ms.start_date, ms.expiry_date, ms.status as membership_status,
                       mt.name_en as tier_name_en, mt.name_id as tier_name_id, mt.annual_fee_idr
                FROM members m
                JOIN users u ON m.user_id = u.id
                LEFT JOIN memberships ms ON ms.member_id = m.id
                LEFT JOIN membership_types mt ON ms.membership_type_id = mt.id
                WHERE m.user_id = ?
                ORDER BY ms.id DESC LIMIT 1
            ");
            $stmt->execute([$userId]);
            $res = $stmt->fetch();
            return $res ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function findByUserId(int $userId): ?array {
        return static::getMemberDetails($userId);
    }

    public static function findByMemberNumber(string $memberNumber): ?array {
        $db = static::db();
        if (!$db) return null;
        try {
            $stmt = $db->prepare("
                SELECT m.*, u.name as user_name, u.email,
                       ms.start_date, ms.expiry_date, ms.status as membership_status,
                       mt.name_en as tier_name_en, mt.name_id as tier_name_id
                FROM members m
                JOIN users u ON m.user_id = u.id
                LEFT JOIN memberships ms ON ms.member_id = m.id
                LEFT JOIN membership_types mt ON ms.membership_type_id = mt.id
                WHERE m.member_number = ? OR m.qr_code_hash = ?
                LIMIT 1
            ");
            $stmt->execute([$memberNumber, $memberNumber]);
            $res = $stmt->fetch();
            return $res ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
