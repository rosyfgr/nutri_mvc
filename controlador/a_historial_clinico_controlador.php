<?php
require_once("../modelo/a_historial_clinico_modelo.php");

$id_preseleccionado = $_GET['id'] ?? '';

$clientes = obtenerClientes($conexion);
$estres   = obtenerEstres($conexion);
$habitos  = obtenerHabitos($conexion);

$cliente = null;
if ($id_preseleccionado) {
    $cliente = obtenerClientePorId($conexion, $id_preseleccionado);
}

// GUARDAR
if ($_POST && isset($_POST['guardar'])) {

    $data = [
        "id_cliente" => $_POST['id_cliente'],
        "fecha" => $_POST['fecha'],
        "hora_sueno" => $_POST['hora_sueno'],
        "id_estres" => $_POST['id_estres'],
        "actividad_fisica" => $_POST['actividad_fisica'],
        "id_habitos" => $_POST['id_habitos'],
        "alergias" => $_POST['alergias'],
        "intolerancia" => $_POST['intolerancia'],
        "cirugias_recientes" => $_POST['cirugias_recientes'],
        "lesiones_recientes" => $_POST['lesiones_recientes'],
        "ult_desparasitadas" => $_POST['ult_desparasitadas']
    ];

    if (insertarHistorial($conexion, $data)) {
        echo "<script>alert('Guardado correctamente');</script>";
    } else {
        echo "<script>alert('Error al guardar');</script>";
    }
}

// CARGAR VISTA
require_once("../vista/a_historial_clinico_vista.php");