<?php
require_once BASE_PATH . '/app/models/Model.php';

if (!class_exists('UserModel')) {
    class UserModel extends Model {

        public function findAll($limit = 50) {
            return $this->fetchAll("SELECT id, name, email, phone, role, created_at FROM users ORDER BY created_at DESC LIMIT $limit");
        }

        public function findById($id) {
            $id = (int)$id;
            return $this->fetch("SELECT * FROM users WHERE id = $id");
        }

        public function findByEmail($email) {
            $email = $this->escape($email);
            return $this->fetch("SELECT * FROM users WHERE email = '$email' OR phone = '$email'");
        }

        public function create($data) {
            $name = $this->escape($data['name']);
            $email = $this->escape($data['email']);
            $phone = $this->escape($data['phone']);
            $password = password_hash($data['password'], PASSWORD_DEFAULT);
            $role = $data['role'] ?? 'user';

            $sql = "INSERT INTO users (name, email, phone, password, role) VALUES ('$name', '$email', '$phone', '$password', '$role')";
            if ($this->execute($sql)) {
                return $this->lastInsertId();
            }
            return false;
        }

        public function verifyPassword($password, $hash) {
            return password_verify($password, $hash);
        }
    }
}