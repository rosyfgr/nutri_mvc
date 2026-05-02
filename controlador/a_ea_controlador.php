<?php
require_once("../modelo/a_ea_modelo.php");

$id_cliente = $_GET['id_cliente'] ?? '';

$nombre_cliente = '';
$id_historial_auto = '';

if ($id_cliente != '') {
    $cliente = obtenerCliente($conexion, $id_cliente);
    if ($cliente) $nombre_cliente = $cliente['nombre'];

    $hist = obtenerHistorial($conexion, $id_cliente);
    if ($hist) $id_historial_auto = $hist['id_historial'];
}

if (isset($_POST['guardar'])) {

    $data = $_POST;

    if (insertarEvaluacion($conexion, $data)) {
        echo "<script>alert('Evaluación registrada correctamente'); window.location='../b_ea.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error al guardar');</script>";
    }
}

$condiciones = obtenerCondiciones($conexion);

require_once("../vista/a_ea_vista.php");