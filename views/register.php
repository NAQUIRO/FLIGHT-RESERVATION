<?php include "layouts/header.php"; ?>

<section class="form-card">
    <h2 class="section-title">Registro de Usuario</h2>
    <p class="muted">Crea tu cuenta para reservar vuelos y guardar tus datos.</p>

    <form action="index.php?controller=auth&action=register" method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit">Registrar</button>
    </form>

    <p class="hint">¿Ya tienes cuenta? <a href="index.php?controller=auth&action=login">Inicia sesión aquí</a>.</p>
</section>

<?php include "layouts/footer.php"; ?>
