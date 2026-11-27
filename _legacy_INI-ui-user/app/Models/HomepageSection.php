<?php
namespace App\Models;

use App\Core\Model;

class HomepageSection extends Model
{
    protected static string $table = 'homepage_sections';

    public static function ordered(): array
    {
        return static::all('sort_order ASC, id ASC');
    }

    public static function saveSection(string $key, array $data): bool
    {
        $existing = static::firstWhere('section_key', $key);
        $payload = [
            'title_en' => $data['title_en'] ?? null,
            'title_id' => $data['title_id'] ?? null,
            'subtitle_en' => $data['subtitle_en'] ?? null,
            'subtitle_id' => $data['subtitle_id'] ?? null,
            'content_data' => json_encode($data['content_data'] ?? [], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
            'is_visible' => !empty($data['is_visible']) ? 1 : 0,
            'sort_order' => (int)($data['sort_order'] ?? 0),
        ];
        return $existing
            ? static::update((int)$existing['id'], $payload)
            : static::create(array_merge(['section_key' => $key], $payload)) !== null;
    }
}
