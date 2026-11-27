<?php
namespace App\Models;

use App\Core\Model;

class Category extends Model {
    protected static string $table = 'categories';

    public static function getForArticles(): array {
        return static::where('type', 'article');
    }

    public static function getForEvents(): array {
        return static::where('type', 'event');
    }
}
