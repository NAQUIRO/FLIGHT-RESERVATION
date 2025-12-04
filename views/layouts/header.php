<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FlyBooker - Sistema de Reserva de Vuelos</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <header>
        <div class="header-container">
            <h1>FlyBooker</h1>
            <nav>
                <a href="index.php">🏠 Inicio</a>
                <a href="index.php?controller=flight&action=index">🔍 Buscar Vuelos</a>

                <?php
                if (session_status() === PHP_SESSION_NONE) {
                    session_start();
                }
                if (isset($_SESSION['user'])):
                ?>
                    <span class="user-info">👤 <?= htmlspecialchars($_SESSION['user']['email']) ?></span>
                    <a href="index.php?controller=auth&action=logout" style="color: #ef4444;">🚪 Salir</a>
                <?php else: ?>
                    <a href="index.php?controller=auth&action=login">🔐 Ingresar</a>
                    <a href="index.php?controller=auth&action=registerForm">📝 Registrarse</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main>