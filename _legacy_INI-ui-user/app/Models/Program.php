<?php
namespace App\Models;

use App\Core\Model;

class Program extends Model
{
    protected static string $table = 'programs';

    public static function getAll(string $search = ''): array
    {
        $db = static::db();
        if (!$db) return [];
        $sql = 'SELECT * FROM programs';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE title_en LIKE ? OR title_id LIKE ? OR category LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term, $term];
        }
        $sql .= ' ORDER BY id DESC';
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
