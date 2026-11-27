<?php $extra_css = ['/assets/css/users.css']; ?>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>
<main class="admin-main">
<?php include __DIR__ . '/../layouts/topbar.php'; ?>
<div class="admin-content"><div class="dashboard-container users-page">

<?php
// Flash messages
$flash_success = $flash_success ?? null;
$flash_error   = $flash_error ?? null;
$users_list    = $users ?? [];
$roles_list    = $roles ?? [];

// Role display config
$role_badge = [
    'admin'      => ['label' => 'Super Admin',  'bg' => '#EF4444', 'icon' => 'bi-shield-fill'],
    'sekretaris' => ['label' => 'Sekretaris',   'bg' => '#8B5CF6', 'icon' => 'bi-pen-fill'],
    'member'     => ['label' => 'Member',       'bg' => '#10B981', 'icon' => 'bi-person-check-fill'],
    'non-member' => ['label' => 'Non-Member',   'bg' => '#94A3B8', 'icon' => 'bi-person-fill'],
];

// Role descriptions for info section
$role_descriptions = [
    'admin'      => 'Akses penuh ke semua modul, pengaturan, dan manajemen user.',
    'sekretaris' => 'Kelola konten, verifikasi anggota baru, dan proses pendaftaran.',
    'member'     => 'Akses portal anggota, kartu keanggotaan, dan sertifikat.',
    'non-member' => 'Hanya bisa mendaftar keanggotaan dan melakukan pembayaran.',
];

// Stats from real data
$total = count($users_list);
$active_count  = count(array_filter($users_list, fn($u) => strtolower($u['status'] ?? '') === 'active'));
$pending_count = count(array_filter($users_list, fn($u) => strtolower($u['status'] ?? '') === 'pending'));
$roles_count   = count($roles_list);
?>

<?php if ($flash_success): ?>
<div class="alert alert-success alert-dismissible fade show mx-3 mt-3" role="alert">
    <i class="bi bi-check-circle me-2"></i><?= htmlspecialchars($flash_success) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>
<?php if ($flash_error): ?>
<div class="alert alert-danger alert-dismissible fade show mx-3 mt-3" role="alert">
    <i class="bi bi-exclamation-triangle me-2"></i><?= htmlspecialchars($flash_error) ?>
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
<?php endif; ?>

<div class="page-header users-header">
    <div>
        <h1 class="page-title">Users &amp; Roles</h1>
        <p class="page-subtitle">Kelola pengguna admin, role, dan hak akses ke panel INI.</p>
    </div>
    <div class="users-actions">
        <button class="btn btn-primary btn-sm rounded-pill" data-bs-toggle="modal" data-bs-target="#userModal" data-mode="add">
            <i class="bi bi-person-plus me-1"></i>Add User
        </button>
    </div>
</div>

<div class="users-stats">
    <div class="ini-card user-stat"><i class="bi bi-people-fill blue"></i><div><small>Total Users</small><strong><?= $total ?></strong><em>dalam sistem</em></div></div>
    <div class="ini-card user-stat"><i class="bi bi-shield-check purple"></i><div><small>Active Users</small><strong><?= $active_count ?></strong><em><?= $total > 0 ? round($active_count/$total*100) : 0 ?>% of total</em></div></div>
    <div class="ini-card user-stat"><i class="bi bi-clock-history gold"></i><div><small>Pending</small><strong><?= $pending_count ?></strong><em>Menunggu verifikasi</em></div></div>
    <div class="ini-card user-stat"><i class="bi bi-person-gear green"></i><div><small>Roles</small><strong><?= $roles_count ?></strong><em>Configured roles</em></div></div>
</div>

