<?php
$pageTitle = 'Manajemen Pertanyaan Umum (FAQ) - INI Admin Panel';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';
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
                    <h1 class="page-title h3 fw-bold mb-1" style="color: #0F172A;">Manajemen Tanya Jawab (FAQ)</h1>
                    <p class="page-subtitle text-muted mb-0" style="font-size: 13.5px;">
                        Kelola pusat tanya-jawab publik mengenai keanggotaan, registrasi acara, publikasi jurnal, dan sertifikasi SKP IDI.
                    </p>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                    <i class="bi bi-patch-question-fill me-1"></i>Tambah FAQ Baru
                </button>
            </div>

            <!-- FAQs Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                        <i class="bi bi-question-circle me-2 text-primary"></i>Daftar Pertanyaan &amp; Jawaban Publik
                    </h5>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-1.5" style="font-size: 11px;">
                        Total <?= count($faqs) ?> Pertanyaan
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                            <tr>
                                <th class="ps-4" style="width: 70px;">Urutan</th>
                                <th style="width: 40%;">Pertanyaan (EN / ID)</th>
                                <th>Jawaban Ringkas (Preview)</th>
                                <th class="text-end pe-4" style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($faqs)): ?>
                                <?php foreach ($faqs as $faq): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold">#<?= (int)$faq['sort_order'] ?></span>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-navy mb-1"><?= htmlspecialchars($faq['question_en']) ?></div>
                                            <div class="text-muted small"><i class="bi bi-translate me-1 text-primary"></i><?= htmlspecialchars($faq['question_id']) ?></div>
                                        </td>
                                        <td>
                                            <div class="text-secondary small mb-1 text-truncate" style="max-width: 380px;">
                                                <strong>EN:</strong> <?= htmlspecialchars(strip_tags($faq['answer_en'])) ?>
                                            </div>
                                            <div class="text-muted small text-truncate" style="max-width: 380px;">
                                                <strong>ID:</strong> <?= htmlspecialchars(strip_tags($faq['answer_id'])) ?>
                                            </div>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Edit FAQ"
                                                        onclick="openEditFaqModal(<?= htmlspecialchars(json_encode($faq), ENT_QUOTES, 'UTF-8') ?>)">
                                                    <i class="bi bi-pencil-fill" style="font-size: 12px;"></i>
                                                </button>
                                                <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/faqs/delete&id=<?= (int)$faq['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus pertanyaan FAQ ini?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus FAQ">
                                                        <i class="bi bi-trash3-fill" style="font-size: 12px;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                            <i class="bi bi-question-diamond display-4 text-secondary mb-3 opacity-50"></i>
                                            <h6 class="fw-semibold">Belum Ada Daftar Pertanyaan (FAQ)</h6>
                                            <p class="small text-muted mb-3">Tambahkan item FAQ baru untuk membantu pengunjung memahami tata cara website.</p>
                                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addFaqModal">
                                                <i class="bi bi-plus-lg me-1"></i>Tambah FAQ Pertama
                                            </button>
                                        </div>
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

<!-- Modal: Tambah FAQ Baru -->
<div class="modal fade" id="addFaqModal" tabindex="-1" aria-labelledby="addFaqModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header bg-light py-3 px-4 border-bottom">
                <h5 class="modal-title fw-bold text-navy" id="addFaqModalLabel">
                    <i class="bi bi-patch-question-fill me-2 text-primary"></i>Tambah Pertanyaan Umum (FAQ)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/faqs/store">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-9">
                            <label class="form-label fw-bold small text-muted">Pertanyaan (Bahasa Inggris / English) <span class="text-danger">*</span></label>
                            <input type="text" name="question_en" class="form-control" placeholder="e.g., How do I renew my annual INI professional membership?" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted">Urutan (Sort Order)</label>
                            <input type="number" name="sort_order" class="form-control" value="1" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Pertanyaan (Bahasa Indonesia)</label>
                            <input type="text" name="question_id" class="form-control" placeholder="contoh: Bagaimana cara memperpanjang masa berlaku keanggotaan INI?">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Jawaban (English) <span class="text-danger">*</span></label>
                            <textarea name="answer_en" class="form-control" rows="5" placeholder="Detailed answer in English..." required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Jawaban (Bahasa Indonesia)</label>
                            <textarea name="answer_id" class="form-control" rows="5" placeholder="Penjelasan jawaban dalam Bahasa Indonesia..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-3 px-4 border-top">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                        <i class="bi bi-save me-1"></i>Simpan FAQ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit FAQ -->
<div class="modal fade" id="editFaqModal" tabindex="-1" aria-labelledby="editFaqModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header bg-light py-3 px-4 border-bottom">
                <h5 class="modal-title fw-bold text-navy" id="editFaqModalLabel">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Pertanyaan Umum (FAQ)
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editFaqForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-9">
                            <label class="form-label fw-bold small text-muted">Pertanyaan (English) <span class="text-danger">*</span></label>
                            <input type="text" name="question_en" id="edit_question_en" class="form-control" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold small text-muted">Urutan (Sort Order)</label>
                            <input type="number" name="sort_order" id="edit_sort_order" class="form-control" min="0">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Pertanyaan (Bahasa Indonesia)</label>
                            <input type="text" name="question_id" id="edit_question_id" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Jawaban (English) <span class="text-danger">*</span></label>
                            <textarea name="answer_en" id="edit_answer_en" class="form-control" rows="5" required></textarea>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-bold small text-muted">Jawaban (Bahasa Indonesia)</label>
                            <textarea name="answer_id" id="edit_answer_id" class="form-control" rows="5"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-3 px-4 border-top">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                        <i class="bi bi-arrow-repeat me-1"></i>Perbarui FAQ
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditFaqModal(faq) {
    document.getElementById('editFaqForm').action = '<?= ADMIN_BASE_URL ?>index.php?page=admin/faqs/update&id=' + faq.id;
    document.getElementById('edit_question_en').value = faq.question_en || '';
    document.getElementById('edit_question_id').value = faq.question_id || '';
    document.getElementById('edit_answer_en').value = faq.answer_en || '';
    document.getElementById('edit_answer_id').value = faq.answer_id || '';
    document.getElementById('edit_sort_order').value = faq.sort_order || '0';

    var editModal = new bootstrap.Modal(document.getElementById('editFaqModal'));
    editModal.show();
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
