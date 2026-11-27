<?php
$pageTitle = "Master Paket Keanggotaan";
require_once __DIR__ . '/admin_header.php';

use App\Models\MembershipType;
use App\Controllers\AdminController;
use App\Core\Database;

$adminCtrl = new AdminController();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $adminCtrl->handleMembershipTypeAction();
}

$types = MembershipType::all('annual_fee_idr DESC, id ASC');
$action = $_GET['action'] ?? 'list';
$editId = (int)($_GET['edit'] ?? 0);
$editType = $editId ? MembershipType::find($editId) : null;

// Summary stats calculation
$totalTypes = count($types);
$activeTypesCount = 0;
$minFeeIdr = null;
$maxFeeIdr = 0;
$maxFeeUsd = 0;

foreach ($types as $t) {
    if (($t['status'] ?? '') === 'active') {
        $activeTypesCount++;
    }
    $feeIdr = (float)($t['annual_fee_idr'] ?? 0);
    $feeUsd = (float)($t['annual_fee_usd'] ?? 0);
    if ($minFeeIdr === null || $feeIdr < $minFeeIdr) {
        $minFeeIdr = $feeIdr;
    }
    if ($feeIdr > $maxFeeIdr) {
        $maxFeeIdr = $feeIdr;
    }
    if ($feeUsd > $maxFeeUsd) {
        $maxFeeUsd = $feeUsd;
    }
}
$minFeeIdr = $minFeeIdr ?? 0;

// Calculate member counts per tier
$memberCounts = [];
$totalMembersRegistered = 0;
$db = Database::getInstance();
if ($db) {
    try {
        $stmt = $db->query("
            SELECT mt.id as tier_id, COUNT(m.id) as total 
            FROM membership_types mt
            LEFT JOIN memberships m ON m.membership_type_id = mt.id
            GROUP BY mt.id
        ");
        $counts = $stmt->fetchAll();
        foreach ($counts as $c) {
            $memberCounts[$c['tier_id']] = (int)$c['total'];
            $totalMembersRegistered += (int)$c['total'];
        }
    } catch (\Throwable $e) {
        // Fallback gracefully
    }
}
?>

<style>
/* Responsive layout rules for Master Memberships */
.membership-stats-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 16px;
  margin-bottom: 24px;
}
.membership-form-grid-2 {
  display: grid;
  grid-template-columns: 1fr 1fr;
  gap: 18px;
  margin-bottom: 18px;
}
.membership-form-grid-3 {
  display: grid;
  grid-template-columns: 1fr 1fr 1fr;
  gap: 18px;
  margin-bottom: 18px;
}
.tier-preview-container {
  display: grid;
  grid-template-columns: 1.3fr 0.7fr;
  gap: 24px;
}
.membership-cards-grid {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(320px, 1fr));
  gap: 20px;
  margin-top: 16px;
}

@media (max-width: 1024px) {
  .membership-stats-grid {
    grid-template-columns: repeat(2, 1fr);
  }
  .tier-preview-container {
    grid-template-columns: 1fr;
  }
}

@media (max-width: 768px) {
  .membership-stats-grid {
    grid-template-columns: 1fr;
  }
  .membership-form-grid-2,
  .membership-form-grid-3 {
    grid-template-columns: 1fr !important;
  }
  .membership-cards-grid {
    grid-template-columns: 1fr;
  }
}

/* Tab view buttons */
.view-mode-btn {
  padding: 7px 14px;
  border-radius: 6px;
  border: 1px solid #CBD5E1;
  background: #FFF;
  color: #475569;
  font-size: 12.5px;
  font-weight: 600;
  cursor: pointer;
  display: inline-flex;
  align-items: center;
  gap: 6px;
  transition: all 0.2s;
}
.view-mode-btn.active {
  background: #0B57D0;
  color: #FFF;
  border-color: #0B57D0;
}
</style>

<!-- Header Title & Action Buttons -->
<div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:24px; flex-wrap:wrap; gap:16px;">
  <div>
    <h1 style="font-size:24px; font-weight:800; color:var(--admin-navy, #0B3A82); margin:0 0 4px 0; letter-spacing:-0.02em; display:flex; align-items:center; gap:8px;">
      <i class="bi bi-person-badge text-primary"></i> Master Paket & Tarif Keanggotaan
    </h1>
    <p style="font-size:13px; color:var(--admin-text-muted, #64748B); margin:0;">
      Kelola paket Anggota Profesional, Mahasiswa, Rekan, dan Internasional serta konfigurasi tarif iuran tahunan dan daftar hak/manfaat resmi.
    </p>
  </div>
  
  <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
    <a href="<?= BASE_URL ?>membership" target="_blank" class="admin-btn admin-btn-secondary" title="Pratinjau Halaman Publik">
      <i class="bi bi-box-arrow-up-right"></i> Lihat Halaman Publik
    </a>
    <?php if ($action === 'new' || $editType): ?>
      <a href="<?= BASE_URL ?>admin/memberships" class=admin-btn admin-btn-secondary">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar Paket
      </a>
    <?php else: ?>
      <a href="<?= BASE_URL ?>admin/memberships?action=new" class="admin-btn admin-btn-primary">
        <i class="bi bi-plus-lg"></i> Tambah Paket Baru
      </a>
    <?php endif; ?>
  </div>
</div>

