<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;
use App\Models\Event;
use App\Models\Setting;

class HomeController extends Controller
{
    /**
     * Display Landing Homepage
     */
    public function index(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $pageTitle = $isId 
            ? "Memajukan Neurosains. Menghubungkan Pikiran. Meningkatkan Kualitas Hidup." 
            : "Advancing Neuroscience. Connecting Minds. Improving Lives.";

        // Optional dynamic featured news & events from Models
        $featuredArticles = Article::allWithCategory();
        $upcomingEvents = Event::getAll();

        $this->render('pages/home', compact('isId', 'pageTitle', 'featuredArticles', 'upcomingEvents'));
    }
}
