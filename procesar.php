<?php
/**
 * procesar.php
 * -----------------------------------------------------------
 * Recibe el formulario (de "Agregar" o de "Editar") y ejecuta
 * el FLUJO ESPERADO DEL SISTEMA:
 *
 * 1. Recibir los datos de la mascota.
 * 2. Limpiar la información ingresada.
 * 3. Crear un objeto de la clase Mascota.
 * 4. Validar que el peso sea correcto.
 * 5. Establecer una conexión segura con la base de datos.
 * 6. Guardar la información mediante una consulta preparada
 *    (INSERT si es nueva, UPDATE si ya tiene ID = viene de Editar).
 * 7. Redirigir al listado mostrando si el registro fue exitoso
 *    o si ocurrió un error.
 */

require_once __DIR__ . '/utils/Limpiador.php';
require_once __DIR__ . '/classes/Mascota.php';
require_once __DIR__ . '/classes/GuardadorMascota.php';
require_once __DIR__ . '/config/Database.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

try {
    // 1. Recibir los datos de la mascota
    $idRecibido = isset($_POST['id']) && $_POST['id'] !== '' ? (int) $_POST['id'] : null;

    $datosCrudos = [
        'nombre'               => $_POST['nombre'] ?? '',
        'especie'              => $_POST['especie'] ?? '',
        'raza'                 => $_POST['raza'] ?? '',
        'edad'                 => $_POST['edad'] ?? '',
        'peso_actual'          => $_POST['peso_actual'] ?? '',
        'color_senas'          => $_POST['color_senas'] ?? '',
        'nombre_responsable'   => $_POST['nombre_responsable'] ?? '',
        'telefono_emergencia'  => $_POST['telefono_emergencia'] ?? '',
    ];

    // 2. Limpiar la información ingresada (espacios, barras invertidas, HTML)
    $datosLimpios = Limpiador::limpiarArreglo($datosCrudos);

    // 3. Crear un objeto de la clase Mascota
    //    4. Validar que el peso sea correcto (ocurre dentro del constructor/setter)
    $mascota = new Mascota(
        $datosLimpios['nombre'],
        $datosLimpios['especie'],
        $datosLimpios['raza'],
        (int) $datosLimpios['edad'],
        (float) $datosLimpios['peso_actual'],
        $datosLimpios['color_senas'],
        $datosLimpios['nombre_responsable'],
        $datosLimpios['telefono_emergencia'],
        $idRecibido
    );

    // 5. Establecer una conexión segura con la base de datos
    $db = new Database();
    $conexion = $db->conectar();
    $gestor = new GuardadorMascota($conexion);

    // 6. Guardar la información mediante una consulta preparada
    if ($idRecibido !== null) {
        $gestor->actualizar($mascota);
        $mensaje = "La mascota '{$mascota->getNombre()}' fue actualizada exitosamente.";
    } else {
        $gestor->guardar($mascota);
        $mensaje = "La mascota '{$mascota->getNombre()}' fue registrada exitosamente.";
    }

    // 7. Redirigir al listado con mensaje de éxito
    header('Location: index.php?ok=' . urlencode($mensaje));
    exit;

} catch (InvalidArgumentException $e) {
    header('Location: index.php?error=' . urlencode('Datos inválidos: ' . $e->getMessage()));
    exit;
} catch (Exception $e) {
    header('Location: index.php?error=' . urlencode('Ocurrió un error: ' . $e->getMessage()));
    exit;
}
