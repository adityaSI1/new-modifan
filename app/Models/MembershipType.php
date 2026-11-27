<?php
namespace App\Models;

use App\Core\Model;

class MembershipType extends Model
{
    protected static string $table = 'membership_types';

    public static function getActive(): array
    {
        $db = static::db();
        if (!$db) return [];
        try {
            return $db->query("SELECT * FROM membership_types WHERE status = 'active' ORDER BY annual_fee_idr DESC, id ASC")->fetchAll();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
