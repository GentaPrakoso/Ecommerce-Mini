<?php
session_start();
require_once __DIR__ . '/../models/User.php';

class AuthController {
    public function register() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = new User();
            $user->username = $_POST['username'];
            $user->email = $_POST['email'];
            $user->password = $_POST['password'];
            $user->role = 'user';

            if ($user->register()) {
                header("Location: /ecommerce-sentiment/index.php?action=login");
            } else {
                echo "Registrasi gagal!";
            }
        } else {
            include __DIR__ . '/../pages/register.php';
        }
    }

    public function login() {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $user = new User();
            $email = $_POST['email'];
            $password = $_POST['password'];
            $result = $user->login($email, $password);
            if ($result) {
                $_SESSION['user_id'] = $result['id'];
                $_SESSION['username'] = $result['username'];
                $_SESSION['role'] = $result['role'];
                if ($result['role'] == 'admin') {
                    header("Location: /ecommerce-sentiment/admin/dashboard.php");
                } else {
                    header("Location: /ecommerce-sentiment/index.php?action=shop");
                }
            } else {
                echo "Email atau password salah!";
            }
        } else {
            include __DIR__ . '/../pages/login.php';
        }
    }

    public function logout() {
        session_destroy();
        header("Location: /ecommerce-sentiment/index.php?action=login");
    }
}
?>