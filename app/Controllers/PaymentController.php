<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Payment;
use App\Models\User;
use App\Services\MidtransService;

class PaymentController extends Controller {
    public function showPayment(): void {
        $invoiceNo = trim($_GET['inv'] ?? '');
        $invoice = null;

        if ($invoiceNo) {
            if (is_numeric($invoiceNo)) {
                $invoice = Payment::find((int)$invoiceNo);
            } else {
                $invoice = Payment::firstWhere('invoice_no', $invoiceNo);
            }
        }

        if (!$invoice && isset($_SESSION['user']['id'])) {
            $userInvoices = Payment::getUserInvoices((int)$_SESSION['user']['id']);
            $invoice = $userInvoices[0] ?? null;
        }

        $userInfo = null;
        if ($invoice && !empty($invoice['user_id'])) {
            $userInfo = User::find((int)$invoice['user_id']);
        }
        if (!$userInfo && isset($_SESSION['user'])) {
            $userInfo = $_SESSION['user'];
        }

        $snapToken = '';
        $snapResult = [];
        $clientKey = MidtransService::getClientKey();
        $snapJsUrl = MidtransService::getSnapJsUrl();
        $isProduction = MidtransService::isProduction();

        if ($invoice) {
            $snapResult = MidtransService::createSnapToken([
                'order_id' => $invoice['invoice_no'],
                'gross_amount' => (int)$invoice['amount'],
                'customer_name' => $userInfo['name'] ?? 'Member INI',
                'customer_email' => $userInfo['email'] ?? 'member@ini.or.id',
                'customer_phone' => $userInfo['phone'] ?? '+6281234567890',
                'item_name' => $invoice['description'] ?? 'Iuran Keanggotaan INI'
            ]);
            if (!empty($snapResult['token'])) {
                $snapToken = $snapResult['token'];
            }
        }

        $pageTitle = "Pembayaran Keanggotaan INI via Midtrans Gateway";
        $this->render('pages/payment', [
            'pageTitle' => $pageTitle,
            'invoice' => $invoice,
            'userInfo' => $userInfo,
            'snapToken' => $snapToken,
            'snapResult' => $snapResult,
            'clientKey' => $clientKey,
            'snapJsUrl' => $snapJsUrl,
            'isProduction' => $isProduction,
            'payError' => $_SESSION['flash_error'] ?? null
        ]);
        unset($_SESSION['flash_error']);
    }

    public function processPayment(): void {
        if (!verify_csrf()) {
            $_SESSION['flash_error'] = "Token CSRF tidak valid. Silakan coba lagi.";
            $invParam = isset($_POST['invoice_no']) ? '?inv=' . urlencode($_POST['invoice_no']) : '';
            $this->redirect(BASE_URL . 'payment.php' . $invParam);
            return;
        }

        $invId = (int)($_POST['invoice_id'] ?? 0);
        $method = $_POST['payment_method'] ?? 'midtrans_simulation';
        $targetInv = Payment::find($invId);

        if (!$targetInv) {
            $_SESSION['flash_error'] = "Tagihan pembayaran tidak ditemukan.";
            $this->redirect(BASE_URL . 'payment.php');
            return;
        }

        if ($method === 'midtrans_simulation' || $method === 'qris_simulate') {
            $simulationPayload = [
                'order_id' => $targetInv['invoice_no'],
                'status_code' => '200',
                'gross_amount' => (string)(int)$targetInv['amount'],
                'transaction_status' => 'settlement',
                'fraud_status' => 'accept',
                'payment_type' => 'qris',
                'transaction_time' => date('Y-m-d H:i:s'),
            ];
            MidtransService::processNotification($simulationPayload);

            $this->redirect(BASE_URL . "step3-verify.php?inv=" . urlencode($targetInv['invoice_no']) . "&status=settlement");
            return;
        }

        if ($method === 'bank_transfer') {
            if (isset($_FILES['proof_file']) && $_FILES['proof_file']['error'] === UPLOAD_ERR_OK) {
                $file = $_FILES['proof_file'];
                $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
                $allowedExts = ['jpg', 'jpeg', 'png', 'webp', 'pdf'];

                if (in_array($ext, $allowedExts) && $file['size'] <= 5 * 1024 * 1024) {
                    $uploadDir = __DIR__ . '/../../uploads/proofs/';
                    if (!is_dir($uploadDir)) {
                        mkdir($uploadDir, 0755, true);
                    }
                    $safeFileName = 'proof_' . $invId . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
                    move_uploaded_file($file['tmp_name'], $uploadDir . $safeFileName);

                    Payment::update($invId, [
                        'status' => 'Paid',
                        'payment_method' => 'Bank Transfer (Manual)',
                        'proof_file' => $safeFileName,
                        'paid_at' => date('Y-m-d H:i:s')
                    ]);

                    $this->redirect(BASE_URL . "step3-verify.php?inv=" . urlencode($targetInv['invoice_no']));
                    return;
                } else {
                    $_SESSION['flash_error'] = "Berkas bukti transfer harus berformat JPG, PNG, WEBP, atau PDF (Maks. 5MB).";
                }
            } else {
                $_SESSION['flash_error'] = "Silakan unggah berkas bukti transfer Anda.";
            }
        }

        $this->redirect(BASE_URL . 'payment.php?inv=' . urlencode($targetInv['invoice_no']));
    }
}
