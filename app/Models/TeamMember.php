<?php
namespace App\Models;

use App\Core\Model;

class TeamMember extends Model
{
    protected static string $table = 'team_members';

    public static function getAll(string $search = ''): array
    {
        $db = static::connection();
        if (!$db) return [];
        $sql = 'SELECT tm.*, p.title_en AS position_title FROM team_members tm
                LEFT JOIN positions p ON p.id = tm.position_id';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE tm.name LIKE ? OR p.title_en LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term];
        }
        $sql .= ' ORDER BY tm.sort_order ASC, tm.id DESC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function positions(): array
    {
        $db = static::connection();
        if (!$db) return [];
        return $db->query('SELECT * FROM positions ORDER BY level ASC, title_en ASC')->fetchAll();
    }

    public static function createPosition(string $title): ?int
    {
        $db = static::connection();
        if (!$db || $title === '') return null;
        $stmt = $db->prepare('INSERT INTO positions (title_en, title_id, level) VALUES (?, ?, 0)');
        $stmt->execute([$title, $title]);
        return (int)$db->lastInsertId();
    }
}
