<?php
/**
 * View: Public Credential Verification Portal (Travel Ease Deep Navy INI Edition)
 * Variables available:
 * @var string $pageTitle
 * @var array $result
 * @var bool $isId
 */
$isId = ($current_lang ?? 'en') === 'id';
?>
<div class="home-arch ini-subpage">

  <!-- 1. Atmospheric Subhero -->
  <section class="ini-te-subhero" style="min-height: 290px;">
    <div class="ini-te-hero-media" aria-hidden="true">
      <div class="ini-te-hero-slide is-active">
        <img src="<?= BASE_URL ?>assets/images/program_fellowship.jpg" alt="">
      </div>
    </div>
    <div class="ini-te-hero-scrim" aria-hidden="true"></div>

    <div class="ini-te-wrap">
      <div class="ini-te-breadcrumbs">
        <a href="<?= BASE_URL ?>"><?= $isId ? 'Beranda' : 'Home' ?></a>
        <span>/</span>
        <span><?= $isId ? 'Verifikasi Kredensial' : 'Credential Verification' ?></span>
      </div>
      <h1 class="ini-te-subhero-h1" data-ini-split="lines">
        <?= $isId ? 'Portal <span class="ini-te-accent">Verifikasi Resmi</span> INI' : 'Official <span class="ini-te-accent">Verification</span> Registry' ?>
      </h1>
      <p class="ini-te-bordered-copy">
        <?= $isId
          ? 'Layanan validasi publik untuk keaslian Kartu Tanda Anggota (KTA), sertifikat SKP CME, dan surat keputusan resmi INI.'
          : 'Instant public validation for certified INI neurologist IDs, accredited CME/SKP certificates, and official institutional letters.' ?>
      </p>
    </div>
  </section>

  <!-- 2. Center Registry Tool -->
  <section class="ini-te-section pt-4">
    <div class="ini-te-wrap" style="max-width: 840px;">
      <div class="ini-te-panel-glass" style="border-top: 4px solid <?= $result['hasQuery'] ? ($result['isValid'] ? '#10B981' : '#EF4444') : '#1565C0' ?>;" data-ini-reveal>

        <!-- Search Verification Form (Fixed method="GET"!) -->
        <form action="<?= BASE_URL ?>verify" method="GET" id="verifyForm" class="mb-3">
          <label for="verifyInput" class="ini-te-label">
            <?= $isId ? 'Nomor KTA, Nomor Sertifikat, atau Nomor Surat Resmi:' : 'Member ID (KTA), Certificate Code, or Official Letter Number:' ?>
          </label>
          <div class="row g-2">
            <div class="col-12 col-sm">
              <input type="text" id="verifyInput" name="code" value="<?= e($result['searchedCode']) ?>" class="ini-te-input fw-semibold"
                placeholder="<?= $isId ? 'Contoh: INI-2024-0156, INI-CERT-2025-00412, INI-LTR-2026-00018' : 'E.g., INI-2024-0156, INI-CERT-2025-00412, INI-LTR-2026-00018' ?>" required>
            </div>
            <div class="col-12 col-sm-auto">
              <button type="submit" class="ini-te-btn ini-te-btn-primary w-100 py-2">
                <i class="bi bi-search" aria-hidden="true"></i>
                <span><?= $isId ? 'Cek Keaslian' : 'Verify Now' ?></span>
              </button>
            </div>
          </div>
        </form>

        <!-- Quick Sample Chips -->
        <div class="d-flex flex-wrap align-items-center gap-2 mb-4 pb-3 border-bottom border-white border-opacity-10">
          <span class="small" style="color:var(--ini-text-muted-light); font-size:12px;"><?= $isId ? 'Uji coba sampel:' : 'Sample codes:' ?></span>
          <button type="button" class="ini-te-outline-badge font-monospace" style="font-size:11.5px; cursor:pointer; background:#FFFFFF; color:#061E42;" onclick="fillAndSearch('INI-2024-0156')">INI-2024-0156 (KTA)</button>
          <button type="button" class="ini-te-outline-badge font-monospace" style="font-size:11.5px; cursor:pointer; background:#FFFFFF; color:#061E42;" onclick="fillAndSearch('INI-CERT-2025-00412')">INI-CERT-2025-00412</button>
          <button type="button" class="ini-te-outline-badge font-monospace" style="font-size:11.5px; cursor:pointer; background:#FFFFFF; color:#061E42;" onclick="fillAndSearch('INI-LTR-2026-00018')">INI-LTR-2026-00018</button>
        </div>

        <?php if ($result['hasQuery'] && $result['isValid']): ?>
          <div class="ini-te-light-island mb-3">
            <div class="d-flex align-items-center gap-3 pb-3 mb-3 border-bottom">
              <div style="width:42px; height:42px; border-radius:50%; background:#10B981; color:#FFFFFF; display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:700; flex-shrink:0;">&#10003;</div>
              <div>
                <div class="fw-bold text-success" style="font-size:15px;">
                  <?= $isId ? 'DOKUMEN RESMI TERVERIFIKASI &amp; SAH' : 'OFFICIALLY VERIFIED &amp; VALID CREDENTIAL' ?>
                </div>
                <div class="small text-secondary">
                  <?= $isId ? 'Tercatat aktif dalam pangkalan data nasional Indonesia Neuroscience Institute.' : 'Actively indexed inside the INI National Accredited Registry.' ?>
                </div>
              </div>
            </div>

            <?php if ($result['type'] === 'letter'): $ltr = $result['data']; ?>
              <div class="row g-3 small">
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Nomor Surat' : 'Letter Number' ?></div><strong class="font-monospace fs-6"><?= e($ltr['letter_number']) ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Penerima' : 'Recipient' ?></div><strong><?= e($ltr['recipient_name'] ?: ($ltr['user_name'] ?? '-')) ?></strong></div>
                <div class="col-12"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Perihal' : 'Subject' ?></div><strong><?= e($isId ? ($ltr['title_id'] ?? $ltr['title_en']) : ($ltr['title_en'] ?? $ltr['title_id'])) ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Instansi' : 'Institution' ?></div><strong><?= e($ltr['recipient_institution'] ?? '-') ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Terbit' : 'Issued' ?></div><strong class="text-success"><?= date('d M Y', strtotime($ltr['issue_date'])) ?></strong></div>
              </div>
              <div class="mt-3 pt-3 border-top text-end">
                <a href="<?= BASE_URL ?>member/letter-view.php?code=<?= urlencode($ltr['verify_code'] ?? $ltr['letter_number']) ?>" target="_blank" class="btn btn-sm btn-primary fw-bold">
                  <i class="bi bi-file-earmark-pdf-fill me-1" aria-hidden="true"></i><?= $isId ? 'Lihat Dokumen PDF' : 'View Letter PDF' ?>
                </a>
              </div>

            <?php elseif ($result['type'] === 'card'): $card = $result['data']; ?>
              <div class="row g-3 small">
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Nomor Anggota (NPA)' : 'Member ID' ?></div><strong class="font-monospace fs-6"><?= e($card['member_number']) ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Nama Lengkap' : 'Full Name' ?></div><strong><?= e($card['full_name']) ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Institusi' : 'Institution' ?></div><strong><?= e($card['institution'] ?: '-') ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Kategori' : 'Tier' ?></div><strong style="color:#1565C0;"><?= e($isId ? ($card['tier_name_id'] ?: $card['tier_name_en']) : $card['tier_name_en']) ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Masa Berlaku' : 'Validity' ?></div><strong class="text-success"><?= !empty($card['expiry_date']) ? date('d F Y', strtotime($card['expiry_date'])) : 'Permanent' ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;">Metode</div><strong>SHA256 &amp; QR Registry</strong></div>
              </div>

            <?php elseif ($result['type'] === 'certificate'):
              $cert = $result['data'];
              $linkedInUrl = \App\Models\Certificate::getLinkedInShareUrl($cert);
              $certCodeStr = $cert['certificate_number'] ?? ($cert['verify_code'] ?? '');
              $verifyUrlFull = BASE_URL . 'verify?cert=' . urlencode($certCodeStr);
              $viewCertUrl = BASE_URL . 'member/certificate-view.php?code=' . urlencode($certCodeStr);
            ?>
              <div class="row g-3 small">
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Nomor Sertifikat' : 'Certificate Code' ?></div><strong class="font-monospace fs-6"><?= e($cert['certificate_number']) ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Nama Penerima' : 'Recipient' ?></div><strong><?= e($cert['recipient_name'] ?: ($cert['user_name'] ?? '-')) ?></strong></div>
                <div class="col-12"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Program Ilmiah' : 'Program Title' ?></div><strong><?= e($isId ? ($cert['event_title_id'] ?: $cert['event_title_en']) : ($cert['event_title_en'] ?: ($cert['title_en'] ?? 'Program Ilmiah INI'))) ?></strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;">Akreditasi SKP</div><strong style="color:#1565C0;"><?= e($cert['cme_points'] ?? '6') ?> SKP IDI</strong></div>
                <div class="col-sm-6"><div class="text-secondary text-uppercase" style="font-size:11px;"><?= $isId ? 'Tanggal Terbit' : 'Issued Date' ?></div><strong><?= date('d F Y', strtotime($cert['issue_date'] ?? ($cert['created_at'] ?? 'now'))) ?></strong></div>
              </div>

              <div class="mt-3 pt-3 border-top d-flex justify-content-between align-items-center flex-wrap gap-2">
                <a href="<?= e($linkedInUrl) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-sm text-white fw-bold" style="background:#0A66C2;">Add to LinkedIn</a>
                <div class="d-flex gap-2">
                  <button type="button" class="btn btn-sm btn-outline-secondary fw-semibold" onclick="copyVerifyUrl(<?= htmlspecialchars(json_encode($verifyUrlFull), ENT_QUOTES) ?>)" id="btnCopyVerify">
                    <i class="bi bi-share-fill me-1" aria-hidden="true"></i><?= $isId ? 'Salin Tautan' : 'Copy Link' ?>
                  </button>
                  <a href="<?= e($viewCertUrl) ?>" target="_blank" class="btn btn-sm btn-primary fw-bold" style="background:#0B3A82; border-color:#0B3A82;">
                    <i class="bi bi-file-earmark-pdf-fill me-1" aria-hidden="true"></i><?= $isId ? 'Lihat PDF' : 'View PDF' ?>
                  </a>
                </div>
              </div>
            <?php endif; ?>
          </div>

        <?php elseif ($result['hasQuery'] && !$result['isValid']): ?>
          <div class="alert alert-danger d-flex align-items-center gap-3 mb-3">
            <i class="bi bi-x-circle-fill fs-4 flex-shrink-0" aria-hidden="true"></i>
            <div class="small">
              <div class="fw-bold"><?= $isId ? 'KREDENSIAL TIDAK DITEMUKAN ATAU TIDAK AKTIF' : 'CREDENTIAL NOT FOUND OR INACTIVE' ?></div>
              <div><?= $isId ? 'Nomor "' . e($result['searchedCode']) . '" tidak terdaftar dalam pangkalan data resmi INI.' : 'Code "' . e($result['searchedCode']) . '" was not found in our official registry.' ?></div>
            </div>
          </div>

        <?php else: ?>
          <div class="ini-te-grid-3 mb-3">
            <div class="ini-te-panel p-3 text-center">
              <span class="ini-te-feature-badge mb-2 mx-auto"><i class="bi bi-person-badge-fill" aria-hidden="true"></i></span>
              <div class="fw-semibold text-white small mb-1"><?= $isId ? 'Verifikasi KTA' : 'Member ID' ?></div>
              <div class="small" style="color:var(--ini-text-muted-light); font-size:11.5px;"><?= $isId ? 'Status keanggotaan klinisi aktif.' : 'Active specialist status.' ?></div>
            </div>
            <div class="ini-te-panel p-3 text-center">
              <span class="ini-te-feature-badge mb-2 mx-auto"><i class="bi bi-patch-check-fill" aria-hidden="true"></i></span>
              <div class="fw-semibold text-white small mb-1"><?= $isId ? 'Sertifikat SKP' : 'CME Certificate' ?></div>
              <div class="small" style="color:var(--ini-text-muted-light); font-size:11.5px;"><?= $isId ? 'Poin SKP Kemenkes &amp; IDI resmi.' : 'Official CME credit verification.' ?></div>
            </div>
            <div class="ini-te-panel p-3 text-center">
              <span class="ini-te-feature-badge mb-2 mx-auto"><i class="bi bi-qr-code-scan" aria-hidden="true"></i></span>
              <div class="fw-semibold text-white small mb-1"><?= $isId ? 'Pindai QR' : 'QR Encrypted' ?></div>
              <div class="small" style="color:var(--ini-text-muted-light); font-size:11.5px;"><?= $isId ? 'Proteksi enkripsi anti-pemalsuan.' : 'Anti-counterfeit QR code validation.' ?></div>
            </div>
          </div>
        <?php endif; ?>

        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pt-3 border-top border-white border-opacity-10 small" style="color:var(--ini-text-muted-light);">
          <span><i class="bi bi-shield-lock-fill text-info me-1" aria-hidden="true"></i><?= $isId ? 'Pangkalan Data Terproteksi INI' : 'Official INI Secured Registry' ?></span>
          <a href="<?= BASE_URL ?>contact" class="ini-te-link" style="font-size:12px;"><?= $isId ? 'Pusat Bantuan &rarr;' : 'Helpdesk Support &rarr;' ?></a>
        </div>

      </div>
    </div>
  </section>

</div>

<script>
function fillAndSearch(code) {
  document.getElementById('verifyInput').value = code;
  document.getElementById('verifyForm').submit();
}
function copyVerifyUrl(url) {
  if (navigator.clipboard && navigator.clipboard.writeText) {
    navigator.clipboard.writeText(url).then(function() {
      var btn = document.getElementById('btnCopyVerify');
      if (btn) {
        var orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check2 me-1"></i>Tersalin!';
        setTimeout(function() { btn.innerHTML = orig; }, 2000);
      }
    });
  }
}
</script>
