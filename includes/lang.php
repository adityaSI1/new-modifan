<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Bilingual System (English Default, Bahasa Indonesia Secondary)
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function normalize_lang($value) {
    $lang = strtolower((string) ($value ?? ''));
    return in_array($lang, ['en', 'id'], true) ? $lang : null;
}

$default_lang = 'en';
$requested_lang = normalize_lang($_GET['lang'] ?? null);
if ($requested_lang !== null) {
    $_SESSION['lang'] = $requested_lang;
    setcookie('ini_lang', $requested_lang, [
        'expires' => time() + (365 * 24 * 60 * 60),
        'path' => '/',
        'secure' => (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off'),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
} elseif (!isset($_SESSION['lang']) && isset($_COOKIE['ini_lang'])) {
    $cookie_lang = normalize_lang($_COOKIE['ini_lang']);
    if ($cookie_lang !== null) {
        $_SESSION['lang'] = $cookie_lang;
    }
}

$current_lang = normalize_lang($_SESSION['lang'] ?? ($_COOKIE['ini_lang'] ?? $default_lang)) ?? $default_lang;
if (!isset($_SESSION['lang']) || $_SESSION['lang'] !== $current_lang) {
    $_SESSION['lang'] = $current_lang;
}

$translations = [
    'en' => [
        // Navigation
        'nav_home' => 'Home',
        'nav_about' => 'About',
        'nav_leadership' => 'Leadership',
        'nav_membership' => 'Membership',
        'nav_programs' => 'Programs',
        'nav_events' => 'Events',
        'nav_science' => 'Science & Education',
        'nav_research' => 'Research',
        'nav_news' => 'News & Media',
        'nav_collaboration' => 'Collaboration',
        'nav_contact' => 'Contact',
        'nav_login' => 'Member Login',
        'nav_join' => 'Join INI',
        'nav_search' => 'Search',

        // Global Tagline
        'tagline_badge' => 'PEOPLE | SCIENCE | A BRIGHTER TOMORROW',
        'hero_indonesia_tagline' => 'FROM INDONESIA FOR A HEALTHIER BRAIN A BRIGHTER TOMORROW',
        'better_indonesia' => 'Neuroscience for a Better Indonesia',

        // Hero Homepage
        'hero_title' => 'Advancing Neuroscience. Connecting Minds. Improving Lives.',
        'hero_subtitle' => 'The Indonesia Neuroscience Institute (INI) is a collaborative platform uniting clinicians, researchers, educators, and communities to advance neuroscience for a healthier Indonesia and a better tomorrow.',
        'hero_cta_become' => 'Become a Member',
        'hero_cta_explore' => 'Explore INI',

        // INI In Numbers
        'stat_members' => '1,200+',
        'stat_members_label' => 'Members Across Indonesia and beyond',
        'stat_provinces' => '34',
        'stat_provinces_label' => 'Provinces Building a nationwide network',
        'stat_events' => '150+',
        'stat_events_label' => 'Scientific Events Seminars, workshops & conferences',
        'stat_pubs' => '500+',
        'stat_pubs_label' => 'Publications Contributing to global knowledge',
        'stat_community_tagline' => 'A STRONGER NEUROSCIENCE COMMUNITY FOR INDONESIA AND THE WORLD',

        // Focus Areas
        'focus_title' => 'OUR FOCUS AREAS',
        'focus_heading' => 'Driving Progress Across the Neuroscience Spectrum',
        'focus_desc' => 'From bench to bedside and beyond, INI fosters collaboration across diverse fields to address the most pressing challenges in brain health.',
        'view_all_focus' => 'View All Focus Areas',

        // Events
        'upcoming_events' => 'Upcoming Events',
        'past_events' => 'Past Events',
        'view_all_events' => 'View All Events',
        'register_now' => 'Register Now',
        'view_details' => 'View Details',

        // News
        'latest_news' => 'Latest News',
        'view_all_news' => 'View All News',
        'read_more' => 'Read More',
        'featured_news' => 'FEATURED NEWS',

        // Footer
        'footer_tagline' => 'A collaborative platform for a healthier brain, a stronger Indonesia, and a brighter tomorrow.',
        'footer_contact_us' => 'Contact Us',
        'footer_quick_links' => 'Quick Links',
        'footer_follow_us' => 'Follow Us',
        'footer_connecting' => 'Connecting Minds for a Brighter Tomorrow.',
        'footer_governance' => 'Governance',
        'footer_vision_mission' => 'Vision & Mission',
        'verify_menu' => 'Verify Credential',
        'search_placeholder' => 'Search publications, events, news, or guidelines...',
        'search_hint' => 'Type to search publications, events, news, or guidelines...',
        'footer_privacy' => 'Privacy Policy',
        'footer_terms' => 'Terms of Service',
        'footer_cookie' => 'Cookie Policy',
        'footer_sitemap' => 'Sitemap'
    ],
    'id' => [
        // Navigation
        'nav_home' => 'Beranda',
        'nav_about' => 'Tentang Kami',
        'nav_leadership' => 'Kepengurusan',
        'nav_membership' => 'Keanggotaan',
        'nav_programs' => 'Program',
        'nav_events' => 'Agenda & Acara',
        'nav_science' => 'Sains & Edukasi',
        'nav_research' => 'Riset & Kolaborasi',
        'nav_news' => 'Berita & Media',
        'nav_collaboration' => 'Kemitraan',
        'nav_contact' => 'Kontak',
        'nav_login' => 'Masuk Anggota',
        'nav_join' => 'Daftar INI',
        'nav_search' => 'Cari',

        // Global Tagline
        'tagline_badge' => 'MANUSIA | SAINS | MASA DEPAN CERAH',
        'hero_indonesia_tagline' => 'DARI INDONESIA UNTUK KESEHATAN OTAK & MASA DEPAN CERAH',
        'better_indonesia' => 'Neurosains untuk Indonesia yang Lebih Baik',

        // Hero Homepage
        'hero_title' => 'Memajukan Neurosains. Menghubungkan Pikiran. Meningkatkan Kualitas Hidup.',
        'hero_subtitle' => 'Indonesia Neuroscience Institute (INI) adalah wadah kolaboratif yang menyatukan para klinisi, peneliti, pendidik, dan masyarakat untuk memajukan neurosains demi Indonesia yang lebih sehat dan masa depan yang lebih baik.',
        'hero_cta_become' => 'Menjadi Anggota',
        'hero_cta_explore' => 'Jelajahi INI',

        // INI In Numbers
        'stat_members' => '1.200+',
        'stat_members_label' => 'Anggota di Seluruh Indonesia dan Mancanegara',
        'stat_provinces' => '34',
        'stat_provinces_label' => 'Provinsi Terhubung dalam Jaringan Nasional',
        'stat_events' => '150+',
        'stat_events_label' => 'Acara Ilmiah Seminar, lokakarya & konferensi',
        'stat_pubs' => '500+',
        'stat_pubs_label' => 'Publikasi Ilmiah Berkontribusi bagi Pengetahuan Global',
        'stat_community_tagline' => 'KOMUNITAS NEUROSAINS YANG LEBIH KUAT UNTUK INDONESIA DAN DUNIA',

        // Focus Areas
        'focus_title' => 'BIDANG FOKUS UTAMA',
        'focus_heading' => 'Mendorong Kemajuan di Seluruh Spektrum Neurosains',
        'focus_desc' => 'Dari laboratorium hingga layanan klinis dan masyarakat, INI merajut kolaborasi multidisiplin guna menjawab tantangan kesehatan otak.',
        'view_all_focus' => 'Lihat Semua Bidang Fokus',

        // Events
        'upcoming_events' => 'Acara Mendatang',
        'past_events' => 'Acara Terdahulu',
        'view_all_events' => 'Lihat Semua Acara',
        'register_now' => 'Daftar Sekarang',
        'view_details' => 'Lihat Detail',

        // News
        'latest_news' => 'Warta Terbaru',
        'view_all_news' => 'Lihat Semua Berita',
        'read_more' => 'Baca Selengkapnya',
        'featured_news' => 'BERITA UTAMA',

        // Footer
        'footer_tagline' => 'Platform kolaboratif untuk kesehatan otak, Indonesia yang lebih tangguh, dan masa depan yang lebih cerah.',
        'footer_contact_us' => 'Hubungi Kami',
        'footer_quick_links' => 'Tautan Cepat',
        'footer_follow_us' => 'Ikuti Kami',
        'footer_connecting' => 'Menghubungkan Pikiran untuk Masa Depan Lebih Cerah.',
        'footer_governance' => 'Tata Kelola',
        'footer_vision_mission' => 'Visi & Misi',
        'verify_menu' => 'Verifikasi Kredensial',
        'search_placeholder' => 'Cari publikasi, acara, berita, atau panduan...',
        'search_hint' => 'Ketik untuk mencari publikasi, acara, berita, atau panduan...',
        'footer_privacy' => 'Kebijakan Privasi',
        'footer_terms' => 'Syarat & Ketentuan',
        'footer_cookie' => 'Kebijakan Cookie',
        'footer_sitemap' => 'Peta Situs'
    ]
];

function __($key, $fallback = '') {
    global $translations, $current_lang;
    return $translations[$current_lang][$key] ?? ($translations['en'][$key] ?? ($fallback ?: $key));
}
