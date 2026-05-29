<?php
require_once BASE_PATH . '/app/controllers/Controller.php';
require_once BASE_PATH . '/app/models/ApplicationModel.php';
require_once BASE_PATH . '/app/models/UserModel.php';

if (!class_exists('UserController')) {
    class UserController extends Controller {
        private $appModel;
        private $userModel;

        public function __construct() {
            requireLogin();
            $this->appModel = new ApplicationModel();
            $this->userModel = new UserModel();
        }

        public function dashboard() {
            $userId = $_SESSION['user_id'];
            $apps = $this->appModel->findByUserId($userId);
            
            $stats = [
                'total' => count($apps),
                'approved' => count(array_filter($apps, fn($a) => $a['status'] === 'Disetujui')),
                'pending' => count(array_filter($apps, fn($a) => $a['status'] === 'Pending'))
            ];

            $this->view('user/dashboard', [
                'title' => 'Dashboard - BlueBank',
                'applications' => $apps,
                'stats' => $stats
            ]);
        }

        public function profil() {
            $user = $this->userModel->findById($_SESSION['user_id']);
            $this->view('user/profil', [
                'title' => 'Profil Saya', 
                'user' => $user
            ]);
        }
    }
}