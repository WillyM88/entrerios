<?php
class AuthController extends Controller
{
    public function index()
    {
        // When no specific method is provided, behave like /auth/login
        $this->login();
    }
    public function login()
    {
        // If already logged in, send to dashboard
        if (!empty($_SESSION['employee_id'])) {
            $this->redirect('attendance/dashboard');
        }

        $error = null;

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim($_POST['username'] ?? '');
            $password = $_POST['password'] ?? '';

            $employeeModel = new Employee();
            $user = $employeeModel->findByUsername($username);

            if ($user && password_verify($password, $user['password_hash'])) {
                $_SESSION['employee_id'] = $user['id'];
                $_SESSION['employee_name'] = $user['full_name'];
                $this->redirect('attendance/dashboard');
            } else {
                $error = 'Invalid username or password.';
            }
        }

        $this->view('auth/login', ['error' => $error, 'title' => 'Login']);
    }

    public function logout()
    {
        session_destroy();
        $this->redirect('auth/login');
    }
}
