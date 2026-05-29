<?php
require_once BASE_PATH . '/app/models/Model.php';

if (!class_exists('DatasetModel')) {
    class DatasetModel extends Model {

        public function getSummary() {
            return [
                'total_rows' => $this->fetch("SELECT COUNT(*) as count FROM credit_dataset")['count'],
                'avg_income' => round($this->fetch("SELECT AVG(AMT_INCOME_TOTAL) as avg FROM credit_dataset")['avg'] ?? 0),
                'unique_clients' => $this->fetch("SELECT COUNT(DISTINCT ID) as count FROM credit_dataset")['count']
            ];
        }

        public function getPaginated($limit = 30, $offset = 0) {
            return $this->fetchAll("SELECT * FROM credit_dataset LIMIT $limit OFFSET $offset");
        }

        public function countHighRisk() {
            return $this->fetch("SELECT COUNT(*) as count FROM credit_dataset WHERE STATUS IN ('3','4','5')")['count'] ?? 0;
        }

        public function getCustomerCounts() {
            $rows = $this->fetchAll(
                "SELECT customer_category, COUNT(*) as total 
                 FROM credit_dataset 
                 GROUP BY customer_category"
            );
            $result = ['Good Customer' => 0, 'Bad Customer' => 0];
            foreach ($rows as $row) {
                if (isset($result[$row['customer_category']])) {
                    $result[$row['customer_category']] = (int)$row['total'];
                }
            }
            return $result;
        }

        public function getHighRiskNasabah($limit = 10) {
            return $this->fetchAll("SELECT * FROM credit_dataset WHERE STATUS IN ('3','4','5') LIMIT $limit");
        }

        public function getIncomeStats() {
            return $this->fetchAll("SELECT NAME_INCOME_TYPE as name_income_type, AVG(AMT_INCOME_TOTAL) as avg_income, COUNT(*) as count FROM credit_dataset GROUP BY NAME_INCOME_TYPE");
        }

        public function getByIncomeType() {
            return $this->fetchAll("SELECT NAME_INCOME_TYPE as label, COUNT(*) as value FROM credit_dataset GROUP BY NAME_INCOME_TYPE");
        }

        public function importFromCSV($filePath) {
            if (!file_exists($filePath)) return ['error' => 'File tidak ditemukan'];

            $handle = fopen($filePath, 'r');
            $header = fgetcsv($handle); 

            $count = 0;
            $this->execute("TRUNCATE TABLE credit_dataset");

            while (($row = fgetcsv($handle)) !== FALSE) {
                
                $numCols = count($row);
                
                if ($numCols >= 20) {
                    $id = $this->escape($row[0]);
                    $income = (float)$row[5];
                    $income_type = $this->escape($row[6]);
                    $status = $this->escape($row[19]);
                } else {
                    $id = $this->escape($row[0] ?? '');
                    $income = (float)($row[1] ?? 0);
                    $income_type = $this->escape($row[2] ?? '');
                    $status = $this->escape($row[3] ?? '');
                }

                $good_statuses = ['C', 'X', '0', '1'];
                $customer_category = in_array($status, $good_statuses) ? 'Good Customer' : 'Bad Customer';

                $sql = "INSERT INTO credit_dataset (ID, AMT_INCOME_TOTAL, NAME_INCOME_TYPE, STATUS, customer_category) VALUES (
                    '$id', $income, '$income_type', '$status', '$customer_category'
                )";
                $this->execute($sql);
                $count++;
            }
            fclose($handle);
            return ['imported' => $count];
        }
    }
}