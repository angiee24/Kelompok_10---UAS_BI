<?php
require_once BASE_PATH . '/app/controllers/Controller.php';
require_once BASE_PATH . '/app/models/ApplicationModel.php';
require_once BASE_PATH . '/app/models/DatasetModel.php';


if (!class_exists('ApplicationController')) {
    class ApplicationController extends Controller {
        private $appModel;

        public function __construct() {
            requireLogin();
            $this->appModel = new ApplicationModel();
        }

        public function form() {
            
            $this->view('user/ajukan', ['title' => 'Ajukan Kartu Kredit - BlueBank']);
        }

        public function submit() {
            $userId = $_SESSION['user_id'];
            
            
            $existingApps = $this->appModel->findByUserId($userId);
            $pendingApps = [];
            $approvedCards = [];
            foreach ($existingApps as $app) {
                if (strtolower($app['status']) === 'pending' || strtolower($app['status']) === 'ditinjau') {
                    $pendingApps[] = $app;
                } elseif (strtolower($app['status']) === 'approved' || strtolower($app['status']) === 'disetujui') {
                    $approvedCards[] = strtolower($app['card_type']);
                }
            }
            
            if (!empty($pendingApps)) {
                flash('error', 'Anda masih memiliki pengajuan dengan status Pending/Ditinjau. Harap tunggu hingga proses selesai sebelum mengajukan kembali.');
                $this->redirect('/ajukan');
                return;
            }

            $requestedCardType = sanitize($_POST['card_type'] ?? 'Blue Everyday Card');
            if (in_array(strtolower($requestedCardType), $approvedCards)) {
                flash('error', 'Anda sudah memiliki kartu jenis ' . htmlspecialchars($requestedCardType) . '. Silakan ajukan jenis kartu lain.');
                $this->redirect('/ajukan');
                return;
            }
            
            $data = [
                'user_id' => $userId,
                'full_name' => sanitize($_POST['full_name'] ?? ''),
                'ktp_number' => sanitize($_POST['ktp_number'] ?? ''),
                'birth_date' => sanitize($_POST['birth_date'] ?? ''),
                'gender' => sanitize($_POST['gender'] ?? 'L'),
                'marital_status' => sanitize($_POST['marital_status'] ?? ''),
                'phone' => sanitize($_POST['phone'] ?? ''),
                'email' => sanitize($_POST['email'] ?? ''),
                'address' => sanitize($_POST['address'] ?? ''),
                'occupation_type' => sanitize($_POST['occupation_type'] ?? ''),
                'income_type' => sanitize($_POST['income_type'] ?? 'Working'),
                'monthly_income' => (float)($_POST['monthly_income'] ?? 0),
                'years_employed' => (int)($_POST['years_employed'] ?? 0),
                'monthly_expense' => (float)($_POST['monthly_expense'] ?? 0),
                'debt_ratio' => (float)($_POST['debt_ratio'] ?? 0),
                'credit_history' => sanitize($_POST['credit_history'] ?? 'Cukup'),
                'loan_amount' => (float)($_POST['loan_amount'] ?? 0),
                'own_car' => (int)($_POST['own_car'] ?? 0),
                'own_realty' => (int)($_POST['own_realty'] ?? 0),
                'cnt_children' => (int)($_POST['cnt_children'] ?? 0),
                'card_type' => sanitize($_POST['card_type'] ?? 'Blue Everyday Card'),
            ];

            
            if ($data['monthly_income'] > 0 && $data['monthly_expense'] > 0) {
                $data['debt_ratio'] = round(($data['monthly_expense'] / $data['monthly_income']) * 100, 1);
            }

            if (empty($data['full_name'])) {
                flash('error', 'Nama lengkap wajib diisi.');
                $this->redirect('/ajukan');
                return;
            }

            $datasetModel = new DatasetModel();
            $datasetRecord = $datasetModel->fetch("SELECT status FROM credit_dataset WHERE id = " . (int)$userId);
            if ($datasetRecord) {
                $data['dataset_status'] = $datasetRecord['status'];
            }

            $result = $this->appModel->create($data);
            $_SESSION['last_app_id'] = $result['id'];
            $_SESSION['last_app_number'] = $result['app_number'];
            $this->redirect('/hasil/' . $result['id']);
        }

        public function riwayat() {
            $apps = $this->appModel->findByUserId($_SESSION['user_id']);
            $this->view('user/riwayat', ['title' => 'Riwayat Pengajuan', 'applications' => $apps]);
        }

        public function hasil($id) {
            $app = $this->appModel->findById($id);
            if (!$app || ($app['user_id'] != $_SESSION['user_id'] && !isAdmin())) {
                $this->redirect('/dashboard');
                return;
            }
            $label = $this->appModel->getScoreLabel($app['credit_score']);
            $this->view('user/hasil', ['title' => 'Hasil Pengajuan - ' . $app['app_number'], 'app' => $app, 'label' => $label]);
        }

        public function insightSaya() {
            $apps = $this->appModel->findByUserId($_SESSION['user_id']);
            
            $historicalScores = [];
            foreach (array_reverse($apps) as $app) {
                $month = date('M y', strtotime($app['submitted_at']));
                $historicalScores[$month] = (int)$app['credit_score'];
            }
            
            if (empty($historicalScores)) {
                $historicalScores = ['Saat Ini' => 0];
            }

            $latestApp = !empty($apps) ? $apps[0] : null;
            $score = $latestApp ? (int)$latestApp['credit_score'] : 0;
            $label = $this->appModel->getScoreLabel($score);
            $approvalChance = min(99, max(0, round((($score - 20) / 60) * 100)));
            $percentile     = min(99, max(1, round((($score - 20) / 60) * 100) - 5));

            
            $prevScore = count($apps) > 1 ? (int)$apps[1]['credit_score'] : $score;
            $scoreDiff = $score - $prevScore;

            
            $sparklineData = [];
            $allScores = array_values($historicalScores);
            if (count($allScores) < 7) {
                $pad = 7 - count($allScores);
                $first = !empty($allScores) ? $allScores[0] : 0;
                for ($i=0; $i<$pad; $i++) $sparklineData[] = max(20, $first - rand(0, 5));
            }
            $sparklineData = array_merge($sparklineData, $allScores);
            $sparklineData = array_slice($sparklineData, -7);

            
            $bestFactor = ['title' => 'Belum ada data', 'desc' => 'Ajukan kredit untuk melihat analisis', 'icon' => 'fa-info', 'color' => 'good'];
            $worstFactor = ['title' => 'Belum ada data', 'desc' => 'Ajukan kredit untuk melihat analisis', 'icon' => 'fa-info', 'color' => 'bad'];
            
            $barPayment = 0; $barDebt = 0; $barIncome = 0;
            
            if ($latestApp) {
                $debtRatio = (float)$latestApp['debt_ratio'];
                $income = (float)$latestApp['monthly_income'];
                $history = $latestApp['credit_history'];

                if ($history === 'Baik') {
                    $bestFactor = ['title' => 'Riwayat pembayaran sangat baik', 'desc' => 'Ini menjadi faktor terbesar yang meningkatkan skor Anda.', 'icon' => 'fa-check', 'color' => 'good'];
                    $barPayment = 100;
                } else if ($history === 'Cukup') {
                    $barPayment = 60;
                } else {
                    $barPayment = 20;
                }

                if ($debtRatio <= 30) {
                    if ($history !== 'Baik') $bestFactor = ['title' => 'Rasio utang sangat sehat', 'desc' => 'Beban utang Anda rendah, meningkatkan skor.', 'icon' => 'fa-check', 'color' => 'good'];
                    $barDebt = 100;
                } else if ($debtRatio <= 50) {
                    $barDebt = 70;
                } else {
                    $worstFactor = ['title' => 'Rasio utang tergolong tinggi', 'desc' => 'Menurunkan rasio utang dapat meningkatkan skor.', 'icon' => 'fa-percent', 'color' => 'bad'];
                    $barDebt = 30;
                }

                if ($income >= 10000000) {
                    $barIncome = 100;
                } else if ($income >= 5000000) {
                    $barIncome = 70;
                } else {
                    $barIncome = 40;
                }

                if ($worstFactor['title'] === 'Belum ada data' && $history !== 'Baik') {
                    $worstFactor = ['title' => 'Riwayat kredit perlu perbaikan', 'desc' => 'Ada keterlambatan pada riwayat Anda.', 'icon' => 'fa-exclamation-triangle', 'color' => 'bad'];
                }
            }

            $this->view('user/insight-saya', [
                'title' => 'Insight Saya - BlueBank',
                'apps' => $apps,
                'latestApp' => $latestApp,
                'score' => $score,
                'label' => $label,
                'approvalChance' => $approvalChance,
                'percentile' => $percentile,
                'scoreDiff' => $scoreDiff,
                'historicalScores' => $historicalScores,
                'sparklineData' => $sparklineData,
                'bestFactor' => $bestFactor,
                'worstFactor' => $worstFactor,
                'barPayment' => $barPayment,
                'barDebt' => $barDebt,
                'barIncome' => $barIncome
            ]);
        }

        public function apiSimulasiPeningkatan() {
            header('Content-Type: application/json');
            
            if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
                echo json_encode(['error' => 'Invalid method']);
                return;
            }

            $input = json_decode(file_get_contents('php://input'), true);
            $action = sanitize($input['action'] ?? '');
            
            $apps = $this->appModel->findByUserId($_SESSION['user_id']);
            if (empty($apps)) {
                echo json_encode(['error' => 'Data pengajuan tidak ditemukan']);
                return;
            }
            
            $baseApp = $apps[0];
            $currentScore = (int)$baseApp['credit_score'];
            
            $simData = $baseApp;
            $datasetModel = new DatasetModel();
            $datasetRecord = $datasetModel->fetch("SELECT status FROM credit_dataset WHERE id = " . (int)$_SESSION['user_id']);
            if ($datasetRecord) {
                $simData['dataset_status'] = $datasetRecord['status'];
            }
            
            switch ($action) {
                case 'lower_debt':
                    $simData['monthly_expense'] = max(0, $simData['monthly_expense'] - 1000000);
                    $simData['debt_ratio'] = $simData['monthly_income'] > 0 ? round(($simData['monthly_expense'] / $simData['monthly_income']) * 100, 1) : 0;
                    break;
                case 'increase_income':
                    $simData['monthly_income'] += 5000000;
                    if ($simData['monthly_income'] > 0) {
                        $simData['debt_ratio'] = round(($simData['monthly_expense'] / $simData['monthly_income']) * 100, 1);
                    }
                    break;
                case 'reduce_credit_usage':
                    $simData['credit_history'] = 'Baik';
                    break;
            }
            
            $newScore = $this->appModel->calculateScore($simData);
            
            echo json_encode([
                'success' => true,
                'current_score' => $currentScore,
                'new_score' => $newScore,
                'point_increase' => $newScore - $currentScore
            ]);
        }
    }
}