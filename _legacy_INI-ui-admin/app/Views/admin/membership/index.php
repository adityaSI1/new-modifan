<?php
$pageTitle = 'Manajemen Keanggotaan & Kredensial - INI Admin Panel';
include __DIR__ . '/../layouts/header.php';
include __DIR__ . '/../layouts/sidebar.php';

$activeTab = $activeTab ?? 'members';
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
                    <h1 class="page-title h3 fw-bold mb-1" style="color: #0F172A;">Pusat Manajemen Keanggotaan & Kredensial</h1>
                    <p class="page-subtitle text-muted mb-0" style="font-size: 13.5px;">
                        Kelola data dokter anggota, verifikasi pembayaran iuran, persetujuan KTA, serta penerbitan sertifikat ilmiah resmi.
                    </p>
                </div>
                <div class="d-flex align-items-center gap-2">
                    <div class="dropdown">
                        <button class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold dropdown-toggle d-flex align-items-center gap-1" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-file-earmark-excel-fill"></i>
                            <span>Ekspor Laporan (Excel/CSV)</span>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 p-2" style="min-width: 280px; z-index: 1050;">
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/exportMembers">
                                    <i class="bi bi-people-fill text-primary fs-5"></i>
                                    <div>
                                        <strong class="d-block" style="font-size: 13px;">Ekspor Data Anggota</strong>
                                        <small class="text-muted" style="font-size: 11px;">Rekap KTA, Gelar, Institusi, & Status Aktif</small>
                                    </div>
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-1"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center gap-2 py-2 rounded-2" href="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/exportPayments">
                                    <i class="bi bi-receipt-cutoff text-success fs-5"></i>
                                    <div>
                                        <strong class="d-block" style="font-size: 13px;">Ekspor Data Pembayaran</strong>
                                        <small class="text-muted" style="font-size: 11px;">Rekap Invoices, Nominal, & Status Transaksi</small>
                                    </div>
                                </a>
                            </li>
                        </ul>
                    </div>
                    <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addMemberModal">
                        <i class="bi bi-person-plus-fill me-1"></i>Tambah Anggota Baru
                    </button>
                    <button type="button" class="btn btn-outline-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addCertModal">
                        <i class="bi bi-award-fill me-1"></i>Terbitkan Sertifikat
                    </button>
                </div>
            </div>

            <!-- Stats Bar -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                        <div class="rounded-3 bg-primary-subtle text-primary p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-people-fill fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block" style="font-size: 11.5px; font-weight: 600;">TOTAL ANGGOTA</small>
                            <strong class="fs-4 text-navy fw-bold"><?= (int)$stats['total'] ?></strong>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                        <div class="rounded-3 bg-success-subtle text-success p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-check-circle-fill fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block" style="font-size: 11.5px; font-weight: 600;">STATUS AKTIF</small>
                            <strong class="fs-4 text-success fw-bold"><?= (int)$stats['active'] ?></strong>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                        <div class="rounded-3 bg-warning-subtle text-warning p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-clock-history fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block" style="font-size: 11.5px; font-weight: 600;">MENUNGGU APPROVAL</small>
                            <strong class="fs-4 text-warning-emphasis fw-bold"><?= (int)$stats['pending'] ?></strong>
                        </div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="card border-0 shadow-sm rounded-4 p-3 d-flex flex-row align-items-center gap-3">
                        <div class="rounded-3 bg-info-subtle text-info p-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                            <i class="bi bi-credit-card-2-front fs-4"></i>
                        </div>
                        <div>
                            <small class="text-muted d-block" style="font-size: 11.5px; font-weight: 600;">TOTAL TRANSAKSI</small>
                            <strong class="fs-4 text-navy fw-bold"><?= count($payments) ?></strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Navigation Tabs -->
            <ul class="nav nav-pills mb-4 gap-2 border-bottom pb-3" id="membershipTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-bold <?= $activeTab === 'members' ? 'active' : '' ?>" id="tab-members-btn" data-bs-toggle="pill" data-bs-target="#tab-members" type="button" role="tab">
                        <i class="bi bi-person-vcard me-1.5"></i>Daftar Anggota & KTA (<?= count($members) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-bold <?= $activeTab === 'payments' ? 'active' : '' ?>" id="tab-payments-btn" data-bs-toggle="pill" data-bs-target="#tab-payments" type="button" role="tab">
                        <i class="bi bi-receipt me-1.5"></i>Verifikasi Pembayaran & Bukti Transfer (<?= count($payments) ?>)
                    </button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link rounded-pill px-3 py-1.5 fw-bold <?= $activeTab === 'certificates' ? 'active' : '' ?>" id="tab-certificates-btn" data-bs-toggle="pill" data-bs-target="#tab-certificates" type="button" role="tab">
                        <i class="bi bi-patch-check-fill me-1.5"></i>Sertifikat & Kredensial Resmi (<?= count($certificates) ?>)
                    </button>
                </li>
            </ul>

            <!-- Tab Content -->
            <div class="tab-content" id="membershipTabsContent">

                <!-- TAB 1: MEMBERS -->
                <div class="tab-pane fade <?= $activeTab === 'members' ? 'show active' : '' ?>" id="tab-members" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-3">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                                <i class="bi bi-people me-2 text-primary"></i>Pangkalan Data Anggota Terdaftar
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <input type="text" id="memberFilterInput" class="form-control form-control-sm" placeholder="Cari nama, email, atau KTA..." style="width: 250px;">
                                <a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/exportMembers" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" title="Unduh data seluruh anggota dalam format CSV / Excel">
                                    <i class="bi bi-file-earmark-excel-fill text-success"></i>
                                    <span>Ekspor CSV</span>
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" id="membersTable" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">No. KTA</th>
                                        <th>Nama Lengkap & Gelar</th>
                                        <th>Institusi / Rumah Sakit</th>
                                        <th>Tingkat Anggota</th>
                                        <th>Masa Berlaku</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($members)): ?>
                                        <?php foreach ($members as $m): ?>
                                            <?php 
                                            $st = strtolower((string)($m['membership_status'] ?? 'pending'));
                                            $statusBadge = match($st) {
                                                'active' => 'bg-success-subtle text-success border border-success-subtle',
                                                'pending' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                                'expired' => 'bg-secondary-subtle text-secondary border',
                                                'suspended' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                                default => 'bg-light text-dark'
                                            };
                                            ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2.5 py-1.5 fw-bold" style="font-size: 11.5px;">
                                                        <?= htmlspecialchars($m['member_number'] ?? 'PENDING') ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-navy"><?= htmlspecialchars($m['full_name'] ?? $m['user_name']) ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($m['email']) ?></small>
                                                </td>
                                                <td>
                                                    <div><?= htmlspecialchars($m['institution'] ?? 'Indonesia Neuroscience Institute') ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($m['academic_title'] ?? '') ?></small>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border px-2 py-1">
                                                        <?= htmlspecialchars($m['type_name_id'] ?? $m['type_name_en'] ?? 'Anggota Reguler') ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <small class="text-muted">
                                                        <?= !empty($m['expiry_date']) ? date('d M Y', strtotime($m['expiry_date'])) : '—' ?>
                                                    </small>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge rounded-pill px-2.5 py-1.5 <?= $statusBadge ?>">
                                                        <?= ucfirst($st) ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <div class="d-flex align-items-center justify-content-end gap-1">
                                                        <?php if ($st === 'pending'): ?>
                                                            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/approve&id=<?= (int)$m['id'] ?>" class="d-inline">
                                                                <?= csrf_field() ?>
                                                                <button type="submit" class="btn btn-success btn-sm px-2.5 py-1 rounded-pill" style="font-size: 11.5px;" title="Setujui Keanggotaan">
                                                                    <i class="bi bi-check2-circle me-1"></i>Approve
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                        <button type="button" class="btn btn-outline-primary btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Edit Profil Anggota"
                                                                onclick="openEditMemberModal(<?= htmlspecialchars(json_encode($m), ENT_QUOTES, 'UTF-8') ?>)">
                                                            <i class="bi bi-pencil-fill" style="font-size: 12px;"></i>
                                                        </button>
                                                        <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/delete&id=<?= (int)$m['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus data anggota ini beserta riwayat keanggotaannya?');">
                                                            <?= csrf_field() ?>
                                                            <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Anggota">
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
                                                <i class="bi bi-person-badge fs-1 d-block mb-2"></i>
                                                Belum ada data anggota. Klik "Tambah Anggota Baru" di atas.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: PAYMENTS -->
                <div class="tab-pane fade <?= $activeTab === 'payments' ? 'show active' : '' ?>" id="tab-payments" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                                <i class="bi bi-credit-card me-2 text-primary"></i>Riwayat Pembayaran & Tagihan Iuran
                            </h5>
                            <div class="d-flex align-items-center gap-2">
                                <span class="badge bg-secondary-subtle text-secondary-emphasis rounded-pill px-3 py-1.5" style="font-size: 11px;">
                                    Total <?= count($payments) ?> Tagihan
                                </span>
                                <a href="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/exportPayments" class="btn btn-outline-success btn-sm rounded-pill px-3 fw-bold d-inline-flex align-items-center gap-1.5 shadow-xs" title="Unduh rekapitulasi pembayaran dalam format CSV / Excel">
                                    <i class="bi bi-file-earmark-excel-fill text-success"></i>
                                    <span>Ekspor CSV</span>
                                </a>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">No. Invoice</th>
                                        <th>Nama Pembayar</th>
                                        <th>Deskripsi Tagihan</th>
                                        <th>Nominal (IDR)</th>
                                        <th>Metode</th>
                                        <th>Bukti Transfer</th>
                                        <th class="text-center">Status</th>
                                        <th class="text-end pe-4">Aksi Verifikasi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($payments)): ?>
                                        <?php foreach ($payments as $p): ?>
                                            <?php 
                                            $pStatus = strtolower((string)($p['status'] ?? 'pending'));
                                            $pBadge = match($pStatus) {
                                                'verified' => 'bg-success-subtle text-success border border-success-subtle',
                                                'paid' => 'bg-info-subtle text-info border border-info-subtle',
                                                'pending' => 'bg-warning-subtle text-warning-emphasis border border-warning-subtle',
                                                'rejected' => 'bg-danger-subtle text-danger border border-danger-subtle',
                                                default => 'bg-light text-dark'
                                            };
                                            ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <code class="fw-bold text-navy" style="font-size: 12px;"><?= htmlspecialchars($p['invoice_no']) ?></code>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-navy"><?= htmlspecialchars($p['user_name'] ?? '—') ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($p['user_email'] ?? '') ?></small>
                                                </td>
                                                <td>
                                                    <div><?= htmlspecialchars($p['description']) ?></div>
                                                    <small class="text-muted"><?= date('d M Y H:i', strtotime($p['created_at'])) ?></small>
                                                </td>
                                                <td class="fw-bold text-primary">
                                                    Rp <?= number_format((float)$p['amount'], 0, ',', '.') ?>
                                                </td>
                                                <td>
                                                    <span class="badge bg-light text-dark border">
                                                        <?= htmlspecialchars($p['payment_method']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if (!empty($p['proof_file'])): ?>
                                                        <a href="<?= USER_BASE_URL ?>uploads/payments/<?= htmlspecialchars($p['proof_file']) ?>" target="_blank" class="btn btn-outline-primary btn-sm px-2 py-0.5 rounded-pill" style="font-size: 11px;">
                                                            <i class="bi bi-image me-1"></i>Lihat Bukti
                                                        </a>
                                                    <?php else: ?>
                                                        <span class="text-muted small">QRIS / Online</span>
                                                    <?php endif; ?>
                                                </td>
                                                <td class="text-center">
                                                    <span class="badge rounded-pill px-2.5 py-1.5 <?= $pBadge ?>">
                                                        <?= ucfirst($pStatus) ?>
                                                    </span>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <?php if ($pStatus === 'pending' || $pStatus === 'paid'): ?>
                                                        <div class="d-flex align-items-center justify-content-end gap-1">
                                                            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/verifyPayment&id=<?= (int)$p['id'] ?>" class="d-inline">
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="payment_action" value="approve">
                                                                <button type="submit" class="btn btn-success btn-sm px-2.5 py-1 rounded-pill fw-bold" style="font-size: 11.5px;" title="Verifikasi & Aktifkan Anggota">
                                                                    <i class="bi bi-check-lg me-1"></i>Verifikasi
                                                                </button>
                                                            </form>
                                                            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/verifyPayment&id=<?= (int)$p['id'] ?>" class="d-inline">
                                                                <?= csrf_field() ?>
                                                                <input type="hidden" name="payment_action" value="reject">
                                                                <button type="submit" class="btn btn-outline-danger btn-sm px-2 py-1 rounded-pill" style="font-size: 11.5px;" title="Tolak Pembayaran">
                                                                    Tolak
                                                                </button>
                                                            </form>
                                                        </div>
                                                    <?php else: ?>
                                                        <small class="text-muted">
                                                            <?= !empty($p['paid_at']) ? 'Selesai: ' . date('d M Y', strtotime($p['paid_at'])) : '—' ?>
                                                        </small>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="8" class="text-center py-5 text-muted">
                                                <i class="bi bi-receipt fs-1 d-block mb-2"></i>
                                                Belum ada riwayat transaksi pembayaran.
                                            </td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: CERTIFICATES -->
                <div class="tab-pane fade <?= $activeTab === 'certificates' ? 'show active' : '' ?>" id="tab-certificates" role="tabpanel">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                            <div>
                                <h5 class="card-title fw-bold mb-0 text-navy" style="font-size: 15px;">
                                    <i class="bi bi-patch-check me-2 text-primary"></i>Pangkalan Data Sertifikat Ilmiah & SKP Resmi
                                </h5>
                                <small class="text-muted">Setiap sertifikat di bawah ini langsung dapat diverifikasi oleh masyarakat/instansi di halaman Publik.</small>
                            </div>
                            <button type="button" class="btn btn-primary btn-sm rounded-pill px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#addCertModal">
                                <i class="bi bi-plus-circle me-1"></i>Terbitkan Sertifikat Baru
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="font-size: 13px;">
                                <thead class="table-light text-muted text-uppercase" style="font-size: 11px;">
                                    <tr>
                                        <th class="ps-4">No. Sertifikat</th>
                                        <th>Nama Penerima</th>
                                        <th>Judul Kegiatan Ilmiah</th>
                                        <th>Tanggal Terbit</th>
                                        <th class="text-center">Link Verifikasi Publik</th>
                                        <th class="text-end pe-4">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (!empty($certificates)): ?>
                                        <?php foreach ($certificates as $c): ?>
                                            <tr>
                                                <td class="ps-4">
                                                    <span class="badge bg-success-subtle text-success border border-success-subtle px-2.5 py-1.5 fw-bold" style="font-size: 11.5px;">
                                                        <?= htmlspecialchars($c['certificate_number']) ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <div class="fw-bold text-navy"><?= htmlspecialchars($c['recipient_name'] ?? '—') ?></div>
                                                    <small class="text-muted"><?= htmlspecialchars($c['institution'] ?? '') ?></small>
                                                </td>
                                                <td>
                                                    <div class="text-navy fw-semibold"><?= htmlspecialchars($c['title_en'] ?? $c['title_id'] ?? '') ?></div>
                                                </td>
                                                <td>
                                                    <small class="text-muted"><?= date('d M Y', strtotime($c['issue_date'])) ?></small>
                                                </td>
                                                <td class="text-center">
                                                    <a href="<?= USER_BASE_URL ?>verify.php?cert=<?= urlencode($c['certificate_number']) ?>" target="_blank" class="btn btn-outline-info btn-sm px-2.5 py-1 rounded-pill" style="font-size: 11px;">
                                                        <i class="bi bi-shield-check me-1"></i>Uji Verifikasi Live &rarr;
                                                    </a>
                                                </td>
                                                <td class="text-end pe-4">
                                                    <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/deleteCertificate&id=<?= (int)$c['id'] ?>" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin membatalkan/menghapus sertifikat ini?');">
                                                        <?= csrf_field() ?>
                                                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-circle p-1.5" style="width: 32px; height: 32px;" title="Hapus Sertifikat">
                                                            <i class="bi bi-trash3-fill" style="font-size: 12px;"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr>
                                            <td colspan="6" class="text-center py-5 text-muted">
                                                <i class="bi bi-award fs-1 d-block mb-2"></i>
                                                Belum ada sertifikat yang diterbitkan.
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

<!-- Modal Tambah Anggota Baru -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/store">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy" id="addMemberModalLabel">
                        <i class="bi bi-person-plus me-2 text-primary"></i>Daftarkan Anggota Baru
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-sm" required placeholder="Contoh: Dr. dr. Budi Santoso, Sp.N">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Email Anggota <span class="text-danger">*</span></label>
                        <input type="email" name="email" class="form-control form-control-sm" required placeholder="budi.santoso@gmail.com">
                        <div class="form-text" style="font-size: 11px;">Akun login portal akan otomatis dibuatkan dengan password standar: <code>member123</code>.</div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Gelar Akademik & Spesialisasi</label>
                        <input type="text" name="academic_title" class="form-control form-control-sm" placeholder="Sp.N(K), FICA">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Institusi / Rumah Sakit</label>
                        <input type="text" name="institution" class="form-control form-control-sm" placeholder="RSUPN Cipto Mangunkusumo / FKUI">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Tingkat Keanggotaan</label>
                            <select name="membership_type_id" class="form-select form-select-sm">
                                <?php foreach ($membershipTypes as $mt): ?>
                                    <option value="<?= (int)$mt['id'] ?>">
                                        <?= htmlspecialchars($mt['name_id'] ?? $mt['name_en']) ?> (Rp <?= number_format((float)$mt['annual_fee_idr'], 0, ',', '.') ?>)
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Status Keanggotaan</label>
                            <select name="status" class="form-select form-select-sm">
                                <option value="Active">Aktif (Active)</option>
                                <option value="Pending">Menunggu (Pending)</option>
                                <option value="Suspended">Ditangguhkan</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Daftarkan Anggota</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Edit Anggota -->
<div class="modal fade" id="editMemberModal" tabindex="-1" aria-labelledby="editMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" id="editMemberForm" action="">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy" id="editMemberModalLabel">
                        <i class="bi bi-pencil-square me-2 text-primary"></i>Perbarui Data Anggota
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Nama Lengkap</label>
                        <input type="text" name="full_name" id="editFullName" class="form-control form-control-sm" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Gelar Akademik</label>
                        <input type="text" name="academic_title" id="editAcademicTitle" class="form-control form-control-sm">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Institusi</label>
                        <input type="text" name="institution" id="editInstitution" class="form-control form-control-sm">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Tingkat Keanggotaan</label>
                            <select name="membership_type_id" id="editTypeId" class="form-select form-select-sm">
                                <?php foreach ($membershipTypes as $mt): ?>
                                    <option value="<?= (int)$mt['id'] ?>">
                                        <?= htmlspecialchars($mt['name_id'] ?? $mt['name_en']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Status Keanggotaan</label>
                            <select name="status" id="editStatus" class="form-select form-select-sm">
                                <option value="Active">Active</option>
                                <option value="Pending">Pending</option>
                                <option value="Expired">Expired</option>
                                <option value="Suspended">Suspended</option>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Masa Berlaku KTA Sampai</label>
                        <input type="date" name="expiry_date" id="editExpiryDate" class="form-control form-control-sm">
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

<!-- Modal Terbitkan Sertifikat Baru -->
<div class="modal fade" id="addCertModal" tabindex="-1" aria-labelledby="addCertModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <form method="POST" action="<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/storeCertificate">
                <?= csrf_field() ?>
                <div class="modal-header border-bottom py-3 px-4">
                    <h5 class="modal-title fw-bold text-navy" id="addCertModalLabel">
                        <i class="bi bi-award me-2 text-primary"></i>Terbitkan Sertifikat SKP / Ilmiah Resmi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Pilih Anggota Penerima <span class="text-danger">*</span></label>
                        <select name="member_id" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Anggota --</option>
                            <?php foreach ($members as $mem): ?>
                                <option value="<?= (int)$mem['id'] ?>">
                                    <?= htmlspecialchars($mem['full_name'] ?? $mem['user_name']) ?> (<?= htmlspecialchars($mem['member_number'] ?? 'No KTA') ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Kegiatan Ilmiah (English) <span class="text-danger">*</span></label>
                        <input type="text" name="title_en" class="form-control form-control-sm" required placeholder="Contoh: Comprehensive Neurovascular Intervention Workshop 2026">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-bold" style="font-size: 13px;">Judul Kegiatan Ilmiah (Bahasa Indonesia)</label>
                        <input type="text" name="title_id" class="form-control form-control-sm" placeholder="Contoh: Lokakarya Intervensi Neurovaskular Komprehensif 2026">
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Nomor Sertifikat (Opsional)</label>
                            <input type="text" name="certificate_number" class="form-control form-control-sm" placeholder="Otomatis jika kosong">
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-bold" style="font-size: 13px;">Tanggal Terbit</label>
                            <input type="date" name="issue_date" class="form-control form-control-sm" value="<?= date('Y-m-d') ?>">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top py-2.5 px-4 bg-light">
                    <button type="button" class="btn btn-secondary btn-sm rounded-pill px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold">Terbitkan & Aktifkan Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Filter members in table
document.getElementById('memberFilterInput')?.addEventListener('keyup', function() {
    const q = this.value.toLowerCase();
    const rows = document.querySelectorAll('#membersTable tbody tr');
    rows.forEach(r => {
        const text = r.textContent.toLowerCase();
        r.style.display = text.includes(q) ? '' : 'none';
    });
});

function openEditMemberModal(m) {
    const form = document.getElementById('editMemberForm');
    form.action = '<?= ADMIN_BASE_URL ?>index.php?page=admin/membership/update&id=' + m.id;
    document.getElementById('editFullName').value = m.full_name || m.user_name || '';
    document.getElementById('editAcademicTitle').value = m.academic_title || '';
    document.getElementById('editInstitution').value = m.institution || '';
    document.getElementById('editTypeId').value = m.type_id || 1;
    document.getElementById('editStatus').value = m.membership_status || 'Active';
    document.getElementById('editExpiryDate').value = m.expiry_date || '';

    const modal = new bootstrap.Modal(document.getElementById('editMemberModal'));
    modal.show();
}
</script>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
