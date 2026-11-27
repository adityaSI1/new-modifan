<?php
namespace App\Models;

use App\Core\Model;

class User extends Model {
    protected static string $table = 'users';

    public static function findByEmail(string $email): ?array {
        $db = static::db();
        if (!$db) return null;
        try {
            $stmt = $db->prepare("
                SELECT u.*, 
                       COALESCE(u.institution, m.institution, '') as institution,
                       COALESCE(u.phone, m.phone, '') as phone,
                       r.name as role_name, 
                       r.slug as role_slug 
                FROM users u
                LEFT JOIN roles r ON u.role_id = r.id
                LEFT JOIN members m ON u.id = m.user_id
                WHERE u.email = ? LIMIT 1
            ");
            $stmt->execute([$email]);
            $res = $stmt->fetch();
            return $res ?: null;
        } catch (\Exception $e) {
            try {
                $stmt = $db->prepare("
                    SELECT u.*, r.name as role_name, r.slug as role_slug 
                    FROM users u
                    LEFT JOIN roles r ON u.role_id = r.id
                    WHERE u.email = ? LIMIT 1
                ");
                $stmt->execute([$email]);
                $res = $stmt->fetch();
                return $res ?: null;
            } catch (\Exception $e2) {
                return null;
            }
        }
    }

    public static function allWithRoles(): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->query("
                SELECT u.*, 
                       COALESCE(u.institution, m.institution, '') as institution,
                       COALESCE(u.phone, m.phone, '') as phone,
                       r.name as role_name, 
                       r.slug as role_slug 
                FROM users u
                LEFT JOIN roles r ON u.role_id = r.id
                LEFT JOIN members m ON u.id = m.user_id
                ORDER BY u.id ASC
            ");
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            try {
                $stmt = $db->query("
                    SELECT u.*, r.name as role_name, r.slug as role_slug 
                    FROM users u
                    LEFT JOIN roles r ON u.role_id = r.id
                    ORDER BY u.id ASC
                ");
                return $stmt->fetchAll();
            } catch (\Exception $e2) {
                return [];
            }
        }
    }

    public static function getRoles(): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->query("SELECT * FROM roles ORDER BY id ASC");
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }
}
