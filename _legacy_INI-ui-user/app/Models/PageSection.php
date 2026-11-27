<?php
namespace App\Models;

use App\Core\Model;

class PageSection extends Model
{
    protected static string $table = 'page_sections';

    public static function forPage(int $pageId): array
    {
        $db = static::connection();
        if (!$db) return [];
        $stmt = $db->prepare('SELECT * FROM page_sections WHERE page_id = ? ORDER BY sort_order ASC, id ASC');
        $stmt->execute([$pageId]);
        return $stmt->fetchAll();
    }

    public static function replaceForPage(int $pageId, array $sections): bool
    {
        $db = static::connection();
        if (!$db) return false;

        try {
            $db->beginTransaction();
            $delete = $db->prepare('DELETE FROM page_sections WHERE page_id = ?');
            $delete->execute([$pageId]);
            $insert = $db->prepare(
                'INSERT INTO page_sections
                (page_id, section_key, section_type, title, content_data, is_visible, sort_order)
                VALUES (?, ?, ?, ?, ?, ?, ?)'
            );
            foreach ($sections as $order => $section) {
                $key = preg_replace('/[^a-z0-9_-]/i', '', (string)($section['key'] ?? ''));
                $title = trim((string)($section['title'] ?? ''));
                if ($key === '' || $title === '') continue;
                $content = is_array($section['content'] ?? null) ? $section['content'] : [];
                $insert->execute([
                    $pageId,
                    $key,
                    trim((string)($section['type'] ?? 'Content')),
                    $title,
                    json_encode($content, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
                    !empty($section['visible']) ? 1 : 0,
                    $order,
                ]);
            }
            $db->commit();
            return true;
        } catch (\Throwable $e) {
            if ($db->inTransaction()) $db->rollBack();
            error_log('Page sections save error: ' . $e->getMessage());
            return false;
        }
    }
}
