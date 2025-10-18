<?php
require_once __DIR__ . '/../models/User.php';

class UserController {
    public function loginForm() {
        include __DIR__ . '/../views/login.php';
    }

    public function loginAction() {
        session_start();
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';

        $userModel = new User();
        $user = $userModel->login($username, $password);

        if ($user) {
            $_SESSION['user'] = $user;
            header('Location: index.php?action=formMahasiswa');
        } else {
            echo "<script>alert('Username atau password salah!'); window.location='index.php';</script>";
        }
    }

    public function logout() {
        session_start();
        session_destroy();
        header('Location: index.php');
    }
}
?>
