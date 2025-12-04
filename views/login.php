<?php include "layouts/header.php"; ?>

<section class="form-card">
    <h2 class="section-title">Iniciar Sesión</h2>
    <p class="muted">Accede para gestionar tus reservas y tickets.</p>

    <form action="index.php?controller=auth&action=processLogin" method="POST">
        <label>Email</label>
        <input type="email" name="email" required>

        <label>Contraseña</label>
        <input type="password" name="password" required>

        <button type="submit">Ingresar</button>
    </form>

    <p class="hint">¿Aún no tienes cuenta? <a href="index.php?controller=auth&action=registerForm">Regístrate aquí</a>.</p>
</section>

<?php include "layouts/footer.php"; ?>
