<?php
$pageTitle = 'Kelola Menu Navigasi - INI Admin Panel';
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
                    <h1 class="page-title h3 fw-bold mb-1" style="color: #0F172A;">Manajemen Menu & Navigasi</h1>
                    <p class="page-subtitle text-muted mb-0" style="font-size: 13.5px;">
                        Kelola struktur menu header publik & portal anggota secara langsung (sinkron otomatis dengan front-end).
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= USER_BASE_URL ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Lihat Website Publik
                    </a>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addMenuModal">
                        <i class="bi bi-plus-circle me-1"></i>Tambah Menu Baru
                    </button>
                </div>
            </div>

            <!-- Notice card -->
            <div class="card border-0 bg-primary-subtle text-primary-emphasis p-3 rounded-3 mb-4 shadow-xs">
                <div class="d-flex align-items-center gap-3">
                    <i class="bi bi-info-circle-fill fs-4 text-primary"></i>
                    <div style="font-size: 13px;">
                        Menu di bawah ini mengontrol navigasi utama website INI pada versi <strong>Bahasa Inggris</strong> dan <strong>Bahasa Indonesia</strong>.
                        Urutan menu dapat diatur melalui kolom <strong>Nomor Urut</strong>.
                    </div>
                </div>
            </div>

            <!-- Table Card -->
            <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                        <i class="bi bi-list-nested me-2 text-primary"></i>Daftar Item Menu Navigasi Aktif (<?= count($menus) ?>)
                    </h5>
                    <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-1.5" style="font-size: 11px;">
                        Tabel: `menus`
                    </span>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 13.5px;">
                        <thead class="table-light text-muted text-uppercase" style="font-size: 11px; letter-spacing: 0.5px;">
                            <tr>
                                <th class="ps-4" style="width: 80px;">Urutan</th>
                                <th>Judul (English)</th>
                                <th>Judul (Bahasa ID)</th>
                                <th>Target URL / Halaman</th>
                                <th>Target Window</th>
                                <th class="text-center" style="width: 120px;">Status</th>
                                <th class="text-end pe-4" style="width: 160px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (!empty($menus)): ?>
                                <?php foreach ($menus as $m): ?>
                                    <tr>
                                        <td class="ps-4">
                                            <span class="badge bg-light text-dark border fw-bold px-2.5 py-1.5">
                                                #<?= (int)$m['sort_order'] ?>
                                            </span>
                                        </td>
                                        <td class="fw-bold text-navy">
                                            <i class="bi bi-link-45deg me-1 text-primary"></i>
                                            <?= htmlspecialchars($m['title_en']) ?>
                                        </td>
                                        <td>
                                            <span class="text-secondary"><?= htmlspecialchars($m['title_id']) ?></span>
                                        </td>
                                        <td>
                                            <code class="px-2 py-1 bg-light text-primary rounded border" style="font-size: 12px;">
                                                <?= htmlspecialchars($m['url']) ?>
                                            </code>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary-subtle text-secondary" style="font-size: 11px;">
                                                <?= htmlspecialchars($m['target'] ?? '_self') ?>
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/menus/toggle&id=<?= (int)$m['id'] ?>" class="d-inline">
                                                <?= csrf_field() ?>
                                                <button type="submit" class="btn btn-sm p-0 border-0 bg-transparent" title="Klik untuk mengubah status">
                                                    <?php if ((int)$m['is_active'] === 1): ?>
                                                        <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 rounded-pill">
                                                            <i class="bi bi-check-circle-fill me-1"></i>Aktif
                                                        </span>
                                                    <?php else: ?>
                                                        <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2.5 py-1.5 rounded-pill">
                                                            <i class="bi bi-x-circle-fill me-1"></i>Nonaktif
                                                        </span>
                                                    <?php endif; ?>
                                                </button>
                                            </form>
                                        </td>
                                        <td class="text-end pe-4">
                                            <div class="d-flex align-items-center justify-content-end gap-1">
                                                <button type="button" class="btn btn-outline-primary btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Edit Menu" 
                                                        onclick="openEditMenuModal(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8') ?>)">
                                                    <i class="bi bi-pencil-fill" style="font-size: 12px;"></i>
                                                </button>
                                                <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/menus/delete&id=<?= (int)$m['id'] ?>" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus item menu ini?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Menu">
                                                        <i class="bi bi-trash3-fill" style="font-size: 12px;"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="text-center py-5 text-muted">
                                        <i class="bi bi-menu-button-wide fs-1 d-block mb-2"></i>
                                        Belum ada data menu navigasi. Klik tombol "Tambah Menu Baru" di atas.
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

