<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}
$user = $_SESSION['user'] ?? null;
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Reserva de Vuelos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/styles.css">
</head>

<body class="app-body">
    <div class="background-shape one"></div>
    <div class="background-shape two"></div>

    <div class="app-shell">
        <header class="app-header">
            <div class="container header-content">
                <div class="brand">
                    <span class="brand-icon">✈️</span>
                    <div>
                        <p class="brand-kicker">Reservas en segundos</p>
                        <p class="brand-title">AeroReserve</p>
                    </div>
                </div>

                <nav class="nav-links">
                    <a class="nav-link" href="index.php">Inicio</a>
                    <a class="nav-link" href="index.php?controller=flight&action=index">Buscar Vuelos</a>
                </nav>

                <div class="user-actions">
                    <?php if ($user): ?>
                        <span class="user-chip">Bienvenido, <?= htmlspecialchars($user['email']) ?></span>
                        <a class="btn ghost" href="index.php?controller=auth&action=logout">Cerrar Sesión</a>
                    <?php else: ?>
                        <a class="btn ghost" href="index.php?controller=auth&action=login">Ingresar</a>
                        <a class="btn primary" href="index.php?controller=auth&action=registerForm">Registrarse</a>
                    <?php endif; ?>
                </div>
            </div>
        </header>

        <main class="content container">
