<?php
class AttendanceController extends Controller
{
    private function requireLogin()
    {
        if (empty($_SESSION['employee_id'])) {
            $this->redirect('auth/login');
        }
    }

    public function index()
    {
        // default route → dashboard
        $this->dashboard();
    }

    public function dashboard()
    {
        $this->requireLogin();

        $employeeId = $_SESSION['employee_id'];
        $timeEntryModel = new TimeEntry();

        $message = null;
        $error   = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $action = $_POST['action'] ?? '';

            if ($action === 'check_in') {
                $open = $timeEntryModel->getOpenEntryByEmployee($employeeId);
                if ($open) {
                    $error = 'You are already checked in.';
                } else {
                    $note = $_POST['note'] ?? null;
                    $ok = $timeEntryModel->createCheckIn($employeeId, $note);
                    $message = $ok ? 'Check-in recorded.' : 'Error during check-in.';
                }
            } elseif ($action === 'check_out') {
                $open = $timeEntryModel->getOpenEntryByEmployee($employeeId);
                if (!$open) {
                    $error = 'You have no open check-in.';
                } else {
                    $ok = $timeEntryModel->closeOpenEntry($open['id']);
                    $message = $ok ? 'Check-out recorded.' : 'Error during check-out.';
                }
            }
        }

        $openEntry = $timeEntryModel->getOpenEntryByEmployee($employeeId);

        $this->view('attendance/dashboard', [
            'openEntry' => $openEntry,
            'message'   => $message,
            'error'     => $error,
            'title'     => 'My Attendance'
        ]);
    }
}
