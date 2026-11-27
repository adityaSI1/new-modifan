<?php
namespace App\Models;

use App\Core\Model;

class Publication extends Model
{
    protected static string $table = 'publications';

    public static function getAll(string $search = ''): array
    {
        $db = static::db();
        if (!$db) return [];
        $sql = 'SELECT * FROM publications';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE title_en LIKE ? OR title_id LIKE ? OR authors LIKE ? OR journal_name LIKE ? OR abstract_en LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term, $term, $term, $term];
        }
        $sql .= ' ORDER BY is_featured DESC, publish_date DESC, id DESC';
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
