<?php
require_once BASE_PATH . '/app/controllers/Controller.php';
require_once BASE_PATH . '/app/models/ApplicationModel.php';
require_once BASE_PATH . '/app/models/UserModel.php';
require_once BASE_PATH . '/app/models/DatasetModel.php';

if (!class_exists('AdminController')) {
    class AdminController extends Controller {
        private $appModel;
        private $userModel;
        private $datasetModel;

        public function __construct() {
            requireLogin();
            requireAdmin();
            $this->appModel = new ApplicationModel();
            $this->userModel = new UserModel();
            $this->datasetModel = new DatasetModel();
        }

        public function dashboard() {
            
            header('Cache-Control: no-store, no-cache, must-revalidate');
            header('Pragma: no-cache');

            $stats = $this->appModel->getStats();
            $recent = $this->appModel->getRecentApplications(5);
            $scoreDist = $this->appModel->getScoreDistribution();
            $trend = $this->appModel->getTrendData();
            $activeUsers = $this->appModel->getActiveUsers();
            $highRiskCount = $this->datasetModel->countHighRisk();
            $datasetSummary = $this->datasetModel->getSummary();
            
            $customerCounts = $this->datasetModel->getCustomerCounts();
            $goodCustomerCount = $customerCounts['Good Customer'];
            $badCustomerCount  = $customerCounts['Bad Customer'];

            
            $totalApp    = (int)($stats['total'] ?? 0);
            $approvedApp = (int)($stats['approved'] ?? 0);
            $approvalRate = $totalApp > 0
                ? (int)min(100, round(($approvedApp / $totalApp) * 100))  
                : 0;

            $this->view('admin/dashboard', [
                'title' => 'Admin Dashboard - BlueBank CreditDSS',
                'stats' => $stats,
                'recent' => $recent,
                'scoreDist' => $scoreDist,
                'trend' => $trend,
                'activeUsers' => $activeUsers,
                'highRiskCount' => $highRiskCount,
                'datasetSummary' => $datasetSummary,
                'goodCustomerCount' => $goodCustomerCount,
                'badCustomerCount' => $badCustomerCount,
                'approvalRate' => $approvalRate,   
            ], 'admin');
        }

        public function nasabah() {
            $users = $this->userModel->findAll(50);
            $this->view('admin/nasabah', ['title' => 'Data Nasabah', 'users' => $users], 'admin');
        }

        public function detailNasabah($id) {
            $user = $this->userModel->findById($id);
            $apps = $this->appModel->findByUserId($id);
            $this->view('admin/detail_nasabah', ['title' => 'Detail Nasabah', 'user' => $user, 'apps' => $apps], 'admin');
        }

        public function kredit() {
            $this->view('admin/kredit', ['title' => 'Produk Kartu Kredit'], 'admin');
        }

        public function aplikasi() {
            $apps = $this->appModel->findAll(100);
            $stats = $this->appModel->getStats();
            $this->view('admin/data_management', ['title' => 'Data Aplikasi', 'apps' => $apps, 'stats' => $stats], 'admin');
        }

        public function updateStatus() {
            $id = (int)($_POST['id'] ?? 0);
            $status = sanitize($_POST['status'] ?? '');
            if ($id && in_array($status, ['Disetujui', 'Ditolak', 'Pending'])) {
                $this->appModel->updateStatus($id, $status);
            }
            $this->redirect('/admin/data-management');
        }

        public function model() {
            $stats = $this->appModel->getStats();
            $incomeStats = $this->datasetModel->getIncomeStats();
            $this->view('admin/credit_scoring', ['title' => 'Model & Evaluasi', 'stats' => $stats, 'incomeStats' => $incomeStats], 'admin');
        }

        public function analitik() {
            $incomeTypes = $this->datasetModel->getByIncomeType();
            $stats = $this->appModel->getStats();
            $this->view('admin/analitik', ['title' => 'Dashboard Analitik', 'incomeTypes' => $incomeTypes, 'stats' => $stats], 'admin');
        }

        public function dataset() {
            $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
            if ($page < 1) $page = 1;
            $limit = 30;
            $offset = ($page - 1) * $limit;

            $summary = $this->datasetModel->getSummary();
            $data = $this->datasetModel->getPaginated($limit, $offset);
            
            $totalPages = ceil(($summary['total_rows'] ?? 0) / $limit);

            $this->view('admin/dataset', [
                'title' => 'Dataset', 
                'summary' => $summary, 
                'data' => $data,
                'currentPage' => $page,
                'totalPages' => $totalPages
            ], 'admin');
        }

        public function importDataset() {
            if (isset($_FILES['dataset_csv']) && $_FILES['dataset_csv']['error'] === UPLOAD_ERR_OK) {
                $tmpPath = $_FILES['dataset_csv']['tmp_name'];
                $result = $this->datasetModel->importFromCSV($tmpPath);
                
                if (isset($result['error'])) {
                    flash('danger', 'Gagal: ' . $result['error']);
                } else {
                    flash('success', 'Import selesai: ' . ($result['imported'] ?? 0) . ' baris diimpor.');
                }
            } else {
                flash('danger', 'Silakan pilih file CSV yang valid.');
            }
            $this->redirect('/admin/dataset');
        }

        public function crm() {
            $highRisk = $this->datasetModel->getHighRiskNasabah(10);
            $activities = $this->appModel->getRecentApplications(10);
            $this->view('admin/crm', ['title' => 'CRM & Nasabah', 'highRisk' => $highRisk, 'activities' => $activities], 'admin');
        }

        public function sendCrm() {
            flash('success', 'Kampanye berhasil dikirim!');
            $this->redirect('/admin/crm');
        }

        public function laporan() {
            $stats = $this->appModel->getStats();
            $this->view('admin/laporan', ['title' => 'Laporan', 'stats' => $stats], 'admin');
        }

        public function pengguna() {
            $users = $this->userModel->findAll(100);
            $this->view('admin/pengguna', ['title' => 'Manajemen Pengguna', 'users' => $users], 'admin');
        }

        public function pengaturan() {
            $this->view('admin/pengaturan', ['title' => 'Pengaturan Sistem'], 'admin');
        }

        public function insightAi() {
            $stats = $this->appModel->getStats();
            $datasetSummary = $this->datasetModel->getSummary();
            $this->view('admin/recommendation', ['title' => 'Insight AI', 'stats' => $stats, 'summary' => $datasetSummary], 'admin');
        }

        public function simulasi() {
            $this->view('admin/simulasi', ['title' => 'Simulasi What-If (Admin)'], 'admin');
        }

        public function segmentasi() {
            $goodCount = $this->datasetModel->fetch("SELECT COUNT(*) as c FROM credit_dataset WHERE customer_category = 'Good Customer'")['c'] ?? 0;
            $badCount = $this->datasetModel->fetch("SELECT COUNT(*) as c FROM credit_dataset WHERE customer_category = 'Bad Customer'")['c'] ?? 0;
            $this->view('admin/classification', ['title' => 'Segmentasi Nasabah', 'good' => $goodCount, 'bad' => $badCount], 'admin');
        }

        public function followUp() {
            $highRisk = $this->datasetModel->getHighRiskNasabah(50);
            $this->view('admin/follow_up', ['title' => 'Follow Up Risiko', 'highRisk' => $highRisk], 'admin');
        }

        public function approvalMonitoring() {
            $pendingApps = $this->appModel->fetchAll("SELECT * FROM applications WHERE status = 'Pending' ORDER BY submitted_at ASC");
            $this->view('admin/approval_monitoring', ['title' => 'Approval Monitoring', 'pendingApps' => $pendingApps], 'admin');
        }

        public function riskAlert() {
            $highRiskCount = $this->datasetModel->countHighRisk();
            $rejectedCount = $this->appModel->fetch("SELECT COUNT(*) as c FROM applications WHERE status = 'Ditolak'")['c'] ?? 0;
            $this->view('admin/risk_analysis', ['title' => 'Risk Alert', 'highRiskCount' => $highRiskCount, 'rejectedCount' => $rejectedCount], 'admin');
        }

        public function export() {
            $this->view('admin/export', ['title' => 'Export Data'], 'admin');
        }

        public function downloadExport() {
            $type = $_POST['export_type'] ?? 'applications';
            $format = $_POST['export_format'] ?? 'csv';
            
            if ($type === 'applications') {
                $data = $this->appModel->findAll(1000); 
            } else {
                $data = $this->datasetModel->getPaginated(1000, 0);
            }
            
            if (empty($data)) {
                die("Tidak ada data untuk diexport");
            }

            if ($format === 'xls') {
                header('Content-Type: application/vnd.ms-excel');
                header('Content-Disposition: attachment; filename="' . $type . '_export_' . date('Y-m-d') . '.xls"');
                echo '<table border="1">';
                echo '<tr>';
                foreach (array_keys($data[0]) as $k) {
                    echo '<th>' . htmlspecialchars((string)$k) . '</th>';
                }
                echo '</tr>';
                foreach ($data as $row) {
                    echo '<tr>';
                    foreach ($row as $v) {
                        echo '<td>' . htmlspecialchars((string)$v) . '</td>';
                    }
                    echo '</tr>';
                }
                echo '</table>';
            } else {
                header('Content-Type: text/csv');
                header('Content-Disposition: attachment; filename="' . $type . '_export_' . date('Y-m-d') . '.csv"');
                $output = fopen('php://output', 'w');
                fputcsv($output, array_keys($data[0]));
                foreach ($data as $row) {
                    fputcsv($output, $row);
                }
                fclose($output);
            }
            exit;
        }

        public function log() {
            $this->view('admin/log', ['title' => 'Log Sistem'], 'admin');
        }

        public function runDssLabeling() {
            $this->datasetModel->execute("UPDATE credit_dataset SET customer_category = CASE WHEN STATUS IN ('C', 'X', '0', '1') THEN 'Good Customer' ELSE 'Bad Customer' END");
            flash('success', 'DSS Labeling berhasil dijalankan. Semua data nasabah telah dilabeli Good/Bad Customer secara otomatis.');
            $this->redirect('/admin');
        }
    }
}