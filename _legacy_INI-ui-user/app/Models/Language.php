<?php
namespace App\Models;

use App\Core\Model;

class Language extends Model
{
    protected static string $table = 'languages';

    public static function ensureDefaults(): void
    {
        $db = static::connection();
        if (!$db) {
            return;
        }

        $languages = [
            ['English', 'English', 'EN', 1],
            ['Indonesian', 'Bahasa Indonesia', 'ID', 0],
        ];
        $stmt = $db->prepare(
            "INSERT INTO languages (name, native_name, code, is_default, status)
             VALUES (?, ?, ?, ?, 'Active')
             ON DUPLICATE KEY UPDATE
                name = VALUES(name),
                native_name = VALUES(native_name),
                status = 'Active'"
        );
        foreach ($languages as $language) {
            $stmt->execute($language);
        }
        $db->exec("UPDATE languages SET is_default = CASE WHEN code = 'EN' THEN 1 ELSE 0 END WHERE code IN ('EN', 'ID')");
    }

    public static function getAll(string $search = ''): array
    {
        $db = static::connection();
        if (!$db) return [];
        self::ensureDefaults();
        $sql = 'SELECT * FROM languages';
        $params = [];
        if ($search !== '') {
            $sql .= ' WHERE name LIKE ? OR code LIKE ? OR native_name LIKE ?';
            $term = '%' . $search . '%';
            $params = [$term, $term, $term];
        }
        $sql .= ' ORDER BY is_default DESC, name ASC';
        $stmt = $db->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }
}
