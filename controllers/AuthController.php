<?php
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../config/database.php";

class AuthController
{
    private function startSession()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
    }

    public function login()
    {
        include __DIR__ . "/../views/login.php";
    }

    public function processLogin()
    {
        $db = (new Database())->connect();
        $userModel = new User($db);

        $user = $userModel->login($_POST['email'], $_POST['password']);

        if ($user) {
            $this->startSession();
            $_SESSION['user'] = $user;
            header("Location: index.php");
            exit;
        } else {
            echo "<script>alert('Credenciales inválidas.'); window.location.href='index.php?controller=auth&action=login';</script>";
        }
    }

    public function registerForm()
    {
        include __DIR__ . "/../views/register.php";
    }

    public function register()
    {
        $db = (new Database())->connect();
        $userModel = new User($db);

        if ($userModel->register($_POST['email'], $_POST['password'])) {
            header("Location: index.php?controller=auth&action=login");
            exit;
        } else {
            echo "<script>alert('Error al registrar usuario.'); window.history.back();</script>";
        }
    }

    public function logout()
    {
        $this->startSession();
        session_destroy();
        header("Location: index.php");
        exit;
    }
}
