<?php include "layouts/header.php"; ?>

<section class="hero-card">
    <div>
        <p class="badge">Explora destinos</p>
        <h2 class="hero-title">Vuelos disponibles listos para reservar</h2>
        <p class="hero-text">Filtra la ruta que necesitas y confirma tus asientos con solo un par de clics.</p>
    </div>
    <div class="hero-actions">
        <a class="btn primary" href="index.php?controller=flight&action=index">Actualizar listado</a>
    </div>
</section>

<section class="surface-card">
    <div class="section-header">
        <h3 class="section-title">Vuelos Disponibles</h3>
        <p class="muted">Detalles claros, horarios y acciones rápidas.</p>
    </div>

    <div class="table-wrapper">
        <table>
            <tr>
                <th>Aerolínea</th>
                <th>Ruta</th>
                <th>Salida</th>
                <th>Precio</th>
                <th>Acciones</th>
            </tr>

            <?php foreach ($flights as $f): ?>
                <tr>
                    <td><?= $f['airline'] ?></td>
                    <td>
                        <strong><?= $f['origin'] ?></strong> → <strong><?= $f['destination'] ?></strong><br>
                        <span class="muted">Asientos: <?= $f['seats_available'] ?> · <?= $f['seat_category'] ?></span>
                    </td>
                    <td><?= $f['departure'] ?></td>
                    <td>
                        <span class="badge">$<?= $f['price'] ?></span>
                    </td>
                    <td>
                        <div class="action-stack">
                            <a class="btn ghost" href="index.php?controller=flight&action=detail&id=<?= $f['id'] ?>">Ver detalles</a>
                            <a class="btn primary" href="index.php?controller=booking&action=form&flight_id=<?= $f['id'] ?>">Reservar</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
</section>

<?php include "layouts/footer.php"; ?>
