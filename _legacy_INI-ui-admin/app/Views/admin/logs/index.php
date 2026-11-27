<?php
$pageTitle = 'Pusat Log Audit & Email Dispatcher - INI Admin Panel';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';

$activeTab = $activeTab ?? 'audit';
?>
<main class="admin-main">
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="admin-content">
        <div class="dashboard-container">

            <!-- Flash Notifications -->
            <?php if (!empty($flash_success)): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center mb-4 shadow-sm" role="alert">
                    <i class="bi bi-check-circle-fill fs-5 me-2"></i>
                    <div><?= htmlspecialchars($flash_success) ?></div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>
            <?php if (!empty($flash_error)): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center mb-4 shadow-sm" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5 me-2"></i>
                    <div><?= htmlspecialchars($flash_error) ?></div>
                    <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <!-- Page Header -->
            <div class="page-header d-flex justify-content-between align-items-center flex-wrap gap-3 mb-4">
                <div>
                    <h1 class="page-title h3 fw-bold mb-1" style="color: #0F172A;">Pusat Audit Trail &amp; Log Email</h1>
                    <p class="page-subtitle text-muted mb-0" style="font-size: 13.5px;">
                        Pantau seluruh rekam jejak aktivitas pengguna/admin serta log status pengiriman email otomatis sistem.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/logs" class="btn btn-outline-secondary btn-sm rounded-pill px-3 fw-bold">
                        <i class="bi bi-arrow-clockwise me-1"></i>Refresh Data
                    </a>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <ul class="nav nav-pills mb-4 gap-2 border-bottom pb-3" id="logsTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-bold <?= $activeTab === 'audit' ? 'active' : '' ?>" id="tab-audit-btn" data-bs-toggle="pill" data-bs-target="#tab-audit" type="button" role="tab">
                        <i class="bi bi-shield-check me-1.5"></i>Audit Trail Log (<?= count($auditLogs) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-bold <?= $activeTab === 'emails' ? 'active' : '' ?>" id="tab-emails-btn" data-bs-toggle="pill" data-bs-target="#tab-emails" type="button" role="tab">
                        <i class="bi bi-envelope-check-fill me-1.5"></i>Log Pengiriman Email (<?= count($emailLogs) ?>)
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="logsTabsContent">

                <!-- TAB 1: AUDIT LOGS -->
                <div class="tab-pane fade <?= $activeTab === 'audit' ? 'show active' : '' ?>" id="tab-audit" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                                <i class="bi bi-shield-lock me-2 text-primary"></i>Rekam Jejak Aktivitas Pengguna &amp; Sistem
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/logs/clearAuditLogs" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh audit log?');" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" style="font-size: 11.5px;">
                                        <i class="bi bi-trash3 me-1"></i>Bersihkan Log
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">Waktu</th>
                                        <th>Pengguna</th>
                                        <th>Aksi / Operasi</th>
                                        <th>Tabel Terkait</th>
                                        <th>Record ID</th>
                                        <th>Alamat IP</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($auditLogs)): ?>
                                        <?php foreach ($auditLogs as $a): ?>
                                            <tr>
                                                <td class="ps-4 text-nowrap text-secondary small">
                                                    <?= date('d M Y H:i:s', strtotime($a['created_at'])) ?>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-navy"><?= htmlspecialchars($a['user_name'] ?? 'System / Guest') ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($a['user_email'] ?? '') ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1">
                                                        <?= htmlspecialchars($a['action']) ?>
                                                    </span>
                                                </td>
                                                <td class="font-monospace text-secondary">
                                                    <?= htmlspecialchars($a['table_name'] ?? '—') ?>
                                                </td>
                                                <td class="text-secondary">
                                                    <?= htmlspecialchars((string)($a['record_id'] ?? '—')) ?>
                                                </td>
                                                <td>
                                                    <code class="text-muted" style="font-size: 11px;"><?= htmlspecialchars($a['ip_address'] ?? '127.0.0.1') ?></code>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="bi bi-journal-check fs-1 d-block mb-2"></i>
                                                Belum ada rekam jejak audit log.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: EMAIL LOGS -->
                <div class="tab-pane fade <?= $activeTab === 'emails' ? 'show active' : '' ?>" id="tab-emails" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                                <i class="bi bi-envelope-at me-2 text-primary"></i>Riwayat Log Pengiriman Email Sistem
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/logs/clearEmailLogs" onsubmit="return confirm('Apakah Anda yakin ingin mengosongkan seluruh riwayat email log?');" class="d-inline">
                                    <?= csrf_field() ?>
                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3" style="font-size: 11.5px;">
                                        <i class="bi bi-trash3 me-1"></i>Bersihkan Log
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">Waktu Kirim</th>
                                        <th>Penerima (Email)</th>
                                        <th>Subjek Email</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-4">Pratinjau Pesan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($emailLogs)): ?>
                                        <?php foreach ($emailLogs as $e): 
                                            $st = strtolower((string)($e['status'] ?? ''));
                                            $isSuccess = str_contains($st, 'sent');
                                        ?>
                                            <tr>
                                                <td class="ps-4 text-nowrap text-secondary small">
                                                    <?= date('d M Y H:i:s', strtotime($e['sent_at'])) ?>
                                                </td>
                                                <td class="fw-bold text-navy">
                                                    <?= htmlspecialchars($e['recipient_email']) ?>
                                                </td>
                                                <td>
                                                    <div class="text-navy fw-semibold"><?= htmlspecialchars($e['subject']) ?></div>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge rounded-pill px-2.5 py-1 <?= $isSuccess ? 'bg-success-subtle text-success border border-success-subtle' : 'bg-danger-subtle text-danger border border-danger-subtle' ?>">
                                                        <?= htmlspecialchars($e['status']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3" style="font-size: 11.5px;" onclick="previewEmailModal(<?= htmlspecialchars(json_encode($e), ENT_QUOTES, 'UTF-8') ?>)">
                                                        <i class="bi bi-eye me-1"></i>Lihat Konten
                                                    </button>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center py-5 text-muted">
                                                <i class="bi bi-envelope-open fs-1 d-block mb-2"></i>
                                                Belum ada riwayat email yang dikirim.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</main>

<!-- Modal Preview Email Content -->
<div class="modal fade" id="emailPreviewModal" tabindex="-1" aria-labelledby="emailPreviewModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header bg-navy text-white py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-envelope-paper-fill fs-5 text-info"></i>
                    <div>
                        <h5 class="modal-title h6 fw-bold mb-0 text-white" id="emailPreviewModalLabel">Pratinjau Konten Email Resmi</h5>
                        <span class="text-white-50" style="font-size: 11px;" id="modalRecipientDisplay">Penerima</span>
                    </div>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light">
                <div class="p-3 bg-white border-bottom">
                    <div class="small text-muted mb-1">Subjek: <strong class="text-navy" id="modalSubjectDisplay">-</strong></div>
                    <div class="small text-muted">Waktu Kirim: <span id="modalSentAtDisplay">-</span> | Status: <span id="modalStatusDisplay">-</span></div>
                </div>
                <div class="p-4" style="max-height: 500px; overflow-y: auto;">
                    <div id="modalBodyHtmlContainer" class="rounded-3 shadow-xs bg-white"></div>
                </div>
            </div>
            <div class="modal-footer border-top py-2.5 px-4 bg-light">
                <button type="button" class="btn btn-secondary btn-sm rounded-pill px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script>
function previewEmailModal(item) {
    document.getElementById('modalRecipientDisplay').innerText = 'Penerima: ' + item.recipient_email;
    document.getElementById('modalSubjectDisplay').innerText = item.subject;
    document.getElementById('modalSentAtDisplay').innerText = item.sent_at;
    document.getElementById('modalStatusDisplay').innerText = item.status;
    
    var container = document.getElementById('modalBodyHtmlContainer');
    container.innerHTML = item.body || '<p class="p-3 text-muted">Tidak ada konten teks.</p>';

    var modal = new bootstrap.Modal(document.getElementById('emailPreviewModal'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
