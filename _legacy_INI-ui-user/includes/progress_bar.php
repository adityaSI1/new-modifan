<?php
/**
 * INI 5-Step Registration & Activation Progress Bar Component
 * @param int $currentStep Current active step (1 to 5)
 */
function render_registration_steps(int $currentStep = 1): void {
    $steps = [
        1 => '1. Isi Data Diri',
        2 => '2. Pembayaran QRIS / Bank',
        3 => '3. Verifikasi Data',
        4 => '4. Persetujuan Admin',
        5 => '5. Kartu Digital Aktif',
    ];
?>
<section style="background:#fff; border-bottom:1px solid var(--border-color); padding:18px 0; box-shadow:0 2px 4px rgba(0,0,0,0.02);">
  <div class="container">
    <div class="table-responsive">
      <div style="min-width:640px; display:grid; grid-template-columns: repeat(5, 1fr); gap:12px; text-align:center; align-items:center;">
        <?php foreach ($steps as $stepNum => $stepTitle): 
            $isCompleted = ($stepNum < $currentStep);
            $isActive = ($stepNum === $currentStep);
            $isFuture = ($stepNum > $currentStep);
        ?>
          <div style="padding:8px 4px; <?= $isActive ? 'border-bottom:3px solid var(--blue);' : '' ?>">
            <div style="width:30px; height:30px; border-radius:50%; margin:0 auto 6px; font-weight:800; font-size:12px; display:flex; align-items:center; justify-content:center; transition:all 0.25s ease;
              <?= $isCompleted ? 'background:#10B981; color:#fff;' : ($isActive ? 'background:var(--blue); color:#fff; box-shadow:0 0 0 4px rgba(21,101,192,0.2);' : 'background:#CBD5E1; color:#334155;') ?>">
              <?= $isCompleted ? '✓' : $stepNum ?>
            </div>
            <span style="font-size:11.5px; font-weight:<?= $isActive ? '800' : ($isCompleted ? '700' : '500') ?>; color:<?= $isActive ? 'var(--navy)' : ($isCompleted ? '#065F46' : '#64748B') ?>; display:block; line-height:1.2;">
              <?= e($stepTitle) ?>
            </span>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
<?php
}
