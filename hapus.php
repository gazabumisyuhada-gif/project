<?php
require_once __DIR__ . '/../config/database.php';

class User {

    private $conn;
    private $table = 'users';

    public $id;
    public $username;
    public $password;
    public $role;

    public function __construct() {

        $db = new Database();
        $this->conn = $db->connect();
    }

    // LOGIN
    public function login($username, $password) {

        $query = "SELECT * FROM {$this->table}
                  WHERE username = :username
                  AND password = MD5(:password)
                  LIMIT 1";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);

        $stmt->execute();

        return $stmt->fetch();
    }

    // REGISTER USER
    public function register($username, $password, $role = 'user') {

        $cek = $this->conn->prepare("
            SELECT id FROM {$this->table}
            WHERE username = :username
        ");

        $cek->bindParam(':username', $username);
        $cek->execute();

        if ($cek->fetch()) {
            return 'exists';
        }

        $query = "INSERT INTO {$this->table}
                  (username, password, role)
                  VALUES
                  (:username, MD5(:password), :role)";

        $stmt = $this->conn->prepare($query);

        $stmt->bindParam(':username', $username);
        $stmt->bindParam(':password', $password);
        $stmt->bindParam(':role', $role);

        return $stmt->execute();
    }

    // CEK LOGIN
    public static function cekLogin() {

        if (!isset($_SESSION['user'])) {

            $path = strpos($_SERVER['PHP_SELF'], '/transaksi/') !== false
                 || strpos($_SERVER['PHP_SELF'], '/Produk/') !== false
                 || strpos($_SERVER['PHP_SELF'], '/produk/') !== false
                    ? '../login.php'
                    : 'login.php';

            header('Location: ' . $path);
            exit;
        }
    }

    // CEK ADMIN
    public static function cekAdmin() {

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'admin') {

            $path = strpos($_SERVER['PHP_SELF'], '/transaksi/') !== false
                 || strpos($_SERVER['PHP_SELF'], '/Produk/') !== false
                 || strpos($_SERVER['PHP_SELF'], '/produk/') !== false
                    ? '../dashboard.php'
                    : 'dashboard.php';

            header('Location: ' . $path);
            exit;
        }
    }

    // CEK USER
    public static function cekUser() {

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'user') {

            $path = strpos($_SERVER['PHP_SELF'], '/transaksi/') !== false
                 || strpos($_SERVER['PHP_SELF'], '/Produk/') !== false
                 || strpos($_SERVER['PHP_SELF'], '/produk/') !== false
                    ? '../dashboard.php'
                    : 'dashboard.php';

            header('Location: ' . $path);
            exit;
        }
    }
}
?>