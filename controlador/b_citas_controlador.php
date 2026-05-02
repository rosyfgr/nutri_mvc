<?php
require_once("../modelo/b_citas_modelo.php");

/* ELIMINAR */
if (isset($_GET['eliminar'])) {
    $id = $_GET['eliminar'];

    eliminarCita($conexion, $id);

    header("Location: ../vista/b_citas_vista.php");
    exit();
}

/* LISTADO */
$resultado = obtenerCitas($conexion);
require_once("../vista/b_citas_vista.php");
?>