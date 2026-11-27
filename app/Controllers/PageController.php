<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\ContactMessage;
use App\Models\TeamMember;
use App\Models\Program;

class PageController extends Controller
{
    /**
     * About INI Page
     */
    public function about(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $pageTitle = $isId 
            ? "Tentang Kami, Visi & Tata Kelola | Indonesia Neuroscience Institute (INI)" 
            : "About Us, Vision & Governance | Indonesia Neuroscience Institute (INI)";
        
        $seoDescription = $isId
            ? "Kenali misi, sejarah, dewan pembina, dan visi strategis INI dalam mendorong kemajuan ilmu saraf, inovasi medis, dan kolaborasi riset neurosains di Indonesia."
            : "Discover the mission, history, governance, and strategic vision of INI in shaping the future of neurological sciences and healthcare across Indonesia.";

        $seoKeywords = $isId
            ? "tentang INI, visi misi institut neurosains, organisasi ilmiah saraf, sejarah neurosains Indonesia, profil lembaga neurosains"
            : "about INI, neuroscience institute mission, Indonesian brain foundation, neuroscience history Indonesia, neurological governance";

        $this->render('pages/about', compact('pageTitle', 'seoDescription', 'seoKeywords'));
    }

    /**
     * Leadership & Governance Page
     */
    public function leadership(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $pageTitle = $isId 
            ? "Struktur Kepengurusan & Dewan Penasihat Ilmiah | INI" 
            : "Leadership & Scientific Advisory Board | Indonesia Neuroscience Institute";

        $seoDescription = $isId
            ? "Profil dewan pengurus, pakar neurologi, dokter spesialis bedah saraf, dan dewan penasihat ilmiah terkemuka Indonesia Neuroscience Institute (INI)."
            : "Meet the distinguished executive board, clinician leaders, neurosurgeons, and international scientific advisors guiding the Indonesia Neuroscience Institute.";

        $seoKeywords = $isId
            ? "pengurus INI, dewan pakar neurosains, dewan penasihat ilmiah, dokter spesialis saraf, kepemimpinan institut neurosains"
            : "INI leadership, executive board neuroscience, Dr Irawan Satriomo, Indonesian neurologists, scientific advisory board";

        $teamMembers = TeamMember::getAll();
        $this->render('pages/leadership', compact('pageTitle', 'seoDescription', 'seoKeywords', 'teamMembers'));
    }

