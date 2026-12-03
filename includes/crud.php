<?php

session_start();

require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../models/Tienda.php';
require_once __DIR__ . '/../models/Titulo.php';

$db = (new Database())->getConnection();

$esTienda = $modulo === 'tiendas';
$model = $esTienda ? new Tienda($db) : new Titulo($db);

$pagina = $esTienda ? 'Tiendas' : 'Titulos';
$nombre = $esTienda ? 'tienda' : 'libro';
$idCampo = $esTienda ? 'id_tienda' : 'id_titulo';
$nombreCampo = $esTienda ? 'nombre_tienda' : 'titulo';
$base = '../../';

$campos = $esTienda ? [
    'id_tienda' => ['ID', 4, 'text', true],
    'nombre_tienda' => ['Nombre', 40, 'text', true],
    'direcc_tienda' => ['Direccion', 40, 'text', true],
    'ciudad' => ['Ciudad', 15, 'text', true],
    'estado' => ['Estado', 2, 'text', true],
    'pais' => ['Pais', 3, 'text', true],
    'cod_postal' => ['Codigo postal', 5, 'text', true],
    'terminos' => ['Terminos', 6, 'text', true]
] : [
    'id_titulo' => ['ID', 6, 'text', true],
    'titulo' => ['Titulo', 60, 'text', true],
    'tipo' => ['Tipo', 15, 'text', true],
    'id_pub' => ['Editorial', 4, 'select', true],
    'precio' => ['Precio', 0, 'number', false],
    'avance' => ['Avance', 0, 'number', false],
    'total_ventas' => ['Total de ventas', 0, 'number', false],
    'notas' => ['Notas', 255, 'textarea', false],
    'fecha_pub' => ['Fecha de publicacion', 0, 'datetime-local', true],
    'contrato' => ['Contrato', 1, 'select', true]
];

$opciones = [];

if (!$esTienda) {
    foreach ($model->getPublicadores() as $pub) {
        $opciones['id_pub'][$pub['id_pub']] = $pub['nombre_pub'];
    }

    $opciones['contrato'] = [
        '0' => 'No',
        '1' => 'Si'
    ];
}

function campo($origen, $clave): string
{
    return isset($origen[$clave]) && is_string($origen[$clave])
        ? trim($origen[$clave])
        : '';
}

$id = campo($_GET, 'id');
$datos = array_fill_keys(array_keys($campos), '');
$errores = [];

if (!$esTienda) {
    $datos['fecha_pub'] = date('Y-m-d\TH:i:s');
    $datos['contrato'] = '0';
}

if ($accion !== 'crear') {
    $registro = $model->getById($id);

    if (!$registro) {
        header('Location: index.php');
        exit;
    }

    $datos = $registro;

    if (!$esTienda) {
        $datos['fecha_pub'] = str_replace(' ', 'T', $datos['fecha_pub']);
    }
}

if (empty($_SESSION['csrf'])) {
    $_SESSION['csrf'] = bin2hex(random_bytes(32));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['csrf'], campo($_POST, 'csrf'))) {
        $errores[] = 'Solicitud no valida.';
    } elseif ($accion === 'eliminar') {
        try {
            $model->delete($id);
            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $errores[] = 'No se pudo eliminar el registro.';
        }
    } else {
        foreach ($campos as $clave => $campo) {
            [$label, $maximo, $tipo, $requerido] = $campo;

            if ($accion === 'editar' && $clave === $idCampo) {
                continue;
            }

            $valor = campo($_POST, $clave);
            $datos[$clave] = $valor;

            if ($requerido && $valor === '') {
                $errores[] = $label . ' es obligatorio.';
            }

            $longitud = function_exists('mb_strlen')
                ? mb_strlen($valor, 'UTF-8')
                : strlen($valor);

            if ($maximo > 0 && $longitud > $maximo) {
                $errores[] = $label . ' supera la longitud permitida.';
            }

            if ($tipo === 'select' && !array_key_exists($valor, $opciones[$clave])) {
                $errores[] = $label . ' no es valido.';
            }

            if ($tipo === 'number' && $valor !== '') {
                if (!is_numeric($valor) || !is_finite((float)$valor) || (float)$valor < 0) {
                    $errores[] = $label . ' debe ser un numero positivo o cero.';
                }

                if ($clave === 'total_ventas' &&
                    (!ctype_digit($valor) || (float)$valor > 2147483647)) {
                    $errores[] = 'Total de ventas debe ser un numero entero valido.';
                }
            }

            if ($tipo === 'datetime-local') {
                if (strlen($valor) === 16) {
                    $valor .= ':00';
                }

                $fecha = DateTime::createFromFormat('!Y-m-d\TH:i:s', $valor);

                if (!$fecha || $fecha->format('Y-m-d\TH:i:s') !== $valor) {
                    $errores[] = 'La fecha no es valida.';
                } else {
                    $datos[$clave] = $valor;
                }
            }
        }

        if (!$errores) {
            try {
                if ($accion === 'crear') {
                    $model->create($datos);
                } else {
                    $model->update($id, $datos);
                }

                header('Location: index.php');
                exit;
            } catch (PDOException $e) {
                $errores[] = ($e->errorInfo[1] ?? 0) === 1062
                    ? 'Ya existe un registro con ese ID.'
                    : 'No se pudo guardar el registro.';
            }
        }
    }
}

