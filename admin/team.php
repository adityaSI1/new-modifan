<?php
$pageTitle = "Leadership & Committees";
require_once __DIR__ . '/admin_header.php';

use App\Models\TeamMember;
use App\Controllers\AdminController;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleTeamMemberAction();
}

$teamMembers = TeamMember::getAll();
$positions = TeamMember::positions();

// If no positions exist in database, provide standard fallbacks
if (empty($positions)) {
    $positions = [
        ['id' => 1, 'title_en' => 'President', 'title_id' => 'Presiden INI'],
        ['id' => 2, 'title_en' => 'Vice President', 'title_id' => 'Wakil Presiden'],
        ['id' => 3, 'title_en' => 'Secretary General', 'title_id' => 'Sekretaris Jenderal'],
        ['id' => 4, 'title_en' => 'Treasurer', 'title_id' => 'Bendahara Umum'],
        ['id' => 5, 'title_en' => 'Executive Director', 'title_id' => 'Direktur Eksekutif'],
        ['id' => 6, 'title_en' => 'Head of Scientific Board', 'title_id' => 'Ketua Dewan Ilmiah']
    ];
}

$action = $_GET['action'] ?? 'list';
$isNew = ($action === 'new');
$editId = (int)($_GET['edit'] ?? 0);

// Only assign $editMember if explicitly editing an ID or if not in 'new' mode and members exist
$editMember = null;
if (!$isNew) {
    if ($editId > 0) {
        $editMember = TeamMember::find($editId);
    } elseif (!empty($teamMembers)) {
        $editMember = $teamMembers[0];
    }
}
?>

