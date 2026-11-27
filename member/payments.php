<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../app/bootstrap.php';

if (!isset($_SESSION['user'])) {
    header("Location: " . BASE_URL . "login");
    exit;
}

use App\Models\Payment;
use App\Controllers\MemberController;

$memberCtrl = new MemberController();

// Handle instant simulate payment or proof upload
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action']) && $_POST['action'] === 'simulate_payment') {
        $memberCtrl->handleSimulatePayment();
    } elseif (isset($_POST['action']) && $_POST['action'] === 'upload_proof') {
        $memberCtrl->handleUploadProof();
    }
}

$currentUser = $_SESSION['user'];
$userId = (int)$currentUser['id'];
$invoices = Payment::getUserInvoices($userId);

// If user has no invoices yet, create a default sample invoice
if (empty($invoices)) {
    $createdId = Payment::createInvoice(
        $userId,
        1,
        500000.00,
        "Annual Professional Membership (" . ($currentUser['name'] ?? 'Member') . ")"
    );
    $invoices = Payment::getUserInvoices($userId);
    if (empty($invoices)) {
        $invoices = [
            [
                'id' => $createdId ?: 1,
                'invoice_no' => 'INV-2026-' . sprintf('%05d', $userId ?: 123),
                'description' => "Annual Professional Membership (" . ($currentUser['name'] ?? 'Member') . ")",
                'payment_method' => 'QRIS & Transfer Bank',
                'created_at' => date('Y-m-d H:i:s'),
                'amount' => 500000.00,
                'status' => (($currentUser['role_slug'] ?? '') === 'member') ? 'Verified' : 'Pending'
            ]
        ];
    }
}

$flashSuccess = $_SESSION['flash_success'] ?? null;
unset($_SESSION['flash_success']);
$flashError = $_SESSION['flash_error'] ?? null;
unset($_SESSION['flash_error']);

$pageTitle = "Pembayaran & Tagihan Keanggotaan";
$activeTab = 'payments.php';
require_once __DIR__ . '/../includes/header.php';
?>

<div class="member-layout">
  <!-- Shared Responsive Sidebar -->
  <?php require_once __DIR__ . '/sidebar.php'; ?>

  <main class="member-main">
    <div class="mb-4">
      <h2 class="h4 fw-bold text-navy mb-1">
        <i class="bi bi-credit-card-2-front text-primary me-2"></i>Invoices & Pembayaran QRIS
      </h2>
      <p class="text-muted small mb-0">Tagihan resmi iuran keanggotaan tahunan, registrasi simposium, dan riwayat kwitansi lunas.</p>
    </div>

    <?php if ($flashSuccess): ?>
      <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div><?= e($flashSuccess) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <?php if ($flashError): ?>
      <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div><?= e($flashError) ?></div>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
      </div>
    <?php endif; ?>

    <!-- Invoices Responsive Card & Table -->
    <div class="card border shadow-sm rounded-4 overflow-hidden mb-4 bg-white">
      <div class="card-header bg-navy text-white py-3 px-4 d-flex justify-content-between align-items-center">
        <h5 class="h6 fw-bold mb-0 text-white">Daftar Tagihan & Riwayat Pembayaran</h5>
        <span class="badge bg-white text-navy font-monospace"><?= count($invoices) ?> Invoice</span>
      </div>

      <div class="table-responsive">
        <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
          <thead class="table-light text-secondary border-bottom">
            <tr>
              <th class="ps-4 py-3">Nomor Invoice</th>
              <th class="py-3">Deskripsi Tagihan</th>
              <th class="py-3">Tanggal</th>
              <th class="py-3">Total Tagihan</th>
              <th class="py-3">Status</th>
              <th class="pe-4 py-3 text-center">Instruksi & Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($invoices as $inv): 
              $isPaid = in_array(strtolower($inv['status']), ['verified', 'paid', 'lunas']);
            ?>
              <tr>
                <td class="ps-4 fw-bold font-monospace text-navy">
                  <?= e($inv['invoice_no']) ?>
                </td>
                <td>
                  <div class="fw-bold text-navy"><?= e($inv['description']) ?></div>
                  <div class="text-muted small" style="font-size: 11px;">
                    Metode: <?= e($inv['payment_method']) ?>
                  </div>
                </td>
                <td class="text-secondary small">
                  <?= date('d M Y', strtotime($inv['created_at'])) ?>
                </td>
                <td class="fw-bold text-navy">
                  Rp <?= number_format($inv['amount'], 0, ',', '.') ?>
                </td>
                <td>
                  <span class="badge rounded-pill px-3 py-2 <?= $isPaid ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-warning-subtle text-warning-emphasis border border-warning-subtle' ?>">
                    <?= $isPaid ? 'Terverifikasi (Lunas)' : 'Menunggu Pembayaran' ?>
                  </span>
                </td>
                <td class="pe-4 text-center text-nowrap">
                  <?php if (!$isPaid): ?>
                    <div class="d-inline-flex gap-1">
                      <a href="<?= BASE_URL ?>payment?inv=<?= urlencode($inv['invoice_no']) ?>" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold shadow-sm d-inline-flex align-items-center gap-1">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <span>Bayar Midtrans</span>
                      </a>
                      <button type="button" onclick="openQrisModal('<?= e($inv['id']) ?>', '<?= e($inv['invoice_no']) ?>', '<?= number_format($inv['amount'], 0, ',', '.') ?>')" class="btn btn-outline-secondary btn-sm rounded-pill px-2" title="QRIS Standar">
                        <i class="bi bi-qr-code-scan"></i>
                      </button>
                    </div>
                  <?php else: ?>
                    <a href="<?= BASE_URL ?>member/receipt-view?id=<?= $inv['id'] ?>" target="_blank" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1">
                      <i class="bi bi-file-earmark-check"></i>
                      <span>Unduh Kwitansi</span>
                    </a>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </main>
