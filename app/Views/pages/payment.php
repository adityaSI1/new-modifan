<!-- Include Midtrans Snap JS -->
<script type="text/javascript" src="<?= $snapJsUrl ?>" data-client-key="<?= e($clientKey) ?>"></script>

<!-- 1. Hero Banner: Bali Temple & Glowing Brain Hologram -->
<section class="programs-hero-scientific">
  <div class="container programs-hero-container">
    <div class="row align-items-center">
      <div class="col-lg-7 col-md-8">
        <div class="programs-hero-left">
          <div class="breadcrumbs" style="margin-bottom:12px; font-size:12.5px; font-weight:600;">
            <a href="<?= BASE_URL ?>" style=color:#0B57D0; text-decoration:none;">Beranda</a>
            <span style="color:#94A3B8; margin:0 6px;">&gt;</span>
            <a href="<?= BASE_URL ?>membership" style=color:#0B57D0; text-decoration:none;">Keanggotaan</a>
            <span style="color:#94A3B8; margin:0 6px;">&gt;</span>
            <span style="color:#64748B;">Pembayaran Iuran</span>
          </div>

          <h1 class="programs-hero-title">Pembayaran Iuran Keanggotaan</h1>
          <div class="programs-hero-tagline">
            LANGKAH 3: PEMBAYARAN GATEWAY QRIS & VIRTUAL ACCOUNT
          </div>

          <p class="programs-hero-desc">
            Selesaikan transaksi iuran keanggotaan Anda dengan aman dan instan melalui <strong>Payment Gateway</strong> (QRIS Dinamis, Virtual Account BCA/Mandiri/BRI/BNI, GoPay, OVO, atau Kartu Kredit).
          </p>
        </div>
      </div>
      <div class="col-lg-5 col-md-4 d-none d-md-flex flex-column justify-content-between text-end" style="min-height:280px;">
        <!-- Banner image graphic -->
      </div>
    </div>
  </div>
</section>

<!-- 2. Multi-Step Progress Tracker Bar (Step 3 Active) -->
<?php 
if (file_exists(INCLUDES_PATH . '/progress_bar.php')) {
    require_once INCLUDES_PATH . '/progress_bar.php';
    if (function_exists('render_registration_steps')) {
        render_registration_steps(3);
    }
}
?>

