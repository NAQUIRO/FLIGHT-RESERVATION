<?php include "layouts/header.php"; ?>

<h2>Detalle del Vuelo</h2>

<div class="flight-card">
    <p><strong>Aerolínea:</strong> <?= $flight['airline'] ?></p>
    <p><strong>Origen:</strong> <?= $flight['origin'] ?></p>
    <p><strong>Destino:</strong> <?= $flight['destination'] ?></p>
    <p><strong>Salida:</strong> <?= $flight['departure'] ?></p>
    <p><strong>Llegada:</strong> <?= $flight['arrival'] ?></p>
    <p><strong>Categoría:</strong> <?= $flight['seat_category'] ?></p>
    <p><strong>Asientos disponibles:</strong> <?= $flight['seats_available'] ?></p>
    <p><strong>Precio:</strong> $<?= $flight['price'] ?></p>
</div>

<?php if ($flight['seats_available'] > 0): ?>
    <form action="index.php?controller=booking&action=book" method="POST">
        <input type="hidden" name="flight_id" value="<?= $flight['id'] ?>">

        <label>Cantidad de Asientos</label>
        <input type="number" name="seats" min="1" max="<?= $flight['seats_available'] ?>" required>

        <button type="submit">Reservar Vuelo</button>
    </form>
<?php else: ?>
    <p>No hay asientos disponibles.</p>
<?php endif; ?>

<?php include "layouts/footer.php"; ?>