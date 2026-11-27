<?php
$pageTitle = 'Manajemen Hibah, Karir & Panduan Klinis - INI Admin Panel';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';

$activeTab = $activeTab ?? 'grants';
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
                    <h1 class="page-title h3 fw-bold mb-1" style="color: #0F172A;">Pusat Hibah Riset, Karir & Panduan Klinis</h1>
                    <p class="page-subtitle text-muted mb-0" style="font-size: 13.5px;">
                        Kelola skema hibah riset, peluang fellowship global, serta pedoman praktik klinis (PPK) yang tayang di Portal Anggota.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <a href="<?= USER_BASE_URL ?>member/grants.php" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-box-arrow-up-right me-1"></i>Buka Portal Member
                    </a>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <ul class="nav nav-pills mb-4 gap-2 border-bottom pb-3" id="oppTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-bold <?= $activeTab === 'grants' ? 'active' : '' ?>" id="tab-grants-btn" data-bs-toggle="pill" data-bs-target="#tab-grants" type="button" role="tab">
                        <i class="bi bi-mortarboard-fill me-1.5"></i>Grants & Travel Awards (<?= count($grants) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-bold <?= $activeTab === 'careers' ? 'active' : '' ?>" id="tab-careers-btn" data-bs-toggle="pill" data-bs-target="#tab-careers" type="button" role="tab">
                        <i class="bi bi-briefcase-fill me-1.5"></i>Careers & Fellowships (<?= count($careers) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-bold <?= $activeTab === 'guidelines' ? 'active' : '' ?>" id="tab-guidelines-btn" data-bs-toggle="pill" data-bs-target="#tab-guidelines" type="button" role="tab">
                        <i class="bi bi-journal-bookmark-fill me-1.5"></i>Panduan Klinis PPK (<?= count($guidelines) ?>)
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="oppTabsContent">

                <!-- TAB 1: GRANTS & AWARDS -->
                <div class="tab-pane fade <?= $activeTab === 'grants' ? 'show active' : '' ?>" id="tab-grants" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                                <i class="bi bi-award me-2 text-primary"></i>Daftar Skema Hibah & Beasiswa Perjalanan Aktif
                            </h5>
                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addGrantModal">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Skema Hibah Baru
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">Nama Skema Hibah</th>
                                        <th>Pendanaan</th>
                                        <th>Batas Waktu</th>
                                        <th>Kriteria / Sasaran</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($grants)): ?>
                                        <?php foreach ($grants as $g): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-bold text-navy"><?= htmlspecialchars($g['name']) ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars(mb_substr($g['description'], 0, 75)) ?>...</small>
                                                </td>
                                                <td><span class="badge bg-primary-subtle text-primary border fw-bold"><?= htmlspecialchars($g['funding']) ?></span></td>
                                                <td><small class="text-muted"><?= htmlspecialchars($g['deadline']) ?></small></td>
                                                <td><small class="text-muted"><?= htmlspecialchars(mb_substr($g['eligibility'] ?? '', 0, 60)) ?>...</small></td>
                                                <td class="text-center">
                                                    <span class="badge rounded-pill px-2.5 py-1 <?= $g['status'] === 'Open' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>">
                                                        <?= htmlspecialchars($g['status']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/opportunities/deleteGrant&id=<?= (int)$g['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus skema hibah ini?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Hibah">
                                                            <i class="bi bi-trash3-fill" style="font-size: 12px;"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada skema hibah terdaftar.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Proposal Permohonan Anggota -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 px-4 border-bottom">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 14.5px;">
                                <i class="bi bi-file-earmark-text me-2 text-primary"></i>Pengajuan Proposal Riset dari Anggota (<?= count($grantApps) ?>)
                            </h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">No. Ref</th>
                                        <th>Nama Anggota</th>
                                        <th>Judul Proposal</th>
                                        <th>Anggaran Diajukan</th>
                                        <th>Status Evaluasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($grantApps)): ?>
                                        <?php foreach ($grantApps as $ga): ?>
                                            <tr>
                                                <td class="ps-4"><code><?= htmlspecialchars($ga['reference_no']) ?></code></td>
                                                <td><strong><?= htmlspecialchars($ga['user_name'] ?? '—') ?></strong></td>
                                                <td><?= htmlspecialchars($ga['title']) ?></td>
                                                <td><?= htmlspecialchars($ga['budget']) ?></td>
                                                <td><span class="badge bg-warning-subtle text-warning-emphasis"><?= htmlspecialchars($ga['status']) ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada pengajuan proposal dari dokter anggota.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: CAREERS & FELLOWSHIPS -->
                <div class="tab-pane fade <?= $activeTab === 'careers' ? 'show active' : '' ?>" id="tab-careers" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                                <i class="bi bi-briefcase me-2 text-primary"></i>Daftar Peluang Fellowship Klinis & Karir Saraf
                            </h5>
                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addCareerModal">
                                <i class="bi bi-plus-circle me-1"></i>Tambah Peluang Fellowship Baru
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">Posisi Fellowship / Karir</th>
                                        <th>Institusi Penyelenggara</th>
                                        <th>Lokasi</th>
                                        <th>Tipe Program</th>
                                        <th>Tenggat Pendaftaran</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($careers)): ?>
                                        <?php foreach ($careers as $c): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-bold text-navy"><?= htmlspecialchars($c['position_title']) ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($c['department'] ?? '') ?></small>
                                                </td>
                                                <td><span class="fw-semibold"><?= htmlspecialchars($c['institution']) ?></span></td>
                                                <td><?= htmlspecialchars($c['location']) ?></td>
                                                <td><span class="badge bg-info-subtle text-info border"><?= htmlspecialchars($c['job_type']) ?></span></td>
                                                <td><small class="text-muted"><?= htmlspecialchars($c['deadline']) ?></small></td>
                                                <td class="text-center">
                                                    <span class="badge rounded-pill px-2.5 py-1 <?= $c['status'] === 'Active' ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' ?>">
                                                        <?= htmlspecialchars($c['status']) ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/opportunities/deleteCareer&id=<?= (int)$c['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus peluang karir ini?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Fellowship">
                                                            <i class="bi bi-trash3-fill" style="font-size: 12px;"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="7" class="text-center py-4 text-muted">Belum ada peluang fellowship terdaftar.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pelamar Fellowship Anggota -->
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 px-4 border-bottom">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 14.5px;">
                                <i class="bi bi-people me-2 text-primary"></i>Berkas Pelamar Fellowship dari Dokter Anggota (<?= count($careerApps) ?>)
                            </h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">No. Ref</th>
                                        <th>Nama Pelamar</th>
                                        <th>Posisi Dilamar</th>
                                        <th>Institusi Tujuan</th>
                                        <th>Status Seleksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($careerApps)): ?>
                                        <?php foreach ($careerApps as $ca): ?>
                                            <tr>
                                                <td class="ps-4"><code><?= htmlspecialchars($ca['reference_no']) ?></code></td>
                                                <td>
                                                    <strong><?= htmlspecialchars($ca['applicant_name']) ?></strong><br>
                                                    <small class="text-muted"><?= htmlspecialchars($ca['applicant_email']) ?></small>
                                                </td>
                                                <td><?= htmlspecialchars($ca['position_title']) ?></td>
                                                <td><?= htmlspecialchars($ca['institution']) ?></td>
                                                <td><span class="badge bg-primary-subtle text-primary border"><?= htmlspecialchars($ca['status']) ?></span></td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="5" class="text-center py-3 text-muted">Belum ada berkas pendaftaran fellowship dari anggota.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: GUIDELINES & PPK -->
                <div class="tab-pane fade <?= $activeTab === 'guidelines' ? 'show active' : '' ?>" id="tab-guidelines" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                                <i class="bi bi-journal-medical me-2 text-primary"></i>Panduan Praktik Klinis (PPK) & Konsensus Resmi INI
                            </h5>
                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addGuidelineModal">
                                <i class="bi bi-plus-circle me-1"></i>Terbitkan Panduan Baru
                            </button>
                        </div>
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">Judul Dokumen PPK</th>
                                        <th>Kategori</th>
                                        <th>Edisi / Versi</th>
                                        <th>Komite Penyusun</th>
                                        <th class="text-center">Unggulan</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($guidelines)): ?>
                                        <?php foreach ($guidelines as $gl): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <div class="fw-bold text-navy"><?= htmlspecialchars($gl['title']) ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($gl['title_en'] ?? '') ?></small>
                                                </td>
                                                <td><span class="badge bg-light text-dark border"><?= htmlspecialchars($gl['category']) ?></span></td>
                                                <td><?= htmlspecialchars($gl['version']) ?></td>
                                                <td><small class="text-muted"><?= htmlspecialchars($gl['committee'] ?? 'Komite Ilmiah INI') ?></small></td>
                                                <td class="text-center">
                                                    <?= !empty($gl['is_featured']) ? '<span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Ya</span>' : '<span class="text-muted">—</span>' ?>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/opportunities/deleteGuideline&id=<?= (int)$gl['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus panduan klinis ini?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Panduan">
                                                            <i class="bi bi-trash3-fill" style="font-size: 12px;"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada panduan klinis terdaftar.</td></tr>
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

<!-- Modal Tambah Skema Hibah -->
<div class="modal fade" id="addGrantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/opportunities/storeGrant">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy"><i class="bi bi-mortarboard me-2 text-primary"></i>Tambah Skema Hibah Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Nama Skema Hibah <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-sm" required placeholder="Contoh: INI Seed Grant 2026">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Nominal / Fasilitas <span class="text-danger">*</span></label>
                            <input type="text" name="funding" class="form-control form-control-sm" required placeholder="Hingga Rp 50.000.000">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Tenggat Waktu <span class="text-danger">*</span></label>
                            <input type="text" name="deadline" class="form-control form-control-sm" required placeholder="30 Juni 2026">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi Skema</label>
                        <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Tujuan dan cakupan pendanaan riset..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Kriteria Kelayakan Anggota</label>
                        <input type="text" name="eligibility" class="form-control form-control-sm" placeholder="Anggota aktif INI di bawah 45 tahun...">
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill fw-bold px-4">Simpan Skema Hibah</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Fellowship / Karir -->
<div class="modal fade" id="addCareerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/opportunities/storeCareer">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy"><i class="bi bi-briefcase me-2 text-primary"></i>Tambah Peluang Fellowship Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Judul Posisi Fellowship <span class="text-danger">*</span></label>
                        <input type="text" name="position_title" class="form-control form-control-sm" required placeholder="Clinical Fellowship in Neurovascular Intervention">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Institusi Mitra <span class="text-danger">*</span></label>
                            <input type="text" name="institution" class="form-control form-control-sm" required placeholder="National Neuroscience Institute">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Lokasi</label>
                            <input type="text" name="location" class="form-control form-control-sm" placeholder="Singapura / Jakarta">
                        </div>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Tipe Program</label>
                            <select name="job_type" class="form-select form-select-sm">
                                <option value="Clinical Fellowship">Clinical Fellowship</option>
                                <option value="Research Fellowship">Research Fellowship</option>
                                <option value="Specialist Vacancy">Lowongan Spesialis</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Batas Akhir</label>
                            <input type="text" name="deadline" class="form-control form-control-sm" placeholder="31 Juli 2026">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Deskripsi Singkat</label>
                        <textarea name="description" class="form-control form-control-sm" rows="3" placeholder="Fasilitas dan kurikulum fellowship..."></textarea>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill fw-bold px-4">Simpan Fellowship</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Tambah Panduan Klinis PPK -->
<div class="modal fade" id="addGuidelineModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/opportunities/storeGuideline">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy"><i class="bi bi-journal-medical me-2 text-primary"></i>Terbitkan Panduan Klinis Baru</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Judul Panduan Klinis (Bahasa ID) <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control form-control-sm" required placeholder="Panduan Praktik Klinis Tata Laksana Stroke...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Judul (English)</label>
                        <input type="text" name="title_en" class="form-control form-control-sm" placeholder="National Clinical Practice Guideline...">
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold small">Kategori</label>
                            <select name="category" class="form-select form-select-sm">
                                <option value="Panduan Klinis PPK">Panduan Klinis PPK</option>
                                <option value="Konsensus Nasional">Konsensus Nasional</option>
                                <option value="Clinical Pathway">Clinical Pathway</option>
                                <option value="Standar Kompetensi">Standar Kompetensi</option>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold small">Versi / Edisi</label>
                            <input type="text" name="version" class="form-control form-control-sm" value="Edisi 2026">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Komite Penyusun</label>
                        <input type="text" name="committee" class="form-control form-control-sm" placeholder="Kelompok Kerja Neurovaskuler & Stroke Center INI">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold small">Ringkasan Eksekutif</label>
                        <textarea name="summary" class="form-control form-control-sm" rows="3" placeholder="Poin-poin protokol klinis..."></textarea>
                    </div>
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" name="is_featured" id="featCheck" value="1" checked>
                        <label class="form-check-label fw-bold small" for="featCheck">Jadikan Dokumen Unggulan</label>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill fw-bold px-4">Terbitkan Panduan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
