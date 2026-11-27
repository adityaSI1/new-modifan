<?php
/**
 * Midtrans HTTP Notification / Webhook Endpoint
 * Indonesia Neuroscience Institute (INI)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Services\MidtransService;

header('Content-Type: application/json; charset=UTF-8');

// Read JSON notification payload from Midtrans
$rawPayload = file_get_contents('php://input');

if (empty($rawPayload)) {
    // If testing via GET / direct browser visit
    echo json_encode([
        'status' => 'ready',
        'gateway' => 'Midtrans Payment Gateway Webhook',
        'server_time' => date('Y-m-d H:i:s'),
        'environment' => MidtransService::isProduction() ? 'Production' : 'Sandbox',
        'message' => 'Send POST JSON payload with order_id, transaction_status, and signature_key to this endpoint.'
    ], JSON_PRETTY_PRINT);
    exit;
}

$payload = json_decode($rawPayload, true);

if (!is_array($payload)) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON body']);
    exit;
}

try {
    $result = MidtransService::processNotification($payload);
    http_response_code(200);
    echo json_encode($result);
} catch (\Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
