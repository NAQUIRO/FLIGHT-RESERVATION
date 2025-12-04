<?php include "layouts/header.php"; ?>

<h2>📝 Crear Cuenta Nueva</h2>

<form action="index.php?controller=auth&action=register" method="POST">
    <div style="text-align: center; margin-bottom: 1.5rem;">
        <div style="font-size: 4rem;">🎫</div>
        <h3 style="color: var(--primary); margin-top: 0.5rem;">Únete a FlyBooker</h3>
        <p style="color: #64748b; margin-top: 0.5rem;">Reserva vuelos de forma rápida y segura</p>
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
        placeholder="Mínimo 6 caracteres"
        required
        minlength="6"
        autocomplete="new-password">

    <button type="submit">Crear Cuenta</button>

    <div style="text-align: center; margin-top: 1.5rem;">
        <p style="color: #64748b;">¿Ya tienes cuenta?</p>
        <a href="index.php?controller=auth&action=login" style="font-size: 1.1rem;">
            Iniciar sesión
        </a>
    </div>
</form>

<?php include "layouts/footer.php"; ?>