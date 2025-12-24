<?php
session_start();

class Database {
    private $host = "localhost";
    private $db_name = "catalog_db";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO("mysql:host=" . $this->host . ";dbname=" . $this->db_name, $this->username, $this->password);
            $this->conn->exec("set names utf8");
        } catch(PDOException $exception) {
            echo "Կապի սխալ: " . $exception->getMessage();
        }
        return $this->conn;
    }
}

class User {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function register($user, $pass) {
        $hashed_password = password_hash($pass, PASSWORD_DEFAULT);
        $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
        return $this->conn->prepare($sql)->execute([$user, $hashed_password]);
    }

    public function login($user, $pass) {
        $stmt = $this->conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($row && password_verify($pass, $row['password'])) {
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            return true;
        }
        return false;
    }
}

class Product {
    private $conn;
    public function __construct($db) { $this->conn = $db; }

    public function getAll() {
        $stmt = $this->conn->query("SELECT * FROM products ORDER BY created_at DESC");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    public function add($title, $desc) {
        $sql = "INSERT INTO products (title, description) VALUES (?, ?)";
        return $this->conn->prepare($sql)->execute([$title, $desc]);
    }
}
?>