<?php
namespace AdminApp\Controllers\Admin;

use AdminApp\Core\AdminController;
use App\Core\Model;

class OpportunityController extends AdminController {

    public function index(): void {
        $db = Model::connection();
        $grants = [];
        $grantApps = [];
        $careers = [];
        $careerApps = [];
        $guidelines = [];

        if ($db) {
            try {
                $grants = $db->query("SELECT * FROM grants ORDER BY id DESC")->fetchAll();
                $grantApps = $db->query("
                    SELECT ga.*, u.name as user_name, u.email as user_email
                    FROM grant_applications ga
                    JOIN users u ON ga.user_id = u.id
                    ORDER BY ga.id DESC
                ")->fetchAll();

                $careers = $db->query("SELECT * FROM careers ORDER BY id DESC")->fetchAll();
                $careerApps = $db->query("
                    SELECT ca.*, u.name as user_name, u.email as user_email
                    FROM career_applications ca
                    JOIN users u ON ca.user_id = u.id
                    ORDER BY ca.id DESC
                ")->fetchAll();

                $guidelines = $db->query("SELECT * FROM clinical_guidelines ORDER BY is_featured DESC, id DESC")->fetchAll();
            } catch (\Exception $e) {
                error_log("OpportunityController index error: " . $e->getMessage());
            }
        }

        $activeTab = trim((string)($_GET['tab'] ?? 'grants'));

        $this->render('admin/opportunities/index', [
            'current_page' => 'opportunities',
            'grants' => $grants,
            'grantApps' => $grantApps,
            'careers' => $careers,
            'careerApps' => $careerApps,
            'guidelines' => $guidelines,
            'activeTab' => $activeTab,
            'flash_success' => $this->getFlash('success'),
            'flash_error' => $this->getFlash('error')
        ]);
    }

    // --- GRANTS CRUD ---
    public function storeGrant(): void {
        $this->requirePost(); $this->verifyCsrf();
        $name = trim((string)($_POST['name'] ?? ''));
        $funding = trim((string)($_POST['funding'] ?? ''));
        $deadline = trim((string)($_POST['deadline'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $eligibility = trim((string)($_POST['eligibility'] ?? ''));
        $status = in_array($_POST['status'] ?? 'Open', ['Open', 'Closed', 'Under Review'], true) ? $_POST['status'] : 'Open';

        if ($name === '' || $funding === '' || $deadline === '') {
            $this->setFlash('error', 'Nama skema hibah, pendanaan, dan tenggat waktu wajib diisi.');
            $this->redirect('index.php?page=admin/opportunities&tab=grants');
        }

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("INSERT INTO grants (name, funding, deadline, description, eligibility, status) VALUES (?, ?, ?, ?, ?, ?)");
                $stmt->execute([$name, $funding, $deadline, $description, $eligibility, $status]);
                $this->setFlash('success', 'Skema hibah / travel award baru berhasil ditambahkan.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menambahkan skema hibah: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/opportunities&tab=grants');
    }

    public function deleteGrant(int $id): void {
        $this->requirePost(); $this->verifyCsrf();
        $db = Model::connection();
        if ($db) {
            try {
                $db->prepare("DELETE FROM grants WHERE id = ?")->execute([$id]);
                $this->setFlash('success', 'Skema hibah berhasil dihapus.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menghapus hibah.');
            }
        }
        $this->redirect('index.php?page=admin/opportunities&tab=grants');
    }

    // --- CAREERS / FELLOWSHIPS CRUD ---
    public function storeCareer(): void {
        $this->requirePost(); $this->verifyCsrf();
        $title = trim((string)($_POST['position_title'] ?? ''));
        $institution = trim((string)($_POST['institution'] ?? ''));
        $location = trim((string)($_POST['location'] ?? ''));
        $jobType = trim((string)($_POST['job_type'] ?? 'Clinical Fellowship'));
        $deadline = trim((string)($_POST['deadline'] ?? ''));
        $description = trim((string)($_POST['description'] ?? ''));
        $requirements = trim((string)($_POST['requirements'] ?? ''));
        $benefits = trim((string)($_POST['benefits'] ?? ''));
        $status = in_array($_POST['status'] ?? 'Active', ['Active', 'Closed', 'Draft'], true) ? $_POST['status'] : 'Active';

        if ($title === '' || $institution === '') {
            $this->setFlash('error', 'Judul posisi dan institusi wajib diisi.');
            $this->redirect('index.php?page=admin/opportunities&tab=careers');
        }

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("INSERT INTO careers (position_title, institution, location, job_type, deadline, description, requirements, benefits, status) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $institution, $location, $jobType, $deadline, $description, $requirements, $benefits, $status]);
                $this->setFlash('success', 'Peluang fellowship / karir berhasil ditambahkan.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menambahkan peluang karir: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/opportunities&tab=careers');
    }

    public function deleteCareer(int $id): void {
        $this->requirePost(); $this->verifyCsrf();
        $db = Model::connection();
        if ($db) {
            try {
                $db->prepare("DELETE FROM careers WHERE id = ?")->execute([$id]);
                $this->setFlash('success', 'Peluang fellowship berhasil dihapus.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menghapus fellowship.');
            }
        }
        $this->redirect('index.php?page=admin/opportunities&tab=careers');
    }

    // --- CLINICAL GUIDELINES CRUD ---
    public function storeGuideline(): void {
        $this->requirePost(); $this->verifyCsrf();
        $title = trim((string)($_POST['title'] ?? ''));
        $titleEn = trim((string)($_POST['title_en'] ?? ''));
        $category = trim((string)($_POST['category'] ?? 'Panduan Klinis PPK'));
        $version = trim((string)($_POST['version'] ?? 'Edisi 2025'));
        $committee = trim((string)($_POST['committee'] ?? ''));
        $summary = trim((string)($_POST['summary'] ?? ''));
        $isFeatured = isset($_POST['is_featured']) ? 1 : 0;

        if ($title === '') {
            $this->setFlash('error', 'Judul panduan klinis wajib diisi.');
            $this->redirect('index.php?page=admin/opportunities&tab=guidelines');
        }

        $db = Model::connection();
        if ($db) {
            try {
                $stmt = $db->prepare("INSERT INTO clinical_guidelines (title, title_en, category, version, committee, summary, is_featured) VALUES (?, ?, ?, ?, ?, ?, ?)");
                $stmt->execute([$title, $titleEn ?: $title, $category, $version, $committee, $summary, $isFeatured]);
                $this->setFlash('success', 'Panduan klinis baru berhasil diterbitkan.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menambahkan panduan: ' . $e->getMessage());
            }
        }
        $this->redirect('index.php?page=admin/opportunities&tab=guidelines');
    }

    public function deleteGuideline(int $id): void {
        $this->requirePost(); $this->verifyCsrf();
        $db = Model::connection();
        if ($db) {
            try {
                $db->prepare("DELETE FROM clinical_guidelines WHERE id = ?")->execute([$id]);
                $this->setFlash('success', 'Panduan klinis berhasil dihapus.');
            } catch (\Exception $e) {
                $this->setFlash('error', 'Gagal menghapus panduan.');
            }
        }
        $this->redirect('index.php?page=admin/opportunities&tab=guidelines');
    }
}
