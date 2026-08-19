<?php
/**
 * eliminar.php
 * -----------------------------------------------------------
 * Recibe el ID (desde el botón "Eliminar" del listado) y borra
 * esa mascota de la base de datos usando una consulta preparada.
 */

require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/classes/Mascota.php';
require_once __DIR__ . '/classes/GuardadorMascota.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['id'])) {
    header('Location: index.php');
    exit;
}

$id = (int) $_POST['id'];

try {
    $db = new Database();
    $conexion = $db->conectar();
    $gestor = new GuardadorMascota($conexion);

    $gestor->eliminar($id);

    header('Location: index.php?ok=' . urlencode('La mascota fue eliminada correctamente.'));
    exit;

} catch (Exception $e) {
    header('Location: index.php?error=' . urlencode('Ocurrió un error al eliminar: ' . $e->getMessage()));
    exit;
}
