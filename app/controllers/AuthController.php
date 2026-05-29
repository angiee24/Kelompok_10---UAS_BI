<?php
require_once BASE_PATH . '/app/controllers/Controller.php';
require_once BASE_PATH . '/app/models/UserModel.php';


if (!class_exists('AuthController')) {
    class AuthController extends Controller {
        private $userModel;

        public function __construct() {
            $this->userModel = new UserModel();
        }

        public function loginForm() {
            if (isLoggedIn()) {
                $this->redirect(isAdmin() ? '/admin' : '/dashboard');
            }
            $this->view('auth/login', ['title' => 'Login - BlueBank'], null);
        }

        public function login() {
            $email = sanitize($_POST['email'] ?? '');
            $password = $_POST['password'] ?? '';

            $user = $this->userModel->findByEmail($email);
            if ($user && $this->userModel->verifyPassword($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['name'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['role'] = $user['role'];

                if ($user['role'] === 'admin') {
                    $this->redirect('/admin');
                } else {
                    $this->redirect('/dashboard');
                }
            } else {
                flash('error', 'Email atau password salah.');
                $this->redirect('/auth/login');
            }
        }

        public function registerForm() {
            if (isLoggedIn()) $this->redirect('/dashboard');
            $this->view('auth/register', ['title' => 'Daftar Akun - BlueBank'], null);
        }

        public function register() {
            $name = sanitize($_POST['name'] ?? '');
            $email = sanitize($_POST['email'] ?? '');
            $phone = sanitize($_POST['phone'] ?? '');
            $password = $_POST['password'] ?? '';

            if (!$name || !$email || !$password) {
                flash('error', 'Semua field wajib diisi.');
                $this->redirect('/auth/register');
                return;
            }

            if (strlen($password) < 8) {
                flash('error', 'Password minimal 8 karakter.');
                $this->redirect('/auth/register');
                return;
            }

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                flash('error', 'Format email tidak valid.');
                $this->redirect('/auth/register');
                return;
            }

            if ($this->userModel->findByEmail($email)) {
                flash('error', 'Email sudah terdaftar.');
                $this->redirect('/auth/register');
                return;
            }

            $id = $this->userModel->create(compact('name', 'email', 'phone', 'password'));
            if ($id) {
                flash('success', 'Akun berhasil dibuat. Silakan login.');
                $this->redirect('/auth/login');
            } else {
                flash('error', 'Gagal membuat akun. Coba lagi.');
                $this->redirect('/auth/register');
            }
        }

        public function logout() {
            session_destroy();
            $this->redirect('/');
        }
    }
}