<?php include "layouts/header.php"; ?>

<h2>Ticket de Vuelo</h2>

<div class="ticket-box">
    <p><strong>Código:</strong> <?= $ticket['code'] ?></p>
    <p><strong>Fecha de emisión:</strong> <?= $ticket['issued_at'] ?></p>
</div>

<?php include "layouts/footer.php"; ?>