    /**
     * Science & Education Page
     */
    public function scienceEducation(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $pageTitle = $isId
            ? "Sains, Publikasi Ilmiah & Panduan Klinis | INI"
            : "Science, Publications & Clinical Guidelines | INI Scientific Portal";

        $seoDescription = $isId
            ? "Akses publikasi jurnal neurosains terakreditasi, panduan praktik klinis neurologi, riset biomarker stroke, dan modul edukasi ilmu saraf Indonesia."
            : "Access peer-reviewed neuroscience publications, evidence-based Indonesian clinical practice guidelines, neuroimaging discoveries, and medical educational resources.";

        $seoKeywords = $isId
            ? "jurnal neurosains Indonesia, panduan klinis saraf, riset stroke, neuroplastisitas, deteksi dini alzheimer, publikasi kedokteran saraf"
            : "neuroscience publications Indonesia, neurology journal, clinical guidelines stroke, neuroimaging AI, Alzheimer biomarkers, medical education";

        $searchQ = trim($_GET['q'] ?? '');
        $db = \App\Core\Database::getConnection();

        $publications = [];
        $featuredPublication = null;
        $morePublications = [];
        $guidelines = [];

        if ($db) {
            try {
                if ($searchQ !== '') {
                    $stmtPubs = $db->prepare("SELECT * FROM publications WHERE title_en LIKE ? OR authors LIKE ? OR abstract_en LIKE ? ORDER BY publish_date DESC");
                    $stmtPubs->execute(['%' . $searchQ . '%', '%' . $searchQ . '%', '%' . $searchQ . '%']);
                    $publications = $stmtPubs->fetchAll();
                } else {
                    $publications = $db->query("SELECT * FROM publications ORDER BY publish_date DESC")->fetchAll();
                }

                foreach ($publications as $pub) {
                    if (!empty($pub['is_featured']) && !$featuredPublication) {
                        $featuredPublication = $pub;
                    }
                }
                if (!$featuredPublication && !empty($publications)) {
                    $featuredPublication = $publications[0];
                }
                foreach ($publications as $pub) {
                    if ($featuredPublication && (int)$pub['id'] === (int)$featuredPublication['id']) continue;
                    $morePublications[] = $pub;
                }
                $guidelines = $db->query("SELECT * FROM clinical_guidelines ORDER BY is_featured DESC, id DESC LIMIT 5")->fetchAll();
            } catch (\Throwable $e) {
                error_log("Science & Education query error: " . $e->getMessage());
            }
        }

        if (!$featuredPublication) {
            $featuredPublication = [
                'id' => 1,
                'title_en' => 'Neural Plasticity and Cognitive Recovery After Stroke in Indonesian Populations',
                'journal_name' => 'Journal of Neuroscience in Indonesia',
                'volume_issue' => 'Vol. 5, No. 1, January 2025',
                'authors' => 'S. Pratama, L. Wijaya, R. Handayani et al.',
                'abstract_en' => 'This study explores neural plasticity mechanisms and their association with cognitive recovery outcomes in Indonesian stroke patients, providing new insights for rehabilitation strategies in low- and middle-income settings.',
                'views_count' => 2458
            ];
        }

        if (empty($morePublications)) {
            $morePublications = [
                [
                    'id' => 2,
                    'title_en' => 'The Role of Inflammation in Neurodegenerative Diseases: A Systematic Review',
                    'journal_name' => 'Journal of Neuroscience in Indonesia',
                    'volume_issue' => 'Dec 2024',
                    'authors' => 'H. Santoso, A. Kusuma et al.',
                    'abstract_en' => 'Comprehensive review analyzing chronic neuroinflammation pathways and microglial activation in neurodegenerative conditions including Alzheimer\'s and Parkinson\'s disease.',
                    'image' => 'assets/images/publication-1.svg'
                ],
                [
                    'id' => 3,
                    'title_en' => 'Functional Connectivity in Indonesian Adolescents with Attention Deficit Hyperactivity Disorder',
                    'journal_name' => 'Journal of Neuroscience in Indonesia',
                    'volume_issue' => 'Oct 2024',
                    'authors' => 'D. Setiawan, M. Putri et al.',
                    'abstract_en' => 'Investigating default mode network alterations and executive dysfunction in Indonesian pediatric populations using resting-state fMRI biomarkers.',
                    'image' => 'assets/images/publication-2.svg'
                ],
                [
                    'id' => 4,
                    'title_en' => 'Biomarkers for Early Detection of Alzheimer\'s Disease in Asian Populations',
                    'journal_name' => 'Journal of Neuroscience in Indonesia',
                    'volume_issue' => 'Aug 2024',
                    'authors' => 'K. Raharja, F. Wibowo et al.',
                    'abstract_en' => 'Evaluating plasma p-tau217, amyloid-beta ratios, and neurofilament light chain as scalable diagnostic markers in multi-center Asian cohorts.',
                    'image' => 'assets/images/publication-3.svg'
                ]
            ];
        }

        \App\Models\Course::ensureTables();
        $cmeCourses = \App\Models\Course::getAllCourses();

        $this->render('pages/science-education', compact('pageTitle', 'seoDescription', 'seoKeywords', 'featuredPublication', 'morePublications', 'guidelines', 'searchQ', 'cmeCourses'));
    }

    /**
     * Flagship Programs Page
     */
    public function programs(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $pageTitle = $isId
            ? "Program Unggulan & Hibah Riset | Indonesia Neuroscience Institute"
            : "Flagship Programs & Research Fellowships | Indonesia Neuroscience Institute";

        $seoDescription = $isId
            ? "Jelajahi inisiatif unggulan INI meliputi hibah riset neurosains, fellowship klinis, program edukasi masyarakat, dan kolaborasi riset internasional."
            : "Explore INI flagship initiatives including national research grants, clinical fellowships, brain health community outreach, and international academic exchanges.";

        $seoKeywords = $isId
            ? "program neurosains, beasiswa riset neurologi, fellowship dokter saraf, hibah penelitian otak, inisiatif kesehatan otak nasional"
            : "neuroscience fellowships Indonesia, brain research grants, neurological training, public brain health program, INI initiatives";

        $programs = Program::all('id ASC');
        $previewId = (int)($_GET['preview_id'] ?? 0);
        $this->render('pages/programs', compact('pageTitle', 'seoDescription', 'seoKeywords', 'programs', 'previewId'));
    }