<style>
@media (max-width: 992px) {
  .admin-team-grid {
    grid-template-columns: 1fr !important;
  }
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-people-fill text-primary"></i> Leadership & Committees
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Kelola dewan pengurus harian (Executive Board), penasihat ilmiah, dan struktur kepemimpinan Indonesia Neuroscience Institute.
    </p>
  </div>
  
  <div style="display:flex; gap:10px; flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>admin/team?action=new" class="admin-btn <?= $isNew ? 'admin-btn-secondary' : 'admin-btn-primary' ?>">
      <i class="bi bi-person-plus-fill"></i> + Tambah Anggota Dewan
    </a>
    <a href="<?= BASE_URL ?>leadership" target="_blank" class="admin-btn admin-btn-secondary">
      <i class="bi bi-box-arrow-up-right"></i> Lihat di Web Publik &nearr;
    </a>
  </div>
</div>

<!-- Main 2-Column Responsive Layout -->
<div class="admin-team-grid" style="display:grid; grid-template-columns: 1.1fr 1fr; gap:24px; margin-bottom:28px;">
  
  <!-- LEFT COLUMN: Grid of Board Member Cards -->
  <div>
    <div class="admin-card" style="padding:16px 20px; margin-bottom:16px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
      <div style="display:flex; align-items:center; gap:8px;">
        <span style="font-size:14px; font-weight:800; color:#0B3A82;">
          Daftar Pengurus Harian
        </span>
        <span class="badge" style="background:#EFF6FF; color:#0B57D0; font-size:11px;">
          <?= count($teamMembers) ?> Anggota
        </span>
      </div>

      <div style="position:relative; width:180px;">
        <i class="bi bi-search" style="position:absolute; left:10px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:12px;"></i>
        <input type="text" id="memberSearchInput" placeholder="Cari nama..." onkeyup="filterMemberCards()" style="width:100%; padding:6px 10px 6px 30px; border:1px solid #CBD5E1; border-radius:6px; font-size:12px; outline:none; box-sizing:border-box;">
      </div>
    </div>

    <!-- Member Cards List -->
    <div id="memberCardsContainer" style="display:grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap:14px;">
      <?php if (empty($teamMembers)): ?>
        <div class="admin-card" style="grid-column: 1 / -1; padding:36px; text-align:center; color:#64748B;">
          <i class="bi bi-people" style="font-size:32px; display:block; margin-bottom:8px; color:#94A3B8;"></i>
          <div style="font-weight:700; font-size:14px; margin-bottom:4px;">Belum ada anggota dewan pimpinan.</div>
          <div style="font-size:12px; margin-bottom:12px;">Klik tombol di kanan untuk menambahkan anggota pertama.</div>
          <a href="<?= BASE_URL ?>admin/team?action=new" class="admin-btn admin-btn-primary admin-btn-sm">
            <i class="bi bi-plus-lg"></i> Tambah Anggota Pertama
          </a>
        </div>
      <?php else: ?>
        <?php foreach ($teamMembers as $idx => $tm): 
          $isSelected = (!$isNew && $editMember && (int)$editMember['id'] === (int)$tm['id']);
          $photoUrl = (!empty($tm['photo']) && file_exists(ROOT_PATH . '/' . $tm['photo'])) 
            ? BASE_URL . $tm['photo'] 
            : BASE_URL . 'uploads/avatars/dr_irawan.jpg';
        ?>
          <div class="member-card-item admin-card" data-name="<?= strtolower(e($tm['name'])) ?>" style="padding:16px; text-align:center; position:relative; border:1.5px solid <?= $isSelected ? '#0B57D0' : '#E2E8F0' ?>; background:#FFFFFF; box-shadow:<?= $isSelected ? '0 0 0 3px rgba(11,87,208,0.15)' : 'none' ?>; transition:all 0.15s ease;">
            <!-- Order Number Badge -->
            <span style="position:absolute; top:10px; left:10px; font-size:11px; font-weight:800; color:#0B57D0; background:#EFF6FF; padding:2px 7px; border-radius:4px;">
              #<?= $tm['sort_order'] ?: ($idx+1) ?>
            </span>

            <div style="width:72px; height:72px; border-radius:50%; overflow:hidden; margin:0 auto 10px auto; border:2px solid #CBD5E1; background:#F8FAFC;">
              <img src="<?= $photoUrl ?>" alt="<?= e($tm['name']) ?>" style="width:100%; height:100%; object-fit:cover;" onerror="this.onerror=null; this.src='<?= BASE_URL ?>uploads/avatars/dr_irawan.jpg';">
            </div>
            
            <div style="font-size:13.5px; font-weight:800; color:#0B3A82; margin-bottom:2px; line-height:1.25; min-height:34px;">
              <?= e($tm['name']) ?>
            </div>
            
            <div style="font-size:11px; font-weight:700; color:#0B57D0; margin-bottom:4px; min-height:16px;">
              <?= e($tm['position_title'] ?? 'Executive Board Member') ?>
            </div>

            <div style="font-size:10.5px; color:#64748B; margin-bottom:12px;">
              Indonesia Neuroscience Institute
            </div>

            <div style="display:flex; justify-content:center; gap:8px; align-items:center; border-top:1px solid #F1F5F9; padding-top:10px;">
              <a href="<?= BASE_URL ?>admin/team?edit=<?= $tm['id'] ?>" class="admin-btn admin-btn-secondary admin-btn-sm" style="padding:4px 10px; font-size:11.5px;">
                <i class="bi bi-pencil-square"></i> Edit
              </a>
              <form action="<?= BASE_URL ?>admin/team" method=POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus <?= htmlspecialchars(addslashes($tm['name']), ENT_QUOTES) ?> dari kepemimpinan?');" style="display:inline; margin:0;">
                <?= csrf_field() ?>
                <input type="hidden" name="action" value="delete">
                <input type="hidden" name="id" value="<?= $tm['id'] ?>">
                <button type="submit" class="admin-btn admin-btn-danger admin-btn-sm" style="padding:4px 10px; font-size:11.5px;">
                  <i class="bi bi-trash3"></i>
                </button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>

  <!-- RIGHT COLUMN: Add / Edit Member Profile Form -->
  <div>
    <div class="admin-card" style="padding:24px; position:sticky; top:20px;">
      <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; border-bottom:1px solid #E2E8F0; padding-bottom:12px; flex-wrap:wrap; gap:8px;">
        <div style="display:flex; align-items:center; gap:8px;">
          <div style="width:30px; height:30px; border-radius:6px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:14px;">
            <i class="bi <?= ($isNew || !$editMember) ? 'bi-person-plus-fill' : 'bi-pencil-square' ?>"></i>
          </div>
          <div>
            <h3 style="font-size:15px; font-weight:800; color:#0B3A82; margin:0;">
              <?= ($isNew || !$editMember) ? 'Tambah Anggota Dewan Baru' : 'Edit Profil: ' . e($editMember['name']) ?>
            </h3>
          </div>
        </div>
        <span class="badge" style="background:<?= ($isNew || !$editMember) ? '#EFF6FF; color:#0B57D0' : '#ECFDF5; color:#059669' ?>; font-size:11px;">
          <?= ($isNew || !$editMember) ? '+ Mode Baru' : 'Mode Edit' ?>
        </span>
      </div>

      <form action="<?= BASE_URL ?>admin/team" method=POST" id="memberForm">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= ($isNew || !$editMember) ? 'create' : 'update' ?>">
        <?php if (!$isNew && $editMember): ?>
          <input type="hidden" name="id" value="<?= $editMember['id'] ?>">
        <?php endif; ?>

        <!-- Photo Selection & Live Avatar Preview -->
        <div style="display:flex; gap:16px; align-items:center; margin-bottom:18px; padding:12px 14px; background:#F8FAFC; border:1px solid #E2E8F0; border-radius:8px;">
          <?php 
            $currentPhoto = (!$isNew && $editMember && !empty($editMember['photo']))
              ? $editMember['photo']
              : 'uploads/avatars/dr_irawan.jpg';
          ?>
          <div style="width:64px; height:64px; border-radius:50%; overflow:hidden; flex-shrink:0; border:2px solid #0B57D0; background:#FFF;">
            <img id="avatarLivePreview" src="<?= BASE_URL . $currentPhoto ?>" style="width:100%; height:100%; object-fit:cover;" alt="Avatar Preview" onerror="this.onerror=null; this.src='<?= BASE_URL ?>uploads/avatars/dr_irawan.jpg';">
          </div>
          <div style="flex:1;">
            <label style="display:block; font-size:11.5px; font-weight:700; color:#1E293B; margin-bottom:4px;">Pilih Foto Profil (Avatar)</label>
            <select name="photo" id="photoSelect" onchange="updateAvatarPreview(this.value)" style="width:100%; padding:7px 10px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; font-family:inherit; background:#FFF; outline:none;">
              <option value="uploads/avatars/dr_irawan.jpg" <?= $currentPhoto === 'uploads/avatars/dr_irawan.jpg' ? 'selected' : '' ?>>dr_irawan.jpg (Pria / Dokter Spesialis)</option>
              <option value="uploads/avatars/dr_budi.jpg" <?= $currentPhoto === 'uploads/avatars/dr_budi.jpg' ? 'selected' : '' ?>>dr_budi.jpg (Pria / Peneliti)</option>
              <option value="uploads/avatars/dr_farhan.jpg" <?= $currentPhoto === 'uploads/avatars/dr_farhan.jpg' ? 'selected' : '' ?>>dr_farhan.jpg (Pria / Konsultan)</option>
              <option value="uploads/avatars/prof_ahmad.jpg" <?= $currentPhoto === 'uploads/avatars/prof_ahmad.jpg' ? 'selected' : '' ?>>prof_ahmad.jpg (Profesor / Senior)</option>
              <option value="uploads/avatars/dr_maya.jpg" <?= $currentPhoto === 'uploads/avatars/dr_maya.jpg' ? 'selected' : '' ?>>dr_maya.jpg (Wanita / Dokter Spesialis)</option>
              <option value="uploads/avatars/dr_sari.png" <?= $currentPhoto === 'uploads/avatars/dr_sari.png' ? 'selected' : '' ?>>dr_sari.png (Wanita / Direktur)</option>
              <option value="uploads/avatars/prof_tanaka.jpg" <?= $currentPhoto === 'uploads/avatars/prof_tanaka.jpg' ? 'selected' : '' ?>>prof_tanaka.jpg (International Advisor)</option>
              <option value="assets/images/dr-sari.svg" <?= $currentPhoto === 'assets/images/dr-sari.svg' ? 'selected' : '' ?>>dr-sari.svg (Vector)</option>
            </select>
          </div>
        </div>

        <!-- Full Name -->
        <div style="margin-bottom:14px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
            Nama Lengkap & Gelar Akademis <span style="color:#EF4444;">*</span>
          </label>
          <input type="text" name="name" required value="<?= (!$isNew && $editMember) ? e($editMember['name']) : '' ?>" placeholder="e.g. Prof. Dr. dr. Budi Santoso, Sp.S(K), Ph.D" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
        </div>

        <!-- Position Title & Order -->
        <div style="display:grid; grid-template-columns: 1.2fr 0.8fr; gap:12px; margin-bottom:14px;">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
              Jabatan / Posisi <span style="color:#EF4444;">*</span>
            </label>
            <select name="position_id" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; font-family:inherit; background:#FFF; outline:none; box-sizing:border-box;">
              <?php foreach ($positions as $pos): ?>
                <option value="<?= $pos['id'] ?>" <?= (!$isNew && $editMember && $editMember['position_id'] == $pos['id']) ? 'selected' : '' ?>>
                  <?= e($pos['title_en']) ?> (<?= e($pos['title_id']) ?>)
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
              Nomor Urut Tampil
            </label>
            <input type="number" name="sort_order" min="1" max="99" value="<?= (!$isNew && $editMember) ? e($editMember['sort_order']) : (count($teamMembers) + 1) ?>" style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
          </div>
        </div>

        <!-- Short Biography (English) -->
        <div style="margin-bottom:14px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
            Biografi Singkat (English)
          </label>
          <textarea name="bio_en" rows="3" placeholder="Senior consultant in neurovascular and stroke research..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; font-family:inherit; line-height:1.5; outline:none; box-sizing:border-box;"><?= (!$isNew && $editMember) ? e($editMember['bio_en']) : '' ?></textarea>
        </div>

        <!-- Short Biography (Bahasa Indonesia) -->
        <div style="margin-bottom:18px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:5px;">
            Biografi Singkat (Bahasa Indonesia)
          </label>
          <textarea name="bio_id" rows="3" placeholder="Dokter spesialis konsultan saraf dan periset neurorehabilitasi stroke..." style="width:100%; padding:9px 12px; border:1px solid #CBD5E1; border-radius:6px; font-size:12.5px; font-family:inherit; line-height:1.5; outline:none; box-sizing:border-box;"><?= (!$isNew && $editMember) ? e($editMember['bio_id'] ?? '') : '' ?></textarea>
        </div>

        <!-- Form Actions -->
        <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #E2E8F0; padding-top:14px;">
          <?php if (!$isNew && $editMember): ?>
            <button type="button" class="admin-btn admin-btn-danger admin-btn-sm" onclick="if(confirm('Apakah Anda yakin ingin menghapus profil ini?')) document.getElementById('deleteCurrentMemberForm').submit();">
              <i class="bi bi-trash3"></i> Hapus
            </button>
          <?php else: ?>
            <a href="<?= BASE_URL ?>admin/team" class=admin-btn admin-btn-secondary admin-btn-sm">Batal</a>
          <?php endif; ?>

          <div style="display:flex; gap:8px;">
            <?php if (!$isNew && $editMember): ?>
              <a href="<?= BASE_URL ?>admin/team?action=new" class="admin-btn admin-btn-secondary admin-btn-sm">+ Tambah Baru</a>
            <?php endif; ?>
            <button type="submit" class="admin-btn admin-btn-primary admin-btn-sm" style="padding:7px 16px;">
              <i class="bi bi-check2-circle"></i> <?= ($isNew || !$editMember) ? 'Simpan Anggota Baru' : 'Simpan Perubahan' ?>
            </button>
          </div>
        </div>
      </form>

      <?php if (!$isNew && $editMember): ?>
        <form action="<?= BASE_URL ?>admin/team" method=POST" id="deleteCurrentMemberForm" style="display:none;">
          <?= csrf_field() ?>
          <input type="hidden" name="action" value="delete">
          <input type="hidden" name="id" value="<?= $editMember['id'] ?>">
        </form>
      <?php endif; ?>
    </div>
  </div>
</div>

<!-- Quick Live Search & Live Preview Script -->
<script>
function updateAvatarPreview(val) {
  var img = document.getElementById('avatarLivePreview');
  if (img && val) {
    img.src = '<?= BASE_URL ?>' + val;
  }
}

function filterMemberCards() {
  var query = (document.getElementById('memberSearchInput')?.value || '').toLowerCase();
  var cards = document.querySelectorAll('.member-card-item');
  cards.forEach(function(card) {
    var name = card.getAttribute('data-name') || '';
    var text = card.innerText.toLowerCase();
    if (!query || name.indexOf(query) !== -1 || text.indexOf(query) !== -1) {
      card.style.display = '';
    } else {
      card.style.display = 'none';
    }
  });
}
</script>

<?php require_once __DIR__ . '/admin_footer.php'; ?>
