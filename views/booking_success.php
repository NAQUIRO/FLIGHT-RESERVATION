<?php include "layouts/header.php"; ?>

<section class="surface-card">
    <h2 class="section-title">Reserva Realizada con Éxito</h2>
    <p class="muted">Tu reserva ha sido completada correctamente.</p>

    <div class="ticket-box">
        <p><strong>Código de Ticket:</strong> <?= $ticket ?></p>
        <p class="muted">Guarda este código para consultar tu ticket más adelante.</p>
    </div>

    <a class="btn primary" href="index.php?controller=flight&action=index">Volver a búsqueda de vuelos</a>
</section>

<?php include "layouts/footer.php"; ?>
