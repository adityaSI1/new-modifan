<?php
/**
 * INI 5-Step Registration & Membership Application Progress Component
 * @param int $currentStep Current active step (1 to 5)
 */
function render_registration_steps(int $currentStep = 1): void {
    $steps = [
        1 => [
            'title_id' => '1. Buat Akun',
            'title_en' => '1. Create Account',
            'sub_id' => 'Data Akun & Kategori',
            'sub_en' => 'Account & Category',
            'icon' => 'bi-person-plus-fill'
        ],
        2 => [
            'title_id' => '2. Lengkapi Aplikasi',
            'title_en' => '2. Complete Application',
            'sub_id' => 'Profil & Dokumen STR/KTP',
            'sub_en' => 'Profile & Documents',
            'icon' => 'bi-file-earmark-person-fill'
        ],
        3 => [
            'title_id' => '3. Pembayaran Iuran',
            'title_en' => '3. Payment',
            'sub_id' => 'QRIS / Virtual Account',
            'sub_en' => 'QRIS / Bank Transfer',
            'icon' => 'bi-credit-card-2-front-fill'
        ],
        4 => [
            'title_id' => '4. Verifikasi & Approval',
            'title_en' => '4. Verification',
            'sub_id' => 'Review Sekretariat',
            'sub_en' => 'Admin Review',
            'icon' => 'bi-shield-check'
        ],
        5 => [
            'title_id' => '5. KTA Digital Aktif',
            'title_en' => '5. Active Membership',
            'sub_id' => 'Penerbitan KTA Resmi',
            'sub_en' => 'Digital Card Issued',
            'icon' => 'bi-award-fill'
        ],
    ];

    global $current_lang;
    $isId = ($current_lang ?? 'en') === 'id';
?>
<!-- Modern Registration Multi-Step Progress Tracker -->
<section class="reg-progress-tracker-bar" style="background:#FFFFFF; border-bottom:1px solid #E2E8F0; padding:22px 0 16px; box-shadow:0 4px 14px rgba(0,0,0,0.03); position:relative; z-index:10;">
  <div class="container">
    <div style="text-align:center; margin-bottom:14px;">
      <span style="font-size:10.5px; font-weight:800; letter-spacing:1px; text-transform:uppercase; color:#0B57D0; background:#EFF6FF; padding:3px 12px; border-radius:20px; border:1px solid #BFDBFE;">
        <?= $isId ? "PROSES PENDAFTARAN &bull; LANGKAH {$currentStep} DARI 5" : "REGISTRATION PROCESS &bull; STEP {$currentStep} OF 5" ?>
      </span>
    </div>

    <div class="table-responsive" style="overflow-x:auto; padding-bottom:6px;">
      <div style="min-width:760px; display:grid; grid-template-columns: repeat(5, 1fr); gap:12px; position:relative;">
        
        <?php foreach ($steps as $stepNum => $s): 
            $isCompleted = ($stepNum < $currentStep);
            $isActive = ($stepNum === $currentStep);
            $isFuture = ($stepNum > $currentStep);
            $title = $isId ? $s['title_id'] : $s['title_en'];
            $sub = $isId ? $s['sub_id'] : $s['sub_en'];
        ?>
          <div style="display:flex; flex-direction:column; align-items:center; text-align:center; position:relative;">
            
            <!-- Step Circle Badge with Icon -->
            <div style="width:44px; height:44px; border-radius:50%; margin-bottom:8px; font-weight:800; font-size:16px; display:flex; align-items:center; justify-content:center; transition:all 0.25s ease; position:relative; z-index:2;
              <?= $isCompleted ? 'background:#10B981; color:#FFFFFF; box-shadow:0 4px 10px rgba(16,185,129,0.35);' : ($isActive ? 'background:#0B57D0; color:#FFFFFF; box-shadow:0 0 0 4px rgba(11,87,208,0.2), 0 4px 12px rgba(11,87,208,0.35);' : 'background:#F1F5F9; color:#94A3B8; border:2px solid #CBD5E1;') ?>">
              <?php if ($isCompleted): ?>
                <i class="bi bi-check-lg" style="font-size:20px;"></i>
              <?php else: ?>
                <i class="bi <?= e($s['icon']) ?>"></i>
              <?php endif; ?>
            </div>

            <!-- Title & Description -->
            <span style="font-size:12.5px; font-weight:<?= $isActive ? '800' : ($isCompleted ? '700' : '600') ?>; color:<?= $isActive ? '#0B57D0' : ($isCompleted ? '#065F46' : '#64748B') ?>; display:block; line-height:1.25; margin-bottom:2px;">
              <?= e($title) ?>
            </span>
            <span style="font-size:10.5px; color:<?= $isActive ? '#475569' : '#94A3B8' ?>; display:block; line-height:1.2;">
              <?= e($sub) ?>
            </span>

            <?php if ($isActive): ?>
              <span style="margin-top:6px; display:inline-block; font-size:9.5px; font-weight:800; background:#0B57D0; color:#FFFFFF; padding:1px 8px; border-radius:4px; text-transform:uppercase;">
                <?= $isId ? 'Sedang Berjalan' : 'Current Step' ?>
              </span>
            <?php elseif ($isCompleted): ?>
              <span style="margin-top:6px; display:inline-block; font-size:9.5px; font-weight:700; background:#DCFCE7; color:#166534; padding:1px 8px; border-radius:4px; text-transform:uppercase;">
                <?= $isId ? 'Selesai' : 'Completed' ?>
              </span>
            <?php else: ?>
              <span style="margin-top:6px; display:inline-block; font-size:9.5px; font-weight:600; color:#94A3B8; padding:1px 8px; border-radius:4px; text-transform:uppercase;">
                <?= $isId ? 'Langkah Berikutnya' : 'Upcoming' ?>
              </span>
            <?php endif; ?>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php
}
