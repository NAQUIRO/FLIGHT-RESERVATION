<?php include "layouts/header.php"; ?>

<h2>📋 Mis Reservas</h2>

<?php if (empty($bookings)): ?>
    <div class="card" style="text-align: center; padding: 3rem;">
        <div style="font-size: 4rem; margin-bottom: 1rem;">✈️</div>
        <h3 style="color: #64748b;">No tienes reservas aún</h3>
        <p style="color: #94a3b8; margin: 1rem 0;">¡Comienza a explorar vuelos y haz tu primera reserva!</p>
        <a href="index.php?controller=flight&action=index" class="btn-link" style="display: inline-block; margin-top: 1rem;">
            🔍 Buscar Vuelos
        </a>
    </div>
<?php else: ?>
    <?php foreach ($bookings as $booking): ?>
        <div class="flight-card">
            <div style="display: flex; justify-content: space-between; align-items: start; flex-wrap: wrap; gap: 1rem;">
                <div style="flex: 1; min-width: 250px;">
                    <h3 style="margin-bottom: 1rem;">
                        🛫 <?= htmlspecialchars($booking['airline']) ?>
                    </h3>

                    <div style="display: grid; gap: 0.75rem;">
                        <p>
                            <strong>📍 Ruta:</strong><br>
                            <?= htmlspecialchars($booking['origin']) ?>
                            <span style="color: var(--primary);">→</span>
                            <?= htmlspecialchars($booking['destination']) ?>
                        </p>

                        <p>
                            <strong>🕐 Salida:</strong><br>
                            <?= date('d/m/Y H:i', strtotime($booking['departure'])) ?>
                        </p>

                        <p>
                            <strong>💺 Asientos:</strong>
                            <span class="badge badge-available"><?= $booking['seats'] ?></span>
                        </p>

                        <p>
                            <strong>💵 Total pagado:</strong>
                            <span class="badge badge-price">$<?= number_format($booking['price'] * $booking['seats'], 2) ?></span>
                        </p>
                    </div>
                </div>

                <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                            padding: 1.5rem; 
                            border-radius: 12px; 
                            text-align: center;
                            min-width: 200px;">
                    <p style="color: rgba(255,255,255,0.9); font-size: 0.9rem; margin-bottom: 0.5rem;">
                        🎫 Código de Ticket
                    </p>
                    <p style="color: white; font-size: 1.3rem; font-weight: bold; letter-spacing: 2px; margin: 0;">
                        <?= htmlspecialchars($booking['ticket_code']) ?>
                    </p>
                    <p style="color: rgba(255,255,255,0.8); font-size: 0.85rem; margin-top: 0.5rem;">
                        Reservado: <?= date('d/m/Y', strtotime($booking['created_at'])) ?>
                    </p>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php include "layouts/footer.php"; ?>