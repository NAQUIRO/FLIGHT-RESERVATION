<?php include "layouts/header.php"; ?>

<section class="surface-card card-grid">
    <div class="section-header">
        <h2 class="section-title">Detalle del Vuelo</h2>
        <span class="badge">Código #<?= $flight['id'] ?></span>
    </div>

    <div class="flight-card">
        <div class="flight-meta">
            <p><strong>Aerolínea:</strong> <?= $flight['airline'] ?></p>
            <p><strong>Origen:</strong> <?= $flight['origin'] ?></p>
            <p><strong>Destino:</strong> <?= $flight['destination'] ?></p>
            <p><strong>Salida:</strong> <?= $flight['departure'] ?></p>
            <p><strong>Llegada:</strong> <?= $flight['arrival'] ?></p>
            <p><strong>Categoría:</strong> <?= $flight['seat_category'] ?></p>
            <p><strong>Asientos disponibles:</strong> <?= $flight['seats_available'] ?></p>
            <p><strong>Precio:</strong> $<?= $flight['price'] ?></p>
        </div>
    </div>

    <?php if ($flight['seats_available'] > 0): ?>
        <form class="form-card" action="index.php?controller=booking&action=book" method="POST">
            <input type="hidden" name="flight_id" value="<?= $flight['id'] ?>">

            <label for="seats">Cantidad de Asientos</label>
            <input type="number" id="seats" name="seats" min="1" max="<?= $flight['seats_available'] ?>" required>

            <button type="submit">Reservar Vuelo</button>
            <p class="hint">Los asientos se asignan automáticamente según la disponibilidad.</p>
        </form>
    <?php else: ?>
        <p class="muted">No hay asientos disponibles.</p>
    <?php endif; ?>
</section>

<?php include "layouts/footer.php"; ?>
