<?php
/**
 * Emergency Safety Controller
 * Critical situation monitoring: "I am safe" vs "Need assistance" check-ins,
 * emergency contact directory, blood type list, and crisis response dashboard.
 * Developed by Islam Turfent islamturfent@gmail.com or helybar@yahoo.com
 */
require_once ROOT . '/app/models/EmergencyCheckin.php';
require_once ROOT . '/app/models/Employee.php';

class EmergencyController extends Controller
{
    public function index(): void
    {
        $emergencyModel = new EmergencyCheckin();
        $statuses = $emergencyModel->getLatestStatuses();
        $stats    = $emergencyModel->getStats();

        $user = Auth::user();
        $myStatus = null;
        if (!empty($user['employee_id'])) {
            foreach ($statuses as $st) {
                if ((int) $st['employee_id'] === (int) $user['employee_id']) {
                    $myStatus = $st;
                    break;
                }
            }
        }

        $triggerSound = $_SESSION['emergency_sound'] ?? null;
        unset($_SESSION['emergency_sound']);

        $this->view('emergency.index', [
            'pageTitle'    => 'Emergency & Crisis Safety Center',
            'statuses'     => $statuses,
            'stats'        => $stats,
            'myStatus'     => $myStatus,
            'triggerSound' => $triggerSound,
        ]);
    }

    public function checkin(): void
    {
        if (!verify_csrf()) {
            if ($this->isAjax()) {
                $this->json(['success' => false, 'error' => 'Geçersiz güvenlik doğrulaması (CSRF).'], 403);
                return;
            }
            $this->abort(403);
            return;
        }

        $user = Auth::user();
        $empId = (int) ($user['employee_id'] ?? 0);

        if (!$empId) {
            // If user has no linked employee, pick employee 1 or create link
            $empModel = new Employee();
            $firstEmp = $empModel->first();
            $empId = $firstEmp ? (int) $firstEmp['id'] : 1;
        }

        $status   = in_array($_POST['status'] ?? '', ['safe', 'need_help'], true) ? $_POST['status'] : 'safe';
        $location = trim($_POST['location'] ?? '');
        $notes    = trim($_POST['notes'] ?? '');

        $emergencyModel = new EmergencyCheckin();
        $emergencyModel->recordStatus($empId, $status, $location, $notes);

        if ($status === 'need_help') {
            $msg = 'Yardım talebiniz ve konum bilginiz İK kriz masasına ve yöneticilere iletildi.';
            $this->flash('error', $msg);
        } else {
            $msg = 'Güvende olduğunuz bilgisi başarıyla kaydedildi.';
            $this->flash('success', $msg);
        }

        $_SESSION['emergency_sound'] = $status;

        if ($this->isAjax() || str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json')) {
            $this->json([
                'success' => true,
                'status'  => $status,
                'message' => $msg,
            ]);
            return;
        }

        redirect('emergency');
    }
}
