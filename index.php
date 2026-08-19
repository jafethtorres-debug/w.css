<?php
/**
 * index.php
 * -----------------------------------------------------------
 * Pantalla principal: lista todas las mascotas registradas
 * y da acceso a Agregar / Editar / Eliminar.
 */

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Mascota.php';
require_once __DIR__ . '/classes/GuardadorMascota.php';

$mensaje = "";
$error = "";
$mascotas = [];

try {
    $db = new Database();
    $conexion = $db->conectar();
    $gestor = new GuardadorMascota($conexion);
    $mascotas = $gestor->listar();
} catch (Exception $e) {
    $error = "❌ " . $e->getMessage();
}

// Mensajes que llegan desde procesar.php o eliminar.php vía la URL
if (isset($_GET['ok'])) {
    $mensaje = htmlspecialchars($_GET['ok']);
}
if (isset($_GET['error'])) {
    $error = htmlspecialchars($_GET['error']);
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Santuario de Mascotas - Registro</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f5; margin:0; padding:30px; }
        .contenedor { max-width:960px; margin:auto; background:#fff; padding:25px 30px;
                      border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        h1 { font-size:22px; color:#2f4f3f; text-align:center; margin-bottom:5px; }
        .subtitulo { text-align:center; color:#666; font-size:13px; margin-bottom:20px; }
        .aviso { padding:10px 14px; border-radius:6px; font-size:14px; margin-bottom:15px; }
        .aviso.ok { background:#e5f5e8; color:#2f6f3f; border:1px solid #bfe6c8; }
        .aviso.error { background:#fbe8e8; color:#8f2f2f; border:1px solid #f0c2c2; }
        .top-bar { display:flex; justify-content:flex-end; margin-bottom:15px; }
        .btn { display:inline-block; padding:8px 16px; border-radius:6px; text-decoration:none;
               font-size:13px; font-weight:bold; cursor:pointer; border:none; }
        .btn-agregar { background:#2f4f3f; color:#fff; }
        .btn-agregar:hover { background:#264034; }
        .btn-editar { background:#e2a93b; color:#fff; }
        .btn-editar:hover { background:#c9911f; }
        .btn-eliminar { background:#b04545; color:#fff; }
        .btn-eliminar:hover { background:#933a3a; }
        table { width:100%; border-collapse:collapse; font-size:13px; }
        th, td { padding:9px 8px; text-align:left; border-bottom:1px solid #eee; }
        th { background:#2f4f3f; color:#fff; font-size:12px; text-transform:uppercase; }
        tr:hover { background:#f8faf8; }
        .acciones { white-space:nowrap; }
        .acciones form { display:inline; }
        .vacio { text-align:center; color:#888; padding:30px; font-size:14px; }
    </style>
</head>
<body>
    <div class="contenedor">
        <h1>🐾 Santuario de Mascotas</h1>
        <p class="subtitulo">Expediente Maestro de animales rescatados</p>

        <?php if ($mensaje): ?>
            <div class="aviso ok"><?= $mensaje ?></div>
        <?php endif; ?>
        <?php if ($error): ?>
            <div class="aviso error"><?= $error ?></div>
        <?php endif; ?>

        <div class="top-bar">
            <a href="formulario.php" class="btn btn-agregar">+ Agregar mascota</a>
        </div>

        <?php if (empty($mascotas)): ?>
            <p class="vacio">Aún no hay mascotas registradas.</p>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nombre</th>
                    <th>Especie</th>
                    <th>Raza</th>
                    <th>Edad</th>
                    <th>Peso (kg)</th>
                    <th>Color / Señas</th>
                    <th>Responsable</th>
                    <th>Tel. emergencia</th>
                    <th>Acciones</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($mascotas as $m): ?>
                <tr>
                    <td><?= $m->getId() ?></td>
                    <td><?= htmlspecialchars($m->getNombre()) ?></td>
                    <td><?= htmlspecialchars($m->getEspecie()) ?></td>
                    <td><?= htmlspecialchars($m->getRaza()) ?></td>
                    <td><?= $m->getEdad() ?></td>
                    <td><?= $m->getPesoActual() ?></td>
                    <td><?= htmlspecialchars($m->getColorSenas()) ?></td>
                    <td><?= htmlspecialchars($m->getNombreResponsable()) ?></td>
                    <td><?= htmlspecialchars($m->getTelefonoEmergencia()) ?></td>
                    <td class="acciones">
                        <a href="formulario.php?id=<?= $m->getId() ?>" class="btn btn-editar">Editar</a>
                        <form method="POST" action="eliminar.php"
                              onsubmit="return confirm('¿Seguro que deseas eliminar a <?= htmlspecialchars($m->getNombre()) ?>?');">
                            <input type="hidden" name="id" value="<?= $m->getId() ?>">
                            <button type="submit" class="btn btn-eliminar">Eliminar</button>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</body>
</html>