require __DIR__ . '/header.php';

?>

<div class="card shadow-sm p-4">

    <h4 class="mb-4"><?= ucfirst($accion) ?> <?= h($nombre) ?></h4>

    <?php foreach ($errores as $error): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endforeach; ?>

    <form method="POST">

        <input type="hidden" name="csrf" value="<?= h($_SESSION['csrf']) ?>">

        <?php if ($accion === 'eliminar'): ?>

            <div class="alert alert-warning">
                Deseas eliminar el registro
                <strong><?= h($datos[$nombreCampo]) ?></strong>?
            </div>

            <button type="submit" class="btn btn-danger">Confirmar eliminacion</button>

        <?php else: ?>

            <div class="row g-3">

                <?php foreach ($campos as $clave => $campo): ?>

                    <?php
                    [$label, $maximo, $tipo, $requerido] = $campo;
                    $valor = $datos[$clave] ?? '';
                    ?>

                    <div class="<?= $tipo === 'textarea' ? 'col-12' : 'col-md-6' ?>">

                        <label class="form-label" for="<?= h($clave) ?>">
                            <?= h($label) ?>
                        </label>

                        <?php if ($tipo === 'select'): ?>

                            <select class="form-select" name="<?= h($clave) ?>"
                                id="<?= h($clave) ?>" required>

                                <option value="">Seleccione</option>

                                <?php foreach ($opciones[$clave] as $key => $texto): ?>

                                    <option value="<?= h($key) ?>"
                                        <?= (string)$key === (string)$valor ? 'selected' : '' ?>>

                                        <?= h($texto) ?>

                                    </option>

                                <?php endforeach; ?>

                            </select>

                        <?php elseif ($tipo === 'textarea'): ?>

                            <textarea class="form-control"
                                name="<?= h($clave) ?>"
                                id="<?= h($clave) ?>"
                                maxlength="<?= $maximo ?>"
                                rows="3"><?= h($valor) ?></textarea>

                        <?php else: ?>

                            <input class="form-control"
                                type="<?= h($tipo) ?>"
                                name="<?= h($clave) ?>"
                                id="<?= h($clave) ?>"
                                value="<?= h($valor) ?>"
                                <?= $maximo > 0 ? 'maxlength="' . $maximo . '"' : '' ?>
                                <?= $requerido ? 'required' : '' ?>
                                <?= $accion === 'editar' && $clave === $idCampo ? 'readonly' : '' ?>
                                <?= $tipo === 'number' ? 'min="0" step="' . ($clave === 'total_ventas' ? '1' : '0.01') . '"' : '' ?>
                                <?= $tipo === 'datetime-local' ? 'step="1"' : '' ?>>

                        <?php endif; ?>

                    </div>

                <?php endforeach; ?>

            </div>

            <button type="submit" class="btn btn-primary mt-4">Guardar</button>

        <?php endif; ?>

        <a href="index.php" class="btn btn-secondary <?= $accion !== 'eliminar' ? 'mt-4' : '' ?>">
            Cancelar
        </a>

    </form>

</div>

<?php require __DIR__ . '/footer.php'; ?>
