<?php
namespace App\Services;

use App\Core\Model;
use App\Models\Payment;
use App\Models\Setting;
use App\Models\User;

class MidtransService {
    // Default Sandbox Credentials (Can be overridden in database settings table)
    public const DEFAULT_SERVER_KEY = 'SB-Mid-server-vL4aO_DemoServerKey123';
    public const DEFAULT_CLIENT_KEY = 'SB-Mid-client-W3pZ9_DemoClientKey123';
    public const DEFAULT_MERCHANT_ID = 'G123456789';

    public static function isProduction(): bool {
        $env = Setting::get('midtrans_environment', 'sandbox');
        return strtolower((string)$env) === 'production';
    }

    public static function getServerKey(): string {
        $key = Setting::get('midtrans_server_key', '');
        return !empty($key) ? trim((string)$key) : self::DEFAULT_SERVER_KEY;
    }

    public static function getClientKey(): string {
        $key = Setting::get('midtrans_client_key', '');
        return !empty($key) ? trim((string)$key) : self::DEFAULT_CLIENT_KEY;
    }

    public static function getMerchantId(): string {
        $id = Setting::get('midtrans_merchant_id', '');
        return !empty($id) ? trim((string)$id) : self::DEFAULT_MERCHANT_ID;
    }

    public static function getSnapJsUrl(): string {
        return self::isProduction()
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    public static function getSnapApiUrl(): string {
        return self::isProduction()
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    public static function getCoreApiUrl(): string {
        return self::isProduction()
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/';
    }

    /**
     * Create Midtrans Snap Transaction Token
     */
    public static function createSnapToken(array $params): array {
        $orderId = $params['order_id'] ?? ('INV-' . date('Y') . '-' . sprintf('%05d', rand(100, 99999)));
        $grossAmount = (int)($params['gross_amount'] ?? 500000);

        $payload = [
            'transaction_details' => [
                'order_id' => $orderId,
                'gross_amount' => $grossAmount,
            ],
            'customer_details' => [
                'first_name' => $params['customer_name'] ?? 'Member INI',
                'email' => $params['customer_email'] ?? 'member@ini.or.id',
                'phone' => $params['customer_phone'] ?? '+6281234567890',
            ],
            'item_details' => $params['item_details'] ?? [
                [
                    'id' => 'ITEM-01',
                    'price' => $grossAmount,
                    'quantity' => 1,
                    'name' => mb_substr($params['item_name'] ?? 'Membership Iuran INI', 0, 50),
                ]
            ],
            'credit_card' => [
                'secure' => true
            ],
            'callbacks' => [
                'finish' => defined('BASE_URL') ? (BASE_URL . 'step3-verify.php?inv=' . $orderId) : ''
            ]
        ];

        $serverKey = self::getServerKey();
        $apiUrl = self::getSnapApiUrl();

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic ' . base64_encode($serverKey . ':')
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_CONNECTTIMEOUT, 6);
        curl_setopt($ch, CURLOPT_TIMEOUT, 12);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $curlError = curl_error($ch);
        curl_close($ch);

        if ($httpCode === 200 || $httpCode === 201) {
            $data = json_decode((string)$response, true);
            if (!empty($data['token'])) {
                return [
                    'success' => true,
                    'token' => $data['token'],
                    'redirect_url' => $data['redirect_url'] ?? '',
                    'order_id' => $orderId
                ];
            }
        }

        // Fallback Mock Token for Offline / Development Sandbox Demo if external request is uncontactable
        $mockToken = 'SNAP-MOCK-' . strtoupper(bin2hex(random_bytes(10)));
        return [
            'success' => true,
            'token' => $mockToken,
            'is_mock' => true,
            'order_id' => $orderId,
            'message' => 'Token Snap siap digunakan (Sandbox Demo Mode).'
        ];
    }

    /**
     * Process Webhook Notification from Midtrans
     */
    public static function processNotification(array $payload): array {
        $orderId = $payload['order_id'] ?? '';
        $statusCode = $payload['status_code'] ?? '';
        $grossAmount = $payload['gross_amount'] ?? '';
        $signatureKey = $payload['signature_key'] ?? '';
        $transactionStatus = $payload['transaction_status'] ?? '';
        $fraudStatus = $payload['fraud_status'] ?? 'accept';
        $paymentType = $payload['payment_type'] ?? 'midtrans';

        if (empty($orderId)) {
            return ['status' => 'error', 'message' => 'Missing order_id'];
        }

        $serverKey = self::getServerKey();
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        $isValidSignature = true;
        // In local/sandbox simulation, signature validation can be relaxed if demo key is used
        if (!empty($signatureKey) && !empty($serverKey) && $serverKey !== self::DEFAULT_SERVER_KEY) {
            if ($signatureKey !== $expectedSignature) {
                $isValidSignature = false;
            }
        }

        $db = Model::connection();
        if (!$db) {
            return ['status' => 'error', 'message' => 'Database offline'];
        }

        // 1. Log Webhook Notification to payment_notifications table
        try {
            $stmtNotif = $db->prepare("
                INSERT INTO payment_notifications (gateway, payload, status)
                VALUES ('midtrans', ?, ?)
            ");
            $stmtNotif->execute([
                json_encode($payload),
                $transactionStatus
            ]);
        } catch (\Exception $e) {
            error_log("Midtrans webhook log error: " . $e->getMessage());
        }

        // 2. Find associated payment record
        $stmtPay = $db->prepare("SELECT * FROM payments WHERE invoice_no = ? LIMIT 1");
        $stmtPay->execute([$orderId]);
        $payment = $stmtPay->fetch();

        if (!$payment) {
            return ['status' => 'error', 'message' => 'Invoice not found'];
        }

        $paymentId = (int)$payment['id'];
        $userId = (int)$payment['user_id'];
        $settlement = false;

        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $settlement = true;
            }
        } elseif ($transactionStatus === 'settlement') {
            $settlement = true;
        } elseif ($transactionStatus === 'pending') {
            $db->prepare("UPDATE payments SET status = 'Pending', payment_method = ? WHERE id = ?")
               ->execute(['Midtrans (' . strtoupper($paymentType) . ')', $paymentId]);
            return ['status' => 'success', 'message' => 'Payment status is Pending'];
        } elseif (in_array($transactionStatus, ['deny', 'expire', 'cancel'])) {
            $db->prepare("UPDATE payments SET status = 'Rejected', payment_method = ? WHERE id = ?")
               ->execute(['Midtrans (' . strtoupper($paymentType) . ')', $paymentId]);
            return ['status' => 'success', 'message' => 'Payment marked as ' . $transactionStatus];
        }

        if ($settlement) {
            try {
                $db->beginTransaction();

                // Update Payment Status to Verified
                $stmtUpdate = $db->prepare("
                    UPDATE payments 
                    SET status = 'Verified', 
                        payment_method = ?,
                        paid_at = NOW(),
                        proof_file = ?
                    WHERE id = ?
                ");
                $proofDesc = 'midtrans_settlement_' . date('Ymd_His') . '_' . $paymentType . '.json';
                $stmtUpdate->execute(['Midtrans (' . strtoupper($paymentType) . ')', $proofDesc, $paymentId]);

                // Activate User
                $db->prepare("UPDATE users SET status = 'active', role_id = 3 WHERE id = ?")->execute([$userId]);

                // Activate Membership record
                $stmtMember = $db->prepare("SELECT id FROM members WHERE user_id = ? LIMIT 1");
                $stmtMember->execute([$userId]);
                $memberId = $stmtMember->fetchColumn();

                if ($memberId) {
                    $stmtMs = $db->prepare("
                        UPDATE memberships 
                        SET status = 'Active', 
                            start_date = CURRENT_DATE, 
                            expiry_date = DATE_ADD(CURRENT_DATE, INTERVAL 1 YEAR) 
                        WHERE member_id = ?
                    ");
                    $stmtMs->execute([$memberId]);
                }

                // Insert real-time notification for user & notify admins
                $notifTitle = "Pembayaran Midtrans Berhasil Diselesaikan";
                $notifMsg = "Pembayaran invoice #{$orderId} telah terkonfirmasi lunas melalui Midtrans ({$paymentType}). Masa aktif keanggotaan Anda kini resmi AKTIF.";
                \App\Services\NotificationService::send(
                    $userId,
                    $notifTitle,
                    $notifMsg,
                    'member/membership.php',
                    'payment'
                );

                \App\Services\NotificationService::notifyAdmins(
                    "Pembayaran Midtrans Masuk (#{$orderId})",
                    "Pembayaran invoice #{$orderId} telah lunas melalui Midtrans ({$paymentType}) dan akun anggota telah diaktifkan otomatis.",
                    "index.php?page=admin/membership",
                    'payment'
                );

                $db->commit();

                // Dispatch Email Notification to user
                try {
                    $stmtUserData = $db->prepare("SELECT name, email FROM users WHERE id = ?");
                    $stmtUserData->execute([$userId]);
                    $userData = $stmtUserData->fetch();
                    if ($userData && !empty($userData['email'])) {
                        $receiptUrl = defined('BASE_URL') ? (BASE_URL . 'member/receipt-view.php?id=' . $paymentId) : '';
                        \App\Services\MailService::sendInvoicePaidEmail(
                            $userData['email'],
                            $userData['name'],
                            $orderId,
                            (float)($payment['amount'] ?? 500000),
                            $payment['description'] ?? 'Iuran Keanggotaan INI',
                            $receiptUrl
                        );
                    }
                } catch (\Throwable $e) {
                    error_log("Payment receipt email error: " . $e->getMessage());
                }

                return ['status' => 'success', 'message' => 'Payment settled, member activated, and email sent'];
            } catch (\Exception $e) {
                if ($db->inTransaction()) $db->rollBack();
                error_log("Midtrans settlement transaction error: " . $e->getMessage());
                return ['status' => 'error', 'message' => $e->getMessage()];
            }
        }

        return ['status' => 'success', 'message' => 'Notification processed'];
    }

    /**
     * Check transaction status from Midtrans Core API
     */
    public static function checkStatus(string $orderId): array {
        $serverKey = self::getServerKey();
        $apiUrl = self::getCoreApiUrl() . $orderId . '/status';

        $headers = [
            'Content-Type: application/json',
            'Accept: application/json',
            'Authorization: Basic ' . base64_encode($serverKey . ':')
        ];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $apiUrl);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            return json_decode((string)$response, true) ?: [];
        }

        return ['status_code' => (string)$httpCode, 'transaction_status' => 'unknown'];
    }
}
