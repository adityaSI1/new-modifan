<?php
namespace App\Models;

use App\Core\Model;

class ContactMessage extends Model {
    protected static string $table = 'contact_messages';

    public static function search(string $query = '', string $status = ''): array {
        $db = static::db();
        if (!$db) return [];
        $sql = 'SELECT * FROM contact_messages';
        $params = [];
        $where = [];
        if ($query !== '') {
            $where[] = '(full_name LIKE ? OR email LIKE ? OR subject LIKE ? OR message LIKE ?)';
            $like = '%' . $query . '%';
            $params = [$like, $like, $like, $like];
        }
        if (in_array($status, ['New', 'Read', 'Replied'], true)) {
            $where[] = 'status = ?';
            $params[] = $status;
        }
        if ($where) $sql .= ' WHERE ' . implode(' AND ', $where);
        $sql .= ' ORDER BY created_at DESC';
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
