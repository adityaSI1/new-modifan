<?php
namespace App\Models;

use App\Core\Model;

class Article extends Model {
    protected static string $table = 'news';

    public static function getLatest(int $limit = 6): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->prepare("
                SELECT n.*, c.name_en as cat_name_en, c.name_id as cat_name_id 
                FROM news n
                LEFT JOIN categories c ON n.category_id = c.id
                WHERE n.status = 'published'
                ORDER BY n.publish_date DESC, n.id DESC
                LIMIT ?
            ");
            $stmt->bindValue(1, $limit, \PDO::PARAM_INT);
            $stmt->execute();
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function getFeatured(): ?array {
        $db = static::db();
        if (!$db) return null;
        try {
            $stmt = $db->query("
                SELECT n.*, c.name_en as cat_name_en, c.name_id as cat_name_id 
                FROM news n
                LEFT JOIN categories c ON n.category_id = c.id
                WHERE n.status = 'published' AND n.is_featured = 1
                ORDER BY n.publish_date DESC LIMIT 1
            ");
            $res = $stmt->fetch();
            return $res ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }

    public static function allWithCategory(): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->query("
                SELECT n.*, c.name_en as cat_name_en, c.name_id as cat_name_id 
                FROM news n
                LEFT JOIN categories c ON n.category_id = c.id
                ORDER BY n.id DESC
            ");
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function getById(int $id): ?array {
        $db = static::db();
        if (!$db || $id < 1) return null;
        try {
            $stmt = $db->prepare("
                SELECT n.*, c.name_en as cat_name_en, c.name_id as cat_name_id
                FROM news n
                LEFT JOIN categories c ON n.category_id = c.id
                WHERE n.id = ?
                LIMIT 1
            ");
            $stmt->execute([$id]);
            $article = $stmt->fetch();
            return $article ?: null;
        } catch (\Exception $e) {
            return null;
        }
    }
}
