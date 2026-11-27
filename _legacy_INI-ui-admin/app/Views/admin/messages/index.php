<?php
$pageTitle = 'Pesan Kontak Masuk - INI Admin Panel';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';

$messages = $messages ?? [];
$selectedMsg = $messages[0] ?? null;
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
                    <h1 class="page-title h3 fw-bold mb-1" style="color: #0F172A;">Pesan Masuk & Permintaan Publik</h1>
                    <p class="page-subtitle text-muted mb-0" style="font-size: 13.5px;">
                        Pesan, pertanyaan, dan usulan kolaborasi yang dikirimkan melalui formulir Kontak website publik.
                    </p>
                </div>
                <div>
                    <span class="badge bg-primary px-3 py-2 rounded-pill fw-bold" style="font-size: 12px;">
                        Total: <?= count($messages) ?> Pesan
                    </span>
                </div>
            </div>

            <!-- Messages Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                        <i class="bi bi-inbox-fill me-2 text-primary"></i>Kotak Masuk Pesan (<?= count($messages) ?>)
                    </h5>
                    <div class="d-flex align-items-center gap-2">
                        <form method="GET" action="<?= ADMIN_BASE_URL ?>index.php" class="d-flex gap-2">
                            <input type="hidden" name="page" value="admin/messages">
                            <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari pengirim, subjek..." value="<?= htmlspecialchars($_GET['search'] ?? '') ?>" style="width: 200px;">
                            <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3">Cari</button>
                        </form>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                            <tr>
                                <th class="ps-4">Pengirim</th>
                                <th>Subjek Pesan</th>
                                <th>Institusi</th>
                                <th>Tanggal Masuk</th>
                                <th class="text-center">Status</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($messages)): ?>
                                <?php foreach ($messages as $msg): ?>
                                    <?php 
                                    $mStatus = $msg['status'] ?? 'New';
                                    $badgeClass = match($mStatus) {
                                        'New' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                        'Read' => 'bg-info-subtle text-info border border-info-subtle',
                                        'Replied' => 'bg-success-subtle text-success border border-success-subtle',
                                        default => 'bg-light text-dark'
                                    };
                                    ?>
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-navy"><?= htmlspecialchars($msg['full_name'] ?? '—') ?></div>
                                            <a href="mailto:<?= htmlspecialchars($msg['email']) ?>" class="text-muted small text-decoration-none">
                                                <?= htmlspecialchars($msg['email']) ?>
                                            </a>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-navy mb-0.5"><?= htmlspecialchars($msg['subject']) ?></div>
                                            <small class="text-muted text-truncate d-inline-block" style="max-width: 320px;">
                                                <?= htmlspecialchars(mb_substr($msg['message'], 0, 75)) ?>...
                                            </small>
                                        </td>
                                        <td>
                                            <span class="text-secondary"><?= htmlspecialchars($msg['institution'] ?? 'Umum') ?></span>
                                        </td>
                                        <td>
                                            <small class="text-muted"><?= date('d M Y H:i', strtotime($msg['created_at'])) ?></small>
                                        </td>
                                        <td class="text-center">
                                            <span class="badge rounded-pill px-2.5 py-1.5 <?= $badgeClass ?>">
                                                <?= htmlspecialchars($mStatus) ?>
                                            </span>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Baca Pesan Lengkap"
                                                        onclick="viewMessage(<?= htmlspecialchars(json_encode($msg), ENT_QUOTES, 'UTF-8') ?>)">
                                                    <i class="bi bi-eye-fill" style="font-size: 12px;"></i>
                                                </button>
                                                <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/messages/delete&id=<?= (int)$msg['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus pesan ini secara permanen?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Pesan">
                                                        <i class="bi bi-trash3-fill" style="font-size: 12px;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-envelope-open fs-1 d-block mb-2"></i>
                                        Tidak ada pesan kontak yang ditemukan.
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</main>

<!-- Modal Baca Pesan Lengkap -->
<div class="modal fade" id="viewMessageModal" tabindex="-1" aria-labelledby="viewMessageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-bottom py-3 px-4">
                <h5 class="modal-title fw-bold text-navy" id="viewMessageModalLabel">
                    <i class="bi bi-envelope-paper me-2 text-primary"></i>Detail Pesan Kontak
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-3 d-flex justify-content-between align-items-center flex-wrap gap-2 pb-3 border-bottom">
                    <div>
                        <h4 class="h5 fw-bold text-navy mb-1" id="msgSubject">Subjek</h4>
                        <div class="text-muted" style="font-size: 12.5px;">
                            Dari: <strong id="msgSender" class="text-navy"></strong> (<span id="msgEmail"></span>)
                        </div>
                        <div class="text-muted" style="font-size: 12px;">
                            Institusi: <span id="msgInstitution"></span> | Tanggal: <span id="msgDate"></span>
                        </div>
                    </div>
                    <div>
                        <span id="msgStatusBadge" class="badge rounded-pill px-3 py-1.5"></span>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold text-uppercase">Isi Pesan:</label>
                    <div id="msgBody" class="p-3 bg-light rounded-3 text-navy border" style="font-size: 13.5px; line-height: 1.7; white-space: pre-wrap;"></div>
                </div>

                <!-- Update Status Form -->
                <form method="POST" id="updateStatusForm" action="" class="d-flex align-items-center gap-2">
                    <?= csrf_field() ?>
                    <label class="fw-bold text-muted small mb-0" style="white-space: nowrap;">Ubah Status:</label>
                    <select name="status" id="statusSelect" class="form-select form-select-sm" style="max-width: 140px;">
                        <option value="New">New</option>
                        <option value="Read">Read</option>
                        <option value="Replied">Replied</option>
                    </select>
                    <button type="submit" class="btn btn-outline-primary btn-sm rounded-pill px-3">Update Status</button>
                    <a id="mailToBtn" href="#" class="btn btn-primary btn-sm rounded-pill px-3 ms-auto">
                        <i class="bi bi-reply-fill me-1"></i>Balas via Email
                    </a>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function viewMessage(msg) {
    document.getElementById('msgSubject').textContent = msg.subject || 'Tanpa Subjek';
    document.getElementById('msgSender').textContent = msg.full_name || '';
    document.getElementById('msgEmail').textContent = msg.email || '';
    document.getElementById('msgInstitution').textContent = msg.institution || 'Umum';
    document.getElementById('msgDate').textContent = msg.created_at || '';
    document.getElementById('msgBody').textContent = msg.message || '';

    const badge = document.getElementById('msgStatusBadge');
    badge.textContent = msg.status || 'New';
    badge.className = 'badge rounded-pill px-3 py-1.5 ' + (msg.status === 'New' ? 'bg-danger' : (msg.status === 'Replied' ? 'bg-success' : 'bg-info'));

    document.getElementById('statusSelect').value = msg.status || 'Read';
    document.getElementById('updateStatusForm').action = '<?= ADMIN_BASE_URL ?>index.php?page=admin/messages/update&id=' + msg.id;
    document.getElementById('mailToBtn').href = 'mailto:' + encodeURIComponent(msg.email) + '?subject=' + encodeURIComponent('Re: ' + (msg.subject || 'INI Inquiry'));

    const modal = new bootstrap.Modal(document.getElementById('viewMessageModal'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
