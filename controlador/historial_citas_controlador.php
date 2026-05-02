<?php
require_once("../modelo/historial_citas_modelo.php");

if (isset($_GET['completar'])) {
    completarCita($_GET['completar']);
    header("Location: historial_citas_controlador.php");
    exit();
}

if (isset($_GET['cancelar'])) {
    cancelarCita($_GET['cancelar']);
    header("Location: historial_citas_controlador.php");
    exit();
}

$resultado = obtenerHistorialCitas();

require_once("../vista/historial_citas_vista.php");
?>