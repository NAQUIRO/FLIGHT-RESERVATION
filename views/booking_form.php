<?php include "layouts/header.php"; ?>

<h2>Reservar Vuelo</h2>

<?php if (!isset($flight) || !$flight): ?>
    <p>El vuelo no existe.</p>
<?php else: ?>

    <div class="flight-card">
        <h3>Datos del vuelo</h3>
        <p><strong>Aerolínea:</strong> <?= $flight['airline'] ?></p>
        <p><strong>Origen:</strong> <?= $flight['origin'] ?></p>
        <p><strong>Destino:</strong> <?= $flight['destination'] ?></p>
        <p><strong>Salida:</strong> <?= $flight['departure'] ?></p>
        <p><strong>Llegada:</strong> <?= $flight['arrival'] ?></p>
        <p><strong>Categoría:</strong> <?= $flight['seat_category'] ?></p>
        <p><strong>Asientos disponibles:</strong> <?= $flight['seats_available'] ?></p>
        <p><strong>Tarifa:</strong> $<?= $flight['price'] ?></p>
    </div>

    <form action="index.php?controller=booking&action=book" method="POST">
        <input type="hidden" name="flight_id" value="<?= $flight['id'] ?>">

        <label for="seats">Cantidad de asientos</label>
        <input
            type="number"
            id="seats"
            name="seats"
            min="1"
            max="<?= $flight['seats_available'] ?>"
            required>

        <button type="submit">Confirmar Reserva</button>
    </form>

<?php endif; ?>

<?php include "layouts/footer.php"; ?>