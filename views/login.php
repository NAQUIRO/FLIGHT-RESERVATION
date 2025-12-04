<?php include "layouts/header.php"; ?>

<h2>🔐 Iniciar Sesión</h2>

<form action="index.php?controller=auth&action=processLogin" method="POST">
    <div style="text-align: center; margin-bottom: 1.5rem;">
        <div style="font-size: 4rem;">✈️</div>
        <h3 style="color: var(--primary); margin-top: 0.5rem;">Bienvenido a FlyBooker</h3>
    </div>

    <label for="email">📧 Correo Electrónico</label>
    <input
        type="email"
        id="email"
        name="email"
        placeholder="tu@email.com"
        required
        autocomplete="email">

    <label for="password">🔒 Contraseña</label>
    <input
        type="password"
        id="password"
        name="password"
        placeholder="••••••••"
        required
        autocomplete="current-password">

    <button type="submit">Ingresar</button>

    <div style="text-align: center; margin-top: 1.5rem;">
        <p style="color: #64748b;">¿No tienes cuenta?</p>
        <a href="index.php?controller=auth&action=registerForm" style="font-size: 1.1rem;">
            Crear cuenta nueva
        </a>
    </div>
</form>

<?php include "layouts/footer.php"; ?>