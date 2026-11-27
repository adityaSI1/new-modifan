<?php
namespace App\Models;

use App\Core\Model;

class Gallery extends Model
{
    protected static string $table = 'gallery';

    public static function getAll(string $search = ''): array
    {
        $db = static::connection();
        if (!$db) return [];
        $sql = 'SELECT * FROM gallery';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE title LIKE ? OR file_type LIKE ? OR file_path LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term, $term];
        }
        $sql .= ' ORDER BY uploaded_at DESC, id DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