<!-- Dedicated Payment & Invoice Section -->
<section class="section section-bg-light">
  <div class="container" style="max-width:980px;">
    
    <?php if (!empty($payError)): ?>
      <div style="background:#FEE2E2; color:#B91C1C; padding:12px 18px; border-radius:8px; font-size:13px; font-weight:600; margin-bottom:20px; border:1px solid #FCA5A5;">
        ✕ <?= e($payError) ?>
      </div>
    <?php endif; ?>

    <div class="split-layout-responsive" style="grid-template-columns: 1fr 1.2fr; gap:24px;">
      
      <!-- Left: Rincian Tagihan & Invoice -->
      <div class="card" style="padding:24px;">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:16px; border-bottom:1px solid #E2E8F0; padding-bottom:12px;">
          <div>
            <h3 style="font-size:17px; font-weight:800; color:var(--navy); margin:0;">Invoice Tagihan Resmi</h3>
            <small style="color:#64748B;">Indonesia Neuroscience Institute</small>
          </div>
          <span class="badge" style="background:#FEF3C7; color:#D97706; font-size:11px; padding:4px 10px;">
            <?= e($invoice['status'] ?? 'Pending') ?>
          </span>
        </div>

        <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px; padding:16px; margin-bottom:20px; font-size:13px;">
          <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
            <span style="color:#64748B;">Nomor Invoice:</span>
            <strong style="color:var(--navy); font-family:monospace;"><?= e($invoice['invoice_no'] ?? 'INV-2026-00123') ?></strong>
          </div>
          <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
            <span style="color:#64748B;">Nama Pendaftar:</span>
            <strong style="color:var(--navy);"><?= e($userInfo['name'] ?? 'Pendaftar Anggota') ?></strong>
          </div>
          <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
            <span style="color:#64748B;">Email:</span>
            <span><?= e($userInfo['email'] ?? 'email@domain.com') ?></span>
          </div>
          <div style="display:flex; justify-content:space-between; margin-bottom:8px;">
            <span style="color:#64748B;">Deskripsi:</span>
            <span><?= e($invoice['description'] ?? 'Iuran Keanggotaan Tahunan INI') ?></span>
          </div>
          <div style="display:flex; justify-content:space-between; border-top:1px dashed #CBD5E1; padding-top:8px; margin-top:8px;">
            <strong style="color:var(--navy); font-size:14px;">Total Tagihan:</strong>
            <strong style="color:#0B3A82; font-size:20px;">Rp <?= number_format($invoice['amount'] ?? 500000, 0, ',', '.') ?></strong>
          </div>
        </div>

        <div style="background:#EFF6FF; border:1px solid #BFDBFE; border-radius:8px; padding:14px; font-size:12px; color:#1E40AF; margin-bottom: 16px;">
          <strong>🛡️ Otomasi Midtrans:</strong> Pembayaran via Midtrans akan terverifikasi secara instan via Webhook tanpa perlu menunggu konfirmasi manual dari admin.
        </div>

        <div style="border:1px dashed #CBD5E1; border-radius:8px; padding:12px; font-size:11.5px; color:#64748B;">
          <strong>Gateway Environment:</strong> <span class="badge <?= $isProduction ? 'bg-success' : 'bg-primary' ?> text-white" style="font-size:10px;"><?= $isProduction ? 'MIDTRANS PRODUCTION' : 'MIDTRANS SANDBOX' ?></span><br>
          <small>Enkripsi SSL 256-Bit terakreditasi Bank Indonesia & PCI DSS Level 1.</small>
        </div>
      </div>

      <!-- Right: Opsi Pembayaran (Midtrans Snap & Bank Transfer) -->
      <div class="card" style="padding:24px; border-top:4px solid var(--blue);">
        <h3 style="font-size:18px; font-weight:800; color:var(--navy); margin-bottom:4px;">Pilih Metode Pembayaran</h3>
        <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:20px;">Pilih saluran pembayaran resmi yang Anda kehendaki di bawah ini.</p>

        <!-- Option 1: Midtrans Snap Gateway (Recommended) -->
        <div style="border:2px solid #0284C7; border-radius:12px; padding:20px; margin-bottom:20px; background:#F0F9FF; position:relative;">
          <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
            <div style="display:flex; align-items:center; gap:8px;">
              <span style="background:#0284C7; color:#fff; width:24px; height:24px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:12px; font-weight:800;">1</span>
              <div>
                <h4 style="font-size:15.5px; font-weight:800; color:var(--navy); margin:0;">Midtrans Payment Gateway</h4>
                <small style="color:#0369A1; font-weight:600;">QRIS, VA Bank, GoPay, ShopeePay, Kartu Kredit</small>
              </div>
            </div>
            <span class="badge" style="background:#0284C7; color:#fff; font-size:10px; padding:5px 9px;">OTOMATIS / REAL-TIME</span>
          </div>

          <div style="display:flex; flex-wrap:wrap; gap:8px; margin:14px 0; padding:10px; background:#fff; border-radius:8px; border:1px solid #BAE6FD;">
            <span class="badge bg-light text-dark border" style="font-size:11px;">📱 QRIS All Bank</span>
            <span class="badge bg-light text-dark border" style="font-size:11px;">🏦 BCA VA</span>
            <span class="badge bg-light text-dark border" style="font-size:11px;">🏦 Mandiri Bill</span>
            <span class="badge bg-light text-dark border" style="font-size:11px;">🏦 BNI VA</span>
            <span class="badge bg-light text-dark border" style="font-size:11px;">🏦 BRI VA</span>
            <span class="badge bg-light text-dark border" style="font-size:11px;">💳 Visa / Mastercard</span>
            <span class="badge bg-light text-dark border" style="font-size:11px;">🟢 GoPay / OVO</span>
          </div>

          <!-- Midtrans Snap Trigger Button -->
          <button type="button" id="pay-button" class="btn btn-primary" style="width:100%; padding:12px; font-size:14.5px; font-weight:800; background:#0284C7; border-color:#0284C7; box-shadow:0 4px 12px rgba(2,132,199,0.3); cursor:pointer;">
            ⚡ Bayar Sekarang via Midtrans &rarr;
          </button>

          <!-- Sandbox Direct Settlement Simulator -->
          <form action="<?= BASE_URL ?>payment" method=POST" style="margin-top:10px;">
            <?= csrf_field() ?>
            <input type="hidden" name="payment_method" value="midtrans_simulation">
            <input type="hidden" name="invoice_id" value="<?= e($invoice['id'] ?? 1) ?>">
            <button type="submit" class="btn btn-outline-success" style="width:100%; padding:8px; font-size:12px; font-weight:700; border-style:dashed;">
              <i class="bi bi-check-circle-fill me-1"></i> [Sandbox Simulator] Konfirmasi Pembayaran Berhasil &rarr;
            </button>
          </form>
        </div>

        <!-- Option 2: Bank Transfer Manual -->
        <div style="border:1px solid #CBD5E1; border-radius:12px; padding:18px; background:#F8FAFC;">
          <div style="display:flex; align-items:center; gap:8px; margin-bottom:12px;">
            <span style="background:#64748B; color:#fff; width:22px; height:22px; border-radius:50%; display:inline-flex; align-items:center; justify-content:center; font-size:11px; font-weight:800;">2</span>
            <h4 style="font-size:14.5px; font-weight:800; color:var(--navy); margin:0;">Transfer Bank Manual (Verifikasi Sekretariat)</h4>
          </div>

          <div style="font-size:12px; color:#334155; margin-bottom:12px;">
            <strong>Rekening Resmi INI:</strong><br>
            • <strong>Bank Mandiri:</strong> <code style="background:#E2E8F0; padding:2px 6px; border-radius:4px; font-weight:700;">137-00-1928374-1</code><br>
            • <strong>Bank BCA:</strong> <code style="background:#E2E8F0; padding:2px 6px; border-radius:4px; font-weight:700;">841-092-1234</code><br>
            <small style="color:#64748B;">Atas Nama: <strong>Indonesia Neuroscience Institute</strong></small>
          </div>

          <form action="<?= BASE_URL ?>payment" method=POST" enctype="multipart/form-data">
            <?= csrf_field() ?>
            <input type="hidden" name="payment_method" value="bank_transfer">
            <input type="hidden" name="invoice_id" value="<?= e($invoice['id'] ?? 1) ?>">
            
            <label style="display:block; font-size:11.5px; font-weight:700; color:var(--navy); margin-bottom:4px;">Unggah Bukti Transfer (JPG, PNG, PDF):</label>
            <input type="file" name="proof_file" required accept="image/*,.pdf" style="width:100%; font-size:12px; padding:6px; background:#fff; border:1px solid #CBD5E1; border-radius:6px; margin-bottom:10px;">
            
            <button type="submit" class="btn btn-secondary" style="width:100%; padding:10px; font-weight:700; font-size:13px;">
              Unggah Bukti & Lanjut Verifikasi &rarr;
            </button>
          </form>
        </div>

      </div>

    </div>
  </div>
