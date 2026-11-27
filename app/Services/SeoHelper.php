<?php
/**
 * Indonesia Neuroscience Institute (INI)
 * Advanced SEO Helper & Structured Data Engine
 * 
 * Generates dynamic, keyword-optimized metadata, OpenGraph, Twitter Cards,
 * and Schema.org JSON-LD structured data for Google, Bing, Yahoo, Yandex, and social bots.
 */

namespace App\Services;

use App\Models\Setting;

class SeoHelper
{
    /**
     * Build all SEO tags and structured data for current request
     */
    public static function getSeoContext(array $customSeo = []): array
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');
        $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
        $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
        $requestUri = $_SERVER['REQUEST_URI'] ?? '/';
        $currentScript = basename($_SERVER['PHP_SELF'] ?? 'index.php');

        $cleanPath = parse_url($requestUri, PHP_URL_PATH) ?? '/';
        $isMemberArea = (preg_match('#(/|^)member/#i', $requestUri) === 1 || preg_match('#(/|^)member$#i', $cleanPath) === 1);
        $isAdminArea = (preg_match('#(/|^)admin/#i', $requestUri) === 1 || preg_match('#(/|^)admin$#i', $cleanPath) === 1);
        $isAuthPage = in_array($currentScript, ['login.php', 'register.php', 'forgot-password.php', 'reset-password.php', 'payment.php', 'step3-verify.php', 'step4-approval.php', 'verify-step.php', 'complete-application.php']);

        // Base Site Information
        $siteName = Setting::get('site_name', 'Indonesia Neuroscience Institute (INI)');
        $orgLegalName = 'Perkumpulan Institut Neurosains Indonesia';
        $siteUrl = rtrim(BASE_URL, '/');

        // Determine Page Identification & Defaults
        $rawPageKey = $customSeo['page_key'] ?? $currentScript;
        $pageKey = preg_replace('/\.php$/i', '', $rawPageKey);
        
        // Canonical URL resolution (Clean Extensionless URL)
        $cleanPath = parse_url($requestUri, PHP_URL_PATH) ?? '/';
        $cleanPath = preg_replace('/\.php$/i', '', $cleanPath);
        if (str_ends_with($cleanPath, '/index')) {
            $cleanPath = substr($cleanPath, 0, -5);
        }
        $canonicalUrl = $protocol . $host . $cleanPath;
        if (!empty($_GET['article']) && ctype_digit((string)$_GET['article'])) {
            $canonicalUrl .= '?article=' . (int)$_GET['article'];
        } elseif (!empty($_GET['tab']) && in_array($_GET['tab'], ['upcoming', 'past'])) {
            $canonicalUrl .= '?tab=' . htmlspecialchars($_GET['tab']);
        }

        // Hreflang URLs
        $urlBaseWithoutLang = preg_replace('/([?&])lang=(en|id)/', '', $canonicalUrl);
        $urlBaseWithoutLang = rtrim($urlBaseWithoutLang, '?&');
        $sep = (strpos($urlBaseWithoutLang, '?') !== false) ? '&' : '?';
        $hreflangEn = $urlBaseWithoutLang . $sep . 'lang=en';
        $hreflangId = $urlBaseWithoutLang . $sep . 'lang=id';
        $hreflangDefault = $urlBaseWithoutLang;

        // Default Image for Social Share & Rich Snippets
        $defaultOgImage = BASE_URL . 'assets/images/bali_neuroscience_hero.jpg';

