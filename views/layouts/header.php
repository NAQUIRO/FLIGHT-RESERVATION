<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Sistema de Reserva de Vuelos</title>
    <link rel="stylesheet" href="css/styles.css">
</head>

<body>

    <header>
        <h1>Sistema de Reserva de Vuelos</h1>
        <nav>
            <a href="index.php">Inicio</a>
            <a href="index.php?controller=flight&action=index">Buscar Vuelos</a>

            <?php
            session_start();
            if (isset($_SESSION['user'])):
            ?>
                <span>Bienvenido, <?= $_SESSION['user']['email'] ?></span>
                <a href="index.php?controller=auth&action=logout">Cerrar Sesión</a>
            <?php else: ?>
                <a href="index.php?controller=auth&action=login">Ingresar</a>
                <a href="index.php?controller=auth&action=registerForm">Registrarse</a>
            <?php endif; ?>
        </nav>
    </header>

    <main>