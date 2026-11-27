<?php
$pageTitle = "Master Pengguna & Hak Akses (Users & Roles)";
require_once __DIR__ . '/admin_header.php';

use App\Models\User;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleUserAction();
}

$users = User::allWithRoles();
$roles = User::getRoles();

$editId = (int)($_GET['edit'] ?? 0);
$editUser = $editId ? User::find($editId) : null;

// Summary stats calculation
$totalUsers = count($users);
$adminStaffCount = 0;
$memberCount = 0;
$activeCount = 0;
$pendingCount = 0;
$suspendedCount = 0;

foreach ($users as $u) {
    $rSlug = strtolower($u['role_slug'] ?? '');
    if ($rSlug === 'admin' || $rSlug === 'sekretaris') {
        $adminStaffCount++;
    } elseif ($rSlug === 'member') {
        $memberCount++;
    }

    $st = strtolower($u['status'] ?? 'active');
    if ($st === 'active') $activeCount++;
    elseif ($st === 'pending') $pendingCount++;
    elseif ($st === 'suspended') $suspendedCount++;
}
?>

<style>
/* Layout and responsive helpers for Users Master */
.users-layout-grid {
  display: grid;
  grid-template-columns: 380px minmax(0, 1fr);
  gap: 24px;
  align-items: start;
}

.users-stat-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}