<!-- Modal Tambah Menu Baru -->
<div class="modal fade" id="addMenuModal" tabindex="-1" aria-labelledby="addMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/menus/store">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy" id="addMenuModalLabel">
                        <i class="bi bi-plus-circle me-2 text-primary"></i>Tambah Menu Navigasi Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Menu (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" class="form-control form-control-sm" required placeholder="Contoh: Publications & Journals">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Menu (Bahasa Indonesia) <span class="text-danger">*</span></label>
                        <input type="text" name="title_id" class="form-control form-control-sm" required placeholder="Contoh: Publikasi & Jurnal">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Target URL / File Halaman <span class="text-danger">*</span></label>
                        <input type="text" name="url" class="form-control form-control-sm" required placeholder="Contoh: publications.php atau https://...">
                        <div class="form-text" style="font-size: 11.5px;">Masukkan nama file halaman (misal: <code>events.php</code>) atau tautan luar.</div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Nomor Urutan</label>
                            <input type="number" name="sort_order" class="form-control form-control-sm" value="<?= count($menus) + 1 ?>" min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Target Window</label>
                            <select name="target" class="form-select form-select-sm">
                                <option value="_self">Tab Saat Ini (_self)</option>
                                <option value="_blank">Tab Baru (_blank)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="isActiveCheck" value="1" checked>
                        <label class="form-check-label fw-bold" for="isActiveCheck" style="font-size: 13px;">Tampilkan Menu ini di Header (Aktif)</label>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Simpan Menu</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Menu -->
<div class="modal fade" id="editMenuModal" tabindex="-1" aria-labelledby="editMenuModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" id="editMenuForm" action="">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy" id="editMenuModalLabel">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>Perbarui Menu Navigasi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Menu (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" id="editTitleEn" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Menu (Bahasa Indonesia) <span class="text-danger">*</span></label>
                        <input type="text" name="title_id" id="editTitleId" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Target URL / File Halaman <span class="text-danger">*</span></label>
                        <input type="text" name="url" id="editUrl" class="form-control form-control-sm" required>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Nomor Urutan</label>
                            <input type="number" name="sort_order" id="editSortOrder" class="form-control form-control-sm" min="0">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Target Window</label>
                            <select name="target" id="editTarget" class="form-select form-select-sm">
                                <option value="_self">Tab Saat Ini (_self)</option>
                                <option value="_blank">Tab Baru (_blank)</option>
                            </select>
                        </div>
                    </div>
                    <div class="form-check form-switch mt-2">
                        <input class="form-check-input" type="checkbox" name="is_active" id="editIsActive" value="1">
                        <label class="form-check-label fw-bold" for="editIsActive" style="font-size: 13px;">Tampilkan Menu ini di Header (Aktif)</label>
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
function openEditMenuModal(menu) {
    const form = document.getElementById('editMenuForm');
    form.action = '<?= ADMIN_BASE_URL ?>index.php?page=admin/menus/update&id=' + menu.id;
    document.getElementById('editTitleEn').value = menu.title_en || '';
    document.getElementById('editTitleId').value = menu.title_id || '';
    document.getElementById('editUrl').value = menu.url || '';
    document.getElementById('editSortOrder').value = menu.sort_order || 0;
    document.getElementById('editTarget').value = menu.target || '_self';
    document.getElementById('editIsActive').checked = parseInt(menu.is_active) === 1;

    const modal = new bootstrap.Modal(document.getElementById('editMenuModal'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
