<?php
$content = file_get_contents('app/Views/admin/dashboard/index.php');

// 1. Stats Grid
$content = preg_replace(
    '/<div class="row g-3 mb-4">\s*<!-- Stat 1 -->.*?<\/div>\s*<\/div>\s*<!-- Charts & Preview Row -->/s',
    '<div class="dashboard-stats-grid mb-4">
            <!-- Stat 1 -->
            <div class="ini-card stat-card">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Members</div>
                    <div class="stat-value">2,847</div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i>12%</span>
                        <span class="stat-comparison">vs last month</span>
                    </div>
                </div>
            </div>
            
            <!-- Stat 2 -->
            <div class="ini-card stat-card">
                <div class="stat-icon">
                    <i class="bi bi-person-check-fill"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Active Members</div>
                    <div class="stat-value">2,341</div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i>8%</span>
                        <span class="stat-comparison">vs last month</span>
                    </div>
                </div>
            </div>
            
            <!-- Stat 3 -->
            <div class="ini-card stat-card">
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Published Pages</div>
                    <div class="stat-value">56</div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i>3%</span>
                        <span class="stat-comparison">vs last month</span>
                    </div>
                </div>
            </div>
            
            <!-- Stat 4 -->
            <div class="ini-card stat-card">
                <div class="stat-icon" style="background-color: #fef3c7; color: #b45309;">
                    <i class="bi bi-calendar-event-fill"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Upcoming Events</div>
                    <div class="stat-value">8</div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i>60%</span>
                        <span class="stat-comparison">vs last month</span>
                    </div>
                </div>
            </div>
            
            <!-- Stat 5 -->
            <div class="ini-card stat-card">
                <div class="stat-icon" style="background-color: #e0e7ff; color: #4338ca;">
                    <i class="bi bi-newspaper"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">News Posts</div>
                    <div class="stat-value">24</div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i>33%</span>
                        <span class="stat-comparison">vs last month</span>
                    </div>
                </div>
            </div>
            
            <!-- Stat 6 -->
            <div class="ini-card stat-card">
                <div class="stat-icon" style="background-color: #dcfce7; color: #15803d;">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Revenue</div>
                    <div class="stat-value" style="font-size: 1.25rem;">IDR 185,750,000</div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i>18%</span>
                        <span class="stat-comparison">vs last month</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Preview Row -->', $content);

// 2. Charts Row Start
$content = preg_replace(
    '/<div class="row g-3 mb-4">\s*<!-- Member Growth -->\s*<div class="col-12 col-lg-4">\s*<div class="ini-card">/s',
    '<div class="dashboard-charts-grid mb-4">
            <!-- Member Growth -->
            <div class="ini-card">',
    $content
);

// 3. Charts Row Middle 1
$content = preg_replace(
    '/<\/canvas>\s*<\/div>\s*<\/div>\s*<\/div>\s*<!-- Content Activity -->\s*<div class="col-12 col-lg-4">\s*<div class="ini-card">/s',
    '</canvas>
                    </div>
                </div>
            <!-- Content Activity -->
            <div class="ini-card">',
    $content
);

// 4. Charts Row Middle 2
$content = preg_replace(
    '/<\/canvas>\s*<\/div>\s*<\/div>\s*<\/div>\s*<!-- Website Preview -->\s*<div class="col-12 col-lg-4">\s*<div class="ini-card">/s',
    '</canvas>
                    </div>
                </div>
            <!-- Website Preview -->
            <div class="ini-card">',
    $content
);

// 5. Charts Row End
$content = preg_replace(
    '/<\/div>\s*<\/div>\s*<\/div>\s*<\/div>\s*<!-- Lower Dashboard Section -->/s',
    '</div>
                </div>
            </div>
        </div>

        <!-- Lower Dashboard Section -->',
    $content
);

// 6. Lower Dashboard Start
$content = preg_replace(
    '/<div class="row g-3 mb-4">\s*<!-- Recent Content Updates -->\s*<div class="col-12 col-xl-3 col-lg-6">\s*<div class="ini-card">/s',
    '<div class="dashboard-lower-grid mb-4">
            <!-- Recent Content Updates -->
            <div class="ini-card">',
    $content
);

// 7. Lower Dashboard Middles
$content = preg_replace(
    '/<\/div>\s*<\/div>\s*<!-- Pending Approvals -->\s*<div class="col-12 col-xl-3 col-lg-6">\s*<div class="ini-card">/s',
    '</div>
            <!-- Pending Approvals -->
            <div class="ini-card">',
    $content
);

$content = preg_replace(
    '/<\/div>\s*<\/div>\s*<!-- Upcoming Events -->\s*<div class="col-12 col-xl-3 col-lg-6">\s*<div class="ini-card">/s',
    '</div>
            <!-- Upcoming Events -->
            <div class="ini-card">',
    $content
);

$content = preg_replace(
    '/<\/div>\s*<\/div>\s*<!-- Latest Contact Messages -->\s*<div class="col-12 col-xl-3 col-lg-6">\s*<div class="ini-card">/s',
    '</div>
            <!-- Latest Contact Messages -->
            <div class="ini-card">',
    $content
);

// 8. Lower Dashboard End
$content = preg_replace(
    '/<\/div>\s*<\/div>\s*<\/div>\s*<\/div>\s*<!-- Bottom Section: Quick Actions & Status -->/s',
    '</div>
            </div>
        </div>

        <!-- Bottom Section: Quick Actions & Status -->',
    $content
);

// 9. Bottom Section Start
$content = preg_replace(
    '/<div class="row g-3">\s*<div class="col-12 col-lg-8">\s*<div class="ini-card">/s',
    '<div class="dashboard-bottom-grid">
            <div class="ini-card">',
    $content
);

// 10. Bottom Section Middle
$content = preg_replace(
    '/<\/div>\s*<\/div>\s*<div class="col-12 col-lg-4">\s*<div class="ini-card">/s',
    '</div>
            <div class="ini-card">',
    $content
);

// 11. Replace status widget flex to not have justify-content-between
$content = str_replace('<div class="status-widget justify-content-between">', '<div class="status-widget">', $content);

file_put_contents('app/Views/admin/dashboard/index.php', $content);
echo "Done";
