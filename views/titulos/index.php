<?php

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Titulo.php';

$db = (new Database())->getConnection();
$model = new Titulo($db);
$titulos = $model->getAll();

$pagina = 'Titulos';
$base = '../../';

require __DIR__ . '/../../includes/header.php';

?>

<div class="card shadow-sm p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4>Listado de libros</h4>
        <a href="crear.php" class="btn btn-primary">Nuevo libro</a>
    </div>

    <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Titulo</th>
                    <th>Tipo</th>
                    <th>Editorial</th>
                    <th>Precio</th>
                    <th>Ventas</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($titulos as $titulo): ?>
                <tr>
                    <td><?= h($titulo['id_titulo']) ?></td>
                    <td><?= h($titulo['titulo']) ?></td>
                    <td><?= h($titulo['tipo']) ?></td>
                    <td><?= h($titulo['nombre_pub']) ?></td>
                    <td><?= $titulo['precio'] === null ? 'N/D' : '$' . number_format($titulo['precio'], 2) ?></td>
                    <td><?= h($titulo['total_ventas'] ?? 'N/D') ?></td>
                    <td class="text-nowrap">
                        <a href="editar.php?id=<?= urlencode($titulo['id_titulo']) ?>" class="btn btn-warning btn-sm">Editar</a>
                        <a href="eliminar.php?id=<?= urlencode($titulo['id_titulo']) ?>" class="btn btn-danger btn-sm">Eliminar</a>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require __DIR__ . '/../../includes/footer.php'; ?>
