<?php
require_once("../modelo/a_ant_modelo.php");

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$error = null;

// GUARDAR
if ($_POST && isset($_POST['id_cliente'])) {
    try {
        $data = [
            "id_cliente" => mysqli_real_escape_string($conexion, $_POST['id_cliente']),
            "heredofamiliares" => mysqli_real_escape_string($conexion, $_POST['heredofamiliares'] ?? ''),
            "per_patologicas" => mysqli_real_escape_string($conexion, $_POST['per_patologicas'] ?? ''),
            "no_patologicas" => mysqli_real_escape_string($conexion, $_POST['no_patologicas'] ?? ''),
            "medicamentos" => mysqli_real_escape_string($conexion, $_POST['medicamentos'] ?? ''),
            "suplementos" => mysqli_real_escape_string($conexion, $_POST['suplementos'] ?? ''),
            "otros" => mysqli_real_escape_string($conexion, $_POST['otros'] ?? ''),
            "fatiga" => isset($_POST['fatiga']) ? 1 : 0,
            "mareos" => isset($_POST['mareos']) ? 1 : 0,
            "alteraciones_digestivas" => isset($_POST['alteraciones_digestivas']) ? 1 : 0,
            "dolor_articular" => isset($_POST['dolor_articular']) ? 1 : 0,
            "caida_cabello" => isset($_POST['caida_cabello']) ? 1 : 0,
            "ansiedad" => isset($_POST['ansiedad']) ? 1 : 0,
            "somnolencia" => isset($_POST['somnolencia']) ? 1 : 0
        ];

        insertarAntecedentes($conexion, $data);

        header("Location: ../vista/a_ant_vista.php?ok=1");
        exit();

    } catch (Exception $e) {
        mysqli_rollback($conexion);
        $error = $e->getMessage();
    }
}

// DATOS PARA LA VISTA
$id_preseleccionado = $_GET['id'] ?? '';
$clientes = obtenerClientes($conexion);

$cliente = null;
if ($id_preseleccionado) {
    $cliente = obtenerClientePorId($conexion, $id_preseleccionado);
}

// CARGAR VISTA
require_once("../vista/a_ant_vista.php");