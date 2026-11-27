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
        $pageTitle = "About Indonesia Neuroscience Institute";
        $this->render('pages/about', compact('pageTitle'));
    }

    /**
     * Leadership & Governance Page
     */
    public function leadership(): void
    {
        $pageTitle = "Leadership & Governance - Indonesia Neuroscience Institute";
        $teamMembers = TeamMember::all('id ASC');
        $this->render('pages/leadership', compact('pageTitle', 'teamMembers'));
    }

    /**
     * Science & Education Page
     */
    public function scienceEducation(): void
    {
        $pageTitle = "Science & Education - Knowledge Today. A Healthier Tomorrow.";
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

        $this->render('pages/science-education', compact('pageTitle', 'featuredPublication', 'morePublications', 'guidelines', 'searchQ'));
    }

    /**
     * Flagship Programs Page
     */
    public function programs(): void
    {
        $pageTitle = "Programs & Initiatives - Indonesia Neuroscience Institute";
        $programs = Program::all('id ASC');
        $previewId = (int)($_GET['preview_id'] ?? 0);
        $this->render('pages/programs', compact('pageTitle', 'programs', 'previewId'));
    }

    /**
     * Membership Overview & Information Page
     */
    public function membership(): void
    {
        $pageTitle = "Membership - Join the Scientific Community";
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

        $this->render('pages/membership', compact('pageTitle', 'activeMembershipTypes'));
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

        $pageTitle = "Contact Us - Indonesia Neuroscience Institute";
        $this->render('pages/contact', compact('pageTitle'));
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
                'name' => $name,
                'email' => $email,
                'subject' => $subject ?: 'Pesan Kontak Umum',
                'message' => $message,
                'status' => 'unread',
                'created_at' => date('Y-m-d H:i:s')
            ]);
        } catch (\Throwable $e) {
            error_log("Contact message save error: " . $e->getMessage());
        }

        $this->setFlash('success', 'Terima kasih, pesan Anda telah berhasil dikirim kepada Sekretariat INI.');
        $this->redirect(BASE_URL . 'contact.php');
    }
}
