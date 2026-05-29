<?php
if (!class_exists('Model')) {
    class Model {
        protected $db;

        public function __construct() {
            global $db;
            $this->db = $db;
        }

        public function query($sql) {
            return $this->db->query($sql);
        }

        public function fetch($sql) {
            $result = $this->query($sql);
            return $result->fetch_assoc();
        }

        public function fetchAll($sql) {
            $result = $this->query($sql);
            $data = [];
            while ($row = $result->fetch_assoc()) {
                $data[] = $row;
            }
            return $data;
        }

        public function execute($sql) {
            return $this->db->query($sql);
        }

        public function lastInsertId() {
            return $this->db->insert_id;
        }

        public function escape($str) {
            return $this->db->real_escape_string($str);
        }
    }
}