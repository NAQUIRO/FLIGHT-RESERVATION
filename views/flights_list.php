<?php include "layouts/header.php"; ?>

<h2>Vuelos Disponibles</h2>

<table>
    <tr>
        <th>Aerolínea</th>
        <th>Origen</th>
        <th>Destino</th>
        <th>Salida</th>
        <th>Precio</th>
        <th>Acciones</th>
    </tr>

    <?php foreach ($flights as $f): ?>
        <tr>
            <td><?= $f['airline'] ?></td>
            <td><?= $f['origin'] ?></td>
            <td><?= $f['destination'] ?></td>
            <td><?= $f['departure'] ?></td>
            <td>$<?= $f['price'] ?></td>

            <td>
                <a href="index.php?controller=flight&action=detail&id=<?= $f['id'] ?>">Ver</a> |
                <a href="index.php?controller=booking&action=form&flight_id=<?= $f['id'] ?>">Reservar</a>
            </td>
        </tr>
    <?php endforeach; ?>

</table>

<?php include "layouts/footer.php"; ?>