<div class="users-layout">
    <section class="ini-card users-table-card">
        <div class="users-toolbar" style="padding:14px 16px; border-bottom:1px solid #EFF2F7; display:flex; gap:10px; flex-wrap:wrap; align-items:center;">
            <div class="input-group input-group-sm" style="max-width:280px;">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input class="form-control" id="userSearchInput" placeholder="Cari nama atau email..." oninput="filterUsers()">
            </div>
            <select class="form-select form-select-sm" style="max-width:150px;" id="userRoleFilter" onchange="filterUsers()">
                <option value="">All Roles</option>
                <?php foreach ($roles_list as $r): ?>
                <option value="<?= htmlspecialchars(strtolower($r['slug'])) ?>"><?= htmlspecialchars($r['name']) ?></option>
                <?php endforeach; ?>
            </select>
            <select class="form-select form-select-sm" style="max-width:150px;" id="userStatusFilter" onchange="filterUsers()">
                <option value="">All Status</option>
                <option value="active">Active</option>
                <option value="pending">Pending</option>
                <option value="suspended">Suspended</option>
            </select>
        </div>
        <div class="users-table-wrap">
            <table class="table users-table align-middle mb-0" id="usersTable">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($users_list as $u):
                    $u_slug  = strtolower($u['role_slug'] ?? 'non-member');
                    $rb      = $role_badge[$u_slug] ?? ['label' => ucfirst($u_slug), 'bg' => '#94A3B8', 'icon' => 'bi-person'];
                    $initials = strtoupper(mb_substr($u['name'] ?? '?', 0, 1) . (strpos($u['name'] ?? '', ' ') !== false ? mb_substr(strrchr($u['name'] ?? '', ' '), 1, 1) : ''));
                    $status  = strtolower($u['status'] ?? 'active');
                ?>
                <tr data-role="<?= htmlspecialchars($u_slug) ?>" data-status="<?= htmlspecialchars($status) ?>">
                    <td>
                        <div class="user-cell">
                            <span class="user-avatar" style="background:<?= $rb['bg'] ?>20; color:<?= $rb['bg'] ?>;"><?= htmlspecialchars($initials) ?></span>
                            <span>
                                <strong><?= htmlspecialchars($u['name'] ?? '') ?></strong>
                                <small><?= htmlspecialchars($u['email'] ?? '') ?></small>
                            </span>
                        </div>
                    </td>
                    <td>
                        <span class="badge rounded-pill d-inline-flex align-items-center gap-1" style="background:<?= $rb['bg'] ?>22; color:<?= $rb['bg'] ?>; border:1px solid <?= $rb['bg'] ?>44; padding:4px 10px; font-size:11px; font-weight:600;">
                            <i class="bi <?= $rb['icon'] ?>"></i><?= htmlspecialchars($rb['label']) ?>
                        </span>
                    </td>
                    <td>
                        <span class="user-status <?= $status ?>">
                            <i class="bi bi-circle-fill"></i><?= ucfirst($status) ?>
                        </span>
                    </td>
                    <td><?= htmlspecialchars(date('M Y', strtotime($u['created_at'] ?? 'now'))) ?></td>
                    <td class="text-end">
                        <button class="btn btn-sm btn-outline-primary rounded-pill me-1"
                            data-bs-toggle="modal" data-bs-target="#userModal"
                            data-mode="edit"
                            data-id="<?= (int)$u['id'] ?>"
                            data-name="<?= htmlspecialchars($u['name'] ?? '') ?>"
                            data-email="<?= htmlspecialchars($u['email'] ?? '') ?>"
                            data-role="<?= (int)($u['role_id'] ?? 0) ?>"
                            data-status="<?= htmlspecialchars($status) ?>">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <?php if ((int)($u['id'] ?? 0) !== (int)($_SESSION['user']['id'] ?? 0)): ?>
                        <form method="POST" action="index.php?page=admin/users/delete&id=<?= (int)$u['id'] ?>" class="d-inline" onsubmit="return confirm('Hapus user <?= htmlspecialchars(addslashes($u['name'] ?? '')) ?>?')">
                            <?= csrf_field() ?>
                            <button class="btn btn-sm btn-outline-danger rounded-pill"><i class="bi bi-trash"></i></button>
                        </form>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
        <?php if (empty($users_list)): ?>
        <div class="text-center py-5 text-muted"><i class="bi bi-people" style="font-size:2rem;"></i><p class="mt-2">Belum ada user.</p></div>
        <?php endif; ?>
    </section>

    <!-- Roles Info Sidebar -->
    <aside class="ini-card" style="padding:20px; min-width:0;">
        <h5 style="font-weight:700; margin-bottom:16px; font-size:14px; color:#1E293B;">
            <i class="bi bi-shield-lock me-2 text-primary"></i>Deskripsi Role
        </h5>
        <?php foreach ($role_badge as $slug => $cfg): ?>
        <div style="margin-bottom:14px; padding:12px; background:#F8FAFC; border-radius:8px; border-left:3px solid <?= $cfg['bg'] ?>;">
            <div style="display:flex; align-items:center; gap:8px; margin-bottom:4px;">
                <i class="bi <?= $cfg['icon'] ?>" style="color:<?= $cfg['bg'] ?>;"></i>
                <strong style="font-size:12.5px; color:#1E293B;"><?= $cfg['label'] ?></strong>
            </div>
            <small style="color:#64748B; font-size:11.5px; line-height:1.4;"><?= $role_descriptions[$slug] ?? '' ?></small>
        </div>
        <?php endforeach; ?>
    </aside>
</div>
</div></div>