</section>

<script type="text/javascript">
document.addEventListener('DOMContentLoaded', function() {
  var payButton = document.getElementById('pay-button');
  var snapToken = <?= json_encode($snapToken) ?>;
  var invoiceNo = <?= json_encode($invoice['invoice_no'] ?? '') ?>;
  var isMock = <?= json_encode(!empty($snapResult['is_mock'])) ?>;

  if (payButton) {
    payButton.addEventListener('click', function(e) {
      e.preventDefault();

      if (!snapToken) {
        alert('Gagal membuat token pembayaran Midtrans. Silakan coba lagi atau gunakan metode transfer manual.');
        return;
      }

      // If in Mock Mode (offline / mock token), simulate Midtrans Snap modal
      if (isMock || typeof snap === 'undefined' || snapToken.startsWith('SNAP-MOCK')) {
        var userConfirm = confirm("Midtrans Snap Sandbox Demo:\n\nInvoice: " + invoiceNo + "\nTotal: Rp <?= number_format($invoice['amount'] ?? 500000, 0, ',', '.') ?>\n\nSimulasikan pelunasan pembayaran instan via Midtrans (QRIS/VA)?");
        if (userConfirm) {
          // Trigger automated settlement API
          fetch('<?= BASE_URL ?>api/midtrans-webhook.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
              order_id: invoiceNo,
              status_code: '200',
              gross_amount: '<?= (int)($invoice['amount'] ?? 500000) ?>',
              transaction_status: 'settlement',
              payment_type: 'qris',
              fraud_status: 'accept'
            })
          }).then(function(res) {
            window.location.href = '<?= BASE_URL ?>step3-verify.php?inv=' + encodeURIComponent(invoiceNo) + '&status=settlement';
          }).catch(function(err) {
            window.location.href = '<?= BASE_URL ?>step3-verify.php?inv=' + encodeURIComponent(invoiceNo);
          });
        }
        return;
      }

      // Real Snap Popup Execution
      snap.pay(snapToken, {
        onSuccess: function(result) {
          console.log('Midtrans Snap Success:', result);
          // Notify backend
          fetch('<?= BASE_URL ?>api/midtrans-webhook.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(result)
          }).then(function() {
            window.location.href = '<?= BASE_URL ?>step3-verify.php?inv=' + encodeURIComponent(invoiceNo) + '&status=success';
          });
        },
        onPending: function(result) {
          console.log('Midtrans Snap Pending:', result);
          fetch('<?= BASE_URL ?>api/midtrans-webhook.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(result)
          }).then(function() {
            window.location.href = '<?= BASE_URL ?>step3-verify.php?inv=' + encodeURIComponent(invoiceNo) + '&status=pending';
          });
        },
        onError: function(result) {
          console.error('Midtrans Snap Error:', result);
          alert('Pembayaran Midtrans gagal atau dibatalkan. Silakan coba lagi.');
        },
        onClose: function() {
          console.log('Customer closed the Snap popup without finishing payment');
        }
      });
    });
  }
});
</script>
