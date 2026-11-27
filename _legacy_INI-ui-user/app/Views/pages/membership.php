<?php
/**
 * View: Membership Information & Categories
 * Variables available:
 * @var string $pageTitle
 * @var array $activeMembershipTypes
 */
?>

<!-- Page Hero -->
<section class="page-hero">
  <div class="container hero-grid" style="grid-template-columns: 1.2fr 0.8fr;">
    <div>
      <span class="hero-badge"><?= e(__('tagline_badge')) ?></span>
      <h1 class="page-hero-title">Membership</h1>
      <p class="page-hero-subtitle" style="font-size:16px; margin-bottom:18px;">
        Be Part of a Growing Community Advancing Brain Health for Indonesia and the World.
      </p>
      <p style="font-size:13px; color:rgba(255,255,255,0.85); max-width:560px; margin-bottom:24px;">
        Join the Indonesia Neuroscience Institute (INI) and connect with clinicians, researchers, educators, and students who are passionate about advancing neuroscience for a healthier, brighter tomorrow.
      </p>
      <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>register.php" class="btn btn-primary" style="background:#1565C0; font-weight:700;">Become a Member &rarr;</a>
        <a href="<?= BASE_URL ?>login.php" class="btn btn-outline-white">Member Login</a>
      </div>
    </div>
    <div class="hero-visual">
      <div class="hero-tagline-indonesia"><?= e(__('hero_indonesia_tagline')) ?></div>
      <div class="brain-map-wrapper" style="max-width:340px;">
        <img src="<?= BASE_URL ?>assets/images/brain-hero.svg" alt="Brain Map">
      </div>
    </div>
  </div>
</section>

<!-- Why Join INI: 6 Pillars -->
<section class="section">
  <div class="container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; margin-bottom:28px; flex-wrap:wrap; gap:12px;">
      <div>
        <span class="section-pretitle">WHY JOIN INI</span>
        <h2 class="section-title">Be Part of Something Bigger</h2>
        <p class="section-desc">Together, we advance neuroscience through collaboration, knowledge sharing, and real-world impact.</p>
      </div>
      <a href="<?= BASE_URL ?>register.php" class="btn btn-secondary btn-sm" style="font-weight:700;">Join INI Today &rarr;</a>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap:16px;">
      <div class="card" style="padding:18px 14px; text-align:center;">
        <div class="focus-icon" style="margin:0 auto 10px; width:44px; height:44px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle></svg></div>
        <h4 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Connect</h4>
        <p style="font-size:11px; color:#64748B;">Join a diverse network of professionals across Indonesia.</p>
      </div>
      <div class="card" style="padding:18px 14px; text-align:center;">
        <div class="focus-icon" style="margin:0 auto 10px; width:44px; height:44px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><line x1="12" y1="16" x2="12" y2="12"></line><line x1="12" y1="8" x2="12.01" y2="8"></line></svg></div>
        <h4 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Learn</h4>
        <p style="font-size:11px; color:#64748B;">Access scientific events, workshops, and learning resources.</p>
      </div>
      <div class="card" style="padding:18px 14px; text-align:center;">
        <div class="focus-icon" style="margin:0 auto 10px; width:44px; height:44px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="20" x2="18" y2="10"></line><line x1="12" y1="20" x2="12" y2="4"></line><line x1="6" y1="20" x2="6" y2="14"></line></svg></div>
        <h4 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Grow</h4>
        <p style="font-size:11px; color:#64748B;">Gain research mentorship and career opportunities.</p>
      </div>
      <div class="card" style="padding:18px 14px; text-align:center;">
        <div class="focus-icon" style="margin:0 auto 10px; width:44px; height:44px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"></circle><path d="M12 2a15.3 15.3 0 0 1 4 10 15.3 15.3 0 0 1-4 10 15.3 15.3 0 0 1-4-10 15.3 15.3 0 0 1 4-10z"></path></svg></div>
        <h4 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Make an Impact</h4>
        <p style="font-size:11px; color:#64748B;">Contribute to initiatives improving community brain health.</p>
      </div>
      <div class="card" style="padding:18px 14px; text-align:center;">
        <div class="focus-icon" style="margin:0 auto 10px; width:44px; height:44px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"></polygon></svg></div>
        <h4 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Be Recognized</h4>
        <p style="font-size:11px; color:#64748B;">Build your professional profile in a respected community.</p>
      </div>
      <div class="card" style="padding:18px 14px; text-align:center;">
        <div class="focus-icon" style="margin:0 auto 10px; width:44px; height:44px;"><svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"></path></svg></div>
        <h4 style="font-size:13.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Healthier Tomorrow</h4>
        <p style="font-size:11px; color:#64748B;">Together creating solutions for current & future generations.</p>
      </div>
    </div>
  </div>