<!-- Shared add/edit user modal -->
<div class="modal fade user-form-modal" id="userModal" tabindex="-1" aria-labelledby="userModalTitle" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="userModalTitle"><i class="bi bi-person-plus me-2"></i><span data-user-i18n="addTitle">Tambah User Baru</span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" id="userForm" action="index.php?page=admin/users/store">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><span data-user-i18n="fullName">Nama Lengkap</span> <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="userName" class="form-control" required placeholder="cth: Dr. Sari Wulandari">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><span data-user-i18n="email">Email</span> <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="userEmail" class="form-control" required placeholder="email@ini.or.id">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><span data-user-i18n="password">Password</span> <span class="text-danger" id="passwordRequiredIndicator">*</span><small class="text-muted d-none ms-1" id="passwordOptionalHint"></small></label>
                        <input type="password" name="password" id="userPassword" class="form-control" required minlength="8" placeholder="Min. 8 karakter">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold"><span data-user-i18n="role">Role</span> <span class="text-danger">*</span></label>
                        <select name="role_id" id="userRole" class="form-select" required>
                            <option value="" data-user-i18n="chooseRole">— Pilih Role —</option>
                            <?php foreach ($roles_list as $r): ?>
                            <option value="<?= (int)$r['id'] ?>"><?= htmlspecialchars($r['name']) ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" data-user-i18n="status">Status</label>
                        <select name="status" id="userStatus" class="form-select">
                            <option value="active" data-user-i18n="active">Active</option>
                            <option value="pending" data-user-i18n="pending">Pending</option>
                            <option value="suspended" data-user-i18n="suspended">Suspended</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary btn-sm" data-bs-dismiss="modal" data-user-i18n="cancel">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm"><i class="bi bi-check-lg me-1"></i><span id="userSubmitLabel" data-user-i18n="saveUser">Simpan User</span></button>
                </div>
            </form>
        </div>
    </div>
</div>

</main>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
<script>
// Populate the shared modal with add or edit data.
const userTranslations = {
    id: { addTitle: 'Tambah User Baru', editTitle: 'Edit User', fullName: 'Nama Lengkap', email: 'Email', password: 'Password', role: 'Role', chooseRole: '— Pilih Role —', status: 'Status', active: 'Aktif', pending: 'Menunggu', suspended: 'Ditangguhkan', cancel: 'Batal', saveUser: 'Simpan User', updateUser: 'Update User', passwordHint: 'kosongkan jika tidak diubah' },
    en: { addTitle: 'Add New User', editTitle: 'Edit User', fullName: 'Full Name', email: 'Email', password: 'Password', role: 'Role', chooseRole: '— Select Role —', status: 'Status', active: 'Active', pending: 'Pending', suspended: 'Suspended', cancel: 'Cancel', saveUser: 'Save User', updateUser: 'Update User', passwordHint: 'leave blank to keep current password' }
};
let userModalMode = 'add';
const userModal = document.getElementById('userModal');
userModal.addEventListener('show.bs.modal', function(e) {
    const btn = e.relatedTarget;
    userModalMode = btn.dataset.mode || 'add';
    const form = document.getElementById('userForm');
    form.action = userModalMode === 'edit' ? 'index.php?page=admin/users/update&id=' + btn.dataset.id : 'index.php?page=admin/users/store';
    document.getElementById('userName').value = btn.dataset.name || '';
    document.getElementById('userEmail').value = btn.dataset.email || '';
    document.getElementById('userPassword').value = '';
    document.getElementById('userPassword').required = userModalMode !== 'edit';
    document.getElementById('passwordRequiredIndicator').classList.toggle('d-none', userModalMode === 'edit');
    document.getElementById('passwordOptionalHint').classList.toggle('d-none', userModalMode !== 'edit');
    document.getElementById('userRole').value = btn.dataset.role || '';
    document.getElementById('userStatus').value = btn.dataset.status || 'active';
    applyUserModalLanguage();
});

function applyUserModalLanguage() {
    const language = <?= json_encode($current_lang ?? 'en') ?>;
    const t = userTranslations[language] || userTranslations.id;
    userModal.querySelectorAll('[data-user-i18n]').forEach(function(element) {
        const key = element.dataset.userI18n;
        if (t[key]) element.textContent = t[key];
    });
    document.getElementById('userModalTitle').lastChild.textContent = ' ' + (userModalMode === 'edit' ? t.editTitle : t.addTitle);
    document.getElementById('userSubmitLabel').textContent = userModalMode === 'edit' ? t.updateUser : t.saveUser;
    document.getElementById('passwordOptionalHint').textContent = '(' + t.passwordHint + ')';
    document.documentElement.lang = language;
}
window.applyUserModalLanguage = applyUserModalLanguage;
applyUserModalLanguage();

// Live search + filter
function filterUsers() {
    const q      = document.getElementById('userSearchInput').value.toLowerCase();
    const role   = document.getElementById('userRoleFilter').value.toLowerCase();
    const status = document.getElementById('userStatusFilter').value.toLowerCase();
    document.querySelectorAll('#usersTable tbody tr').forEach(function(row) {
        const text   = row.textContent.toLowerCase();
        const rRole  = row.dataset.role   || '';
        const rStat  = row.dataset.status || '';
        const show   = (!q || text.includes(q))
                    && (!role   || rRole === role)
                    && (!status || rStat === status);
        row.style.display = show ? '' : 'none';
    });
}
</script>
