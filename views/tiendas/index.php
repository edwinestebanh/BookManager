<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Tienda.php';

$db = (new Database())->getConnection();
$model = new Tienda($db);
$tiendas = $model->getAll();

$pagina = 'Tiendas';
$base = '../../';

require __DIR__ . '/../../includes/header.php';

?>

<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Listado de tiendas</h4>
        <a href="crear.php" class="btn btn-primary">Nueva tienda</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Direccion</th>
                    <th>Ciudad</th>
                    <th>Estado</th>
                    <th>Pais</th>
                    <th>Codigo postal</th>
                    <th>Terminos</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($tiendas as $tienda): ?>
                <tr>
                    <td><?= h($tienda['id_tienda']) ?></td>
                    <td><?= h($tienda['nombre_tienda']) ?></td>
                    <td><?= h($tienda['direcc_tienda']) ?></td>
                    <td><?= h($tienda['ciudad']) ?></td>
                    <td><?= h($tienda['estado']) ?></td>
                    <td><?= h($tienda['pais']) ?></td>
                    <td><?= h($tienda['cod_postal']) ?></td>
                    <td><?= h($tienda['terminos']) ?></td>
                    <td class="text-nowrap">
                        <a href="editar.php?id=<?= urlencode($tienda['id_tienda']) ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?= urlencode($tienda['id_tienda']) ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