</section>

<!-- Membership Categories -->
<section class="section section-bg-light" id="categories">
  <div class="container">
    <div style="margin-bottom:28px;">
      <span class="section-pretitle">MEMBERSHIP CATEGORIES</span>
      <h2 class="section-title">Choose the Membership Category That Fits You</h2>
      <p class="section-desc">We welcome individuals from all medical and scientific backgrounds who share our vision for better brain health.</p>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap:16px;">
      <?php foreach ($activeMembershipTypes as $mType): 
        $tName = (($current_lang ?? 'en') === 'id' && !empty($mType['name_id'])) ? $mType['name_id'] : $mType['name_en'];
        $tDesc = (($current_lang ?? 'en') === 'id' && !empty($mType['description_id'])) ? $mType['description_id'] : ($mType['description_en'] ?? '');
        $regSlug = $mType['slug'] ?? 'professional';
      ?>
      <div class="card" style="padding:22px 18px; display:flex; flex-direction:column; justify-content:space-between;">
        <div>
          <h4 style="font-size:14px; font-weight:800; color:var(--navy); margin-bottom:8px;"><?= e($tName) ?></h4>
          <p style="font-size:12px; color:#475569; line-height:1.5; margin-bottom:14px;"><?= e($tDesc) ?></p>
        </div>
        <a href="<?= BASE_URL ?>register.php?type=<?= urlencode($regSlug) ?>" style="font-size:12px; font-weight:700; color:var(--blue);">Daftar Kategori Ini &rarr;</a>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- Membership Fees & 5-Step Process (Side-by-side) -->
<section class="section" id="fees">
  <div class="container split-layout-responsive">
    <!-- Left: Fee Table -->
    <div>
      <span class="section-pretitle">MEMBERSHIP FEES</span>
      <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:6px;">Affordable Membership for a Greater Impact</h3>
      <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:16px;">Your annual membership helps support INI programs, events, and community initiatives.</p>

      <div class="table-responsive">
        <table style="width:100%; border-collapse:collapse; background:#fff; border:1px solid var(--border-color); border-radius:8px; overflow:hidden; font-size:13px;">
          <thead>
            <tr style="background:#0B3A82; color:#fff; text-align:left;">
              <th style="padding:10px 14px;">Membership Category</th>
              <th style="padding:10px 14px;">Annual Fee (IDR)</th>
              <th style="padding:10px 14px;">Annual Fee (USD)*</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($activeMembershipTypes as $mType): 
              $tName = (($current_lang ?? 'en') === 'id' && !empty($mType['name_id'])) ? $mType['name_id'] : $mType['name_en'];
              $feeIdr = (float)($mType['annual_fee_idr'] ?? 0);
              $feeUsd = (float)($mType['annual_fee_usd'] ?? 0);
              $feeIdrText = $feeIdr > 0 ? 'Rp ' . number_format($feeIdr, 0, ',', '.') : 'Gratis / By Invitation';
              $feeUsdText = $feeUsd > 0 ? '$ ' . number_format($feeUsd, 0) : 'Free';
            ?>
            <tr style="border-bottom:1px solid #E2E8F0;">
              <td style="padding:10px 14px; font-weight:600;"><?= e($tName) ?></td>
              <td style="padding:10px 14px; color:var(--navy); font-weight:700;"><?= $feeIdrText ?></td>
              <td style="padding:10px 14px; color:#64748B;"><?= $feeUsdText ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
      <p style="font-size:10.5px; color:#94A3B8; margin-top:8px;">* USD amounts are approximate and may vary based on exchange rates.</p>
    </div>

    <!-- Right: 5-Step Process -->
    <div id="how-to-join">
      <span class="section-pretitle">HOW TO BECOME A MEMBER</span>
      <h3 style="font-size:20px; font-weight:800; color:var(--navy); margin-bottom:6px;">A Simple 5-Step Process</h3>
      <p style="font-size:12.5px; color:var(--text-muted); margin-bottom:16px;">Join INI in just a few steps and start your journey with our community.</p>

      <div class="table-responsive">
        <div style="min-width:520px; display:grid; grid-template-columns: repeat(5, 1fr); gap:10px; text-align:center;">
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:12px 8px;">
            <div style="width:28px; height:28px; border-radius:50%; background:var(--blue); color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 8px; font-weight:800; font-size:12px;">1</div>
            <h5 style="font-size:11.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Create Account</h5>
            <p style="font-size:9.5px; color:#64748B;">Sign up on the INI membership portal.</p>
          </div>
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:12px 8px;">
            <div style="width:28px; height:28px; border-radius:50%; background:var(--blue); color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 8px; font-weight:800; font-size:12px;">2</div>
            <h5 style="font-size:11.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Complete Profile</h5>
            <p style="font-size:9.5px; color:#64748B;">Fill details & upload documents.</p>
          </div>
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:12px 8px;">
            <div style="width:28px; height:28px; border-radius:50%; background:var(--blue); color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 8px; font-weight:800; font-size:12px;">3</div>
            <h5 style="font-size:11.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Make Payment</h5>
            <p style="font-size:9.5px; color:#64748B;">Pay membership fee securely.</p>
          </div>
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:12px 8px;">
            <div style="width:28px; height:28px; border-radius:50%; background:var(--blue); color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 8px; font-weight:800; font-size:12px;">4</div>
            <h5 style="font-size:11.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Review</h5>
            <p style="font-size:9.5px; color:#64748B;">Admin reviews (1–3 working days).</p>
          </div>
          <div style="background:#fff; border:1px solid var(--border-color); border-radius:8px; padding:12px 8px;">
            <div style="width:28px; height:28px; border-radius:50%; background:var(--blue); color:#fff; display:flex; align-items:center; justify-content:center; margin:0 auto 8px; font-weight:800; font-size:12px;">5</div>
            <h5 style="font-size:11.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Welcome to INI!</h5>
            <p style="font-size:9.5px; color:#64748B;">Access member card & portal.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Member Benefits -->
