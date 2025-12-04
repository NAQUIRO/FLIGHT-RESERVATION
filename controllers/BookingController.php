<?php
require_once __DIR__ . "/../models/User.php";
require_once __DIR__ . "/../config/database.php";

class AuthController
{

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
            session_start();
            $_SESSION['user'] = $user;

            // Redirige correctamente al index principal del MVC
            header("Location: index.php");
        } else {
            echo "Credenciales inválidas.";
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

        $userModel->register($_POST['email'], $_POST['password']);

        // Regresar al login
        header("Location: index.php?controller=auth&action=login");
    }

    public function logout()
    {
        session_start();
        session_destroy();

        header("Location: index.php");
    }
}
