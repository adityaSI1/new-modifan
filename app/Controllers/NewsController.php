<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;
use App\Models\Category;

class NewsController extends Controller
{
    /**
     * Display News and Media listing and article popup preview with rich SEO
     */
    public function index(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $categoryFilter = trim($_GET['category'] ?? '');
        $searchQuery = trim($_GET['q'] ?? '');

        // Fetch news from Article model
        $newsList = Article::allWithCategory();
        $categories = Category::all('name_en ASC');

        $previewArticle = null;
        if (isset($_GET['article']) && ctype_digit((string)$_GET['article'])) {
            $previewArticle = Article::getById((int)$_GET['article']);
        }

        // Fallback default sample news if DB is empty
        if (empty($newsList)) {
            $newsList = [
                ['id' => 1, 'category' => 'RESEARCH', 'publish_date' => '2025-01-28', 'title_en' => 'Indonesian Researchers Publish Groundbreaking Study on Brain Plasticity', 'title_id' => 'Peneliti Indonesia Publikasikan Studi Terobosan tentang Plastisitas Otak', 'excerpt_en' => 'A new study highlights the potential of neurorehabilitation in stroke recovery, led by INI researchers.', 'excerpt_id' => 'Studi baru menyoroti potensi neurorehabilitasi dalam pemulihan stroke.', 'image' => 'assets/images/article-1.svg'],
                ['id' => 2, 'category' => 'COMMUNITY', 'publish_date' => '2025-01-15', 'title_en' => 'INI Launches Brain Health Awareness Campaign', 'title_id' => 'INI Meluncurkan Kampanye Kesadaran Kesehatan Otak', 'excerpt_en' => 'Together for healthier brains and brighter communities across Indonesia.', 'excerpt_id' => 'Bersama untuk otak yang lebih sehat di seluruh penjuru Indonesia.', 'image' => 'assets/images/article-3.svg'],
                ['id' => 3, 'category' => 'EDUCATION', 'publish_date' => '2024-12-12', 'title_en' => 'Neuroscience Education Initiative Reaches 10,000 Students', 'title_id' => 'Inisiatif Edukasi Neurosains Menjangkau 10.000 Pelajar', 'excerpt_en' => 'INI\'s outreach program continues to expand, bringing neuroscience education to schools nationwide.', 'excerpt_id' => 'Program penjangkauan INI terus berkembang ke sekolah-sekolah di seluruh negeri.', 'image' => 'assets/images/article-4.svg'],
                ['id' => 4, 'category' => 'EVENTS', 'publish_date' => '2024-11-28', 'title_en' => 'Successful INI Annual Scientific Meeting 2024', 'title_id' => 'Kesuksesan Pertemuan Ilmiah Tahunan INI 2024', 'excerpt_en' => 'Over 800 participants from across Indonesia and beyond joined to share knowledge and foster collaboration.', 'excerpt_id' => 'Lebih dari 800 peserta dari penjuru nusantara bergabung berbagi ilmu.', 'image' => 'assets/images/article-1.svg'],
                ['id' => 5, 'category' => 'PARTNERSHIP', 'publish_date' => '2024-11-10', 'title_en' => 'INI and Global Partners Strengthen Collaboration', 'title_id' => 'INI dan Mitra Global Perkuat Kolaborasi Internasional', 'excerpt_en' => 'New MoUs signed to advance neuroscience research, training, and community impact in Indonesia.', 'excerpt_id' => 'MoU baru ditandatangani untuk memajukan riset dan pelatihan neurosains di Indonesia.', 'image' => 'assets/images/article-1.svg'],
                ['id' => 6, 'category' => 'RESEARCH', 'publish_date' => '2024-10-22', 'title_en' => 'New Insights into Alzheimer\'s Risk Factors in Indonesian Population', 'title_id' => 'Wawasan Baru Faktor Risiko Alzheimer pada Populasi Indonesia', 'excerpt_en' => 'INI researchers identify key genetic and lifestyle factors relevant to the Indonesian context.', 'excerpt_id' => 'Peneliti INI mengidentifikasi faktor genetik dan gaya hidup utama yang relevan dengan konteks Indonesia.', 'image' => 'assets/images/article-2.svg'],
                ['id' => 7, 'category' => 'COMMUNITY', 'publish_date' => '2024-09-30', 'title_en' => 'Brain Health for All: Community Screening in Yogyakarta', 'title_id' => 'Kesehatan Otak untuk Semua: Skrining Komunitas di Yogyakarta', 'excerpt_en' => 'Free brain health screening and education reached hundreds of community members.', 'excerpt_id' => 'Pemeriksaan kesehatan otak dan edukasi gratis menjangkau ratusan anggota masyarakat.', 'image' => 'assets/images/article-3.svg'],
                ['id' => 8, 'category' => 'PRESS RELEASE', 'publish_date' => '2024-09-12', 'title_en' => 'INI Releases National Brain Health Report 2024', 'title_id' => 'INI Merilis Laporan Nasional Kesehatan Otak 2024', 'excerpt_en' => 'A comprehensive review of neurological health trends, challenges, and opportunities in Indonesia.', 'excerpt_id' => 'Tinjauan komprehensif mengenai tren kesehatan neurologis, tantangan, dan peluang di Indonesia.', 'image' => 'assets/images/article-4.svg']
            ];
        }

        // Filter in-memory if query parameters supplied
        if (!empty($categoryFilter)) {
            $newsList = array_values(array_filter($newsList, function($item) use ($categoryFilter) {
                return (strcasecmp($item['category'] ?? '', $categoryFilter) === 0 || strcasecmp($item['cat_name_en'] ?? '', $categoryFilter) === 0 || strcasecmp($item['cat_name_id'] ?? '', $categoryFilter) === 0);
            }));
        }

        if (!empty($searchQuery)) {
            $term = mb_strtolower($searchQuery, 'UTF-8');
            $newsList = array_values(array_filter($newsList, function($item) use ($term) {
                return (strpos(mb_strtolower($item['title_en'] ?? '', 'UTF-8'), $term) !== false ||
                        strpos(mb_strtolower($item['title_id'] ?? '', 'UTF-8'), $term) !== false ||
                        strpos(mb_strtolower($item['excerpt_en'] ?? '', 'UTF-8'), $term) !== false ||
                        strpos(mb_strtolower($item['excerpt_id'] ?? '', 'UTF-8'), $term) !== false);
            }));
        }

        $previewImage = '';
        if ($previewArticle && !empty($previewArticle['image'])) {
            $previewImage = str_starts_with((string)$previewArticle['image'], 'http')
                ? $previewArticle['image']
                : BASE_URL . ltrim((string)$previewArticle['image'], '/');
        }

        if ($previewArticle) {
            $artTitle = ($isId && !empty($previewArticle['title_id'])) ? $previewArticle['title_id'] : ($previewArticle['title_en'] ?? 'Article');
            $artExcerpt = ($isId && !empty($previewArticle['excerpt_id'])) ? $previewArticle['excerpt_id'] : ($previewArticle['excerpt_en'] ?? $previewArticle['content_en'] ?? '');
            $pageTitle = $artTitle . " | Indonesia Neuroscience Institute (INI)";
            $seoDescription = mb_substr(strip_tags($artExcerpt), 0, 160, 'UTF-8');
            $seoKeywords = ($previewArticle['category'] ?? 'Research') . ", neurosains, Indonesia, riset otak, artikel ilmiah INI";
            $ogImage = $previewImage ?: (BASE_URL . 'assets/images/bali_neuroscience_hero.jpg');
            $ogType = 'article';
        } else {
            $pageTitle = $isId 
                ? "Berita, Pembaruan Riset & Media | Indonesia Neuroscience Institute" 
                : "News, Research Updates & Media | Indonesia Neuroscience Institute";
            $seoDescription = $isId
                ? "Dapatkan berita terbaru mengenai penemuan riset otak, siaran pers resmi, kebijakan kesehatan saraf nasional, dan liputan kegiatan INI."
                : "Stay informed with the latest scientific discoveries, institutional press releases, policy updates, and community milestones from INI.";
            $seoKeywords = $isId
                ? "berita neurosains, kabar riset otak terbaru, siaran pers INI, penemuan medis saraf Indonesia"
                : "neuroscience news Indonesia, brain research updates, INI press release, neurological medical discoveries";
            $ogImage = BASE_URL . 'assets/images/bali_neuroscience_hero.jpg';
            $ogType = 'website';
        }

        $this->render('pages/news-media', compact('newsList', 'categories', 'previewArticle', 'previewImage', 'categoryFilter', 'searchQuery', 'pageTitle', 'seoDescription', 'seoKeywords', 'ogImage', 'ogType'));
    }
}