<?php if ($action === 'new' || $editType): ?>
  <!-- =========================================================================
       FORM CREATE / EDIT MEMBERSHIP TYPE (With Realtime Card Preview)
       ========================================================================= -->
  <div class="tier-preview-container">
    <!-- Left Column: Form Inputs -->
    <div class="admin-card" style="padding:28px;">
      <div style="display:flex; justify-content:space-between; align-items:center; border-bottom:1px solid #E2E8F0; padding-bottom:14px; margin-bottom:22px; flex-wrap:wrap; gap:10px;">
        <div style="display:flex; align-items:center; gap:10px;">
          <div style="width:36px; height:36px; border-radius:8px; background:#0B57D0; color:#FFF; display:flex; align-items:center; justify-content:center; font-size:18px;">
            <i class="bi <?= $editType ? 'bi-pencil-square' : 'bi-plus-circle-fill' ?>"></i>
          </div>
          <div>
            <h2 style="font-size:17px; font-weight:800; color:#0B3A82; margin:0;">
              <?= $editType ? 'Edit Paket: ' . e($editType['name_en']) : 'Tambah Paket Keanggotaan Baru' ?>
            </h2>
            <span style="font-size:12px; color:#64748B;">Atur nama dwibahasa, nominal iuran, serta daftar manfaat eksklusif.</span>
          </div>
        </div>
        <span class="badge" style="background:<?= ($editType['status'] ?? 'active') === 'active' ? '#DCFCE7; color:#15803D' : '#FEE2E2; color:#B91C1C' ?>; font-size:11px;">
          <?= ucfirst($editType['status'] ?? 'active') ?>
        </span>
      </div>

      <form action="<?= BASE_URL ?>admin/memberships" method=POST" id="membershipForm">
        <?= csrf_field() ?>
        <input type="hidden" name="action" value="<?= $editType ? 'update' : 'create' ?>">
        <?php if ($editType): ?>
          <input type="hidden" name="id" value="<?= $editType['id'] ?>">
        <?php endif; ?>

        <!-- Section 1: Bilingual Tier Names -->
        <div class="membership-form-grid-2">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
              Nama Paket (English) <span style="color:#EF4444;">*</span>
              <span style="font-size:11px; font-weight:normal; color:#64748B;">🇬🇧 e.g. Professional Member</span>
            </label>
            <input type="text" id="inputNameEn" name="name_en" required value="<?= e($editType['name_en'] ?? '') ?>" placeholder="e.g. Professional Member" oninput="updateLivePreview()" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
          </div>

          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
              Nama Paket (Bahasa Indonesia) <span style="color:#EF4444;">*</span>
              <span style="font-size:11px; font-weight:normal; color:#64748B;">🇮🇩 e.g. Anggota Profesional</span>
            </label>
            <input type="text" id="inputNameId" name="name_id" required value="<?= e($editType['name_id'] ?? '') ?>" placeholder="e.g. Anggota Profesional" oninput="updateLivePreview()" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;">
          </div>
        </div>

        <!-- Section 2: Pricing & Status -->
        <div class="membership-form-grid-3">
          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
              Iuran Tahunan (IDR / Rupiah) <span style="color:#EF4444;">*</span>
            </label>
            <div style="position:relative;">
              <span style="position:absolute; left:12px; top:50%; transform:translateY(-50%); font-weight:700; color:#64748B; font-size:12px;">Rp</span>
              <input type="number" id="inputFeeIdr" name="annual_fee_idr" required value="<?= e($editType['annual_fee_idr'] ?? '500000') ?>" oninput="updateLivePreview()" style="width:100%; padding:10px 14px 10px 38px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-weight:600; font-family:inherit; box-sizing:border-box;">
            </div>
            <span style="font-size:11px; color:#64748B; margin-top:3px; display:block;">Isi 0 jika gratis / kehormatan</span>
          </div>

          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
              Iuran Tahunan (USD / Dolar)
            </label>
            <div style="position:relative;">
              <span style="position:absolute; left:12px; top:50%; transform:translateY(-50%); font-weight:700; color:#64748B; font-size:12px;">$</span>
              <input type="number" step="0.01" id="inputFeeUsd" name="annual_fee_usd" value="<?= e($editType['annual_fee_usd'] ?? '35') ?>" oninput="updateLivePreview()" style="width:100%; padding:10px 14px 10px 28px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-weight:600; font-family:inherit; box-sizing:border-box;">
            </div>
            <span style="font-size:11px; color:#64748B; margin-top:3px; display:block;">Untuk pendaftar internasional</span>
          </div>

          <div>
            <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
              Status Publikasi
            </label>
            <select name="status" id="inputStatus" onchange="updateLivePreview()" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; box-sizing:border-box;">
              <option value="active" <?= ($editType['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Active (Tampil di Registrasi & Publik)</option>
              <option value="inactive" <?= ($editType['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Inactive (Disembunyikan)</option>
            </select>
          </div>
        </div>

        <!-- Section 3: Dual Language Descriptions -->
        <div style="margin-bottom:18px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Target Peserta & Deskripsi Singkat (English) 🇬🇧
          </label>
          <textarea id="inputDescEn" name="description_en" rows="2" placeholder="e.g. For clinicians, researchers, educators, and healthcare professionals in neuroscience..." oninput="updateLivePreview()" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;"><?= e($editType['description_en'] ?? '') ?></textarea>
        </div>

        <div style="margin-bottom:18px;">
          <label style="display:block; font-size:12px; font-weight:700; color:#1E293B; margin-bottom:6px;">
            Target Peserta & Deskripsi Singkat (Bahasa Indonesia) 🇮🇩
          </label>
          <textarea id="inputDescId" name="description_id" rows="2" placeholder="e.g. Untuk dokter spesialis saraf, periset, pendidik, dan praktisi kesehatan di bidang neurosains..." oninput="updateLivePreview()" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;"><?= e($editType['description_id'] ?? '') ?></textarea>
        </div>

        <!-- Section 4: Benefits List -->
        <div style="margin-bottom:18px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:8px;">
            <label style="font-size:12px; font-weight:700; color:#1E293B; margin:0;">
              Daftar Manfaat & Benefit (English) 🇬🇧
            </label>
            <button type="button" onclick="applyTemplateBenefits('en')" style="border:none; background:none; color:#0B57D0; font-size:11.5px; font-weight:600; cursor:pointer; padding:0; display:flex; align-items:center; gap:4px;">
              <i class="bi bi-lightning-charge-fill"></i> Sisipkan Template Manfaat EN
            </button>
          </div>
          <textarea id="inputBenefitsEn" name="benefits_en" rows="3" placeholder="Digital Membership Card with QR, SKP CME points accreditation, Special discount on annual symposium, Free access to neuroscience webinars, Priority research collaboration..." oninput="updateLivePreview()" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;"><?= e($editType['benefits_en'] ?? '') ?></textarea>
          <span style="font-size:11px; color:#64748B; margin-top:3px; display:block;">Pisahkan setiap poin manfaat dengan tanda koma (,) atau baris baru.</span>
        </div>

        <div style="margin-bottom:24px;">
          <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:6px; flex-wrap:wrap; gap:8px;">
            <label style="font-size:12px; font-weight:700; color:#1E293B; margin:0;">
              Daftar Manfaat & Benefit (Bahasa Indonesia) 🇮🇩
            </label>
            <button type="button" onclick="applyTemplateBenefits('id')" style="border:none; background:none; color:#0B57D0; font-size:11.5px; font-weight:600; cursor:pointer; padding:0; display:flex; align-items:center; gap:4px;">
              <i class="bi bi-lightning-charge-fill"></i> Sisipkan Template Manfaat ID
            </button>
          </div>
          <textarea id="inputBenefitsId" name="benefits_id" rows="3" placeholder="Kartu Tanda Anggota (KTA) Digital ber-QR code resmi, Akreditasi poin SKP CME IDI, Diskon khusus simposium dan workshop tahunan, Akses materi webinar & jurnal ilmiah, Peluang kolaborasi riset nasional..." oninput="updateLivePreview()" style="width:100%; padding:10px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; box-sizing:border-box;"><?= e($editType['benefits_id'] ?? '') ?></textarea>
          <span style="font-size:11px; color:#64748B; margin-top:3px; display:block;">Pisahkan setiap poin manfaat dengan tanda koma (,) atau baris baru.</span>
        </div>

        <!-- Submit & Cancel Buttons -->
        <div style="display:flex; align-items:center; gap:12px; padding-top:16px; border-top:1px solid #E2E8F0;">
          <button type="submit" class="admin-btn admin-btn-primary" style="padding:10px 24px;">
            <i class="bi bi-check2-circle"></i> <?= $editType ? 'Simpan Perubahan Paket' : 'Tambah Paket Baru' ?>
          </button>
          <a href="<?= BASE_URL ?>admin/memberships" class=admin-btn admin-btn-secondary">
            Batal
          </a>
        </div>
      </form>
    </div>

    <!-- Right Column: Real-Time Live Tier Preview Card -->
    <div>
      <div style="position:sticky; top:20px;">
        <div style="display:flex; align-items:center; justify-content:space-between; margin-bottom:12px;">
          <span style="font-size:12px; font-weight:800; color:#0B3A82; text-transform:uppercase; letter-spacing:0.5px;">
            <i class="bi bi-eye-fill text-primary"></i> Pratinjau Tampilan Kartu
          </span>
          <span style="font-size:11px; background:#EAF3FF; color:#0B57D0; padding:2px 8px; border-radius:12px; font-weight:700;">Live Preview</span>
        </div>

        <div class="admin-card" style="padding:24px; border-top:4px solid #0B57D0; background:#FFF; box-shadow:0 4px 16px rgba(11, 58, 130, 0.08);">
          <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
            <div>
              <span id="previewStatusBadge" class="badge" style="background:#DCFCE7; color:#15803D; font-size:11px; margin-bottom:8px; display:inline-block;">Active</span>
              <h3 id="previewTitleEn" style="font-size:18px; font-weight:800; color:#0B3A82; margin:0 0 2px 0;">
                <?= e($editType['name_en'] ?? 'Professional Member') ?>
              </h3>
              <div id="previewTitleId" style="font-size:13px; color:#64748B; font-weight:600;">
                <?= e($editType['name_id'] ?? 'Anggota Profesional') ?>
              </div>
            </div>
            <div style="width:40px; height:40px; border-radius:10px; background:#EAF3FF; color:#0B57D0; display:flex; align-items:center; justify-content:center; font-size:20px;">
              <i class="bi bi-person-badge-fill"></i>
            </div>
          </div>

          <div style="padding:14px; background:#F8FAFC; border-radius:8px; margin-bottom:16px; border:1px solid #E2E8F0;">
            <div style="font-size:11px; color:#64748B; font-weight:600; text-transform:uppercase;">Iuran Tahunan (Annual Dues)</div>
            <div style="display:flex; align-items:baseline; gap:6px; margin-top:2px;">
              <span id="previewFeeIdr" style="font-size:22px; font-weight:800; color:#0B3A82;">
                Rp <?= number_format((float)($editType['annual_fee_idr'] ?? 500000), 0, ',', '.') ?>
              </span>
              <span style="font-size:12px; color:#64748B;">/ tahun</span>
            </div>
            <div id="previewFeeUsd" style="font-size:12px; font-weight:600; color:#0284C7; margin-top:2px;">
              $<?= number_format((float)($editType['annual_fee_usd'] ?? 35), 0) ?> USD
            </div>
          </div>

          <div id="previewDesc" style="font-size:12.5px; color:#475569; line-height:1.5; margin-bottom:16px;">
            <?= e($editType['description_id'] ?: ($editType['description_en'] ?? 'Untuk dokter spesialis saraf, periset, pendidik, dan praktisi kesehatan di bidang neurosains.')) ?>
          </div>

          <div style="border-top:1px dashed #CBD5E1; padding-top:14px; margin-top:14px;">
            <div style="font-size:11px; font-weight:800; color:#0B3A82; text-transform:uppercase; letter-spacing:0.5px; margin-bottom:8px;">
              Hak & Manfaat Utama:
            </div>
            <ul id="previewBenefitsList" style="margin:0; padding:0; list-style:none; font-size:12px; color:#334155; display:flex; flex-direction:column; gap:6px;">
              <!-- Populated by JavaScript -->
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
  function formatRupiah(number) {
    return new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(number);
  }

  function applyTemplateBenefits(lang) {
    if (lang === 'en') {
      document.getElementById('inputBenefitsEn').value = "Digital Membership Card with QR, SKP CME points accreditation, Special discount on annual symposium, Free access to neuroscience webinars, Priority research collaboration network";
    } else {
      document.getElementById('inputBenefitsId').value = "Kartu Tanda Anggota (KTA) Digital ber-QR resmi, Akreditasi poin SKP CME IDI, Diskon khusus simposium dan workshop tahunan, Akses materi webinar & jurnal ilmiah, Peluang kolaborasi riset nasional";
    }
    updateLivePreview();
  }

  function updateLivePreview() {
    const nameEn = document.getElementById('inputNameEn').value || 'Nama Paket (EN)';
    const nameId = document.getElementById('inputNameId').value || 'Nama Paket (ID)';
    const feeIdr = parseFloat(document.getElementById('inputFeeIdr').value) || 0;
    const feeUsd = parseFloat(document.getElementById('inputFeeUsd').value) || 0;
    const descId = document.getElementById('inputDescId').value;
    const descEn = document.getElementById('inputDescEn').value;
    const benefitsId = document.getElementById('inputBenefitsId').value;
    const benefitsEn = document.getElementById('inputBenefitsEn').value;
    const status = document.getElementById('inputStatus').value;

    document.getElementById('previewTitleEn').innerText = nameEn;
    document.getElementById('previewTitleId').innerText = nameId;
    document.getElementById('previewFeeIdr').innerText = feeIdr === 0 ? 'Gratis' : 'Rp ' + formatRupiah(feeIdr);
    document.getElementById('previewFeeUsd').innerText = feeUsd > 0 ? ('$' + feeUsd + ' USD') : '$0 USD';
    document.getElementById('previewDesc').innerText = descId || descEn || 'Deskripsi target anggota paket...';

    const badge = document.getElementById('previewStatusBadge');
    if (status === 'active') {
      badge.style.background = '#DCFCE7';
      badge.style.color = '#15803D';
      badge.innerText = 'Active';
    } else {
      badge.style.background = '#FEE2E2';
      badge.style.color = '#B91C1C';
      badge.innerText = 'Inactive';
    }

    const bList = document.getElementById('previewBenefitsList');
    bList.innerHTML = '';
    const rawBenefits = benefitsId || benefitsEn || 'Kartu Anggota Digital, Akses Webinar, Sertifikat SKP';
    const items = rawBenefits.split(/[\n,]+/).map(s => s.trim()).filter(Boolean);

    if (items.length === 0) {
      bList.innerHTML = '<li style="color:#94A3B8; font-style:italic;">Belum ada daftar manfaat diisi.</li>';
    } else {
      items.slice(0, 5).forEach(item => {
        const li = document.createElement('li');
        li.style.display = 'flex';
        li.style.alignItems = 'flex-start';
        li.style.gap = '6px';
        li.innerHTML = '<i class="bi bi-check2-circle" style="color:#10B981; font-size:14px; flex-shrink:0;"></i> <span>' + item + '</span>';
        bList.appendChild(li);
      });
      if (items.length > 5) {
        const moreLi = document.createElement('li');
        moreLi.style.color = '#64748B';
        moreLi.style.fontSize = '11px';
        moreLi.style.paddingLeft = '20px';
        moreLi.innerText = '+ ' + (items.length - 5) + ' manfaat lainnya...';
        bList.appendChild(moreLi);
      }
    }
  }

  // Initialize preview on page load
  document.addEventListener('DOMContentLoaded', updateLivePreview);
  </script>

<?php else: ?>
  <!-- =========================================================================
       LIST MEMBERSHIP TYPES (Stats, Real-Time Filters, Table & Card Views)
       ========================================================================= -->

  <!-- 1. Stats Strip -->
  <div class="membership-stats-grid">
    <!-- Stat 1 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#EAF3FF; color:#0B57D0; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-person-badge-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Total Paket</div>
        <div style="font-size:22px; font-weight:800; color:#0B3A82; line-height:1.2;"><?= $totalTypes ?></div>
        <div style="font-size:11px; color:#94A3B8;">Kategori Keanggotaan</div>
      </div>
    </div>

    <!-- Stat 2 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#ECFDF5; color:#10B981; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-check-circle-fill"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Paket Aktif</div>
        <div style="font-size:22px; font-weight:800; color:#10B981; line-height:1.2;"><?= $activeTypesCount ?></div>
        <div style="font-size:11px; color:#94A3B8;">Tampil di Registrasi</div>
      </div>
    </div>

    <!-- Stat 3 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#F5F3FF; color:#7E22CE; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-cash-stack"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Iuran Domestik</div>
        <div style="font-size:16px; font-weight:800; color:#7E22CE; line-height:1.2;">
          Rp <?= number_format($minFeeIdr / 1000, 0) ?>k - <?= number_format($maxFeeIdr / 1000, 0) ?>k
        </div>
        <div style="font-size:11px; color:#94A3B8;">Per Tahun (IDR)</div>
      </div>
    </div>

    <!-- Stat 4 -->
    <div class="admin-card" style="padding:18px; display:flex; align-items:center; gap:14px;">
      <div style="width:44px; height:44px; border-radius:10px; background:#FEF3C7; color:#D97706; display:flex; align-items:center; justify-content:center; font-size:20px; flex-shrink:0;">
        <i class="bi bi-globe-americas"></i>
      </div>
      <div>
        <div style="font-size:11px; font-weight:600; color:#64748B; text-transform:uppercase; letter-spacing:0.5px;">Tarif Global</div>
        <div style="font-size:22px; font-weight:800; color:#D97706; line-height:1.2;">$<?= number_format($maxFeeUsd, 0) ?> <span style="font-size:13px; font-weight:600; color:#64748B;">USD</span></div>
        <div style="font-size:11px; color:#94A3B8;">Internasional Dues</div>
      </div>
    </div>
  </div>

  <!-- 2. Search, Filter Bar & View Switcher -->
  <div class="admin-card" style="padding:14px 18px; margin-bottom:18px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:12px;">
    <div style="display:flex; align-items:center; gap:10px; flex:1; min-width:240px; max-width:380px;">
      <div style="position:relative; width:100%;">
        <i class="bi bi-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:#94A3B8; font-size:13px;"></i>
        <input type="text" id="membershipSearchInput" placeholder="Cari nama paket, manfaat, deskripsi..." onkeyup="filterMemberships()" style="width:100%; padding:9px 12px 9px 36px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; outline:none; box-sizing:border-box;">
      </div>
    </div>
    
    <div style="display:flex; align-items:center; gap:10px; flex-wrap:wrap;">
      <select id="membershipStatusSelect" onchange="filterMemberships()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">Semua Status</option>
        <option value="active">Active (Aktif)</option>
        <option value="inactive">Inactive (Non-aktif)</option>
      </select>

      <select id="membershipFeeSelect" onchange="filterMemberships()" style="padding:9px 14px; border:1px solid #CBD5E1; border-radius:8px; font-size:13px; font-family:inherit; background:#FFF; outline:none;">
        <option value="">Semua Tarif</option>
        <option value="paid">Berbayar (Paid)</option>
        <option value="free">Gratis / By Invitation</option>
      </select>

      <!-- View Switcher -->
      <div style="display:flex; background:#F1F5F9; padding:3px; border-radius:8px; gap:4px;">
        <button type="button" id="btnViewTable" class="view-mode-btn active" onclick="switchView('table')">
          <i class="bi bi-table"></i> Tabel
        </button>
        <button type="button" id="btnViewGrid" class="view-mode-btn" onclick="switchView('grid')">
          <i class="bi bi-grid-fill"></i> Kartu
        </button>
      </div>
    </div>
  </div>

  <!-- 3A. View 1: Responsive Data Table -->
  <div id="tableViewContainer" class="admin-card" style="padding:0; overflow:hidden;">
    <div style="overflow-x:auto; width:100%;">
      <table class="admin-table" id="membershipsDataTable" style="width:100%; border-collapse:collapse;">
        <thead>
          <tr>
            <th style="width:240px;">Paket Keanggotaan</th>
            <th style="width:180px;">Iuran Tahunan</th>
            <th>Target & Deskripsi</th>
            <th style="width:140px;">Manfaat</th>
            <th style="width:110px;">Status</th>
            <th style="width:160px; text-align:center;">Aksi</th>
          </tr>
        </thead>
        <tbody>
          <?php if (empty($types)): ?>
            <tr>
              <td colspan="6" style="padding:48px 20px; text-align:center; color:#64748B;">
                <i class="bi bi-person-badge" style="font-size:32px; display:block; margin-bottom:8px; color:#94A3B8;"></i>
                <div style="font-weight:600; font-size:14px; margin-bottom:4px;">Belum ada paket keanggotaan terdaftar.</div>
                <div style="font-size:12px; margin-bottom:14px;">Mulai dengan membuat kategori paket anggota pertama.</div>
                <a href="<?= BASE_URL ?>admin/memberships?action=new" class="admin-btn admin-btn-primary admin-btn-sm">
                  <i class="bi bi-plus-lg"></i> Tambah Paket Pertama
                </a>
              </td>
            </tr>
          <?php else: ?>
            <?php foreach ($types as $t): 
              $feeIdr = (float)($t['annual_fee_idr'] ?? 0);
              $feeUsd = (float)($t['annual_fee_usd'] ?? 0);
              $status = $t['status'] ?? 'active';
              $isActive = ($status === 'active');
              
              // Count benefits
              $bRaw = $t['benefits_id'] ?: $t['benefits_en'] ?: '';
              $bList = array_values(array_filter(array_map('trim', preg_split('/[\n,]+/', $bRaw))));
              $bCount = count($bList);
              $tierMemberCount = $memberCounts[$t['id']] ?? 0;
            ?>
              <tr class="membership-row" 
                  data-name="<?= strtolower(e($t['name_en'] . ' ' . $t['name_id'] . ' ' . ($t['slug'] ?? ''))) ?>" 
                  data-status="<?= e($status) ?>"
                  data-fee="<?= $feeIdr > 0 ? 'paid' : 'free' ?>"
                  data-benefits="<?= strtolower(e($bRaw)) ?>"
                  data-desc="<?= strtolower(e($t['description_id'] . ' ' . $t['description_en'])) ?>"
                  style="border-bottom:1px solid #E2E8F0;">
                
                <!-- 1. Tier Name & Slug -->
                <td style="padding:14px 16px;">
                  <div style="display:flex; align-items:center; gap:10px;">
                    <div style="width:36px; height:36px; border-radius:8px; background:<?= $isActive ? '#EAF3FF' : '#F1F5F9' ?>; color:<?= $isActive ? '#0B57D0' : '#64748B' ?>; display:flex; align-items:center; justify-content:center; font-size:16px; flex-shrink:0;">
                      <i class="bi bi-person-badge-fill"></i>
                    </div>
                    <div>
                      <strong style="color:var(--admin-navy, #0B3A82); font-size:13.5px; display:block;">
                        <?= e($t['name_en']) ?>
                      </strong>
                      <span style="font-size:12px; color:#64748B;">
                        <?= e($t['name_id']) ?>
                      </span>
                      <div style="margin-top:2px;">
                        <span style="font-family:monospace; font-size:10px; background:#F1F5F9; color:#475569; padding:2px 6px; border-radius:4px;">
                          #<?= e($t['slug'] ?? 'tier-' . $t['id']) ?>
                        </span>
                      </div>
                    </div>
                  </div>
                </td>

                <!-- 2. Annual Fee -->
                <td style="padding:14px 16px;">
                  <?php if ($feeIdr > 0): ?>
                    <div style="font-weight:800; color:#0B57D0; font-size:14px;">
                      Rp <?= number_format($feeIdr, 0, ',', '.') ?>
                      <span style="font-size:11px; font-weight:normal; color:#64748B;">/ th</span>
                    </div>
                    <?php if ($feeUsd > 0): ?>
                      <span style="font-size:11px; font-weight:600; color:#0284C7; background:#F0F9FF; padding:2px 6px; border-radius:4px; display:inline-block; margin-top:2px;">
                        $<?= number_format($feeUsd, 0) ?> USD
                      </span>
                    <?php endif; ?>
                  <?php else: ?>
                    <span style="display:inline-block; padding:3px 8px; border-radius:6px; background:#ECFDF5; color:#15803D; font-weight:700; font-size:12px;">
                      Gratis / By Invitation
                    </span>
                  <?php endif; ?>
                </td>

                <!-- 3. Target Description -->
                <td style="padding:14px 16px; font-size:12.5px; color:#475569; max-width:280px; line-height:1.4;">
                  <div><?= e($t['description_id'] ?: $t['description_en']) ?></div>
                  <?php if ($t['description_en'] && $t['description_id'] && $t['description_en'] !== $t['description_id']): ?>
                    <div style="font-size:11px; color:#94A3B8; margin-top:3px; font-style:italic;">
                      🇬🇧 <?= e(mb_strimwidth($t['description_en'], 0, 80, '...')) ?>
                    </div>
                  <?php endif; ?>
                </td>

                <!-- 4. Benefits Count Pill -->
                <td style="padding:14px 16px;">
                  <?php if ($bCount > 0): ?>
                    <button type="button" 
                            onclick="showTierDetailModal(<?= htmlspecialchars(json_encode($t), ENT_QUOTES, 'UTF-8') ?>)"
                            class="badge" 
                            style="background:#EAF3FF; color:#0B57D0; border:1px solid #BFDBFE; font-size:11.5px; padding:4px 8px; cursor:pointer; display:inline-flex; align-items:center; gap:4px; font-weight:600;">
                      <i class="bi bi-card-checklist"></i> <?= $bCount ?> Manfaat
                    </button>
                  <?php else: ?>
                    <span style="font-size:11.5px; color:#94A3B8; font-style:italic;">Belum ada list</span>
                  <?php endif; ?>
                </td>

                <!-- 5. Status Badge -->
                <td style="padding:14px 16px;">
                  <span class="badge" style="background:<?= $isActive ? '#DCFCE7; color:#15803D' : '#FEE2E2; color:#B91C1C' ?>; font-size:11px; font-weight:700; padding:4px 8px; border-radius:6px;">
                    <?= $isActive ? 'Active' : 'Inactive' ?>
                  </span>
                </td>

                <!-- 6. Action Buttons -->
                <td style="padding:14px 16px; text-align:center;">
                  <div style="display:flex; justify-content:center; align-items:center; gap:6px;">
                    <!-- Detail Modal Button -->
                    <button type="button" 
                            onclick="showTierDetailModal(<?= htmlspecialchars(json_encode($t), ENT_QUOTES, 'UTF-8') ?>)"
                            class="admin-btn admin-btn-secondary admin-btn-sm" 
                            title="Detail Paket"
                            style="padding:5px 9px; font-size:11.5px;">
                      <i class="bi bi-info-circle"></i>
                    </button>

                    <!-- Edit Button -->
                    <a href="<?= BASE_URL ?>admin/memberships?edit=<?= $t['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm" 
                       title="Edit Paket"
                       style="padding:5px 9px; font-size:11.5px;">
                      <i class="bi bi-pencil"></i> Edit
                    </a>

                    <!-- Delete Button -->
                    <form action="<?= BASE_URL ?>admin/memberships" method=POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus paket \'<?= addslashes(e($t['name_en'])) ?>\'?');" style="display:inline; margin:0;">
                      <?= csrf_field() ?>
                      <input type="hidden" name="action" value="delete">
                      <input type="hidden" name="id" value="<?= $t['id'] ?>">
                      <button type="submit" 
                              class="admin-btn admin-btn-danger admin-btn-sm" 
                              title="Hapus Paket"
                              style="padding:5px 9px; font-size:11.5px;">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  </div>
                </td>
              </tr>
            <?php endforeach; ?>
          <?php endif; ?>
        </tbody>
      </table>
    </div>
  </div>

  <!-- 3B. View 2: Tier Cards Grid View (Pricing Cards Preview) -->
  <div id="gridViewContainer" class="membership-cards-grid" style="display:none;">
    <?php foreach ($types as $t): 
      $feeIdr = (float)($t['annual_fee_idr'] ?? 0);
      $feeUsd = (float)($t['annual_fee_usd'] ?? 0);
      $status = $t['status'] ?? 'active';
      $isActive = ($status === 'active');
      $bRaw = $t['benefits_id'] ?: $t['benefits_en'] ?: '';
      $bList = array_values(array_filter(array_map('trim', preg_split('/[\n,]+/', $bRaw))));
    ?>
      <div class="admin-card membership-grid-card" 
           data-name="<?= strtolower(e($t['name_en'] . ' ' . $t['name_id'] . ' ' . ($t['slug'] ?? ''))) ?>" 
           data-status="<?= e($status) ?>"
           data-fee="<?= $feeIdr > 0 ? 'paid' : 'free' ?>"
           data-benefits="<?= strtolower(e($bRaw)) ?>"
           data-desc="<?= strtolower(e($t['description_id'] . ' ' . $t['description_en'])) ?>"
           style="padding:24px; border-top:4px solid <?= $isActive ? '#0B57D0' : '#94A3B8' ?>; display:flex; flex-direction:column; justify-content:space-between;">
        
        <div>
          <div style="display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:12px;">
            <span class="badge" style="background:<?= $isActive ? '#DCFCE7; color:#15803D' : '#FEE2E2; color:#B91C1C' ?>; font-size:11px;">
              <?= ucfirst($status) ?>
            </span>
            <div style="width:36px; height:36px; border-radius:8px; background:<?= $isActive ? '#EAF3FF' : '#F1F5F9' ?>; color:<?= $isActive ? '#0B57D0' : '#64748B' ?>; display:flex; align-items:center; justify-content:center; font-size:18px;">
              <i class="bi bi-person-badge-fill"></i>
            </div>
          </div>

          <h3 style="font-size:17px; font-weight:800; color:#0B3A82; margin:0 0 2px 0;">
            <?= e($t['name_en']) ?>
          </h3>
          <div style="font-size:12.5px; color:#64748B; font-weight:600; margin-bottom:14px;">
            <?= e($t['name_id']) ?>
          </div>

          <div style="padding:12px 14px; background:#F8FAFC; border-radius:8px; margin-bottom:14px; border:1px solid #E2E8F0;">
            <div style="font-size:10.5px; color:#64748B; font-weight:600; text-transform:uppercase;">Iuran Tahunan</div>
            <div style="display:flex; align-items:baseline; gap:6px;">
              <span style="font-size:20px; font-weight:800; color:#0B3A82;">
                <?= $feeIdr > 0 ? 'Rp ' . number_format($feeIdr, 0, ',', '.') : 'Gratis' ?>
              </span>
              <?php if ($feeIdr > 0): ?>
                <span style="font-size:11.5px; color:#64748B;">/ tahun</span>
              <?php endif; ?>
            </div>
            <?php if ($feeUsd > 0): ?>
              <div style="font-size:11.5px; font-weight:600; color:#0284C7; margin-top:2px;">
                $<?= number_format($feeUsd, 0) ?> USD
              </div>
            <?php endif; ?>
          </div>

          <p style="font-size:12px; color:#475569; line-height:1.5; margin-bottom:14px;">
            <?= e($t['description_id'] ?: $t['description_en']) ?>
          </p>

          <div style="border-top:1px dashed #CBD5E1; padding-top:12px; margin-bottom:16px;">
            <div style="font-size:11px; font-weight:700; color:#0B3A82; text-transform:uppercase; margin-bottom:8px;">
              Manfaat Utama (<?= count($bList) ?>):
            </div>
            <ul style="margin:0; padding:0; list-style:none; font-size:11.5px; color:#334155; display:flex; flex-direction:column; gap:5px;">
              <?php if (empty($bList)): ?>
                <li style="color:#94A3B8; font-style:italic;">Belum ada daftar manfaat.</li>
              <?php else: ?>
                <?php foreach (array_slice($bList, 0, 4) as $benefit): ?>
                  <li style="display:flex; align-items:flex-start; gap:6px;">
                    <i class="bi bi-check-circle-fill" style="color:#10B981; font-size:13px; flex-shrink:0;"></i>
                    <span><?= e($benefit) ?></span>
                  </li>
                <?php endforeach; ?>
                <?php if (count($bList) > 4): ?>
                  <li style="color:#64748B; font-size:10.5px; padding-left:18px;">
                    + <?= count($bList) - 4 ?> manfaat lainnya...
                  </li>
                <?php endif; ?>
              <?php endif; ?>
            </ul>
          </div>
        </div>

        <div style="display:flex; gap:8px; border-top:1px solid #E2E8F0; padding-top:14px; margin-top:10px;">
          <button type="button" 
                  onclick="showTierDetailModal(<?= htmlspecialchars(json_encode($t), ENT_QUOTES, 'UTF-8') ?>)"
                  class="admin-btn admin-btn-secondary admin-btn-sm" 
                  style="flex:1; justify-content:center;">
            <i class="bi bi-info-circle"></i> Detail
          </button>
          <a href="<?= BASE_URL ?>admin/memberships?edit=<?= $t['id'] ?>" class="admin-btn admin-btn-primary admin-btn-sm" 
             style="flex:1; justify-content:center;">
            <i class="bi bi-pencil"></i> Edit
          </a>
        </div>
      </div>
    <?php endforeach; ?>
  </div>

  <!-- Detail Information Modal -->
  <div id="tierDetailModal" style="display:none; position:fixed; inset:0; background:rgba(11, 43, 90, 0.6); backdrop-filter:blur(4px); z-index:9999; align-items:center; justify-content:center; padding:16px;">
    <div class="admin-card" style="max-width:580px; width:100%; max-height:90vh; overflow-y:auto; padding:28px; position:relative; animation:modalPop 0.2s ease-out;">
      <button type="button" onclick="closeTierDetailModal()" style="position:absolute; right:18px; top:18px; border:none; background:#F1F5F9; width:32px; height:32px; border-radius:50%; font-size:16px; cursor:pointer; color:#64748B; display:flex; align-items:center; justify-content:center;">
        <i class="bi bi-x-lg"></i>
      </button>

      <div style="display:flex; align-items:center; gap:12px; margin-bottom:16px;">
        <div style="width:44px; height:44px; border-radius:10px; background:#EAF3FF; color:#0B57D0; display:flex; align-items:center; justify-content:center; font-size:22px;">
          <i class="bi bi-person-badge-fill"></i>
        </div>
        <div>
          <h2 id="modalTierTitleEn" style="font-size:18px; font-weight:800; color:#0B3A82; margin:0;">
            -
          </h2>
          <div id="modalTierTitleId" style="font-size:13px; color:#64748B; font-weight:600;">
            -
          </div>
        </div>
      </div>

      <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px; background:#F8FAFC; padding:14px; border-radius:8px; border:1px solid #E2E8F0; margin-bottom:18px;">
        <div>
          <div style="font-size:11px; color:#64748B; font-weight:600; text-transform:uppercase;">Iuran Tahunan (IDR)</div>
          <div id="modalTierFeeIdr" style="font-size:16px; font-weight:800; color:#0B57D0; margin-top:2px;">
            Rp 0
          </div>
        </div>
        <div>
          <div style="font-size:11px; color:#64748B; font-weight:600; text-transform:uppercase;">Iuran Internasional (USD)</div>
          <div id="modalTierFeeUsd" style="font-size:16px; font-weight:800; color:#0284C7; margin-top:2px;">
            $0 USD
          </div>
        </div>
      </div>

      <div style="margin-bottom:16px;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; margin-bottom:4px;">Deskripsi Singkat (Bahasa Indonesia) 🇮🇩</div>
        <div id="modalTierDescId" style="font-size:13px; color:#334155; line-height:1.5; background:#FFF; border:1px solid #E2E8F0; padding:10px 12px; border-radius:6px;">
          -
        </div>
      </div>

      <div style="margin-bottom:16px;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; margin-bottom:4px;">Deskripsi Singkat (English) 🇬🇧</div>
        <div id="modalTierDescEn" style="font-size:13px; color:#334155; line-height:1.5; background:#FFF; border:1px solid #E2E8F0; padding:10px 12px; border-radius:6px;">
          -
        </div>
      </div>

      <div style="margin-bottom:20px;">
        <div style="font-size:11px; font-weight:700; color:#64748B; text-transform:uppercase; margin-bottom:6px;">Daftar Manfaat & Benefit Resmi:</div>
        <ul id="modalTierBenefitsList" style="margin:0; padding:0; list-style:none; display:flex; flex-direction:column; gap:8px; font-size:12.5px; color:#1E293B;">
          <!-- Populated by JS -->
        </ul>
      </div>

      <div style="display:flex; justify-content:flex-end; gap:10px; border-top:1px solid #E2E8F0; padding-top:16px;">
        <button type="button" onclick="closeTierDetailModal()" class="admin-btn admin-btn-secondary">
          Tutup
        </button>
        <a id="modalTierEditLink" href="#" class="admin-btn admin-btn-primary">
          <i class="bi bi-pencil"></i> Edit Paket Ini
        </a>
      </div>
    </div>
  </div>

  <script>
  // Switching between Table and Grid Card View
  function switchView(mode) {
    const tableContainer = document.getElementById('tableViewContainer');
    const gridContainer = document.getElementById('gridViewContainer');
    const btnTable = document.getElementById('btnViewTable');
    const btnGrid = document.getElementById('btnViewGrid');

    if (mode === 'grid') {
      tableContainer.style.display = 'none';
      gridContainer.style.display = 'grid';
      btnTable.classList.remove('active');
      btnGrid.classList.add('active');
    } else {
      tableContainer.style.display = 'block';
      gridContainer.style.display = 'none';
      btnTable.classList.add('active');
      btnGrid.classList.remove('active');
    }
  }

  // Real-time Filtering for Table and Grid Cards
  function filterMemberships() {
    const query = document.getElementById('membershipSearchInput').value.toLowerCase().trim();
    const statusFilter = document.getElementById('membershipStatusSelect').value;
    const feeFilter = document.getElementById('membershipFeeSelect').value;

    // Filter Table Rows
    const rows = document.querySelectorAll('.membership-row');
    rows.forEach(row => {
      const name = row.dataset.name || '';
      const status = row.dataset.status || '';
      const fee = row.dataset.fee || '';
      const desc = row.dataset.desc || '';
      const benefits = row.dataset.benefits || '';

      const matchesQuery = !query || name.includes(query) || desc.includes(query) || benefits.includes(query);
      const matchesStatus = !statusFilter || status === statusFilter;
      const matchesFee = !feeFilter || fee === feeFilter;

      row.style.display = (matchesQuery && matchesStatus && matchesFee) ? '' : 'none';
    });

    // Filter Grid Cards
    const cards = document.querySelectorAll('.membership-grid-card');
    cards.forEach(card => {
      const name = card.dataset.name || '';
      const status = card.dataset.status || '';
      const fee = card.dataset.fee || '';
      const desc = card.dataset.desc || '';
      const benefits = card.dataset.benefits || '';

      const matchesQuery = !query || name.includes(query) || desc.includes(query) || benefits.includes(query);
      const matchesStatus = !statusFilter || status === statusFilter;
      const matchesFee = !feeFilter || fee === feeFilter;

      card.style.display = (matchesQuery && matchesStatus && matchesFee) ? 'flex' : 'none';
    });
  }

  // Show Details in Interactive Modal
  function showTierDetailModal(tier) {
    document.getElementById('modalTierTitleEn').innerText = tier.name_en || '-';
    document.getElementById('modalTierTitleId').innerText = tier.name_id || '-';
    
    const feeIdr = parseFloat(tier.annual_fee_idr) || 0;
    const feeUsd = parseFloat(tier.annual_fee_usd) || 0;
    
    document.getElementById('modalTierFeeIdr').innerText = feeIdr > 0 ? ('Rp ' + new Intl.NumberFormat('id-ID').format(feeIdr) + ' / tahun') : 'Gratis / By Invitation';
    document.getElementById('modalTierFeeUsd').innerText = feeUsd > 0 ? ('$' + feeUsd + ' USD') : '$0 USD';
    
    document.getElementById('modalTierDescId').innerText = tier.description_id || 'Tidak ada deskripsi Bahasa Indonesia.';
    document.getElementById('modalTierDescEn').innerText = tier.description_en || 'No English description provided.';
    
    document.getElementById('modalTierEditLink').href = '<?= BASE_URL ?>admin/memberships.php?edit=' + tier.id;

    // Populate Benefits
    const bList = document.getElementById('modalTierBenefitsList');
    bList.innerHTML = '';
    const raw = tier.benefits_id || tier.benefits_en || '';
    const items = raw.split(/[\n,]+/).map(s => s.trim()).filter(Boolean);

    if (items.length === 0) {
      bList.innerHTML = '<li style="color:#94A3B8; font-style:italic;">Belum ada rincian manfaat yang dimasukkan.</li>';
    } else {
      items.forEach(item => {
        const li = document.createElement('li');
        li.style.display = 'flex';
        li.style.alignItems = 'flex-start';
        li.style.gap = '8px';
        li.innerHTML = '<i class="bi bi-check-circle-fill" style="color:#10B981; font-size:15px; flex-shrink:0;"></i> <span>' + item + '</span>';
        bList.appendChild(li);
      });
    }

    const modal = document.getElementById('tierDetailModal');
    modal.style.display = 'flex';
  }

  function closeTierDetailModal() {
    document.getElementById('tierDetailModal').style.display = 'none';
  }

  // Close modal when clicking outside
  window.addEventListener('click', function(e) {
    const modal = document.getElementById('tierDetailModal');
    if (e.target === modal) {
      closeTierDetailModal();
    }
  });
  </script>
<?php endif; ?>

<?php require_once __DIR__ . '/admin_footer.php'; ?>

