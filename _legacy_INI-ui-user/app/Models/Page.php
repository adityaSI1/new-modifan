<?php
namespace App\Models;

use App\Core\Model;

class Page extends Model
{
    protected static string $table = 'pages';

    public static function getAll(string $search = ''): array
    {
        $db = static::connection();
        if (!$db) return [];
        $sql = 'SELECT * FROM pages';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE title_en LIKE ? OR title_id LIKE ? OR slug LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term, $term];
        }
        $sql .= ' ORDER BY updated_at DESC, id DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