    /**
     * Membership Overview & Information Page
     */
    public function membership(): void
    {
        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $pageTitle = $isId
            ? "Keanggotaan & Pendaftaran Anggota | Gabung Komunitas INI"
            : "Membership Categories & Registration | Join INI Community";

        $seoDescription = $isId
            ? "Daftar menjadi anggota Indonesia Neuroscience Institute (INI). Nikmati akses jejaring periset global, diskon seminar, jurnal ilmiah, dan KTA digital resmi."
            : "Join the Indonesia Neuroscience Institute. Access research networks, discounted conference registrations, international journals, and CME verification.";

        $seoKeywords = $isId
            ? "keanggotaan INI, daftar anggota neurosains, pendaftaran dokter saraf, KTA INI, keanggotaan profesi ilmiah"
            : "join INI, neuroscience membership Indonesia, medical association membership, doctor membership card, researcher network";

        $db = \App\Core\Database::getConnection();
        $activeMembershipTypes = [];

        if ($db) {
            try {
                $stmtTypes = $db->query("SELECT * FROM membership_types WHERE status = 'active' ORDER BY annual_fee_idr DESC");
                $activeMembershipTypes = $stmtTypes->fetchAll();
            } catch (\Throwable $e) {}
        }

        if (empty($activeMembershipTypes)) {
            $activeMembershipTypes = [
                ['name_en' => 'Professional Member', 'name_id' => 'Anggota Profesional', 'description_en' => 'For clinicians, researchers, educators, and other professionals.', 'description_id' => 'Untuk klinisi, periset, dan akademisi neurosains.', 'annual_fee_idr' => 500000, 'annual_fee_usd' => 35, 'slug' => 'professional'],
                ['name_en' => 'Student Member', 'name_id' => 'Anggota Mahasiswa', 'description_en' => 'For undergraduate and graduate students.', 'description_id' => 'Untuk mahasiswa kedokteran dan program pascasarjana.', 'annual_fee_idr' => 100000, 'annual_fee_usd' => 10, 'slug' => 'student'],
                ['name_en' => 'Associate Member', 'name_id' => 'Anggota Rekan', 'description_en' => 'For industry partners and allied disciplines.', 'description_id' => 'Untuk mitra industri dan disiplin terkait.', 'annual_fee_idr' => 300000, 'annual_fee_usd' => 20, 'slug' => 'associate'],
                ['name_en' => 'International Member', 'name_id' => 'Anggota Internasional', 'description_en' => 'For global researchers and international collaborators.', 'description_id' => 'Untuk periset internasional di luar Indonesia.', 'annual_fee_idr' => 500000, 'annual_fee_usd' => 35, 'slug' => 'international']
            ];
        }

        $this->render('pages/membership', compact('pageTitle', 'seoDescription', 'seoKeywords', 'activeMembershipTypes'));
    }

    /**
     * Contact Us Page and Message Submission
     */
    public function contact(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleContactForm();
            return;
        }

        global $current_lang;
        $isId = (($current_lang ?? 'en') === 'id');

        $pageTitle = $isId
            ? "Hubungi Kami & Sekretariat | Indonesia Neuroscience Institute (INI)"
            : "Contact Us & Secretariat | Indonesia Neuroscience Institute (INI)";

        $seoDescription = $isId
            ? "Hubungi sekretariat resmi Indonesia Neuroscience Institute di Kampus FKUI Salemba Raya Jakarta. Informasi kemitraan, riset, dan layanan anggota."
            : "Get in touch with the Indonesia Neuroscience Institute secretariat at FKUI Salemba Jakarta. Collaborate, inquire, or request partnership information.";

        $seoKeywords = $isId
            ? "kontak INI, alamat sekretariat INI, kantor neurosains FKUI Salemba, email pengurus INI, telepon sekretariat"
            : "contact INI, INI secretariat Jakarta, neuroscience office FKUI Salemba, partnership inquiry INI";

        $this->render('pages/contact', compact('pageTitle', 'seoDescription', 'seoKeywords'));
    }

    /**
     * Securely handle contact form submission
     */
    private function handleContactForm(): void
    {
        if (!$this->validateCsrf(BASE_URL . 'contact.php')) {
            return;
        }

        $name = trim($_POST['name'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $subject = trim($_POST['subject'] ?? '');
        $message = trim($_POST['message'] ?? '');

        if (empty($name) || empty($email) || empty($message)) {
            $this->setFlash('error', 'Silakan lengkapi semua bidang yang wajib diisi.');
            $this->redirect(BASE_URL . 'contact.php');
            return;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->setFlash('error', 'Format email yang dimasukkan tidak valid.');
            $this->redirect(BASE_URL . 'contact.php');
            return;
        }

        // Save to Database via ContactMessage Model
        try {
            ContactMessage::create([
                'full_name' => $name,
                'email' => $email,
                'subject' => $subject ?: 'Pesan Kontak Umum',
                'message' => $message,
                'status' => 'New',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (\Throwable $e) {
            error_log("Contact message save error: " . $e->getMessage());
        }

        $this->setFlash('success', 'Terima kasih, pesan Anda telah berhasil dikirim kepada Sekretariat INI.');
        $this->redirect(BASE_URL . 'contact.php');
    }
}
