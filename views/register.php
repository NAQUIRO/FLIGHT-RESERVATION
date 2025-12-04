<?php include "layouts/header.php"; ?>

<h2>Registro de Usuario</h2>

<form action="index.php?controller=auth&action=register" method="POST">
    <label>Email</label>
    <input type="email" name="email" required>

    <label>Contraseña</label>
    <input type="password" name="password" required>

    <button type="submit">Registrar</button>
</form>

<a href="index.php?controller=auth&action=login">Volver al login</a>

<?php include "layouts/footer.php"; ?>