</div>

<!-- Interactive QRIS Payment Bootstrap 5 Modal -->
<div class="modal fade" id="qrisModal" tabindex="-1" aria-labelledby="qrisModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content rounded-4 border-0 shadow-lg overflow-hidden">
      <!-- QRIS Modal Header -->
      <div class="modal-header bg-navy text-white px-4 py-3">
        <div class="d-flex align-items-center gap-2">
          <img src="<?= BASE_URL ?>assets/images/qris-logo.svg" alt="QRIS" style="height: 28px; background:#fff; padding:2px; border-radius:4px;">
          <div>
            <h5 class="modal-title h6 fw-bold mb-0 text-white" id="qrisModalLabel">Pembayaran QRIS Nasional</h5>
            <span class="text-white-50" style="font-size: 11px;">Bisa dipindai BCA, Mandiri, BRI, BNI, GoPay, OVO, ShopeePay</span>
          </div>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <!-- QRIS Body -->
      <div class="modal-body p-4 text-center">
        <div class="text-muted small fw-bold text-uppercase mb-1" style="font-size: 11px;">Merchant Resmi:</div>
        <div class="h6 fw-bold text-navy mb-3">INDONESIA NEUROSCIENCE INSTITUTE</div>

        <!-- QR Visual Frame with Scanning Guides -->
        <div class="d-inline-block p-3 bg-white border border-2 border-primary border-dashed rounded-4 shadow-sm position-relative mb-3">
          <img src="<?= BASE_URL ?>assets/images/qr-code.svg" style="width: 180px; height: 180px;" alt="Dynamic QRIS QR">
          <div class="position-absolute top-0 start-0 m-2 text-primary fw-bold" style="font-size: 8.5px;">NMID: ID1020258812</div>
        </div>

        <div class="p-3 bg-light rounded-3 border mb-3 text-center">
          <div class="text-muted small">Nomor Invoice: <strong class="text-navy font-monospace" id="modalInvNo">-</strong></div>
          <div class="h4 fw-bold text-navy mb-0 mt-1">
            Rp <span id="modalAmount">0</span>
          </div>
        </div>

        <!-- Simulation Action: Instant Settlement -->
        <form action="<?= BASE_URL ?>member/payments" method=POST" class="mb-3">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="simulate_payment">
          <input type="hidden" name="invoice_id" id="simulateInvId" value="0">
          <button type="submit" class="btn btn-success w-100 py-2 fw-bold shadow-sm d-flex align-items-center justify-content-center gap-2">
            <i class="bi bi-check-circle-fill"></i>
            <span>Simulasikan Bayar Lunas (QRIS Sukses)</span>
          </button>
        </form>

        <!-- Upload Transfer Proof Option -->
        <form action="<?= BASE_URL ?>member/payments" method=POST" enctype="multipart/form-data" class="pt-3 border-top text-start">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="upload_proof">
          <input type="hidden" name="invoice_id" id="uploadInvId" value="0">
          <label class="form-label fw-bold text-navy small mb-1">Atau Unggah Bukti Transfer Manual:</label>
          <div class="input-group mb-1">
            <input type="file" name="proof_file" required accept="image/jpeg,image/png,image/webp,application/pdf" class="form-control form-control-sm">
            <button type="submit" class="btn btn-primary btn-sm fw-bold">Unggah</button>
          </div>
          <div class="text-muted" style="font-size: 10.5px;">Format diizinkan: JPG, PNG, WEBP, PDF (Maks. 5MB)</div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
function openQrisModal(id, invNo, amount) {
  document.getElementById('modalInvNo').innerText = invNo;
  document.getElementById('modalAmount').innerText = amount;
  document.getElementById('simulateInvId').value = id;
  document.getElementById('uploadInvId').value = id;
  
  var modalEl = document.getElementById('qrisModal');
  var modal = new bootstrap.Modal(modalEl);
  modal.show();
}
</script>

<?php require_once __DIR__ . '/../includes/footer.php'; ?>
