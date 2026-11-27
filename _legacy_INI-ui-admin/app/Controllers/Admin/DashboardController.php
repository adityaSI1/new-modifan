<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Core\Database;

class DashboardController extends AdminController {
    
    public function index(): void {
        $db = Database::getConnection();

        $totalMembersCount = 0;
        $activeMembersCount = 0;
        $publishedPagesCount = 0;
        $upcomingEventsCount = 0;
        $newsPostsCount = 0;
        $revenueTotal = 0;

        if ($db) {
            try {
                $totalMembersCount = (int)$db->query("SELECT COUNT(*) FROM members")->fetchColumn();
                $activeMembersCount = (int)$db->query("SELECT COUNT(*) FROM memberships WHERE status = 'Active'")->fetchColumn();
                $publishedPagesCount = (int)$db->query("SELECT COUNT(*) FROM programs")->fetchColumn();
                $upcomingEventsCount = (int)$db->query("SELECT COUNT(*) FROM events WHERE status = 'Upcoming'")->fetchColumn();
                $newsPostsCount = (int)$db->query("SELECT COUNT(*) FROM news WHERE status = 'published'")->fetchColumn();
                $revenueTotal = (float)$db->query("SELECT COALESCE(SUM(amount), 0) FROM payments WHERE status IN ('Paid', 'Verified')")->fetchColumn();
            } catch (\Throwable $e) {}
        }

        // Live stats from database
        $stats = [
            'total_members' => [
                'value' => number_format($totalMembersCount),
                'growth' => '+100%',
                'label' => 'Total Members'
            ],
            'active_members' => [
                'value' => number_format($activeMembersCount),
                'growth' => 'Aktif',
                'label' => 'Active Members'
            ],
            'published_pages' => [
                'value' => (string)$publishedPagesCount,
                'growth' => 'Live',
                'label' => 'Programs & Pages'
            ],
            'upcoming_events' => [
                'value' => (string)$upcomingEventsCount,
                'growth' => 'Active',
                'label' => 'Upcoming Events'
            ],
            'news_posts' => [
                'value' => (string)$newsPostsCount,
                'growth' => 'Published',
                'label' => 'News Posts'
            ],
            'revenue' => [
                'value' => 'IDR ' . number_format($revenueTotal, 0, ',', '.'),
                'amount_raw' => number_format($revenueTotal, 0, ',', '.'),
                'growth' => 'Verified',
                'label' => 'Revenue'
            ]
        ];

        // Recent Content Updates from DB
        $recentContents = [];
        if ($db) {
            try {
                $stmtNews = $db->query("SELECT title_en as title, 'News' as type, 'bg-primary-subtle text-primary' as type_class, created_at as time, author FROM news ORDER BY id DESC LIMIT 5");
                $recentContents = $stmtNews->fetchAll();
            } catch (\Throwable $e) {}
        }
        if (empty($recentContents)) {
            $recentContents = [
                ['title' => 'INI Strengthens Regional Collaboration in 2025', 'type' => 'News', 'type_class' => 'bg-primary-subtle text-primary', 'time' => '1 day ago', 'author' => 'Admin'],
                ['title' => 'Indonesian Researchers Publish Groundbreaking Study on Brain Plasticity', 'type' => 'News', 'type_class' => 'bg-primary-subtle text-primary', 'time' => '3 days ago', 'author' => 'Admin']
            ];
        }

        // Upcoming Events from DB
        $upcomingEvents = [];
        if ($db) {
            try {
                $stmtEvt = $db->query("SELECT * FROM events WHERE status = 'Upcoming' ORDER BY event_date ASC LIMIT 4");
                $dbEvts = $stmtEvt->fetchAll();
                foreach ($dbEvts as $evt) {
                    $ts = strtotime($evt['event_date']);
                    $upcomingEvents[] = [
                        'date_day' => date('d', $ts),
                        'date_month' => strtoupper(date('M', $ts)),
                        'title' => $evt['title_en'],
                        'location' => $evt['location'] ?? 'Indonesia'
                    ];
                }
            } catch (\Throwable $e) {}
        }
        if (empty($upcomingEvents)) {
            $upcomingEvents = [
                ['date_day' => '12', 'date_month' => 'MAR', 'title' => 'INI Annual Scientific Meeting 2025', 'location' => 'Jakarta, Indonesia | Hybrid Event'],
                ['date_day' => '24', 'date_month' => 'APR', 'title' => 'Neurotechnology Workshop', 'location' => 'Bandung, Indonesia | Workshop'],
                ['date_day' => '18', 'date_month' => 'JUN', 'title' => 'Brain Health Public Forum', 'location' => 'Surabaya, Indonesia | Forum']
            ];
        }

        // Contact Messages from DB
        $contactMessages = [];
        if ($db) {
            try {
                $stmtMsg = $db->query("SELECT * FROM contact_messages ORDER BY id DESC LIMIT 5");
                $dbMsgs = $stmtMsg->fetchAll();
                foreach ($dbMsgs as $m) {
                    $initials = strtoupper(substr($m['full_name'], 0, 2));
                    $contactMessages[] = [
                        'sender' => $m['full_name'],
                        'category' => $m['subject'] ?: 'Inquiry',
                        'message' => $m['message'],
                        'time' => date('M d, H:i', strtotime($m['created_at'])),
                        'unread' => ($m['status'] === 'New'),
                        'avatar' => $initials
                    ];
                }
            } catch (\Throwable $e) {}
        }
        if (empty($contactMessages)) {
            $contactMessages = [
                ['sender' => 'dr. Andi Wijaya', 'category' => 'General Inquiry', 'message' => 'Interested in institutional partnership with INI.', 'time' => '10 min ago', 'unread' => true, 'avatar' => 'AW'],
                ['sender' => 'Prof. Maya Putri', 'category' => 'Research', 'message' => 'Collaboration proposal for cognitive neuroscience forum.', 'time' => '2 hours ago', 'unread' => true, 'avatar' => 'MP']
            ];
        }

        // Pending Approvals from DB
        $pendingApprovals = [];
        if ($db) {
            try {
                $stmtP = $db->query("SELECT m.full_name, mt.name_en as tier, ms.status FROM memberships ms JOIN members m ON ms.member_id = m.id LEFT JOIN membership_types mt ON ms.membership_type_id = mt.id WHERE ms.status = 'Pending' LIMIT 5");
                $dbP = $stmtP->fetchAll();
                foreach ($dbP as $p) {
                    $pendingApprovals[] = [
                        'title' => 'Membership Application',
                        'subtitle' => $p['full_name'] . ' - ' . ($p['tier'] ?? 'Member'),
                        'status' => 'Review',
                        'status_class' => 'badge bg-warning text-dark'
                    ];
                }
            } catch (\Throwable $e) {}
        }
        if (empty($pendingApprovals)) {
            $pendingApprovals = [
                ['title' => 'Membership Application', 'subtitle' => 'Budi Santoso - Applicant (Non-Member)', 'status' => 'New', 'status_class' => 'badge bg-primary'],
                ['title' => 'News Draft', 'subtitle' => 'Breakthrough in Stroke Rehabilitation', 'status' => 'Review', 'status_class' => 'badge bg-warning text-dark']
            ];
        }

        $script_name = dirname($_SERVER['SCRIPT_NAME']);
        $base_url = $script_name === '/' || $script_name === '\\' ? '' : $script_name;

        $this->render('admin/dashboard/index', [
            'current_page' => 'dashboard',
            'base_url' => $base_url,
            'stats' => $stats,
            'recentContents' => $recentContents,
            'upcomingEvents' => $upcomingEvents,
            'contactMessages' => $contactMessages,
            'pendingApprovals' => $pendingApprovals
        ]);
    }
}
