<?php
require_once("../modelo/alta_evaluaciones_modelo.php");

$id_historial_pre = $_GET['id_historial'] ?? '';

$historiales = obtenerHistoriales($conexion);
$condiciones = obtenerCondiciones($conexion);

// GUARDAR
if (isset($_POST['guardar'])) {

    $data = $_POST;

    if (insertarEvaluacion($conexion, $data)) {
        echo "<script>alert('Evaluación registrada correctamente'); window.location='../b_evaluaciones.php';</script>";
        exit();
    } else {
        echo "<script>alert('Error al guardar');</script>";
    }
}

// CARGAR VISTA
require_once("../vista/alta_evaluaciones_vista.php");