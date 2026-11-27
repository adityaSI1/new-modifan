<?php
namespace App\Models;

use App\Core\Model;

class News extends Model {
    protected static string $table = 'news';

    public static function getAll(string $search = '', string $status = '', string $category = ''): array {
        $db = static::db();
        if (!$db) return [];
        $conditions = [];
        $params = [];
        if ($search !== '') {
            $conditions[] = '(n.title_en LIKE ? OR n.title_id LIKE ? OR n.author LIKE ?)';
            $term = '%' . $search . '%';
            $params[] = $term;
            $params[] = $term;
            $params[] = $term;
        }
        if ($status !== '') {
            $conditions[] = 'n.status = ?';
            $params[] = $status;
        }
        if ($category !== '') {
            $conditions[] = 'n.category = ?';
            $params[] = $category;
        }
        $where = $conditions ? ' WHERE ' . implode(' AND ', $conditions) : '';
        $stmt = $db->prepare("SELECT n.*, c.name_en as category_name FROM news n LEFT JOIN categories c ON n.category_id = c.id{$where} ORDER BY n.publish_date DESC");
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function getById(int $id): ?array {
        $db = static::db();
        if (!$db) return null;
        $stmt = $db->prepare("SELECT * FROM news WHERE id = ? LIMIT 1");
        $stmt->execute([$id]);
        $res = $stmt->fetch();
        return $res ?: null;
    }

    public static function create(array $data): ?int {
        $db = static::db();
        if (!$db) return null;

        $sql = "INSERT INTO news (title_en, title_id, slug, category_id, category, publish_date, author, excerpt_en, excerpt_id, content_en, content_id, image, is_featured, status) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $db->prepare($sql);
        $ok = $stmt->execute([
            $data['title_en'],
            $data['title_id'] ?? '',
            $data['slug'],
            $data['category_id'] ?? null,
            $data['category'] ?? 'NEWS',
            $data['publish_date'] ?? date('Y-m-d'),
            $data['author'] ?? 'Admin',
            $data['excerpt_en'] ?? '',
            $data['excerpt_id'] ?? '',
            $data['content_en'] ?? '',
            $data['content_id'] ?? '',
            $data['image'] ?? null,
            !empty($data['is_featured']) ? 1 : 0,
            $data['status'] ?? 'published'
        ]);

        return $ok ? (int) $db->lastInsertId() : null;
    }

    public static function update($id, array $data): bool {
        $db = static::db();
        if (!$db) return false;

        $sql = "UPDATE news SET 
                title_en = ?, title_id = ?, slug = ?, category_id = ?, category = ?, 
                publish_date = ?, author = ?, excerpt_en = ?, excerpt_id = ?, 
                content_en = ?, content_id = ?, image = ?, is_featured = ?, status = ?
                WHERE id = ?";

        $stmt = $db->prepare($sql);
        return $stmt->execute([
            $data['title_en'],
            $data['title_id'] ?? '',
            $data['slug'],
            $data['category_id'] ?? null,
            $data['category'] ?? 'NEWS',
            $data['publish_date'] ?? date('Y-m-d'),
            $data['author'] ?? 'Admin',
            $data['excerpt_en'] ?? '',
            $data['excerpt_id'] ?? '',
            $data['content_en'] ?? '',
            $data['content_id'] ?? '',
            $data['image'] ?? null,
            !empty($data['is_featured']) ? 1 : 0,
            $data['status'] ?? 'published',
            $id
        ]);
    }

    public static function delete($id): bool {
        $db = static::db();
        if (!$db) return false;
        $stmt = $db->prepare("DELETE FROM news WHERE id = ?");
        return $stmt->execute([$id]);
    }
}
