<?php
require_once BASE_PATH . '/app/controllers/Controller.php';
require_once BASE_PATH . '/app/models/ApplicationModel.php';
require_once BASE_PATH . '/app/models/DatasetModel.php';


if (!class_exists('ApiController')) {
    class ApiController extends Controller {
        private $appModel;
        private $datasetModel;

        public function __construct() {
            $this->appModel = new ApplicationModel();
            $this->datasetModel = new DatasetModel();
        }

        public function stats() {
            $stats = $this->appModel->getStats();
            $dist = $this->appModel->getScoreDistribution();
            $trend = $this->appModel->getTrendData();
            $this->json(compact('stats', 'dist', 'trend'));
        }

        public function chartData() {
            $trend = $this->appModel->getTrendData();
            $dist = $this->appModel->getScoreDistribution();
            $incomeTypes = $this->datasetModel->getByIncomeType();
            $this->json(compact('trend', 'dist', 'incomeTypes'));
        }

        public function whatIf() {
            $data = [
                'monthly_income' => (float)($_POST['income'] ?? 7000000),
                'monthly_expense' => (float)($_POST['expense'] ?? 3000000),
                'debt_ratio' => (float)($_POST['debt_ratio'] ?? 35),
                'credit_history' => sanitize($_POST['credit_history'] ?? 'Baik'),
                'years_employed' => (int)($_POST['years_employed'] ?? 3),
                'income_type' => sanitize($_POST['income_type'] ?? 'Working'),
                'loan_amount' => (float)($_POST['loan_amount'] ?? 15000000),
                'own_car' => (int)($_POST['own_car'] ?? 0),
                'own_realty' => (int)($_POST['own_realty'] ?? 0),
                'cnt_children' => 0,
                'dataset_status' => sanitize($_POST['dataset_status'] ?? ''),
            ];

            $score = $this->appModel->calculateScore($data);
            
            $approvalRate = round(min(100, max(0, ($score - 20) / 60 * 100)), 1);
            $status = $score >= 50 ? 'Disetujui' : 'Ditolak'; 
            
            $this->json([
                'score' => $score,
                'approval_rate' => $approvalRate,
                'status' => $status,
                'label' => $this->appModel->getScoreLabel($score),
            ]);
        }
    }
}