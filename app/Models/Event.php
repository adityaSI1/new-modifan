<?php
namespace App\Models;

use App\Core\Model;

class Event extends Model
{
    protected static string $table = 'events';

    public static function getAll(string $search = ''): array
    {
        $db = static::db();
        if (!$db) return [];
        $sql = 'SELECT * FROM events';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE title_en LIKE ? OR title_id LIKE ? OR location LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term, $term];
        }
        $sql .= ' ORDER BY event_date ASC, id DESC';
        try {
            $stmt = $db->prepare($sql);
            $stmt->execute($params);
            return $stmt->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
