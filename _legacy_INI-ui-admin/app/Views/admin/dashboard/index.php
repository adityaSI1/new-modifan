<?php 
$stats = $stats ?? [
    'total_members' => ['value' => '0', 'growth' => '+0%'],
    'active_members' => ['value' => '0', 'growth' => '+0%'],
    'published_pages' => ['value' => '0', 'growth' => '+0%'],
    'upcoming_events' => ['value' => '0', 'growth' => '+0%'],
    'news_posts' => ['value' => '0', 'growth' => '+0%'],
    'revenue' => ['value' => 'IDR 0', 'amount_raw' => '0', 'growth' => '+0%']
];
include __DIR__ . '/../layouts/header.php'; 
?>

<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<!-- Main Content Wrapper -->
<main class="admin-main">
    
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>

    <div class="admin-content">
        <div class="dashboard-container">
            <!-- Page Header -->
            <div class="page-header">
            <div>
                <h1 class="page-title">Welcome back, <?= htmlspecialchars($_SESSION['user']['name'] ?? 'Administrator') ?></h1>
                <p class="page-subtitle">Manage Indonesia Neuroscience Institute's website, content, and community all in one place.</p>
            </div>
            <div class="header-date d-none d-md-block">
                <div class="header-date-day"><?= date('l, d F Y') ?></div>
                <div class="header-date-greeting">Role: <?= htmlspecialchars($_SESSION['user']['role_name'] ?? 'Admin') ?></div>
            </div>
        </div>

        <!-- Statistics Row -->
        <div class="dashboard-stats-grid mb-4">
            <!-- Stat 1 -->
            <div class="ini-card stat-card">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Total Members</div>
                    <div class="stat-value"><?= htmlspecialchars($stats['total_members']['value']) ?></div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i><?= htmlspecialchars($stats['total_members']['growth']) ?></span>
                        <span class="stat-comparison">registered</span>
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
                    <div class="stat-value"><?= htmlspecialchars($stats['active_members']['value']) ?></div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i><?= htmlspecialchars($stats['active_members']['growth']) ?></span>
                        <span class="stat-comparison">verified status</span>
                    </div>
                </div>
            </div>
            
            <!-- Stat 3 -->
            <div class="ini-card stat-card">
                <div class="stat-icon">
                    <i class="bi bi-file-earmark-text-fill"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Programs & Focus</div>
                    <div class="stat-value"><?= htmlspecialchars($stats['published_pages']['value']) ?></div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i><?= htmlspecialchars($stats['published_pages']['growth']) ?></span>
                        <span class="stat-comparison">active programs</span>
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
                    <div class="stat-value"><?= htmlspecialchars($stats['upcoming_events']['value']) ?></div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i><?= htmlspecialchars($stats['upcoming_events']['growth']) ?></span>
                        <span class="stat-comparison">scientific agenda</span>
                    </div>
                </div>
            </div>
            
            <!-- Stat 5 -->
            <div class="ini-card stat-card">
                <div class="stat-icon" style="background-color: #e0e7ff; color: #4338ca;">
                    <i class="bi bi-newspaper"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">News & Articles</div>
                    <div class="stat-value"><?= htmlspecialchars($stats['news_posts']['value']) ?></div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i><?= htmlspecialchars($stats['news_posts']['growth']) ?></span>
                        <span class="stat-comparison">published</span>
                    </div>
                </div>
            </div>
            
            <!-- Stat 6 -->
            <div class="ini-card stat-card stat-card-revenue">
                <div class="stat-icon" style="background-color: #dcfce7; color: #15803d;">
                    <i class="bi bi-wallet2"></i>
                </div>
                <div class="stat-content">
                    <div class="stat-label">Revenue Collected</div>
                    <div class="stat-value stat-value-revenue"><span class="revenue-currency">IDR</span><span class="revenue-amount"><?= htmlspecialchars($stats['revenue']['amount_raw'] ?? '0') ?></span></div>
                    <div class="stat-meta">
                        <span class="stat-growth positive"><i class="bi bi-arrow-up-right"></i><?= htmlspecialchars($stats['revenue']['growth']) ?></span>
                        <span class="stat-comparison">membership fees</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Preview Row -->
        <div class="dashboard-charts-grid mb-4">
            <!-- Member Growth -->
            <div class="ini-card">
                    <div class="ini-card-header">
                        <h2 class="ini-card-title"><i class="bi bi-people text-primary me-2"></i>Member Growth</h2>
                        <select class="form-select form-select-sm select-sm w-auto">
                            <option>Last 12 months</option>
                            <option>This Year</option>
                        </select>
                    </div>
                    <div class="chart-container">
                        <canvas id="memberGrowthChart"></canvas>
                    </div>
                </div>
            <!-- Content Activity -->
            <div class="ini-card">
                    <div class="ini-card-header">
                        <h2 class="ini-card-title"><i class="bi bi-file-earmark-text text-primary me-2"></i>Content Activity</h2>
                        <select class="form-select form-select-sm select-sm w-auto">
                            <option>Last 12 months</option>
                            <option>This Year</option>
                        </select>
                    </div>
                    <div class="chart-container">
                        <canvas id="contentActivityChart"></canvas>
                    </div>
                </div>
            <!-- Website Preview -->
            <div class="ini-card">
                    <div class="ini-card-header">
                        <h2 class="ini-card-title"><i class="bi bi-browser-chrome text-primary me-2"></i>Website Preview</h2>
                        <a href="#" class="btn btn-primary btn-sm rounded-pill px-3" style="font-size: 0.75rem;">View Live Site ↗</a>
                    </div>
                    <div class="website-preview">
                        <div class="preview-header">
                            <div class="preview-logo">INI</div>
                            <div class="preview-nav">
                                <div class="preview-nav-item"></div>
                                <div class="preview-nav-item"></div>
                                <div class="preview-nav-item"></div>
                            </div>
                        </div>
                        <div class="preview-hero">
                            <div class="preview-hero-title"></div>
                            <div class="preview-hero-sub"></div>
                            <div class="mt-2" style="font-size: 0.6rem; opacity: 0.8;">Advancing Neuroscience in Indonesia</div>
                        </div>
                        <div class="p-3 bg-white h-100">
                            <div class="row g-2">
                                <div class="col-4"><div style="height:40px; background:#f1f5f9; border-radius:4px;"></div></div>
                                <div class="col-4"><div style="height:40px; background:#f1f5f9; border-radius:4px;"></div></div>
                                <div class="col-4"><div style="height:40px; background:#f1f5f9; border-radius:4px;"></div></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Lower Dashboard Section -->
        <div class="dashboard-lower-grid mb-4">
            <!-- Recent Content Updates -->
            <div class="ini-card">
                    <div class="ini-card-header">
                        <h2 class="ini-card-title">Recent Content Updates</h2>
                        <a href="#" class="ini-card-action">View All &rarr;</a>
                    </div>
                    <div class="content-list">
                        <!-- Item 1 -->
                        <div class="content-item">
                            <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=100&h=100&fit=crop" class="content-thumb" alt="Research">
                            <div class="content-info">
                                <div class="content-title" title="New Research Highlights Indonesian Brain Health Initiatives">New Research Highlights Indonesian Brain...</div>
                                <div class="content-meta">
                                    <span class="badge-category news">News</span>
                                    <span>2 hours ago</span>
                                    <span>&bull; By Admin</span>
                                </div>
                            </div>
                        </div>
                        <!-- Item 2 -->
                        <div class="content-item">
                            <img src="https://images.unsplash.com/photo-1576091160550-2173dba999ef?w=100&h=100&fit=crop" class="content-thumb" alt="Program">
                            <div class="content-info">
                                <div class="content-title">National Neuroscience Program 2025</div>
                                <div class="content-meta">
                                    <span class="badge-category page">Page</span>
                                    <span>5 hours ago</span>
                                    <span>&bull; By Budi Santoso</span>
                                </div>
                            </div>
                        </div>
                        <!-- Item 3 -->
                        <div class="content-item">
                            <img src="https://images.unsplash.com/photo-1475721025505-c089746615e4?w=100&h=100&fit=crop" class="content-thumb" alt="Event">
                            <div class="content-info">
                                <div class="content-title">INI Annual Meeting 2025</div>
                                <div class="content-meta">
                                    <span class="badge-category event">Event</span>
                                    <span>1 day ago</span>
                                    <span>&bull; By Admin</span>
                                </div>
                            </div>
                        </div>
                        <!-- Item 4 -->
                        <div class="content-item">
                            <img src="https://images.unsplash.com/photo-1559839734-2b71ea197ec2?w=100&h=100&fit=crop" class="content-thumb" alt="Leadership">
                            <div class="content-info">
                                <div class="content-title" title="Prof. Arifin Appointed to Scientific Advisory Board">Prof. Arifin Nugroho Appointed to...</div>
                                <div class="content-meta">
                                    <span class="badge-category leadership">Leadership</span>
                                    <span>2 days ago</span>
                                    <span>&bull; By Admin</span>
                                </div>
                            </div>
                        </div>
                        <!-- Item 5 -->
                        <div class="content-item">
                            <img src="https://images.unsplash.com/photo-1551076805-e1869033e561?w=100&h=100&fit=crop" class="content-thumb" alt="Benefits">
                            <div class="content-info">
                                <div class="content-title">Updated Membership Benefits</div>
                                <div class="content-meta">
                                    <span class="badge-category page">Page</span>
                                    <span>3 days ago</span>
                                    <span>&bull; By Admin</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- Pending Approvals -->
            <div class="ini-card">
                    <div class="ini-card-header">
                        <h2 class="ini-card-title">Pending Approvals</h2>
                        <a href="#" class="ini-card-action">View All &rarr;</a>
                    </div>
                    <div class="content-list">
                        <!-- Item 1 -->
                        <div class="content-item align-items-center">
                            <div class="content-icon-thumb" style="width: 36px; height: 36px; background-color: #dbeafe; color: #1d4ed8; font-size: 1rem;"><i class="bi bi-person-fill"></i></div>
                            <div class="content-info">
                                <div class="content-title mb-0">Membership Application</div>
                                <div class="content-meta text-truncate">
                                    <span class="text-dark">Andi Pratama</span> &bull; Individual Member
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="badge-status new mb-1">New</div>
                                <div style="font-size: 0.65rem; color: var(--ini-secondary-gray);">1 hour ago</div>
                            </div>
                        </div>
                        <!-- Item 2 -->
                        <div class="content-item align-items-center">
                            <div class="content-icon-thumb" style="width: 36px; height: 36px; background-color: #f3e8ff; color: #7e22ce; font-size: 1rem;"><i class="bi bi-hexagon-fill"></i></div>
                            <div class="content-info">
                                <div class="content-title mb-0">News Draft</div>
                                <div class="content-meta text-truncate">
                                    <span class="text-dark">Breakthrough in Stroke...</span> &bull; By Dr. Lina
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="badge-status review mb-1">Review</div>
                                <div style="font-size: 0.65rem; color: var(--ini-secondary-gray);">3 hours ago</div>
                            </div>
                        </div>
                        <!-- Item 3 -->
                        <div class="content-item align-items-center">
                            <div class="content-icon-thumb" style="width: 36px; height: 36px; background-color: #dcfce7; color: #15803d; font-size: 1rem;"><i class="bi bi-calendar-event"></i></div>
                            <div class="content-info">
                                <div class="content-title mb-0">Event Submission</div>
                                <div class="content-meta text-truncate">
                                    <span class="text-dark">INI Youth Neuro...</span> &bull; By Univ. Indonesia
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="badge-status review mb-1">Review</div>
                                <div style="font-size: 0.65rem; color: var(--ini-secondary-gray);">5 hours ago</div>
                            </div>
                        </div>
                        <!-- Item 4 -->
                        <div class="content-item align-items-center">
                            <div class="content-icon-thumb" style="width: 36px; height: 36px; background-color: #fee2e2; color: #b91c1c; font-size: 1rem;"><i class="bi bi-shield-check"></i></div>
                            <div class="content-info">
                                <div class="content-title mb-0">Partnership Inquiry</div>
                                <div class="content-meta text-truncate">
                                    <span class="text-dark">NeuroTech Ind...</span> &bull; By PT NeuroTech
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="badge-status review mb-1">Review</div>
                                <div style="font-size: 0.65rem; color: var(--ini-secondary-gray);">1 day ago</div>
                            </div>
                        </div>
                        <!-- Item 5 -->
                        <div class="content-item align-items-center">
                            <div class="content-icon-thumb" style="width: 36px; height: 36px; background-color: #e0e7ff; color: #4338ca; font-size: 1rem;"><i class="bi bi-file-earmark-text"></i></div>
                            <div class="content-info">
                                <div class="content-title mb-0">Page Update</div>
                                <div class="content-meta text-truncate">
                                    <span class="text-dark">Research Faci...</span> &bull; By Dr. Ahmad
                                </div>
                            </div>
                            <div class="text-end">
                                <div class="badge-status approve mb-1">Approve</div>
                                <div style="font-size: 0.65rem; color: var(--ini-secondary-gray);">1 day ago</div>
                            </div>
                        </div>
                    </div>
                </div>
            <!-- Upcoming Events -->
            <div class="ini-card">
                    <div class="ini-card-header">
                        <h2 class="ini-card-title">Upcoming Events</h2>
                        <a href="#" class="ini-card-action">View All &rarr;</a>
                    </div>
                    <div class="content-list">
                        <!-- Event 1 -->
                        <div class="event-item">
                            <div class="text-center" style="width: 48px; color: var(--ini-primary-blue);">
                                <div class="event-day">29</div>
                                <div class="event-month">May</div>
                            </div>
                            <div class="event-info">
                                <div class="event-title">INI Public Lecture Series: The Future...</div>
                                <div class="event-location"><i class="bi bi-geo-alt"></i> Jakarta</div>
                            </div>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" style="font-size: 0.75rem;">View</button>
                        </div>
                        <!-- Event 2 -->
                        <div class="event-item">
                            <div class="text-center" style="width: 48px; color: var(--ini-primary-blue);">
                                <div class="event-day">12</div>
                                <div class="event-month">Jun</div>
                            </div>
                            <div class="event-info">
                                <div class="event-title">Neuroscience in Education Workshop</div>
                                <div class="event-location"><i class="bi bi-geo-alt"></i> UGM, Yogyakarta</div>
                            </div>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" style="font-size: 0.75rem;">View</button>
                        </div>
                        <!-- Event 3 -->
                        <div class="event-item">
                            <div class="text-center" style="width: 48px; color: var(--ini-primary-blue);">
                                <div class="event-day">25</div>
                                <div class="event-month">Jul</div>
                            </div>
                            <div class="event-info">
                                <div class="event-title">INI Annual Meeting 2025</div>
                                <div class="event-location"><i class="bi bi-geo-alt"></i> Bali, Indonesia</div>
                            </div>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" style="font-size: 0.75rem;">View</button>
                        </div>
                        <!-- Event 4 -->
                        <div class="event-item">
                            <div class="text-center" style="width: 48px; color: var(--ini-primary-blue);">
                                <div class="event-day">14</div>
                                <div class="event-month">Aug</div>
                            </div>
                            <div class="event-info">
                                <div class="event-title">Young Neuroscientist Forum</div>
                                <div class="event-location"><i class="bi bi-geo-alt"></i> Bandung</div>
                            </div>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" style="font-size: 0.75rem;">View</button>
                        </div>
                    </div>
                </div>
            <!-- Latest Contact Messages -->
            <div class="ini-card">
                    <div class="ini-card-header">
                        <h2 class="ini-card-title">Latest Contact Messages</h2>
                        <a href="#" class="ini-card-action">View All &rarr;</a>
                    </div>
                    <div class="content-list">
                        <!-- Message 1 -->
                        <div class="contact-item">
                            <img src="https://ui-avatars.com/api/?name=Rina+Marlina&background=random" class="contact-avatar border-0" alt="Avatar">
                            <div class="contact-info">
                                <div class="contact-header">
                                    <span class="contact-sender">Rina Marlina</span>
                                    <span class="contact-time text-primary"><i class="bi bi-circle-fill" style="font-size:0.4rem;"></i> 2 hours ago</span>
                                </div>
                                <div class="contact-category">General Inquiry</div>
                                <div class="contact-message">Interested in membership for our research team.</div>
                            </div>
                        </div>
                        <!-- Message 2 -->
                        <div class="contact-item">
                            <img src="https://ui-avatars.com/api/?name=Thomas+Lee&background=random" class="contact-avatar border-0" alt="Avatar">
                            <div class="contact-info">
                                <div class="contact-header">
                                    <span class="contact-sender">Dr. Thomas Lee</span>
                                    <span class="contact-time text-primary"><i class="bi bi-circle-fill" style="font-size:0.4rem;"></i> 6 hours ago</span>
                                </div>
                                <div class="contact-category">Collaboration</div>
                                <div class="contact-message">Potential research collaboration in neuroimaging.</div>
                            </div>
                        </div>
                        <!-- Message 3 -->
                        <div class="contact-item">
                            <img src="https://ui-avatars.com/api/?name=Siti+Nurhaliza&background=random" class="contact-avatar border-0" alt="Avatar">
                            <div class="contact-info">
                                <div class="contact-header">
                                    <span class="contact-sender">Siti Nurhaliza</span>
                                    <span class="contact-time">1 day ago</span>
                                </div>
                                <div class="contact-category">Membership</div>
                                <div class="contact-message">How to apply for student membership?</div>
                            </div>
                        </div>
                        <!-- Message 4 -->
                        <div class="contact-item">
                            <img src="https://ui-avatars.com/api/?name=Ahmad+Fauzi&background=random" class="contact-avatar border-0" alt="Avatar">
                            <div class="contact-info">
                                <div class="contact-header">
                                    <span class="contact-sender">Ahmad Fauzi</span>
                                    <span class="contact-time">2 days ago</span>
                                </div>
                                <div class="contact-category">Event Inquiry</div>
                                <div class="contact-message">Is the annual meeting open for international participants?</div>
                            </div>
                        </div>
                        <!-- Message 5 -->
                        <div class="contact-item">
                            <img src="https://ui-avatars.com/api/?name=Maya+Putri&background=random" class="contact-avatar border-0" alt="Avatar">
                            <div class="contact-info">
                                <div class="contact-header">
                                    <span class="contact-sender">Maya Putri</span>
                                    <span class="contact-time">3 days ago</span>
                                </div>
                                <div class="contact-category">Website Feedback</div>
                                <div class="contact-message">Great initiative! The new site looks amazing.</div>
                            </div>
                        </div>
                    </div>
            </div>
        </div>

        <!-- Bottom Section: Quick Actions & Status -->
        <div class="dashboard-bottom-grid">
            <div class="ini-card">
                    <h2 class="ini-card-title mb-1">Quick Actions</h2>
                    <div class="quick-actions-container">
                        <button class="btn-quick-action btn-primary-action" data-quick-action="page">
                            <i class="bi bi-plus-circle"></i> Create New Page
                        </button>
                        <button class="btn-quick-action btn-secondary-action" data-quick-action="news">
                            <i class="bi bi-pencil-square"></i> Write News Post
                        </button>
                        <button class="btn-quick-action btn-secondary-action" data-quick-action="event">
                            <i class="bi bi-calendar-plus"></i> Add Event
                        </button>
                        <button class="btn-quick-action btn-secondary-action" data-quick-action="members">
                            <i class="bi bi-person-plus"></i> Manage Members
                        </button>
                        <button class="btn-quick-action btn-secondary-action" data-quick-action="media">
                            <i class="bi bi-cloud-arrow-up"></i> Upload Media
                        </button>
                    </div>
                </div>
            <div class="ini-card">
                    <div class="status-widget">
                        <!-- Status 1 -->
                        <div class="status-column">
                            <div class="status-indicator">
                                <i class="bi bi-activity"></i>
                            </div>
                            <div class="status-text">
                                <div class="status-title">Website Status</div>
                                <div class="status-desc text-success fw-medium"><i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i>Online <span class="text-secondary fw-normal ms-1">All systems operational</span></div>
                            </div>
                        </div>
                        
                        <!-- Status 2 -->
                        <div class="status-column border-start ps-2 d-none d-md-flex">
                            <div class="status-indicator" style="background: var(--ini-very-light-blue); color: var(--ini-primary-blue);">
                                <i class="bi bi-server"></i>
                            </div>
                            <div class="status-text">
                                <div class="status-title">Last Backup</div>
                                <div class="status-desc">26 May 2025, 23:15 <span class="text-success ms-1">Auto backup enabled</span></div>
                            </div>
                        </div>
                        
                        <!-- Status 3 -->
                        <div class="status-column border-start ps-2 d-none d-lg-flex">
                            <div class="status-indicator" style="background: #dcfce7; color: #15803d;">
                                <i class="bi bi-check-circle-fill"></i>
                            </div>
                            <div class="status-text">
                                <div class="status-title text-success">Everything looks good!</div>
                                <div class="status-desc">Your website is running smoothly.</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        </div> <!-- End Dashboard Container -->
    </div> <!-- End Admin Content -->

</main>

<?php include __DIR__ . '/../layouts/footer.php'; ?>
