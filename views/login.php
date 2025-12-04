<?php include "layouts/header.php"; ?>

<h2>Iniciar Sesión</h2>

<form action="index.php?controller=auth&action=processLogin" method="POST">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Contraseña</label>
    <input type="password" name="password" required>

    <button type="submit">Ingresar</button>
</form>

<a href="index.php?controller=auth&action=registerForm">Registrarse</a>

<?php include "layouts/footer.php"; ?>