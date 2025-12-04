<?php include "layouts/header.php"; ?>

<h2>✈️ Detalle del Vuelo</h2>

<div class="flight-card">
    <h3>Información del Vuelo</h3>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 1.5rem; margin-top: 1.5rem;">

        <div>
            <p><strong>🛫 Aerolínea:</strong><br><?= htmlspecialchars($flight['airline']) ?></p>
        </div>

        <div>
            <p><strong>📍 Origen:</strong><br><?= htmlspecialchars($flight['origin']) ?></p>
        </div>

        <div>
            <p><strong>📍 Destino:</strong><br><?= htmlspecialchars($flight['destination']) ?></p>
        </div>

        <div>
            <p><strong>🕐 Salida:</strong><br><?= date('d/m/Y H:i', strtotime($flight['departure'])) ?></p>
        </div>

        <div>
            <p><strong>🕐 Llegada:</strong><br><?= date('d/m/Y H:i', strtotime($flight['arrival'])) ?></p>
        </div>

        <div>
            <p><strong>💺 Categoría:</strong><br><?= htmlspecialchars($flight['seat_category']) ?></p>
        </div>

        <div>
            <p><strong>🎫 Asientos disponibles:</strong><br>
                <span class="badge badge-available"><?= $flight['seats_available'] ?> disponibles</span>
            </p>
        </div>

        <div>
            <p><strong>💵 Precio por asiento:</strong><br>
                <span class="badge badge-price" style="font-size: 1.3rem;">$<?= number_format($flight['price'], 2) ?></span>
            </p>
        </div>
    </div>
</div>

<?php if ($flight['seats_available'] > 0): ?>
    <div class="card">
        <h3 style="color: var(--primary); margin-bottom: 1.5rem;">🎫 Reservar este Vuelo</h3>

        <form action="index.php?controller=booking&action=book" method="POST">
            <input type="hidden" name="flight_id" value="<?= $flight['id'] ?>">

            <label for="seats">💺 Cantidad de Asientos</label>
            <input
                type="number"
                id="seats"
                name="seats"
                min="1"
                max="<?= $flight['seats_available'] ?>"
                value="1"
                required>

            <div style="background: #dbeafe; padding: 1rem; border-radius: 8px; margin-bottom: 1rem;">
                <p style="color: #1e40af; font-weight: 600;">
                    💰 Total estimado: $<span id="totalPrice"><?= number_format($flight['price'], 2) ?></span>
                </p>
            </div>

            <button type="submit">Confirmar Reserva</button>
        </form>

        <script>
            const pricePerSeat = <?= $flight['price'] ?>;
            const seatsInput = document.getElementById('seats');
            const totalPrice = document.getElementById('totalPrice');

            seatsInput.addEventListener('input', function() {
                const total = pricePerSeat * this.value;
                totalPrice.textContent = total.toFixed(2);
            });
        </script>
    </div>
<?php else: ?>
    <div class="error-message">
        <strong>⚠️ Lo sentimos</strong><br>
        No hay asientos disponibles para este vuelo.
    </div>
<?php endif; ?>

<div style="text-align: center; margin-top: 2rem;">
    <a href="index.php?controller=flight&action=index" class="btn-link" style="display: inline-block; text-decoration: none;">
        ← Volver a la búsqueda
    </a>
</div>

<?php include "layouts/footer.php"; ?>