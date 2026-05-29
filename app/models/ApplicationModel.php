<?php
require_once BASE_PATH . '/app/models/Model.php';

if (!class_exists('ApplicationModel')) {
    class ApplicationModel extends Model {
        
        public function findAll($limit = 100) {
            return $this->fetchAll("SELECT * FROM applications ORDER BY submitted_at DESC LIMIT $limit");
        }

        public function findById($id) {
            $id = (int)$id;
            return $this->fetch("SELECT * FROM applications WHERE id = $id");
        }

        public function findByUserId($userId) {
            $userId = (int)$userId;
            return $this->fetchAll("SELECT * FROM applications WHERE user_id = $userId ORDER BY submitted_at DESC");
        }

        public function getStats() {
            $total    = (int)($this->fetch("SELECT COUNT(*) as count FROM applications")['count'] ?? 0);
            $approved = (int)($this->fetch("SELECT COUNT(*) as count FROM applications WHERE status = 'Disetujui'")['count'] ?? 0);
            $rejected = (int)($this->fetch("SELECT COUNT(*) as count FROM applications WHERE status = 'Ditolak'")['count'] ?? 0);
            $pending  = (int)($this->fetch("SELECT COUNT(*) as count FROM applications WHERE status = 'Pending'")['count'] ?? 0);

            
            $avgRaw   = $this->fetch("SELECT AVG(credit_score) as avg FROM applications WHERE credit_score BETWEEN 20 AND 80")['avg'] ?? 0;
            $avgScore = $avgRaw > 0 ? (int)round($avgRaw) : 0;

            return [
                'total'     => $total,
                'approved'  => $approved,
                'rejected'  => $rejected,
                'pending'   => $pending,
                'avg_score' => $avgScore,
            ];
        }

        public function getRecentApplications($limit = 5) {
            return $this->fetchAll("SELECT a.*, u.name as user_name FROM applications a JOIN users u ON a.user_id = u.id ORDER BY a.submitted_at DESC LIMIT $limit");
        }

        public function getScoreDistribution() {
            return $this->fetchAll("SELECT 
                CASE 
                    WHEN credit_score < 400 THEN '300-400'
                    WHEN credit_score < 500 THEN '400-500'
                    WHEN credit_score < 600 THEN '500-600'
                    WHEN credit_score < 700 THEN '600-700'
                    WHEN credit_score < 800 THEN '700-800'
                    ELSE '800-900'
                END as range_label,
                COUNT(*) as count
                FROM applications GROUP BY range_label ORDER BY range_label");
        }

        public function getTrendData() {
            return $this->fetchAll("SELECT DATE(submitted_at) as date, COUNT(*) as count FROM applications GROUP BY DATE(submitted_at) ORDER BY date DESC LIMIT 7");
        }

        public function getActiveUsers() {
            return $this->fetch("SELECT COUNT(DISTINCT user_id) as count FROM applications")['count'];
        }

        public function create($data) {
            $appNumber = 'APP-' . strtoupper(substr(md5(uniqid()), 0, 8));
            $score = $this->calculateScore($data);
            $status = 'Pending';
            
            $birthDate = empty($data['birth_date']) ? "NULL" : "'" . $this->escape($data['birth_date']) . "'";

            $sql = "INSERT INTO applications (app_number, user_id, full_name, ktp_number, birth_date, gender, marital_status, phone, email, address, occupation_type, income_type, monthly_income, years_employed, monthly_expense, debt_ratio, credit_history, loan_amount, own_car, own_realty, cnt_children, card_type, credit_score, status) 
                    VALUES (
                        '{$this->escape($appNumber)}',
                        ".(int)$data['user_id'].",
                        '{$this->escape($data['full_name'])}',
                        '{$this->escape($data['ktp_number'])}',
                        $birthDate,
                        '{$this->escape($data['gender'])}',
                        '{$this->escape($data['marital_status'])}',
                        '{$this->escape($data['phone'])}',
                        '{$this->escape($data['email'])}',
                        '{$this->escape($data['address'])}',
                        '{$this->escape($data['occupation_type'])}',
                        '{$this->escape($data['income_type'])}',
                        ".(float)$data['monthly_income'].",
                        ".(int)$data['years_employed'].",
                        ".(float)$data['monthly_expense'].",
                        ".(float)$data['debt_ratio'].",
                        '{$this->escape($data['credit_history'])}',
                        ".(float)$data['loan_amount'].",
                        ".(int)$data['own_car'].",
                        ".(int)$data['own_realty'].",
                        ".(int)$data['cnt_children'].",
                        '{$this->escape($data['card_type'])}',
                        $score,
                        '$status'
                    )";
            
            $this->execute($sql);
            return ['id' => $this->lastInsertId(), 'app_number' => $appNumber];
        }

        public function updateStatus($id, $status) {
            $id = (int)$id;
            $status = $this->escape($status);
            return $this->execute("UPDATE applications SET status = '$status' WHERE id = $id");
        }

        public function calculateScore($data) {
             

            $score = 50; 

            
            
            $income = (float)($data['monthly_income'] ?? 0);
            if ($income > 10000000) {
                $score += 20;
            }

            
            
            $children = (int)($data['cnt_children'] ?? 0);
            if ($children <= 1) {
                $score += 10;
            }

            
            
            $history = $data['credit_history'] ?? 'Cukup';
            if ($history === 'Buruk') {
                $score -= 40;
            }

            
            return min(80, max(20, $score));
        }

        public function getScoreLabel($score) {
            
            if ($score >= 70) return 'Sangat Baik'; 
            if ($score >= 60) return 'Baik';         
            if ($score >= 50) return 'Cukup';        
            if ($score >= 30) return 'Beresiko';     
            return 'Buruk';                          
        }
    }
}