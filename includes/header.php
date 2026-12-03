<?php

$base = $base ?? '';
$pagina = $pagina ?? 'Inicio';

function h($valor): string
{
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= h($pagina) ?> - BookManager</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="<?= $base ?>assets/style.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <aside class="col-md-3 col-lg-2 sidebar p-3">
            <h4 class="text-white mb-4">BookManager</h4>
            <nav class="nav flex-column">
                <a class="nav-link <?= $pagina === 'Inicio' ? 'active' : '' ?>" href="<?= $base ?>index.php">Inicio</a>
                <a class="nav-link <?= $pagina === 'Tiendas' ? 'active' : '' ?>" href="<?= $base ?>views/tiendas/index.php">Tiendas</a>
                <a class="nav-link <?= $pagina === 'Titulos' ? 'active' : '' ?>" href="<?= $base ?>views/titulos/index.php">Titulos</a>
            </nav>
        </aside>
        <main class="col-md-9 col-lg-10 p-4">
            <div class="border-bottom mb-4 pb-2">
                <h2><?= h($pagina) ?></h2>
            </div>
