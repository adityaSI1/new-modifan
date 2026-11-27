<?php
$pageTitle = 'Manajemen Publikasi Ilmiah & Jurnal - INI Admin Panel';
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
                    <h1 class="page-title h3 fw-bold mb-1" style="color: #0F172A;">Pusat Jurnal &amp; Publikasi Ilmiah</h1>
                    <p class="page-subtitle text-muted mb-0" style="font-size: 13.5px;">
                        Kelola naskah penelitian, artikel jurnal neurosains terindeks, abstrak dwibahasa, dan berkas PDF publikasi.
                    </p>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addPubModal">
                    <i class="bi bi-journal-plus me-1"></i>Tambah Publikasi Baru
                </button>
            </div>

            <!-- Publications Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                        <i class="bi bi-journal-text me-2 text-primary"></i>Daftar Karya Ilmiah &amp; Jurnal Resmi
                    </h5>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-1.5" style="font-size: 11px;">
                        Total <?= count($publications) ?> Naskah
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                            <tr>
                                <th class="ps-4">Judul Publikasi</th>
                                <th>Jurnal / Edisi</th>
                                <th>Penulis (Authors)</th>
                                <th>Tanggal Terbit</th>
                                <th class="text-center">Unggulan</th>
                                <th class="text-end pe-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($publications)): ?>
                                <?php foreach ($publications as $pub): ?>
                                    <tr>
                                        <td class="ps-4" style="max-width: 320px;">
                                            <div class="fw-bold text-navy mb-0.5"><?= htmlspecialchars($pub['title_en']) ?></div>
                                            <small class="text-muted text-truncate d-block"><?= htmlspecialchars($pub['title_id'] ?? '') ?></small>
                                        </td>
                                        <td>
                                            <div class="fw-semibold text-primary"><?= htmlspecialchars($pub['journal_name'] ?? 'Journal of Neuroscience in Indonesia') ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($pub['volume_issue'] ?? '') ?></small>
                                        </td>
                                        <td>
                                            <div class="text-secondary"><?= htmlspecialchars($pub['authors']) ?></div>
                                        </td>
                                        <td class="text-secondary small">
                                            <?= date('d M Y', strtotime($pub['publish_date'])) ?>
                                        </td>
                                        <td class="text-center">
                                            <?php if (!empty($pub['is_featured'])): ?>
                                                <span class="badge bg-warning-subtle text-warning-emphasis border border-warning-subtle rounded-pill px-2.5 py-1">
                                                    <i class="bi bi-star-fill me-1"></i>Featured
                                                </span>
                                            <?php else: ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Edit Publikasi"
                                                        onclick="openEditPubModal(<?= htmlspecialchars(json_encode($pub), ENT_QUOTES, 'UTF-8') ?>)">
                                                    <i class="bi bi-pencil-fill" style="font-size: 12px;"></i>
                                                </button>
                                                <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/publications/delete&id=<?= (int)$pub['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus naskah publikasi ini?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Publikasi">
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
                                        <i class="bi bi-journal-x fs-1 d-block mb-2"></i>
                                        Belum ada naskah publikasi ilmiah. Klik "Tambah Publikasi Baru" di atas.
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

<!-- Modal Tambah Publikasi Baru -->
<div class="modal fade" id="addPubModal" tabindex="-1" aria-labelledby="addPubModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/publications/store">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy" id="addPubModalLabel">
                        <i class="bi bi-journal-plus me-2 text-primary"></i>Tambah Publikasi Ilmiah Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Naskah (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" class="form-control form-control-sm" required placeholder="Contoh: Advancing Functional MRI Biomarkers for Early Stroke Detection">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Naskah (Bahasa Indonesia)</label>
                        <input type="text" name="title_id" class="form-control form-control-sm" placeholder="Contoh: Kemajuan Biomarker fMRI untuk Deteksi Dini Stroke">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Nama Jurnal / Prosiding</label>
                            <input type="text" name="journal_name" class="form-control form-control-sm" value="Journal of Neuroscience in Indonesia">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Volume & Edisi</label>
                            <input type="text" name="volume_issue" class="form-control form-control-sm" placeholder="Vol. 6, No. 1, 2026">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Daftar Penulis (Authors) <span class="text-danger">*</span></label>
                        <input type="text" name="authors" class="form-control form-control-sm" required placeholder="Contoh: dr. Irawan Satriotomo, Ph.D., Dr. Sari Wulandari, Sp.N">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Abstrak (English)</label>
                        <textarea name="abstract_en" class="form-control form-control-sm" rows="3" placeholder="Abstract text in English..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Abstrak (Bahasa Indonesia)</label>
                        <textarea name="abstract_id" class="form-control form-control-sm" rows="3" placeholder="Teks abstrak dalam Bahasa Indonesia..."></textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Tanggal Publikasi</label>
                            <input type="date" name="publish_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Tautan PDF / DOI</label>
                            <input type="text" name="pdf_file" class="form-control form-control-sm" placeholder="https://doi.org/10.1016/... atau assets/docs/paper.pdf">
                        </div>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="addIsFeatured" value="1">
                        <label class="form-check-label fw-bold" style="font-size: 13px;" for="addIsFeatured">Tandai sebagai Publikasi Utama (Featured on Homepage/Media)</label>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Simpan Publikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Publikasi -->
<div class="modal fade" id="editPubModal" tabindex="-1" aria-labelledby="editPubModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" id="editPubForm" action="">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy" id="editPubModalLabel">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>Perbarui Publikasi Ilmiah
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Naskah (English)</label>
                        <input type="text" name="title_en" id="editTitleEn" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Naskah (Bahasa Indonesia)</label>
                        <input type="text" name="title_id" id="editTitleId" class="form-control form-control-sm">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Nama Jurnal</label>
                            <input type="text" name="journal_name" id="editJournalName" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Volume & Edisi</label>
                            <input type="text" name="volume_issue" id="editVolumeIssue" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Daftar Penulis</label>
                        <input type="text" name="authors" id="editAuthors" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Abstrak (English)</label>
                        <textarea name="abstract_en" id="editAbstractEn" class="form-control form-control-sm" rows="3"></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Abstrak (Bahasa Indonesia)</label>
                        <textarea name="abstract_id" id="editAbstractId" class="form-control form-control-sm" rows="3"></textarea>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Tanggal Publikasi</label>
                            <input type="date" name="publish_date" id="editPublishDate" class="form-control form-control-sm">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Tautan PDF / DOI</label>
                            <input type="text" name="pdf_file" id="editPdfFile" class="form-control form-control-sm">
                        </div>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="editIsFeatured" value="1">
                        <label class="form-check-label fw-bold" style="font-size: 13px;" for="editIsFeatured">Tandai sebagai Publikasi Utama (Featured)</label>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditPubModal(pub) {
    const form = document.getElementById('editPubForm');
    form.action = '<?= ADMIN_BASE_URL ?>index.php?page=admin/publications/update&id=' + pub.id;
    document.getElementById('editTitleEn').value = pub.title_en || '';
    document.getElementById('editTitleId').value = pub.title_id || '';
    document.getElementById('editJournalName').value = pub.journal_name || '';
    document.getElementById('editVolumeIssue').value = pub.volume_issue || '';
    document.getElementById('editAuthors').value = pub.authors || '';
    document.getElementById('editAbstractEn').value = pub.abstract_en || '';
    document.getElementById('editAbstractId').value = pub.abstract_id || '';
    document.getElementById('editPublishDate').value = pub.publish_date || '';
    document.getElementById('editPdfFile').value = pub.pdf_file || '';
    document.getElementById('editIsFeatured').checked = (pub.is_featured == 1);

    const modal = new bootstrap.Modal(document.getElementById('editPubModal'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
