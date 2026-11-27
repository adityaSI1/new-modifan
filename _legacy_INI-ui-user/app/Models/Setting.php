<?php
namespace App\Models;

use App\Core\Model;

class Setting extends Model
{
    protected static string $table = 'settings';

    public static function values(): array
    {
        $result = [];
        foreach (static::all('setting_key ASC') as $row) {
            $result[$row['setting_key']] = $row['setting_value'];
        }
        return $result;
    }

    public static function get(string $key, $default = null): mixed
    {
        $existing = static::firstWhere('setting_key', $key);
        return $existing ? $existing['setting_value'] : $default;
    }

    public static function put(string $key, string $value): bool
    {
        $existing = static::firstWhere('setting_key', $key);
        return $existing
            ? static::update((int)$existing['id'], ['setting_value' => $value])
            : static::create(['setting_key' => $key, 'setting_value' => $value]) !== null;
    }
}