@media (max-width: 1100px) {
  .users-stat-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 992px) {
  .users-layout-grid {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 640px) {
  .users-stat-grid {
    grid-template-columns: 1fr;
  }
  .users-filter-bar {
    flex-direction: column;
    align-items: stretch !important;
  }
  .users-filter-actions {
    width: 100%;
    flex-wrap: wrap;
  }
  .users-filter-actions select {
    flex: 1 1 100%;
  }
}

/* Detail Modal Styles */
.user-modal-backdrop {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background: rgba(11, 43, 90, 0.65);
  backdrop-filter: blur(4px);
  z-index: 1060;
  display: none;
  align-items: center;
  justify-content: center;
  padding: 16px;
  opacity: 0;
  transition: opacity 0.2s ease-in-out;
}

.user-modal-backdrop.show {
  display: flex;
  opacity: 1;
}

.user-modal-card {
  background: #FFFFFF;
  border-radius: 16px;
  width: 100%;
  max-width: 680px;
  max-height: 90vh;
  display: flex;
  flex-direction: column;
  box-shadow: 0 20px 45px rgba(11, 58, 130, 0.25);
  overflow: hidden;
  animation: userModalSlideUp 0.25s cubic-bezier(0.16, 1, 0.3, 1);
}

@keyframes userModalSlideUp {
  from {
    transform: translateY(20px) scale(0.98);
    opacity: 0;
  }
  to {
    transform: translateY(0) scale(1);
    opacity: 1;
  }
}

.user-modal-header {
  padding: 18px 24px;
  background: #F8FAFC;
  border-bottom: 1px solid #E2E8F0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.user-modal-body {
  padding: 24px;
  overflow-y: auto;
  font-size: 13.5px;
  color: #334155;
  line-height: 1.6;
}

.user-modal-footer {
  padding: 16px 24px;
  background: #F8FAFC;
  border-top: 1px solid #E2E8F0;
  display: flex;
  justify-content: flex-end;
  align-items: center;
  gap: 10px;
  flex-wrap: wrap;
}

.user-avatar-circle {
  width: 40px;
  height: 40px;
  border-radius: 50%;
  background: #0B57D0;
  color: #FFF;
  display: flex;
  align-items: center;
  justify-content: center;
  font-weight: 800;
  font-size: 15px;
  flex-shrink: 0;
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-person-gear text-primary"></i> Master Pengguna & Hak Akses
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Kelola akun administrator pusat, kredensial sekretariat, dokter anggota terverifikasi (Members), serta hak otorisasi sistem INI.
    </p>
  </div>

  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <?php if ($editUser): ?>
      <a href="<?= BASE_URL ?>admin/users" class=admin-btn admin-btn-secondary">
        <i class="bi bi-plus-lg"></i> Buat Akun Baru
      </a>
    <?php endif; ?>
    <a href="<?= BASE_URL ?>admin/memberships" class=admin-btn admin-btn-secondary" title="Buka Master Keanggotaan">
      <i class="bi bi-person-badge"></i> Data Keanggotaan
    </a>
  </div>
</div>

<!-- 1. Metric Stat Cards -->
<div class="users-stat-grid">
  <!-- Stat 1: Total Users -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#EFF6FF; color:#1D4ED8; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-people-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Pengguna</div>
      <div style="font-size:22px; font-weight:800; color:#0B3A82; line-height:1.2;"><?= $totalUsers ?></div>
      <div style="font-size:11px; color:#94A3B8;">Akun terdaftar di sistem</div>
    </div>
  </div>

  <!-- Stat 2: Admin & Sekretariat -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-shield-lock-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Admin & Sekretariat</div>
      <div style="font-size:22px; font-weight:800; color:#D97706; line-height:1.2;"><?= $adminStaffCount ?></div>
      <div style="font-size:11px; color:#94A3B8;">Pengelola master panel</div>
    </div>
  </div>

  <!-- Stat 3: Anggota / Members -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#ECFDF5; color:#059669; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-person-check-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Member Terdaftar</div>
      <div style="font-size:22px; font-weight:800; color:#059669; line-height:1.2;"><?= $memberCount ?></div>
      <div style="font-size:11px; color:#94A3B8;">Dokter & periset aktif</div>
    </div>
  </div>

  <!-- Stat 4: Active Status -->
  <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px; margin-bottom:0;">
    <div style="width:44px; height:44px; border-radius:10px; background:#F0FDF4; color:#16A34A; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
      <i class="bi bi-patch-check-fill"></i>
    </div>
    <div>
      <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Status Akun Aktif</div>
      <div style="font-size:22px; font-weight:800; color:#16A34A; line-height:1.2;"><?= $activeCount ?></div>
      <div style="font-size:11px; color:#94A3B8;"><?= $suspendedCount ?> suspended / <?= $pendingCount ?> pending</div>
    </div>
  </div>
</div>

<!-- 2. Main 2-Column Responsive Layout -->
<div class="users-layout-grid">
  <!-- Left Column: Form Create / Edit User Card -->
  <div class="admin-card" style="padding:24px; position:sticky; top:88px;">
    <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:18px;">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi <?= $editUser ? 'bi-pencil-square' : 'bi-person-plus-fill' ?>"></i>
        </div>
        <div>
          <h2 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
            <?= $editUser ? 'Edit Akun: ' . e($editUser['name'] ?? '') : 'Tambah Akun Pengguna' ?>
          </h2>
          <span style="font-size:12px; color:#64748B;">Lengkapi identitas dan peran otorisasi akun</span>
        </div>
      </div>
      <?php if ($editUser): ?>
        <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px;">ID #<?= $editUser['id'] ?></span>
      <?php endif; ?>
    </div>

    <form action="<?= BASE_URL ?>admin/users" method=POST" id="userForm">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
      <?php if ($editUser): ?>
        <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
      <?php endif; ?>

      <!-- Full Name -->
      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
          Nama Lengkap & Gelar <span style="color:#EF4444;">*</span>
        </label>
        <input type="text" name="name" required value="<?= e($editUser['name'] ?? '') ?>" placeholder="e.g. Dr. Andi Pratama, Sp.N, Subsp.NN(K)" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
      </div>

      <!-- Email Address -->
      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
          Alamat Email (Akun Login) <span style="color:#EF4444;">*</span>
        </label>
        <input type="email" name="email" required value="<?= e($editUser['email'] ?? '') ?>" placeholder="andi.pratama@ini.or.id" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
      </div>

      <!-- Password -->
      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
          <?= $editUser ? 'Password Baru (Kosongkan jika tidak diubah)' : 'Kata Sandi (Password) *' ?>
        </label>
        <div style="position:relative;">
          <input type="password" id="inputUserPassword" name="password" <?= $editUser ? '' : 'required' ?> placeholder="<?= $editUser ? 'Biarkan kosong untuk password lama' : 'Minimal 6 karakter' ?>" style="width:100%; padding:9px 36px 9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
          <button type="button" onclick="togglePasswordVisibility()" style="position:absolute; right:10px; top:50%; transform:translateY(-50%); background:none; border:none; color:#64748B; cursor:pointer; font-size:14px;">
            <i class="bi bi-eye" id="togglePasswordIcon"></i>
          </button>
        </div>
      </div>

      <!-- Role Selection -->
      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
          Hak Akses & Peran (Role) <span style="color:#EF4444;">*</span>
        </label>
        <select name="role_id" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-weight:600; font-family:inherit; background:#FFF; box-sizing:border-box;">
          <?php foreach ($roles as $r): ?>
            <option value="<?= $r['id'] ?>" <?= ($editUser && ($editUser['role_id'] ?? 4) == $r['id']) ? 'selected' : ((($r['slug'] ?? '') === 'member' && !$editUser) ? 'selected' : '') ?>>
              <?= e($r['name']) ?> (<?= e($r['description'] ?? 'Hak akses sistem') ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <!-- Institution -->
      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
          Institusi / Rumah Sakit / Universitas
        </label>
        <input type="text" name="institution" value="<?= e($editUser['institution'] ?? '') ?>" placeholder="e.g. FK Universitas Indonesia / RSUPN Dr. Cipto Mangunkusumo" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
      </div>

      <!-- Phone & Account Status Grid -->
      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:20px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
            Nomor WhatsApp / HP
          </label>
          <input type="text" name="phone" value="<?= e($editUser['phone'] ?? '') ?>" placeholder="+62 812..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
        </div>

        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
            Status Akun
          </label>
          <select name="status" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; box-sizing:border-box;">
            <option value="active" <?= ($editUser['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active (Aktif)</option>
            <option value="pending" <?= ($editUser['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Pending (Menunggu)</option>
            <option value="suspended" <?= ($editUser['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Suspended (Ditangguhkan)</option>
          </select>
        </div>
      </div>

      <!-- Submit & Cancel Buttons -->
      <div style="display:flex; gap:10px;">
        <button type="submit" class="admin-btn admin-btn-primary" style="flex:1; justify-content:center;">
          <i class="bi <?= $editUser ? 'bi-check-lg' : 'bi-person-plus' ?>"></i>
          <?= $editUser ? 'Simpan Perubahan' : 'Buat Akun Pengguna' ?>
        </button>
        <?php if ($editUser): ?>
          <a href="<?= BASE_URL ?>admin/users" class=admin-btn admin-btn-secondary" style="justify-content:center;">
            Batal
          </a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Right Column: Registered Accounts Table -->
  <div>
    <!-- Search & Filter Toolbar -->
    <div class="admin-card users-filter-bar" style="padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:240px; max-width:380px;">
        <div style="position:relative; width:100%;">
          <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
          <input type="text" id="userSearchInput" placeholder="Cari nama, email, institusi, HP..." onkeyup="filterUsersTable()" style="width:100%; padding:9px 12px 9px 36px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
        </div>
      </div>

      <div class="users-filter-actions" style="display:flex; align-items:center; gap:10px;">
        <select id="userRoleSelect" onchange="filterUsersTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
          <option value="">Semua Peran / Role</option>
          <option value="admin">Super Admin</option>
          <option value="sekretaris">Sekretariat INI</option>
          <option value="member">Member</option>
          <option value="non-member">Non-Member</option>
        </select>

        <select id="userStatusSelect" onchange="filterUsersTable()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
          <option value="">Semua Status</option>
          <option value="active">Active Saja</option>
          <option value="pending">Pending Saja</option>
          <option value="suspended">Suspended Saja</option>
        </select>
      </div>
    </div>

    <!-- Data Table Card -->
    <div class="admin-card" style="padding:0; overflow:hidden;">
      <div style="padding:16px 20px; border-bottom:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; background:#F8FAFC;">
        <h3 style="font-size:15px; font-weight:800; color:#0B3A82; margin:0; display:flex; align-items:center; gap:8px;">
          <i class="bi bi-people-fill text-primary"></i> Daftar Akun Pengguna & Hak Akses
        </h3>
        <span class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:11px; padding:4px 10px;">
          <?= count($users) ?> Akun Terdaftar
        </span>
      </div>

      <div style="overflow-x:auto; width:100%;">
        <table class="admin-table" id="usersDataTable" style="width:100%; border-collapse:collapse;">
          <thead>
            <tr>
              <th>Identitas Pengguna</th>
              <th style="width:140px;">Peran / Role</th>
              <th>Institusi / Afiliasi</th>
              <th style="width:120px;">Status</th>
              <th style="width:190px; text-align:center;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($users)): ?>
              <tr>
                <td colspan="5" style="padding:48px 20px; text-align:center; color:#64748B;">
                  <i class="bi bi-person-x" style="font-size:32px; display:block; margin-bottom:8px; color:#94A3B8;"></i>
                  <div style="font-weight:600; font-size:14px; margin-bottom:4px;">Belum ada akun pengguna terdaftar.</div>
                  <div style="font-size:12px;">Gunakan form di sebelah kiri untuk membuat akun pengguna pertama.</div>
                </td>
              </tr>
            <?php else: ?>
              <?php foreach ($users as $u): 
                $roleSlug = strtolower($u['role_slug'] ?? 'member');
                $roleName = $u['role_name'] ?? 'Member';
                $status = strtolower($u['status'] ?? 'active');
                $institutionName = !empty($u['institution']) ? $u['institution'] : '-';
                $phoneNumber = $u['phone'] ?? '';

                $roleBadgeStyle = match($roleSlug) {
                    'admin' => 'background:#FEF3C7; color:#B45309; border:1px solid #FDE68A;',
                    'sekretaris' => 'background:#E0E7FF; color:#4338CA; border:1px solid #C7D2FE;',
                    'member' => 'background:#DCFCE7; color:#15803D; border:1px solid #BBF7D0;',
                    default => 'background:#F1F5F9; color:#475569; border:1px solid #E2E8F0;'
                };

                $statusBadgeStyle = match($status) {
                    'active' => 'background:#DCFCE7; color:#15803D;',
                    'pending' => 'background:#FEF3C7; color:#B45309;',
                    'suspended' => 'background:#FEE2E2; color:#B91C1C;',
                    default => 'background:#F1F5F9; color:#64748B;'
                };

                // Initials for avatar
                $words = explode(' ', trim($u['name'] ?? 'User'));
                $initials = strtoupper(substr($words[0] ?? 'U', 0, 1) . (isset($words[1]) ? substr($words[1], 0, 1) : ''));

                // JSON payload for modal details
                $userJson = htmlspecialchars(json_encode([
                    'id' => $u['id'] ?? 0,
                    'name' => $u['name'] ?? '',
                    'email' => $u['email'] ?? '',
                    'role_id' => $u['role_id'] ?? 4,
                    'role_name' => $roleName,
                    'role_slug' => $roleSlug,
                    'institution' => $institutionName,
                    'phone' => $phoneNumber,
                    'status' => $status,
                    'created_at' => !empty($u['created_at']) ? date('d M Y, H:i', strtotime($u['created_at'])) : '-'
                ]), ENT_QUOTES, 'UTF-8');
              ?>
                <tr class="user-row" 
                    data-role="<?= e($roleSlug) ?>" 
                    data-status="<?= e($status) ?>">
                  
                  <!-- User Name & Email with Avatar -->
                  <td>
                    <div style="display:flex; align-items:center; gap:12px;">
                      <div class="user-avatar-circle" style="background:<?= $roleSlug === 'admin' ? '#0B3A82' : ($roleSlug === 'sekretaris' ? '#4338CA' : '#0B57D0') ?>;">
                        <?= e($initials) ?>
                      </div>
                      <div>
                        <div style="font-weight:700; color:#0B3A82; font-size:13.5px; line-height:1.2;">
                          <a href="javascript:void(0)" onclick='openUserModal(<?= $userJson ?>)' style="color:#0B3A82; text-decoration:none;" onmouseover="this.style.color='#0B57D0'" onmouseout="this.style.color='#0B3A82'">
                            <?= e($u['name'] ?? '') ?>
                          </a>
                          <?php if ((int)($u['id'] ?? 0) === 1): ?>
                            <span class="badge" style="background:#FEF3C7; color:#B45309; font-size:9.5px; padding:1px 5px; margin-left:4px;">SUPERADMIN</span>
                          <?php endif; ?>
                        </div>
                        <div style="color:#64748B; font-size:12px; margin-top:2px;">
                          <i class="bi bi-envelope me-1"></i><?= e($u['email'] ?? '') ?>
                        </div>
                        <?php if (!empty($phoneNumber)): ?>
                          <div style="color:#64748B; font-size:11px; margin-top:2px;">
                            <i class="bi bi-telephone me-1"></i><?= e($phoneNumber) ?>
                          </div>
                        <?php endif; ?>
                      </div>
                    </div>
                  </td>

                  <!-- Role Badge -->
                  <td>
                    <span class="badge" style="<?= $roleBadgeStyle ?> font-size:11px; padding:4px 8px;">
                      <i class="bi <?= $roleSlug === 'admin' ? 'bi-shield-check' : ($roleSlug === 'sekretaris' ? 'bi-person-badge-fill' : 'bi-person-fill') ?> me-1"></i>
                      <?= e($roleName) ?>
                    </span>
                  </td>

                  <!-- Institution -->
                  <td>
                    <div style="font-size:12.5px; color:#1E293B; font-weight:600;">
                      <?= e($institutionName) ?>
                    </div>
                  </td>

                  <!-- Status Badge -->
                  <td>
                    <span class="badge" style="<?= $statusBadgeStyle ?> font-size:11px; padding:4px 8px;">
                      <?= ucfirst($status) ?>
                    </span>
                  </td>

                  <!-- Actions -->
                  <td style="text-align:center;">
                    <div style="display:inline-flex; align-items:center; gap:5px; flex-wrap:wrap; justify-content:center;">
                      <!-- Detail Button -->
                      <button type="button" class="admin-btn admin-btn-secondary admin-btn-sm" onclick='openUserModal(<?= $userJson ?>)' title="Lihat Rincian Akun">
                        <i class="bi bi-eye"></i> Detail
                      </button>

                      <!-- Edit Button -->
                      <a href="<?= BASE_URL ?>admin/users?edit=<?= $u['id'] ?? 0 ?>" class="admin-btn admin-btn-secondary admin-btn-sm" title="Edit Akun Pengguna">
                        <i class="bi bi-pencil-square"></i> Edit
                      </a>

                      <!-- Toggle Status (Except Super Admin ID 1) -->
                      <?php if ((int)($u['id'] ?? 0) !== 1): ?>
                        <form action="<?= BASE_URL ?>admin/users" method=POST" style="display:inline; margin:0;">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="toggle_status">
                          <input type="hidden" name="id" value="<?= $u['id'] ?? 0 ?>">
                          <button type="submit" class="admin-btn admin-btn-secondary admin-btn-sm" title="<?= $status === 'active' ? 'Tangguhkan Akun (Suspend)' : 'Aktifkan Akun' ?>" style="color:<?= $status === 'active' ? '#D97706' : '#15803D' ?>;">
                            <i class="bi <?= $status === 'active' ? 'bi-person-slash' : 'bi-person-check' ?>"></i>
                          </button>
                        </form>

                        <!-- Delete Button -->
                        <form action="<?= BASE_URL ?>admin/users" method=POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akun: <?= htmlspecialchars(addslashes($u['name'] ?? ''), ENT_QUOTES) ?>?');" style="display:inline; margin:0;">
                          <?= csrf_field() ?>
                          <input type="hidden" name="action" value="delete">
                          <input type="hidden" name="id" value="<?= $u['id'] ?? 0 ?>">
                          <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" title="Hapus Akun">
                            <i class="bi bi-trash3"></i>
                          </button>
                        </form>
                      <?php endif; ?>
                    </div>
                  </td>
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>
      </div>

      <!-- Table Footer Meta -->
      <div style="padding:12px 18px; background:#F8FAFC; border-top:1px solid #E2E8F0; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:10px; font-size:12px; color:#64748B;">
        <div>
          Menampilkan <strong id="visibleUserCount" style="color:#1E293B;"><?= count($users) ?></strong> dari <strong style="color:#1E293B;"><?= count($users) ?></strong> akun pengguna
        </div>
        <div>
          <span>Hak otorisasi tersinkronisasi dengan sistem keamanan INI.</span>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- =========================================================================
     USER DETAILS MODAL (Interactive, Modern, Responsive)
     ========================================================================= -->
<div class="user-modal-backdrop" id="userDetailModal" onclick="handleUserModalBackdropClick(event)">
  <div class="user-modal-card" id="userModalCard">
    <!-- Modal Header -->
    <div class="user-modal-header">
      <div style="display:flex; align-items:center; gap:10px;">
        <div style="width:34px; height:34px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:16px;">
          <i class="bi bi-person-badge"></i>
        </div>
        <div>
          <h3 style="font-size:16px; font-weight:800; color:#0B3A82; margin:0;">
            Profil Akun & Hak Akses Pengguna
          </h3>
          <span id="modalUserRoleBadge" class="badge" style="background:#EFF6FF; color:#1D4ED8; font-size:10px; margin-top:2px;">
            MEMBER
          </span>
        </div>
      </div>
      <button type="button" onclick="closeUserModal()" style="background:none; border:none; font-size:22px; color:#64748B; cursor:pointer; padding:4px 8px; border-radius:6px; line-height:1;" title="Tutup Modal">
        <i class="bi bi-x-lg"></i>
      </button>
    </div>

    <!-- Modal Body -->
    <div class="user-modal-body">
      <!-- User Profile Header in Modal -->
      <div style="display:flex; align-items:center; gap:16px; margin-bottom:20px; background:#F8FAFC; border:1px solid #E2E8F0; padding:16px; border-radius:12px;">
        <div id="modalUserAvatar" style="width:52px; height:52px; border-radius:50%; background:#0B3A82; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:20px; font-weight:800; flex-shrink:0;">
          U
        </div>
        <div style="flex:1;">
          <div id="modalUserName" style="font-size:17px; font-weight:800; color:#0B3A82; line-height:1.2;"></div>
          <div id="modalUserEmail" style="font-size:13px; color:#64748B; margin-top:3px;"></div>
          <div style="display:flex; gap:8px; margin-top:6px; align-items:center;">
            <span id="modalUserStatusBadge" class="badge" style="font-size:10.5px;">ACTIVE</span>
            <span id="modalUserIdBadge" style="font-size:11px; color:#64748B; font-weight:600;">ID Pengguna: #1</span>
          </div>
        </div>
      </div>

      <!-- User Detail Information Grid -->
      <div style="background:#F8FAFC; border:1px solid #E2E8F0; border-radius:10px; padding:16px; margin-bottom:18px;">
        <div style="display:grid; grid-template-columns:repeat(auto-fit, minmax(200px, 1fr)); gap:14px;">
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Institusi / Afiliasi</div>
            <div id="modalUserInstitution" style="font-weight:700; color:#1E293B; margin-top:2px;"></div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Nomor Telepon / WhatsApp</div>
            <div id="modalUserPhone" style="font-weight:700; color:#0B57D0; margin-top:2px;"></div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Hak Akses Sistem</div>
            <div id="modalUserRoleDesc" style="font-weight:700; color:#1E293B; margin-top:2px;"></div>
          </div>
          <div>
            <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Terdaftar Sejak</div>
            <div id="modalUserCreated" style="font-weight:600; color:#64748B; margin-top:2px;"></div>
          </div>
        </div>
      </div>

      <!-- Quick Action Contact Shortcuts -->
      <div>
        <div style="font-size:11px; font-weight:700; text-transform:uppercase; color:#64748B; letter-spacing:0.5px; margin-bottom:8px;">Pintasan Kontak Cepat</div>
        <div style="display:flex; gap:10px; flex-wrap:wrap;">
          <a id="modalSendEmailBtn" href="#" class="admin-btn admin-btn-secondary admin-btn-sm">
            <i class="bi bi-envelope-fill text-primary"></i> Kirim Pesan Email
          </a>
          <a id="modalSendWaBtn" href="#" target="_blank" class="admin-btn admin-btn-secondary admin-btn-sm" style="display:none;">
            <i class="bi bi-whatsapp text-success"></i> Hubungi WhatsApp
          </a>
        </div>
      </div>
    </div>

    <!-- Modal Footer -->
    <div class="user-modal-footer">
      <a id="modalUserEditBtn" href="#" class="admin-btn admin-btn-primary admin-btn-sm">
        <i class="bi bi-pencil-square"></i> Edit Akun Ini
      </a>
      <button type="button" onclick="closeUserModal()" class="admin-btn admin-btn-secondary admin-btn-sm">
        Tutup
      </button>
    </div>
  </div>
</div>

<!-- JavaScript for Live Filter, Password Toggle & Modal Details -->
<script>
function togglePasswordVisibility() {
  var input = document.getElementById('inputUserPassword');
  var icon = document.getElementById('togglePasswordIcon');
  if (input.type === 'password') {
    input.type = 'text';
    icon.classList.remove('bi-eye');
    icon.classList.add('bi-eye-slash');
  } else {
    input.type = 'password';
    icon.classList.remove('bi-eye-slash');
    icon.classList.add('bi-eye');
  }
}

function filterUsersTable() {
  var searchVal = (document.getElementById('userSearchInput')?.value || '').toLowerCase();
  var roleVal = (document.getElementById('userRoleSelect')?.value || '').toLowerCase();
  var statusVal = (document.getElementById('userStatusSelect')?.value || '').toLowerCase();

  var rows = document.querySelectorAll('.user-row');
  var visibleCount = 0;

  rows.forEach(function(row) {
    var text = row.innerText.toLowerCase();
    var rowRole = (row.getAttribute('data-role') || '').toLowerCase();
    var rowStatus = (row.getAttribute('data-status') || '').toLowerCase();

    var matchSearch = !searchVal || text.indexOf(searchVal) !== -1;
    var matchRole = !roleVal || rowRole === roleVal;
    var matchStatus = !statusVal || rowStatus === statusVal;

    if (matchSearch && matchRole && matchStatus) {
      row.style.display = '';
      visibleCount++;
    } else {
      row.style.display = 'none';
    }
  });

  var countEl = document.getElementById('visibleUserCount');
  if (countEl) {
    countEl.innerText = visibleCount;
  }
}

function openUserModal(data) {
  if (!data) return;

  // Name & Email
  document.getElementById('modalUserName').innerText = data.name || '-';
  document.getElementById('modalUserEmail').innerText = data.email || '-';
  document.getElementById('modalUserIdBadge').innerText = 'ID Pengguna: #' + (data.id || '0');

  // Avatar Initials
  var words = (data.name || 'User').trim().split(' ');
  var initials = ((words[0] || 'U').substring(0, 1) + (words[1] ? words[1].substring(0, 1) : '')).toUpperCase();
  var avatarEl = document.getElementById('modalUserAvatar');
  avatarEl.innerText = initials;
  avatarEl.style.background = (data.role_slug === 'admin') ? '#0B3A82' : ((data.role_slug === 'sekretaris') ? '#4338CA' : '#0B57D0');

  // Role Badge
  var roleBadge = document.getElementById('modalUserRoleBadge');
  roleBadge.innerText = (data.role_name || 'Member').toUpperCase();
  if (data.role_slug === 'admin') {
    roleBadge.style.background = '#FEF3C7';
    roleBadge.style.color = '#B45309';
  } else if (data.role_slug === 'sekretaris') {
    roleBadge.style.background = '#E0E7FF';
    roleBadge.style.color = '#4338CA';
  } else {
    roleBadge.style.background = '#DCFCE7';
    roleBadge.style.color = '#15803D';
  }

  // Status Badge
  var statusBadge = document.getElementById('modalUserStatusBadge');
  var st = (data.status || 'active').toLowerCase();
  statusBadge.innerText = st.toUpperCase();
  if (st === 'active') {
    statusBadge.style.background = '#DCFCE7';
    statusBadge.style.color = '#15803D';
  } else if (st === 'pending') {
    statusBadge.style.background = '#FEF3C7';
    statusBadge.style.color = '#B45309';
  } else {
    statusBadge.style.background = '#FEE2E2';
    statusBadge.style.color = '#B91C1C';
  }

  // Information Grid
  document.getElementById('modalUserInstitution').innerText = data.institution || 'Belum dicantumkan';
  document.getElementById('modalUserPhone').innerText = data.phone || 'Belum dicantumkan';
  document.getElementById('modalUserRoleDesc').innerText = data.role_name || 'Member';
  document.getElementById('modalUserCreated').innerText = data.created_at || '-';

  // Contact links
  document.getElementById('modalSendEmailBtn').href = 'mailto:' + (data.email || '');
  
  var waBtn = document.getElementById('modalSendWaBtn');
  if (data.phone && data.phone.trim() !== '') {
    var rawPhone = data.phone.replace(/[^0-9]/g, '');
    if (rawPhone.startsWith('0')) {
      rawPhone = '62' + rawPhone.substring(1);
    }
    waBtn.style.display = 'inline-flex';
    waBtn.href = 'https://wa.me/' + rawPhone;
  } else {
    waBtn.style.display = 'none';
  }

  // Edit Button Link
  document.getElementById('modalUserEditBtn').href = '<?= BASE_URL ?>admin/users.php?edit=' + data.id;

  // Show Modal
  var modal = document.getElementById('userDetailModal');
  modal.classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeUserModal() {
  var modal = document.getElementById('userDetailModal');
  if (modal) {
    modal.classList.remove('show');
    document.body.style.overflow = '';
  }
}

function handleUserModalBackdropClick(event) {
  if (event.target && event.target.id === 'userDetailModal') {
    closeUserModal();
  }
}

// Keyboard escape listener to close modal
document.addEventListener('keydown', function(e) {
  if (e.key === 'Escape') {
    closeUserModal();
  }
});
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
