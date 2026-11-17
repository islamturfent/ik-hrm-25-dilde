<?php
/**
 * Performance Controller
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/PerformanceReview.php';
require_once ROOT . '/app/models/PerformanceGoal.php';
require_once ROOT . '/app/models/Employee.php';

class PerformanceController extends Controller
{
    public function index(): void
    {
        $reviewModel = new PerformanceReview();
        $goalModel   = new PerformanceGoal();

        $reviews = $reviewModel->getAllWithNames();
        $goals   = $goalModel->getAllWithEmployee();
        $stats   = $reviewModel->getStats();

        $this->view('performance.index', [
            'pageTitle' => __('performance.title'),
            'reviews'   => $reviews,
            'goals'     => $goals,
            'stats'     => $stats,
        ]);
    }

    public function goals(): void
    {
        $goalModel = new PerformanceGoal();
        $empModel  = new Employee();

        $user = Auth::user();
        $empId = Auth::isHR() ? 0 : (int) ($user['employee_id'] ?? 0);

        $goals     = $goalModel->getAllWithEmployee($empId);
        $employees = $empModel->all(['status' => 'active'], 'first_name ASC');

        $this->view('performance.goals', [
            'pageTitle' => __('performance.performance_goals'),
            'goals'     => $goals,
            'employees' => $employees,
        ]);
    }

    public function storeGoal(): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $empId = !empty($_POST['employee_id']) && Auth::isHR()
            ? (int) $_POST['employee_id']
            : (int) (Auth::user()['employee_id'] ?? 1);

        $goalModel = new PerformanceGoal();
        $goalModel->create([
            'employee_id'         => $empId,
            'title'               => trim($_POST['title']),
            'goal_type'           => in_array($_POST['goal_type'] ?? '', ['numeric', 'qualitative'], true) ? $_POST['goal_type'] : 'numeric',
            'weight'              => max(1, min(100, (int) ($_POST['weight'] ?? 20))),
            'description'         => trim($_POST['description'] ?? ''),
            'target_value'        => trim($_POST['target_value'] ?? ''),
            'current_progress'    => '0',
            'progress_percentage' => (int) ($_POST['progress_percentage'] ?? 0),
            'due_date'            => $_POST['due_date'] ?: null,
            'status'              => 'in_progress',
            'priority'            => $_POST['priority'] ?? 'medium',
        ]);

        $this->flash('success', __('performance.goal_created'));
        redirect('performance/goals');
    }

    public function updateGoal(string $id): void
    {
        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $goalModel = new PerformanceGoal();
        $pct = (int) $_POST['progress_percentage'];
        $status = $pct >= 100 ? 'completed' : 'in_progress';

        $goalModel->update((int) $id, [
            'progress_percentage' => $pct,
            'current_progress'    => trim($_POST['current_progress'] ?? ''),
            'status'              => $status,
        ]);

        $this->flash('success', __('performance.goal_updated'));
        redirect('performance/goals');
    }

    public function reviews(): void
    {
        $reviewModel = new PerformanceReview();
        $empModel    = new Employee();

        $reviews   = $reviewModel->getAllWithNames();
        $employees = $empModel->all(['status' => 'active'], 'first_name ASC');
        $stats     = $reviewModel->getStats();

        $this->view('performance.reviews', [
            'pageTitle' => __('performance.performance_reviews'),
            'reviews'   => $reviews,
            'employees' => $employees,
            'stats'     => $stats,
        ]);
    }

    public function storeReview(): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $employeeId = (int) $_POST['employee_id'];
        $reviewerRole = in_array($_POST['reviewer_role'] ?? '', ['manager', 'self', 'peer', 'subordinate'], true)
            ? $_POST['reviewer_role']
            : 'manager';

        $reviewerId = ($reviewerRole === 'self')
            ? $employeeId
            : (int) (!empty($_POST['reviewer_id']) ? $_POST['reviewer_id'] : (Auth::user()['employee_id'] ?? 1));

        $evaluationType = in_array($_POST['evaluation_type'] ?? '', ['90_manager', '180_manager_self', '270_peer', '360_full'], true)
            ? $_POST['evaluation_type']
            : '90_manager';

        // 1. Process 5 Competency Ratings (1.0 to 5.0)
        $competencies = [
            'communication'   => max(1.0, min(5.0, (float) ($_POST['comp_communication'] ?? 4.0))),
            'leadership'      => max(1.0, min(5.0, (float) ($_POST['comp_leadership'] ?? 4.0))),
            'problem_solving' => max(1.0, min(5.0, (float) ($_POST['comp_problem_solving'] ?? 4.0))),
            'task_management' => max(1.0, min(5.0, (float) ($_POST['comp_task_management'] ?? 4.0))),
            'adaptability'    => max(1.0, min(5.0, (float) ($_POST['comp_adaptability'] ?? 4.0))),
        ];
        $avgComp = array_sum($competencies) / count($competencies);
        $competencyScore = round($avgComp * 20, 2); // 0-100 scale

        // 2. Compute Goal Achievement Score
        $goalModel = new PerformanceGoal();
        $empGoals = $goalModel->getAllWithEmployee($employeeId);
        if (!empty($_POST['goal_score']) && is_numeric($_POST['goal_score'])) {
            $goalScore = (float) $_POST['goal_score'];
        } elseif (!empty($empGoals)) {
            $totalWeight = 0;
            $weightedProgress = 0;
            foreach ($empGoals as $g) {
                $w = max(1, (int) ($g['weight'] ?? 20));
                $totalWeight += $w;
                $weightedProgress += ((int) $g['progress_percentage']) * $w;
            }
            $goalScore = $totalWeight > 0 ? round($weightedProgress / $totalWeight, 2) : 80.0;
        } else {
            $goalScore = 80.0;
        }

        // 3. Overall Weighted Score (50% Competency + 50% Goal)
        if (!empty($_POST['score']) && is_numeric($_POST['score'])) {
            $finalScore = (float) $_POST['score'];
        } else {
            $finalScore = round(($competencyScore * 0.5) + ($goalScore * 0.5), 1);
        }

        // Overall Rating bucket
        if ($finalScore >= 90) {
            $overallRating = 'excellent';
        } elseif ($finalScore >= 75) {
            $overallRating = 'good';
        } elseif ($finalScore >= 60) {
            $overallRating = 'average';
        } else {
            $overallRating = 'below_average';
        }

        $reviewModel = new PerformanceReview();
        $reviewModel->create([
            'employee_id'        => $employeeId,
            'reviewer_id'        => $reviewerId,
            'reviewer_role'      => $reviewerRole,
            'evaluation_type'    => $evaluationType,
            'period_name'        => trim($_POST['period_name'] ?? '2026 Q4 Review'),
            'review_date'        => $_POST['review_date'] ?: date('Y-m-d'),
            'due_date'           => !empty($_POST['due_date']) ? $_POST['due_date'] : null,
            'competency_score'   => $competencyScore,
            'goal_score'         => $goalScore,
            'score'              => $finalScore,
            'overall_rating'     => $overallRating,
            'competency_ratings' => json_encode($competencies),
            'strengths'          => trim($_POST['strengths'] ?? ''),
            'improvements'       => trim($_POST['improvements'] ?? ''),
            'comments'           => trim($_POST['comments'] ?? ''),
            'status'             => 'submitted',
        ]);

        $this->flash('success', __('performance.review_submitted'));
        redirect('performance/reviews');
    }

    public function showReview(string $id): void
    {
        $reviewModel = new PerformanceReview();
        $review = $reviewModel->getWithDetails((int) $id);

        if (!$review) {
            $this->abort(404);
            return;
        }

        // Fetch all 360-degree reviews for this employee in this period
        $reviews360 = $reviewModel->getEmployee360Reviews((int) $review['employee_id'], $review['period_name']);

        // Fetch employee's active goals and OKRs
        $goalModel = new PerformanceGoal();
        $goals = $goalModel->getAllWithEmployee((int) $review['employee_id']);

        $this->view('performance.show', [
            'pageTitle'  => __('performance.performance_card') . ' — ' . $review['employee_name'],
            'review'     => $review,
            'reviews360' => $reviews360,
            'goals'      => $goals,
        ]);
    }

    public function sendReminder(string $id): void
    {
        Auth::requireRole(['super_admin', 'company_admin', 'hr_manager', 'department_manager']);

        if (!verify_csrf()) {
            $this->abort(403);
            return;
        }

        $this->flash('success', __('performance.reminder_sent'));
        redirect('performance/reviews/' . $id);
    }
}
