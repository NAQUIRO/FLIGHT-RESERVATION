<?php include "layouts/header.php"; ?>

<h2>Reserva Realizada con Éxito</h2>

<p>Tu reserva ha sido completada correctamente.</p>

<p><strong>Código de Ticket:</strong> <?= $ticket ?></p>

<a href="index.php?controller=flight&action=index">Volver a búsqueda de vuelos</a>

<?php include "layouts/footer.php"; ?>