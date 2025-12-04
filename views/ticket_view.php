<?php include "layouts/header.php"; ?>

<section class="surface-card">
    <h2 class="section-title">Ticket de Vuelo</h2>
    <p class="muted">Información de emisión y código único.</p>

    <div class="ticket-box">
        <p><strong>Código:</strong> <?= $ticket['code'] ?></p>
        <p><strong>Fecha de emisión:</strong> <?= $ticket['issued_at'] ?></p>
    </div>

    <a class="btn ghost" href="index.php?controller=flight&action=index">Volver a los vuelos</a>
</section>

<?php include "layouts/footer.php"; ?>