<section class="section section-bg-light">
  <div class="container">
    <div style="margin-bottom:28px;">
      <span class="section-pretitle">MEMBER BENEFITS</span>
      <h2 class="section-title">More Opportunities, Greater Impact</h2>
      <p class="section-desc">As an INI member, you will enjoy access to scientific networks, discounted registration, and resources.</p>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap:16px; margin-bottom:40px;">
      <div class="card" style="padding:16px;">
        <h5 style="font-size:12.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Discounted Access</h5>
        <p style="font-size:11px; color:#64748B;">To scientific events, workshops, and conferences.</p>
      </div>
      <div class="card" style="padding:16px;">
        <h5 style="font-size:12.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Exclusive Resources</h5>
        <p style="font-size:11px; color:#64748B;">Including journals, recordings, and guidelines.</p>
      </div>
      <div class="card" style="padding:16px;">
        <h5 style="font-size:12.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Networking</h5>
        <p style="font-size:11px; color:#64748B;">With experts, peers, and multidisciplinary teams.</p>
      </div>
      <div class="card" style="padding:16px;">
        <h5 style="font-size:12.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Research Support</h5>
        <p style="font-size:11px; color:#64748B;">Opportunities for collaboration and grant funding.</p>
      </div>
      <div class="card" style="padding:16px;">
        <h5 style="font-size:12.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Development</h5>
        <p style="font-size:11px; color:#64748B;">CME accredited seminars, mentorship, and career.</p>
      </div>
      <div class="card" style="padding:16px;">
        <h5 style="font-size:12.5px; font-weight:800; color:var(--navy); margin-bottom:4px;">Special Rates</h5>
        <p style="font-size:11px; color:#64748B;">For selected international partner events.</p>
      </div>
    </div>

    <!-- CTA Box -->
    <div style="background:linear-gradient(90deg, #092e66 0%, #1565C0 100%); border-radius:10px; color:#fff; padding:28px 32px; display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:16px;">
      <div>
        <h3 style="font-size:20px; font-weight:800; margin-bottom:4px;">Ready to Make a Difference?</h3>
        <p style="font-size:13px; opacity:0.9;">Become a member today and help advance neuroscience for a healthier Indonesia.</p>
      </div>
      <div style="display:flex; gap:12px; flex-wrap:wrap;">
        <a href="<?= BASE_URL ?>register.php" class="btn btn-primary" style="background:#fff; color:var(--navy); font-weight:700;">Become a Member &rarr;</a>
        <a href="<?= BASE_URL ?>login.php" class="btn btn-outline-white">Member Login</a>
      </div>
    </div>
  </div>
</section>

