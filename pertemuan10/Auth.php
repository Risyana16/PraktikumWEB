<?php
class Auth {
    private $koneksi;

    public function __construct($koneksi) {
        $this->koneksi = $koneksi;
    }

    public function login($username, $password) {
        $username = mysqli_real_escape_string($this->koneksi, trim($username));
        $query = mysqli_query($this->koneksi, "SELECT * FROM users WHERE username = '$username'");

        if ($row = mysqli_fetch_assoc($query)) {
            if (password_verify($password, $row['password'])) {
                $_SESSION['login'] = true;
                $_SESSION['user_id'] = $row['id'];
                $_SESSION['username'] = $row['username'];
                $_SESSION['level'] = (int)$row['level'];
                return true;
            }
        }
        return false;
    }

    public static function cekLogin() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        if (!isset($_SESSION['login']) || $_SESSION['login'] !== true) {
            header("Location: login.php");
            exit;
        }
    }

    public static function logout() {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
        header("Location: login.php");
        exit;
    }
}
?>
