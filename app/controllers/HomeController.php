<?php
require_once BASE_PATH . '/app/controllers/Controller.php';
require_once BASE_PATH . '/app/models/ApplicationModel.php';

if (!class_exists('HomeController')) {
    class HomeController extends Controller {
        private $appModel;

        public function __construct() {
            $this->appModel = new ApplicationModel();
        }

        public function index() {
            $this->view('home/home', ['title' => 'BlueBank - Sahabat Finansial Anda']);
        }

        public function simulasi() {
            $this->view('kredit/simulasi', ['title' => 'Simulasi Skor Kredit - BlueBank']);
        }

        public function hitungSkor() {
            $data = [
                'monthly_income' => (float)($_POST['income'] ?? 0),
                'monthly_expense' => (float)($_POST['expense'] ?? 0),
                'income_type' => sanitize($_POST['income_type'] ?? 'Working'),
                'years_employed' => (int)($_POST['years_employed'] ?? 0),
                'credit_history' => sanitize($_POST['credit_history'] ?? 'Cukup'),
                'loan_amount' => (float)($_POST['loan_amount'] ?? 0),
                'dataset_status' => sanitize($_POST['dataset_status'] ?? ''),
                'own_car' => 0,
                'own_realty' => 0,
                'cnt_children' => 0
            ];

            if ($data['monthly_income'] > 0) {
                $data['debt_ratio'] = round(($data['monthly_expense'] / $data['monthly_income']) * 100, 1);
            } else {
                $data['debt_ratio'] = 0;
            }

            $score = $this->appModel->calculateScore($data);
            $label = $this->appModel->getScoreLabel($score);
            
            $factors = [
                'Pendapatan' => min(100, round(($data['monthly_income'] / 15000000) * 100)),
                'Rasio Utang' => max(0, 100 - round(($data['monthly_expense'] / ($data['monthly_income'] ?: 1)) * 100)),
                'Lama Bekerja' => min(100, $data['years_employed'] * 15),
                'Riwayat Kredit' => $data['credit_history'] === 'Baik' ? 85 : ($data['credit_history'] === 'Cukup' ? 55 : 25)
            ];

            $this->json([
                'score' => $score, 
                'label' => $label, 
                'factors' => $factors
            ]);
        }

        public function kredit() {
            $this->view('kredit/index', ['title' => 'Produk Kartu Kredit - BlueBank']);
        }

        public function insight() {
            $this->view('home/insight', ['title' => 'Tips Finansial - BlueBank']);
        }

    }
}