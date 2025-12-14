<?php
require_once("./config/db.php");

class Auth {
    private $db;

    public function __construct() {
        // ✅ Always start session before using $_SESSION
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $database = new Database();
        $this->db = $database->conn;
    }

    // ✅ User registration with role (customer, vendor, admin)
    public function register($name, $email, $password, $role) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (name, email, password, role) VALUES (:name, :email, :password, :role)");
        $stmt->bindParam(':name', $name);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':password', $hashed);
        $stmt->bindParam(':role', $role);
        return $stmt->execute();
    }

    // ✅ Login and save session data
    public function login($email, $password) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
            return true;
        }
        return false;
    }

    // ✅ Check if user is logged in
    public function checkLogin() {
        return isset($_SESSION['user_id']);
    }

    // ✅ Proper logout (clear + destroy session)
    public function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        $_SESSION = [];
        session_unset();
        session_destroy();
    }

    // ✅ Role helpers
    public function isAdmin() {
        return $this->checkLogin() && $_SESSION['user_role'] === 'admin';
    }

    public function isVendor() {
        return $this->checkLogin() && $_SESSION['user_role'] === 'vendor';
    }
    public function autoLoginWithCookie() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    // If session already exists, skip
    if (isset($_SESSION['user_id'])) return;

    // Check if cookie is set
    if (isset($_COOKIE['remember_user'])) {
        $user_id = $_COOKIE['remember_user'];

        // Verify user exists in DB
        $stmt = $this->db->prepare("SELECT * FROM users WHERE id = :id");
        $stmt->bindParam(':id', $user_id);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user) {
            // Auto login the user
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['name'];
            $_SESSION['user_role'] = $user['role'];
        }
    }
}

}
?>
