<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\Menu;
use App\Models\Category;
use App\Models\Article;
use App\Models\Event;
use App\Models\Program;
use App\Models\Publication;
use App\Models\TeamMember;
use App\Models\Membership;
use App\Models\MembershipType;
use App\Models\Payment;
use App\Models\Certificate;
use App\Models\ContactMessage;
use App\Models\Setting;

class AdminController extends Controller {
    public function __construct() {
        // Enforce Admin or Sekretaris access
        $this->requireRole(['admin', 'sekretaris']);
    }

    public function dashboard(): array {
        return [
            'totalUsers' => User::count(),
            'totalArticles' => Article::count(),
            'totalEvents' => Event::count(),
            'totalPrograms' => Program::count(),
            'totalPublications' => Publication::count(),
            'totalTeamMembers' => TeamMember::count(),
            'totalPayments' => Payment::count(),
            'pendingPayments' => Payment::count("status = 'Pending'"),
            'totalCertificates' => Certificate::count(),
            'unreadMessages' => ContactMessage::count("status = 'New'"),
            'recentPayments' => Payment::allWithUser(),
            'recentArticles' => Article::allWithCategory(),
            'recentMessages' => ContactMessage::search('', 'New')
        ];
    }

    // --- Master Menu Handlers ---
    public function handleMenuAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/menus');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            Menu::create([
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'url' => trim($_POST['url'] ?? ''),
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ]);
            $this->setFlash('success', 'Menu navigasi baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Menu::update($id, [
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'url' => trim($_POST['url'] ?? ''),
                'sort_order' => (int)($_POST['sort_order'] ?? 0),
                'is_active' => isset($_POST['is_active']) ? 1 : 0
            ]);
            $this->setFlash('success', 'Menu navigasi berhasil diperbarui!');
        } elseif ($action === 'toggle_status') {
            $id = (int)$_POST['id'];
            $m = Menu::find($id);
            if ($m) {
                Menu::update($id, ['is_active' => empty($m['is_active']) ? 1 : 0]);
                $this->setFlash('success', 'Status visibilitas menu navigasi berhasil diubah!');
            }
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Menu::delete($id);
            $this->setFlash('success', 'Menu navigasi berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/menus');
    }

    // --- Master Category Handlers ---
    public function handleCategoryAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/categories');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['name_en'] ?? 'cat-' . time())));
            Category::create([
                'name_en' => trim($_POST['name_en'] ?? ''),
                'name_id' => trim($_POST['name_id'] ?? ''),
                'slug' => $slug,
                'type' => $_POST['type'] ?? 'article',
                'description' => trim($_POST['description'] ?? '')
            ]);
            $this->setFlash('success', 'Kategori baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Category::update($id, [
                'name_en' => trim($_POST['name_en'] ?? ''),
                'name_id' => trim($_POST['name_id'] ?? ''),
                'description' => trim($_POST['description'] ?? '')
            ]);
            $this->setFlash('success', 'Kategori berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Category::delete($id);
            $this->setFlash('success', 'Kategori berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/categories');
    }

    // --- Master Article Handlers ---
    public function handleArticleAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/articles');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title_en'] ?? 'post-' . time())));
            Article::create([
                'category_id' => (int)($_POST['category_id'] ?? 1),
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'slug' => $slug,
                'category' => trim($_POST['category'] ?? 'RESEARCH'),
                'publish_date' => !empty($_POST['publish_date']) ? $_POST['publish_date'] : date('Y-m-d'),
                'author' => trim($_POST['author'] ?? 'INI Editorial Team'),
                'excerpt_en' => trim($_POST['excerpt_en'] ?? ''),
                'excerpt_id' => trim($_POST['excerpt_id'] ?? ''),
                'content_en' => trim($_POST['content_en'] ?? ''),
                'content_id' => trim($_POST['content_id'] ?? ''),
                'image' => trim($_POST['image'] ?? 'assets/images/article-1.svg'),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'status' => $_POST['status'] ?? 'published'
            ]);
            $this->setFlash('success', 'Artikel ilmiah / berita baru berhasil dipublikasikan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Article::update($id, [
                'category_id' => (int)($_POST['category_id'] ?? 1),
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'category' => trim($_POST['category'] ?? 'RESEARCH'),
                'publish_date' => !empty($_POST['publish_date']) ? $_POST['publish_date'] : date('Y-m-d'),
                'author' => trim($_POST['author'] ?? 'INI Editorial'),
                'excerpt_en' => trim($_POST['excerpt_en'] ?? ''),
                'excerpt_id' => trim($_POST['excerpt_id'] ?? ''),
                'content_en' => trim($_POST['content_en'] ?? ''),
                'content_id' => trim($_POST['content_id'] ?? ''),
                'image' => trim($_POST['image'] ?? 'assets/images/article-1.svg'),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'status' => $_POST['status'] ?? 'published'
            ]);
            $this->setFlash('success', 'Artikel berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Article::delete($id);
            $this->setFlash('success', 'Artikel berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/articles');
    }

    // --- Master Event Handlers ---
    public function handleEventAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/events');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['title_en'] ?? 'event-' . time())));
            Event::create([
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'slug' => $slug,
                'category' => trim($_POST['category'] ?? 'Conference'),
                'mode' => $_POST['mode'] ?? 'Hybrid',
                'event_date' => !empty($_POST['event_date']) ? $_POST['event_date'] : date('Y-m-d'),
                'event_time' => trim($_POST['event_time'] ?? '09:00 - 16:00 WIB'),
                'location' => trim($_POST['location'] ?? 'Jakarta, Indonesia'),
                'venue' => trim($_POST['venue'] ?? ''),
                'fee_member' => (float)($_POST['fee_member'] ?? 0),
                'fee_regular' => (float)($_POST['fee_regular'] ?? 0),
                'speakers' => trim($_POST['speakers'] ?? ''),
                'description_en' => trim($_POST['description_en'] ?? ''),
                'description_id' => trim($_POST['description_id'] ?? ''),
                'image' => trim($_POST['image'] ?? 'assets/images/neural-network-bg.jpg'),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'status' => $_POST['status'] ?? 'Upcoming'
            ]);
            $this->setFlash('success', 'Kegiatan / Event baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Event::update($id, [
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'category' => trim($_POST['category'] ?? 'Conference'),
                'mode' => $_POST['mode'] ?? 'Hybrid',
                'event_date' => !empty($_POST['event_date']) ? $_POST['event_date'] : date('Y-m-d'),
                'event_time' => trim($_POST['event_time'] ?? '09:00 - 16:00 WIB'),
                'location' => trim($_POST['location'] ?? 'Jakarta, Indonesia'),
                'venue' => trim($_POST['venue'] ?? ''),
                'fee_member' => (float)($_POST['fee_member'] ?? 0),
                'fee_regular' => (float)($_POST['fee_regular'] ?? 0),
                'speakers' => trim($_POST['speakers'] ?? ''),
                'description_en' => trim($_POST['description_en'] ?? ''),
                'description_id' => trim($_POST['description_id'] ?? ''),
                'image' => trim($_POST['image'] ?? 'assets/images/neural-network-bg.jpg'),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'status' => $_POST['status'] ?? 'Upcoming'
            ]);
            $this->setFlash('success', 'Kegiatan / Event berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Event::delete($id);
            $this->setFlash('success', 'Kegiatan / Event berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/events');
    }

    // --- Master Program Handlers ---
    public function handleProgramAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/programs');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            Program::create([
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'category' => trim($_POST['category'] ?? 'Education'),
                'subtitle_en' => trim($_POST['subtitle_en'] ?? ''),
                'subtitle_id' => trim($_POST['subtitle_id'] ?? ''),
                'description_en' => trim($_POST['description_en'] ?? ''),
                'description_id' => trim($_POST['description_id'] ?? ''),
                'image' => trim($_POST['image'] ?? 'assets/images/program_fellowship.jpg'),
                'is_flagship' => isset($_POST['is_flagship']) ? 1 : 0
            ]);
            $this->setFlash('success', 'Program baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Program::update($id, [
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'category' => trim($_POST['category'] ?? 'Education'),
                'subtitle_en' => trim($_POST['subtitle_en'] ?? ''),
                'subtitle_id' => trim($_POST['subtitle_id'] ?? ''),
                'description_en' => trim($_POST['description_en'] ?? ''),
                'description_id' => trim($_POST['description_id'] ?? ''),
                'image' => trim($_POST['image'] ?? 'assets/images/program_fellowship.jpg'),
                'is_flagship' => isset($_POST['is_flagship']) ? 1 : 0
            ]);
            $this->setFlash('success', 'Program berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Program::delete($id);
            $this->setFlash('success', 'Program berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/programs');
    }

    // --- Master Publication Handlers ---
    public function handlePublicationAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/publications');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            Publication::create([
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'journal_name' => trim($_POST['journal_name'] ?? 'Journal of Neuroscience in Indonesia'),
                'volume_issue' => trim($_POST['volume_issue'] ?? 'Vol. 5, No. 1, 2025'),
                'authors' => trim($_POST['authors'] ?? ''),
                'abstract_en' => trim($_POST['abstract_en'] ?? ''),
                'abstract_id' => trim($_POST['abstract_id'] ?? ''),
                'views_count' => (int)($_POST['views_count'] ?? 100),
                'pdf_file' => trim($_POST['pdf_file'] ?? ''),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'publish_date' => !empty($_POST['publish_date']) ? $_POST['publish_date'] : date('Y-m-d')
            ]);
            $this->setFlash('success', 'Publikasi / Jurnal baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Publication::update($id, [
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'journal_name' => trim($_POST['journal_name'] ?? 'Journal of Neuroscience in Indonesia'),
                'volume_issue' => trim($_POST['volume_issue'] ?? 'Vol. 5, No. 1, 2025'),
                'authors' => trim($_POST['authors'] ?? ''),
                'abstract_en' => trim($_POST['abstract_en'] ?? ''),
                'abstract_id' => trim($_POST['abstract_id'] ?? ''),
                'views_count' => (int)($_POST['views_count'] ?? 100),
                'pdf_file' => trim($_POST['pdf_file'] ?? ''),
                'is_featured' => isset($_POST['is_featured']) ? 1 : 0,
                'publish_date' => !empty($_POST['publish_date']) ? $_POST['publish_date'] : date('Y-m-d')
            ]);
            $this->setFlash('success', 'Publikasi / Jurnal berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Publication::delete($id);
            $this->setFlash('success', 'Publikasi / Jurnal berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/publications');
    }

    // --- Master Leadership / Team Member Handlers ---
    public function handleTeamMemberAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/team');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $posId = (int)($_POST['position_id'] ?? 1);
            TeamMember::create([
                'name' => trim($_POST['name'] ?? ''),
                'position_id' => $posId,
                'photo' => trim($_POST['photo'] ?? 'uploads/avatars/dr_irawan.jpg'),
                'bio_en' => trim($_POST['bio_en'] ?? ''),
                'bio_id' => trim($_POST['bio_id'] ?? ''),
                'sort_order' => (int)($_POST['sort_order'] ?? 0)
            ]);
            $this->setFlash('success', 'Anggota Dewan Pimpinan baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            TeamMember::update($id, [
                'name' => trim($_POST['name'] ?? ''),
                'position_id' => (int)($_POST['position_id'] ?? 1),
                'photo' => trim($_POST['photo'] ?? 'uploads/avatars/dr_irawan.jpg'),
                'bio_en' => trim($_POST['bio_en'] ?? ''),
                'bio_id' => trim($_POST['bio_id'] ?? ''),
                'sort_order' => (int)($_POST['sort_order'] ?? 0)
            ]);
            $this->setFlash('success', 'Data Dewan Pimpinan berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            TeamMember::delete($id);
            $this->setFlash('success', 'Anggota Dewan Pimpinan berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/team');
    }

    // --- Master Membership Type Handlers ---
    public function handleMembershipTypeAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/memberships');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $_POST['name_en'] ?? 'tier-' . time())));
            MembershipType::create([
                'name_en' => trim($_POST['name_en'] ?? ''),
                'name_id' => trim($_POST['name_id'] ?? ''),
                'slug' => $slug,
                'annual_fee_idr' => (float)($_POST['annual_fee_idr'] ?? 0),
                'annual_fee_usd' => (float)($_POST['annual_fee_usd'] ?? 0),
                'description_en' => trim($_POST['description_en'] ?? ''),
                'description_id' => trim($_POST['description_id'] ?? ''),
                'benefits_en' => trim($_POST['benefits_en'] ?? ''),
                'benefits_id' => trim($_POST['benefits_id'] ?? ''),
                'status' => $_POST['status'] ?? 'active'
            ]);
            $this->setFlash('success', 'Paket Keanggotaan baru berhasil ditambahkan!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            MembershipType::update($id, [
                'name_en' => trim($_POST['name_en'] ?? ''),
                'name_id' => trim($_POST['name_id'] ?? ''),
                'annual_fee_idr' => (float)($_POST['annual_fee_idr'] ?? 0),
                'annual_fee_usd' => (float)($_POST['annual_fee_usd'] ?? 0),
                'description_en' => trim($_POST['description_en'] ?? ''),
                'description_id' => trim($_POST['description_id'] ?? ''),
                'benefits_en' => trim($_POST['benefits_en'] ?? ''),
                'benefits_id' => trim($_POST['benefits_id'] ?? ''),
                'status' => $_POST['status'] ?? 'active'
            ]);
            $this->setFlash('success', 'Paket Keanggotaan berhasil diperbarui!');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            MembershipType::delete($id);
            $this->setFlash('success', 'Paket Keanggotaan berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/memberships');
    }

    // --- Master Message Handlers ---
    public function handleMessageAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/messages');
            return;
        }
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'mark_read') {
            ContactMessage::update($id, ['status' => 'Read']);
            $this->setFlash('success', 'Pesan ditandai sebagai Sudah Dibaca.');
        } elseif ($action === 'mark_replied') {
            ContactMessage::update($id, ['status' => 'Replied']);
            $this->setFlash('success', 'Status pesan diperbarui menjadi Telah Dibalas.');
        } elseif ($action === 'delete') {
            ContactMessage::delete($id);
            $this->setFlash('success', 'Pesan kontak berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/messages');
    }

    // --- Master Site Settings & CMS Handlers ---
    public function handleSettingsAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/settings');
            return;
        }
        
        $settings = [
            'site_name', 'site_tagline_en', 'site_tagline_id',
            'contact_email', 'contact_phone', 'contact_address', 'contact_hours',
            'social_linkedin', 'social_instagram', 'social_youtube', 'social_x', 'social_facebook',
            'bank_name', 'bank_account_number', 'bank_account_holder',
            'meta_description_en', 'meta_description_id', 'google_analytics_id'
        ];

        foreach ($settings as $key) {
            if (isset($_POST[$key])) {
                Setting::put($key, trim($_POST[$key]));
            }
        }

        $this->setFlash('success', 'Pengaturan sistem & konfigurasi website berhasil disimpan!');
        $this->redirect(BASE_URL . 'admin/settings');
    }

    // --- Master Pages & CMS Homepage Builder Handlers ---
    public function handlePagesAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/pages');
            return;
        }
        $view = $_POST['view'] ?? 'builder';
        $slug = $_POST['slug'] ?? 'about-ini';

        if ($view === 'edit_page') {
            foreach ($_POST as $k => $v) {
                if ($k === 'csrf_token' || $k === 'view' || $k === 'slug') continue;
                if (is_array($v)) {
                    $v = json_encode($v);
                }
                Setting::put($k, (string)$v);
            }
            $this->setFlash('success', 'Konten halaman About INI (Visi, Misi, Sejarah, Nilai Utama) berhasil diperbarui dan dipublikasikan!');
            $this->redirect(BASE_URL . 'admin/pages?view=edit_page&slug=' . urlencode($slug));
            return;
        }

        // Homepage Builder Save
        $keys = [
            'hero_title_en', 'hero_title_id', 'hero_subtitle_en', 'hero_subtitle_id',
            'hero_btn_text_en', 'hero_btn_text_id', 'hero_btn_link',
            'hero_sec_btn_text_en', 'hero_sec_btn_text_id', 'hero_sec_btn_link',
            'hero_bg_image', 'hero_opacity', 'hero_tagline'
        ];

        foreach ($keys as $k) {
            if (isset($_POST[$k])) {
                Setting::put($k, trim($_POST[$k]));
            }
        }

        // Visibility Toggles
        $sections = [
            'sec_hero_visible', 'sec_stats_visible', 'sec_focus_visible',
            'sec_events_visible', 'sec_news_visible', 'sec_programs_visible',
            'sec_partners_visible', 'sec_cta_visible'
        ];

        foreach ($sections as $s) {
            Setting::put($s, isset($_POST[$s]) ? '1' : '0');
        }

        $this->setFlash('success', 'Pengaturan Homepage Builder berhasil disimpan dan langsung aktif di front-end!');
        $this->redirect(BASE_URL . 'admin/pages?view=builder');
    }

    // --- Master User Handlers ---
    public function handleUserAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/users');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $password = trim($_POST['password'] ?? 'user123');
            $userId = User::create([
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'password' => password_hash($password, PASSWORD_DEFAULT),
                'role_id' => (int)($_POST['role_id'] ?? 4),
                'institution' => trim($_POST['institution'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'status' => $_POST['status'] ?? 'active'
            ]);
            $this->setFlash('success', 'Akun pengguna baru berhasil dibuat!');
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            $data = [
                'name' => trim($_POST['name'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
                'role_id' => (int)($_POST['role_id'] ?? 4),
                'institution' => trim($_POST['institution'] ?? ''),
                'phone' => trim($_POST['phone'] ?? ''),
                'status' => $_POST['status'] ?? 'active'
            ];
            if (!empty($_POST['password'])) {
                $data['password'] = password_hash($_POST['password'], PASSWORD_DEFAULT);
            }
            User::update($id, $data);

            // Sync session if self-update
            if (isset($_SESSION['user']['id']) && (int)$_SESSION['user']['id'] === $id) {
                $_SESSION['user']['name'] = $data['name'];
                $_SESSION['user']['email'] = $data['email'];
            }

            $this->setFlash('success', 'Data akun pengguna dan peran berhasil diperbarui!');
        } elseif ($action === 'toggle_status') {
            $id = (int)$_POST['id'];
            if ($id != 1) { // Protect superadmin
                $u = User::find($id);
                if ($u) {
                    $newStatus = ($u['status'] === 'active') ? 'suspended' : 'active';
                    User::update($id, ['status' => $newStatus]);
                    $this->setFlash('success', 'Status akun pengguna berhasil diubah menjadi ' . ucfirst($newStatus) . '!');
                }
            }
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            if ($id != 1) { // Protect superadmin
                User::delete($id);
                $this->setFlash('success', 'Akun pengguna berhasil dihapus!');
            }
        }
        $this->redirect(BASE_URL . 'admin/users');
    }

    // --- Master Payment Handlers ---
    public function handlePaymentAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/payments');
            return;
        }
        $action = $_POST['action'] ?? '';
        $id = (int)($_POST['id'] ?? 0);
        if ($action === 'verify') {
            Payment::update($id, [
                'status' => 'Verified',
                'paid_at' => date('Y-m-d H:i:s')
            ]);
            // If payment was for membership, upgrade user role to Member if Non-Member
            $payment = Payment::find($id);
            if ($payment && $payment['user_id']) {
                $u = User::find($payment['user_id']);
                if ($u && $u['role_id'] == 4) {
                    User::update($u['id'], ['role_id' => 3]); // Upgrade to Member

                    // Auto create members and memberships entries if absent
                    $db = \App\Core\Database::getConnection();
                    if ($db) {
                        $stmt = $db->prepare("SELECT id FROM members WHERE user_id = ?");
                        $stmt->execute([$u['id']]);
                        $existingMember = $stmt->fetch();
                        if (!$existingMember) {
                            $memberNo = 'INI-' . date('Y') . '-' . sprintf('%04d', $u['id']);
                            $stmtIns = $db->prepare("INSERT INTO members (user_id, member_number, full_name, institution, phone, qr_code_hash) VALUES (?, ?, ?, ?, ?, ?)");
                            $stmtIns->execute([$u['id'], $memberNo, $u['name'], $u['institution'] ?? '', $u['phone'] ?? '', $memberNo]);
                            $memberId = (int)$db->lastInsertId();

                            $stmtMem = $db->prepare("INSERT INTO memberships (member_id, membership_type_id, start_date, expiry_date, status) VALUES (?, ?, ?, ?, 'Active')");
                            $stmtMem->execute([$memberId, $payment['membership_type_id'] ?: 1, date('Y-m-d'), date('Y-m-d', strtotime('+1 year'))]);
                        }
                    }
                }
            }
            $this->setFlash('success', 'Pembayaran diverifikasi! Hak akses keanggotaan aktif.');
        } elseif ($action === 'reject') {
            Payment::update($id, ['status' => 'Rejected']);
            $this->setFlash('success', 'Status pembayaran diubah menjadi Ditolak.');
        }
        $this->redirect(BASE_URL . 'admin/payments');
    }

    // --- Master Certificate Handlers ---
    public function handleCertificateAction(): void {
        if (!verify_csrf()) {
            $this->setFlash('error', 'Token CSRF tidak valid.');
            $this->redirect(BASE_URL . 'admin/certificates');
            return;
        }
        $action = $_POST['action'] ?? '';
        if ($action === 'create') {
            $code = 'INI-CERT-' . date('Y') . '-' . sprintf('%05d', rand(100, 99999));
            Certificate::create([
                'certificate_number' => $code,
                'user_id' => (int)$_POST['user_id'],
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'recipient_name' => trim($_POST['recipient_name'] ?? ''),
                'recipient_title' => trim($_POST['recipient_title'] ?? ''),
                'issue_date' => !empty($_POST['issue_date']) ? $_POST['issue_date'] : date('Y-m-d'),
                'cme_points' => (int)($_POST['cme_points'] ?? 0),
                'verify_code' => $code,
                'qr_verification_url' => 'verify.php?cert=' . $code,
                'status' => 'Valid'
            ]);
            $this->setFlash('success', 'Sertifikat resmi berhasil diterbitkan dengan nomor: ' . $code);
        } elseif ($action === 'update') {
            $id = (int)$_POST['id'];
            Certificate::update($id, [
                'user_id' => (int)$_POST['user_id'],
                'title_en' => trim($_POST['title_en'] ?? ''),
                'title_id' => trim($_POST['title_id'] ?? ''),
                'recipient_name' => trim($_POST['recipient_name'] ?? ''),
                'recipient_title' => trim($_POST['recipient_title'] ?? ''),
                'issue_date' => !empty($_POST['issue_date']) ? $_POST['issue_date'] : date('Y-m-d'),
                'cme_points' => (int)($_POST['cme_points'] ?? 0),
                'status' => $_POST['status'] ?? 'Valid'
            ]);
            $this->setFlash('success', 'Data sertifikat berhasil diperbarui!');
        } elseif ($action === 'revoke') {
            $id = (int)$_POST['id'];
            Certificate::update($id, ['status' => 'Revoked']);
            $this->setFlash('success', 'Sertifikat berhasil dicabut (Revoked).');
        } elseif ($action === 'restore') {
            $id = (int)$_POST['id'];
            Certificate::update($id, ['status' => 'Valid']);
            $this->setFlash('success', 'Status sertifikat berhasil dipulihkan menjadi Valid & Aktif.');
        } elseif ($action === 'delete') {
            $id = (int)$_POST['id'];
            Certificate::delete($id);
            $this->setFlash('success', 'Data sertifikat berhasil dihapus!');
        }
        $this->redirect(BASE_URL . 'admin/certificates');
    }
}



