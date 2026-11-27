<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Article;
use App\Models\Event;
use App\Models\Setting;

class HomeController extends Controller
{
    /**
     * Display Landing Homepage with Rich SEO Metadata
     */
    public function index(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $pageTitle = $isId 
            ? "Indonesia Neuroscience Institute (INI) | Memajukan Neurosains & Kesehatan Otak" 
            : "Indonesia Neuroscience Institute (INI) | Advancing Neuroscience in Indonesia";

        $seoDescription = $isId
            ? "Portal ilmiah resmi Indonesia Neuroscience Institute (INI). Pusat kemajuan riset neurosains, neurologi klinis, neuroteknologi, dan edukasi kesehatan otak Indonesia."
            : "Official scientific portal of Indonesia Neuroscience Institute (INI). Advancing neuroscience research, clinical neurology, neurotechnology, and medical education in Indonesia.";

        $seoKeywords = $isId
            ? "Institut Neurosains Indonesia, INI, riset neurosains, kesehatan otak, dokter saraf Indonesia, neurologi, bedah saraf, jurnal neurosains, FKUI Salemba"
            : "Indonesia Neuroscience Institute, INI, neuroscience Indonesia, neurology research, brain health, clinical neuroscience, Indonesian neuroscientists, neurosurgery FKUI";

        $ogImage = BASE_URL . 'assets/images/bali_neuroscience_hero.jpg';

        // Optional dynamic featured news & events from Models
        $featuredArticles = Article::allWithCategory();
        $upcomingEvents = Event::getAll();

        $this->render('pages/home', compact('isId', 'pageTitle', 'seoDescription', 'seoKeywords', 'ogImage', 'featuredArticles', 'upcomingEvents'));
    }
}
