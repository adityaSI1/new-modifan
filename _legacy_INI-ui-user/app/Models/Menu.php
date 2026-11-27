<?php
namespace App\Models;

use App\Core\Model;

class Menu extends Model {
    protected static string $table = 'menus';

    public static function getActiveMenus(): array {
        $db = static::db();
        if (!$db) {
            // Default fallback if DB is offline
            return [
                ['id' => 1, 'title_en' => 'Home', 'title_id' => 'Beranda', 'url' => 'index.php', 'parent_id' => null],
                ['id' => 2, 'title_en' => 'About INI', 'title_id' => 'Tentang INI', 'url' => 'about.php', 'parent_id' => null],
                ['id' => 3, 'title_en' => 'Leadership', 'title_id' => 'Pimpinan', 'url' => 'leadership.php', 'parent_id' => null],
                ['id' => 4, 'title_en' => 'Membership', 'title_id' => 'Keanggotaan', 'url' => 'membership.php', 'parent_id' => null],
                ['id' => 5, 'title_en' => 'Events & Meetings', 'title_id' => 'Kegiatan & Pertemuan', 'url' => 'events.php', 'parent_id' => null],
                ['id' => 6, 'title_en' => 'Science & Education', 'title_id' => 'Sains & Edukasi', 'url' => 'science-education.php', 'parent_id' => null],
                ['id' => 7, 'title_en' => 'News & Media', 'title_id' => 'Berita & Media', 'url' => 'news-media.php', 'parent_id' => null],
                ['id' => 8, 'title_en' => 'Contact', 'title_id' => 'Kontak', 'url' => 'contact.php', 'parent_id' => null],
            ];
        }
        try {
            $stmt = $db->query("SELECT * FROM menus WHERE is_active = 1 ORDER BY sort_order ASC, id ASC");
            $menus = $stmt->fetchAll();
            return !empty($menus) ? $menus : self::getDefaultMenus();
        } catch (\Exception $e) {
            return self::getDefaultMenus();
        }
    }

    public static function getDefaultMenus(): array {
        return [
            ['id' => 1, 'title_en' => 'Home', 'title_id' => 'Beranda', 'url' => 'index.php'],
            ['id' => 2, 'title_en' => 'About INI', 'title_id' => 'Tentang INI', 'url' => 'about.php'],
            ['id' => 3, 'title_en' => 'Leadership', 'title_id' => 'Pimpinan', 'url' => 'leadership.php'],
            ['id' => 4, 'title_en' => 'Membership', 'title_id' => 'Keanggotaan', 'url' => 'membership.php'],
            ['id' => 5, 'title_en' => 'Events & Meetings', 'title_id' => 'Kegiatan & Pertemuan', 'url' => 'events.php'],
            ['id' => 6, 'title_en' => 'Science & Education', 'title_id' => 'Sains & Edukasi', 'url' => 'science-education.php'],
            ['id' => 7, 'title_en' => 'News & Media', 'title_id' => 'Berita & Media', 'url' => 'news-media.php'],
            ['id' => 8, 'title_en' => 'Contact', 'title_id' => 'Kontak', 'url' => 'contact.php'],
        ];
    }
}
