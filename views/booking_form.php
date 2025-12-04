<?php include "layouts/header.php"; ?>

<section class="surface-card card-grid">
    <div class="section-header">
        <h2 class="section-title">Reservar Vuelo</h2>
        <p class="muted">Confirma los asientos y obtén tu ticket al instante.</p>
    </div>

    <?php if (!isset($flight) || !$flight): ?>
        <p class="muted">El vuelo no existe.</p>
    <?php else: ?>
        <div class="flight-card">
            <h3 class="hero-title">Datos del vuelo</h3>
            <div class="flight-meta">
                <p><strong>Aerolínea:</strong> <?= $flight['airline'] ?></p>
                <p><strong>Origen:</strong> <?= $flight['origin'] ?></p>
                <p><strong>Destino:</strong> <?= $flight['destination'] ?></p>
                <p><strong>Salida:</strong> <?= $flight['departure'] ?></p>
                <p><strong>Llegada:</strong> <?= $flight['arrival'] ?></p>
                <p><strong>Categoría:</strong> <?= $flight['seat_category'] ?></p>
                <p><strong>Asientos disponibles:</strong> <?= $flight['seats_available'] ?></p>
                <p><strong>Tarifa:</strong> $<?= $flight['price'] ?></p>
            </div>
        </div>

        <form class="form-card" action="index.php?controller=booking&action=book" method="POST">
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
            <p class="hint">Recibirás un código de ticket generado automáticamente.</p>
        </form>
    <?php endif; ?>
</section>

<?php include "layouts/footer.php"; ?>
