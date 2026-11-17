<?php
/**
 * Recruitment Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/JobPosting.php';
require_once ROOT . '/app/models/Applicant.php';
require_once ROOT . '/app/models/Department.php';
require_once ROOT . '/app/models/Position.php';

class RecruitmentController extends Controller
{
    public function index(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $jobModel = new JobPosting();
        $applicantModel = new Applicant();

        $postings = $jobModel->getAllWithDetails();
        $stats = [
            'open_postings'   => $jobModel->count(['status' => 'open']),
            'total_applicants'=> $applicantModel->count(),
            'hired_count'     => $applicantModel->count(['stage' => 'hired']),
        ];

        $this->view('recruitment.index', [
            'pageTitle' => __('recruitment.title'),
            'postings'  => $postings,
            'stats'     => $stats,
        ]);
    }

    public function postings(): void
    {
        $jobModel = new JobPosting();
        $postings = $jobModel->getAllWithDetails();

        $this->view('recruitment.postings', [
            'pageTitle' => __('recruitment.job_postings'),
            'postings'  => $postings,
        ]);
    }

    public function createPosting(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        $deptModel = new Department();
        $posModel  = new Position();

        $departments = $deptModel->all([], 'name ASC');
        $positions   = $posModel->all([], 'title ASC');

        $this->view('recruitment.create', [
            'pageTitle'   => __('recruitment.create_posting'),
            'departments' => $departments,
            'positions'   => $positions,
        ]);
    }

    public function storePosting(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $jobModel = new JobPosting();
        $jobModel->create([
            'title'         => trim($_POST['title']),
            'department_id' => !empty($_POST['department_id']) ? (int) $_POST['department_id'] : null,
            'position_id'   => !empty($_POST['position_id']) ? (int) $_POST['position_id'] : null,
            'type'          => $_POST['type'] ?? 'full_time',
            'location'      => trim($_POST['location'] ?? 'Remote / Office'),
            'deadline'      => $_POST['deadline'] ?: null,
            'requirements'  => trim($_POST['requirements'] ?? ''),
            'description'   => trim($_POST['description'] ?? ''),
            'status'        => 'open',
        ]);

        $this->flash('success', __('recruitment.posting_created'));
        redirect('recruitment/postings');
    }

    public function showPosting(string $id): void
    {
        $jobModel       = new JobPosting();
        $applicantModel = new Applicant();

        $posting    = $jobModel->getWithDetails((int) $id);
        if (!$posting) {
            $this->abort(404);
            return;
        }

        $applicants = $applicantModel->getByPosting((int) $id);

        $this->view('recruitment.show', [
            'pageTitle'  => $posting['title'],
            'posting'    => $posting,
            'applicants' => $applicants,
        ]);
    }

    public function deletePosting(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $jobModel = new JobPosting();
        $jobModel->delete((int) $id);

        $this->flash('success', 'Job posting deleted.');
        redirect('recruitment/postings');
    }

    public function pipeline(): void
    {
        $applicantModel = new Applicant();
        $kanban = $applicantModel->getKanbanData();

        $this->view('recruitment.pipeline', [
            'pageTitle' => __('recruitment.pipeline'),
            'kanban'    => $kanban,
        ]);
    }

    public function updateStage(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $stage = $_POST['stage'] ?? 'screening';
        $applicantModel = new Applicant();
        $applicantModel->update((int) $id, ['stage' => $stage]);

        $this->flash('success', 'Candidate moved to ' . ucfirst($stage));
        redirect('recruitment/pipeline');
    }
}
