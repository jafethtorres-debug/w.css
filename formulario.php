<?php
/**
 * formulario.php
 * -----------------------------------------------------------
 * Un solo formulario reutilizado para AGREGAR y EDITAR.
 * - Si llega ?id=X por la URL, busca esa mascota y precarga
 *   sus datos (modo edición).
 * - Si no llega id, el formulario queda vacío (modo agregar).
 */

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Mascota.php';
require_once __DIR__ . '/classes/GuardadorMascota.php';

$modoEdicion = false;
$mascota = null;
$error = "";

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    try {
        $db = new Database();
        $conexion = $db->conectar();
        $gestor = new GuardadorMascota($conexion);
        $mascota = $gestor->obtenerPorId($id);

        if ($mascota === null) {
            $error = "No se encontró ninguna mascota con ese ID.";
        } else {
            $modoEdicion = true;
        }
    } catch (Exception $e) {
        $error = "❌ " . $e->getMessage();
    }
}

// Valores por defecto para los campos del formulario
$v = [
    'nombre' => $mascota?->getNombre() ?? '',
    'especie' => $mascota?->getEspecie() ?? '',
    'raza' => $mascota?->getRaza() ?? '',
    'edad' => $mascota?->getEdad() ?? '',
    'peso_actual' => $mascota?->getPesoActual() ?? '',
    'color_senas' => $mascota?->getColorSenas() ?? '',
    'nombre_responsable' => $mascota?->getNombreResponsable() ?? '',
    'telefono_emergencia' => $mascota?->getTelefonoEmergencia() ?? '',
];
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title><?= $modoEdicion ? 'Editar' : 'Agregar' ?> mascota</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f6f5; margin:0; padding:40px; }
        .tarjeta { max-width:480px; margin:auto; background:#fff; padding:30px;
                   border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,0.1); }
        h1 { font-size:20px; color:#2f4f3f; text-align:center; }
        label { display:block; margin-top:12px; font-size:14px; color:#333; }
        input { width:100%; padding:8px; margin-top:4px; box-sizing:border-box;
                border:1px solid #ccc; border-radius:5px; }
        .botones { display:flex; gap:10px; margin-top:22px; }
        button, .btn-volver { flex:1; padding:10px; border:none; border-radius:5px;
                 font-size:15px; cursor:pointer; text-align:center; text-decoration:none; }
        .btn-guardar { background:#2f4f3f; color:#fff; }
        .btn-guardar:hover { background:#264034; }
        .btn-volver { background:#ddd; color:#333; }
        .btn-volver:hover { background:#ccc; }
        .aviso.error { background:#fbe8e8; color:#8f2f2f; border:1px solid #f0c2c2;
                       padding:10px 14px; border-radius:6px; font-size:14px; margin-bottom:15px; }
    </style>
</head>
<body>
    <div class="tarjeta">
        <h1><?= $modoEdicion ? '✏️ Editar mascota' : '🐾 Agregar mascota' ?></h1>

        <?php if ($error): ?>
            <div class="aviso error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form action="procesar.php" method="POST">
            <?php if ($modoEdicion): ?>
                <input type="hidden" name="id" value="<?= $mascota->getId() ?>">
            <?php endif; ?>

            <label>Nombre</label>
            <input type="text" name="nombre" value="<?= htmlspecialchars($v['nombre']) ?>" required>

            <label>Especie</label>
            <input type="text" name="especie" value="<?= htmlspecialchars($v['especie']) ?>" required>

            <label>Raza</label>
            <input type="text" name="raza" value="<?= htmlspecialchars($v['raza']) ?>" required>

            <label>Edad (años)</label>
            <input type="number" name="edad" value="<?= htmlspecialchars((string) $v['edad']) ?>" required>

            <label>Peso actual (kg)</label>
            <input type="text" name="peso_actual" value="<?= htmlspecialchars((string) $v['peso_actual']) ?>" required>

            <label>Color o señas físicas</label>
            <input type="text" name="color_senas" value="<?= htmlspecialchars($v['color_senas']) ?>" required>

            <label>Nombre del responsable</label>
            <input type="text" name="nombre_responsable" value="<?= htmlspecialchars($v['nombre_responsable']) ?>" required>

            <label>Teléfono de emergencia</label>
            <input type="text" name="telefono_emergencia" value="<?= htmlspecialchars($v['telefono_emergencia']) ?>" required>

            <div class="botones">
                <a href="index.php" class="btn-volver">Cancelar</a>
                <button type="submit" class="btn-guardar"><?= $modoEdicion ? 'Guardar cambios' : 'Registrar mascota' ?></button>
            </div>
        </form>
    </div>
</body>
</html>
