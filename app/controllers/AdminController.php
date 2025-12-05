<?php
class AdminController extends Controller
{
    // In real life you’d check for admin role.
    private function requireLogin()
    {
        if (empty($_SESSION['employee_id'])) {
            $this->redirect('auth/login');
        }
    }

    public function today()
    {
        $this->requireLogin();

        $timeEntryModel = new TimeEntry();
        $inside = $timeEntryModel->getCurrentlyInside();
        $today  = $timeEntryModel->getTodayCompletedSessions();

        $this->view('admin/today', [
            'inside' => $inside,
            'today'  => $today,
            'title'  => "Today's Attendance"
        ]);
    }
}
