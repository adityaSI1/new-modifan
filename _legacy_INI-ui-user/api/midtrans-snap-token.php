<?php
/**
 * Midtrans Snap Token Generation API Endpoint
 * Indonesia Neuroscience Institute (INI)
 */

require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

use App\Models\Payment;
use App\Models\User;
use App\Services\MidtransService;

header('Content-Type: application/json; charset=UTF-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['status' => 'error', 'message' => 'Method not allowed. Use POST.']);
    exit;
}

$invoiceNo = trim($_POST['invoice_no'] ?? '');
$invoiceId = (int)($_POST['invoice_id'] ?? 0);

$payment = null;
if ($invoiceId > 0) {
    $payment = Payment::find($invoiceId);
} elseif (!empty($invoiceNo)) {
    $payment = Payment::firstWhere('invoice_no', $invoiceNo);
}

if (!$payment) {
    http_response_code(404);
    echo json_encode(['status' => 'error', 'message' => 'Invoice tidak ditemukan.']);
    exit;
}

$user = User::find((int)$payment['user_id']);
$customerName = $user['name'] ?? ($_SESSION['user']['name'] ?? 'Member INI');
$customerEmail = $user['email'] ?? ($_SESSION['user']['email'] ?? 'member@ini.or.id');
$customerPhone = $user['phone'] ?? '+6281234567890';

$snapResult = MidtransService::createSnapToken([
    'order_id' => $payment['invoice_no'],
    'gross_amount' => (int)$payment['amount'],
    'customer_name' => $customerName,
    'customer_email' => $customerEmail,
    'customer_phone' => $customerPhone,
    'item_name' => $payment['description'] ?? 'Iuran Keanggotaan INI'
]);

echo json_encode($snapResult);
