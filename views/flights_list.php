<?php include "layouts/header.php"; ?>

<h2>✈️ Vuelos Disponibles</h2>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>🛫 Aerolínea</th>
                <th>📍 Origen</th>
                <th>📍 Destino</th>
                <th>🕐 Salida</th>
                <th>💺 Asientos</th>
                <th>💵 Precio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($flights as $f): ?>
                <tr>
                    <td><strong><?= htmlspecialchars($f['airline']) ?></strong></td>
                    <td><?= htmlspecialchars($f['origin']) ?></td>
                    <td><?= htmlspecialchars($f['destination']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($f['departure'])) ?></td>
                    <td>
                        <?php if ($f['seats_available'] > 0): ?>
                            <span class="badge badge-available">
                                <?= $f['seats_available'] ?> disponibles
                            </span>
                        <?php else: ?>
                            <span class="badge" style="background: #fee2e2; color: #991b1b;">
                                Agotado
                            </span>
                        <?php endif; ?>
                    </td>
                    <td><span class="badge badge-price">$<?= number_format($f['price'], 2) ?></span></td>
                    <td>
                        <div class="action-links">
                            <a href="index.php?controller=flight&action=detail&id=<?= $f['id'] ?>" class="btn-link">
                                👁️ Ver
                            </a>
                            <?php if ($f['seats_available'] > 0): ?>
                                <a href="index.php?controller=booking&action=form&flight_id=<?= $f['id'] ?>" class="btn-link btn-success">
                                    🎫 Reservar
                                </a>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include "layouts/footer.php"; ?>