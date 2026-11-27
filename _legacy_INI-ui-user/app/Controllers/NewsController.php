<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;
use App\Models\Category;

class NewsController extends Controller
{
    /**
     * Display News and Media listing and article popup preview
     */
    public function index(): void
    {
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
                ['id' => 1, 'category' => 'RESEARCH', 'publish_date' => '2025-01-28', 'title_en' => 'Indonesian Researchers Publish Groundbreaking Study on Brain Plasticity', 'title_id' => 'Peneliti Indonesia Publikasikan Studi Terobosan tentang Plastisitas Otak', 'excerpt_en' => 'A new study highlights the potential of neurorehabilitation in stroke recovery, led by INI researchers.', 'excerpt_id' => 'Studi baru menyoroti potensi neurorehabilitasi dalam pemulihan stroke.', 'image' => 'assets/images/article-2.svg'],
                ['id' => 2, 'category' => 'COMMUNITY', 'publish_date' => '2025-01-15', 'title_en' => 'INI Launches Brain Health Awareness Campaign', 'title_id' => 'INI Meluncurkan Kampanye Kesadaran Kesehatan Otak', 'excerpt_en' => 'Together for healthier brains and brighter communities across Indonesia.', 'excerpt_id' => 'Bersama untuk otak yang lebih sehat di seluruh penjuru Indonesia.', 'image' => 'assets/images/article-3.svg'],
                ['id' => 3, 'category' => 'EDUCATION', 'publish_date' => '2024-12-12', 'title_en' => 'Neuroscience Education Initiative Reaches 10,000 Students', 'title_id' => 'Inisiatif Edukasi Neurosains Menjangkau 10.000 Pelajar', 'excerpt_en' => 'INI outreach program continues to expand, bringing neuroscience education to schools nationwide.', 'excerpt_id' => 'Program penjangkauan INI terus berkembang ke sekolah-sekolah di seluruh negeri.', 'image' => 'assets/images/article-4.svg'],
                ['id' => 4, 'category' => 'EVENTS', 'publish_date' => '2024-11-28', 'title_en' => 'Successful INI Annual Scientific Meeting 2024', 'title_id' => 'Kesuksesan Pertemuan Ilmiah Tahunan INI 2024', 'excerpt_en' => 'Over 800 participants from across Indonesia and beyond joined to share knowledge and foster collaboration.', 'excerpt_id' => 'Lebih dari 800 peserta dari penjuru nusantara bergabung berbagi ilmu.', 'image' => 'assets/images/article-1.svg'],
                ['id' => 5, 'category' => 'PARTNERSHIP', 'publish_date' => '2024-11-10', 'title_en' => 'INI and Global Partners Strengthen Collaboration', 'title_id' => 'INI dan Mitra Global Perkuat Kolaborasi Internasional', 'excerpt_en' => 'New MoUs signed to advance neuroscience research, training, and community impact in Indonesia.', 'excerpt_id' => 'MoU baru ditandatangani untuk memajukan riset dan pelatihan neurosains di Indonesia.', 'image' => 'assets/images/article-1.svg']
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

        $pageTitle = "News & Media - Latest Updates & Stories";

        $this->render('pages/news-media', compact('newsList', 'categories', 'previewArticle', 'previewImage', 'categoryFilter', 'searchQuery', 'pageTitle'));
    }
}
