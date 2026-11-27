<?php
$pageTitle = "Master Akun & Aktor";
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
?>

<div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:24px;">
  <div>
    <h2 style="font-size:24px; font-weight:800; color:var(--navy); margin-bottom:4px;">Master Akun & Aktor Sistem</h2>
    <p style="font-size:13px; color:var(--text-muted);">Kelola data akun dan distribusi hak akses untuk 4 aktor: Super Admin, Sekretaris, Anggota (Member), dan Calon Anggota (Non-Member).</p>
  </div>
</div>

<div class="admin-grid-2col">
  <!-- Form Create / Edit User -->
  <div class="card" style="padding:24px;">
    <h3 style="font-size:16px; font-weight:800; color:var(--navy); margin-bottom:14px;">
      <?= $editUser ? 'Edit Akun: ' . e($editUser['name']) : '+ Buat Akun Pengguna Baru' ?>
    </h3>

    <form action="<?= BASE_URL ?>admin/users.php" method="POST">
      <?= csrf_field() ?>
      <input type="hidden" name="action" value="<?= $editUser ? 'update' : 'create' ?>">
      <?php if ($editUser): ?>
        <input type="hidden" name="id" value="<?= $editUser['id'] ?>">
      <?php endif; ?>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Nama Lengkap *</label>
        <input type="text" name="name" required value="<?= e($editUser['name'] ?? '') ?>" placeholder="e.g. Dr. Andi Pratama, Sp.N" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Alamat Email *</label>
        <input type="email" name="email" required value="<?= e($editUser['email'] ?? '') ?>" placeholder="andi.pratama@ini.or.id" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">
          <?= $editUser ? 'Kata Sandi Baru (Kosongkan jika tidak diubah)' : 'Kata Sandi *' ?>
        </label>
        <input type="password" name="password" <?= $editUser ? '' : 'required' ?> placeholder="Minimal 6 karakter" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Peran / Hak Akses (Aktor) *</label>
        <select name="role_id" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; font-weight:600;">
          <?php foreach ($roles as $r): ?>
            <option value="<?= $r['id'] ?>" <?= ($editUser && $editUser['role_id'] == $r['id']) ? 'selected' : '' ?>>
              <?= e($r['name']) ?> (<?= e($r['description']) ?>)
            </option>
          <?php endforeach; ?>
        </select>
      </div>

      <div style="margin-bottom:14px;">
        <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Institusi / Afiliasi</label>
        <input type="text" name="institution" value="<?= e($editUser['institution'] ?? '') ?>" placeholder="e.g. FK Universitas Indonesia / RSCM" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
      </div>

      <div style="display:grid; grid-template-columns: 1fr 1fr; gap:12px; margin-bottom:18px;">
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Nomor Telepon</label>
          <input type="text" name="phone" value="<?= e($editUser['phone'] ?? '') ?>" placeholder="+62 812..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
        </div>
        <div>
          <label style="display:block; font-size:12px; font-weight:700; color:var(--navy); margin-bottom:4px;">Status Akun</label>
          <select name="status" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px;">
            <option value="active" <?= ($editUser['status'] ?? '') === 'active' ? 'selected' : '' ?>>Aktif (Active)</option>
            <option value="pending" <?= ($editUser['status'] ?? '') === 'pending' ? 'selected' : '' ?>>Menunggu (Pending)</option>
            <option value="suspended" <?= ($editUser['status'] ?? '') === 'suspended' ? 'selected' : '' ?>>Ditangguhkan (Suspended)</option>
          </select>
        </div>
      </div>

      <div style="display:flex; gap:10px;">
        <button type="submit" class="btn btn-primary btn-sm" style="flex:1;">
          <?= $editUser ? 'Simpan Akun' : 'Buat Akun Baru' ?>
        </button>
        <?php if ($editUser): ?>
          <a href="<?= BASE_URL ?>admin/users.php" class="btn btn-secondary btn-sm">Batal</a>
        <?php endif; ?>
      </div>
    </form>
  </div>

  <!-- Users Table List -->
  <div class="card" style="padding:0; overflow:hidden;">
    <div class="table-responsive">
    <table style="width:100%; border-collapse:collapse; font-size:13px;">
      <thead style="background:#0B3A82; color:#fff; text-align:left;">
        <tr>
          <th style="padding:12px 16px;">Pengguna</th>
          <th style="padding:12px 16px;">Peran (Aktor)</th>
          <th style="padding:12px 16px;">Institusi</th>
          <th style="padding:12px 16px;">Status</th>
          <th style="padding:12px 16px; text-align:center;">Aksi</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($users as $u): ?>
          <tr style="border-bottom:1px solid #E2E8F0;">
            <td style="padding:12px 16px;">
              <strong style="color:var(--navy);"><?= e($u['name']) ?></strong><br>
              <small style="color:#64748B;"><?= e($u['email']) ?></small>
            </td>
            <td style="padding:12px 16px;">
              <?php 
                $badgeClass = ($u['role_slug'] === 'admin') ? 'role-badge-admin' : (($u['role_slug'] === 'sekretaris') ? 'role-badge-sekretaris' : (($u['role_slug'] === 'member') ? 'role-badge-member' : 'role-badge-nonmember'));
              ?>
              <span class="role-badge-btn <?= $badgeClass ?>" style="pointer-events:none;">
                <?= e($u['role_name'] ?: 'Member') ?>
              </span>
            </td>
            <td style="padding:12px 16px; color:#475569; font-size:12px;">
              <?= e($u['institution'] ?: '-') ?>
            </td>
            <td style="padding:12px 16px;">
              <span class="badge" style="background:<?= $u['status'] === 'active' ? '#DCFCE7; color:#15803D' : '#FEF3C7; color:#B45309' ?>;">
                <?= e($u['status']) ?>
              </span>
            </td>
            <td style="padding:12px 16px; text-align:center; white-space:nowrap;">
              <a href="<?= BASE_URL ?>admin/users.php?edit=<?= $u['id'] ?>" style="color:var(--blue); font-weight:700; margin-right:8px;">Edit</a>
              <?php if ($u['id'] != 1): ?>
                <form action="<?= BASE_URL ?>admin/users.php" method="POST" style="display:inline;" onsubmit="return confirm('Hapus akun ini?');">
                  <?= csrf_field() ?>
                  <input type="hidden" name="action" value="delete">
                  <input type="hidden" name="id" value="<?= $u['id'] ?>">
                  <button type="submit" style="background:none; border:none; color:#EF4444; font-weight:700; cursor:pointer; font-size:12px;">Hapus</button>
                </form>
              <?php endif; ?>
            </td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
