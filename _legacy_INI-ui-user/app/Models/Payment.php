<?php
namespace App\Models;

use App\Core\Model;

class Payment extends Model {
    protected static string $table = 'payments';

    public static function getUserInvoices(int $userId): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->prepare("
                SELECT p.*, mt.name_en as tier_name_en, mt.name_id as tier_name_id 
                FROM payments p
                LEFT JOIN membership_types mt ON p.membership_type_id = mt.id
                WHERE p.user_id = ?
                ORDER BY p.id DESC
            ");
            $stmt->execute([$userId]);
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function allWithUser(): array {
        $db = static::db();
        if (!$db) return [];
        try {
            $stmt = $db->query("
                SELECT p.*, u.name as user_name, u.email as user_email,
                       mt.name_en as tier_name_en, mt.name_id as tier_name_id
                FROM payments p
                JOIN users u ON p.user_id = u.id
                LEFT JOIN membership_types mt ON p.membership_type_id = mt.id
                ORDER BY p.id DESC
            ");
            return $stmt->fetchAll();
        } catch (\Exception $e) {
            return [];
        }
    }

    public static function createInvoice(int $userId, int $typeId, float $amount, string $description): ?int {
        $invoiceNo = 'INV-' . date('Y') . '-' . sprintf('%05d', rand(100, 99999));
        $qrData = '00020101021226580014ID.LINKAJA.WWW01189360091100' . date('Y') . sprintf('%05d', rand(100, 99999)) . '5204599953033605802ID5914INI_MEMBERSHIP6007JAKARTA61051034062070703A016304E8A9';
        
        return static::create([
            'invoice_no' => $invoiceNo,
            'user_id' => $userId,
            'membership_type_id' => $typeId,
            'amount' => $amount,
            'payment_method' => 'QRIS',
            'qr_code_data' => $qrData,
            'description' => $description,
            'status' => 'Pending',
        ]);
    }
}
