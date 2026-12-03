<?php

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/models/Tienda.php';
require_once __DIR__ . '/models/Titulo.php';

$db = (new Database())->getConnection();

$tiendaModel = new Tienda($db);
$tituloModel = new Titulo($db);

$pagina = 'Inicio';
$base = '';

require __DIR__ . '/includes/header.php';

?>

<h3>Bienvenido a BookManager</h3>
<p class="text-secondary">Sistema de gestion de libreria.</p>

<div class="row g-3 mt-3">
    <div class="col-md-4">
        <div class="card bg-primary text-white shadow-sm p-4">
            <h5>Tiendas</h5>
            <h1><?= count($tiendaModel->getAll()) ?></h1>
            <a href="views/tiendas/index.php" class="text-white">Gestionar tiendas</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-success text-white shadow-sm p-4">
            <h5>Libros</h5>
            <h1><?= count($tituloModel->getAll()) ?></h1>
            <a href="views/titulos/index.php" class="text-white">Gestionar libros</a>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card bg-dark text-white shadow-sm p-4">
            <h5>Editoriales</h5>
            <h1><?= count($tituloModel->getPublicadores()) ?></h1>
            <span>Editoriales registradas</span>
        </div>
    </div>
</div>

<?php require __DIR__ . '/includes/footer.php'; ?>
