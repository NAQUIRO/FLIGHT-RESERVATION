<?php include __DIR__ . "/layouts/header.php"; ?>

<div style="text-align: center; margin: 3rem 0;">
    <div style="font-size: 6rem; margin-bottom: 1rem;">✈️</div>
    <h2 style="font-size: 3rem; margin-bottom: 1rem;">Bienvenido a FlyBooker</h2>
    <p style="color: white; font-size: 1.3rem; text-shadow: 1px 1px 2px rgba(0,0,0,0.3);">
        Tu plataforma de reserva de vuelos más confiable
    </p>
</div>

<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; margin-top: 3rem;">

    <div class="card" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">🔍</div>
        <h3 style="color: var(--primary); margin-bottom: 1rem;">Busca Vuelos</h3>
        <p style="color: #64748b; margin-bottom: 1.5rem;">
            Encuentra los mejores vuelos a los mejores precios
        </p>
        <a href="index.php?controller=flight&action=index" class="btn-link" style="display: inline-block;">
            Explorar Vuelos
        </a>
    </div>

    <?php if (isset($_SESSION['user'])): ?>
        <div class="card" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">📋</div>
            <h3 style="color: var(--primary); margin-bottom: 1rem;">Mis Reservas</h3>
            <p style="color: #64748b; margin-bottom: 1.5rem;">
                Consulta y gestiona tus reservas activas
            </p>
            <a href="index.php?controller=booking&action=myBookings" class="btn-link" style="display: inline-block;">
                Ver Reservas
            </a>
        </div>
    <?php else: ?>
        <div class="card" style="text-align: center;">
            <div style="font-size: 3rem; margin-bottom: 1rem;">🔐</div>
            <h3 style="color: var(--primary); margin-bottom: 1rem;">Crea tu Cuenta</h3>
            <p style="color: #64748b; margin-bottom: 1.5rem;">
                Regístrate para comenzar a reservar vuelos
            </p>
            <a href="index.php?controller=auth&action=registerForm" class="btn-link" style="display: inline-block;">
                Registrarse
            </a>
        </div>
    <?php endif; ?>

    <div class="card" style="text-align: center;">
        <div style="font-size: 3rem; margin-bottom: 1rem;">💳</div>
        <h3 style="color: var(--primary); margin-bottom: 1rem;">Pago Seguro</h3>
        <p style="color: #64748b; margin-bottom: 1.5rem;">
            Reserva con confianza, tus datos están protegidos
        </p>
        <div class="badge" style="background: #d1fae5; color: #065f46; display: inline-block;">
            ✓ Verificado
        </div>
    </div>

</div>

<div class="card" style="margin-top: 3rem; background: linear-gradient(135deg, rgba(102, 126, 234, 0.1) 0%, rgba(118, 75, 162, 0.1) 100%);">
    <h3 style="color: var(--primary); margin-bottom: 1rem; text-align: center;">
        ¿Por qué elegir FlyBooker?
    </h3>
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 2rem; margin-top: 2rem;">
        <div style="text-align: center;">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">⚡</div>
            <strong>Reserva Rápida</strong>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 0.5rem;">En pocos clicks</p>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">💰</div>
            <strong>Mejores Precios</strong>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 0.5rem;">Ofertas exclusivas</p>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🔒</div>
            <strong>100% Seguro</strong>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 0.5rem;">Datos protegidos</p>
        </div>
        <div style="text-align: center;">
            <div style="font-size: 2rem; margin-bottom: 0.5rem;">🎫</div>
            <strong>Tickets Digitales</strong>
            <p style="color: #64748b; font-size: 0.9rem; margin-top: 0.5rem;">Acceso inmediato</p>
        </div>
    </div>
</div>

<?php include __DIR__ . "/layouts/footer.php"; ?>