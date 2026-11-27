<?php
$pageTitle = 'Manajemen Mitra & Kolaborator - INI Admin Panel';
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
                    <h1 class="page-title h3 fw-bold mb-1" style="color: #0F172A;">Mitra Riset &amp; Kolaborator</h1>
                    <p class="page-subtitle text-muted mb-0" style="font-size: 13.5px;">
                        Kelola jaringan kerjasama institusi riset, universitas, rumah sakit rujukan, dan lembaga pendukung neurosains.
                    </p>
                </div>
                <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addPartnerModal">
                    <i class="bi bi-building-add me-1"></i>Tambah Mitra Baru
                </button>
            </div>

            <!-- Partners Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                        <i class="bi bi-diagram-3 me-2 text-primary"></i>Daftar Institusi &amp; Lembaga Terafiliasi
                    </h5>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-1.5" style="font-size: 11px;">
                        Total <?= count($partners) ?> Mitra
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                        <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                            <tr>
                                <th class="ps-4" style="width: 70px;">Urutan</th>
                                <th style="width: 100px;">Logo</th>
                                <th>Nama Institusi / Organisasi</th>
                                <th>Tautan Situs Resmi</th>
                                <th class="text-end pe-4" style="width: 110px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($partners)): ?>
                                <?php foreach ($partners as $partner): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge bg-light text-dark border px-2.5 py-1.5 fw-bold">#<?= (int)$partner['sort_order'] ?></span>
                                        </td>
                                        <td>
                                            <?php if (!empty($partner['logo_path'])): ?>
                                                <div class="bg-white p-1 rounded-3 border d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 40px;">
                                                    <img src="<?= htmlspecialchars(str_starts_with($partner['logo_path'], 'http') ? $partner['logo_path'] : (USER_BASE_URL . ltrim($partner['logo_path'], '/'))) ?>" 
                                                         alt="<?= htmlspecialchars($partner['name']) ?>" 
                                                         style="max-width: 100%; max-height: 100%; object-fit: contain;">
                                                </div>
                                            <?php else: ?>
                                                <div class="bg-light rounded-3 text-muted d-inline-flex align-items-center justify-content-center" style="width: 60px; height: 40px; font-size: 11px;">
                                                    <i class="bi bi-image text-secondary"></i>
                                                </div>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <div class="fw-bold text-navy mb-0.5"><?= htmlspecialchars($partner['name']) ?></div>
                                            <small class="text-muted"><?= htmlspecialchars($partner['logo_path'] ?? 'Tidak ada logo khusus') ?></small>
                                        </td>
                                        <td>
                                            <?php if (!empty($partner['website_url'])): ?>
                                                <a href="<?= htmlspecialchars($partner['website_url']) ?>" target="_blank" rel="noopener noreferrer" class="text-decoration-none text-primary small d-inline-flex align-items-center gap-1">
                                                    <i class="bi bi-box-arrow-up-right" style="font-size: 11px;"></i>
                                                    <span class="text-truncate" style="max-width: 280px;"><?= htmlspecialchars($partner['website_url']) ?></span>
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small">—</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Edit Mitra"
                                                        onclick="openEditPartnerModal(<?= htmlspecialchars(json_encode($partner), ENT_QUOTES, 'UTF-8') ?>)">
                                                    <i class="bi bi-pencil-fill" style="font-size: 12px;"></i>
                                                </button>
                                                <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/partners/delete&id=<?= (int)$partner['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus data mitra ini?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Mitra">
                                                        <i class="bi bi-trash3-fill" style="font-size: 12px;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="d-flex flex-column align-items-center justify-content-center text-muted">
                                            <i class="bi bi-diagram-3 display-4 text-secondary mb-3 opacity-50"></i>
                                            <h6 class="fw-semibold">Belum Ada Mitra Kolaborator</h6>
                                            <p class="small text-muted mb-3">Tambahkan institusi universitas, rumah sakit pendidikan, atau lembaga penelitian pendukung.</p>
                                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#addPartnerModal">
                                                <i class="bi bi-plus-lg me-1"></i>Tambah Mitra Pertama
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

<!-- Modal: Tambah Mitra Baru -->
<div class="modal fade" id="addPartnerModal" tabindex="-1" aria-labelledby="addPartnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header bg-light py-3 px-4 border-bottom">
                <h5 class="modal-title fw-bold text-navy" id="addPartnerModalLabel">
                    <i class="bi bi-building-add me-2 text-primary"></i>Tambah Mitra &amp; Kolaborator
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/partners/store">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Nama Institusi / Organisasi <span class="text-danger">*</span></label>
                            <input type="text" name="name" class="form-control" placeholder="contoh: Fakultas Kedokteran Universitas Indonesia" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Path / URL Logo Institusi</label>
                            <input type="text" name="logo_path" class="form-control" placeholder="contoh: assets/images/partners/ui-logo.png atau https://...">
                            <small class="text-muted" style="font-size: 11px;">Bisa path lokal atau link gambar online</small>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Website Resmi</label>
                            <input type="url" name="website_url" class="form-control" placeholder="https://fk.ui.ac.id">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Urutan Tampilan (Sort Order)</label>
                            <input type="number" name="sort_order" class="form-control" value="1" min="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-3 px-4 border-top">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                        <i class="bi bi-save me-1"></i>Simpan Mitra
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal: Edit Mitra -->
<div class="modal fade" id="editPartnerModal" tabindex="-1" aria-labelledby="editPartnerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4 overflow-hidden">
            <div class="modal-header bg-light py-3 px-4 border-bottom">
                <h5 class="modal-title fw-bold text-navy" id="editPartnerModalLabel">
                    <i class="bi bi-pencil-square me-2 text-primary"></i>Edit Data Mitra
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="editPartnerForm" method="POST" action="">
                <?= csrf_field() ?>
                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Nama Institusi / Organisasi <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="edit_partner_name" class="form-control" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Path / URL Logo</label>
                            <input type="text" name="logo_path" id="edit_partner_logo" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Website Resmi</label>
                            <input type="url" name="website_url" id="edit_partner_website" class="form-control">
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold small text-muted">Urutan Tampilan (Sort Order)</label>
                            <input type="number" name="sort_order" id="edit_partner_sort" class="form-control" min="0">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light py-3 px-4 border-top">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">
                        <i class="bi bi-arrow-repeat me-1"></i>Perbarui Mitra
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function openEditPartnerModal(partner) {
    document.getElementById('editPartnerForm').action = '<?= ADMIN_BASE_URL ?>index.php?page=admin/partners/update&id=' + partner.id;
    document.getElementById('edit_partner_name').value = partner.name || '';
    document.getElementById('edit_partner_logo').value = partner.logo_path || '';
    document.getElementById('edit_partner_website').value = partner.website_url || '';
    document.getElementById('edit_partner_sort').value = partner.sort_order || '0';

    var editModal = new bootstrap.Modal(document.getElementById('editPartnerModal'));
    editModal.show();
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
