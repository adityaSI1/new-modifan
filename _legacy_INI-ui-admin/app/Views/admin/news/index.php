<?php
$extra_css = ['/assets/css/news-media.css'];
$featuredNewsId = (int)($newsList[0]['id'] ?? 0);
?>
<?php include __DIR__ . '/../layouts/header.php'; ?>
<?php include __DIR__ . '/../layouts/sidebar.php'; ?>

<main class="admin-main">
    <?php include __DIR__ . '/../layouts/topbar.php'; ?>
    <div class="admin-content">
        <div class="dashboard-container news-page">
            <div class="page-header news-header">
                <div>
                    <h1 class="page-title">News &amp; Media</h1>
                    <p class="page-subtitle">Manage news, announcements, press releases, and media content for the INI website.</p>
                </div>
                <div class="news-header-actions">
                    <a href="index.php?page=admin/news/create" class="btn btn-primary btn-sm rounded-pill"><i class="bi bi-plus-lg me-1"></i>New News Post</a>
                </div>
            </div>

            <div class="news-tabs-card ini-card">
                <nav class="news-tabs" aria-label="News content types">
                    <button type="button" class="active" data-news-tab="news"><i class="bi bi-newspaper me-1"></i>News <span>24</span></button>
                    <button type="button" data-news-tab="announcements"><i class="bi bi-megaphone me-1"></i>Announcements <span>8</span></button>
                    <button type="button" data-news-tab="press"><i class="bi bi-file-earmark-text me-1"></i>Press Releases <span>6</span></button>
                    <button type="button" data-news-tab="gallery"><i class="bi bi-images me-1"></i>Gallery <span>12</span></button>
                    <button type="button" data-news-tab="newsletter"><i class="bi bi-envelope-paper me-1"></i>Newsletter <span>4</span></button>
                </nav>
            </div>

            <div class="news-layout">
                <section>
                    <div class="ini-card news-list-card">
                        <div class="news-toolbar">
                            <div class="input-group input-group-sm news-search">
                                <span class="input-group-text"><i class="bi bi-search"></i></span>
                                <input type="search" class="form-control" placeholder="Search news, title, or author...">
                            </div>
                            <select class="form-select form-select-sm news-filter"><option>All Status</option><option>Published</option><option>Draft</option><option>Scheduled</option></select>
                            <select class="form-select form-select-sm news-filter"><option>All Categories</option><option>Research</option><option>Education</option><option>Community</option></select>
                            <button type="button" class="btn btn-sm btn-outline-secondary rounded-pill"><i class="bi bi-funnel me-1"></i>Filters</button>
                        </div>
                        <div class="news-table-wrap">
                            <table class="table align-middle news-table mb-0">
                                <thead><tr><th class="news-col-title" style="width: 38%;">Title</th><th>Category</th><th>Author</th><th>Published</th><th>Status</th><th class="news-col-actions">Actions</th></tr></thead>
                                <tbody>
                                <?php
                                $news = !empty($newsList) ? $newsList : [
                                    ['title' => 'INI Researchers Publish New Findings on Brain Health', 'category' => 'Research', 'author' => 'Dr. Sari Wulandari', 'date' => '27 May 2025', 'status' => 'Published', 'color' => 'green', 'image' => USER_BASE_URL . 'assets/images/article-1.svg'],
                                    ['title' => 'Indonesia Neuroscience Institute Launches Education Program', 'category' => 'Education', 'author' => 'Budi Santoso', 'date' => '25 May 2025', 'status' => 'Published', 'color' => 'green', 'image' => USER_BASE_URL . 'assets/images/article-2.svg'],
                                    ['title' => 'INI Partners with Universities for Collaborative Research', 'category' => 'Partnership', 'author' => 'Dr. Ahmad Farhan', 'date' => '23 May 2025', 'status' => 'Draft', 'color' => 'yellow', 'image' => USER_BASE_URL . 'assets/images/article-3.svg'],
                                    ['title' => 'Public Lecture: Understanding the Human Brain', 'category' => 'Events', 'author' => 'Dr. Lina Rahmawati', 'date' => '20 May 2025', 'status' => 'Scheduled', 'color' => 'blue', 'image' => USER_BASE_URL . 'assets/images/article-4.svg'],
                                    ['title' => 'INI Annual Report and Research Highlights 2024', 'category' => 'Institutional', 'author' => 'Admin', 'date' => '18 May 2025', 'status' => 'Published', 'color' => 'green', 'image' => USER_BASE_URL . 'assets/images/article-1.svg'],
                                    ['title' => 'Brain Health Awareness Month Campaign', 'category' => 'Community', 'author' => 'Budi Santoso', 'date' => '15 May 2025', 'status' => 'Draft', 'color' => 'yellow', 'image' => USER_BASE_URL . 'assets/images/article-2.svg']
                                ];
                                $news = array_map(function (array $item) use ($current_lang): array {
                                    if (isset($item['title_en'])) {
                                        $title = (($current_lang ?? 'en') === 'id' && !empty($item['title_id']))
                                            ? $item['title_id']
                                            : $item['title_en'];
                                        return ['id' => $item['id'] ?? 0, 'title' => $title, 'category' => $item['category'] ?? ($item['category_name'] ?? 'News'), 'author' => $item['author'] ?? 'Admin', 'date' => $item['publish_date'] ?? '', 'status' => ucfirst((string)($item['status'] ?? 'draft')), 'color' => strtolower((string)($item['status'] ?? 'draft')) === 'published' ? 'green' : 'yellow', 'image' => $item['image'] ?? ''];
                                    }
                                    return $item;
                                }, $news);
                                foreach ($news as $item):
                                ?>
                                    <tr>
                                        <td><div class="news-title-cell">
                                            <?php
                                            $thumb = $item['image'] ?? '';
                                            // If it's a relative path (starts with assets/), prepend BASE_URL
                                            if ($thumb && !str_starts_with($thumb, 'http')) {
                                                $assetBaseUrl = str_starts_with(ltrim($thumb, '/'), 'assets/')
                                                    ? (defined('USER_BASE_URL') ? USER_BASE_URL : BASE_URL)
                                                    : BASE_URL;
                                                $thumb = $assetBaseUrl . ltrim($thumb, '/');
                                            }
                                            ?>
                                            <?php if ($thumb): ?>
                                            <img src="<?= htmlspecialchars($thumb) ?>" alt="" style="width:80px;height:52px;object-fit:cover;border-radius:6px;flex-shrink:0;">
                                            <?php else: ?>
                                            <span style="width:80px;height:52px;display:flex;align-items:center;justify-content:center;background:#F1F5F9;border-radius:6px;flex-shrink:0;"><i class="bi bi-image text-muted" style="font-size:1.5rem;"></i></span>
                                            <?php endif; ?>
                                            <div><strong><?= htmlspecialchars($item['title']) ?></strong><small>/news/<?= strtolower(substr(preg_replace('/[^a-zA-Z0-9]+/', '-', $item['title']), 0, 28)) ?></small></div></div></td>
                                        <td class="news-col-category"><span class="news-category"><?= htmlspecialchars($item['category']) ?></span></td>
                                        <td class="news-col-author"><span class="news-author"><?= htmlspecialchars($item['author']) ?></span></td>
                                        <td class="news-col-date"><span class="news-date"><?= htmlspecialchars($item['date']) ?></span></td>
                                        <td class="news-col-status"><span class="news-status <?= $item['color'] ?>"><i class="bi bi-circle-fill"></i><?= htmlspecialchars($item['status']) ?></span></td>
                                        <td class="news-col-actions"><div class="news-actions">
                                            <?php if (!empty($item['id'])): ?>
                                            <a href="index.php?page=admin/news/edit&id=<?= (int)$item['id'] ?>" title="Edit" aria-label="Edit <?= htmlspecialchars($item['title']) ?>"><i class="bi bi-pencil"></i></a>
                                            <form class="news-delete-form" method="post" action="index.php?page=admin/news/delete&id=<?= (int)$item['id'] ?>" data-news-id="<?= (int)$item['id'] ?>" onsubmit="return confirm('Delete this news post?')">
                                                <?= csrf_field() ?><button type="submit" title="Delete" aria-label="Delete <?= htmlspecialchars($item['title']) ?>"><i class="bi bi-trash"></i></button>
                                            </form>
                                            <a href="index.php?page=admin/news/preview&id=<?= (int)$item['id'] ?>" title="Preview" aria-label="Preview <?= htmlspecialchars($item['title']) ?>"><i class="bi bi-eye"></i></a>
                                            <?php endif; ?>
                                        </div></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <div class="news-pagination"><span>Showing <strong>1–6</strong> of <strong>24</strong> news posts</span><div><button disabled><i class="bi bi-chevron-left"></i></button><button class="active">1</button><button>2</button><button>3</button><button>4</button><button><i class="bi bi-chevron-right"></i></button></div></div>
                    </div>
                </section>

                <aside class="news-sidebar">
                    <div class="ini-card news-stats-card">
                        <div class="news-card-heading"><h2>Content Statistics</h2><i class="bi bi-bar-chart-line"></i></div>
                        <div class="news-stat-grid">
                            <div><strong>24</strong><span>News Posts</span><em class="up">+12%</em></div>
                            <div><strong>8</strong><span>Announcements</span><em class="up">+8%</em></div>
                            <div><strong>6</strong><span>Press Releases</span><em class="neutral">0%</em></div>
                            <div><strong>12</strong><span>Gallery Albums</span><em class="up">+20%</em></div>
                        </div>
                    </div>
                    <div class="ini-card news-sidebar-card">
                        <div class="news-card-heading"><h2>Top Categories</h2><i class="bi bi-pie-chart"></i></div>
                        <div class="category-row"><span>Research</span><strong>42%</strong><i><b style="width:42%"></b></i></div>
                        <div class="category-row"><span>Education</span><strong>28%</strong><i><b style="width:28%"></b></i></div>
                        <div class="category-row"><span>Community</span><strong>18%</strong><i><b style="width:18%"></b></i></div>
                        <div class="category-row"><span>Institutional</span><strong>12%</strong><i><b style="width:12%"></b></i></div>
                    </div>
                    <div class="ini-card featured-news-card">
                        <div class="news-card-heading"><h2>Featured Article</h2><button type="button">Manage</button></div>
                        <img src="<?= USER_BASE_URL ?>assets/images/article-1.svg" alt="Featured article">
                        <span class="news-category">Research</span><h3>Advancing Brain Health Through Collaborative Research</h3><small><i class="bi bi-calendar3 me-1"></i>Published 27 May 2025</small>
                        <div><a href="index.php?page=admin/news/edit&id=<?= $featuredNewsId ?>" class="btn btn-primary btn-sm rounded-pill">Edit Article</a><?php if ($featuredNewsId > 0): ?><a href="index.php?page=admin/news/preview&id=<?= $featuredNewsId ?>" class="btn btn-light btn-sm rounded-pill">Preview</a><?php endif; ?></div>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[data-news-tab]').forEach(function (tab) {
        tab.addEventListener('click', function () {
            document.querySelectorAll('[data-news-tab]').forEach(function (item) { item.classList.remove('active'); });
            tab.classList.add('active');
        });
    });
});
</script>
<?php include __DIR__ . '/../layouts/footer.php'; ?>