        // Page SEO Dictionary (High-Intent Keywords & Search Queries)
        $seoDictionary = [
            'index' => [
                'title_en' => 'Indonesia Neuroscience Institute (INI) | Advancing Neuroscience in Indonesia',
                'title_id' => 'Indonesia Neuroscience Institute (INI) | Memajukan Neurosains & Kesehatan Otak',
                'desc_en' => 'Official scientific portal of Indonesia Neuroscience Institute (INI). Advancing neuroscience research, clinical neurology, neurotechnology, and medical education in Indonesia.',
                'desc_id' => 'Portal resmi Indonesia Neuroscience Institute (INI). Pusat kemajuan riset neurosains, neurologi klinis, bedah saraf, neuroteknologi, dan edukasi kesehatan otak Indonesia.',
                'keywords_en' => 'Indonesia Neuroscience Institute, INI, neuroscience Indonesia, neurology research, brain health, clinical neuroscience, Indonesian neuroscientists, neurosurgery FKUI',
                'keywords_id' => 'Institut Neurosains Indonesia, INI, riset neurosains, kesehatan otak, dokter saraf Indonesia, neurologi, bedah saraf, jurnal neurosains, FKUI Salemba',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL]
                ]
            ],
            'about' => [
                'title_en' => 'About Us, Vision & Governance | Indonesia Neuroscience Institute (INI)',
                'title_id' => 'Tentang Kami, Visi & Tata Kelola | Indonesia Neuroscience Institute (INI)',
                'desc_en' => 'Discover the mission, history, ethical governance, and strategic vision of INI in shaping the future of neurological sciences and healthcare across Indonesia.',
                'desc_id' => 'Kenali misi, sejarah, kepengurusan, dan visi strategis INI dalam mendorong kemajuan ilmu saraf, inovasi medis, dan kolaborasi neurosains di Indonesia.',
                'keywords_en' => 'about INI, neuroscience institute mission, Indonesian brain foundation, neuroscience history Indonesia, neurological governance',
                'keywords_id' => 'tentang INI, visi misi institut neurosains, organisasi ilmiah saraf, sejarah neurosains Indonesia, profil lembaga neurosains',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Tentang INI' : 'About INI'), 'url' => BASE_URL . 'about']
                ]
            ],
            'leadership' => [
                'title_en' => 'Leadership & Scientific Advisory Board | Indonesia Neuroscience Institute',
                'title_id' => 'Struktur Kepengurusan & Dewan Penasihat Ilmiah | INI',
                'desc_en' => 'Meet the distinguished executive board, clinician leaders, neurosurgeons, and international scientific advisors guiding the Indonesia Neuroscience Institute.',
                'desc_id' => 'Profil dewan pengurus, pakar neurologi, dokter spesialis bedah saraf, dan dewan penasihat ilmiah terkemuka Indonesia Neuroscience Institute (INI).',
                'keywords_en' => 'INI leadership, executive board neuroscience, Dr Irawan Satriomo, Indonesian neurologists, scientific advisory board',
                'keywords_id' => 'pengurus INI, dewan pakar neurosains, dewan penasihat ilmiah, dokter spesialis saraf, kepemimpinan institut neurosains',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Kepengurusan' : 'Leadership'), 'url' => BASE_URL . 'leadership']
                ]
            ],
            'science-education' => [
                'title_en' => 'Science, Publications & Clinical Guidelines | INI Scientific Portal',
                'title_id' => 'Sains, Publikasi Ilmiah & Panduan Klinis | INI',
                'desc_en' => 'Access peer-reviewed neuroscience publications, evidence-based Indonesian clinical practice guidelines, neuroimaging discoveries, and medical educational resources.',
                'desc_id' => 'Akses publikasi jurnal neurosains terakreditasi, panduan praktik klinis neurologi, riset biomarker stroke, dan modul edukasi ilmu saraf Indonesia.',
                'keywords_en' => 'neuroscience publications Indonesia, neurology journal, clinical guidelines stroke, neuroimaging AI, Alzheimer biomarkers, medical education',
                'keywords_id' => 'jurnal neurosains Indonesia, panduan klinis saraf, riset stroke, neuroplastisitas, deteksi dini alzheimer, publikasi kedokteran saraf',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Sains & Edukasi' : 'Science & Education'), 'url' => BASE_URL . 'science-education']
                ]
            ],
            'programs' => [
                'title_en' => 'Flagship Programs & Research Fellowships | Indonesia Neuroscience Institute',
                'title_id' => 'Program Unggulan & Hibah Riset | Indonesia Neuroscience Institute',
                'desc_en' => 'Explore INI flagship initiatives including national research grants, clinical fellowships, brain health community outreach, and international academic exchanges.',
                'desc_id' => 'Jelajahi inisiatif unggulan INI meliputi hibah riset neurosains, fellowship klinis, program edukasi masyarakat, dan kolaborasi riset internasional.',
                'keywords_en' => 'neuroscience fellowships Indonesia, brain research grants, neurological training, public brain health program, INI initiatives',
                'keywords_id' => 'program neurosains, beasiswa riset neurologi, fellowship dokter saraf, hibah penelitian otak, inisiatif kesehatan otak nasional',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Program' : 'Programs'), 'url' => BASE_URL . 'programs']
                ]
            ],
            'events' => [
                'title_en' => 'Conferences, Symposia & Workshops | INI Scientific Events',
                'title_id' => 'Konferensi Ilmiah, Simposium & Workshop | Agenda Acara INI',
                'desc_en' => 'Join premier neuroscience conferences, CME-accredited workshops, neurotechnology seminars, and international forums organized by INI across Indonesia.',
                'desc_id' => 'Daftar konferensi ilmiah neurosains, simposium terakreditasi SKP IDI/Kemenkes, workshop neuroteknologi, dan webinar ilmu saraf terkini di Indonesia.',
                'keywords_en' => 'neuroscience conference Indonesia, neurology symposium, brain workshop, CME credits IDI, medical webinar, INI events',
                'keywords_id' => 'konferensi neurosains 2025, simposium neurologi, seminar dokter saraf, workshop bedah saraf, SKP IDI, agenda acara INI',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Agenda Acara' : 'Events'), 'url' => BASE_URL . 'events']
                ]
            ],
            'news-media' => [
                'title_en' => 'News, Research Updates & Media | Indonesia Neuroscience Institute',
                'title_id' => 'Berita, Pembaruan Riset & Media | Indonesia Neuroscience Institute',
                'desc_en' => 'Stay informed with the latest scientific discoveries, institutional press releases, policy updates, and community milestones from INI.',
                'desc_id' => 'Dapatkan berita terbaru mengenai penemuan riset otak, siaran pers resmi, kebijakan kesehatan saraf nasional, dan liputan kegiatan INI.',
                'keywords_en' => 'neuroscience news Indonesia, brain research updates, INI press release, neurological medical discoveries',
                'keywords_id' => 'berita neurosains, kabar riset otak terbaru, siaran pers INI, penemuan medis saraf Indonesia',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Berita & Media' : 'News & Media'), 'url' => BASE_URL . 'news-media']
                ]
            ],
            'membership' => [
                'title_en' => 'Membership Categories & Registration | Join INI Community',
                'title_id' => 'Keanggotaan & Pendaftaran Anggota | Gabung Komunitas INI',
                'desc_en' => 'Join the Indonesia Neuroscience Institute. Access research networks, discounted conference registrations, international journals, and CME verification.',
                'desc_id' => 'Daftar menjadi anggota Indonesia Neuroscience Institute (INI). Nikmati akses jejaring periset global, diskon seminar, jurnal ilmiah, dan KTA digital resmi.',
                'keywords_en' => 'join INI, neuroscience membership Indonesia, medical association membership, doctor membership card, researcher network',
                'keywords_id' => 'keanggotaan INI, daftar anggota neurosains, pendaftaran dokter saraf, KTA INI, keanggotaan profesi ilmiah',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Keanggotaan' : 'Membership'), 'url' => BASE_URL . 'membership']
                ]
            ],
            'contact' => [
                'title_en' => 'Contact Us & Secretariat | Indonesia Neuroscience Institute (INI)',
                'title_id' => 'Hubungi Kami & Sekretariat | Indonesia Neuroscience Institute (INI)',
                'desc_en' => 'Get in touch with the Indonesia Neuroscience Institute secretariat at FKUI Salemba Jakarta. Collaborate, inquire, or request partnership information.',
                'desc_id' => 'Hubungi sekretariat resmi Indonesia Neuroscience Institute di Kampus FKUI Salemba Raya Jakarta. Informasi kemitraan, riset, dan layanan anggota.',
                'keywords_en' => 'contact INI, INI secretariat Jakarta, neuroscience office FKUI Salemba, partnership inquiry INI',
                'keywords_id' => 'kontak INI, alamat sekretariat INI, kantor neurosains FKUI Salemba, email pengurus INI, telepon sekretariat',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Kontak' : 'Contact'), 'url' => BASE_URL . 'contact']
                ]
            ],
            'verify' => [
                'title_en' => 'Verify Membership & Certificate Authenticity | INI Credential Portal',
                'title_id' => 'Verifikasi KTA & Keaslian Sertifikat | Portal Kredensial INI',
                'desc_en' => 'Online verification portal for official Indonesia Neuroscience Institute (INI) membership cards, CME certificates, and event accreditations.',
                'desc_id' => 'Layanan verifikasi publik online untuk mengecek keaslian Kartu Tanda Anggota (KTA) dan sertifikat kegiatan ilmiah Indonesia Neuroscience Institute.',
                'keywords_en' => 'verify INI certificate, check membership card, verify CME certificate, medical credential validation Indonesia',
                'keywords_id' => 'verifikasi sertifikat INI, cek KTA dokter, validasi sertifikat SKP, keaslian sertifikat neurosains',
                'breadcrumbs' => [
                    ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL],
                    ['name' => ($isId ? 'Verifikasi' : 'Verification'), 'url' => BASE_URL . 'verify']
                ]
            ]
        ];

        // Match current page data or use defaults
        $pageData = $seoDictionary[$pageKey] ?? [
            'title_en' => ($customSeo['title'] ?? 'Indonesia Neuroscience Institute (INI)'),
            'title_id' => ($customSeo['title'] ?? 'Indonesia Neuroscience Institute (INI)'),
            'desc_en' => 'Advancing neuroscience research, education, and brain health for a healthier Indonesia.',
            'desc_id' => 'Memajukan riset neurosains, edukasi, dan kesehatan otak untuk Indonesia yang lebih sehat.',
            'keywords_en' => 'neuroscience Indonesia, brain health, neurology, INI',
            'keywords_id' => 'neurosains Indonesia, kesehatan otak, neurologi, INI',
            'breadcrumbs' => [
                ['name' => ($isId ? 'Beranda' : 'Home'), 'url' => BASE_URL]
            ]
        ];

        // Specific overrides (e.g. from Controller or parameters)
        $metaTitle = $customSeo['title'] ?? ($isId ? $pageData['title_id'] : $pageData['title_en']);
        $metaDesc = $customSeo['description'] ?? ($isId ? $pageData['desc_id'] : $pageData['desc_en']);
        $metaKeywords = $customSeo['keywords'] ?? ($isId ? $pageData['keywords_id'] : $pageData['keywords_en']);
        $ogImage = $customSeo['og_image'] ?? $defaultOgImage;
        $ogType = $customSeo['og_type'] ?? 'website';
        $breadcrumbs = $customSeo['breadcrumbs'] ?? $pageData['breadcrumbs'];

        // If previewing a specific article in news-media
        if (!empty($customSeo['article'])) {
            $art = $customSeo['article'];
            $artTitle = ($isId && !empty($art['title_id'])) ? $art['title_id'] : ($art['title_en'] ?? 'Article');
            $artExcerpt = ($isId && !empty($art['excerpt_id'])) ? $art['excerpt_id'] : ($art['excerpt_en'] ?? $art['content_en'] ?? '');
            $metaTitle = $artTitle . ' | ' . $siteName;
            $metaDesc = mb_substr(strip_tags($artExcerpt), 0, 160, 'UTF-8');
            $ogType = 'article';
            if (!empty($art['image'])) {
                $ogImage = str_starts_with($art['image'], 'http') ? $art['image'] : BASE_URL . ltrim($art['image'], '/');
            }
            $breadcrumbs[] = ['name' => $artTitle, 'url' => $canonicalUrl];
        }

        // Robots Directive: Public vs Restricted
        if ($isMemberArea || $isAdminArea || $isAuthPage) {
            $metaRobots = 'noindex, nofollow, noarchive, nosnippet';
        } else {
            $metaRobots = 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
        }

        // Build Schema.org JSON-LD Structures
        $schemaList = [];

        // 1. Organization Schema (Site-wide Authority)
        $schemaList[] = [
            '@context' => 'https://schema.org',
            '@type' => 'MedicalOrganization',
            '@id' => $siteUrl . '/#organization',
            'name' => $siteName,
            'legalName' => $orgLegalName,
            'alternateName' => ['INI', 'Institut Neurosains Indonesia', 'Indonesia Neuroscience Institute'],
            'url' => $siteUrl,
            'logo' => [
                '@type' => 'ImageObject',
                'url' => $siteUrl . '/assets/images/logo.svg',
                'caption' => 'Indonesia Neuroscience Institute Logo'
            ],
            'image' => $siteUrl . '/assets/images/bali_neuroscience_hero.jpg',
            'description' => 'Official national scientific institute advancing neuroscience research, neurological care, brain health policies, and education in Indonesia.',
            'foundingDate' => '2020',
            'address' => [
                '@type' => 'PostalAddress',
                'streetAddress' => Setting::get('contact_address', 'Jl. Salemba Raya No.6, Senen'),
                'addressLocality' => 'Jakarta Pusat',
                'addressRegion' => 'DKI Jakarta',
                'postalCode' => '10430',
                'addressCountry' => 'ID'
            ],
            'contactPoint' => [
                [
                    '@type' => 'ContactPoint',
                    'telephone' => Setting::get('contact_phone', '+62 21 3193 1234'),
                    'contactType' => 'customer support',
                    'email' => Setting::get('contact_email', 'info@ini.or.id'),
                    'areaServed' => 'ID',
                    'availableLanguage' => ['Indonesian', 'English']
                ]
            ],
            'sameAs' => array_values(array_filter([
                Setting::get('social_linkedin', 'https://linkedin.com'),
                Setting::get('social_instagram', 'https://instagram.com'),
                Setting::get('social_youtube', 'https://youtube.com'),
                Setting::get('social_x', 'https://x.com'),
                Setting::get('social_facebook', 'https://facebook.com'),
            ]))
        ];

        // 2. WebSite Schema with Sitelinks Searchbox
        $schemaList[] = [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            '@id' => $siteUrl . '/#website',
            'url' => $siteUrl,
            'name' => $siteName,
            'publisher' => ['@id' => $siteUrl . '/#organization'],
            'inLanguage' => ['id-ID', 'en-US'],
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => [
                    '@type' => 'EntryPoint',
                    'urlTemplate' => $siteUrl . '/science-education.php?q={search_term_string}'
                ],
                'query-input' => 'required name=search_term_string'
            ]
        ];

        // 3. BreadcrumbList Schema
        if (!empty($breadcrumbs)) {
            $itemList = [];
            foreach ($breadcrumbs as $idx => $bc) {
                $itemList[] = [
                    '@type' => 'ListItem',
                    'position' => $idx + 1,
                    'name' => $bc['name'],
                    'item' => $bc['url']
                ];
            }
            $schemaList[] = [
                '@context' => 'https://schema.org',
                '@type' => 'BreadcrumbList',
                'itemListElement' => $itemList
            ];
        }

        // 4. FAQ Schema for Membership and About pages
        if ($pageKey === 'membership.php') {
            $schemaList[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Siapa saja yang dapat bergabung menjadi anggota Indonesia Neuroscience Institute (INI)?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Keanggotaan INI terbuka untuk dokter spesialis neurologi, bedah saraf, psikiater, periset neurosains, akademisi, mahasiswa kedokteran, perawat saraf, dan mitra industri terkait.'
                        ]
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Apa keuntungan menjadi anggota resmi INI?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Anggota INI mendapatkan Kartu Tanda Anggota (KTA) digital dengan QR code terverifikasi, potongan biaya konferensi dan workshop terakreditasi SKP, akses jurnal neurosains, serta kesempatan hibah riset dan fellowship internasional.'
                        ]
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Bagaimana cara memverifikasi keaslian sertifikat kegiatan atau KTA INI?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Anda dapat melakukan verifikasi instan melalui portal verifikasi online resmi di halaman verify.php dengan memasukkan nomor KTA atau kode sertifikat.'
                        ]
                    ]
                ]
            ];
        } elseif ($pageKey === 'about.php') {
            $schemaList[] = [
                '@context' => 'https://schema.org',
                '@type' => 'FAQPage',
                'mainEntity' => [
                    [
                        '@type' => 'Question',
                        'name' => 'Apa visi dan misi utama Indonesia Neuroscience Institute (INI)?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Visi INI adalah menjadi pusat keunggulan neurosains terdepan di Asia Tenggara. Misi INI adalah memajukan penelitian otak transformatif, meningkatkan edukasi ilmu saraf, dan memperkuat kebijakan penanganan penyakit neurologis di Indonesia.'
                        ]
                    ],
                    [
                        '@type' => 'Question',
                        'name' => 'Di mana kantor sekretariat resmi Indonesia Neuroscience Institute?',
                        'acceptedAnswer' => [
                            '@type' => 'Answer',
                            'text' => 'Sekretariat INI bertempat di Kampus Fakultas Kedokteran Universitas Indonesia (FKUI), Jl. Salemba Raya No.6, Jakarta Pusat 10430, Indonesia.'
                        ]
                    ]
                ]
            ];
        }

        // 5. Article / ScholarlyArticle Schema if viewing an article
        if (!empty($customSeo['article'])) {
            $art = $customSeo['article'];
            $schemaList[] = [
                '@context' => 'https://schema.org',
                '@type' => 'NewsArticle',
                'headline' => $art['title_en'] ?? $art['title_id'] ?? 'Article',
                'description' => $metaDesc,
                'image' => [$ogImage],
                'datePublished' => !empty($art['publish_date']) ? date('c', strtotime($art['publish_date'])) : date('c'),
                'dateModified' => !empty($art['created_at']) ? date('c', strtotime($art['created_at'])) : date('c'),
                'author' => [
                    '@type' => 'Organization',
                    'name' => $art['author'] ?? 'Indonesia Neuroscience Institute'
                ],
                'publisher' => ['@id' => $siteUrl . '/#organization'],
                'mainEntityOfPage' => [
                    '@type' => 'WebPage',
                    '@id' => $canonicalUrl
                ]
            ];
        }

        return [
            'title' => $metaTitle,
            'description' => $metaDesc,
            'keywords' => $metaKeywords,
            'robots' => $metaRobots,
            'canonical' => $canonicalUrl,
            'hreflang_en' => $hreflangEn,
            'hreflang_id' => $hreflangId,
            'hreflang_default' => $hreflangDefault,
            'og_image' => $ogImage,
            'og_type' => $ogType,
            'og_site_name' => $siteName,
            'current_lang' => $isId ? 'id_ID' : 'en_US',
            'alternate_lang' => $isId ? 'en_US' : 'id_ID',
            'html_lang' => $isId ? 'id' : 'en',
            'schema_json' => $schemaList,
            'is_private' => ($isMemberArea || $isAdminArea || $isAuthPage)
        ];
    }
}
