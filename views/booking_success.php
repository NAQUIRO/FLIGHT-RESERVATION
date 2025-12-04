<?php include "layouts/header.php"; ?>

<div style="max-width: 600px; margin: 0 auto;">

    <div class="success-message" style="text-align: center; padding: 3rem;">
        <div style="font-size: 5rem; margin-bottom: 1rem;">✅</div>
        <h2 style="color: #065f46; margin-bottom: 1rem;">¡Reserva Confirmada!</h2>
        <p style="font-size: 1.1rem; color: #065f46;">Tu reserva ha sido procesada exitosamente</p>
    </div>

    <div class="ticket-box" style="text-align: center;">
        <h3 style="color: var(--primary); margin-bottom: 1.5rem;">🎫 Tu Código de Ticket</h3>

        <div style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); 
                    padding: 2rem; 
                    border-radius: 12px; 
                    margin: 1.5rem 0;">
            <p style="color: white; font-size: 2rem; font-weight: bold; letter-spacing: 3px; margin: 0;">
                <?= htmlspecialchars($ticket) ?>
            </p>
        </div>

        <div style="background: #fef3c7; padding: 1.5rem; border-radius: 8px; margin-top: 1.5rem;">
            <p style="color: #92400e; margin: 0;">
                <strong>📌 Importante:</strong> Guarda este código. Lo necesitarás para consultar tu reserva.
            </p>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; margin-top: 2rem;">
        <a href="index.php?controller=booking&action=myBookings" class="btn-link" style="text-align: center; padding: 1rem;">
            📋 Mis Reservas
        </a>
        <a href="index.php?controller=flight&action=index" class="btn-link" style="text-align: center; padding: 1rem;">
            🔍 Buscar más vuelos
        </a>
    </div>

</div>

<?php include "layouts/footer.php"; ?>